<?php

namespace App\Controllers;

use App\Core\Controller;
use App\Models\Product;
use App\Models\Order;
use App\Models\OrderItem;

class CartController extends Controller
{
    private Product $product;
    private Order $order;
    private OrderItem $orderItem;

    public function __construct()
    {
        $this->product = new Product();
        $this->order = new Order();
        $this->orderItem = new OrderItem();

        if (!isset($_SESSION['cart'])) {
            $_SESSION['cart'] = [];
        }
    }

    public function index()
    {
        $total = 0;

        foreach ($_SESSION['cart'] as $item) {
            $total += $item['harga'] * $item['qty'];
        }

        $this->view("cart/index", [
            "title" => "Keranjang Belanja",
            "cart" => $_SESSION['cart'],
            "total" => $total
        ]);
    }

    public function add()
{
    if ($_SERVER['REQUEST_METHOD'] != "POST") {
        header("Location:/bem-store/products");
        exit;
    }

    $id  = $_POST['product_id'] ?? null;
    $qty = (int)($_POST['qty'] ?? 1);

    if (!$id) {
        header("Location:/bem-store/products");
        exit;
    }

    if ($qty < 1) {
        $qty = 1;
    }

    $product = $this->product->find($id);

    if (!$product) {
        header("Location:/bem-store/products");
        exit;
    }

    // READY STOCK
    if ($product['jenis_produk'] == "ready") {

        if ($product['stok'] <= 0) {
            header("Location:/bem-store/product?slug=".$product['slug']);
            exit;
        }

        if ($qty > $product['stok']) {
            $qty = $product['stok'];
        }

    }
    // PRE ORDER
    else {

        if ($product['kuota'] <= 0) {
            header("Location:/bem-store/product?slug=".$product['slug']);
            exit;
        }

        if ($qty > $product['kuota']) {
            $qty = $product['kuota'];
        }

    }

    if (isset($_SESSION['cart'][$id])) {

        $_SESSION['cart'][$id]['qty'] += $qty;

        $max = ($product['jenis_produk'] == "ready")
            ? $product['stok']
            : $product['kuota'];

        if ($_SESSION['cart'][$id]['qty'] > $max) {
            $_SESSION['cart'][$id]['qty'] = $max;
        }

    } else {

        $_SESSION['cart'][$id] = [

            "id"     => $product['id'],
            "nama"   => $product['nama'],
            "harga"  => $product['harga'],
            "gambar" => $product['gambar'],
            "qty"    => $qty

        ];

    }

    header("Location:/bem-store/cart");
    exit;
}

    public function increase()
    {
        $id = $_GET['id'] ?? null;

        if (!$id || !isset($_SESSION['cart'][$id])) {
            header("Location:/bem-store/cart");
            exit;
        }

        $product = $this->product->find($id);

        $max = ($product['jenis_produk'] == "ready")
            ? $product['stok']
            : $product['kuota'];

        if ($_SESSION['cart'][$id]['qty'] < $max) {
            $_SESSION['cart'][$id]['qty']++;
        }

        header("Location:/bem-store/cart");
        exit;
    }

    public function decrease()
    {
        $id = $_GET['id'] ?? null;

        if (!$id || !isset($_SESSION['cart'][$id])) {
            header("Location:/bem-store/cart");
            exit;
        }

        $_SESSION['cart'][$id]['qty']--;

        if ($_SESSION['cart'][$id]['qty'] <= 0) {
            unset($_SESSION['cart'][$id]);
        }

        header("Location:/bem-store/cart");
        exit;
    }

    public function remove()
    {
        $id = $_GET['id'] ?? null;

        if (isset($_SESSION['cart'][$id])) {
            unset($_SESSION['cart'][$id]);
        }

        header("Location:/bem-store/cart");
        exit;
    }

    public function clear()
    {
        $_SESSION['cart'] = [];

        header("Location:/bem-store/cart");
        exit;
    }

    public function checkout()
    {
        if (!isset($_SESSION['user'])) {
            header("Location:/bem-store/login");
            exit;
        }

        if (empty($_SESSION['cart'])) {
            header("Location:/bem-store/cart");
            exit;
        }

        $total = 0;

        foreach ($_SESSION['cart'] as $item) {
            $total += $item['harga'] * $item['qty'];
        }

        $this->view("cart/checkout", [

            "title" => "Checkout",
            "cart" => $_SESSION['cart'],
            "total" => $total

        ]);
    }

    public function store()
    {
        if ($_SERVER['REQUEST_METHOD'] != "POST") {
            header("Location:/bem-store/cart");
            exit;
        }

        if (!isset($_SESSION['user'])) {
            header("Location:/bem-store/login");
            exit;
        }

        if (empty($_SESSION['cart'])) {
            header("Location:/bem-store/cart");
            exit;
        }

        $db = $this->product->getDB();

        try {

            $db->beginTransaction();

            $total = 0;

            foreach ($_SESSION['cart'] as $item) {

                $total += $item['harga'] * $item['qty'];

            }

            $orderId = $this->order->create([

                "user_id" => $_SESSION['user']['id'],
                "nama_penerima" => $_POST['nama_penerima'],
                "no_hp" => $_POST['no_hp'],
                "alamat" => $_POST['alamat'],
                "total" => $total,
                "status" => "pending"

            ]);

            foreach ($_SESSION['cart'] as $item) {

                $this->orderItem->create([

                    "order_id" => $orderId,
                    "product_id" => $item['id'],
                    "qty" => $item['qty'],
                    "harga" => $item['harga'],
                    "subtotal" => $item['harga'] * $item['qty']

                ]);

                $produk = $this->product->find($item['id']);

                if ($produk['jenis_produk'] == "ready") {

                    $stokBaru = $produk['stok'] - $item['qty'];

                    if ($stokBaru < 0) {
                        throw new \Exception("Stok produk tidak mencukupi.");
                    }

                    $this->product->updateStock(
                        $item['id'],
                        $stokBaru
                    );

                } else {

                    $kuotaBaru = $produk['kuota'] - $item['qty'];

                    if ($kuotaBaru < 0) {
                        throw new \Exception("Kuota Pre Order sudah habis.");
                    }

                    $this->product->updateQuota(
                        $item['id'],
                        $kuotaBaru
                    );

                }

            }

            $db->commit();

            $_SESSION['cart'] = [];

            header("Location:/bem-store/orders");
            exit;

        } catch (\Exception $e) {

            $db->rollBack();

            die($e->getMessage());

        }
    }
}