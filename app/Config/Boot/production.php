<?php

/*
 |--------------------------------------------------------------------------
 | ERROR DISPLAY
 |--------------------------------------------------------------------------
 | Don't show ANY in production environments. Instead, let the system catch
 | it and display a generic error message.
 |
 | If you set 'display_errors' to '1', CI4's detailed error report will show.
 */
error_reporting(E_ALL & ~E_DEPRECATED);
// If you want to suppress more types of errors.
// error_reporting(E_ALL & ~E_NOTICE & ~E_DEPRECATED & ~E_STRICT & ~E_USER_NOTICE & ~E_USER_DEPRECATED);
ini_set('display_errors', '0');

/*
 |--------------------------------------------------------------------------
 | DEBUG MODE
 |--------------------------------------------------------------------------
 | Debug mode is an experimental flag that can allow changes throughout
 | the system. It's not widely used currently, and may not survive
 | release of the framework.
 */
defined('CI_DEBUG') || define('CI_DEBUG', false);

/*
 |--------------------------------------------------------------------------
 | INSTALLER CHECK
 |--------------------------------------------------------------------------
 | Se il CMS non è installato, redirigi al wizard di installazione.
 */
if (! file_exists(WRITEPATH . 'install.lock') && ! str_starts_with($_SERVER['REQUEST_URI'] ?? '', '/install')) {
    header('Location: /install');
    exit;
}

// HSTS - HTTP Strict Transport Security
header('Strict-Transport-Security: max-age=31536000; includeSubDomains; preload');

// Prevent clickjacking
header('X-Frame-Options: DENY');

// XSS Protection
header('X-XSS-Protection: 1; mode=block');

// Content Type Options
header('X-Content-Type-Options: nosniff');

// Referrer Policy
header('Referrer-Policy: strict-origin-when-cross-origin');

// Permissions Policy
header('Permissions-Policy: geolocation=(), microphone=(), camera=()');
