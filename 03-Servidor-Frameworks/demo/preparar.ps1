# Ejecútalo en casa ANTES de clase, con internet.
# Necesita PHP 8.3 o superior y Composer (por ejemplo, con Laravel Herd).
# Uso:  powershell -ExecutionPolicy Bypass -File .\preparar.ps1
Set-Location -Path (Join-Path $PSScriptRoot 'biblioteca')

Write-Host 'Instalando las dependencias de Laravel con Composer...' -ForegroundColor Cyan
composer install --no-interaction

if (-not (Test-Path '.env')) {
    Copy-Item '.env.example' '.env'
    php artisan key:generate
}
if (-not (Test-Path 'database\database.sqlite')) {
    New-Item -ItemType File 'database\database.sqlite' | Out-Null
}

Write-Host 'Creando la base de datos con 50 autores y 150 libros...' -ForegroundColor Cyan
php artisan migrate:fresh --seed --force

$env:PAO_DISABLE = '1'
Write-Host 'Comprobando que los tests pasan...' -ForegroundColor Cyan
php artisan test

Write-Host ''
Write-Host 'Listo. En clase ejecuta demo.ps1.' -ForegroundColor Green
