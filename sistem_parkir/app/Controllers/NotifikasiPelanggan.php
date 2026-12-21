<?php
namespace App\Controllers;
use Config\Database;

class NotifikasiPelanggan extends BaseController
{
    private function cekPelanggan()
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
        $akses = $this->cekPelanggan();

        if ($akses !== null) {
            return $akses;
        }

        $db = Database::connect();

        $notifikasi = $db->table('notifikasi_pelanggan')
            ->where('pelanggan_id', (int) session()->get('user_id'))
            ->orderBy('created_at', 'DESC')
            ->get()
            ->getResultArray();

        return view('pelanggan/notifikasi', [
            'nama' => session()->get('nama'),
            'notifikasi' => $notifikasi
        ]);
    }

    public function baca($id)
    {
        $akses = $this->cekPelanggan();

        if ($akses !== null) {
            return $akses;
        }

        $db = Database::connect();

        $db->table('notifikasi_pelanggan')
            ->where('id', (int) $id)
            ->where('pelanggan_id', (int) session()->get('user_id'))
            ->update(['dibaca' => 1]);

        return redirect()->to(site_url('pelanggan/notifikasi'));
    }
}
