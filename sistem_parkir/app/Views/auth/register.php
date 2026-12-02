
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Register - PARKIRKU</title>

<style>
* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
    font-family: Arial, sans-serif;
}

body {
    min-height: 100vh;
    background: #f1f5f9;
    display: flex;
    align-items: center;
    justify-content: center;
    padding: 25px;
}

.register-wrapper {
    width: 100%;
    max-width: 900px;
    min-height: 570px;
    display: grid;
    grid-template-columns: .9fr 1.1fr;
    background: white;
    border-radius: 18px;
    overflow: hidden;
    box-shadow: 0 15px 45px rgba(16,37,66,.10);
}

.welcome-panel {
    background: linear-gradient(145deg, #102542, #2475d0);
    color: white;
    padding: 45px 35px;
    display: flex;
    flex-direction: column;
    justify-content: center;
}

.logo {
    width: 75px;
    height: 75px;
    background: rgba(255,255,255,.15);
    border: 1px solid rgba(255,255,255,.2);
    border-radius: 18px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 42px;
    margin-bottom: 25px;
}

.welcome-panel h1 {
    font-size: 31px;
    margin-bottom: 15px;
}

.welcome-panel p {
    color: #dbeafe;
    font-size: 14px;
    line-height: 1.8;
}

.info-box {
    margin-top: 35px;
    padding: 18px;
    background: rgba(255,255,255,.08);
    border: 1px solid rgba(255,255,255,.2);
    border-radius: 11px;
    font-size: 13px;
    line-height: 1.7;
}

.info-box strong {
    display: block;
    margin-bottom: 8px;
}

.register-panel {
    padding: 45px;
    display: flex;
    flex-direction: column;
    justify-content: center;
}

.register-panel h2 {
    color: #102542;
    font-size: 26px;
    margin-bottom: 8px;
}

.subtitle {
    color: #64748b;
    font-size: 14px;
    margin-bottom: 24px;
}

.form-group {
    margin-bottom: 16px;
}

label {
    display: block;
    color: #334155;
    font-weight: bold;
    font-size: 13px;
    margin-bottom: 8px;
}

.form-control {
    width: 100%;
    padding: 13px 14px;
    border: 1px solid #cbd5e1;
    border-radius: 8px;
    outline: none;
    font-size: 14px;
    background: #fbfdff;
}

.form-control:focus {
    border-color: #2475d0;
    box-shadow: 0 0 0 3px rgba(36,117,208,.10);
}

.password-box {
    position: relative;
}

.password-box input {
    padding-right: 50px;
}

.toggle-password {
    position: absolute;
    right: 12px;
    top: 50%;
    transform: translateY(-50%);
    border: none;
    background: none;
    cursor: pointer;
    font-size: 18px;
}

.register-button {
    width: 100%;
    padding: 14px;
    margin-top: 10px;
    border: none;
    border-radius: 9px;
    background: linear-gradient(135deg, #2475d0, #102542);
    color: white;
    font-size: 14px;
    font-weight: bold;
    cursor: pointer;
    transition: .3s;
}

.register-button:hover {
    transform: translateY(-2px);
    box-shadow: 0 7px 16px rgba(36,117,208,.2);
}

.pesan {
    padding: 12px;
    border-radius: 8px;
    margin-bottom: 17px;
    font-size: 13px;
    line-height: 1.5;
}

.success {
    background: #dcfce7;
    color: #166534;
}

.error {
    background: #fee2e2;
    color: #991b1b;
}

.login-text {
    text-align: center;
    font-size: 13px;
    color: #64748b;
    margin-top: 22px;
}

.login-text a {
    color: #2475d0;
    font-weight: bold;
    text-decoration: none;
}

.login-text a:hover {
    text-decoration: underline;
}

.footer {
    text-align: center;
    color: #94a3b8;
    font-size: 11px;
    margin-top: 25px;
}

@media(max-width:750px) {
    .register-wrapper {
        grid-template-columns: 1fr;
        max-width: 450px;
    }

    .welcome-panel {
        padding: 28px;
        text-align: center;
        align-items: center;
    }

    .welcome-panel h1 {
        font-size: 26px;
    }

    .logo {
        width: 60px;
        height: 60px;
        font-size: 32px;
        margin-bottom: 14px;
    }

    .info-box {
        display: none;
    }

    .register-panel {
        padding: 30px 25px;
    }
}
</style>
</head>

<body>

<div class="register-wrapper">

    <div class="welcome-panel">

        <div class="logo">🅿️</div>

        <h1>PARKIRKU</h1>

        <p>
            Sistem pengelolaan parkir yang membantu
            aktivitas operasional menjadi lebih mudah,
            praktis, dan terorganisir.
        </p>

        <div class="info-box">
            <strong>Informasi Pendaftaran</strong>
            <p>
                Pendaftaran umum digunakan untuk membuat
                akun Petugas. Hak akses Admin dan Owner
                dikelola oleh Owner sistem.
            </p>
        </div>

    </div>

    <div class="register-panel">

        <h2>Buat Akun Baru</h2>

        <p class="subtitle">
            Lengkapi data berikut untuk mendaftar sebagai Petugas.
        </p>

        <?php if (session()->getFlashdata('error')): ?>
            <div class="pesan error">
                <?= esc(session()->getFlashdata('error')) ?>
            </div>
        <?php endif; ?>

        <?php if (session()->getFlashdata('success')): ?>
            <div class="pesan success">
                <?= esc(session()->getFlashdata('success')) ?>
            </div>
        <?php endif; ?>

        <form action="<?= base_url('register') ?>" method="POST">

            <?= csrf_field() ?>

            <div class="form-group">
                <label for="nama">Nama Lengkap</label>
                <input
                    type="text"
                    id="nama"
                    name="nama"
                    class="form-control"
                    placeholder="Masukkan nama lengkap"
                    value="<?= esc(old('nama')) ?>"
                    required
                >
            </div>

            <div class="form-group">
                <label for="email">Alamat Email</label>
                <input
                    type="email"
                    id="email"
                    name="email"
                    class="form-control"
                    placeholder="Masukkan alamat email"
                    value="<?= esc(old('email')) ?>"
                    required
                >
            </div>

            <div class="form-group">
                <label for="password">Password</label>

                <div class="password-box">
                    <input
                        type="password"
                        id="password"
                        name="password"
                        class="form-control"
                        placeholder="Minimal 8 karakter"
                        minlength="8"
                        required
                    >

                    <button
                        type="button"
                        class="toggle-password"
                        onclick="togglePassword('password', this)"
                        aria-label="Tampilkan password"
                    >👁️</button>
                </div>
            </div>

            <div class="form-group">
                <label for="konfirmasi">Konfirmasi Password</label>

                <div class="password-box">
                    <input
                        type="password"
                        id="konfirmasi"
                        name="konfirmasi"
                        class="form-control"
                        placeholder="Ulangi password"
                        minlength="8"
                        required
                    >

                    <button
                        type="button"
                        class="toggle-password"
                        onclick="togglePassword('konfirmasi', this)"
                        aria-label="Tampilkan konfirmasi password"
                    >👁️</button>
                </div>
            </div>

            <button type="submit" class="register-button">
                Daftar Sekarang
            </button>

        </form>

        <div class="login-text">
            Sudah punya akun?
            <a href="<?= base_url('login') ?>">Login di sini</a>
        </div>

        <div class="footer">
            © 2026 PARKIRKU. All Rights Reserved.
        </div>

    </div>

</div>

<script>
function togglePassword(id, tombol) {
    const input = document.getElementById(id);

    if (input.type === "password") {
        input.type = "text";
        tombol.textContent = "🙈";
    } else {
        input.type = "password";
        tombol.textContent = "👁️";
    }
}
</script>

</body>
</html>
