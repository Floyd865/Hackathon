# setup-dev.ps1 — Minimal Windows dev setup helper
# Usage: Open PowerShell in the project root and run: .\scripts\setup-dev.ps1

function Test-Command { param($cmd) try { & $cmd > $null 2>&1; return $true } catch { return $false } }

Write-Host "== Dev setup helper =="

# Check Node
if (-not (Test-Command "node -v")) {
    Write-Host "Node.js is not found on your PATH." -ForegroundColor Yellow
    Write-Host "Please install Node.js (recommended LTS): https://nodejs.org/en/download/ or use nvm-windows: https://github.com/coreybutler/nvm-windows" -ForegroundColor Cyan
    exit 1
}

Write-Host "Node found: $(node -v)" -ForegroundColor Green
Write-Host "npm found: $(npm -v)" -ForegroundColor Green

# Install npm deps
if (Test-Path "package-lock.json") {
    Write-Host "Running npm ci..."
    npm ci
} else {
    Write-Host "Running npm install..."
    npm install
}

# Build assets (dev server or production build)
Write-Host "Would you like to start the dev server (vite) or build for production? (dev/build)" -ForegroundColor Cyan
$choice = Read-Host "Enter 'dev' or 'build'"
if ($choice -eq 'dev') {
    Write-Host "Starting dev server (npm run dev) — keep this terminal open to serve live assets..." -ForegroundColor Green
    npm run dev
} else {
    Write-Host "Running production build (npm run build)" -ForegroundColor Green
    npm run build
}

Write-Host "If needed, ensure Laravel app env is set: copy .env.example to .env, run 'php artisan key:generate', create database/database.sqlite and run 'php artisan migrate'" -ForegroundColor Cyan
Write-Host "Done." -ForegroundColor Green
