
<?php
$nama = $nama ?? 'Pelanggan';
$email = $email ?? '';
$inisial = strtoupper(substr($nama, 0, 1));
$kendaraan = $kendaraan ?? [];
$riwayat = $riwayat ?? [];

function formatDurasiPelanggan($detik)
{
    $detik = max(0, (int) $detik);

    $jam = floor($detik / 3600);
    $menit = floor(($detik % 3600) / 60);
    $sisaDetik = $detik % 60;

    return $jam . ' jam ' . $menit . ' menit ' . $sisaDetik . ' detik';
}

function formatTanggalPelanggan($tanggal)
{
    if (empty($tanggal)) {
        return '-';
    }

    return date('d-m-Y H:i:s', strtotime($tanggal));
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Dashboard Pelanggan - PARKIRKU</title>

<style>
:root {
    --navy:#101d3a;
    --navy2:#14264f;
    --gold:#d6ad55;
    --bg:#f4f6fb;
    --text:#243047;
    --muted:#8490a5;
    --border:#e8ecf3;
}

* {
    margin:0;
    padding:0;
    box-sizing:border-box;
}

body {
    font-family:Arial,sans-serif;
    background:var(--bg);
    color:var(--text);
}

.sidebar {
    width:250px;
    height:100vh;
    position:fixed;
    top:0;
    left:0;
    background:var(--navy);
    color:white;
    padding:28px 20px;
    overflow-y:auto;
}

.logo {
    font-size:24px;
    font-weight:bold;
    color:var(--gold);
    margin-bottom:8px;
}

.logo-sub {
    font-size:11px;
    color:#b7c2d8;
    letter-spacing:2px;
    margin-bottom:40px;
}

.menu-title {
    color:#8f9bb3;
    font-size:11px;
    margin:20px 10px 12px;
    text-transform:uppercase;
}

.menu a {
    display:block;
    padding:14px;
    margin-bottom:8px;
    border-radius:9px;
    color:#dce4f3;
    text-decoration:none;
    font-size:14px;
    transition:.2s;
}

.menu a.active,
.menu a:hover {
    background:var(--navy2);
    color:var(--gold);
}

.main {
    margin-left:250px;
    padding:30px;
}

.topbar {
    background:white;
    border-radius:13px;
    padding:18px 24px;
    display:flex;
    align-items:center;
    justify-content:space-between;
    margin-bottom:28px;
    box-shadow:0 3px 15px rgba(0,0,0,.04);
}

.topbar h2 {
    font-size:19px;
    color:var(--navy);
}

.profile {
    display:flex;
    align-items:center;
    gap:12px;
}

.avatar {
    width:42px;
    height:42px;
    background:var(--navy);
    color:var(--gold);
    display:grid;
    place-items:center;
    border-radius:50%;
    font-weight:bold;
}

.profile small {
    color:var(--muted);
}

.welcome {
    background:linear-gradient(120deg,var(--navy),#263f75);
    color:white;
    padding:32px;
    border-radius:16px;
    margin-bottom:25px;
}

.welcome h1 {
    font-size:25px;
    margin-bottom:10px;
}

.welcome p {
    color:#d4dced;
    line-height:1.6;
}

.section-title {
    font-size:19px;
    color:var(--navy);
    margin:25px 0 15px;
}

.cards {
    display:grid;
    grid-template-columns:repeat(2,minmax(0,1fr));
    gap:18px;
}

.card {
    background:white;
    padding:23px;
    border-radius:13px;
    border:1px solid var(--border);
    box-shadow:0 3px 12px rgba(0,0,0,.03);
}

.card-link {
    display:block;
    color:inherit;
    text-decoration:none;
    transition:.2s;
}

.card-link:hover {
    transform:translateY(-4px);
    border-color:var(--gold);
    box-shadow:0 7px 20px rgba(16,29,58,.10);
}

.card .icon {
    font-size:27px;
    margin-bottom:15px;
}

.card h3 {
    font-size:15px;
    color:var(--navy);
    margin-bottom:8px;
}

.card p {
    color:var(--muted);
    font-size:13px;
    line-height:1.6;
}

.status {
    display:inline-block;
    background:#fff5dc;
    color:#9b701b;
    padding:7px 12px;
    border-radius:20px;
    font-size:12px;
    margin-top:15px;
}

.status.success {
    background:#e4f7ed;
    color:#16834b;
}

.status.info {
    background:#e8efff;
    color:#315a9e;
}

.status.danger {
    background:#fdeaea;
    color:#b33b3b;
}

.info,
.vehicle-section,
.history-section {
    background:white;
    padding:24px;
    border-radius:13px;
    margin-top:22px;
    border:1px solid var(--border);
}

.info p {
    color:var(--muted);
    line-height:1.7;
    font-size:14px;
}

.vehicle-grid {
    display:grid;
    grid-template-columns:repeat(2,minmax(0,1fr));
    gap:18px;
}

.vehicle-item {
    border:1px solid var(--border);
    border-radius:13px;
    padding:20px;
    transition:.2s;
    background:white;
}

.vehicle-item:hover {
    border-color:var(--gold);
    box-shadow:0 6px 18px rgba(16,29,58,.07);
}

.vehicle-heading {
    display:flex;
    justify-content:space-between;
    align-items:center;
    gap:10px;
    flex-wrap:wrap;
    margin-bottom:15px;
}

.vehicle-heading h4 {
    color:var(--navy);
    font-size:19px;
}

.vehicle-icon {
    font-size:27px;
}

.vehicle-details {
    border-top:1px solid var(--border);
    padding-top:13px;
}

.vehicle-details p {
    font-size:13px;
    color:var(--muted);
    line-height:2;
}

.vehicle-details strong {
    color:var(--text);
}

.parking-info {
    background:#f7f9fd;
    border-radius:10px;
    padding:14px;
    margin-top:15px;
}

.parking-info h5 {
    font-size:13px;
    color:var(--navy);
    margin-bottom:8px;
}

.parking-info p {
    font-size:12px;
    color:var(--muted);
    line-height:1.8;
}

.duration {
    color:#16834b!important;
    font-weight:bold;
    font-size:14px!important;
}

.empty {
    padding:22px;
    text-align:center;
    background:#f8f9fc;
    border-radius:10px;
    color:var(--muted);
    font-size:14px;
}

.table-wrap {
    width:100%;
    overflow-x:auto;
}

table {
    width:100%;
    border-collapse:collapse;
    min-width:850px;
}

th {
    background:var(--navy);
    color:white;
    padding:13px;
    text-align:left;
    font-size:12px;
    white-space:nowrap;
}

td {
    padding:13px;
    border-bottom:1px solid var(--border);
    font-size:13px;
}

tr:hover td {
    background:#f8f9fc;
}

.badge-masuk {
    background:#fff1d6;
    color:#996b13;
    padding:6px 10px;
    border-radius:20px;
}

.badge-keluar {
    background:#e4f7ed;
    color:#16834b;
    padding:6px 10px;
    border-radius:20px;
}

.footer {
    margin-top:35px;
    text-align:center;
    color:var(--muted);
    font-size:12px;
}

.logout {
    margin-top:30px;
    display:block;
    background:#a83b3b;
    color:white!important;
}

.logout:hover {
    background:#872d2d!important;
}

@media(max-width:1000px) {
    .cards {
        grid-template-columns:repeat(2,1fr);
    }
}

@media(max-width:850px) {
    .sidebar {
        width:100%;
        height:auto;
        position:relative;
    }

    .main {
        margin-left:0;
        padding:18px;
    }

    .cards,
    .vehicle-grid {
        grid-template-columns:1fr;
    }

    .topbar {
        gap:12px;
        flex-wrap:wrap;
    }
}
</style>
</head>

<body>

<aside class="sidebar">
    <div class="logo">PARKIRKU</div>
    <div class="logo-sub">SMART PARKING SYSTEM</div>

    <div class="menu-title">Menu Pelanggan</div>

    <nav class="menu">

        <a href="<?= site_url('pelanggan') ?>" class="active">
            ⌂ Dashboard
        </a>

        <a href="<?= site_url('pelanggan#kendaraan') ?>">
            🚗 Kendaraan Saya
        </a>

        <a href="<?= site_url('pelanggan/notifikasi') ?>">
            🔔 Notifikasi
        </a>

        <a href="<?= site_url('pelanggan#riwayat') ?>">
            📋 Riwayat Parkir
        </a>

        <a href="<?= site_url('pelanggan/profil') ?>">
            👤 Profil Saya
        </a>

        <a href="<?= site_url('pelanggan/logout') ?>" class="logout">
            Logout
        </a>

    </nav>
</aside>

<main class="main">

<header class="topbar">
    <h2>Dashboard Pelanggan</h2>

    <div class="profile">
        <div>
            <strong><?= esc($nama) ?></strong><br>
            <small>Pelanggan PARKIRKU</small>
        </div>

        <div class="avatar">
            <?= esc($inisial) ?>
        </div>
    </div>
</header>

<section class="welcome">
    <h1>Selamat Datang, <?= esc($nama) ?>!</h1>

    <p>
        Selamat menggunakan PARKIRKU. Pantau informasi kendaraan,
        status parkir, durasi, notifikasi, dan riwayat parkir Anda
        melalui halaman ini.
    </p>
</section>

<h3 class="section-title">Layanan Pelanggan</h3>

<section class="cards">

    <a href="<?= site_url('pelanggan#kendaraan') ?>" class="card card-link">
        <div class="icon">🚗</div>
        <h3>Kendaraan Saya</h3>
        <p>Jumlah kendaraan yang terhubung dengan akun Anda.</p>

        <span class="status success">
            <?= count($kendaraan) ?> Kendaraan Terdaftar
        </span>
    </a>

    <a href="<?= site_url('pelanggan/notifikasi') ?>" class="card card-link">
        <div class="icon">🔔</div>
        <h3>Notifikasi Parkir</h3>
        <p>
            Lihat pemberitahuan kendaraan masuk, kendaraan keluar,
            dan informasi aktivitas parkir.
        </p>

        <span class="status info">
            Lihat Notifikasi →
        </span>
    </a>

    <a href="<?= site_url('pelanggan#riwayat') ?>" class="card card-link">
        <div class="icon">📋</div>
        <h3>Riwayat Parkir</h3>
        <p>Jumlah transaksi parkir kendaraan Anda.</p>

        <span class="status success">
            <?= count($riwayat) ?> Transaksi
        </span>
    </a>

    <a href="<?= site_url('pelanggan/profil') ?>" class="card card-link">
        <div class="icon">👤</div>
        <h3>Profil Saya</h3>
        <p>
            Lihat dan perbarui nama, alamat email, serta password
            akun pelanggan Anda.
        </p>

        <span class="status info">
            Kelola Profil →
        </span>
    </a>

</section>

<section class="vehicle-section" id="kendaraan">

    <h3 class="section-title" style="margin-top:0">
        🚘 Kendaraan Saya
    </h3>

    <p style="font-size:13px;color:var(--muted);margin-bottom:18px;">
        Informasi kendaraan dan status parkir terbaru Anda.
    </p>

    <?php if (!empty($kendaraan)): ?>

        <div class="vehicle-grid">

            <?php foreach ($kendaraan as $item): ?>

                <?php
                $transaksiAktif = $item['transaksi_aktif'] ?? null;
                $sedangParkir = !empty($transaksiAktif);
                ?>

                <div class="vehicle-item">

                    <div class="vehicle-heading">

                        <div>
                            <div class="vehicle-icon">🚗</div>
                            <h4><?= esc($item['nomor_polisi']) ?></h4>
                        </div>

                        <?php if ($sedangParkir): ?>
                            <span class="status" style="margin-top:0">
                                ● Sedang Parkir
                            </span>
                        <?php else: ?>
                            <span class="status success" style="margin-top:0">
                                ● Tidak Sedang Parkir
                            </span>
                        <?php endif; ?>

                    </div>

                    <div class="vehicle-details">
                        <p>
                            <strong>Jenis:</strong>
                            <?= esc($item['jenis_kendaraan']) ?><br>

                            <strong>Merek:</strong>
                            <?= esc($item['merk'] ?: '-') ?><br>

                            <strong>Warna:</strong>
                            <?= esc($item['warna'] ?: '-') ?>
                        </p>
                    </div>

                    <?php if ($sedangParkir): ?>

                        <div class="parking-info">
                            <h5>Informasi Parkir Aktif</h5>

                            <p>
                                <strong>Waktu Masuk:</strong><br>
                                <?= esc(formatTanggalPelanggan($transaksiAktif['waktu_masuk'])) ?>
                            </p>

                            <p style="margin-top:8px;">
                                <strong>Durasi Parkir:</strong>
                            </p>

                            <p class="duration">
                                <?= esc(formatDurasiPelanggan($transaksiAktif['durasi_detik'])) ?>
                            </p>
                        </div>

                    <?php else: ?>

                        <div class="parking-info">
                            <h5>Informasi Kendaraan</h5>

                            <p>
                                Kendaraan tidak sedang tercatat dalam
                                transaksi parkir aktif dan siap digunakan
                                kembali.
                            </p>
                        </div>

                    <?php endif; ?>

                </div>

            <?php endforeach; ?>

        </div>

    <?php else: ?>

        <div class="empty">
            Belum ada kendaraan yang terhubung dengan akun Anda.
            Silakan hubungi Petugas.
        </div>

    <?php endif; ?>

</section>

<section class="history-section" id="riwayat">

    <h3 class="section-title" style="margin-top:0">
        📋 Riwayat Parkir Saya
    </h3>

    <?php if (!empty($riwayat)): ?>

        <div class="table-wrap">

            <table>
                <thead>
                    <tr>
                        <th>No.</th>
                        <th>Nomor Polisi</th>
                        <th>Waktu Masuk</th>
                        <th>Waktu Keluar</th>
                        <th>Durasi Parkir</th>
                        <th>Biaya</th>
                        <th>Status</th>
                    </tr>
                </thead>

                <tbody>

                    <?php foreach ($riwayat as $i => $item): ?>

                        <tr>
                            <td><?= $i + 1 ?></td>

                            <td>
                                <strong><?= esc($item['nomor_polisi']) ?></strong>
                            </td>

                            <td>
                                <?= esc(formatTanggalPelanggan($item['waktu_masuk'])) ?>
                            </td>

                            <td>
                                <?php if (!empty($item['waktu_keluar'])): ?>
                                    <?= esc(formatTanggalPelanggan($item['waktu_keluar'])) ?>
                                <?php else: ?>
                                    <span style="color:#b17d1d">
                                        Belum keluar
                                    </span>
                                <?php endif; ?>
                            </td>

                            <td>
                                <?= esc(formatDurasiPelanggan($item['durasi_detik'])) ?>
                            </td>

                            <td>
                                Rp<?= number_format((float) $item['biaya'], 0, ',', '.') ?>
                            </td>

                            <td>
                                <?php if ($item['status'] === 'Masuk'): ?>
                                    <span class="badge-masuk">
                                        Sedang Parkir
                                    </span>
                                <?php else: ?>
                                    <span class="badge-keluar">
                                        Selesai
                                    </span>
                                <?php endif; ?>
                            </td>
                        </tr>

                    <?php endforeach; ?>

                </tbody>
            </table>

        </div>

    <?php else: ?>

        <div class="empty">
            Belum ada riwayat parkir untuk kendaraan Anda.
            Riwayat akan muncul setelah kendaraan melakukan transaksi parkir.
        </div>

    <?php endif; ?>

</section>

<section class="info">

    <h3 class="section-title" style="margin-top:0">
        Informasi Pelanggan
    </h3>

    <p>
        Nama: <?= esc($nama) ?><br>
        Email akun: <?= esc($email) ?><br>
        Status akun: Aktif
    </p>

    <a href="<?= site_url('pelanggan/profil') ?>"
       class="status info"
       style="text-decoration:none;display:inline-block;">
        Kelola Profil →
    </a>

</section>

<footer class="footer">
    © <?= date('Y') ?> PARKIRKU - Smart Parking System
</footer>

</main>
</body>
</html>
