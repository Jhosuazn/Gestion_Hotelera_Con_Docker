param([switch]$Conservar)
$ErrorActionPreference = 'Stop'
$raiz = Split-Path -Parent $PSScriptRoot
$proyecto = 'killari-revision-' + (Get-Date -Format 'yyyyMMddHHmmss')
$variables = @('MYSQL_DATABASE','MYSQL_USER','MYSQL_PASSWORD','MYSQL_ROOT_PASSWORD','WEB_PORT','PMA_PORT','PAGO_TELEFONO','PAGO_TITULAR','YAPE_QR','PLIN_QR','SMTP_ACTIVO','GOOGLE_CLIENT_ID','GOOGLE_CLIENT_SECRET')
$anteriores = @{}
foreach ($nombre in $variables) { $anteriores[$nombre] = [Environment]::GetEnvironmentVariable($nombre, 'Process') }
Push-Location $raiz
try {
    $env:MYSQL_DATABASE = 'killari_revision_' + (Get-Date -Format 'yyyyMMddHHmmss')
    $env:MYSQL_USER = 'revision'
    $env:MYSQL_PASSWORD = [Guid]::NewGuid().ToString('N')
    $env:MYSQL_ROOT_PASSWORD = [Guid]::NewGuid().ToString('N')
    $env:WEB_PORT = '8082'; $env:PMA_PORT = '8083'
    $env:PAGO_TELEFONO = '999999999'; $env:PAGO_TITULAR = 'PRUEBA LOCAL SIN TRANSFERENCIAS'
    $env:YAPE_QR = ''; $env:PLIN_QR = ''; $env:SMTP_ACTIVO = 'false'
    $env:GOOGLE_CLIENT_ID = ''; $env:GOOGLE_CLIENT_SECRET = ''
    docker compose -p $proyecto up -d --wait --wait-timeout 300
    if ($LASTEXITCODE -ne 0) { throw 'No se pudo iniciar el entorno aislado.' }
    docker compose -p $proyecto exec -T web php tests/funcional.php
    if ($LASTEXITCODE -ne 0) { throw 'Fallo la prueba HTTP/CRUD.' }
    Write-Host "Entorno verificado: $proyecto (web http://localhost:8082)."
    if ($Conservar) { Write-Host "Para eliminar SOLO este entorno: docker compose -p $proyecto down -v" }
} finally {
    if (-not $Conservar) {
        # El nombre exclusivo garantiza que nunca se borran los volumenes del hotel.
        docker compose -p $proyecto down -v
    }
    foreach ($nombre in $variables) { [Environment]::SetEnvironmentVariable($nombre, $anteriores[$nombre], 'Process') }
    Pop-Location
}
