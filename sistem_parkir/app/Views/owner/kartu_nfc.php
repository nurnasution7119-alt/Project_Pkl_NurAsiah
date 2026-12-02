
<?php
$kartuNfc = $kartuNfc ?? [];
$totalKartu = $totalKartu ?? count($kartuNfc);
$kartuAktif = $kartuAktif ?? 0;
$kartuNonaktif = $kartuNonaktif ?? 0;
$totalSaldo = $totalSaldo ?? 0;
$namaOwner = $namaOwner ?? 'Owner';
$inisial = strtoupper(substr($namaOwner, 0, 1));
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Manajemen Kartu NFC - PARKIRKU</title>

<style>
:root {
    --navy:#101d3b;
    --navy2:#1b3159;
    --blue:#2859a8;
    --gold:#d6ad58;
    --bg:#f3f6fb;
    --text:#1e293b;
    --muted:#718096;
    --green:#16845b;
    --red:#c23b48;
}

* {
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family:Arial,Helvetica,sans-serif;
}

body {
    background:var(--bg);
    color:var(--text);
}

.sidebar {
    width:255px;
    height:100vh;
    position:fixed;
    left:0;
    top:0;
    background:linear-gradient(180deg,#101d3b,#172b50);
    padding:28px 17px;
    color:white;
    display:flex;
    flex-direction:column;
    box-shadow:5px 0 22px #101d3b1f;
}

.logo {
    padding:0 10px;
    font-size:23px;
    font-weight:800;
    color:white;
}

.subtitle {
    padding:0 10px;
    color:#aab9d4;
    font-size:9px;
    letter-spacing:1.5px;
    margin-top:8px;
    margin-bottom:38px;
}

.menu-title {
    font-size:10px;
    font-weight:bold;
    color:#91a2c1;
    letter-spacing:1.5px;
    margin:0 12px 14px;
}

.menu {
    display:flex;
    flex-direction:column;
    gap:8px;
}

.menu a {
    display:flex;
    align-items:center;
    gap:12px;
    padding:14px 15px;
    border-radius:10px;
    color:#dce6f7;
    text-decoration:none;
    font-size:13px;
    font-weight:600;
}

.menu a:hover {
    background:#ffffff17;
    color:white;
}

.menu a.active {
    background:linear-gradient(100deg,#2859a8,#3674c5);
    color:white;
    border-left:4px solid var(--gold);
}

.menu-icon {
    width:23px;
    text-align:center;
    font-size:17px;
}

.sidebar-bottom {
    margin-top:auto;
}

.sidebar-divider {
    height:1px;
    background:#ffffff22;
    margin-bottom:18px;
}

.logout a {
    display:block;
    text-align:center;
    padding:13px;
    background:#dc414b26;
    border:1px solid #ff828233;
    color:#ffdada;
    text-decoration:none;
    border-radius:10px;
    font-size:13px;
    font-weight:bold;
}

.logout a:hover {
    background:#b93643;
    color:white;
}

.main {
    margin-left:255px;
    padding:30px;
    min-height:100vh;
}

.topbar {
    background:linear-gradient(110deg,#101d3b,#1d3c70);
    padding:18px 25px;
    border-radius:15px;
    display:flex;
    justify-content:space-between;
    align-items:center;
    margin-bottom:28px;
    border-bottom:3px solid var(--gold);
    box-shadow:0 6px 20px #101d3b21;
}

.topbar h2 {
    font-size:20px;
    color:white;
}

.profile {
    display:flex;
    align-items:center;
    gap:12px;
}

.avatar {
    width:44px;
    height:44px;
    background:#eaf1ff;
    color:var(--navy);
    border:2px solid var(--gold);
    border-radius:50%;
    display:flex;
    align-items:center;
    justify-content:center;
    font-weight:bold;
}

.profile-info strong {
    display:block;
    font-size:14px;
    color:white;
}

.profile-info small {
    color:#d5e1f4;
    font-size:12px;
}

.heading {
    margin-bottom:25px;
}

.heading h1 {
    color:var(--navy);
    font-size:28px;
    margin-bottom:8px;
}

.heading p {
    color:var(--muted);
    font-size:14px;
    line-height:1.6;
}

.stats {
    display:grid;
    grid-template-columns:repeat(4,minmax(0,1fr));
    gap:18px;
    margin-bottom:27px;
}

.stat {
    border-radius:15px;
    padding:23px;
    box-shadow:0 6px 18px #101d3b1a;
    position:relative;
    overflow:hidden;
}

.stat:nth-child(1) {
    background:linear-gradient(135deg,#142c52,#2859a8);
    border-bottom:4px solid var(--gold);
}

.stat:nth-child(2) {
    background:linear-gradient(135deg,#126044,#23966b);
    border-bottom:4px solid #b8e6c9;
}

.stat:nth-child(3) {
    background:linear-gradient(135deg,#843541,#c4515e);
    border-bottom:4px solid #f2b9bd;
}

.stat:nth-child(4) {
    background:linear-gradient(135deg,#8a6423,#c49a43);
    border-bottom:4px solid #f5df9e;
}

.stat-label {
    color:#ffffffdf;
    font-size:12px;
    font-weight:600;
    margin-bottom:13px;
}

.stat-value {
    color:white;
    font-size:27px;
    font-weight:800;
}

.panel {
    background:white;
    border-radius:16px;
    padding:26px;
    margin-bottom:25px;
    box-shadow:0 8px 22px #101d3b14;
}

.panel-add {
    background:linear-gradient(135deg,#fff 65%,#edf3ff);
    border:1px solid #d5e0f0;
    border-top:5px solid var(--gold);
}

.panel-list {
    background:linear-gradient(135deg,#fff,#f5f8ff);
    border:1px solid #d5e0f0;
    border-top:5px solid var(--blue);
}

.panel-heading {
    margin-bottom:23px;
    padding-bottom:17px;
    border-bottom:2px solid #e8edf5;
}

.panel h3 {
    color:#17396d;
    font-size:18px;
}

.panel-heading p {
    color:var(--muted);
    font-size:12px;
    margin-top:7px;
}

.form-grid {
    display:grid;
    grid-template-columns:1.2fr 1fr auto;
    gap:16px;
    align-items:end;
}

.field label {
    display:block;
    font-size:12px;
    font-weight:bold;
    color:#34445f;
    margin-bottom:9px;
}

.field input {
    width:100%;
    padding:14px;
    border:1px solid #cbd7e8;
    border-radius:10px;
    outline:none;
    font-size:13px;
    background:#f5f8fd;
}

.field input:focus {
    background:white;
    border-color:var(--blue);
    box-shadow:0 0 0 3px #2859a822;
}

.btn {
    border:none;
    border-radius:9px;
    padding:12px 15px;
    font-size:12px;
    font-weight:bold;
    cursor:pointer;
    transition:.2s;
}

.btn-primary {
    background:linear-gradient(135deg,#142c52,#3674c5);
    color:white;
    border-bottom:3px solid var(--gold);
}

.btn-green {
    background:var(--green);
    color:white;
}

.btn-red {
    background:var(--red);
    color:white;
}

.btn:hover {
    filter:brightness(.92);
    transform:translateY(-1px);
}

.alert {
    padding:14px 17px;
    border-radius:10px;
    margin-bottom:20px;
    font-size:13px;
}

.alert.success {
    background:#e3f5eb;
    color:#176b49;
    border:1px solid #c5e9d4;
}

.alert.error {
    background:#fff0f0;
    color:#ad303b;
    border:1px solid #f5d1d4;
}

.nfc-grid {
    display:grid;
    grid-template-columns:repeat(2,minmax(0,1fr));
    gap:23px;
}

.nfc-item {
    min-width:0;
    border:1px solid #d5e0f0;
    border-bottom:4px solid var(--gold);
    border-radius:16px;
    padding:16px;
    background:white;
    box-shadow:0 6px 18px #101d3b14;
    transition:.2s;
}

.nfc-item:hover {
    transform:translateY(-3px);
    box-shadow:0 10px 24px #101d3b21;
}

.digital-card {
    min-height:205px;
    padding:23px;
    border-radius:15px;
    color:white;
    background:
        radial-gradient(circle at 90% 10%,#60a5fa4d,transparent 35%),
        linear-gradient(135deg,#101d3b,#192c53 55%,#2859a8);
    position:relative;
    overflow:hidden;
    box-shadow:0 9px 20px #101d3b33;
    border-bottom:4px solid var(--gold);
}

.digital-card::before {
    content:"";
    position:absolute;
    width:180px;
    height:180px;
    border:1px solid #ffffff15;
    border-radius:50%;
    right:-65px;
    bottom:-100px;
}

.digital-card.nonaktif {
    background:linear-gradient(135deg,#334155,#64748b);
}

.card-top,
.card-middle,
.card-bottom {
    position:relative;
    z-index:1;
}

.card-top {
    display:flex;
    justify-content:space-between;
    align-items:center;
}

.card-brand {
    font-size:16px;
    font-weight:800;
    letter-spacing:1.5px;
}

.card-type {
    font-size:9px;
    color:#bfdbfe;
    letter-spacing:1.8px;
    margin-top:5px;
}

.card-chip {
    width:47px;
    height:35px;
    border-radius:7px;
    margin-top:20px;
    background:linear-gradient(135deg,#fde68a,#d6a84c,#fef3c7);
    border:1px solid #ffffff59;
    position:relative;
}

.card-chip::before,
.card-chip::after {
    content:"";
    position:absolute;
    background:#78501459;
}

.card-chip::before {
    width:100%;
    height:1px;
    top:50%;
}

.card-chip::after {
    height:100%;
    width:1px;
    left:50%;
}

.card-middle {
    margin-top:15px;
}

.card-number-label,
.card-balance-label {
    color:#bfdbfe;
    font-size:9px;
    letter-spacing:1.5px;
    margin-bottom:6px;
}

.card-number {
    font-size:21px;
    font-weight:700;
    letter-spacing:2px;
    overflow-wrap:anywhere;
}

.card-bottom {
    display:flex;
    justify-content:space-between;
    align-items:end;
    margin-top:19px;
    gap:10px;
}

.card-balance {
    font-size:22px;
    font-weight:800;
}

.card-status {
    font-size:10px;
    font-weight:bold;
    padding:7px 11px;
    border-radius:20px;
    background:#dcfce729;
    color:#bbf7d0;
    border:1px solid #bbf7d04d;
    white-space:nowrap;
}

.card-status.off {
    color:#fecaca;
    background:#fee2e221;
    border-color:#fecaca4d;
}

.card-caption {
    display:flex;
    justify-content:space-between;
    align-items:center;
    gap:8px;
    margin-top:14px;
    color:#52627c;
    font-size:11px;
    font-weight:600;
}

.card-actions {
    margin-top:17px;
    display:grid;
    grid-template-columns:1fr auto;
    gap:10px;
    align-items:center;
}

.topup-form {
    display:flex;
    gap:8px;
    min-width:0;
}

.topup-form input {
    width:100%;
    min-width:0;
    padding:11px;
    border:1px solid #cbd7e8;
    border-radius:9px;
    font-size:12px;
    background:#f5f8fd;
}

.status-form button {
    white-space:nowrap;
}

.disabled-note {
    color:#94a3b8;
    font-size:12px;
    padding:10px 0;
}

.empty {
    grid-column:1/-1;
    text-align:center;
    padding:55px 20px;
    border:1px dashed #8ba8d4;
    border-radius:14px;
    background:#edf3ff;
    color:var(--muted);
}

.empty-icon {
    font-size:35px;
    margin-bottom:12px;
}

.empty strong {
    display:block;
    color:var(--navy);
    margin-bottom:7px;
}

.footer {
    text-align:center;
    color:#8492a8;
    font-size:12px;
    margin-top:25px;
    padding:18px;
    border-top:1px solid #e3e9f2;
}

@media(max-width:1150px) {
    .stats {
        grid-template-columns:repeat(2,minmax(0,1fr));
    }

    .nfc-grid {
        grid-template-columns:1fr;
    }
}

@media(max-width:900px) {
    .form-grid {
        grid-template-columns:1fr 1fr;
    }

    .form-grid .btn {
        grid-column:1/-1;
    }
}

@media(max-width:700px) {
    .sidebar {
        width:100%;
        height:auto;
        position:relative;
        padding:22px 16px;
    }

    .subtitle {
        margin-bottom:24px;
    }

    .menu {
        display:grid;
        grid-template-columns:repeat(2,minmax(0,1fr));
    }

    .sidebar-bottom {
        margin-top:20px;
    }

    .main {
        margin-left:0;
        padding:16px;
    }

    .topbar {
        padding:15px;
    }

    .stats {
        gap:10px;
    }

    .stat {
        padding:15px;
    }

    .stat-value {
        font-size:19px;
    }

    .panel {
        padding:17px;
    }

    .form-grid {
        grid-template-columns:1fr;
    }

    .form-grid .btn {
        grid-column:auto;
    }

    .card-actions {
        grid-template-columns:1fr;
    }

    .status-form button {
        width:100%;
    }
}

@media(max-width:400px) {
    .card-number {
        font-size:16px;
    }

    .card-balance {
        font-size:17px;
    }

    .topup-form {
        flex-wrap:wrap;
    }

    .topup-form button {
        width:100%;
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
        <a href="<?= base_url('owner/dashboard') ?>">
            <span class="menu-icon">▦</span> Dashboard
        </a>

        <a href="<?= base_url('owner/akun') ?>">
            <span class="menu-icon">👥</span> Manajemen Akun
        </a>

        <a href="<?= base_url('owner/kartu-nfc') ?>" class="active">
            <span class="menu-icon">💳</span> Manajemen Kartu NFC
        </a>

        <a href="<?= base_url('change-password') ?>">
            <span class="menu-icon">⚙️</span> Ganti Password
        </a>
    </nav>

    <div class="sidebar-bottom">
        <div class="sidebar-divider"></div>
        <div class="logout">
            <a href="<?= base_url('logout') ?>">↪ Logout</a>
        </div>
    </div>
</aside>

<main class="main">

    <div class="topbar">
        <h2>Manajemen Kartu NFC</h2>

        <div class="profile">
            <div class="avatar"><?= esc($inisial) ?></div>
            <div class="profile-info">
                <strong><?= esc($namaOwner) ?></strong>
                <small>Owner PARKIRKU</small>
            </div>
        </div>
    </div>

    <div class="heading">
        <h1>Manajemen Kartu NFC</h1>
        <p>Kelola kartu pembayaran parkir, saldo, dan status kartu NFC.</p>
    </div>

    <?php if (session()->getFlashdata('success')): ?>
        <div class="alert success">
            <?= esc(session()->getFlashdata('success')) ?>
        </div>
    <?php endif; ?>

    <?php if (session()->getFlashdata('error')): ?>
        <div class="alert error">
            <?= esc(session()->getFlashdata('error')) ?>
        </div>
    <?php endif; ?>

    <section class="stats">
        <div class="stat">
            <div class="stat-label">Total Kartu NFC</div>
            <div class="stat-value"><?= number_format((int)$totalKartu,0,',','.') ?></div>
        </div>

        <div class="stat">
            <div class="stat-label">Kartu Aktif</div>
            <div class="stat-value"><?= number_format((int)$kartuAktif,0,',','.') ?></div>
        </div>

        <div class="stat">
            <div class="stat-label">Kartu Nonaktif</div>
            <div class="stat-value"><?= number_format((int)$kartuNonaktif,0,',','.') ?></div>
        </div>

        <div class="stat">
            <div class="stat-label">Total Saldo</div>
            <div class="stat-value" style="font-size:19px">
                Rp<?= number_format((float)$totalSaldo,0,',','.') ?>
            </div>
        </div>
    </section>

    <section class="panel panel-add">
        <div class="panel-heading">
            <h3>＋ Tambah Kartu NFC</h3>
            <p>Daftarkan kartu baru dan tentukan saldo awalnya.</p>
        </div>

        <form action="<?= base_url('owner/kartu-nfc') ?>" method="post" class="form-grid">
            <?= csrf_field() ?>
            <input type="hidden" name="aksi" value="tambah">

            <div class="field">
                <label>Nomor Kartu NFC</label>
                <input type="text" name="nomor_kartu"
                       placeholder="Contoh: NFC003" maxlength="30" required>
            </div>

            <div class="field">
                <label>Saldo Awal (Rp)</label>
                <input type="number" name="saldo" min="0"
                       max="1000000000" step="0.01"
                       placeholder="Contoh: 10000" required>
            </div>

            <button type="submit" class="btn btn-primary">
                Tambahkan Kartu
            </button>
        </form>
    </section>

    <section class="panel panel-list">
        <div class="panel-heading">
            <h3>Daftar Kartu NFC</h3>
            <p>Informasi kartu dan pengaturan saldo setiap pengguna.</p>
        </div>

        <div class="nfc-grid">

            <?php if (!empty($kartuNfc)): ?>

                <?php foreach ($kartuNfc as $kartu): ?>
                    <?php $aktif = ($kartu['status'] ?? '') === 'Aktif'; ?>

                    <article class="nfc-item">

                        <div class="digital-card <?= $aktif ? '' : 'nonaktif' ?>">

                            <div class="card-top">
                                <div>
                                    <div class="card-brand">PARKIRKU</div>
                                    <div class="card-type">NFC PAYMENT CARD</div>
                                </div>
                                <div style="font-size:25px">📶</div>
                            </div>

                            <div class="card-chip"></div>

                            <div class="card-middle">
                                <div class="card-number-label">NOMOR KARTU</div>
                                <div class="card-number">
                                    <?= esc($kartu['nomor_kartu']) ?>
                                </div>
                            </div>

                            <div class="card-bottom">
                                <div>
                                    <div class="card-balance-label">SALDO KARTU</div>
                                    <div class="card-balance">
                                        Rp<?= number_format((float)$kartu['saldo'],0,',','.') ?>
                                    </div>
                                </div>

                                <span class="card-status <?= $aktif ? '' : 'off' ?>">
                                    <?= $aktif ? '● AKTIF' : '● NONAKTIF' ?>
                                </span>
                            </div>

                        </div>

                        <div class="card-caption">
                            <span>Kartu NFC PARKIRKU</span>
                            <span>ID #<?= (int)$kartu['id'] ?></span>
                        </div>

                        <div class="card-actions">

                            <?php if ($aktif): ?>
                                <form action="<?= base_url('owner/kartu-nfc') ?>"
                                      method="post" class="topup-form">
                                    <?= csrf_field() ?>
                                    <input type="hidden" name="aksi" value="topup">
                                    <input type="hidden" name="id" value="<?= (int)$kartu['id'] ?>">

                                    <input type="number" name="jumlah"
                                           min="0.01" max="1000000000"
                                           step="0.01"
                                           placeholder="Jumlah top up (Rp)" required>

                                    <button type="submit" class="btn btn-green">
                                        + Top Up
                                    </button>
                                </form>
                            <?php else: ?>
                                <div class="disabled-note">
                                    Kartu nonaktif, top up tidak tersedia.
                                </div>
                            <?php endif; ?>

                            <form action="<?= base_url('owner/kartu-nfc') ?>"
                                  method="post" class="status-form"
                                  onsubmit="return confirm('Apakah Anda yakin ingin mengubah status kartu ini?')">
                                <?= csrf_field() ?>
                                <input type="hidden" name="aksi" value="status">
                                <input type="hidden" name="id" value="<?= (int)$kartu['id'] ?>">

                                <?php if ($aktif): ?>
                                    <input type="hidden" name="status" value="Nonaktif">
                                    <button type="submit" class="btn btn-red">
                                        Nonaktifkan
                                    </button>
                                <?php else: ?>
                                    <input type="hidden" name="status" value="Aktif">
                                    <button type="submit" class="btn btn-green">
                                        Aktifkan
                                    </button>
                                <?php endif; ?>
                            </form>

                        </div>
                    </article>

                <?php endforeach; ?>

            <?php else: ?>

                <div class="empty">
                    <div class="empty-icon">💳</div>
                    <strong>Belum Ada Kartu NFC</strong>
                    Silakan tambahkan kartu NFC melalui formulir di atas.
                </div>

            <?php endif; ?>

        </div>
    </section>

    <div class="footer">
        © <?= date('Y') ?> PARKIRKU. Sistem Informasi Parkir.
    </div>

</main>
</body>
</html>
