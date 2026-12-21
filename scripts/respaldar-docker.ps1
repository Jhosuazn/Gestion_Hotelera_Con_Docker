param()
$ErrorActionPreference = 'Stop'
$raiz = Split-Path -Parent $PSScriptRoot
$destino = Join-Path $raiz ('respaldos-docker/' + (Get-Date -Format 'yyyyMMdd-HHmmss'))
New-Item -ItemType Directory -Path $destino | Out-Null
Push-Location $raiz
try {
    docker compose exec -T db sh -c 'MYSQL_PWD="$MYSQL_PASSWORD" mysqldump -u "$MYSQL_USER" --single-transaction --no-tablespaces --set-gtid-purged=OFF "$MYSQL_DATABASE" > /tmp/killari-respaldo.sql'
    if ($LASTEXITCODE -ne 0) { throw 'Fallo el respaldo SQL.' }
    docker compose cp db:/tmp/killari-respaldo.sql (Join-Path $destino 'hotel.sql')
    if ($LASTEXITCODE -ne 0) { throw 'No se pudo copiar el SQL.' }
    docker compose exec -T web tar -czf /tmp/killari-imagenes.tar.gz -C /var/www/html/app/Vistas/Admin img
    if ($LASTEXITCODE -ne 0) { throw 'Fallo el respaldo de imagenes.' }
    docker compose cp web:/tmp/killari-imagenes.tar.gz (Join-Path $destino 'imagenes.tar.gz')
    if ($LASTEXITCODE -ne 0) { throw 'No se pudieron copiar las imagenes.' }
    $archivos = @(Get-Item (Join-Path $destino 'hotel.sql'), (Join-Path $destino 'imagenes.tar.gz'))
    $archivos | Get-FileHash -Algorithm SHA256 |
        Select-Object @{Name='Archivo';Expression={Split-Path $_.Path -Leaf}},Hash |
        Export-Csv (Join-Path $destino 'integridad.csv') -NoTypeInformation -Encoding UTF8
    Write-Host "Respaldo privado guardado en: $destino"
} finally {
    Pop-Location
}
