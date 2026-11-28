"""Prueba de aceptacion del chatbot de Natys (Pytest + Selenium).

Historia de usuario:
  Como usuario del sistema Natys,
  quiero preguntarle al asistente cuantos productos activos hay,
  para obtener ese dato sin buscarlo manualmente en el inventario.

Criterios de aceptacion:
  Dado que inicie sesion y abri el asistente
  Cuando pregunto "¿Cuántos productos activos hay?"
  Entonces el asistente responde en pantalla con una respuesta real
        (no un mensaje de error o de disculpa)
  Y la cifra que muestra es la misma que hay en la base de datos.

Requisitos: Apache, MySQL y el microservicio del chatbot encendidos, Google
Chrome instalado y tests/interfaz/sesion.json vigente (se reutiliza la cookie
PHPSESSID grabada para UI-01). Se ejecuta desde la carpeta chatbot_service:
  python -m pytest tests\\aceptacion -v -s
"""
import json
import re
import time
from pathlib import Path

import pymysql
import pytest
from selenium import webdriver
from selenium.common.exceptions import ElementClickInterceptedException
from selenium.webdriver.common.by import By
from selenium.webdriver.common.keys import Keys
from selenium.webdriver.support.ui import WebDriverWait

from app.config import settings

CARPETA = Path(__file__).parent
SESION = CARPETA.parent / "interfaz" / "sesion.json"
BASE = "http://localhost/natys-larence/"
DASHBOARD = BASE + "index.php?url=dashboard"
PREGUNTA = "¿Cuántos productos activos hay?"
DISCULPA = "\U0001F614"  # cara triste con la que empiezan los mensajes de error
# El asistente de IA dice "5 productos activos"; el motor PHP de respaldo (cuando el servicio
# de IA responde 503) dice "Total productos: 5". La historia de usuario vale para ambos.
CIFRA = re.compile(r"(\d+)\s*productos?|productos(?: activos)?\s*:\s*(\d+)", re.I)


def _cifras(texto):
    return [int(a or b) for a, b in CIFRA.findall(texto)]


def productos_activos_en_la_base():
    conexion = pymysql.connect(host=settings.DB_HOST, user=settings.DB_USER, password=settings.DB_PASSWORD,
                               database=settings.DB_NAME, port=settings.DB_PORT)
    with conexion.cursor() as cursor:
        cursor.execute("SELECT COUNT(*) FROM productos WHERE status = 1")
        total = cursor.fetchone()[0]
    conexion.close()
    return total


def _por_nombre(nombre, etiqueta="*"):
    """Busca un control por su nombre accesible (aria-label, title, placeholder o texto)."""
    return (
        f"//{etiqueta}[@aria-label='{nombre}' or @title='{nombre}' "
        f"or @placeholder='{nombre}' or normalize-space()='{nombre}']"
    )


def _texto_pantalla(driver):
    return driver.find_element(By.TAG_NAME, "body").text


def _cerrar_avisos(driver):
    """Cierra el aviso del dashboard si aparece (el usuario lo cerraria antes de usar el asistente)."""
    limite = time.time() + 6
    while time.time() < limite:
        for cerrar in driver.find_elements(By.XPATH, _por_nombre("Close", "button")):
            if cerrar.is_displayed():
                cerrar.click()
                time.sleep(0.5)
                return
        time.sleep(0.5)
    driver.find_element(By.TAG_NAME, "body").send_keys(Keys.ESCAPE)  # por si el aviso se cierra con Esc


def _abrir_asistente(driver, espera):
    boton = espera.until(lambda d: d.find_element(By.XPATH, _por_nombre("Abrir asistente Natys")))
    try:
        boton.click()
    except ElementClickInterceptedException:
        driver.save_screenshot(str(CARPETA / "ac01_bloqueado.png"))  # evidencia de que lo tapa
        driver.find_element(By.TAG_NAME, "body").send_keys(Keys.ESCAPE)
        time.sleep(1)
        boton.click()


@pytest.fixture
def navegador():
    if not SESION.exists():
        pytest.skip("Falta tests/interfaz/sesion.json (se graba con playwright codegen)")
    cookies = json.loads(SESION.read_text(encoding="utf-8")).get("cookies", [])
    sesion = next((c["value"] for c in cookies if c["name"] == "PHPSESSID"), None)
    if not sesion:
        pytest.skip("sesion.json no tiene la cookie PHPSESSID")

    opciones = webdriver.ChromeOptions()
    opciones.add_argument("--window-size=1400,900")
    driver = webdriver.Chrome(options=opciones)
    driver.get(BASE)  # hay que visitar el dominio antes de agregar la cookie
    driver.add_cookie({"name": "PHPSESSID", "value": sesion, "path": "/"})
    yield driver
    driver.quit()


def test_el_usuario_obtiene_la_cantidad_correcta_de_productos(navegador):
    espera = WebDriverWait(navegador, 20)

    # Dado que inicie sesion y abri el asistente
    navegador.get(DASHBOARD)
    assert "autenticator" not in navegador.current_url, "La sesion guardada expiro: vuelve a grabarla"
    _cerrar_avisos(navegador)
    _abrir_asistente(navegador, espera)

    # Cuando pregunto cuantos productos activos hay
    caja = espera.until(lambda d: d.find_element(By.XPATH, _por_nombre("Escribe tu consulta...")))
    caja.send_keys(PREGUNTA)
    antes = len(_cifras(_texto_pantalla(navegador)))  # cifras que ya habia en pantalla
    navegador.find_element(By.XPATH, _por_nombre("Enviar", "button")).click()

    # Entonces el asistente responde en pantalla (Gemini puede tardar)
    def hay_respuesta(d):
        texto = _texto_pantalla(d)
        return DISCULPA in texto or len(_cifras(texto)) > antes

    try:
        WebDriverWait(navegador, 90).until(hay_respuesta)
    except Exception:
        navegador.save_screenshot(str(CARPETA / "ac01_sin_respuesta.png"))  # evidencia de lo que se veia
        raise
    texto = _texto_pantalla(navegador)
    navegador.save_screenshot(str(CARPETA / "ac01_resultado.png"))
    assert DISCULPA not in texto, "El asistente respondio con un mensaje de error (Gemini sin cuota o falla interna)"

    # Y la cifra es la misma que hay en la base de datos
    cifra = _cifras(texto)[-1]
    esperado = productos_activos_en_la_base()
    assert cifra == esperado, f"El asistente dijo {cifra} productos, pero en la base hay {esperado}"
