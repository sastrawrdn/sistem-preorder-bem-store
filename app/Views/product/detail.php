<?php require_once __DIR__.'/../layouts/header.php'; ?>
<?php require_once __DIR__.'/../layouts/navbar.php'; ?>

<?php

$image = !empty($product['gambar'])
    ? "/bem-store/assets/images/produk/".$product['gambar']
    : "/bem-store/assets/images/no-image.png";

?>

<style>

.product-image{
    border-radius:18px;
    transition:.3s;
}

.product-image:hover{
    transform:scale(1.02);
}

.price{
    font-size:34px;
    font-weight:bold;
    color:#0d6efd;
}

.info-card{
    background:#f8f9fa;
    border-radius:15px;
    padding:20px;
}

.desc-card{
    margin-top:40px;
    background:#fff;
    border-radius:15px;
    padding:25px;
    box-shadow:0 5px 15px rgba(0,0,0,.08);
}

.badge-status{
    font-size:14px;
    padding:8px 15px;
    border-radius:30px;
}

</style>

<div class="container py-5">

<div class="row g-5">

<div class="col-lg-5">

<img
src="<?= $image ?>"
class="img-fluid shadow product-image"
alt="<?= htmlspecialchars($product['nama']) ?>">

</div>

<div class="col-lg-7">

<?php if($product['jenis_produk']=="preorder"): ?>

<span class="badge bg-warning text-dark badge-status">

PRE ORDER

</span>

<?php else: ?>

<span class="badge bg-success badge-status">

READY STOCK

</span>

<?php endif; ?>

<h2 class="fw-bold mt-3">

<?= htmlspecialchars($product['nama']) ?>

</h2>

<p class="text-muted">

<?= htmlspecialchars($product['kategori']) ?>

</p>

<div class="price mb-4">

Rp <?= number_format($product['harga'],0,",",".") ?>

</div>

<div class="info-card mb-4">

<?php if($product['jenis_produk']=="ready"): ?>

<p>

<strong>Stok :</strong>

<?= $product['stok'] ?>

</p>

<?php else: ?>

<p>

<strong>Kuota :</strong>

<?= $product['kuota'] ?>

</p>

<p>

<strong>Periode Pre Order :</strong><br>

<?= date("d M Y",strtotime($product['po_mulai'])) ?>

-

<?= date("d M Y",strtotime($product['po_selesai'])) ?>

</p>

<div class="alert alert-warning mt-3">

<strong>Sisa Waktu Pre Order</strong>

<h4 id="countdown" class="mt-2 mb-0 text-danger">

Memuat...

</h4>

</div>

<?php endif; ?>

<p class="mb-0">

<strong>Kategori :</strong>

<?= htmlspecialchars($product['kategori']) ?>

</p>

</div>

<?php if($isOpen): ?>

<a
href="/bem-store/cart/add?id=<?= $product['id'] ?>"
class="btn btn-success btn-lg">

<i class="bi bi-cart-plus"></i>

Tambah ke Keranjang

</a>

<?php else: ?>

<button
class="btn btn-secondary btn-lg"
disabled>

<i class="bi bi-lock-fill"></i>

Pre Order Ditutup

</button>

<?php endif; ?>

<a
href="/bem-store/products"
class="btn btn-outline-primary btn-lg">

<i class="bi bi-arrow-left"></i>

Kembali

</a>

</div>

</div>

<div class="desc-card">

<h4>

Deskripsi Produk

</h4>

<hr>

<?= nl2br(htmlspecialchars($product['deskripsi'])) ?>

</div>

</div>

<?php if($product['jenis_produk']=="preorder"): ?>

<script>

const endDate = new Date("<?= $product['po_selesai'] ?> 23:59:59").getTime();

const countdown = document.getElementById("countdown");

const timer = setInterval(function(){

const now = new Date().getTime();

const distance = endDate - now;

if(distance <= 0){

clearInterval(timer);

countdown.innerHTML = "PRE ORDER DITUTUP";

return;

}

const days = Math.floor(distance / (1000*60*60*24));

const hours = Math.floor((distance % (1000*60*60*24)) / (1000*60*60));

const minutes = Math.floor((distance % (1000*60*60)) / (1000*60));

const seconds = Math.floor((distance % (1000*60)) / 1000);

countdown.innerHTML =
days + " Hari " +
hours + " Jam " +
minutes + " Menit " +
seconds + " Detik";

},1000);

</script>

<?php endif; ?>

<?php require_once __DIR__.'/../layouts/footer.php'; ?>