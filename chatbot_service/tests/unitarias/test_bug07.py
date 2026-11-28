"""Pruebas unitarias de la correccion de BUG-07 (sin MySQL ni Gemini).

Cuando Gemini no puede atender (cuota agotada o servicio saturado), la ruta
/api/v1/chat debe avisar con un codigo de error (503 + Retry-After) y no con un
200 que parezca una respuesta normal. El motor del chat se reemplaza por uno falso.
"""
from fastapi.testclient import TestClient

from app import routes
from app.chat_engine import AsistenteNoDisponible, _segundos_para_reintentar
from app.config import settings
from app.main import app

CLIENTE = TestClient(app)
CABECERA = {"X-API-Key": settings.CHATBOT_API_KEY}
PETICION = {"message": "¿Cuántos productos activos hay?", "user_id": 1, "rol": "Superusuario"}


def test_gemini_sin_cuota_responde_503_con_retry_after(monkeypatch):
    async def sin_cuota(*args, **kwargs):
        raise AsistenteNoDisponible("sin cuota", reintentar_en=20)

    monkeypatch.setattr(routes.chat_engine, "process_message", sin_cuota)
    r = CLIENTE.post("/api/v1/chat", json=PETICION, headers=CABECERA)
    assert r.status_code == 503
    assert r.headers["Retry-After"] == "20"
    assert "response" not in r.json(), "El error no debe viajar como una respuesta normal del asistente"


def test_una_respuesta_normal_sigue_siendo_200(monkeypatch):
    async def normal(*args, **kwargs):
        return "Hay 5 productos activos."

    monkeypatch.setattr(routes.chat_engine, "process_message", normal)
    r = CLIENTE.post("/api/v1/chat", json=PETICION, headers=CABECERA)
    assert r.status_code == 200
    assert r.json()["response"] == "Hay 5 productos activos."


def test_segundos_para_reintentar_usa_el_aviso_de_gemini():
    assert _segundos_para_reintentar("429 ... Please retry in 12.3s.") == 13
    assert _segundos_para_reintentar("503 UNAVAILABLE") == 30
