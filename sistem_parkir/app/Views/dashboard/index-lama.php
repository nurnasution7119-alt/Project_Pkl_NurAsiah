
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Sistem Parkir</title>
</head>
<body>

    <h1>Dashboard Sistem Parkir</h1>

    <p>
        Selamat datang,
        <strong><?= esc(session()->get('nama')) ?></strong>
    </p>

    <p>Anda berhasil masuk ke Sistem Parkir.</p>

    <a href="<?= base_url('logout') ?>">Logout</a>

</body>
</html>
