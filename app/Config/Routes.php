<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */

// ================= FRONTEND WEBSITE =================
$routes->get('/', 'Home::index');
$routes->get('/home', 'Home::index');
$routes->get('/tentang-toko', 'Home::about');
$routes->get('/kategori-produk', 'CategoryController::index');
$routes->get('/produk', 'ProductController::index');
$routes->get('/produk/detail/(:num)', 'Home::productDetail/$1');
$routes->get('/kontak', 'Home::contact');

// ================= AUTH =================
$routes->get('/login', 'Auth::login');
$routes->post('/cekLogin', 'Auth::cekLogin');
$routes->get('/logout', 'Auth::logout');
$routes->get('/register', 'Auth::register');
$routes->post('/saveRegister', 'Auth::saveRegister');

// Google OAuth
$routes->get('/auth/google', 'Auth::googleLogin');
$routes->get('/auth/google/callback', 'Auth::googleCallback');
$routes->get('/auth/callback', 'Auth::googleCallback');

// ================= ADMIN DASHBOARD =================
$routes->group('admin', static function ($routes) {
    $routes->get('/', 'AdminController::index');
    
    // Admin Products
    $routes->get('products', 'AdminController::products');
    $routes->get('products/create', 'AdminController::productsCreate');
    $routes->post('products/store', 'AdminController::productsStore');
    
    // Admin Categories, Users, Orders
    $routes->get('categories', 'AdminController::categories');
    $routes->get('users', 'AdminController::users');
    $routes->get('orders', 'AdminController::orders');
});

// ================= CASHIER DASHBOARD =================
$routes->group('cashier', static function ($routes) {
    $routes->get('/', 'CashierController::index');
    $routes->get('orders', 'CashierController::orders');
    $routes->get('orders/verify/(:num)', 'CashierController::verifyPayment/$1');
});

// ================= CUSTOMER DASHBOARD =================
$routes->group('customer', static function ($routes) {
    $routes->get('/', 'CustomerController::index');
    $routes->get('orders', 'CustomerController::orders');
});

// Midtrans webhook route
$routes->post('/midtrans/callback', 'MidtransController::callback');

// ================= CART =================
$routes->get('/cart', 'CartController::index');
$routes->get('/cart/add/(:num)', 'CartController::add/$1');
$routes->get('/checkout', 'CartController::checkout');
$routes->post('/checkout/process', 'CartController::processCheckout');