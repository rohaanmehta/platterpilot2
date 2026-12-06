<?php

use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */

$routes->get('(:num)', static function ($id) {
    return 'Working ID: ' . $id;
});

$routes->get('/', 'Home::index');
$routes->get('/test', 'Home::test');
$routes->get('(:num)',  'Home::index/$1');

