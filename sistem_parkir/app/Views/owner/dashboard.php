<?php
$namaOwner = $namaOwner ?? session()->get('nama') ?? 'Owner';
$inisial = strtoupper(substr($namaOwner, 0, 1));
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Dashboard Owner - PARKIRKU</title>

<style>
:root {
    --navy: #101d3a;
    --navy-light: #192b50;
    --blue: #2563eb;
    --gold: #d6ad55;
    --gold-light: #f8edcf;
    --border: #e5eaf1;
}
* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
    font-family: Arial, Helvetica, sans-serif;
}
body {
    background: #f4f6fa;
    color: #243047;
}
.sidebar {
    width: 255px;
    height: 100vh;
    position: fixed;
    top: 0;
    left: 0;
    background: linear-gradient(180deg, var(--navy), #0b1530);
    padding: 28px 17px 20px;
    color: white;
    display: flex;
    flex-direction: column;
    z-index: 100;
    box-shadow: 5px 0 22px rgba(15, 23, 42, .12);
    overflow-y: auto;
}
.brand { padding: 0 10px; }
.logo {
    font-size: 23px;
    font-weight: 800;
    color: white;
}
.subtitle {
    color: #b8c4d8;
    font-size: 9px;
    letter-spacing: 1.5px;
    margin-top: 8px;
    margin-bottom: 38px;
    border-bottom: 1px solid rgba(255,255,255,.12);
    padding-bottom: 25px;
}
.menu-title {
    font-size: 10px;
    font-weight: bold;
    color: #8e9db8;
    letter-spacing: 1.5px;
    margin: 0 12px 14px;
}
.menu {
    display: flex;
    flex-direction: column;
    gap: 8px;
}
.menu a {
    display: flex;
    align-items: center;
    gap: 12px;
    padding: 14px 15px;
    border-radius: 8px;
    color: #d8e0ee;
    text-decoration: none;
    font-size: 13px;
    font-weight: 600;
    border-left: 4px solid transparent;
    transition: .25s;
}
.menu-icon {
    width: 23px;
    text-align: center;
    font-size: 17px;
}
.menu a:hover {
    background: rgba(255,255,255,.08);
    color: white;
}
.menu a.active {
    background: var(--blue);
    border-left-color: var(--gold);
    color: white;
}
.sidebar-bottom {
    margin-top: auto;
    padding-top: 25px;
}
.sidebar-divider {
    height: 1px;
    background: rgba(255,255,255,.14);
    margin-bottom: 18px;
}
.logout a {
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 10px;
    padding: 13px;
    background: rgba(220, 38, 38, .13);
    border: 1px solid rgba(248, 113, 113, .22);
    color: #fecaca;
    text-decoration: none;
    border-radius: 11px;
    font-size: 13px;
    font-weight: bold;
    transition: .2s;
}
.logout a:hover {
    background: #dc2626;
    color: white;
}
.main {
    margin-left: 255px;
    padding: 30px;
    min-height: 100vh;
}
.topbar {
    background: linear-gradient(110deg, var(--navy), var(--navy-light));
    color: white;
    padding: 17px 24px;
    border-radius: 14px;
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 28px;
    border-bottom: 3px solid var(--gold);
    box-shadow: 0 5px 16px rgba(16,29,58,.12);
}
.topbar h2 { font-size: 20px; }
.profile {
    display: flex;
    align-items: center;
    gap: 12px;
}
.avatar {
    width: 44px;
    height: 44px;
    background: var(--gold-light);
    color: var(--navy);
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-weight: bold;
    font-size: 17px;
    border: 2px solid var(--gold);
}
.profile-info strong {
    display: block;
    font-size: 14px;
    color: white;
}
.profile-info small {
    color: #c4cee0;
    font-size: 12px;
}
.heading { margin-bottom: 24px; }
.heading h2 {
    font-size: 25px;
    color: var(--navy);
    margin-bottom: 8px;
}
.heading p {
    color: #64748b;
    font-size: 14px;
    line-height: 1.6;
}
.welcome {
    position: relative;
    overflow: hidden;
    background: linear-gradient(115deg, #14264a, #24477d);
    color: white;
    padding: 32px;
    border-radius: 17px;
    margin-bottom: 30px;
    border-left: 5px solid var(--gold);
    box-shadow: 0 5px 16px rgba(16,29,58,.12);
}
.welcome::after {
    content: "P";
    position: absolute;
    right: 35px;
    top: -48px;
    font-size: 190px;
    font-weight: 900;
    color: rgba(255,255,255,.055);
}
.welcome-content {
    position: relative;
    z-index: 1;
}
.welcome-label {
    display: inline-block;
    color: var(--gold);
    font-size: 11px;
    font-weight: bold;
    letter-spacing: 1.5px;
    margin-bottom: 12px;
}
.welcome h3 {
    font-size: 24px;
    margin-bottom: 12px;
}
.welcome p {
    color: #e1e8f3;
    font-size: 14px;
    line-height: 1.8;
    max-width: 700px;
}
.section-title {
    font-size: 18px;
    color: var(--navy);
    margin-bottom: 17px;
}
.cards {
    display: grid;
    grid-template-columns: repeat(5, minmax(0, 1fr));
    gap: 15px;
    margin-bottom: 30px;
}
.card {
    background: white;
    padding: 19px 16px;
    border-radius: 13px;
    border: 1px solid var(--border);
    border-top: 3px solid var(--gold);
    box-shadow: 0 4px 13px rgba(16,29,58,.05);
    transition: .2s;
    min-width: 0;
}
.card:hover {
    transform: translateY(-4px);
    box-shadow: 0 9px 22px rgba(16,29,58,.09);
}
.stat-card {
    display: flex;
    align-items: center;
    gap: 12px;
}
.card-icon {
    width: 45px;
    height: 45px;
    border-radius: 12px;
    background: var(--gold-light);
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 21px;
    flex-shrink: 0;
}
.card-info { min-width: 0; }
.card-info p {
    color: #64748b;
    font-size: 11px;
    margin-bottom: 7px;
    line-height: 1.4;
}
.card-info h2 {
    font-size: 25px;
    color: var(--navy);
}
.active-card .card-icon { background: #e4f5eb; }
.active-card .card-info h2 { color: #187342; }

.access-grid {
    display: grid;
    grid-template-columns: repeat(2, minmax(0, 1fr));
    gap: 18px;
    margin-bottom: 30px;
}
.access-card {
    background: white;
    padding: 25px;
    border-radius: 13px;
    border: 1px solid var(--border);
    border-top: 3px solid var(--gold);
    box-shadow: 0 4px 13px rgba(16,29,58,.05);
    transition: .2s;
}
.access-card:hover {
    transform: translateY(-3px);
    border-color: var(--gold);
    box-shadow: 0 9px 22px rgba(16,29,58,.08);
}
.access-icon {
    width: 49px;
    height: 49px;
    background: var(--gold-light);
    color: var(--navy);
    border-radius: 13px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 23px;
    margin-bottom: 16px;
}
.access-card h3 {
    color: var(--navy);
    font-size: 17px;
    margin-bottom: 10px;
}
.access-card p {
    color: #64748b;
    font-size: 13px;
    line-height: 1.8;
    margin-bottom: 19px;
    min-height: 46px;
}
.access-card a {
    display: inline-block;
    background: var(--navy);
    color: white;
    text-decoration: none;
    padding: 12px 18px;
    border-radius: 9px;
    border-bottom: 2px solid var(--gold);
    font-size: 12px;
    font-weight: bold;
    transition: .2s;
}
.access-card a:hover { background: var(--blue); }
.access-card .coming-soon {
    display: inline-block;
    color: #64748b;
    background: #f1f5f9;
    padding: 10px 13px;
    border-radius: 8px;
    font-size: 11px;
    font-weight: bold;
}
.info-box {
    display: flex;
    align-items: flex-start;
    gap: 13px;
    padding: 18px 20px;
    background: #fff;
    border: 1px solid var(--gold);
    border-left: 4px solid var(--gold);
    border-radius: 13px;
    margin-top: 5px;
    box-shadow: 0 4px 13px rgba(16,29,58,.04);
}
.info-icon { font-size: 20px; }
.info-box strong {
    display: block;
    color: var(--navy);
    font-size: 13px;
    margin-bottom: 6px;
}
.info-box p {
    color: #475569;
    font-size: 12px;
    line-height: 1.7;
}
.footer {
    text-align: center;
    color: #7b879b;
    font-size: 12px;
    margin-top: 28px;
    padding: 15px;
}
@media(max-width: 1250px) {
    .cards { grid-template-columns: repeat(3, minmax(0, 1fr)); }
}
@media(max-width: 950px) {
    .sidebar { width: 220px; }
    .main { margin-left: 220px; padding: 22px; }
    .cards { grid-template-columns: repeat(2, minmax(0, 1fr)); }
}
@media(max-width: 700px) {
    .sidebar {
        width: 100%;
        height: auto;
        position: relative;
        padding: 22px 16px;
    }
    .subtitle { margin-bottom: 25px; }
    .menu {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 8px;
    }
    .menu a {
        font-size: 12px;
        padding: 12px 9px;
    }
    .sidebar-bottom {
        margin-top: 20px;
        padding-top: 0;
    }
    .main {
        margin-left: 0;
        padding: 16px;
    }
    .topbar {
        padding: 15px;
        gap: 10px;
        flex-wrap: wrap;
    }
    .topbar h2 { font-size: 16px; }
    .cards, .access-grid { grid-template-columns: 1fr; }
    .welcome { padding: 24px; }
    .welcome h3 { font-size: 20px; }
    .heading h2 { font-size: 22px; }
}
</style>
</head>

<body>

<aside class="sidebar">
    <div class="brand">
        <div class="logo">🅿️ PARKIRKU</div>
        <div class="subtitle">SISTEM INFORMASI PARKIR</div>
    </div>

    <div class="menu-title">MENU UTAMA</div>

    <nav class="menu">
        <a href="<?= base_url('owner/dashboard') ?>" class="active">
            <span class="menu-icon">▦</span>
            <span>Dashboard</span>
        </a>

        <?php if (!empty($aksesRfid)): ?>
    <a href="<?= base_url('rfid') ?>">
        <span class="menu-icon">📡</span>
        <span>Manajemen RFID</span>
    </a>
<?php endif; ?>

        <a href="<?= base_url('owner/akun') ?>">
            <span class="menu-icon">👥</span>
            <span>Manajemen Akun</span>
        </a>

        <a href="<?= base_url('owner/tambah') ?>">
            <span class="menu-icon">➕</span>
            <span>Tambah Akun</span>
        </a>

        <a href="<?= base_url('owner/kartu-nfc') ?>">
            <span class="menu-icon">💳</span>
            <span>Manajemen Kartu NFC</span>
        </a>

        <a href="<?= base_url('owner/profil') ?>">
            <span class="menu-icon">👤</span>
            <span>Profil Owner</span>
        </a>

        <a href="<?= base_url('change-password') ?>">
            <span class="menu-icon">🔒</span>
            <span>Ganti Password</span>
        </a>
    </nav>

    <div class="sidebar-bottom">
        <div class="sidebar-divider"></div>
        <div class="logout">
            <a href="<?= base_url('logout') ?>">
                <span>↪</span>
                <span>Logout</span>
            </a>
        </div>
    </div>
</aside>

<main class="main">
    <div class="topbar">
        <h2>Dashboard Owner</h2>
        <div class="profile">
            <div class="avatar"><?= esc($inisial) ?></div>
            <div class="profile-info">
                <strong><?= esc($namaOwner) ?></strong>
                <small>Owner PARKIRKU</small>
            </div>
        </div>
    </div>

    <div class="heading">
        <h2>Dashboard Owner</h2>
        <p>Ringkasan informasi dan pengelolaan akun Sistem Parkir.</p>
    </div>

    <section class="welcome">
        <div class="welcome-content">
            <span class="welcome-label">OWNER CONTROL PANEL</span>
            <h3>Selamat Datang, <?= esc($namaOwner) ?>!</h3>
            <p>
                Anda berhasil masuk sebagai Owner PARKIRKU.
                Melalui halaman ini, Anda dapat memantau akun pengguna,
                mengelola data akun, kartu NFC, dan mengakses fitur pengelolaan sistem.
            </p>
        </div>
    </section>

    <h3 class="section-title">📊 Ringkasan Akun Pengguna</h3>

    <section class="cards">
        <div class="card stat-card">
            <div class="card-icon">👥</div>
            <div class="card-info">
                <p>Total Seluruh Akun</p>
                <h2><?= esc($totalAkun ?? 0) ?></h2>
            </div>
        </div>

        <div class="card stat-card">
            <div class="card-icon">👑</div>
            <div class="card-info">
                <p>Total Akun Owner</p>
                <h2><?= esc($totalOwner ?? 0) ?></h2>
            </div>
        </div>

        <div class="card stat-card">
            <div class="card-icon">🛡️</div>
            <div class="card-info">
                <p>Total Akun Admin</p>
                <h2><?= esc($totalAdmin ?? 0) ?></h2>
            </div>
        </div>

        <div class="card stat-card">
            <div class="card-icon">👨‍💼</div>
            <div class="card-info">
                <p>Total Akun Petugas</p>
                <h2><?= esc($totalPetugas ?? 0) ?></h2>
            </div>
        </div>

        <div class="card stat-card active-card">
            <div class="card-icon">✓</div>
            <div class="card-info">
                <p>Total Akun Aktif</p>
                <h2><?= esc($totalAktif ?? 0) ?></h2>
            </div>
        </div>
    </section>

    <h3 class="section-title">⚡ Menu Pengelolaan</h3>

    <section class="access-grid">
        <div class="access-card">
            <div class="access-icon">👥</div>
            <h3>Manajemen Akun</h3>
            <p>
                Kelola akun Owner, Admin, dan Petugas,
                termasuk melihat dan mengatur akun pengguna.
            </p>
            <a href="<?= base_url('owner/akun') ?>">Kelola Akun →</a>
        </div>

        <div class="access-card">
            <div class="access-icon">➕</div>
            <h3>Tambah Akun</h3>
            <p>
                Tambahkan akun pengguna baru untuk Owner,
                Admin, atau Petugas ke dalam sistem PARKIRKU.
            </p>
            <a href="<?= base_url('owner/tambah') ?>">Tambah Akun →</a>
        </div>

        <div class="access-card">
            <div class="access-icon">💳</div>
            <h3>Manajemen Kartu NFC</h3>
            <p>
                Lihat kartu NFC yang terdaftar, tambahkan kartu baru,
                kelola saldo, serta aktifkan atau nonaktifkan kartu.
            </p>
            <a href="<?= base_url('owner/kartu-nfc') ?>">Kelola Kartu NFC →</a>
        </div>

        <div class="access-card">
            <div class="access-icon">📈</div>
            <h3>Laporan Transaksi</h3>
            <p>
                Pantau transaksi kendaraan masuk dan keluar,
                metode pembayaran, serta ringkasan pendapatan parkir.
            </p>
            <span class="coming-soon">Akan diintegrasikan</span>
        </div>

        <div class="access-card">
            <div class="access-icon">👤</div>
            <h3>Profil Owner</h3>
            <p>
                Lihat dan perbarui informasi nama serta email
                akun Owner PARKIRKU.
            </p>
            <a href="<?= base_url('owner/profil') ?>">Kelola Profil →</a>
        </div>
    </section>

    <div class="info-box">
        <div class="info-icon">ℹ️</div>
        <div>
            <strong>Informasi Dashboard</strong>
            <p>
                Data ringkasan akun ditampilkan berdasarkan informasi
                yang tersimpan di database PARKIRKU.
            </p>
        </div>
    </div>

    <div class="footer">
        © <?= date('Y') ?> PARKIRKU. Sistem Informasi Parkir.
    </div>
</main>

</body>
</html>
