<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Dashboard Pengguna - CoffeeCing</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">

    <style>
        /* ======= GLOBAL ======= */
        body {
            margin: 0;
            padding: 0;
            font-family: "Poppins", sans-serif;
            color: #f2e7d2; /* warna teks seperti riwayat */
            background: url('<?= base_url("uploads/dasb.jpg") ?>') no-repeat center center fixed;
            background-size: cover;
        }

        /* Overlay Gelap Tipis Biar Elegant */
        .dark-overlay {
            background: rgba(0, 0, 0, 0.55);
            width: 100%;
            height: 100%;
            position: fixed;
            inset: 0;
            z-index: -1;
        }

        /* ======= NAVBAR ======= */
        .navbar {
            background: rgba(0,0,0,0.5) !important;
            backdrop-filter: blur(6px);
            padding: 14px 40px;
            border-bottom: 1px solid rgba(255,255,255,0.08);
        }

        .navbar-brand {
            font-weight: 800;
            font-size: 1.7rem;
            color: #d9b574 !important; /* gold aesthetic */
            letter-spacing: 1px;
        }

        .nav-link {
            color: #fff !important;
            font-weight: 500;
            margin-left: 14px;
            transition: 0.2s;
        }

        .nav-link:hover {
            color: #d9b574 !important;
        }

        .nav-link.active {
            color: #d9b574 !important;
            font-weight: 600;
        }

        /* CART */
        .nav-cart {
            font-size: 20px;
            position: relative;
            color: #d9b574 !important;
        }

        .nav-cart::after {
            content: "0";
            position: absolute;
            top: -6px;
            right: -8px;
            background: #c0392b;
            color: #fff;
            border-radius: 50%;
            padding: 2px 6px;
            font-size: 11px;
        }

        /* LOGOUT BUTTON */
        .btn-logout {
            background: #d9b574;
            color: #1a1a1a !important;
            border-radius: 50px;
            padding: 9px 26px;
            font-weight: 700;
            border: none;
        }

        .btn-logout:hover {
            background: #c9a15f;
        }

        /* ======= HERO ======= */
        .hero {
            padding: 130px 70px 80px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .hero h1 {
            font-size: 3.8rem;
            font-weight: 900;
            line-height: 1.2;
            color: #d9b574; /* gold */
            text-shadow: 0 3px 10px rgba(0,0,0,0.4);
        }

        .hero p {
            margin-top: 12px;
            font-size: 1.15rem;
            color: #f2e7d2;
            max-width: 430px;
        }

        .hero-buttons .btn {
            background-color: #d9b574;
            border: none;
            padding: 12px 32px;
            border-radius: 50px;
            font-weight: 700;
            color: #1a1a1a;
            margin-right: 10px;
            margin-top: 10px;
        }

        .hero-buttons .btn:hover {
            background-color: #c9a15f;
        }

        /* HERO IMAGE */
        .hero-image img {
            width: 430px;
            filter: drop-shadow(0 6px 18px rgba(0,0,0,0.7));
        }

        /* RESPONSIVE */
        @media (max-width: 992px) {
            .hero {
                flex-direction: column-reverse;
                text-align: center;
            }

            .hero-image img {
                width: 300px;
                margin-bottom: 20px;
            }

            .hero-text p {
                margin: 0 auto;
            }
        }

    </style>
</head>

<body>

<div class="dark-overlay"></div>

<!-- NAVBAR -->
<nav class="navbar navbar-expand-lg fixed-top">
  <div class="container-fluid">

    <a class="navbar-brand">CoffeeCing</a>

    <button class="navbar-toggler text-white" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
      <span class="navbar-toggler-icon" style="filter: invert(1);"></span>
    </button>

    <div class="collapse navbar-collapse justify-content-end" id="navbarNav">
      <ul class="navbar-nav">

        <li class="nav-item"><a class="nav-link active" href="<?= base_url('/user/dashboard') ?>">Beranda</a></li>
        <li class="nav-item"><a class="nav-link" href="<?= base_url('/produk') ?>">Menu</a></li>
        <li class="nav-item"><a class="nav-link" href="<?= base_url('/testimoni') ?>">Ulasan</a></li>
        <li class="nav-item"><a class="nav-link" href="<?= base_url('/tentang') ?>">Tentang</a></li>
        <li class="nav-item"><a class="nav-link" href="<?= base_url('/user/order/history') ?>">Riwayat</a></li>
        <li class="nav-item"><a class="nav-link" href="<?= base_url('/kontak') ?>">Hubungi</a></li>


      </ul>
    </div>
  </div>
</nav>

<!-- HERO -->
<section class="hero mt-5">
    <div class="hero-text col-md-6">

        <h1>Grind The<br>Essentials</h1>

        <p>
            Dibuat dari biji kopi Indonesia pilihan untuk pengalaman minum kopi terbaik setiap hari.
        </p>

        <div class="hero-buttons mt-4">
            <a href="<?= base_url('/produk') ?>" class="btn">Pesan Kopi</a>
            <a href="<?= base_url('/produk') ?>#varian" class="btn">Lihat Varian</a>
        </div>

    </div>

    <div class="hero-image col-md-5 text-end" alt="Produk Kopi">
    </div>
</section>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
