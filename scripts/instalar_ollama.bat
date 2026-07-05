@echo off
setlocal EnableExtensions

set "MODEL=gemma3:1b"
set "OLLAMA_EXE=ollama"

echo ===============================================
echo  Instalador de Ollama - Oraculo Local
echo ===============================================
echo.

where ollama >nul 2>nul
if %ERRORLEVEL% EQU 0 (
    echo Ollama ya esta instalado.
    goto pull_model
)

if exist "%LOCALAPPDATA%\Programs\Ollama\ollama.exe" (
    set "OLLAMA_EXE=%LOCALAPPDATA%\Programs\Ollama\ollama.exe"
    echo Ollama fue encontrado en: %OLLAMA_EXE%
    goto pull_model
)

echo Ollama no fue encontrado en este equipo.
echo.

where winget >nul 2>nul
if %ERRORLEVEL% NEQ 0 (
    echo No se encontro winget para instalar automaticamente.
    echo Se abrira la pagina oficial de Ollama para instalarlo manualmente.
    start "" "https://ollama.com/download"
    echo.
    echo Despues de instalar Ollama, vuelve a ejecutar este archivo.
    pause
    exit /b 1
)

echo Instalando Ollama con winget...
winget install --id Ollama.Ollama -e --source winget --accept-source-agreements --accept-package-agreements

if %ERRORLEVEL% NEQ 0 (
    echo.
    echo No se pudo completar la instalacion automatica con winget.
    echo Se abrira la pagina oficial de Ollama para instalarlo manualmente.
    start "" "https://ollama.com/download"
    pause
    exit /b 1
)

if exist "%LOCALAPPDATA%\Programs\Ollama\ollama.exe" (
    set "OLLAMA_EXE=%LOCALAPPDATA%\Programs\Ollama\ollama.exe"
) else (
    where ollama >nul 2>nul
    if %ERRORLEVEL% EQU 0 (
        set "OLLAMA_EXE=ollama"
    ) else (
        echo.
        echo Ollama se instalo, pero la consola aun no lo encuentra en PATH.
        echo Cierra y vuelve a abrir la terminal, luego ejecuta:
        echo ollama pull %MODEL%
        pause
        exit /b 0
    )
)

:pull_model
echo.
echo Descargando/verificando modelo %MODEL%...
"%OLLAMA_EXE%" pull %MODEL%

if %ERRORLEVEL% NEQ 0 (
    echo.
    echo No se pudo descargar el modelo %MODEL%.
    echo Verifica tu conexion o ejecuta manualmente:
    echo ollama pull %MODEL%
    pause
    exit /b 1
)

echo.
echo Ollama esta listo para Oraculo Local.
echo Modelo configurado sugerido en .env:
echo OLLAMA_MODEL=%MODEL%
echo.
echo Para iniciar el servicio manualmente puedes usar:
echo ollama serve
echo.
pause
exit /b 0
