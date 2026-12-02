
<?php
$namaOwner = $owner['nama'] ?? 'Owner';
$inisial = strtoupper(substr($namaOwner, 0, 1));
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Profil Owner - PARKIRKU</title>

<style>
:root {
    --navy: #101d3a;
    --navy-light: #192b50;
    --blue: #2563eb;
    --gold: #d6ad55;
    --gold-light: #f8edcf;
    --border: #e5eaf1;
}
* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
    font-family: Arial, Helvetica, sans-serif;
}
body {
    background: #f4f6fa;
    color: #243047;
}
.sidebar {
    width: 255px;
    height: 100vh;
    position: fixed;
    top: 0;
    left: 0;
    background: linear-gradient(180deg, var(--navy), #0b1530);
    padding: 28px 17px 20px;
    color: white;
    display: flex;
    flex-direction: column;
    z-index: 100;
    box-shadow: 5px 0 22px rgba(15,23,42,.12);
    overflow-y: auto;
}
.brand { padding: 0 10px; }
.logo {
    font-size: 23px;
    font-weight: 800;
    color: white;
}
.subtitle {
    color: #b8c4d8;
    font-size: 9px;
    letter-spacing: 1.5px;
    margin-top: 8px;
    margin-bottom: 38px;
    border-bottom: 1px solid rgba(255,255,255,.12);
    padding-bottom: 25px;
}
.menu-title {
    font-size: 10px;
    font-weight: bold;
    color: #8e9db8;
    letter-spacing: 1.5px;
    margin: 0 12px 14px;
}
.menu {
    display: flex;
    flex-direction: column;
    gap: 8px;
}
.menu a {
    display: flex;
    align-items: center;
    gap: 12px;
    padding: 14px 15px;
    border-radius: 8px;
    color: #d8e0ee;
    text-decoration: none;
    font-size: 13px;
    font-weight: 600;
    border-left: 4px solid transparent;
    transition: .25s;
}
.menu-icon {
    width: 23px;
    text-align: center;
    font-size: 17px;
}
.menu a:hover {
    background: rgba(255,255,255,.08);
    color: white;
}
.menu a.active {
    background: var(--blue);
    border-left-color: var(--gold);
    color: white;
}
.sidebar-bottom {
    margin-top: auto;
    padding-top: 25px;
}
.sidebar-divider {
    height: 1px;
    background: rgba(255,255,255,.14);
    margin-bottom: 18px;
}
.logout a {
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 10px;
    padding: 13px;
    background: rgba(220,38,38,.13);
    border: 1px solid rgba(248,113,113,.22);
    color: #fecaca;
    text-decoration: none;
    border-radius: 11px;
    font-size: 13px;
    font-weight: bold;
    transition: .2s;
}
.logout a:hover {
    background: #dc2626;
    color: white;
}
.main {
    margin-left: 255px;
    padding: 30px;
    min-height: 100vh;
}
.topbar {
    background: linear-gradient(110deg, var(--navy), var(--navy-light));
    color: white;
    padding: 17px 24px;
    border-radius: 14px;
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 28px;
    border-bottom: 3px solid var(--gold);
    box-shadow: 0 5px 16px rgba(16,29,58,.12);
}
.topbar h2 { font-size: 20px; }
.profile {
    display: flex;
    align-items: center;
    gap: 12px;
}
.avatar {
    width: 48px;
    height: 48px;
    background: var(--gold-light);
    color: var(--navy);
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-weight: bold;
    font-size: 19px;
    border: 2px solid var(--gold);
    flex-shrink: 0;
}
.profile-info strong {
    display: block;
    font-size: 14px;
    color: white;
    margin-bottom: 5px;
}
.profile-info small {
    color: #c4cee0;
    font-size: 12px;
}
.heading {
    margin-bottom: 23px;
}
.heading h2 {
    font-size: 25px;
    color: var(--navy);
    margin-bottom: 8px;
}
.heading p {
    color: #64748b;
    font-size: 14px;
    line-height: 1.6;
}
.profile-card {
    max-width: 850px;
    background: white;
    border: 1px solid var(--border);
    border-radius: 16px;
    overflow: hidden;
    box-shadow: 0 5px 18px rgba(16,29,58,.06);
}
.card-header {
    background: linear-gradient(110deg, var(--navy), var(--navy-light));
    color: white;
    padding: 25px 30px;
    border-bottom: 3px solid var(--gold);
    display: flex;
    align-items: center;
    gap: 18px;
}
.card-header .avatar {
    width: 65px;
    height: 65px;
    font-size: 25px;
}
.card-header h3 {
    font-size: 19px;
    margin-bottom: 7px;
}
.card-header p {
    color: #c4cee0;
    font-size: 13px;
}
.card-body {
    padding: 30px;
}
.section-label {
    font-size: 15px;
    font-weight: bold;
    color: var(--navy);
    margin-bottom: 22px;
    padding-bottom: 13px;
    border-bottom: 1px solid var(--border);
}
.alert {
    padding: 14px 17px;
    border-radius: 9px;
    margin-bottom: 20px;
    font-size: 13px;
    line-height: 1.5;
}
.success {
    background: #e3f7eb;
    border: 1px solid #b9e7ca;
    color: #176b3a;
}
.error {
    background: #fde8e7;
    border: 1px solid #f5c3c0;
    color: #a93226;
}
.form-group {
    margin-bottom: 23px;
}
.form-group label {
    display: block;
    color: #344258;
    font-size: 13px;
    font-weight: bold;
    margin-bottom: 9px;
}
.input-wrap {
    position: relative;
}
.input-icon {
    position: absolute;
    left: 15px;
    top: 50%;
    transform: translateY(-50%);
    font-size: 17px;
}
.form-group input {
    width: 100%;
    padding: 14px 15px 14px 45px;
    border: 1px solid #d8dfeb;
    border-radius: 9px;
    font-size: 14px;
    color: #243047;
    outline: none;
    background: #fbfcfe;
    transition: .2s;
}
.form-group input:focus {
    border-color: var(--blue);
    background: white;
    box-shadow: 0 0 0 3px rgba(37,99,235,.09);
}
.form-note {
    color: #7b879b;
    font-size: 11px;
    margin-top: 8px;
    line-height: 1.5;
}
.button-group {
    display: flex;
    gap: 10px;
    margin-top: 30px;
    flex-wrap: wrap;
}
.btn {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
    border: none;
    background: var(--navy);
    color: white;
    padding: 13px 21px;
    border-radius: 9px;
    cursor: pointer;
    font-weight: bold;
    text-decoration: none;
    font-size: 13px;
    border-bottom: 3px solid var(--gold);
    transition: .2s;
}
.btn:hover {
    background: var(--blue);
    transform: translateY(-2px);
}
.btn-secondary {
    background: #edf1f7;
    color: #344258;
    border-bottom-color: #cbd5e1;
}
.btn-secondary:hover {
    background: #dce4ef;
    color: var(--navy);
}
.info-box {
    max-width: 850px;
    display: flex;
    align-items: flex-start;
    gap: 13px;
    padding: 18px 20px;
    background: white;
    border: 1px solid var(--gold);
    border-left: 4px solid var(--gold);
    border-radius: 12px;
    margin-top: 20px;
}
.info-icon { font-size: 20px; }
.info-box strong {
    display: block;
    color: var(--navy);
    font-size: 13px;
    margin-bottom: 6px;
}
.info-box p {
    color: #64748b;
    font-size: 12px;
    line-height: 1.7;
}
.footer {
    text-align: center;
    color: #7b879b;
    font-size: 12px;
    margin-top: 28px;
    padding: 15px;
}
@media(max-width: 700px) {
    .sidebar {
        width: 100%;
        height: auto;
        position: relative;
        padding: 22px 16px;
    }
    .subtitle { margin-bottom: 25px; }
    .menu {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 8px;
    }
    .menu a {
        font-size: 12px;
        padding: 12px 9px;
    }
    .sidebar-bottom {
        margin-top: 20px;
        padding-top: 0;
    }
    .main {
        margin-left: 0;
        padding: 16px;
    }
    .topbar {
        padding: 15px;
        gap: 10px;
        flex-wrap: wrap;
    }
    .topbar h2 { font-size: 17px; }
    .card-header { padding: 22px 18px; }
    .card-body { padding: 22px 18px; }
    .heading h2 { font-size: 22px; }
}
</style>
</head>

<body>

<aside class="sidebar">
    <div class="brand">
        <div class="logo">🅿️ PARKIRKU</div>
        <div class="subtitle">SISTEM INFORMASI PARKIR</div>
    </div>

    <div class="menu-title">MENU UTAMA</div>

    <nav class="menu">
        <a href="<?= base_url('owner/dashboard') ?>">
            <span class="menu-icon">▦</span>
            <span>Dashboard</span>
        </a>

        <a href="<?= base_url('owner/akun') ?>">
            <span class="menu-icon">👥</span>
            <span>Manajemen Akun</span>
        </a>

        <a href="<?= base_url('owner/kartu-nfc') ?>">
            <span class="menu-icon">💳</span>
            <span>Manajemen Kartu NFC</span>
        </a>

        <a href="<?= base_url('owner/profil') ?>" class="active">
            <span class="menu-icon">👤</span>
            <span>Profil Owner</span>
        </a>

        <a href="<?= base_url('change-password') ?>">
            <span class="menu-icon">🔒</span>
            <span>Ganti Password</span>
        </a>
    </nav>

    <div class="sidebar-bottom">
        <div class="sidebar-divider"></div>
        <div class="logout">
            <a href="<?= base_url('logout') ?>">
                <span>↪</span>
                <span>Logout</span>
            </a>
        </div>
    </div>
</aside>

<main class="main">

    <div class="topbar">
        <h2>Profil Owner</h2>
        <div class="profile">
            <div class="avatar"><?= esc($inisial) ?></div>
            <div class="profile-info">
                <strong><?= esc($namaOwner) ?></strong>
                <small>Owner PARKIRKU</small>
            </div>
        </div>
    </div>

    <div class="heading">
        <h2>Profil Owner</h2>
        <p>Kelola informasi identitas akun Owner PARKIRKU.</p>
    </div>

    <section class="profile-card">

        <div class="card-header">
            <div class="avatar"><?= esc($inisial) ?></div>
            <div>
                <h3><?= esc($namaOwner) ?></h3>
                <p>Administrator Utama / Owner PARKIRKU</p>
            </div>
        </div>

        <div class="card-body">

            <div class="section-label">Informasi Akun</div>

            <?php if (session()->getFlashdata('success')): ?>
                <div class="alert success">
                    ✓ <?= esc(session()->getFlashdata('success')) ?>
                </div>
            <?php endif; ?>

            <?php if (session()->getFlashdata('error')): ?>
                <div class="alert error">
                    ⚠ <?= esc(session()->getFlashdata('error')) ?>
                </div>
            <?php endif; ?>

            <form action="<?= base_url('owner/profil') ?>" method="post">
                <?= csrf_field() ?>

                <div class="form-group">
                    <label for="nama">Nama Lengkap</label>
                    <div class="input-wrap">
                        <span class="input-icon">👤</span>
                        <input
                            type="text"
                            id="nama"
                            name="nama"
                            placeholder="Masukkan nama lengkap"
                            value="<?= esc(old('nama', $owner['nama'])) ?>"
                            required
                        >
                    </div>
                </div>

                <div class="form-group">
                    <label for="email">Alamat Email</label>
                    <div class="input-wrap">
                        <span class="input-icon">✉️</span>
                        <input
                            type="email"
                            id="email"
                            name="email"
                            placeholder="Masukkan alamat email"
                            value="<?= esc(old('email', $owner['email'])) ?>"
                            required
                        >
                    </div>
                    <p class="form-note">
                        Gunakan alamat email yang masih aktif dan dapat diakses.
                    </p>
                </div>

                <div class="button-group">
                    <button type="submit" class="btn">
                        ✓ Simpan Perubahan
                    </button>

                    <a href="<?= base_url('owner/dashboard') ?>" class="btn btn-secondary">
                        ← Kembali
                    </a>
                </div>
            </form>

        </div>
    </section>

    <div class="info-box">
        <div class="info-icon">ℹ️</div>
        <div>
            <strong>Informasi Profil</strong>
            <p>
                Pastikan nama dan alamat email sudah benar sebelum menyimpan perubahan.
                Informasi ini digunakan sebagai identitas akun Owner PARKIRKU.
            </p>
        </div>
    </div>

    <div class="footer">
        © <?= date('Y') ?> PARKIRKU. Sistem Informasi Parkir.
    </div>

</main>

</body>
</html>
