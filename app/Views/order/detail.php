<?php require_once __DIR__.'/../layouts/header.php'; ?>
<?php require_once __DIR__.'/../layouts/navbar.php'; ?>

<div class="container py-5">

<h2 class="mb-4">

Detail Pesanan

</h2>

<div class="card shadow">

<div class="card-body">

<h5>

Informasi Pesanan

</h5>

<hr>

<p>

<strong>ID Pesanan :</strong>

#<?= $order['id'] ?>

</p>

<p>

<strong>Nama Penerima :</strong>

<?= htmlspecialchars($order['nama_penerima']) ?>

</p>

<p>

<strong>No HP :</strong>

<?= htmlspecialchars($order['no_hp']) ?>

</p>

<p>

<strong>Alamat :</strong><br>

<?= nl2br(htmlspecialchars($order['alamat'])) ?>

</p>

<p>

<strong>Total :</strong>

Rp <?= number_format($order['total'],0,",",".") ?>

</p>

<p>

<strong>Status :</strong>

<?php

$status = $order['status'];

$warna = "secondary";

switch($status){

case "pending":
    $warna="warning";
    break;

case "menunggu_verifikasi":
    $warna="info";
    break;

case "diproses":
    $warna="primary";
    break;

case "selesai":
    $warna="success";
    break;

case "dibatalkan":
    $warna="danger";
    break;

}

?>

<span class="badge bg-<?= $warna ?>">

<?= ucwords(str_replace("_"," ",$status)) ?>

</span>

</p>

<?php if(!empty($order['bukti_transfer'])): ?>

<hr>

<h5>

Bukti Transfer

</h5>

<img
src="/bem-store/assets/images/payment/<?= $order['bukti_transfer'] ?>"
class="img-fluid rounded shadow"
style="max-width:400px;">

<?php endif; ?>

<hr>

<h5>

Daftar Produk

</h5>

<div class="table-responsive">

<table class="table table-bordered">

<thead class="table-light">

<tr>

<th>Produk</th>

<th width="120">Jumlah</th>

<th width="180">Harga</th>

<th width="180">Subtotal</th>

</tr>

</thead>

<tbody>

<?php foreach($items as $item): ?>

<tr>

<td>

<?= htmlspecialchars($item['nama']) ?>

</td>

<td>

<?= $item['qty'] ?>

</td>

<td>

Rp <?= number_format($item['harga'],0,",",".") ?>

</td>

<td>

Rp <?= number_format($item['subtotal'],0,",",".") ?>

</td>

</tr>

<?php endforeach; ?>

</tbody>

</table>

</div>

<div class="mt-4">

<?php if(
$_SESSION['user']['role']=="user"
&&
$order['status']=="pending"
): ?>

<a
href="/bem-store/payment?id=<?= $order['id'] ?>"
class="btn btn-success">

Upload Bukti Pembayaran

</a>

<?php endif; ?>

<?php if(
$_SESSION['user']['role']=="admin"
&&
$order['status']=="menunggu_verifikasi"
): ?>

<a
href="/bem-store/orders/edit?id=<?= $order['id'] ?>"
class="btn btn-primary">

Verifikasi Pembayaran

</a>

<?php endif; ?>

<a
href="/bem-store/orders"
class="btn btn-secondary">

Kembali

</a>

</div>

</div>

</div>

</div>

<?php require_once __DIR__.'/../layouts/footer.php'; ?>