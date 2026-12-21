param(
    [switch]$Login,
    [switch]$Cliente,
    [switch]$Integracion
)

$ErrorActionPreference = 'Stop'
if ($Cliente -and -not $Login) { throw 'Usa -Login -Cliente para comprobar ambos accesos.' }
$raiz = Split-Path -Parent $PSScriptRoot
Push-Location $raiz
$codificacionAnterior = $OutputEncoding
try {
    if (-not (Get-Command docker -ErrorAction SilentlyContinue)) {
        throw 'Docker no esta disponible. Instala/inicia Docker Desktop y abre otra terminal.'
    }
    docker compose config --quiet
    if ($LASTEXITCODE -ne 0) { throw 'Configuracion Compose no valida.' }
    docker compose ps
    if ($LASTEXITCODE -ne 0) { throw 'No se pudo consultar Docker.' }

    if ($Login) {
        $admin = Get-Credential -Message 'Cuenta ADMINISTRADOR activa del SQL importado (no usuario MySQL)'
        if ($null -eq $admin) { throw 'Credenciales canceladas.' }
        $cuentas = @{ admin = @{ usuario = $admin.UserName; password = $admin.GetNetworkCredential().Password } }
        if ($Cliente) {
            $clienteCuenta = Get-Credential -Message 'Cliente verificado del SQL, modo directo; usuario = correo'
            if ($null -eq $clienteCuenta) { throw 'Credenciales canceladas.' }
            $cuentas.cliente = @{ usuario = $clienteCuenta.UserName; password = $clienteCuenta.GetNetworkCredential().Password }
        }
        $OutputEncoding = New-Object System.Text.UTF8Encoding($false)
        $cuentas | ConvertTo-Json -Compress -Depth 4 | docker compose exec -T --user www-data web php /opt/hotel/verificar.php --login
    } else {
        docker compose exec -T --user www-data web php /opt/hotel/verificar.php
    }
    if ($LASTEXITCODE -ne 0) { throw 'Fallo la verificacion PHP/HTTP. Revisa docker compose logs web db.' }

    foreach ($servicio in @('web', 'phpmyadmin')) {
        $direccion = docker compose port $servicio 80
        if ($LASTEXITCODE -ne 0 -or -not $direccion) { throw "No se encontro el puerto de $servicio." }
        $url = 'http://' + $direccion.Trim() + '/'
        $respuesta = Invoke-WebRequest -UseBasicParsing -Uri $url -TimeoutSec 30
        if ($respuesta.StatusCode -ne 200) { throw "Respuesta HTTP inesperada: $url" }
        Write-Host "[OK] Puerto publicado en Windows: $url"
    }
    if ($Integracion) {
        docker compose --profile pruebas run --rm pruebas
        if ($LASTEXITCODE -ne 0) { throw 'Fallo la suite de integracion existente.' }
    }
    Write-Host 'Verificaciones solicitadas terminadas. Las marcadas PENDIENTE requieren revision manual.'
} finally {
    $cuentas = $null
    $admin = $null
    $clienteCuenta = $null
    $OutputEncoding = $codificacionAnterior
    Pop-Location
}
