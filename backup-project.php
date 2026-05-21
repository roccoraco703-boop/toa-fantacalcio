<?php
/**
 * Backup completo del progetto
 * Crea ZIP del codice + dump del database
 */

$root = realpath(__DIR__) . DIRECTORY_SEPARATOR;
$timestamp = date('Y-m-d_H-i-s');
$backupDir = $root . 'writable' . DIRECTORY_SEPARATOR . 'backups';

if (!is_dir($backupDir)) {
    mkdir($backupDir, 0755, true);
}

// 1. Backup codice sorgente
$zipName = "backup-{$timestamp}.zip";
$zipPath = $backupDir . DIRECTORY_SEPARATOR . $zipName;

$zip = new ZipArchive();
$zip->open($zipPath, ZipArchive::CREATE | ZipArchive::OVERWRITE);

$exclude = [
    'writable/backups',
    'writable/cache',
    'writable/debugbar',
    'writable/logs',
    'writable/session',
    'writable/uploads',
    'writable/install.lock',
    'node_modules',
    '.git',
    '.gitignore',
    '.github',
    'docker/ssl',
];

$iterator = new RecursiveIteratorIterator(
    new RecursiveDirectoryIterator($root, RecursiveDirectoryIterator::SKIP_DOTS),
    RecursiveIteratorIterator::SELF_FIRST
);

$count = 0;
foreach ($iterator as $file) {
    if (!$file->isFile()) continue;
    
    $absPath = $file->getPathname();
    $relPath = str_replace($root, '', $absPath);
    $relPath = ltrim(str_replace('\\', '/', $relPath), '/');
    
    $skip = false;
    foreach ($exclude as $ex) {
        if (stripos($relPath, str_replace('/', '\\', $ex)) !== false || stripos($relPath, $ex) !== false) {
            $skip = true;
            break;
        }
    }
    
    if (preg_match('#^public/test_.*\.php$#i', $relPath)) $skip = true;
    if (preg_match('#^public/phpinfo\.php$#i', $relPath)) $skip = true;
    
    if ($skip) continue;
    
    $zip->addFile($absPath, $relPath);
    $count++;
}
$zip->close();

// 2. Backup database
$dbName = 'toa_fantacalcio';
$dbUser = 'root';
$dbPass = '';
$dbHost = 'localhost';

$sqlFile = "backup-{$timestamp}.sql";
$sqlPath = $backupDir . DIRECTORY_SEPARATOR . $sqlFile;

$command = sprintf(
    'mysqldump --host=%s --user=%s --password=%s --single-transaction --routines --triggers %s > %s 2>&1',
    escapeshellarg($dbHost),
    escapeshellarg($dbUser),
    escapeshellarg($dbPass),
    escapeshellarg($dbName),
    escapeshellarg($sqlPath)
);

exec($command, $output, $returnCode);

$dbSize = file_exists($sqlPath) ? filesize($sqlPath) : 0;

// Output riepilogo
echo "=========================================\n";
echo "BACKUP COMPLETATO\n";
echo "=========================================\n";
echo "Timestamp: {$timestamp}\n";
echo "\n";
echo "1. CODICE SORGENTE:\n";
echo "   File: {$zipName}\n";
echo "   Path: {$zipPath}\n";
echo "   File: {$count}\n";
echo "   Size: " . round(filesize($zipPath)/1024/1024, 2) . " MB\n";
echo "\n";
echo "2. DATABASE:\n";
echo "   File: {$sqlFile}\n";
echo "   Path: {$sqlPath}\n";
echo "   Size: " . round($dbSize/1024/1024, 2) . " MB\n";
if ($returnCode !== 0) {
    echo "   AVVISO: mysqldump non disponibile o errore (codice {$returnCode})\n";
    echo "   Verifica che MySQL sia in esecuzione e che il DB esista.\n";
}
echo "\n";
echo "Backup salvato in: {$backupDir}\n";
