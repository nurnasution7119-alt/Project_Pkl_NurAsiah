<?php
$nama = $nama ?? 'Master';
$akun = $akun ?? [];
$hakAkses = $hakAkses ?? [];
$error = session()->getFlashdata('error');
$success = session()->getFlashdata('success');
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Pengaturan Hak Akses Akun - PARKIRKU</title>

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
    top: 0;
    left: 0;
    background: linear-gradient(180deg, #101d3a, #172b50);
    padding: 25px 16px;
    color: white;
    overflow-y: auto;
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
    padding: 24px;
    border-radius: 14px;
    border: 1px solid #e8edf5;
    border-top: 4px solid #d4af37;
    box-shadow: 0 8px 25px rgba(20,38,79,.07);
    margin-bottom: 22px;
}

.card h2 {
    color: #14264f;
    font-size: 18px;
    margin-bottom: 18px;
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

table {
    width: 100%;
    border-collapse: collapse;
    min-width: 950px;
}

th, td {
    padding: 14px 12px;
    border-bottom: 1px solid #e8edf5;
    text-align: left;
    font-size: 13px;
    vertical-align: top;
}

th {
    background: #f1f5fb;
    color: #14264f;
}

td {
    color: #475569;
}

.table-wrapper {
    overflow-x: auto;
}

.permission-list {
    display: flex;
    flex-direction: column;
    gap: 9px;
    min-width: 150px;
}

.permission-item {
    display: flex;
    align-items: center;
    gap: 9px;
    padding: 8px 10px;
    background: #f8fafc;
    border: 1px solid #e2e8f0;
    border-radius: 7px;
    cursor: pointer;
    color: #334155;
    font-size: 12px;
}

.permission-item:hover {
    background: #eef2ff;
    border-color: #a5b4fc;
}

.permission-item input {
    width: 17px;
    height: 17px;
    accent-color: #1d4ed8;
    cursor: pointer;
}

.btn {
    display: inline-block;
    padding: 10px 14px;
    border: none;
    border-radius: 7px;
    font-size: 12px;
    font-weight: bold;
    text-decoration: none;
    cursor: pointer;
}

.btn-save {
    background: #14264f;
    color: white;
    margin-top: 10px;
}

.btn-back {
    background: #e2e8f0;
    color: #334155;
    margin-bottom: 18px;
}

.btn:hover {
    opacity: .85;
}

.status {
    display: inline-block;
    padding: 5px 9px;
    border-radius: 20px;
    font-size: 11px;
    font-weight: bold;
}

.aktif {
    background: #dcfce7;
    color: #166534;
}

.nonaktif {
    background: #fee2e2;
    color: #991b1b;
}

.role {
    display: inline-block;
    padding: 5px 9px;
    border-radius: 20px;
    background: #e0e7ff;
    color: #3730a3;
    font-size: 11px;
    font-weight: bold;
}

.empty {
    text-align: center;
    padding: 25px;
    color: #94a3b8;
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
}
</style>
</head>

<body>

<aside class="sidebar">
    <div class="logo">🅿️ PARKIR<span>KU</span></div>
    <div class="logo-desc">PARKING MANAGEMENT SYSTEM</div>

    <div class="menu-title">PENGATURAN MASTER</div>

    <a href="<?= site_url('hak-akses') ?>">
        🔑 Manajemen Hak Akses
    </a>

    <a href="<?= site_url('hak-akses/akun') ?>" class="active">
        👥 Pengaturan Hak Akses Akun
    </a>

    <a href="<?= site_url('change-password') ?>">
        🔐 Ubah Password
    </a>

    <a href="<?= site_url('logout') ?>">
        🚪 Logout
    </a>
</aside>

<main class="main">

    <header class="header">
        <h1>Pengaturan Hak Akses Akun</h1>
        <p>
            Master dapat mengatur hak akses menu untuk akun Admin,
            Petugas, dan Owner PARKIRKU.
        </p>
    </header>

    <?php if ($success): ?>
        <div class="alert success"><?= esc($success) ?></div>
    <?php endif; ?>

    <?php if ($error): ?>
        <div class="alert error"><?= esc($error) ?></div>
    <?php endif; ?>

    <a href="<?= site_url('hak-akses') ?>" class="btn btn-back">
        ← Kembali ke Daftar Hak Akses
    </a>

    <section class="card">
        <h2>Daftar Akun PARKIRKU</h2>

        <div class="table-wrapper">
            <table>
                <thead>
                    <tr>
                        <th>No.</th>
                        <th>Nama Akun</th>
                        <th>Email</th>
                        <th>Role</th>
                        <th>Status</th>
                        <th>Hak Akses Saat Ini</th>
                        <th>Atur Hak Akses</th>
                    </tr>
                </thead>

                <tbody>
                <?php if (!empty($akun)): ?>

                    <?php foreach ($akun as $i => $user): ?>
                    <tr>
                        <td><?= $i + 1 ?></td>

                        <td>
                            <strong><?= esc($user['nama']) ?></strong>
                        </td>

                        <td><?= esc($user['email']) ?></td>

                        <td>
                            <span class="role">
                                <?= esc(ucfirst($user['role'])) ?>
                            </span>
                        </td>

                        <td>
                            <span class="status <?= strtolower($user['status'] ?? '') === 'aktif' ? 'aktif' : 'nonaktif' ?>">
                                <?= esc(ucfirst($user['status'] ?? 'Tidak diketahui')) ?>
                            </span>
                        </td>

                        <td>
                            <?= esc($user['nama_hak_akses'] ?? 'Belum diatur') ?>
                        </td>

                        <td>
                            <form method="post"
                                  action="<?= site_url('hak-akses/akun/simpan') ?>">

                                <?= csrf_field() ?>

                                <input type="hidden"
                                       name="user_id"
                                       value="<?= esc($user['id']) ?>">

                                <div class="permission-list">
                                    <?php foreach ($hakAkses as $hak): ?>
                                        <label class="permission-item">
                                            <input
                                                type="checkbox"
                                                name="hak_akses_id[]"
                                                value="<?= esc($hak['id']) ?>"
                                                <?= in_array(
                                                    (int) $hak['id'],
                                                    array_map('intval', $user['hak_akses_ids'] ?? []),
                                                    true
                                                ) ? 'checked' : '' ?>
                                            >

                                            <span><?= esc($hak['nama_hak_akses']) ?></span>
                                        </label>
                                    <?php endforeach; ?>
                                </div>

                                <button type="submit" class="btn btn-save">
                                    Simpan
                                </button>
                            </form>
                        </td>
                    </tr>
                    <?php endforeach; ?>

                <?php else: ?>
                    <tr>
                        <td colspan="7" class="empty">
                            Belum ada akun selain Master.
                        </td>
                    </tr>
                <?php endif; ?>
                </tbody>
            </table>
        </div>
    </section>

    <footer class="footer">
        © <?= date('Y') ?> PARKIRKU — Parking Management System
    </footer>

</main>

</body>
</html>
