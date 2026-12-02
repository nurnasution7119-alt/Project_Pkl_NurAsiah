
<?php
$nama = $nama ?? 'Admin';
$permintaan = $permintaan ?? [];
$total = $total ?? 0;
$menunggu = $menunggu ?? 0;
$ditangani = $ditangani ?? 0;
$selesai = $selesai ?? 0;
$pesanSukses = $pesanSukses ?? null;
$pesanError = $pesanError ?? null;
$totalBantuanMenunggu = $totalBantuanMenunggu ?? 0;
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Permintaan Bantuan | PARKIRKU</title>

<style>
* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
    font-family: "Segoe UI", Arial, sans-serif;
}

body {
    background: #f1f4fa;
    color: #253247;
}

/* SIDEBAR */
.sidebar {
    width: 250px;
    height: 100vh;
    background: linear-gradient(180deg, #14264f 0%, #0c1938 100%);
    color: white;
    position: fixed;
    left: 0;
    top: 0;
    padding: 25px 15px;
    overflow-y: auto;
    border-right: 1px solid rgba(212,175,55,.25);
}

.logo {
    font-size: 23px;
    font-weight: 800;
    padding: 0 10px;
    letter-spacing: 1px;
}

.logo span {
    color: #f5df9b;
}

.logo-desc {
    color: #94a3b8;
    font-size: 10px;
    margin: 7px 10px 30px;
    letter-spacing: 1px;
}

.menu-title {
    color: #94a3b8;
    font-size: 11px;
    margin: 20px 10px 10px;
    text-transform: uppercase;
    font-weight: 700;
    letter-spacing: 1px;
}

.sidebar a {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 8px;
    padding: 12px;
    margin-bottom: 6px;
    color: #cbd5e1;
    text-decoration: none;
    border-radius: 9px;
    font-size: 13px;
    transition: .2s;
}

.sidebar a:hover {
    background: #203b69;
    color: white;
}

.sidebar a.active {
    background: linear-gradient(110deg, #315ba8, #4779cb);
    color: white;
    font-weight: 700;
    border-left: 4px solid #d4af37;
}

.badge-notif {
    background: #ef4444;
    color: white;
    border-radius: 20px;
    padding: 3px 8px;
    font-size: 11px;
    font-weight: bold;
    flex-shrink: 0;
}

/* KONTEN */
.main {
    margin-left: 250px;
    padding: 30px;
    min-height: 100vh;
}

.topbar {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 15px;
    margin-bottom: 25px;
    background: linear-gradient(120deg, #172e5c, #0b1734);
    padding: 22px 25px;
    border-radius: 16px;
    border: 1px solid #d4af37;
    border-top: 3px solid #d4af37;
    box-shadow: 0 8px 25px rgba(20,38,79,.10);
}

.topbar h1 {
    color: white;
    font-size: 25px;
    font-weight: 750;
}

.description {
    color: #c5d0e4;
    font-size: 13px;
    margin-top: 6px;
}

.profile {
    display: flex;
    align-items: center;
    gap: 11px;
    background: rgba(255,255,255,.10);
    padding: 10px 16px;
    border-radius: 12px;
    border: 1px solid rgba(255,255,255,.25);
    font-size: 13px;
}

.profile-icon {
    width: 37px;
    height: 37px;
    border-radius: 10px;
    background: #fff8e5;
    color: #9b771b;
    display: flex;
    justify-content: center;
    align-items: center;
    font-weight: 800;
    font-size: 15px;
}

.profile small {
    display: block;
    color: #c5d0e4;
    font-size: 10px;
    margin-bottom: 3px;
}

.profile strong {
    color: white;
}

/* HERO */
.hero {
    position: relative;
    overflow: hidden;
    background: linear-gradient(115deg, #14264f, #1d3c70, #315ba8);
    color: white;
    border-radius: 17px;
    padding: 29px 32px;
    margin-bottom: 24px;
    border: 1px solid rgba(212,175,55,.65);
    border-left: 5px solid #d4af37;
    box-shadow: 0 9px 24px rgba(20,38,79,.12);
}

.hero-content {
    position: relative;
    z-index: 2;
}

.hero-label {
    color: #f5df9b;
    font-size: 10px;
    font-weight: 800;
    letter-spacing: 2px;
    margin-bottom: 10px;
}

.hero h2 {
    font-size: 23px;
    margin-bottom: 8px;
}

.hero p {
    color: #dbeafe;
    font-size: 13px;
    line-height: 1.7;
    max-width: 570px;
}

.hero-decoration {
    position: absolute;
    right: 75px;
    top: 50%;
    transform: translateY(-50%);
    width: 100px;
    height: 100px;
    border-radius: 25px;
    background: #ffffff15;
    border: 1px solid #ffffff35;
    display: flex;
    justify-content: center;
    align-items: center;
    font-size: 42px;
}

/* ALERT */
.alert {
    padding: 13px 17px;
    border-radius: 10px;
    margin-bottom: 18px;
    font-size: 13px;
    font-weight: 600;
}

.success {
    background: #dcfce7;
    color: #166534;
    border: 1px solid #bbf7d0;
    border-left: 4px solid #d4af37;
}

.error {
    background: #fee2e2;
    color: #991b1b;
    border: 1px solid #fecaca;
}

/* STATISTIK */
.cards {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 17px;
    margin-bottom: 25px;
}

.card {
    background: white;
    border-radius: 14px;
    padding: 20px;
    box-shadow: 0 5px 18px rgba(20,38,79,.06);
    border: 1px solid #e1e7f0;
    border-top: 4px solid #d4af37;
    display: flex;
    justify-content: space-between;
    align-items: center;
    min-height: 115px;
    transition: .2s;
}

.card:hover {
    transform: translateY(-3px);
}

.card-info p {
    color: #8290a4;
    font-size: 12px;
    font-weight: 600;
    margin-bottom: 10px;
}

.card-info h2 {
    color: #14264f;
    font-size: 29px;
}

.card-icon {
    width: 43px;
    height: 43px;
    border-radius: 12px;
    display: flex;
    justify-content: center;
    align-items: center;
    font-size: 20px;
    background: #fff8e5;
    border: 1px solid #eadba9;
}

/* TABEL */
.content-box {
    background: white;
    border-radius: 15px;
    padding: 23px;
    border: 1px solid #e1e7f0;
    border-top: 4px solid #d4af37;
    box-shadow: 0 5px 18px rgba(20,38,79,.06);
}

.content-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 20px;
    gap: 12px;
}

.content-header h2 {
    color: #14264f;
    font-size: 18px;
}

.content-header p {
    color: #94a3b8;
    font-size: 12px;
    margin-top: 5px;
}

.count {
    background: #fff8e5;
    color: #806014;
    padding: 8px 13px;
    border-radius: 8px;
    border: 1px solid #eadba9;
    font-size: 11px;
    font-weight: 800;
}

.table-wrapper {
    width: 100%;
    overflow-x: auto;
}

table {
    width: 100%;
    border-collapse: collapse;
    min-width: 850px;
}

thead {
    background: #172b4d;
}

th {
    text-align: left;
    padding: 14px 12px;
    color: #f5df9b;
    font-size: 11px;
    font-weight: 800;
    text-transform: uppercase;
    letter-spacing: .4px;
    border-bottom: 3px solid #d4af37;
}

td {
    padding: 16px 12px;
    border-bottom: 1px solid #edf1f7;
    font-size: 12px;
    color: #526176;
    vertical-align: middle;
}

tbody tr:hover {
    background: #fffaf0;
}

.number {
    color: #94a3b8;
    font-weight: 700;
}

.petugas-name {
    color: #17365f;
    font-weight: 750;
}

.message {
    color: #64748b;
}

.time {
    white-space: nowrap;
    color: #64748b;
    font-size: 11px;
}

/* STATUS */
.status {
    display: inline-block;
    padding: 7px 11px;
    border-radius: 20px;
    font-size: 10px;
    font-weight: 800;
    white-space: nowrap;
}

.status-menunggu {
    background: #fff4d9;
    color: #96670c;
    border: 1px solid #eadba9;
}

.status-ditangani {
    background: #e5efff;
    color: #24549b;
}

.status-selesai {
    background: #e3f6ec;
    color: #16764d;
}

/* FORM STATUS */
.form-status {
    display: flex;
    align-items: center;
    gap: 7px;
}

select {
    border: 1px solid #d9c47d;
    background: #f8fafc;
    color: #334155;
    padding: 9px 10px;
    border-radius: 8px;
    font-size: 11px;
    outline: none;
}

select:focus {
    border-color: #c39a28;
    box-shadow: 0 0 0 3px rgba(212,175,55,.15);
}

button {
    border: 1px solid #bd9227;
    background: linear-gradient(135deg, #d4af37, #b88b1d);
    color: #172b4d;
    padding: 10px 13px;
    border-radius: 8px;
    font-size: 11px;
    font-weight: 750;
    cursor: pointer;
    transition: .2s;
}

button:hover {
    background: #b88b1d;
    color: white;
}

.empty {
    text-align: center;
    padding: 45px 15px;
    color: #94a3b8;
}

.empty-icon {
    font-size: 35px;
    margin-bottom: 10px;
}

.footer-note {
    color: #94a3b8;
    text-align: center;
    font-size: 11px;
    margin-top: 22px;
}

/* RESPONSIVE */
@media(max-width: 1100px) {
    .cards {
        grid-template-columns: repeat(2, 1fr);
    }
}

@media(max-width: 750px) {
    .sidebar {
        width: 100%;
        height: auto;
        position: relative;
    }

    .main {
        margin-left: 0;
        padding: 18px;
    }

    .topbar {
        align-items: flex-start;
        flex-direction: column;
    }

    .hero {
        padding: 24px;
    }

    .hero-decoration {
        display: none;
    }

    .content-box {
        padding: 16px;
    }
}

@media(max-width: 450px) {
    .cards {
        grid-template-columns: 1fr;
    }
}
</style>
</head>

<body>

<aside class="sidebar">

    <div class="logo">🅿️ PARKIR<span>KU</span></div>
    <div class="logo-desc">PARKING MANAGEMENT SYSTEM</div>

    <div class="menu-title">MENU UTAMA</div>

    <a href="<?= site_url('admin') ?>">📊 Dashboard</a>
    <a href="<?= site_url('kendaraan') ?>">🚗 Data Kendaraan</a>
    <a href="<?= site_url('perangkat') ?>">⚙️ Monitoring Perangkat</a>
    <a href="<?= site_url('kartu-langganan') ?>">💳 Kartu Langganan</a>
    <a href="<?= site_url('riwayat-perangkat') ?>">📋 Riwayat Perangkat</a>
    <a href="<?= site_url('laporan') ?>">📈 Laporan Transaksi</a>

    <a href="<?= site_url('bantuan') ?>" class="active">
        <span>🆘 Permintaan Bantuan</span>

        <?php if ($totalBantuanMenunggu > 0): ?>
            <span class="badge-notif">
                <?= $totalBantuanMenunggu > 99 ? '99+' : $totalBantuanMenunggu ?>
            </span>
        <?php endif; ?>
    </a>

    <div class="menu-title">PENGATURAN</div>

    <a href="#">
        🔐 Ubah Password
    </a>

    <a href="<?= site_url('logout') ?>">
        🚪 Logout
    </a>

</aside>

<main class="main">

    <header class="topbar">
        <div>
            <h1>Permintaan Bantuan</h1>
            <p class="description">
                Kelola dan pantau permintaan bantuan dari petugas parkir.
            </p>
        </div>

        <div class="profile">
            <div class="profile-icon">
                <?= esc(strtoupper(substr($nama, 0, 1))) ?>
            </div>
            <div>
                <small>LOGIN SEBAGAI</small>
                <strong><?= esc($nama) ?></strong>
            </div>
        </div>
    </header>

    <?php if ($pesanSukses): ?>
        <div class="alert success">
            ✓ <?= esc($pesanSukses) ?>
        </div>
    <?php endif; ?>

    <?php if ($pesanError): ?>
        <div class="alert error">
            <?= esc($pesanError) ?>
        </div>
    <?php endif; ?>

    <section class="hero">
        <div class="hero-content">
            <div class="hero-label">PUSAT LAYANAN PARKIRKU</div>
            <h2>Selalu Siap Membantu</h2>
            <p>
                Pantau setiap permintaan bantuan dari petugas,
                tindak lanjuti laporan, dan perbarui status penanganannya
                melalui halaman ini.
            </p>
        </div>

        <div class="hero-decoration">🆘</div>
    </section>

    <section class="cards">

        <div class="card">
            <div class="card-info">
                <p>Total Permintaan</p>
                <h2><?= $total ?></h2>
            </div>
            <div class="card-icon">📋</div>
        </div>

        <div class="card">
            <div class="card-info">
                <p>Menunggu</p>
                <h2><?= $menunggu ?></h2>
            </div>
            <div class="card-icon">⏳</div>
        </div>

        <div class="card">
            <div class="card-info">
                <p>Ditangani</p>
                <h2><?= $ditangani ?></h2>
            </div>
            <div class="card-icon">🔄</div>
        </div>

        <div class="card">
            <div class="card-info">
                <p>Selesai</p>
                <h2><?= $selesai ?></h2>
            </div>
            <div class="card-icon">✓</div>
        </div>

    </section>

    <section class="content-box">

        <div class="content-header">
            <div>
                <h2>Daftar Permintaan Bantuan</h2>
                <p>Informasi permintaan bantuan yang dikirim oleh petugas.</p>
            </div>

            <span class="count"><?= $total ?> DATA</span>
        </div>

        <div class="table-wrapper">
            <table>
                <thead>
                    <tr>
                        <th>No.</th>
                        <th>Nama Petugas</th>
                        <th>Pesan</th>
                        <th>Waktu</th>
                        <th>Status</th>
                        <th>Ubah Status</th>
                    </tr>
                </thead>

                <tbody>

                <?php if (count($permintaan) > 0): ?>

                    <?php foreach ($permintaan as $index => $item): ?>

                        <?php
                        $kelasStatus = 'status-menunggu';

                        if ($item['status'] === 'Ditangani') {
                            $kelasStatus = 'status-ditangani';
                        } elseif ($item['status'] === 'Selesai') {
                            $kelasStatus = 'status-selesai';
                        }
                        ?>

                        <tr>
                            <td class="number">
                                <?= $index + 1 ?>
                            </td>

                            <td class="petugas-name">
                                <?= esc($item['nama_petugas']) ?>
                            </td>

                            <td class="message">
                                <?= esc($item['pesan']) ?>
                            </td>

                            <td class="time">
                                <?= esc($item['waktu']) ?>
                            </td>

                            <td>
                                <span class="status <?= $kelasStatus ?>">
                                    <?= esc($item['status']) ?>
                                </span>
                            </td>

                            <td>
                                <form
                                    action="<?= site_url('bantuan/ubah-status') ?>"
                                    method="POST"
                                    class="form-status"
                                >

                                    <?= csrf_field() ?>

                                    <input
                                        type="hidden"
                                        name="id"
                                        value="<?= (int) $item['id'] ?>"
                                    >

                                    <select name="status" required>
                                        <option value="Menunggu"
                                            <?= $item['status'] === 'Menunggu' ? 'selected' : '' ?>>
                                            Menunggu
                                        </option>

                                        <option value="Ditangani"
                                            <?= $item['status'] === 'Ditangani' ? 'selected' : '' ?>>
                                            Ditangani
                                        </option>

                                        <option value="Selesai"
                                            <?= $item['status'] === 'Selesai' ? 'selected' : '' ?>>
                                            Selesai
                                        </option>
                                    </select>

                                    <button type="submit">Simpan</button>

                                </form>
                            </td>
                        </tr>

                    <?php endforeach; ?>

                <?php else: ?>

                    <tr>
                        <td colspan="6" class="empty">
                            <div class="empty-icon">📭</div>
                            Belum ada permintaan bantuan dari petugas.
                        </td>
                    </tr>

                <?php endif; ?>

                </tbody>
            </table>
        </div>

    </section>

    <div class="footer-note">
        ParkirKu • Sistem Informasi Manajemen Parkir
    </div>

</main>

</body>
</html>
