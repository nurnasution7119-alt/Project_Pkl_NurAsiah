<?php
$error = session()->getFlashdata('error');
$success = session()->getFlashdata('success');

$cari = $cari ?? '';
$filter = $filter ?? '';
?>


<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Data Kendaraan - PARKIRKU</title>

<style>
*{box-sizing:border-box;margin:0;padding:0;font-family:Arial,sans-serif}
:root{--navy:#101d3a;--blue:#2563eb;--gold:#d4af37;--background:#f3f6fb;--text:#1e293b;--muted:#718096}
body{background:var(--background);color:var(--text)}
.sidebar{width:260px;height:100vh;position:fixed;top:0;left:0;background:linear-gradient(180deg,#101d3a,#172b50);color:white;padding:25px 16px;overflow-y:auto;z-index:10;border-right:1px solid #d4af3740}
.logo{font-size:24px;font-weight:bold;padding:0 10px}
.logo span{color:#f5df9b}
.logo-desc{color:#a8b6ce;font-size:10px;margin:8px 10px 32px;letter-spacing:1.4px}
.menu-title{color:#899bb9;font-size:10px;font-weight:bold;margin:22px 10px 11px;letter-spacing:1.3px}
.sidebar a{display:flex;justify-content:space-between;align-items:center;padding:12px 13px;margin-bottom:6px;color:#d1dbea;text-decoration:none;border-radius:9px;font-size:13px}
.sidebar a:hover,.sidebar a.active{background:linear-gradient(110deg,#315ba8,#4779cb);color:white}
.sidebar a.active{border-left:4px solid var(--gold)}
.menu-link{display:flex;align-items:center;gap:10px}
.main{margin-left:260px;padding:30px;min-height:100vh}
.header{display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:16px;margin-bottom:27px;background:linear-gradient(120deg,#172e5c,#0b1734);padding:22px 25px;border-radius:16px;border:1px solid var(--gold);border-top:3px solid var(--gold)}
.header h1{color:white;font-size:26px}
.header p{color:#c5d0e4;font-size:13px;margin-top:7px}
.profile{display:flex;align-items:center;gap:11px;background:#ffffff1a;padding:10px 16px;border-radius:12px;border:1px solid #ffffff40;color:white;font-size:13px}
.avatar{width:40px;height:40px;display:flex;align-items:center;justify-content:center;background:#fff8e5;border-radius:50%;font-size:19px}
.banner{background:linear-gradient(115deg,#101d3a,#23477f);color:white;padding:28px;border-radius:17px;margin-bottom:27px;border:1px solid #d4af37a6;border-left:5px solid var(--gold)}
.banner small{color:#f5df9b;font-size:11px;letter-spacing:1.3px;font-weight:bold}
.banner h2{font-size:23px;margin:12px 0 9px}
.banner p{color:#d4deef;font-size:13px;line-height:1.7}
.pesan{padding:14px 16px;border-radius:10px;background:#e2f6eb;color:#166534;border:1px solid #bce8ce;margin-bottom:18px;font-size:13px}
.error{background:#fff0f0;color:#991b1b;border-color:#fecaca}
.section-heading{display:flex;justify-content:space-between;align-items:center;gap:12px;margin-bottom:16px;color:var(--navy);font-size:17px}
.section-heading span{color:var(--muted);font-size:11px;font-weight:normal}
.ringkasan{display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:17px;margin-bottom:26px}
.box,.panel{background:white;border-radius:14px;border:1px solid #e8edf5;border-top:4px solid var(--gold);box-shadow:0 4px 15px #142b5008}
.box{padding:22px}
.box-top{display:flex;justify-content:space-between;align-items:center;margin-bottom:17px}
.box p{color:var(--muted);font-size:12px}
.box h2{color:var(--navy);font-size:30px}
.stat-icon{width:43px;height:43px;display:flex;align-items:center;justify-content:center;border-radius:12px;background:#fff8e5;font-size:21px}
.panel{padding:25px;margin-bottom:25px}
.panel h3{color:var(--navy);font-size:17px;margin-bottom:19px}
.panel-desc{color:var(--muted);font-size:12px;margin-top:-11px;margin-bottom:21px}
.form-grid{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:0 18px}
label{display:block;font-size:12px;font-weight:bold;margin-bottom:8px;color:#45556b}
input,select{width:100%;padding:12px 14px;border:1px solid #dce3ed;border-radius:9px;margin-bottom:17px;font-size:13px;outline:none;background:white;color:#243247}
input:focus,select:focus{border-color:var(--blue);box-shadow:0 0 0 3px #2563eb18}
button,.btn{display:inline-flex;align-items:center;justify-content:center;gap:6px;padding:11px 16px;border:none;border-radius:8px;background:linear-gradient(135deg,#d4af37,#b88b1d);color:#172b4d;cursor:pointer;text-decoration:none;font-size:12px;font-weight:bold}
.btn-kembali{background:#64748b;color:white}
.btn-edit{background:#24549b;color:white}
.btn-hapus{background:#b42318;color:white}
.filter{display:grid;grid-template-columns:minmax(0,2fr) minmax(150px,1fr) auto;gap:12px;align-items:center;margin-bottom:20px}
.filter input,.filter select{margin:0}
.tabel{overflow-x:auto;border:1px solid #edf0f5;border-radius:10px}
table{width:100%;border-collapse:collapse;min-width:680px}
th,td{padding:15px 13px;border-bottom:1px solid #edf0f5;text-align:left;font-size:12px}
th{background:#172b4d;color:#f5df9b;border-bottom:3px solid var(--gold)}
td{color:#45556b}
tbody tr:hover{background:#fffaf0}
.jenis{display:inline-block;padding:6px 11px;border-radius:20px;font-size:11px;font-weight:bold}
.motor{background:#e7efff;color:#2455a6;border:1px solid #cbdaf5}
.mobil{background:#fff8e5;color:#806014;border:1px solid #eadba9}
.aksi{display:flex;gap:7px}
.aksi .btn{padding:8px 11px;font-size:11px;white-space:nowrap}
.empty{text-align:center;padding:30px 15px;color:#94a3b8}
.footer{text-align:center;color:#94a3b8;font-size:11px;margin-top:27px;padding:15px 0}
@media(max-width:1100px){.ringkasan{grid-template-columns:repeat(2,minmax(0,1fr))}}
@media(max-width:700px){.sidebar{position:relative;width:100%;height:auto}.main{margin-left:0;padding:20px}.header h1{font-size:22px}}
@media(max-width:520px){.ringkasan,.form-grid,.filter{grid-template-columns:1fr}.aksi{flex-direction:column}.aksi .btn{width:100%}.panel{padding:18px}.section-heading{align-items:flex-start;flex-direction:column}}
</style>
</head>

<body>

<aside class="sidebar">
    <div class="logo">🅿️ PARKIR<span>KU</span></div>
    <div class="logo-desc">PARKING MANAGEMENT SYSTEM</div>

    <div class="menu-title">MENU UTAMA</div>
    <a href="<?= site_url('admin') ?>">📊 Dashboard</a>
    <a href="<?= site_url('kendaraan') ?>" class="active">🚗 Data Kendaraan</a>
    <a href="<?= site_url('perangkat') ?>">⚙️ Monitoring Perangkat</a>
    <a href="<?= site_url('kartu-langganan') ?>">💳 Kartu Langganan</a>
    <a href="<?= site_url('riwayat-perangkat') ?>">📋 Riwayat Perangkat</a>
    <a href="<?= site_url('laporan') ?>">📈 Laporan Transaksi</a>
    <a href="<?= site_url('bantuan') ?>">🆘 Permintaan Bantuan</a>

    <div class="menu-title">PENGATURAN</div>
    <a href="<?= site_url('ubah-password') ?>">🔐 Ubah Password</a>
    <a href="<?= site_url('logout') ?>">🚪 Logout</a>
</aside>

<main class="main">

<header class="header">
    <div>
        <h1>Data Kendaraan</h1>
        <p>Kelola informasi kendaraan yang terdaftar dalam sistem parkir.</p>
    </div>
    <div class="profile">
        <div class="avatar">👤</div>
        <div>
            <?= esc($nama) ?>
            <div style="font-size:11px;color:#c5d0e4;margin-top:4px">Administrator</div>
        </div>
    </div>
</header>

<section class="banner">
    <small>ADMINISTRASI KENDARAAN</small>
    <h2>🚗 Data Kendaraan PARKIRKU</h2>
    <p>Kelola data kendaraan, perbarui informasi, dan pantau kendaraan yang terdaftar.</p>
</section>

<?php if ($pesan): ?>
    <div class="pesan">✓ <?= esc($pesan) ?></div>
<?php endif; ?>

<?php if ($error): ?>
    <div class="pesan error">⚠ <?= esc($error) ?></div>
<?php endif; ?>

<h3 class="section-heading">
    Ringkasan Kendaraan
    <span>Jumlah kendaraan yang terdaftar</span>
</h3>

<section class="ringkasan">
    <div class="box">
        <div class="box-top"><p>Total Kendaraan</p><div class="stat-icon">🚗</div></div>
        <h2><?= esc($total ?? 0) ?></h2>
    </div>
    <div class="box">
        <div class="box-top"><p>Total Motor</p><div class="stat-icon">🏍️</div></div>
        <h2><?= esc($totalMotor ?? 0) ?></h2>
    </div>
    <div class="box">
        <div class="box-top"><p>Total Mobil</p><div class="stat-icon">🚘</div></div>
        <h2><?= esc($totalMobil ?? 0) ?></h2>
    </div>
</section>

<section class="panel">
    <h3><?= $editData ? '✏️ Edit Kendaraan' : '＋ Tambah Kendaraan' ?></h3>
    <p class="panel-desc">Isi informasi kendaraan pada formulir berikut.</p>

    <form method="POST" action="<?= $editData ? site_url('kendaraan/edit') : site_url('kendaraan/tambah') ?>">
        <?= csrf_field() ?>

        <?php if ($editData): ?>
            <input type="hidden" name="id" value="<?= esc($editData['id']) ?>">
        <?php endif; ?>

        <div class="form-grid">
            <div>
                <label>Nomor Polisi</label>
                <input type="text" name="nomor_polisi" placeholder="Contoh: BA 1234 XX"
                    value="<?= esc($editData['nomor_polisi'] ?? '') ?>" required>
            </div>
            <div>
                <label>Jenis Kendaraan</label>
                <select name="jenis_kendaraan" required>
                    <option value="">Pilih jenis kendaraan</option>
                    <option value="Motor" <?= ($editData['jenis_kendaraan'] ?? '') === 'Motor' ? 'selected' : '' ?>>Motor</option>
                    <option value="Mobil" <?= ($editData['jenis_kendaraan'] ?? '') === 'Mobil' ? 'selected' : '' ?>>Mobil</option>
                </select>
            </div>
            <div>
                <label>Merk Kendaraan</label>
                <input type="text" name="merk" placeholder="Contoh: Honda"
                    value="<?= esc($editData['merk'] ?? '') ?>">
            </div>
            <div>
                <label>Warna Kendaraan</label>
                <input type="text" name="warna" placeholder="Contoh: Hitam"
                    value="<?= esc($editData['warna'] ?? '') ?>">
            </div>
        </div>

        <?php if ($editData): ?>
            <button type="submit">💾 Simpan Perubahan</button>
            <a href="<?= site_url('kendaraan') ?>" class="btn btn-kembali">Batal</a>
        <?php else: ?>
            <button type="submit">＋ Tambah Kendaraan</button>
        <?php endif; ?>
    </form>
</section>

<section class="panel">
    <h3>📋 Daftar Kendaraan</h3>
    <p class="panel-desc">Daftar seluruh kendaraan yang sudah terdaftar dalam sistem.</p>

    <form method="GET" action="<?= site_url('kendaraan') ?>" class="filter">
        <input type="text" name="cari" placeholder="🔍 Cari nomor polisi..."
            value="<?= esc($cari) ?>">
        <select name="jenis">
            <option value="">Semua Jenis</option>
            <option value="Motor" <?= $filter === 'Motor' ? 'selected' : '' ?>>Motor</option>
            <option value="Mobil" <?= $filter === 'Mobil' ? 'selected' : '' ?>>Mobil</option>
        </select>
        <button type="submit">🔍 Cari Data</button>
    </form>

    <div class="tabel">
        <table>
            <thead>
                <tr>
                    <th>No</th>
                    <th>Nomor Polisi</th>
                    <th>Jenis</th>
                    <th>Merk</th>
                    <th>Warna</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
            <?php if (count($kendaraan) > 0): ?>
                <?php foreach ($kendaraan as $i => $data): ?>
                    <tr>
                        <td><?= $i + 1 ?></td>
                        <td><strong><?= esc($data['nomor_polisi']) ?></strong></td>
                        <td>
                            <span class="jenis <?= $data['jenis_kendaraan'] === 'Motor' ? 'motor' : 'mobil' ?>">
                                <?= esc($data['jenis_kendaraan']) ?>
                            </span>
                        </td>
                        <td><?= esc($data['merk']) ?></td>
                        <td><?= esc($data['warna']) ?></td>
                        <td>
                            <div class="aksi">
                                <a class="btn btn-edit"
                                   href="<?= site_url('kendaraan?edit=' . $data['id']) ?>">✏️ Edit</a>

                                <form method="POST"
                                      action="<?= site_url('kendaraan/hapus/' . $data['id']) ?>"
                                      onsubmit="return confirm('Yakin ingin menghapus kendaraan ini?')">
                                    <?= csrf_field() ?>
                                    <button type="submit" class="btn-hapus">🗑️ Hapus</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                <?php endforeach; ?>
            <?php else: ?>
                <tr><td colspan="6" class="empty">Belum ada data kendaraan yang sesuai.</td></tr>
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
