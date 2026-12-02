<?php

namespace App\Controllers;

use App\Controllers\BaseController;

class Bantuan extends BaseController
{
    public function index()
    {
        if (
            !session()->get('user_id') ||
            session()->get('role') !== 'admin'
        ) {
            return redirect()->to(site_url('login'));
        }

        $db = \Config\Database::connect();

        $permintaan = $db->table('permintaan_bantuan')
            ->orderBy('waktu', 'DESC')
            ->orderBy('id', 'DESC')
            ->get()
            ->getResultArray();

        $data = [
            'nama' => session()->get('nama') ?? 'Admin',
            'permintaan' => $permintaan,
            'total' => count($permintaan),
            'menunggu' => 0,
            'ditangani' => 0,
            'selesai' => 0,
            'totalBantuanMenunggu' => 0,
            'pesanSukses' => session()->getFlashdata('success'),
            'pesanError' => session()->getFlashdata('error'),
        ];

        foreach ($permintaan as $item) {
            if ($item['status'] === 'Menunggu') {
                $data['menunggu']++;
            } elseif ($item['status'] === 'Ditangani') {
                $data['ditangani']++;
            } elseif ($item['status'] === 'Selesai') {
                $data['selesai']++;
            }
        }

        $data['totalBantuanMenunggu'] = $data['menunggu'];

        return view('Admin/bantuan', $data);
    }

    public function ubahStatus()
    {
        if (
            !session()->get('user_id') ||
            session()->get('role') !== 'admin'
        ) {
            return redirect()->to(site_url('login'));
        }

        $id = (int) $this->request->getPost('id');
        $status = $this->request->getPost('status');

        $statusValid = ['Menunggu', 'Ditangani', 'Selesai'];

        if ($id <= 0 || !in_array($status, $statusValid, true)) {
            return redirect()->to(site_url('bantuan'))
                ->with('error', 'Data atau status bantuan tidak valid.');
        }

        $db = \Config\Database::connect();

        $dataBantuan = $db->table('permintaan_bantuan')
            ->where('id', $id)
            ->get()
            ->getRowArray();

        if (!$dataBantuan) {
            return redirect()->to(site_url('bantuan'))
                ->with('error', 'Permintaan bantuan tidak ditemukan.');
        }

        $berhasil = $db->table('permintaan_bantuan')
            ->where('id', $id)
            ->update(['status' => $status]);

        if ($berhasil) {
            return redirect()->to(site_url('bantuan'))
                ->with('success', 'Status permintaan bantuan berhasil diperbarui.');
        }

        return redirect()->to(site_url('bantuan'))
            ->with('error', 'Status bantuan gagal diperbarui.');
    }
}
