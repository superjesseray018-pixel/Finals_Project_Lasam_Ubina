# Setup and run script for local demo
# 1) ensures sqlite exists
# 2) clears config/cache
# 3) runs migrations+seed
# 4) starts the dev server

Set-StrictMode -Version Latest

# Determine paths
$ScriptDir = Split-Path -Path $MyInvocation.MyCommand.Definition -Parent
$ProjectRoot = Resolve-Path (Join-Path $ScriptDir "..")

Write-Host "Project root: $ProjectRoot"

# Ensure database file exists in project root
$dbPath = Join-Path $ProjectRoot "database\database.sqlite"
if (-not (Test-Path $dbPath)) {
    New-Item $dbPath -ItemType File | Out-Null
}

Write-Host "Clearing config and cache..."
Push-Location $ProjectRoot
php artisan config:clear
php artisan cache:clear

Write-Host "Running migrations and seeders (fresh)..."
php artisan migrate:fresh --seed --force

Write-Host "Starting dev server on http://localhost:8000"
Start-Process -NoNewWindow -WorkingDirectory $ProjectRoot -FilePath php -ArgumentList "artisan serve --host=0.0.0.0 --port=8000"

Pop-Location
