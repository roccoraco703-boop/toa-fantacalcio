<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */

$routes->group('install', function ($routes) {
    $routes->get('/', '\Modules\Setup\Controllers\InstallController::index');
    $routes->get('requirements', '\Modules\Setup\Controllers\InstallController::requirements');
    $routes->get('database', '\Modules\Setup\Controllers\InstallController::database');
    $routes->post('save-database', '\Modules\Setup\Controllers\InstallController::saveDatabase');
    $routes->get('migrate', '\Modules\Setup\Controllers\InstallController::migrate');
    $routes->get('admin', '\Modules\Setup\Controllers\InstallController::admin');
    $routes->post('save-admin', '\Modules\Setup\Controllers\InstallController::saveAdmin');
    $routes->get('finish', '\Modules\Setup\Controllers\InstallController::finish');
    $routes->get('recovery', '\Modules\Setup\Controllers\InstallController::recovery');
});
