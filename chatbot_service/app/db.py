# app/db.py
import pymysql
from app.config import settings


def get_db_connection():
    """Conexion a la base de datos de NEGOCIO (productos, pedidos, clientes...)."""
    return pymysql.connect(
        host=settings.DB_HOST,
        user=settings.DB_USER,
        password=settings.DB_PASSWORD,
        database=settings.DB_NAME,
        port=settings.DB_PORT,
        cursorclass=pymysql.cursors.DictCursor
    )


def get_security_connection():
    """Conexion a la base de datos de SEGURIDAD (memoria de la IA:
    conversaciones_ia y mensajes_ia). Se mantiene separada del negocio para
    que el historial sea un registro independiente y auditable."""
    return pymysql.connect(
        host=settings.DB_HOST_SECURITY,
        user=settings.DB_USER_SECURITY,
        password=settings.DB_PASSWORD_SECURITY,
        database=settings.DB_NAME_SECURITY,
        port=settings.DB_PORT_SECURITY,
        cursorclass=pymysql.cursors.DictCursor
    )


async def ejecutar_consulta(sql: str, params: tuple = ()):
    """Ejecuta una consulta SQL y retorna los resultados (solo SELECT)."""
    with get_db_connection() as conn:
        with conn.cursor() as cursor:
            cursor.execute(sql, params)
            return cursor.fetchall()
