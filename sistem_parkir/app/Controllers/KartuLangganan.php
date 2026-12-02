<?php

namespace App\Controllers;

use App\Controllers\BaseController;

class KartuLangganan extends BaseController
{
    private function cekAdmin()
    {
        if (
            !session()->get('user_id') ||
            session()->get('role') !== 'admin'
        ) {
            return redirect()->to(base_url('login'));
        }

        return null;
    }

    public function index()
    {
        if ($redirect = $this->cekAdmin()) {
            return $redirect;
        }

        $db = \Config\Database::connect();

        // Mengambil daftar kendaraan
        $kendaraan = $db->table('kendaraan')
            ->orderBy('id', 'DESC')
            ->get()
            ->getResultArray();

        // Mengambil daftar kartu beserta informasi kendaraan
        $daftar = $db->table('kartu_langganan kl')
            ->select('
                kl.id,
                kl.nomor_kartu,
                kl.kendaraan_id,
                kl.tanggal_mulai,
                kl.tanggal_berakhir,
                kl.status,
                k.nomor_polisi,
                k.jenis_kendaraan
            ')
            ->join('kendaraan k', 'k.id = kl.kendaraan_id', 'left')
            ->orderBy('kl.id', 'DESC')
            ->get()
            ->getResultArray();

        $hariIni = date('Y-m-d');

        $total = count($daftar);
        $aktif = 0;
        $nonaktif = 0;
        $kedaluwarsa = 0;

        foreach ($daftar as $kartu) {
            if ($kartu['status'] === 'Nonaktif') {
                $nonaktif++;
            } elseif (
                $kartu['tanggal_mulai'] > $hariIni ||
                $kartu['tanggal_berakhir'] < $hariIni
            ) {
                $kedaluwarsa++;
            } else {
                $aktif++;
            }
        }

        $totalBantuanMenunggu = $db->table('permintaan_bantuan')
            ->where('status', 'Menunggu')
            ->countAllResults();

        $data = [
            'nama' => session()->get('nama') ?? 'Admin',
            'kendaraan' => $kendaraan,
            'daftar' => $daftar,
            'total' => $total,
            'aktif' => $aktif,
            'nonaktif' => $nonaktif,
            'kedaluwarsa' => $kedaluwarsa,
            'hariIni' => $hariIni,
            'totalBantuanMenunggu' => $totalBantuanMenunggu
        ];

        return view('Admin/kartu_langganan', $data);
    }

    public function simpan()
    {
        if ($redirect = $this->cekAdmin()) {
            return $redirect;
        }

        $db = \Config\Database::connect();

        $nomorKartu = trim($this->request->getPost('nomor_kartu'));
        $kendaraanId = $this->request->getPost('kendaraan_id');
        $tanggalMulai = $this->request->getPost('tanggal_mulai');
        $tanggalBerakhir = $this->request->getPost('tanggal_berakhir');

        if (
            $nomorKartu === '' ||
            !$kendaraanId ||
            !$tanggalMulai ||
            !$tanggalBerakhir
        ) {
            return redirect()->back()
                ->withInput()
                ->with('error', 'Semua data kartu wajib diisi.');
        }

        if ($tanggalBerakhir < $tanggalMulai) {
            return redirect()->back()
                ->withInput()
                ->with('error', 'Tanggal berakhir tidak boleh sebelum tanggal mulai.');
        }

        // Periksa nomor kartu agar tidak duplikat
        $cekKartu = $db->table('kartu_langganan')
            ->where('nomor_kartu', $nomorKartu)
            ->countAllResults();

        if ($cekKartu > 0) {
            return redirect()->back()
                ->withInput()
                ->with('error', 'Nomor kartu sudah terdaftar.');
        }

        // Pastikan kendaraan tersedia
        $cekKendaraan = $db->table('kendaraan')
            ->where('id', $kendaraanId)
            ->countAllResults();

        if ($cekKendaraan === 0) {
            return redirect()->back()
                ->withInput()
                ->with('error', 'Data kendaraan tidak ditemukan.');
        }

        $db->table('kartu_langganan')->insert([
            'nomor_kartu' => $nomorKartu,
            'kendaraan_id' => $kendaraanId,
            'tanggal_mulai' => $tanggalMulai,
            'tanggal_berakhir' => $tanggalBerakhir,
            'status' => 'Aktif'
        ]);

        return redirect()->to(base_url('kartu-langganan'))
            ->with('pesan', 'Kartu langganan berhasil ditambahkan.');
    }

    public function ubahStatus($id)
    {
        if ($redirect = $this->cekAdmin()) {
            return $redirect;
        }

        $status = $this->request->getPost('status');

        if (!in_array($status, ['Aktif', 'Nonaktif'], true)) {
            return redirect()->back()
                ->with('error', 'Status kartu tidak valid.');
        }

        $db = \Config\Database::connect();

        $kartu = $db->table('kartu_langganan')
            ->where('id', $id)
            ->get()
            ->getRowArray();

        if (!$kartu) {
            return redirect()->back()
                ->with('error', 'Data kartu tidak ditemukan.');
        }

        $db->table('kartu_langganan')
            ->where('id', $id)
            ->update([
                'status' => $status
            ]);

        return redirect()->to(base_url('kartu-langganan'))
            ->with(
                'pesan',
                $status === 'Aktif'
                    ? 'Kartu berhasil diaktifkan.'
                    : 'Kartu berhasil dinonaktifkan.'
            );
    }
}
