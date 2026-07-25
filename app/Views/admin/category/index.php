<?php require_once __DIR__.'/../../layouts/header.php'; ?>
<?php require_once __DIR__.'/../../layouts/navbar.php'; ?>

<div class="container py-5">

    <div class="d-flex justify-content-between mb-3">

        <h2>Kelola Kategori</h2>

        <a href="/bem-store/admin/categories/create"
        class="btn btn-primary">

            Tambah Kategori

        </a>

    </div>

    <table class="table table-bordered table-hover">

        <thead class="table-dark">

            <tr>

                <th width="70">ID</th>
                <th>Nama Kategori</th>
                <th width="180">Aksi</th>

            </tr>

        </thead>

        <tbody>

        <?php foreach($categories as $category): ?>

            <tr>

                <td><?= $category['id'] ?></td>

                <td><?= htmlspecialchars($category['nama']) ?></td>

                <td>

                    <a href="/bem-store/admin/categories/edit?id=<?= $category['id'] ?>"
                    class="btn btn-warning btn-sm">

                        Edit

                    </a>

                    <a href="/bem-store/admin/categories/delete?id=<?= $category['id'] ?>"
                    class="btn btn-danger btn-sm"
                    onclick="return confirm('Yakin ingin menghapus kategori ini?')">

                        Hapus

                    </a>

                </td>

            </tr>

        <?php endforeach; ?>

        </tbody>

    </table>

</div>

<?php require_once __DIR__.'/../../layouts/footer.php'; ?>