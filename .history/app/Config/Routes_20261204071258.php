<?php

use CodeIgniter\Router\RouteCollection;

$routes->get('/', 'HomeController::index', ['as' => 'home']);
$routes->get('about', 'HomeController::about', ['as' => 'about']);
$routes->get('contact', 'HomeController::contact', ['as' => 'contact']);

$routes->get('catalog', 'ProductController::catalog', ['as' => 'catalog']);
$routes->get('catalog/(:segment)', 'ProductController::catalog/$1', ['as' => 'catalog.category']);
$routes->get('product/(:segment)', 'ProductController::detail/$1', ['as' => 'product.detail']);

$routes->get('register', 'AuthController::register', ['as' => 'register']);
$routes->get('login', 'AuthController::login', ['as' => 'login']);

$routes->get('cart', 'CartController::index', ['as' => 'cart']);
$routes->get('checkout', 'CheckoutController::index', ['as' => 'checkout']);
$routes->get('orders', 'OrderController::index', ['as' => 'orders']);
$routes->get('orders/(:segment)', 'OrderController::detail/$1', ['as' => 'orders.detail']);

$routes->group('admin', ['namespace' => 'App\Controllers\Admin'], static function ($routes) {
    $routes->get('/', 'DashboardController::index', ['as' => 'admin.dashboard']);

    $routes->get('categories', 'CategoryController::index', ['as' => 'admin.categories']);
    $routes->get('categories/create', 'CategoryController::create', ['as' => 'admin.categories.create']);
    $routes->get('categories/edit/(:num)', 'CategoryController::edit/$1', ['as' => 'admin.categories.edit']);

    $routes->get('products', 'ProductController::index', ['as' => 'admin.products']);
    $routes->get('products/create', 'ProductController::create', ['as' => 'admin.products.create']);
    $routes->get('products/edit/(:num)', 'ProductController::edit/$1', ['as' => 'admin.products.edit']);

    $routes->get('orders', 'OrderController::index', ['as' => 'admin.orders']);
    $routes->get('orders/(:segment)', 'OrderController::detail/$1', ['as' => 'admin.orders.detail']);
    $routes->get('payments', 'PaymentController::index', ['as' => 'admin.payments']);
    $routes->get('customers', 'CustomerController::index', ['as' => 'admin.customers']);
    $routes->get('reports', 'ReportController::index', ['as' => 'admin.reports']);
});

$routes->group('operator', ['namespace' => 'App\Controllers\Operator'], static function ($routes) {
    $routes->get('/', 'DashboardController::index', ['as' => 'operator.dashboard']);
    $routes->get('orders/(:segment)', 'OrderController::detail/$1', ['as' => 'operator.orders.detail']);
});
