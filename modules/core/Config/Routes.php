<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */

// Rotta / gestita da App\Controllers\Home in app/Config/Routes.php
// $routes->get('/', '\Modules\Core\Controllers\Home::index');

// Frontend liste
$routes->get('leagues', '\Modules\Leagues\Controllers\Leagues::list');
$routes->get('teams', '\Modules\Teams\Controllers\Teams::list');
$routes->get('matchdays', '\Modules\Matchdays\Controllers\Matchdays::list');

// Frontend (slug SEO-friendly)
$routes->get('league/(:any)', '\Modules\Leagues\Controllers\Leagues::detail/$1');
$routes->get('team/(:any)', '\Modules\Teams\Controllers\Teams::detail/$1');
$routes->get('matchday/(:any)', '\Modules\Matchdays\Controllers\Matchdays::detail/$1');

$routes->group('admin/seasons', ['filter' => 'admin'], function ($routes) {
    $routes->get('/', '\Modules\Core\Controllers\Admin\SeasonController::index');
    $routes->get('create', '\Modules\Core\Controllers\Admin\SeasonController::create');
    $routes->post('store', '\Modules\Core\Controllers\Admin\SeasonController::store');
    $routes->get('edit/(:num)', '\Modules\Core\Controllers\Admin\SeasonController::edit/$1');
    $routes->post('update/(:num)', '\Modules\Core\Controllers\Admin\SeasonController::update/$1');
    $routes->get('delete/(:num)', '\Modules\Core\Controllers\Admin\SeasonController::delete/$1');
    $routes->get('activate/(:num)', '\Modules\Core\Controllers\Admin\SeasonController::activate/$1');
});

$routes->group('admin/fantasy-rules', ['filter' => 'admin'], function ($routes) {
    $routes->get('/', '\Engine\Controllers\Admin\FantasyRuleController::index');
    $routes->get('edit/(:num)', '\Engine\Controllers\Admin\FantasyRuleController::edit/$1');
    $routes->post('update/(:num)', '\Engine\Controllers\Admin\FantasyRuleController::update/$1');
});