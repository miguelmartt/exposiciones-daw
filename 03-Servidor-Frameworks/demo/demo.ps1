# Demo guiada del Tema 7 (frameworks, ORM y tests).
# Uso:  powershell -ExecutionPolicy Bypass -File .\demo.ps1
# Cada paso enseña el comando, espera a que pulses Enter y lo ejecuta.
# Antes de clase ejecuta preparar.ps1.
param([switch]$SinPausa, [switch]$SinNavegador)

$ErrorActionPreference = 'Continue'
$app = Join-Path $PSScriptRoot 'biblioteca'
Set-Location -Path $app
$env:PAO_DISABLE = '1' # salida normal de los tests aunque haya agentes de IA instalados en el PC
$web = 'http://127.0.0.1:8000'
$controlador = Join-Path $app 'app\Http\Controllers\LibroController.php'
$copia = Join-Path $env:TEMP 'demo-laravel-LibroController.bak'
$sinBom = New-Object System.Text.UTF8Encoding $false

function Invoke-Paso {
    param([string]$Titulo, [scriptblock]$Bloque)
    Write-Host ''
    Write-Host "=== $Titulo ===" -ForegroundColor Cyan
    Write-Host ('PS> ' + $Bloque.ToString().Trim()) -ForegroundColor Yellow
    if (-not $SinPausa) { [void](Read-Host 'Pulsa Enter para ejecutarlo') }
    & $Bloque
}

function Open-Web {
    param([string]$Ruta)
    if (-not $SinNavegador) { Start-Process ($web + $Ruta) }
}

function Show-Consultas {
    param([string]$Ruta)
    $html = (Invoke-WebRequest -UseBasicParsing ($web + $Ruta)).Content
    if ($html -match 'marcador [a-z]+">(\d+)') { Write-Host "$Ruta -> $($Matches[1]) consultas" -ForegroundColor Green }
}

function Show-Estado {
    param([string]$Ruta)
    try {
        $codigo = (Invoke-WebRequest -UseBasicParsing ($web + $Ruta)).StatusCode
    } catch {
        $codigo = [int]$_.Exception.Response.StatusCode
    }
    Write-Host "$Ruta -> HTTP $codigo" -ForegroundColor Green
}

function Stop-Servidor {
    Get-CimInstance Win32_Process |
        Where-Object { $_.CommandLine -match 'artisan serve|-S 127\.0\.0\.1:8000' } |
        ForEach-Object { Stop-Process -Id $_.ProcessId -Force -ErrorAction SilentlyContinue }
}

Invoke-Paso '1. Las rutas del proyecto' {
    php artisan route:list --except-vendor
}

Invoke-Paso '2. Migraciones: la base de datos sale del código (y 150 libros de prueba)' {
    php artisan migrate:fresh --seed
}

Invoke-Paso '3. Arrancar el servidor y abrir la portada' {
    Stop-Servidor
    Start-Process php -ArgumentList 'artisan', 'serve', '--host=127.0.0.1', '--port=8000' -WorkingDirectory $app -WindowStyle Minimized
    Start-Sleep -Seconds 4
    Open-Web '/'
}

Invoke-Paso '4. ORM sin eager loading: el problema N+1' {
    Open-Web '/sin-eager'
    Show-Consultas '/sin-eager'
}

Invoke-Paso '5. ORM con eager loading: la lista de la compra' {
    Open-Web '/con-eager'
    Show-Consultas '/con-eager'
}

Invoke-Paso '6. Middleware: el portero de la discoteca' {
    Open-Web '/discoteca?edad=16'
    Open-Web '/discoteca?edad=20'
    Show-Estado '/discoteca?edad=16'
    Show-Estado '/discoteca?edad=20'
}

Invoke-Paso '7. Service Container: la calculadora de IVA se inyecta sola' {
    Open-Web '/iva/100'
    (Invoke-WebRequest -UseBasicParsing "$web/iva/100").Content
}

Invoke-Paso '8. Los tests: unitarios y de integración' {
    php artisan test
}

Invoke-Paso '9. Rompo el eager loading (quito el with) y paso los tests otra vez' {
    Copy-Item $controlador $copia -Force
    $codigo = [IO.File]::ReadAllText($controlador).Replace("Libro::with('autor')->orderBy", 'Libro::orderBy')
    [IO.File]::WriteAllText($controlador, $codigo, $sinBom)
    Start-Sleep -Seconds 3 # PHP (OPcache) comprueba los cambios cada 2 segundos
    php artisan test
}

Invoke-Paso '10. Lo arreglo (vuelve el with) y todo vuelve a verde' {
    Copy-Item $copia $controlador -Force
    Start-Sleep -Seconds 3
    php artisan test
}

Invoke-Paso '11. Detector automático de N+1: preventLazyLoading' {
    Add-Content '.env' "`r`nPREVENIR_N1=true" -Encoding ASCII
    Start-Sleep -Seconds 4
    Open-Web '/sin-eager'
    Show-Estado '/sin-eager'
    Write-Host 'Error 500: LazyLoadingViolationException. Laravel avisa del N+1 antes de que llegue a producción.' -ForegroundColor Green
}

Invoke-Paso '12. Quitar el detector, parar el servidor y ver los tests en GitHub Actions' {
    $lineas = Get-Content '.env' | Where-Object { $_ -notmatch '^PREVENIR_N1=' }
    [IO.File]::WriteAllLines((Join-Path $app '.env'), [string[]]$lineas)
    Stop-Servidor
    if (-not $SinNavegador) { Start-Process 'https://github.com/miguelmartt/exposiciones-daw/actions' }
    Write-Host 'Demo terminada.' -ForegroundColor Green
}
