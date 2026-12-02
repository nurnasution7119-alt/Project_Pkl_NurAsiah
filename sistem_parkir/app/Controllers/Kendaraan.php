<?php

namespace App\Controllers;

use App\Controllers\BaseController;

class Kendaraan extends BaseController
{
    public function index()
    {
        // Pastikan pengguna adalah Admin
        if (
            session()->get('user_id') === null ||
            session()->get('role') !== 'admin'
        ) {
            return redirect()->to(site_url('login'));
        }

        $db = \Config\Database::connect();

        $cari = $this->request->getGet('cari') ?? '';
        $filter = $this->request->getGet('jenis') ?? '';
        $idEdit = $this->request->getGet('edit');

        $builder = $db->table('kendaraan');

        if ($cari !== '') {
            $builder->like('nomor_polisi', $cari);
        }

        if ($filter !== '') {
            $builder->where('jenis_kendaraan', $filter);
        }

        $kendaraan = $builder
            ->orderBy('id', 'DESC')
            ->get()
            ->getResultArray();

        $editData = null;

        if ($idEdit !== null) {
            $editData = $db->table('kendaraan')
                ->where('id', $idEdit)
                ->get()
                ->getRowArray();
        }

        $data = [
            'nama'       => session()->get('nama') ?? 'Admin',
            'kendaraan'  => $kendaraan,
            'total'      => $db->table('kendaraan')->countAllResults(),
            'totalMotor' => $db->table('kendaraan')
                ->where('jenis_kendaraan', 'Motor')
                ->countAllResults(),
            'totalMobil' => $db->table('kendaraan')
                ->where('jenis_kendaraan', 'Mobil')
                ->countAllResults(),
            'cari'       => $cari,
            'filter'     => $filter,
            'editData'   => $editData,
            'pesan'      => session()->getFlashdata('success'),
        ];

        return view('Admin/kendaraan', $data);
    }

    public function tambah()
    {
        if (
            session()->get('user_id') === null ||
            session()->get('role') !== 'admin'
        ) {
            return redirect()->to(site_url('login'));
        }

        $db = \Config\Database::connect();

        $nomor = strtoupper(trim($this->request->getPost('nomor_polisi')));
        $jenis = $this->request->getPost('jenis_kendaraan');

        if ($nomor === '' || !in_array($jenis, ['Motor', 'Mobil'], true)) {
            return redirect()->to(site_url('kendaraan'))
                ->with('error', 'Nomor polisi dan jenis kendaraan wajib diisi.');
        }

        $ada = $db->table('kendaraan')
            ->where('nomor_polisi', $nomor)
            ->countAllResults();

        if ($ada > 0) {
            return redirect()->to(site_url('kendaraan'))
                ->with('error', 'Nomor polisi tersebut sudah terdaftar.');
        }

        $db->table('kendaraan')->insert([
            'nomor_polisi'    => $nomor,
            'jenis_kendaraan' => $jenis,
            'merk'            => trim($this->request->getPost('merk') ?? ''),
            'warna'           => trim($this->request->getPost('warna') ?? ''),
        ]);

        return redirect()->to(site_url('kendaraan'))
            ->with('success', 'Data kendaraan berhasil ditambahkan.');
    }

    public function edit()
    {
        if (
            session()->get('user_id') === null ||
            session()->get('role') !== 'admin'
        ) {
            return redirect()->to(site_url('login'));
        }

        $db = \Config\Database::connect();

        $id = $this->request->getPost('id');
        $nomor = strtoupper(trim($this->request->getPost('nomor_polisi')));
        $jenis = $this->request->getPost('jenis_kendaraan');

        if (!$id || $nomor === '' || !in_array($jenis, ['Motor', 'Mobil'], true)) {
            return redirect()->to(site_url('kendaraan'))
                ->with('error', 'Data kendaraan tidak valid.');
        }

        $ada = $db->table('kendaraan')
            ->where('nomor_polisi', $nomor)
            ->where('id !=', $id)
            ->countAllResults();

        if ($ada > 0) {
            return redirect()->to(site_url('kendaraan?edit=' . $id))
                ->with('error', 'Nomor polisi sudah digunakan kendaraan lain.');
        }

        $db->table('kendaraan')
            ->where('id', $id)
            ->update([
                'nomor_polisi'    => $nomor,
                'jenis_kendaraan' => $jenis,
                'merk'            => trim($this->request->getPost('merk') ?? ''),
                'warna'           => trim($this->request->getPost('warna') ?? ''),
            ]);

        return redirect()->to(site_url('kendaraan'))
            ->with('success', 'Data kendaraan berhasil diperbarui.');
    }

    public function hapus($id)
    {
        if (
            session()->get('user_id') === null ||
            session()->get('role') !== 'admin'
        ) {
            return redirect()->to(site_url('login'));
        }

        $db = \Config\Database::connect();

        $db->table('kendaraan')->where('id', $id)->delete();

        return redirect()->to(site_url('kendaraan'))
            ->with('success', 'Data kendaraan berhasil dihapus.');
    }
}
