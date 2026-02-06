# PowerShell version of automation script
Write-Host "========================================" -ForegroundColor Cyan
Write-Host "Cartup eCommerce Automation" -ForegroundColor Cyan
Write-Host "========================================" -ForegroundColor Cyan
Write-Host ""

# Check Node.js
Write-Host "[1] Checking if Node.js is installed..." -ForegroundColor Yellow
try {
    $nodeVersion = node --version
    Write-Host "Node.js found: $nodeVersion" -ForegroundColor Green
} catch {
    Write-Host "ERROR: Node.js is not installed" -ForegroundColor Red
    Write-Host "Please install Node.js from https://nodejs.org/" -ForegroundColor Red
    Read-Host "Press Enter to exit"
    exit
}

# Install Playwright
Write-Host "[2] Installing Playwright..." -ForegroundColor Yellow
npx playwright install

# Start PHP server
Write-Host "[3] Starting PHP server..." -ForegroundColor Yellow
Start-Process -WindowStyle Minimized -FilePath "php" -ArgumentList "-S", "localhost:8080", "-t", "."

# Wait for server
Write-Host "[4] Waiting for server to start..." -ForegroundColor Yellow
Start-Sleep -Seconds 3

# Run tests
Write-Host "[5] Running tests..." -ForegroundColor Yellow
npx playwright test --headed --project=chromium

Write-Host ""
Write-Host "========================================" -ForegroundColor Cyan
Write-Host "Automation complete!" -ForegroundColor Green
Write-Host "Check playwright-report/index.html for results" -ForegroundColor Cyan
Write-Host "========================================" -ForegroundColor Cyan
Read-Host "Press Enter to exit"
