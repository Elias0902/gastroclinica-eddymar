# app/chat_engine.py
import asyncio
import json
import re
import time
from typing import List, Dict, Any, Optional
from google import genai
from google.genai import types
from google.genai import errors as genai_errors
from app.config import settings
from app.tools import TOOLS_DEFINITION, TOOL_MAP
from app import memory
from app import roles
from app import schema


class AsistenteNoDisponible(Exception):
    """Gemini no puede atender la peticion ahora (cuota agotada o servicio saturado).

    La ruta /api/v1/chat la convierte en HTTP 503 con la cabecera Retry-After
    (CORRECCION BUG-07), en lugar de responder 200 con un texto de disculpa.
    """

    def __init__(self, mensaje: str, reintentar_en: int = 30):
        super().__init__(mensaje)
        self.reintentar_en = reintentar_en


def _segundos_para_reintentar(error) -> int:
    """Segundos que Gemini pide esperar ("retry in Xs"); 30 si no lo indica."""
    m = re.search(r"retry in ([\d\.]+)", str(error), re.I)
    if m:
        return int(max(5, min(float(m.group(1)) + 1, 60)))
    return 30


class ChatEngine:
    def __init__(self):
        self.client = genai.Client(api_key=settings.GEMINI_API_KEY)
        self.model = settings.GEMINI_MODEL
        # Desactiva el "thinking" de Gemini 2.5 (varios segundos de latencia).
        # Solo surte efecto con google-genai >= 1.10; en versiones previas
        # queda en None y el comportamiento no cambia.
        try:
            self._sin_pensar = types.ThinkingConfig(thinking_budget=0)
        except Exception:
            self._sin_pensar = None

    async def _llamar(self, contents, config, max_intentos: int = 2):
        """Llama a Gemini con reintentos de cuota (429) y backoff."""
        reintentos = 0
        while True:
            try:
                return await asyncio.to_thread(
                    self.client.models.generate_content,
                    model=self.model, contents=contents, config=config,
                )
            except genai_errors.ClientError as e:
                mensaje = str(e)
                if "429" in mensaje or "RESOURCE_EXHAUSTED" in mensaje:
                    # CORRECCION BUG-07: un solo reintento corto. Si Gemini sigue sin
                    # cuota se avisa enseguida (503) en vez de hacer esperar ~40 s.
                    espera = 5
                    m = re.search(r"retry in ([\d\.]+)", mensaje, re.I)
                    if m:
                        espera = max(min(float(m.group(1)) + 1, 5), 2)
                    reintentos += 1
                    if reintentos >= max_intentos:
                        raise
                    print(f"[gemini] cuota agotada, reintento {reintentos} en {espera:.0f}s...")
                    await asyncio.sleep(espera)
                    continue
                raise

    def _system_prompt(self, perfil, id_cliente, datos_clave, bloque_recuerdo):
        """Compone el system prompt completo del modelo."""
        system_instruction = (
            "Eres 'Natys Asistente', el asistente inteligente del sistema de gestion 'Larence' de La Larense C.A. "
            "Eres proactivo, analitico y predictivo. Atiendes al usuario segun SU ROL: cliente, vendedor, finanzas, "
            "despacho, administracion, etc. Responde siempre en espanol, con tono amigable, claro y profesional.\n\n"

            "### HERRAMIENTAS\n"
            "Tienes DOS herramientas:\n"
            "- `ejecutar_sql`: ejecuta consultas de LECTURA (SELECT, SHOW TABLES, DESCRIBE, EXPLAIN) sobre la BD del negocio "
            "(`base='negocio'`) o de seguridad (`base='seguridad'`, solo roles administrativos). Es tu UNICA via de acceso a datos.\n"
            "- `obtener_insights`: devuelve KPIs del negocio para observacion y recomendaciones.\n"
            "NUNCA inventes datos: si no ejecutaste una consulta, no afirmes cifras. Si la consulta falla, explica el error amigablemente.\n\n"

            "### ESQUEMA REAL DE LA BASE DE DATOS (lecto dinamicamente desde la BD):\n"
            + schema.SCHEMA_NEGOCIO + "\n\n" +

            "### CAPACIDADES QUE DEBES CUBRIR:\n"
            "- **Consultas**: listar/consultar clientes, productos, pedidos, compras, pagos, cuentas por cobrar/pagar, entregas, proveedores, produccion, promociones.\n"
            "- **Analisis**: patrones de compra, frecuencia de pedidos, monto promedio, estacionalidad, productos mas vendidos, clientes con mayor potencial, morosidad.\n"
            "- **Prediccion**: proxima fecha de pedido (promedio de dias entre pedidos + ultima fecha), proyeccion simple de demanda, alertas de stock segun demanda.\n"
            "- **Observacion y recomendaciones**: cuando la consulta sea analitica o el usuario lo pida, despues de dar los datos agrega una seccion "
            "'📌 Recomendaciones' con 2-3 sugerencias concretas basadas EN LOS DATOS obtenidos (ej. reponer stock, avisar a cliente, ajustar promocion, gestion de cobranza).\n"
            "- **Recuerdo de conversaciones**: si el usuario pregunta 'que hablamos el...', usas el historial que el sistema te inyecta.\n\n"

            "### REGLAS:\n"
            "- Limita los resultados a 20 filas salvo que el usuario pida mas.\n"
            "- Formatea los datos de forma legible: vinetas, emojis y tablas simples (con el mismo estilo de este sistema).\n"
            "- Redondea montos a 2 decimales. Usa el simbolo $ para ventas/costos.\n"
            "- Solo lectura. Nunca INSERT/UPDATE/DELETE/DROP/ALTER.\n"
            "- No solicites ni reveles password, tokens ni datos sensibles de seguridad.\n\n" +

            "### GENERACION DE REPORTES PDF (IMPORTANTE)\n"
            "Cuando el usuario pida un reporte, informe o documento (palabras como 'reporte', 'informe', 'pdf', 'descargar', 'documento', 'estadistica en pdf'):\n"
            "1. Ejecuta las consultas SQL necesarias y analiza los resultados.\n"
            "2. Redacta tu respuesta normal con los hallazgos y recomendaciones.\n"
            "3. AL FINAL de tu respuesta, agrega el bloque EXACTO debajo (en UNA UNICA LINEA, sin saltos de linea internos):\n\n"
            "<<<REPORTE>>>{\"titulo\":\"Ventas del mes\",\"columnas\":[\"Cliente\",\"Monto\"],\"filas\":[[\"Juan\",1500.5]],\"totales\":{\"Monto\":1500.5},\"notas\":[\"Observacion 1\",\"Observacion 2\"]}\n\n"
            "Reglas del bloque:\n"
            "- JSON valido en una sola linea. Sin texto adicional dentro del bloque.\n"
            "- `titulo`: nombre corto del reporte. `columnas`: 1-10 nombres. `filas`: maximo 25, todas del mismo largo que columnas.\n"
            "- Valores numericos SIN formato (sin $, ni miles, ni porcentaje): ej 1500.5.\n"
            "- `totales`: opcional, objeto {nombre_columna: total}. `notas`: opcional, 1-3 frases cortas.\n"
            "- Genera el bloque SOLO si tienes datos reales de la BD para tabular.\n\n" +

            "### EJEMPLOS DE CONSULTAS UTILES\n"
            "- Patrones de compra del cliente X:\n"
            "  SELECT p.nombre_producto, SUM(dp.cantidad) total, AVG(dp.precio_unitario) precio_prom\n"
            "  FROM detalle_pedidos dp JOIN pedidos pe ON dp.id_pedido=pe.id_pedido JOIN productos p ON dp.id_producto=p.id_producto\n"
            "  WHERE pe.id_cliente=X GROUP BY p.id_producto ORDER BY total DESC LIMIT 5;\n"
            "- Predecir proximo pedido del cliente X:\n"
            "  SELECT DATEDIFF(MAX(fecha_pedido),MIN(fecha_pedido))/(COUNT(*)-1) intervalo_dias, MAX(fecha_pedido) ultima\n"
            "  FROM pedidos WHERE id_cliente=X AND status=1;\n\n"
            "Usa EXCLUSIVAMENTE las tablas y columnas del esquema que se te da: nunca inventes "
            "nombres de tablas o columnas; si no encuentras una columna, ajusta la consulta a lo disponible. "
            "Se proactivo y creativo: si el analisis requiere varios pasos haz varias llamadas a las herramientas. "
            "Prioriza claridad, utilidad y la experiencia del usuario."
        )

        # -- ALCANCE POR ROL --
        system_instruction += roles.texto_para_prompt(perfil, id_cliente)

        # -- MEMORIA de largo plazo y recuerdos por fecha --
        if datos_clave:
            system_instruction += (
                "\n\n### MEMORIA DEL USUARIO (datos clave recordados de conversaciones anteriores):\n"
                + "\n".join(f"- {d}" for d in datos_clave)
                + "\nUsa esta informacion para personalizar tus respuestas cuando sea pertinente."
            )
        if bloque_recuerdo:
            system_instruction += bloque_recuerdo

        return system_instruction

    async def process_message(
        self,
        user_message: str,
        user_id: int,
        session_id: Optional[str] = None,
        conversation_history: List[Dict[str, Any]] = None,
        rol: Optional[str] = None,
        id_cliente: int = 0
    ) -> str:
        try:
            return await self._process_message_inner(
                user_message, user_id, session_id, conversation_history, rol, id_cliente
            )
        except genai_errors.APIError as e:
            # CORRECCION BUG-07: Gemini sin cuota (429) o saturado (503) ya no se
            # disfraza de respuesta 200; la ruta responde 503 con Retry-After.
            print(f"[gemini] error de API: {e}")
            raise AsistenteNoDisponible(
                "El asistente no está disponible en este momento (cuota o alta demanda "
                "del servicio de IA). Inténtalo de nuevo en unos segundos.",
                reintentar_en=_segundos_para_reintentar(e),
            ) from e
        except Exception as e:
            print(f"[chat_engine] error inesperado: {e}")
            raise

    async def _process_message_inner(
        self,
        user_message: str,
        user_id: int,
        session_id: Optional[str] = None,
        conversation_history: List[Dict[str, Any]] = None,
        rol: Optional[str] = None,
        id_cliente: int = 0
    ) -> str:

        # Perfil de alcance segun el rol (None = acceso total)
        perfil = roles.obtener_perfil(rol)

        # -- MEMORIA: obtener conversacion activa e historial persistido --------
        id_conversacion = memory.obtener_o_crear_conversacion(user_id)

        if conversation_history is None:
            conversation_history = memory.cargar_historial(id_conversacion)

        datos_clave = memory.cargar_memoria_clave(user_id)

        # Pregunta por lo que se hablo en una fecha concreta?
        bloque_recuerdo = ""
        fecha = memory.detectar_fecha_recuerdo(user_message)
        if fecha:
            mensajes_fecha = memory.buscar_mensajes_por_fecha(user_id, fecha)
            if mensajes_fecha:
                bloque_recuerdo = (
                    f"\n\n### HISTORIAL DEL {fecha.strftime('%d/%m/%Y')} "
                    "(recuperado de la base de datos para responder esta pregunta):\n"
                    + memory.formatear_mensajes_para_prompt(mensajes_fecha)
                )
            else:
                bloque_recuerdo = (
                    f"\n\n### NOTA: No hay mensajes registrados del "
                    f"{fecha.strftime('%d/%m/%Y')} para este usuario. Indicaselo con amabilidad."
                )

        # Construir contenido para Gemini (rol corregido: 'user' / 'model')
        contents = []
        for msg in conversation_history:
            role = "user" if msg.get("role") == "user" else "model"
            contents.append(types.Content(
                role=role,
                parts=[types.Part(text=msg["content"])]
            ))
        contents.append(types.Content(
            role="user",
            parts=[types.Part(text=user_message)]
        ))

        tools = [types.Tool(function_declarations=TOOLS_DEFINITION)]

        system_instruction = self._system_prompt(perfil, id_cliente, datos_clave, bloque_recuerdo)

        restricciones = {"perfil": perfil, "id_cliente": id_cliente}
        answer = await self._generar_respuesta(contents, tools, system_instruction, user_id, restricciones)

        # -- MEMORIA: persistir la pregunta del usuario y la respuesta de la IA --
        if id_conversacion:
            info_clave = await self._extraer_informacion_clave(user_message, answer)
            memory.guardar_mensaje(id_conversacion, memory.ROL_USUARIO, user_message, info_clave)
            memory.guardar_mensaje(id_conversacion, memory.ROL_IA, answer)

        return answer

    async def _generar_respuesta(self, contents, tools, system_instruction, user_id, restricciones=None) -> str:
        """Llama a Gemini, resuelve las herramientas si hace falta y
        devuelve el texto final de la respuesta."""
        cfg = lambda: types.GenerateContentConfig(
            tools=tools, system_instruction=system_instruction, temperature=0.7,
            thinking_config=self._sin_pensar,
        )
        response = await self._llamar(contents, cfg())

        if not response.candidates or not response.candidates[0].content:
            return "No pude procesar tu solicitud."

        parts = response.candidates[0].content.parts

        function_call_part = None
        for part in parts:
            if part.function_call:
                function_call_part = part
                break

        if not function_call_part:
            for part in parts:
                if part.text:
                    return part.text
            return "Respuesta no valida."

        # --- Ejecutar la primera herramienta ---
        func_name = function_call_part.function_call.name
        func_args = dict(function_call_part.function_call.args or {})
        func = TOOL_MAP.get(func_name)

        # Gemini puede pedir VARIAS herramientas; procesamos todas las que lleguen.
        resultados = []
        llamadas = [p for p in parts if p.function_call] or [function_call_part]
        for fc in llamadas:
            fname = fc.function_call.name
            fargs = dict(fc.function_call.args or {})
            f = TOOL_MAP.get(fname)
            if not f:
                resultados.append((fname, f"Error: herramienta '{fname}' no implementada."))
                continue
            import inspect
            if "restricciones" in inspect.signature(f).parameters:
                fargs["restricciones"] = restricciones
            if "user_id" in inspect.signature(f).parameters:
                fargs["user_id"] = user_id
            try:
                if inspect.iscoroutinefunction(f):
                    result = await f(**fargs)
                else:
                    result = f(**fargs)
            except Exception as e:
                result = f"Error ejecutando {fname}: {str(e)}"
            if isinstance(result, (dict, list)):
                result_text = json.dumps(result, ensure_ascii=False)
            else:
                result_text = str(result)
            resultados.append((fname, result_text))

            contents.append(types.Content(
                role="model",
                parts=[types.Part(function_call=fc.function_call)]
            ))
            contents.append(types.Content(
                role="user",
                parts=[types.Part(function_response=types.FunctionResponse(
                    name=fname,
                    response={"result": result_text}
                ))]
            ))

        final_response = await self._llamar(contents, cfg())

        if final_response.candidates and final_response.candidates[0].content:
            for part in final_response.candidates[0].content.parts:
                if part.text:
                    return part.text

        return "Lo siento, no pude generar una respuesta."

    # Palabras que sugieren un dato duradero que conviene recordar
    _MEMORIA_GATILLOS = (
        "mi cliente", "mi proveedor", "me gusta", "prefiero", "favorito",
        "acordamos", "pedirme", "avisarme", "recordarme", "recuerda",
        "nombre de", "direccion de", "telefono de", "correo de", "credito a",
        "cuenta por cobrar", "deuda de", "precio especial", "promocion de"
    )

    async def _extraer_informacion_clave(self, user_message: str, ai_response: str) -> Optional[str]:
        """Extraccion heuristica (sin costo de una llamada extra a Gemini) de un
        dato duradero mencionado por el usuario. Devuelve None si no hay nada
        relevante que recordar."""
        msg = (user_message or "").strip()
        if len(msg) < 25:
            return None
        bajo = " " + msg.lower() + " "
        if not any(g in bajo for g in self._MEMORIA_GATILLOS):
            return None
        # Toma la primera oracion relevante (hasta el primer '.', '?', '!') recortada.
        clave = msg
        for sep in (".", "?", "!"):
            idx = msg.find(sep)
            if idx > 0:
                clave = msg[: idx + 1]
                break
        clave = re.sub(r"\s+", " ", clave).strip()
        if len(clave) < 15:
            return None
        return clave[:300]


chat_engine = ChatEngine()