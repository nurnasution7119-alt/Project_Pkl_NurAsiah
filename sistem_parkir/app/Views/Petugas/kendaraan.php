<?php
function e($value)
{
    return esc((string) $value);
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Manajemen Kendaraan - PARKIRKU</title>

<style>
:root {
    --navy: #101d3a;
    --navy-light: #192b50;
    --blue: #2563eb;
    --blue-soft: #eaf1ff;
    --gold: #d6ad55;
    --gold-light: #f8edcf;
    --background: #f4f6fa;
    --text: #243047;
    --muted: #718096;
    --white: #ffffff;
    --border: #e5eaf1;
}

* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
    font-family: Arial, sans-serif;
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
    padding: 27px 18px;
    background: linear-gradient(180deg, var(--navy), #0b1530);
    color: var(--white);
    display: flex;
    flex-direction: column;
    z-index: 100;
    overflow-y: auto;
}

.logo {
    font-size: 23px;
    font-weight: bold;
    letter-spacing: .5px;
    margin-bottom: 8px;
}

.logo span {
    color: var(--gold);
}

.subtitle {
    font-size: 10px;
    color: #b8c4d8;
    letter-spacing: 1.3px;
    padding-bottom: 27px;
    border-bottom: 1px solid rgba(255,255,255,.12);
}

.menu-title {
    font-size: 10px;
    font-weight: bold;
    letter-spacing: 1.5px;
    color: #8e9db8;
    margin: 27px 10px 13px;
}

.menu {
    display: flex;
    flex-direction: column;
    gap: 7px;
}

.menu a {
    display: flex;
    align-items: center;
    gap: 11px;
    padding: 13px 14px;
    border-radius: 8px;
    border-left: 4px solid transparent;
    color: #d8e0ee;
    text-decoration: none;
    font-size: 13px;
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
    padding: 12px;
    text-align: center;
    border-radius: 8px;
    background: #a8323e;
    color: white;
    text-decoration: none;
    font-size: 13px;
    font-weight: bold;
    transition: .2s;
}

.logout a:hover {
    background: #c43d4b;
}

/* KONTEN UTAMA */
.main {
    margin-left: 260px;
    padding: 30px;
    min-height: 100vh;
}

/* HEADER */
.topbar {
    background: linear-gradient(110deg, var(--navy), var(--navy-light));
    color: white;
    padding: 19px 25px;
    border-radius: 12px;
    border-bottom: 3px solid var(--gold);
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 15px;
    margin-bottom: 27px;
    box-shadow: 0 5px 16px rgba(16,29,58,.12);
}

.topbar h2 {
    font-size: 20px;
    color: white;
    margin-bottom: 5px;
}

.topbar p {
    color: #c4cee0;
    font-size: 12px;
}

.user {
    display: flex;
    align-items: center;
    gap: 11px;
    font-size: 13px;
    color: white;
    font-weight: bold;
}

/* KARTU */
.card {
    background: white;
    border-radius: 12px;
    padding: 25px;
    margin-bottom: 21px;
    border: 1px solid var(--border);
    border-top: 3px solid var(--gold);
    box-shadow: 0 4px 13px rgba(16,29,58,.045);
}

.card h3 {
    color: var(--navy);
    font-size: 17px;
    margin-bottom: 11px;
}

.subtitle-card {
    color: var(--muted);
    font-size: 13px;
    margin-bottom: 22px;
}

/* ALERT */
.alert {
    padding: 13px 16px;
    border-radius: 9px;
    margin-bottom: 18px;
    font-size: 14px;
}

.success {
    background: #e7f8ef;
    color: #17663d;
}

.error {
    background: #fff0f0;
    color: #a52a2a;
}

/* FORM */
.form-grid {
    display: grid;
    grid-template-columns: repeat(2, minmax(0,1fr));
    gap: 17px;
}

.field {
    display: flex;
    flex-direction: column;
    gap: 8px;
}

.field.full {
    grid-column: 1 / -1;
}

label {
    font-size: 13px;
    font-weight: bold;
    color: #34415c;
}

input, select {
    width: 100%;
    padding: 12px 13px;
    border: 1px solid var(--border);
    border-radius: 9px;
    outline: none;
    font-size: 14px;
    background: white;
}

input:focus, select:focus {
    border-color: var(--gold);
    box-shadow: 0 0 0 3px rgba(214,173,85,.13);
}

.hint {
    color: var(--muted);
    font-size: 12px;
}

/* PASSWORD DAN TOMBOL MATA */
.password-wrapper {
    position: relative;
    width: 100%;
}

.password-wrapper input {
    width: 100%;
    padding-right: 48px;
}

.toggle-password {
    position: absolute;
    right: 12px;
    top: 50%;
    transform: translateY(-50%);
    width: 30px;
    height: 30px;
    padding: 0;
    border: none;
    background: transparent;
    color: #64748b;
    font-size: 19px;
    display: flex;
    align-items: center;
    justify-content: center;
    cursor: pointer;
}

.toggle-password:hover {
    background: transparent;
    color: var(--blue);
}

.toggle-password:disabled {
    cursor: not-allowed;
    opacity: .4;
}

button {
    border: 0;
    border-radius: 8px;
    padding: 12px 20px;
    background: var(--navy);
    color: white;
    font-weight: bold;
    cursor: pointer;
}

button:hover {
    background: var(--blue);
}

.form-actions {
    margin-top: 22px;
    display: flex;
    justify-content: flex-end;
}

/* FILTER */
.filter-grid {
    display: grid;
    grid-template-columns: 2fr 1fr 1fr;
    gap: 13px;
    margin-bottom: 18px;
}

.filter-info {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 10px;
    flex-wrap: wrap;
    margin-bottom: 14px;
    font-size: 13px;
    color: var(--muted);
}

.reset-btn {
    background: var(--blue-soft);
    color: var(--navy);
    padding: 10px 14px;
    text-decoration: none;
    border-radius: 8px;
    font-size: 12px;
    font-weight: bold;
}

.reset-btn:hover {
    background: var(--gold-light);
}

/* TABEL */
.table-wrap {
    width: 100%;
    overflow-x: auto;
}

table {
    width: 100%;
    border-collapse: collapse;
    min-width: 850px;
}

th, td {
    text-align: left;
    padding: 14px 12px;
    border-bottom: 1px solid var(--border);
    font-size: 13px;
}

th {
    color: #718096;
    font-size: 11px;
    text-transform: uppercase;
    letter-spacing: .5px;
    background: #f8f9fc;
}

td strong {
    color: var(--navy);
}

.badge {
    display: inline-block;
    padding: 6px 9px;
    border-radius: 20px;
    background: #edf2ff;
    color: #334e9b;
    font-size: 11px;
    font-weight: bold;
}

.status-aktif {
    display: inline-block;
    background: #e7f8ef;
    color: #17663d;
    padding: 6px 9px;
    border-radius: 20px;
    font-size: 11px;
    font-weight: bold;
}

.status-keluar {
    display: inline-block;
    background: #edf2ff;
    color: #334e9b;
    padding: 6px 9px;
    border-radius: 20px;
    font-size: 11px;
    font-weight: bold;
}

.empty {
    text-align: center;
    color: var(--muted);
    padding: 30px;
}

tr.sembunyi {
    display: none !important;
}

/* FOOTER */
.footer {
    text-align: center;
    color: #8994a6;
    font-size: 11px;
    padding: 12px 0 3px;
}

/* RESPONSIVE */
@media (max-width: 850px) {
    .sidebar {
        width: 220px;
    }

    .main {
        margin-left: 220px;
        padding: 22px;
    }
}

@media (max-width: 650px) {
    .sidebar {
        width: 100%;
        height: auto;
        min-height: auto;
        position: relative;
        padding: 20px;
    }

    .subtitle {
        padding-bottom: 17px;
    }

    .menu-title {
        margin-top: 18px;
    }

    .menu {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
    }

    .menu a {
        padding: 11px 9px;
        font-size: 11px;
    }

    .logout {
        margin-top: 18px;
    }

    .main {
        margin-left: 0;
        padding: 16px;
    }

    .topbar {
        padding: 16px;
        align-items: flex-start;
        flex-direction: column;
    }

    .form-grid,
    .filter-grid {
        grid-template-columns: 1fr;
    }

    .field.full {
        grid-column: auto;
    }

    .card {
        padding: 20px;
    }
}
</style>
</head>

<body>

<aside class="sidebar">

    <div class="logo">🅿️ <span>PARKIRKU</span></div>
    <div class="subtitle">SISTEM INFORMASI PARKIR</div>

    <div class="menu-title">MENU UTAMA</div>

    <nav class="menu">

        <a href="<?= site_url('petugas') ?>">
            ▦ Dashboard
        </a>

        <a href="<?= site_url('petugas/masuk') ?>">
            🚗 Kendaraan Masuk
        </a>

        <a href="<?= site_url('petugas/keluar') ?>">
            🚘 Kendaraan Keluar
        </a>

        <a href="<?= site_url('petugas/riwayat') ?>">
            📋 Riwayat Transaksi
        </a>

        <a href="<?= site_url('petugas/kendaraan') ?>" class="active">
            🚙 Manajemen Kendaraan
        </a>

        <a href="<?= site_url('petugas/bantuan') ?>">
            🆘 Bantuan
        </a>

        <?php if (function_exists('punyaHakAkses') && punyaHakAkses('rfid')): ?>
            <a href="<?= site_url('rfid') ?>">
                📡 Manajemen RFID
            </a>
        <?php endif; ?>

        <a href="<?= site_url('change-password') ?>">
            🔐 Ganti Password
        </a>

    </nav>

    <div class="logout">
        <a href="<?= site_url('logout') ?>">↪ Logout</a>
    </div>

</aside>

<main class="main">

    <div class="topbar">
        <div>
            <h2>Manajemen Kendaraan</h2>
            <p>Pendaftaran pelanggan dan pengelolaan kendaraan PARKIRKU.</p>
        </div>

        <div class="user">
            👤 <?= e(session()->get('nama') ?? 'Petugas') ?>
        </div>
    </div>

    <?php if (session()->getFlashdata('success')): ?>
        <div class="alert success">
            <?= e(session()->getFlashdata('success')) ?>
        </div>
    <?php endif; ?>

    <?php if (session()->getFlashdata('error')): ?>
        <div class="alert error">
            <?= e(session()->getFlashdata('error')) ?>
        </div>
    <?php endif; ?>

    <!-- FORM REGISTRASI -->
    <section class="card">

        <h3>Registrasi Pelanggan & Kendaraan</h3>

        <p class="subtitle-card">
            Daftarkan pelanggan baru atau tambahkan kendaraan ke akun pelanggan yang sudah ada.
        </p>

        <form action="<?= site_url('petugas/kendaraan/simpan') ?>" method="post">

            <?= csrf_field() ?>

            <div class="form-grid">

                <div class="field full">
                    <label for="pelanggan_id">Pelanggan Lama (Opsional)</label>

                    <select name="pelanggan_id" id="pelanggan_id">
                        <option value="">-- Pelanggan Baru --</option>

                        <?php foreach ($pelanggan as $p): ?>
                            <option value="<?= (int) $p['id'] ?>">
                                <?= e($p['nama']) ?> - <?= e($p['email']) ?>
                            </option>
                        <?php endforeach; ?>

                    </select>

                    <span class="hint">
                        Pilih pelanggan lama jika kendaraan akan ditambahkan ke akun yang sudah terdaftar.
                    </span>
                </div>

                <div class="field">
                    <label for="nama">Nama Pelanggan</label>

                    <input
                        type="text"
                        id="nama"
                        name="nama"
                        maxlength="100"
                        placeholder="Nama lengkap pelanggan"
                        required
                    >
                </div>

                <div class="field">
                    <label for="email">Email Pelanggan</label>

                    <input
                        type="email"
                        id="email"
                        name="email"
                        maxlength="100"
                        placeholder="email@contoh.com"
                        required
                    >
                </div>

                <div class="field full" id="passwordField">
                    <label for="password">Password Akun Baru</label>

                    <div class="password-wrapper">
                        <input
                            type="password"
                            id="password"
                            name="password"
                            minlength="8"
                            autocomplete="new-password"
                            placeholder="Minimal 8 karakter"
                        >

                        <button
                            type="button"
                            id="togglePassword"
                            class="toggle-password"
                            aria-label="Tampilkan password"
                            aria-pressed="false"
                        >👁</button>
                    </div>

                    <span class="hint">
                        Hanya diperlukan saat membuat akun pelanggan baru.
                    </span>
                </div>

                <div class="field">
                    <label for="nomor_polisi">Nomor Polisi</label>

                    <input
                        type="text"
                        id="nomor_polisi"
                        name="nomor_polisi"
                        maxlength="15"
                        placeholder="Contoh: BA 1234 XX"
                        required
                    >
                </div>

                <div class="field">
                    <label for="jenis_kendaraan">Jenis Kendaraan</label>

                    <select id="jenis_kendaraan" name="jenis_kendaraan" required>
                        <option value="">Pilih jenis kendaraan</option>
                        <option value="Motor">Motor</option>
                        <option value="Mobil">Mobil</option>
                    </select>
                </div>

                <div class="field">
                    <label for="merk">Merk Kendaraan</label>

                    <input
                        type="text"
                        id="merk"
                        name="merk"
                        maxlength="100"
                        placeholder="Contoh: Honda"
                    >
                </div>

                <div class="field">
                    <label for="warna">Warna Kendaraan</label>

                    <input
                        type="text"
                        id="warna"
                        name="warna"
                        maxlength="50"
                        placeholder="Contoh: Hitam"
                    >
                </div>

            </div>

            <div class="form-actions">
                <button type="submit">
                    Simpan Pelanggan & Kendaraan
                </button>
            </div>

        </form>

    </section>

    <!-- DATA KENDARAAN -->
    <section class="card">

        <h3>Data Kendaraan Terdaftar</h3>

        <p class="subtitle-card">
            Cari dan saring kendaraan berdasarkan nomor polisi, pelanggan, jenis, dan status parkir.
        </p>

        <div class="filter-grid">

            <div class="field">
                <label for="cariKendaraan">
                    Cari Kendaraan / Pelanggan
                </label>

                <input
                    type="search"
                    id="cariKendaraan"
                    placeholder="Nomor polisi, nama, atau email..."
                >
            </div>

            <div class="field">
                <label for="filterJenis">Jenis Kendaraan</label>

                <select id="filterJenis">
                    <option value="">Semua Jenis</option>
                    <option value="Motor">Motor</option>
                    <option value="Mobil">Mobil</option>
                </select>
            </div>

            <div class="field">
                <label for="filterStatus">Status Parkir</label>

                <select id="filterStatus">
                    <option value="">Semua Status</option>
                    <option value="masuk">Sedang Parkir</option>
                    <option value="keluar">Sudah Keluar / Tidak Parkir</option>
                </select>
            </div>

        </div>

        <div class="filter-info">

            <span id="jumlahHasil">
                Menampilkan data kendaraan
            </span>

            <button type="button" class="reset-btn" id="resetFilter">
                Reset Filter
            </button>

        </div>

        <div class="table-wrap">

            <table id="tabelKendaraan">

                <thead>
                    <tr>
                        <th>No.</th>
                        <th>Nomor Polisi</th>
                        <th>Jenis</th>
                        <th>Merk</th>
                        <th>Warna</th>
                        <th>Pemilik / Pelanggan</th>
                        <th>Email</th>
                        <th>Status Parkir</th>
                    </tr>
                </thead>

                <tbody>

                    <?php if (!empty($kendaraan)): ?>

                        <?php foreach ($kendaraan as $i => $k): ?>

                            <?php
                            $status = strtolower($k['status_parkir'] ?? 'keluar');
                            $status = $status === 'masuk' ? 'masuk' : 'keluar';
                            ?>

                            <tr
                                data-jenis="<?= e($k['jenis_kendaraan']) ?>"
                                data-status="<?= e($status) ?>"
                                data-cari="<?= e(
                                    ($k['nomor_polisi'] ?? '') . ' ' .
                                    ($k['nama_pelanggan'] ?? '') . ' ' .
                                    ($k['email_pelanggan'] ?? '')
                                ) ?>"
                            >

                                <td><?= $i + 1 ?></td>

                                <td>
                                    <strong><?= e($k['nomor_polisi']) ?></strong>
                                </td>

                                <td>
                                    <span class="badge">
                                        <?= e($k['jenis_kendaraan']) ?>
                                    </span>
                                </td>

                                <td><?= e($k['merk'] ?: '-') ?></td>

                                <td><?= e($k['warna'] ?: '-') ?></td>

                                <td>
                                    <?= e($k['nama_pelanggan'] ?: 'Belum terhubung') ?>
                                </td>

                                <td>
                                    <?= e($k['email_pelanggan'] ?: '-') ?>
                                </td>

                                <td>

                                    <?php if ($status === 'masuk'): ?>

                                        <span class="status-aktif">
                                            Sedang Parkir
                                        </span>

                                    <?php else: ?>

                                        <span class="status-keluar">
                                            Tidak Sedang Parkir
                                        </span>

                                    <?php endif; ?>

                                </td>

                            </tr>

                        <?php endforeach; ?>

                    <?php else: ?>

                        <tr>
                            <td colspan="8" class="empty">
                                Belum ada kendaraan yang terdaftar.
                            </td>
                        </tr>

                    <?php endif; ?>

                    <tr id="tidakDitemukan" style="display:none">
                        <td colspan="8" class="empty">
                            Kendaraan tidak ditemukan sesuai pencarian atau filter.
                        </td>
                    </tr>

                </tbody>

            </table>

        </div>

    </section>

    <div class="footer">
        © <?= date('Y') ?> PARKIRKU — Sistem Informasi Parkir
    </div>

</main>

<script>
// PILIH PELANGGAN
const pelangganSelect = document.getElementById('pelanggan_id');
const namaInput = document.getElementById('nama');
const emailInput = document.getElementById('email');
const passwordField = document.getElementById('passwordField');
const passwordInput = document.getElementById('password');
const togglePassword = document.getElementById('togglePassword');

// TOMBOL LIHAT PASSWORD
togglePassword.addEventListener('click', function () {

    const passwordTerlihat = passwordInput.type === 'text';

    passwordInput.type = passwordTerlihat ? 'password' : 'text';

    this.textContent = passwordTerlihat ? '👁' : '🙈';

    this.setAttribute(
        'aria-label',
        passwordTerlihat ? 'Tampilkan password' : 'Sembunyikan password'
    );

    this.setAttribute(
        'aria-pressed',
        passwordTerlihat ? 'false' : 'true'
    );

});

// PILIH PELANGGAN LAMA ATAU BARU
pelangganSelect.addEventListener('change', function () {

    const pelangganLama = this.value !== '';

    namaInput.required = !pelangganLama;
    emailInput.required = !pelangganLama;
    passwordInput.required = !pelangganLama;

    namaInput.disabled = pelangganLama;
    emailInput.disabled = pelangganLama;
    passwordInput.disabled = pelangganLama;
    togglePassword.disabled = pelangganLama;

    if (pelangganLama) {

        const selected = this.options[this.selectedIndex].text;
        const parts = selected.split(' - ');

        namaInput.value = parts[0] || '';
        emailInput.value = parts.slice(1).join(' - ') || '';
        passwordInput.value = '';

        passwordInput.type = 'password';
        togglePassword.textContent = '👁';

        passwordField.style.opacity = '.45';

    } else {

        namaInput.value = '';
        emailInput.value = '';
        passwordInput.value = '';

        passwordInput.type = 'password';
        togglePassword.textContent = '👁';

        passwordField.style.opacity = '1';

    }

});

// PENCARIAN DAN FILTER KENDARAAN
const cariInput = document.getElementById('cariKendaraan');
const filterJenis = document.getElementById('filterJenis');
const filterStatus = document.getElementById('filterStatus');
const jumlahHasil = document.getElementById('jumlahHasil');
const resetFilter = document.getElementById('resetFilter');
const tidakDitemukan = document.getElementById('tidakDitemukan');

function filterKendaraan() {

    const kataKunci = cariInput.value.toLowerCase().trim();
    const jenisDipilih = filterJenis.value.toLowerCase();
    const statusDipilih = filterStatus.value.toLowerCase();

    const baris = document.querySelectorAll(
        '#tabelKendaraan tbody tr[data-cari]'
    );

    let jumlah = 0;

    baris.forEach(function (row) {

        const dataCari = row.dataset.cari.toLowerCase();
        const jenis = row.dataset.jenis.toLowerCase();
        const status = row.dataset.status.toLowerCase();

        const cocokCari = dataCari.includes(kataKunci);
        const cocokJenis = !jenisDipilih || jenis === jenisDipilih;
        const cocokStatus = !statusDipilih || status === statusDipilih;

        const tampil = cocokCari && cocokJenis && cocokStatus;

        row.classList.toggle('sembunyi', !tampil);

        if (tampil) {
            jumlah++;
        }

    });

    jumlahHasil.textContent =
        'Menampilkan ' + jumlah + ' dari ' + baris.length + ' kendaraan';

    tidakDitemukan.style.display =
        jumlah === 0 && baris.length > 0 ? 'table-row' : 'none';

}

cariInput.addEventListener('input', filterKendaraan);
filterJenis.addEventListener('change', filterKendaraan);
filterStatus.addEventListener('change', filterKendaraan);

resetFilter.addEventListener('click', function () {

    cariInput.value = '';
    filterJenis.value = '';
    filterStatus.value = '';

    filterKendaraan();

});

filterKendaraan();
</script>

</body>
</html>
