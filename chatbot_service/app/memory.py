# app/memory.py
"""
Memoria persistente del asistente.

Usa las DOS tablas de la base de datos de seguridad (larence_seguridad):

  - conversaciones_ia (id_conversacion, id_usuario, fecha_inicio)
  - mensajes_ia       (id_mensaje, id_conversacion, emisor,
                       contexto, solicitud, respuesta,
                       informacion_clave, fecha_envio)

Responsabilidades:
  * Abrir / reutilizar una conversación por id_usuario.
  * Guardar cada mensaje (pregunta del usuario / emisor='usuario' en
    `solicitud`; respuesta de la IA / emisor='ia' en `respuesta`).
  * Cargar el contexto reciente (ventana de mensajes) para dárselo a Gemini.
  * Cargar la memoria de largo plazo (datos clave) de todas las conversaciones
    del usuario para inyectarla en el system prompt.
  * Buscar mensajes por fecha cuando el usuario pregunta "¿qué hablamos el...?".

Compatibilidad:
  * Soporta el formato LEGACY (una fila por intercambio con `solicitud` +
    `respuesta` en la misma fila, emisor NULL) generado por el fallback PHP.
  * Soporta el formato NUEVO (una fila por mensaje con `emisor` definido).
  * Detecta los prefijos "[usuario]"/"[ia]" de filas históricas.

Todo está envuelto en try/except: si la BD de seguridad no está disponible, el
chat sigue respondiendo (solo que sin memoria), nunca se cae.
"""

import re
import datetime
import unicodedata
from typing import List, Dict, Any, Optional

import pymysql
from app.config import settings
from app.db import get_security_connection

# Roles canónicos que se guardan en la columna `emisor`
ROL_USUARIO = "usuario"
ROL_IA = "ia"

# Prefijos usados por filas históricas (antes de que existiera `emisor`)
_PREFIJO_RE = re.compile(r"^\[(usuario|ia)\]\s?", re.IGNORECASE)


# ───────────────────────── utilidades internas ─────────────────────────

def detectar_contexto(texto: str) -> str:
    """Tema del mensaje (equivalente PHP ConversacionIA::detectarContexto)."""
    t = unicodedata.normalize("NFD", str(texto or ""))
    t = "".join(c for c in t if unicodedata.category(c) != "Mn").lower()
    mapa = [
        ("Inventario", ["stock", "agotad", "invent", "reposic", "almacen", "existencia", "cajas", "producto"]),
        ("Ventas/Pagos", ["venta", "pago", "cobr", "factur", "ingreso", "dinero", "monto", "total", "iva", "bs", "dolar", "tasa"]),
        ("Clientes", ["cliente", "vip", "comprador"]),
        ("Pedidos", ["pedido", "orden", "encargo"]),
        ("Entregas", ["entrega", "reparto", "repartidor", "envio", "despacho"]),
        ("Compras", ["compra", "proveedor", "materia prima"]),
        ("Produccion", ["produccion", "fabric", "produc", "elaborac"]),
        ("Promociones", ["promo", "descuento", "oferta", "2x1"]),
        ("Usuarios", ["usuario", "rol", "permiso", "acceso"]),
        ("Ayuda", ["ayuda", "como", "que puedes", "hola", "buenas", "gracias"]),
    ]
    for tema, claves in mapa:
        for c in claves:
            if c in t:
                return tema
    return "General"


def _limpiar_prefijo(contenido: str) -> tuple:
    """Devuelve (rol_opcional, contenido_limpio) quitando el prefijo histórico."""
    if not contenido:
        return None, contenido
    m = _PREFIJO_RE.match(contenido)
    if m:
        return m.group(1).lower(), _PREFIJO_RE.sub("", contenido, count=1)
    return None, contenido


def _fila_a_entradas(fila: Dict[str, Any]) -> List[Dict[str, Any]]:
    """Convierte una fila de mensajes_ia en 1-2 mensajes normalizados.

    Formato nuevo: una fila por mensaje (emisor definido).
    Formato legacy: una fila por intercambio (solicitud + respuesta juntas).
    Devuelve entrada(s): {rol, contenido, fecha_envio, informacion_clave}.
    """
    emisor = (fila.get("emisor") or "").lower()
    sol = (fila.get("solicitud") or "").strip()
    res = (fila.get("respuesta") or "").strip()

    base = {
        "fecha_envio": fila.get("fecha_envio"),
        "informacion_clave": fila.get("informacion_clave"),
    }

    if emisor in (ROL_USUARIO, ROL_IA):
        contenido = sol if emisor == ROL_USUARIO else res
        if not contenido:
            # fila de apoyo (p.ej. la del otro emisor vacía) — ignorar
            return []
        return [dict(base, rol=emisor, contenido=contenido)]

    # --- Legacy / prefijos históricos ---
    entradas = []
    if sol:
        rol, contenido = _limpiar_prefijo(sol)
        entradas.append(dict(base, rol=(rol or ROL_USUARIO), contenido=contenido))
    if res:
        rol, contenido = _limpiar_prefijo(res)
        entradas.append(dict(base, rol=rol or (ROL_IA if not sol else ROL_IA), contenido=contenido))
    return entradas


# ───────────────────────── conversación ─────────────────────────

def obtener_o_crear_conversacion(user_id: int) -> Optional[int]:
    """Devuelve el id de la conversación activa del usuario; la crea si no existe.

    La "conversación activa" es la más reciente del usuario. Se filtra SIEMPRE por
    id_usuario para evitar el cruce de datos entre usuarios.
    """
    if not user_id or user_id <= 0:
        return None
    try:
        with get_security_connection() as conn:
            with conn.cursor() as cur:
                cur.execute(
                    "SELECT id_conversacion FROM conversaciones_ia "
                    "WHERE id_usuario = %s ORDER BY id_conversacion DESC LIMIT 1",
                    (user_id,)
                )
                row = cur.fetchone()
                if row:
                    return int(row["id_conversacion"])
                cur.execute(
                    "INSERT INTO conversaciones_ia (id_usuario, fecha_inicio) "
                    "VALUES (%s, NOW(6))",
                    (user_id,)
                )
                conn.commit()
                return int(cur.lastrowid)
    except Exception as e:
        print(f"[memoria] No se pudo obtener/crear conversación: {e}")
        return None


# ───────────────────────── guardar / cargar ─────────────────────────

def guardar_mensaje(
    id_conversacion: Optional[int],
    rol: str,
    contenido: str,
    informacion_clave: Optional[str] = None
) -> Optional[int]:
    """Inserta un mensaje en mensajes_ia. fecha_envio la pone la BD (DEFAULT)."""
    if not id_conversacion or not contenido or rol not in (ROL_USUARIO, ROL_IA):
        return None
    try:
        with get_security_connection() as conn:
            info = informacion_clave if informacion_clave else None
            with conn.cursor() as cur:
                cur.execute(
                    "INSERT INTO mensajes_ia "
                    "(id_conversacion, emisor, contexto, solicitud, respuesta, informacion_clave) "
                    "VALUES (%s, %s, %s, %s, %s, %s)",
                    (
                        id_conversacion,
                        rol,
                        detectar_contexto(contenido) if rol == ROL_USUARIO else None,
                        contenido if rol == ROL_USUARIO else "",
                        contenido if rol == ROL_IA else "",
                        info,
                    )
                )
                conn.commit()
                return int(cur.lastrowid)
    except Exception as e:
        print(f"[memoria] No se pudo guardar mensaje: {e}")
        return None


def cargar_historial(id_conversacion: Optional[int], limite: Optional[int] = None) -> List[Dict[str, str]]:
    """Devuelve los últimos `limite` mensajes en orden cronológico, listos para
    Gemini: [{role: 'user'|'model', content: str}, ...]."""
    if not id_conversacion:
        return []
    limite = limite or settings.MEMORY_WINDOW
    try:
        with get_security_connection() as conn:
            with conn.cursor() as cur:
                cur.execute(
                    "SELECT * FROM ("
                    "  SELECT * FROM mensajes_ia WHERE id_conversacion = %s "
                    "  ORDER BY id_mensaje DESC LIMIT %s"
                    ") AS recientes ORDER BY id_mensaje ASC",
                    (id_conversacion, int(limite))
                )
                filas = cur.fetchall() or []
    except Exception as e:
        print(f"[memoria] No se pudo cargar historial: {e}")
        return []

    historial = []
    for fila in filas:
        for msg in _fila_a_entradas(fila):
            if not msg["contenido"]:
                continue
            role = "user" if msg["rol"] == ROL_USUARIO else "model"
            historial.append({"role": role, "content": msg["contenido"]})
    return historial


def cargar_memoria_clave(user_id: int, limite: Optional[int] = None) -> List[str]:
    """Datos clave (informacion_clave) de TODAS las conversaciones del usuario.

    Esta es la 'memoria de largo plazo': hechos/preferencias importantes que se
    inyectan en el system prompt para refrescar el conocimiento de la IA."""
    if not user_id or user_id <= 0:
        return []
    limite = limite or settings.MEMORY_KEY_FACTS
    try:
        with get_security_connection() as conn:
            with conn.cursor() as cur:
                cur.execute(
                    "SELECT m.informacion_clave AS dato, MAX(m.id_mensaje) AS orden "
                    "FROM mensajes_ia m "
                    "INNER JOIN conversaciones_ia c ON m.id_conversacion = c.id_conversacion "
                    "WHERE c.id_usuario = %s "
                    "  AND m.informacion_clave IS NOT NULL "
                    "  AND TRIM(m.informacion_clave) <> '' "
                    "GROUP BY m.informacion_clave "
                    "ORDER BY orden DESC LIMIT %s",
                    (user_id, int(limite))
                )
                filas = cur.fetchall() or []
        return [f["dato"].strip() for f in filas if f.get("dato")]
    except Exception as e:
        print(f"[memoria] No se pudo cargar memoria clave: {e}")
        return []


# ───────────────────── consultas de "recuerdo" por fecha ─────────────────────

def _normalizar(texto: str) -> str:
    texto = texto.lower()
    texto = unicodedata.normalize("NFKD", texto)
    return "".join(c for c in texto if not unicodedata.combining(c))


def detectar_fecha_recuerdo(message: str) -> Optional[datetime.date]:
    """Si el mensaje pregunta por el historial de un día concreto, devuelve esa
    fecha (date). Soporta: dd/mm/aaaa, aaaa-mm-dd, 'hoy', 'ayer', 'anteayer'.
    Devuelve None si no parece una pregunta de recuerdo por fecha."""
    if not message:
        return None
    texto = _normalizar(message)

    disparadores = ("recuerda", "recuerdas", "recordar", "hablamos", "dijimos",
                    "conversamos", "hablaste", "te dije", "historial", "el dia",
                    "que paso el", "acuerdas")
    if not any(d in texto for d in disparadores):
        return None

    hoy = datetime.date.today()

    if "anteayer" in texto:
        return hoy - datetime.timedelta(days=2)
    if "ayer" in texto:
        return hoy - datetime.timedelta(days=1)
    if "hoy" in texto:
        return hoy

    # dd/mm/aaaa  o  dd-mm-aaaa
    m = re.search(r"\b(\d{1,2})[/\-](\d{1,2})[/\-](\d{2,4})\b", texto)
    if m:
        d, mth, y = int(m.group(1)), int(m.group(2)), int(m.group(3))
        if y < 100:
            y += 2000
        try:
            return datetime.date(y, mth, d)
        except ValueError:
            return None

    # aaaa-mm-dd
    m = re.search(r"\b(\d{4})[/\-](\d{1,2})[/\-](\d{1,2})\b", texto)
    if m:
        try:
            return datetime.date(int(m.group(1)), int(m.group(2)), int(m.group(3)))
        except ValueError:
            return None

    return None


def buscar_mensajes_por_fecha(user_id: int, fecha: datetime.date) -> List[Dict[str, Any]]:
    """Recupera los mensajes de un usuario en una fecha concreta (todas sus
    conversaciones). Se usa para responder preguntas tipo '¿qué hablamos el X?'."""
    if not user_id or user_id <= 0 or not fecha:
        return []
    try:
        with get_security_connection() as conn:
            with conn.cursor() as cur:
                cur.execute(
                    "SELECT * FROM mensajes_ia m "
                    "INNER JOIN conversaciones_ia c ON m.id_conversacion = c.id_conversacion "
                    "WHERE c.id_usuario = %s AND DATE(m.fecha_envio) = %s "
                    "ORDER BY m.id_mensaje ASC LIMIT 50",
                    (user_id, fecha.strftime("%Y-%m-%d"))
                )
                filas = cur.fetchall() or []
        entradas = []
        for f in filas:
            entradas.extend(_fila_a_entradas(f))
        return entradas
    except Exception as e:
        print(f"[memoria] No se pudo buscar por fecha: {e}")
        return []


def formatear_mensajes_para_prompt(mensajes: List[Dict[str, Any]]) -> str:
    """Convierte una lista de mensajes normalizados en texto plano para
    inyectar dentro del prompt de Gemini."""
    lineas = []
    for m in mensajes:
        quien = "Usuario" if m.get("rol") == ROL_USUARIO else "Asistente"
        hora = ""
        if m.get("fecha_envio"):
            try:
                hora = m["fecha_envio"].strftime("%H:%M") + " "
            except Exception:
                hora = ""
        lineas.append(f"- {hora}{quien}: {m.get('contenido') or ''}")
    return "\n".join(lineas)