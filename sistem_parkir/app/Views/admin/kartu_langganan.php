
<?php
function tanggalIndonesia($tanggal)
{
    if (!$tanggal) {
        return "-";
    }

    $bulan = [
        1 => "Januari", "Februari", "Maret", "April",
        "Mei", "Juni", "Juli", "Agustus",
        "September", "Oktober", "November", "Desember"
    ];

    $waktu = strtotime($tanggal);

    return date("d", $waktu) . " " .
        $bulan[(int) date("n", $waktu)] . " " .
        date("Y", $waktu);
}

$pesan = session()->getFlashdata('pesan') ?? '';
$error = session()->getFlashdata('error') ?? '';
$nama = $nama ?? 'Admin';
$hariIni = $hariIni ?? date('Y-m-d');
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Kartu Langganan | PARKIRKU</title>

<style>
* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
}

:root {
    --gold: #d4af37;
    --gold-light: #f5df9b;
    --navy: #101d3a;
}

body {
    font-family: Arial, sans-serif;
    background: #f1f5f9;
    color: #253247;
}

/* SIDEBAR */
.sidebar {
    width: 250px;
    height: 100vh;
    background: var(--navy);
    color: white;
    position: fixed;
    left: 0;
    top: 0;
    padding: 25px 15px;
    overflow-y: auto;
    z-index: 100;
}

.logo {
    font-size: 23px;
    font-weight: bold;
    padding: 0 10px;
    color: var(--gold-light);
}

.logo-desc {
    color: #aab8d0;
    font-size: 11px;
    margin: 7px 10px 30px;
    letter-spacing: 1px;
}

.menu-title {
    color: #8fa1bf;
    font-size: 11px;
    margin: 20px 10px 10px;
    text-transform: uppercase;
    letter-spacing: 1px;
}

.sidebar a {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 8px;
    padding: 12px;
    margin-bottom: 6px;
    color: #d5deed;
    text-decoration: none;
    border-radius: 9px;
    font-size: 13px;
    transition: .2s;
    position: relative;
    z-index: 20;
    cursor: pointer;
}

.sidebar a:hover,
.sidebar a.active {
    background: #244b91;
    color: white;
}

.sidebar a.active {
    background: linear-gradient(90deg, #244b91, #315b9c);
    border-left: 3px solid var(--gold);
}

.badge-notif {
    background: #dc3545;
    color: white;
    border-radius: 20px;
    padding: 3px 8px;
    font-size: 11px;
    font-weight: bold;
    flex-shrink: 0;
}

.sidebar a span {
    pointer-events: none;
}

/* KONTEN */
.main {
    margin-left: 250px;
    padding: 30px;
    min-height: 100vh;
}

.header {
    background: linear-gradient(120deg, #101d3a, #203d70);
    color: white;
    padding: 27px 30px;
    border-radius: 15px;
    margin-bottom: 27px;
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 15px;
    box-shadow: 0 5px 18px rgba(16, 29, 58, .12);
    border: 1px solid rgba(212, 175, 55, .45);
    border-left: 6px solid var(--gold);
}

.header h2 {
    margin-bottom: 8px;
    font-size: 23px;
    color: #ffffff;
}

.header p {
    color: #d5deed;
    font-size: 14px;
}

.admin {
    text-align: right;
    font-size: 14px;
    line-height: 1.8;
}

.admin strong {
    color: var(--gold-light);
}

.judul {
    margin: 25px 0 8px;
    font-size: 23px;
    color: #172b4d;
    border-left: 5px solid var(--gold);
    padding-left: 14px;
}

.deskripsi {
    color: #718096;
    margin-bottom: 22px;
    font-size: 14px;
    line-height: 1.6;
}

/* STATISTIK */
.statistik {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 18px;
    margin-bottom: 25px;
}

.stat-card {
    background: white;
    padding: 22px;
    border-radius: 13px;
    box-shadow: 0 5px 16px rgba(16, 29, 58, .08);
    border: 1px solid #e8edf5;
    border-top: 4px solid var(--gold);
    transition: .25s;
}

.stat-card:hover {
    transform: translateY(-4px);
    box-shadow: 0 8px 20px rgba(16, 29, 58, .13);
}

.stat-card span {
    color: #8b7022;
    font-size: 13px;
}

.stat-card h2 {
    font-size: 29px;
    margin-top: 12px;
    color: #172b4d;
}

/* PANEL */
.panel {
    background: white;
    padding: 25px;
    border-radius: 14px;
    margin-bottom: 25px;
    box-shadow: 0 5px 18px rgba(16, 29, 58, .07);
    border: 1px solid #e8edf5;
    border-top: 3px solid var(--gold);
}

.panel h3 {
    margin-bottom: 8px;
    color: #172b4d;
    font-size: 18px;
    border-bottom: 1px solid #eadba9;
    padding-bottom: 13px;
}

.panel-desc {
    color: #718096;
    font-size: 14px;
    margin-bottom: 22px;
    line-height: 1.6;
}

/* FORM */
.form-grid {
    display: grid;
    grid-template-columns: repeat(2, 1fr);
    gap: 20px;
}

.form-group {
    display: flex;
    flex-direction: column;
    gap: 9px;
}

.form-group label {
    font-size: 14px;
    font-weight: bold;
    color: #34445f;
}

.form-group input,
.form-group select {
    width: 100%;
    padding: 12px 13px;
    border: 1px solid #dce3ed;
    border-radius: 8px;
    font-size: 14px;
    background: white;
    color: #253247;
}

.form-group input:focus,
.form-group select:focus {
    outline: none;
    border-color: #3678dc;
    box-shadow: 0 0 0 3px rgba(54,120,220,.10);
}

.btn-simpan {
    margin-top: 22px;
    background: linear-gradient(135deg, #e2c15b, #bd9227);
    color: #172b4d;
    border: 1px solid #bd9227;
    padding: 13px 20px;
    border-radius: 8px;
    font-weight: bold;
    cursor: pointer;
    transition: .2s;
}

.btn-simpan:hover {
    background: #b88b1d;
    color: white;
}

.btn-simpan:disabled {
    opacity: .5;
    cursor: not-allowed;
}

/* PESAN */
.alert {
    padding: 13px 16px;
    border-radius: 8px;
    margin-bottom: 18px;
    font-size: 14px;
    line-height: 1.5;
}

.success {
    background: #e4f8ed;
    color: #187343;
    border: 1px solid #b9e8cb;
}

.danger {
    background: #fde8e8;
    color: #b42318;
    border: 1px solid #f5c2c2;
}

.info {
    background: #eef4ff;
    color: #244b91;
    border: 1px solid #d5e3ff;
}

/* TABEL */
.table-wrap {
    overflow-x: auto;
}

table {
    width: 100%;
    border-collapse: collapse;
    min-width: 750px;
}

th {
    background: #172b4d;
    color: #f5df9b;
    font-size: 12px;
    text-align: left;
    padding: 15px 14px;
    text-transform: uppercase;
    letter-spacing: .3px;
    border-bottom: 3px solid var(--gold);
}

td {
    padding: 15px 14px;
    border-bottom: 1px solid #eee5c9;
    font-size: 13px;
    color: #34445f;
    vertical-align: middle;
}

tbody tr:hover {
    background: #fffaf0;
}

td small {
    display: inline-block;
    margin-top: 5px;
    color: #8491a5;
}

/* STATUS */
.status {
    padding: 6px 10px;
    border-radius: 20px;
    font-size: 11px;
    font-weight: bold;
    display: inline-block;
    white-space: nowrap;
}

.status-aktif {
    background: #dcfce7;
    color: #16733d;
}

.status-nonaktif {
    background: #fee2e2;
    color: #b42318;
}

.status-kedaluwarsa {
    background: #fff0d5;
    color: #a45b08;
}

/* AKSI */
.aksi {
    text-decoration: none;
    padding: 8px 11px;
    border-radius: 6px;
    font-size: 11px;
    font-weight: bold;
    display: inline-block;
    white-space: nowrap;
    transition: .2s;
    border: none;
    cursor: pointer;
}

.aktifkan {
    background: #dcfce7;
    color: #16733d;
}

.aktifkan:hover {
    background: #bbf7d0;
}

.nonaktifkan {
    background: #fee2e2;
    color: #b42318;
}

.nonaktifkan:hover {
    background: #fecaca;
}

.kosong {
    text-align: center;
    color: #8792a5;
    padding: 35px;
}

.catatan {
    margin-top: 17px;
    padding: 13px 15px;
    background: #fffaf0;
    border-left: 4px solid var(--gold);
    border-radius: 8px;
    color: #68778f;
    font-size: 12px;
    line-height: 1.6;
}

/* RESPONSIVE */
@media(max-width: 1100px) {
    .statistik {
        grid-template-columns: repeat(2, 1fr);
    }
}

@media(max-width: 700px) {
    .sidebar {
        position: relative;
        width: 100%;
        height: auto;
        max-height: none;
    }

    .main {
        margin-left: 0;
        padding: 18px;
    }

    .header {
        flex-direction: column;
        align-items: flex-start;
    }

    .admin {
        text-align: left;
    }

    .form-grid {
        grid-template-columns: 1fr;
    }
}

@media(max-width: 450px) {
    .statistik {
        grid-template-columns: 1fr 1fr;
        gap: 10px;
    }

    .stat-card {
        padding: 15px;
    }

    .stat-card h2 {
        font-size: 24px;
    }

    .panel {
        padding: 18px;
    }
}
</style>
</head>

<body>

<aside class="sidebar">

    <div class="logo">🅿️ PARKIRKU</div>
    <div class="logo-desc">PARKING MANAGEMENT SYSTEM</div>

    <div class="menu-title">Menu Utama</div>

    <a href="<?= site_url('admin') ?>">📊 Dashboard</a>
    <a href="<?= site_url('kendaraan') ?>">🚗 Data Kendaraan</a>
    <a href="<?= site_url('perangkat') ?>">⚙️ Monitoring Perangkat</a>
    <a href="<?= site_url('kartu-langganan') ?>" class="active">💳 Kartu Langganan</a>
    <a href="<?= site_url('riwayat-perangkat') ?>">📋 Riwayat Perangkat</a>
    <a href="<?= site_url('laporan') ?>">📈 Laporan Transaksi</a>

    <a href="<?= site_url('bantuan') ?>">
        <span>🆘 Permintaan Bantuan</span>

        <?php if (($totalBantuanMenunggu ?? 0) > 0): ?>
            <span class="badge-notif">
                <?= $totalBantuanMenunggu > 99 ? "99+" : $totalBantuanMenunggu ?>
            </span>
        <?php endif; ?>
    </a>

    <div class="menu-title">Pengaturan</div>

    <a href="<?= site_url('change-password') ?>">🔑 Ubah Password</a>
    <a href="<?= site_url('logout') ?>">🚪 Logout</a>

</aside>

<main class="main">

    <div class="header">
        <div>
            <h2>💳 Kartu Langganan</h2>
            <p>Kelola kartu parkir berlangganan kendaraan PARKIRKU.</p>
        </div>

        <div class="admin">
            👤 <strong><?= esc($nama) ?></strong><br>
            Administrator
        </div>
    </div>

    <h2 class="judul">Pengelolaan Kartu Langganan</h2>

    <p class="deskripsi">
        Kelola data pelanggan parkir berlangganan, kendaraan,
        serta masa berlaku kartu melalui halaman ini.
    </p>

    <div class="statistik">

        <div class="stat-card">
            <span>💳 Total Kartu</span>
            <h2><?= $total ?></h2>
        </div>

        <div class="stat-card">
            <span>✓ Kartu Aktif</span>
            <h2><?= $aktif ?></h2>
        </div>

        <div class="stat-card">
            <span>⊘ Kartu Nonaktif</span>
            <h2><?= $nonaktif ?></h2>
        </div>

        <div class="stat-card">
            <span>⌛ Kedaluwarsa / Belum Berlaku</span>
            <h2><?= $kedaluwarsa ?></h2>
        </div>

    </div>

    <div class="panel">

        <h3>＋ Tambah Kartu Langganan</h3>
        <p class="panel-desc">
            Masukkan informasi kartu dan kendaraan pelanggan.
        </p>

        <?php if ($pesan): ?>
            <div class="alert success"><?= esc($pesan) ?></div>
        <?php endif; ?>

        <?php if ($error): ?>
            <div class="alert danger"><?= esc($error) ?></div>
        <?php endif; ?>

        <?php if (count($kendaraan) === 0): ?>
            <div class="alert info">
                Belum ada data kendaraan. Tambahkan kendaraan terlebih dahulu
                melalui menu Data Kendaraan sebelum membuat kartu langganan.
            </div>
        <?php endif; ?>

        <form action="<?= base_url('kartu-langganan/simpan') ?>" method="POST">
            <?= csrf_field() ?>

            <div class="form-grid">

                <div class="form-group">
                    <label for="nomor_kartu">Nomor Kartu</label>
                    <input
                        type="text"
                        id="nomor_kartu"
                        name="nomor_kartu"
                        placeholder="Masukkan nomor kartu"
                        value="<?= old('nomor_kartu') ?>"
                        required
                    >
                </div>

                <div class="form-group">
                    <label for="kendaraan_id">Pilih Kendaraan</label>
                    <select name="kendaraan_id" id="kendaraan_id" required>
                        <option value="">-- Pilih Kendaraan --</option>

                        <?php foreach ($kendaraan as $k): ?>
                            <option
                                value="<?= (int) $k['id'] ?>"
                                <?= old('kendaraan_id') == $k['id'] ? 'selected' : '' ?>
                            >
                                <?= esc($k['nomor_polisi']) ?>
                                - <?= esc($k['jenis_kendaraan']) ?>
                                - <?= esc($k['merk'] ?? '-') ?>
                            </option>
                        <?php endforeach; ?>

                    </select>
                </div>

                <div class="form-group">
                    <label for="tanggal_mulai">Tanggal Mulai</label>
                    <input
                        type="date"
                        id="tanggal_mulai"
                        name="tanggal_mulai"
                        value="<?= old('tanggal_mulai', date('Y-m-d')) ?>"
                        required
                    >
                </div>

                <div class="form-group">
                    <label for="tanggal_berakhir">Tanggal Berakhir</label>
                    <input
                        type="date"
                        id="tanggal_berakhir"
                        name="tanggal_berakhir"
                        value="<?= old('tanggal_berakhir', date('Y-m-d', strtotime('+30 days'))) ?>"
                        required
                    >
                </div>

            </div>

            <button
                type="submit"
                class="btn-simpan"
                <?= count($kendaraan) === 0 ? 'disabled' : '' ?>
            >
                💾 Simpan Kartu Langganan
            </button>

        </form>

    </div>

    <div class="panel">

        <h3>📋 Daftar Kartu Langganan</h3>

        <p class="panel-desc">
            Informasi seluruh kartu parkir berlangganan yang telah terdaftar.
        </p>

        <div class="table-wrap">

            <table>
                <thead>
                    <tr>
                        <th>No.</th>
                        <th>Nomor Kartu</th>
                        <th>Nomor Polisi</th>
                        <th>Jenis Kendaraan</th>
                        <th>Masa Berlaku</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>

                <?php if (count($daftar) > 0): ?>

                    <?php $no = 1; ?>

                    <?php foreach ($daftar as $kartu): ?>

                        <?php
                        if ($kartu['status'] === 'Nonaktif') {
                            $teksStatus = 'Nonaktif';
                            $kelasStatus = 'status-nonaktif';
                        } elseif ($kartu['tanggal_mulai'] > $hariIni) {
                            $teksStatus = 'Belum Berlaku';
                            $kelasStatus = 'status-kedaluwarsa';
                        } elseif ($kartu['tanggal_berakhir'] < $hariIni) {
                            $teksStatus = 'Kedaluwarsa';
                            $kelasStatus = 'status-kedaluwarsa';
                        } else {
                            $teksStatus = 'Aktif';
                            $kelasStatus = 'status-aktif';
                        }
                        ?>

                        <tr>
                            <td><?= $no++ ?></td>

                            <td>
                                💳 <strong><?= esc($kartu['nomor_kartu']) ?></strong>
                            </td>

                            <td><?= esc($kartu['nomor_polisi'] ?? '-') ?></td>

                            <td><?= esc($kartu['jenis_kendaraan'] ?? '-') ?></td>

                            <td>
                                <?= tanggalIndonesia($kartu['tanggal_mulai']) ?>
                                <br>
                                <small>
                                    s/d <?= tanggalIndonesia($kartu['tanggal_berakhir']) ?>
                                </small>
                            </td>

                            <td>
                                <span class="status <?= $kelasStatus ?>">
                                    <?= esc($teksStatus) ?>
                                </span>
                            </td>

                            <td>
                                <?php if ($kartu['status'] === 'Aktif'): ?>

                                    <form
                                        action="<?= base_url('kartu-langganan/ubah-status/' . $kartu['id']) ?>"
                                        method="POST"
                                        onsubmit="return confirm('Nonaktifkan kartu ini?')"
                                    >
                                        <?= csrf_field() ?>

                                        <input
                                            type="hidden"
                                            name="status"
                                            value="Nonaktif"
                                        >

                                        <button
                                            type="submit"
                                            class="aksi nonaktifkan"
                                        >
                                            Nonaktifkan
                                        </button>
                                    </form>

                                <?php else: ?>

                                    <form
                                        action="<?= base_url('kartu-langganan/ubah-status/' . $kartu['id']) ?>"
                                        method="POST"
                                        onsubmit="return confirm('Aktifkan kartu ini?')"
                                    >
                                        <?= csrf_field() ?>

                                        <input
                                            type="hidden"
                                            name="status"
                                            value="Aktif"
                                        >

                                        <button
                                            type="submit"
                                            class="aksi aktifkan"
                                        >
                                            Aktifkan
                                        </button>
                                    </form>

                                <?php endif; ?>
                            </td>
                        </tr>

                    <?php endforeach; ?>

                <?php else: ?>

                    <tr>
                        <td colspan="7" class="kosong">
                            💳 Belum ada data kartu langganan.
                        </td>
                    </tr>

                <?php endif; ?>

                </tbody>
            </table>

        </div>

        <div class="catatan">
            <strong>Informasi:</strong>
            Kartu berstatus aktif hanya dapat digunakan ketika tanggal
            hari ini berada dalam masa berlaku kartu. Kartu yang dinonaktifkan
            tidak dapat digunakan untuk parkir berlangganan.
        </div>

    </div>

</main>

<script>
const tanggalMulai = document.getElementById("tanggal_mulai");
const tanggalBerakhir = document.getElementById("tanggal_berakhir");

function hitungTanggalBerakhir() {
    if (!tanggalMulai.value) return;

    const tanggal = new Date(tanggalMulai.value + "T00:00:00");
    tanggal.setDate(tanggal.getDate() + 30);

    const tahun = tanggal.getFullYear();
    const bulan = String(tanggal.getMonth() + 1).padStart(2, "0");
    const hari = String(tanggal.getDate()).padStart(2, "0");

    tanggalBerakhir.value = `${tahun}-${bulan}-${hari}`;
}

tanggalMulai.addEventListener("change", hitungTanggalBerakhir);
</script>

</body>
</html>
