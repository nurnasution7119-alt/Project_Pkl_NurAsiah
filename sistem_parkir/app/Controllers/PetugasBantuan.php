<?php

namespace App\Controllers;

use CodeIgniter\Controller;

class PetugasBantuan extends Controller
{
    protected $db;

    public function __construct()
    {
        $this->db = \Config\Database::connect();
    }

    public function index()
    {
        // Periksa login dan role petugas
        if (
            !session()->get('user_id') ||
            session()->get('role') !== 'petugas'
        ) {
            return redirect()->to(site_url('login'));
        }

        $namaPetugas = session()->get('nama') ?? 'Petugas';

        $pesan = '';
        $error = '';

        // Proses permintaan bantuan
        if ($this->request->getMethod() === 'POST') {

            $data = [
                'nama_petugas' => $namaPetugas,
                'pesan' => 'Pengendara meminta bantuan',
                'status' => 'Menunggu',
                'waktu' => date('Y-m-d H:i:s')
            ];

            if ($this->db->table('permintaan_bantuan')->insert($data)) {
                $pesan = 'Permintaan bantuan berhasil dikirim!';
            } else {
                $error = 'Permintaan bantuan gagal dikirim.';
            }
        }

        // Ambil 10 permintaan bantuan terbaru
        $riwayat = $this->db
            ->table('permintaan_bantuan')
            ->orderBy('waktu', 'DESC')
            ->limit(10)
            ->get()
            ->getResultArray();

        return view('Petugas/bantuan', [
            'namaPetugas' => $namaPetugas,
            'pesan' => $pesan,
            'error' => $error,
            'riwayat' => $riwayat
        ]);
    }
}
