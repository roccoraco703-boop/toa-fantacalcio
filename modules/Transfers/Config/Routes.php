<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */

$routes->group('admin/transfers', ['filter' => 'admin'], function ($routes) {
    $routes->get('/', '\Modules\Transfers\Controllers\Admin\TransferController::index');
    $routes->get('create', '\Modules\Transfers\Controllers\Admin\TransferController::create');
    $routes->post('store', '\Modules\Transfers\Controllers\Admin\TransferController::store');
    $routes->get('edit/(:num)', '\Modules\Transfers\Controllers\Admin\TransferController::edit/$1');
    $routes->post('update/(:num)', '\Modules\Transfers\Controllers\Admin\TransferController::update/$1');
    $routes->get('delete/(:num)', '\Modules\Transfers\Controllers\Admin\TransferController::delete/$1');
});
