
<?php
$error = session()->getFlashdata('error');
$success = session()->getFlashdata('success');

$nama = $nama ?? 'Admin';
$totalAkun = $totalAkun ?? 0;
$totalOwner = $totalOwner ?? 0;
$totalAdmin = $totalAdmin ?? 0;
$totalPetugas = $totalPetugas ?? 0;
$totalBantuanMenunggu = $totalBantuanMenunggu ?? 0;
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Dashboard Admin - PARKIRKU</title>

<style>
* {
    box-sizing: border-box;
    margin: 0;
    padding: 0;
    font-family: Arial, sans-serif;
}

:root {
    --navy: #101d3a;
    --navy-light: #1b3158;
    --blue: #2563eb;
    --gold: #d4af37;
    --gold-light: #f5df9b;
    --background: #f3f6fb;
    --text: #1e293b;
    --muted: #718096;
}

body {
    background: var(--background);
    color: var(--text);
}

/* SIDEBAR */
.sidebar {
    width: 260px;
    height: 100vh;
    position: fixed;
    top: 0;
    left: 0;
    background: linear-gradient(180deg, var(--navy), #172b50);
    color: white;
    padding: 25px 16px;
    overflow-y: auto;
    z-index: 10;
    border-right: 1px solid rgba(212,175,55,.25);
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
    justify-content: space-between;
    align-items: center;
    padding: 12px 13px;
    margin-bottom: 6px;
    color: #d1dbea;
    text-decoration: none;
    border-radius: 9px;
    font-size: 13px;
    transition: .2s;
}

.sidebar a:hover,
.sidebar a.active {
    background: linear-gradient(110deg, #315ba8, #4779cb);
    color: white;
}

.sidebar a.active {
    border-left: 4px solid var(--gold);
    box-shadow: 0 5px 15px rgba(0,0,0,.15);
}

.menu-link {
    display: flex;
    align-items: center;
    gap: 10px;
}

.badge-notif {
    background: #e5484d;
    color: white;
    min-width: 22px;
    height: 22px;
    padding: 0 6px;
    border-radius: 20px;
    display: inline-flex;
    justify-content: center;
    align-items: center;
    font-size: 11px;
    font-weight: bold;
}

/* MAIN */
.main {
    margin-left: 260px;
    padding: 30px;
    min-height: 100vh;
}

/* HEADER */
.header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    flex-wrap: wrap;
    gap: 16px;
    margin-bottom: 27px;
    background: linear-gradient(120deg, #172e5c, #0b1734);
    padding: 22px 25px;
    border-radius: 16px;
    border: 1px solid var(--gold);
    border-top: 3px solid var(--gold);
    box-shadow: 0 8px 25px rgba(20,38,79,.10);
}

.header h1 {
    color: #ffffff;
    font-size: 26px;
}

.header p {
    color: #c5d0e4;
    font-size: 13px;
    margin-top: 7px;
}

/* PROFILE */
.profile {
    display: flex;
    align-items: center;
    gap: 11px;
    background: rgba(255,255,255,.10);
    padding: 10px 16px;
    border-radius: 12px;
    border: 1px solid rgba(255,255,255,.25);
    color: white;
    font-weight: bold;
    font-size: 13px;
}

.profile > div:last-child {
    color: white;
}

.profile > div:last-child div {
    color: #c5d0e4 !important;
}

.avatar {
    width: 40px;
    height: 40px;
    display: flex;
    align-items: center;
    justify-content: center;
    background: #fff8e5;
    color: #9b771b;
    border: 1px solid #eadba9;
    border-radius: 50%;
    font-size: 19px;
}

/* WELCOME */
.welcome {
    position: relative;
    overflow: hidden;
    background: linear-gradient(115deg, #101d3a, #23477f);
    color: white;
    padding: 31px;
    border-radius: 17px;
    margin-bottom: 30px;
    border: 1px solid rgba(212,175,55,.65);
    border-left: 5px solid var(--gold);
    box-shadow: 0 10px 28px rgba(20,38,79,.14);
}

.welcome::after {
    content: "P";
    position: absolute;
    right: 35px;
    top: -38px;
    font-size: 190px;
    line-height: 1;
    font-weight: bold;
    color: #ffffff0c;
}

.welcome small {
    color: var(--gold-light);
    font-size: 11px;
    letter-spacing: 1.5px;
    font-weight: bold;
}

.welcome h2 {
    color: #ffffff;
    font-size: 24px;
    margin: 13px 0 10px;
    position: relative;
    z-index: 1;
}

.welcome p {
    color: #d4deef;
    font-size: 13px;
    line-height: 1.7;
    position: relative;
    z-index: 1;
}

/* SECTION */
.section-heading {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 12px;
    margin-bottom: 16px;
    color: #14264f;
    font-size: 17px;
}

.section-heading span {
    color: var(--muted);
    font-size: 11px;
    font-weight: normal;
}

/* STATISTICS */
.stats {
    display: grid;
    grid-template-columns: repeat(4, minmax(0, 1fr));
    gap: 17px;
}

.stat-card {
    background: white;
    padding: 21px;
    border-radius: 14px;
    border: 1px solid #e8edf5;
    border-top: 4px solid var(--gold);
    box-shadow: 0 4px 15px #142b5008;
    transition: .2s;
}

.stat-card:hover {
    transform: translateY(-3px);
    box-shadow: 0 12px 25px rgba(20,38,79,.12);
}

.stat-top {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 8px;
    margin-bottom: 17px;
}

.stat-card p {
    color: var(--muted);
    font-size: 12px;
    line-height: 1.5;
}

.stat-card h2 {
    font-size: 30px;
    color: #14264f;
}

.stat-icon {
    width: 43px;
    height: 43px;
    display: flex;
    align-items: center;
    justify-content: center;
    border-radius: 12px;
    font-size: 20px;
}

.stat-icon.blue {
    background: #e5efff;
    color: #2563eb;
    border: 1px solid #c8dcff;
}

.stat-icon.green {
    background: #e2f6eb;
    color: #16834a;
    border: 1px solid #bce8ce;
}

.stat-icon.purple {
    background: #eee9ff;
    color: #7045c5;
    border: 1px solid #d8ccff;
}

.stat-icon.orange {
    background: #fff0df;
    color: #d97706;
    border: 1px solid #f5d3a9;
}

/* INFORMASI */
.info {
    background: white;
    padding: 25px;
    margin-top: 25px;
    border-radius: 14px;
    border: 1px solid #e8edf5;
    border-top: 4px solid var(--gold);
    box-shadow: 0 8px 25px rgba(20,38,79,.07);
}

.info-label {
    display: inline-block;
    background: #fff8e5;
    color: #806014;
    padding: 7px 12px;
    border-radius: 20px;
    font-size: 10px;
    font-weight: bold;
    letter-spacing: .7px;
    margin-bottom: 14px;
    border: 1px solid #eadba9;
}

.info h3 {
    color: #14264f;
    font-size: 17px;
    margin-bottom: 11px;
}

.info p {
    color: var(--muted);
    line-height: 1.8;
    font-size: 13px;
}

/* FOOTER */
.footer {
    text-align: center;
    color: #94a3b8;
    font-size: 11px;
    margin-top: 27px;
    padding: 15px 0;
}

/* RESPONSIVE */
@media(max-width: 1100px) {
    .stats {
        grid-template-columns: repeat(2, minmax(0, 1fr));
    }
}

@media(max-width: 700px) {
    .sidebar {
        position: relative;
        width: 100%;
        height: auto;
        max-height: none;
    }

    .main {
        margin-left: 0;
        padding: 20px;
    }

    .header {
        padding: 18px;
    }

    .header h1 {
        font-size: 22px;
    }

    .welcome {
        padding: 24px;
    }
}

@media(max-width: 480px) {
    .stats {
        grid-template-columns: 1fr;
    }

    .welcome h2 {
        font-size: 20px;
    }

    .profile {
        width: 100%;
    }

    .section-heading {
        flex-wrap: wrap;
    }
}
</style>
</head>

<body>

<aside class="sidebar">

    <div class="logo">🅿️ PARKIR<span>KU</span></div>
    <div class="logo-desc">PARKING MANAGEMENT SYSTEM</div>

    <div class="menu-title">MENU UTAMA</div>

    <a href="<?= site_url('admin') ?>" class="active">
        <span class="menu-link">📊 Dashboard</span>
    </a>

    <a href="<?= site_url('kendaraan') ?>">
        <span class="menu-link">🚗 Data Kendaraan</span>
    </a>

    <a href="<?= site_url('perangkat') ?>">
        <span class="menu-link">⚙️ Monitoring Perangkat</span>
    </a>

    <a href="<?= site_url('kartu-langganan') ?>">
        <span class="menu-link">💳 Kartu Langganan</span>
    </a>

    <a href="<?= site_url('riwayat-perangkat') ?>">
        <span class="menu-link">📋 Riwayat Perangkat</span>
    </a>

    <a href="<?= site_url('laporan') ?>">
        <span class="menu-link">📈 Laporan Transaksi</span>
    </a>
<?php if (!empty($aksesRfid)): ?>
    <a href="<?= site_url('rfid') ?>">
        <span class="menu-link">📡 Manajemen RFID</span>
    </a>
<?php endif; ?>
    <a href="<?= site_url('bantuan') ?>">
        <span class="menu-link">🆘 Permintaan Bantuan</span>

        <?php if ($totalBantuanMenunggu > 0): ?>
            <span class="badge-notif">
                <?= $totalBantuanMenunggu > 99 ? '99+' : $totalBantuanMenunggu ?>
            </span>
        <?php endif; ?>
    </a>

    <div class="menu-title">PENGATURAN</div>

    <a href="<?= site_url('change-password') ?>">
        <span class="menu-link">🔐 Ubah Password</span>
    </a>

    <a href="<?= site_url('logout') ?>">
        <span class="menu-link">🚪 Logout</span>
    </a>

</aside>

<main class="main">

    <header class="header">
        <div>
            <h1>Dashboard Admin</h1>
            <p>Selamat datang di halaman pengelolaan PARKIRKU.</p>
        </div>

        <div class="profile">
            <div class="avatar">👤</div>
            <div>
                <?= esc($nama) ?>
                <div style="font-size:11px;color:#718096;font-weight:normal;margin-top:4px;">
                    Administrator
                </div>
            </div>
        </div>
    </header>

    <section class="welcome">
        <small>HALO, ADMIN!</small>
        <h2>Selamat Datang, <?= esc($nama) ?>! 👋</h2>
        <p>Anda berhasil masuk sebagai Admin Sistem Parkir PARKIRKU.</p>
    </section>

    <h3 class="section-heading">
        Ringkasan Data Akun
        <span>Informasi akun terdaftar</span>
    </h3>

    <section class="stats">

        <div class="stat-card">
            <div class="stat-top">
                <p>Total Semua Akun</p>
                <div class="stat-icon blue">👥</div>
            </div>
            <h2><?= $totalAkun ?></h2>
        </div>

        <div class="stat-card">
            <div class="stat-top">
                <p>Total Owner</p>
                <div class="stat-icon green">👑</div>
            </div>
            <h2><?= $totalOwner ?></h2>
        </div>

        <div class="stat-card">
            <div class="stat-top">
                <p>Total Admin</p>
                <div class="stat-icon purple">🛡️</div>
            </div>
            <h2><?= $totalAdmin ?></h2>
        </div>

        <div class="stat-card">
            <div class="stat-top">
                <p>Total Petugas</p>
                <div class="stat-icon orange">🧑‍💼</div>
            </div>
            <h2><?= $totalPetugas ?></h2>
        </div>

    </section>

    <section class="info">
        <div class="info-label">INFORMASI ADMIN</div>

        <h3>Pengelolaan Sistem Parkir</h3>

        <p>
            Admin bertugas membantu mengelola operasional parkir,
            memantau aktivitas sistem, dan memastikan kegiatan parkir
            berjalan dengan baik. Gunakan menu yang tersedia untuk
            mengakses halaman pengelolaan sistem.
        </p>
    </section>

    <footer class="footer">
        © <?= date('Y') ?> PARKIRKU — Parking Management System
    </footer>

</main>

</body>
</html>
