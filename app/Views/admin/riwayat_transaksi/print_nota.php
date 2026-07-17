<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <?php
    $transaksi = $transaksi ?? [
        'kode_transaksi' => '',
        'nama_lengkap' => '',
        'created_at' => date('Y-m-d H:i:s'),
        'shift' => '1',
        'total' => 0,
        'bayar' => 0,
        'kembalian' => 0,
    ];
    $detail_transaksi = $detail_transaksi ?? [];
    ?>
    <title>Nota - <?= $transaksi['kode_transaksi'] ?></title>
    <style>
        @media print {
            @page {
                size: portrait;
                margin: 0;
            }
            body {
                margin: 0;
                width: 100%;
                padding: 5px;
                font-family: sans-serif;
                font-size: 10px;
            }
        }
        body {
            font-family: sans-serif;
            font-size: 10px;
            width: 58mm;
            margin: 0 auto;
            padding: 2mm;
        }
        .header {
            text-align: center;
            border-bottom: 1px dashed #000;
            padding-bottom: 10px;
            margin-bottom: 10px;
        }
        .store-name {
            font-weight: bold;
            font-size: 14px;
        }
        .transaction-info {
            margin-bottom: 10px;
        }
        .items {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 10px;
        }
        .items td {
            padding: 3px 0;
            border-bottom: 1px dashed #eee;
        }
        .items .item-name {
            width: 60%;
        }
        .items .item-price {
            width: 40%;
            text-align: right;
        }
        .total-section {
            border-top: 1px dashed #000;
            padding-top: 10px;
            margin-top: 10px;
        }
        .total-row {
            display: flex;
            justify-content: space-between;
            margin-bottom: 3px;
        }
        .footer {
            text-align: center;
            margin-top: 20px;
            border-top: 1px dashed #000;
            padding-top: 10px;
        }
    </style>
</head>
<body onload="window.print()">
    <div class="header">
        <div class="store-name">🛒 JIMBO MART</div>
        <div>Jl. Bukit Jimbaran No. 23</div>
        <div>Telp: 0857-9235-8465</div>
    </div>

    <div class="transaction-info">
        <div>No: <?= $transaksi['kode_transaksi'] ?></div>
        <div>Kasir: <?= $transaksi['nama_lengkap'] ?></div>
        <div>Tanggal: <?= date('d/m/Y H:i', strtotime($transaksi['created_at'])) ?></div>
        <div>Shift: <?= $transaksi['shift'] == '1' ? 'Shift 1' : 'Shift 2' ?></div>
    </div>

    <table class="items">
        <?php foreach($detail_transaksi as $dt): ?>
        <tr>
            <td class="item-name">
                <?= $dt['nama_produk'] ?><br>
                <small><?= $dt['qty'] ?> x Rp <?= number_format($dt['harga'], 0, ',', '.') ?></small>
            </td>
            <td class="item-price">Rp <?= number_format($dt['subtotal'], 0, ',', '.') ?></td>
        </tr>
        <?php endforeach; ?>
    </table>

    <div class="total-section">
        <div class="total-row">
            <span>Total:</span>
            <span>Rp <?= number_format($transaksi['total'], 0, ',', '.') ?></span>
        </div>
        <div class="total-row">
            <span>Bayar:</span>
            <span>Rp <?= number_format($transaksi['bayar'], 0, ',', '.') ?></span>
        </div>
        <div class="total-row">
            <span>Kembali:</span>
            <span>Rp <?= number_format($transaksi['kembalian'], 0, ',', '.') ?></span>
        </div>
    </div>

    <div class="footer">
        <div>Terima kasih atas kunjungannya</div>
        <div>*** Barang yang sudah dibeli tidak dapat ditukar ***</div>
    </div>

    <script>
        // Auto print dan close setelah print
        window.onafterprint = function() {
            setTimeout(function() {
                window.close();
            }, 500);
        };
    </script>
</body>
</html>