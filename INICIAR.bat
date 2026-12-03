@echo off
chcp 65001 >nul
cd /d "%~dp0"
set "PATA_PHP=C:\xampp\php\php.exe"
if not exist "%PATA_PHP%" (
    echo PHP nao encontrado em C:\xampp\php\php.exe.
    echo Instale o XAMPP ou ajuste o caminho PATA_PHP neste arquivo.
    pause
    exit /b 1
)
echo.
echo PATA AMIGA - servidor local
echo Site: http://localhost:8000
echo Painel: http://localhost:8000/admin/
echo Deixe esta janela aberta. Para encerrar, pressione Ctrl+C.
echo.
"%PATA_PHP%" -S localhost:8000 -t . router.php
pause
