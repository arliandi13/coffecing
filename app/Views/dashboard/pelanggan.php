<!DOCTYPE html>
<html>
<head>
    <title>Dashboard Pengguna</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="p-5">
    <h2>Dashboard Pengguna</h2>
    <p>Halo, <?= session()->get('username') ?>! Kamu login sebagai <strong>Pengguna</strong>.</p>
    <a href="<?= base_url('logout') ?>" class="btn btn-danger mt-3">Logout</a>
</body>
</html>
