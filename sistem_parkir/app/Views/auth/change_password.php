<?php
$nama = session()->get('nama') ?? 'Pengguna';
$role = session()->get('role') ?? '';
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Ubah Password - PARKIRKU</title>

<style>
* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
    font-family: Arial, sans-serif;
}

:root {
    --navy: #101d3a;
    --navy-dark: #0b1730;
    --blue: #2856a5;
    --gold: #d6ad60;
    --gold-light: #f5df9b;
    --background: #f3f6fb;
    --text: #1e293b;
    --muted: #718096;
}

body {
    background: var(--background);
    color: var(--text);
    min-height: 100vh;
}

/* SIDEBAR */
.sidebar {
    width: 260px;
    height: 100vh;
    position: fixed;
    top: 0;
    left: 0;
    background: linear-gradient(180deg, var(--navy-dark), #172b50);
    color: white;
    padding: 25px 16px;
    overflow-y: auto;
    z-index: 10;
    border-right: 1px solid rgba(214,173,96,.25);
}

.logo {
    font-size: 24px;
    font-weight: bold;
    padding: 0 10px;
    letter-spacing: .5px;
}

.logo span {
    color: var(--gold-light);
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
    letter-spacing: 1.3px;
}

.sidebar a {
    display: flex;
    align-items: center;
    gap: 10px;
    padding: 12px 13px;
    margin-bottom: 6px;
    color: #d1dbea;
    text-decoration: none;
    border-radius: 9px;
    font-size: 13px;
    transition: .2s;
}

.sidebar a:hover {
    background: rgba(255,255,255,.09);
    color: white;
}

.sidebar a.active {
    background: linear-gradient(110deg, #315ba8, #4779cb);
    color: white;
    border-left: 4px solid var(--gold);
    box-shadow: 0 5px 15px rgba(0,0,0,.15);
}

/* MAIN */
.main {
    margin-left: 260px;
    min-height: 100vh;
}

/* HEADER */
.topbar {
    display: flex;
    justify-content: space-between;
    align-items: center;
    flex-wrap: wrap;
    gap: 15px;
    padding: 22px 30px;
    background: linear-gradient(120deg, #172e5c, #0b1734);
    border-bottom: 2px solid var(--gold);
    box-shadow: 0 5px 18px rgba(20,38,79,.12);
}

.topbar h2 {
    font-size: 21px;
    color: white;
}

.topbar p {
    color: #c5d0e4;
    font-size: 12px;
    margin-top: 6px;
}

.profile {
    display: flex;
    align-items: center;
    gap: 11px;
    padding: 9px 15px;
    border-radius: 11px;
    background: rgba(255,255,255,.10);
    border: 1px solid rgba(255,255,255,.22);
    color: white;
    font-size: 13px;
}

.profile-icon {
    width: 37px;
    height: 37px;
    display: flex;
    align-items: center;
    justify-content: center;
    background: #fff8e5;
    color: #9b771b;
    border: 1px solid #eadba9;
    border-radius: 50%;
    font-size: 18px;
}

.profile small {
    display: block;
    color: #c5d0e4;
    font-size: 11px;
    margin-top: 4px;
}

/* CONTENT */
.content {
    padding: 30px;
}

/* BANNER */
.banner {
    position: relative;
    overflow: hidden;
    background: linear-gradient(115deg, #101d3a, #23477f);
    padding: 30px;
    border-radius: 16px;
    color: white;
    margin-bottom: 27px;
    border: 1px solid rgba(214,173,96,.55);
    border-left: 5px solid var(--gold);
    box-shadow: 0 10px 28px rgba(20,38,79,.14);
}

.banner::after {
    content: "P";
    position: absolute;
    right: 30px;
    top: -35px;
    font-size: 160px;
    font-weight: bold;
    color: rgba(255,255,255,.05);
}

.banner small {
    color: var(--gold-light);
    font-size: 11px;
    font-weight: bold;
    letter-spacing: 1.5px;
}

.banner h1 {
    font-size: 25px;
    margin: 12px 0 9px;
    position: relative;
    z-index: 1;
}

.banner p {
    color: #d4deef;
    font-size: 13px;
    line-height: 1.7;
    position: relative;
    z-index: 1;
}

/* CARD */
.card {
    max-width: 700px;
    background: white;
    padding: 30px;
    border-radius: 15px;
    border: 1px solid #e8edf5;
    border-top: 4px solid var(--gold);
    box-shadow: 0 8px 25px rgba(20,38,79,.07);
}

.card h2 {
    font-size: 20px;
    color: var(--navy);
    margin-bottom: 9px;
}

.description {
    color: var(--muted);
    font-size: 13px;
    line-height: 1.7;
    margin-bottom: 22px;
}

/* USER INFO */
.user-info {
    display: flex;
    align-items: center;
    gap: 12px;
    background: #f7f9fd;
    border: 1px solid #e2e8f0;
    border-left: 4px solid var(--gold);
    padding: 15px;
    border-radius: 10px;
    margin-bottom: 22px;
    font-size: 13px;
    color: #52627a;
}

.user-info-icon {
    width: 40px;
    height: 40px;
    display: flex;
    align-items: center;
    justify-content: center;
    border-radius: 10px;
    background: #fff8e5;
    border: 1px solid #eadba9;
    font-size: 19px;
}

.user-info strong {
    display: block;
    color: var(--navy);
    margin-top: 4px;
}

/* ALERT */
.alert {
    padding: 14px 16px;
    border-radius: 9px;
    margin-bottom: 19px;
    font-size: 13px;
    line-height: 1.5;
}

.alert.success {
    background: #e2f6eb;
    color: #166534;
    border: 1px solid #bce8ce;
    border-left: 4px solid #16a34a;
}

.alert.error {
    background: #fff0f0;
    color: #991b1b;
    border: 1px solid #fecaca;
    border-left: 4px solid #dc2626;
}

/* FORM */
label {
    display: block;
    font-size: 12px;
    font-weight: bold;
    color: #45556b;
    margin: 19px 0 8px;
}

.password-wrapper {
    display: flex;
    gap: 9px;
}

.password-wrapper input {
    flex: 1;
    min-width: 0;
    padding: 13px 14px;
    border: 1px solid #dce3ed;
    border-radius: 9px;
    outline: none;
    font-size: 13px;
    color: #243247;
    background: white;
    transition: .2s;
}

.password-wrapper input:focus {
    border-color: var(--blue);
    box-shadow: 0 0 0 3px rgba(37,99,235,.10);
}

.toggle-btn {
    width: 47px;
    flex-shrink: 0;
    border: 1px solid #d9c47d;
    border-radius: 9px;
    background: #fff8e5;
    color: #806014;
    cursor: pointer;
    font-size: 17px;
    transition: .2s;
}

.toggle-btn:hover {
    background: var(--gold-light);
}

/* PASSWORD NOTE */
.password-note {
    margin-top: 17px;
    padding: 12px 14px;
    background: #f7f9fd;
    border: 1px solid #e5eaf2;
    border-radius: 9px;
    color: #64748b;
    font-size: 11px;
    line-height: 1.7;
}

/* BUTTON */
.submit-btn {
    width: 100%;
    padding: 14px;
    margin-top: 24px;
    background: linear-gradient(135deg, #d6ad60, #b88b35);
    color: #172b50;
    border: 1px solid #bd9227;
    border-radius: 9px;
    font-size: 13px;
    font-weight: bold;
    cursor: pointer;
    transition: .2s;
}

.submit-btn:hover {
    background: linear-gradient(135deg, #c49a48, #a77b25);
    color: white;
    transform: translateY(-1px);
    box-shadow: 0 6px 15px rgba(184,139,53,.22);
}

/* BACK */
.back {
    display: inline-flex;
    align-items: center;
    gap: 7px;
    margin-top: 22px;
    color: #2856a5;
    text-decoration: none;
    font-size: 13px;
    font-weight: bold;
}

.back:hover {
    color: #b88b35;
}

/* FOOTER */
.footer {
    text-align: center;
    color: #94a3b8;
    font-size: 11px;
    padding: 22px 15px;
    margin-top: 10px;
}

/* RESPONSIVE */
@media(max-width: 800px) {
    .sidebar {
        position: relative;
        width: 100%;
        height: auto;
        max-height: none;
    }

    .main {
        margin-left: 0;
    }

    .content {
        padding: 20px;
    }

    .topbar {
        padding: 18px 20px;
    }
}

@media(max-width: 520px) {
    .topbar {
        align-items: flex-start;
        flex-direction: column;
    }

    .profile {
        width: 100%;
    }

    .banner {
        padding: 23px;
    }

    .banner h1 {
        font-size: 21px;
    }

    .card {
        padding: 21px;
    }
}
</style>
</head>

<body>

<aside class="sidebar">

    <div class="logo">🅿️ PARKIR<span>KU</span></div>
    <div class="logo-desc">PARKING MANAGEMENT SYSTEM</div>

    <div class="menu-title">MENU UTAMA</div>

    <?php if ($role === 'admin'): ?>
        <a href="<?= base_url('admin/dashboard') ?>">📊 Dashboard</a>
        <a href="<?= base_url('admin/kendaraan') ?>">🚗 Data Kendaraan</a>
        <a href="<?= base_url('admin/perangkat') ?>">⚙️ Monitoring Perangkat</a>
        <a href="<?= base_url('admin/riwayat-perangkat') ?>">📋 Riwayat Perangkat</a>
        <a href="<?= base_url('admin/laporan') ?>">📈 Laporan Transaksi</a>

    <?php elseif ($role === 'petugas'): ?>
        <a href="<?= base_url('petugas/dashboard') ?>">📊 Dashboard</a>
        <a href="<?= base_url('petugas/masuk') ?>">🚗 Kendaraan Masuk</a>
        <a href="<?= base_url('petugas/keluar') ?>">🚘 Kendaraan Keluar</a>
        <a href="<?= base_url('petugas/riwayat') ?>">📋 Riwayat Parkir</a>

    <?php elseif ($role === 'owner'): ?>
        <a href="<?= base_url('owner/dashboard') ?>">👤 Dashboard Owner</a>
        <a href="<?= base_url('owner/akun') ?>">👥 Manajemen Akun</a>
    <?php endif; ?>

    <div class="menu-title">PENGATURAN</div>

    <a href="<?= base_url('change-password') ?>" class="active">🔐 Ubah Password</a>
    <a href="<?= base_url('logout') ?>">🚪 Logout</a>

</aside>

<main class="main">

    <header class="topbar">
        <div>
            <h2>Pengaturan Akun</h2>
            <p>Kelola keamanan akun PARKIRKU.</p>
        </div>

        <div class="profile">
            <div class="profile-icon">👤</div>
            <div>
                <strong><?= esc($nama) ?></strong>
                <small><?= esc(ucfirst($role)) ?></small>
            </div>
        </div>
    </header>

    <section class="content">

        <div class="banner">
            <small>PENGATURAN KEAMANAN</small>
            <h1>🔐 Ubah Password</h1>
            <p>
                Perbarui password akun PARKIRKU untuk menjaga keamanan
                dan melindungi akses ke dalam sistem.
            </p>
        </div>

        <div class="card">

            <h2>Perbarui Password</h2>

            <p class="description">
                Masukkan password lama, kemudian buat password baru
                untuk akun yang sedang digunakan.
            </p>

            <div class="user-info">
                <div class="user-info-icon">👤</div>
                <div>
                    Login sebagai:
                    <strong><?= esc($nama) ?> — <?= esc(ucfirst($role)) ?></strong>
                </div>
            </div>

            <?php if (session()->getFlashdata('success')): ?>
                <div class="alert success">
                    ✓ <?= esc(session()->getFlashdata('success')) ?>
                </div>
            <?php endif; ?>

            <?php if (session()->getFlashdata('error')): ?>
                <div class="alert error">
                    ⚠ <?= esc(session()->getFlashdata('error')) ?>
                </div>
            <?php endif; ?>

            <form method="POST" action="<?= base_url('change-password') ?>">
                <?= csrf_field() ?>

                <label for="password_lama">Password Lama</label>
                <div class="password-wrapper">
                    <input
                        type="password"
                        name="password_lama"
                        id="password_lama"
                        placeholder="Masukkan password lama"
                        required
                    >

                    <button
                        type="button"
                        class="toggle-btn"
                        onclick="togglePassword('password_lama', this)"
                        aria-label="Tampilkan password lama"
                    >👁️</button>
                </div>

                <label for="password_baru">Password Baru</label>
                <div class="password-wrapper">
                    <input
                        type="password"
                        name="password_baru"
                        id="password_baru"
                        placeholder="Minimal 8 karakter"
                        minlength="8"
                        required
                    >

                    <button
                        type="button"
                        class="toggle-btn"
                        onclick="togglePassword('password_baru', this)"
                        aria-label="Tampilkan password baru"
                    >👁️</button>
                </div>

                <label for="konfirmasi">Konfirmasi Password Baru</label>
                <div class="password-wrapper">
                    <input
                        type="password"
                        name="konfirmasi"
                        id="konfirmasi"
                        placeholder="Ulangi password baru"
                        minlength="8"
                        required
                    >

                    <button
                        type="button"
                        class="toggle-btn"
                        onclick="togglePassword('konfirmasi', this)"
                        aria-label="Tampilkan konfirmasi password"
                    >👁️</button>
                </div>

                <div class="password-note">
                    <strong>Catatan keamanan:</strong><br>
                    • Password baru harus minimal 8 karakter.<br>
                    • Gunakan password yang tidak mudah ditebak.<br>
                    • Konfirmasi password harus sama dengan password baru.
                </div>

                <button type="submit" class="submit-btn">
                    🔒 Simpan Password Baru
                </button>

            </form>

            <a href="<?= base_url($role . '/dashboard') ?>" class="back">
                ← Kembali ke Halaman Utama
            </a>

        </div>

    </section>

    <footer class="footer">
        © <?= date('Y') ?> PARKIRKU — Parking Management System
    </footer>

</main>

<script>
function togglePassword(id, tombol) {
    const input = document.getElementById(id);

    if (input.type === 'password') {
        input.type = 'text';
        tombol.textContent = '🙈';
    } else {
        input.type = 'password';
        tombol.textContent = '👁️';
    }
}
</script>

</body>
</html>
