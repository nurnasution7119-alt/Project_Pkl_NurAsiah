<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Lupa Password - PARKIRKU</title>

<style>
* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
    font-family: Arial, sans-serif;
}

body {
    min-height: 100vh;
    background: linear-gradient(135deg, #102542, #2475d0);
    display: flex;
    align-items: center;
    justify-content: center;
    padding: 25px;
}

.wrapper {
    width: 100%;
    max-width: 900px;
    min-height: 480px;
    display: grid;
    grid-template-columns: 1fr 1fr;
    background: white;
    border-radius: 20px;
    overflow: hidden;
    box-shadow: 0 20px 50px rgba(0,0,0,.2);
}

.left-panel {
    background: linear-gradient(145deg, #102542, #2475d0);
    color: white;
    padding: 50px 40px;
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
    font-size: 40px;
    margin-bottom: 25px;
}

.left-panel h1 {
    font-size: 32px;
    margin-bottom: 15px;
}

.left-panel p {
    color: #dbeafe;
    line-height: 1.8;
    font-size: 14px;
}

.info-box {
    margin-top: 35px;
    padding: 18px;
    background: rgba(255,255,255,.09);
    border: 1px solid rgba(255,255,255,.2);
    border-radius: 12px;
}

.info-box strong {
    display: block;
    margin-bottom: 8px;
}

.info-box p {
    font-size: 13px;
}

.right-panel {
    padding: 50px 40px;
    display: flex;
    flex-direction: column;
    justify-content: center;
}

.right-panel h2 {
    color: #102542;
    font-size: 27px;
    margin-bottom: 12px;
}

.subtitle {
    color: #64748b;
    font-size: 14px;
    line-height: 1.7;
    margin-bottom: 28px;
}

.form-group {
    margin-bottom: 20px;
}

label {
    display: block;
    color: #334155;
    font-size: 13px;
    font-weight: bold;
    margin-bottom: 9px;
}

input {
    width: 100%;
    padding: 14px 15px;
    border: 1px solid #cbd5e1;
    border-radius: 9px;
    outline: none;
    font-size: 14px;
    background: #fbfdff;
}

input:focus {
    border-color: #2475d0;
    box-shadow: 0 0 0 3px rgba(36,117,208,.10);
}

button {
    width: 100%;
    padding: 15px;
    border: none;
    border-radius: 9px;
    background: linear-gradient(135deg, #2475d0, #102542);
    color: white;
    font-size: 14px;
    font-weight: bold;
    cursor: pointer;
    transition: .3s;
}

button:hover {
    transform: translateY(-2px);
    box-shadow: 0 7px 16px rgba(36,117,208,.2);
}

.pesan {
    margin-top: 18px;
    padding: 13px;
    background: #eff6ff;
    color: #1d4ed8;
    border: 1px solid #bfdbfe;
    border-radius: 9px;
    font-size: 13px;
    line-height: 1.6;
}

.pesan.error {
    background: #fef2f2;
    color: #b91c1c;
    border-color: #fecaca;
}

.back-link {
    display: block;
    text-align: center;
    margin-top: 25px;
    color: #2475d0;
    text-decoration: none;
    font-size: 13px;
    font-weight: bold;
}

.back-link:hover {
    text-decoration: underline;
}

footer {
    text-align: center;
    color: #94a3b8;
    font-size: 11px;
    margin-top: 30px;
}

@media(max-width:700px) {
    .wrapper {
        grid-template-columns: 1fr;
        max-width: 450px;
    }

    .left-panel {
        padding: 30px;
        text-align: center;
        align-items: center;
    }

    .left-panel h1 {
        font-size: 27px;
    }

    .info-box {
        display: none;
    }

    .right-panel {
        padding: 35px 28px;
    }
}
</style>
</head>

<body>

<div class="wrapper">

    <div class="left-panel">
        <div class="logo">🅿️</div>

        <h1>PARKIRKU</h1>

        <p>
            Sistem pengelolaan parkir yang praktis,
            mudah digunakan, dan terorganisir.
        </p>

        <div class="info-box">
            <strong>Keamanan Akun</strong>
            <p>
                Gunakan fitur pemulihan password
                untuk mendapatkan kembali akses akun.
            </p>
        </div>
    </div>

    <div class="right-panel">

        <h2>Lupa Password?</h2>

        <p class="subtitle">
            Jangan khawatir. Masukkan alamat email akun kamu.
            Kami akan mengirimkan link untuk mengganti password.
        </p>

        <form action="<?= base_url('forgot-password') ?>" method="POST">
            <?= csrf_field() ?>

            <div class="form-group">
                <label for="email">Alamat Email</label>

                <input
                    type="email"
                    id="email"
                    name="email"
                    value="<?= old('email') ?>"
                    placeholder="Masukkan email aktif"
                    required
                >
            </div>

            <button type="submit">
                Kirim Link Reset Password
            </button>

        </form>

        <?php if (session()->getFlashdata('success')): ?>
            <div class="pesan">
                <?= esc(session()->getFlashdata('success')) ?>
            </div>
        <?php endif; ?>

        <?php if (session()->getFlashdata('error')): ?>
            <div class="pesan error">
                <?= esc(session()->getFlashdata('error')) ?>
            </div>
        <?php endif; ?>

        <a href="<?= base_url('login') ?>" class="back-link">
            ← Kembali ke Login
        </a>

        <footer>
            © 2026 PARKIRKU. All Rights Reserved.
        </footer>

    </div>

</div>

</body>
</html>
