param()
$ErrorActionPreference = 'Stop'
$raiz = Split-Path -Parent $PSScriptRoot
$destino = Join-Path $raiz '.env'
if (Test-Path $destino) {
    Write-Host '.env ya existe. Se conserva la configuracion actual.'
    exit 0
}
function NuevaClave {
    $bytes = New-Object byte[] 24
    $generador = [System.Security.Cryptography.RandomNumberGenerator]::Create()
    try { $generador.GetBytes($bytes) } finally { $generador.Dispose() }
    return [Convert]::ToBase64String($bytes)
}
$contenido = [IO.File]::ReadAllText((Join-Path $raiz '.env.example'))
$contenido = $contenido.Replace('MYSQL_PASSWORD=', ('MYSQL_PASSWORD=' + (NuevaClave)))
$contenido = $contenido.Replace('MYSQL_ROOT_PASSWORD=', ('MYSQL_ROOT_PASSWORD=' + (NuevaClave)))
[IO.File]::WriteAllText($destino, $contenido, (New-Object Text.UTF8Encoding($false)))
Write-Host '.env creado con contrasenas aleatorias. Continua con docker compose up -d --build --wait.'
