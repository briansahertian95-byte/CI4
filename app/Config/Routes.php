<?php

use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */
$routes->get('/', 'Home::index');
$routes->get('/login', 'Auth::login');
$routes->post('/login/process', 'Auth::loginProcess');
$routes->get('/logout', 'Auth::logout');
$routes->get('/dashboard', 'Dashboard::index', ['filter' => 'auth']);

// Grup Routes yang WAJIB Login terlebih dahulu
$routes->group('', ['filter' => 'auth'], function($routes) {
    // Route Penduduk
    $routes->get('/penduduk', 'Penduduk::index');
    $routes->post('/penduduk/save', 'Penduduk::save');
    $routes->post('/penduduk/update/(:num)', 'Penduduk::update/$1');
    $routes->get('/penduduk/delete/(:num)', 'Penduduk::delete/$1');

    // Route Bansos
    $routes->get('/bansos', 'Bansos::index');
    $routes->post('/bansos/save', 'Bansos::save');
    $routes->post('/bansos/update/(:num)', 'Bansos::update/$1');
    $routes->get('/bansos/delete/(:num)', 'Bansos::delete/$1');

    // Route Penerima
    $routes->get('/penerima', 'Penerima::index');
    $routes->post('/penerima/save', 'Penerima::save');
    $routes->post('/penerima/update/(:num)', 'Penerima::update/$1');
    $routes->get('/penerima/delete/(:num)', 'Penerima::delete/$1');
});