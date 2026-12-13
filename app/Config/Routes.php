<?php

use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */

// Halaman Web Utama & Detail
$routes->get('/', 'WebResepController::index');
$routes->get('resep/(:num)', 'WebResepController::detail/$1');
$routes->get('resep/(:num)', 'WebResepController::detail/$1');
$routes->post('resep/(:num)/suka', 'WebResepController::suka/$1');
$routes->get('sembako/harga', 'WebResepController::daftarSembako');

// Rute pengecekan status API (tanpa filter apikey)
$routes->get('api/status', static function () {
    return service('response')->setJSON([
        'status'  => 'success',
        'message' => 'API Resep Makanan Dinda aktif dan berjalan online!'
    ]);
});

// Grup Endpoint REST API (membutuhkan header/parameter apikey)
$routes->group('api', ['namespace' => 'App\Controllers\Api', 'filter' => 'apikey'], static function ($routes) {
    $routes->get('resep/cari-bahan', 'ResepController::cariByBahan');
    $routes->post('resep/rekomendasi-keranjang', 'ResepController::rekomendasiKeranjang');
    $routes->resource('resep', ['controller' => 'ResepController', 'except' => 'new,edit']);
    $routes->resource('bahan', ['controller' => 'BahanController', 'except' => 'new,edit']);
    $routes->resource('resep_bahan', ['controller' => 'ResepBahanController', 'except' => 'new,edit']);
    $routes->resource('langkah', ['controller' => 'LangkahController', 'except' => 'new,edit']);
});