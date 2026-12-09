<?php
$nama = $nama ?? 'Master';
$hakAkses = $hakAkses ?? [];
$error = session()->getFlashdata('error');
$success = session()->getFlashdata('success');
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Manajemen Hak Akses - PARKIRKU</title>

<style>
* {
    box-sizing: border-box;
    margin: 0;
    padding: 0;
    font-family: Arial, sans-serif;
}

body {
    background: #f3f6fb;
    color: #1e293b;
}

.sidebar {
    width: 260px;
    height: 100vh;
    position: fixed;
    background: linear-gradient(180deg, #101d3a, #172b50);
    padding: 25px 16px;
    color: white;
}

.logo {
    font-size: 24px;
    font-weight: bold;
    padding: 0 10px;
}

.logo span {
    color: #f5df9b;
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
}

.sidebar a {
    display: block;
    padding: 12px 13px;
    margin-bottom: 6px;
    color: #d1dbea;
    text-decoration: none;
    border-radius: 9px;
    font-size: 13px;
}

.sidebar a:hover,
.sidebar a.active {
    background: linear-gradient(110deg, #315ba8, #4779cb);
    color: white;
}

.sidebar a.active {
    border-left: 4px solid #d4af37;
}

.main {
    margin-left: 260px;
    padding: 30px;
    min-height: 100vh;
}

.header {
    background: linear-gradient(120deg, #172e5c, #0b1734);
    padding: 23px 25px;
    border-radius: 16px;
    border: 1px solid #d4af37;
    border-top: 3px solid #d4af37;
    color: white;
    margin-bottom: 25px;
}

.header h1 {
    font-size: 25px;
}

.header p {
    color: #c5d0e4;
    font-size: 13px;
    margin-top: 7px;
}

.card {
    background: white;
    border-radius: 14px;
    padding: 24px;
    border: 1px solid #e8edf5;
    border-top: 4px solid #d4af37;
    box-shadow: 0 8px 25px rgba(20,38,79,.07);
}

.card-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 15px;
    flex-wrap: wrap;
    margin-bottom: 22px;
}

.card-header h2 {
    color: #14264f;
    font-size: 19px;
}

.btn {
    display: inline-block;
    padding: 11px 17px;
    border-radius: 8px;
    text-decoration: none;
    border: none;
    cursor: pointer;
    font-size: 12px;
    font-weight: bold;
}

.btn-add {
    background: #14264f;
    color: white;
}

.btn-edit {
    background: #e5efff;
    color: #2563eb;
}

.btn-delete {
    background: #fee2e2;
    color: #dc2626;
}

.btn:hover {
    opacity: .85;
}

table {
    width: 100%;
    border-collapse: collapse;
}

th, td {
    padding: 14px 12px;
    border-bottom: 1px solid #e8edf5;
    text-align: left;
    font-size: 13px;
}

th {
    background: #f1f5fb;
    color: #14264f;
}

td {
    color: #475569;
}

.alert {
    padding: 13px 16px;
    border-radius: 8px;
    margin-bottom: 17px;
    font-size: 13px;
}

.success {
    background: #dcfce7;
    color: #166534;
}

.error {
    background: #fee2e2;
    color: #991b1b;
}

.empty {
    text-align: center;
    padding: 30px;
    color: #94a3b8;
}

.actions {
    display: flex;
    gap: 7px;
    flex-wrap: wrap;
}

.footer {
    text-align: center;
    color: #94a3b8;
    font-size: 11px;
    margin-top: 25px;
}

@media(max-width: 700px) {
    .sidebar {
        position: relative;
        width: 100%;
        height: auto;
    }

    .main {
        margin-left: 0;
        padding: 18px;
    }

    .card {
        overflow-x: auto;
    }
}
</style>
</head>

<body>

<aside class="sidebar">

    <div class="logo">🅿️ PARKIR<span>KU</span></div>
    <div class="logo-desc">PARKING MANAGEMENT SYSTEM</div>

    <div class="menu-title">MENU UTAMA</div>

    <a href="<?= site_url('hak-akses') ?>" class="active">
        🔑 Manajemen Hak Akses
    </a>

    <a href="<?= site_url('hak-akses/akun') ?>">
        👥 Pengaturan Hak Akses Akun
    </a>

    <div class="menu-title">PENGATURAN</div>

    <a href="<?= site_url('change-password') ?>">
        🔐 Ubah Password
    </a>

    <a href="<?= site_url('logout') ?>">
        🚪 Logout
    </a>

</aside>

<main class="main">

    <header class="header">
        <h1>Manajemen Hak Akses</h1>
        <p>Pengaturan menu dan hak akses akun pengguna PARKIRKU.</p>
    </header>

    <?php if ($success): ?>
        <div class="alert success"><?= esc($success) ?></div>
    <?php endif; ?>

    <?php if ($error): ?>
        <div class="alert error"><?= esc($error) ?></div>
    <?php endif; ?>

    <section class="card">

        <div class="card-header">
            <h2>Daftar Hak Akses</h2>

            <div style="display:flex; gap:10px; flex-wrap:wrap;">

                <a href="<?= site_url('hak-akses/akun') ?>"
                   class="btn btn-add">
                    👥 Pengaturan Akun
                </a>

                <a href="<?= site_url('hak-akses/tambah') ?>"
                   class="btn btn-add">
                    + Tambah Hak Akses
                </a>

            </div>
        </div>

        <table>
            <thead>
                <tr>
                    <th>No.</th>
                    <th>Nama Hak Akses</th>
                    <th>Deskripsi</th>
                    <th>Aksi</th>
                </tr>
            </thead>

            <tbody>

            <?php if (!empty($hakAkses)): ?>

                <?php foreach ($hakAkses as $i => $hak): ?>

                <tr>
                    <td><?= $i + 1 ?></td>

                    <td>
                        <strong><?= esc($hak['nama_hak_akses']) ?></strong>
                    </td>

                    <td><?= esc($hak['deskripsi'] ?? '-') ?></td>

                    <td>
                        <div class="actions">

                            <a class="btn btn-edit"
                               href="<?= site_url('hak-akses/edit/'.$hak['id']) ?>">
                                Edit
                            </a>

                            <form method="post"
                                  action="<?= site_url('hak-akses/hapus/'.$hak['id']) ?>"
                                  onsubmit="return confirm('Yakin ingin menghapus hak akses ini?')">

                                <?= csrf_field() ?>

                                <button type="submit" class="btn btn-delete">
                                    Hapus
                                </button>

                            </form>

                        </div>
                    </td>
                </tr>

                <?php endforeach; ?>

            <?php else: ?>

                <tr>
                    <td colspan="4" class="empty">
                        Belum ada data hak akses.
                    </td>
                </tr>

            <?php endif; ?>

            </tbody>
        </table>

    </section>

    <footer class="footer">
        © <?= date('Y') ?> PARKIRKU — Parking Management System
    </footer>

</main>

</body>
</html>
