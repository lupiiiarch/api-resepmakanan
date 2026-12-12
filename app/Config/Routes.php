<?php

use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */
$routes->get('/', 'WebResepController::index');
$routes->get('resep/(:num)', 'WebResepController::detail/$1');
$routes->post('resep/rekomendasi-keranjang', 'ResepController::rekomendasiKeranjang');

$routes->group('api', ['namespace' => 'App\Controllers\Api', 'filter' => 'apikey'], static function ($routes) {
    $routes->get('resep/cari-bahan', 'ResepController::cariByBahan');
    $routes->resource('resep', ['controller' => 'ResepController', 'except' => 'new,edit']);
    $routes->resource('bahan', ['controller' => 'BahanController', 'except' => 'new,edit']);
    $routes->resource('resep_bahan', ['controller' => 'ResepBahanController', 'except' => 'new,edit']);
    $routes->resource('langkah', ['controller' => 'LangkahController', 'except' => 'new,edit']);
});
