# Ejecútalo en casa ANTES de clase, con internet.
# Uso:  powershell -ExecutionPolicy Bypass -File .\preparar.ps1
# Instala Sass y Stylelint (unos segundos) y compila el CSS de la demo.
Set-Location -Path $PSScriptRoot

Write-Host 'Instalando Sass y Stylelint...' -ForegroundColor Cyan
npm install --no-audit --no-fund

Write-Host 'Compilando scss/main.scss...' -ForegroundColor Cyan
npx sass scss/main.scss css/main.css --no-source-map

Write-Host ''
Write-Host 'Listo. Abre index.html para ver los cuatro laboratorios.' -ForegroundColor Green
