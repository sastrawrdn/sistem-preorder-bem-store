<?php require_once __DIR__.'/../../layouts/header.php'; ?>
<?php require_once __DIR__.'/../../layouts/navbar.php'; ?>

<div class="container py-5">

    <h2 class="mb-4">

        Edit Kategori

    </h2>

    <form
    method="POST"
    action="/bem-store/admin/categories/update">

        <input
        type="hidden"
        name="id"
        value="<?= $category['id'] ?>">

        <div class="mb-3">

            <label>Nama Kategori</label>

            <input
            type="text"
            name="nama"
            class="form-control"
            value="<?= htmlspecialchars($category['nama']) ?>"
            required>

        </div>

        <button class="btn btn-primary">

            Update

        </button>

        <a href="/bem-store/admin/categories"
        class="btn btn-secondary">

            Kembali

        </a>

    </form>

</div>

<?php require_once __DIR__.'/../../layouts/footer.php'; ?>