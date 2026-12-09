
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Akun - PARKIRKU</title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background: #f3f5fa;
            color: #172554;
        }

        .sidebar {
            position: fixed;
            top: 0;
            left: 0;
            width: 250px;
            height: 100vh;
            background: #0b1f3a;
            color: white;
            padding: 25px 15px;
        }

        .brand {
            font-size: 22px;
            font-weight: bold;
            text-align: center;
            padding: 10px;
            margin-bottom: 30px;
            color: #f5c542;
        }

        .sidebar a {
            display: block;
            padding: 13px 16px;
            margin-bottom: 7px;
            color: #e2e8f0;
            text-decoration: none;
            border-radius: 7px;
            font-size: 14px;
            transition: 0.2s;
        }

        .sidebar a:hover {
            background: #173b67;
            color: white;
        }

        .sidebar a.active {
            background: #1d4ed8;
            color: white;
            border-left: 4px solid #f5c542;
        }

        .sidebar .logout {
            margin-top: 25px;
            color: #fca5a5;
        }

        .main-content {
            margin-left: 250px;
            min-height: 100vh;
        }

        header {
            background: #0b1f3a;
            color: white;
            padding: 23px 35px;
            box-shadow: 0 2px 8px #00000018;
        }

        header h2 {
            margin: 0;
            font-size: 21px;
        }

        .content {
            padding: 30px 35px;
            max-width: 900px;
            margin: auto;
        }

        .back {
            display: inline-block;
            margin-bottom: 20px;
            color: #0b1f3a;
            text-decoration: none;
            font-weight: bold;
        }

        .back:hover {
            color: #1d4ed8;
        }

        .page-title {
            margin-bottom: 22px;
        }

        .page-title h2 {
            margin: 0 0 8px;
            color: #0b1f3a;
        }

        .page-title p {
            margin: 0;
            color: #64748b;
            font-size: 14px;
        }

        .panel {
            background: white;
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0 3px 14px #0000000d;
            border-top: 4px solid #f5c542;
        }

        .panel h3 {
            margin-top: 0;
            color: #0b1f3a;
        }

        label {
            display: block;
            margin-top: 20px;
            margin-bottom: 8px;
            font-weight: bold;
            font-size: 14px;
        }

        input, select {
            width: 100%;
            padding: 12px;
            border: 1px solid #cbd5e1;
            border-radius: 7px;
            font-size: 14px;
            outline: none;
            background: white;
        }

        input:focus, select:focus {
            border-color: #1d4ed8;
            box-shadow: 0 0 0 3px #1d4ed81a;
        }

        .password-wrapper {
            position: relative;
        }

        .password-wrapper input {
            padding-right: 110px;
        }

        .toggle-password {
            position: absolute;
            right: 9px;
            top: 50%;
            transform: translateY(-50%);
            width: auto;
            margin: 0;
            padding: 7px 11px;
            background: #e2e8f0;
            color: #0b1f3a;
            border: none;
            border-radius: 5px;
            font-size: 12px;
            cursor: pointer;
        }

        .toggle-password:hover {
            background: #cbd5e1;
        }

        .submit-button {
            margin-top: 28px;
            width: 100%;
            padding: 13px;
            border: none;
            border-radius: 7px;
            background: #0b1f3a;
            color: #f5c542;
            font-weight: bold;
            font-size: 15px;
            cursor: pointer;
            transition: 0.2s;
        }

        .submit-button:hover {
            background: #173b67;
        }

        .error {
            background: #fee2e2;
            color: #991b1b;
            padding: 12px 15px;
            border-radius: 7px;
            margin-bottom: 18px;
            font-size: 14px;
        }

        @media (max-width: 768px) {
            .sidebar {
                position: relative;
                width: 100%;
                height: auto;
            }

            .main-content {
                margin-left: 0;
            }

            .content {
                padding: 22px 16px;
            }

            header {
                padding: 20px;
            }

            .panel {
                padding: 22px;
            }
        }
    </style>
</head>

<body>

<aside class="sidebar">
    <div class="brand">PARKIRKU</div>

    <a href="<?= base_url('owner/dashboard') ?>">📊 Dashboard</a>
    <a href="<?= base_url('owner/akun') ?>">👥 Manajemen Akun</a>
    <a href="<?= base_url('owner/tambah') ?>" class="active">➕ Tambah Akun</a>
    <a href="<?= base_url('owner/kartu-nfc') ?>">💳 Manajemen Kartu NFC</a>
    <a href="<?= base_url('owner/profil') ?>">👤 Profil Owner</a>
    <a href="<?= base_url('change-password') ?>">🔒 Ganti Password</a>
    <a href="<?= base_url('logout') ?>" class="logout">↪ Logout</a>
</aside>

<div class="main-content">

    <header>
        <h2>Tambah Akun Pengguna</h2>
    </header>

    <main class="content">

        <a class="back" href="<?= base_url('owner/akun') ?>">
            ← Kembali ke Manajemen Akun
        </a>

        <div class="page-title">
            <h2>Tambah Akun</h2>
            <p>Tambahkan akun Admin atau Petugas baru ke dalam sistem PARKIRKU.</p>
        </div>

        <div class="panel">
            <h3>Formulir Akun Baru</h3>
            <p>Masukkan informasi akun yang akan didaftarkan.</p>

            <?php if ($error = session()->getFlashdata('error')): ?>
                <div class="error"><?= esc($error) ?></div>
            <?php endif; ?>

            <form action="<?= base_url('owner/simpan') ?>" method="post">
                <?= csrf_field() ?>

                <label>Nama Lengkap</label>
                <input
                    type="text"
                    name="nama"
                    value="<?= esc(old('nama')) ?>"
                    placeholder="Masukkan nama lengkap"
                    required
                >

                <label>Email</label>
                <input
                    type="email"
                    name="email"
                    value="<?= esc(old('email')) ?>"
                    placeholder="Masukkan alamat email"
                    required
                >

                <label>Password</label>
                <div class="password-wrapper">
                    <input
                        type="password"
                        id="password"
                        name="password"
                        minlength="8"
                        placeholder="Minimal 8 karakter"
                        required
                    >

                    <button
                        type="button"
                        class="toggle-password"
                        id="togglePassword"
                        onclick="togglePasswordVisibility()"
                    >
                        Lihat
                    </button>
                </div>

                <label>Role</label>
                <select name="role" required>
                    <option value="">-- Pilih Role --</option>
                    <option value="admin" <?= old('role') === 'admin' ? 'selected' : '' ?>>Admin</option>
                    <option value="petugas" <?= old('role') === 'petugas' ? 'selected' : '' ?>>Petugas</option>
                </select>

                <button type="submit" class="submit-button">
                    Simpan Akun
                </button>
            </form>
        </div>

    </main>
</div>

<script>
function togglePasswordVisibility() {
    const password = document.getElementById('password');
    const tombol = document.getElementById('togglePassword');

    if (password.type === 'password') {
        password.type = 'text';
        tombol.textContent = 'Sembunyikan';
    } else {
        password.type = 'password';
        tombol.textContent = 'Lihat';
    }
}
</script>

</body>
</html>
