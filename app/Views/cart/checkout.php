<?php require_once __DIR__.'/../layouts/header.php'; ?>
<?php require_once __DIR__.'/../layouts/navbar.php'; ?>

<style>

.checkout-card{
    border:none;
    border-radius:15px;
    box-shadow:0 5px 18px rgba(0,0,0,.08);
}

.summary-card{
    border:none;
    border-radius:15px;
    box-shadow:0 5px 18px rgba(0,0,0,.08);
    position:sticky;
    top:90px;
}

.form-label{
    font-weight:600;
}

.total-price{
    font-size:30px;
    font-weight:bold;
    color:#0d6efd;
}

</style>

<div class="container py-5">

    <h2 class="fw-bold mb-4">

        Checkout Pesanan

    </h2>

    <div class="row">

        <!-- FORM -->

        <div class="col-lg-8">

            <div class="card checkout-card">

                <div class="card-body p-4">

                    <form
                        method="POST"
                        action="/bem-store/checkout/store">

                        <h5 class="mb-4">

                            Data Penerima

                        </h5>

                        <div class="mb-3">

                            <label class="form-label">

                                Nama Penerima

                            </label>

                            <input
                                type="text"
                                name="nama_penerima"
                                class="form-control"
                                required>

                        </div>

                        <div class="mb-3">

                            <label class="form-label">

                                Nomor HP

                            </label>

                            <input
                                type="text"
                                name="no_hp"
                                class="form-control"
                                placeholder="08xxxxxxxxxx"
                                required>

                        </div>

                        <div class="mb-4">

                            <label class="form-label">

                                Alamat Lengkap

                            </label>

                            <textarea
                                name="alamat"
                                class="form-control"
                                rows="5"
                                required></textarea>

                        </div>

                        <button
                            class="btn btn-success btn-lg">

                            <i class="bi bi-bag-check"></i>

                            Buat Pesanan

                        </button>

                        <a
                            href="/bem-store/cart"
                            class="btn btn-outline-secondary btn-lg">

                            Kembali

                        </a>

                    </form>

                </div>

            </div>

        </div>

        <!-- RINGKASAN -->

        <div class="col-lg-4">

            <div class="card summary-card">

                <div class="card-body">

                    <h5 class="mb-4">

                        Ringkasan Pembayaran

                    </h5>

                    <hr>

                    <div class="d-flex justify-content-between mb-3">

                        <span>Total Belanja</span>

                        <strong>

                            Rp <?= number_format($total,0,",",".") ?>

                        </strong>

                    </div>

                    <div class="d-flex justify-content-between mb-3">

                        <span>Biaya Admin</span>

                        <strong class="text-success">

                            Gratis

                        </strong>

                    </div>

                    <hr>

                    <div class="text-center">

                        <small class="text-muted">

                            Total Pembayaran

                        </small>

                        <div class="total-price">

                            Rp <?= number_format($total,0,",",".") ?>

                        </div>

                    </div>

                    <hr>

                    <div class="alert alert-warning mb-0">

                        <strong>Informasi</strong>

                        <br>

                        Setelah pesanan dibuat, silakan lakukan pembayaran dan unggah bukti transfer pada menu <strong>Pesanan</strong>.

                    </div>

                </div>

            </div>

        </div>

    </div>

</div>

<?php require_once __DIR__.'/../layouts/footer.php'; ?>