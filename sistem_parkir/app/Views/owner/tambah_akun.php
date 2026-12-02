
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Akun - ParkirKu</title>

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

        header {
            background: #0b1f3a;
            color: white;
            padding: 22px 35px;
        }

        main {
            max-width: 650px;
            margin: 35px auto;
            padding: 0 20px;
        }

        .panel {
            background: white;
            padding: 28px;
            border-radius: 12px;
            box-shadow: 0 3px 12px #0000000d;
        }

        label {
            display: block;
            margin-top: 18px;
            margin-bottom: 7px;
            font-weight: bold;
        }

        input, select {
            width: 100%;
            padding: 12px;
            border: 1px solid #cbd5e1;
            border-radius: 7px;
            font-size: 15px;
        }

        .password-wrapper {
            position: relative;
        }

        .password-wrapper input {
            padding-right: 85px;
        }

        .toggle-password {
            position: absolute;
            right: 10px;
            top: 50%;
            transform: translateY(-50%);
            width: auto;
            margin: 0;
            padding: 7px 10px;
            background: #e2e8f0;
            color: #0b1f3a;
            border-radius: 5px;
            font-size: 12px;
        }

        button {
            margin-top: 24px;
            width: 100%;
            padding: 13px;
            border: none;
            border-radius: 7px;
            background: #0b1f3a;
            color: white;
            font-weight: bold;
            cursor: pointer;
        }

        .toggle-password:hover {
            background: #cbd5e1;
        }

        .error {
            background: #fee2e2;
            color: #991b1b;
            padding: 12px;
            border-radius: 7px;
        }

        .back {
            display: inline-block;
            margin-bottom: 18px;
            color: #0b1f3a;
            text-decoration: none;
        }
    </style>
</head>

<body>

<header>
    <h2>PARKIRKU | TAMBAH AKUN</h2>
</header>

<main>
    <a class="back" href="<?= base_url('owner/akun') ?>">
        ← Kembali ke Manajemen Akun
    </a>

    <div class="panel">
        <h2>Tambah Akun Pengguna</h2>
        <p>Masukkan informasi akun baru ParkirKu.</p>

        <?php if ($error = session()->getFlashdata('error')): ?>
            <div class="error"><?= esc($error) ?></div>
        <?php endif; ?>

        <form action="<?= base_url('owner/simpan') ?>" method="post">
            <?= csrf_field() ?>

            <label>Nama Lengkap</label>
            <input type="text" name="nama"
                   value="<?= esc(old('nama')) ?>" required>

            <label>Email</label>
            <input type="email" name="email"
                   value="<?= esc(old('email')) ?>" required>

            <label>Password</label>
            <div class="password-wrapper">
                <input type="password" id="password"
                       name="password" minlength="8" required>

                <button type="button"
                        class="toggle-password"
                        id="togglePassword"
                        onclick="togglePasswordVisibility()">
                    Lihat
                </button>
            </div>

            <label>Role</label>
            <select name="role" required>
                <option value="">-- Pilih Role --</option>
                <option value="admin">Admin</option>
                <option value="petugas">Petugas</option>
            </select>

            <button type="submit">Simpan Akun</button>
        </form>
    </div>
</main>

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

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Akun - ParkirKu</title>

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

        header {
            background: #0b1f3a;
            color: white;
            padding: 22px 35px;
        }

        main {
            max-width: 650px;
            margin: 35px auto;
            padding: 0 20px;
        }

        .panel {
            background: white;
            padding: 28px;
            border-radius: 12px;
            box-shadow: 0 3px 12px #0000000d;
        }

        label {
            display: block;
            margin-top: 18px;
            margin-bottom: 7px;
            font-weight: bold;
        }

        input, select {
            width: 100%;
            padding: 12px;
            border: 1px solid #cbd5e1;
            border-radius: 7px;
            font-size: 15px;
        }

        .password-wrapper {
            position: relative;
        }

        .password-wrapper input {
            padding-right: 85px;
        }

        .toggle-password {
            position: absolute;
            right: 8px;
            top: 50%;
            transform: translateY(-50%);
            width: auto;
            margin: 0;
            padding: 7px 10px;
            background: #e2e8f0;
            color: #0b1f3a;
            border-radius: 5px;
            font-size: 12px;
            border: none;
            cursor: pointer;
        }

        .submit-button {
            margin-top: 24px;
            width: 100%;
            padding: 13px;
            border: none;
            border-radius: 7px;
            background: #0b1f3a;
            color: white;
            font-weight: bold;
            cursor: pointer;
        }

        .toggle-password:hover {
            background: #cbd5e1;
        }

        .error {
            background: #fee2e2;
            color: #991b1b;
            padding: 12px;
            border-radius: 7px;
        }

        .back {
            display: inline-block;
            margin-bottom: 18px;
            color: #0b1f3a;
            text-decoration: none;
        }
    </style>
</head>

<body>

<header>
    <h2>PARKIRKU | TAMBAH AKUN</h2>
</header>

<main>
    <a class="back" href="<?= base_url('owner/akun') ?>">
        ← Kembali ke Manajemen Akun
    </a>

    <div class="panel">
        <h2>Tambah Akun Pengguna</h2>
        <p>Masukkan informasi akun baru ParkirKu.</p>

        <?php if ($error = session()->getFlashdata('error')): ?>
            <div class="error"><?= esc($error) ?></div>
        <?php endif; ?>

        <form action="<?= base_url('owner/simpan') ?>" method="post">
            <?= csrf_field() ?>

            <label>Nama Lengkap</label>
            <input type="text" name="nama"
                   value="<?= esc(old('nama')) ?>" required>

            <label>Email</label>
            <input type="email" name="email"
                   value="<?= esc(old('email')) ?>" required>

            <label>Password</label>
            <div class="password-wrapper">
                <input type="password" id="password"
                       name="password" minlength="8" required>

                <button type="button"
                        class="toggle-password"
                        id="togglePassword"
                        onclick="togglePasswordVisibility()">
                    Lihat
                </button>
            </div>

            <label>Role</label>
            <select name="role" required>
                <option value="">-- Pilih Role --</option>
                <option value="admin">Admin</option>
                <option value="petugas">Petugas</option>
            </select>

            <button type="submit" class="submit-button">
                Simpan Akun
            </button>
        </form>
    </div>
</main>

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
