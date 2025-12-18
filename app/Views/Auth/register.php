<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Register - Toko Kami</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background: linear-gradient(to bottom, #28a745, #006400);
            height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #fff;
        }
        .register-container {
            background-color: #f8f0ff;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0px 4px 15px rgba(0, 0, 0, 0.3);
            width: 360px;
            text-align: center;
        }
        .register-container h3 {
            color: #333;
        }
        .form-control {
            border: none;
            border-bottom: 2px solid #ccc;
            border-radius: 0;
            background: transparent;
            margin-bottom: 20px;
            color: #333;
        }
        .btn-register {
            background-color: #dcdcdc;
            color: #000;
            border: none;
        }
        .btn-register:hover {
            background-color: #c0c0c0;
        }
        .error {
            color: red;
            font-size: 14px;
            margin-bottom: 10px;
        }
    </style>
</head>
<body>
<div class="register-container">
    <h3>Daftar Akun Baru</h3>
    <?php if(session()->getFlashdata('error')): ?>
        <div class="error"><?= session()->getFlashdata('error') ?></div>
    <?php endif; ?>
    <form method="post" action="<?= base_url('/register/process') ?>">
        <?= csrf_field(); ?>
        <input type="text" name="username" class="form-control" placeholder="Nama Pengguna" required>
        <input type="email" name="email" class="form-control" placeholder="Email" required>
        <input type="password" name="password" class="form-control" placeholder="Password" required>
        <input type="password" name="confirm" class="form-control" placeholder="Konfirmasi Password" required>
        <button type="submit" class="btn btn-register w-100">Daftar</button>
    </form>
    <a href="<?= base_url('/login') ?>" class="text-dark d-block mt-3">Sudah punya akun? Login di sini</a>
</div>
</body>
</html>
