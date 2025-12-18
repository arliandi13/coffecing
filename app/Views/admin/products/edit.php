<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Edit Produk</title>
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
    <h2 class="text-center mb-4">Edit Produk</h2>

    <form method="post" action="<?= base_url('/admin/products/update/' . $product['id']) ?>" enctype="multipart/form-data">
      <?= csrf_field(); ?>

      <div class="mb-3">
        <label>Nama Produk</label>
        <input type="text" name="name" value="<?= esc($product['name']) ?>" class="form-control" required>
      </div>

      <div class="mb-3">
        <label>Deskripsi</label>
        <textarea name="description" class="form-control" rows="4" required><?= esc($product['description']) ?></textarea>
      </div>

      <div class="mb-3">
        <label>Harga</label>
        <input type="number" name="price" value="<?= esc($product['price']) ?>" class="form-control" required>
      </div>

      <div class="mb-3">
        <label>Gambar Baru (opsional)</label>
        <input type="file" name="image" id="imageInput" accept="image/*" class="form-control">
        <img id="preview" src="<?= base_url('uploads/' . $product['image']) ?>" alt="Preview Gambar" style="max-width: 200px; margin-top: 10px;">
      </div>

      <div class="text-center">
        <button type="submit" class="btn btn-submit w-100">Perbarui Produk</button>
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
  }
});
</script>

</body>
</html>
