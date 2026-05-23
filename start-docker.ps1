#!/usr/bin/env pwsh
<#
.SYNOPSIS
    Avvia le 3 basi TOA Fantacalcio su Docker.

.DESCRIPTION
    Base 1: toa-dev     (sviluppo)      -> http://localhost:8081
    Base 2: toa-release (test release)  -> http://localhost:8082
    Base 3: toa-site    (sito ufficiale)-> http://localhost:8083
#>

$composeFile = "$PSScriptRoot\docker-compose.yml"

Write-Host "========================================" -ForegroundColor Cyan
Write-Host "TOA Fantacalcio - Docker 3 Basi" -ForegroundColor Cyan
Write-Host "========================================" -ForegroundColor Cyan
Write-Host ""

# Verifica Docker
$dockerInfo = docker info 2>&1
if ($LASTEXITCODE -ne 0) {
    Write-Host "ERRORE: Docker non e' in esecuzione." -ForegroundColor Red
    Write-Host "Avvia Docker Desktop e riprova." -ForegroundColor Red
    exit 1
}

# Verifica build esiste per release
$buildDir = "$PSScriptRoot\..\toa-releases\v1.0.0\build"
if (-not (Test-Path $buildDir)) {
    Write-Host "ATTENZIONE: Build release non trovata in:" -ForegroundColor Yellow
    Write-Host "  $buildDir" -ForegroundColor Yellow
    Write-Host "Genera prima il pacchetto con:" -ForegroundColor Yellow
    Write-Host "  php build-release.php 1.0.0" -ForegroundColor Yellow
    Write-Host ""
}

Write-Host "Build e avvio container..." -ForegroundColor Green
docker-compose -f $composeFile up -d --build

if ($LASTEXITCODE -ne 0) {
    Write-Host "ERRORE nell'avvio dei container." -ForegroundColor Red
    exit 1
}

Write-Host ""
Write-Host "========================================" -ForegroundColor Green
Write-Host "TUTTE LE BASI SONO ATTIVE" -ForegroundColor Green
Write-Host "========================================" -ForegroundColor Green
Write-Host ""
Write-Host "Base 1 - DEV (sviluppo):" -ForegroundColor Cyan
Write-Host "   URL:      http://localhost:8081" -ForegroundColor White
Write-Host "   Setup:    http://localhost:8081/install" -ForegroundColor White
Write-Host "   DB Port:  33061 (root/root, DB: toa_dev)" -ForegroundColor White
Write-Host ""
Write-Host "Base 2 - RELEASE TEST (flat):" -ForegroundColor Cyan
Write-Host "   URL:      http://localhost:8082" -ForegroundColor White
Write-Host "   Setup:    http://localhost:8082/install" -ForegroundColor White
Write-Host "   DB Port:  33062 (root/root, DB: toa_release)" -ForegroundColor White
Write-Host ""
Write-Host "Base 3 - SITE (ufficiale):" -ForegroundColor Cyan
Write-Host "   URL:      http://localhost:8083" -ForegroundColor White
Write-Host "   DB Port:  33063 (root/root, DB: toa_site)" -ForegroundColor White
Write-Host ""
Write-Host "Comandi utili:" -ForegroundColor Yellow
Write-Host "   Fermare:  .\stop-docker.ps1" -ForegroundColor White
Write-Host "   Log:      docker-compose logs -f toa-dev" -ForegroundColor White
Write-Host "   Shell:    docker exec -it toa-dev bash" -ForegroundColor White
Write-Host ""
