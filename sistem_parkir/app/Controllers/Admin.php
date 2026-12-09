<?php

namespace App\Controllers;

use App\Controllers\BaseController;

class Admin extends BaseController
{
    public function index()
    {
        // Pastikan pengguna sudah login sebagai Admin
        if (
            session()->get('user_id') === null ||
            session()->get('role') !== 'admin'
        ) {
            return redirect()->to(site_url('login'))
                ->with('error', 'Silakan login sebagai Admin terlebih dahulu.');
        }

        $db = \Config\Database::connect();

        // Mengambil nama Admin
        $nama = session()->get('nama') ?? 'Admin';

        // Mengecek hak akses Manajemen RFID
        $aksesRfid = $db->table('user_hak_akses uha')
            ->join(
                'hak_akses_menu ham',
                'ham.hak_akses_id = uha.hak_akses_id'
            )
            ->where('uha.user_id', (int) session()->get('user_id'))
            ->where('ham.kode_menu', 'rfid')
            ->countAllResults() > 0;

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
            'aksesRfid' => $aksesRfid,
        ];

        return view('Admin/index', $data);
    }
}
