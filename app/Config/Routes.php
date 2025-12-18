<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */

// =========================
// HOME / USER DASHBOARD
// =========================
$routes->get('/', 'Page::dashboardUser');
$routes->get('/user/dashboard', 'Page::dashboardUser');

// =========================
// LOGIN ADMIN
// =========================
$routes->get('/admin/login', 'Auth::login');
$routes->post('/admin/login/process', 'Auth::loginProcess');

// FIX ERROR — tambahan route
$routes->post('/login/process', 'Auth::loginProcess');

// LOGOUT
$routes->get('/admin/logout', 'Auth::logout');

// =========================
// ADMIN DASHBOARD
// =========================
$routes->get('/admin/dashboard', 'Admin::dashboard');

// =========================
// ADMIN PRODUCT MANAGEMENT
// =========================
$routes->get('/admin/products', 'Admin::products');
$routes->get('/admin/products/create', 'Admin::createProduct');
$routes->post('/admin/products/store', 'Admin::storeProduct');
$routes->get('/admin/products/edit/(:num)', 'Admin::editProduct/$1');
$routes->post('/admin/products/update/(:num)', 'Admin::updateProduct/$1');
$routes->get('/admin/products/delete/(:num)', 'Admin::deleteProduct/$1');

// =========================
// ADMIN ORDER MANAGEMENT (langsung ubah status)
// =========================
$routes->get('/admin/orders/update/(:num)', 'Admin::updateStatus/$1');

// =========================
// CART
// =========================
$routes->get('/cart', 'Cart::index');
$routes->get('/cart/add/(:num)', 'Cart::add/$1');
$routes->post('/cart/plus/(:num)', 'Cart::plus/$1');
$routes->post('/cart/minus/(:num)', 'Cart::minus/$1');
$routes->post('/cart/delete/(:num)', 'Cart::delete/$1');
$routes->post('/cart/clear', 'Cart::clear');
$routes->get('/cart/checkout', 'Cart::checkout');
$routes->post('/cart/confirm', 'Cart::confirm');

// =========================
// ORDER (USER)
// =========================
$routes->get('/orders/repeat/(:num)', 'Order::repeat/$1');
$routes->get('/user/order/history', 'Order::history');

// =========================
// TESTIMONI
// =========================
$routes->get('/testimoni', 'Testimoni::index');
$routes->get('/testimoni/create/(:num)', 'Testimoni::create/$1');
$routes->post('/testimoni/save', 'Testimoni::save');

// =========================
// API
// =========================
$routes->resource('api/products', ['controller' => 'Api\ProductApi']);

// =========================
// FEEDBACK
// =========================
$routes->post('/feedback/submit', 'Feedback::submit');
$routes->get('/admin/feedback', 'Feedback::list');

// =========================
// PAGE
// =========================
$routes->get('/produk', 'Page::produk');
$routes->get('/tentang', 'Page::tentang');
$routes->get('/kontak', fn() => view('page/kontak'));
$routes->get('/contact', fn() => redirect()->to('/kontak'));

// =========================
// ADMIN PROFILE
// =========================
$routes->get('/admin/profile', 'Admin::profile');
$routes->post('/admin/update', 'Admin::update');
$routes->post('/admin/delete', 'Admin::delete');

$routes->get('/admin/hash', 'Admin::generateHash');

// =========================
// ADMIN MANAGEMENT
// =========================
$routes->get('/admin/add', 'AdminAuth::create');
$routes->post('/admin-auth/store', 'AdminAuth::store');

$routes->get('/admin/manage', 'AdminManagement::index');
$routes->get('/admin/manage/edit/(:num)', 'AdminManagement::edit/$1');
$routes->post('/admin/manage/update/(:num)', 'AdminManagement::update/$1');
$routes->get('/admin/manage/delete/(:num)', 'AdminManagement::delete/$1');

// =========================
// STRUK PEMBELIAN
// =========================
$routes->get('/struk/(:num)', 'OrderReceiptController::index/$1');

// ==================
// CHECKOUT
// ==================
$routes->get('/checkout', 'Cart::checkout');

// ==================
// PROSES ORDER & MIDTRANS
// ==================
$routes->post('/cart/confirm', 'Cart::confirm');

// ==================
// CALLBACK MIDTRANS (WAJIB)
// ==================
$routes->post('/midtrans/callback', 'Cart::callback');

// ==================
// HALAMAN HASIL
// ==================
$routes->get('/order/success', 'Order::success');

