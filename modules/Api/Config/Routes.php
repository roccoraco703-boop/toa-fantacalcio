<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */

$routes->group('api/v1', ['filter' => 'apiRateLimit'], function ($routes) {
    // Auth (no JWT required)
    $routes->post('auth/login', '\Modules\Api\Controllers\V1\AuthController::login');
    $routes->post('auth/refresh', '\Modules\Api\Controllers\V1\AuthController::refresh');

    // Protected routes
    $routes->group('', ['filter' => 'jwtAuth'], function ($routes) {
        $routes->get('auth/me', '\Modules\Api\Controllers\V1\AuthController::me');

        // Leagues
        $routes->get('leagues', '\Modules\Api\Controllers\V1\LeagueController::index');
        $routes->get('leagues/(:num)', '\Modules\Api\Controllers\V1\LeagueController::show/$1');
        $routes->post('leagues', '\Modules\Api\Controllers\V1\LeagueController::create');
        $routes->put('leagues/(:num)', '\Modules\Api\Controllers\V1\LeagueController::update/$1');
        $routes->delete('leagues/(:num)', '\Modules\Api\Controllers\V1\LeagueController::delete/$1');

        // Teams
        $routes->get('teams', '\Modules\Api\Controllers\V1\TeamController::index');
        $routes->get('teams/(:num)', '\Modules\Api\Controllers\V1\TeamController::show/$1');
        $routes->get('teams/(:num)/players', '\Modules\Api\Controllers\V1\TeamController::players/$1');

        // Matchdays & Fixtures
        $routes->get('matchdays', '\Modules\Api\Controllers\V1\MatchdayController::index');
        $routes->get('matchdays/(:num)', '\Modules\Api\Controllers\V1\MatchdayController::show/$1');
        $routes->get('fixtures', '\Modules\Api\Controllers\V1\MatchdayController::fixtures');

        // Live
        $routes->get('live/scores', '\Modules\Api\Controllers\V1\LiveController::scores');
        $routes->get('live/standings/(:num)', '\Modules\Api\Controllers\V1\LiveController::standings/$1');
        $routes->get('live/auction/(:num)', '\Modules\Api\Controllers\V1\LiveController::auction/$1');

        // Upload
        $routes->post('upload', '\Modules\Api\Controllers\V1\UploadController::store');
    });
});
