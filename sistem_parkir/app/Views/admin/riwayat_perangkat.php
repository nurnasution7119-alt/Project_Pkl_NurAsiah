
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Riwayat Perangkat - PARKIRKU</title>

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
    z-index: 100;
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
    gap: 8px;
    padding: 12px 13px;
    margin-bottom: 6px;
    color: #d1dbea;
    text-decoration: none;
    border-radius: 9px;
    font-size: 13px;
    transition: .2s;
    position: relative;
    z-index: 20;
    cursor: pointer;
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
    pointer-events: none;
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
    flex-shrink: 0;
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
    background: linear-gradient(120deg, #172e5c, #0b1734);
    padding: 22px 25px;
    border-radius: 16px;
    border: 1px solid var(--gold);
    border-top: 3px solid var(--gold);
    box-shadow: 0 8px 25px rgba(20,38,79,.10);
}

.topbar h1 {
    color: white;
    font-size: 26px;
}

.topbar p {
    margin-top: 7px;
    color: #c5d0e4;
    font-size: 13px;
}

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

/* BANNER */
.banner {
    background: linear-gradient(115deg, #101d3a, #23477f);
    color: white;
    padding: 29px;
    border-radius: 17px;
    margin-bottom: 25px;
    border: 1px solid rgba(212,175,55,.65);
    border-left: 5px solid var(--gold);
    box-shadow: 0 10px 28px rgba(20,38,79,.14);
}

.banner small {
    color: var(--gold-light);
    font-size: 11px;
    letter-spacing: 1.4px;
    font-weight: bold;
}

.banner h2 {
    font-size: 23px;
    margin: 12px 0 9px;
    color: white;
}

.banner p {
    color: #d4deef;
    font-size: 13px;
    line-height: 1.7;
}

/* SUMMARY */
.summary {
    display: grid;
    grid-template-columns: repeat(3, minmax(0, 1fr));
    gap: 16px;
    margin-bottom: 23px;
}

.summary-card {
    background: white;
    padding: 20px;
    border-radius: 14px;
    border: 1px solid #e8edf5;
    border-top: 4px solid var(--gold);
    box-shadow: 0 4px 15px #142b5008;
    transition: .2s;
}

.summary-card:hover {
    transform: translateY(-3px);
    box-shadow: 0 12px 25px rgba(20,38,79,.12);
}

.summary-label {
    color: var(--muted);
    font-size: 12px;
}

.summary-number {
    color: #14264f;
    font-size: 27px;
    font-weight: bold;
    margin-top: 11px;
}

.summary-icon {
    color: #9b771b;
    font-size: 21px;
    margin-bottom: 12px;
}

/* TABLE */
.table-box {
    background: white;
    padding: 25px;
    border-radius: 15px;
    border: 1px solid #e8edf5;
    border-top: 4px solid var(--gold);
    box-shadow: 0 8px 25px rgba(20,38,79,.07);
}

.table-top {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 12px;
    flex-wrap: wrap;
    margin-bottom: 19px;
}

.table-heading {
    color: #14264f;
    font-size: 17px;
}

.table-count {
    background: #fff8e5;
    color: #806014;
    border: 1px solid #eadba9;
    padding: 7px 12px;
    border-radius: 20px;
    font-size: 11px;
    font-weight: bold;
}

.table-scroll {
    width: 100%;
    overflow-x: auto;
}

table {
    width: 100%;
    border-collapse: collapse;
    min-width: 780px;
}

th, td {
    padding: 15px 14px;
    text-align: left;
    border-bottom: 1px solid #edf0f5;
}

thead th {
    background: #172b4d;
    color: var(--gold-light);
    border-bottom: 3px solid var(--gold);
    font-size: 11px;
    text-transform: uppercase;
    letter-spacing: .4px;
}

td {
    font-size: 13px;
    color: #334155;
}

tbody tr:hover {
    background: #fffaf0;
}

.number-cell {
    color: #8793a5;
    font-weight: bold;
}

/* BADGE */
.badge {
    display: inline-flex;
    align-items: center;
    gap: 5px;
    padding: 7px 11px;
    border-radius: 20px;
    font-size: 11px;
    font-weight: bold;
    white-space: nowrap;
}

.device {
    background: #fff8e5;
    color: #806014;
    border: 1px solid #eadba9;
}

.buka {
    background: #e3f6ec;
    color: #16764d;
    border: 1px solid #b8e5cb;
}

.tutup {
    background: #fff0f0;
    color: #b42318;
    border: 1px solid #f3c5c5;
}

.sensor {
    background: #e7efff;
    color: #2455a6;
}

.empty {
    text-align: center;
    padding: 45px 20px;
    color: #8793a5;
    line-height: 1.8;
}

/* BUTTON */
.back {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    margin-top: 22px;
    padding: 12px 17px;
    background: linear-gradient(135deg, #d4af37, #b88b1d);
    color: #172b4d;
    border: 1px solid #bd9227;
    border-radius: 9px;
    text-decoration: none;
    font-size: 12px;
    font-weight: bold;
    transition: .2s;
}

.back:hover {
    background: #b88b1d;
    color: white;
    transform: translateY(-1px);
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
    .summary {
        grid-template-columns: repeat(2, minmax(0, 1fr));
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

    .topbar {
        padding: 18px;
    }

    .topbar h1 {
        font-size: 22px;
    }

    .summary {
        grid-template-columns: 1fr;
    }

    .banner {
        padding: 23px;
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

    <a href="<?= site_url('perangkat') ?>">
        <span class="menu-link">⚙️ Monitoring Perangkat</span>
    </a>

    <a href="<?= site_url('kartu-langganan') ?>">
        <span class="menu-link">💳 Kartu Langganan</span>
    </a>

    <a href="<?= site_url('riwayat-perangkat') ?>" class="active">
        <span class="menu-link">📋 Riwayat Perangkat</span>
    </a>

    <a href="<?= site_url('laporan') ?>">
        <span class="menu-link">📈 Laporan Transaksi</span>
    </a>

    <a href="<?= site_url('bantuan') ?>">
        <span class="menu-link">🆘 Permintaan Bantuan</span>

        <?php if (($totalBantuanMenunggu ?? 0) > 0): ?>
            <span class="badge-notif">
                <?= $totalBantuanMenunggu > 99 ? '99+' : esc($totalBantuanMenunggu) ?>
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
            <h1>Riwayat Perangkat</h1>
            <p>Daftar aktivitas sensor dan palang parkir PARKIRKU.</p>
        </div>

        <div class="profile">
            <div class="avatar">👤</div>
            <div>
                <?= esc($nama ?? 'Admin') ?>
                <div style="font-size:11px;color:#c5d0e4;font-weight:normal;margin-top:4px;">
                    Administrator
                </div>
            </div>
        </div>
    </header>

    <section class="banner">
        <small>CATATAN AKTIVITAS SISTEM</small>
        <h2>📋 Riwayat Aktivitas Perangkat</h2>
        <p>Rekam jejak perubahan status sensor dan palang parkir yang dilakukan oleh Admin.</p>
    </section>

    <section class="summary">

        <div class="summary-card">
            <div class="summary-icon">📋</div>
            <div class="summary-label">Total Aktivitas</div>
            <div class="summary-number"><?= esc($totalRiwayat) ?></div>
        </div>

        <div class="summary-card">
            <div class="summary-icon">📡</div>
            <div class="summary-label">Aktivitas Sensor</div>
            <div class="summary-number"><?= esc($totalSensor) ?></div>
        </div>

        <div class="summary-card">
            <div class="summary-icon">🚧</div>
            <div class="summary-label">Aktivitas Palang</div>
            <div class="summary-number"><?= esc($totalPalang) ?></div>
        </div>

    </section>

    <section class="table-box">

        <div class="table-top">
            <h3 class="table-heading">Daftar Riwayat Perangkat</h3>
            <span class="table-count">
                <?= esc($totalRiwayat) ?> aktivitas tercatat
            </span>
        </div>

        <div class="table-scroll">
            <table>
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Jenis Perangkat</th>
                        <th>Aktivitas</th>
                        <th>Status</th>
                        <th>Admin</th>
                        <th>Waktu</th>
                    </tr>
                </thead>

                <tbody>

                <?php if ($totalRiwayat > 0): ?>

                    <?php $no = 1; ?>

                    <?php foreach ($riwayat as $data): ?>
                        <tr>
                            <td class="number-cell"><?= $no++ ?></td>

                            <td>
                                <?php if (($data['jenis_perangkat'] ?? '') === 'sensor'): ?>
                                    <span class="badge device">📡 Sensor</span>
                                <?php else: ?>
                                    <span class="badge device">🚧 Palang</span>
                                <?php endif; ?>
                            </td>

                            <td>
                                <strong><?= esc($data['aksi'] ?? '-') ?></strong>
                            </td>

                            <td>
                                <?php if (($data['jenis_perangkat'] ?? '') === 'sensor'): ?>

                                    <?php if ((int) ($data['status_sensor'] ?? 0) === 1): ?>
                                        <span class="badge buka">● AKTIF</span>
                                    <?php else: ?>
                                        <span class="badge tutup">● TIDAK AKTIF</span>
                                    <?php endif; ?>

                                <?php else: ?>

                                    <?php if ((int) ($data['status_palang'] ?? 0) === 1): ?>
                                        <span class="badge buka">● TERBUKA</span>
                                    <?php else: ?>
                                        <span class="badge tutup">● TERTUTUP</span>
                                    <?php endif; ?>

                                <?php endif; ?>
                            </td>

                            <td><?= esc($data['nama_admin'] ?? '-') ?></td>

                            <td><?= esc($data['waktu'] ?? '-') ?></td>
                        </tr>
                    <?php endforeach; ?>

                <?php else: ?>

                    <tr>
                        <td colspan="6" class="empty">
                            📭<br>
                            Belum ada riwayat aktivitas perangkat.<br>
                            Aktivitas sensor dan palang akan tercatat di halaman ini.
                        </td>
                    </tr>

                <?php endif; ?>

                </tbody>
            </table>
        </div>

    </section>

    <a class="back" href="<?= site_url('perangkat') ?>">
        ← Kembali ke Monitoring Perangkat
    </a>

    <footer class="footer">
        © <?= date('Y') ?> PARKIRKU — Parking Management System
    </footer>

</main>

</body>
</html>
