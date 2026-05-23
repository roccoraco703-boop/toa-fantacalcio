<?php
/**
 * TOA Fantacalcio - Build Release Script
 *
 * Genera il pacchetto distribuibile a partire dalla cartella DEV.
 * Struttura output: ../../toa-releases/v{versione}/
 *
 * Uso:
 *   php build-release.php [versione] [--site]
 *
 * Esempio:
 *   php build-release.php 1.0.0
 *   php build-release.php 1.0.0 --site   (copia anche in toa-site/downloads)
 */

declare(strict_types=1);

$devDir = __DIR__;
$wwwDir = dirname($devDir);
$releasesDir = $wwwDir . '/toa-releases';
$siteDir = $wwwDir . '/toa-site';

// ------------------------------------------------------------------
// PARAMETRI
// ------------------------------------------------------------------
$version = $argv[1] ?? readVersionFromComposer($devDir . '/composer.json');
$copyToSite = in_array('--site', $argv, true);

if (!preg_match('/^\d+\.\d+\.\d+/', $version)) {
    die("ERRORE: Versione non valida: {$version}\nUso: php build-release.php [1.0.0] [--site]\n");
}

echo "========================================\n";
echo "TOA Fantacalcio - Build Release\n";
echo "========================================\n";
echo "Versione: {$version}\n";
echo "Dev:      {$devDir}\n";
echo "Output:   {$releasesDir}/v{$version}/\n";
if ($copyToSite) {
    echo "Site:     {$siteDir}/downloads/\n";
}
echo "\n";

// ------------------------------------------------------------------
// CREA STRUTTURA
// ------------------------------------------------------------------
$versionDir = $releasesDir . '/v' . $version;
$buildDir   = $versionDir . '/build';
$zipName    = 'toa-fantacalcio-v' . $version . '.zip';
$zipPath    = $versionDir . '/' . $zipName;

if (is_dir($buildDir)) {
    echo "Pulisco build precedente...\n";
    removeDir($buildDir);
}

@mkdir($versionDir, 0755, true);
@mkdir($buildDir, 0755, true);

// ------------------------------------------------------------------
// ESCLUSIONI
// ------------------------------------------------------------------
$excludePatterns = [
    '~\.git$~',
    '~\.git[/\\\\]~',
    '~\.gitignore$~',
    '~\.gitattributes$~',
    '~docker$~',
    '~docker[/\\\\]~',
    '~tests$~',
    '~tests[/\\\\]~',
    '~docs$~',
    '~docs[/\\\\]~',
    '~node_modules$~',
    '~node_modules[/\\\\]~',
    '~\.env$~',
    '~\.vscode$~',
    '~\.vscode[/\\\\]~',
    '~\.idea$~',
    '~\.idea[/\\\\]~',
    '~writable[/\\\\]cache[/\\\\]~',
    '~writable[/\\\\]debugbar[/\\\\]~',
    '~writable[/\\\\]logs[/\\\\]~',
    '~writable[/\\\\]session[/\\\\]~',
    '~writable[/\\\\]uploads[/\\\\]~',
    '~writable[/\\\\]backups[/\\\\]~',
    '~writable[/\\\\]\.htaccess$~',
    '~writable[/\\\\]index\.html$~',
    '~writable[/\\\\]migrate_output\.txt$~',
    '~writable[/\\\\].*\.zip$~',
    '~writable[/\\\\].*\.sql$~',
    '~setup-3-bases\.php$~',
    '~build-release\.php$~',
    '~backup-project\.php$~',
    '~PRODUCTION_CHECKLIST\.md$~',
    '~docker-compose\.test\.yml$~',
    '~Dockerfile$~',
    '~docker-compose\.yml$~',
    '~\.windsurf[/\\\\]~',
    '~phpunit\.xml$~',
    '~phpunit\.xml\.dist$~',
    '~\.phpunit[/\\\\]~',
];

// ------------------------------------------------------------------
// COPIA FILE
// ------------------------------------------------------------------
echo "Copio file dalla DEV...\n";

$iterator = new RecursiveIteratorIterator(
    new RecursiveDirectoryIterator($devDir, RecursiveDirectoryIterator::SKIP_DOTS),
    RecursiveIteratorIterator::SELF_FIRST
);

$copied = 0;
$devPrefix = $devDir . DIRECTORY_SEPARATOR;

foreach ($iterator as $file) {
    $absPath = $file->getPathname();
    if (strpos($absPath, $devPrefix) !== 0) continue;

    $relPath = substr($absPath, strlen($devPrefix));
    $relPathUnix = str_replace('\\', '/', $relPath);

    // Salta symlink/junction per evitare duplicati
    if ($file->isLink()) continue;

    // Controlla esclusioni
    $skip = false;
    foreach ($excludePatterns as $pattern) {
        if (preg_match($pattern, $relPathUnix)) {
            $skip = true;
            break;
        }
    }
    if ($skip) continue;

    $targetPath = $buildDir . '/' . $relPathUnix;

    if ($file->isDir()) {
        if (!is_dir($targetPath)) {
            @mkdir($targetPath, 0755, true);
        }
    } else {
        $targetDir = dirname($targetPath);
        if (!is_dir($targetDir)) {
            @mkdir($targetDir, 0755, true);
        }
        copy($absPath, $targetPath);
        $copied++;
    }
}

echo "   Copiati: {$copied} file\n\n";

// ------------------------------------------------------------------
// CORREGGI PER STRUTTURA FLAT (per Altervista / root hosting)
// ------------------------------------------------------------------
echo "Preparo struttura flat...\n";

// Se public/ esiste, sposta i contenuti in root
$publicDir = $buildDir . '/public';
if (is_dir($publicDir)) {
    $publicFiles = new DirectoryIterator($publicDir);
    foreach ($publicFiles as $pf) {
        if ($pf->isDot()) continue;
        $src = $pf->getPathname();
        $dst = $buildDir . '/' . $pf->getFilename();
        if ($pf->isDir()) {
            recurseCopy($src, $dst);
            removeDir($src);
        } else {
            rename($src, $dst);
        }
    }
    @rmdir($publicDir);
    echo "   Flat: public/ -> root\n";
}

// Correggi index.php path
$indexFile = $buildDir . '/index.php';
if (file_exists($indexFile)) {
    $content = file_get_contents($indexFile);
    $content = str_replace("'../app/", "'app/", $content);
    $content = str_replace('"../app/', '"app/', $content);
    file_put_contents($indexFile, $content);
    echo "   Fix: index.php paths\n";
}

// Correggi .htaccess RewriteBase
$htaccessFile = $buildDir . '/.htaccess';
if (file_exists($htaccessFile)) {
    $content = file_get_contents($htaccessFile);
    $content = preg_replace('/#?\s*RewriteBase\s+.*$/m', 'RewriteBase /', $content);
    if (strpos($content, 'RewriteBase') === false) {
        $content = str_replace('RewriteEngine On', "RewriteEngine On\nRewriteBase /", $content);
    }
    file_put_contents($htaccessFile, $content);
    echo "   Fix: .htaccess RewriteBase /\n";
}

// Crea writable vuoto con .htaccess e index.html
$writableDirs = ['cache', 'debugbar', 'logs', 'session', 'uploads', 'backups'];
foreach ($writableDirs as $wd) {
    @mkdir($buildDir . '/writable/' . $wd, 0777, true);
    if (!file_exists($buildDir . '/writable/' . $wd . '/index.html')) {
        file_put_contents($buildDir . '/writable/' . $wd . '/index.html', '<!DOCTYPE html><html><title></title><body></body></html>');
    }
}
if (!file_exists($buildDir . '/writable/.htaccess')) {
    file_put_contents($buildDir . '/writable/.htaccess', "Options All -Indexes\n");
}
echo "   Creato: writable/ vuoto\n";

// ------------------------------------------------------------------
// GENERA ZIP
// ------------------------------------------------------------------
echo "\nGenero ZIP...\n";

$zip = new ZipArchive();
if ($zip->open($zipPath, ZipArchive::CREATE | ZipArchive::OVERWRITE) !== true) {
    die("ERRORE: Impossibile creare ZIP\n");
}

$files = new RecursiveIteratorIterator(
    new RecursiveDirectoryIterator($buildDir, RecursiveDirectoryIterator::SKIP_DOTS),
    RecursiveIteratorIterator::LEAVES_ONLY
);

foreach ($files as $file) {
    $absPath = $file->getRealPath();
    $relPath = str_replace($buildDir . DIRECTORY_SEPARATOR, '', $absPath);
    $relPath = str_replace('\\', '/', $relPath);
    $zip->addFile($absPath, $relPath);
}

$zip->close();
$zipSize = round(filesize($zipPath) / 1024 / 1024, 2);
echo "   ZIP: {$zipPath}\n";
echo "   Dimensione: {$zipSize} MB\n";

// ------------------------------------------------------------------
// GENERA CHECKSUM SHA256
// ------------------------------------------------------------------
$sha256 = hash_file('sha256', $zipPath);
$shaPath = $versionDir . '/' . $zipName . '.sha256';
file_put_contents($shaPath, $sha256 . '  ' . $zipName . "\n");
echo "   SHA256: {$sha256}\n";
echo "   File: {$shaPath}\n";

// ------------------------------------------------------------------
// GENERA RELEASE.JSON
// ------------------------------------------------------------------
$releaseJson = [
    'name'         => 'TOA Fantacalcio',
    'version'      => $version,
    'date'         => date('Y-m-d H:i:s'),
    'file'         => $zipName,
    'size'         => $zipSize . ' MB',
    'sha256'       => $sha256,
    'php_min'      => '8.1',
    'mysql_min'    => '8.0',
    'requirements' => [
        'PHP >= 8.1',
        'MySQL >= 8.0',
        'Apache mod_rewrite',
        'Composer (opzionale)',
    ],
    'changelog'    => [],
    'notes'        => 'Pacchetto distribuibile TOA Fantacalcio v' . $version,
];

$jsonPath = $versionDir . '/release.json';
file_put_contents($jsonPath, json_encode($releaseJson, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES));
echo "   release.json: {$jsonPath}\n";

// ------------------------------------------------------------------
// COPIA IN TOA-SITE (opzionale)
// ------------------------------------------------------------------
if ($copyToSite) {
    $siteDownloads = $siteDir . '/downloads';
    @mkdir($siteDownloads, 0755, true);
    copy($zipPath, $siteDownloads . '/' . $zipName);
    copy($shaPath, $siteDownloads . '/' . $zipName . '.sha256');
    echo "\nCopiato in toa-site/downloads/\n";
}

// ------------------------------------------------------------------
// RIEPILOGO
// ------------------------------------------------------------------
echo "\n========================================\n";
echo "BUILD COMPLETATO\n";
echo "========================================\n";
echo "Versione:    {$version}\n";
echo "Build dir:   {$buildDir}\n";
echo "ZIP:         {$zipPath} ({$zipSize} MB)\n";
echo "SHA256:      {$sha256}\n";
echo "release.json: {$jsonPath}\n";
echo "\n";
echo "Prossimi passi:\n";
echo "1. Testa il ZIP in Docker: docker-compose -f docker-compose.test.yml up\n";
echo "2. Se OK, carica su Altervista o distribuisci ai clienti\n";
echo "3. Taggare su Git: git tag v{$version}\n";

// ------------------------------------------------------------------
// FUNZIONI HELPER
// ------------------------------------------------------------------
function readVersionFromComposer(string $path): string
{
    if (!file_exists($path)) return '1.0.0';
    $json = json_decode(file_get_contents($path), true);
    return $json['version'] ?? '1.0.0';
}

function removeDir(string $dir): void
{
    if (!is_dir($dir)) return;
    $entries = scandir($dir);
    foreach ($entries as $entry) {
        if ($entry === '.' || $entry === '..') continue;
        $path = $dir . DIRECTORY_SEPARATOR . $entry;
        if (is_dir($path) && !is_link($path)) {
            removeDir($path);
        } else {
            unlink($path);
        }
    }
    rmdir($dir);
}

function recurseCopy(string $src, string $dst): void
{
    @mkdir($dst, 0755, true);
    $iterator = new DirectoryIterator($src);
    foreach ($iterator as $file) {
        if ($file->isDot()) continue;
        $s = $file->getPathname();
        $d = $dst . '/' . $file->getFilename();
        if ($file->isDir()) {
            recurseCopy($s, $d);
        } else {
            copy($s, $d);
        }
    }
}
