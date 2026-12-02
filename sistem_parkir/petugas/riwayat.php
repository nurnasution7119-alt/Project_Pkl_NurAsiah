
<?php
session_start();
require_once "../config/koneksi.php";

if (!isset($_SESSION["user_id"]) || ($_SESSION["role"] ?? "") !== "petugas") {
    header("Location: ../page-login.html");
    exit;
}

function e($nilai) {
    return htmlspecialchars((string)$nilai, ENT_QUOTES, "UTF-8");
}

function rupiah($nilai) {
    return "Rp" . number_format((float)$nilai, 0, ",", ".");
}

$namaPetugas = $_SESSION["nama"] ?? "Petugas";
$cari = trim($_GET["cari"] ?? "");
$tanggal = trim($_GET["tanggal"] ?? date("Y-m-d"));

$sql = "
    SELECT
        t.id,
        k.nomor_polisi,
        k.jenis_kendaraan,
        k.merk,
        t.waktu_masuk,
        t.waktu_keluar,
        t.biaya,
        t.status,
        t.metode_pembayaran,
        TIMESTAMPDIFF(
            MINUTE,
            t.waktu_masuk,
            COALESCE(t.waktu_keluar, NOW())
        ) AS durasi_menit
    FROM transaksi_parkir t
    JOIN kendaraan k ON k.id = t.kendaraan_id
    WHERE 1=1
";

$params = [];

if ($cari !== "") {
    $sql .= " AND k.nomor_polisi LIKE ?";
    $params[] = "%" . $cari . "%";
}

if ($tanggal !== "") {
    $sql .= " AND DATE(t.waktu_masuk) = ?";
    $params[] = $tanggal;
}

$sql .= " ORDER BY t.id DESC";

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$riwayat = $stmt->fetchAll(PDO::FETCH_ASSOC);

$totalTransaksi = count($riwayat);
$totalPendapatan = 0;

foreach ($riwayat as $data) {
    if ($data["status"] === "Keluar") {
        $totalPendapatan += (float)$data["biaya"];
    }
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

body {
    background: #f4f7fc;
    color: #1e293b;
}

.sidebar {
    width: 250px;
    height: 100vh;
    position: fixed;
    top: 0;
    left: 0;
    background: #172554;
    padding: 26px 18px;
    color: white;
    display: flex;
    flex-direction: column;
}

.logo {
    font-size: 24px;
    font-weight: bold;
    margin-bottom: 7px;
}

.subtitle {
    color: #aebfdf;
    font-size: 10px;
    letter-spacing: 1.2px;
    margin-bottom: 42px;
}

.menu-title {
    font-size: 10px;
    color: #94a3b8;
    letter-spacing: 1px;
    margin: 0 12px 14px;
}

.menu a {
    display: block;
    padding: 14px;
    margin-bottom: 8px;
    border-radius: 9px;
    color: #dbeafe;
    text-decoration: none;
    font-size: 14px;
    transition: .2s;
}

.menu a:hover,
.menu a.active {
    background: #2563eb;
    color: white;
}

.logout {
    margin-top: auto;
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
    background: white;
    padding: 17px 24px;
    border-radius: 13px;
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 28px;
    box-shadow: 0 4px 15px rgba(15,23,42,.04);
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
    background: #dbeafe;
    color: #1d4ed8;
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
}

.profile-info small {
    color: #64748b;
    font-size: 12px;
}

.heading {
    margin-bottom: 24px;
}

.heading h2 {
    font-size: 25px;
    margin-bottom: 8px;
}

.heading p {
    color: #64748b;
    font-size: 14px;
}

.welcome {
    background: linear-gradient(120deg, #1d4ed8, #2563eb, #3b82f6);
    color: white;
    padding: 27px 30px;
    border-radius: 15px;
    margin-bottom: 25px;
    box-shadow: 0 8px 20px rgba(37,99,235,.15);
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
    border: 1px solid #e5eaf2;
    box-shadow: 0 4px 15px rgba(15,23,42,.035);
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
    background: #dbeafe;
    font-size: 25px;
}

.stat-info p {
    color: #64748b;
    font-size: 13px;
    margin-bottom: 7px;
}

.stat-info h2 {
    font-size: 25px;
    color: #1d4ed8;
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
    border-color: #2563eb;
    box-shadow: 0 0 0 3px #dbeafe;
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
}

.btn-cari {
    background: #2563eb;
    color: white;
}

.btn-cari:hover {
    background: #1d4ed8;
}

.btn-reset {
    background: #e2e8f0;
    color: #334155;
}

.btn-cetak {
    background: #0f766e;
    color: white;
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
    background: #eff6ff;
    color: #1e40af;
    font-weight: bold;
}

tbody tr:hover {
    background: #f8fafc;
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
    background: #fef3c7;
    color: #92400e;
}

.status.keluar {
    background: #dcfce7;
    color: #166534;
}

.metode.nfc {
    background: #ede9fe;
    color: #6d28d9;
}

.metode.tunai {
    background: #dbeafe;
    color: #1d4ed8;
}

.metode.lain {
    background: #e2e8f0;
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

<style>
/* TEMA NAVY-GOLD PARKIRKU */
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
    background: linear-gradient(180deg, var(--navy), #0b1530);
}

.logo {
    color: white;
}

.subtitle {
    color: #b8c4d8;
    border-bottom: 1px solid rgba(255,255,255,.12);
    padding-bottom: 25px;
}

.menu-title {
    color: #8e9db8;
    font-weight: bold;
}

.menu a {
    color: #d8e0ee;
    border-left: 4px solid transparent;
    border-radius: 8px;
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
    padding-top: 20px;
    border-top: 1px solid rgba(255,255,255,.12);
}

.topbar {
    background: linear-gradient(110deg, var(--navy), var(--navy-light));
    color: white;
    border-bottom: 3px solid var(--gold);
    box-shadow: 0 5px 16px rgba(16,29,58,.12);
}

.topbar h2,
.profile-info strong {
    color: white;
}

.profile-info small {
    color: #c4cee0;
}

.avatar {
    background: var(--gold-light);
    color: var(--navy);
    border: 2px solid var(--gold);
}

.heading h2 {
    color: var(--navy);
}

.heading p {
    color: #64748b;
}

.welcome {
    background: linear-gradient(115deg, #14264a, #24477d);
    border-left: 5px solid var(--gold);
    box-shadow: 0 5px 16px rgba(16,29,58,.12);
}

.welcome p {
    color: #e1e8f3;
}

.card {
    border: 1px solid var(--border);
    border-top: 3px solid var(--gold);
    border-radius: 13px;
    box-shadow: 0 4px 13px rgba(16,29,58,.05);
}

.stat-icon {
    background: var(--gold-light);
}

.stat-info h2 {
    color: var(--navy);
}

.form-group input:focus {
    border-color: var(--gold);
    box-shadow: 0 0 0 3px rgba(214,173,85,.15);
}

.btn {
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

th {
    background: var(--navy);
    color: var(--gold);
}

tbody tr:hover {
    background: #f8faff;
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
    color: #64748b;
}

@media(max-width: 700px) {
    .sidebar {
        background: linear-gradient(180deg, var(--navy), #0b1530);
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
        <a href="index.php">▦ Dashboard</a>
        <a href="masuk.php">🚗 Kendaraan Masuk</a>
        <a href="keluar.php">🚘 Kendaraan Keluar</a>
        <a href="riwayat.php" class="active">📋 Riwayat Transaksi</a>
        <a href="bantuan.php">🆘 Bantuan</a>ss
    </nav>

    <div class="logout">
        <a href="../auth/logout.php">↪ Logout</a>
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

        <form method="GET" class="filter-form">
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

            <a href="riwayat.php" class="btn btn-reset">Reset</a>

            <a
                href="cetak.php?cari=<?= urlencode($cari) ?>&tanggal=<?= urlencode($tanggal) ?>"
                class="btn btn-cetak"
            >🖨️ Cetak Laporan</a>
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
                        $menit = (int)$data["durasi_menit"];
                        $jam = intdiv($menit, 60);
                        $sisaMenit = $menit % 60;
                        $durasi = $jam . " jam " . $sisaMenit . " menit";

                        $metode = $data["metode_pembayaran"] ?? "";
                    ?>

                    <tr>
                        <td><?= $no++ ?></td>

                        <td>
                            <strong>#<?= (int)$data["id"] ?></strong>
                        </td>

                        <td>
                            <strong><?= e($data["nomor_polisi"]) ?></strong>
                        </td>

                        <td><?= e($data["jenis_kendaraan"]) ?></td>

                        <td><?= e($data["merk"]) ?></td>

                        <td><?= e($data["waktu_masuk"]) ?></td>

                        <td>
                            <?= $data["waktu_keluar"]
                                ? e($data["waktu_keluar"])
                                : "-" ?>
                        </td>

                        <td><?= e($durasi) ?></td>

                        <td><?= rupiah($data["biaya"]) ?></td>

                        <td>
                            <?php if (strtoupper($metode) === "NFC"): ?>
                                <span class="metode nfc">NFC</span>
                            <?php elseif (strtoupper($metode) === "TUNAI"): ?>
                                <span class="metode tunai">Tunai</span>
                            <?php elseif ($metode !== ""): ?>
                                <span class="metode lain"><?= e($metode) ?></span>
                            <?php else: ?>
                                -
                            <?php endif; ?>
                        </td>

                        <td>
                            <?php if ($data["status"] === "Masuk"): ?>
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
