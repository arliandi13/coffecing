<?php
$total = 0;
foreach ($items as $item) {
    $total += $item['qty'] * $item['price'];
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Checkout</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

<!-- MIDTRANS SNAP (SANDBOX) -->
<script src="https://app.sandbox.midtrans.com/snap/snap.js"
        data-client-key="<?= esc(getenv('MIDTRANS_CLIENT_KEY')) ?>"></script>

<style>
body {
  background: linear-gradient(to bottom, #28a745, #006400);
}
.checkout-box {
  background: #fff;
  padding: 30px;
  border-radius: 12px;
}
.btn-checkout {
  background: #000;
  color: #fff;
  font-weight: bold;
}
</style>
</head>

<body>
<div class="container py-5">
<h3 class="text-white fw-bold mb-4">Checkout</h3>

<div class="row g-4">

<!-- FORM -->
<div class="col-md-7">
<div class="checkout-box">

<form id="checkoutForm" action="<?= base_url('/cart/confirm') ?>" method="post">
<?= csrf_field() ?>

<input type="text" name="name" class="form-control mb-3" placeholder="Nama" required>
<input type="email" name="email" class="form-control mb-3" placeholder="Email">
<input type="text" name="phone" class="form-control mb-3" placeholder="No HP" required>

<textarea name="address" class="form-control mb-3" placeholder="Alamat" required></textarea>

<select name="payment_method" id="payment_method" class="form-select mb-3" required>
  <option value="">-- Pilih Pembayaran --</option>
  <option value="COD">COD</option>
  <option value="TRANSFER">Transfer</option>
  <option value="MIDTRANS">QRIS / E-Wallet</option>
</select>

<input type="hidden" name="total" value="<?= $total ?>">

<button type="button" id="btnCheckout" class="btn btn-checkout w-100">
Selesaikan Pesanan
</button>

</form>
</div>
</div>

<!-- RINGKASAN -->
<div class="col-md-5">
<div class="checkout-box">
<h5>Ringkasan</h5>

<?php foreach ($items as $item): ?>
<div class="d-flex justify-content-between">
<span><?= esc($item['name']) ?> (<?= $item['qty'] ?>x)</span>
<span>Rp <?= number_format($item['price'] * $item['qty']) ?></span>
</div>
<?php endforeach; ?>

<hr>
<div class="d-flex justify-content-between fw-bold">
<span>Total</span>
<span>Rp <?= number_format($total) ?></span>
</div>

</div>
</div>

</div>
</div>

<script>
const btn = document.getElementById('btnCheckout');
const form = document.getElementById('checkoutForm');

btn.addEventListener('click', function () {

  const method = document.getElementById('payment_method').value;
  if (!method) {
    alert('Pilih metode pembayaran');
    return;
  }

  // MIDTRANS
  if (method === 'MIDTRANS') {
    fetch(form.action, {
      method: 'POST',
      body: new FormData(form)
    })
    .then(res => res.json())
    .then(data => {

      snap.pay(data.snapToken, {
        onSuccess: function () {
          window.location.href = "/struk/" + data.order_id;
        },
        onPending: function () {
          window.location.href = "/struk/" + data.order_id;
        },
        onError: function () {
          alert("Pembayaran gagal");
        }
      });

    });
  } else {
    form.submit();
  }

});
</script>

</body>
</html>
