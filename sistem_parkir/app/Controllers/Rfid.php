<?php
namespace App\Controllers;
class Rfid extends BaseController
{
    private function cekAksesRfid()
    {
        if (!session()->get('logged_in') || !session()->get('user_id')) {
            return redirect()->to('/login');
        }

        // Master hanya mengatur hak akses.
        if (session()->get('role') === 'master') {
            return redirect()->to('/hak-akses')
                ->with('error', 'Akses RFID tidak diberikan kepada akun Master.');
        }

        $db = \Config\Database::connect();

        $akses = $db->table('user_hak_akses uha')
            ->join(
                'hak_akses_menu ham',
                'ham.hak_akses_id = uha.hak_akses_id'
            )
            ->where('uha.user_id', (int) session()->get('user_id'))
            ->where('ham.kode_menu', 'rfid')
            ->countAllResults();

        if ($akses < 1) {
            $tujuan = session()->get('role') === 'petugas'
                ? '/petugas'
                : '/admin';

            return redirect()->to($tujuan)
                ->with('error', 'Akun ini belum diberi akses Manajemen RFID.');
        }

        return null;
    }

    public function index()
    {
        $redirect = $this->cekAksesRfid();

        if ($redirect !== null) {
            return $redirect;
        }

        $db = \Config\Database::connect();

        $data = [
            'nama' => session()->get('nama') ?? 'Pengguna',
            'kartu' => $db->table('kartu_nfc')
                ->orderBy('id', 'DESC')
                ->get()
                ->getResultArray()
        ];

        return view('Admin/rfid/index', $data);
    }

    public function simpan()
    {
        $redirect = $this->cekAksesRfid();

        if ($redirect !== null) {
            return $redirect;
        }

        $nomorKartu = trim($this->request->getPost('nomor_kartu') ?? '');
        $namaPemakai = trim($this->request->getPost('nama_pemakai') ?? '');
        $nomorHp = trim($this->request->getPost('nomor_hp') ?? '');
        $nomorPolisi = strtoupper(
            trim($this->request->getPost('nomor_polisi') ?? '')
        );

        if ($nomorKartu === '' || $namaPemakai === '') {
            return redirect()->back()
                ->withInput()
                ->with('error', 'Nomor kartu dan nama pemakai wajib diisi.');
        }

        $db = \Config\Database::connect();

        $sudahAda = $db->table('kartu_nfc')
            ->where('nomor_kartu', $nomorKartu)
            ->countAllResults();

        if ($sudahAda > 0) {
            return redirect()->back()
                ->withInput()
                ->with('error', 'Nomor kartu RFID tersebut sudah terdaftar.');
        }

        $berhasil = $db->table('kartu_nfc')->insert([
            'nomor_kartu' => $nomorKartu,
            'nama_pemakai' => $namaPemakai,
            'nomor_hp' => $nomorHp !== '' ? $nomorHp : null,
            'nomor_polisi' => $nomorPolisi !== '' ? $nomorPolisi : null,
            'saldo' => 0,
            'status' => 'Aktif'
        ]);

        if (!$berhasil) {
            return redirect()->back()
                ->withInput()
                ->with('error', 'Kartu RFID gagal didaftarkan.');
        }

        return redirect()->to('/rfid')
            ->with('success', 'Kartu RFID berhasil didaftarkan.');
    }
}
