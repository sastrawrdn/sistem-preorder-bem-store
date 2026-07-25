<?php require_once __DIR__.'/../layouts/header.php'; ?>
<?php require_once __DIR__.'/../layouts/navbar.php'; ?>
<?php

error_reporting(E_ALL);
ini_set('display_errors', 1);

?>

<style>

.product-card{
    transition:.3s;
    border:none;
    border-radius:15px;
    overflow:hidden;
}

.product-card:hover{
    transform:translateY(-8px);
    box-shadow:0 15px 35px rgba(0,0,0,.15);
}

.product-card img{
    transition:.4s;
}

.product-card:hover img{
    transform:scale(1.05);
}

.badge-po{
    position:absolute;
    top:12px;
    right:12px;
    z-index:99;
    font-size:13px;
    padding:7px 12px;
    border-radius:30px;
}

.price{
    color:#0d6efd;
    font-size:26px;
    font-weight:bold;
}

.category{
    color:#777;
    font-size:14px;
}

.stock{
    font-size:14px;
    color:#666;
}

.progress{
    height:8px;
    border-radius:10px;
}

</style>

<div class="container py-5">

    <h2 class="text-center fw-bold mb-5">

        Katalog Produk

    </h2>

    <div class="row justify-content-center mb-5">

        <div class="col-lg-8">

            <form method="GET" action="/bem-store/products">

                <div class="row g-2">

                    <div class="col-md-5">

                        <input
                            type="text"
                            name="keyword"
                            class="form-control"
                            placeholder="Cari Produk..."
                            value="<?= htmlspecialchars($keyword ?? '') ?>">

                    </div>

                    <div class="col-md-5">

                        <select
                            name="category"
                            class="form-select">

                            <option value="">

                                Semua Kategori

                            </option>

                            <?php foreach($categories as $cat): ?>

                                <option
                                    value="<?= $cat['id'] ?>"
                                    <?= ($category==$cat['id']) ? 'selected' : '' ?>>

                                    <?= htmlspecialchars($cat['nama']) ?>

                                </option>

                            <?php endforeach; ?>

                        </select>

                    </div>

                    <div class="col-md-2">

                        <button class="btn btn-primary w-100">

                            <i class="bi bi-search"></i>

                            Cari

                        </button>

                    </div>

                </div>

            </form>

        </div>

    </div>

    <?php if(empty($products)): ?>

        <div class="alert alert-warning text-center">

            Produk tidak ditemukan.

        </div>

    <?php else: ?>

        <div class="row">

            <?php foreach($products as $product): ?>

                <?php

                $image = !empty($product['gambar'])
                    ? "/bem-store/assets/images/produk/".$product['gambar']
                    : "/bem-store/assets/images/no-image.png";

                ?>

                <div class="col-lg-3 col-md-4 col-sm-6 mb-4">

                    <div class="card shadow product-card h-100 position-relative">

                        <?php if($product['jenis_produk']=="preorder"): ?>

                            <span class="badge bg-warning text-dark badge-po">

                                PRE ORDER

                            </span>

                        <?php else: ?>

                            <span class="badge bg-success badge-po">

                                READY STOCK

                            </span>

                        <?php endif; ?>

                        <img
                            src="<?= $image ?>"
                            class="card-img-top"
                            style="height:260px;object-fit:cover;"
                            alt="<?= htmlspecialchars($product['nama']) ?>">

                        <div class="card-body d-flex flex-column">

                            <h5 class="fw-bold">

                                <?= htmlspecialchars($product['nama']) ?>

                            </h5>

                            <div class="category mb-2">

                                <?= htmlspecialchars($product['kategori']) ?>

                            </div>

                            <div class="price mb-2">

                                Rp <?= number_format($product['harga'],0,",",".") ?>

                            </div>

                            <?php if($product['jenis_produk']=="ready"): ?>

                                <div class="stock mb-3">

                                    <i class="bi bi-box-seam"></i>

                                    Stok :

                                    <strong>

                                        <?= $product['stok'] ?>

                                    </strong>

                                </div>

                            <?php else: ?>

                                <?php

                                $kuotaMaksimal = 300;

                                $terjual = $kuotaMaksimal - $product['kuota'];

                                if($terjual < 0){
                                    $terjual = 0;
                                }

                                $persen = ($terjual / $kuotaMaksimal) * 100;

                                if($persen > 100){
                                    $persen = 100;
                                }

                                ?>

                                <small class="mb-1">

                                    Kuota

                                    <strong>

                                        <?= $product['kuota'] ?>

                                    </strong>

                                    / <?= $kuotaMaksimal ?>

                                </small>

                                <div class="progress mb-2">

                                    <div
                                        class="progress-bar bg-warning"
                                        style="width:<?= $persen ?>%">

                                    </div>

                                </div>

                                <small class="text-danger d-block mb-2">

                                    Sisa

                                    <?= $product['kuota'] ?>

                                    pcs

                                </small>

                                <small class="text-muted">

                                    <i class="bi bi-calendar-event"></i>

                                    <?= date("d M",strtotime($product['po_mulai'])) ?>

                                    -

                                    <?= date("d M Y",strtotime($product['po_selesai'])) ?>

                                </small>

                            <?php endif; ?>

                            <a
                                href="/bem-store/product?slug=<?= urlencode($product['slug']) ?>"
                                class="btn btn-primary mt-auto w-100">

                                Lihat Detail

                            </a>

                        </div>

                    </div>

                </div>

            <?php endforeach; ?>

        </div>

    <?php endif; ?>

</div>

<?php require_once __DIR__.'/../layouts/footer.php'; ?>