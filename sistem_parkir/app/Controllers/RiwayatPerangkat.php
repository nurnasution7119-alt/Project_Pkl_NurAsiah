<?php

namespace App\Controllers;

class RiwayatPerangkat extends BaseController
{
    public function index()
    {
        // Periksa login dan hak akses Admin
        if (
            !session()->get('user_id') ||
            session()->get('role') !== 'admin'
        ) {
            return redirect()->to(base_url('login'));
        }

        $db = \Config\Database::connect();

        // Ambil seluruh riwayat perangkat
        $riwayat = $db->table('riwayat_perangkat')
            ->orderBy('waktu', 'DESC')
            ->orderBy('id', 'DESC')
            ->get()
            ->getResultArray();

        // Hitung jumlah seluruh aktivitas
        $totalRiwayat = $db->table('riwayat_perangkat')
            ->countAllResults();

        // Hitung aktivitas sensor
        $totalSensor = $db->table('riwayat_perangkat')
            ->where('jenis_perangkat', 'sensor')
            ->countAllResults();

        // Hitung aktivitas palang
        $totalPalang = $db->table('riwayat_perangkat')
            ->where('jenis_perangkat', 'palang')
            ->countAllResults();

        // Hitung permintaan bantuan yang masih menunggu
        $totalBantuanMenunggu = $db->table('permintaan_bantuan')
            ->where('status', 'Menunggu')
            ->countAllResults();

        $data = [
            'nama'                  => session()->get('nama') ?? 'Admin',
            'riwayat'               => $riwayat,
            'totalRiwayat'          => $totalRiwayat,
            'totalSensor'           => $totalSensor,
            'totalPalang'           => $totalPalang,
            'totalBantuanMenunggu'  => $totalBantuanMenunggu,
        ];

        return view('Admin/riwayat_perangkat', $data);
    }
}
