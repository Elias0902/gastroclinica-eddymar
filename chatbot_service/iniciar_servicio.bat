@echo off
rem Inicia el microservicio del chatbot (Python/FastAPI) en segundo plano.
cd /d "%~dp0"
if not exist ".venv\Scripts\python.exe" (
  echo ERROR: no existe .venv. Ejecuta: py -3 -m venv .venv
  exit /b 1
)
echo Iniciando el microservicio del chatbot en http://127.0.0.1:5000 ...
echo (log: %~dp0log_servicio.txt)
start "NatysIA" /min cmd /c ""%~dp0.venv\Scripts\python.exe" -m uvicorn app.main:app --host 127.0.0.1 --port 5000 >> "%~dp0log_servicio.txt" 2>&1" <nul
timeout /t 4 >nul
netstat -ano | findstr ":5000.*LISTENING" >nul && echo OK: escuchando en 127.0.0.1:5000 || echo AVISO: no detecta el puerto; revisa log_servicio.txt