<?php require_once __DIR__.'/../layouts/header.php'; ?>
<?php require_once __DIR__.'/../layouts/navbar.php'; ?>

<style>

.cart-card{
    border:none;
    border-radius:15px;
    box-shadow:0 5px 18px rgba(0,0,0,.08);
}

.cart-img{
    width:90px;
    height:90px;
    object-fit:cover;
    border-radius:10px;
}

.qty-box{
    display:flex;
    align-items:center;
    justify-content:center;
    gap:10px;
}

.qty-btn{
    width:35px;
    height:35px;
    border-radius:50%;
    display:flex;
    align-items:center;
    justify-content:center;
    font-weight:bold;
}

.summary-card{
    border:none;
    border-radius:15px;
    box-shadow:0 5px 18px rgba(0,0,0,.08);
    position:sticky;
    top:90px;
}

</style>

<div class="container py-5">

    <h2 class="fw-bold mb-4">

        Keranjang Belanja

    </h2>

<?php if(empty($cart)): ?>

    <div class="card cart-card">

        <div class="card-body text-center py-5">

            <i class="bi bi-cart-x display-1 text-secondary"></i>

            <h4 class="mt-3">

                Keranjang masih kosong

            </h4>

            <p class="text-muted">

                Yuk mulai belanja atribut BEM.

            </p>

            <a
                href="/bem-store/products"
                class="btn btn-primary">

                Belanja Sekarang

            </a>

        </div>

    </div>

<?php else: ?>

<div class="row">

<div class="col-lg-8">

<div class="card cart-card">

<div class="card-body">

<table class="table align-middle">

<thead>

<tr>

<th>Produk</th>

<th width="150">Harga</th>

<th width="170">Jumlah</th>

<th width="160">Subtotal</th>

<th width="90"></th>

</tr>

</thead>

<tbody>

<?php foreach($cart as $item): ?>

<tr>

<td>

<div class="d-flex align-items-center">

<img
src="/bem-store/assets/images/produk/<?= $item['gambar'] ?>"
class="cart-img me-3">

<div>

<h6 class="mb-1">

<?= htmlspecialchars($item['nama']) ?>

</h6>

<small class="text-muted">

ID Produk :
<?= $item['id'] ?>

</small>

</div>

</div>

</td>

<td>

Rp <?= number_format($item['harga'],0,",",".") ?>

</td>

<td>

<div class="qty-box">

<a
href="/bem-store/cart/decrease?id=<?= $item['id'] ?>"
class="btn btn-outline-danger qty-btn">

-

</a>

<strong>

<?= $item['qty'] ?>

</strong>

<a
href="/bem-store/cart/increase?id=<?= $item['id'] ?>"
class="btn btn-outline-success qty-btn">

+

</a>

</div>

</td>

<td>

<strong>

Rp <?= number_format($item['harga']*$item['qty'],0,",",".") ?>

</strong>

</td>

<td>

<a
href="/bem-store/cart/remove?id=<?= $item['id'] ?>"
onclick="return confirm('Hapus produk?')"
class="btn btn-outline-danger btn-sm">

<i class="bi bi-trash"></i>

</a>

</td>

</tr>

<?php endforeach; ?>

</tbody>

</table>

</div>

</div>

</div>

<div class="col-lg-4">

<div class="card summary-card">

    <div class="card-body">

        <h4 class="mb-4">

            Ringkasan Belanja

        </h4>

        <hr>

        <?php
        $totalProduk = 0;

        foreach ($cart as $item) {
            $totalProduk += $item['qty'];
        }
        ?>

        <div class="d-flex justify-content-between">

            <span>Total Produk</span>

            <strong>

                <?= $totalProduk ?>

            </strong>

        </div>

        <hr>

        <div class="d-flex justify-content-between">

            <span>Total Bayar</span>

            <h4 class="text-primary">

                Rp <?= number_format($total,0,",",".") ?>

            </h4>

        </div>

        <a
            href="/bem-store/checkout"
            class="btn btn-success w-100 btn-lg mt-4">

            <i class="bi bi-credit-card"></i>

            Checkout

        </a>

        <a
            href="/bem-store/cart/clear"
            onclick="return confirm('Kosongkan keranjang?')"
            class="btn btn-outline-danger w-100 mt-2">

            Kosongkan Keranjang

        </a>

    </div>

</div>

</div>

<?php endif; ?>

</div>

<?php require_once __DIR__.'/../layouts/footer.php'; ?>