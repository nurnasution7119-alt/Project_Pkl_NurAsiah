
<?php
function rupiah($angka)
{
    return 'Rp' . number_format((float) $angka, 0, ',', '.');
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Laporan Transaksi - PARKIRKU</title>

<style>
:root {
    --navy: #14264f;
    --navy-dark: #0c1938;
    --navy-light: #203d78;
    --blue: #315ba8;
    --background: #f3f6fc;
    --white: #ffffff;
    --text: #263653;
    --muted: #8490a5;
    --border: #e6ebf3;
    --green: #16845b;
    --gold: #d4af37;
    --gold-light: #f5df9b;
    --shadow: 0 8px 25px rgba(20, 38, 79, .06);
}

* {
    box-sizing: border-box;
    margin: 0;
    padding: 0;
    font-family: "Segoe UI", Arial, sans-serif;
}

body {
    background: var(--background);
    color: var(--text);
}

/* SIDEBAR */
.sidebar {
    width: 255px;
    height: 100vh;
    position: fixed;
    inset: 0 auto 0 0;
    background: linear-gradient(180deg, #172e5c 0%, #0b1734 100%);
    color: white;
    padding: 27px 17px;
    overflow-y: auto;
    z-index: 100;
    box-shadow: 5px 0 25px rgba(12, 25, 56, .10);
}

.brand {
    display: flex;
    align-items: center;
    gap: 12px;
    padding: 0 8px;
}

.brand-icon {
    width: 43px;
    height: 43px;
    display: flex;
    align-items: center;
    justify-content: center;
    border-radius: 13px;
    background: rgba(255,255,255,.13);
    border: 1px solid rgba(212,175,55,.55);
    font-size: 23px;
}

.logo {
    color: var(--gold-light);
    font-size: 21px;
    font-weight: 800;
    letter-spacing: .5px;
}

.logo-desc {
    color: #aab9d6;
    font-size: 10px;
    margin: 9px 8px 35px;
    letter-spacing: 1.5px;
}

.menu-title {
    color: #879abd;
    font-size: 10px;
    font-weight: 700;
    margin: 23px 10px 11px;
    letter-spacing: 1.3px;
}

.sidebar a {
    display: flex;
    align-items: center;
    gap: 12px;
    min-height: 43px;
    padding: 12px 13px;
    margin-bottom: 5px;
    color: #cbd5e7;
    text-decoration: none;
    border-radius: 10px;
    font-size: 13px;
    transition: .2s;
}

.sidebar a:hover {
    background: rgba(255,255,255,.09);
    color: white;
    transform: translateX(3px);
}

.sidebar a.active {
    background: linear-gradient(110deg, #315ba8, #4779cb);
    color: white;
    border-left: 4px solid var(--gold);
    box-shadow: 0 5px 15px rgba(0,0,0,.15);
}

.menu-icon {
    width: 20px;
    text-align: center;
    font-size: 16px;
    flex-shrink: 0;
}

.badge-notif {
    margin-left: auto;
    background: #e5484d;
    color: white;
    padding: 3px 7px;
    border-radius: 20px;
    font-size: 10px;
    font-weight: bold;
}

/* MAIN */
.main {
    margin-left: 255px;
    padding: 30px 34px;
    min-height: 100vh;
}

/* HEADER */
.header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    flex-wrap: wrap;
    gap: 18px;
    margin-bottom: 27px;
    padding: 22px 25px;
    background: linear-gradient(120deg, #172e5c, #0b1734);
    border: 1px solid var(--gold);
    border-top: 3px solid var(--gold);
    border-radius: 17px;
    box-shadow: var(--shadow);
}

.header h1 {
    font-size: 27px;
    color: white;
    font-weight: 750;
}

.header p {
    color: #c5d0e4;
    font-size: 13px;
    margin-top: 7px;
}

.profile {
    display: flex;
    align-items: center;
    gap: 12px;
    background: rgba(255,255,255,.10);
    padding: 10px 16px;
    border: 1px solid rgba(255,255,255,.20);
    border-radius: 13px;
    color: white;
    font-size: 13px;
    font-weight: 700;
}

.avatar {
    width: 39px;
    height: 39px;
    display: flex;
    align-items: center;
    justify-content: center;
    background: #fff8e5;
    color: #9b771b;
    border: 1px solid #eadba9;
    border-radius: 12px;
    font-size: 19px;
}

/* PANEL */
.filter, .panel {
    background: white;
    padding: 23px;
    border-radius: 15px;
    border: 1px solid var(--border);
    border-top: 3px solid var(--gold);
    margin-bottom: 23px;
    box-shadow: var(--shadow);
    transition: box-shadow .2s ease;
}

.filter:hover, .panel:hover {
    box-shadow: 0 12px 30px rgba(20,38,79,.09);
}

.section-heading {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 12px;
    margin-bottom: 20px;
}

.section-heading h3 {
    color: var(--navy);
    font-size: 16px;
    font-weight: 750;
}

.section-subtitle {
    color: var(--muted);
    font-size: 12px;
    margin-top: 5px;
}

/* FILTER */
.filter form {
    display: flex;
    align-items: end;
    flex-wrap: wrap;
    gap: 14px;
}

.field {
    display: flex;
    flex-direction: column;
    gap: 8px;
}

.field label {
    font-size: 12px;
    font-weight: 700;
    color: #52617b;
}

input[type="date"] {
    min-width: 175px;
    padding: 11px 13px;
    border: 1px solid #dce3ef;
    border-radius: 9px;
    background: #fbfcff;
    color: var(--text);
    outline: none;
    font-size: 13px;
}

input[type="date"]:focus {
    border-color: var(--blue);
    box-shadow: 0 0 0 3px rgba(49,91,168,.1);
}

button {
    border: none;
    padding: 11px 17px;
    border-radius: 9px;
    cursor: pointer;
    font-size: 12px;
    font-weight: 700;
    transition: .2s;
}

button:hover {
    transform: translateY(-1px);
    filter: brightness(1.08);
}

.primary-btn {
    background: linear-gradient(135deg, #d4af37, #b88b1d);
    color: #172b4d;
    border: 1px solid #bd9227;
}

.print-btn {
    background: #eaf4f1;
    color: #137653;
    border: 1px solid #d3e9e0;
}

/* STATISTIK */
.stats {
    display: grid;
    grid-template-columns: repeat(4, minmax(0, 1fr));
    gap: 17px;
    margin-bottom: 23px;
}

.stat-card {
    background: white;
    padding: 21px;
    border-radius: 15px;
    border: 1px solid var(--border);
    border-top: 4px solid var(--gold);
    box-shadow: var(--shadow);
    position: relative;
    overflow: hidden;
    transition: transform .2s ease, box-shadow .2s ease;
}

.stat-card:hover {
    transform: translateY(-3px);
    box-shadow: 0 13px 28px rgba(20,38,79,.10);
}

.stat-top {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 10px;
    margin-bottom: 18px;
}

.stat-card p {
    color: #71809a;
    font-size: 12px;
    font-weight: 600;
}

.stat-icon {
    width: 39px;
    height: 39px;
    display: flex;
    align-items: center;
    justify-content: center;
    border-radius: 11px;
    background: #fff8e5;
    border: 1px solid #eadba9;
    font-size: 18px;
}

.stat-card h2 {
    color: var(--navy);
    font-size: 25px;
    font-weight: 800;
    overflow-wrap: anywhere;
}

.stat-card.revenue h2 {
    font-size: 21px;
}

.stat-caption {
    color: #a0aabd;
    font-size: 11px;
    margin-top: 7px;
}

/* TABEL */
.table-wrap {
    overflow-x: auto;
    border: 1px solid var(--border);
    border-radius: 11px;
    box-shadow: 0 2px 8px rgba(20,38,79,.03);
}

table {
    width: 100%;
    border-collapse: separate;
    border-spacing: 0;
    min-width: 1100px;
}

th, td {
    padding: 14px 13px;
    text-align: left;
    border-bottom: 1px solid #edf0f5;
    font-size: 12px;
    vertical-align: middle;
}

th {
    background: #172b4d;
    color: var(--gold-light);
    border-bottom: 3px solid var(--gold);
    font-size: 11px;
    font-weight: 750;
    white-space: nowrap;
    letter-spacing: .2px;
}

td {
    color: #475671;
}

tbody tr {
    transition: background .15s ease;
}

tbody tr:last-child td {
    border-bottom: none;
}

tbody tr:hover td {
    background: #fffaf0;
}

.foto-kendaraan {
    width: 90px;
    height: 65px;
    object-fit: cover;
    border-radius: 8px;
    border: 2px solid #e3c66b;
    display: block;
}

.foto-kosong {
    color: #a0aabd;
    font-size: 11px;
    font-style: italic;
    white-space: nowrap;
}

.status {
    display: inline-flex;
    align-items: center;
    padding: 6px 11px;
    border-radius: 20px;
    font-size: 10px;
    font-weight: 800;
}

.status-masuk {
    background: #fff4df;
    color: #a5680a;
}

.status-keluar {
    background: #e3f6ec;
    color: #16764d;
}

.detail-btn {
    background: #fff8e5;
    color: #806014;
    border: 1px solid #eadba9;
    padding: 8px 13px;
    font-size: 11px;
    white-space: nowrap;
}

.hapus-btn {
    background: #fff0f0;
    color: #c62828;
    padding: 8px 13px;
    font-size: 11px;
    white-space: nowrap;
    border: 1px solid #f5d0d0;
}

.hapus-btn:hover {
    background: #c62828;
    color: white;
}

.notifikasi {
    padding: 13px 16px;
    border-radius: 10px;
    margin-bottom: 18px;
    font-size: 13px;
    font-weight: 600;
}

.notifikasi.success {
    background: #e5f6ed;
    color: #16764d;
    border: 1px solid #c8ead7;
    border-left: 4px solid var(--gold);
}

.notifikasi.error {
    background: #fff0f0;
    color: #c62828;
    border: 1px solid #f5d0d0;
}

.empty {
    text-align: center;
    color: #8793a8;
    padding: 28px;
}

/* MODAL */
.modal {
    display: none;
    position: fixed;
    inset: 0;
    background: rgba(8, 19, 43, .68);
    z-index: 9999;
    justify-content: center;
    align-items: center;
    padding: 18px;
    backdrop-filter: blur(3px);
}

.modal-content {
    background: white;
    width: 100%;
    max-width: 680px;
    max-height: 90vh;
    overflow-y: auto;
    border-radius: 17px;
    padding: 25px;
    box-shadow: 0 20px 60px rgba(0,0,0,.2);
}

.modal-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 22px;
    padding-bottom: 16px;
    border-bottom: 2px solid #eadba9;
    gap: 10px;
}

.modal-header h2 {
    color: var(--navy);
    font-size: 19px;
}

.close-modal {
    background: #f0f2f6;
    color: #52617b;
    padding: 7px 11px;
    font-size: 16px;
}

.detail-grid {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 12px;
}

.detail-item {
    background: #f7f9fd;
    padding: 14px;
    border-radius: 10px;
    border: 1px solid #e9edf5;
    border-left: 3px solid var(--gold);
}

.detail-item small {
    display: block;
    color: #8290a7;
    margin-bottom: 7px;
    font-size: 11px;
}

.detail-item strong {
    color: var(--navy);
    font-size: 13px;
    overflow-wrap: anywhere;
}

.detail-foto {
    margin-top: 24px;
}

.detail-foto h3 {
    color: var(--navy);
    font-size: 15px;
    margin-bottom: 17px;
}

.detail-foto img {
    width: 100%;
    max-width: 230px;
    height: 150px;
    object-fit: cover;
    border-radius: 10px;
    margin-top: 10px;
    border: 1px solid var(--border);
    display: block;
}

.foto-detail-kosong {
    color: #9aa5b7;
    font-size: 12px;
    margin-top: 9px;
}

/* RESPONSIVE */
@media(max-width: 1200px) {
    .stats {
        grid-template-columns: repeat(2, minmax(0, 1fr));
    }

    .main {
        padding: 25px;
    }
}

@media(max-width: 760px) {
    .sidebar {
        position: relative;
        width: 100%;
        height: auto;
        padding: 17px;
    }

    .logo-desc {
        margin-bottom: 17px;
    }

    .menu-title {
        margin-top: 13px;
    }

    .sidebar a {
        display: inline-flex;
        margin: 3px 2px;
        padding: 10px;
        font-size: 12px;
    }

    .main {
        margin-left: 0;
        padding: 18px;
    }

    .header {
        padding: 18px;
    }

    .header h1 {
        font-size: 23px;
    }
}

@media(max-width: 500px) {
    .stats {
        grid-template-columns: 1fr 1fr;
        gap: 10px;
    }

    .stat-card {
        padding: 15px;
    }

    .stat-card h2 {
        font-size: 21px;
    }

    .stat-card.revenue h2 {
        font-size: 17px;
    }

    .filter, .panel {
        padding: 17px;
    }

    .filter form,
    .field,
    input[type="date"] {
        width: 100%;
    }

    .filter form button {
        width: 100%;
    }

    .detail-grid {
        grid-template-columns: 1fr;
    }

    .modal-content {
        padding: 18px;
    }
}

/* CETAK */
@media print {
    @page {
        size: landscape;
        margin: 10mm;
    }

    body {
        background: white;
    }

    .sidebar,
    .filter,
    .profile,
    .detail-btn,
    .hapus-btn,
    .modal,
    .notifikasi {
        display: none !important;
    }

    .main {
        margin: 0;
        padding: 0;
    }

    .header {
        margin-bottom: 15px;
        padding: 0;
        border: none;
        box-shadow: none;
        background: white !important;
    }

    .header h1 {
        color: #14264f !important;
        font-size: 20px;
    }

    .header p {
        color: #8490a5 !important;
    }

    .stats {
        grid-template-columns: repeat(4, 1fr);
        gap: 8px;
    }

    .stat-card,
    .panel {
        box-shadow: none;
        border: 1px solid #ddd;
        padding: 10px;
        margin-bottom: 10px;
        break-inside: avoid;
    }

    .table-wrap {
        overflow: visible;
    }

    table {
        min-width: 0;
        width: 100%;
    }

    th, td {
        font-size: 7px;
        padding: 5px 3px;
    }

    th {
        background: #edf2fb !important;
        color: #172b4d !important;
        border-bottom: 1px solid #999;
    }

    .foto-kendaraan {
        width: 45px;
        height: 32px;
    }
}
</style>
</head>

<body>

<aside class="sidebar">

    <div class="brand">
        <div class="brand-icon">🅿️</div>
        <div class="logo">PARKIRKU</div>
    </div>

    <div class="logo-desc">PARKING MANAGEMENT SYSTEM</div>

    <div class="menu-title">MENU UTAMA</div>

    <a href="<?= site_url('admin') ?>">
        <span class="menu-icon">📊</span> Dashboard
    </a>

    <a href="<?= site_url('kendaraan') ?>">
        <span class="menu-icon">🚗</span> Data Kendaraan
    </a>

    <a href="<?= site_url('perangkat') ?>">
        <span class="menu-icon">⚙️</span> Monitoring Perangkat
    </a>

    <a href="<?= site_url('kartu-langganan') ?>">
        <span class="menu-icon">💳</span> Kartu Langganan
    </a>

    <a href="<?= site_url('riwayat-perangkat') ?>">
        <span class="menu-icon">📋</span> Riwayat Perangkat
    </a>

    <a href="<?= site_url('laporan') ?>" class="active">
        <span class="menu-icon">📈</span> Laporan Transaksi
    </a>

    <a href="<?= site_url('bantuan') ?>">
        <span class="menu-icon">🆘</span> Permintaan Bantuan

        <?php if (($totalBantuanMenunggu ?? 0) > 0): ?>
            <span class="badge-notif">
                <?= esc($totalBantuanMenunggu) ?>
            </span>
        <?php endif; ?>
    </a>

    <div class="menu-title">PENGATURAN</div>

    <a href="<?= site_url('change-password') ?>">
        <span class="menu-icon">🔐</span> Ubah Password
    </a>

    <a href="<?= site_url('logout') ?>">
        <span class="menu-icon">🚪</span> Logout
    </a>

</aside>

<main class="main">

<header class="header">
    <div>
        <h1>Laporan Transaksi</h1>
        <p>Ringkasan aktivitas dan pendapatan parkir PARKIRKU.</p>
    </div>

    <div class="profile">
        <div class="avatar">👤</div>
        <div>
            <?= esc($nama ?? 'Admin') ?>
            <div style="font-size:11px;color:#c5d0e4;font-weight:400;margin-top:3px;">
                Administrator
            </div>
        </div>
    </div>
</header>

<?php if (!empty($pesanHapus)): ?>
    <div class="notifikasi <?= ($jenisPesanHapus ?? '') === 'success' ? 'success' : 'error' ?>">
        <?= esc($pesanHapus) ?>
    </div>
<?php endif; ?>

<!-- FILTER PERIODE -->
<section class="filter">

    <div class="section-heading">
        <div>
            <h3>🔎 Filter Periode Laporan</h3>
            <p class="section-subtitle">
                Pilih rentang tanggal transaksi yang ingin ditampilkan.
            </p>
        </div>
    </div>

    <form method="GET" action="<?= base_url('laporan') ?>">

        <div class="field">
            <label>Tanggal Mulai</label>
            <input
                type="date"
                name="mulai"
                value="<?= esc($tanggalMulai) ?>"
                required>
        </div>

        <div class="field">
            <label>Tanggal Akhir</label>
            <input
                type="date"
                name="akhir"
                value="<?= esc($tanggalAkhir) ?>"
                required>
        </div>

        <button type="submit" class="primary-btn">
            🔍 Tampilkan Laporan
        </button>

        <button type="button" class="print-btn" onclick="window.print()">
            🖨️ Cetak Laporan
        </button>

    </form>
</section>

<!-- STATISTIK -->
<section class="stats">

    <div class="stat-card">
        <div class="stat-top">
            <p>Total Transaksi</p>
            <div class="stat-icon">📋</div>
        </div>
        <h2><?= number_format($totalTransaksi) ?></h2>
        <div class="stat-caption">Seluruh transaksi periode ini</div>
    </div>

    <div class="stat-card">
        <div class="stat-top">
            <p>Kendaraan Masuk</p>
            <div class="stat-icon">🚘</div>
        </div>
        <h2><?= number_format($totalMasuk) ?></h2>
        <div class="stat-caption">Kendaraan masih tercatat masuk</div>
    </div>

    <div class="stat-card">
        <div class="stat-top">
            <p>Kendaraan Keluar</p>
            <div class="stat-icon">🚗</div>
        </div>
        <h2><?= number_format($totalKeluar) ?></h2>
        <div class="stat-caption">Transaksi kendaraan selesai</div>
    </div>

    <div class="stat-card revenue">
        <div class="stat-top">
            <p>Total Pendapatan</p>
            <div class="stat-icon">💰</div>
        </div>
        <h2><?= rupiah($totalPendapatan) ?></h2>
        <div class="stat-caption">Pendapatan dari transaksi keluar</div>
    </div>

</section>

<!-- PENDAPATAN PER METODE -->
<section class="panel">

    <div class="section-heading">
        <div>
            <h3>💰 Pendapatan Berdasarkan Pembayaran</h3>
            <p class="section-subtitle">
                Rincian jumlah transaksi dan pendapatan setiap metode.
            </p>
        </div>
    </div>

    <div class="table-wrap">
        <table style="min-width:500px;">

            <thead>
                <tr>
                    <th>Metode Pembayaran</th>
                    <th>Jumlah Transaksi</th>
                    <th>Total Pendapatan</th>
                </tr>
            </thead>

            <tbody>

            <?php if (count($pendapatanMetode) > 0): ?>

                <?php foreach ($pendapatanMetode as $metode): ?>
                    <tr>
                        <td><?= esc($metode['metode']) ?></td>
                        <td><?= number_format($metode['jumlah']) ?></td>
                        <td>
                            <strong><?= rupiah($metode['pendapatan']) ?></strong>
                        </td>
                    </tr>
                <?php endforeach; ?>

            <?php else: ?>

                <tr>
                    <td colspan="3" class="empty">
                        Belum ada pembayaran pada periode ini.
                    </td>
                </tr>

            <?php endif; ?>

            </tbody>
        </table>
    </div>

</section>

<!-- RIWAYAT TRANSAKSI -->
<section class="panel">

    <div class="section-heading">
        <div>
            <h3>📋 Riwayat Transaksi Parkir</h3>
            <p class="section-subtitle">
                Daftar seluruh kendaraan dan pembayaran berdasarkan periode yang dipilih.
            </p>
        </div>
    </div>

    <div class="table-wrap">

        <table>

            <thead>
                <tr>
                    <th>No</th>
                    <th>Kode Tiket</th>
                    <th>Nomor Polisi</th>
                    <th>Jenis</th>
                    <th>Metode Masuk</th>
                    <th>Foto Masuk</th>
                    <th>Waktu Masuk</th>
                    <th>Foto Keluar</th>
                    <th>Waktu Keluar</th>
                    <th>Pembayaran</th>
                    <th>Biaya</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>

            <tbody>

            <?php if (count($transaksi) > 0): ?>

                <?php $no = 1; ?>

                <?php foreach ($transaksi as $row): ?>

                    <?php
                    $status = $row['status_tampilan'];
                    $fotoMasuk = $row['foto_masuk_url'];
                    $fotoKeluar = $row['foto_keluar_url'];

                    $detail = [
                        'kode' => $row['kode_tiket'] ?? '-',
                        'plat' => $row['nomor_polisi'] ?? '-',
                        'jenis' => $row['jenis'] ?? '-',
                        'merk' => $row['merk'] ?? '-',
                        'metode_masuk' => $row['metode_masuk'] ?? '-',
                        'masuk' => $row['waktu_masuk'] ?? '-',
                        'keluar' => $row['waktu_keluar'] ?? '',
                        'durasi' => $row['durasi'] ?? '-',
                        'pembayaran' => $row['pembayaran_tampilan'],
                        'biaya' => rupiah($row['biaya'] ?? 0),
                        'status' => $status,
                        'foto_masuk' => $fotoMasuk,
                        'foto_keluar' => $fotoKeluar
                    ];

                    $dataDetail = json_encode(
                        $detail,
                        JSON_HEX_APOS |
                        JSON_HEX_QUOT |
                        JSON_HEX_TAG |
                        JSON_HEX_AMP
                    );
                    ?>

                    <tr>

                        <td><?= $no++ ?></td>

                        <td><?= esc($row['kode_tiket'] ?? '-') ?></td>

                        <td>
                            <strong>
                                <?= esc($row['nomor_polisi'] ?? '-') ?>
                            </strong>
                        </td>

                        <td><?= esc($row['jenis'] ?? '-') ?></td>

                        <td><?= esc($row['metode_masuk'] ?? '-') ?></td>

                        <td>
                            <?php if ($fotoMasuk): ?>
                                <img
                                    src="<?= esc($fotoMasuk) ?>"
                                    class="foto-kendaraan"
                                    alt="Foto kendaraan masuk">
                            <?php else: ?>
                                <span class="foto-kosong">Belum ada foto</span>
                            <?php endif; ?>
                        </td>

                        <td><?= esc($row['waktu_masuk'] ?? '-') ?></td>

                        <td>
                            <?php if ($fotoKeluar): ?>
                                <img
                                    src="<?= esc($fotoKeluar) ?>"
                                    class="foto-kendaraan"
                                    alt="Foto kendaraan keluar">
                            <?php else: ?>
                                <span class="foto-kosong">Belum ada foto</span>
                            <?php endif; ?>
                        </td>

                        <td>
                            <?= !empty($row['waktu_keluar'])
                                ? esc($row['waktu_keluar'])
                                : '-' ?>
                        </td>

                        <td>
                            <?= esc($row['pembayaran_tampilan']) ?>
                        </td>

                        <td>
                            <strong>
                                <?= rupiah($row['biaya'] ?? 0) ?>
                            </strong>
                        </td>

                        <td>
                            <span class="status <?= $status === 'Keluar' ? 'status-keluar' : 'status-masuk' ?>">
                                <?= esc($status) ?>
                            </span>
                        </td>

                        <td>
                            <div style="display:flex;gap:7px;align-items:center;">

                                <button
                                    type="button"
                                    class="detail-btn"
                                    data-detail="<?= esc($dataDetail ?: '{}') ?>"
                                    onclick="bukaDetail(this)">
                                    Lihat Detail
                                </button>

                                <?php if ($status === 'Keluar'): ?>

                                    <form
                                        method="POST"
                                        action="<?= base_url('laporan/hapus/' . (int) $row['id']) ?>"
                                        onsubmit="return confirm('Yakin ingin menghapus riwayat transaksi ini? Data yang dihapus tidak dapat dikembalikan.');">

                                        <?= csrf_field() ?>

                                        <input
                                            type="hidden"
                                            name="mulai"
                                            value="<?= esc($tanggalMulai) ?>">

                                        <input
                                            type="hidden"
                                            name="akhir"
                                            value="<?= esc($tanggalAkhir) ?>">

                                        <button
                                            type="submit"
                                            class="hapus-btn">
                                            🗑️ Hapus
                                        </button>

                                    </form>

                                <?php endif; ?>

                            </div>
                        </td>

                    </tr>

                <?php endforeach; ?>

            <?php else: ?>

                <tr>
                    <td colspan="13" class="empty">
                        Belum ada transaksi pada periode ini.
                    </td>
                </tr>

            <?php endif; ?>

            </tbody>
        </table>

    </div>
</section>

</main>

<!-- MODAL DETAIL -->
<div class="modal" id="modalDetail">

    <div class="modal-content">

        <div class="modal-header">
            <h2>📋 Detail Transaksi Parkir</h2>
            <button
                type="button"
                class="close-modal"
                onclick="tutupDetail()">
                ✕
            </button>
        </div>

        <div class="detail-grid">

            <div class="detail-item">
                <small>Kode Tiket</small>
                <strong id="dKode"></strong>
            </div>

            <div class="detail-item">
                <small>Nomor Polisi</small>
                <strong id="dPlat"></strong>
            </div>

            <div class="detail-item">
                <small>Jenis Kendaraan</small>
                <strong id="dJenis"></strong>
            </div>

            <div class="detail-item">
                <small>Merk Kendaraan</small>
                <strong id="dMerk"></strong>
            </div>

            <div class="detail-item">
                <small>Metode Masuk</small>
                <strong id="dMetodeMasuk"></strong>
            </div>

            <div class="detail-item">
                <small>Waktu Masuk</small>
                <strong id="dMasuk"></strong>
            </div>

            <div class="detail-item">
                <small>Waktu Keluar</small>
                <strong id="dKeluar"></strong>
            </div>

            <div class="detail-item">
                <small>Durasi Parkir</small>
                <strong id="dDurasi"></strong>
            </div>

            <div class="detail-item">
                <small>Metode Pembayaran</small>
                <strong id="dPembayaran"></strong>
            </div>

            <div class="detail-item">
                <small>Biaya Parkir</small>
                <strong id="dBiaya"></strong>
            </div>

            <div class="detail-item">
                <small>Status</small>
                <strong id="dStatus"></strong>
            </div>

        </div>

        <div class="detail-foto">

            <h3>📷 Foto Kendaraan</h3>

            <div>
                <strong>Foto Masuk</strong>
                <div id="fotoMasukDetail"></div>
            </div>

            <div style="margin-top:18px;">
                <strong>Foto Keluar</strong>
                <div id="fotoKeluarDetail"></div>
            </div>

        </div>

    </div>
</div>

<script>
function bukaDetail(tombol) {
    let data;

    try {
        data = JSON.parse(tombol.dataset.detail);
    } catch (error) {
        alert("Data detail transaksi tidak dapat dibaca.");
        return;
    }

    document.getElementById("dKode").textContent = data.kode;
    document.getElementById("dPlat").textContent = data.plat;
    document.getElementById("dJenis").textContent = data.jenis;
    document.getElementById("dMerk").textContent = data.merk;
    document.getElementById("dMetodeMasuk").textContent = data.metode_masuk;
    document.getElementById("dMasuk").textContent = data.masuk;
    document.getElementById("dKeluar").textContent =
        data.keluar || "Masih Parkir";

    document.getElementById("dDurasi").textContent =
        data.status === "Keluar"
            ? data.durasi
            : data.durasi + " (sementara)";

    document.getElementById("dPembayaran").textContent = data.pembayaran;
    document.getElementById("dBiaya").textContent = data.biaya;
    document.getElementById("dStatus").textContent = data.status;

    tampilkanFoto("fotoMasukDetail", data.foto_masuk);
    tampilkanFoto("fotoKeluarDetail", data.foto_keluar);

    document.getElementById("modalDetail").style.display = "flex";
}

function tampilkanFoto(id, sumber) {
    const wadah = document.getElementById(id);
    wadah.innerHTML = "";

    if (sumber) {
        const gambar = document.createElement("img");
        gambar.src = sumber;
        gambar.alt = "Foto kendaraan";

        gambar.onerror = function() {
            wadah.textContent = "Foto tidak dapat ditampilkan.";
        };

        wadah.appendChild(gambar);
    } else {
        const teks = document.createElement("div");
        teks.className = "foto-detail-kosong";
        teks.textContent = "Belum ada foto";
        wadah.appendChild(teks);
    }
}

function tutupDetail() {
    document.getElementById("modalDetail").style.display = "none";
}

document.getElementById("modalDetail").addEventListener("click", function(e) {
    if (e.target === this) {
        tutupDetail();
    }
});

document.addEventListener("keydown", function(e) {
    if (e.key === "Escape") {
        tutupDetail();
    }
});
</script>

</body>
</html>
