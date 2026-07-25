<?php require_once __DIR__ . '/../../layouts/header.php'; ?>
<?php require_once __DIR__ . '/../../layouts/navbar.php'; ?>

<div class="container py-5">

    <h2 class="mb-4">
        Edit Produk
    </h2>

    <form
        method="POST"
        action="/bem-store/admin/products/update"
        enctype="multipart/form-data">

        <input
            type="hidden"
            name="id"
            value="<?= $product['id'] ?>">

        <div class="mb-3">

            <label>Nama Produk</label>

            <input
                type="text"
                name="nama"
                class="form-control"
                value="<?= htmlspecialchars($product['nama']) ?>"
                required>

        </div>

        <div class="mb-3">

            <label>Kategori</label>

            <select
                name="category_id"
                class="form-control">

                <?php foreach($categories as $category): ?>

                    <option
                        value="<?= $category['id'] ?>"
                        <?= $category['id']==$product['category_id']?'selected':'' ?>>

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
                rows="4"><?= htmlspecialchars($product['deskripsi']) ?></textarea>

        </div>

        <div class="mb-3">

            <label>Harga</label>

            <input
                type="number"
                name="harga"
                class="form-control"
                value="<?= $product['harga'] ?>">

        </div>

        <div class="mb-3">

            <label>Stok</label>

            <input
                type="number"
                name="stok"
                class="form-control"
                value="<?= $product['stok'] ?>">

        </div>

        <div class="mb-3">

            <label>Status</label>

            <select
                name="status"
                class="form-control">

                <option
                    value="aktif"
                    <?= $product['status']=="aktif"?"selected":"" ?>>

                    Aktif

                </option>

                <option
                    value="nonaktif"
                    <?= $product['status']=="nonaktif"?"selected":"" ?>>

                    Nonaktif

                </option>

            </select>

        </div>

        <!-- ========================= -->
        <!-- Jenis Produk -->
        <!-- ========================= -->

        <div class="mb-3">

            <label>Jenis Produk</label>

            <select
                name="jenis_produk"
                id="jenis_produk"
                class="form-control">

                <option
                    value="ready"
                    <?= $product['jenis_produk']=="ready"?"selected":"" ?>>

                    Ready Stock

                </option>

                <option
                    value="preorder"
                    <?= $product['jenis_produk']=="preorder"?"selected":"" ?>>

                    Pre Order

                </option>

            </select>

        </div>

        <!-- ========================= -->
        <!-- Field Pre Order -->
        <!-- ========================= -->

        <div id="preorderField">

            <div class="mb-3">

                <label>Mulai Pre Order</label>

                <input
                    type="date"
                    name="po_mulai"
                    value="<?= $product['po_mulai'] ?>"
                    class="form-control">

            </div>

            <div class="mb-3">

                <label>Selesai Pre Order</label>

                <input
                    type="date"
                    name="po_selesai"
                    value="<?= $product['po_selesai'] ?>"
                    class="form-control">

            </div>

            <div class="mb-3">

                <label>Kuota</label>

                <input
                    type="number"
                    name="kuota"
                    value="<?= $product['kuota'] ?>"
                    class="form-control">

            </div>

        </div>

        <div class="mb-3">

            <label>Gambar Saat Ini</label>

            <br>

            <?php if($product['gambar']): ?>

                <img
                    src="/bem-store/assets/images/produk/<?= $product['gambar'] ?>"
                    width="120">

            <?php endif; ?>

        </div>

        <div class="mb-3">

            <label>Ganti Gambar (Opsional)</label>

            <input
                type="file"
                name="gambar"
                class="form-control">

        </div>

        <button
            class="btn btn-primary">

            Update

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

function togglePreorder()
{
    if(jenis.value==="preorder")
    {
        preorderField.style.display="block";
    }
    else
    {
        preorderField.style.display="none";
    }
}

jenis.addEventListener("change",togglePreorder);

togglePreorder();

</script>

<?php require_once __DIR__ . '/../../layouts/footer.php'; ?>