<?php

namespace App\Controllers;

class Master extends BaseController
{
    public function dashboard()
    {
        // Pastikan pengguna sudah login dan memiliki role Master
        if (!session()->get('logged_in') || session()->get('role') !== 'master') {
            return redirect()->to('/login')
                ->with('error', 'Halaman ini hanya dapat diakses oleh Master.');
        }

        // Arahkan Master ke halaman pengelolaan hak akses
        return redirect()->to('/hak-akses');
    }
}
