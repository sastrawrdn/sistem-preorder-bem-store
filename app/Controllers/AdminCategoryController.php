<?php

namespace App\Controllers;

use App\Models\Category;

class AdminCategoryController extends BaseAdminController
{
    private Category $category;

    public function __construct()
    {
        parent::__construct();

        $this->category = new Category();
    }

    public function index()
    {
        $this->view(
            "admin/category/index",
            [
                "title" => "Kelola Kategori",
                "categories" => $this->category->all()
            ]
        );
    }

    public function create()
    {
        $this->view(
            "admin/category/create",
            [
                "title" => "Tambah Kategori"
            ]
        );
    }

    public function store()
    {
        if ($_SERVER['REQUEST_METHOD'] !== "POST")
        {
            header("Location:/bem-store/admin/categories");
            exit;
        }

        $this->category->create([
            "nama" => trim($_POST['nama'])
        ]);

        $_SESSION['success'] = "Kategori berhasil ditambahkan.";

        header("Location:/bem-store/admin/categories");
        exit;
    }

    public function edit()
    {
        $id = $_GET['id'] ?? null;

        if (!$id)
        {
            header("Location:/bem-store/admin/categories");
            exit;
        }

        $category = $this->category->find($id);

        if (!$category)
        {
            header("Location:/bem-store/admin/categories");
            exit;
        }

        $this->view(
            "admin/category/edit",
            [
                "title" => "Edit Kategori",
                "category" => $category
            ]
        );
    }

    public function update()
    {
        if ($_SERVER['REQUEST_METHOD'] !== "POST")
        {
            header("Location:/bem-store/admin/categories");
            exit;
        }

        $this->category->update([
            "id"   => $_POST['id'],
            "nama" => trim($_POST['nama'])
        ]);

        $_SESSION['success'] = "Kategori berhasil diperbarui.";

        header("Location:/bem-store/admin/categories");
        exit;
    }

    public function delete()
    {
        $id = $_GET['id'] ?? null;

        if (!$id)
        {
            header("Location:/bem-store/admin/categories");
            exit;
        }

        $category = $this->category->find($id);

        if (!$category)
        {
            header("Location:/bem-store/admin/categories");
            exit;
        }

        $this->category->delete($id);

        $_SESSION['success'] = "Kategori berhasil dihapus.";

        header("Location:/bem-store/admin/categories");
        exit;
    }
}