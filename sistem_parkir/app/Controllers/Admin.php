<?php

namespace App\Controllers;

use App\Controllers\BaseController;

class Admin extends BaseController
{
    public function index()
    {
        // Pastikan pengguna sudah login sebagai Admin
        if (session()->get('user_id') === null ||
            session()->get('role') !== 'admin') {
            return redirect()->to(site_url('login'))
                ->with('error', 'Silakan login sebagai Admin terlebih dahulu.');
        }

        $db = \Config\Database::connect();

        // Mengambil nama Admin
        $nama = session()->get('nama') ?? 'Admin';

        // Menghitung jumlah akun
        $totalAkun = $db->table('users')->countAllResults();

        $totalOwner = $db->table('users')
            ->where('role', 'owner')
            ->countAllResults();

        $totalAdmin = $db->table('users')
            ->where('role', 'admin')
            ->countAllResults();

        $totalPetugas = $db->table('users')
            ->where('role', 'petugas')
            ->countAllResults();

        // Menghitung permintaan bantuan yang masih menunggu
        $totalBantuanMenunggu = $db->table('permintaan_bantuan')
            ->where('status', 'Menunggu')
            ->countAllResults();

        $data = [
            'nama' => $nama,
            'totalAkun' => $totalAkun,
            'totalOwner' => $totalOwner,
            'totalAdmin' => $totalAdmin,
            'totalPetugas' => $totalPetugas,
            'totalBantuanMenunggu' => $totalBantuanMenunggu,
        ];

        return view('Admin/index', $data);
    }
}
