# Ejecútalo en casa ANTES de clase, con internet y Docker Desktop abierto.
# Uso:  powershell -ExecutionPolicy Bypass -File .\preparar.ps1
# Descarga las imágenes base (~1,3 GB la primera vez) y construye las dos imágenes de la demo,
# para que en clase no tengas que esperar descargas.
Set-Location -Path (Join-Path $PSScriptRoot 'app')

Write-Host 'Construyendo la imagen buena (multi-stage)...' -ForegroundColor Cyan
docker build -t demo-buena .

Write-Host 'Construyendo la imagen mala (estilo IA)... tarda un par de minutos la primera vez' -ForegroundColor Cyan
docker build -f Dockerfile.malo -t demo-mala .

Write-Host ''
Write-Host 'Listo. Estas son las imágenes de la demo:' -ForegroundColor Green
docker images --filter "reference=demo-*"
