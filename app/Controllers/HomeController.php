<?php

namespace App\Controllers;

use App\Core\Controller;
use App\Models\Product;
use App\Models\Order;
use App\Models\User;

class HomeController extends Controller
{
    private Product $product;
    private Order $order;
    private User $user;

    public function __construct()
    {
        $this->product = new Product();
        $this->order = new Order();
        $this->user = new User();
    }

    public function index()
    {
        $this->view(
            "home/index",
            [
                "title" => "BEM Store",

                // Produk terbaru
                "latestProducts" => $this->product->latest(4),

                // Statistik
                "totalProduct" => $this->product->count(),
                "totalOrder"   => $this->order->count(),
                "totalUser"    => $this->user->count()
            ]
        );
    }
}