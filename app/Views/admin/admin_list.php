<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Kelola Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background: linear-gradient(to right, #28a745, #006400);
            font-family: 'Segoe UI', sans-serif;
            color: #fff;
        }
        .admin-box {
            background: #fff;
            color: #333;
            padding: 30px;
            border-radius: 15px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.2);
        }
        .table img {
            object-fit: cover;
            height: 50px;
            width: 50px;
        }
    </style>
</head>
<body>
<div class="container py-5">
    <div class="admin-box">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h3 class="fw-bold text-success">Kelola Admin</h3>
            <a href="<?= base_url('/admin/add') ?>" class="btn btn-success">+ Tambah Admin</a>
        </div>

        <?php if(session()->getFlashdata('success')): ?>
            <div class="alert alert-success"><?= session()->getFlashdata('success') ?></div>
        <?php endif; ?>

        <div class="table-responsive">
            <table class="table table-bordered table-hover align-middle">
                <thead class="table-success text-center">
                    <tr>
                        <th>Foto</th>
                        <th>Username</th>
                        <th>Email</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody class="text-center">
                    <?php foreach($admins as $admin): ?>
                    <tr>
                        <td>
                            <?php if ($admin['profile_picture']): ?>
                                <img src="<?= base_url('uploads/admins/' . $admin['profile_picture']) ?>" class="rounded-circle">
                            <?php else: ?>
                                <span class="text-muted">-</span>
                            <?php endif; ?>
                        </td>
                        <td><?= esc($admin['username']) ?></td>
                        <td><?= esc($admin['email']) ?></td>
                        <td>
                            <a href="<?= base_url('/admin/manage/delete/' . $admin['id']) ?>" class="btn btn-danger btn-sm" onclick="return confirm('Yakin ingin menghapus admin ini?')">Hapus</a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>

        <a href="<?= base_url('/admin/dashboard') ?>" class="btn btn-light mt-4">← Kembali ke Dashboard</a>
    </div>
</div>
</body>
</html>
