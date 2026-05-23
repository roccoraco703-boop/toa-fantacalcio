#!/usr/bin/env pwsh
<#
.SYNOPSIS
    Ferma e rimuove le 3 basi TOA Fantacalcio su Docker.
#>

$composeFile = "$PSScriptRoot\docker-compose.yml"

Write-Host "========================================" -ForegroundColor Yellow
Write-Host "Fermo le basi Docker..." -ForegroundColor Yellow
Write-Host "========================================" -ForegroundColor Yellow
Write-Host ""

docker-compose -f $composeFile down

if ($LASTEXITCODE -eq 0) {
    Write-Host ""
    Write-Host "Tutte le basi sono state fermate." -ForegroundColor Green
} else {
    Write-Host ""
    Write-Host "ERRORE nel fermare i container." -ForegroundColor Red
}
