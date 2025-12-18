<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Kontak Kami - CoffeCing</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background: linear-gradient(135deg, #0e0b09, #1c1a17, #0e0b09);
            font-family: "Poppins", sans-serif;
            color: #e8c26d;
            padding-bottom: 60px;
        }

        .contact-box {
            background: rgba(18, 14, 11, 0.92);
            padding: 38px;
            border-radius: 20px;
            border: 1px solid rgba(232, 194, 109, 0.25);
            box-shadow: 0 0 30px rgba(232, 194, 109, 0.18);
            backdrop-filter: blur(8px);
            color: #f0d58a;
            transition: .3s;
        }

        .contact-box:hover {
            transform: translateY(-3px);
            box-shadow: 0 0 40px rgba(232, 194, 109, 0.30);
        }

        h2 {
            font-weight: 700;
            color: #f5d892;
            letter-spacing: 1px;
            text-transform: uppercase;
        }

        .lead {
            color: #d8c080;
            font-size: 1rem;
        }

        .form-label {
            color: #e6c47c;
            font-weight: 600;
        }

        .form-control {
            border-radius: 12px;
            background: #14110d;
            border: 1px solid #7a663e;
            color: #f7e3b1;
            transition: .25s;
        }

        .form-control::placeholder {
            color: #bfa876;
        }

        .form-control:focus {
            border-color: #e8c26d;
            box-shadow: 0 0 10px rgba(232, 194, 109, 0.55);
            background: #17130f;
            color: #f7e3b1;
        }

        .btn-send {
            background: linear-gradient(135deg, #c7a152, #8d6a32);
            color: #000;
            font-weight: 700;
            border-radius: 12px;
            border: none;
            padding: 12px 0;
            letter-spacing: 1px;
            text-transform: uppercase;
            box-shadow: 0 4px 14px rgba(0,0,0,0.4);
            transition: .25s;
        }

        .btn-send:hover {
            background: linear-gradient(135deg, #d8b96d, #a07d41);
            transform: scale(1.03);
        }

        .btn-back {
            background-color: transparent;
            border: 1px solid #c9a75a;
            color: #e8c26d;
            font-weight: 600;
            border-radius: 10px;
            padding: 8px 18px;
            transition: .25s;
        }

        .btn-back:hover {
            background: rgba(232,194,109,0.15);
            box-shadow: 0 0 15px rgba(232,194,109,0.35);
        }

        .alert-success {
            background-color: rgba(50, 45, 35, 0.7);
            border-left: 4px solid #d4b668;
            color: #e8c26d;
            border-radius: 10px;
            padding: 12px 18px;
        }

    </style>
</head>
<body>

<div class="container py-5">

    <div class="text-center mb-5">
        <h2 class="fw-bold">Hubungi CoffeCing</h2>
        <p class="lead">Ada kritik, saran, atau pesan? Tulis di sini — kita dengerin kok.</p>
    </div>

    <div class="row justify-content-center">
        <div class="col-md-8">

            <div class="contact-box">

                <?php if (session()->getFlashdata('success')): ?>
                    <div class="alert alert-success"><?= session()->getFlashdata('success') ?></div>
                <?php endif; ?>

                <form method="post" action="<?= base_url('/feedback/submit') ?>">
                    <?= csrf_field(); ?>

                    <div class="mb-3">
                        <label for="name" class="form-label">Nama Lengkap</label>
                        <input type="text" name="name" id="name" class="form-control"
                               placeholder="Masukkan nama Anda" required>
                    </div>

                    <div class="mb-3">
                        <label for="email" class="form-label">Alamat Email</label>
                        <input type="email" name="email" id="email" class="form-control"
                               placeholder="nama@email.com" required>
                    </div>

                    <div class="mb-3">
                        <label for="message" class="form-label">Pesan Anda</label>
                        <textarea name="message" id="message" rows="5"
                                  class="form-control"
                                  placeholder="Tulis pesan Anda di sini..." required></textarea>
                    </div>

                    <button type="submit" class="btn btn-send w-100">Kirim Pesan</button>
                </form>
            </div>

        </div>
    </div>

    <div class="text-center mt-4">
        <a href="<?php 
            $role = session()->get('role'); 
            echo ($role === 'admin') ? base_url('/admin/dashboard') : base_url('/user/dashboard');
        ?>" 
        class="btn btn-back px-4">
            ← Kembali
        </a>
    </div>

</div>

</body>
</html>
