<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Tulis Testimoni</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background: linear-gradient(to bottom, #28a745, #006400);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #fff;
        }

        .testimoni-box {
            background: #fff;
            color: #000;
            padding: 30px;
            border-radius: 12px;
            width: 100%;
            max-width: 600px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.2);
        }

        .star-rating {
            direction: rtl;
            font-size: 2rem;
            unicode-bidi: bidi-override;
            display: flex;
            justify-content: center;
            gap: 6px;
        }
        .star-rating input { display: none; }

        .star-rating label {
            color: #ccc;
            cursor: pointer;
            transition: color 0.3s;
        }

        .star-rating input:checked ~ label,
        .star-rating label:hover,
        .star-rating label:hover ~ label {
            color: #f8b400;
        }
    </style>
</head>

<body>

<div class="testimoni-box">
    <h3 class="mb-4 text-center fw-bold text-success">Tulis Testimoni</h3>

    <form method="post" action="<?= base_url('/testimoni/save') ?>">
        <?= csrf_field(); ?>

        <input type="hidden" name="order_id" value="<?= $order_id ?>">

        <!-- NAMA -->
        <div class="mb-3">
            <label>Nama Anda</label>
            <input type="text" name="nama" class="form-control" required placeholder="Masukkan nama Anda">
        </div>

        <!-- NOMOR TELEPON -->
        <div class="mb-3">
            <label>Nomor Telepon</label>
            <input type="text" name="telepon" class="form-control" required placeholder="08xxxxxxxxxx">
        </div>

        <!-- KOMENTAR -->
        <div class="mb-3">
            <label>Komentar</label>
            <textarea name="komentar" class="form-control" rows="4" required></textarea>
        </div>

        <!-- RATING -->
        <div class="mb-4 text-center">
            <label class="form-label">Rating</label>
            <div class="star-rating">
                <?php for ($i = 5; $i >= 1; $i--): ?>
                    <input type="radio" name="rating" id="star<?= $i ?>" value="<?= $i ?>" required>
                    <label for="star<?= $i ?>">★</label>
                <?php endfor; ?>
            </div>
        </div>

        <div class="d-flex justify-content-between">
            <a href="<?= base_url('/') ?>" class="btn btn-light">← Kembali</a>
            <button type="submit" class="btn btn-success">Kirim</button>
        </div>

    </form>
</div>

</body>
</html>
