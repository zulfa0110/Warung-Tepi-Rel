<?php
require_once 'config.php';

$id = intval($_GET['id'] ?? 0);

if (!$id) {
    echo "ID transaksi tidak valid!";
    exit;
}

// Get transaction
$trxQuery = mysqli_query($conn, "SELECT t.*, u.nama_lengkap as kasir FROM transaksi t LEFT JOIN users u ON t.user_id = u.id WHERE t.id = $id");
$trx = mysqli_fetch_assoc($trxQuery);

if (!$trx) {
    echo "Transaksi tidak ditemukan!";
    exit;
}

// Get details
$details = mysqli_query($conn, "SELECT * FROM detail_transaksi WHERE transaksi_id = $id");

// Get settings
$settings = getPengaturan();
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Struk - <?= $trx['kode_transaksi'] ?></title>
    <link rel="preconnect" href="[fonts.googleapis.com](https://fonts.googleapis.com)">
    <link href="[fonts.googleapis.com](https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap)"
        rel="stylesheet">
    <style>
    * {
        margin: 0;
        padding: 0;
        box-sizing: border-box;
    }

    body {
        font-family: 'Courier New', monospace;
        background: #f0f0f0;
        padding: 20px;
    }

    .struk {
        width: 80mm;
        max-width: 320px;
        margin: 0 auto;
        background: white;
        padding: 20px;
        box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
    }

    .struk-header {
        text-align: center;
        padding-bottom: 15px;
        border-bottom: 1px dashed #333;
        margin-bottom: 15px;
    }

    .struk-header h1 {
        font-size: 18px;
        font-weight: bold;
        margin-bottom: 5px;
    }

    .struk-header p {
        font-size: 10px;
        color: #666;
    }

    .struk-info {
        font-size: 11px;
        border-bottom: 1px dashed #333;
        padding-bottom: 10px;
        margin-bottom: 10px;
    }

    .struk-info .row {
        display: flex;
        justify-content: space-between;
        margin-bottom: 3px;
    }

    .struk-items {
        border-bottom: 1px dashed #333;
        padding-bottom: 10px;
        margin-bottom: 10px;
    }

    .struk-item {
        margin-bottom: 8px;
        font-size: 11px;
    }

    .struk-item .item-name {
        font-weight: bold;
    }

    .struk-item .item-detail {
        display: flex;
        justify-content: space-between;
        padding-left: 10px;
    }

    .struk-total {
        border-bottom: 1px dashed #333;
        padding-bottom: 10px;
        margin-bottom: 10px;
        font-size: 11px;
    }

    .struk-total .row {
        display: flex;
        justify-content: space-between;
        margin-bottom: 3px;
    }

    .struk-total .grand-total {
        font-weight: bold;
        font-size: 14px;
        border-top: 1px solid #333;
        padding-top: 5px;
        margin-top: 5px;
    }

    .struk-footer {
        text-align: center;
        font-size: 11px;
        padding-top: 10px;
    }

    .btn-print {
        display: block;
        width: 80mm;
        max-width: 320px;
        margin: 20px auto;
        padding: 12px;
        background: #6366f1;
        color: white;
        border: none;
        border-radius: 8px;
        font-size: 16px;
        cursor: pointer;
        font-family: 'Inter', sans-serif;
    }

    .btn-print:hover {
        background: #4f46e5;
    }

    @media print {
        body {
            background: white;
            padding: 0;
        }

        .struk {
            box-shadow: none;
            width: 80mm;
            padding: 5mm;
        }

        .btn-print {
            display: none;
        }
    }
    </style>
</head>

<body>
    <div class="struk">
        <div class="struk-header">
            <h1><?= $settings['nama_cafe'] ?></h1>
            <p><?= $settings['alamat'] ?></p>
            <p>Telp: <?= $settings['telepon'] ?></p>
        </div>

        <div class="struk-info">
            <div class="row">
                <span>No</span>
                <span><?= $trx['kode_transaksi'] ?></span>
            </div>
            <div class="row">
                <span>Tanggal</span>
                <span><?= date('d/m/Y H:i', strtotime($trx['tanggal'])) ?></span>
            </div>
            <div class="row">
                <span>Kasir</span>
                <span><?= $trx['kasir'] ?></span>
            </div>
            <div class="row">
                <span>Pelanggan</span>
                <span><?= $trx['nama_pelanggan'] ?></span>
            </div>
        </div>

        <div class="struk-items">
            <?php while ($item = mysqli_fetch_assoc($details)): ?>
            <div class="struk-item">
                <div class="item-name"><?= $item['nama_menu'] ?></div>
                <div class="item-detail">
                    <span><?= $item['jumlah'] ?> x <?= number_format($item['harga'], 0, ',', '.') ?></span>
                    <span><?= number_format($item['subtotal'], 0, ',', '.') ?></span>
                </div>
            </div>
            <?php endwhile; ?>
        </div>

        <div class="struk-total">
            <div class="row grand-total">
                <span>TOTAL</span>
                <span>Rp <?= number_format($trx['total'], 0, ',', '.') ?></span>
            </div>
            <div class="row">
                <span>Bayar</span>
                <span>Rp <?= number_format($trx['bayar'], 0, ',', '.') ?></span>
            </div>
            <div class="row">
                <span>Kembalian</span>
                <span>Rp <?= number_format($trx['kembalian'], 0, ',', '.') ?></span>
            </div>
        </div>

        <div class="struk-footer">
            <p><?= $settings['footer_struk'] ?></p>
        </div>
    </div>

    <button class="btn-print" onclick="window.print()">
        🖨️ Cetak Struk
    </button>
</body>

</html>