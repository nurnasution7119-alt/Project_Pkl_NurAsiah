
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manajemen Akun - ParkirKu</title>

    <style>
        * { box-sizing: border-box; }

        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background: #f3f5fa;
            color: #172554;
        }

        header {
            background: #0b1f3a;
            color: white;
            padding: 20px 30px;
        }

        header h2 { margin: 0; }

        main {
            max-width: 1250px;
            margin: auto;
            padding: 25px;
        }

        a { text-decoration: none; }

        .kembali {
            display: inline-block;
            margin-bottom: 18px;
            color: #0b1f3a;
            font-weight: bold;
        }

        .panel {
            background: white;
            padding: 24px;
            border-radius: 13px;
            box-shadow: 0 4px 15px rgba(15, 23, 42, .06);
            margin-bottom: 22px;
        }

        .panel h2 { margin-top: 0; }

        .statistik {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 15px;
            margin-bottom: 22px;
        }

        .stat {
            background: white;
            padding: 20px;
            border-radius: 12px;
            border-left: 5px solid #c49a45;
            box-shadow: 0 3px 12px rgba(15, 23, 42, .05);
        }

        .stat small {
            color: #64748b;
            display: block;
            margin-bottom: 8px;
        }

        .stat strong {
            font-size: 25px;
            color: #0b1f3a;
        }

        .tombol {
            display: inline-block;
            border: 0;
            padding: 10px 15px;
            border-radius: 7px;
            cursor: pointer;
            font-weight: bold;
            font-size: 13px;
        }

        .tambah {
            background: #0b1f3a;
            color: white;
        }

        .edit {
            background: #e0e7ff;
            color: #1e40af;
        }

        .aktif {
            background: #dcfce7;
            color: #166534;
        }

        .nonaktif {
            background: #fef3c7;
            color: #92400e;
        }

        .hapus {
            background: #fee2e2;
            color: #991b1b;
        }

        .form-pencarian {
            display: flex;
            gap: 9px;
            margin: 15px 0;
        }

        input, select {
            width: 100%;
            padding: 10px;
            border: 1px solid #cbd5e1;
            border-radius: 7px;
            font-size: 14px;
        }

        .form-pencarian input {
            max-width: 350px;
        }

        .tabel-wrapper {
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 850px;
            margin-top: 15px;
        }

        th, td {
            padding: 13px;
            border-bottom: 1px solid #e5e7eb;
            text-align: left;
            vertical-align: middle;
        }

        th {
            background: #0b1f3a;
            color: white;
        }

        .badge {
            display: inline-block;
            padding: 6px 10px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: bold;
        }

        .badge-aktif {
            background: #dcfce7;
            color: #166534;
        }

        .badge-nonaktif {
            background: #fee2e2;
            color: #991b1b;
        }

        .pesan {
            padding: 12px 15px;
            border-radius: 8px;
            margin-bottom: 15px;
        }

        .success {
            background: #dcfce7;
            color: #166534;
        }

        .error {
            background: #fee2e2;
            color: #991b1b;
        }

        .aksi {
            display: flex;
            flex-wrap: wrap;
            gap: 6px;
        }

        .aksi form { margin: 0; }

        .modal {
            display: none;
            position: fixed;
            inset: 0;
            background: rgba(2, 6, 23, .65);
            z-index: 10;
            padding: 20px;
            overflow-y: auto;
        }

        .modal-box {
            background: white;
            width: 100%;
            max-width: 430px;
            margin: 50px auto;
            padding: 24px;
            border-radius: 12px;
        }

        .modal-box h3 { margin-top: 0; }

        .field { margin-bottom: 14px; }

        .field label {
            display: block;
            margin-bottom: 6px;
            font-weight: bold;
            font-size: 13px;
        }

        /* Kolom password dan tombol lihat */
        .password-wrapper {
            position: relative;
            width: 100%;
        }

        .password-wrapper input {
            width: 100%;
            padding-right: 75px;
        }

        .toggle-password {
            position: absolute;
            right: 8px;
            top: 50%;
            transform: translateY(-50%);
            width: auto;
            margin: 0;
            padding: 6px 9px;
            border: none;
            border-radius: 5px;
            background: #e0e7ff;
            color: #0b1f3a;
            font-size: 12px;
            font-weight: bold;
            cursor: pointer;
        }

        .modal-actions {
            display: flex;
            gap: 8px;
            margin-top: 18px;
        }

        .batal {
            background: #e2e8f0;
            color: #334155;
        }

        .kosong {
            text-align: center;
            color: #64748b;
            padding: 25px;
        }

        @media (max-width: 650px) {
            main { padding: 15px; }
            .statistik { grid-template-columns: 1fr; }
            .form-pencarian { flex-wrap: wrap; }
            .form-pencarian input { max-width: 100%; }
        }
    </style>
</head>

<body>

<header>
    <h2>PARKIRKU | MANAJEMEN AKUN</h2>
</header>

<main>

    <a class="kembali" href="<?= base_url('owner/dashboard') ?>">
        ← Kembali ke Dashboard
    </a>

    <?php if ($pesan = session()->getFlashdata('success')): ?>
        <div class="pesan success"><?= esc($pesan) ?></div>
    <?php endif; ?>

    <?php if ($pesan = session()->getFlashdata('error')): ?>
        <div class="pesan error"><?= esc($pesan) ?></div>
    <?php endif; ?>

    <div class="statistik">
        <div class="stat">
            <small>Total Akun Ditampilkan</small>
            <strong><?= esc($totalAkun ?? 0) ?></strong>
        </div>

        <div class="stat">
            <small>Akun Aktif</small>
            <strong><?= esc($totalAktif ?? 0) ?></strong>
        </div>

        <div class="stat">
            <small>Akun Nonaktif</small>
            <strong><?= esc($totalNonaktif ?? 0) ?></strong>
        </div>
    </div>

    <section class="panel">
        <h2>Daftar Akun Pengguna</h2>
        <p>Kelola akun Owner, Admin, dan Petugas ParkirKu.</p>

        <button class="tombol tambah" type="button" onclick="bukaTambah()">
            + Tambah Akun
        </button>

        <form class="form-pencarian" method="get" action="<?= base_url('owner/akun') ?>">
            <input
                type="text"
                name="q"
                placeholder="Cari nama atau email..."
                value="<?= esc($keyword ?? '') ?>"
            >
            <button class="tombol tambah" type="submit">Cari</button>
            <a class="tombol edit" href="<?= base_url('owner/akun') ?>">Reset</a>
        </form>

        <div class="tabel-wrapper">
            <table>
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nama</th>
                        <th>Email</th>
                        <th>Role</th>
                        <th>Status</th>
                        <th>Tanggal Dibuat</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>
                <?php if (!empty($akun)): ?>
                    <?php $no = 1; ?>

                    <?php foreach ($akun as $user): ?>
                        <tr>
                            <td><?= $no++ ?></td>
                            <td><?= esc($user['nama']) ?></td>
                            <td><?= esc($user['email']) ?></td>
                            <td><?= esc(ucfirst($user['role'])) ?></td>
                            <td>
                                <?php if (in_array($user['status'], ['aktif', 'Aktif'], true)): ?>
                                    <span class="badge badge-aktif">Aktif</span>
                                <?php else: ?>
                                    <span class="badge badge-nonaktif">Nonaktif</span>
                                <?php endif; ?>
                            </td>
                            <td><?= esc($user['created_at'] ?? '-') ?></td>
                            <td>
                                <div class="aksi">

                                    <button
                                        type="button"
                                        class="tombol edit"
                                        onclick='bukaEdit(<?= json_encode([
                                            "id" => $user["id"],
                                            "nama" => $user["nama"],
                                            "email" => $user["email"],
                                            "role" => $user["role"]
                                        ], JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP) ?>)'
                                    >
                                        Edit
                                    </button>

                                    <form method="post" action="<?= base_url('owner/akun') ?>"
                                          onsubmit="return confirm('Yakin ingin mengubah status akun ini?')">
                                        <?= csrf_field() ?>
                                        <input type="hidden" name="aksi" value="status">
                                        <input type="hidden" name="id" value="<?= esc($user['id']) ?>">

                                        <?php if (in_array($user['status'], ['aktif', 'Aktif'], true)): ?>
                                            <input type="hidden" name="status" value="nonaktif">
                                            <button class="tombol nonaktif" type="submit">Nonaktifkan</button>
                                        <?php else: ?>
                                            <input type="hidden" name="status" value="aktif">
                                            <button class="tombol aktif" type="submit">Aktifkan</button>
                                        <?php endif; ?>
                                    </form>

                                    <form method="post" action="<?= base_url('owner/akun') ?>"
                                          onsubmit="return confirm('Yakin ingin menghapus akun ini? Data akun yang dihapus tidak dapat dikembalikan.')">
                                        <?= csrf_field() ?>
                                        <input type="hidden" name="aksi" value="hapus">
                                        <input type="hidden" name="id" value="<?= esc($user['id']) ?>">
                                        <button class="tombol hapus" type="submit">Hapus</button>
                                    </form>

                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>

                <?php else: ?>
                    <tr>
                        <td colspan="7" class="kosong">Tidak ada akun yang ditemukan.</td>
                    </tr>
                <?php endif; ?>
                </tbody>
            </table>
        </div>
    </section>

</main>

<!-- MODAL TAMBAH AKUN -->
<div class="modal" id="modalTambah">
    <div class="modal-box">
        <h3>Tambah Akun Baru</h3>

        <form method="post" action="<?= base_url('owner/akun') ?>">
            <?= csrf_field() ?>
            <input type="hidden" name="aksi" value="tambah">

            <div class="field">
                <label>Nama Lengkap</label>
                <input type="text" name="nama" required>
            </div>

            <div class="field">
                <label>Email</label>
                <input type="email" name="email" required>
            </div>

            <div class="field">
                <label>Password</label>
                <div class="password-wrapper">
                    <input
                        type="password"
                        name="password"
                        id="passwordTambah"
                        minlength="8"
                        required
                    >
                    <button
                        type="button"
                        class="toggle-password"
                        onclick="togglePassword('passwordTambah', this)"
                    >
                        Lihat
                    </button>
                </div>
            </div>

            <div class="field">
                <label>Role</label>
                <select name="role" required>
                    <option value="">Pilih Role</option>
                    <option value="owner">Owner</option>
                    <option value="admin">Admin</option>
                    <option value="petugas">Petugas</option>
                </select>
            </div>

            <div class="modal-actions">
                <button class="tombol tambah" type="submit">Simpan Akun</button>
                <button class="tombol batal" type="button" onclick="tutupModal()">Batal</button>
            </div>
        </form>
    </div>
</div>

<!-- MODAL EDIT AKUN -->
<div class="modal" id="modalEdit">
    <div class="modal-box">
        <h3>Ubah Data Akun</h3>

        <form method="post" action="<?= base_url('owner/akun') ?>">
            <?= csrf_field() ?>
            <input type="hidden" name="aksi" value="ubah">
            <input type="hidden" name="id" id="editId">

            <div class="field">
                <label>Nama Lengkap</label>
                <input type="text" name="nama" id="editNama" required>
            </div>

            <div class="field">
                <label>Email</label>
                <input type="email" name="email" id="editEmail" required>
            </div>

            <div class="field">
                <label>Role</label>
                <select name="role" id="editRole" required>
                    <option value="owner">Owner</option>
                    <option value="admin">Admin</option>
                    <option value="petugas">Petugas</option>
                </select>
            </div>

            <div class="modal-actions">
                <button class="tombol tambah" type="submit">Simpan Perubahan</button>
                <button class="tombol batal" type="button" onclick="tutupModal()">Batal</button>
            </div>
        </form>
    </div>
</div>

<script>
    function bukaTambah() {
        document.getElementById('modalTambah').style.display = 'block';
    }

    function bukaEdit(user) {
        document.getElementById('editId').value = user.id;
        document.getElementById('editNama').value = user.nama;
        document.getElementById('editEmail').value = user.email;
        document.getElementById('editRole').value = user.role;

        document.getElementById('modalEdit').style.display = 'block';
    }

    function tutupModal() {
        document.getElementById('modalTambah').style.display = 'none';
        document.getElementById('modalEdit').style.display = 'none';
    }

    function togglePassword(id, tombol) {
        const input = document.getElementById(id);

        if (input.type === 'password') {
            input.type = 'text';
            tombol.textContent = 'Sembunyikan';
        } else {
            input.type = 'password';
            tombol.textContent = 'Lihat';
        }
    }

    window.addEventListener('click', function(event) {
        if (event.target.classList.contains('modal')) {
            tutupModal();
        }
    });
</script>

</body>
</html>
