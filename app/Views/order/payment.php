<?php require_once __DIR__.'/../layouts/header.php'; ?>
<?php require_once __DIR__.'/../layouts/navbar.php'; ?>

<div class="container py-5">

    <h2 class="mb-4">

        Upload Bukti Pembayaran

    </h2>

    <div class="card shadow">

        <div class="card-body">

            <div class="alert alert-info">

                <h5>Silakan Transfer ke Rekening Berikut</h5>

                <hr>

                <strong>Bank BCA</strong><br>

                No Rekening :
                <strong>1234567890</strong><br>

                Atas Nama :
                <strong>BEM Store Universitas Markandeya</strong>

            </div>

            <form
                action="/bem-store/payment/upload"
                method="POST"
                enctype="multipart/form-data">

                <input
                    type="hidden"
                    name="id"
                    value="<?= $order['id'] ?>">

                <div class="mb-3">

                    <label>Bukti Transfer</label>

                    <input
                        type="file"
                        name="bukti"
                        class="form-control"
                        required>

                </div>

                <button
                    class="btn btn-success">

                    Upload Bukti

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

<?php require_once __DIR__.'/../layouts/footer.php'; ?>