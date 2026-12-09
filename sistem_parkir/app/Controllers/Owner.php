<?php

namespace App\Controllers;

class Owner extends BaseController
{
    // MEMERIKSA LOGIN, ROLE, DAN HAK AKSES MENU OWNER
    private function cekOwner(string $kodeMenu)
    {
        if (
            !session()->get('user_id') ||
            !session()->get('logged_in') ||
            session()->get('role') !== 'owner'
        ) {
            return redirect()->to(base_url('login'));
        }

        return $this->cekHakAksesMenu($kodeMenu);
    }

    // MENGHITUNG JUMLAH OWNER YANG MASIH AKTIF
    private function jumlahOwnerAktif($db)
    {
        return $db->table('users')
            ->where('role', 'owner')
            ->whereIn('status', ['aktif', 'Aktif'])
            ->countAllResults();
    }

    // MEMBERIKAN HAK AKSES AWAL OTOMATIS
    private function berikanHakAksesAwal($db, int $userId, string $role)
    {
        $hakAksesRole = [
            'owner' => 3,
            'admin' => 4,
            'petugas' => 1,
        ];

        if (!isset($hakAksesRole[$role])) {
            throw new \InvalidArgumentException('Role akun tidak valid.');
        }

        $db->table('user_hak_akses')->insertBatch([
            [
                'user_id' => $userId,
                'hak_akses_id' => $hakAksesRole[$role],
            ],
            [
                'user_id' => $userId,
                'hak_akses_id' => 2,
            ],
        ]);
    }

    // DASHBOARD OWNER
    public function dashboard()
    {
        if ($akses = $this->cekOwner('owner/dashboard')) {
            return $akses;
        }

        $db = \Config\Database::connect();

        $data['namaOwner'] = session()->get('nama') ?? 'Owner';

        $data['totalAkun'] = $db->table('users')->countAllResults();

        $data['totalOwner'] = $db->table('users')
            ->where('role', 'owner')
            ->countAllResults();

        $data['totalAdmin'] = $db->table('users')
            ->where('role', 'admin')
            ->countAllResults();

        $data['totalPetugas'] = $db->table('users')
            ->where('role', 'petugas')
            ->countAllResults();

        $data['totalAktif'] = $db->table('users')
            ->whereIn('status', ['aktif', 'Aktif'])
            ->countAllResults();

        // MEMERIKSA HAK AKSES RFID OWNER
        $data['aksesRfid'] = $db->table('user_hak_akses')
            ->join(
                'hak_akses_menu',
                'hak_akses_menu.hak_akses_id = user_hak_akses.hak_akses_id'
            )
            ->where('user_hak_akses.user_id', session()->get('user_id'))
            ->where('hak_akses_menu.kode_menu', 'rfid')
            ->countAllResults() > 0;

        return view('owner/dashboard', $data);
    }

    // MANAJEMEN AKUN
    public function akun()
    {
        if ($akses = $this->cekOwner('owner/akun')) {
            return $akses;
        }

        $db = \Config\Database::connect();

        if ($this->request->getMethod() === 'POST') {
            $aksi = (string) $this->request->getPost('aksi');
            $id = (int) $this->request->getPost('id');
            $idLogin = (int) session()->get('user_id');

            try {
                // TAMBAH AKUN
                if ($aksi === 'tambah') {
                    $nama = trim((string) $this->request->getPost('nama'));
                    $email = strtolower(trim((string) $this->request->getPost('email')));
                    $password = (string) $this->request->getPost('password');
                    $role = (string) $this->request->getPost('role');

                    if (
                        $nama === '' ||
                        !filter_var($email, FILTER_VALIDATE_EMAIL) ||
                        strlen($password) < 8 ||
                        !in_array($role, ['owner', 'admin', 'petugas'], true)
                    ) {
                        throw new \InvalidArgumentException(
                            'Periksa kembali data. Password minimal 8 karakter.'
                        );
                    }

                    $ada = $db->table('users')
                        ->where('email', $email)
                        ->countAllResults();

                    if ($ada > 0) {
                        throw new \InvalidArgumentException('Email sudah terdaftar.');
                    }

                    $db->transBegin();

                    $db->table('users')->insert([
                        'nama' => $nama,
                        'email' => $email,
                        'password' => password_hash($password, PASSWORD_DEFAULT),
                        'role' => $role,
                        'status' => 'aktif',
                        'email_verified_at' => date('Y-m-d H:i:s'),
                        'verification_token_hash' => null,
                        'verification_expires_at' => null,
                    ]);

                    $userId = (int) $db->insertID();

                    if ($userId <= 0) {
                        throw new \RuntimeException('Gagal mendapatkan ID akun baru.');
                    }

                    $this->berikanHakAksesAwal($db, $userId, $role);

                    if ($db->transStatus() === false) {
                        throw new \RuntimeException('Gagal menyimpan hak akses akun.');
                    }

                    $db->transCommit();

                    return redirect()->to(base_url('owner/akun'))
                        ->with('success', 'Akun berhasil ditambahkan beserta hak akses otomatis.');
                }

                // UBAH AKUN
                elseif ($aksi === 'ubah') {
                    $nama = trim((string) $this->request->getPost('nama'));
                    $email = strtolower(trim((string) $this->request->getPost('email')));
                    $role = (string) $this->request->getPost('role');

                    if (
                        $id <= 0 ||
                        $nama === '' ||
                        !filter_var($email, FILTER_VALIDATE_EMAIL) ||
                        !in_array($role, ['owner', 'admin', 'petugas'], true)
                    ) {
                        throw new \InvalidArgumentException(
                            'Data akun yang dimasukkan tidak valid.'
                        );
                    }

                    if ($id === $idLogin) {
                        throw new \InvalidArgumentException(
                            'Kamu tidak dapat mengubah akun Owner yang sedang digunakan.'
                        );
                    }

                    $user = $db->table('users')
                        ->where('id', $id)
                        ->get()
                        ->getRowArray();

                    if (!$user) {
                        throw new \InvalidArgumentException('Akun tidak ditemukan.');
                    }

                    $emailDipakai = $db->table('users')
                        ->where('email', $email)
                        ->where('id !=', $id)
                        ->countAllResults();

                    if ($emailDipakai > 0) {
                        throw new \InvalidArgumentException(
                            'Email sudah digunakan akun lain.'
                        );
                    }

                    if (
                        $user['role'] === 'owner' &&
                        in_array($user['status'], ['aktif', 'Aktif'], true) &&
                        $role !== 'owner' &&
                        $this->jumlahOwnerAktif($db) <= 1
                    ) {
                        throw new \InvalidArgumentException(
                            'Owner aktif terakhir tidak dapat diubah rolenya.'
                        );
                    }

                    $db->table('users')
                        ->where('id', $id)
                        ->update([
                            'nama' => $nama,
                            'email' => $email,
                            'role' => $role,
                        ]);

                    return redirect()->to(base_url('owner/akun'))
                        ->with('success', 'Data akun berhasil diperbarui.');
                }

                // UBAH STATUS AKUN
                elseif ($aksi === 'status') {
                    $statusBaru = (string) $this->request->getPost('status');

                    if (
                        $id <= 0 ||
                        !in_array($statusBaru, ['aktif', 'nonaktif'], true)
                    ) {
                        throw new \InvalidArgumentException(
                            'Data status akun tidak valid.'
                        );
                    }

                    if ($id === $idLogin) {
                        throw new \InvalidArgumentException(
                            'Kamu tidak dapat mengubah status akun sendiri.'
                        );
                    }

                    $user = $db->table('users')
                        ->where('id', $id)
                        ->get()
                        ->getRowArray();

                    if (!$user) {
                        throw new \InvalidArgumentException('Akun tidak ditemukan.');
                    }

                    if (
                        $user['role'] === 'owner' &&
                        in_array($user['status'], ['aktif', 'Aktif'], true) &&
                        $statusBaru === 'nonaktif' &&
                        $this->jumlahOwnerAktif($db) <= 1
                    ) {
                        throw new \InvalidArgumentException(
                            'Owner aktif terakhir tidak dapat dinonaktifkan.'
                        );
                    }

                    $db->table('users')
                        ->where('id', $id)
                        ->update(['status' => $statusBaru]);

                    return redirect()->to(base_url('owner/akun'))
                        ->with('success', 'Status akun berhasil diperbarui.');
                }

                // HAPUS AKUN
                elseif ($aksi === 'hapus') {
                    if ($id <= 0) {
                        throw new \InvalidArgumentException('ID akun tidak valid.');
                    }

                    if ($id === $idLogin) {
                        throw new \InvalidArgumentException(
                            'Kamu tidak dapat menghapus akun sendiri.'
                        );
                    }

                    $user = $db->table('users')
                        ->where('id', $id)
                        ->get()
                        ->getRowArray();

                    if (!$user) {
                        throw new \InvalidArgumentException('Akun tidak ditemukan.');
                    }

                    if (
                        $user['role'] === 'owner' &&
                        in_array($user['status'], ['aktif', 'Aktif'], true) &&
                        $this->jumlahOwnerAktif($db) <= 1
                    ) {
                        throw new \InvalidArgumentException(
                            'Owner aktif terakhir tidak dapat dihapus.'
                        );
                    }

                    $db->table('users')
                        ->where('id', $id)
                        ->delete();

                    return redirect()->to(base_url('owner/akun'))
                        ->with('success', 'Akun berhasil dihapus.');
                }

                else {
                    throw new \InvalidArgumentException(
                        'Aksi manajemen akun tidak dikenal.'
                    );
                }

            } catch (\InvalidArgumentException $e) {
                if ($db->transStatus() !== false) {
                    // Tidak ada transaksi aktif yang perlu dibatalkan.
                } else {
                    $db->transRollback();
                }

                return redirect()->to(base_url('owner/akun'))
                    ->with('error', $e->getMessage());

            } catch (\Throwable $e) {
                $db->transRollback();

                log_message('error', 'Kesalahan Manajemen Akun: ' . $e->getMessage());

                return redirect()->to(base_url('owner/akun'))
                    ->with('error', 'Terjadi kesalahan saat memproses akun.');
            }
        }

        // PENCARIAN AKUN
        $keyword = trim((string) $this->request->getGet('q'));

        $builder = $db->table('users')
            ->select('id, nama, email, role, status, created_at');

        if ($keyword !== '') {
            $builder->groupStart()
                ->like('nama', $keyword)
                ->orLike('email', $keyword)
                ->groupEnd();
        }

        $data['akun'] = $builder
            ->orderBy('id', 'DESC')
            ->get()
            ->getResultArray();

        $data['keyword'] = $keyword;
        $data['totalAkun'] = count($data['akun']);

        $data['totalAktif'] = 0;
        $data['totalNonaktif'] = 0;

        foreach ($data['akun'] as $user) {
            if (in_array($user['status'], ['aktif', 'Aktif'], true)) {
                $data['totalAktif']++;
            } else {
                $data['totalNonaktif']++;
            }
        }

        $data['namaOwner'] = session()->get('nama') ?? 'Owner';

        return view('owner/akun', $data);
    }

    // HALAMAN TAMBAH AKUN
    public function tambah()
    {
        if ($akses = $this->cekOwner('owner/tambah')) {
            return $akses;
        }

        return view('owner/tambah_akun');
    }

    // SIMPAN AKUN ADMIN / PETUGAS
    public function simpan()
    {
        if ($akses = $this->cekOwner('owner/tambah')) {
            return $akses;
        }

        $nama = trim((string) $this->request->getPost('nama'));
        $email = strtolower(trim((string) $this->request->getPost('email')));
        $password = (string) $this->request->getPost('password');
        $role = (string) $this->request->getPost('role');

        if (
            $nama === '' ||
            !filter_var($email, FILTER_VALIDATE_EMAIL) ||
            strlen($password) < 8 ||
            !in_array($role, ['admin', 'petugas'], true)
        ) {
            return redirect()->back()
                ->withInput()
                ->with('error', 'Periksa kembali data. Password minimal 8 karakter.');
        }

        $db = \Config\Database::connect();

        $ada = $db->table('users')
            ->where('email', $email)
            ->countAllResults();

        if ($ada > 0) {
            return redirect()->back()
                ->withInput()
                ->with('error', 'Email sudah terdaftar.');
        }

        try {
            $db->transBegin();

            $db->table('users')->insert([
                'nama' => $nama,
                'email' => $email,
                'password' => password_hash($password, PASSWORD_DEFAULT),
                'role' => $role,
                'status' => 'aktif',
                'email_verified_at' => date('Y-m-d H:i:s'),
                'verification_token_hash' => null,
                'verification_expires_at' => null,
            ]);

            $userId = (int) $db->insertID();

            if ($userId <= 0) {
                throw new \RuntimeException('Gagal mendapatkan ID akun baru.');
            }

            $this->berikanHakAksesAwal($db, $userId, $role);

            if ($db->transStatus() === false) {
                throw new \RuntimeException('Gagal menyimpan hak akses akun.');
            }

            $db->transCommit();

            return redirect()->to(base_url('owner/akun'))
                ->with('success', 'Akun berhasil ditambahkan beserta hak akses otomatis.');

        } catch (\Throwable $e) {
            $db->transRollback();

            log_message('error', 'Gagal menyimpan akun baru: ' . $e->getMessage());

            return redirect()->back()
                ->withInput()
                ->with('error', 'Akun gagal ditambahkan. Silakan periksa kembali.');
        }
    }

    // MANAJEMEN KARTU NFC
    public function kartuNfc()
    {
        if ($akses = $this->cekOwner('owner/kartu-nfc')) {
            return $akses;
        }

        $db = \Config\Database::connect();

        if ($this->request->getMethod() === 'POST') {
            $aksi = (string) $this->request->getPost('aksi');

            try {
                // TAMBAH KARTU
                if ($aksi === 'tambah') {
                    $nomor = strtoupper(trim(
                        (string) $this->request->getPost('nomor_kartu')
                    ));

                    $saldoInput = $this->request->getPost('saldo');

                    if (
                        $nomor === '' ||
                        !preg_match('/^[A-Z0-9_-]{3,30}$/', $nomor)
                    ) {
                        throw new \InvalidArgumentException(
                            'Nomor kartu harus 3–30 karakter dan hanya berisi huruf, angka, garis bawah, atau tanda hubung.'
                        );
                    }

                    if (
                        !is_numeric($saldoInput) ||
                        !is_finite((float) $saldoInput) ||
                        (float) $saldoInput < 0 ||
                        (float) $saldoInput > 1000000000
                    ) {
                        throw new \InvalidArgumentException(
                            'Jumlah saldo awal tidak valid.'
                        );
                    }

                    $ada = $db->table('kartu_nfc')
                        ->where('nomor_kartu', $nomor)
                        ->countAllResults();

                    if ($ada > 0) {
                        throw new \InvalidArgumentException(
                            'Nomor kartu tersebut sudah terdaftar.'
                        );
                    }

                    $db->table('kartu_nfc')->insert([
                        'nomor_kartu' => $nomor,
                        'saldo' => (float) $saldoInput,
                        'status' => 'Aktif',
                    ]);

                    return redirect()->to(base_url('owner/kartu-nfc'))
                        ->with('success', 'Kartu NFC berhasil ditambahkan.');
                }

                // TOP UP SALDO
                elseif ($aksi === 'topup') {
                    $id = (int) $this->request->getPost('id');
                    $jumlahInput = $this->request->getPost('jumlah');

                    if (
                        $id <= 0 ||
                        !is_numeric($jumlahInput) ||
                        !is_finite((float) $jumlahInput) ||
                        (float) $jumlahInput <= 0 ||
                        (float) $jumlahInput > 1000000000
                    ) {
                        throw new \InvalidArgumentException(
                            'Jumlah saldo atau kartu tidak valid.'
                        );
                    }

                    $kartu = $db->table('kartu_nfc')
                        ->where('id', $id)
                        ->where('status', 'Aktif')
                        ->get()
                        ->getRowArray();

                    if (!$kartu) {
                        throw new \InvalidArgumentException(
                            'Kartu tidak ditemukan atau sedang nonaktif.'
                        );
                    }

                    $db->table('kartu_nfc')
                        ->where('id', $id)
                        ->where('status', 'Aktif')
                        ->set('saldo', 'saldo + ' . (float) $jumlahInput, false)
                        ->update();

                    if ($db->affectedRows() < 1) {
                        throw new \RuntimeException(
                            'Saldo kartu gagal diperbarui.'
                        );
                    }

                    return redirect()->to(base_url('owner/kartu-nfc'))
                        ->with('success', 'Saldo kartu berhasil ditambahkan.');
                }

                // UBAH STATUS KARTU
                elseif ($aksi === 'status') {
                    $id = (int) $this->request->getPost('id');
                    $statusBaru = (string) $this->request->getPost('status');

                    if (
                        $id <= 0 ||
                        !in_array($statusBaru, ['Aktif', 'Nonaktif'], true)
                    ) {
                        throw new \InvalidArgumentException(
                            'Data perubahan status tidak valid.'
                        );
                    }

                    $kartu = $db->table('kartu_nfc')
                        ->where('id', $id)
                        ->get()
                        ->getRowArray();

                    if (!$kartu) {
                        throw new \InvalidArgumentException(
                            'Kartu NFC tidak ditemukan.'
                        );
                    }

                    $db->table('kartu_nfc')
                        ->where('id', $id)
                        ->update([
                            'status' => $statusBaru,
                        ]);

                    return redirect()->to(base_url('owner/kartu-nfc'))
                        ->with('success', 'Status kartu berhasil diperbarui.');
                }

                else {
                    throw new \InvalidArgumentException('Aksi tidak dikenal.');
                }

            } catch (\InvalidArgumentException $e) {
                return redirect()->to(base_url('owner/kartu-nfc'))
                    ->with('error', $e->getMessage());

            } catch (\Throwable $e) {
                log_message('error', 'Kesalahan Manajemen NFC: ' . $e->getMessage());

                return redirect()->to(base_url('owner/kartu-nfc'))
                    ->with('error', 'Terjadi kesalahan saat memproses kartu NFC. Periksa tabel kartu_nfc.');
            }
        }

        // AMBIL DATA KARTU NFC
        try {
            $data['kartuNfc'] = $db->table('kartu_nfc')
                ->select('id, nomor_kartu, saldo, status, created_at')
                ->orderBy('id', 'DESC')
                ->get()
                ->getResultArray();

        } catch (\Throwable $e) {
            log_message('error', 'Gagal memuat kartu NFC: ' . $e->getMessage());

            $data['kartuNfc'] = [];
            $data['totalKartu'] = 0;
            $data['kartuAktif'] = 0;
            $data['kartuNonaktif'] = 0;
            $data['totalSaldo'] = 0;
            $data['namaOwner'] = session()->get('nama') ?? 'Owner';
            $data['error'] = 'Data kartu NFC belum dapat dimuat. Periksa tabel kartu_nfc.';

            return view('owner/kartu_nfc', $data);
        }

        // HITUNG STATISTIK KARTU
        $data['totalKartu'] = count($data['kartuNfc']);
        $data['kartuAktif'] = 0;
        $data['kartuNonaktif'] = 0;
        $data['totalSaldo'] = 0;

        foreach ($data['kartuNfc'] as $kartu) {
            if ($kartu['status'] === 'Aktif') {
                $data['kartuAktif']++;
            } else {
                $data['kartuNonaktif']++;
            }

            $data['totalSaldo'] += (float) $kartu['saldo'];
        }

        $data['namaOwner'] = session()->get('nama') ?? 'Owner';

        return view('owner/kartu_nfc', $data);
    }

    // PROFIL OWNER
    public function profil()
    {
        if ($akses = $this->cekOwner('owner/profil')) {
            return $akses;
        }

        $db = \Config\Database::connect();
        $id = (int) session()->get('user_id');

        if ($this->request->getMethod() === 'POST') {
            $nama = trim((string) $this->request->getPost('nama'));
            $email = strtolower(trim((string) $this->request->getPost('email')));

            if (
                $nama === '' ||
                !filter_var($email, FILTER_VALIDATE_EMAIL)
            ) {
                return redirect()->to(base_url('owner/profil'))
                    ->withInput()
                    ->with('error', 'Nama dan email wajib diisi dengan format yang benar.');
            }

            $emailDipakai = $db->table('users')
                ->where('email', $email)
                ->where('id !=', $id)
                ->countAllResults();

            if ($emailDipakai > 0) {
                return redirect()->to(base_url('owner/profil'))
                    ->with('error', 'Email sudah digunakan akun lain.');
            }

            try {
                $db->table('users')
                    ->where('id', $id)
                    ->update([
                        'nama' => $nama,
                        'email' => $email,
                    ]);

                session()->set([
                    'nama' => $nama,
                    'email' => $email,
                ]);

                return redirect()->to(base_url('owner/profil'))
                    ->with('success', 'Profil berhasil diperbarui.');

            } catch (\Throwable $e) {
                log_message('error', 'Gagal memperbarui profil Owner: ' . $e->getMessage());

                return redirect()->to(base_url('owner/profil'))
                    ->with('error', 'Profil gagal diperbarui. Silakan coba kembali.');
            }
        }

        $owner = $db->table('users')
            ->select('id, nama, email, role')
            ->where('id', $id)
            ->get()
            ->getRowArray();

        if (!$owner) {
            return redirect()->to(base_url('owner/dashboard'))
                ->with('error', 'Data akun Owner tidak ditemukan.');
        }

        return view('owner/profil', [
            'owner' => $owner,
            'namaOwner' => $owner['nama'],
            'inisial' => strtoupper(substr($owner['nama'], 0, 1)),
        ]);
    }
}
