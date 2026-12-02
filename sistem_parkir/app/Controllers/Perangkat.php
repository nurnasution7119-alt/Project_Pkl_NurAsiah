<?php

namespace App\Controllers;

use App\Controllers\BaseController;

class Perangkat extends BaseController
{
    // HALAMAN MONITORING PERANGKAT
    public function index()
    {
        if (
            session()->get('user_id') === null ||
            session()->get('role') !== 'admin'
        ) {
            return redirect()->to(site_url('login'));
        }

        $db = \Config\Database::connect();

        $perangkat = $db->table('status_perangkat')
            ->orderBy('id', 'DESC')
            ->get()
            ->getRowArray();

        if (!$perangkat) {
            $db->table('status_perangkat')->insert([
                'sensor_aktif' => 1,
                'palang_terbuka' => 0
            ]);

            $perangkat = $db->table('status_perangkat')
                ->orderBy('id', 'DESC')
                ->get()
                ->getRowArray();
        }

        $totalBantuanMenunggu = $db->table('permintaan_bantuan')
            ->where('status', 'Menunggu')
            ->countAllResults();

        $data = [
            'nama' => session()->get('nama') ?? 'Admin',
            'perangkat' => $perangkat,
            'totalBantuanMenunggu' => $totalBantuanMenunggu
        ];

        return view('Admin/perangkat', $data);
    }

    // KONTROL SENSOR
    public function kontrolSensor()
    {
        if (
            session()->get('user_id') === null ||
            session()->get('role') !== 'admin'
        ) {
            return redirect()->to(site_url('login'));
        }

        $aksi = $this->request->getPost('aksi');

        if (!in_array($aksi, ['aktif', 'nonaktif'], true)) {
            return redirect()->to(site_url('perangkat'))
                ->with('error', 'Perintah sensor tidak valid.');
        }

        $statusSensor = ($aksi === 'aktif') ? 1 : 0;

        $this->simpanStatus(
            'sensor',
            $statusSensor,
            null,
            $aksi === 'aktif' ? 'Sensor diaktifkan' : 'Sensor dinonaktifkan'
        );

        return redirect()->to(site_url('perangkat'))
            ->with('success', $aksi === 'aktif'
                ? 'Sensor berhasil diaktifkan.'
                : 'Sensor berhasil dinonaktifkan.');
    }

    // KONTROL PALANG
    public function kontrolPalang()
    {
        if (
            session()->get('user_id') === null ||
            session()->get('role') !== 'admin'
        ) {
            return redirect()->to(site_url('login'));
        }

        $aksi = $this->request->getPost('aksi');

        if (!in_array($aksi, ['buka', 'tutup'], true)) {
            return redirect()->to(site_url('perangkat'))
                ->with('error', 'Perintah palang tidak valid.');
        }

        $statusPalang = ($aksi === 'buka') ? 1 : 0;

        $this->simpanStatus(
            'palang',
            null,
            $statusPalang,
            $aksi === 'buka' ? 'Palang dibuka' : 'Palang ditutup'
        );

        return redirect()->to(site_url('perangkat'))
            ->with('success', $aksi === 'buka'
                ? 'Palang berhasil dibuka.'
                : 'Palang berhasil ditutup.');
    }

    // MENYIMPAN STATUS DAN RIWAYAT PERANGKAT
    private function simpanStatus($jenis, $sensor, $palang, $aksi)
    {
        $db = \Config\Database::connect();

        $perangkat = $db->table('status_perangkat')
            ->orderBy('id', 'DESC')
            ->get()
            ->getRowArray();

        if (!$perangkat) {
            $db->table('status_perangkat')->insert([
                'sensor_aktif' => 1,
                'palang_terbuka' => 0
            ]);

            $perangkat = $db->table('status_perangkat')
                ->orderBy('id', 'DESC')
                ->get()
                ->getRowArray();
        }

        $statusSensor = $sensor !== null
            ? $sensor
            : (int) $perangkat['sensor_aktif'];

        $statusPalang = $palang !== null
            ? $palang
            : (int) $perangkat['palang_terbuka'];

        $db->table('status_perangkat')
            ->where('id', $perangkat['id'])
            ->update([
                'sensor_aktif' => $statusSensor,
                'palang_terbuka' => $statusPalang,
                'diperbarui_pada' => date('Y-m-d H:i:s')
            ]);

        $db->table('riwayat_perangkat')->insert([
            'aksi' => $aksi,
            'jenis_perangkat' => $jenis,
            'status_palang' => $statusPalang,
            'status_sensor' => $statusSensor,
            'nama_admin' => session()->get('nama') ?? 'Admin',
            'waktu' => date('Y-m-d H:i:s')
        ]);
    }
}
