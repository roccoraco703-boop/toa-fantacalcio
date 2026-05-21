<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */

$routes->group('admin/matchdays', ['filter' => 'admin'], function ($routes) {
    $routes->get('/', '\Modules\Matchdays\Controllers\Admin\MatchdayController::index');
    $routes->get('create', '\Modules\Matchdays\Controllers\Admin\MatchdayController::create');
    $routes->post('store', '\Modules\Matchdays\Controllers\Admin\MatchdayController::store');
    $routes->get('edit/(:num)', '\Modules\Matchdays\Controllers\Admin\MatchdayController::edit/$1');
    $routes->post('update/(:num)', '\Modules\Matchdays\Controllers\Admin\MatchdayController::update/$1');
    $routes->get('delete/(:num)', '\Modules\Matchdays\Controllers\Admin\MatchdayController::delete/$1');
    $routes->get('complete/(:num)', '\Modules\Matchdays\Controllers\Admin\MatchdayController::complete/$1');
});

$routes->group('admin/fixtures', ['filter' => 'admin'], function ($routes) {
    $routes->get('/', '\Modules\Matchdays\Controllers\Admin\FixtureController::index');
    $routes->get('create', '\Modules\Matchdays\Controllers\Admin\FixtureController::create');
    $routes->post('store', '\Modules\Matchdays\Controllers\Admin\FixtureController::store');
    $routes->get('edit/(:num)', '\Modules\Matchdays\Controllers\Admin\FixtureController::edit/$1');
    $routes->post('update/(:num)', '\Modules\Matchdays\Controllers\Admin\FixtureController::update/$1');
    $routes->get('delete/(:num)', '\Modules\Matchdays\Controllers\Admin\FixtureController::delete/$1');
});
