<?php

namespace App\Controllers;

use CodeIgniter\Controller;
use CodeIgniter\HTTP\CLIRequest;
use CodeIgniter\HTTP\IncomingRequest;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;
use Psr\Log\LoggerInterface;

abstract class BaseController extends Controller
{
    public function initController(
        RequestInterface $request,
        ResponseInterface $response,
        LoggerInterface $logger
    ) {
        parent::initController($request, $response, $logger);
    }

    // MEMERIKSA HAK AKSES MENU PENGGUNA
    protected function cekHakAksesMenu(
        string $kodeMenu,
        string $tujuanGagal = 'login'
    ) {
        if (
            !session()->get('user_id') ||
            !session()->get('logged_in')
        ) {
            return redirect()->to(base_url('login'));
        }

        $db = \Config\Database::connect();

        $akses = $db->table('user_hak_akses')
            ->join(
                'hak_akses_menu',
                'hak_akses_menu.hak_akses_id = user_hak_akses.hak_akses_id'
            )
            ->where('user_hak_akses.user_id', session()->get('user_id'))
            ->where('hak_akses_menu.kode_menu', $kodeMenu)
            ->countAllResults();

        if ($akses < 1) {
            return redirect()->to(base_url($tujuanGagal))
                ->with('error', 'Kamu tidak memiliki izin untuk membuka halaman tersebut.');
        }

        return null;
    }
    protected function petugasPunyaAkses(string $kodeMenu): bool
{
    return $this->cekHakAksesMenu($kodeMenu, 'petugas') === null;
}
}
