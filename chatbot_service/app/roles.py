# app/roles.py
"""Perfiles de alcance del asistente IA segun el rol del usuario.

Cada perfil define que tablas puede consultar el rol y las reglas extra
que se inyectan en el system prompt. Un perfil None significa acceso total
(Superusuario, Administrador, Gerente).
"""
import re
import unicodedata
from typing import Optional, Dict, Any, List


def _normalizar(texto: Optional[str]) -> str:
    """minusculas y sin acentos, para comparar nombres de rol."""
    if not texto:
        return ""
    texto = unicodedata.normalize("NFD", texto)
    texto = "".join(c for c in texto if unicodedata.category(c) != "Mn")
    return texto.lower().strip()


# Tablas visibles por perfil (todas de la BD de negocio)
_TABLAS_FINANZAS = {
    "pagos", "pagos_proveedores", "cuenta_x_cobrar", "cuenta_x_pagar",
    "compras", "detalle_compras", "pedidos", "detalle_pedidos",
    "clientes", "tipos_clientes", "proveedores", "metodos_pago",
    "estado_pago", "estado_pedido", "tasa_dia", "productos",
}

_TABLAS_VENDEDOR = {
    "clientes", "tipos_clientes", "pedidos", "detalle_pedidos",
    "productos", "categorias", "promociones", "detalle_promocion",
    "estado_pedido", "estado_pago", "entregas", "entrega_pedidos",
    "estado_entrega", "tasa_dia", "cuenta_x_cobrar",
}

_TABLAS_DESPACHO = {
    "entregas", "entrega_pedidos", "detalles_entregas", "estado_entrega",
    "pedidos", "detalle_pedidos", "estado_pedido", "clientes", "productos",
}

_TABLAS_REPARTIDOR = {
    "entregas", "entrega_pedidos", "detalles_entregas", "estado_entrega",
    "clientes",
}

_TABLAS_USUARIO = {
    "productos", "categorias", "promociones", "detalle_promocion",
}

_TABLAS_CLIENTE = {
    "clientes", "pedidos", "detalle_pedidos", "productos", "categorias",
    "promociones", "detalle_promocion", "entregas", "entrega_pedidos",
    "detalles_entregas", "estado_entrega", "estado_pedido", "estado_pago",
    "pagos", "cuenta_x_cobrar", "metodos_pago", "tasa_dia",
}

# Tablas de la BD de SEGURIDAD (larence_seguridad) accesibles solo por roles
# con perfil None (Superusuario/Administrador/Gerente).
_TABLAS_SEGURIDAD = {
    "usuarios", "roles", "permisos", "accesos", "modulos",
    "conversaciones_ia", "mensajes_ia",
}

# Tablas donde el filtro id_cliente aplica directamente
_TABLAS_CON_ID_CLIENTE = {"pedidos", "entrega_pedidos", "cuenta_x_cobrar", "clientes"}


# Orden importa: 'superusuario' debe evaluarse antes que 'usuario',
# y 'tipo cliente' no existe como rol, asi que 'cliente' es seguro al final.
_PERFILES: List[tuple] = [
    ("superusuario", None),
    ("administrador", None),
    ("gerente", None),
    ("finanzas", {
        "nombre": "Finanzas",
        "tablas": _TABLAS_FINANZAS,
        "filtro_cliente": False,
        "descripcion": (
            "Eres el asistente del area de FINANZAS. Puedes trabajar con todos los "
            "numeros del negocio: pagos recibidos y emitidos, cuentas por cobrar y "
            "por pagar, compras, montos de pedidos, tasas del dia y analisis "
            "financieros (totales, promedios, proyecciones, morosidad). "
            "NO respondas sobre gestion de usuarios del sistema, produccion ni inventario de materia prima."
        ),
    }),
    ("vendedor", {
        "nombre": "Vendedor",
        "tablas": _TABLAS_VENDEDOR,
        "filtro_cliente": False,
        "descripcion": (
            "Eres el asistente del area de VENTAS. Puedes consultar clientes, "
            "pedidos, productos, stock, promociones y estados de entrega para "
            "apoyar el ciclo de venta. NO respondas sobre pagos a proveedores, "
            "compras del negocio ni usuarios del sistema."
        ),
    }),
    ("despachador", {
        "nombre": "Despachador",
        "tablas": _TABLAS_DESPACHO,
        "filtro_cliente": False,
        "descripcion": (
            "Eres el asistente del area de DESPACHO. Puedes consultar entregas, "
            "sus estados, direcciones y los pedidos asociados. NO respondas sobre "
            "finanzas, montos globales del negocio ni usuarios del sistema."
        ),
    }),
    ("repartidor", {
        "nombre": "Repartidor",
        "tablas": _TABLAS_REPARTIDOR,
        "filtro_cliente": False,
        "descripcion": (
            "Eres el asistente de un REPARTIDOR. Solo puedes consultar entregas, "
            "sus estados, direcciones y telefonos de contacto de las entregas. "
            "NO respondas sobre montos, finanzas ni otros temas del negocio."
        ),
    }),
    ("cliente", {
        "nombre": "Cliente",
        "tablas": _TABLAS_CLIENTE,
        "filtro_cliente": True,
        "descripcion": (
            "Estas atendiendo a un CLIENTE del negocio. Solo puedes ayudarlo con "
            "SUS PROPIOS asuntos: sus pedidos, sus entregas, sus pagos, su saldo "
            "pendiente, y con informacion publica como productos y promociones "
            "activas. NUNCA muestres datos de otros clientes, listados generales "
            "de clientes, totales del negocio ni informacion interna."
        ),
    }),
    ("usuario", {
        "nombre": "Usuario",
        "tablas": _TABLAS_USUARIO,
        "filtro_cliente": False,
        "descripcion": (
            "Eres el asistente de un usuario operativo con acceso limitado. Solo "
            "puedes consultar productos, categorias y promociones. NO respondas "
            "sobre clientes, finanzas, pedidos de terceros ni usuarios del sistema."
        ),
    }),
]


def obtener_perfil(rol: Optional[str]) -> Optional[Dict[str, Any]]:
    """Devuelve el perfil de restricciones para el rol, o None si es acceso total.

    Roles desconocidos reciben el perfil mas restrictivo (usuario operativo).
    """
    rol_norm = _normalizar(rol)
    if not rol_norm:
        # sin rol conocido: perfil mas restrictivo
        return dict(_PERFILES[-1][1])
    for clave, perfil in _PERFILES:
        if clave in rol_norm:
            return dict(perfil) if perfil is not None else None
    return dict(_PERFILES[-1][1])


def texto_para_prompt(perfil: Optional[Dict[str, Any]], id_cliente: int = 0) -> str:
    """Bloque que se agrega al system prompt segun el perfil."""
    if perfil is None:
        return ""

    tablas = ", ".join(sorted(perfil["tablas"]))
    texto = (
        "\n\n### ALCANCE OBLIGATORIO SEGUN EL ROL DEL USUARIO ({n}):\n"
        "{d}\n"
        "- SOLO puedes usar estas tablas en tus consultas SQL: {t}.\n"
        "- Si el usuario pide algo fuera de este alcance, responde con amabilidad "
        "que tu asistencia para su rol se limita a esos temas.\n"
    ).format(n=perfil["nombre"], d=perfil["descripcion"], t=tablas)

    if perfil.get("filtro_cliente"):
        if id_cliente > 0:
            texto += (
                "- El cliente que atiendes tiene id_cliente = {c}. TODA consulta SQL a "
                "las tablas pedidos, entrega_pedidos, cuenta_x_cobrar o clientes DEBE "
                "incluir la condicion id_cliente = {c}. Los pagos deben consultarse a "
                "traves de sus pedidos (JOIN con pedidos filtrando id_cliente = {c}).\n"
            ).format(c=id_cliente)
        else:
            texto += (
                "- ATENCION: este usuario cliente NO tiene ficha de cliente vinculada. "
                "No ejecutes consultas de datos personales; indicale que contacte al "
                "administrador para vincular su cuenta. Solo puedes responder sobre "
                "productos y promociones.\n"
            )

    return texto


_RE_TABLAS = re.compile(r"\b(?:from|join|into|update)\s+`?([a-zA-Z_][a-zA-Z0-9_]*)`?", re.IGNORECASE)


def validar_sql(sql: str, perfil: Optional[Dict[str, Any]], id_cliente: int = 0,
                base: str = "negocio") -> Optional[str]:
    """Valida una consulta SQL contra el perfil. Devuelve None si es valida,
    o un mensaje de error para retornar al modelo.

    `base` puede ser 'negocio' (BD larence) o 'seguridad' (larence_seguridad).
    Solo los roles con perfil None acceden a la BD de seguridad.
    """
    tablas_usadas = {t.lower() for t in _RE_TABLAS.findall(sql)}

    if base == "seguridad":
        if perfil is not None:
            return "❌ Consulta rechazada: la base de datos de seguridad solo está disponible para roles administrativos."
        permitidas = {t.lower() for t in _TABLAS_SEGURIDAD}
        no_permitidas = tablas_usadas - permitidas
        if no_permitidas:
            return (
                "❌ Consulta rechazada: esa tabla no está permitida en la BD de seguridad. "
                "Solo puedes usar: " + ", ".join(sorted(permitidas)) + "."
            )
        return None

    if perfil is None:
        return None

    tablas_permitidas = {t.lower() for t in perfil["tablas"]}
    no_permitidas = tablas_usadas - tablas_permitidas
    if no_permitidas:
        return (
            "❌ Consulta rechazada: tu rol no tiene acceso a la(s) tabla(s): "
            + ", ".join(sorted(no_permitidas))
            + ". Reformula la consulta usando solo: "
            + ", ".join(sorted(tablas_permitidas)) + "."
        )

    if perfil.get("filtro_cliente"):
        if id_cliente <= 0:
            # sin ficha vinculada solo se permiten tablas publicas
            publicas = {"productos", "categorias", "promociones", "detalle_promocion", "tasa_dia"}
            if tablas_usadas - publicas:
                return (
                    "❌ Consulta rechazada: el usuario no tiene ficha de cliente "
                    "vinculada; solo puede consultar productos y promociones."
                )
            return None

        # si toca tablas con datos personales, exigir el filtro id_cliente = N
        if tablas_usadas & _TABLAS_CON_ID_CLIENTE:
            patron = re.compile(r"id_cliente\s*=\s*{}\b".format(id_cliente))
            if not patron.search(sql):
                return (
                    "❌ Consulta rechazada: falta el filtro obligatorio "
                    "id_cliente = {} . Agrega esa condicion y reintenta.".format(id_cliente)
                )

    return None
