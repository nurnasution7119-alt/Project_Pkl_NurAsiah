<?php

use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */
$routes->get('/', 'Home::index');

// ==========================================
// LOGIN, LOGOUT, DAN GANTI PASSWORD
// ==========================================
$routes->get('login', 'Auth::login');
$routes->post('login', 'Auth::authenticate');
$routes->get('logout', 'Auth::logout');

$routes->get('change-password', 'Auth::changePassword');
$routes->post('change-password', 'Auth::processChangePassword');
// ==========================================
// MASTER
// ==========================================
$routes->get('master/dashboard', 'Master::dashboard');
// ==========================================
// REGISTER
// ==========================================
$routes->get('register', 'Auth::register');
$routes->post('register', 'Auth::processRegister');

// ==========================================
// VERIFIKASI EMAIL
// ==========================================
$routes->get('verify-email', 'Auth::verifyEmail');
$routes->post('verify-email', 'Auth::processVerifyEmail');
$routes->post('resend-otp', 'Auth::resendOtp');

// ==========================================
// FORGOT PASSWORD
// ==========================================
$routes->get('forgot-password', 'Auth::forgotPassword');
$routes->post('forgot-password', 'Auth::processForgotPassword');
$routes->get('reset-password', 'Auth::resetPassword');
$routes->post('reset-password', 'Auth::processResetPassword');

// ==========================================
// DASHBOARD OWNER
// ==========================================
$routes->get('owner/dashboard', 'Owner::dashboard');

// PROFIL OWNER
$routes->get('owner/profil', 'Owner::profil');
$routes->post('owner/profil', 'Owner::profil');

// MANAJEMEN AKUN
$routes->get('owner/akun', 'Owner::akun');
$routes->post('owner/akun', 'Owner::akun');
$routes->get('owner/tambah', 'Owner::tambah');
$routes->post('owner/simpan', 'Owner::simpan');

// KARTU NFC
$routes->get('owner/kartu-nfc', 'Owner::kartuNfc');
$routes->post('owner/kartu-nfc', 'Owner::kartuNfc');

// ==========================================
// DASHBOARD ADMIN
// ==========================================
$routes->get('admin', 'Admin::index');
$routes->get('admin/dashboard', 'Admin::index');

// DATA KENDARAAN
$routes->get('kendaraan', 'Kendaraan::index');
$routes->post('kendaraan/tambah', 'Kendaraan::tambah');
$routes->post('kendaraan/edit', 'Kendaraan::edit');
$routes->post('kendaraan/hapus/(:num)', 'Kendaraan::hapus/$1');

// LAPORAN PARKIR
$routes->get('laporan', 'Laporan::index');
$routes->post('laporan/hapus/(:num)', 'Laporan::hapus/$1');

// MONITORING PERANGKAT
$routes->get('perangkat', 'Perangkat::index');
$routes->post('perangkat/kontrol-sensor', 'Perangkat::kontrolSensor');
$routes->post('perangkat/kontrol-palang', 'Perangkat::kontrolPalang');

// KARTU LANGGANAN
$routes->get('kartu-langganan', 'KartuLangganan::index');
$routes->post('kartu-langganan/simpan', 'KartuLangganan::simpan');
$routes->post('kartu-langganan/ubah-status/(:num)', 'KartuLangganan::ubahStatus/$1');

// RIWAYAT PERANGKAT
$routes->get('riwayat-perangkat', 'RiwayatPerangkat::index');

// BANTUAN ADMIN
$routes->get('bantuan', 'Bantuan::index');
$routes->post('bantuan/ubah-status', 'Bantuan::ubahStatus');

// ==========================================
// DASHBOARD PETUGAS
// ==========================================
$routes->get('petugas', 'DashboardPetugas::index');
$routes->get('petugas/dashboard', 'DashboardPetugas::index');
$routes->get('petugas/masuk', 'PetugasMasuk::index');
$routes->post('petugas/masuk/simpan', 'PetugasMasuk::simpan');
$routes->get('petugas/tiket', 'PetugasTiket::index');
// KENDARAAN MASUK
$routes->get('petugas/masuk', 'PetugasMasuk::index');
$routes->post('petugas/masuk/simpan', 'PetugasMasuk::simpan');
$routes->post('petugas/masuk/tutup-palang', 'PetugasMasuk::tutupPalang');
// KENDARAAN KELUAR
$routes->get('petugas/keluar', 'PetugasKeluar::index');
$routes->post('petugas/keluar', 'PetugasKeluar::proses');
$routes->post('petugas/keluar/tutup-palang', 'PetugasKeluar::tutupPalang');
// KENDARAAN KELUAR
$routes->get('petugas/keluar', 'PetugasKeluar::index');
$routes->post('petugas/keluar', 'PetugasKeluar::index');
$routes->post('petugas/keluar/tutup-palang', 'PetugasKeluar::tutupPalang');

// RIWAYAT PARKIR
$routes->get('petugas/riwayat', 'PetugasRiwayat::index');

// BANTUAN PETUGAS
$routes->match(['get', 'post'], 'petugas/bantuan', 'PetugasBantuan::index');

// TIKET PARKIR
$routes->get('petugas/tiket', 'PetugasTiket::index');
// ==========================================
// MASTER - MANAJEMEN HAK AKSES
// ==========================================
$routes->get('hak-akses', 'HakAkses::index');
$routes->get('hak-akses/tambah', 'HakAkses::tambah');
$routes->post('hak-akses/simpan', 'HakAkses::simpan');
$routes->get('hak-akses/edit/(:num)', 'HakAkses::edit/$1');
$routes->post('hak-akses/update/(:num)', 'HakAkses::update/$1');
$routes->post('hak-akses/hapus/(:num)', 'HakAkses::hapus/$1');

// PENGATURAN HAK AKSES AKUN
$routes->get('hak-akses/akun', 'HakAkses::akun');
$routes->post('hak-akses/akun/simpan', 'HakAkses::simpanAkun');

// ==========================================
// MANAJEMEN RFID
// ==========================================
$routes->get('rfid', 'Rfid::index');
$routes->post('rfid/simpan', 'Rfid::simpan');
// ==========================================
// KENDARAAN PETUGAS
// ==========================================
$routes->get('petugas/kendaraan', 'PetugasKendaraan::index');
$routes->post('petugas/kendaraan/simpan', 'PetugasKendaraan::simpan');

// ==========================================
// HALAMAN PELANGGAN
// ==========================================
$routes->get('pelanggan/dashboard', 'Pelanggan::index');
$routes->get('pelanggan', 'Pelanggan::index');
$routes->get('pelanggan/logout', 'Auth::logout');
$routes->get('pelanggan/profil', 'Pelanggan::profil');
$routes->post('pelanggan/profil/update', 'Pelanggan::updateProfil');
$routes->post('pelanggan/profil/password', 'Pelanggan::ubahPassword');

// ==========================================
// NOTIFIKASI PELANGGAN
// ==========================================
$routes->get('pelanggan/notifikasi', 'NotifikasiPelanggan::index');
$routes->get('pelanggan/notifikasi/baca/(:num)', 'NotifikasiPelanggan::baca/$1');