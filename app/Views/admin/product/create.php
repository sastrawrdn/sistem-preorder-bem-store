<?php require_once __DIR__ . '/../../layouts/header.php'; ?>

<?php require_once __DIR__ . '/../../layouts/navbar.php'; ?>

<div class="container py-5">

    <h2 class="mb-4">
        Tambah Produk
    </h2>

    <form
        method="POST"
        action="/bem-store/admin/products/store"
        enctype="multipart/form-data">

        <div class="mb-3">

            <label>Nama Produk</label>

            <input
                type="text"
                name="nama"
                class="form-control"
                required>

        </div>

        <div class="mb-3">

            <label>Kategori</label>

            <select
                name="category_id"
                class="form-control"
                required>

                <?php foreach($categories as $category): ?>

                    <option value="<?= $category['id'] ?>">
                        <?= htmlspecialchars($category['nama']) ?>
                    </option>

                <?php endforeach; ?>

            </select>

        </div>

        <div class="mb-3">

            <label>Deskripsi</label>

            <textarea
                name="deskripsi"
                class="form-control"
                rows="4"></textarea>

        </div>

        <div class="mb-3">

            <label>Harga</label>

            <input
                type="number"
                name="harga"
                class="form-control"
                required>

        </div>

        <div class="mb-3">

            <label>Stok</label>

            <input
                type="number"
                name="stok"
                class="form-control"
                value="0"
                required>

        </div>

        <div class="mb-3">

            <label>Status</label>

            <select
                name="status"
                class="form-control">

                <option value="aktif">
                    Aktif
                </option>

                <option value="nonaktif">
                    Nonaktif
                </option>

            </select>

        </div>

        <!-- Jenis Produk -->

        <div class="mb-3">

            <label>Jenis Produk</label>

            <select
                name="jenis_produk"
                id="jenis_produk"
                class="form-control">

                <option value="ready">
                    Ready Stock
                </option>

                <option value="preorder">
                    Pre Order
                </option>

            </select>

        </div>

        <!-- Field Pre Order -->

        <div id="preorderField" style="display:none;">

            <div class="mb-3">

                <label>Mulai Pre Order</label>

                <input
                    type="date"
                    name="po_mulai"
                    class="form-control">

            </div>

            <div class="mb-3">

                <label>Selesai Pre Order</label>

                <input
                    type="date"
                    name="po_selesai"
                    class="form-control">

            </div>

            <div class="mb-3">

                <label>Kuota Pre Order</label>

                <input
                    type="number"
                    name="kuota"
                    value="0"
                    class="form-control">

            </div>

        </div>

        <div class="mb-3">

            <label>Gambar Produk</label>

            <input
                type="file"
                name="gambar"
                class="form-control">

        </div>

        <button
            class="btn btn-primary">

            Simpan Produk

        </button>

        <a
            href="/bem-store/admin/products"
            class="btn btn-secondary">

            Kembali

        </a>

    </form>

</div>

<script>

const jenis = document.getElementById("jenis_produk");
const preorderField = document.getElementById("preorderField");

function togglePreOrder()
{
    if (jenis.value === "preorder")
    {
        preorderField.style.display = "block";
    }
    else
    {
        preorderField.style.display = "none";
    }
}

jenis.addEventListener("change", togglePreOrder);

togglePreOrder();

</script>

<?php require_once __DIR__ . '/../../layouts/footer.php'; ?>