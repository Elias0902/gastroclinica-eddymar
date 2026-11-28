@echo off
title Natys Asistente — Microservicio Python
cd /d "%~dp0"

echo ============================================
echo   Natys Asistente - Iniciando servidor...
echo ============================================

REM Verificar si existe entorno virtual
if not exist venv (
    echo [INFO] Creando entorno virtual...
    python -m venv venv
)

REM Activar entorno virtual
call venv\Scripts\activate.bat

REM Instalar dependencias si faltan
echo [INFO] Verificando dependencias...
pip install -r requirements.txt --quiet

REM Iniciar servidor FastAPI
echo [OK] Iniciando en http://localhost:5000
echo [OK] Presiona Ctrl+C para detener
echo.
python -m uvicorn app.main:app --host 0.0.0.0 --port 5000 --reload

pause