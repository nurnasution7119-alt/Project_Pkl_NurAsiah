<?php
$tiket = $tiket ?? [];

$kodeTiket = $tiket['kode_tiket'] ?? '';

$formatTanggal = !empty($tiket['waktu_masuk'])
    ? date('d-m-Y', strtotime($tiket['waktu_masuk']))
    : '-';

$formatWaktu = !empty($tiket['waktu_masuk'])
    ? date('H:i:s', strtotime($tiket['waktu_masuk']))
    : '-';

$foto = !empty($tiket['foto_masuk'])
    ? base_url($tiket['foto_masuk'])
    : null;
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tiket Parkir - PARKIRKU</title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            padding: 30px 15px;
            background: #eef2f7;
            font-family: Arial, sans-serif;
            color: #172554;
        }

        .container {
            max-width: 440px;
            margin: auto;
        }

        .tiket {
            background: white;
            border-radius: 15px;
            overflow: hidden;
            box-shadow: 0 8px 25px rgba(15, 23, 42, .12);
            border: 1px solid #dce3ee;
        }

        .header {
            background: #101f46;
            color: white;
            text-align: center;
            padding: 25px 15px;
            border-bottom: 5px solid #d6ad50;
        }

        .header h1 {
            margin: 0;
            font-size: 27px;
            letter-spacing: 2px;
        }

        .header p {
            margin: 7px 0 0;
            color: #e5c778;
            font-size: 12px;
            letter-spacing: 1px;
        }

        .isi {
            padding: 25px;
        }

        .label {
            color: #64748b;
            font-size: 12px;
            margin-bottom: 5px;
        }

        .kode {
            background: #f1f5f9;
            border: 1px dashed #c49b42;
            border-radius: 8px;
            padding: 13px;
            text-align: center;
            font-weight: bold;
            font-size: 17px;
            color: #101f46;
            margin-bottom: 20px;
            overflow-wrap: anywhere;
        }

        .qr-area {
            text-align: center;
            padding: 10px 0 22px;
            margin-bottom: 15px;
            border-bottom: 1px dashed #cbd5e1;
        }

        .qr-area h3 {
            color: #101f46;
            font-size: 15px;
            margin: 0 0 12px;
        }

        #qrcode {
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 190px;
        }

        #qrcode img,
        #qrcode canvas {
            max-width: 190px;
            height: auto;
            padding: 8px;
            background: white;
            border: 1px solid #e2e8f0;
            border-radius: 8px;
        }

        .petunjuk-qr {
            color: #64748b;
            font-size: 11px;
            margin-top: 10px;
            line-height: 1.5;
        }

        .foto {
            width: 100%;
            max-height: 210px;
            object-fit: cover;
            border-radius: 9px;
            margin-bottom: 20px;
        }

        .detail {
            display: flex;
            justify-content: space-between;
            gap: 10px;
            padding: 11px 0;
            border-bottom: 1px solid #e5e7eb;
            font-size: 14px;
        }

        .detail span:first-child {
            color: #64748b;
        }

        .detail strong {
            text-align: right;
            color: #101f46;
        }

        .status {
            margin-top: 20px;
            padding: 12px;
            text-align: center;
            border-radius: 8px;
            background: #dcfce7;
            color: #166534;
            font-weight: bold;
            font-size: 13px;
        }

        .footer {
            background: #f8fafc;
            padding: 17px;
            text-align: center;
            color: #64748b;
            font-size: 11px;
            line-height: 1.6;
        }

        .tombol {
            display: flex;
            gap: 10px;
            margin-top: 20px;
        }

        .tombol a,
        .tombol button {
            flex: 1;
            border: none;
            border-radius: 8px;
            padding: 12px 8px;
            text-align: center;
            text-decoration: none;
            font-size: 13px;
            font-weight: bold;
            cursor: pointer;
        }

        .kembali {
            background: #e2e8f0;
            color: #172554;
        }

        .cetak {
            background: #101f46;
            color: white;
        }

        @media print {
            body {
                background: white;
                padding: 0;
            }

            .container {
                max-width: 100%;
            }

            .tiket {
                box-shadow: none;
                border: 1px solid #ccc;
            }

            .tombol {
                display: none;
            }
        }
    </style>
</head>

<body>

<div class="container">

    <div class="tiket">

        <div class="header">
            <h1>🅿️ PARKIRKU</h1>
            <p>BUKTI TIKET PARKIR</p>
        </div>

        <div class="isi">

            <div class="label">KODE TIKET</div>

            <div class="kode">
                <?= esc($kodeTiket ?: '-') ?>
            </div>

            <div class="qr-area">
                <h3>QR CODE TIKET PARKIR</h3>

                <div id="qrcode"></div>

                <div class="petunjuk-qr">
                    Tunjukkan QR Code ini kepada petugas saat kendaraan keluar.
                </div>
            </div>

            <?php if ($foto): ?>
                <img
                    src="<?= esc($foto) ?>"
                    class="foto"
                    alt="Foto kendaraan"
                >
            <?php endif; ?>

            <div class="detail">
                <span>Nomor Polisi</span>
                <strong><?= esc($tiket['nomor_polisi'] ?? '-') ?></strong>
            </div>

            <div class="detail">
                <span>Jenis Kendaraan</span>
                <strong><?= esc($tiket['jenis_kendaraan'] ?? '-') ?></strong>
            </div>

            <div class="detail">
                <span>Merk</span>
                <strong><?= esc($tiket['merk'] ?? '-') ?></strong>
            </div>

            <div class="detail">
                <span>Warna</span>
                <strong><?= esc($tiket['warna'] ?? '-') ?></strong>
            </div>

            <div class="detail">
                <span>Metode Masuk</span>
                <strong><?= esc($tiket['metode_masuk'] ?? '-') ?></strong>
            </div>

            <div class="detail">
                <span>Tanggal Masuk</span>
                <strong><?= esc($formatTanggal) ?></strong>
            </div>

            <div class="detail">
                <span>Waktu Masuk</span>
                <strong><?= esc($formatWaktu) ?></strong>
            </div>

            <div class="status">
                ● KENDARAAN SEDANG PARKIR
            </div>

        </div>

        <div class="footer">
            Harap simpan tiket ini sampai kendaraan keluar.<br>
            Terima kasih telah menggunakan layanan PARKIRKU.
        </div>

    </div>

    <div class="tombol">
        <a href="<?= site_url('petugas/masuk') ?>" class="kembali">
            ← Kembali
        </a>

        <button onclick="window.print()" class="cetak">
            🖨 Cetak Tiket
        </button>
    </div>

</div>

<script src="https://cdnjs.cloudflare.com/ajax/libs/qrcodejs/1.0.0/qrcode.min.js"></script>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const kodeTiket = <?= json_encode($kodeTiket) ?>;
    const tempatQR = document.getElementById('qrcode');

    if (kodeTiket && tempatQR && typeof QRCode !== 'undefined') {
        new QRCode(tempatQR, {
            text: kodeTiket,
            width: 180,
            height: 180,
            colorDark: '#101f46',
            colorLight: '#ffffff',
            correctLevel: QRCode.CorrectLevel.H
        });
    } else {
        tempatQR.textContent = 'QR Code gagal dimuat. Periksa koneksi internet.';
    }
});
</script>

</body>
</html>
