"""Prueba de humo del chatbot de Natys.

Revision rapida de que el asistente "enciende" antes de las pruebas largas.
Requisitos: MySQL encendido y el microservicio corriendo en el puerto 5000.
No llama a Gemini.
"""
import httpx
import pymysql

from app.config import settings

URL = "http://127.0.0.1:5000/api/v1"


def test_el_servicio_responde():
    r = httpx.get(f"{URL}/health", timeout=5)
    assert r.status_code == 200, "El chatbot no responde: revisa que este encendido"
    assert r.json() == {"status": "ok", "service": "chatbot"}


def test_la_configuracion_esta_cargada():
    assert settings.GEMINI_API_KEY, "Falta GEMINI_API_KEY en el archivo .env"
    assert settings.CHATBOT_API_KEY, "Falta CHATBOT_API_KEY en el archivo .env"


def test_conecta_a_la_base_del_negocio():
    conexion = pymysql.connect(host=settings.DB_HOST, user=settings.DB_USER,
                               password=settings.DB_PASSWORD, database=settings.DB_NAME,
                               port=settings.DB_PORT, connect_timeout=5)
    with conexion.cursor() as cursor:
        cursor.execute("SELECT 1")
        assert cursor.fetchone()[0] == 1
    conexion.close()


def test_conecta_a_la_base_de_memoria():
    conexion = pymysql.connect(host=settings.DB_HOST_SECURITY, user=settings.DB_USER_SECURITY,
                               password=settings.DB_PASSWORD_SECURITY, database=settings.DB_NAME_SECURITY,
                               port=settings.DB_PORT_SECURITY, connect_timeout=5)
    with conexion.cursor() as cursor:
        cursor.execute("SHOW TABLES LIKE 'conversaciones_ia'")
        assert cursor.fetchone(), "No existe la tabla conversaciones_ia (memoria del asistente)"
    conexion.close()


def test_la_ruta_del_chat_existe_y_pide_clave():
    # Sin clave debe rechazar (403), no dar 404 ni 500
    r = httpx.post(f"{URL}/chat", json={"message": "hola", "user_id": 1}, timeout=5)
    assert r.status_code == 403