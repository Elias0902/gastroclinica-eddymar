"""Prueba de rendimiento del chatbot de Natys (Locust).

Dos tipos de usuarios virtuales:
- UsuarioEstado: muchos usuarios consultando /health (no gasta Gemini).
- UsuarioChat: UN solo usuario que pregunta al asistente cada 15 segundos,
  para medir el tiempo de respuesta real sin agotar la cuota de Gemini.
Requisito: microservicio corriendo en http://127.0.0.1:5000
"""
import os

from dotenv import load_dotenv
from locust import HttpUser, between, constant, task

load_dotenv()
CLAVE = os.getenv("CHATBOT_API_KEY", "")


def _validar(r):
    """Marca como fallo toda respuesta que no sea una respuesta real y rapida del asistente.

    Antes de la correccion de BUG-07 el servicio respondia 200 OK con un mensaje de
    disculpa (empieza por el emoji de la cara triste) cuando Gemini no tenia cuota.
    Ahora debe responder 503 enseguida; ese 503 se cuenta como fallo para que se vea
    en el reporte, con un mensaje propio.
    """
    if r.status_code == 503:
        r.failure("503: Gemini sin cuota o saturado (error informado correctamente)")
        return
    if r.status_code != 200:
        r.failure(f"Codigo {r.status_code}")
        return
    texto = r.json().get("response", "")
    if not texto:
        r.failure("Respuesta vacia")
    elif texto.startswith("\U0001F614"):
        r.failure("Respuesta de disculpa con 200 OK (BUG-07)")
    elif r.elapsed.total_seconds() > 15:
        r.failure("Respuesta real pero con mas de 15 s de espera")


class UsuarioEstado(HttpUser):
    weight = 10
    wait_time = between(1, 3)

    @task
    def consultar_estado(self):
        self.client.get("/api/v1/health", name="GET /health")


class UsuarioChat(HttpUser):
    fixed_count = 1               # siempre un solo usuario de chat
    wait_time = constant(15)      # una pregunta cada 15 segundos

    @task
    def preguntar(self):
        with self.client.post(
            "/api/v1/chat",
            json={"message": "¿Cuántos productos activos hay?", "user_id": 1, "rol": "Superusuario"},
            headers={"X-API-Key": CLAVE},
            name="POST /chat (Gemini)",
            timeout=90,
            catch_response=True,
        ) as r:
            _validar(r)


class UsuarioChatConcurrente(HttpUser):
    """RD-02: varios usuarios preguntando al asistente a la vez.

    Se ejecuta aparte:  locust -f tests/rendimiento/locustfile.py UsuarioChatConcurrente
    """
    host = "http://127.0.0.1:5000"
    wait_time = between(3, 6)

    @task
    def preguntar(self):
        with self.client.post(
            "/api/v1/chat",
            json={"message": "\u00bfCu\u00e1ntos productos activos hay?", "user_id": 1, "rol": "Superusuario"},
            headers={"X-API-Key": CLAVE},
            name="POST /chat (concurrente)",
            timeout=90,
            catch_response=True,
        ) as r:
            _validar(r)
