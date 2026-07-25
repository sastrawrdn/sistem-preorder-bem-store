<?php require_once __DIR__.'/../layouts/header.php'; ?>
<?php require_once __DIR__.'/../layouts/navbar.php'; ?>

<style>

.hero{
    background:linear-gradient(135deg,#0d6efd,#2faaee);
    color:#fff;
    border-radius:20px;
    padding:70px 40px;
    margin-bottom:60px;
}

.hero h1{
    font-size:48px;
    font-weight:700;
    color:#fff;
}

.hero p{
    font-size:18px;
    opacity:.95;
}

.product-card{
    border:none;
    border-radius:18px;
    overflow:hidden;
    transition:.3s;
}

.product-card:hover{
    transform:translateY(-8px);
    box-shadow:0 15px 35px rgba(0,0,0,.15);
}

.product-card img{
    height:260px;
    object-fit:cover;
}

.price{
    font-size:22px;
    font-weight:bold;
    color:#0d6efd;
}

.badge-po{
    position:absolute;
    top:10px;
    right:10px;
    border-radius:20px;
    padding:6px 12px;
    font-size:12px;
}

.feature-card{
    transition:.3s;
    border:none;
    border-radius:18px;
}

.feature-card:hover{
    transform:translateY(-6px);
    box-shadow:0 15px 35px rgba(0,0,0,.15);
}

</style>

<div class="container py-5">

    <!-- HERO -->

    <div class="hero text-center">

        <h1>

            Selamat Datang di
            <br>
            BEM Store Universitas Markandeya

        </h1>

        <p class="mt-3">

            Temukan berbagai merchandise resmi BEM Universitas Markandeya.
            Mulai dari kaos, jaket, totebag, topi hingga produk Pre Order.

        </p>

        <a
            href="/bem-store/products"
            class="btn btn-light btn-lg mt-3">

            Belanja Sekarang

        </a>

    </div>

    <!-- STATISTIK -->

    <div class="row text-center mb-5">

        <div class="col-md-3 mb-3">

            <div class="card shadow border-0 py-4">

                <h2 class="text-primary fw-bold">

                    <?= $totalProduct ?>

                </h2>

                <p class="mb-0">

                    Produk

                </p>

            </div>

        </div>

        <div class="col-md-3 mb-3">

            <div class="card shadow border-0 py-4">

                <h2 class="text-success fw-bold">

                    <?= $totalOrder ?>

                </h2>

                <p class="mb-0">

                    Pesanan

                </p>

            </div>

        </div>

        <div class="col-md-3 mb-3">

            <div class="card shadow border-0 py-4">

                <h2 class="text-warning fw-bold">

                    <?= $totalUser ?>

                </h2>

                <p class="mb-0">

                    Pengguna

                </p>

            </div>

        </div>

        <div class="col-md-3 mb-3">

            <div class="card shadow border-0 py-4">

                <h2 class="text-danger fw-bold">

                    Resmi

                </h2>

                <p class="mb-0">

                    Merchandise BEM

                </p>

            </div>

        </div>

    </div>

    <!-- PRODUK TERBARU -->

    <div class="d-flex justify-content-between align-items-center mb-4">

        <h2 class="fw-bold">

            Produk Terbaru

        </h2>

        <a
            href="/bem-store/products"
            class="btn btn-outline-primary">

            Lihat Semua

        </a>

    </div>

    <div class="row">

        <?php foreach($latestProducts as $product): ?>

            <?php

            $image = !empty($product['gambar'])
                ? "/bem-store/assets/images/produk/".$product['gambar']
                : "/bem-store/assets/images/no-image.png";

            ?>

            <div class="col-lg-3 col-md-6 mb-4">

                <div class="card product-card shadow h-100 position-relative">

                    <?php if($product['jenis_produk']=="preorder"): ?>

                        <span class="badge bg-warning text-dark badge-po">

                            PRE ORDER

                        </span>

                    <?php else: ?>

                        <span class="badge bg-success badge-po">

                            READY

                        </span>

                    <?php endif; ?>

                    <img
                        src="<?= $image ?>"
                        class="card-img-top">

                    <div class="card-body d-flex flex-column">

                        <h5 class="fw-bold">

                            <?= htmlspecialchars($product['nama']) ?>

                        </h5>

                        <small class="text-muted">

                            <?= htmlspecialchars($product['kategori']) ?>

                        </small>

                        <div class="price mt-2">

                            Rp <?= number_format($product['harga'],0,",",".") ?>

                        </div>

                        <a
                            href="/bem-store/product?slug=<?= urlencode($product['slug']) ?>"
                            class="btn btn-primary mt-auto">

                            Lihat Detail

                        </a>

                    </div>

                </div>

            </div>

        <?php endforeach; ?>

    </div>

    <!-- KEUNGGULAN -->

    <div class="mt-5">

        <h2 class="fw-bold text-center mb-5">

            Kenapa Memilih BEM Store?

        </h2>

        <div class="row">

            <div class="col-md-3 mb-4">

                <div class="card feature-card shadow p-4 text-center h-100">

                    <i class="bi bi-patch-check-fill text-primary display-4"></i>

                    <h5 class="mt-3">

                        Produk Resmi

                    </h5>

                    <p class="text-muted">

                        Merchandise resmi BEM Universitas Markandeya.

                    </p>

                </div>

            </div>

            <div class="col-md-3 mb-4">

                <div class="card feature-card shadow p-4 text-center h-100">

                    <i class="bi bi-award-fill text-success display-4"></i>

                    <h5 class="mt-3">

                        Kualitas Premium

                    </h5>

                    <p class="text-muted">

                        Menggunakan bahan pilihan yang nyaman dipakai.

                    </p>

                </div>

            </div>

            <div class="col-md-3 mb-4">

                <div class="card feature-card shadow p-4 text-center h-100">

                    <i class="bi bi-credit-card-fill text-warning display-4"></i>

                    <h5 class="mt-3">

                        Pembayaran Mudah

                    </h5>

                    <p class="text-muted">

                        Transfer bank dengan upload bukti pembayaran.

                    </p>

                </div>

            </div>

            <div class="col-md-3 mb-4">

                <div class="card feature-card shadow p-4 text-center h-100">

                    <i class="bi bi-truck text-danger display-4"></i>

                    <h5 class="mt-3">

                        Pengiriman Cepat

                    </h5>

                    <p class="text-muted">

                        Pesanan diproses setelah pembayaran diverifikasi.

                    </p>

                </div>

            </div>

        </div>

    </div>

</div>

<?php require_once __DIR__.'/../layouts/footer.php'; ?>