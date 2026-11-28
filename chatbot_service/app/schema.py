# app/schema.py
"""
Esquema dinámico de la base de datos de NEGOCIO (larence).

Construye la descripción de tablas/columnas reales (SHOW TABLES + DESCRIBE)
y la inyecta en el system prompt del modelo, para que la IA "lea" la BD y
genere SQL correcto sin depender de un esquema estático desactualizado.
"""
import re
from typing import List

import pymysql
from app.config import settings

# Tablas de solo-lectura del sistema que NO se exponen en el esquema
# (no aportan nada a la IA y ensucian el prompt).
_EXCLUIDAS = {
    "bitacora",
    "bitacora_detalles",
    "log_errores",
    "opciones_swal",
}

_TABLA_OK = re.compile(r"^[a-zA-Z_][a-zA-Z0-9_]*$")


def _listar_tablas(conn) -> List[str]:
    with conn.cursor() as cur:
        cur.execute("SHOW TABLES")
        rows = cur.fetchall()
    tablas = []
    for r in rows:
        for v in r.values():
            if isinstance(v, str) and _TABLA_OK.match(v) and v.lower() not in _EXCLUIDAS:
                tablas.append(v)
    return sorted(tablas)


def construir_esquema(max_chars: int = 16000) -> str:
    """Devuelve el texto del esquema completo de la BD de negocio."""
    try:
        conn = pymysql.connect(
            host=settings.DB_HOST,
            user=settings.DB_USER,
            password=settings.DB_PASSWORD,
            database=settings.DB_NAME,
            port=settings.DB_PORT,
            cursorclass=pymysql.cursors.DictCursor,
        )
    except Exception as e:
        return "ERROR: no se pudo leer el esquema de la BD (" + str(e) + ")"

    lineas: List[str] = []
    try:
        with conn:
            tablas = _listar_tablas(conn)
            for t in tablas:
                with conn.cursor() as cur:
                    cur.execute("DESCRIBE `" + t + "`")
                    cols = cur.fetchall() or []
                partes = []
                for c in cols:
                    col = c.get("Field")
                    tipo = c.get("Type")
                    parte = str(col) + " (" + str(tipo) + ")"
                    if c.get("Key") == "PRI":
                        parte += " PK"
                    elif c.get("Key") == "MUL":
                        parte += " FK"
                    partes.append(parte)
                lineas.append("- **" + t + "**: " + ", ".join(partes))

    except Exception as e:
        return "ERROR leyendo esquema: " + str(e)
    finally:
        try:
            conn.close()
        except Exception:
            pass

    texto = "\n".join(lineas)
    if len(texto) > max_chars:
        texto = texto[:max_chars] + "\n# (esquema truncado)"
    return texto


SCHEMA_NEGOCIO = construir_esquema()