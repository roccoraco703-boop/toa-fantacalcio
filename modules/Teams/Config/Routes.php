<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */

$routes->group('admin/teams', ['filter' => 'admin'], function ($routes) {
    $routes->get('/', '\Modules\Teams\Controllers\Admin\TeamController::index');
    $routes->get('create', '\Modules\Teams\Controllers\Admin\TeamController::create');
    $routes->post('store', '\Modules\Teams\Controllers\Admin\TeamController::store');
    $routes->get('edit/(:num)', '\Modules\Teams\Controllers\Admin\TeamController::edit/$1');
    $routes->post('update/(:num)', '\Modules\Teams\Controllers\Admin\TeamController::update/$1');
    $routes->get('delete/(:num)', '\Modules\Teams\Controllers\Admin\TeamController::delete/$1');
});
