# Demo guiada del Tema 2 (arquitectura CSS avanzada).
# Uso:  powershell -ExecutionPolicy Bypass -File .\demo.ps1
# Cada paso enseña el comando, espera a que pulses Enter y lo ejecuta.
# Antes de clase ejecuta preparar.ps1 (instala Sass y Stylelint).
param([switch]$SinPausa, [switch]$SinNavegador)

$ErrorActionPreference = 'Continue'
Set-Location -Path $PSScriptRoot
$variables = Join-Path $PSScriptRoot 'scss\abstractos\_variables.scss'
$copia = Join-Path $env:TEMP 'demo-css-variables.bak'

function Invoke-Paso {
    param([string]$Titulo, [scriptblock]$Bloque)
    Write-Host ''
    Write-Host "=== $Titulo ===" -ForegroundColor Cyan
    Write-Host ('PS> ' + $Bloque.ToString().Trim()) -ForegroundColor Yellow
    if (-not $SinPausa) { [void](Read-Host 'Pulsa Enter para ejecutarlo') }
    & $Bloque
}

function Open-Lab {
    param([string]$Archivo)
    if (-not $SinNavegador) { Start-Process (Join-Path $PSScriptRoot $Archivo) }
}

function Write-Aviso {
    param([string]$Texto)
    if (-not $SinPausa) {
        Write-Host ''
        Write-Host $Texto -ForegroundColor Magenta
    }
}

Invoke-Paso '1. Lab 1 · Especificidad: ¿de qué color sale el botón?' {
    Open-Lab '1-especificidad.html'
}

Invoke-Paso '2. Lab 2 · @layer contra la librería y el CSS de la IA' {
    Open-Lab '2-capas.html'
}

Copy-Item $variables $copia -Force
Invoke-Paso '3. Sass: compilar scss/main.scss a css/main.css' {
    npx sass scss/main.scss css/main.css --no-source-map
    Write-Host 'Compilado: css/main.css' -ForegroundColor Green
    Open-Lab '3-sass.html'
}

Write-Aviso 'Ahora cambia $primario en scss\abstractos\_variables.scss (por ejemplo a #0f766e), guarda y pulsa Enter.'
Invoke-Paso '4. Sass: recompilar tras cambiar la variable (después, F5 en el navegador)' {
    npx sass scss/main.scss css/main.css --no-source-map
    Write-Host 'Compilado. Pulsa F5 en el navegador.' -ForegroundColor Green
}

Invoke-Paso '5. Sass: el @import antiguo está obsoleto' {
    npx sass scss/antiguo.scss --no-source-map
}

Invoke-Paso '6. Lab 4 · El CSS de la IA frente al revisado' {
    Open-Lab '4-ia.html'
}

Invoke-Paso '7. Stylelint revisa el CSS de la IA' {
    npx stylelint css/css-ia.css
}

Invoke-Paso '8. Stylelint revisa el CSS limpio' {
    npx stylelint css/css-limpio.css
    if ($LASTEXITCODE -eq 0) { Write-Host '0 problemas' -ForegroundColor Green }
}

Invoke-Paso '9. Dejar la demo como estaba (color original y CSS recompilado)' {
    Copy-Item $copia $variables -Force
    npx sass scss/main.scss css/main.css --no-source-map
    Write-Host 'Listo: $primario vuelve a ser #663399.' -ForegroundColor Green
}
