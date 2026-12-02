<?php
$nama = $nama ?? 'Admin';
$totalBantuanMenunggu = $totalBantuanMenunggu ?? 0;
$perangkat = $perangkat ?? [];

$sensorAktif = (int) ($perangkat['sensor_aktif'] ?? 0) === 1;
$palangTerbuka = (int) ($perangkat['palang_terbuka'] ?? 0) === 1;
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Monitoring Perangkat - PARKIRKU</title>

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
    --gold: #d6ad60;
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
}

.logo {
    font-size: 24px;
    font-weight: bold;
    padding: 0 10px;
    letter-spacing: .5px;
}

.logo span {
    color: var(--gold);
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
    background: linear-gradient(100deg, #2856a5, #2563eb);
    color: white;
}

.sidebar a.active {
    box-shadow: 0 5px 14px #00000025;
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

.topbar {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 16px;
    flex-wrap: wrap;
    margin-bottom: 27px;
}

.topbar h1 {
    color: var(--navy);
    font-size: 26px;
}

.topbar p {
    margin-top: 7px;
    color: var(--muted);
    font-size: 13px;
}

.profile {
    display: flex;
    align-items: center;
    gap: 11px;
    background: white;
    padding: 10px 16px;
    border-radius: 12px;
    border: 1px solid #e5eaf2;
    box-shadow: 0 4px 14px #15294b08;
    font-weight: bold;
    font-size: 13px;
}

.avatar {
    width: 40px;
    height: 40px;
    display: flex;
    align-items: center;
    justify-content: center;
    background: #e8eef9;
    color: var(--navy);
    border: 1px solid #d5dfef;
    border-radius: 50%;
    font-size: 19px;
}

/* BANNER */
.banner {
    position: relative;
    overflow: hidden;
    background: linear-gradient(115deg, #101d3a, #23477f);
    color: white;
    padding: 29px;
    border-radius: 17px;
    margin-bottom: 27px;
    box-shadow: 0 10px 25px #142b501c;
}

.banner::after {
    content: "P";
    position: absolute;
    right: 30px;
    top: -30px;
    font-size: 150px;
    font-weight: bold;
    color: #ffffff0c;
}

.banner small {
    color: #e6c982;
    font-size: 11px;
    letter-spacing: 1.4px;
    font-weight: bold;
}

.banner h2 {
    font-size: 23px;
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

/* JUDUL BAGIAN */
.section-heading {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 12px;
    margin-bottom: 16px;
    color: var(--navy);
    font-size: 17px;
}

.section-heading span {
    color: var(--muted);
    font-size: 11px;
    font-weight: normal;
}

/* CARDS */
.cards {
    display: grid;
    grid-template-columns: repeat(2, minmax(0, 1fr));
    gap: 18px;
}

.card {
    background: white;
    padding: 25px;
    border-radius: 15px;
    border: 1px solid #e8edf5;
    box-shadow: 0 4px 15px #142b5008;
    transition: .2s;
}

.card:hover {
    transform: translateY(-3px);
    box-shadow: 0 9px 20px #142b5012;
}

.card-heading {
    display: flex;
    align-items: center;
    gap: 12px;
    margin-bottom: 13px;
}

.card-icon {
    width: 45px;
    height: 45px;
    border-radius: 12px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 21px;
    background: #e8eef9;
}

.card h3 {
    color: var(--navy);
    font-size: 17px;
}

.card-desc {
    color: var(--muted);
    font-size: 12px;
    line-height: 1.6;
}

.status {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    font-size: 21px;
    font-weight: bold;
    margin: 18px 0;
    padding: 10px 14px;
    border-radius: 9px;
}

.aktif {
    color: #15803d;
    background: #e2f6eb;
}

.mati {
    color: #b42318;
    background: #fff0f0;
}

.status-dot {
    width: 9px;
    height: 9px;
    border-radius: 50%;
    background: currentColor;
}

/* BUTTON */
.buttons {
    display: flex;
    gap: 10px;
    margin-top: 19px;
    flex-wrap: wrap;
}

button {
    border: none;
    padding: 12px 16px;
    border-radius: 9px;
    color: white;
    font-weight: bold;
    cursor: pointer;
    font-size: 12px;
    transition: .2s;
}

button:hover {
    opacity: .88;
    transform: translateY(-1px);
}

button:focus-visible {
    outline: 3px solid #93c5fd;
    outline-offset: 2px;
}

.buka {
    background: #15803d;
}

.tutup {
    background: #b42318;
}

.buttons form {
    margin: 0;
}

/* INFORMASI */
.info {
    background: white;
    padding: 25px;
    border-radius: 15px;
    margin-top: 22px;
    border: 1px solid #e8edf5;
    box-shadow: 0 4px 15px #142b5008;
}

.info h3 {
    color: var(--navy);
    font-size: 17px;
    margin-bottom: 15px;
}

.info p {
    color: var(--muted);
    font-size: 13px;
    line-height: 1.8;
}

.info strong {
    color: #45556b;
}

.update-time {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    padding: 10px 13px;
    background: #f1f5fb;
    border-radius: 8px;
    margin-top: 5px;
    color: var(--navy);
    font-size: 12px;
    font-weight: bold;
}

.note {
    margin-top: 17px;
    padding: 13px 15px;
    border-left: 4px solid var(--gold);
    background: #fbf8f1;
    color: #78633c;
    border-radius: 6px;
    font-size: 12px;
    line-height: 1.7;
}

.footer {
    text-align: center;
    color: #94a3b8;
    font-size: 11px;
    margin-top: 27px;
    padding: 15px 0;
}

/* RESPONSIVE */
@media(max-width: 1000px) {
    .cards {
        grid-template-columns: 1fr;
    }
}

@media(max-width: 700px) {
    .sidebar {
        position: relative;
        width: 100%;
        height: auto;
    }

    .main {
        margin-left: 0;
        padding: 20px;
    }

    .topbar h1 {
        font-size: 22px;
    }

    .banner {
        padding: 23px;
    }
}

@media(max-width: 480px) {
    .card {
        padding: 20px;
    }

    .buttons {
        flex-direction: column;
    }

    .buttons form,
    .buttons button {
        width: 100%;
    }

    .profile {
        width: 100%;
    }
}

/* TEMA NAVY & EMAS PARKIRKU */
:root {
    --gold: #d4af37;
    --gold-light: #f5df9b;
}

/* SIDEBAR */
.logo span {
    color: var(--gold-light);
}

.sidebar {
    border-right: 1px solid rgba(212,175,55,.25);
}

.sidebar a.active {
    background: linear-gradient(110deg, #315ba8, #4779cb);
    border-left: 4px solid var(--gold);
    box-shadow: 0 5px 15px rgba(0,0,0,.15);
}

/* HEADER */
.topbar {
    background: linear-gradient(120deg, #172e5c, #0b1734);
    padding: 22px 25px;
    border-radius: 16px;
    border: 1px solid var(--gold);
    border-top: 3px solid var(--gold);
    box-shadow: 0 8px 25px rgba(20,38,79,.10);
}

.topbar h1 {
    color: #ffffff;
}

.topbar p {
    color: #c5d0e4;
}

.profile {
    background: rgba(255,255,255,.10);
    border: 1px solid rgba(255,255,255,.25);
    color: white;
}

.profile > div:last-child {
    color: white;
}

.profile > div:last-child div {
    color: #c5d0e4 !important;
}

.avatar {
    background: #fff8e5;
    color: #9b771b;
    border: 1px solid #eadba9;
}

/* BANNER */
.banner {
    border: 1px solid rgba(212,175,55,.65);
    border-left: 5px solid var(--gold);
    box-shadow: 0 10px 28px rgba(20,38,79,.14);
}

.banner small {
    color: var(--gold-light);
}

.banner h2 {
    color: #ffffff;
}

/* JUDUL BAGIAN */
.section-heading {
    color: #14264f;
}

/* KARTU PERANGKAT */
.card {
    border-top: 4px solid var(--gold);
    box-shadow: 0 8px 25px rgba(20,38,79,.07);
}

.card:hover {
    box-shadow: 0 12px 25px rgba(20,38,79,.13);
}

.card-icon {
    background: #fff8e5;
    border: 1px solid #eadba9;
}

.card h3 {
    color: #14264f;
}

/* STATUS */
.status.aktif {
    background: #e3f6ec;
    color: #16764d;
    border: 1px solid #b8e5cb;
}

.status.mati {
    background: #fff0f0;
    color: #b42318;
    border: 1px solid #f3c5c5;
}

/* TOMBOL KONTROL */
button.buka {
    background: linear-gradient(135deg, #d4af37, #b88b1d);
    color: #172b4d;
    border: 1px solid #bd9227;
}

button.buka:hover {
    background: #b88b1d;
    color: white;
}

button.tutup {
    background: #172b4d;
    color: white;
    border: 1px solid #263f6a;
}

button.tutup:hover {
    background: #263f6a;
}

/* INFORMASI */
.info {
    border-top: 4px solid var(--gold);
    box-shadow: 0 8px 25px rgba(20,38,79,.07);
}

.info h3 {
    color: #14264f;
}

.update-time {
    background: #fff8e5;
    border: 1px solid #eadba9;
    color: #806014;
}

.note {
    background: #fffaf0;
    border-left: 4px solid var(--gold);
    color: #78633c;
}

/* RESPONSIVE */
@media(max-width: 700px) {
    .topbar {
        padding: 18px;
    }
}
</style>
</head>

<body>

<aside class="sidebar">

    <div class="logo">🅿️ PARKIR<span>KU</span></div>
    <div class="logo-desc">PARKING MANAGEMENT SYSTEM</div>

    <div class="menu-title">MENU UTAMA</div>

    <a href="<?= site_url('admin') ?>">
        <span class="menu-link">📊 Dashboard</span>
    </a>

    <a href="<?= site_url('kendaraan') ?>">
        <span class="menu-link">🚗 Data Kendaraan</span>
    </a>

    <a href="<?= site_url('perangkat') ?>" class="active">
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

    <header class="topbar">
        <div>
            <h1>Monitoring Perangkat</h1>
            <p>Pemantauan kondisi perangkat sistem parkir PARKIRKU.</p>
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

    <section class="banner">
        <small>PEMANTAUAN SISTEM</small>
        <h2>⚙️ Monitoring Perangkat PARKIRKU</h2>
        <p>Pantau status sensor parkir dan palang melalui halaman pengelolaan perangkat.</p>
    </section>

    <h3 class="section-heading">
        Status Perangkat
        <span>Kondisi terakhir yang tersimpan di sistem</span>
    </h3>

    <section class="cards">

        <!-- SENSOR -->
        <div class="card">
            <div class="card-heading">
                <div class="card-icon">📡</div>
                <div>
                    <h3>Sensor Parkir</h3>
                    <p class="card-desc">Status sensor kendaraan</p>
                </div>
            </div>

            <div class="status <?= $sensorAktif ? 'aktif' : 'mati' ?>">
                <span class="status-dot"></span>
                <?= $sensorAktif ? 'AKTIF' : 'TIDAK AKTIF' ?>
            </div>

            <p class="card-desc">
                <?= $sensorAktif
                    ? 'Sensor dalam kondisi aktif pada simulasi sistem.'
                    : 'Sensor sedang dinonaktifkan. Proses masuk kendaraan dibatasi oleh sistem.' ?>
            </p>

            <div class="buttons">
                <form method="POST" action="<?= site_url('perangkat/kontrol-sensor') ?>">
                    <?= csrf_field() ?>
                    <input type="hidden" name="aksi" value="aktif">
                    <button class="buka" type="submit">✓ Aktifkan Sensor</button>
                </form>

                <form method="POST"
                      action="<?= site_url('perangkat/kontrol-sensor') ?>"
                      onsubmit="return confirm('Yakin ingin menonaktifkan sensor?')">
                    <?= csrf_field() ?>
                    <input type="hidden" name="aksi" value="nonaktif">
                    <button class="tutup" type="submit">Nonaktifkan Sensor</button>
                </form>
            </div>
        </div>

        <!-- PALANG -->
        <div class="card">
            <div class="card-heading">
                <div class="card-icon">🚧</div>
                <div>
                    <h3>Palang Parkir</h3>
                    <p class="card-desc">Status kondisi palang parkir</p>
                </div>
            </div>

            <div class="status <?= $palangTerbuka ? 'aktif' : 'mati' ?>">
                <span class="status-dot"></span>
                <?= $palangTerbuka ? 'TERBUKA' : 'TERTUTUP' ?>
            </div>

            <p class="card-desc">
                <?= $palangTerbuka
                    ? 'Status sistem menunjukkan palang sedang terbuka.'
                    : 'Status sistem menunjukkan palang sedang tertutup.' ?>
            </p>

            <div class="buttons">
                <form method="POST"
                      action="<?= site_url('perangkat/kontrol-palang') ?>"
                      onsubmit="return confirm('Buka palang parkir?')">
                    <?= csrf_field() ?>
                    <input type="hidden" name="aksi" value="buka">
                    <button class="buka" type="submit">↑ Buka Palang</button>
                </form>

                <form method="POST"
                      action="<?= site_url('perangkat/kontrol-palang') ?>"
                      onsubmit="return confirm('Tutup palang parkir?')">
                    <?= csrf_field() ?>
                    <input type="hidden" name="name" value="aksi">
                    <input type="hidden" name="aksi" value="tutup">
                    <button class="tutup" type="submit">↓ Tutup Palang</button>
                </form>
            </div>
        </div>

    </section>

    <!-- INFORMASI PERANGKAT -->
    <section class="info">
        <h3>📋 Informasi Perangkat</h3>

        <p><strong>Terakhir diperbarui:</strong></p>

        <div class="update-time">
            🕒 <?= esc($perangkat['diperbarui_pada'] ?? '-') ?>
        </div>

        <div class="note">
            <strong>Catatan:</strong> Status sensor dan palang pada halaman ini
            merupakan status simulasi yang tersimpan di database PARKIRKU.
            Perangkat fisik belum terhubung ke sistem.
        </div>
    </section>

    <footer class="footer">
        © <?= date('Y') ?> PARKIRKU — Parking Management System
    </footer>

</main>

</body>
</html>
