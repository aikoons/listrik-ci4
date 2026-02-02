<?php

use CodeIgniter\Router\RouteCollection;

/**
 * Routes untuk Aplikasi Pembayaran Listrik Pascabayar
 * 
 * @var RouteCollection $routes
 */

// =====================================================
// Public Routes (No Auth Required)
// =====================================================

// Default route - redirect to login
$routes->get('/', 'Auth::login');

// Auth Routes
$routes->get('/auth/login', 'Auth::login');
$routes->post('/auth/login', 'Auth::processLogin');
$routes->get('/auth/logout', 'Auth::logout');

// =====================================================
// Protected Routes (Auth Required)
// =====================================================

$routes->group('', ['filter' => 'auth'], function ($routes) {

    // Dashboard
    $routes->get('/dashboard', 'Dashboard::index');

    // Pelanggan Routes (Admin Only)
    $routes->group('pelanggan', ['filter' => 'auth:admin'], function ($routes) {
        $routes->get('/', 'Pelanggan::index');
        $routes->get('create', 'Pelanggan::create');
        $routes->post('store', 'Pelanggan::store');
        $routes->get('view/(:num)', 'Pelanggan::view/$1');
        $routes->get('edit/(:num)', 'Pelanggan::edit/$1');
        $routes->post('update/(:num)', 'Pelanggan::update/$1');
        $routes->get('delete/(:num)', 'Pelanggan::delete/$1');
        $routes->get('search', 'Pelanggan::search');
    });

    // Penggunaan Routes
    $routes->group('penggunaan', function ($routes) {
        $routes->get('/', 'Penggunaan::index');
        $routes->get('create', 'Penggunaan::create');
        $routes->post('store', 'Penggunaan::store');
        $routes->get('edit/(:num)', 'Penggunaan::edit/$1');
        $routes->post('update/(:num)', 'Penggunaan::update/$1');
        $routes->get('delete/(:num)', 'Penggunaan::delete/$1');
        $routes->get('getLastMeter', 'Penggunaan::getLastMeter');
    });

    // Tagihan Routes
    $routes->group('tagihan', function ($routes) {
        $routes->get('/', 'Tagihan::index');
        $routes->get('detail/(:num)', 'Tagihan::detail/$1');
        $routes->get('bayar/(:num)', 'Tagihan::bayar/$1');
        $routes->get('unpaid', 'Tagihan::unpaid');
        $routes->get('overdue', 'Tagihan::overdue');
        $routes->get('print/(:num)', 'Tagihan::print/$1');
    });
});
