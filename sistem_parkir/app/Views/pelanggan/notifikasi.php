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
<title>Notifikasi - PARKIRKU</title>

<style>
* {
    box-sizing: border-box;
    margin: 0;
    padding: 0;
}

body {
    font-family: Arial, sans-serif;
    background: #f3f5fa;
    color: #17213a;
}

.sidebar {
    width: 250px;
    height: 100vh;
    background: #101d3a;
    color: white;
    position: fixed;
    padding: 28px 20px;
}

.logo {
    color: #d6ad55;
    font-size: 25px;
    font-weight: bold;
    margin-bottom: 40px;
}

.sidebar a {
    display: block;
    color: #dce3f2;
    text-decoration: none;
    padding: 14px;
    border-radius: 9px;
    margin-bottom: 8px;
}

.sidebar a:hover,
.sidebar a.active {
    background: #263b65;
    color: #f0c96c;
}

.main {
    margin-left: 250px;
    padding: 35px;
}

.header {
    margin-bottom: 30px;
}

.header h1 {
    font-size: 27px;
    margin-bottom: 8px;
}

.header p {
    color: #778198;
}

.notifikasi {
    background: white;
    border-radius: 13px;
    padding: 22px;
    margin-bottom: 15px;
    border: 1px solid #e5e9f1;
    display: flex;
    justify-content: space-between;
    gap: 20px;
    align-items: center;
}

.notifikasi.belum {
    border-left: 5px solid #d6ad55;
    background: #fffdf8;
}

.info h3 {
    font-size: 16px;
    margin-bottom: 8px;
}

.info p {
    color: #657087;
    line-height: 1.5;
}

.waktu {
    color: #929bad;
    font-size: 12px;
    margin-top: 10px;
}

.status {
    display: inline-block;
    font-size: 11px;
    padding: 5px 9px;
    border-radius: 20px;
    margin-top: 10px;
    background: #fff0c9;
    color: #805b12;
}

.status.sudah {
    background: #e7edf5;
    color: #59677e;
}

.tombol {
    display: inline-block;
    padding: 9px 13px;
    background: #14264f;
    color: white;
    text-decoration: none;
    border-radius: 7px;
    font-size: 12px;
    white-space: nowrap;
}

.kosong {
    background: white;
    border-radius: 13px;
    padding: 55px 20px;
    text-align: center;
    color: #778198;
}

.kosong h3 {
    color: #17213a;
    margin-bottom: 10px;
}

@media(max-width: 750px) {
    .sidebar {
        width: 100%;
        height: auto;
        position: relative;
    }

    .main {
        margin-left: 0;
        padding: 20px;
    }

    .notifikasi {
        align-items: flex-start;
        flex-direction: column;
    }
}
</style>
</head>

<body>

<div class="sidebar">
    <div class="logo">PARKIRKU</div>

    <a href="<?= site_url('pelanggan') ?>">Dashboard</a>
    <a href="<?= site_url('pelanggan#kendaraan') ?>">Kendaraan Saya</a>
    <a href="<?= site_url('pelanggan/notifikasi') ?>" class="active">Notifikasi</a>
    <a href="<?= site_url('pelanggan#riwayat') ?>">Riwayat Parkir</a>
    <a href="<?= site_url('pelanggan/logout') ?>">Keluar</a>
</div>

<div class="main">

    <div class="header">
        <h1>Notifikasi</h1>
        <p>Informasi terbaru mengenai kendaraan dan aktivitas parkir Anda.</p>
    </div>

    <?php if (!empty($notifikasi)): ?>

        <?php foreach ($notifikasi as $item): ?>

            <div class="notifikasi <?= $item['dibaca'] == 0 ? 'belum' : '' ?>">

                <div class="info">
                    <h3><?= e($item['judul']) ?></h3>

                    <p><?= e($item['pesan']) ?></p>

                    <div class="waktu">
                        <?= date('d-m-Y H:i', strtotime($item['created_at'])) ?>
                    </div>

                    <span class="status <?= $item['dibaca'] == 1 ? 'sudah' : '' ?>">
                        <?= $item['dibaca'] == 1 ? 'Sudah dibaca' : 'Belum dibaca' ?>
                    </span>
                </div>

                <?php if ($item['dibaca'] == 0): ?>
                    <a class="tombol"
                       href="<?= site_url('pelanggan/notifikasi/baca/' . $item['id']) ?>">
                        Tandai Dibaca
                    </a>
                <?php endif; ?>

            </div>

        <?php endforeach; ?>

    <?php else: ?>

        <div class="kosong">
            <h3>Belum Ada Notifikasi</h3>
            <p>Notifikasi kendaraan masuk dan keluar akan muncul di halaman ini.</p>
        </div>

    <?php endif; ?>

</div>

</body>
</html>