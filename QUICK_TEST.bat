@echo off
echo Starting quick test...
cd /d "C:\xampp\htdocs\Cartup Ecommerce Dummy project"

echo Current directory: %CD%
echo.

echo Checking if Node.js works...
node --version
echo.

echo Checking if npm works...
npm --version
echo.

echo Checking if playwright is installed...
npx playwright --version
echo.

echo Trying to run tests...
npx playwright test --headed --project=chromium

echo.
echo If tests don't start, check:
echo 1. Is PHP server running on port 8080?
echo 2. Are you in the correct directory?
echo 3. Are test files present?
echo.
pause
