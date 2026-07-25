<?php require_once __DIR__.'/../layouts/header.php'; ?>
<?php require_once __DIR__.'/../layouts/navbar.php'; ?>

<div class="container py-5">

<div class="row justify-content-center">

<div class="col-lg-7">

<div class="card shadow">

<div class="card-header bg-primary text-white">

<h4 class="mb-0">

Verifikasi Pembayaran

</h4>

</div>

<div class="card-body">

<p>

<strong>ID Pesanan :</strong>

#<?= $order['id'] ?>

</p>

<p>

<strong>Nama Penerima :</strong>

<?= htmlspecialchars($order['nama_penerima']) ?>

</p>

<p>

<strong>Total Pembayaran :</strong>

Rp <?= number_format($order['total'],0,",",".") ?>

</p>

<p>

<strong>Status Saat Ini :</strong>

<span class="badge bg-info">

<?= ucwords(str_replace("_"," ",$order['status'])) ?>

</span>

</p>

<?php if(!empty($order['bukti_transfer'])): ?>

<hr>

<h5>

Bukti Transfer

</h5>

<img
src="/bem-store/assets/images/payment/<?= $order['bukti_transfer'] ?>"
class="img-fluid rounded shadow mb-4"
style="max-width:450px;">

<?php endif; ?>

<form
method="POST"
action="/bem-store/orders/update">

<input
type="hidden"
name="id"
value="<?= $order['id'] ?>">

<input
type="hidden"
name="status"
value="diproses">

<div class="alert alert-warning">

Pastikan bukti transfer sudah sesuai sebelum melakukan verifikasi.

</div>

<button
class="btn btn-success">

<i class="bi bi-check-circle"></i>

Verifikasi Pembayaran

</button>

<a
href="/bem-store/orders"
class="btn btn-secondary">

Kembali

</a>

</form>

</div>

</div>

</div>

</div>

</div>

<?php require_once __DIR__.'/../layouts/footer.php'; ?>