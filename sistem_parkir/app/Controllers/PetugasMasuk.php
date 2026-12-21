<?php

namespace App\Controllers;

use CodeIgniter\Controller;

class PetugasMasuk extends Controller
{
    protected $db;

    public function __construct()
    {
        $this->db = \Config\Database::connect();
    }

    private function cekPetugas()
    {
        if (
            !session()->get('user_id') ||
            session()->get('role') !== 'petugas'
        ) {
            return redirect()->to(site_url('login'));
        }

        return null;
    }

    public function index()
    {
        if ($redirect = $this->cekPetugas()) {
            return $redirect;
        }

        $builder = $this->db->table('kendaraan k');

        $builder->select('k.*');
        $builder->join(
            'transaksi_parkir tp',
            'tp.kendaraan_id = k.id AND tp.status = "Masuk"',
            'left'
        );
        $builder->where('tp.id IS NULL', null, false);

        $daftarKendaraan = $builder
            ->orderBy('k.nomor_polisi', 'ASC')
            ->get()
            ->getResultArray();

        $daftarKartuNfc = $this->db->table('kartu_nfc')
            ->where('status', 'Aktif')
            ->get()
            ->getResultArray();

        $daftarKartuLangganan = $this->db->table('kartu_langganan')
            ->where('status', 'Aktif')
            ->where('tanggal_mulai <=', date('Y-m-d'))
            ->where('tanggal_berakhir >=', date('Y-m-d'))
            ->get()
            ->getResultArray();

        $kendaraanParkir = $this->db->table('transaksi_parkir tp')
            ->select('tp.*, k.nomor_polisi, k.jenis_kendaraan, k.merk, k.warna')
            ->join('kendaraan k', 'k.id = tp.kendaraan_id')
            ->where('tp.status', 'Masuk')
            ->orderBy('tp.waktu_masuk', 'DESC')
            ->get()
            ->getResultArray();

        $data = [
            'namaPetugas' => session()->get('nama') ?? 'Petugas',
            'daftarKendaraan' => $daftarKendaraan,
            'daftarKartuNfc' => $daftarKartuNfc,
            'daftarKartuLangganan' => $daftarKartuLangganan,
            'kendaraanParkir' => $kendaraanParkir,
            'totalParkir' => count($kendaraanParkir),
            'totalTersedia' => count($daftarKendaraan),
            'pesan' => session()->getFlashdata('pesan') ?? '',
            'error' => session()->getFlashdata('error') ?? '',
        ];

        return view('Petugas/masuk', $data);
    }

    public function simpan()
    {
        if ($redirect = $this->cekPetugas()) {
            return $redirect;
        }

        $kendaraanId = (int) $this->request->getPost('kendaraan_id');
        $metodeMasuk = $this->request->getPost('metode_masuk') ?? 'QR';

        $kartuNfcId = $this->request->getPost('kartu_nfc_id');
        $kartuNfcId = !empty($kartuNfcId) ? (int) $kartuNfcId : null;

        $kartuLanggananId = $this->request->getPost('kartu_langganan_id');
        $kartuLanggananId = !empty($kartuLanggananId)
            ? (int) $kartuLanggananId
            : null;

        $fotoBase64 = $this->request->getPost('foto_kendaraan');

        $petugasId = (int) session()->get('user_id');
        $namaPetugas = session()->get('nama') ?? 'Petugas';

        $lokasiFoto = null;

        try {
            // Validasi pilihan kendaraan.
            if ($kendaraanId <= 0) {
                throw new \Exception(
                    'Silakan pilih kendaraan terlebih dahulu.'
                );
            }

            if (!in_array($metodeMasuk, ['QR', 'NFC', 'Langganan'], true)) {
                throw new \Exception('Metode masuk tidak valid.');
            }

            // Validasi foto kendaraan.
            if (empty($fotoBase64)) {
                throw new \Exception(
                    'Ambil foto kendaraan terlebih dahulu.'
                );
            }

            if (!preg_match('/^data:image\/jpeg;base64,/', $fotoBase64)) {
                throw new \Exception(
                    'Format foto tidak valid. Gunakan foto JPEG dari kamera.'
                );
            }

            $bagianBase64 = substr(
                $fotoBase64,
                strpos($fotoBase64, ',') + 1
            );

            $fotoData = base64_decode($bagianBase64, true);

            if (
                $fotoData === false ||
                strlen($fotoData) > 3 * 1024 * 1024
            ) {
                throw new \Exception(
                    'Foto tidak valid atau ukurannya terlalu besar.'
                );
            }

            $infoFoto = getimagesizefromstring($fotoData);

            if (!$infoFoto || $infoFoto['mime'] !== 'image/jpeg') {
                throw new \Exception('Foto harus berupa gambar JPEG.');
            }

            // Mulai transaksi database.
            $this->db->transBegin();

            // Periksa sensor dan status palang terbaru.
            // FOR UPDATE mengunci baris selama transaksi berlangsung.
            $perangkat = $this->db->query("
                SELECT id, sensor_aktif, palang_terbuka
                FROM status_perangkat
                ORDER BY id DESC
                LIMIT 1
                FOR UPDATE
            ")->getRowArray();

            if (!$perangkat) {
                throw new \Exception(
                    'Status perangkat belum tersedia. Kendaraan tidak boleh masuk.'
                );
            }

            if ((int) $perangkat['sensor_aktif'] !== 1) {
                throw new \Exception(
                    'Sensor parkir sedang tidak aktif. Kendaraan tidak boleh masuk.'
                );
            }

            // Periksa kendaraan.
            $kendaraan = $this->db->table('kendaraan')
                ->where('id', $kendaraanId)
                ->get()
                ->getRowArray();

            if (!$kendaraan) {
                throw new \Exception('Data kendaraan tidak ditemukan.');
            }

            // Pastikan kendaraan belum berada di area parkir.
            $sedangParkir = $this->db->table('transaksi_parkir')
                ->where('kendaraan_id', $kendaraanId)
                ->where('status', 'Masuk')
                ->countAllResults();

            if ($sedangParkir > 0) {
                throw new \Exception(
                    'Kendaraan tersebut masih berada di area parkir.'
                );
            }

            // Validasi kartu NFC.
            if ($metodeMasuk === 'NFC') {
                if (!$kartuNfcId) {
                    throw new \Exception('Silakan pilih kartu NFC.');
                }

                $kartuNfc = $this->db->table('kartu_nfc')
                    ->where('id', $kartuNfcId)
                    ->where('status', 'Aktif')
                    ->get()
                    ->getRowArray();

                if (!$kartuNfc) {
                    throw new \Exception(
                        'Kartu NFC tidak aktif atau tidak ditemukan.'
                    );
                }

                $nfcDigunakan = $this->db->table('transaksi_parkir')
                    ->where('kartu_nfc_id', $kartuNfcId)
                    ->where('status', 'Masuk')
                    ->countAllResults();

                if ($nfcDigunakan > 0) {
                    throw new \Exception(
                        'Kartu NFC sedang digunakan kendaraan lain.'
                    );
                }
            }

            // Validasi kartu langganan.
            if ($metodeMasuk === 'Langganan') {
                if (!$kartuLanggananId) {
                    throw new \Exception(
                        'Silakan pilih kartu langganan.'
                    );
                }

                $kartuLangganan = $this->db->query("
                    SELECT *
                    FROM kartu_langganan
                    WHERE id = ?
                    FOR UPDATE
                ", [$kartuLanggananId])->getRowArray();

                if (!$kartuLangganan) {
                    throw new \Exception(
                        'Kartu langganan tidak ditemukan.'
                    );
                }

                if ($kartuLangganan['status'] !== 'Aktif') {
                    throw new \Exception(
                        'Kartu langganan berstatus nonaktif.'
                    );
                }

                $hariIni = date('Y-m-d');

                if ($kartuLangganan['tanggal_mulai'] > $hariIni) {
                    throw new \Exception(
                        'Masa berlaku kartu langganan belum dimulai.'
                    );
                }

                if ($kartuLangganan['tanggal_berakhir'] < $hariIni) {
                    throw new \Exception(
                        'Kartu langganan sudah kedaluwarsa.'
                    );
                }

                if (
                    (int) $kartuLangganan['kendaraan_id'] !== $kendaraanId
                ) {
                    throw new \Exception(
                        'Kartu langganan bukan milik kendaraan yang dipilih.'
                    );
                }

                $langgananDigunakan = $this->db->table('transaksi_parkir')
                    ->where('kartu_langganan_id', $kartuLanggananId)
                    ->where('status', 'Masuk')
                    ->countAllResults();

                if ($langgananDigunakan > 0) {
                    throw new \Exception(
                        'Kartu langganan sedang digunakan.'
                    );
                }
            }

            // Kosongkan kartu yang tidak sesuai metode masuk.
            if ($metodeMasuk !== 'NFC') {
                $kartuNfcId = null;
            }

            if ($metodeMasuk !== 'Langganan') {
                $kartuLanggananId = null;
            }

            // Siapkan folder foto.
            $folder = FCPATH . 'uploads/kendaraan/masuk/';

            if (!is_dir($folder)) {
                if (!mkdir($folder, 0775, true)) {
                    throw new \Exception(
                        'Folder penyimpanan foto gagal dibuat.'
                    );
                }
            }

            // Simpan foto kendaraan.
            $namaFoto = 'masuk_' . date('YmdHis') . '_' .
                bin2hex(random_bytes(4)) . '.jpg';

            $lokasiFoto = $folder . $namaFoto;

            if (file_put_contents($lokasiFoto, $fotoData) === false) {
                $lokasiFoto = null;

                throw new \Exception('Foto kendaraan gagal disimpan.');
            }

            // Buat kode tiket.
            $kodeTiket = 'PK-' . date('YmdHis') . '-' .
                strtoupper(bin2hex(random_bytes(3)));

            $waktuMasuk = date('Y-m-d H:i:s');

            // Simpan transaksi kendaraan masuk.
            $dataTransaksi = [
                'kode_tiket' => $kodeTiket,
                'metode_masuk' => $metodeMasuk,
                'kartu_nfc_id' => $kartuNfcId,
                'kartu_langganan_id' => $kartuLanggananId,
                'kendaraan_id' => $kendaraanId,
                'waktu_masuk' => $waktuMasuk,
                'status' => 'Masuk',
                'petugas_masuk' => $petugasId,
                'foto_masuk' => 'uploads/kendaraan/masuk/' . $namaFoto,
            ];

            $simpan = $this->db->table('transaksi_parkir')
                ->insert($dataTransaksi);

            if (!$simpan) {
                throw new \Exception(
                    'Data kendaraan gagal disimpan.'
                );
            }
            // Buat notifikasi untuk pelanggan pemilik kendaraan.
$transaksiId = $this->db->insertID();

if (
    !empty($kendaraan['pelanggan_id']) &&
    $transaksiId > 0
) {
    $this->db->table('notifikasi_pelanggan')->insert([
        'pelanggan_id' => (int) $kendaraan['pelanggan_id'],
        'transaksi_id' => $transaksiId,
        'judul' => 'Kendaraan Berhasil Masuk',
        'pesan' => 'Kendaraan dengan nomor polisi ' .
            $kendaraan['nomor_polisi'] .
            ' berhasil masuk area parkir pada ' .
            date('d-m-Y H:i:s', strtotime($waktuMasuk)) . '.',
        'tipe' => 'masuk',
        'dibaca' => 0,
    ]);
}

            // Buka palang otomatis setelah transaksi berhasil disiapkan.
            $statusSensor = (int) $perangkat['sensor_aktif'];

            $ubahStatus = $this->db->table('status_perangkat')
                ->where('id', $perangkat['id'])
                ->update([
                    'palang_terbuka' => 1,
                    'diperbarui_pada' => $waktuMasuk,
                ]);

            if (!$ubahStatus) {
                throw new \Exception(
                    'Status palang gagal diperbarui.'
                );
            }

            // Catat riwayat pembukaan palang oleh petugas.
            $catatRiwayat = $this->db->table('riwayat_perangkat')
                ->insert([
                    'aksi' => 'Palang dibuka - kendaraan masuk',
                    'jenis_perangkat' => 'palang',
                    'status_palang' => 1,
                    'status_sensor' => $statusSensor,
                    'nama_admin' => $namaPetugas,
                    'waktu' => $waktuMasuk,
                ]);

            if (!$catatRiwayat) {
                throw new \Exception(
                    'Riwayat perangkat gagal disimpan.'
                );
            }

            if ($this->db->transStatus() === false) {
                throw new \Exception(
                    'Transaksi database gagal disimpan.'
                );
            }

            // Simpan semua perubahan.
            $this->db->transCommit();

            $lokasiFoto = null;

            return redirect()->to(site_url('petugas/masuk'))
                ->with(
                    'pesan',
                    'Kendaraan berhasil dicatat masuk. Palang terbuka. Kode tiket: ' . $kodeTiket
                );

        } catch (\Throwable $ex) {
    // Batalkan transaksi jika terjadi kesalahan.
    $this->db->transRollback();
            // Hapus foto jika proses gagal.
            if ($lokasiFoto !== null && file_exists($lokasiFoto)) {
                @unlink($lokasiFoto);
            }

            return redirect()->to(site_url('petugas/masuk'))
                ->with(
                    'error',
                    'Gagal mencatat kendaraan masuk: ' . $ex->getMessage()
                );
        }
    }
        // SIMULASI KENDARAAN MELEWATI SENSOR DAN MENUTUP PALANG
    public function tutupPalang()
    {
        if ($redirect = $this->cekPetugas()) {
            return $redirect;
        }

        try {
            $this->db->transBegin();

            // Ambil status perangkat terbaru.
            $perangkat = $this->db->query("
                SELECT id, sensor_aktif, palang_terbuka
                FROM status_perangkat
                ORDER BY id DESC
                LIMIT 1
                FOR UPDATE
            ")->getRowArray();

            if (!$perangkat) {
                throw new \Exception('Status perangkat tidak ditemukan.');
            }

            if ((int) $perangkat['palang_terbuka'] !== 1) {
                throw new \Exception('Palang sudah dalam keadaan tertutup.');
            }

            $waktu = date('Y-m-d H:i:s');
            $namaPetugas = session()->get('nama') ?? 'Petugas';
            $statusSensor = (int) $perangkat['sensor_aktif'];

            // Simulasikan kendaraan sudah melewati sensor.
            $ubahStatus = $this->db->table('status_perangkat')
                ->where('id', $perangkat['id'])
                ->update([
                    'palang_terbuka' => 0,
                    'diperbarui_pada' => $waktu,
                ]);

            if (!$ubahStatus) {
                throw new \Exception('Palang gagal ditutup.');
            }

            // Simpan riwayat penutupan palang.
            $catatRiwayat = $this->db->table('riwayat_perangkat')
                ->insert([
                    'aksi' => 'Palang ditutup - kendaraan masuk',
                    'jenis_perangkat' => 'palang',
                    'status_palang' => 0,
                    'status_sensor' => $statusSensor,
                    'nama_admin' => $namaPetugas,
                    'waktu' => $waktu,
                ]);

            if (!$catatRiwayat) {
                throw new \Exception('Riwayat penutupan palang gagal disimpan.');
            }

            if ($this->db->transStatus() === false) {
                throw new \Exception('Transaksi database gagal.');
            }

            $this->db->transCommit();

            return redirect()->to(site_url('petugas/masuk'))
                ->with('pesan', 'Kendaraan berhasil melewati sensor. Palang berhasil ditutup.');

        } catch (\Throwable $ex) {
            $this->db->transRollback();

            return redirect()->to(site_url('petugas/masuk'))
                ->with('error', 'Gagal menutup palang: ' . $ex->getMessage());
        }
    }
}
