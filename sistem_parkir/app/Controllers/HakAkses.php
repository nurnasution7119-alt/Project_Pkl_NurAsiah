<?php

namespace App\Controllers;

use Config\Database;

class HakAkses extends BaseController
{
    private function cekMaster()
    {
        if (
            !session()->get('logged_in') ||
            !session()->get('user_id') ||
            session()->get('role') !== 'master'
        ) {
            return redirect()->to('/login')
                ->with('error', 'Halaman ini hanya dapat diakses oleh Master.');
        }

        return null;
    }

    private function daftarMenu()
    {
        return [
            'admin' => 'Dashboard Admin',
            'kendaraan' => 'Data Kendaraan',
            'perangkat' => 'Monitoring Perangkat',
            'kartu-langganan' => 'Kartu Langganan',
            'riwayat-perangkat' => 'Riwayat Perangkat',
            'laporan' => 'Laporan Transaksi',
            'bantuan' => 'Permintaan Bantuan',

            'petugas' => 'Dashboard Petugas',
            'petugas/masuk' => 'Parkir Masuk',
            'petugas/keluar' => 'Parkir Keluar',
            'petugas/riwayat' => 'Riwayat Parkir',
            'petugas/bantuan' => 'Bantuan Petugas',
            'petugas/tiket' => 'Tiket Parkir',

            'rfid' => 'Manajemen RFID',

            'owner/dashboard' => 'Dashboard Owner',
            'owner/akun' => 'Manajemen Akun',
            'owner/tambah' => 'Tambah Akun',
            'owner/kartu-nfc' => 'Manajemen Kartu NFC',
            'owner/profil' => 'Profil Owner',
        ];
    }

    private function simpanMenu($db, int $hakAksesId, $menu)
    {
        $daftarMenu = $this->daftarMenu();
        $dataMenu = [];

        if (!is_array($menu)) {
            $menu = [];
        }

        foreach (array_unique($menu) as $kode) {
            if (isset($daftarMenu[$kode])) {
                $dataMenu[] = [
                    'hak_akses_id' => $hakAksesId,
                    'kode_menu' => $kode,
                    'nama_menu' => $daftarMenu[$kode],
                ];
            }
        }

        if (!empty($dataMenu)) {
            $db->table('hak_akses_menu')->insertBatch($dataMenu);
        }
    }

    public function index()
    {
        if ($redirect = $this->cekMaster()) {
            return $redirect;
        }

        $db = Database::connect();

        $data = [
            'nama' => session()->get('nama') ?? 'Master',
            'hakAkses' => $db->table('hak_akses')
                ->orderBy('id', 'DESC')
                ->get()
                ->getResultArray(),
            'jumlahAkun' => $db->table('users')
                ->where('role !=', 'master')
                ->countAllResults(),
        ];

        return view('Admin/hak_akses', $data);
    }

    public function tambah()
    {
        if ($redirect = $this->cekMaster()) {
            return $redirect;
        }

        return view('Admin/tambah_hak_akses', [
            'nama' => session()->get('nama') ?? 'Master',
        ]);
    }

    public function simpan()
    {
        if ($redirect = $this->cekMaster()) {
            return $redirect;
        }

        $nama = trim((string) $this->request->getPost('nama_hak_akses'));
        $deskripsi = trim((string) $this->request->getPost('deskripsi'));
        $menu = $this->request->getPost('menu');

        if ($nama === '') {
            return redirect()->back()
                ->withInput()
                ->with('error', 'Nama hak akses wajib diisi.');
        }

        $db = Database::connect();
        $db->transBegin();

        try {
            $db->table('hak_akses')->insert([
                'nama_hak_akses' => $nama,
                'deskripsi' => $deskripsi,
            ]);

            $hakAksesId = (int) $db->insertID();

            if ($hakAksesId <= 0) {
                throw new \RuntimeException('ID hak akses tidak berhasil dibuat.');
            }

            $this->simpanMenu($db, $hakAksesId, $menu);

            if ($db->transStatus() === false) {
                throw new \RuntimeException('Transaksi database gagal.');
            }

            $db->transCommit();

            return redirect()->to('/hak-akses')
                ->with('success', 'Hak akses dan pilihan menu berhasil disimpan.');

        } catch (\Throwable $e) {
            $db->transRollback();
            log_message('error', 'Simpan hak akses: ' . $e->getMessage());

            return redirect()->back()
                ->withInput()
                ->with('error', 'Hak akses gagal disimpan.');
        }
    }

    public function edit($id)
    {
        if ($redirect = $this->cekMaster()) {
            return $redirect;
        }

        $db = Database::connect();

        $hak = $db->table('hak_akses')
            ->where('id', $id)
            ->get()
            ->getRowArray();

        if (!$hak) {
            return redirect()->to('/hak-akses')
                ->with('error', 'Data hak akses tidak ditemukan.');
        }

        $menu = $db->table('hak_akses_menu')
            ->where('hak_akses_id', $id)
            ->get()
            ->getResultArray();

        return view('Admin/edit_hak_akses', [
            'nama' => session()->get('nama') ?? 'Master',
            'hak' => $hak,
            'selectedMenu' => array_column($menu, 'kode_menu'),
        ]);
    }

    public function update($id)
    {
        if ($redirect = $this->cekMaster()) {
            return $redirect;
        }

        $db = Database::connect();

        $hak = $db->table('hak_akses')
            ->where('id', $id)
            ->get()
            ->getRowArray();

        if (!$hak) {
            return redirect()->to('/hak-akses')
                ->with('error', 'Hak akses tidak ditemukan.');
        }

        $nama = trim((string) $this->request->getPost('nama_hak_akses'));
        $deskripsi = trim((string) $this->request->getPost('deskripsi'));
        $menu = $this->request->getPost('menu');

        if ($nama === '') {
            return redirect()->back()
                ->withInput()
                ->with('error', 'Nama hak akses wajib diisi.');
        }

        $db->transBegin();

        try {
            $db->table('hak_akses')
                ->where('id', $id)
                ->update([
                    'nama_hak_akses' => $nama,
                    'deskripsi' => $deskripsi,
                ]);

            $db->table('hak_akses_menu')
                ->where('hak_akses_id', $id)
                ->delete();

            $this->simpanMenu($db, (int) $id, $menu);

            if ($db->transStatus() === false) {
                throw new \RuntimeException('Transaksi database gagal.');
            }

            $db->transCommit();

            return redirect()->to('/hak-akses')
                ->with('success', 'Hak akses berhasil diperbarui.');

        } catch (\Throwable $e) {
            $db->transRollback();
            log_message('error', 'Update hak akses: ' . $e->getMessage());

            return redirect()->back()
                ->withInput()
                ->with('error', 'Hak akses gagal diperbarui.');
        }
    }

    public function hapus($id)
    {
        if ($redirect = $this->cekMaster()) {
            return $redirect;
        }

        $db = Database::connect();

        $hak = $db->table('hak_akses')
            ->where('id', $id)
            ->get()
            ->getRowArray();

        if (!$hak) {
            return redirect()->to('/hak-akses')
                ->with('error', 'Hak akses tidak ditemukan.');
        }

        $db->transBegin();

        try {
            $db->table('user_hak_akses')
                ->where('hak_akses_id', $id)
                ->delete();

            $db->table('hak_akses_menu')
                ->where('hak_akses_id', $id)
                ->delete();

            $db->table('hak_akses')
                ->where('id', $id)
                ->delete();

            if ($db->transStatus() === false) {
                throw new \RuntimeException('Transaksi database gagal.');
            }

            $db->transCommit();

            return redirect()->to('/hak-akses')
                ->with('success', 'Hak akses berhasil dihapus.');

        } catch (\Throwable $e) {
            $db->transRollback();
            log_message('error', 'Hapus hak akses: ' . $e->getMessage());

            return redirect()->to('/hak-akses')
                ->with('error', 'Hak akses gagal dihapus.');
        }
    }

    public function akun()
    {
        if ($redirect = $this->cekMaster()) {
            return $redirect;
        }

        $db = Database::connect();

        $akun = $db->table('users')
            ->where('role !=', 'master')
            ->orderBy('id', 'ASC')
            ->get()
            ->getResultArray();

        foreach ($akun as &$user) {
            $profil = $db->table('user_hak_akses uha')
                ->select('h.id, h.nama_hak_akses')
                ->join('hak_akses h', 'h.id = uha.hak_akses_id')
                ->where('uha.user_id', $user['id'])
                ->get()
                ->getResultArray();

            $user['hak_akses_ids'] = array_column($profil, 'id');
            $user['nama_hak_akses'] = implode(', ', array_column($profil, 'nama_hak_akses'));
        }
        unset($user);

        $data = [
            'nama' => session()->get('nama') ?? 'Master',
            'akun' => $akun,
            'hakAkses' => $db->table('hak_akses')
                ->orderBy('nama_hak_akses', 'ASC')
                ->get()
                ->getResultArray(),
        ];

        return view('Admin/hak_akses_akun', $data);
    }

    public function simpanAkun()
    {
        if ($redirect = $this->cekMaster()) {
            return $redirect;
        }

        $userId = (int) $this->request->getPost('user_id');
        $hakAksesIds = $this->request->getPost('hak_akses_id');

        if (!is_array($hakAksesIds)) {
            $hakAksesIds = [];
        }

        $hakAksesIds = array_values(array_unique(array_filter(
            array_map('intval', $hakAksesIds),
            static fn($id) => $id > 0
        )));

        if ($userId <= 0 || empty($hakAksesIds)) {
            return redirect()->back()
                ->with('error', 'Pilih akun dan minimal satu hak akses.');
        }

        $db = Database::connect();

        $akun = $db->table('users')
            ->where('id', $userId)
            ->where('role !=', 'master')
            ->get()
            ->getRowArray();

        if (!$akun) {
            return redirect()->back()
                ->with('error', 'Akun tidak ditemukan atau tidak dapat diubah.');
        }

        $jumlahHakAksesValid = $db->table('hak_akses')
            ->whereIn('id', $hakAksesIds)
            ->countAllResults();

        if ($jumlahHakAksesValid !== count($hakAksesIds)) {
            return redirect()->back()
                ->with('error', 'Ada profil hak akses yang tidak valid.');
        }

        $data = [];

        foreach ($hakAksesIds as $hakAksesId) {
            $data[] = [
                'user_id' => $userId,
                'hak_akses_id' => $hakAksesId,
            ];
        }

        $db->transBegin();

        try {
            $db->table('user_hak_akses')
                ->where('user_id', $userId)
                ->delete();

            $db->table('user_hak_akses')->insertBatch($data);

            if ($db->transStatus() === false) {
                throw new \RuntimeException('Transaksi database gagal.');
            }

            $db->transCommit();

            return redirect()->to('/hak-akses/akun')
                ->with('success', 'Hak akses akun berhasil diperbarui.');

        } catch (\Throwable $e) {
            $db->transRollback();
            log_message('error', 'Simpan hak akses akun: ' . $e->getMessage());

            return redirect()->back()
                ->with('error', 'Hak akses akun gagal disimpan.');
        }
    }
}
