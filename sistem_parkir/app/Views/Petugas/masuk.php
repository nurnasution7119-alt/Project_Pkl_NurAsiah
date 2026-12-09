<?php
$pesan = $pesan ?? '';
$error = $error ?? '';
$namaPetugas = $namaPetugas ?? 'Petugas';
$daftarKendaraan = $daftarKendaraan ?? [];
$daftarKartuNfc = $daftarKartuNfc ?? [];
$daftarKartuLangganan = $daftarKartuLangganan ?? [];
$kendaraanParkir = $kendaraanParkir ?? [];
$totalParkir = $totalParkir ?? 0;
$totalTersedia = $totalTersedia ?? 0;
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Kendaraan Masuk - PARKIRKU</title>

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
    --background: #f4f6fa;
    --border: #e5eaf1;
}

body {
    background: var(--background);
    color: #243047;
}

.sidebar {
    width: 250px;
    height: 100vh;
    position: fixed;
    top: 0;
    left: 0;
    background: linear-gradient(180deg, var(--navy), #0b1530);
    padding: 27px 18px;
    color: white;
    display: flex;
    flex-direction: column;
}

.logo {
    font-size: 23px;
    font-weight: bold;
    letter-spacing: .5px;
    margin-bottom: 7px;
}

.subtitle {
    color: #b8c4d8;
    font-size: 10px;
    letter-spacing: 1.2px;
    padding-bottom: 27px;
    border-bottom: 1px solid rgba(255,255,255,.12);
    margin-bottom: 27px;
}

.menu-title {
    font-size: 10px;
    color: #8e9db8;
    font-weight: bold;
    letter-spacing: 1.5px;
    margin: 0 12px 14px;
}

.menu a {
    display: flex;
    align-items: center;
    padding: 14px;
    margin-bottom: 8px;
    border-left: 4px solid transparent;
    border-radius: 8px;
    color: #d8e0ee;
    text-decoration: none;
    font-size: 14px;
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
    background: #a8323e;
    color: white;
    text-decoration: none;
    text-align: center;
    border-radius: 9px;
}

.logout a:hover {
    background: #c43d4b;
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
    color: white;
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
    color: var(--navy);
    margin-bottom: 8px;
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
    color: #dbeafe;
    font-size: 14px;
    line-height: 1.6;
}

.summary {
    display: grid;
    grid-template-columns: repeat(2, minmax(0, 1fr));
    gap: 18px;
    margin-bottom: 25px;
}

.card {
    background: white;
    padding: 24px;
    border-radius: 12px;
    border: 1px solid var(--border);
    border-top: 3px solid var(--gold);
    box-shadow: 0 4px 13px rgba(16,29,58,.045);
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
    font-size: 28px;
    color: var(--navy);
}

.card h3 {
    font-size: 18px;
    margin-bottom: 22px;
}

label {
    display: block;
    font-weight: bold;
    margin-bottom: 10px;
    font-size: 14px;
}

select,
input {
    width: 100%;
    padding: 14px;
    border: 1px solid #cbd5e1;
    border-radius: 9px;
    margin-bottom: 20px;
    background: white;
    font-size: 14px;
    outline: none;
}

select:focus,
input:focus {
    border-color: var(--gold);
    box-shadow: 0 0 0 3px rgba(214,173,85,.13);
}

button {
    padding: 13px 21px;
    border: none;
    background: var(--navy);
    border-bottom: 2px solid var(--gold);
    color: white;
    border-radius: 9px;
    cursor: pointer;
    font-size: 14px;
    font-weight: bold;
    margin-right: 7px;
    margin-bottom: 8px;
    transition: .2s;
}

button:hover {
    background: var(--blue);
}

button:disabled {
    background: #94a3b8;
    border-bottom-color: transparent;
    cursor: not-allowed;
}

.pesan {
    padding: 14px 18px;
    background: #dcfce7;
    color: #166534;
    border-radius: 9px;
    margin-bottom: 20px;
    font-size: 14px;
}

.error {
    background: #fee2e2;
    color: #991b1b;
    overflow-wrap: anywhere;
}

.empty {
    color: #64748b;
    padding: 15px 0;
    font-size: 14px;
}

.table-wrap {
    overflow-x: auto;
}

table {
    width: 100%;
    min-width: 850px;
    border-collapse: collapse;
}

th, td {
    padding: 15px 13px;
    border-bottom: 1px solid #e8edf4;
    text-align: left;
    font-size: 13px;
}

th {
    background: var(--navy);
    color: var(--gold);
}

tbody tr:hover {
    background: #f8faff;
}

.status {
    background: #e6f5eb;
    color: #187342;
    padding: 7px 11px;
    border-radius: 20px;
    font-size: 11px;
    white-space: nowrap;
}

.btn-tiket {
    display: inline-block;
    background: var(--navy);
    border-bottom: 2px solid var(--gold);
    color: white;
    padding: 9px 13px;
    border-radius: 7px;
    text-decoration: none;
    font-size: 12px;
    white-space: nowrap;
}

.btn-tiket:hover {
    background: var(--blue);
}

.metode {
    display: inline-block;
    padding: 6px 10px;
    background: #e0e7ff;
    color: #3730a3;
    border-radius: 20px;
    font-size: 11px;
}

.pilihan-kartu {
    display: none;
    padding: 16px;
    background: #f5f7fc;
    border: 1px solid #d6dfed;
    border-left: 4px solid var(--gold);
    border-radius: 10px;
    margin-bottom: 18px;
}

.info-kartu {
    font-size: 12px;
    color: #475569;
    margin-top: -10px;
    margin-bottom: 15px;
    line-height: 1.6;
}


.simulasi-box {
    background: #fffaf0;
    border: 1px solid #ead9ad;
    border-left: 4px solid var(--gold);
    border-radius: 10px;
    padding: 18px;
    margin-bottom: 24px;
}
.simulasi-box h3 {
    color: var(--navy);
    margin-bottom: 8px;
    font-size: 17px;
}
.simulasi-box p {
    color: #64748b;
    font-size: 13px;
    line-height: 1.6;
    margin-bottom: 13px;
}
.simulasi-box button {
    margin-bottom: 0;
}

.kamera-box {
    background: #f8fafc;
    border: 1px solid var(--border);
    padding: 16px;
    border-radius: 12px;
    margin-bottom: 22px;
}

.kamera-box video,
.kamera-box img {
    display: block;
    width: 100%;
    max-width: 550px;
    max-height: 350px;
    object-fit: contain;
    background: #0f172a;
    border: 2px solid var(--gold);
    border-radius: 10px;
    margin-bottom: 13px;
}

#videoKamera,
#hasilFoto {
    display: none;
}

#statusKamera {
    font-size: 13px;
    color: #475569;
    margin-bottom: 12px;
}

.foto-kecil {
    width: 90px;
    height: 65px;
    object-fit: cover;
    border-radius: 6px;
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

    .summary {
        grid-template-columns: 1fr;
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
        <a href="<?= site_url('petugas/masuk') ?>" class="active">🚗 Kendaraan Masuk</a>
        <a href="<?= site_url('petugas/keluar') ?>">🚘 Kendaraan Keluar</a>
        <a href="<?= site_url('petugas/riwayat') ?>">📋 Riwayat Transaksi</a>
        <a href="<?= site_url('petugas/bantuan') ?>">🆘 Bantuan</a>
        <?php if (punyaHakAkses('rfid')): ?>
    <a href="<?= site_url('rfid') ?>">📡 Manajemen RFID</a>
<?php endif; ?>
    </nav>

    <div class="logout">
        <a href="<?= site_url('logout') ?>">↪ Logout</a>
    </div>

</aside>

<main class="main">

    <div class="topbar">
        <h2>Kendaraan Masuk</h2>

        <div class="profile">
            <div class="avatar">
                <?= esc(strtoupper(substr($namaPetugas, 0, 1))) ?>
            </div>

            <div class="profile-info">
                <strong><?= esc($namaPetugas) ?></strong>
                <small>Petugas Parkir</small>
            </div>
        </div>
    </div>

    <div class="heading">
        <h2>🚗 Pencatatan Kendaraan Masuk</h2>
        <p>Kelola dan catat kendaraan yang memasuki area parkir.</p>
    </div>

    <section class="welcome">
        <h3>Selamat Datang di Menu Kendaraan Masuk!</h3>
        <p>
            Pilih kendaraan, ambil foto, dan pilih metode masuk.
            Sistem akan mencatat waktu masuk serta membuat tiket parkir.
        </p>
    </section>

    <?php if ($pesan !== ''): ?>
        <div class="pesan">
            ✓ <?= esc($pesan) ?>
        </div>
    <?php endif; ?>

    <?php if ($error !== ''): ?>
        <div class="pesan error">
            ⚠ <?= esc($error) ?>
        </div>
    <?php endif; ?>

    <section class="summary">

        <div class="card stat-card">
            <div class="stat-icon">🚗</div>
            <div class="stat-info">
                <p>Kendaraan Sedang Parkir</p>
                <h2><?= (int)$totalParkir ?></h2>
            </div>
        </div>

        <div class="card stat-card">
            <div class="stat-icon">🅿️</div>
            <div class="stat-info">
                <p>Kendaraan Tersedia</p>
                <h2><?= (int)$totalTersedia ?></h2>
            </div>
        </div>

    </section>

    <section class="card">

        <h3>📝 Form Pencatatan Kendaraan</h3>

        <form
            method="POST"
            action="<?= site_url('petugas/masuk/simpan') ?>"
            id="formMasuk"
        >

            <?= csrf_field() ?>

            <label for="kendaraan_id">
                Pilih Nomor Polisi Kendaraan
            </label>

            <select name="kendaraan_id" id="kendaraan_id" required>
                <option value="">-- Pilih Kendaraan --</option>

                <?php foreach ($daftarKendaraan as $kendaraan): ?>
                    <option
                        value="<?= (int)$kendaraan['id'] ?>"
                        <?= old('kendaraan_id') == $kendaraan['id'] ? 'selected' : '' ?>
                    >
                        <?= esc($kendaraan['nomor_polisi']) ?>
                        - <?= esc($kendaraan['jenis_kendaraan']) ?>
                        (<?= esc($kendaraan['merk']) ?>)
                    </option>
                <?php endforeach; ?>

            </select>

            <label for="metode_masuk">
                Metode Kendaraan Masuk
            </label>

            <select
                name="metode_masuk"
                id="metode_masuk"
                required
                onchange="aturPilihanKartu()"
            >
                <option value="QR" <?= old('metode_masuk', 'QR') === 'QR' ? 'selected' : '' ?>>
                    Tiket QR Code
                </option>

                <option value="NFC" <?= old('metode_masuk') === 'NFC' ? 'selected' : '' ?>>
                    Kartu NFC
                </option>

                <option value="Langganan" <?= old('metode_masuk') === 'Langganan' ? 'selected' : '' ?>>
                    Kartu Langganan
                </option>
            </select>

            <div id="pilihanNFC" class="pilihan-kartu">

                <label for="kartu_nfc_id">Pilih Kartu NFC</label>

                <select name="kartu_nfc_id" id="kartu_nfc_id">
                    <option value="">-- Pilih Kartu NFC --</option>

                    <?php foreach ($daftarKartuNfc as $kartu): ?>
                        <option
                            value="<?= (int)$kartu['id'] ?>"
                            <?= old('kartu_nfc_id') == $kartu['id'] ? 'selected' : '' ?>
                        >
                            <?= esc($kartu['nomor_kartu']) ?>
                        </option>
                    <?php endforeach; ?>

                </select>

                <p class="info-kartu">
                    Kartu NFC harus aktif dan tidak sedang digunakan kendaraan lain.
                </p>

            </div>

            <div id="pilihanLangganan" class="pilihan-kartu">

                <label for="kartu_langganan_id">
                    Pilih Kartu Langganan
                </label>

                <select
                    name="kartu_langganan_id"
                    id="kartu_langganan_id"
                >
                    <option value="">-- Pilih Kartu Langganan --</option>

                    <?php foreach ($daftarKartuLangganan as $kartu): ?>
                        <option
                            value="<?= (int)$kartu['id'] ?>"
                            <?= old('kartu_langganan_id') == $kartu['id'] ? 'selected' : '' ?>
                        >
                            <?= esc($kartu['nomor_kartu']) ?>
                            (<?= esc($kartu['tanggal_mulai']) ?>
                            s/d <?= esc($kartu['tanggal_berakhir']) ?>)
                        </option>
                    <?php endforeach; ?>

                </select>

                <p class="info-kartu">
                    Sistem akan memeriksa status, masa berlaku,
                    dan kecocokan kendaraan.
                </p>

                <?php if (count($daftarKartuLangganan) === 0): ?>
                    <p class="empty">
                        Belum ada kartu langganan berstatus Aktif.
                    </p>
                <?php endif; ?>

            </div>

            <label>📷 Foto Kendaraan Saat Masuk</label>

            <div class="kamera-box">

                <video
                    id="videoKamera"
                    autoplay
                    playsinline
                    muted
                ></video>

                <img
                    id="hasilFoto"
                    alt="Hasil foto kendaraan"
                >

                <canvas id="canvasFoto" style="display:none;"></canvas>

                <p id="statusKamera">
                    Klik Buka Kamera untuk memulai.
                </p>

                <button
                    type="button"
                    id="btnKamera"
                    onclick="bukaKamera()"
                >
                    Buka Kamera
                </button>

                <button
                    type="button"
                    id="btnMatikan"
                    onclick="matikanKamera()"
                    style="background:#dc2626;"
                    disabled
                >
                    Matikan Kamera
                </button>

                <button
                    type="button"
                    id="btnAmbil"
                    onclick="ambilFoto()"
                    disabled
                >
                    Ambil Foto
                </button>

                <button
                    type="button"
                    id="btnUlang"
                    onclick="ulangFoto()"
                    style="display:none;"
                >
                    Ambil Ulang
                </button>

                <input
                    type="hidden"
                    name="foto_kendaraan"
                    id="foto_kendaraan"
                >

            </div>

            <?php if (count($daftarKendaraan) > 0): ?>

                <button type="submit">
                    + Catat Kendaraan Masuk
                </button>

            <?php else: ?>

                <p class="empty">
                    Belum ada kendaraan tersedia untuk dicatat masuk.
                </p>

            <?php endif; ?>

        </form>

    </section>


    <?php if (count($kendaraanParkir) > 0): ?>
        <section class="simulasi-box">
            <h3>🚧 Simulasi Palang Keluar Area Masuk</h3>
            <p>
                Setelah kendaraan berhasil masuk dan palang terbuka,
                tekan tombol berikut untuk menyimulasikan kendaraan melewati sensor.
                Sistem akan menutup palang dan mencatat riwayat perangkat.
            </p>

            <form
                method="POST"
                action="<?= site_url('petugas/masuk/tutup-palang') ?>"
                onsubmit="return confirm('Simulasikan kendaraan sudah melewati sensor dan tutup palang?');"
            >
                <?= csrf_field() ?>
                <button type="submit">
                    ✓ Simulasikan Kendaraan Melewati Sensor
                </button>
            </form>
        </section>
    <?php endif; ?>

    <section class="card">

        <h3>📋 Daftar Kendaraan Sedang Parkir</h3>

        <div class="table-wrap">

            <table>
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Foto</th>
                        <th>Nomor Polisi</th>
                        <th>Jenis</th>
                        <th>Merk</th>
                        <th>Warna</th>
                        <th>Metode Masuk</th>
                        <th>Waktu Masuk</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>

                <?php if (count($kendaraanParkir) > 0): ?>

                    <?php foreach ($kendaraanParkir as $i => $data): ?>

                        <tr>
                            <td><?= $i + 1 ?></td>

                            <td>
                                <?php if (!empty($data['foto_masuk'])): ?>

                                    <a
                                        href="<?= base_url($data['foto_masuk']) ?>"
                                        target="_blank"
                                        rel="noopener noreferrer"
                                    >
                                        <img
                                            class="foto-kecil"
                                            src="<?= base_url($data['foto_masuk']) ?>"
                                            alt="Foto kendaraan"
                                        >
                                    </a>

                                <?php else: ?>
                                    Belum ada foto
                                <?php endif; ?>
                            </td>

                            <td>
                                <strong><?= esc($data['nomor_polisi']) ?></strong>
                            </td>

                            <td><?= esc($data['jenis_kendaraan']) ?></td>
                            <td><?= esc($data['merk']) ?></td>
                            <td><?= esc($data['warna']) ?></td>

                            <td>
                                <span class="metode">
                                    <?= esc($data['metode_masuk'] ?? 'QR') ?>
                                </span>
                            </td>

                            <td><?= esc($data['waktu_masuk']) ?></td>

                            <td>
                                <span class="status">Sedang Parkir</span>
                            </td>

                            <td>
                                <?php if (!empty($data['kode_tiket'])): ?>

                                    <a
                                        href="<?= site_url('petugas/tiket') . '?kode=' . urlencode($data['kode_tiket']) ?>"
                                        class="btn-tiket"
                                        target="_blank"
                                        rel="noopener noreferrer"
                                    >
                                        Lihat Tiket
                                    </a>

                                <?php else: ?>
                                    Tiket tidak tersedia
                                <?php endif; ?>
                            </td>
                        </tr>

                    <?php endforeach; ?>

                <?php else: ?>

                    <tr>
                        <td colspan="10" style="text-align:center; padding:25px;">
                            Belum ada kendaraan yang sedang parkir.
                        </td>
                    </tr>

                <?php endif; ?>

                </tbody>
            </table>

        </div>

    </section>

</main>

<script>
let aliranKamera = null;

/* PILIHAN METODE KARTU */

function aturPilihanKartu() {
    const metode = document.getElementById("metode_masuk").value;

    const pilihanNFC = document.getElementById("pilihanNFC");
    const pilihanLangganan = document.getElementById("pilihanLangganan");

    const kartuNFC = document.getElementById("kartu_nfc_id");
    const kartuLangganan = document.getElementById("kartu_langganan_id");

    const gunakanNFC = metode === "NFC";

    pilihanNFC.style.display = gunakanNFC ? "block" : "none";
    kartuNFC.required = gunakanNFC;

    if (!gunakanNFC) {
        kartuNFC.value = "";
    }

    const gunakanLangganan = metode === "Langganan";

    pilihanLangganan.style.display = gunakanLangganan ? "block" : "none";
    kartuLangganan.required = gunakanLangganan;

    if (!gunakanLangganan) {
        kartuLangganan.value = "";
    }
}

/* MEMBUKA KAMERA */

async function bukaKamera() {
    const video = document.getElementById("videoKamera");
    const status = document.getElementById("statusKamera");

    const tombolKamera = document.getElementById("btnKamera");
    const tombolMatikan = document.getElementById("btnMatikan");
    const tombolAmbil = document.getElementById("btnAmbil");

    try {
        hentikanKamera();

        if (!navigator.mediaDevices || !navigator.mediaDevices.getUserMedia) {
            throw new Error("Browser tidak mendukung akses kamera.");
        }

        status.textContent = "Sedang menghubungkan kamera...";

        aliranKamera = await navigator.mediaDevices.getUserMedia({
            video: {
                width: { ideal: 1280 },
                height: { ideal: 720 }
            },
            audio: false
        });

        video.srcObject = aliranKamera;
        video.style.display = "block";

        await video.play();

        document.getElementById("hasilFoto").style.display = "none";

        tombolKamera.disabled = true;
        tombolMatikan.disabled = false;
        tombolAmbil.disabled = false;

        status.textContent = "Kamera aktif. Arahkan kamera ke kendaraan.";

    } catch (error) {
        hentikanKamera();

        tombolKamera.disabled = false;
        tombolMatikan.disabled = true;
        tombolAmbil.disabled = true;

        status.textContent = "Kamera gagal dibuka: " + error.message;
    }
}

/* MENGHENTIKAN KAMERA */

function hentikanKamera() {
    const video = document.getElementById("videoKamera");

    if (aliranKamera) {
        aliranKamera.getTracks().forEach(function(track) {
            track.stop();
        });

        aliranKamera = null;
    }

    if (video) {
        video.pause();
        video.srcObject = null;
        video.style.display = "none";
    }
}

/* MEMATIKAN KAMERA */

function matikanKamera() {
    hentikanKamera();

    document.getElementById("btnKamera").disabled = false;
    document.getElementById("btnMatikan").disabled = true;
    document.getElementById("btnAmbil").disabled = true;

    document.getElementById("statusKamera").textContent =
        "Kamera berhasil dimatikan.";
}

/* MENGAMBIL FOTO */

function ambilFoto() {
    const video = document.getElementById("videoKamera");
    const canvas = document.getElementById("canvasFoto");
    const hasil = document.getElementById("hasilFoto");

    if (!aliranKamera || !video.videoWidth || !video.videoHeight) {
        alert("Kamera belum siap. Buka kamera terlebih dahulu.");
        return;
    }

    canvas.width = video.videoWidth;
    canvas.height = video.videoHeight;

    const konteks = canvas.getContext("2d");

    konteks.drawImage(
        video,
        0,
        0,
        canvas.width,
        canvas.height
    );

    const foto = canvas.toDataURL("image/jpeg", 0.75);

    document.getElementById("foto_kendaraan").value = foto;

    hasil.src = foto;
    hasil.style.display = "block";

    hentikanKamera();

    document.getElementById("btnKamera").disabled = false;
    document.getElementById("btnMatikan").disabled = true;
    document.getElementById("btnAmbil").disabled = true;

    document.getElementById("btnUlang").style.display = "inline-block";

    document.getElementById("statusKamera").textContent =
        "Foto berhasil diambil. Periksa hasil foto sebelum mencatat kendaraan.";
}

/* MENGAMBIL ULANG FOTO */

function ulangFoto() {
    document.getElementById("foto_kendaraan").value = "";

    document.getElementById("hasilFoto").src = "";
    document.getElementById("hasilFoto").style.display = "none";

    document.getElementById("btnUlang").style.display = "none";

    bukaKamera();
}

/* VALIDASI FORM */

document.getElementById("formMasuk").addEventListener("submit", function(event) {
    const foto = document.getElementById("foto_kendaraan").value;
    const metode = document.getElementById("metode_masuk").value;

    if (!foto) {
        event.preventDefault();
        alert("Silakan buka kamera dan ambil foto kendaraan terlebih dahulu.");
        return;
    }

    if (
        metode === "Langganan" &&
        !document.getElementById("kartu_langganan_id").value
    ) {
        event.preventDefault();
        alert("Silakan pilih kartu langganan terlebih dahulu.");
        return;
    }

    if (
        metode === "NFC" &&
        !document.getElementById("kartu_nfc_id").value
    ) {
        event.preventDefault();
        alert("Silakan pilih kartu NFC terlebih dahulu.");
        return;
    }

    hentikanKamera();
});

window.addEventListener("beforeunload", hentikanKamera);

aturPilihanKartu();

/* SUARA SELAMAT DATANG */

window.addEventListener("load", function() {
    if (!("speechSynthesis" in window)) {
        console.log("Browser tidak mendukung fitur suara.");
        return;
    }

    const ucapan = new SpeechSynthesisUtterance(
        "Selamat datang di ParkirKu. Silakan pilih metode masuk dan ikuti petunjuk pada layar."
    );

    ucapan.lang = "id-ID";
    ucapan.rate = 0.9;
    ucapan.pitch = 1;
    ucapan.volume = 1;

    window.speechSynthesis.cancel();
    window.speechSynthesis.speak(ucapan);
});
</script>

</body>
</html>
