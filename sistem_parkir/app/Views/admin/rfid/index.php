<?php
$nama = $nama ?? 'Pengguna';
$kartu = $kartu ?? [];
$error = session()->getFlashdata('error');
$success = session()->getFlashdata('success');

$role = session()->get('role');

if ($role === 'owner') {
    $dashboardUrl = site_url('owner/dashboard');
    $roleLabel = 'Owner';
} elseif ($role === 'petugas') {
    $dashboardUrl = site_url('petugas');
    $roleLabel = 'Petugas';
} else {
    $dashboardUrl = site_url('admin');
    $roleLabel = 'Administrator';
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Manajemen RFID - PARKIRKU</title>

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
    --blue: #315ba8;
    --gold: #d4af37;
    --gold-light: #f5df9b;
    --background: #f3f6fb;
    --text: #1e293b;
    --muted: #718096;
    --border: #e8edf5;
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
    z-index: 10;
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
    align-items: center;
    gap: 10px;
    padding: 12px 13px;
    margin-bottom: 6px;
    color: #d1dbea;
    text-decoration: none;
    border-radius: 9px;
    font-size: 13px;
    transition: .2s;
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

/* MAIN */
.main {
    margin-left: 260px;
    padding: 30px;
    min-height: 100vh;
}

/* HEADER */
.header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    flex-wrap: wrap;
    gap: 16px;
    margin-bottom: 27px;
    background: linear-gradient(120deg, #172e5c, #0b1734);
    padding: 23px 25px;
    border-radius: 16px;
    border: 1px solid var(--gold);
    border-top: 3px solid var(--gold);
    box-shadow: 0 8px 25px rgba(20,38,79,.10);
}

.header h1 {
    color: white;
    font-size: 26px;
}

.header p {
    color: #c5d0e4;
    font-size: 13px;
    margin-top: 7px;
    line-height: 1.6;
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

/* INTRO */
.intro {
    background: linear-gradient(115deg, #101d3a, #23477f);
    color: white;
    padding: 25px 28px;
    border-radius: 16px;
    margin-bottom: 25px;
    border: 1px solid rgba(212,175,55,.65);
    border-left: 5px solid var(--gold);
    box-shadow: 0 8px 22px rgba(20,38,79,.10);
}

.intro small {
    color: var(--gold-light);
    font-size: 10px;
    letter-spacing: 1.5px;
    font-weight: bold;
}

.intro h2 {
    font-size: 21px;
    margin: 10px 0;
}

.intro p {
    color: #d4deef;
    font-size: 13px;
    line-height: 1.7;
}

/* ALERT */
.alert {
    padding: 14px 17px;
    border-radius: 10px;
    margin-bottom: 20px;
    font-size: 13px;
    line-height: 1.6;
}

.error {
    background: #fee2e2;
    color: #991b1b;
    border-left: 4px solid #dc2626;
}

.success {
    background: #dcfce7;
    color: #166534;
    border-left: 4px solid #16a34a;
}

/* CARD */
.card {
    background: white;
    padding: 25px;
    border-radius: 15px;
    border: 1px solid var(--border);
    border-top: 4px solid var(--gold);
    margin-bottom: 25px;
    box-shadow: 0 6px 20px rgba(20,38,79,.06);
}

.card-heading {
    display: flex;
    align-items: center;
    gap: 12px;
    margin-bottom: 22px;
}

.heading-icon {
    width: 43px;
    height: 43px;
    display: flex;
    align-items: center;
    justify-content: center;
    border-radius: 12px;
    background: #fff8e5;
    border: 1px solid #eadba9;
    font-size: 20px;
}

.card-heading h2 {
    color: var(--navy);
    font-size: 17px;
}

.card-heading p {
    color: var(--muted);
    font-size: 11px;
    margin-top: 5px;
}

/* FORM */
.form-grid {
    display: grid;
    grid-template-columns: repeat(2, minmax(0, 1fr));
    gap: 19px;
}

.field label {
    display: block;
    font-size: 12px;
    font-weight: bold;
    color: #34425b;
    margin-bottom: 9px;
}

.required {
    color: #dc2626;
}

.field input {
    width: 100%;
    padding: 13px 14px;
    border: 1px solid #d8deea;
    border-radius: 9px;
    outline: none;
    background: #fbfcfe;
    color: var(--text);
    font-size: 13px;
    transition: .2s;
}

.field input:focus {
    border-color: var(--blue);
    background: white;
    box-shadow: 0 0 0 3px rgba(37,99,235,.09);
}

.field input::placeholder {
    color: #a0aabc;
}

.btn {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
    border: 1px solid var(--gold);
    background: linear-gradient(110deg, var(--navy), #23477f);
    color: white;
    padding: 13px 23px;
    border-radius: 9px;
    cursor: pointer;
    font-weight: bold;
    font-size: 13px;
    margin-top: 23px;
    transition: .2s;
}

.btn:hover {
    background: linear-gradient(110deg, #23477f, #315ba8);
    transform: translateY(-1px);
    box-shadow: 0 5px 14px rgba(20,38,79,.15);
}

/* TABLE */
.table-wrap {
    overflow-x: auto;
    border: 1px solid var(--border);
    border-radius: 10px;
}

table {
    width: 100%;
    border-collapse: collapse;
    min-width: 760px;
}

th, td {
    padding: 15px 14px;
    text-align: left;
    border-bottom: 1px solid var(--border);
    font-size: 12px;
}

th {
    background: #f0f3f9;
    color: var(--navy);
    font-size: 11px;
    text-transform: uppercase;
    letter-spacing: .4px;
    white-space: nowrap;
}

td {
    color: #475569;
}

tbody tr:hover {
    background: #f8faff;
}

tbody tr:last-child td {
    border-bottom: none;
}

.card-number {
    font-weight: bold;
    color: #1d4d91;
}

.balance {
    font-weight: bold;
    color: var(--navy);
    white-space: nowrap;
}

.status {
    display: inline-block;
    background: #dcfce7;
    color: #166534;
    padding: 6px 11px;
    border-radius: 20px;
    font-size: 11px;
    font-weight: bold;
}

.status.nonaktif {
    background: #fee2e2;
    color: #991b1b;
}

.empty {
    text-align: center;
    color: var(--muted);
    padding: 30px !important;
}

/* FOOTER */
.footer {
    text-align: center;
    color: #94a3b8;
    font-size: 11px;
    margin-top: 28px;
    padding: 15px 0;
}

/* RESPONSIVE */
@media(max-width: 850px) {
    .sidebar {
        position: relative;
        width: 100%;
        height: auto;
        max-height: none;
    }

    .main {
        margin-left: 0;
        padding: 20px;
    }
}

@media(max-width: 600px) {
    .form-grid {
        grid-template-columns: 1fr;
    }

    .header {
        align-items: flex-start;
        flex-direction: column;
    }

    .header h1 {
        font-size: 22px;
    }

    .profile {
        width: 100%;
    }

    .card {
        padding: 19px;
    }

    .intro {
        padding: 22px;
    }
}
</style>
</head>

<body>

<aside class="sidebar">

    <div class="logo">🅿️ PARKIR<span>KU</span></div>
    <div class="logo-desc">PARKING MANAGEMENT SYSTEM</div>

    <div class="menu-title">MENU UTAMA</div>

    <a href="<?= $dashboardUrl ?>">
        <span>📊 Dashboard</span>
    </a>

    <a href="<?= site_url('rfid') ?>" class="active">
        <span>📡 Manajemen RFID</span>
    </a>

    <div class="menu-title">PENGATURAN</div>

    <a href="<?= site_url('change-password') ?>">
        <span>🔐 Ubah Password</span>
    </a>

    <a href="<?= site_url('logout') ?>">
        <span>🚪 Logout</span>
    </a>

</aside>

<main class="main">

    <header class="header">
        <div>
            <h1>Manajemen RFID</h1>
            <p>Pendaftaran kartu RFID dan pengelolaan detail pemakainya.</p>
        </div>

        <div class="profile">
            <div class="avatar">👤</div>
            <div>
                <?= esc($nama) ?>
                <div style="font-size:11px;color:#c5d0e4;font-weight:normal;margin-top:4px;">
                    <?= esc($roleLabel) ?>
                </div>
            </div>
        </div>
    </header>

    <section class="intro">
        <small>PENGELOLAAN KARTU</small>
        <h2>Manajemen Kartu RFID</h2>
        <p>
            Daftarkan kartu RFID baru dan lihat informasi kartu yang sudah
            terdaftar pada sistem PARKIRKU.
        </p>
    </section>

    <?php if ($error): ?>
        <div class="alert error">
            ⚠️ <?= esc($error) ?>
        </div>
    <?php endif; ?>

    <?php if ($success): ?>
        <div class="alert success">
            ✓ <?= esc($success) ?>
        </div>
    <?php endif; ?>

    <section class="card">

        <div class="card-heading">
            <div class="heading-icon">💳</div>
            <div>
                <h2>Pendaftaran Kartu RFID Baru</h2>
                <p>Lengkapi informasi kartu dan pemakainya.</p>
            </div>
        </div>

        <form action="<?= site_url('rfid/simpan') ?>" method="post">
            <?= csrf_field() ?>

            <div class="form-grid">

                <div class="field">
                    <label>Nomor Kartu RFID <span class="required">*</span></label>
                    <input
                        type="text"
                        name="nomor_kartu"
                        value="<?= esc(old('nomor_kartu')) ?>"
                        placeholder="Contoh: NFC004"
                        required
                    >
                </div>

                <div class="field">
                    <label>Nama Pemakai <span class="required">*</span></label>
                    <input
                        type="text"
                        name="nama_pemakai"
                        value="<?= esc(old('nama_pemakai')) ?>"
                        placeholder="Masukkan nama lengkap"
                        required
                    >
                </div>

                <div class="field">
                    <label>Nomor HP</label>
                    <input
                        type="tel"
                        name="nomor_hp"
                        value="<?= esc(old('nomor_hp')) ?>"
                        placeholder="Masukkan nomor HP"
                    >
                </div>

                <div class="field">
                    <label>Nomor Polisi Kendaraan</label>
                    <input
                        type="text"
                        name="nomor_polisi"
                        value="<?= esc(old('nomor_polisi')) ?>"
                        placeholder="Contoh: BA 1234 XX"
                    >
                </div>

            </div>

            <button type="submit" class="btn">
                ＋ Daftarkan Kartu
            </button>
        </form>

    </section>

    <section class="card">

        <div class="card-heading">
            <div class="heading-icon">📋</div>
            <div>
                <h2>Data Kartu RFID Terdaftar</h2>
                <p>Informasi seluruh kartu RFID yang tersimpan.</p>
            </div>
        </div>

        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>No.</th>
                        <th>Nomor Kartu</th>
                        <th>Nama Pemakai</th>
                        <th>Nomor HP</th>
                        <th>Nomor Polisi</th>
                        <th>Saldo</th>
                        <th>Status</th>
                    </tr>
                </thead>

                <tbody>
                <?php if (!empty($kartu)): ?>
                    <?php foreach ($kartu as $i => $row): ?>
                        <?php
                        $status = $row['status'] ?? '-';
                        $nonaktif = strtolower(trim((string) $status)) === 'nonaktif';
                        ?>
                        <tr>
                            <td><?= $i + 1 ?></td>

                            <td class="card-number">
                                <?= esc($row['nomor_kartu'] ?? '-') ?>
                            </td>

                            <td><?= esc($row['nama_pemakai'] ?? '-') ?></td>

                            <td><?= esc($row['nomor_hp'] ?? '-') ?></td>

                            <td><?= esc($row['nomor_polisi'] ?? '-') ?></td>

                            <td class="balance">
                                Rp <?= number_format((float)($row['saldo'] ?? 0), 0, ',', '.') ?>
                            </td>

                            <td>
                                <span class="status <?= $nonaktif ? 'nonaktif' : '' ?>">
                                    <?= esc($status) ?>
                                </span>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="7" class="empty">
                            Belum ada kartu RFID yang terdaftar.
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
