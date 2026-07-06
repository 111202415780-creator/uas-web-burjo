<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */

// =======================
// HALAMAN UTAMA
// =======================

// Saat membuka http://localhost:8080 langsung ke Login
$routes->get('/', 'Auth::index');

// =======================
// AUTH
// =======================

$routes->get('login', 'Auth::index');
$routes->post('login/proses', 'Auth::proses');
$routes->get('logout', 'Auth::logout');

// =======================
// DASHBOARD
// =======================

$routes->get('dashboard', 'Dashboard::index');

// =======================
// MENU
// =======================

$routes->get('menu', 'Menu::index');
$routes->get('menu/tambah', 'Menu::tambah');
$routes->post('menu/simpan', 'Menu::simpan');
$routes->get('menu/edit/(:num)', 'Menu::edit/$1');
$routes->post('menu/update/(:num)', 'Menu::update/$1');
$routes->get('menu/hapus/(:num)', 'Menu::hapus/$1');
$routes->get('pdf', 'Pdf::index');

// =======================
// PELANGGAN
// =======================

$routes->get('pelanggan', 'Pelanggan::index');
$routes->get('pelanggan/tambah', 'Pelanggan::tambah');
$routes->post('pelanggan/simpan', 'Pelanggan::simpan');
$routes->get('pelanggan/edit/(:num)', 'Pelanggan::edit/$1');
$routes->post('pelanggan/update/(:num)', 'Pelanggan::update/$1');
$routes->get('pelanggan/hapus/(:num)', 'Pelanggan::hapus/$1');
$routes->get('cart','Cart::index');

$routes->get('cart/insert/(:num)','Cart::insert/$1');

$routes->post('cart/update','Cart::update');

$routes->get('cart/remove/(:num)','Cart::remove/$1');

$routes->get('cart/destroy','Cart::destroy');
$routes->get('checkout', 'Checkout::index');
$routes->post('checkout/simpan', 'Checkout::simpan');