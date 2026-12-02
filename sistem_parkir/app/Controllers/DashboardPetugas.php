<?php

namespace App\Controllers;

use App\Controllers\BaseController;

class DashboardPetugas extends BaseController
{
    public function index()
    {
        // Pastikan pengguna sudah login sebagai petugas
        if (
            !session()->get('user_id') ||
            session()->get('role') !== 'petugas'
        ) {
            return redirect()->to(site_url('login'));
        }

        $data = [
            'namaPetugas' => session()->get('nama') ?? 'Petugas',
            'totalParkir' => 0
        ];

        return view('Petugas/index', $data);
    }
}
