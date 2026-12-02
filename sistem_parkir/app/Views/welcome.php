
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Welcome - PARKIRKU</title>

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

.welcome-wrapper {
    width: 100%;
    max-width: 1000px;
    min-height: 530px;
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
    padding: 55px 45px;
    display: flex;
    flex-direction: column;
    justify-content: center;
}

.logo {
    width: 80px;
    height: 80px;
    background: rgba(255,255,255,.15);
    border: 1px solid rgba(255,255,255,.2);
    border-radius: 20px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 43px;
    margin-bottom: 28px;
}

.left-panel h1 {
    font-size: 36px;
    margin-bottom: 18px;
}

.left-panel p {
    color: #dbeafe;
    line-height: 1.8;
    font-size: 15px;
}

.info-box {
    margin-top: 40px;
    padding: 20px;
    background: rgba(255,255,255,.09);
    border: 1px solid rgba(255,255,255,.2);
    border-radius: 13px;
}

.info-box h3 {
    margin-bottom: 9px;
    font-size: 16px;
}

.info-box p {
    font-size: 13px;
}

.right-panel {
    padding: 55px 45px;
    display: flex;
    flex-direction: column;
    justify-content: center;
}

.right-panel h2 {
    color: #102542;
    font-size: 28px;
    margin-bottom: 15px;
}

.description {
    color: #64748b;
    line-height: 1.8;
    font-size: 14px;
    margin-bottom: 30px;
}

.features {
    display: grid;
    gap: 15px;
    margin-bottom: 35px;
}

.feature-item {
    display: flex;
    align-items: center;
    gap: 13px;
    padding: 15px;
    background: #f1f6fc;
    border-radius: 11px;
}

.feature-icon {
    width: 43px;
    height: 43px;
    border-radius: 10px;
    background: #dbeafe;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 21px;
    flex-shrink: 0;
}

.feature-item strong {
    display: block;
    color: #102542;
    font-size: 14px;
    margin-bottom: 5px;
}

.feature-item span {
    color: #64748b;
    font-size: 12px;
}

.btn {
    display: block;
    text-align: center;
    background: linear-gradient(135deg, #2475d0, #102542);
    color: white;
    text-decoration: none;
    padding: 16px;
    border-radius: 10px;
    font-weight: bold;
    transition: .3s;
}

.btn:hover {
    transform: translateY(-3px);
    box-shadow: 0 8px 18px rgba(36,117,208,.2);
}

footer {
    text-align: center;
    color: #94a3b8;
    font-size: 11px;
    margin-top: 28px;
}

@media(max-width:750px) {
    .welcome-wrapper {
        grid-template-columns: 1fr;
        max-width: 450px;
    }

    .left-panel {
        padding: 35px 28px;
        text-align: center;
        align-items: center;
    }

    .left-panel h1 {
        font-size: 29px;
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

<div class="welcome-wrapper">

    <div class="left-panel">

        <div class="logo">🅿️</div>

        <h1>PARKIRKU</h1>

        <p>
            Selamat datang di PARKIRKU.
            Sistem pengelolaan parkir yang dirancang
            untuk membantu aktivitas operasional
            menjadi lebih mudah dan terorganisir.
        </p>

        <div class="info-box">
            <h3>Parkir Lebih Teratur</h3>
            <p>
                Kelola kendaraan, transaksi, dan
                aktivitas parkir dalam satu sistem.
            </p>
        </div>

    </div>

    <div class="right-panel">

        <h2>Selamat Datang!</h2>

        <p class="description">
            Mulai gunakan sistem PARKIRKU untuk
            mengelola aktivitas parkir dengan lebih praktis.
        </p>

        <div class="features">

            <div class="feature-item">
                <div class="feature-icon">🚗</div>
                <div>
                    <strong>Data Kendaraan</strong>
                    <span>Pengelolaan kendaraan parkir.</span>
                </div>
            </div>

            <div class="feature-item">
                <div class="feature-icon">🎫</div>
                <div>
                    <strong>Tiket Parkir</strong>
                    <span>Pencatatan kendaraan masuk dan keluar.</span>
                </div>
            </div>

            <div class="feature-item">
                <div class="feature-icon">📊</div>
                <div>
                    <strong>Transaksi Parkir</strong>
                    <span>Pencatatan pembayaran parkir.</span>
                </div>
            </div>

        </div>

        <a href="<?= base_url('login') ?>" class="btn">
            Mulai Sekarang →
        </a>

        <footer>
            © 2026 PARKIRKU. All Rights Reserved.
        </footer>

    </div>

</div>

</body>
</html>
