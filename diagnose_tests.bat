@echo off
echo ========================================
echo    DIAGNOSTIC TOOL
echo ========================================
echo.

cd /d "C:\xampp\htdocs\Cartup Ecommerce Dummy project"

echo [1] Checking current directory...
echo Current: %CD%
echo.

echo [2] Listing files in current directory...
dir /b
echo.

echo [3] Checking if test files exist...
if exist "tests\ecommerce.spec.js" (
    echo [OK] Test file exists
) else (
    echo [ERROR] Test file missing!
)

if exist "package.json" (
    echo [OK] package.json exists
) else (
    echo [ERROR] package.json missing!
)

if exist "playwright.config.js" (
    echo [OK] playwright.config.js exists
) else (
    echo [ERROR] Config file missing!
)

echo.
echo [4] Checking node_modules...
if exist "node_modules" (
    echo [OK] node_modules exists
    dir "node_modules\.bin" | findstr playwright
) else (
    echo [ERROR] node_modules missing!
    echo Run: npm install
)

echo.
echo [5] Testing basic commands...
echo Testing node...
node -e "console.log('Node.js works!')"
echo.

echo Testing npm...
npm --version
echo.

echo Testing npx...
npx --version
echo.

echo Testing playwright...
npx playwright --version
echo.

echo.
echo [6] Manual test command...
echo Run this command manually:
echo npx playwright test --headed --project=chromium
echo.
pause
