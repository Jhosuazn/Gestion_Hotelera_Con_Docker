param([string]$Rar = 'C:\Program Files\WinRAR\Rar.exe')
$ErrorActionPreference = 'Stop'
if (-not (Test-Path -LiteralPath $Rar)) { throw 'Instala WinRAR o indica -Rar con la ruta de Rar.exe.' }
$raiz = Split-Path -Parent $PSScriptRoot
$salida = Join-Path $raiz 'entrega'
New-Item -ItemType Directory -Force -Path $salida | Out-Null
$archivo = Join-Path $salida ('Killari-BB-' + (Get-Date -Format 'yyyyMMdd-HHmmss') + '.rar')
Push-Location $raiz
try {
    # Lista explicita: evita incorporar credenciales, datos del volumen o temporales.
    # Las carpetas van con -r; los archivos sueltos se agregan despues y sin -r para
    # que nombres como README.md o composer.json no entren desde extensiones/vendor.
    $carpetas = @('app','backend','database','docker','scripts','tests')
    $archivos = @('.htaccess','.gitignore','.dockerignore','.env.example',
        'config.php','config.local.example.php','index.php','Dockerfile','docker-compose.yml',
        'extensiones/composer.json','extensiones/composer.lock',
        'README.md','DOCKER.md','REVISION.md')
    foreach ($ruta in @($carpetas + $archivos)) {
        if (-not (Test-Path -LiteralPath $ruta)) { throw "Falta un elemento de entrega: $ruta" }
    }
    & $Rar a -idq -r $archivo @carpetas
    if ($LASTEXITCODE -ne 0) { throw 'No se pudo agregar el contenido del proyecto al RAR.' }
    & $Rar a -idq $archivo @archivos
    if ($LASTEXITCODE -ne 0) { throw 'No se pudieron agregar los archivos de portada al RAR.' }
    & $Rar t -idq $archivo
    if ($LASTEXITCODE -ne 0) { throw 'El RAR no paso la comprobacion de integridad.' }

    $listado = @(& $Rar lb $archivo)
    if ($LASTEXITCODE -ne 0 -or $listado.Count -eq 0) { throw 'No se pudo leer el contenido del RAR.' }

    $prohibidos = [ordered]@{
        'dependencias vendor' = '(?i)(^|\\)extensiones\\vendor(\\|$)'
        'archivo .env' = '(?i)(^|\\)\.env(\.(?!example$)[^\\]+)?$'
        'config.local.php' = '(?i)(^|\\)config\.local\.php$'
        'ACCESOS-DOCKER.local.md' = '(?i)(^|\\)ACCESOS-DOCKER\.local\.md$'
        'respaldos-docker' = '(?i)(^|\\)respaldos-docker(\\|$)'
        'entrega' = '(?i)(^|\\)entrega(\\|$)'
        '.git' = '(?i)(^|\\)\.git(\\|$)'
        '.playwright-cli' = '(?i)(^|\\)\.playwright-cli(\\|$)'
        'test-results' = '(?i)(^|\\)test-results(\\|$)'
        'node_modules' = '(?i)(^|\\)node_modules(\\|$)'
    }
    $encontrados = New-Object System.Collections.Generic.List[string]
    foreach ($entrada in $listado) {
        foreach ($nombre in $prohibidos.Keys) {
            if ($entrada -match $prohibidos[$nombre]) {
                $encontrados.Add("$nombre -> $entrada")
            }
        }
    }
    if ($encontrados.Count -gt 0) {
        throw ("Contenido no permitido dentro del RAR:`n" + ($encontrados -join "`n"))
    }
    Write-Host "Entrega creada y verificada: $archivo ($($listado.Count) entradas)"
} catch {
    if (Test-Path -LiteralPath $archivo) { Remove-Item -LiteralPath $archivo -Force -ErrorAction SilentlyContinue }
    throw
} finally {
    Pop-Location
}
