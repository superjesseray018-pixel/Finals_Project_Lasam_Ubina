# Run-local helper: checks Docker daemon and runs docker-compose up --build
# Usage: Open PowerShell and run: .\run-local.ps1

try {
    docker info > $null 2>&1
    if ($LASTEXITCODE -ne 0) {
        Write-Host "Docker daemon is not responding. Please start Docker Desktop and try again." -ForegroundColor Yellow
        exit 1
    }
} catch {
    Write-Host "Docker does not appear to be installed or not on PATH. Please install/start Docker Desktop." -ForegroundColor Red
    exit 1
}

Write-Host "Docker daemon is running. Starting containers..." -ForegroundColor Green
docker-compose up --build
