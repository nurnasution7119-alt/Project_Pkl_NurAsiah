<?php

namespace App\Controllers;

class Laporan extends BaseController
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

    private function formatDurasi($masuk, $keluar)
    {
        if (empty($masuk) || empty($keluar)) {
            return '-';
        }

        try {
            $waktuMasuk = new \DateTime($masuk);
            $waktuKeluar = new \DateTime($keluar);

            if ($waktuKeluar < $waktuMasuk) {
                return '-';
            }

            $selisih = $waktuMasuk->diff($waktuKeluar);

            $jam = ($selisih->days * 24) + $selisih->h;
            $menit = $selisih->i;

            return $jam . ' jam ' . $menit . ' menit';
        } catch (\Exception $e) {
            return '-';
        }
    }

    private function fotoUrl($foto)
    {
        if (empty($foto)) {
            return null;
        }

        if (
            str_starts_with($foto, 'http://') ||
            str_starts_with($foto, 'https://')
        ) {
            return $foto;
        }

        return base_url(ltrim($foto, '/'));
    }

    public function index()
    {
        $redirect = $this->cekAdmin();

        if ($redirect !== null) {
            return $redirect;
        }

        $db = \Config\Database::connect();

        // FILTER TANGGAL
        $tanggalMulai = $this->request->getGet('mulai')
            ?? date('Y-m-01');

        $tanggalAkhir = $this->request->getGet('akhir')
            ?? date('Y-m-d');

        // Periksa format tanggal
        $validMulai = \DateTime::createFromFormat('Y-m-d', $tanggalMulai);
        $validAkhir = \DateTime::createFromFormat('Y-m-d', $tanggalAkhir);

        if (
            !$validMulai ||
            $validMulai->format('Y-m-d') !== $tanggalMulai ||
            !$validAkhir ||
            $validAkhir->format('Y-m-d') !== $tanggalAkhir ||
            $tanggalMulai > $tanggalAkhir
        ) {
            $tanggalMulai = date('Y-m-01');
            $tanggalAkhir = date('Y-m-d');
        }

        // AMBIL DATA TRANSAKSI
        $builder = $db->table('transaksi_parkir t');

        $builder->select(
            't.*, 
             k.nomor_polisi,
             k.jenis_kendaraan AS jenis,
             k.merk'
        );

        $builder->join(
            'kendaraan k',
            'k.id = t.kendaraan_id',
            'left'
        );

        // Transaksi masuk atau keluar dalam periode yang dipilih
        $builder->groupStart()
            ->groupStart()
                ->where('t.waktu_masuk >=', $tanggalMulai . ' 00:00:00')
                ->where('t.waktu_masuk <=', $tanggalAkhir . ' 23:59:59')
            ->groupEnd()
            ->orGroupStart()
                ->where('t.waktu_keluar >=', $tanggalMulai . ' 00:00:00')
                ->where('t.waktu_keluar <=', $tanggalAkhir . ' 23:59:59')
            ->groupEnd()
        ->groupEnd();

        $builder->orderBy('t.waktu_masuk', 'DESC');

        $hasil = $builder->get()->getResultArray();

        // SIAPKAN DATA LAPORAN
        $transaksi = [];
        $totalMasuk = 0;
        $totalKeluar = 0;
        $totalPendapatan = 0;
        $pendapatanMetode = [];

        foreach ($hasil as $row) {

            $statusDatabase = strtolower(trim($row['status'] ?? ''));

            // Tentukan status berdasarkan waktu keluar
            if (
                !empty($row['waktu_keluar']) ||
                in_array($statusDatabase, ['keluar', 'selesai'])
            ) {
                $status = 'Keluar';
                $totalKeluar++;
            } else {
                $status = 'Masuk';
                $totalMasuk++;
            }

            $biaya = (float) ($row['biaya'] ?? 0);

            // Format metode pembayaran
            $metodePembayaran = $row['metode_pembayaran'] ?? '';

            if (empty($metodePembayaran)) {
                $pembayaranTampilan = 'Belum dibayar';
            } else {
                $pembayaranTampilan = $metodePembayaran;
            }

            // Pendapatan hanya dihitung dari transaksi keluar
            if ($status === 'Keluar') {
                $totalPendapatan += $biaya;

                $metode = !empty($metodePembayaran)
                    ? $metodePembayaran
                    : 'Tidak diketahui';

                if (!isset($pendapatanMetode[$metode])) {
                    $pendapatanMetode[$metode] = [
                        'metode' => $metode,
                        'jumlah' => 0,
                        'pendapatan' => 0
                    ];
                }

                $pendapatanMetode[$metode]['jumlah']++;
                $pendapatanMetode[$metode]['pendapatan'] += $biaya;
            }

            $row['status_tampilan'] = $status;
            $row['pembayaran_tampilan'] = $pembayaranTampilan;

            $row['durasi'] = $this->formatDurasi(
                $row['waktu_masuk'] ?? null,
                $row['waktu_keluar'] ?? null
            );

            $row['foto_masuk_url'] = $this->fotoUrl(
                $row['foto_masuk'] ?? null
            );

            $row['foto_keluar_url'] = $this->fotoUrl(
                $row['foto_keluar'] ?? null
            );

            $transaksi[] = $row;
        }

        // HITUNG TOTAL TRANSAKSI
        $totalTransaksi = count($transaksi);

        // HITUNG PERMINTAAN BANTUAN
        $totalBantuanMenunggu = $db->table('permintaan_bantuan')
            ->where('status', 'Menunggu')
            ->countAllResults();

        $data = [
            'nama' => session()->get('nama') ?? 'Admin',

            'tanggalMulai' => $tanggalMulai,
            'tanggalAkhir' => $tanggalAkhir,

            'totalTransaksi' => $totalTransaksi,
            'totalMasuk' => $totalMasuk,
            'totalKeluar' => $totalKeluar,
            'totalPendapatan' => $totalPendapatan,

            'pendapatanMetode' => array_values($pendapatanMetode),
            'transaksi' => $transaksi,

            'totalBantuanMenunggu' => $totalBantuanMenunggu,

            'pesanHapus' => session()->getFlashdata('pesanHapus'),
            'jenisPesanHapus' => session()->getFlashdata('jenisPesanHapus'),
        ];

        return view('Admin/laporan', $data);
    }

    public function hapus($id)
    {
        $redirect = $this->cekAdmin();

        if ($redirect !== null) {
            return $redirect;
        }

        $db = \Config\Database::connect();

        $tanggalMulai = $this->request->getPost('mulai')
            ?? date('Y-m-01');

        $tanggalAkhir = $this->request->getPost('akhir')
            ?? date('Y-m-d');

        $transaksi = $db->table('transaksi_parkir')
            ->where('id', $id)
            ->get()
            ->getRowArray();

        if (!$transaksi) {
            session()->setFlashdata(
                'pesanHapus',
                'Data transaksi tidak ditemukan.'
            );

            session()->setFlashdata('jenisPesanHapus', 'error');
        } elseif (empty($transaksi['waktu_keluar'])) {
            session()->setFlashdata(
                'pesanHapus',
                'Transaksi yang masih berjalan tidak dapat dihapus.'
            );

            session()->setFlashdata('jenisPesanHapus', 'error');
        } else {
            $db->table('transaksi_parkir')
                ->where('id', $id)
                ->delete();

            session()->setFlashdata(
                'pesanHapus',
                'Riwayat transaksi berhasil dihapus.'
            );

            session()->setFlashdata('jenisPesanHapus', 'success');
        }

        return redirect()->to(
            base_url('laporan') .
            '?mulai=' . urlencode($tanggalMulai) .
            '&akhir=' . urlencode($tanggalAkhir)
        );
    }
}
