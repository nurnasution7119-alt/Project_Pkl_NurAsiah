<?php
$namaPetugas = $namaPetugas ?? 'Petugas';
$totalParkir = $totalParkir ?? 0;
$inisial = strtoupper(substr($namaPetugas, 0, 1));
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Dashboard Petugas - PARKIRKU</title>

<style>
:root {
    --navy: #101d3a;
    --navy-light: #192b50;
    --blue: #2563eb;
    --blue-soft: #eaf1ff;
    --gold: #d6ad55;
    --gold-light: #f8edcf;
    --background: #f4f6fa;
    --text: #243047;
    --muted: #718096;
    --white: #ffffff;
    --border: #e5eaf1;
}

* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
    font-family: Arial, sans-serif;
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
    padding: 27px 18px;
    background: linear-gradient(180deg, var(--navy), #0b1530);
    color: var(--white);
    display: flex;
    flex-direction: column;
    z-index: 100;
    overflow-y: auto;
}

.logo {
    font-size: 23px;
    font-weight: bold;
    letter-spacing: .5px;
    margin-bottom: 8px;
}

.logo span {
    color: var(--gold);
}

.subtitle {
    font-size: 10px;
    color: #b8c4d8;
    letter-spacing: 1.3px;
    padding-bottom: 27px;
    border-bottom: 1px solid rgba(255,255,255,.12);
}

.menu-title {
    font-size: 10px;
    font-weight: bold;
    letter-spacing: 1.5px;
    color: #8e9db8;
    margin: 27px 10px 13px;
}

.menu {
    display: flex;
    flex-direction: column;
    gap: 7px;
}

.menu a {
    display: flex;
    align-items: center;
    gap: 11px;
    padding: 13px 14px;
    border-radius: 8px;
    border-left: 4px solid transparent;
    color: #d8e0ee;
    text-decoration: none;
    font-size: 13px;
    transition: .2s;
}

.menu a:hover {
    background: rgba(255,255,255,.08);
    color: white;
}

.menu a.active {
    background: var(--blue);
    border-left-color: var(--gold);
    color: white;
    font-weight: bold;
}

.logout {
    margin-top: auto;
    padding-top: 20px;
    border-top: 1px solid rgba(255,255,255,.12);
}

.logout a {
    display: block;
    padding: 12px;
    text-align: center;
    border-radius: 8px;
    background: #a8323e;
    color: white;
    text-decoration: none;
    font-size: 13px;
    font-weight: bold;
    transition: .2s;
}

.logout a:hover {
    background: #c43d4b;
}

/* KONTEN UTAMA */
.main {
    margin-left: 260px;
    padding: 30px;
    min-height: 100vh;
}

/* HEADER */
.topbar {
    background: linear-gradient(110deg, var(--navy), var(--navy-light));
    color: white;
    padding: 19px 25px;
    border-radius: 12px;
    border-bottom: 3px solid var(--gold);
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 15px;
    margin-bottom: 27px;
    box-shadow: 0 5px 16px rgba(16,29,58,.12);
}

.topbar h2 {
    font-size: 20px;
    color: white;
}

.profile {
    display: flex;
    align-items: center;
    gap: 11px;
}

.avatar {
    width: 43px;
    height: 43px;
    background: var(--gold-light);
    color: var(--navy);
    border: 2px solid var(--gold);
    border-radius: 50%;
    display: flex;
    justify-content: center;
    align-items: center;
    font-size: 17px;
    font-weight: bold;
}

.profile-info strong {
    display: block;
    font-size: 13px;
    color: white;
}

.profile-info small {
    display: block;
    color: #c4cee0;
    font-size: 11px;
    margin-top: 4px;
}

/* WELCOME */
.welcome {
    position: relative;
    overflow: hidden;
    background: linear-gradient(115deg, #14264a, #24477d);
    color: white;
    padding: 31px;
    border-radius: 13px;
    border-left: 5px solid var(--gold);
    margin-bottom: 25px;
    box-shadow: 0 5px 16px rgba(16,29,58,.12);
}

.welcome::after {
    content: "P";
    position: absolute;
    right: 35px;
    top: -35px;
    font-size: 170px;
    font-weight: bold;
    color: rgba(255,255,255,.045);
}

.welcome h2 {
    font-size: 24px;
    margin-bottom: 10px;
    position: relative;
    z-index: 1;
}

.welcome p {
    color: #d9e3f4;
    font-size: 13px;
    line-height: 1.7;
    position: relative;
    z-index: 1;
}

/* KARTU INFORMASI */
.cards {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
    gap: 19px;
    margin-bottom: 25px;
}

.card {
    background: white;
    padding: 23px;
    border-radius: 12px;
    border: 1px solid var(--border);
    border-top: 3px solid var(--gold);
    box-shadow: 0 4px 13px rgba(16,29,58,.045);
    transition: .2s;
}

.card:hover {
    transform: translateY(-3px);
    box-shadow: 0 7px 18px rgba(16,29,58,.09);
}

.card .icon {
    width: 47px;
    height: 47px;
    background: var(--blue-soft);
    border-radius: 11px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 23px;
    margin-bottom: 16px;
}

.card p {
    color: var(--muted);
    font-size: 12px;
    font-weight: 600;
}

.card h2 {
    font-size: 30px;
    color: var(--navy);
    margin-top: 9px;
}

.card .petugas-name {
    font-size: 19px;
    overflow-wrap: anywhere;
}

/* PANEL */
.panel {
    background: white;
    padding: 25px;
    border-radius: 12px;
    border: 1px solid var(--border);
    border-top: 3px solid var(--gold);
    box-shadow: 0 4px 13px rgba(16,29,58,.045);
    margin-bottom: 21px;
}

.panel h3 {
    color: var(--navy);
    font-size: 17px;
    margin-bottom: 11px;
}

.panel p {
    color: var(--muted);
    font-size: 13px;
    line-height: 1.8;
    margin-bottom: 19px;
}

.btn,
.help-btn {
    display: inline-block;
    background: var(--navy);
    color: white;
    text-decoration: none;
    padding: 12px 19px;
    border-radius: 7px;
    border-bottom: 2px solid var(--gold);
    font-size: 12px;
    font-weight: bold;
    transition: .2s;
}

.btn:hover,
.help-btn:hover {
    background: var(--blue);
}

/* BANTUAN */
.help-panel {
    border-top-color: #d6ad55;
    background: linear-gradient(120deg, #fff, #fffdf8);
}

.help-icon {
    width: 48px;
    height: 48px;
    background: var(--gold-light);
    border-radius: 11px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 24px;
    margin-bottom: 14px;
}

/* FOOTER */
.footer {
    text-align: center;
    color: #8994a6;
    font-size: 11px;
    padding: 12px 0 3px;
}

/* RESPONSIVE */
@media (max-width: 850px) {
    .sidebar {
        width: 220px;
    }

    .main {
        margin-left: 220px;
        padding: 22px;
    }
}

@media (max-width: 650px) {
    .sidebar {
        width: 100%;
        height: auto;
        min-height: auto;
        position: relative;
        padding: 20px;
    }

    .subtitle {
        padding-bottom: 17px;
    }

    .menu-title {
        margin-top: 18px;
    }

    .menu {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
    }

    .menu a {
        padding: 11px 9px;
        font-size: 11px;
    }

    .logout {
        margin-top: 18px;
    }

    .main {
        margin-left: 0;
        padding: 16px;
    }

    .topbar {
        padding: 16px;
        align-items: flex-start;
        flex-direction: column;
    }

    .welcome {
        padding: 23px;
    }

    .welcome h2 {
        font-size: 20px;
    }

    .cards {
        grid-template-columns: 1fr;
    }

    .panel {
        padding: 20px;
    }
}
</style>
</head>

<body>

<aside class="sidebar">

    <div class="logo">🅿️ <span>PARKIRKU</span></div>
    <div class="subtitle">SISTEM INFORMASI PARKIR</div>

    <div class="menu-title">MENU UTAMA</div>

    <nav class="menu">
        <a href="<?= site_url('petugas') ?>" class="active">▦ Dashboard</a>
        <a href="<?= site_url('petugas/masuk') ?>">🚗 Kendaraan Masuk</a>
        <a href="<?= site_url('petugas/keluar') ?>">🚘 Kendaraan Keluar</a>
        <a href="<?= site_url('petugas/riwayat') ?>">📋 Riwayat Transaksi</a>
        <?php if (punyaHakAkses('petugas/kendaraan')): ?>
        <a href="<?= site_url('petugas/kendaraan') ?>">🚙 Manajemen Kendaraan</a>
<?php endif; ?>
        <a href="<?= site_url('petugas/bantuan') ?>">🆘 Bantuan</a>
        <?php if (punyaHakAkses('rfid')): ?>
    <a href="<?= site_url('rfid') ?>">📡 Manajemen RFID</a>
<?php endif; ?>
        <a href="<?= site_url('change-password') ?>">🔐 Ganti Password</a>
    </nav>

    <div class="logout">
        <a href="<?= site_url('logout') ?>">↪ Logout</a>
    </div>

</aside>

<main class="main">

    <div class="topbar">
        <h2>Dashboard Petugas</h2>

        <div class="profile">
            <div class="avatar">
                <?= esc($inisial) ?>
            </div>

            <div class="profile-info">
                <strong><?= esc($namaPetugas) ?></strong>
                <small>Petugas Parkir</small>
            </div>
        </div>
    </div>

    <section class="welcome">
        <h2>Selamat Datang, <?= esc($namaPetugas) ?>!</h2>
        <p>
            Selamat bekerja. Kelola aktivitas kendaraan masuk
            dan keluar melalui dashboard PARKIRKU.
        </p>
    </section>

    <section class="cards">

        <div class="card">
            <div class="icon">🚗</div>
            <p>Kendaraan Sedang Parkir</p>
            <h2><?= esc($totalParkir) ?></h2>
        </div>

        <div class="card">
            <div class="icon">👤</div>
            <p>Akun Petugas</p>
            <h2 class="petugas-name"><?= esc($namaPetugas) ?></h2>
        </div>

    </section>

    <section class="panel">
        <h3>🚘 Operasional Parkir</h3>

        <p>
            Gunakan menu berikut untuk mencatat kendaraan
            yang memasuki area parkir dan memproses kendaraan
            yang akan keluar.
        </p>

        <a href="<?= site_url('petugas/masuk') ?>" class="btn">
            + Catat Kendaraan Masuk
        </a>
    </section>

    <section class="panel help-panel">
        <div class="help-icon">🆘</div>

        <h3>Butuh Bantuan?</h3>

        <p>
            Jika ada pengendara yang membutuhkan bantuan,
            gunakan fitur ini untuk mengirim dan mencatat
            permintaan bantuan melalui sistem PARKIRKU.
        </p>

        <a href="<?= site_url('petugas/bantuan') ?>" class="help-btn">
            🆘 Buka Halaman Bantuan
        </a>
    </section>

    <div class="footer">
        © <?= date('Y') ?> PARKIRKU — Sistem Informasi Parkir
    </div>

</main>

</body>
</html>
