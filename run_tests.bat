@echo off
echo Starting Playwright Tests...
echo.

REM Change to project directory
cd /d "C:\xampp\htdocs\Cartup Ecommerce Dummy project"

REM Check if node_modules exists
if not exist "node_modules" (
    echo Installing dependencies first...
    call npm install
    echo.
)

REM Run tests with visible browser
echo Running tests in headed mode...
call npm run test:headed

echo.
echo Test completed! Check the playwright-report folder for results.
pause
