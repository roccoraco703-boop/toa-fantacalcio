<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */

$routes->group('admin/lineups', ['filter' => 'admin'], function ($routes) {
    $routes->get('/', '\Modules\Lineups\Controllers\Admin\LineupController::index');
    $routes->get('create', '\Modules\Lineups\Controllers\Admin\LineupController::create');
    $routes->post('store', '\Modules\Lineups\Controllers\Admin\LineupController::store');
    $routes->get('edit/(:num)', '\Modules\Lineups\Controllers\Admin\LineupController::edit/$1');
    $routes->post('update/(:num)', '\Modules\Lineups\Controllers\Admin\LineupController::update/$1');
    $routes->get('delete/(:num)', '\Modules\Lineups\Controllers\Admin\LineupController::delete/$1');
    $routes->get('calculate-score/(:num)', '\Modules\Lineups\Controllers\Admin\LineupController::calculateScore/$1');
});
