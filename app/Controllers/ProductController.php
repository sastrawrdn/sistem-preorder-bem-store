<?php

namespace App\Controllers;

use App\Core\Controller;
use App\Models\Product;
use App\Models\Category;

class ProductController extends Controller
{
    private Product $product;
    private Category $category;

    public function __construct()
    {
        $this->product = new Product();
        $this->category = new Category();
    }

    /**
     * Katalog Produk
     */
    public function index()
    {
        $keyword = $_GET['keyword'] ?? "";
        $category = $_GET['category'] ?? "";
    
        $products = $this->product->filter($keyword, $category);
    
        $categories = $this->category->all();
    
        $this->view(
            "product/index",
            [
                "title"      => "Produk",
                "products"   => $products,
                "categories" => $categories,
                "keyword"    => $keyword,
                "category"   => $category
            ]
        );
    }
    /**
     * Detail Produk
     */
    public function show()
    {
        $slug = $_GET['slug'] ?? "";

        if (!$slug) {
            die("Produk tidak ditemukan");
        }

        $product = $this->product->findBySlug($slug);

        if (!$product) {
            die("Produk tidak ditemukan");
        }

        $isOpen = $this->product->isPreOrderOpen($product);

        $this->view(
            "product/show",
            [
                "title"   => $product["nama"],
                "product" => $product,
                "isOpen"  => $isOpen
            ]
        );
    }
}