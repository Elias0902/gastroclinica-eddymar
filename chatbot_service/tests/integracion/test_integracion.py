"""Pruebas de integracion del chatbot de Natys.

Usan la base de datos REAL (MySQL de XAMPP) con las credenciales del .env.
No llaman a Gemini: prueban que las herramientas del asistente y la base
trabajan bien juntas. Solo hacen consultas de lectura.
Requisito: MySQL encendido en XAMPP.
"""
import asyncio
import json

import pymysql
import pytest

from app import tools
from app.config import settings


@pytest.fixture
def db():
    conexion = pymysql.connect(
        host=settings.DB_HOST, user=settings.DB_USER, password=settings.DB_PASSWORD,
        database=settings.DB_NAME, port=settings.DB_PORT,
        cursorclass=pymysql.cursors.DictCursor,
    )
    yield conexion
    conexion.close()


def consultar(db, sql):
    with db.cursor() as cursor:
        cursor.execute(sql)
        return cursor.fetchall()


def test_ejecutar_sql_devuelve_el_dato_real(db):
    # El asistente debe devolver la misma cifra que la base
    esperado = consultar(db, "SELECT COUNT(*) AS total FROM productos WHERE status = 1")[0]["total"]
    respuesta = asyncio.run(tools.ejecutar_sql("SELECT COUNT(*) AS total FROM productos WHERE status = 1"))
    datos = json.loads(respuesta)
    assert datos["total"] == esperado


def test_sentencia_peligrosa_no_toca_la_base(db):
    # El filtro corregido (BUG-05) debe rechazarla y la tabla debe seguir existiendo
    respuesta = asyncio.run(tools.ejecutar_sql("SELECT 1; DROP TABLE clientes"))
    assert respuesta.startswith("❌")
    assert consultar(db, "SHOW TABLES LIKE 'clientes'"), "La tabla clientes ya no existe"


def test_obtener_insights_devuelve_indicadores_validos(db):
    # Los indicadores deben llegar como JSON valido y coincidir con la base
    respuesta = asyncio.run(tools.obtener_insights(7))
    assert not respuesta.startswith("Error"), f"obtener_insights fallo: {respuesta}"
    kpi = json.loads(respuesta)
    clientes = consultar(db, "SELECT COUNT(*) AS n FROM clientes WHERE status = 1")[0]["n"]
    assert kpi["total_clientes"] == clientes
    for clave in ("total_productos", "pedidos_mes", "entregas_pendientes"):
        assert clave in kpi, f"Falta el indicador {clave}"