
<?php
$nama = $nama ?? 'Master';
$error = session()->getFlashdata('error');
$old = old('menu', []);

if (!is_array($old)) {
    $old = [];
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Tambah Hak Akses - PARKIRKU</title>

<style>
* {
    box-sizing: border-box;
    margin: 0;
    padding: 0;
    font-family: Arial, sans-serif;
}

body {
    background: #f3f6fb;
    color: #1e293b;
}

.sidebar {
    width: 260px;
    height: 100vh;
    position: fixed;
    top: 0;
    left: 0;
    background: linear-gradient(180deg, #101d3a, #172b50);
    padding: 25px 16px;
    color: white;
    overflow-y: auto;
}

.logo {
    font-size: 24px;
    font-weight: bold;
    padding: 0 10px;
}

.logo span {
    color: #f5df9b;
}

.logo-desc {
    color: #a8b6ce;
    font-size: 10px;
    margin: 8px 10px 32px;
    letter-spacing: 1.4px;
}

.menu-title {
    color: #899bb9;
    font-size: 10px;
    font-weight: bold;
    margin: 22px 10px 11px;
}

.sidebar a {
    display: block;
    padding: 12px 13px;
    margin-bottom: 6px;
    color: #d1dbea;
    text-decoration: none;
    border-radius: 9px;
    font-size: 13px;
}

.sidebar a:hover,
.sidebar a.active {
    background: linear-gradient(110deg, #315ba8, #4779cb);
    color: white;
}

.sidebar a.active {
    border-left: 4px solid #d4af37;
}

.main {
    margin-left: 260px;
    padding: 30px;
    min-height: 100vh;
}

.header {
    background: linear-gradient(120deg, #172e5c, #0b1734);
    padding: 23px 25px;
    border-radius: 16px;
    border: 1px solid #d4af37;
    border-top: 3px solid #d4af37;
    color: white;
    margin-bottom: 25px;
}

.header h1 {
    font-size: 25px;
}

.header p {
    color: #c5d0e4;
    font-size: 13px;
    margin-top: 7px;
}

.card {
    background: white;
    padding: 25px;
    border-radius: 14px;
    border: 1px solid #e8edf5;
    border-top: 4px solid #d4af37;
    box-shadow: 0 8px 25px rgba(20,38,79,.07);
    margin-bottom: 22px;
}

.card h2 {
    color: #14264f;
    font-size: 18px;
    margin-bottom: 20px;
}

.form-group {
    margin-bottom: 20px;
}

label {
    display: block;
    font-size: 13px;
    font-weight: bold;
    color: #334155;
    margin-bottom: 9px;
}

input[type="text"],
textarea {
    width: 100%;
    padding: 12px 14px;
    border: 1px solid #dbe3ef;
    border-radius: 8px;
    font-size: 13px;
    outline: none;
}

input:focus,
textarea:focus {
    border-color: #2563eb;
}

textarea {
    min-height: 90px;
    resize: vertical;
}

.menu-grid {
    display: grid;
    grid-template-columns: repeat(2, minmax(0, 1fr));
    gap: 12px;
}

.menu-option {
    display: flex;
    align-items: center;
    gap: 10px;
    padding: 13px;
    border: 1px solid #e2e8f0;
    border-radius: 9px;
    background: #f8fafc;
    cursor: pointer;
    font-size: 13px;
    color: #334155;
}

.menu-option:hover {
    border-color: #d4af37;
    background: #fffdf5;
}

.menu-option input {
    width: 17px;
    height: 17px;
    accent-color: #2563eb;
    flex-shrink: 0;
}

.menu-option span {
    font-weight: normal;
    margin: 0;
}

.alert {
    background: #fee2e2;
    color: #991b1b;
    padding: 13px;
    border-radius: 8px;
    margin-bottom: 18px;
    font-size: 13px;
}

.actions {
    display: flex;
    gap: 10px;
    flex-wrap: wrap;
}

.btn {
    display: inline-block;
    padding: 12px 19px;
    border: none;
    border-radius: 8px;
    font-size: 13px;
    font-weight: bold;
    text-decoration: none;
    cursor: pointer;
}

.btn-save {
    background: #14264f;
    color: white;
}

.btn-back {
    background: #e2e8f0;
    color: #334155;
}

.btn:hover {
    opacity: .85;
}

.footer {
    text-align: center;
    color: #94a3b8;
    font-size: 11px;
    margin-top: 25px;
}

@media(max-width: 700px) {
    .sidebar {
        position: relative;
        width: 100%;
        height: auto;
    }

    .main {
        margin-left: 0;
        padding: 18px;
    }

    .menu-grid {
        grid-template-columns: 1fr;
    }
}
</style>
</head>

<body>

<aside class="sidebar">
    <div class="logo">🅿️ PARKIR<span>KU</span></div>
    <div class="logo-desc">PARKING MANAGEMENT SYSTEM</div>

    <div class="menu-title">MENU UTAMA</div>
    <a href="<?= site_url('admin') ?>">📊 Dashboard</a>
    <a href="<?= site_url('kendaraan') ?>">🚗 Data Kendaraan</a>
    <a href="<?= site_url('perangkat') ?>">⚙️ Monitoring Perangkat</a>
    <a href="<?= site_url('kartu-langganan') ?>">💳 Kartu Langganan</a>
    <a href="<?= site_url('riwayat-perangkat') ?>">📋 Riwayat Perangkat</a>
    <a href="<?= site_url('laporan') ?>">📈 Laporan Transaksi</a>
    <a href="<?= site_url('bantuan') ?>">🆘 Permintaan Bantuan</a>

    <div class="menu-title">PENGATURAN</div>
    <a href="<?= site_url('hak-akses') ?>" class="active">🔑 Manajemen Hak Akses</a>
    <a href="<?= site_url('change-password') ?>">🔐 Ubah Password</a>
    <a href="<?= site_url('logout') ?>">🚪 Logout</a>
</aside>

<main class="main">

    <header class="header">
        <h1>Tambah Hak Akses</h1>
        <p>Buat pengaturan hak akses menu untuk akun PARKIRKU.</p>
    </header>

    <?php if ($error): ?>
        <div class="alert"><?= esc($error) ?></div>
    <?php endif; ?>

    <form action="<?= site_url('hak-akses/simpan') ?>" method="post">

        <?= csrf_field() ?>

        <section class="card">
            <h2>Informasi Hak Akses</h2>

            <div class="form-group">
                <label for="nama_hak_akses">Nama Hak Akses</label>
                <input
                    type="text"
                    id="nama_hak_akses"
                    name="nama_hak_akses"
                    value="<?= esc(old('nama_hak_akses') ?? '') ?>"
                    placeholder="Contoh: Operator RFID"
                    maxlength="100"
                    required
                >
            </div>

            <div class="form-group">
                <label for="deskripsi">Deskripsi Hak Akses</label>
                <textarea
                    id="deskripsi"
                    name="deskripsi"
                    placeholder="Masukkan deskripsi hak akses..."
                ><?= esc(old('deskripsi') ?? '') ?></textarea>
            </div>
        </section>

        <section class="card">
            <h2>Pilih Menu yang Dapat Diakses</h2>

            <div class="menu-grid">

                <?php
                $daftarMenu = [
                    'admin' => '📊 Dashboard Admin',
                    'kendaraan' => '🚗 Data Kendaraan',
                    'perangkat' => '⚙️ Monitoring Perangkat',
                    'kartu-langganan' => '💳 Kartu Langganan',
                    'riwayat-perangkat' => '📋 Riwayat Perangkat',
                    'laporan' => '📈 Laporan Transaksi',
                    'bantuan' => '🆘 Permintaan Bantuan',

                    'petugas' => '📊 Dashboard Petugas',
                    'petugas/masuk' => '🚗 Parkir Masuk',
                    'petugas/keluar' => '🚘 Parkir Keluar',
                    'petugas/riwayat' => '📋 Riwayat Parkir',
                    'petugas/bantuan' => '🆘 Bantuan Petugas',
                    'petugas/tiket' => '🎫 Tiket Parkir',

                    'rfid' => '📡 Manajemen RFID',
                    // MENU OWNER
'owner/dashboard' => '📊 Dashboard Owner',
'owner/akun' => '👥 Manajemen Akun',
'owner/tambah' => '➕ Tambah Akun',
'owner/kartu-nfc' => '💳 Manajemen Kartu NFC',
'owner/profil' => '👤 Profil Owner',
                ];
                ?>

                <?php foreach ($daftarMenu as $kode => $label): ?>
                    <label class="menu-option">
                        <input
                            type="checkbox"
                            name="menu[]"
                            value="<?= esc($kode) ?>"
                            <?= in_array($kode, $old, true) ? 'checked' : '' ?>
                        >
                        <span><?= esc($label) ?></span>
                    </label>
                <?php endforeach; ?>

            </div>
        </section>

        <div class="actions">
            <button type="submit" class="btn btn-save">
                💾 Simpan Hak Akses
            </button>

            <a href="<?= site_url('hak-akses') ?>" class="btn btn-back">
                Kembali
            </a>
        </div>

    </form>

    <footer class="footer">
        © <?= date('Y') ?> PARKIRKU — Parking Management System
    </footer>

</main>

</body>
</html>
