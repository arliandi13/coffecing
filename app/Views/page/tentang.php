<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Tentang Kami - CoffeCing</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

  <style>
    body {
      background: #0e0e0e;
      color: #eaeaea;
      font-family: "Poppins", sans-serif;
    }

    .content-box {
      background: rgba(255, 255, 255, 0.04);
      border-radius: 22px;
      padding: 40px;
      box-shadow: 0 8px 28px rgba(0,0,0,0.6);
      backdrop-filter: blur(10px);
      border: 1px solid rgba(255,255,255,0.07);
    }

    .top-image {
      width: 100%;
      border-radius: 20px;
      max-height: 320px;
      object-fit: cover;
      margin-bottom: 30px;
      box-shadow: 0 6px 20px rgba(0,0,0,0.45);
    }

    h2, h4 {
      color: #d1b07c;
      letter-spacing: 1px;
      font-weight: 700;
    }

    p {
      color: #dcdcdc;
      line-height: 1.7;
      font-size: 1.05rem;
    }

    /* Profile Card */
    .profile-card {
      border-radius: 20px;
      padding: 25px;
      background: #151515;
      box-shadow: 0 6px 18px rgba(0,0,0,0.6);
      border: 1px solid rgba(209,176,124,0.18);
      transition: 0.3s ease;
      text-align: center;
      position: relative;
      overflow: hidden;
    }

    .profile-card:hover {
      transform: translateY(-6px);
      border-color: rgba(209,176,124,0.4);
      box-shadow: 0 12px 26px rgba(0,0,0,0.7);
    }

    .profile-img {
      width: 130px;
      height: 130px;
      border-radius: 50%;
      object-fit: cover;
      margin-bottom: 15px;
      border: 3px solid #d1b07c;
      box-shadow: 0 4px 14px rgba(0,0,0,0.5);
    }

    .profile-card h5 {
      color: #d1b07c;
      font-weight: 600;
      margin-bottom: 4px;
    }

    .profile-card small {
      color: #cfcfcf;
      font-size: 0.9rem;
    }

    /* Back Button */
    .btn-back {
      margin-top: 35px;
      padding: 10px 28px;
      border-radius: 12px;
      border: 1px solid #d1b07c;
      background: transparent;
      color: #d1b07c;
      font-weight: 600;
      transition: 0.2s;
    }

    .btn-back:hover {
      background: #d1b07c;
      color: #0e0e0e;
    }

  </style>
</head>
<body>

<div class="container py-5">

  <div class="content-box">

    <!-- GAMBAR ATAS -->
    <img src="<?= base_url('uploads/dasb.jpg') ?>" 
         alt="Tentang Kami" 
         class="top-image">

    <h2 class="text-center mb-3">Coffe Cing</h2>

    <p class="text-center mb-4">
      CoffeCing bukan sekadar tempat minum kopi — ini adalah ruang untuk merayakan momen, cerita, dan rasa.
      Setiap cangkir kami racik dengan hangat, jujur, dan sepenuh hati. Dari biji terbaik hingga sentuhan terakhir,
      kami ingin setiap tegukan membawa ketenangan, inspirasi, dan cerita yang tak terlupakan.
      Selamat datang di CoffeCing — di mana kopi dan perjalananmu saling menyapa.
    </p>

    <hr class="my-5" style="border-color: rgba(209,176,124,0.3);">

    <!-- ANGGOTA -->
    <h4 class="text-center mb-4">Founder & Tim Coffe Cing</h4>

    <div class="row row-cols-1 row-cols-md-2 row-cols-lg-3 g-4">

      <!-- CEO -->
      <div class="col">
        <div class="profile-card">
          <img src="<?= base_url('uploads/dasb.jpg') ?>" class="profile-img">
          <h5>Muhammad Mujib</h5>
          <small>CEO & Founder CoffeCing</small>
        </div>
      </div>

      <!-- Barista -->
      <div class="col">
        <div class="profile-card">
          <img src="<?= base_url('uploads/dasb.jpg') ?>" class="profile-img">
          <h5>Fikri Al Rasyhid</h5>
          <small>Head Barista</small>
        </div>
      </div>

      <!-- Member -->
      <div class="col">
        <div class="profile-card">
          <h5>Reno Saputra Hutapea</h5>
          <small>2250081163</small>
        </div>
      </div>

      <div class="col">
        <div class="profile-card">
          <h5>Ipang Mubin</h5>
          <small>2250081177</small>
        </div>
      </div>

    </div>

    <!-- TOMBOL KEMBALI -->
    <div class="text-center">
      <a 
        href="<?php 
          $role = session()->get('role'); 
          echo ($role === 'admin') ? base_url('/admin/dashboard') : base_url('/user/dashboard');
        ?>" 
        class="btn-back"
      >
        ← Kembali
      </a>
    </div>

  </div>

</div>

</body>
</html>
