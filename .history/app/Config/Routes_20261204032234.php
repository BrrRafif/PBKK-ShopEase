<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 *
 * Semua route ditulis manual (auto routing tidak dipakai).
 * Pola URL mengikuti HOL ShopEase. Setiap route diberi nama ('as')
 * agar link di view dibuat dengan url_to('nama.route').
 */

// Homepage dan halaman publik (HOL Praktikum 3)
$routes->get('/', 'HomeController::index', ['as' => 'home']);
$routes->get('about', 'HomeController::about', ['as' => 'about']);
$routes->get('contact', 'HomeController::contact', ['as' => 'contact']);

// Katalog dan detail produk (HOL Praktikum 7)
// Detail produk memakai slug karena PRD menetapkan slug sebagai identitas URL produk.
$routes->get('catalog', 'ProductController::catalog', ['as' => 'catalog']);
$routes->get('catalog/(:segment)', 'ProductController::catalog/$1', ['as' => 'catalog.category']);
$routes->get('product/(:segment)', 'ProductController::detail/$1', ['as' => 'product.detail']);

// Authentication (HOL Authentication). Route POST register, login,
// dan logout ditambahkan pada pertemuan Authentication.
$routes->get('register', 'AuthController::register', ['as' => 'register']);
$routes->get('login', 'AuthController::login', ['as' => 'login']);

// Area customer (nanti diberi filter auth:customer)
$routes->get('cart', 'CartController::index', ['as' => 'cart']);
$routes->get('checkout', 'CheckoutController::index', ['as' => 'checkout']);
$routes->get('orders', 'OrderController::index', ['as' => 'orders']);
$routes->get('orders/(:segment)', 'OrderController::detail/$1', ['as' => 'orders.detail']);

// Panel admin (nanti diberi filter auth:admin)
$routes->group('admin', ['namespace' => 'App\Controllers\Admin'], static function ($routes) {
    $routes->get('/', 'DashboardController::index', ['as' => 'admin.dashboard']);

    // CRUD kategori (HOL Praktikum 4). Route POST store/update/delete ditambahkan pada pertemuan CRUD.
    $routes->get('categories', 'CategoryController::index', ['as' => 'admin.categories']);
    $routes->get('categories/create', 'CategoryController::create', ['as' => 'admin.categories.create']);
    $routes->get('categories/edit/(:num)', 'CategoryController::edit/$1', ['as' => 'admin.categories.edit']);

    // CRUD produk (HOL Praktikum 5)
    $routes->get('products', 'ProductController::index', ['as' => 'admin.products']);
    $routes->get('products/create', 'ProductController::create', ['as' => 'admin.products.create']);
    $routes->get('products/edit/(:num)', 'ProductController::edit/$1', ['as' => 'admin.products.edit']);

    // Pesanan, pembayaran, pelanggan, laporan (HOL Praktikum 9–11)
    $routes->get('orders', 'OrderController::index', ['as' => 'admin.orders']);
    $routes->get('orders/(:segment)', 'OrderController::detail/$1', ['as' => 'admin.orders.detail']);
    $routes->get('payments', 'PaymentController::index', ['as' => 'admin.payments']);
    $routes->get('customers', 'CustomerController::index', ['as' => 'admin.customers']);
    $routes->get('reports', 'ReportController::index', ['as' => 'admin.reports']);
});

// Panel operator (HOL Authentication; nanti diberi filter auth:operator)
$routes->group('operator', ['namespace' => 'App\Controllers\Operator'], static function ($routes) {
    $routes->get('/', 'DashboardController::index', ['as' => 'operator.dashboard']);
    $routes->get('orders/(:segment)', 'OrderController::detail/$1', ['as' => 'operator.orders.detail']);
});
