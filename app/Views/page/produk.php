<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Produk Unggulan</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&family=Inter:wght@400;600&display=swap" rel="stylesheet">

    <style>

        /* ==============================
           BACKGROUND COFFEE SHOP
        =============================== */
        body {
            font-family: "Poppins", sans-serif;
            background-image: url("<?= base_url('uploads/dasb.jpg') ?>");
            background-size: cover;
            background-position: center;
            background-attachment: fixed;
            margin: 0;
            padding: 0;
        }

        .section-bg {
            background: rgba(35, 24, 13, 0.7); /* brown dark */
            border-radius: 22px;
            padding: 40px;
            box-shadow: 0 4px 25px rgba(0,0,0,0.3);
            backdrop-filter: blur(6px);
        }

        .page-title {
            font-weight: 700;
            color: #f8f3e9; /* cream */
            margin-bottom: 5px;
            text-transform: uppercase;
            letter-spacing: 2px;
        }

        .page-sub {
            font-size: 0.95rem;
            color: #f1e8d5; /* soft cream */
        }

        /* ==============================
           KARTU PRODUK (COFFEE STYLE)
        =============================== */
        .menu-card {
            background: rgba(255, 248, 240, 0.92); /* cream latte */
            border-radius: 18px;
            padding: 26px;
            display: flex;
            align-items: center;
            gap: 30px;
            min-height: 210px;
            margin-bottom: 35px;
            transition: .25s ease;
            border: 1px solid rgba(121, 85, 72,0.4);
            box-shadow: 0 3px 14px rgba(0,0,0,0.12);
        }

        .menu-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 12px 28px rgba(0,0,0,0.2);
        }

        .menu-img {
            width: 155px;
            height: 155px;
            border-radius: 14px;
            object-fit: cover;
            box-shadow: 0 6px 18px rgba(0,0,0,0.25);
            flex-shrink: 0;
            transition: .25s ease;
        }

        .menu-card:hover .menu-img {
            transform: scale(1.05);
        }

        .menu-title {
            font-size: 1.05rem;
            font-weight: 700;
            letter-spacing: 1px;
            color: #3e2723; /* dark coffee */
            margin-bottom: 8px;
            text-transform: uppercase;
        }

        .menu-desc {
            font-size: .93rem;
            color: #5d4037; /* milky brown */
            line-height: 1.55;
            margin-bottom: 10px;
        }

        .menu-price {
            font-size: 1rem;
            font-weight: 700;
            color: #3e2723;
            margin-bottom: 16px;
        }

        .btn-add {
            background: linear-gradient(135deg, #5d3c27, #3e2618);
            color: #fff;
            border-radius: 45px;
            padding: 10px 26px;
            border: none;
            font-weight: 600;
            letter-spacing: .5px;
            box-shadow: 0 4px 14px rgba(0,0,0,0.20);
            transition: .22s;
        }

        .btn-add:hover {
            background: linear-gradient(135deg, #3e2618, #2b1a11);
            transform: scale(1.05);
        }

        /* ==============================
           RESPONSIVE
        =============================== */
        @media (max-width: 768px) {
            .menu-card {
                flex-direction: column;
                text-align: center;
                padding: 22px;
            }

            .menu-img {
                width: 140px;
                height: 140px;
            }
        }
    </style>
</head>
<body>

<div class="bg-layer">
<div class="container">

    <div class="section-bg">

        <h2 class="text-center page-title">Produk Unggulan</h2>
        <p class="text-center page-sub mb-4">
            Racikan kopi terbaik buat hari lo lebih hidup.
        </p>

        <div class="row">

            <?php foreach ($products as $p): ?>

            <div class="col-md-6">
                <div class="menu-card">

                    <img src="<?= base_url('uploads/' . $p['image']) ?>" class="menu-img">

                    <div style="flex:1;">
                        <div class="menu-title"><?= esc($p['name']) ?></div>

                        <div class="menu-desc">
                            <?= nl2br(esc($p['description'])) ?>
                        </div>

                        <div class="menu-price">
                            Rp <?= number_format($p['price'], 0, ',', '.') ?>
                        </div>

                        <a href="<?= base_url('/cart/add/' . $p['id']) ?>" class="btn-add">Order</a>
                    </div>

                </div>
            </div>

            <?php endforeach; ?>

        </div>

    </div>
</div>
</div>

</body>
</html>
