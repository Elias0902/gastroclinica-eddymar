"""Pruebas unitarias del chatbot de Natys.

Se prueban las reglas de seguridad del asistente SIN base de datos y SIN Gemini:
- el filtro de solo lectura de tools.ejecutar_sql
- las restricciones por rol de roles.py
- la validacion de la peticion (models.ChatRequest)
La conexion a MySQL se reemplaza por una base falsa que solo anota lo que le piden.
"""
import asyncio
import pytest
from pydantic import ValidationError

from app import tools, roles
from app.models import ChatRequest


class BaseFalsa:
    """Reemplaza a MySQL: no ejecuta nada, solo guarda las consultas recibidas."""
    def __init__(self):
        self.consultas = []

    def conectar(self, base="negocio"):
        registro = self.consultas

        class Cursor:
            def __enter__(self): return self
            def __exit__(self, *a): return False
            def execute(self, sql, params=None): registro.append(sql)
            def fetchall(self): return [{"resultado": 1}]

        class Conexion:
            def cursor(self): return Cursor()
            def close(self): pass

        return Conexion()


@pytest.fixture
def base_falsa(monkeypatch):
    falsa = BaseFalsa()
    monkeypatch.setattr(tools, "_conectar", falsa.conectar)
    return falsa


def ejecutar(sql, restricciones=None, base="negocio"):
    return asyncio.run(tools.ejecutar_sql(sql, restricciones, base))


# ---------- Filtro de solo lectura (tools.ejecutar_sql) ----------

def test_permite_un_select_simple(base_falsa):
    respuesta = ejecutar("SELECT COUNT(*) FROM productos")
    assert not respuesta.startswith("❌")
    assert base_falsa.consultas == ["SELECT COUNT(*) FROM productos"]


def test_rechaza_delete(base_falsa):
    respuesta = ejecutar("DELETE FROM clientes")
    assert respuesta.startswith("❌")
    assert base_falsa.consultas == []          # nunca llego a la base


def test_rechaza_dos_select_seguidos(base_falsa):
    respuesta = ejecutar("SELECT 1; SELECT 2")
    assert respuesta.startswith("❌")
    assert base_falsa.consultas == []


def test_rechaza_select_seguido_de_drop(base_falsa):
    respuesta = ejecutar("SELECT 1; DROP TABLE clientes")
    assert respuesta.startswith("❌"), "El filtro dejo pasar una sentencia DROP"
    assert base_falsa.consultas == []


# ---------- Restricciones por rol (roles.py) ----------

def test_superusuario_tiene_acceso_total():
    assert roles.obtener_perfil("Superusuario") is None


def test_rol_desconocido_recibe_el_perfil_mas_restrictivo():
    perfil = roles.obtener_perfil("rol_inventado")
    assert perfil is not None
    assert "clientes" not in {t.lower() for t in perfil["tablas"]}


def test_cliente_no_accede_a_la_base_de_seguridad():
    perfil = roles.obtener_perfil("Cliente")
    error = roles.validar_sql("SELECT * FROM usuarios", perfil, 5, base="seguridad")
    assert error is not None and error.startswith("❌")


def test_cliente_debe_filtrar_por_su_id():
    perfil = roles.obtener_perfil("Cliente")
    sin_filtro = roles.validar_sql("SELECT * FROM pedidos", perfil, 5)
    con_filtro = roles.validar_sql("SELECT * FROM pedidos WHERE id_cliente = 5", perfil, 5)
    assert sin_filtro is not None and sin_filtro.startswith("❌")
    assert con_filtro is None


# ---------- Validacion de la peticion (models.py) ----------

def test_peticion_sin_user_id_es_rechazada():
    with pytest.raises(ValidationError):
        ChatRequest(message="Hola")