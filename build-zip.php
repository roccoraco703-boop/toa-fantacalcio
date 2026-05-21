<?php
/**
 * Build 2 ZIP packages for deployment
 * Usage: php build-zip.php
 *
 * Generates:
 *   - toa-fantacalcio-v1.0.0-public.zip    (for end-users, download hidden)
 *   - toa-fantacalcio-v1.0.0-official.zip  (for toa-fantacalcio.org, download shown)
 */

$root = realpath(__DIR__) . DIRECTORY_SEPARATOR;
$outputDir = $root . 'writable' . DIRECTORY_SEPARATOR;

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

function shouldSkip(string $relPath, array $exclude): bool
{
    foreach ($exclude as $ex) {
        if (stripos($relPath, str_replace('/', '\\', $ex)) !== false || stripos($relPath, $ex) !== false) {
            return true;
        }
    }
    if (preg_match('#^public/test_.*\.php$#i', $relPath)) return true;
    if (preg_match('#^public/phpinfo\.php$#i', $relPath)) return true;
    return false;
}

function buildZip(string $root, string $outputPath, array $exclude, string $envContent, string $rewriteBase = '/'): array
{
    if (file_exists($outputPath)) {
        unlink($outputPath);
    }

    $zip = new ZipArchive();
    if ($zip->open($outputPath, ZipArchive::CREATE | ZipArchive::OVERWRITE) !== true) {
        die("Cannot create archive: {$outputPath}\n");
    }

    $count = 0;
    $iterator = new RecursiveIteratorIterator(
        new RecursiveDirectoryIterator($root, RecursiveDirectoryIterator::SKIP_DOTS),
        RecursiveIteratorIterator::SELF_FIRST
    );

    foreach ($iterator as $file) {
        if (!$file->isFile()) continue;

        $absPath = $file->getPathname();
        $relPath = str_replace($root, '', $absPath);
        $relPath = ltrim($relPath, '\\/');
        $relPath = str_replace('\\', '/', $relPath);

        if (shouldSkip($relPath, $exclude)) continue;

        // Flatten: move public/* to root of the ZIP
        $zipPath = $relPath;
        $content = null;
        if (strpos($relPath, 'public/') === 0) {
            $zipPath = substr($relPath, 7); // remove "public/"

            // Fix index.php paths when moved to root
            if ($relPath === 'public/index.php') {
                $content = file_get_contents($absPath);
                $content = str_replace("'../app/", "'app/", $content);
                $content = str_replace('"../app/', '"app/', $content);
            }

            // Fix .htaccess RewriteBase when moved to root
            if ($relPath === 'public/.htaccess') {
                $content = file_get_contents($absPath);
                $content = preg_replace('/#?\s*RewriteBase\s+.*$/m', 'RewriteBase ' . $rewriteBase, $content);
                if (strpos($content, 'RewriteBase') === false) {
                    $content = str_replace('RewriteEngine On', "RewriteEngine On\n\tRewriteBase " . $rewriteBase, $content);
                }
            }
        }

        // Override .env with packaged version
        if ($relPath === '.env') {
            $zip->addFromString('.env', $envContent);
        } elseif ($content !== null) {
            $zip->addFromString($zipPath, $content);
        } else {
            $zip->addFile($absPath, $zipPath);
        }
        $count++;
    }

    $zip->close();

    return [
        'path'  => $outputPath,
        'files' => $count,
        'size'  => filesize($outputPath),
    ];
}

// -------------------------------------------------------------------
// 1. PUBLIC ZIP — for end-users (download disabled)
// -------------------------------------------------------------------
$envPublic = <<<'ENV'
CI_ENVIRONMENT = production
app.baseURL = "https://YOUR_DOMAIN.com/"
app.forceGlobalSecureRequests = true
app.indexPage = ""
app.defaultLocale = "it"

database.default.hostname = localhost
database.default.database = toa_fantacalcio
database.default.username = toa_user
database.default.password = CHANGE_ME_STRONG_PASSWORD
database.default.DBDriver = MySQLi
database.default.DBPrefix =
database.default.charset = utf8mb4
database.default.DBCollat = utf8mb4_general_ci

encryption.key = CHANGE_ME_32_CHARS_KEY_HERE___
encryption.driver = OpenSSL

jwt.secret = CHANGE_ME_JWT_SECRET_KEY_HERE_____

session.cookieName = toa_session
session.expiration = 7200

cache.handler = File
cache.prefix = toa_cache_

logger.threshold = 4

maintenance.mode = false

# --- CMS MODE: end-user installation (no download page) ---
cms.downloadEnabled = false
ENV;

$publicZip = buildZip($root, $outputDir . 'toa-fantacalcio-v1.0.0-public.zip', $exclude, $envPublic, '/');

// -------------------------------------------------------------------
// 2. OFFICIAL ZIP — for toa-fantacalcio.org (download shown)
// -------------------------------------------------------------------
$envOfficial = <<<'ENV'
CI_ENVIRONMENT = production
app.baseURL = "https://toa-fantacalcio.org/"
app.forceGlobalSecureRequests = true
app.indexPage = ""
app.defaultLocale = "it"

database.default.hostname = localhost
database.default.database = toa_fantacalcio
database.default.username = toa_user
database.default.password = CHANGE_ME_STRONG_PASSWORD
database.default.DBDriver = MySQLi
database.default.DBPrefix =
database.default.charset = utf8mb4
database.default.DBCollat = utf8mb4_general_ci

encryption.key = CHANGE_ME_32_CHARS_KEY_HERE___
encryption.driver = OpenSSL

jwt.secret = CHANGE_ME_JWT_SECRET_KEY_HERE_____

session.cookieName = toa_session
session.expiration = 7200

cache.handler = File
cache.prefix = toa_cache_

logger.threshold = 4

maintenance.mode = false

# --- CMS MODE: official website (download page enabled) ---
cms.downloadEnabled = true
ENV;

$officialZip = buildZip($root, $outputDir . 'toa-fantacalcio-v1.0.0-official.zip', $exclude, $envOfficial, '/');

// -------------------------------------------------------------------
// Summary
// -------------------------------------------------------------------
echo "========================================\n";
echo "BUILD COMPLETATO\n";
echo "========================================\n\n";

echo "1. PUBBLICO (utenti finali, senza download):\n";
echo "   File: toa-fantacalcio-v1.0.0-public.zip\n";
echo "   Path: {$publicZip['path']}\n";
echo "   Files: {$publicZip['files']}\n";
echo "   Size: " . round($publicZip['size']/1024/1024, 2) . " MB\n\n";

echo "2. OFFICIAL (toa-fantacalcio.org, con download):\n";
echo "   File: toa-fantacalcio-v1.0.0-official.zip\n";
echo "   Path: {$officialZip['path']}\n";
echo "   Files: {$officialZip['files']}\n";
echo "   Size: " . round($officialZip['size']/1024/1024, 2) . " MB\n\n";

echo "Entrambi i pacchetti sono pronti in: {$outputDir}\n";
