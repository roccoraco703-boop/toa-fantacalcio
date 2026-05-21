<?php

/**
 * Installer Helper
 */

if (! function_exists('isInstalled')) {
    function isInstalled(): bool
    {
        return file_exists(WRITEPATH . 'install.lock');
    }
}

if (! function_exists('installerLock')) {
    function installerLock(): void
    {
        file_put_contents(WRITEPATH . 'install.lock', date('Y-m-d H:i:s'));
    }
}

if (! function_exists('installerUnlock')) {
    function installerUnlock(): void
    {
        $path = WRITEPATH . 'install.lock';
        if (file_exists($path)) {
            unlink($path);
        }
    }
}
