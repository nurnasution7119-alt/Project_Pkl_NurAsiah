
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Login - PARKIRKU</title>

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

.login-wrapper {
    width: 100%;
    max-width: 1000px;
    min-height: 570px;
    display: grid;
    grid-template-columns: 1fr 1fr;
    background: white;
    border-radius: 18px;
    overflow: hidden;
    box-shadow: 0 15px 45px rgba(16,37,66,.10);
}

.welcome-panel {
    background: linear-gradient(145deg, #102542, #2475d0);
    color: white;
    padding: 55px 45px;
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
    margin-bottom: 28px;
}

.welcome-panel h1 {
    font-size: 34px;
    margin-bottom: 17px;
}

.welcome-panel p {
    font-size: 15px;
    line-height: 1.8;
    color: #dbeafe;
}

.welcome-note {
    margin-top: 40px;
    padding: 20px;
    border: 1px solid rgba(255,255,255,.2);
    border-radius: 12px;
    background: rgba(255,255,255,.08);
}

.welcome-note strong {
    display: block;
    margin-bottom: 8px;
}

.login-panel {
    padding: 55px 45px;
    display: flex;
    flex-direction: column;
    justify-content: center;
}

.login-panel h2 {
    color: #102542;
    font-size: 28px;
    margin-bottom: 10px;
}

.subtitle {
    color: #64748b;
    font-size: 14px;
    margin-bottom: 32px;
    line-height: 1.6;
}

.form-group {
    margin-bottom: 21px;
}

label {
    display: block;
    color: #334155;
    font-weight: bold;
    font-size: 13px;
    margin-bottom: 9px;
}

.form-control {
    width: 100%;
    padding: 14px 15px;
    border: 1px solid #cbd5e1;
    border-radius: 9px;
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
    padding-right: 55px;
}

.toggle-password {
    position: absolute;
    right: 12px;
    top: 50%;
    transform: translateY(-50%);
    border: none;
    background: none;
    cursor: pointer;
    font-size: 19px;
}

.options {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 10px;
    margin: 3px 0 25px;
    font-size: 12px;
}

.remember {
    display: flex;
    align-items: center;
    gap: 7px;
    color: #64748b;
    margin: 0;
    font-weight: normal;
}

.remember input {
    accent-color: #2475d0;
}

a {
    color: #2475d0;
    text-decoration: none;
}

a:hover {
    text-decoration: underline;
}

.forgot {
    font-weight: bold;
}

.login-button {
    width: 100%;
    padding: 15px;
    border: none;
    border-radius: 9px;
    background: linear-gradient(135deg, #2475d0, #102542);
    color: white;
    font-size: 15px;
    font-weight: bold;
    cursor: pointer;
    transition: .3s;
}

.login-button:hover {
    transform: translateY(-2px);
    box-shadow: 0 7px 16px rgba(36,117,208,.2);
}

.register-text {
    text-align: center;
    color: #64748b;
    font-size: 13px;
    margin-top: 25px;
}

.register-text a {
    font-weight: bold;
}

.footer {
    text-align: center;
    font-size: 11px;
    color: #94a3b8;
    margin-top: 32px;
}

.message {
    padding: 12px;
    border-radius: 8px;
    margin-bottom: 18px;
    font-size: 13px;
    line-height: 1.5;
}

.error-message {
    background: #fee2e2;
    color: #b91c1c;
}

.success-message {
    background: #dcfce7;
    color: #166534;
}

@media(max-width:750px) {
    .login-wrapper {
        grid-template-columns: 1fr;
        max-width: 450px;
    }

    .welcome-panel {
        padding: 30px;
        text-align: center;
        align-items: center;
    }

    .welcome-panel h1 {
        font-size: 27px;
    }

    .logo {
        width: 60px;
        height: 60px;
        font-size: 32px;
        margin-bottom: 15px;
    }

    .welcome-note {
        display: none;
    }

    .login-panel {
        padding: 35px 28px;
    }
}
</style>
</head>

<body>

<div class="login-wrapper">

    <div class="welcome-panel">

        <div class="logo">🅿️</div>

        <h1>PARKIRKU</h1>

        <p>
            Selamat datang di PARKIRKU.
            Sistem pengelolaan parkir yang membantu
            aktivitas operasional menjadi lebih mudah,
            praktis, dan terorganisir.
        </p>

        <div class="welcome-note">
            <strong>Parkir Lebih Teratur</strong>
            <p>
                Kelola kendaraan, transaksi, dan aktivitas
                parkir dalam satu sistem.
            </p>
        </div>

    </div>

    <div class="login-panel">

        <h2>Selamat Datang!</h2>

        <p class="subtitle">
            Silakan login untuk melanjutkan ke akun PARKIRKU.
        </p>

        <?php if (session()->getFlashdata('error')): ?>
            <div class="message error-message">
                <?= esc(session()->getFlashdata('error')) ?>
            </div>
        <?php endif; ?>

        <?php if (session()->getFlashdata('success')): ?>
            <div class="message success-message">
                <?= esc(session()->getFlashdata('success')) ?>
            </div>
        <?php endif; ?>

        <form action="<?= base_url('login') ?>" method="POST">

            <?= csrf_field() ?>

            <div class="form-group">
                <label for="email">Alamat Email</label>

                <input
                    type="email"
                    id="email"
                    name="email"
                    class="form-control"
                    placeholder="Masukkan email Anda"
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
                        placeholder="Masukkan password"
                        required
                    >

                    <button
                        type="button"
                        class="toggle-password"
                        onclick="togglePassword()"
                        id="eyeButton"
                        aria-label="Tampilkan password"
                    >👁️</button>
                </div>
            </div>

            <div class="options">

                <label class="remember">
                    <input type="checkbox" name="remember">
                    Ingat saya
                </label>

                <a href="<?= base_url('forgot-password') ?>" class="forgot">
                    Lupa kata sandi?
                </a>

            </div>

            <button type="submit" class="login-button">
                Login Sekarang
            </button>

        </form>

        <div class="register-text">
            Belum punya akun?
            <a href="<?= base_url('register') ?>">Daftar di sini</a>
        </div>

        <div class="footer">
            © 2026 PARKIRKU. All Rights Reserved.
        </div>

    </div>

</div>

<script>
function togglePassword() {
    const password = document.getElementById("password");
    const eyeButton = document.getElementById("eyeButton");

    if (password.type === "password") {
        password.type = "text";
        eyeButton.textContent = "🙈";
        eyeButton.setAttribute("aria-label", "Sembunyikan password");
    } else {
        password.type = "password";
        eyeButton.textContent = "👁️";
        eyeButton.setAttribute("aria-label", "Tampilkan password");
    }
}
</script>

</body>
</html>
