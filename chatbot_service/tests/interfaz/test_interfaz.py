"""Prueba de interfaz del chatbot de Natys (Playwright).

Un robot abre Natys en el navegador con una sesion ya iniciada (sesion.json),
abre el asistente, escribe una pregunta y verifica que la respuesta aparezca
en pantalla.
Requisitos: Apache, MySQL y el microservicio del chatbot encendidos, y el
archivo sesion.json grabado con:
  python -m playwright codegen --save-storage=tests\\interfaz\\sesion.json http://localhost/natys-larence/
"""
import re
from pathlib import Path

import pytest
from playwright.sync_api import expect

CARPETA = Path(__file__).parent
SESION = CARPETA / "sesion.json"
URL = "http://localhost/natys-larence/index.php?url=dashboard"


@pytest.fixture
def pagina(browser):
    if not SESION.exists():
        pytest.skip("Falta sesion.json: grabala con playwright codegen --save-storage")
    contexto = browser.new_context(storage_state=str(SESION))
    page = contexto.new_page()
    yield page
    contexto.close()


def test_el_asistente_responde_desde_la_pantalla(pagina):
    # 1. Entrar al sistema con la sesion guardada
    pagina.goto(URL)
    assert "autenticator" not in pagina.url, "La sesion guardada expiro: vuelve a grabarla"

    # 2. Cerrar el aviso del dashboard si aparece
    cerrar = pagina.get_by_role("button", name="Close")
    if cerrar.is_visible():
        cerrar.click()

    # 3. Abrir el asistente y escribir la pregunta
    pagina.get_by_role("button", name="Abrir asistente Natys").click()
    caja = pagina.get_by_role("textbox", name="Escribe tu consulta...")
    expect(caja).to_be_visible()
    caja.fill("¿Cuántos productos activos hay?")

    # 4. Enviar y esperar la respuesta del servidor (Gemini puede tardar)
    with pagina.expect_response(
        lambda r: r.request.method == "POST" and r.request.resource_type in ("fetch", "xhr"),
        timeout=60000,
    ) as info:
        pagina.get_by_role("button", name="Enviar").click()
    assert info.value.ok, f"El servidor respondio con codigo {info.value.status}"

    # 5. Verificar que la respuesta (una cifra de productos) aparece en pantalla
    respuesta = pagina.get_by_text(re.compile(r"\d+\s*productos?", re.I))
    expect(respuesta.first).to_be_visible(timeout=15000)

    # 6. Guardar captura como evidencia
    pagina.screenshot(path=str(CARPETA / "ui01_resultado.png"))