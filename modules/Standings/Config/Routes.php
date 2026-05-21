<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */

$routes->group('admin/standings', ['filter' => 'admin'], function ($routes) {
    $routes->get('/', '\Modules\Standings\Controllers\Admin\StandingController::index');
    $routes->get('calculate/(:num)', '\Modules\Standings\Controllers\Admin\StandingController::calculate/$1');
    $routes->get('edit/(:num)', '\Modules\Standings\Controllers\Admin\StandingController::edit/$1');
    $routes->post('update/(:num)', '\Modules\Standings\Controllers\Admin\StandingController::update/$1');
    $routes->get('delete/(:num)', '\Modules\Standings\Controllers\Admin\StandingController::delete/$1');
});
