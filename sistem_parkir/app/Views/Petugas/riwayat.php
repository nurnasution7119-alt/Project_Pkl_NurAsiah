
<?php
function e($nilai)
{
    return esc((string) $nilai);
}

function rupiah($nilai)
{
    return 'Rp' . number_format((float) $nilai, 0, ',', '.');
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Riwayat Transaksi - PARKIRKU</title>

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
    height: 100vh;
    position: fixed;
    top: 0;
    left: 0;
    background: linear-gradient(180deg, var(--navy), #0b1530);
    padding: 26px 18px;
    color: white;
    display: flex;
    flex-direction: column;
}

.logo {
    font-size: 24px;
    font-weight: bold;
    margin-bottom: 7px;
    color: white;
}

.subtitle {
    color: #b8c4d8;
    font-size: 10px;
    letter-spacing: 1.2px;
    margin-bottom: 42px;
    border-bottom: 1px solid rgba(255,255,255,.12);
    padding-bottom: 25px;
}

.menu-title {
    font-size: 10px;
    color: #8e9db8;
    font-weight: bold;
    letter-spacing: 1px;
    margin: 0 12px 14px;
}

.menu a {
    display: block;
    padding: 14px;
    margin-bottom: 8px;
    border-radius: 8px;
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
    display: block;
    padding: 13px;
    background: #dc2626;
    color: white;
    text-decoration: none;
    text-align: center;
    border-radius: 9px;
}

.main {
    margin-left: 250px;
    padding: 30px;
}

.topbar {
    background: linear-gradient(110deg, var(--navy), var(--navy-light));
    color: white;
    padding: 17px 24px;
    border-radius: 13px;
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 28px;
    border-bottom: 3px solid var(--gold);
    box-shadow: 0 5px 16px rgba(16,29,58,.12);
}

.topbar h2 {
    font-size: 20px;
}

.profile {
    display: flex;
    align-items: center;
    gap: 12px;
}

.avatar {
    width: 43px;
    height: 43px;
    background: var(--gold-light);
    color: var(--navy);
    border: 2px solid var(--gold);
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-weight: bold;
    font-size: 17px;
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

.heading {
    margin-bottom: 24px;
}

.heading h2 {
    font-size: 25px;
    margin-bottom: 8px;
    color: var(--navy);
}

.heading p {
    color: #64748b;
    font-size: 14px;
}

.welcome {
    background: linear-gradient(115deg, #14264a, #24477d);
    color: white;
    padding: 27px 30px;
    border-radius: 15px;
    margin-bottom: 25px;
    border-left: 5px solid var(--gold);
    box-shadow: 0 5px 16px rgba(16,29,58,.12);
}

.welcome h3 {
    font-size: 21px;
    margin-bottom: 9px;
}

.welcome p {
    color: #e1e8f3;
    font-size: 14px;
    line-height: 1.6;
}

.cards {
    display: grid;
    grid-template-columns: repeat(2, minmax(0, 1fr));
    gap: 18px;
    margin-bottom: 25px;
}

.card {
    background: white;
    padding: 24px;
    border-radius: 13px;
    border: 1px solid var(--border);
    border-top: 3px solid var(--gold);
    box-shadow: 0 4px 13px rgba(16,29,58,.05);
    margin-bottom: 24px;
}

.stat-card {
    display: flex;
    align-items: center;
    gap: 17px;
}

.stat-icon {
    width: 55px;
    height: 55px;
    border-radius: 12px;
    display: flex;
    align-items: center;
    justify-content: center;
    background: var(--gold-light);
    font-size: 25px;
}

.stat-info p {
    color: #64748b;
    font-size: 13px;
    margin-bottom: 7px;
}

.stat-info h2 {
    font-size: 25px;
    color: var(--navy);
}

.card h3 {
    font-size: 18px;
    margin-bottom: 20px;
}

.filter-form {
    display: flex;
    gap: 14px;
    flex-wrap: wrap;
    align-items: end;
}

.form-group {
    flex: 1;
    min-width: 190px;
}

.form-group label {
    display: block;
    font-size: 13px;
    font-weight: bold;
    margin-bottom: 9px;
}

.form-group input {
    width: 100%;
    padding: 13px;
    border: 1px solid #cbd5e1;
    border-radius: 9px;
    outline: none;
    background: white;
}

.form-group input:focus {
    border-color: var(--gold);
    box-shadow: 0 0 0 3px rgba(214,173,85,.15);
}

.btn {
    padding: 13px 17px;
    border: none;
    border-radius: 9px;
    text-decoration: none;
    cursor: pointer;
    font-size: 13px;
    font-weight: bold;
    display: inline-block;
    white-space: nowrap;
    transition: .2s;
}

.btn-cari,
.btn-cetak {
    background: var(--navy);
    color: white;
    border-bottom: 2px solid var(--gold);
}

.btn-cari:hover,
.btn-cetak:hover {
    background: var(--blue);
}

.btn-reset {
    background: #e8edf5;
    color: var(--navy);
}

.btn-reset:hover {
    background: #d8e1ef;
}

.table-wrap {
    overflow-x: auto;
}

table {
    width: 100%;
    min-width: 1200px;
    border-collapse: collapse;
}

th, td {
    padding: 15px 13px;
    text-align: left;
    border-bottom: 1px solid #e8edf4;
    font-size: 13px;
    white-space: nowrap;
}

th {
    background: var(--navy);
    color: var(--gold);
    font-weight: bold;
}

tbody tr:hover {
    background: #f8faff;
}

.status,
.metode {
    display: inline-block;
    padding: 7px 11px;
    border-radius: 20px;
    font-size: 11px;
    font-weight: bold;
}

.status.masuk {
    background: #fff4d6;
    color: #946200;
}

.status.keluar {
    background: #e4f5eb;
    color: #187342;
}

.metode.nfc {
    background: #eee9ff;
    color: #6040a5;
}

.metode.tunai {
    background: #e5efff;
    color: #1d4ed8;
}

.metode.lain {
    background: #edf0f5;
    color: #475569;
}

.kosong {
    text-align: center;
    padding: 35px;
    color: #64748b;
}

.kosong h3 {
    margin-bottom: 9px;
}

@media(max-width: 900px) {
    .main {
        padding: 20px;
    }
}

@media(max-width: 700px) {
    .sidebar {
        width: 100%;
        height: auto;
        position: relative;
        background: linear-gradient(180deg, var(--navy), #0b1530);
    }

    .subtitle {
        margin-bottom: 22px;
    }

    .logout {
        margin-top: 20px;
    }

    .main {
        margin-left: 0;
        padding: 16px;
    }

    .topbar {
        padding: 15px;
        gap: 10px;
    }

    .topbar h2 {
        font-size: 17px;
    }

    .cards {
        grid-template-columns: 1fr;
    }

    .filter-form {
        flex-direction: column;
        align-items: stretch;
    }

    .form-group {
        width: 100%;
    }

    .btn {
        text-align: center;
    }

    .welcome {
        padding: 22px;
    }
}
</style>
</head>

<body>

<aside class="sidebar">
    <div class="logo">🅿️ PARKIRKU</div>
    <div class="subtitle">SISTEM INFORMASI PARKIR</div>

    <div class="menu-title">MENU UTAMA</div>

    <nav class="menu">
        <a href="<?= site_url('petugas') ?>">▦ Dashboard</a>
        <a href="<?= site_url('petugas/masuk') ?>">🚗 Kendaraan Masuk</a>
        <a href="<?= site_url('petugas/keluar') ?>">🚘 Kendaraan Keluar</a>
        <a href="<?= site_url('petugas/riwayat') ?>" class="active">📋 Riwayat Transaksi</a>
        <a href="<?= site_url('petugas/bantuan') ?>">🆘 Bantuan</a>
    </nav>

    <div class="logout">
        <a href="<?= site_url('logout') ?>">↪ Logout</a>
    </div>
</aside>

<main class="main">

    <div class="topbar">
        <h2>Riwayat Transaksi</h2>

        <div class="profile">
            <div class="avatar">
                <?= strtoupper(substr($namaPetugas, 0, 1)) ?>
            </div>

            <div class="profile-info">
                <strong><?= e($namaPetugas) ?></strong>
                <small>Petugas Parkir</small>
            </div>
        </div>
    </div>

    <div class="heading">
        <h2>📋 Riwayat Transaksi Parkir</h2>
        <p>Melihat dan mencari catatan kendaraan masuk dan keluar.</p>
    </div>

    <section class="welcome">
        <h3>Selamat Datang di Riwayat Transaksi!</h3>
        <p>
            Pantau seluruh aktivitas parkir, periksa pembayaran,
            dan cari transaksi berdasarkan nomor polisi atau tanggal.
        </p>
    </section>

    <section class="cards">
        <div class="card stat-card">
            <div class="stat-icon">📋</div>
            <div class="stat-info">
                <p>Total Transaksi</p>
                <h2><?= $totalTransaksi ?></h2>
            </div>
        </div>

        <div class="card stat-card">
            <div class="stat-icon">💰</div>
            <div class="stat-info">
                <p>Total Pendapatan Parkir</p>
                <h2><?= rupiah($totalPendapatan) ?></h2>
            </div>
        </div>
    </section>

    <section class="card">
        <h3>🔎 Pencarian Riwayat Transaksi</h3>

        <form method="GET" action="<?= site_url('petugas/riwayat') ?>" class="filter-form">
            <div class="form-group">
                <label for="cari">Nomor Polisi</label>
                <input
                    type="text"
                    id="cari"
                    name="cari"
                    placeholder="Contoh: BA 1234 AA"
                    value="<?= e($cari) ?>"
                >
            </div>

            <div class="form-group">
                <label for="tanggal">Tanggal Masuk</label>
                <input
                    type="date"
                    id="tanggal"
                    name="tanggal"
                    value="<?= e($tanggal) ?>"
                >
            </div>

            <button type="submit" class="btn btn-cari">🔍 Cari</button>

            <a href="<?= site_url('petugas/riwayat') ?>" class="btn btn-reset">
                Reset
            </a>
        </form>
    </section>

    <section class="card">
        <h3>📋 Daftar Riwayat Transaksi</h3>

        <?php if ($totalTransaksi > 0): ?>

        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nomor Transaksi</th>
                        <th>Nomor Polisi</th>
                        <th>Jenis</th>
                        <th>Merk</th>
                        <th>Waktu Masuk</th>
                        <th>Waktu Keluar</th>
                        <th>Durasi</th>
                        <th>Biaya</th>
                        <th>Pembayaran</th>
                        <th>Status</th>
                    </tr>
                </thead>

                <tbody>
                    <?php $no = 1; ?>

                    <?php foreach ($riwayat as $data): ?>

                    <?php
                        $menit = (int) $data['durasi_menit'];
                        $jam = intdiv($menit, 60);
                        $sisaMenit = $menit % 60;

                        $durasi = $jam . ' jam ' . $sisaMenit . ' menit';

                        $metode = $data['metode_pembayaran'] ?? '';
                    ?>

                    <tr>
                        <td><?= $no++ ?></td>

                        <td>
                            <strong>#<?= (int) $data['id'] ?></strong>
                        </td>

                        <td>
                            <strong><?= e($data['nomor_polisi']) ?></strong>
                        </td>

                        <td><?= e($data['jenis_kendaraan']) ?></td>

                        <td><?= e($data['merk']) ?></td>

                        <td><?= e($data['waktu_masuk']) ?></td>

                        <td>
                            <?= !empty($data['waktu_keluar'])
                                ? e($data['waktu_keluar'])
                                : '-' ?>
                        </td>

                        <td><?= e($durasi) ?></td>

                        <td><?= rupiah($data['biaya']) ?></td>

                        <td>
                            <?php if (strtoupper($metode) === 'NFC'): ?>

                                <span class="metode nfc">NFC</span>

                            <?php elseif (strtoupper($metode) === 'TUNAI'): ?>

                                <span class="metode tunai">Tunai</span>

                            <?php elseif ($metode !== ''): ?>

                                <span class="metode lain"><?= e($metode) ?></span>

                            <?php else: ?>

                                -

                            <?php endif; ?>
                        </td>

                        <td>
                            <?php if ($data['status'] === 'Masuk'): ?>

                                <span class="status masuk">Sedang Parkir</span>

                            <?php else: ?>

                                <span class="status keluar">Sudah Keluar</span>

                            <?php endif; ?>
                        </td>
                    </tr>

                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>

        <?php else: ?>

        <div class="kosong">
            <h3>Data Tidak Ditemukan</h3>
            <p>Belum ada transaksi yang sesuai dengan pencarian kamu.</p>
        </div>

        <?php endif; ?>

    </section>

</main>

</body>
</html>
