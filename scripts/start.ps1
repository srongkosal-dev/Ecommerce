# Starts Khmer Spot Shop locally. The first run installs everything it needs;
# later runs start in a few seconds. Close the window to stop the shop.
param([switch]$NoBrowser, [int]$Port = 8000)

$ErrorActionPreference = 'Stop'
Set-Location (Split-Path $PSScriptRoot -Parent)
$Host.UI.RawUI.WindowTitle = 'Khmer Spot Shop'

function Write-Step($message) { Write-Host "`n>> $message" -ForegroundColor Cyan }
function Stop-WithError($message) { Write-Host "`n$message" -ForegroundColor Red; exit 1 }
function Assert-Tool($name, $url) {
    if (-not (Get-Command $name -ErrorAction SilentlyContinue)) {
        Stop-WithError "$name is not installed. Install it from $url, then run this again."
    }
}
function Invoke-Native([scriptblock]$command, $failMessage) {
    & $command
    if ($LASTEXITCODE -ne 0) { Stop-WithError $failMessage }
}

Write-Host ''
Write-Host '  KHMER SPOT SHOP' -ForegroundColor Red
Write-Host '  -----------------'

Assert-Tool 'php' 'https://windows.php.net/download'

if (-not (Test-Path 'vendor\autoload.php')) {
    Assert-Tool 'composer' 'https://getcomposer.org/download/'
    Write-Step 'Installing PHP packages (first run only, may take a few minutes)...'
    Invoke-Native { composer install --no-interaction --no-progress } 'composer install failed.'
}

if (-not (Test-Path '.env')) {
    Write-Step 'Creating settings file (.env)...'
    Copy-Item '.env.example' '.env'
    Invoke-Native { php artisan key:generate --force } 'Could not create the app key.'
}

Write-Step 'Preparing the database...'
Invoke-Native { php artisan shop:setup } 'Database setup failed.'

# Build CSS/JS when missing or when the source files changed since the last build.
$manifest = 'public\build\manifest.json'
$needsBuild = -not (Test-Path $manifest)
if (-not $needsBuild) {
    $builtAt = (Get-Item $manifest).LastWriteTime
    $needsBuild = [bool](Get-ChildItem 'resources\css', 'resources\js' -Recurse -File |
        Where-Object { $_.LastWriteTime -gt $builtAt } | Select-Object -First 1)
}
if ($needsBuild) {
    Assert-Tool 'npm' 'https://nodejs.org'
    if (-not (Test-Path 'node_modules')) {
        Write-Step 'Installing front-end packages (first run only)...'
        Invoke-Native { npm install --no-fund --no-audit } 'npm install failed.'
    }
    Write-Step 'Building styles and scripts...'
    Invoke-Native { npm run build } 'The front-end build failed.'
}

# Use the first free port from $Port upwards.
while ($true) {
    try {
        $listener = [System.Net.Sockets.TcpListener]::new([System.Net.IPAddress]::Loopback, $Port)
        $listener.Start(); $listener.Stop(); break
    } catch { $Port++ }
}
$url = "http://127.0.0.1:$Port"

Write-Host ''
Write-Host "  Shop:  $url" -ForegroundColor Green
Write-Host "  Admin: $url/admin  (admin@spotshop.test / password)" -ForegroundColor Green
Write-Host '  Close this window to stop the shop.' -ForegroundColor Yellow
Write-Host ''

if (-not $NoBrowser) {
    Start-Process -WindowStyle Hidden -FilePath 'cmd.exe' -ArgumentList "/c timeout /t 2 /nobreak >nul & start `"`" $url"
}

# Confirms KHQR payments and releases unpaid orders while the shop is open.
# It shares this window, so closing the window stops it too.
$worker = Start-Process php -ArgumentList 'artisan', 'schedule:work' -NoNewWindow -PassThru `
    -RedirectStandardOutput 'storage\logs\worker.log' -RedirectStandardError 'storage\logs\worker-error.log'
try {
    php artisan serve --host=127.0.0.1 --port=$Port
} finally {
    if (-not $worker.HasExited) { taskkill /PID $worker.Id /T /F *> $null }
}
