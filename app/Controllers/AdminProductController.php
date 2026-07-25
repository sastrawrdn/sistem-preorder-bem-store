<?php

namespace App\Controllers;

use App\Models\Product;
use App\Models\Category;

class AdminProductController extends BaseAdminController
{
    private Product $product;
    private Category $category;

    public function __construct()
    {
        parent::__construct();

        $this->product = new Product();
        $this->category = new Category();
    }

    public function index()
    {
        $this->view(
            "admin/product/index",
            [
                "title" => "Kelola Produk",
                "products" => $this->product->latest()
            ]
        );
    }

    public function create()
    {
        $this->view(
            "admin/product/create",
            [
                "title" => "Tambah Produk",
                "categories" => $this->category->all()
            ]
        );
    }

    public function edit()
    {
        $id = $_GET['id'] ?? null;

        if (!$id) {
            header("Location:/bem-store/admin/products");
            exit;
        }

        $product = $this->product->find($id);

        if (!$product) {
            header("Location:/bem-store/admin/products");
            exit;
        }

        $this->view(
            "admin/product/edit",
            [
                "title" => "Edit Produk",
                "product" => $product,
                "categories" => $this->category->all()
            ]
        );
    }

    public function store()
    {
        if ($_SERVER['REQUEST_METHOD'] !== "POST") {
            header("Location:/bem-store/admin/products");
            exit;
        }

        $gambar = null;

        if (!empty($_FILES['gambar']['name'])) {

            $folder = "assets/images/produk/";

            if (!is_dir($folder)) {
                mkdir($folder, 0777, true);
            }

            $gambar = time() . "_" . basename($_FILES['gambar']['name']);

            move_uploaded_file(
                $_FILES['gambar']['tmp_name'],
                $folder . $gambar
            );
        }

        $slug = strtolower(
            str_replace(" ", "-", trim($_POST['nama']))
        );

        $this->product->create([
            "category_id"  => $_POST['category_id'],
            "nama"         => $_POST['nama'],
            "slug"         => $slug,
            "deskripsi"    => $_POST['deskripsi'],
            "harga"        => $_POST['harga'],
            "stok"         => $_POST['stok'],
            "gambar"       => $gambar,
            "status"       => $_POST['status'],
            "jenis_produk" => $_POST['jenis_produk'],
            "po_mulai"     => !empty($_POST['po_mulai']) ? $_POST['po_mulai'] : null,
            "po_selesai"   => !empty($_POST['po_selesai']) ? $_POST['po_selesai'] : null,
            "kuota"        => $_POST['kuota']
        ]);

        $_SESSION['success'] = "Produk berhasil ditambahkan.";

        header("Location:/bem-store/admin/products");
        exit;
    }

    public function update()
    {
        if ($_SERVER['REQUEST_METHOD'] !== "POST") {
            header("Location:/bem-store/admin/products");
            exit;
        }

        $id = $_POST['id'];

        $product = $this->product->find($id);

        if (!$product) {
            header("Location:/bem-store/admin/products");
            exit;
        }

        $gambar = $product['gambar'];

        if (!empty($_FILES['gambar']['name'])) {

            $folder = "assets/images/produk/";

            if (!is_dir($folder)) {
                mkdir($folder, 0777, true);
            }

            if (!empty($gambar) && file_exists($folder . $gambar)) {
                unlink($folder . $gambar);
            }

            $gambar = time() . "_" . basename($_FILES['gambar']['name']);

            move_uploaded_file(
                $_FILES['gambar']['tmp_name'],
                $folder . $gambar
            );
        }

        $slug = strtolower(
            str_replace(" ", "-", trim($_POST['nama']))
        );

        $this->product->update([
            "id"           => $id,
            "category_id"  => $_POST['category_id'],
            "nama"         => $_POST['nama'],
            "slug"         => $slug,
            "deskripsi"    => $_POST['deskripsi'],
            "harga"        => $_POST['harga'],
            "stok"         => $_POST['stok'],
            "gambar"       => $gambar,
            "status"       => $_POST['status'],
            "jenis_produk" => $_POST['jenis_produk'],
            "po_mulai"     => !empty($_POST['po_mulai']) ? $_POST['po_mulai'] : null,
            "po_selesai"   => !empty($_POST['po_selesai']) ? $_POST['po_selesai'] : null,
            "kuota"        => $_POST['kuota']
        ]);

        $_SESSION['success'] = "Produk berhasil diperbarui.";

        header("Location:/bem-store/admin/products");
        exit;
    }

    public function delete()
    {
        $id = $_GET['id'] ?? null;

        if (!$id) {
            header("Location:/bem-store/admin/products");
            exit;
        }

        $product = $this->product->find($id);

        if (!$product) {
            header("Location:/bem-store/admin/products");
            exit;
        }

        if (!empty($product['gambar'])) {

            $path = "assets/images/produk/" . $product['gambar'];

            if (file_exists($path)) {
                unlink($path);
            }
        }

        $this->product->delete($id);

        $_SESSION['success'] = "Produk berhasil dihapus.";

        header("Location:/bem-store/admin/products");
        exit;
    }
}