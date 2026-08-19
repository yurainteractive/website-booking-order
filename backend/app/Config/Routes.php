<?php

use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */
$routes->get('/', 'Home::index');

$routes->group('api/v1', static function ($routes){

  $routes->get(
    'categories',
    '\App\Controllers\Api\V1\Public\CategoryController::index'
  );

  $routes->get(
    'menus',
    '\App\Controllers\Api\V1\Public\MenuController::index'
  );

  $routes->get(
    'menus/(:num)',
    '\App\Controllers\Api\V1\Public\MenuController::show/$1'
  );

});
