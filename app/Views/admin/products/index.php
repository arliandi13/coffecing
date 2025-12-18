<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Kelola Produk - Admin</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

  <style>
    body {
      background: #0d0d0d;
      color: #eee;
      font-family: "Poppins", sans-serif;
    }

    h2 {
      color: #d1b07c;
      font-weight: 700;
      letter-spacing: 1px;
    }

    /* Add Button */
    .btn-add {
      background: linear-gradient(135deg, #d1b07c, #a8834e);
      color: #0f0f0f;
      border: none;
      padding: 10px 18px;
      font-weight: 600;
      border-radius: 10px;
      transition: .2s;
    }
    .btn-add:hover {
      opacity: 0.85;
    }

    /* Grid Layout */
    .product-grid {
      display: grid;
      grid-template-columns: repeat(auto-fill, minmax(260px, 1fr));
      gap: 25px;
      margin-top: 25px;
    }

    /* Product Card */
    .product-card {
      background: #141414;
      border-radius: 14px;
      padding: 18px;
      border: 1px solid rgba(209,176,124,0.15);
      box-shadow: 0 0 10px rgba(0,0,0,0.5);
      transition: 0.25s ease;
    }

    .product-card:hover {
      transform: translateY(-6px);
      box-shadow: 0 8px 20px rgba(0,0,0,0.6);
      border-color: rgba(209,176,124,0.4);
    }

    .product-img {
      height: 180px;
      width: 100%;
      border-radius: 12px;
      object-fit: cover;
      box-shadow: 0 2px 12px rgba(0,0,0,0.5);
    }

    .product-name {
      margin-top: 12px;
      font-size: 1.1rem;
      font-weight: 600;
      color: #d1b07c;
    }

    .product-price {
      color: #cfcfcf;
      font-size: .95rem;
      margin-bottom: 10px;
    }

    /* Buttons */
    .btn-edit {
      background: #a8834e !important;
      border: none;
      color: #0f0f0f !important;
      font-weight: 600;
      border-radius: 8px;
      padding: 6px 12px;
    }

    .btn-delete {
      background: #b33a3a !important;
      border: none;
      font-weight: 600;
      border-radius: 8px;
      padding: 6px 12px;
    }

    /* Back Button */
    .btn-back {
      background: transparent;
      border: 1px solid #d1b07c;
      color: #d1b07c;
      padding: 8px 20px;
      font-weight: 600;
      border-radius: 10px;
      transition: .2s;
    }

    .btn-back:hover {
      background: #d1b07c;
      color: #0f0f0f;
    }

  </style>
</head>
<body>

<div class="container py-5">

  <h2 class="mb-4">Kelola Produk</h2>

  <a href="<?= base_url('/admin/products/create') ?>" class="btn-add">+ Tambah Produk</a>

  <?php if (session()->getFlashdata('success')): ?>
      <div class="alert alert-success mt-3"><?= session()->getFlashdata('success') ?></div>
  <?php endif; ?>

  <?php if (session()->getFlashdata('error')): ?>
      <div class="alert alert-danger mt-3"><?= session()->getFlashdata('error') ?></div>
  <?php endif; ?>

  <!-- Produk Grid -->
  <div class="product-grid">
    <?php foreach ($products as $p): ?>
    <div class="product-card">
      <img src="<?= base_url('uploads/' . $p['image']) ?>" class="product-img">

      <div class="product-name"><?= esc($p['name']) ?></div>
      <div class="product-price">Rp <?= number_format($p['price']) ?></div>

      <div class="d-flex gap-2 mt-2">
        <a href="<?= base_url('/admin/products/edit/' . $p['id']) ?>" class="btn-edit btn-sm">Edit</a>
        <a href="<?= base_url('/admin/products/delete/' . $p['id']) ?>"
           onclick="return confirm('Yakin hapus?')"
           class="btn-delete btn-sm">Hapus</a>
      </div>
    </div>
    <?php endforeach; ?>
  </div>

  <div class="mt-4">
    <a href="<?= base_url('/admin/dashboard') ?>" class="btn-back">← Kembali ke Beranda</a>
  </div>

</div>

</body>
</html>
