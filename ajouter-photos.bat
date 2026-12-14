@echo off
cd /d "%~dp0"
title Ajout des photos produits

set "PHP="
for /d %%D in ("C:\wamp64\bin\php\php*" "C:\wamp\bin\php\php*") do if exist "%%D\php.exe" set "PHP=%%D\php.exe"

if not defined PHP (
  echo.
  echo PHP est introuvable. Verifiez que WAMP est installe dans C:\wamp64 ou C:\wamp.
  echo.
  pause
  exit /b 1
)

if not exist app\config.php (
  echo Lancez d'abord demarrer.bat une fois, puis recommencez.
  echo.
  pause
  exit /b 1
)

"%PHP%" bin\seed-produits.php
"%PHP%" bin\seed-photos.php
echo.
pause
