<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Kritik & Saran Pengguna</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background: linear-gradient(to bottom, #28a745, #006400);
            font-family: 'Segoe UI', sans-serif;
            color: #fff;
        }
        .container-box {
            background: #fff;
            color: #333;
            border-radius: 15px;
            padding: 30px;
            box-shadow: 0 6px 20px rgba(0,0,0,0.3);
        }
        table thead {
            background-color: #28a745;
            color: white;
        }
        .table td, .table th {
            vertical-align: middle;
        }
        .btn-back {
            background: #ffffff;
            color: #28a745;
            border: none;
            font-weight: bold;
        }
        .btn-back:hover {
            background: #e2e2e2;
        }
    </style>
</head>
<body>

<div class="container py-5">
    <div class="container-box">
        <h3 class="mb-4 fw-bold text-success">Kritik & Saran Pengguna</h3>

        <?php if (session()->getFlashdata('success')): ?>
            <div class="alert alert-success"><?= session()->getFlashdata('success') ?></div>
        <?php endif; ?>

        <?php if (empty($feedback)): ?>
            <p class="text-muted">Belum ada pesan dari pengguna.</p>
        <?php else: ?>
            <div class="table-responsive">
                <table class="table table-bordered align-middle">
                    <thead>
                        <tr>
                            <th>Nama</th>
                            <th>Email</th>
                            <th>Pesan</th>
                            <th>Dikirim Pada</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($feedback as $f): ?>
                            <tr>
                                <td><?= esc($f['name']) ?></td>
                                <td><?= esc($f['email']) ?></td>
                                <td><?= esc($f['message']) ?></td>
                                <td><?= date('d M Y H:i', strtotime($f['created_at'])) ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>

        <div class="text-end mt-4">
            <a href="<?= base_url('/admin/dashboard') ?>" class="btn btn-back">← Kembali ke Dashboard</a>
        </div>
    </div>
</div>

</body>
</html>
