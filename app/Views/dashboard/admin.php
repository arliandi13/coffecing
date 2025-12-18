<!DOCTYPE html>
<html>
<head>
    <title>Dashboard Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="p-5">
    <h2>Dashboard Admin</h2>
    <p>Halo, <?= session()->get('username') ?>! Kamu login sebagai <strong>Admin</strong>.</p>
    <a href="<?= base_url('logout') ?>" class="btn btn-danger mt-3">Logout</a>
</body>
</html>
