<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Pesanan Berhasil</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body {
      background-color: #f8f9fa;
    }
    .success-box {
      max-width: 600px;
      margin: auto;
      padding: 60px 30px;
      background: #fff;
      border-radius: 12px;
      text-align: center;
      box-shadow: 0 4px 10px rgba(0,0,0,0.1);
    }
    .success-icon svg {
      animation: pop 0.4s ease-in-out;
    }
    @keyframes pop {
      0% { transform: scale(0.7); opacity: 0; }
      100% { transform: scale(1); opacity: 1; }
    }
    .btn-back {
      background-color: #000;
      color: #fff;
      font-weight: bold;
    }
    .btn-back:hover {
      background-color: #333;
    }
    .btn-struk {
      background-color: #28a745;
      color: #fff;
      font-weight: bold;
    }
    .btn-struk:hover {
      background-color: #1e7d34;
    }
  </style>
</head>
<body>

<div class="container py-5">
  <div class="success-box">
    <div class="success-icon mb-4">
      <svg width="80" height="80" viewBox="0 0 120 120">
        <circle cx="60" cy="60" r="50" stroke="#28a745" stroke-width="10" fill="none" opacity="0.2"/>
        <polyline points="40,65 55,80 85,45" fill="none" stroke="#28a745" stroke-width="10"
                  stroke-linecap="round" stroke-linejoin="round"
                  stroke-dasharray="100" stroke-dashoffset="100">
          <animate attributeName="stroke-dashoffset" from="100" to="0" dur="0.6s" fill="freeze" />
        </polyline>
      </svg>
    </div>

    <h3 class="fw-bold mb-3">Pesanan Berhasil!</h3>
    <p class="text-muted">Terima kasih telah berbelanja. Pesanan Anda sedang diproses.</p>

    <a href="<?= base_url('/') ?>" class="btn btn-back mt-4 w-100">Kembali ke Beranda</a>

    <a href="<?= base_url('/struk/' . $order_id) ?>" class="btn btn-struk mt-3 w-100">
      Lihat Struk
    </a>

  </div>
</div>

</body>
</html>
