<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Riwayat Pesanan - CoffeCing</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background: #0f0f0f url("https://images.unsplash.com/photo-1509042239860-f550ce710b93?auto=format&fit=crop&w=1600&q=80")
                no-repeat center/cover;
            background-attachment: fixed;
            font-family: "Poppins", sans-serif;
            padding-bottom: 80px;
            color: #eee;
        }

        .wrapper {
            max-width: 1100px;
            margin: 50px auto;
        }

        .box {
            background: rgba(20, 20, 20, 0.6);
            padding: 35px;
            border-radius: 20px;
            backdrop-filter: blur(12px);
            border: 1px solid rgba(255,255,255,0.15);
            box-shadow: 0 8px 30px rgba(0,0,0,0.5);
        }

        h2 {
            color: #c8a96a;
            text-shadow: 0 2px 10px rgba(0,0,0,0.6);
        }

        /* GRID */
        .grid-orders {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(320px, 1fr));
            gap: 20px;
        }

        /* CARD ORDER */
        .order-card {
            background: rgba(255,255,255,0.1);
            border: 1px solid rgba(255,255,255,0.15);
            border-radius: 16px;
            padding: 20px;
            transition: .25s;
            box-shadow: 0 4px 14px rgba(0,0,0,0.25);
            height: 100%;
        }

        .order-card:hover {
            transform: translateY(-7px);
            box-shadow: 0 10px 25px rgba(0,0,0,0.4);
        }

        .product-item {
            display: flex;
            align-items: center;
            margin-bottom: 6px;
        }

        .product-item img {
            width: 48px;
            height: 48px;
            border-radius: 8px;
            object-fit: cover;
            margin-right: 10px;
        }

        /* BADGE */
        .badge-status {
            padding: 5px 12px;
            border-radius: 8px;
            color: white;
            font-weight: 600;
            font-size: .8rem;
        }

        .badge-diproses { background: #d4a373; }
        .badge-dikirim  { background: #8d6e63; }
        .badge-selesai  { background: #5d4037; }

        /* BUTTONS */
        .btn-repeat, .btn-struk, .btn-secondary {
            border-radius: 8px;
            padding: 6px 12px;
            font-size: .85rem;
        }

        .btn-repeat {
            background: #5d4037;
            color: #fff;
        }

        .btn-repeat:hover {
            background: #3e2723;
        }

        .btn-struk {
            background: #795548;
            color: #fff;
        }

        .btn-struk:hover {
            background: #4e342e;
        }

        .btn-secondary {
            background: #d7ccc8;
            color: #3e2723;
            border: none;
        }

        .btn-back {
            background: #c8a96a;
            color: #1b1b1b;
            border-radius: 10px;
            font-weight: 700;
            border: none;
            margin-top: 20px;
        }

        .btn-back:hover {
            background: #b69155;
            color: #fff;
        }
    </style>
</head>

<body>

<div class="wrapper">
    <div class="box">
        <h2 class="mb-4 fw-bold text-center">☕ Riwayat Pesanan Kamu</h2>

        <?php if (empty($orders)): ?>
            <p class="text-center text-white-50">
                Belum ada pesanan.
                <?php if(!get_cookie('guest_id')): ?>
                    <br>Kamu bisa mulai belanja sekarang!
                <?php endif; ?>
            </p>
        <?php else: ?>
        <div class="grid-orders">
            <?php foreach ($orders as $order): ?>
                <div class="order-card">

                    <div class="d-flex justify-content-between mb-2">
                        <strong>#<?= esc($order['id']) ?></strong>
                        <small><?= date('d M Y H:i', strtotime($order['created_at'])) ?></small>
                    </div>

                    <div class="mb-2">
                        <strong>Status:</strong>
                        <span class="badge-status 
                            <?= $order['status'] == 'diproses' ? 'badge-diproses' : '' ?>
                            <?= $order['status'] == 'dikirim' ? 'badge-dikirim' : '' ?>
                            <?= $order['status'] == 'selesai' ? 'badge-selesai' : '' ?>">
                            <?= ucfirst($order['status']) ?>
                        </span>
                    </div>

                    <div class="mb-2">
                        <strong>Pembayaran:</strong> <?= esc($order['payment_method'] ?? '-') ?>
                    </div>

                    <div class="mb-2">
                        <strong>Produk:</strong>
                        <?php foreach ($order['items'] as $item): ?>
                            <div class="product-item">
                                <?php if (!empty($item['image'])): ?>
                                    <img src="<?= base_url('uploads/' . $item['image']) ?>" alt="<?= esc($item['product_name']) ?>">
                                <?php endif; ?>
                                <?= esc($item['product_name']) ?> (x<?= esc($item['qty']) ?>)
                            </div>
                        <?php endforeach; ?>
                    </div>

                    <div class="fw-bold mb-3">
                        Total: Rp <?= number_format($order['total'], 0, ',', '.') ?>
                    </div>

                    <div class="d-flex gap-2 flex-wrap">
                        <a href="<?= base_url('/orders/repeat/' . $order['id']) ?>" class="btn btn-repeat btn-sm">Beli Lagi</a>
                        <a href="<?= base_url('/struk/' . $order['id']) ?>" class="btn btn-struk btn-sm">Struk</a>

                        <?php if ($order['status'] === 'selesai'): ?>
                        <a href="<?= base_url('/testimoni/create/' . $order['id']) ?>" class="btn btn-secondary btn-sm">
                            Testimoni
                        </a>
                        <?php endif; ?>
                    </div>

                </div>
            <?php endforeach; ?>
        </div>
        <?php endif; ?>

        <a href="<?= base_url('/produk') ?>" class="btn btn-back w-100">
            ← Kembali ke Produk
        </a>
    </div>
</div>

</body>
</html>
