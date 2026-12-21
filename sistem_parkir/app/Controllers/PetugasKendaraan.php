<?php
namespace App\Controllers;
use Config\Database;

class PetugasKendaraan extends BaseController
{
    /**
     * Memeriksa login dan hak akses.
     */
    private function cekAkses()
    {
        if (
            !session()->get('logged_in') ||
            !session()->get('user_id') ||
            !in_array(session()->get('role'), ['petugas', 'admin', 'master'], true)
        ) {
            return redirect()->to('/login')
                ->with('error', 'Silakan login dengan akun yang sesuai.');
        }

        if (!$this->petugasPunyaAkses('petugas/kendaraan')) {
            return redirect()->to('/petugas')
                ->with('error', 'Akun tidak memiliki hak akses Manajemen Kendaraan.');
        }

        return null;
    }

    /**
     * Menampilkan daftar pelanggan dan kendaraan.
     */
    public function index()
    {
        if ($akses = $this->cekAkses()) {
            return $akses;
        }

        $db = Database::connect();

        // Mengambil pelanggan aktif.
        $pelanggan = $db->table('users')
            ->select('id, nama, email')
            ->where('role', 'pelanggan')
            ->where('status', 'aktif')
            ->orderBy('nama', 'ASC')
            ->get()
            ->getResultArray();
            log_message('error', 'DATA PELANGGAN: ' . json_encode($pelanggan));

        /*
         * Mengambil kendaraan dan transaksi parkir terbarunya.
         *
         * Jika transaksi terbaru berstatus Masuk:
         * kendaraan sedang parkir.
         *
         * Jika transaksi terbaru berstatus Keluar
         * atau belum pernah memiliki transaksi:
         * kendaraan tidak sedang parkir.
         */
        $kendaraan = $db->table('kendaraan k')
            ->select("
                k.id,
                k.pelanggan_id,
                k.nomor_polisi,
                k.jenis_kendaraan,
                k.merk,
                k.warna,
                u.nama AS nama_pelanggan,
                u.email AS email_pelanggan,
                COALESCE(
                    (
                        SELECT tp.status
                        FROM transaksi_parkir tp
                        WHERE tp.kendaraan_id = k.id
                        ORDER BY tp.waktu_masuk DESC, tp.id DESC
                        LIMIT 1
                    ),
                    'Keluar'
                ) AS status_parkir
            ", false)
            ->join('users u', 'u.id = k.pelanggan_id', 'left')
            ->orderBy('k.id', 'DESC')
            ->get()
            ->getResultArray();

        return view('petugas/kendaraan', [
            'pelanggan' => $pelanggan,
            'kendaraan' => $kendaraan
        ]);
    }

    /**
     * Menyimpan pelanggan dan kendaraan.
     */
    public function simpan()
    {
        if ($akses = $this->cekAkses()) {
            return $akses;
        }

        $db = Database::connect();

        $nama = trim((string) $this->request->getPost('nama'));
        $email = strtolower(trim((string) $this->request->getPost('email')));
        $nomorPolisi = strtoupper(trim((string) $this->request->getPost('nomor_polisi')));
        $jenis = trim((string) $this->request->getPost('jenis_kendaraan'));
        $merk = trim((string) $this->request->getPost('merk'));
        $warna = trim((string) $this->request->getPost('warna'));
        $pelangganId = $this->request->getPost('pelanggan_id');
        $password = (string) $this->request->getPost('password');

        // Validasi kendaraan.
        if (
            $nomorPolisi === '' ||
            strlen($nomorPolisi) > 15 ||
            !in_array($jenis, ['Motor', 'Mobil'], true)
        ) {
            return redirect()->back()
                ->withInput()
                ->with('error', 'Nomor polisi atau jenis kendaraan tidak valid.');
        }

        // Periksa nomor polisi agar tidak terdaftar dua kali.
        $kendaraanLama = $db->table('kendaraan')
            ->where('nomor_polisi', $nomorPolisi)
            ->get()
            ->getRowArray();

        if ($kendaraanLama) {
            return redirect()->back()
                ->withInput()
                ->with('error', 'Nomor polisi tersebut sudah terdaftar.');
        }

        $db->transBegin();

        try {

            /*
             * PILIH PELANGGAN LAMA
             */
            if ($pelangganId !== null && $pelangganId !== '') {

                if (!ctype_digit((string) $pelangganId)) {
                    throw new \RuntimeException('Pilihan pelanggan tidak valid.');
                }

                $pelanggan = $db->table('users')
                    ->where('id', (int) $pelangganId)
                    ->where('role', 'pelanggan')
                    ->where('status', 'aktif')
                    ->get()
                    ->getRowArray();

                if (!$pelanggan) {
                    throw new \RuntimeException(
                        'Akun pelanggan tidak ditemukan atau tidak aktif.'
                    );
                }

                $idPelanggan = (int) $pelanggan['id'];

            } else {

                /*
                 * PELANGGAN BARU
                 */
                if (
                    $nama === '' ||
                    strlen($nama) > 100 ||
                    !filter_var($email, FILTER_VALIDATE_EMAIL) ||
                    strlen($email) > 100
                ) {
                    throw new \RuntimeException(
                        'Nama dan email pelanggan harus diisi dengan benar.'
                    );
                }

                if (strlen($password) < 8) {
                    throw new \RuntimeException(
                        'Password pelanggan minimal 8 karakter.'
                    );
                }

                // Cek email agar tidak membuat akun ganda.
                $pelangganLama = $db->table('users')
                    ->where('email', $email)
                    ->get()
                    ->getRowArray();

                if ($pelangganLama) {

                    if (
                        $pelangganLama['role'] !== 'pelanggan' ||
                        $pelangganLama['status'] !== 'aktif'
                    ) {
                        throw new \RuntimeException(
                            'Email sudah digunakan oleh akun lain.'
                        );
                    }

                    $idPelanggan = (int) $pelangganLama['id'];

                } else {

                    $db->table('users')->insert([
                        'nama' => $nama,
                        'email' => $email,
                        'password' => password_hash(
                            $password,
                            PASSWORD_DEFAULT
                        ),
                        'role' => 'pelanggan',
                        'status' => 'aktif'
                    ]);

                    if ($db->affectedRows() < 1) {
                        throw new \RuntimeException(
                            'Akun pelanggan gagal dibuat.'
                        );
                    }

                    $idPelanggan = (int) $db->insertID();
                }
            }

            // Simpan kendaraan dan hubungkan dengan pelanggan.
            $db->table('kendaraan')->insert([
                'pelanggan_id' => $idPelanggan,
                'nomor_polisi' => $nomorPolisi,
                'jenis_kendaraan' => $jenis,
                'merk' => $merk !== '' ? $merk : null,
                'warna' => $warna !== '' ? $warna : null
            ]);

            if ($db->transStatus() === false) {
                throw new \RuntimeException(
                    'Data pelanggan atau kendaraan gagal disimpan.'
                );
            }

            $db->transCommit();

            return redirect()->to('/petugas/kendaraan')
                ->with(
                    'success',
                    'Kendaraan berhasil ditambahkan ke akun pelanggan.'
                );

        } catch (\Throwable $e) {

            $db->transRollback();

            log_message(
                'error',
                'Pendaftaran pelanggan/kendaraan: ' . $e->getMessage()
            );

            return redirect()->back()
                ->withInput()
                ->with('error', $e->getMessage());
        }
    }
}
