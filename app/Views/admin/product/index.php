<?php require_once __DIR__ . '/../../layouts/header.php'; ?>
<?php require_once __DIR__ . '/../../layouts/navbar.php'; ?>

<div class="container py-5">

    <div class="d-flex justify-content-between align-items-center mb-4">

        <h2>Kelola Produk</h2>

        <a href="/bem-store/admin/products/create"
           class="btn btn-primary">

            + Tambah Produk

        </a>

    </div>

    <?php if(empty($products)): ?>

        <div class="alert alert-info">

            Belum ada produk.

        </div>

    <?php else: ?>

        <div class="table-responsive">

            <table class="table table-bordered table-striped align-middle">

                <thead class="table-dark">

                    <tr>

                        <th>No</th>

                        <th>Gambar</th>

                        <th>Nama Produk</th>

                        <th>Kategori</th>

                        <th>Harga</th>

                        <th>Stok</th>

                        <th>Status</th>

                        <th width="170">Aksi</th>

                    </tr>

                </thead>

                <tbody>

                <?php $no = 1; ?>

                <?php foreach($products as $product): ?>

                    <tr>

                        <td><?= $no++ ?></td>

                        <td width="100">

                            <?php if(!empty($product['gambar'])): ?>

                                <img
                                    src="/bem-store/assets/images/produk/<?= $product['gambar'] ?>"
                                    class="img-thumbnail"
                                    width="80">

                            <?php else: ?>

                                <span class="text-muted">
                                    Tidak ada gambar
                                </span>

                            <?php endif; ?>

                        </td>

                        <td>

                            <?= htmlspecialchars($product['nama']) ?>

                        </td>

                        <td>

                            <?= htmlspecialchars($product['kategori'] ?? '-') ?>

                        </td>

                        <td>

                            Rp <?= number_format($product['harga'],0,",",".") ?>

                        </td>

                        <td>

                            <?= $product['stok'] ?>

                        </td>

                        <td>

                            <?php if($product['status']=="aktif"): ?>

                                <span class="badge bg-success">

                                    Aktif

                                </span>

                            <?php else: ?>

                                <span class="badge bg-secondary">

                                    Nonaktif

                                </span>

                            <?php endif; ?>

                        </td>

                        <td>

                            <a
                                href="/bem-store/admin/products/edit?id=<?= $product['id'] ?>"
                                class="btn btn-warning btn-sm">

                                Edit

                            </a>

                            <a
                                href="/bem-store/admin/products/delete?id=<?= $product['id'] ?>"
                                class="btn btn-danger btn-sm btn-delete">

                                Hapus

                            </a>

                        </td>

                    </tr>

                <?php endforeach; ?>

                </tbody>

            </table>

        </div>

    <?php endif; ?>

</div>

<?php require_once __DIR__ . '/../../layouts/footer.php'; ?>

<script>

alert(typeof Swal);

Swal.fire({
    title: "Tes",
    text: "SweetAlert Berhasil",
    icon: "success"
});


</script>