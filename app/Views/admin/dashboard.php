<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Dashboard Admin - UMKM Store</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body {
      background: linear-gradient(to bottom, #28a745, #006400);
      color: #fff;
    }
    .navbar-nav .nav-link.active {
      font-weight: bold;
      background-color: #ccc;
      border-radius: 5px;
      padding: 6px 12px;
    }
    
    .summary-box {
        background: #fff;
        color: #28a745;
        border-radius: 10px;
        padding: 20px;
        text-align: center;
        box-shadow: 0 4px 12px rgba(0,0,0,0.15);
        border: 1px solid rgba(0,0,0,0.05);
    }

    .summary-box h4 {
      font-weight: 600;
    }
    .summary-box .count {
      font-size: 2rem;
      font-weight: bold;
    }
    .card-table {
      background: #fff;
      border-radius: 12px;
      box-shadow: 0 4px 10px rgba(0,0,0,0.2);
    }
    .status-badge {
      padding: 5px 10px;
      border-radius: 5px;
      font-weight: bold;
      text-transform: capitalize;
    }
    .status-diproses { background-color: #f39c12; color: #fff; }
    .status-dikirim  { background-color: #2980b9; color: #fff; }
    .status-selesai  { background-color: #27ae60; color: #fff; }
    .btn-status {
      background-color: #34495e;
      color: #fff;
      border: none;
      padding: 6px 12px;
    }
    .btn-status:hover {
      background-color: #2c3e50;
    }
  </style>
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-light bg-white border-bottom shadow-sm">
  <div class="container-fluid d-flex align-items-center justify-content-between">

    <!-- KIRI: Foto + Nama + Brand -->
    <div class="d-flex align-items-center">

      <!-- ✅ Link dibungkus ke halaman profile -->
      <a href="<?= base_url('/admin/profile') ?>" class="d-flex align-items-center text-decoration-none me-3">
        <?php if (!empty(session('profile_picture'))): ?>
          <img src="<?= base_url('uploads/admins/' . session('profile_picture')) ?>" 
               alt="Foto Admin" class="rounded-circle me-2"
               style="width: 35px; height: 35px; object-fit: cover;">
        <?php else: ?>
          <div class="rounded-circle bg-success text-white d-flex justify-content-center align-items-center me-2"
               style="width: 35px; height: 35px;">
            <?= strtoupper(substr(session('username'), 0, 1)) ?>
          </div>
        <?php endif; ?>
        <span class="text-dark fw-semibold"><?= esc(session('username')) ?></span>
      </a>

      <!-- Brand -->
      <a class="navbar-brand fw-bold text-success" href="<?= base_url('/') ?>">UMKM Store</a>
    </div>

    <!-- KANAN: Menu Navigasi + Logout -->
    <div class="d-flex align-items-center">
      <ul class="navbar-nav flex-row gap-3 me-3">
        <li class="nav-item"><a class="nav-link" href="<?= base_url('/admin/dashboard') ?>">Beranda</a></li>
        <li class="nav-item"><a class="nav-link" href="<?= base_url('/admin/products') ?>">Kelola Produk</a></li>
        <li class="nav-item"><a class="nav-link" href="<?= base_url('/admin/manage') ?>">Kelola Admin</a></li>
        <li class="nav-item"><a class="nav-link" href="<?= base_url('/admin/feedback') ?>">Kritik & Saran</a></li>
      </ul>
      <a href="<?= base_url('/logout') ?>" class="btn btn-success ms-2">Logout</a>
    </div>

  </div>
</nav>



<div class="container py-5">
  <h2 class="fw-bold mb-4">Dashboard Admin</h2>

  <div class="row mb-5">
    <div class="col-md-4 mb-3">
      <div class="summary-box text-center">
        <h4>Total Produk</h4>
        <div class="count"><?= $totalProducts ?></div>
      </div>
    </div>
    <div class="col-md-4 mb-3">
      <div class="summary-box text-center">
        <h4>Total Pesanan</h4>
        <div class="count"><?= $totalOrders ?></div>
      </div>
    </div>
    <div class="col-md-4 mb-3">
      <div class="summary-box text-center">
        <h4>Total Pelanggan</h4>
        <div class="count"><?= $totalUsers ?></div>
      </div>
    </div>
  </div>

  <div class="card-table p-4">
    <h4 class="text-dark fw-bold mb-3">Daftar Pesanan Terbaru</h4>
    <div class="table-responsive">
      <table class="table table-hover align-middle">
        <thead class="table-success">
          <tr>
            <th>ID</th>
         <th>User</th>
            <th>Metode Pembayaran</th>
            <th>Total</th>
            <th>Status</th>
            <th>Tanggal</th>
            <th>Aksi</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($latestOrders as $order): ?>
          <tr>
            <td><?= $order['id'] ?></td>
            <td><?= $order['user_id'] ?></td>
            <td><?= esc($order['payment_method']) ?></td>
            <td>Rp <?= number_format($order['total'], 0, ',', '.') ?></td>
            <td>
              <span class="status-badge 
                <?= $order['status'] == 'diproses' ? 'status-diproses' : '' ?>
                <?= $order['status'] == 'dikirim' ? 'status-dikirim' : '' ?>
                <?= $order['status'] == 'selesai' ? 'status-selesai' : '' ?>">
                <?= esc($order['status']) ?>
              </span>
            </td>
            <td><?= date('d M Y H:i', strtotime($order['created_at'])) ?></td>
            <td class="d-flex gap-2">
                <a href="<?= base_url('/admin/orders/update/' . $order['id']) ?>" 
                  class="btn btn-status btn-sm">
                  Ubah Status
                </a>

                <!-- Tombol Struk -->
                <a href="<?= base_url('/struk/' . $order['id']) ?>" 
                  class="btn btn-success btn-sm" 
                  target="_blank">
                  Struk
                </a>
            </td>
          </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
