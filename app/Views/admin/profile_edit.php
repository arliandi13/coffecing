<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title> Profil Admin</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body {
      background: linear-gradient(to right, #28a745, #006400);
      font-family: 'Segoe UI', sans-serif;
    }
    .profile-box {
      background: #fff;
      border-radius: 15px;
      padding: 30px;
      box-shadow: 0 4px 12px rgba(0, 0, 0, 0.2);
    }
    .profile-pic {
      width: 120px;
      height: 120px;
      object-fit: cover;
      border-radius: 50%;
      border: 4px solid #28a745;
      margin-bottom: 15px;
    }
  </style>
</head>
<body>
<div class="container py-5">
  <div class="row justify-content-center">
    <div class="col-md-7">
      <div class="profile-box text-center">
        <h3 class="mb-4 fw-bold text-success">Profil saya</h3>

        <!-- ✅ Flashdata -->
        <?php if (session()->getFlashdata('success')): ?>
          <div class="alert alert-success alert-dismissible fade show" role="alert">
            <?= session()->getFlashdata('success') ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
          </div>
        <?php endif; ?>

        <!-- ✅ Gambar profil -->
        <?php if (!empty($admin['profile_picture'])): ?>
          <img src="<?= base_url('uploads/admins/' . $admin['profile_picture']) ?>" class="profile-pic" alt="Foto Profil">
        <?php else: ?>
          <img src="<?= base_url('default.png') ?>" class="profile-pic" alt="Foto Default">
        <?php endif; ?>

        <!-- ✅ Form Edit Profil -->
        <form method="post" action="<?= base_url('/admin/update') ?>" enctype="multipart/form-data">
          <?= csrf_field(); ?>

          <div class="mb-3 text-start">
            <label>Nama</label>
            <input type="text" name="username" class="form-control" value="<?= esc($admin['username']) ?>" required>
          </div>

          <div class="mb-3 text-start">
            <label>Email</label>
            <input type="email" name="email" class="form-control" value="<?= esc($admin['email']) ?>" required>
          </div>

          <div class="mb-3 text-start">
            <label>Password Baru (opsional)</label>
            <input type="password" name="password" class="form-control" placeholder="Kosongkan jika tidak ingin diubah">
          </div>

          <div class="mb-3 text-start">
            <label>Foto Profil</label>
            <input type="file" name="profile_picture" class="form-control">
          </div>

          <button type="submit" class="btn btn-success w-100">Update Profil</button>
        </form>

        <a href="<?= base_url('/admin/dashboard') ?>" class="btn btn-light mt-3">← Kembali</a>
      </div>
    </div>
  </div>
</div>

<!-- Bootstrap JS untuk alert -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
