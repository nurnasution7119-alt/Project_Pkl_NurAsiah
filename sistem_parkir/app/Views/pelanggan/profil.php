<?php
$nama = $nama ?? '';
$email = $email ?? '';
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profil Saya - PARKIRKU</title>

    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
            font-family: Arial, sans-serif;
        }

        body {
            background: #f4f6fb;
            color: #17233f;
        }

        .container {
            max-width: 850px;
            margin: 45px auto;
            padding: 20px;
        }

        .header {
            background: linear-gradient(135deg, #101d3a, #263d69);
            color: white;
            padding: 30px;
            border-radius: 16px;
            margin-bottom: 25px;
        }

        .header h1 {
            font-size: 27px;
            margin-bottom: 9px;
        }

        .header p {
            color: #dce4f5;
            font-size: 14px;
        }

        .card {
            background: white;
            padding: 30px;
            border-radius: 16px;
            box-shadow: 0 5px 20px rgba(16,29,58,.07);
            margin-bottom: 20px;
        }

        .card h2 {
            color: #14264f;
            margin-bottom: 22px;
            font-size: 20px;
        }

        .form-group {
            margin-bottom: 20px;
        }

        label {
            display: block;
            margin-bottom: 8px;
            font-weight: bold;
            font-size: 14px;
        }

        input {
            width: 100%;
            padding: 13px 14px;
            border: 1px solid #d9dfeb;
            border-radius: 9px;
            font-size: 14px;
            outline: none;
        }

        input:focus {
            border-color: #d6ad55;
            box-shadow: 0 0 0 3px rgba(214,173,85,.13);
        }

        .password-wrapper {
            position: relative;
        }

        .password-wrapper input {
            padding-right: 50px;
        }

        .toggle-password {
            position: absolute;
            right: 12px;
            top: 50%;
            transform: translateY(-50%);
            border: none;
            background: transparent;
            cursor: pointer;
            font-size: 19px;
            color: #68758d;
            padding: 5px;
        }

        .btn {
            display: inline-block;
            border: none;
            padding: 13px 22px;
            border-radius: 9px;
            background: #d6ad55;
            color: #101d3a;
            font-weight: bold;
            cursor: pointer;
            text-decoration: none;
            font-size: 14px;
        }

        .btn:hover {
            background: #c69b3e;
        }

        .btn-back {
            background: #e9edf5;
            color: #14264f;
            margin-bottom: 20px;
        }

        .btn-back:hover {
            background: #dce3ef;
        }

        .info {
            color: #68758d;
            font-size: 13px;
            margin-top: 8px;
        }

        .alert {
            padding: 14px;
            border-radius: 9px;
            margin-bottom: 18px;
            font-size: 14px;
        }

        .alert-success {
            background: #e5f7ec;
            color: #176b38;
        }

        .alert-error {
            background: #fdeaea;
            color: #a12626;
        }

        @media(max-width:600px) {
            .container {
                margin: 15px auto;
            }

            .card {
                padding: 22px;
            }

            .header {
                padding: 23px;
            }
        }
    </style>
</head>

<body>

<div class="container">

    <a href="<?= site_url('pelanggan') ?>" class="btn btn-back">
        ← Kembali ke Dashboard
    </a>

    <div class="header">
        <h1>Profil Saya</h1>
        <p>Kelola informasi akun pelanggan PARKIRKU.</p>
    </div>

    <?php if (session()->getFlashdata('success')): ?>
        <div class="alert alert-success">
            <?= esc(session()->getFlashdata('success')) ?>
        </div>
    <?php endif; ?>

    <?php if (session()->getFlashdata('error')): ?>
        <div class="alert alert-error">
            <?= esc(session()->getFlashdata('error')) ?>
        </div>
    <?php endif; ?>

    <!-- INFORMASI AKUN -->
    <div class="card">
        <h2>Informasi Akun</h2>

        <form action="<?= site_url('pelanggan/profil/update') ?>" method="post">
            <?= csrf_field() ?>

            <div class="form-group">
                <label>Nama Lengkap</label>
                <input
                    type="text"
                    name="nama"
                    value="<?= esc($nama) ?>"
                    maxlength="100"
                    required
                >
            </div>

            <div class="form-group">
                <label>Alamat Email</label>
                <input
                    type="email"
                    name="email"
                    value="<?= esc($email) ?>"
                    maxlength="100"
                    required
                >
            </div>

            <button type="submit" class="btn">
                Simpan Perubahan
            </button>
        </form>
    </div>

    <!-- UBAH PASSWORD -->
    <div class="card">
        <h2>Ubah Password</h2>

        <form action="<?= site_url('pelanggan/profil/password') ?>" method="post">
            <?= csrf_field() ?>

            <div class="form-group">
                <label>Password Lama</label>

                <div class="password-wrapper">
                    <input
                        type="password"
                        name="password_lama"
                        autocomplete="current-password"
                        required
                    >

                    <button
                        type="button"
                        class="toggle-password"
                        onclick="togglePassword(this)"
                        aria-label="Lihat password"
                        title="Lihat password"
                    >👁</button>
                </div>
            </div>

            <div class="form-group">
                <label>Password Baru</label>

                <div class="password-wrapper">
                    <input
                        type="password"
                        name="password_baru"
                        minlength="8"
                        autocomplete="new-password"
                        required
                    >

                    <button
                        type="button"
                        class="toggle-password"
                        onclick="togglePassword(this)"
                        aria-label="Lihat password"
                        title="Lihat password"
                    >👁</button>
                </div>

                <p class="info">Minimal 8 karakter.</p>
            </div>

            <div class="form-group">
                <label>Konfirmasi Password Baru</label>

                <div class="password-wrapper">
                    <input
                        type="password"
                        name="konfirmasi_password"
                        minlength="8"
                        autocomplete="new-password"
                        required
                    >

                    <button
                        type="button"
                        class="toggle-password"
                        onclick="togglePassword(this)"
                        aria-label="Lihat password"
                        title="Lihat password"
                    >👁</button>
                </div>
            </div>

            <button type="submit" class="btn">
                Ubah Password
            </button>
        </form>
    </div>

</div>

<script>
function togglePassword(button) {
    const input = button.parentElement.querySelector('input');

    if (input.type === 'password') {
        input.type = 'text';
        button.textContent = '🙈';
        button.setAttribute('aria-label', 'Sembunyikan password');
        button.setAttribute('title', 'Sembunyikan password');
    } else {
        input.type = 'password';
        button.textContent = '👁';
        button.setAttribute('aria-label', 'Lihat password');
        button.setAttribute('title', 'Lihat password');
    }
}
</script>

</body>
</html>
