@echo off
title Cartup eCommerce - Install and Test
color 0A
echo.
echo ========================================
echo    INSTALLING DEPENDENCIES
echo ========================================
echo.

REM Change to project directory
cd /d "C:\xampp\htdocs\Cartup Ecommerce Dummy project"

echo [1] Installing npm dependencies...
call npm install
if %errorLevel% neq 0 (
    echo [ERROR] npm install failed!
    echo Check your internet connection and try again.
    pause
    exit /b 1
)
echo [OK] Dependencies installed successfully!
echo.

echo [2] Installing Playwright browsers...
call npx playwright install
if %errorLevel% neq 0 (
    echo [ERROR] Playwright installation failed!
    pause
    exit /b 1
)
echo [OK] Playwright browsers installed!
echo.

echo.
echo ========================================
echo    RUNNING TESTS
echo ========================================
echo.

echo [3] Starting PHP server...
start "PHP Server" cmd /k "php -S localhost:8080 -t ."
timeout /t 3 >nul
echo [OK] PHP server started on port 8080
echo.

echo [4] Running Playwright tests...
call npx playwright test --headed
if %errorLevel% neq 0 (
    echo [ERROR] Tests failed!
    echo Check the test output for details.
) else (
    echo [OK] Tests completed successfully!
)

echo.
echo ========================================
echo    TEST RESULTS
echo ========================================
echo.
echo [+] HTML Report: playwright-report\index.html
echo [+] Screenshots: playwright-report\
echo [+] Videos: playwright-report\
echo.

if exist "playwright-report\index.html" (
    echo [+] Opening test report...
    start playwright-report\index.html
) else (
    echo [!] No test report found
)

echo.
echo Press any key to exit...
pause >nul
