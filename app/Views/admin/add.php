<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Tambah Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background: linear-gradient(to right, #28a745, #006400);
            font-family: 'Segoe UI', sans-serif;
            color: #fff;
        }
        .form-box {
            background: #fff;
            color: #333;
            border-radius: 15px;
            padding: 30px;
            margin-top: 50px;
            box-shadow: 0 4px 10px rgba(0,0,0,0.2);
        }
        h3 {
            color: #28a745;
            font-weight: bold;
        }
        label {
            font-weight: 600;
        }
    </style>
</head>
<body>

<div class="container d-flex justify-content-center">
    <div class="col-md-6 form-box">
        <h3 class="mb-4 text-center">Tambah Admin Baru</h3>

        <?php if (session()->getFlashdata('success')): ?>
            <div class="alert alert-success"><?= session()->getFlashdata('success') ?></div>
        <?php elseif (session()->getFlashdata('error')): ?>
            <div class="alert alert-danger"><?= session()->getFlashdata('error') ?></div>
        <?php endif; ?>

        <form method="post" action="<?= base_url('/admin-auth/store') ?>" enctype="multipart/form-data">
            <?= csrf_field(); ?>

            <div class="mb-3">
                <label>Username</label>
                <input type="text" name="username" class="form-control" required>
            </div>

            <div class="mb-3">
                <label>Email</label>
                <input type="email" name="email" class="form-control" required>
            </div>

            <div class="mb-3">
                <label>Password</label>
                <input type="password" name="password" class="form-control" required>
            </div>

            <div class="mb-3">
                <label>Foto Profil (opsional)</label>
                <input type="file" name="profile_picture" class="form-control">
            </div>

            <button type="submit" class="btn btn-success w-100">Simpan Admin</button>
        </form>

        <div class="text-center mt-3">
            <a href="<?= base_url('/admin/manage') ?>" class="btn btn-light">← Kembali</a>
        </div>
    </div>
</div>

</body>
</html>