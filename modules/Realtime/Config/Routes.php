<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */

$routes->group('api', ['filter' => 'session'], function ($routes) {
    $routes->get('live', '\Modules\Realtime\Controllers\RealtimeApi::live');
    $routes->get('chat/(:num)', '\Modules\Realtime\Controllers\RealtimeApi::chat/$1');
    $routes->post('chat/(:num)', '\Modules\Realtime\Controllers\RealtimeApi::chat/$1');
    $routes->get('online-users', '\Modules\Realtime\Controllers\RealtimeApi::onlineUsers');
    $routes->get('activity', '\Modules\Realtime\Controllers\RealtimeApi::activity');
    $routes->get('notifications/(:num)', '\Modules\Realtime\Controllers\RealtimeApi::notifications/$1');
    $routes->post('notifications/(:num)', '\Modules\Realtime\Controllers\RealtimeApi::notifications/$1');
    $routes->get('standings/(:num)', '\Modules\Realtime\Controllers\RealtimeApi::standings/$1');
    $routes->post('ping', '\Modules\Realtime\Controllers\RealtimeApi::ping');
});
