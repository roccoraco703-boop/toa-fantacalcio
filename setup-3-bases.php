<?php
/**
 * Setup 3 Basi di Lavoro
 * 
 * Base 1: toa-fantacalcio (locale, sviluppo)
 * Base 2: toa-public-test (test pacchetto ZIP public)
 * Base 3: toa-official-test (test pacchetto ZIP official -> Altervista)
 */

$projectDir = __DIR__;
$wwwDir = dirname($projectDir);
$writableDir = $projectDir . '/writable';

echo "========================================\n";
echo "SETUP 3 BASI DI LAVORO\n";
echo "========================================\n\n";

// -------------------------------------------------------------------
// BASE 2: Test ZIP Public
// -------------------------------------------------------------------
echo "1. Preparo BASE 2 - Test Public...\n";

$publicZip = $writableDir . '/toa-fantacalcio-v1.0.0-public.zip';
$publicDir = $wwwDir . '/toa-public-test';

if (!file_exists($publicZip)) {
    die("ERRORE: ZIP public non trovato: {$publicZip}\n");
}

// Rimuovi esistente
if (is_dir($publicDir)) {
    echo "   Rimuovo vecchia installazione...\n";
    removeDir($publicDir);
}

// Estrai ZIP
$zip = new ZipArchive();
if ($zip->open($publicZip) !== true) {
    die("ERRORE: Impossibile aprire ZIP public\n");
}
$zip->extractTo($publicDir);
$zip->close();

// Correggi .htaccess per WAMP subfolder
$htaccessFile = $publicDir . '/.htaccess';
if (file_exists($htaccessFile)) {
    $content = file_get_contents($htaccessFile);
    $content = preg_replace('/RewriteBase\s+\S+/', 'RewriteBase /toa-public-test/', $content);
    file_put_contents($htaccessFile, $content);
    echo "   .htaccess aggiornato per /toa-public-test/\n";
}

echo "   OK: {$publicDir}\n";
echo "   URL: http://localhost/toa-public-test/install\n\n";

// -------------------------------------------------------------------
// BASE 3: Test ZIP Official
// -------------------------------------------------------------------
echo "2. Preparo BASE 3 - Test Official...\n";

$officialZip = $writableDir . '/toa-fantacalcio-v1.0.0-official.zip';
$officialDir = $wwwDir . '/toa-official-test';

if (!file_exists($officialZip)) {
    die("ERRORE: ZIP official non trovato: {$officialZip}\n");
}

if (is_dir($officialDir)) {
    echo "   Rimuovo vecchia installazione...\n";
    removeDir($officialDir);
}

$zip = new ZipArchive();
if ($zip->open($officialZip) !== true) {
    die("ERRORE: Impossibile aprire ZIP official\n");
}
$zip->extractTo($officialDir);
$zip->close();

// Correggi .htaccess per WAMP subfolder
$htaccessFile = $officialDir . '/.htaccess';
if (file_exists($htaccessFile)) {
    $content = file_get_contents($htaccessFile);
    $content = preg_replace('/RewriteBase\s+\S+/', 'RewriteBase /toa-official-test/', $content);
    file_put_contents($htaccessFile, $content);
    echo "   .htaccess aggiornato per /toa-official-test/\n";
}

echo "   OK: {$officialDir}\n";
echo "   URL: http://localhost/toa-official-test/install\n\n";

// -------------------------------------------------------------------
// RIEPILOGO
// -------------------------------------------------------------------
echo "========================================\n";
echo "SETUP COMPLETATO\n";
echo "========================================\n\n";

echo "BASE 1 - LOCALE (sviluppo):\n";
echo "   Dir: {$projectDir}\n";
echo "   URL: http://localhost/toa-fantacalcio/\n\n";

echo "BASE 2 - TEST PUBLIC:\n";
echo "   Dir: {$publicDir}\n";
echo "   URL: http://localhost/toa-public-test/install\n";
echo "   NOTA: download nascosto, solo gioco\n\n";

echo "BASE 3 - TEST OFFICIAL:\n";
echo "   Dir: {$officialDir}\n";
echo "   URL: http://localhost/toa-official-test/install\n";
echo "   NOTA: download visibile, per Altervista\n\n";

echo "Per Docker:\n";
echo "   Base 1: docker-compose up -d (da {$projectDir})\n";
echo "   Base 2/3: usa le cartelle estratte con Docker flat\n\n";

// Funzione helper
function removeDir($dir) {
    if (!is_dir($dir)) return;
    $files = new RecursiveIteratorIterator(
        new RecursiveDirectoryIterator($dir, RecursiveDirectoryIterator::SKIP_DOTS),
        RecursiveIteratorIterator::CHILD_FIRST
    );
    foreach ($files as $file) {
        if ($file->isDir()) {
            rmdir($file->getRealPath());
        } else {
            unlink($file->getRealPath());
        }
    }
    rmdir($dir);
}
