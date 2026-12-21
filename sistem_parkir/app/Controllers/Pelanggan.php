<?php
namespace App\Controllers;
use Config\Database;

class Pelanggan extends BaseController
{
    private function cekLogin()
    {
        if (
            !session()->get('logged_in') ||
            !session()->get('user_id') ||
            session()->get('role') !== 'pelanggan'
        ) {
            return redirect()->to('/login')
                ->with('error', 'Silakan login sebagai pelanggan.');
        }

        return null;
    }

    public function index()
    {
        if ($redirect = $this->cekLogin()) {
            return $redirect;
        }

        $db = Database::connect();
        $pelangganId = (int) session()->get('user_id');

        $kendaraan = $db->table('kendaraan')
            ->where('pelanggan_id', $pelangganId)
            ->orderBy('id', 'DESC')
            ->get()
            ->getResultArray();

        foreach ($kendaraan as &$item) {
            $item['transaksi_aktif'] = $db->table('transaksi_parkir')
                ->select("
                    id,
                    waktu_masuk,
                    TIMESTAMPDIFF(SECOND, waktu_masuk, NOW()) AS durasi_detik
                ")
                ->where('kendaraan_id', $item['id'])
                ->where('status', 'Masuk')
                ->orderBy('id', 'DESC')
                ->get()
                ->getRowArray();
        }
        unset($item);

        $riwayat = $db->table('transaksi_parkir t')
            ->select("
                t.id,
                t.waktu_masuk,
                t.waktu_keluar,
                t.biaya,
                t.status,
                k.nomor_polisi,
                k.jenis_kendaraan,
                k.merk,
                TIMESTAMPDIFF(
                    SECOND,
                    t.waktu_masuk,
                    COALESCE(t.waktu_keluar, NOW())
                ) AS durasi_detik
            ")
            ->join('kendaraan k', 'k.id = t.kendaraan_id')
            ->where('k.pelanggan_id', $pelangganId)
            ->orderBy('t.waktu_masuk', 'DESC')
            ->get()
            ->getResultArray();

        return view('pelanggan/index', [
            'nama'      => session()->get('nama'),
            'email'     => session()->get('email'),
            'kendaraan' => $kendaraan,
            'riwayat'   => $riwayat
        ]);
    }

    // Menampilkan halaman profil.
    public function profil()
    {
        if ($redirect = $this->cekLogin()) {
            return $redirect;
        }

        $db = Database::connect();

        $pelanggan = $db->table('users')
            ->select('nama, email')
            ->where('id', session()->get('user_id'))
            ->where('role', 'pelanggan')
            ->get()
            ->getRowArray();

        if (!$pelanggan) {
            return redirect()->to('/login');
        }

        return view('pelanggan/profil', $pelanggan);
    }

    // Memperbarui nama dan email.
    public function updateProfil()
    {
        if ($redirect = $this->cekLogin()) {
            return $redirect;
        }

        $nama = trim((string) $this->request->getPost('nama'));
        $email = strtolower(trim((string) $this->request->getPost('email')));

        if ($nama === '' || mb_strlen($nama) > 100) {
            return redirect()->back()
                ->with('error', 'Nama wajib diisi dan maksimal 100 karakter.');
        }

        if (
            $email === '' ||
            mb_strlen($email) > 100 ||
            !filter_var($email, FILTER_VALIDATE_EMAIL)
        ) {
            return redirect()->back()
                ->with('error', 'Alamat email tidak valid.');
        }

        $db = Database::connect();
        $pelangganId = (int) session()->get('user_id');

        $emailLain = $db->table('users')
            ->where('email', $email)
            ->where('id !=', $pelangganId)
            ->countAllResults();

        if ($emailLain > 0) {
            return redirect()->back()
                ->with('error', 'Email sudah digunakan akun lain.');
        }

        $berhasil = $db->table('users')
            ->where('id', $pelangganId)
            ->where('role', 'pelanggan')
            ->update([
                'nama'  => $nama,
                'email' => $email
            ]);

        if (!$berhasil) {
            return redirect()->back()
                ->with('error', 'Profil gagal diperbarui.');
        }

        session()->set([
            'nama'  => $nama,
            'email' => $email
        ]);

        return redirect()->to('/pelanggan/profil')
            ->with('success', 'Profil berhasil diperbarui.');
    }

    // Mengubah password.
    public function ubahPassword()
    {
        if ($redirect = $this->cekLogin()) {
            return $redirect;
        }

        $passwordLama = (string) $this->request->getPost('password_lama');
        $passwordBaru = (string) $this->request->getPost('password_baru');
        $konfirmasi = (string) $this->request->getPost('konfirmasi_password');

        if (strlen($passwordBaru) < 8) {
            return redirect()->back()
                ->with('error', 'Password baru minimal 8 karakter.');
        }

        if ($passwordBaru !== $konfirmasi) {
            return redirect()->back()
                ->with('error', 'Konfirmasi password tidak cocok.');
        }

        $db = Database::connect();
        $pelangganId = (int) session()->get('user_id');

        $pelanggan = $db->table('users')
            ->select('password')
            ->where('id', $pelangganId)
            ->where('role', 'pelanggan')
            ->get()
            ->getRowArray();

        if (!$pelanggan || !password_verify($passwordLama, $pelanggan['password'])) {
            return redirect()->back()
                ->with('error', 'Password lama tidak sesuai.');
        }

        $berhasil = $db->table('users')
            ->where('id', $pelangganId)
            ->update([
                'password' => password_hash($passwordBaru, PASSWORD_DEFAULT)
            ]);

        if (!$berhasil) {
            return redirect()->back()
                ->with('error', 'Password gagal diperbarui.');
        }

        return redirect()->to('/pelanggan/profil')
            ->with('success', 'Password berhasil diubah.');
    }
}
