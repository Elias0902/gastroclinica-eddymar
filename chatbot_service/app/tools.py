# app/tools.py
import json
import re
import pymysql
from app.config import settings
from app import roles

_READONLY_RE = re.compile(r"^\s*(select|show|describe|explain)\b", re.IGNORECASE)
# CORRECCION BUG-05: rechazar cualquier segunda sentencia, no solo un segundo SELECT
_STMT_SEPARADO = re.compile(r";\s*\S")


def _conectar(base: str):
    if base == "seguridad":
        return pymysql.connect(
            host=settings.DB_HOST_SECURITY,
            user=settings.DB_USER,
            password=settings.DB_PASSWORD,
            database=settings.DB_NAME_SECURITY,
            port=settings.DB_PORT_SECURITY,
            cursorclass=pymysql.cursors.DictCursor
        )
    return pymysql.connect(
        host=settings.DB_HOST,
        user=settings.DB_USER,
        password=settings.DB_PASSWORD,
        database=settings.DB_NAME,
        port=settings.DB_PORT,
        cursorclass=pymysql.cursors.DictCursor
    )


def _formatear_resultado(sql: str, rows) -> str:
    if not rows:
        return "No se encontraron resultados."
    if len(rows) == 1:
        return json.dumps(rows[0], indent=2, ensure_ascii=False)
    limited = rows[:20]
    return (
        f"Se encontraron {len(rows)} registros. Los primeros {len(limited)}:\n"
        + "\n".join(
            f"{i+1}. {json.dumps(row, ensure_ascii=False)}"
            for i, row in enumerate(limited)
        )
    )


async def ejecutar_sql(sql: str, restricciones: dict = None, base: str = "negocio") -> str:
    """Ejecuta solo SELECT / SHOW / DESCRIBE / EXPLAIN y retorna resultados.

    `base`: 'negocio' (BD larence, por defecto) o 'seguridad' (larence_seguridad,
    solo roles administrativos).
    """
    sql = sql.strip().rstrip(";").strip()
    if not _READONLY_RE.match(sql):
        return "❌ Solo se permiten consultas de lectura (SELECT, SHOW, DESCRIBE, EXPLAIN)."
    if _STMT_SEPARADO.search(sql):
        return "❌ No se permiten múltiples sentencias en una sola consulta."

    if restricciones:
        error = roles.validar_sql(
            sql,
            restricciones.get("perfil"),
            int(restricciones.get("id_cliente") or 0),
            base=base,
        )
        if error:
            return error

    try:
        conn = _conectar(base)
        with conn.cursor() as cursor:
            cursor.execute(sql)
            rows = cursor.fetchall()
        conn.close()
        return _formatear_resultado(sql, rows)
    except Exception as e:
        return f"Error SQL: {str(e)}"


async def obtener_insights(dias: int = 7, restricciones: dict = None) -> str:
    """Devuelve KPIs del negocio para que el modelo observe la empresa y dé
    recomendaciones objetivas. Si el rol tiene perfil restrictivo, se aplica
    el mismo filtro de tablas que a `ejecutar_sql`."""
    dias = max(1, min(int(dias or 7), 90))
    try:
        conn = _conectar("negocio")
        kpi = {}

        def esc(query, params=None):
            with conn.cursor() as cur:
                cur.execute(query, params)
                r = cur.fetchall()
            return r

        # solo ejecutar KPIs sobre tablas permitidas para el rol
        perfil = (restricciones or {}).get("perfil")
        tablas = None
        if perfil is not None:
            tablas = {t.lower() for t in perfil["tablas"]}
        if tablas is None or "clientes" in tablas:
            r = esc("SELECT COUNT(*) n FROM clientes WHERE status = 1") or [{"n": 0}]
            kpi["total_clientes"] = r[0]["n"]
        if tablas is None or "productos" in tablas:
            r = esc("SELECT COUNT(*) n FROM productos WHERE status = 1") or [{"n": 0}]
            kpi["total_productos"] = r[0]["n"]
            r = esc("SELECT COUNT(*) n FROM productos WHERE stock = 0 AND status = 1") or [{"n": 0}]
            kpi["productos_agotados"] = r[0]["n"]
            r = esc("SELECT nombre_producto, stock FROM productos WHERE stock > 0 AND stock <= 5 AND status = 1 ORDER BY stock ASC LIMIT 5") or []
            kpi["stock_bajo"] = [{"producto": x.get("nombre_producto"), "stock": x.get("stock")} for x in r]
        if tablas is None or "pedidos" in tablas:
            r = esc("SELECT COUNT(*) n, COALESCE(SUM(monto_total_pedido),0) m FROM pedidos WHERE MONTH(fecha_pedido)=MONTH(NOW()) AND YEAR(fecha_pedido)=YEAR(NOW()) AND status=1") or [{"n": 0, "m": 0}]
            kpi["pedidos_mes"] = r[0]["n"]
            kpi["monto_pedidos_mes"] = float(r[0]["m"])
            r = esc("SELECT COUNT(*) n FROM pedidos WHERE DATE(fecha_pedido)=CURDATE() AND status=1") or [{"n": 0}]
            kpi["pedidos_hoy"] = r[0]["n"]
        if tablas is None or "cuenta_x_cobrar" in tablas:
            r = esc("SELECT COUNT(*) n, COALESCE(SUM(saldo_pendiente),0) m FROM cuenta_x_cobrar WHERE status=1 AND saldo_pendiente>0") or [{"n": 0, "m": 0}]
            kpi["cuentas_cobrar_pendientes"] = r[0]["n"]
            kpi["monto_por_cobrar"] = float(r[0]["m"])
        if tablas is None or "entregas" in tablas:
            # CORRECCION BUG-06: la tabla entregas no tiene status_entrega; el estado esta en
            # id_estado_entrega (1 = Entregado, 2 = En ruta / Por entregar, 3 = Cancelado)
            r = esc("SELECT COUNT(*) n FROM entregas WHERE status = 1 AND id_estado_entrega = 2") or [{"n": 0}]
            kpi["entregas_pendientes"] = r[0]["n"]
        if tablas is None or "promociones" in tablas:
            r = esc("SELECT COUNT(*) n FROM promociones WHERE status=1 AND (fecha_fin IS NULL OR fecha_fin >= CURDATE())") or [{"n": 0}]
            kpi["promociones_activas"] = r[0]["n"]
        conn.close()
        return json.dumps(kpi, indent=2, ensure_ascii=False)
    except Exception as e:
        return f"Error al calcular insights: {str(e)}"


TOOL_MAP = {
    "ejecutar_sql": ejecutar_sql,
    "obtener_insights": obtener_insights,
}

TOOLS_DEFINITION = [
    {
        "name": "ejecutar_sql",
        "description": (
            "Ejecuta una consulta SQL de LECTURA (SELECT, SHOW TABLES, DESCRIBE, EXPLAIN) "
            "sobre la base de datos del negocio 'larence' (base='negocio', por defecto) o sobre "
            "la base de seguridad 'larence_seguridad' (base='seguridad', solo roles administrativos). "
            "Puedes usar joins, subconsultas, funciones de agregación (COUNT, SUM, AVG...) y cualquier "
            "cláusula SELECT válida. NUNCA uses INSERT/UPDATE/DELETE/DROP/ALTER."
        ),
        "parameters": {
            "type": "object",
            "properties": {
                "sql": {
                    "type": "string",
                    "description": "Consulta SQL de lectura completa"
                },
                "base": {
                    "type": "string",
                    "enum": ["negocio", "seguridad"],
                    "description": "'negocio' para la BD del negocio (por defecto); 'seguridad' solo para roles administrativos"
                }
            },
            "required": ["sql"]
        }
    },
    {
        "name": "obtener_insights",
        "description": (
            "Obtiene KPIs/indicadores actuales del negocio (clientes, productos, stock bajo, "
            "pedidos y montos del mes, cuentas por cobrar, entregas pendientes, promociones activas) "
            "para un periodo en días (por defecto 7). Úsalo para responder preguntas de diagnóstico, "
            "recomendaciones, análisis y observaciones del sistema."
        ),
        "parameters": {
            "type": "object",
            "properties": {
                "dias": {
                    "type": "integer",
                    "description": "Número de días considerados para el análisis (1-90)"
                }
            },
            "required": []
        }
    },
]