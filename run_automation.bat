@echo off
echo ========================================
echo Cartup eCommerce Automation Setup
echo ========================================
echo.

echo [1] Installing dependencies...
call npm install

echo.
echo [2] Starting PHP server...
start "PHP Server" /min php -S localhost:8080 -t .

echo.
echo [3] Waiting for server to start...
timeout /t 3

echo.
echo [4] Running Playwright tests...
call npm run test:headed

echo.
echo ========================================
echo Automation complete!
echo Check playwright-report/index.html for results
echo ========================================
pause
