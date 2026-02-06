@echo off
title Cartup eCommerce Test Runner
color 0A
echo.
echo ========================================
echo    CARTUP ECOMMERCE TEST RUNNER
echo ========================================
echo.

REM Check if running as administrator
net session >nul 2>&1
if %errorLevel% neq 0 (
    echo ERROR: Please run as Administrator
    echo Right-click this file and select "Run as administrator"
    pause
    exit /b 1
)

echo [+] Running as Administrator - OK
echo.

REM Change to project directory
echo [+] Changing to project directory...
cd /d "C:\xampp\htdocs\Cartup Ecommerce Dummy project"
if %errorLevel% neq 0 (
    echo ERROR: Cannot change to project directory
    pause
    exit /b 1
)
echo [+] Project directory set - OK
echo.

REM Check Node.js installation
echo [+] Checking Node.js installation...
node --version >nul 2>&1
if %errorLevel% neq 0 (
    echo ERROR: Node.js is not installed or not in PATH
    echo Please install Node.js from https://nodejs.org/
    pause
    exit /b 1
)
echo [+] Node.js found - OK
echo.

REM Check if node_modules exists
echo [+] Checking dependencies...
if not exist "node_modules" (
    echo [!] Dependencies not found, installing...
    call npm install
    if %errorLevel% neq 0 (
        echo ERROR: Failed to install dependencies
        pause
        exit /b 1
    )
    echo [+] Dependencies installed - OK
) else (
    echo [+] Dependencies found - OK
)
echo.

REM Check PHP server
echo [+] Checking if PHP server is running...
netstat -an | findstr ":8080" >nul 2>&1
if %errorLevel% neq 0 (
    echo [!] PHP server is not running on port 8080
    echo Starting PHP server...
    start "PHP Server" cmd /k "php -S localhost:8080 -t ."
    timeout /t 3 >nul
    echo [+] PHP server started - OK
) else (
    echo [+] PHP server is running - OK
)
echo.

REM Run Playwright tests
echo [+] Starting Playwright tests...
echo [+] This will open a browser window
echo [+] Please wait for tests to complete...
echo.

REM Try different methods to run tests
echo [+] Method 1: Using npm script...
call npm run test:headed
if %errorLevel% equ 0 (
    echo [+] Tests completed successfully!
    goto :results
)

echo [!] Method 1 failed, trying Method 2...
echo [+] Method 2: Using npx directly...
npx playwright test --headed
if %errorLevel% equ 0 (
    echo [+] Tests completed successfully!
    goto :results
)

echo [!] Method 2 failed, trying Method 3...
echo [+] Method 3: Using playwright directly...
if exist "node_modules\.bin\playwright.cmd" (
    call "node_modules\.bin\playwright.cmd" test --headed
) else (
    echo ERROR: Playwright not found
    pause
    exit /b 1
)

:results
echo.
echo ========================================
echo    TEST RESULTS
echo ========================================
echo.
echo [+] Check the following locations:
echo [+] HTML Report: playwright-report\index.html
echo [+] Screenshots: playwright-report\
echo [+] Videos: playwright-report\
echo.
echo [+] Opening test report...
if exist "playwright-report\index.html" (
    start playwright-report\index.html
) else (
    echo [!] No test report found
)
echo.
echo Press any key to exit...
pause >nul
