
<?php
function e($nilai)
{
    return esc((string) $nilai);
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Bantuan - PARKIRKU</title>

<style>
* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
    font-family: "Segoe UI", Arial, sans-serif;
}

:root {
    --navy: #101d3a;
    --navy-light: #192b50;
    --blue: #2563eb;
    --gold: #d6ad55;
    --gold-light: #f8edcf;
    --border: #e5eaf1;
}

body {
    background: #f4f6fa;
    color: #243047;
    font-size: 15px;
}

/* SIDEBAR */
.sidebar {
    width: 260px;
    height: 100vh;
    position: fixed;
    left: 0;
    top: 0;
    background: linear-gradient(180deg, var(--navy), #0b1530);
    color: white;
    padding: 28px 18px;
    display: flex;
    flex-direction: column;
    z-index: 10;
}

.brand {
    display: flex;
    align-items: center;
    gap: 12px;
    padding: 0 8px;
    margin-bottom: 42px;
}

.brand-icon {
    width: 46px;
    height: 46px;
    border-radius: 12px;
    background: var(--blue);
    border: 2px solid var(--gold);
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 24px;
}

.brand-name {
    font-size: 21px;
    font-weight: 800;
    letter-spacing: .5px;
}

.brand-subtitle {
    color: #b8c4d8;
    font-size: 10px;
    margin-top: 4px;
    letter-spacing: 1px;
}

.menu-title {
    color: #8e9db8;
    font-size: 12px;
    font-weight: bold;
    letter-spacing: 1.3px;
    padding: 0 12px;
    margin-bottom: 14px;
}

.menu a {
    display: flex;
    align-items: center;
    gap: 12px;
    padding: 14px;
    margin-bottom: 8px;
    border-radius: 10px;
    color: #d8e0ee;
    text-decoration: none;
    font-size: 14px;
    border-left: 4px solid transparent;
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
    display: flex;
    justify-content: center;
    padding: 14px;
    background: rgba(220,38,38,.18);
    border: 1px solid rgba(248,113,113,.3);
    color: #fecaca;
    text-decoration: none;
    border-radius: 10px;
    font-size: 14px;
    font-weight: bold;
}

.logout a:hover {
    background: #dc2626;
    color: white;
}

/* KONTEN */
.main {
    margin-left: 260px;
    padding: 32px 38px;
    max-width: 1700px;
}

/* HEADER */
.topbar {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 18px;
    margin-bottom: 30px;
    background: linear-gradient(110deg, var(--navy), var(--navy-light));
    color: white;
    padding: 18px 22px;
    border-radius: 13px;
    border-bottom: 3px solid var(--gold);
    box-shadow: 0 5px 16px rgba(16,29,58,.12);
}

.page-title h2 {
    font-size: 27px;
    color: white;
    margin-bottom: 7px;
}

.page-title p {
    color: #c4cee0;
    font-size: 14px;
}

.profile {
    display: flex;
    align-items: center;
    gap: 12px;
    background: rgba(255,255,255,.08);
    padding: 11px 17px;
    border-radius: 12px;
    border: 1px solid rgba(255,255,255,.15);
}

.avatar {
    width: 43px;
    height: 43px;
    background: var(--gold-light);
    color: var(--navy);
    border: 2px solid var(--gold);
    border-radius: 11px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 18px;
    font-weight: bold;
}

.profile strong {
    display: block;
    color: white;
    font-size: 15px;
}

.profile small {
    color: #c4cee0;
    font-size: 13px;
}

/* BANNER */
.hero {
    position: relative;
    overflow: hidden;
    background: linear-gradient(115deg, #14264a, #24477d);
    color: white;
    padding: 38px;
    border-radius: 18px;
    margin-bottom: 28px;
    border-left: 5px solid var(--gold);
    box-shadow: 0 5px 16px rgba(16,29,58,.12);
}

.hero-content {
    position: relative;
    z-index: 1;
    max-width: 680px;
}

.hero-label {
    display: inline-block;
    background: rgba(255,255,255,.16);
    border: 1px solid rgba(214,173,85,.6);
    color: #fff4d6;
    padding: 9px 14px;
    border-radius: 20px;
    font-size: 12px;
    font-weight: bold;
    letter-spacing: 1px;
    margin-bottom: 18px;
}

.hero h1 {
    font-size: 30px;
    margin-bottom: 12px;
}

.hero p {
    color: #e0eaff;
    font-size: 15px;
    line-height: 1.8;
}

.hero-decoration {
    position: absolute;
    right: 65px;
    top: 50%;
    transform: translateY(-50%);
    font-size: 110px;
    opacity: .17;
}

.sos-text {
    display: flex;
    align-items: center;
    justify-content: center;
    width: 135px;
    height: 90px;
    background: #ff0000;
    color: #ffffff;
    border: 4px solid var(--gold);
    border-radius: 16px;
    font-size: 44px;
    font-weight: 900;
    letter-spacing: 5px;
    box-shadow: 0 0 15px #ff0000, 0 0 30px #ff4d4d;
}

/* NOTIFIKASI */
.alert {
    padding: 16px 19px;
    border-radius: 10px;
    margin-bottom: 22px;
    font-size: 15px;
    font-weight: 600;
}

.success {
    background: #dcfce7;
    color: #166534;
    border: 1px solid #86efac;
}

.error {
    background: #fee2e2;
    color: #991b1b;
    border: 1px solid #fca5a5;
}

/* KARTU */
.content-grid {
    display: grid;
    grid-template-columns: minmax(0, 1.4fr) minmax(260px, .8fr);
    gap: 24px;
    margin-bottom: 28px;
}

.request-card,
.info-card,
.history-card {
    background: white;
    border: 1px solid var(--border);
    border-top: 3px solid var(--gold);
    border-radius: 14px;
    box-shadow: 0 4px 14px rgba(16,29,58,.05);
}

.request-card {
    padding: 30px;
}

.section-label {
    color: var(--navy);
    font-size: 13px;
    font-weight: 800;
    letter-spacing: 1.3px;
    margin-bottom: 14px;
}

.request-card h2 {
    font-size: 23px;
    color: var(--navy);
    margin-bottom: 12px;
}

.request-card .description {
    color: #475569;
    font-size: 15px;
    line-height: 1.8;
    margin-bottom: 25px;
}

.help-button {
    width: 100%;
    border: none;
    background: var(--navy);
    color: white;
    padding: 18px;
    border-radius: 11px;
    border-bottom: 3px solid var(--gold);
    font-size: 16px;
    font-weight: 800;
    cursor: pointer;
    transition: .2s;
}

.help-button:hover {
    background: var(--blue);
    transform: translateY(-2px);
}

.info-card {
    padding: 28px;
}

.info-icon {
    width: 54px;
    height: 54px;
    border-radius: 13px;
    background: var(--gold-light);
    color: var(--navy);
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 26px;
    margin-bottom: 18px;
}

.info-card h3 {
    font-size: 19px;
    color: var(--navy);
    margin-bottom: 12px;
}

.info-card p {
    color: #475569;
    font-size: 14px;
    line-height: 1.9;
}

/* RIWAYAT */
.history-card {
    padding: 30px;
    overflow: hidden;
}

.history-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 15px;
    margin-bottom: 24px;
}

.history-header h2 {
    font-size: 23px;
    color: var(--navy);
    font-weight: 800;
}

.history-header span {
    background: var(--gold-light);
    color: var(--navy);
    border: 1px solid var(--gold);
    padding: 9px 14px;
    border-radius: 20px;
    font-size: 12px;
    font-weight: 800;
}

.table-wrap {
    width: 100%;
    overflow-x: auto;
    border: 1px solid var(--border);
    border-radius: 10px;
}

table {
    width: 100%;
    border-collapse: collapse;
    min-width: 650px;
    background: white;
}

thead th {
    background: var(--navy);
    color: var(--gold);
    font-size: 14px;
    font-weight: 800;
    letter-spacing: .3px;
    text-transform: uppercase;
    padding: 19px 17px;
    text-align: left;
    border-bottom: 2px solid var(--gold);
}

tbody td {
    padding: 20px 17px;
    border-bottom: 1px solid var(--border);
    text-align: left;
    font-size: 15px;
    font-weight: 500;
    color: #334155;
    line-height: 1.6;
}

tbody tr:nth-child(even) {
    background: #f8fafc;
}

tbody tr:hover {
    background: #f0f5ff;
}

tbody tr:last-child td {
    border-bottom: none;
}

.status {
    display: inline-block;
    padding: 8px 13px;
    border-radius: 20px;
    background: var(--gold-light);
    color: #85621d;
    font-size: 13px;
    font-weight: 800;
    white-space: nowrap;
}

.status.selesai {
    background: #e4f5eb;
    color: #187342;
}

.status.ditangani {
    background: #e5efff;
    color: #1d4ed8;
}

.empty {
    text-align: center;
    padding: 35px !important;
    color: #64748b;
    font-size: 15px;
}

/* RESPONSIVE */
@media(max-width: 1000px) {
    .content-grid {
        grid-template-columns: 1fr;
    }
}

@media(max-width: 700px) {
    .sidebar {
        width: 100%;
        height: auto;
        position: relative;
        padding: 20px;
    }

    .brand {
        margin-bottom: 25px;
    }

    .menu {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 6px;
    }

    .menu a {
        margin: 0;
        padding: 12px 9px;
        font-size: 12px;
    }

    .logout {
        margin-top: 20px;
    }

    .main {
        margin-left: 0;
        padding: 22px 15px;
    }

    .topbar {
        align-items: flex-start;
        flex-direction: column;
    }

    .page-title h2 {
        font-size: 24px;
    }

    .hero {
        padding: 27px 22px;
    }

    .hero h1 {
        font-size: 24px;
    }

    .hero p {
        font-size: 14px;
    }

    .hero-decoration {
        right: 10px;
        font-size: 65px;
    }

    .request-card,
    .info-card,
    .history-card {
        padding: 21px;
    }

    .history-header {
        align-items: flex-start;
        flex-direction: column;
    }

    .profile {
        width: 100%;
    }
}
</style>
</head>

<body>

<aside class="sidebar">

    <div class="brand">
        <div class="brand-icon">🅿️</div>
        <div>
            <div class="brand-name">PARKIRKU</div>
            <div class="brand-subtitle">SISTEM INFORMASI PARKIR</div>
        </div>
    </div>

    <div class="menu-title">MENU UTAMA</div>

    <nav class="menu">
        <a href="<?= site_url('petugas') ?>">▦ Dashboard</a>
        <a href="<?= site_url('petugas/masuk') ?>">🚗 Kendaraan Masuk</a>
        <a href="<?= site_url('petugas/keluar') ?>">🚘 Kendaraan Keluar</a>
        <a href="<?= site_url('petugas/riwayat') ?>">📋 Riwayat Transaksi</a>
        <a href="<?= site_url('petugas/bantuan') ?>" class="active">🆘 Bantuan</a>
    </nav>

    <div class="logout">
        <a href="<?= site_url('logout') ?>">↪ Keluar dari Akun</a>
    </div>

</aside>

<main class="main">

    <header class="topbar">
        <div class="page-title">
            <h2>Halaman Bantuan</h2>
            <p>Kelola permintaan bantuan pada sistem ParkirKu</p>
        </div>

        <div class="profile">
            <div class="avatar">
                <?= e(strtoupper(substr($namaPetugas, 0, 1))) ?>
            </div>
            <div>
                <strong><?= e($namaPetugas) ?></strong>
                <small>Petugas Parkir</small>
            </div>
        </div>
    </header>

    <section class="hero">
        <div class="hero-content">
            <div class="hero-label">PUSAT BANTUAN PARKIRKU</div>
            <h1>Selalu Siap Membantu Pengendara</h1>
            <p>
                Gunakan fasilitas bantuan untuk mencatat permintaan
                pengendara yang membutuhkan bantuan petugas parkir.
                Semua permintaan tersimpan dalam sistem.
            </p>
        </div>

        <div class="hero-decoration">
            <span class="sos-text">SOS</span>
        </div>
    </section>

    <?php if (!empty($pesan)): ?>
        <div class="alert success">
            ✓ <?= e($pesan) ?>
        </div>
    <?php endif; ?>

    <?php if (!empty($error)): ?>
        <div class="alert error">
            ⚠ <?= e($error) ?>
        </div>
    <?php endif; ?>

    <section class="content-grid">

        <div class="request-card">
            <div class="section-label">LAYANAN BANTUAN</div>

            <h2>Butuh Bantuan Petugas?</h2>

            <p class="description">
                Tekan tombol berikut untuk mengirim permintaan bantuan.
                Permintaan akan dicatat dan dapat dipantau melalui
                riwayat permintaan bantuan.
            </p>

            <form method="post"
                  action="<?= site_url('petugas/bantuan') ?>"
                  onsubmit="return confirm('Kirim permintaan bantuan sekarang?')">

                <?= csrf_field() ?>

                <button type="submit" class="help-button">
                    🆘 &nbsp; KIRIM PERMINTAAN BANTUAN
                </button>

            </form>
        </div>

        <div class="info-card">
            <div class="info-icon">📌</div>

            <h3>Informasi Layanan</h3>

            <p>
                Setiap permintaan bantuan akan disimpan ke database
                ParkirKu dengan nama petugas, pesan, waktu pengiriman,
                dan status permintaan.
            </p>
        </div>

    </section>

    <section class="history-card">

        <div class="history-header">
            <h2>📋 Riwayat Permintaan Bantuan</h2>
            <span>10 DATA TERBARU</span>
        </div>

        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th style="width: 70px;">No</th>
                        <th>Pesan Permintaan</th>
                        <th style="width: 160px;">Status</th>
                        <th style="width: 220px;">Waktu Pengiriman</th>
                    </tr>
                </thead>

                <tbody>
                <?php if (!empty($riwayat)): ?>
                    <?php foreach ($riwayat as $i => $item): ?>
                    <?php
                        $statusClass = '';

                        if ($item['status'] === 'Selesai') {
                            $statusClass = 'selesai';
                        } elseif ($item['status'] === 'Ditangani') {
                            $statusClass = 'ditangani';
                        }
                    ?>
                    <tr>
                        <td><?= $i + 1 ?></td>
                        <td><?= e($item['pesan']) ?></td>
                        <td>
                            <span class="status <?= e($statusClass) ?>">
                                <?= e($item['status']) ?>
                            </span>
                        </td>
                        <td><?= e($item['waktu']) ?></td>
                    </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="4" class="empty">
                            Belum ada permintaan bantuan.
                        </td>
                    </tr>
                <?php endif; ?>
                </tbody>
            </table>
        </div>

    </section>

</main>

</body>
</html>
