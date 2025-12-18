<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Testimoni Pelanggan</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background: linear-gradient(to bottom, #28a745, #006400);
            color: #fff;
        }
        .card {
            border: none;
            border-radius: 12px;
            box-shadow: 0 6px 12px rgba(0,0,0,0.2);
        }
        .card-body {
            background: #fff;
            color: #333;
        }
        .rating {
            color: #ffc107;
            font-weight: bold;
        }
    </style>
</head>
<body>

<div class="container py-5">
    <h2 class="mb-4 text-center fw-bold text-white">Testimoni Pelanggan</h2>

    <?php if (empty($testimoni)): ?>
        <p class="text-center text-light">Belum ada testimoni.</p>
    <?php else: ?>
        <div class="row row-cols-1 row-cols-md-2 g-4">
            <?php foreach ($testimoni as $t): ?>
                <div class="col">
                    <div class="card">
                        <div class="card-body">
                            <h5 class="card-title">
                                Rating:
                                <span class="rating">
                                    <?= str_repeat('★', $t['rating']) ?>
                                </span>
                            </h5>

                            <p class="card-text"><?= esc($t['komentar']) ?></p>

                            <p class="card-text">
                                <small class="text-muted">
                                    Ditulis pada:
                                    <?= date('d M Y H:i', strtotime($t['created_at'])) ?>
                                </small>
                            </p>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>

    <div class="text-center mt-4">
        <a href="<?= base_url('/') ?>" class="btn btn-light">
            ← Kembali ke Halaman Utama
        </a>
    </div>
</div>

</body>
</html>
