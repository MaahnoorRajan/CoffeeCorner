# Start Coffee Corner on loopback with the configured local or cloud database.
[CmdletBinding()]
param(
    [string]$Php = 'php',
    [ValidateRange(1024,65535)][int]$Port = 18764
)
$ErrorActionPreference = 'Stop'
$project = Split-Path $PSScriptRoot -Parent

$public = Join-Path $project 'public'
$configPath = Join-Path $project 'config/database.local.php'
if (!(Test-Path -LiteralPath $configPath)) {
    throw 'Set up config/database.local.php first. See README.md > Run locally.'
}
$phpExe = (Get-Command $Php -CommandType Application -ErrorAction Stop).Source

$settings = @()
$modules = & $phpExe -m
$cloudMarker = [char]39 + 'cloud' + [char]39
$driver = if ((Get-Content -LiteralPath $configPath -Raw).Contains($cloudMarker)) { 'mysqli' } else { 'pdo_mysql' }

if ($modules -notcontains $driver) {
    $extensions = Join-Path (Split-Path $phpExe -Parent) 'ext'
    if (!(Test-Path -LiteralPath (Join-Path $extensions "php_$driver.dll"))) {
        throw "Enable the $driver extension for this PHP installation."
    }
    $settings = @('-d', "extension_dir=$extensions", '-d', "extension=$driver")
}
Write-Host "Coffee Corner: http://127.0.0.1:$Port/   (Ctrl+C to stop)"
& $phpExe @settings -S "127.0.0.1:$Port" -t $public

exit $LASTEXITCODE