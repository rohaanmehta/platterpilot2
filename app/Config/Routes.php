<?php

use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */

// $routes->get('/(:num)', static function ($id) {
//     return 'Working ID: ' . $id;
// });

$routes->get('/', 'Home::test');
$routes->post('register', 'Auth::register', ['filter' => 'csrf']);
$routes->post('login', 'Auth::login', ['filter' => 'csrf']);
$routes->post('logout', 'Auth::logout', ['filter' => 'csrf']);
$routes->get('/(:any)', 'Home::index/$1');

// $routes->get('(:num)',  'Home::index/$1');

