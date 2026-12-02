<?php

namespace App\Controllers;

use CodeIgniter\Controller;

class PetugasTiket extends Controller
{
    public function index()
    {
        if (
            !session()->get('user_id') ||
            session()->get('role') !== 'petugas'
        ) {
            return redirect()->to(site_url('login'));
        }

        $kode = $this->request->getGet('kode');

        if (empty($kode)) {
            return redirect()->to(site_url('petugas/masuk'))
                ->with('error', 'Kode tiket tidak ditemukan.');
        }

        $db = \Config\Database::connect();

        $tiket = $db->table('transaksi_parkir tp')
            ->select('tp.*, k.nomor_polisi, k.jenis_kendaraan, k.merk, k.warna')
            ->join('kendaraan k', 'k.id = tp.kendaraan_id')
            ->where('tp.kode_tiket', $kode)
            ->get()
            ->getRowArray();

        if (!$tiket) {
            return redirect()->to(site_url('petugas/masuk'))
                ->with('error', 'Data tiket tidak ditemukan.');
        }

        return view('Petugas/tiket', [
            'tiket' => $tiket,
            'namaPetugas' => session()->get('nama') ?? 'Petugas',
        ]);
    }
}
