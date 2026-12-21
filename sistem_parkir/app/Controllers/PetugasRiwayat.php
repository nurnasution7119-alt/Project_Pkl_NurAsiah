<?php

namespace App\Controllers;

use CodeIgniter\Controller;

class PetugasRiwayat extends Controller
{
    protected $db;

    public function __construct()
    {
        $this->db = \Config\Database::connect();
    }

    public function index()
    {
        if (
            !session()->get('user_id') ||
            session()->get('role') !== 'petugas'
        ) {
            return redirect()->to(site_url('login'));
        }

        $namaPetugas = session()->get('nama') ?? 'Petugas';

        // Filter pencarian
        $cari = trim($this->request->getGet('cari') ?? '');

        // Otomatis menggunakan tanggal hari ini jika belum dipilih
        $tanggal = trim($this->request->getGet('tanggal') ?? '');

        if ($tanggal === '') {
            $tanggal = date('Y-m-d');
        }

        // Ambil data transaksi dan kendaraan
        $builder = $this->db->table('transaksi_parkir tp');

        $builder->select('
            tp.id,
            tp.kode_tiket,
            tp.metode_masuk,
            tp.waktu_masuk,
            tp.waktu_keluar,
            tp.biaya,
            tp.metode_pembayaran,
            tp.status,
            k.nomor_polisi,
            k.jenis_kendaraan,
            k.merk,
            k.warna
        ');

        $builder->join(
            'kendaraan k',
            'k.id = tp.kendaraan_id',
            'left'
        );

        // Cari berdasarkan nomor polisi
        if ($cari !== '') {
            $builder->like('k.nomor_polisi', $cari);
        }

        // Filter berdasarkan tanggal masuk
        if ($tanggal !== '') {
            $builder->where('DATE(tp.waktu_masuk)', $tanggal);
        }

        $builder->orderBy('tp.waktu_masuk', 'DESC');

        $riwayat = $builder->get()->getResultArray();

        // Hitung durasi setiap transaksi
        $totalPendapatan = 0;

        foreach ($riwayat as &$data) {
            $waktuMasuk = strtotime($data['waktu_masuk']);

            if (!empty($data['waktu_keluar'])) {
                $waktuKeluar = strtotime($data['waktu_keluar']);
            } else {
                $waktuKeluar = time();
            }

            $selisih = max(0, $waktuKeluar - $waktuMasuk);

            // Simpan durasi dalam detik dan menit
            $data['durasi_detik'] = $selisih;
            $data['durasi_menit'] = (int) ceil($selisih / 60);

            // Ubah detik menjadi jam, menit, dan detik
            $jam = intdiv($selisih, 3600);
            $menit = intdiv($selisih % 3600, 60);
            $detik = $selisih % 60;

            $data['durasi_format'] = sprintf(
                '%02d jam %02d menit %02d detik',
                $jam,
                $menit,
                $detik
            );

            // Pendapatan dihitung dari transaksi yang sudah keluar
            if ($data['status'] === 'Keluar') {
                $totalPendapatan += (float) $data['biaya'];
            }
        }

        unset($data);

        $totalTransaksi = count($riwayat);

        return view('Petugas/riwayat', [
            'namaPetugas' => $namaPetugas,
            'riwayat' => $riwayat,
            'totalTransaksi' => $totalTransaksi,
            'totalPendapatan' => $totalPendapatan,
            'cari' => $cari,
            'tanggal' => $tanggal,
        ]);
    }
}
