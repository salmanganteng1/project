<?php

use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */
$routes->get('/', 'Auth::login');

$routes->get('/login', 'Auth::login');
$routes->post('/login', 'Auth::attempt');
$routes->get('/logout', 'Auth::logout');

$routes->group('', ['filter' => 'auth'], static function ($routes) {
    $routes->get('/dashboard', 'Dashboard::index');

    $routes->resource('cafe', ['controller' => 'Cafe']);
    $routes->resource('kriteria', ['controller' => 'Kriteria']);

    $routes->get('/penilaian', 'Penilaian::index');
    $routes->post('/penilaian/store', 'Penilaian::store');

    $routes->get('/perhitungan/roc', 'Perhitungan::rocForm');
    $routes->post('/perhitungan/roc', 'Perhitungan::saveRoc');
    $routes->get('/perhitungan/hitung', 'Perhitungan::hitungSmart');
    $routes->get('/hasil', 'Perhitungan::hasil');
});
