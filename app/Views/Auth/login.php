<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Login - Toko Kami</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background: linear-gradient(to bottom, #28a745, #006400);
            color: #fff;
            font-family: 'Segoe UI', sans-serif;
            margin: 0;
        }
        .login-container {
            background-color: #f8f0ff;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0px 4px 15px rgba(0, 0, 0, 0.3);
            width: 320px;
            text-align: center;
        }
        .login-container h3 {
            margin-bottom: 20px;
            color: #333;
        }
        .form-control {
            border: none;
            border-bottom: 2px solid #ccc;
            border-radius: 0;
            background: transparent;
            box-shadow: none;
            margin-bottom: 20px;
            color: #333;
        }
        .form-control:focus {
            border-color: #28a745;
            box-shadow: none;
        }
        .btn-login {
            background-color: #dcdcdc;
            color: #000;
            border: none;
        }
        .btn-login:hover {
            background-color: #c0c0c0;
        }
        .error {
            color: red;
            font-size: 14px;
            margin-bottom: 10px;
        }
        .register-link {
            margin-top: 15px;
            display: block;
            font-size: 14px;
            color: #006400;
        }
        .register-link:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>

<div class="d-flex justify-content-center align-items-center vh-100 flex-column">
    <h2 class="mb-4 fw-bold">Selamat Datang Di Toko Kami</h2>
    <div class="login-container">
        <h3>Login</h3>
        <?php if(session()->getFlashdata('error')): ?>
            <div class="error"><?= session()->getFlashdata('error') ?></div>
        <?php endif; ?>
        <form method="post" action="<?= base_url('/admin/login/process') ?>">
            <?= csrf_field(); ?>
            <input type="email" name="email" class="form-control" placeholder="Email" required>
            <input type="password" name="password" class="form-control" placeholder="Password" required>
            <button type="submit" class="btn btn-login w-100">Login</button>
        </form>

        <a href="<?= base_url('/register') ?>" class="register-link">Belum punya akun? Daftar sekarang</a>
    </div>
</div>

</body>
</html>
