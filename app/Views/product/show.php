<?php require_once __DIR__ . '/../layouts/header.php'; ?>
<?php require_once __DIR__ . '/../layouts/navbar.php'; ?>

<div class="container py-5">

    <div class="row">

        <!-- Gambar Produk -->

        <div class="col-md-5">

            <?php if(!empty($product['gambar'])): ?>

                <img
                    src="/bem-store/assets/images/produk/<?= $product['gambar'] ?>"
                    class="img-fluid rounded shadow">

            <?php else: ?>

                <img
                    src="https://via.placeholder.com/500x500"
                    class="img-fluid rounded shadow">

            <?php endif; ?>

        </div>

        <!-- Detail Produk -->

        <div class="col-md-7">

            <h2>

                <?= htmlspecialchars($product['nama']) ?>

            </h2>

            <h3 class="text-primary mb-3">

                Rp <?= number_format($product['harga'],0,',','.') ?>

            </h3>

            <p>

                <strong>Kategori :</strong>

                <?= htmlspecialchars($product['kategori']) ?>

            </p>

            <p>

                <strong>Status Produk :</strong>

                <?php if($product['jenis_produk']=="ready"): ?>

                    <span class="badge bg-success">

                        READY STOCK

                    </span>

                <?php else: ?>

                    <span class="badge bg-warning text-dark">

                        PRE ORDER

                    </span>

                <?php endif; ?>

            </p>

            <?php if($product['jenis_produk']=="ready"): ?>

                <p>

                    <strong>Stok :</strong>

                    <?= $product['stok'] ?>

                </p>

            <?php endif; ?>


            <?php if($product['jenis_produk']=="preorder"): ?>

                <div class="card mb-3">

                    <div class="card-body">

                        <h5 class="mb-3">

                            Informasi Pre Order

                        </h5>

                        <p>

                            <strong>Mulai :</strong>

                            <?= date('d M Y',strtotime($product['po_mulai'])) ?>

                        </p>

                        <p>

                            <strong>Selesai :</strong>

                            <?= date('d M Y',strtotime($product['po_selesai'])) ?>

                        </p>

                        <p>

                            <strong>Kuota :</strong>

                            <?= $product['kuota'] ?>

                        </p>

                        <p>

                            <strong>Status :</strong>

                            <?php if($isOpen): ?>

                                <span class="badge bg-success">

                                    PRE ORDER DIBUKA

                                </span>

                            <?php else: ?>

                                <span class="badge bg-danger">

                                    PRE ORDER DITUTUP

                                </span>

                            <?php endif; ?>

                        </p>

                    </div>

                </div>

            <?php endif; ?>

            <hr>

            <h5>

                Deskripsi Produk

            </h5>

            <p>

                <?= nl2br(htmlspecialchars($product['deskripsi'])) ?>

            </p>

            <hr>

            <?php if($product['status']=="aktif"): ?>

                <?php if($isOpen): ?>

                    <form
                        method="POST"
                        action="/bem-store/cart/add">

                        <input
                            type="hidden"
                            name="product_id"
                            value="<?= $product['id'] ?>">

                        <div class="row">

                            <div class="col-md-3">

                                <input
                                    type="number"
                                    name="qty"
                                    value="1"
                                    min="1"
                                    class="form-control">

                            </div>

                            <div class="col-md-5">

                                <button
                                    class="btn btn-primary">

                                    Tambah ke Keranjang

                                </button>

                            </div>

                        </div>

                    </form>

                <?php else: ?>

                    <button
                        class="btn btn-danger"
                        disabled>

                        PRE ORDER DITUTUP

                    </button>

                <?php endif; ?>

            <?php else: ?>

                <button
                    class="btn btn-secondary"
                    disabled>

                    Produk Tidak Aktif

                </button>

            <?php endif; ?>

        </div>

    </div>

</div>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>