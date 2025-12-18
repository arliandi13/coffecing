<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Tambah Produk</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body {
      background: linear-gradient(to bottom, #28a745, #006400);
      color: #fff;
    }
    .form-box {
      background: #fff;
      color: #000;
      border-radius: 12px;
      padding: 30px;
      max-width: 600px;
      margin: auto;
      box-shadow: 0 4px 12px rgba(0,0,0,0.2);
    }
    .form-box h2 {
      font-weight: bold;
    }
    .btn-submit {
      background-color: #28a745;
      color: #fff;
      font-weight: bold;
      border: none;
    }
    .btn-submit:hover {
      background-color: #218838;
    }
  </style>
</head>
<body>

<div class="container py-5">
  <div class="form-box">
    <h2 class="text-center mb-4">Tambah Produk</h2>

    <form method="post" action="<?= base_url('/admin/products/store') ?>" enctype="multipart/form-data">
      <?= csrf_field(); ?>

      <div class="mb-3">
        <label>Nama Produk</label>
        <input type="text" name="name" class="form-control" required>
      </div>

      <div class="mb-3">
        <label>Deskripsi</label>
        <textarea name="description" class="form-control" rows="4" required></textarea>
      </div>

      <div class="mb-3">
        <label>Harga</label>
        <input type="number" name="price" class="form-control" required>
      </div>

      <div class="mb-3">
        <label>Gambar</label>
        <input type="file" name="image" id="imageInput" accept="image/*" class="form-control" required>
        <img id="preview" src="#" alt="Preview Gambar" style="display:none; max-width: 200px; margin-top: 10px;">
      </div>

      <div class="text-center">
        <button type="submit" class="btn btn-submit w-100">Simpan Produk</button>
      </div>
    </form>
  </div>
</div>

<script>
document.getElementById('imageInput').addEventListener('change', function(event) {
  const file = event.target.files[0];
  const preview = document.getElementById('preview');

  if (file) {
    const reader = new FileReader();
    reader.onload = function(e) {
      preview.src = e.target.result;
      preview.style.display = 'block';
    }
    reader.readAsDataURL(file);
  } else {
    preview.src = '#';
    preview.style.display = 'none';
  }
});
</script>

</body>
</html>
