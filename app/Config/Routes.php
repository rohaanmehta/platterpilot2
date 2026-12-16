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
$routes->get('cms', 'Cms::dashboard');
$routes->get('cms/profile', 'Cms::profile');
$routes->get('cms/qr-codes', 'Cms::qrCodes');
$routes->get('cms/kitchen', 'Cms::kitchen');
$routes->get('cms/kitchen/updates', 'Cms::kitchenUpdates');
$routes->get('cms/order-history', 'Cms::orderHistory');
$routes->get('cms/reviews', 'Cms::reviews');
$routes->post('cms/kitchen/orders/(:num)', 'Cms::updateKitchenOrder/$1', ['filter' => 'csrf']);
$routes->post('cms/qr-codes/call-to-waiter', 'Cms::saveCallToWaiter', ['filter' => 'csrf']);
$routes->get('cms/menu-settings', 'Cms::menuSettings');
$routes->post('cms/menu-settings/save', 'Cms::saveMenuSettings', ['filter' => 'csrf']);
$routes->post('cms/menu-settings/bestsellers', 'Cms::saveBestsellerSettings', ['filter' => 'csrf']);
$routes->post('cms/menu-settings/banner', 'Cms::saveBannerSettings', ['filter' => 'csrf']);
$routes->get('cms/products', 'Cms::products');
$routes->post('cms/products/save', 'Cms::saveProduct', ['filter' => 'csrf']);
$routes->post('cms/products/delete/(:num)', 'Cms::deleteProduct/$1', ['filter' => 'csrf']);
$routes->get('cms/categories', 'Cms::categories');
$routes->post('cms/categories/save', 'Cms::saveCategory', ['filter' => 'csrf']);
$routes->post('cms/categories/delete/(:num)', 'Cms::deleteCategory/$1', ['filter' => 'csrf']);
$routes->post('(:num)/cart/add', 'Home::addCartItem/$1');
$routes->post('(:num)/cart/update', 'Home::updateCartItem/$1');
$routes->post('(:num)/call-waiter', 'Home::callWaiter/$1', ['filter' => 'csrf']);
$routes->post('(:num)/orders', 'Home::placeOrder/$1', ['filter' => 'csrf']);
$routes->post('(:num)/reviews', 'Home::submitReview/$1', ['filter' => 'csrf']);
$routes->get('/(:any)', 'Home::index/$1');

// $routes->get('(:num)',  'Home::index/$1');

