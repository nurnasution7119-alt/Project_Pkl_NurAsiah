<?php

namespace App\Controllers;

use CodeIgniter\Controller;

class PetugasKeluar extends Controller
{
    protected $db;

    public function __construct()
    {
        $this->db = \Config\Database::connect();
    }

    private function cekAkses()
    {
        if (
            !session()->has('user_id') ||
            session()->get('role') !== 'petugas'
        ) {
            return redirect()->to(site_url('login'));
        }

        return null;
    }

    private function tampilkanHalaman($tambahan = [])
    {
        $namaPetugas = session()->get('nama') ?? 'Petugas';

        $data = [
            'namaPetugas' => $namaPetugas,
            'pesan' => '',
            'jenisPesan' => 'info',
            'kodeScan' => '',
            'transaksiScan' => null,
            'perhitungan' => null,
            'struk' => null,
            'palangBaruTerbuka' => false,

            'daftarKartuNfc' => $this->db
                ->table('kartu_nfc')
                ->where('status', 'Aktif')
                ->get()
                ->getResultArray(),

            'daftarKartuLangganan' => $this->db
                ->table('kartu_langganan')
                ->where('status', 'Aktif')
                ->get()
                ->getResultArray(),

            'daftarKendaraan' => $this->db
                ->table('transaksi_parkir tp')
                ->select('tp.id, tp.kode_tiket, tp.metode_masuk, tp.waktu_masuk,
                          k.nomor_polisi, k.jenis_kendaraan, k.merk, k.warna')
                ->join('kendaraan k', 'k.id = tp.kendaraan_id')
                ->where('tp.status', 'Masuk')
                ->orderBy('tp.waktu_masuk', 'ASC')
                ->get()
                ->getResultArray(),

            'totalKendaraan' => $this->db
                ->table('transaksi_parkir')
                ->where('status', 'Masuk')
                ->countAllResults(),
        ];

        $data = array_merge($data, $tambahan);

        return view('Petugas/keluar', $data);
    }

    public function index()
    {
        $akses = $this->cekAkses();

        if ($akses) {
            return $akses;
        }

        return $this->tampilkanHalaman();
    }

    private function ambilTransaksi($id = null, $kode = null)
    {
        $builder = $this->db
            ->table('transaksi_parkir tp')
            ->select('tp.*,
                      k.nomor_polisi,
                      k.jenis_kendaraan,
                      k.merk,
                      k.warna')
            ->join('kendaraan k', 'k.id = tp.kendaraan_id');

        if ($id !== null) {
            $builder->where('tp.id', $id);
        }

        if ($kode !== null) {
            $builder->where('tp.kode_tiket', $kode);
        }

        $builder->where('tp.status', 'Masuk');

        return $builder->get()->getRowArray();
    }

    private function hitungBiaya($transaksi)
    {
        $waktuMasuk = strtotime($transaksi['waktu_masuk']);
        $waktuSekarang = time();

        $selisih = max(0, $waktuSekarang - $waktuMasuk);

        // Pembulatan durasi ke atas, minimal satu jam.
        $jam = max(1, (int) ceil($selisih / 3600));

        $tarif = $this->db
            ->table('tarif_parkir')
            ->where('jenis_kendaraan', $transaksi['jenis_kendaraan'])
            ->get()
            ->getRowArray();

        if (!$tarif) {
            throw new \RuntimeException(
                'Tarif kendaraan belum diatur di tabel tarif_parkir.'
            );
        }

        $tarifPerJam = (float) $tarif['tarif_per_jam'];

        // Kendaraan langganan tidak dikenakan biaya parkir.
        $biaya = $transaksi['metode_masuk'] === 'Langganan'
            ? 0
            : $jam * $tarifPerJam;

        return [
            'jam' => $jam,
            'tarif' => $tarifPerJam,
            'biaya' => $biaya,
        ];
    }

    public function proses()
    {
        $akses = $this->cekAkses();

        if ($akses) {
            return $akses;
        }

        // Pencarian tiket berdasarkan kode.
        if ($this->request->getPost('cari_tiket')) {
            $kode = trim((string) $this->request->getPost('kode_tiket'));

            if ($kode === '') {
                return $this->tampilkanHalaman([
                    'pesan' => 'Masukkan kode tiket terlebih dahulu.',
                    'jenisPesan' => 'danger',
                    'kodeScan' => $kode,
                ]);
            }

            $transaksi = $this->ambilTransaksi(null, $kode);

            if (!$transaksi) {
                return $this->tampilkanHalaman([
                    'pesan' => 'Tiket tidak ditemukan atau kendaraan sudah keluar.',
                    'jenisPesan' => 'danger',
                    'kodeScan' => $kode,
                ]);
            }

            return $this->tampilkanPreview($transaksi);
        }

        // Memilih kendaraan dari daftar kendaraan yang masih parkir.
        if ($this->request->getPost('pilih_transaksi_id')) {
            $id = (int) $this->request->getPost('pilih_transaksi_id');
            $transaksi = $this->ambilTransaksi($id);

            if (!$transaksi) {
                return $this->tampilkanHalaman([
                    'pesan' => 'Data kendaraan tidak ditemukan.',
                    'jenisPesan' => 'danger',
                ]);
            }

            return $this->tampilkanPreview($transaksi);
        }

        // Proses pembayaran dan kendaraan keluar.
        if ($this->request->getPost('bayar_keluar')) {
            return $this->bayarKeluar();
        }

        return redirect()->to(site_url('petugas/keluar'));
    }

    private function tampilkanPreview(
        $transaksi,
        $pesan = '',
        $jenisPesan = 'info'
    ) {
        try {
            $perhitungan = $this->hitungBiaya($transaksi);
        } catch (\Throwable $e) {
            return $this->tampilkanHalaman([
                'pesan' => $e->getMessage(),
                'jenisPesan' => 'danger',
            ]);
        }

        return $this->tampilkanHalaman([
            'pesan' => $pesan,
            'jenisPesan' => $jenisPesan,
            'kodeScan' => $transaksi['kode_tiket'],
            'transaksiScan' => $transaksi,
            'perhitungan' => $perhitungan,
        ]);
    }

    private function bayarKeluar()
    {
        $id = (int) $this->request->getPost('transaksi_id');
        $metode = trim((string) $this->request->getPost('metode_pembayaran'));

        $transaksi = $this->ambilTransaksi($id);

        if (!$transaksi) {
            return $this->tampilkanHalaman([
                'pesan' => 'Transaksi tidak ditemukan atau sudah selesai.',
                'jenisPesan' => 'danger',
            ]);
        }

        try {
            $perhitungan = $this->hitungBiaya($transaksi);
        } catch (\Throwable $e) {
            return $this->tampilkanPreview(
                $transaksi,
                $e->getMessage(),
                'danger'
            );
        }

        $biaya = (float) $perhitungan['biaya'];

        // Periksa metode pembayaran sesuai metode masuk.
        if (
            $transaksi['metode_masuk'] === 'NFC' &&
            $metode !== 'NFC'
        ) {
            return $this->tampilkanPreview(
                $transaksi,
                'Kendaraan ini masuk menggunakan NFC. Gunakan pembayaran NFC.',
                'danger'
            );
        }

        if (
            $transaksi['metode_masuk'] === 'Langganan' &&
            $metode !== 'Langganan'
        ) {
            return $this->tampilkanPreview(
                $transaksi,
                'Kendaraan ini menggunakan kartu langganan.',
                'danger'
            );
        }

        if (!in_array($metode, ['Tunai', 'NFC', 'Langganan'], true)) {
            return $this->tampilkanPreview(
                $transaksi,
                'Metode pembayaran tidak valid.',
                'danger'
            );
        }

        $kartuNfcId = null;
        $kartuLanggananId = null;

        // Validasi pembayaran NFC.
        if ($metode === 'NFC') {
            $kartuNfcId = (int) $this->request->getPost('kartu_nfc_id');

            // Pastikan data kartu saat masuk tercatat.
            if (empty($transaksi['kartu_nfc_id'])) {
                return $this->tampilkanPreview(
                    $transaksi,
                    'Data kartu NFC saat kendaraan masuk tidak tercatat. Periksa transaksi terlebih dahulu.',
                    'danger'
                );
            }

            // Kartu keluar harus sama dengan kartu saat masuk.
            if ($kartuNfcId !== (int) $transaksi['kartu_nfc_id']) {
                return $this->tampilkanPreview(
                    $transaksi,
                    'Gunakan kartu NFC yang sama dengan kartu saat masuk.',
                    'danger'
                );
            }

            $kartu = $this->db
                ->table('kartu_nfc')
                ->where('id', $kartuNfcId)
                ->where('status', 'Aktif')
                ->get()
                ->getRowArray();

            if (!$kartu) {
                return $this->tampilkanPreview(
                    $transaksi,
                    'Kartu NFC tidak ditemukan atau tidak aktif.',
                    'danger'
                );
            }

            if ((float) $kartu['saldo'] < $biaya) {
                return $this->tampilkanPreview(
                    $transaksi,
                    'Saldo kartu NFC tidak mencukupi.',
                    'danger'
                );
            }
        }

        // Validasi kartu langganan.
        if ($metode === 'Langganan') {
            $kartuLanggananId = (int) $this->request
                ->getPost('kartu_langganan_id');

            if (
                !empty($transaksi['kartu_langganan_id']) &&
                $kartuLanggananId !== (int) $transaksi['kartu_langganan_id']
            ) {
                return $this->tampilkanPreview(
                    $transaksi,
                    'Gunakan kartu langganan yang sama dengan kartu saat masuk.',
                    'danger'
                );
            }

            $langganan = $this->db
                ->table('kartu_langganan')
                ->where('id', $kartuLanggananId)
                ->where('status', 'Aktif')
                ->where('kendaraan_id', $transaksi['kendaraan_id'])
                ->where('tanggal_mulai <=', date('Y-m-d'))
                ->where('tanggal_berakhir >=', date('Y-m-d'))
                ->get()
                ->getRowArray();

            if (!$langganan) {
                return $this->tampilkanPreview(
                    $transaksi,
                    'Kartu langganan tidak aktif, tidak cocok, atau sudah kedaluwarsa.',
                    'danger'
                );
            }
        }

        // Validasi dan simpan foto kendaraan keluar.
        $fotoBase64 = (string) $this->request
            ->getPost('foto_kendaraan_keluar');

        $fotoKeluar = $this->simpanFotoKeluar($fotoBase64);

        if (!$fotoKeluar) {
            return $this->tampilkanPreview(
                $transaksi,
                'Foto kendaraan keluar wajib diambil dan harus berupa gambar yang valid.',
                'danger'
            );
        }

        $this->db->transBegin();

        try {
            // Kurangi saldo NFC secara langsung dan aman.
            if ($metode === 'NFC') {
                $jumlahPotongan = number_format($biaya, 2, '.', '');

                $this->db->table('kartu_nfc')
                    ->where('id', $kartuNfcId)
                    ->where('status', 'Aktif')
                    ->where('saldo >=', $biaya)
                    ->set(
                        'saldo',
                        'saldo - ' . $jumlahPotongan,
                        false
                    )
                    ->update();

                // Pastikan saldo benar-benar berhasil dipotong.
                if ($this->db->affectedRows() !== 1) {
                    throw new \RuntimeException(
                        'Pemotongan saldo NFC gagal. Pastikan kartu masih aktif dan saldo mencukupi.'
                    );
                }
            }

            // Perbarui transaksi parkir.
            $this->db->table('transaksi_parkir')
                ->where('id', $id)
                ->where('status', 'Masuk')
                ->update([
                    'waktu_keluar' => date('Y-m-d H:i:s'),
                    'biaya' => $biaya,
                    'metode_pembayaran' => $metode,
                    'petugas_keluar' => (int) session()->get('user_id'),
                    'foto_keluar' => $fotoKeluar,
                    'status' => 'Keluar',
                ]);

            if ($this->db->affectedRows() < 1) {
                throw new \RuntimeException(
                    'Transaksi gagal diperbarui. Silakan periksa kembali.'
                );
            }

            // Ambil status perangkat terbaru.
            $perangkat = $this->db
                ->table('status_perangkat')
                ->orderBy('id', 'DESC')
                ->get()
                ->getRowArray();

            if ($perangkat) {
                $statusSensor = (int) $perangkat['sensor_aktif'];

                // Buka palang secara simulasi.
                $this->db->table('status_perangkat')
                    ->where('id', $perangkat['id'])
                    ->update([
                        'palang_terbuka' => 1,
                        'diperbarui_pada' => date('Y-m-d H:i:s'),
                    ]);
            } else {
                $statusSensor = 1;

                $this->db->table('status_perangkat')->insert([
                    'sensor_aktif' => 1,
                    'palang_terbuka' => 1,
                    'diperbarui_pada' => date('Y-m-d H:i:s'),
                ]);
            }

            // Catat aktivitas pembukaan palang oleh petugas.
            $this->db->table('riwayat_perangkat')->insert([
                'aksi' => 'Palang dibuka - kendaraan keluar',
                'jenis_perangkat' => 'palang',
                'status_palang' => 1,
                'status_sensor' => $statusSensor,
                'nama_admin' => session()->get('nama') ?? 'Petugas',
                'waktu' => date('Y-m-d H:i:s'),
            ]);

            if ($this->db->transStatus() === false) {
                throw new \RuntimeException(
                    'Terjadi kesalahan saat menyimpan transaksi atau riwayat perangkat.'
                );
            }

            $this->db->transCommit();

        } catch (\Throwable $e) {
            $this->db->transRollback();

            return $this->tampilkanPreview(
                $transaksi,
                $e->getMessage(),
                'danger'
            );
        }

        // Ambil data transaksi yang sudah selesai untuk struk.
        $struk = $this->db
            ->table('transaksi_parkir tp')
            ->select('tp.*,
                      k.nomor_polisi,
                      k.jenis_kendaraan,
                      k.merk,
                      k.warna')
            ->join('kendaraan k', 'k.id = tp.kendaraan_id')
            ->where('tp.id', $id)
            ->get()
            ->getRowArray();

        return $this->tampilkanHalaman([
            'pesan' => 'Transaksi berhasil. Kendaraan sudah tercatat keluar.',
            'jenisPesan' => 'success',
            'struk' => $struk,
            'palangBaruTerbuka' => true,
        ]);
    }

    private function simpanFotoKeluar($data)
    {
        if (
            $data === '' ||
            !preg_match('/^data:image\/(jpeg|jpg|png);base64,/', $data, $cocok)
        ) {
            return false;
        }

        $data = substr($data, strpos($data, ',') + 1);
        $gambar = base64_decode($data, true);

        if ($gambar === false || strlen($gambar) > 3 * 1024 * 1024) {
            return false;
        }

        $info = getimagesizefromstring($gambar);

        if (!$info) {
            return false;
        }

        $ekstensi = $info['mime'] === 'image/png' ? 'png' : 'jpg';

        $folder = FCPATH . 'uploads/kendaraan/keluar/';

        if (!is_dir($folder)) {
            mkdir($folder, 0775, true);
        }

        $namaFile = 'keluar_' . date('YmdHis') . '_' .
            bin2hex(random_bytes(4)) . '.' . $ekstensi;

        if (file_put_contents($folder . $namaFile, $gambar) === false) {
            return false;
        }

        return 'uploads/kendaraan/keluar/' . $namaFile;
    }

    public function tutupPalang()
    {
        $akses = $this->cekAkses();

        if ($akses) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Akses ditolak.',
            ]);
        }

        $this->db->transBegin();

        try {
            // Ambil status perangkat terbaru.
            $perangkat = $this->db
                ->table('status_perangkat')
                ->orderBy('id', 'DESC')
                ->get()
                ->getRowArray();

            if (!$perangkat) {
                throw new \RuntimeException(
                    'Data perangkat tidak ditemukan.'
                );
            }

            // Jika palang sudah tertutup, tidak perlu mencatat ulang.
            if ((int) $perangkat['palang_terbuka'] === 0) {
                $this->db->transCommit();

                return $this->response->setJSON([
                    'success' => true,
                    'message' => 'Palang sudah dalam keadaan tertutup.',
                ]);
            }

            // Tutup palang.
            $this->db->table('status_perangkat')
                ->where('id', $perangkat['id'])
                ->update([
                    'palang_terbuka' => 0,
                    'diperbarui_pada' => date('Y-m-d H:i:s'),
                ]);

            // Catat aktivitas penutupan palang oleh petugas.
            $this->db->table('riwayat_perangkat')->insert([
                'aksi' => 'Palang ditutup - kendaraan keluar',
                'jenis_perangkat' => 'palang',
                'status_palang' => 0,
                'status_sensor' => (int) $perangkat['sensor_aktif'],
                'nama_admin' => session()->get('nama') ?? 'Petugas',
                'waktu' => date('Y-m-d H:i:s'),
            ]);

            if ($this->db->transStatus() === false) {
                throw new \RuntimeException(
                    'Gagal menyimpan perubahan status dan riwayat palang.'
                );
            }

            $this->db->transCommit();

            return $this->response->setJSON([
                'success' => true,
                'message' => 'Palang berhasil ditutup dan riwayat berhasil dicatat.',
            ]);

        } catch (\Throwable $e) {
            $this->db->transRollback();

            return $this->response->setJSON([
                'success' => false,
                'message' => $e->getMessage(),
            ]);
        }
    }
}
