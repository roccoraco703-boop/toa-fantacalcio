<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */

$routes->group('admin/leagues', ['filter' => 'admin'], function ($routes) {
    $routes->get('/', '\Modules\Leagues\Controllers\Admin\LeagueController::index');
    $routes->get('create', '\Modules\Leagues\Controllers\Admin\LeagueController::create');
    $routes->post('store', '\Modules\Leagues\Controllers\Admin\LeagueController::store');
    $routes->get('edit/(:num)', '\Modules\Leagues\Controllers\Admin\LeagueController::edit/$1');
    $routes->post('update/(:num)', '\Modules\Leagues\Controllers\Admin\LeagueController::update/$1');
    $routes->get('delete/(:num)', '\Modules\Leagues\Controllers\Admin\LeagueController::delete/$1');
});
