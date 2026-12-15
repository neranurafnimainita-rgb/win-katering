<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */

// ---- Autentikasi
$routes->get('login', 'Auth::login');
$routes->post('login', 'Auth::attempt');
$routes->post('logout', 'Auth::logout');

// ---- Halaman setelah login (semua peran)
$routes->get('/', 'Dashboard::index', ['filter' => 'auth']);
$routes->get('dashboard', 'Dashboard::index', ['filter' => 'auth']);

// ---- Khusus karyawan
$routes->group('', ['filter' => ['auth', 'role:karyawan']], static function ($routes) {
    // Mengelola Menu Katering
    $routes->get('menu', 'MenuKatering::index');
    $routes->get('menu/tambah', 'MenuKatering::tambah');
    $routes->post('menu/simpan', 'MenuKatering::simpan');
    $routes->get('menu/ubah/(:num)', 'MenuKatering::ubah/$1');
    $routes->post('menu/update/(:num)', 'MenuKatering::update/$1');
    $routes->post('menu/hapus/(:num)', 'MenuKatering::hapus/$1');

    // Menerima Pesanan & Mengelola Data Pesanan
    $routes->get('pesanan', 'Pesanan::index');
    $routes->get('pesanan/tambah', 'Pesanan::tambah');
    $routes->post('pesanan/simpan', 'Pesanan::simpan');
    $routes->get('pesanan/detail/(:num)', 'Pesanan::detail/$1');
    $routes->get('pesanan/ubah/(:num)', 'Pesanan::ubah/$1');
    $routes->post('pesanan/update/(:num)', 'Pesanan::update/$1');
    $routes->post('pesanan/status/(:num)', 'Pesanan::status/$1');
    $routes->post('pesanan/hapus/(:num)', 'Pesanan::hapus/$1');

    // Melakukan Pembayaran
    $routes->get('pembayaran', 'Pembayaran::index');
    $routes->get('pembayaran/bayar/(:num)', 'Pembayaran::bayar/$1');
    $routes->post('pembayaran/simpan/(:num)', 'Pembayaran::simpan/$1');
    $routes->get('pembayaran/nota/(:num)', 'Pembayaran::nota/$1');
});

// ---- Laporan (karyawan membuat, pemilik membuat dan mencetak)
// Lihat Laporan (karyawan) dan Cetak Laporan (pemilik): satu halaman, jenis & periode dipilih lewat form
$routes->get('laporan', 'Laporan::index', ['filter' => ['auth', 'role:karyawan,pemilik']]);
