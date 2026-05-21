<?php

namespace Config;

$routes = Services::routes();

if (file_exists(SYSTEMPATH . 'Config/Routes.php')) {
    require SYSTEMPATH . 'Config/Routes.php';
}

$routes->setDefaultNamespace('App\Controllers');
$routes->setDefaultController('Home');
$routes->setDefaultMethod('index');
$routes->setTranslateURIDashes(false);
$routes->set404Override();
$routes->setAutoRoute(true);

service('auth')->routes($routes);

if (file_exists(APPPATH . 'Config/' . ENVIRONMENT . '/Routes.php')) {
    require APPPATH . 'Config/' . ENVIRONMENT . '/Routes.php';
}

/*
|--------------------------------------------------------------------------
| LOAD MODULE ROUTES
|--------------------------------------------------------------------------
*/

$modulesPath = ROOTPATH . 'modules/';
$modules = scandir($modulesPath);

foreach ($modules as $module)
{
    if ($module === '.' || $module === '..')
    {
        continue;
    }

    $routesPath = $modulesPath . $module . '/Config/Routes.php';

    if (file_exists($routesPath))
    {
        require $routesPath;
    }
}
$routes->get('/', '\App\Controllers\Home::index');
$routes->get('dashboard', 'Home::dashboard');
$routes->get('live', 'Home::live');
$routes->get('standings', 'Home::standings');
$routes->get('auction', 'Home::auction');
$routes->get('download', 'Home::download');
$routes->get('download/package', 'Home::package');

$routes->group('admin', ['filter' => 'admin'], function($routes){

    $routes->get('/', '\Modules\Admin\Controllers\Dashboard::index');
    $routes->get('settings', '\Modules\Admin\Controllers\Settings::index');
    $routes->post('settings/save', '\Modules\Admin\Controllers\Settings::save');

    $routes->get('menus', '\Modules\Admin\Controllers\MenuController::index');
    $routes->get('menus/create', '\Modules\Admin\Controllers\MenuController::create');
    $routes->post('menus/store', '\Modules\Admin\Controllers\MenuController::store');
    $routes->get('menus/edit/(:num)', '\Modules\Admin\Controllers\MenuController::edit/$1');
    $routes->post('menus/update/(:num)', '\Modules\Admin\Controllers\MenuController::update/$1');
    $routes->get('menus/delete/(:num)', '\Modules\Admin\Controllers\MenuController::delete/$1');

    $routes->get('users', '\Modules\Admin\Controllers\UserController::index');
    $routes->get('users/create', '\Modules\Admin\Controllers\UserController::create');
    $routes->post('users/store', '\Modules\Admin\Controllers\UserController::store');
    $routes->get('users/edit/(:num)', '\Modules\Admin\Controllers\UserController::edit/$1');
    $routes->post('users/update/(:num)', '\Modules\Admin\Controllers\UserController::update/$1');
    $routes->get('users/delete/(:num)', '\Modules\Admin\Controllers\UserController::delete/$1');

    $routes->get('modules', '\Modules\Admin\Controllers\ModuleController::index');
    $routes->get('modules/toggle/(:num)', '\Modules\Admin\Controllers\ModuleController::toggle/$1');

    $routes->get('media', '\Modules\Admin\Controllers\MediaController::index');
    $routes->post('media/upload', '\Modules\Admin\Controllers\MediaController::upload');
    $routes->get('media/delete/(:any)', '\Modules\Admin\Controllers\MediaController::delete/$1');

});