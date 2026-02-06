@echo off
echo Fixing PowerShell Execution Policy...
echo.

REM Set execution policy for current session only
powershell -Command "Set-ExecutionPolicy -ExecutionPolicy RemoteSigned -Scope Process"

echo PowerShell execution policy fixed for this session.
echo Now you can run: npx playwright test --headed
echo.
pause
