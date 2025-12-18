<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Keranjang Belanja</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

  <style>
    body {
      background: #ffffff;
      font-family: "Poppins", sans-serif;
    }

    h3 {
      color: #0a7b53;
      font-weight: 700;
    }

    /* Box keranjang */
    .cart-box {
      background: #fff;
      border-radius: 14px;
      padding: 25px;
      max-width: 650px;
      margin: auto;
      box-shadow: 0 6px 20px rgba(0,0,0,0.08);
    }

    .item-img {
      width: 65px;
      height: 65px;
      border-radius: 10px;
      object-fit: cover;
      margin-right: 18px;
    }

    /* Button qty Fore style */
    .btn-minus, .btn-plus {
      width: 34px;
      height: 34px;
      border-radius: 50px;
      font-size: 18px;
      border: 1px solid #0a7b53;
      color: #0a7b53;
      background: #fff;
      transition: 0.2s;
    }
    .btn-minus:hover, .btn-plus:hover {
      background: #0a7b53;
      color: #fff;
    }

    .btn-danger {
      border-radius: 8px;
      font-weight: bold;
    }

    /* Tombol utama Fore */
    .btn-fore {
      background-color: #0a7b53;
      color: #fff;
      border-radius: 50px;
      font-weight: 600;
      padding: 10px 30px;
      border: none;
    }
    .btn-fore:hover {
      background-color: #066543;
    }

    /* Tombol kembali */
    .btn-back {
      background-color: #fff;
      color: #0a7b53;
      border: 1px solid #0a7b53;
      font-weight: 600;
      border-radius: 50px;
      padding: 10px 26px;
      transition: 0.2s;
    }
    .btn-back:hover {
      background-color: #0a7b53;
      color: #fff;
    }

    /* Subtotal text */
    .subtotal {
      font-size: 1.2rem;
      color: #0a7b53;
      font-weight: bold;
    }

  </style>
</head>
<body>

<div class="container py-5">

  <h3 class="text-center mb-4">Keranjang Belanja</h3>

  <div class="cart-box mb-4">

    <?php if (!empty($items)): ?>
      <?php $total = 0; foreach ($items as $item): $total += $item['price'] * $item['qty']; ?>

      <div class="d-flex align-items-center justify-content-between mb-3 border-bottom pb-3">
        <div class="d-flex align-items-center">
          <img src="<?= base_url('uploads/' . $item['image']) ?>" class="item-img">

          <div>
            <div class="fw-bold" style="font-size: 1.1rem;"><?= esc($item['name']) ?></div>
            <small class="text-muted">Rp <?= number_format($item['price']) ?></small>
          </div>
        </div>

        <div class="d-flex align-items-center">
          <form action="<?= base_url('/cart/minus/' . $item['id']) ?>" method="post" class="me-2">
            <?= csrf_field() ?>
            <button class="btn-minus">−</button>
          </form>

          <span class="fw-bold mx-1"><?= $item['qty'] ?></span>

          <form action="<?= base_url('/cart/plus/' . $item['id']) ?>" method="post" class="ms-2">
            <?= csrf_field() ?>
            <button class="btn-plus">+</button>
          </form>

          <form action="<?= base_url('/cart/delete/' . $item['id']) ?>" method="post" class="ms-3">
            <?= csrf_field() ?>
            <button class="btn btn-sm btn-danger">🗑</button>
          </form>
        </div>
      </div>

      <?php endforeach; ?>

      <!-- SUBTOTAL -->
      <div class="d-flex justify-content-between align-items-center mt-4">
        <div>
          <strong>Total:</strong><br>
          <span class="subtotal">Rp <?= number_format($total) ?></span>
        </div>

        <div class="d-flex gap-2">
          <form action="<?= base_url('/cart/clear') ?>" method="post">
            <?= csrf_field() ?>
            <button class="btn btn-outline-danger fw-bold px-3">Kosongkan</button>
          </form>

          <a href="<?= base_url('/cart/checkout') ?>" class="btn-fore text-decoration-none">Checkout</a>
        </div>
      </div>

    <?php else: ?>
      <p class="text-center text-muted">Keranjang kamu masih kosong.</p>
    <?php endif; ?>
  </div>

  <!-- TOMBOL KEMBALI BELANJA -->
  <div class="text-center">
    <a href="<?= base_url('/produk') ?>" class="btn-back">← Kembali Belanja</a>
  </div>

</div>

</body>
</html>
