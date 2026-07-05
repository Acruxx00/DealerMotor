<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */

// =============================================
// ROUTE PUBLIC — Katalog Motor
// =============================================
$routes->get('/', 'Home::index');
$routes->get('/motor', 'Motor::index');
$routes->get('/motor/(:num)', 'Motor::detail/$1');

// =============================================
// ROUTE API — Data Helpers
// =============================================
$routes->get('/api/motor-warna/(:num)', 'Api::motorWarna/$1');

// =============================================
// ROUTE AUTH — Login, Register, Logout
// =============================================
$routes->get('/login', 'Auth::login');
$routes->post('/login', 'Auth::attemptLogin');
$routes->get('/register', 'Auth::register');
$routes->post('/register', 'Auth::attemptRegister');
$routes->get('/logout', 'Auth::logout');

// =============================================
// ROUTE DASHBOARD — Semua level yang login
// =============================================
$routes->get('/dashboard', 'Dashboard::index', ['filter' => 'auth']);

// =============================================
// ROUTE CUSTOMER (Level 3)
// =============================================
$routes->group('customer', ['filter' => 'auth:3'], function ($routes) {
    // Profil
    $routes->get('profil', 'CustomerProfil::index');
    $routes->post('profil/update', 'CustomerProfil::update');

    // Riwayat Transaksi
    $routes->get('transaksi', 'CustomerTransaksi::index');
    $routes->get('transaksi/(:num)', 'CustomerTransaksi::detail/$1');

    // Proses Pembelian Online
    $routes->get('beli/(:num)', 'CustomerBeli::index/$1');
    $routes->post('beli/(:num)', 'CustomerBeli::proses/$1');

    // Upload Bukti Bayar
    $routes->post('bayar/(:num)', 'CustomerBeli::bayar/$1');

    // Pilih Tanggal Serah Terima
    $routes->post('tanggal-serah/(:num)', 'CustomerBeli::tanggalSerah/$1');

    // Upload Bukti Terima
    $routes->post('bukti-terima/(:num)', 'CustomerBeli::uploadBuktiTerima/$1');
});

// =============================================
// ROUTE ADMIN (Level 1)
// =============================================
$routes->group('admin', ['filter' => 'auth:1'], function ($routes) {
    // --- CRUD Stok Motor ---
    $routes->get('motor', 'AdminMotor::index');
    $routes->get('motor/create', 'AdminMotor::create');
    $routes->post('motor/store', 'AdminMotor::store');
    $routes->get('motor/edit/(:num)', 'AdminMotor::edit/$1');
    $routes->post('motor/update/(:num)', 'AdminMotor::update/$1');
    $routes->post('motor/delete/(:num)', 'AdminMotor::delete/$1');

    // --- Data Pelanggan Offline ---
    $routes->get('pelanggan', 'AdminPelanggan::index');
    $routes->get('pelanggan/create', 'AdminPelanggan::create');
    $routes->post('pelanggan/store', 'AdminPelanggan::store');

    // --- Transaksi Offline ---
    $routes->get('transaksi-offline', 'AdminTransaksiOffline::index');
    $routes->get('transaksi-offline/create', 'AdminTransaksiOffline::create');
    $routes->post('transaksi-offline/store', 'AdminTransaksiOffline::store');

    // --- Validasi Pembayaran ---
    $routes->get('pembayaran', 'AdminPembayaran::index');
    $routes->get('pembayaran/(:num)', 'AdminPembayaran::detail/$1');
    $routes->post('pembayaran/validasi-cash/(:num)', 'AdminPembayaran::validasiCash/$1');
    $routes->post('pembayaran/setujui-leasing/(:num)', 'AdminPembayaran::setujuiLeasing/$1');
    $routes->post('pembayaran/tolak-leasing/(:num)', 'AdminPembayaran::tolakLeasing/$1');

    // --- Input Serah Terima Offline ---
    $routes->post('serah-terima/input/(:num)', 'AdminSerahTerima::input/$1');
    $routes->get('serah-terima/(:num)', 'AdminSerahTerima::detail/$1');
    $routes->post('serah-terima/update-status-pengiriman/(:num)', 'AdminSerahTerima::updateStatusPengiriman/$1');
    $routes->post('serah-terima/mark-complete/(:num)', 'AdminSerahTerima::markOrderComplete/$1');
    $routes->post('serah-terima/validasi-ongkir/(:num)', 'AdminSerahTerima::validasiOngkir/$1');
});

// =============================================
// ROUTE GUDANG (Level 2)
// =============================================
$routes->group('gudang', ['filter' => 'auth:2'], function ($routes) {
    // PDI
    $routes->get('pdi', 'GudangPDI::index');
    $routes->get('pdi/(:num)', 'GudangPDI::form/$1');
    $routes->post('pdi/submit/(:num)', 'GudangPDI::submit/$1');

    // Lihat Serah Terima
    $routes->get('serah-terima', 'GudangSerahTerima::index');
    $routes->get('serah-terima/(:num)', 'GudangSerahTerima::detail/$1');
    $routes->post('serah-terima/terima/(:num)', 'GudangSerahTerima::terima/$1');
    $routes->post('serah-terima/tolak/(:num)', 'GudangSerahTerima::tolak/$1');
});

// =============================================
// ROUTE OWNER (Level 0)
// =============================================
$routes->group('owner', ['filter' => 'auth:0'], function ($routes) {
    // Laporan
    $routes->get('laporan', 'OwnerLaporan::index');
    $routes->get('laporan/excel', 'OwnerLaporan::excel');

    // Lihat Transaksi (read-only)
    $routes->get('transaksi', 'OwnerTransaksi::index');
    $routes->get('transaksi/(:num)', 'OwnerTransaksi::detail/$1');
});

$routes->group('admin', ['filter' => 'auth'], function ($routes) {
    // ... route admin lainnya
    $routes->get('verifikasi', 'AdminVerifikasi::index');
    $routes->get('verifikasi/(:num)', 'AdminVerifikasi::detail/$1');
    $routes->post('verifikasi/approve/(:num)', 'AdminVerifikasi::approve/$1');
    $routes->post('verifikasi/reject/(:num)', 'AdminVerifikasi::reject/$1');
});
