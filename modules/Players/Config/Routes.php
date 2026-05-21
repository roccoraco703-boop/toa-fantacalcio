<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */

$routes->group('admin/players', ['filter' => 'admin'], function ($routes) {
    $routes->get('/', '\Modules\Players\Controllers\Admin\PlayerController::index');
    $routes->get('create', '\Modules\Players\Controllers\Admin\PlayerController::create');
    $routes->post('store', '\Modules\Players\Controllers\Admin\PlayerController::store');
    $routes->get('edit/(:num)', '\Modules\Players\Controllers\Admin\PlayerController::edit/$1');
    $routes->post('update/(:num)', '\Modules\Players\Controllers\Admin\PlayerController::update/$1');
    $routes->get('delete/(:num)', '\Modules\Players\Controllers\Admin\PlayerController::delete/$1');
});

$routes->group('admin/players/imports', ['filter' => 'admin'], function ($routes) {
    $routes->get('/', '\Modules\Players\Controllers\Admin\ImportController::index');
    $routes->get('create', '\Modules\Players\Controllers\Admin\ImportController::create');
    $routes->post('store', '\Modules\Players\Controllers\Admin\ImportController::store');
    $routes->get('execute-csv/(:num)', '\Modules\Players\Controllers\Admin\ImportController::executeCsv/$1');
    $routes->get('delete/(:num)', '\Modules\Players\Controllers\Admin\ImportController::delete/$1');
});
