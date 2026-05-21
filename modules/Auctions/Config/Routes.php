<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */

$routes->group('admin/auctions', ['filter' => 'admin'], function ($routes) {
    $routes->get('/', '\Modules\Auctions\Controllers\Auctions::index');
    $routes->get('live/(:num)', '\Modules\Auctions\Controllers\Auctions::live/$1');
    $routes->post('start/(:num)', '\Modules\Auctions\Controllers\Auctions::start/$1');
    $routes->post('pause/(:num)', '\Modules\Auctions\Controllers\Auctions::pause/$1');
    $routes->post('resume/(:num)', '\Modules\Auctions\Controllers\Auctions::resume/$1');
    $routes->post('skip/(:num)', '\Modules\Auctions\Controllers\Auctions::skip/$1');
    $routes->post('force-assign/(:num)', '\Modules\Auctions\Controllers\Auctions::forceAssign/$1');
});

$routes->group('api/auction', ['filter' => 'session'], function ($routes) {
    $routes->get('live/(:num)', '\Modules\Auctions\Controllers\AuctionApi::live/$1');
    $routes->post('bid/(:num)', '\Modules\Auctions\Controllers\AuctionApi::bid/$1');
    $routes->get('player/(:num)', '\Modules\Auctions\Controllers\AuctionApi::player/$1');
    $routes->get('history/(:num)', '\Modules\Auctions\Controllers\AuctionApi::history/$1');
    $routes->get('timer/(:num)', '\Modules\Auctions\Controllers\AuctionApi::timer/$1');
});
