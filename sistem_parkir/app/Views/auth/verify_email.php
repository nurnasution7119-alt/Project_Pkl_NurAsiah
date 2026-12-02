
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Verifikasi Email - ParkirKu</title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 20px;
            font-family: Arial, sans-serif;
            background: #f3f5fa;
            color: #172554;
        }

        .container {
            width: 100%;
            max-width: 430px;
            background: white;
            padding: 35px;
            border-radius: 14px;
            box-shadow: 0 5px 20px #00000012;
            text-align: center;
        }

        h1 {
            color: #0b1f3a;
            margin-bottom: 8px;
        }

        p {
            color: #64748b;
            line-height: 1.6;
            font-size: 14px;
        }

        label {
            display: block;
            text-align: left;
            margin-top: 25px;
            margin-bottom: 8px;
            font-weight: bold;
        }

        input {
            width: 100%;
            padding: 14px;
            border: 1px solid #cbd5e1;
            border-radius: 7px;
            font-size: 22px;
            text-align: center;
            letter-spacing: 9px;
        }

        button {
            width: 100%;
            margin-top: 22px;
            padding: 13px;
            border: none;
            border-radius: 7px;
            background: #0b1f3a;
            color: white;
            font-size: 15px;
            font-weight: bold;
            cursor: pointer;
        }

        button:hover {
            background: #16365f;
        }

        .error {
            padding: 12px;
            margin-top: 15px;
            border-radius: 7px;
            background: #fee2e2;
            color: #991b1b;
            font-size: 14px;
        }

        .success {
            padding: 12px;
            margin-top: 15px;
            border-radius: 7px;
            background: #dcfce7;
            color: #166534;
            font-size: 14px;
        }

        .back {
            display: block;
            margin-top: 22px;
            color: #0b1f3a;
            text-decoration: none;
            font-size: 14px;
        }
    </style>
</head>

<body>

<div class="container">

    <h1>PARKIRKU</h1>
    <h3>Verifikasi Email</h3>

    <p>
        Kami telah mengirimkan kode OTP ke email kamu.
        Masukkan kode 6 digit untuk mengaktifkan akun.
    </p>

    <?php if ($success = session()->getFlashdata('success')): ?>
        <div class="success"><?= esc($success) ?></div>
    <?php endif; ?>

    <?php if ($error = session()->getFlashdata('error')): ?>
        <div class="error"><?= esc($error) ?></div>
    <?php endif; ?>

    <form action="<?= base_url('verify-email') ?>" method="post">
        <?= csrf_field() ?>

        <label for="otp">Kode OTP</label>

        <input
            type="text"
            id="otp"
            name="otp"
            maxlength="6"
            minlength="6"
            pattern="[0-9]{6}"
            inputmode="numeric"
            placeholder="000000"
            autocomplete="one-time-code"
            required
        >

        <button type="submit">Verifikasi Sekarang</button>
    </form>

    <a href="<?= base_url('register') ?>" class="back">
        ← Kembali ke Register
    </a>

</div>

</body>
</html>
