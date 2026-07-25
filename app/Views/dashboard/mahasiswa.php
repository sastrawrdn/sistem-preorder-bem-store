<?php require_once __DIR__.'/../layouts/header.php'; ?>
<?php require_once __DIR__.'/../layouts/navbar.php'; ?>

<div class="container py-5">

    <div class="mb-4">

        <h2 class="fw-bold">

            Dashboard Mahasiswa

        </h2>

        <p class="text-muted">

            Selamat datang kembali,

            <strong><?= htmlspecialchars($user['nama']) ?></strong> 👋

        </p>

    </div>

    <div class="row g-4">

        <div class="col-lg-4">

            <div class="card border-0 shadow-sm h-100">

                <div class="card-body text-center">

                    <i class="bi bi-bag-check-fill text-primary" style="font-size:60px;"></i>

                    <h4 class="mt-3">

                        Belanja Produk

                    </h4>

                    <p class="text-muted">

                        Lihat seluruh merchandise BEM Store.

                    </p>

                    <a href="/bem-store/products" class="btn btn-primary">

                        Lihat Produk

                    </a>

                </div>

            </div>

        </div>

        <div class="col-lg-4">

            <div class="card border-0 shadow-sm h-100">

                <div class="card-body text-center">

                    <i class="bi bi-cart-check-fill text-success" style="font-size:60px;"></i>

                    <h4 class="mt-3">

                        Pesanan Saya

                    </h4>

                    <p class="text-muted">

                        Lihat status pesanan yang pernah dibuat.

                    </p>

                    <a href="/bem-store/orders" class="btn btn-success">

                        Lihat Pesanan

                    </a>

                </div>

            </div>

        </div>

        <div class="col-lg-4">

            <div class="card border-0 shadow-sm h-100">

                <div class="card-body text-center">

                    <i class="bi bi-person-circle text-warning" style="font-size:60px;"></i>

                    <h4 class="mt-3">

                        Akun Saya

                    </h4>

                    <p class="text-muted">

                        Login sebagai:

                    </p>

                    <h5>

                        <?= htmlspecialchars($user['email']) ?>

                    </h5>

                </div>

            </div>

        </div>

    </div>

</div>

<?php require_once __DIR__.'/../layouts/footer.php'; ?>