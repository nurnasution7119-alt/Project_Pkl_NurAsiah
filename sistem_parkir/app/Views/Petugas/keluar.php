<?php
$namaPetugas = $namaPetugas ?? 'Petugas';
$pesan = $pesan ?? '';
$jenisPesan = $jenisPesan ?? '';
$kodeScan = $kodeScan ?? '';
$transaksiScan = $transaksiScan ?? null;
$perhitungan = $perhitungan ?? null;
$struk = $struk ?? null;
$palangBaruTerbuka = $palangBaruTerbuka ?? false;
$daftarKartuNfc = $daftarKartuNfc ?? [];
$daftarKartuLangganan = $daftarKartuLangganan ?? [];
$daftarKendaraan = $daftarKendaraan ?? [];
$daftarKendaraanKeluar = $daftarKendaraanKeluar ?? [];
$totalKendaraan = $totalKendaraan ?? 0;

function formatRupiahKeluar($nilai)
{
    return 'Rp' . number_format((float) $nilai, 0, ',', '.');
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Kendaraan Keluar - PARKIRKU</title>

<script src="https://unpkg.com/html5-qrcode"></script>

<style>
* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
    font-family: Arial, sans-serif;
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
}

.sidebar {
    width: 250px;
    min-height: 100vh;
    background: linear-gradient(180deg, var(--navy), #0b1530);
    color: white;
    position: fixed;
    top: 0;
    left: 0;
    padding: 27px 18px;
}

.logo {
    font-size: 23px;
    font-weight: bold;
    padding: 0 12px;
    letter-spacing: .5px;
    margin-bottom: 8px;
}

.logo-sub {
    color: #b8c4d8;
    font-size: 11px;
    letter-spacing: 1px;
    padding: 0 12px 27px;
    border-bottom: 1px solid rgba(255,255,255,.12);
    margin-bottom: 27px;
}

.menu-title {
    color: #8e9db8;
    font-size: 11px;
    font-weight: bold;
    padding: 0 12px;
    margin: 22px 0 10px;
    letter-spacing: 1.5px;
}

.sidebar a {
    display: block;
    color: #d8e0ee;
    text-decoration: none;
    padding: 13px 15px;
    margin-bottom: 7px;
    border-radius: 8px;
    border-left: 4px solid transparent;
    font-size: 14px;
    transition: .2s;
}

.sidebar a:hover {
    background: rgba(255,255,255,.08);
    color: white;
}

.sidebar a.active {
    background: var(--blue);
    border-left-color: var(--gold);
    color: white;
    font-weight: bold;
}

.sidebar a.logout {
    margin-top: 35px;
    background: #a8323e;
}

.sidebar a.logout:hover {
    background: #c43d4b;
}

.main {
    margin-left: 250px;
    padding: 30px;
}

.topbar {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 15px;
    background: linear-gradient(110deg, var(--navy), var(--navy-light));
    color: white;
    padding: 18px 24px;
    border-radius: 12px;
    border-bottom: 3px solid var(--gold);
    box-shadow: 0 5px 16px rgba(16,29,58,.12);
    margin-bottom: 25px;
}

.header h1 {
    color: white;
    font-size: 26px;
    margin-bottom: 7px;
}

.header p {
    color: #c4cee0;
    font-size: 14px;
}

.profile {
    display: flex;
    align-items: center;
    gap: 11px;
}

.avatar {
    width: 39px;
    height: 39px;
    background: var(--gold-light);
    color: var(--navy);
    border: 2px solid var(--gold);
    border-radius: 50%;
    display: flex;
    justify-content: center;
    align-items: center;
    font-weight: bold;
}

.profile-name {
    font-size: 13px;
    font-weight: bold;
    color: white;
}

.profile-role {
    color: #c4cee0;
    font-size: 11px;
    margin-top: 4px;
}

.welcome {
    background: linear-gradient(115deg, #14264a, #24477d);
    color: white;
    padding: 25px;
    border-radius: 15px;
    border-left: 5px solid var(--gold);
    box-shadow: 0 5px 16px rgba(16,29,58,.12);
    margin-bottom: 23px;
}

.welcome h2 {
    font-size: 21px;
    margin-bottom: 9px;
}

.welcome p {
    font-size: 14px;
    line-height: 1.6;
    color: #dbeafe;
}

.card {
    background: white;
    padding: 24px;
    border-radius: 12px;
    border: 1px solid var(--border);
    border-top: 3px solid var(--gold);
    box-shadow: 0 4px 13px rgba(16,29,58,.045);
    margin-bottom: 22px;
}

.card h2 {
    color: var(--navy);
    font-size: 18px;
    margin-bottom: 18px;
}

.stat-card {
    display: flex;
    align-items: center;
    gap: 16px;
    margin-bottom: 22px;
}

.stat-icon {
    width: 53px;
    height: 53px;
    background: var(--gold-light);
    color: var(--navy);
    border-radius: 12px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 24px;
}

.stat-label {
    color: #64748b;
    font-size: 13px;
    margin-bottom: 5px;
}

.stat-number {
    font-size: 25px;
    font-weight: bold;
    color: var(--navy);
}

.alert {
    padding: 15px 18px;
    border-radius: 10px;
    margin-bottom: 20px;
    font-size: 14px;
}

.success {
    background: #e6f5eb;
    color: #187342;
}

.error {
    background: #fee2e2;
    color: #991b1b;
}

.scanner {
    max-width: 550px;
    margin: auto;
    text-align: center;
}

.scanner-info {
    color: #64748b;
    font-size: 13px;
    margin: 12px 0;
}

#reader {
    width: 100%;
    max-width: 450px;
    margin: 15px auto;
    border: 1px solid var(--border);
    border-radius: 12px;
    overflow: hidden;
    background: #f8fafc;
}

label {
    display: block;
    text-align: left;
    font-weight: bold;
    font-size: 13px;
    margin-top: 17px;
    margin-bottom: 8px;
}

input[type="text"], select {
    width: 100%;
    padding: 12px 13px;
    border: 1px solid #d5dce8;
    border-radius: 9px;
    margin: 5px 0 10px;
    font-size: 14px;
    background: white;
    outline: none;
}

input:focus, select:focus {
    border-color: var(--gold);
    box-shadow: 0 0 0 3px rgba(214,173,85,.13);
}

button {
    border: none;
    padding: 11px 16px;
    border-radius: 8px;
    cursor: pointer;
    font-weight: bold;
    font-size: 13px;
    margin: 4px 2px;
    transition: .2s;
}

.btn-blue, .btn-dark, .btn-green, .btn-print {
    background: var(--navy);
    color: white;
    border-bottom: 2px solid var(--gold);
}

button:hover {
    background: var(--blue);
}

button:disabled {
    background: #94a3b8;
    border-bottom-color: transparent;
    cursor: not-allowed;
}

.preview {
    border: 1px solid #d6dfed;
    border-left: 4px solid var(--gold);
    background: #f8fafc;
    border-radius: 12px;
    padding: 20px;
    margin-top: 22px;
}

.preview h3 {
    color: var(--navy);
    margin-bottom: 16px;
}

.preview p {
    margin: 10px 0;
    font-size: 14px;
}

.total {
    background: white;
    padding: 17px;
    border-radius: 9px;
    margin: 17px 0;
    border: 1px solid var(--border);
}

.total strong {
    font-size: 22px;
    color: var(--navy);
}

.metode-box {
    background: white;
    padding: 16px;
    border: 1px solid var(--border);
    border-radius: 9px;
    margin-top: 15px;
}

.btn-print {
    width: 100%;
    margin-top: 15px;
    padding: 13px;
}

.badge {
    display: inline-block;
    background: #e6f5eb;
    color: #187342;
    padding: 6px 10px;
    border-radius: 20px;
    font-size: 11px;
    font-weight: bold;
}

.jumlah {
    display: inline-block;
    background: var(--gold-light);
    color: var(--navy);
    border: 1px solid var(--gold);
    padding: 9px 14px;
    border-radius: 8px;
    font-size: 13px;
    font-weight: bold;
    margin-bottom: 18px;
}

.table-wrapper {
    overflow-x: auto;
    border-radius: 9px;
}

table {
    width: 100%;
    border-collapse: collapse;
    min-width: 750px;
}

th, td {
    padding: 13px;
    border-bottom: 1px solid #e2e8f0;
    text-align: left;
    font-size: 13px;
}

th {
    background: var(--navy);
    color: var(--gold);
}

td {
    color: #334155;
}

tbody tr:hover {
    background: #f8faff;
}

.empty {
    text-align: center;
    color: #64748b;
    padding: 25px;
}

.struk-card {
    max-width: 500px;
    margin: 0 auto 23px;
    border: 1px dashed var(--gold);
}

.struk-header {
    text-align: center;
    border-bottom: 1px dashed #94a3b8;
    padding-bottom: 15px;
    margin-bottom: 15px;
}

.struk-header h2 {
    color: var(--navy);
    font-size: 25px;
    margin-bottom: 6px;
}

.struk-header p {
    color: #64748b;
    font-size: 13px;
    margin: 5px 0;
}

.struk-detail p {
    display: flex;
    justify-content: space-between;
    gap: 15px;
    margin: 12px 0;
    font-size: 13px;
}

.struk-detail p span:last-child {
    text-align: right;
    overflow-wrap: anywhere;
}

.struk-total {
    border-top: 1px dashed #94a3b8;
    border-bottom: 1px dashed #94a3b8;
    padding: 15px 0;
    margin-top: 15px;
    text-align: center;
}

.struk-total strong {
    display: block;
    font-size: 25px;
    color: var(--navy);
    margin-top: 8px;
}

.struk-footer {
    text-align: center;
    color: #64748b;
    font-size: 13px;
    margin-top: 15px;
}

.struk-footer p {
    margin: 5px 0;
}

.langganan-info {
    background: var(--gold-light);
    border: 1px solid var(--gold);
    color: var(--navy);
    padding: 13px;
    border-radius: 8px;
    font-size: 13px;
    line-height: 1.6;
    margin: 12px 0;
}

.info-kartu {
    font-size: 13px;
    color: #64748b;
    margin-top: 4px;
    line-height: 1.5;
}

#hasilFotoKeluar {
    border: 2px solid var(--gold);
}

@media(max-width:900px) {
    .sidebar {
        width: 220px;
    }

    .main {
        margin-left: 220px;
        padding: 22px;
    }
}

@media(max-width:700px) {
    .sidebar {
        width: 100%;
        min-height: auto;
        position: relative;
    }

    .logo-sub {
        margin-bottom: 15px;
    }

    .main {
        margin-left: 0;
        padding: 18px;
    }

    .topbar {
        align-items: flex-start;
        flex-direction: column;
    }

    .header h1 {
        font-size: 23px;
    }
}

@media print {
    body * {
        visibility: hidden !important;
    }

    #strukPembayaran,
    #strukPembayaran * {
        visibility: visible !important;
    }

    #strukPembayaran {
        position: absolute;
        left: 0;
        top: 0;
        width: 75mm;
        max-width: 75mm;
        margin: 0;
        padding: 10px;
        box-shadow: none;
        border: none;
        background: white;
        color: black;
    }

    #strukPembayaran h2,
    #strukPembayaran p,
    #strukPembayaran strong {
        color: black;
    }

    .no-print {
        display: none !important;
    }

    @page {
        size: 80mm auto;
        margin: 3mm;
    }
}
</style>
</head>

<body>

<aside class="sidebar">
    <div class="logo">🅿️ PARKIRKU</div>
    <div class="logo-sub">SISTEM INFORMASI PARKIR</div>

    <div class="menu-title">MENU UTAMA</div>

    <a href="<?= site_url('petugas') ?>">▦ Dashboard</a>
    <a href="<?= site_url('petugas/masuk') ?>">🚗 Kendaraan Masuk</a>
    <a href="<?= site_url('petugas/keluar') ?>" class="active">🚘 Kendaraan Keluar</a>
    <a href="<?= site_url('petugas/riwayat') ?>">📋 Riwayat Transaksi</a>
    <a href="<?= site_url('petugas/bantuan') ?>">🆘 Bantuan</a>

    <a href="<?= site_url('logout') ?>" class="logout">↪ Logout</a>
</aside>

<main class="main">

    <div class="topbar">
        <div class="header">
            <h1>Kendaraan Keluar</h1>
            <p>Kelola pembayaran dan pencatatan kendaraan keluar dari area parkir.</p>
        </div>

        <div class="profile">
            <div class="avatar">
                <?= esc(strtoupper(substr($namaPetugas, 0, 1))) ?>
            </div>
            <div>
                <div class="profile-name"><?= esc($namaPetugas) ?></div>
                <div class="profile-role">Petugas Parkir</div>
            </div>
        </div>
    </div>

    <div class="welcome">
        <h2>🚘 Pencatatan Kendaraan Keluar</h2>
        <p>Scan QR tiket atau masukkan kode tiket untuk menghitung biaya dan memproses kendaraan keluar.</p>
    </div>

    <?php if ($pesan !== ''): ?>
        <div class="alert <?= esc($jenisPesan) ?>">
            <?= esc($pesan) ?>
        </div>
    <?php endif; ?>

    <?php if ($struk): ?>
        <div class="card struk-card" id="strukPembayaran">

            <div class="struk-header">
                <h2>🅿️ PARKIRKU</h2>
                <p>Bukti Pembayaran Parkir</p>
                <p>Terima kasih telah menggunakan layanan kami</p>
            </div>

            <div class="struk-detail">
                <p><span>Nomor Transaksi</span><span>#<?= (int) $struk['id'] ?></span></p>
                <p><span>Kode Tiket</span><span><?= esc($struk['kode_tiket']) ?></span></p>
                <p><span>Nomor Polisi</span><span><?= esc($struk['nomor_polisi']) ?></span></p>
                <p><span>Jenis Kendaraan</span><span><?= esc($struk['jenis_kendaraan']) ?></span></p>
                <p><span>Merk</span><span><?= esc($struk['merk'] ?: '-') ?></span></p>
                <p><span>Warna</span><span><?= esc($struk['warna'] ?: '-') ?></span></p>
                <p><span>Metode Masuk</span><span><?= esc($struk['metode_masuk']) ?></span></p>
                <p><span>Waktu Masuk</span><span><?= esc($struk['waktu_masuk']) ?></span></p>
                <p><span>Waktu Keluar</span><span><?= esc($struk['waktu_keluar']) ?></span></p>
                <p><span>Pembayaran</span><span><?= esc($struk['metode_pembayaran']) ?></span></p>
            </div>

            <?php if (!empty($struk['foto_keluar'])): ?>
                <div style="text-align:center;margin-top:15px;">
                    <p style="font-size:12px;margin-bottom:8px;">Foto Kendaraan Keluar</p>
                    <img
                        src="<?= base_url($struk['foto_keluar']) ?>"
                        alt="Foto kendaraan keluar"
                        style="width:100%;max-width:250px;border-radius:8px;"
                    >
                </div>
            <?php endif; ?>

            <?php if ($palangBaruTerbuka): ?>
                <div
                    id="statusPalangKeluar"
                    style="padding:12px;margin-top:15px;border-radius:8px;background:#dbeafe;color:#1e40af;font-size:13px;text-align:center;"
                >
                    Transaksi berhasil. Palang telah diperintahkan untuk terbuka.
                </div>
            <?php endif; ?>

            <div class="struk-total">
                <p>TOTAL PEMBAYARAN</p>
                <strong><?= formatRupiahKeluar($struk['biaya']) ?></strong>

                <?php if ($struk['metode_pembayaran'] === 'Langganan'): ?>
                    <p style="font-size:12px;margin-top:8px;">Termasuk dalam masa langganan</p>
                <?php endif; ?>
            </div>

            <div class="struk-footer">
                <p>Pembayaran berhasil.</p>
                <p>Semoga perjalanan Anda menyenangkan.</p>
                <p>--- PARKIRKU ---</p>
            </div>

            <button type="button" class="btn-print no-print" onclick="window.print()">
                🖨️ Cetak Struk
            </button>
        </div>
    <?php endif; ?>

    <div class="card">
        <h2>📷 Scan QR Code Tiket</h2>

        <div class="scanner">
            <div id="reader"></div>

            <button type="button" class="btn-blue" id="startCamera">📷 Buka Kamera</button>
            <button type="button" class="btn-dark" id="stopCamera">Tutup Kamera</button>

            <p class="scanner-info" id="scannerInfo">
                Tekan Buka Kamera, lalu arahkan kamera ke QR Code tiket.
            </p>

            <form method="POST" action="<?= site_url('petugas/keluar') ?>" id="scanForm">
                <?= csrf_field() ?>
                <input type="hidden" name="cari_tiket" value="1">

                <label for="kode_tiket">Masukkan kode tiket secara manual:</label>
                <input
                    type="text"
                    name="kode_tiket"
                    id="kode_tiket"
                    placeholder="Masukkan kode tiket"
                    value="<?= esc($kodeScan) ?>"
                    required
                >

                <button type="submit" class="btn-blue">🔍 Cari Tiket</button>
            </form>
        </div>

        <?php if ($transaksiScan && $perhitungan): ?>
            <div class="preview">
                <h3>✓ Tiket Berhasil Ditemukan</h3>

                <p><strong>Kode Tiket:</strong> <?= esc($transaksiScan['kode_tiket'] ?: '-') ?></p>
                <p><strong>Nomor Polisi:</strong> <?= esc($transaksiScan['nomor_polisi']) ?></p>
                <p><strong>Jenis Kendaraan:</strong> <?= esc($transaksiScan['jenis_kendaraan']) ?></p>
                <p><strong>Merk:</strong> <?= esc($transaksiScan['merk'] ?: '-') ?></p>
                <p><strong>Warna:</strong> <?= esc($transaksiScan['warna'] ?: '-') ?></p>
                <p><strong>Metode Masuk:</strong> <?= esc($transaksiScan['metode_masuk']) ?></p>
                <p><strong>Waktu Masuk:</strong> <?= esc($transaksiScan['waktu_masuk']) ?></p>
                <p><strong>Status:</strong> <span class="badge">Masih Parkir</span></p>

                <?php if ($transaksiScan['metode_masuk'] === 'NFC'): ?>
                    <p style="color:#1d4ed8;font-weight:bold;">
                        Kendaraan ini masuk menggunakan NFC. Gunakan kartu NFC yang sama saat keluar.
                    </p>
                <?php elseif ($transaksiScan['metode_masuk'] === 'Langganan'): ?>
                    <div class="langganan-info">
                        <strong>🪪 Kendaraan menggunakan kartu langganan.</strong><br>
                        Pilih kartu langganan yang sama saat kendaraan masuk.
                        Jika kartu masih aktif dan berlaku, kendaraan dapat keluar tanpa biaya tambahan.
                    </div>
                <?php endif; ?>

                <div class="total">
                    <?php if ($transaksiScan['metode_masuk'] === 'Langganan'): ?>
                        <p>Metode Parkir: Langganan</p>
                        <p style="margin-top:12px;">Biaya tambahan saat keluar:</p>
                        <strong>Rp0</strong>
                        <p style="font-size:12px;color:#64748b;margin-top:8px;">
                            Biaya parkir termasuk dalam masa langganan.
                        </p>
                    <?php else: ?>
                        <p>Durasi Parkir</p>
                        <strong><?= (int) $perhitungan['jam'] ?> Jam</strong>

                        <p style="margin-top:12px;">
                            Tarif per Jam: <?= formatRupiahKeluar($perhitungan['tarif']) ?>
                        </p>

                        <p>Total yang harus dibayar:</p>
                        <strong><?= formatRupiahKeluar($perhitungan['biaya']) ?></strong>
                    <?php endif; ?>
                </div>
                                <form method="POST" action="<?= site_url('petugas/keluar') ?>" id="paymentForm">
                    <?= csrf_field() ?>
                    <input type="hidden" name="transaksi_id" value="<?= (int) $transaksiScan['id'] ?>">

                    <div class="metode-box">
                        <h3 style="margin-bottom:12px;">📷 Foto Kendaraan Keluar</h3>

                        <p style="font-size:13px;color:#64748b;margin-bottom:12px;">
                            Ambil foto kendaraan sebelum menyelesaikan transaksi.
                        </p>

                        <video
                            id="videoKeluar"
                            autoplay
                            playsinline
                            muted
                            style="display:none;width:100%;max-width:450px;border-radius:10px;background:#0f172a;"
                        ></video>

                        <canvas id="canvasKeluar" style="display:none;"></canvas>

                        <img
                            id="hasilFotoKeluar"
                            alt="Foto kendaraan keluar"
                            style="display:none;width:100%;max-width:450px;border-radius:10px;margin-top:12px;"
                        >

                        <input
                            type="hidden"
                            name="foto_kendaraan_keluar"
                            id="foto_kendaraan_keluar"
                        >

                        <div style="margin-top:12px;">
                            <button type="button" class="btn-blue" id="bukaKameraKeluar">
                                📷 Buka Kamera
                            </button>

                            <button type="button" class="btn-dark" id="matikanKameraKeluar">
                                Matikan Kamera
                            </button>

                            <button type="button" class="btn-green" id="ambilFotoKeluar">
                                Ambil Foto
                            </button>

                            <button type="button" class="btn-dark" id="ulangFotoKeluar" style="display:none;">
                                Ambil Ulang
                            </button>
                        </div>

                        <p id="statusFotoKeluar" style="font-size:13px;color:#64748b;margin-top:10px;">
                            Foto kendaraan wajib diambil sebelum proses keluar.
                        </p>
                    </div>

                    <div class="metode-box">
                        <label for="metode_pembayaran">Pilih Metode Pembayaran</label>

                        <select name="metode_pembayaran" id="metode_pembayaran" required>
                            <?php if ($transaksiScan['metode_masuk'] === 'NFC'): ?>
                                <option value="NFC">NFC (Wajib kartu yang sama)</option>
                            <?php elseif ($transaksiScan['metode_masuk'] === 'Langganan'): ?>
                                <option value="Langganan">Kartu Langganan (Tanpa biaya tambahan)</option>
                            <?php else: ?>
                                <option value="Tunai">Tunai</option>
                                <option value="NFC">NFC</option>
                            <?php endif; ?>
                        </select>

                        <div id="nfcArea" style="display:none">
                            <label for="kartu_nfc_id">Pilih Kartu NFC</label>

                            <select name="kartu_nfc_id" id="kartu_nfc_id">
                                <option value="">-- Pilih Kartu NFC --</option>

                                <?php foreach ($daftarKartuNfc as $kartu): ?>
                                    <option
                                        value="<?= (int) $kartu['id'] ?>"
                                        <?= (
                                            !empty($transaksiScan['kartu_nfc_id']) &&
                                            (int) $transaksiScan['kartu_nfc_id'] === (int) $kartu['id']
                                        ) ? 'selected' : '' ?>
                                    >
                                        <?= esc($kartu['nomor_kartu']) ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>

                            <?php if (count($daftarKartuNfc) === 0): ?>
                                <p class="info-kartu" style="color:#991b1b;">
                                    Belum ada kartu NFC aktif.
                                </p>
                            <?php else: ?>
                                <p class="info-kartu">
                                    Pilih kartu NFC yang digunakan saat kendaraan masuk.
                                    Sistem akan memeriksa kecocokan kartu dan saldo secara otomatis.
                                </p>
                            <?php endif; ?>
                        </div>

                        <div id="langgananArea" style="display:none">
                            <label for="kartu_langganan_id">Pilih Kartu Langganan</label>

                            <select name="kartu_langganan_id" id="kartu_langganan_id">
                                <option value="">-- Pilih Kartu Langganan --</option>

                                <?php foreach ($daftarKartuLangganan as $kartu): ?>
                                    <option
                                        value="<?= (int) $kartu['id'] ?>"
                                        <?= (
                                            !empty($transaksiScan['kartu_langganan_id']) &&
                                            (int) $transaksiScan['kartu_langganan_id'] === (int) $kartu['id']
                                        ) ? 'selected' : '' ?>
                                    >
                                        <?= esc($kartu['nomor_kartu']) ?>
                                        (<?= esc($kartu['tanggal_mulai']) ?>
                                        s/d <?= esc($kartu['tanggal_berakhir']) ?>)
                                    </option>
                                <?php endforeach; ?>
                            </select>

                            <?php if (count($daftarKartuLangganan) === 0): ?>
                                <p class="info-kartu" style="color:#991b1b;">
                                    Belum ada kartu langganan aktif.
                                </p>
                            <?php else: ?>
                                <p class="info-kartu">
                                    Pilih kartu yang sama dengan kartu saat kendaraan masuk.
                                    Sistem akan memeriksa kecocokan kartu, kendaraan, status, dan masa berlaku.
                                </p>
                            <?php endif; ?>
                        </div>

                        <button
                            type="submit"
                            name="bayar_keluar"
                            value="1"
                            class="btn-green"
                        >
                            ✓ Proses Kendaraan Keluar
                        </button>
                    </div>
                </form>
            </div>
        <?php endif; ?>
    </div>

    <div class="card">
        <h2>📋 Daftar Kendaraan Masih Parkir</h2>

        <div class="stat-card">
            <div class="stat-icon">🚗</div>
            <div>
                <div class="stat-label">Kendaraan Sedang Parkir</div>
                <div class="stat-number"><?= (int) $totalKendaraan ?></div>
            </div>
        </div>

        <div class="table-wrapper">
            <table>
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nomor Polisi</th>
                        <th>Jenis</th>
                        <th>Merk</th>
                        <th>Warna</th>
                        <th>Metode Masuk</th>
                        <th>Waktu Masuk</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>
                <?php if ($totalKendaraan > 0): ?>
                    <?php foreach ($daftarKendaraan as $no => $kendaraan): ?>
                        <tr>
                            <td><?= $no + 1 ?></td>
                            <td><?= esc($kendaraan['nomor_polisi']) ?></td>
                            <td><?= esc($kendaraan['jenis_kendaraan']) ?></td>
                            <td><?= esc($kendaraan['merk'] ?: '-') ?></td>
                            <td><?= esc($kendaraan['warna'] ?: '-') ?></td>
                            <td><?= esc($kendaraan['metode_masuk']) ?></td>
                            <td><?= esc($kendaraan['waktu_masuk']) ?></td>
                            <td><span class="badge">Masuk</span></td>
                            <td>
                                <form method="POST" action="<?= site_url('petugas/keluar') ?>">
                                    <?= csrf_field() ?>
                                    <input
                                        type="hidden"
                                        name="pilih_transaksi_id"
                                        value="<?= (int) $kendaraan['id'] ?>"
                                    >
                                    <button type="submit" class="btn-blue">Pilih</button>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="9" class="empty">
                            Belum ada kendaraan yang masih parkir.
                        </td>
                    </tr>
                <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

    <!-- DAFTAR KENDARAAN SUDAH KELUAR -->
    <div class="card">
        <h2>🚘 Daftar Kendaraan Sudah Keluar</h2>

        <div class="table-wrapper">
            <table>
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nomor Polisi</th>
                        <th>Jenis</th>
                        <th>Merk</th>
                        <th>Waktu Masuk</th>
                        <th>Waktu Keluar</th>
                        <th>Durasi Parkir</th>
                        <th>Biaya</th>
                        <th>Pembayaran</th>
                        <th>Foto Keluar</th>
                        <th>Status</th>
                    </tr>
                </thead>

                <tbody>
                    <?php if (!empty($daftarKendaraanKeluar)): ?>
                        <?php foreach ($daftarKendaraanKeluar as $no => $kendaraan): ?>
                            <tr>
                                <td><?= $no + 1 ?></td>
                                <td><?= esc($kendaraan['nomor_polisi'] ?? '-') ?></td>
                                <td><?= esc($kendaraan['jenis_kendaraan'] ?? '-') ?></td>
                                <td><?= esc($kendaraan['merk'] ?? '-') ?></td>
                                <td><?= esc($kendaraan['waktu_masuk'] ?? '-') ?></td>
                                <td><?= esc($kendaraan['waktu_keluar'] ?? '-') ?></td>
                                <td><?= esc($kendaraan['durasi_format'] ?? '-') ?></td>
                                <td><?= formatRupiahKeluar($kendaraan['biaya'] ?? 0) ?></td>
                                <td><?= esc($kendaraan['metode_pembayaran'] ?? '-') ?></td>
                                <td>
                                    <?php if (!empty($kendaraan['foto_keluar'])): ?>
                                        <a
                                            href="<?= base_url($kendaraan['foto_keluar']) ?>"
                                            target="_blank"
                                        >
                                            Lihat Foto
                                        </a>
                                    <?php else: ?>
                                        -
                                    <?php endif; ?>
                                </td>
                                <td><span class="badge">Keluar</span></td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="11" class="empty">
                                Belum ada kendaraan yang tercatat keluar.
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

    <div class="card">
        <h2>💰 Informasi Tarif Parkir</h2>
        <p>Motor: <strong>Rp2.000/jam</strong></p>
        <p style="margin-top:10px;">Mobil: <strong>Rp5.000/jam</strong></p>
        <p style="margin-top:10px;color:#64748b;font-size:13px;">
            Tarif sebenarnya mengikuti data pada tabel tarif_parkir.
            Minimal perhitungan 1 jam dan dibulatkan ke atas.
            Kendaraan langganan tidak dikenakan biaya tambahan selama kartu masih berlaku.
        </p>
    </div>

</main>

<script>
// SCAN QR CODE
const startButton = document.getElementById("startCamera");
const stopButton = document.getElementById("stopCamera");
const scannerInfo = document.getElementById("scannerInfo");
const kodeInput = document.getElementById("kode_tiket");
const scanForm = document.getElementById("scanForm");

let html5QrCode = null;
let kameraAktif = false;

async function mulaiKamera() {
    try {
        if (typeof Html5Qrcode === "undefined") {
            scannerInfo.textContent = "Library QR Code gagal dimuat.";
            return;
        }

        scannerInfo.textContent = "Mencari kamera...";

        const cameras = await Html5Qrcode.getCameras();

        if (!cameras || cameras.length === 0) {
            scannerInfo.textContent = "Kamera tidak ditemukan.";
            return;
        }

        html5QrCode = new Html5Qrcode("reader");

        scannerInfo.textContent = "Mengaktifkan kamera...";

        await html5QrCode.start(
            cameras[0].id,
            {
                fps: 15,
                qrbox: { width: 250, height: 250 }
            },
            async (decodedText) => {
                if (!kameraAktif) return;

                kameraAktif = false;
                kodeInput.value = decodedText;
                scannerInfo.textContent = "QR berhasil dibaca. Mencari tiket...";

                try {
                    await html5QrCode.stop();
                    html5QrCode.clear();
                } catch (error) {
                    console.log(error);
                }

                scanForm.requestSubmit();
            },
            () => {}
        );

        kameraAktif = true;
        scannerInfo.textContent =
            "Kamera aktif. Arahkan QR Code ke kotak pemindai.";

    } catch (error) {
        kameraAktif = false;
        scannerInfo.textContent = "Gagal membuka kamera: " + error;
        console.error(error);
    }
}

async function hentikanKamera() {
    kameraAktif = false;

    if (html5QrCode) {
        try {
            if (html5QrCode.isScanning) {
                await html5QrCode.stop();
            }

            html5QrCode.clear();

        } catch (error) {
            console.log(error);
        }

        html5QrCode = null;
    }

    scannerInfo.textContent = "Kamera sudah ditutup.";
}

startButton.addEventListener("click", mulaiKamera);
stopButton.addEventListener("click", hentikanKamera);

// PILIHAN METODE PEMBAYARAN
const metodePembayaran = document.getElementById("metode_pembayaran");
const nfcArea = document.getElementById("nfcArea");
const kartuNfcSelect = document.getElementById("kartu_nfc_id");
const langgananArea = document.getElementById("langgananArea");
const kartuLanggananSelect = document.getElementById("kartu_langganan_id");

function aturMetodePembayaran() {
    if (!metodePembayaran) return;

    const metode = metodePembayaran.value;

    if (nfcArea) {
        nfcArea.style.display = metode === "NFC" ? "block" : "none";
    }

    if (kartuNfcSelect) {
        kartuNfcSelect.required = metode === "NFC";

        if (metode !== "NFC") {
            kartuNfcSelect.value = "";
        }
    }

    if (langgananArea) {
        langgananArea.style.display =
            metode === "Langganan" ? "block" : "none";
    }

    if (kartuLanggananSelect) {
        kartuLanggananSelect.required = metode === "Langganan";
    }
}

if (metodePembayaran) {
    metodePembayaran.addEventListener("change", aturMetodePembayaran);
    aturMetodePembayaran();
}

// KAMERA FOTO KENDARAAN KELUAR
const videoKeluar = document.getElementById("videoKeluar");
const canvasKeluar = document.getElementById("canvasKeluar");
const hasilFotoKeluar = document.getElementById("hasilFotoKeluar");
const inputFotoKeluar = document.getElementById("foto_kendaraan_keluar");

const tombolBukaFoto = document.getElementById("bukaKameraKeluar");
const tombolMatikanFoto = document.getElementById("matikanKameraKeluar");
const tombolAmbilFoto = document.getElementById("ambilFotoKeluar");
const tombolUlangFoto = document.getElementById("ulangFotoKeluar");

const statusFotoKeluar = document.getElementById("statusFotoKeluar");
const paymentForm = document.getElementById("paymentForm");

let aliranKameraKeluar = null;

async function bukaKameraFotoKeluar() {
    try {
        if (kameraAktif) {
            await hentikanKamera();
        }

        if (!navigator.mediaDevices || !navigator.mediaDevices.getUserMedia) {
            throw new Error("Browser tidak mendukung akses kamera.");
        }

        aliranKameraKeluar = await navigator.mediaDevices.getUserMedia({
            video: { facingMode: "environment" },
            audio: false
        });

        videoKeluar.srcObject = aliranKameraKeluar;
        videoKeluar.style.display = "block";
        hasilFotoKeluar.style.display = "none";

        await videoKeluar.play();

        statusFotoKeluar.textContent =
            "Kamera aktif. Arahkan kamera ke kendaraan.";

    } catch (error) {
        statusFotoKeluar.textContent =
            "Gagal membuka kamera: " + error.message;
    }
}

function matikanKameraFotoKeluar() {
    if (aliranKameraKeluar) {
        aliranKameraKeluar.getTracks().forEach(track => track.stop());
        aliranKameraKeluar = null;
    }

    videoKeluar.srcObject = null;
    videoKeluar.style.display = "none";
}

function ambilGambarKeluar() {
    if (!aliranKameraKeluar || !videoKeluar.videoWidth) {
        statusFotoKeluar.textContent = "Buka kamera terlebih dahulu.";
        return;
    }

    canvasKeluar.width = videoKeluar.videoWidth;
    canvasKeluar.height = videoKeluar.videoHeight;

    const context = canvasKeluar.getContext("2d");

    context.drawImage(
        videoKeluar,
        0,
        0,
        canvasKeluar.width,
        canvasKeluar.height
    );

    const hasilFoto = canvasKeluar.toDataURL("image/jpeg", 0.8);

    inputFotoKeluar.value = hasilFoto;
    hasilFotoKeluar.src = hasilFoto;
    hasilFotoKeluar.style.display = "block";

    matikanKameraFotoKeluar();

    tombolUlangFoto.style.display = "inline-block";
    statusFotoKeluar.textContent = "Foto berhasil diambil.";
}

function ambilUlangGambarKeluar() {
    inputFotoKeluar.value = "";
    hasilFotoKeluar.src = "";
    hasilFotoKeluar.style.display = "none";
    tombolUlangFoto.style.display = "none";

    bukaKameraFotoKeluar();
}

if (tombolBukaFoto) {
    tombolBukaFoto.addEventListener("click", bukaKameraFotoKeluar);
}

if (tombolMatikanFoto) {
    tombolMatikanFoto.addEventListener("click", () => {
        matikanKameraFotoKeluar();
        statusFotoKeluar.textContent = "Kamera sudah dimatikan.";
    });
}

if (tombolAmbilFoto) {
    tombolAmbilFoto.addEventListener("click", ambilGambarKeluar);
}

if (tombolUlangFoto) {
    tombolUlangFoto.addEventListener("click", ambilUlangGambarKeluar);
}

// FOTO WAJIB SEBELUM PROSES KELUAR
if (paymentForm) {
    paymentForm.addEventListener("submit", function(event) {
        if (!inputFotoKeluar.value) {
            event.preventDefault();
            alert("Silakan ambil foto kendaraan keluar terlebih dahulu.");
            return;
        }

        matikanKameraFotoKeluar();
    });
}

// MATIKAN KAMERA SAAT MENINGGALKAN HALAMAN
window.addEventListener("beforeunload", () => {
    if (html5QrCode && html5QrCode.isScanning) {
        html5QrCode.stop();
    }

    matikanKameraFotoKeluar();
});
</script>

<form
    id="formTutupPalang"
    action="<?= site_url('petugas/keluar/tutup-palang') ?>"
    method="post"
    style="display: none;"
>
    <?= csrf_field() ?>
</form>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const statusPalang = document.getElementById('statusPalangKeluar');
    const formTutup = document.getElementById('formTutupPalang');

    if (!statusPalang || !formTutup) {
        return;
    }

    if (!statusPalang.textContent.includes('Transaksi berhasil')) {
        return;
    }

    setTimeout(function () {
        fetch(formTutup.action, {
            method: 'POST',
            body: new FormData(formTutup),
            headers: {
                'X-Requested-With': 'XMLHttpRequest'
            }
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                statusPalang.textContent =
                    'Palang berhasil ditutup secara otomatis.';
            } else {
                statusPalang.textContent =
                    'Palang gagal ditutup: ' + data.message;
            }
        })
        .catch(error => {
            statusPalang.textContent =
                'Gagal menghubungi perangkat untuk menutup palang.';
        });
    }, 5000);
});
</script>

</body>
</html>