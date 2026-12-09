<?php

if (! function_exists('punyaHakAkses')) {
    function punyaHakAkses(string $kodeMenu): bool
    {
        if (
            !session()->get('user_id') ||
            !session()->get('logged_in')
        ) {
            return false;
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

        return $akses > 0;
    }
}
