# Demo guiada del Tema 3 (contenedores seguros).
# Uso:  powershell -ExecutionPolicy Bypass -File .\demo.ps1
# Cada paso enseña el comando, espera a que pulses Enter y lo ejecuta.
# Antes de clase ejecuta preparar.ps1 (descarga las imágenes y construye todo).
param([switch]$SinPausa)

$ErrorActionPreference = 'Continue'
Set-Location -Path (Join-Path $PSScriptRoot 'app')

function Invoke-Paso {
    param([string]$Titulo, [scriptblock]$Bloque)
    Write-Host ''
    Write-Host "=== $Titulo ===" -ForegroundColor Cyan
    Write-Host ('PS> ' + $Bloque.ToString().Trim()) -ForegroundColor Yellow
    if (-not $SinPausa) { [void](Read-Host 'Pulsa Enter para ejecutarlo') }
    & $Bloque
}

Invoke-Paso '1. Construir la imagen buena (multi-stage)' {
    docker build -t demo-buena .
}

Invoke-Paso '2. Arrancar la web en un contenedor (puerto 8080 de tu PC -> 3000 del contenedor)' {
    docker rm -f web 2>&1 | Out-Null
    docker run -d -p 8080:3000 --name web demo-buena
    Start-Sleep -Seconds 2
    curl.exe -s http://localhost:8080
}

Invoke-Paso '3. Namespaces: el contenedor solo ve sus procesos y tiene su propio nombre' {
    docker run --rm demo-buena ps
    docker run --rm demo-buena hostname
}

Invoke-Paso '4. Multi-stage: comparar lo que pesa cada imagen' {
    docker images --filter "reference=demo-*"
}

Invoke-Paso '5. Hardening: ¿quién soy dentro del contenedor?' {
    docker run --rm demo-mala whoami
    docker run --rm demo-buena whoami
}

Invoke-Paso '6. Secretos: ¿se ha colado el .env en la imagen?' {
    docker run --rm demo-mala cat .env
    docker run --rm demo-buena cat .env
}

Invoke-Paso '7. cgroups: le doy 64 MB de RAM y se los come' {
    docker rm -f gloton 2>&1 | Out-Null
    docker run --name gloton --memory=64m --memory-swap=64m demo-buena node -e "const a=[];setInterval(()=>{a.push(Buffer.alloc(10*1024*1024,1));console.log('RAM usada:',a.length*10,'MB')},300)"
    Write-Host "Código de salida: $LASTEXITCODE (137 = el kernel lo ha matado)" -ForegroundColor Green
    docker inspect gloton --format "OOMKilled={{.State.OOMKilled}}"
    docker rm gloton | Out-Null
}

Invoke-Paso '8. cgroups: límites de CPU y RAM en vivo' {
    docker rm -f limitado 2>&1 | Out-Null
    docker run -d --name limitado --memory=128m --cpus=0.5 demo-buena | Out-Null
    Start-Sleep -Seconds 2
    docker stats --no-stream limitado
}

if (-not $SinPausa) {
    Write-Host ''
    Write-Host 'Ahora cambia el mensaje en app\src\index.ts, guarda el archivo y pulsa Enter.' -ForegroundColor Magenta
}
Invoke-Paso '9. Capas y caché: reconstruir tras cambiar solo el código' {
    docker build -t demo-buena .
}

Invoke-Paso '10. Limpiar los contenedores de la demo' {
    docker rm -f web limitado 2>&1 | Out-Null
    Write-Host 'Contenedores borrados. Las imágenes se quedan por si las preguntas.' -ForegroundColor Green
}
