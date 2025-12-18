<!DOCTYPE html>
<html>
<head>
    <title>Struk Pemesanan</title>
    <style>
        body {
            font-family: "Courier New", monospace;
            padding: 20px;
            background: #f5f5f5;
        }
        .receipt {
            width: 300px;
            background: #fff;
            padding: 15px;
            margin: auto;
            border: 1px dashed #000;
        }
        .title {
            text-align: center;
            font-size: 18px;
            font-weight: bold;
        }
        .line {
            border-bottom: 1px dashed #000;
            margin: 10px 0;
        }
        table {
            width: 100%;
            font-size: 14px;
        }
        .total {
            font-weight: bold;
            font-size: 16px;
        }
        .btn-back, .btn-print {
            margin-top: 15px;
            display: block;
            width: 300px;
            text-align: center;
            padding: 10px;
            background: #28a745;
            color: #fff;
            text-decoration: none;
            border-radius: 5px;
            font-weight: bold;
            margin-left: auto;
            margin-right: auto;
        }
        .btn-print {
            background: #007bff;
        }
        .btn-print:hover {
            background: #0056b3;
        }
        .btn-back:hover {
            background: #1f7a34;
        }
    </style>
</head>
<body>

<div class="receipt">

    <div class="title">STRUK PEMESANAN</div>
    <div class="line"></div>

    <p>Pembeli : <?= esc($customer['name']) ?></p>
    <p>No HP   : <?= esc($customer['phone']) ?></p>
    <p>ID Order: <?= $order['id'] ?></p>
    <p>Tanggal : <?= $order['created_at'] ?></p>
    <p>Metode  : <?= $order['payment_method'] ?: '-' ?></p>
    <p>Status  : <?= $order['status'] ?></p>

    <div class="line"></div>

    <table>
        <?php foreach ($items as $item): ?>
        <tr>
            <td><?= $item['name'] ?> x<?= $item['qty'] ?></td>
            <td style="text-align: right;">Rp <?= number_format($item['price'] * $item['qty'], 0, ',', '.') ?></td>
        </tr>
        <?php endforeach; ?>
    </table>

    <div class="line"></div>

    <p class="total">TOTAL : Rp <?= number_format($order['total'], 0, ',', '.') ?></p>

    <div class="line"></div>

    <p style="text-align:center; font-size: 12px;">Terima kasih, Enjoy your days!</p>
</div>

<a href="<?= base_url('/') ?>" class="btn-back">Kembali</a>

<a href="#" onclick="window.print();" class="btn-print">Print Struk</a>

</body>
</html>
