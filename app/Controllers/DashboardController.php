<?php

namespace App\Controllers;

use App\Core\Controller;
use App\Models\User;
use App\Models\Product;
use App\Models\Order;

class DashboardController extends Controller
{
    private User $user;
    private Product $product;
    private Order $order;

    public function __construct()
    {
        if (!isset($_SESSION['user']))
        {
            header("Location: /bem-store/login");
            exit;
        }

        $this->user = new User();
        $this->product = new Product();
        $this->order = new Order();
    }

    public function index()
    {
        // Dashboard Admin
        if ($_SESSION['user']['role'] == "admin")
        {
            $this->view(
                "dashboard/admin",
                [
                    "title"         => "Dashboard Admin",
                    "user"          => $_SESSION['user'],
                    "totalUser"     => $this->user->count(),
                    "totalProduct"  => $this->product->count(),
                    "totalOrder"    => $this->order->count(),
                    "revenue"       => $this->order->totalRevenue(),
                    "latestOrders"  => $this->order->latest(),
                    "monthlySales"  => $this->order->monthlySales()
                ]
            );

            return;
        }

        // Dashboard Mahasiswa
        $this->view(
            "dashboard/mahasiswa",
            [
                "title" => "Dashboard Mahasiswa",
                "user"  => $_SESSION['user']
            ]
        );
    }
}