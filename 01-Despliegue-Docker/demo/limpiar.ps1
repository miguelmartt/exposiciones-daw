# Después de la exposición: borra los contenedores y las imágenes de la demo para liberar ~2 GB.
# Uso:  powershell -ExecutionPolicy Bypass -File .\limpiar.ps1
docker rm -f web limitado gloton 2>&1 | Out-Null
docker rmi demo-buena demo-mala
Write-Host 'Demo limpiada.' -ForegroundColor Green
