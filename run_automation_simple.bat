@echo off
echo ========================================
echo Cartup eCommerce Automation
echo ========================================
echo.

echo [1] Checking if Node.js is installed...
node --version
if %errorlevel% neq 0 (
    echo ERROR: Node.js is not installed or not in PATH
    echo Please install Node.js from https://nodejs.org/
    pause
    exit /b
)

echo Node.js found!
echo.

echo [2] Installing Playwright...
call npx playwright install

echo.
echo [3] Starting PHP server...
start "PHP Server" /min php -S localhost:8080 -t .

echo.
echo [4] Running tests...
call npx playwright test --headed --project=chromium

echo.
echo ========================================
echo Automation complete!
echo ========================================
pause
