<?php

namespace App\Controllers;

use App\Core\Controller;
use App\Models\Order;
use App\Models\OrderItem;
use App\Helpers\ExportHelper;

class OrderController extends Controller
{
    private Order $order;

    public function __construct()
{
    if(!isset($_SESSION['user']))
    {
        header("Location:/bem-store/login");
        exit;
    }

    $this->order=new Order();

    $this->orderItem=new OrderItem();
}

    public function index()
    {
        if($_SESSION['user']['role']=="admin")
        {
            $orders=$this->order->all();
        }
        else
        {
            $orders=$this->order->getByUser(
                $_SESSION['user']['id']
            );
        }

        $this->view(
            "order/index",
            [
                "title"=>"Pesanan",
                "orders"=>$orders
            ]
        );
    }

    private OrderItem $orderItem;

    public function detail()
{

    $id=$_GET['id'] ?? 0;

    $order=$this->order->find($id);

    if(!$order)
    {
        die("Pesanan tidak ditemukan");
    }

    if(
        $_SESSION['user']['role']!="admin"
        &&
        $order['user_id']!=$_SESSION['user']['id']
    )
    {
        die("403 Forbidden");
    }

    $items=$this->orderItem->getByOrder($id);

    $this->view(

        "order/detail",

        [

            "title"=>"Detail Pesanan",

            "order"=>$order,

            "items"=>$items

        ]

    );

}

public function edit()
{
    if($_SESSION['user']['role'] != "admin")
    {
        die("403 Forbidden");
    }

    $id = $_GET['id'] ?? 0;

    $order = $this->order->find($id);

    if(!$order)
    {
        die("Pesanan tidak ditemukan");
    }

    $this->view(
        "order/edit",
        [
            "title" => "Edit Status Pesanan",
            "order" => $order
        ]
    );
}

public function update()
{
    if($_SESSION['user']['role'] != "admin")
    {
        die("403 Forbidden");
    }

    if($_SERVER['REQUEST_METHOD'] != "POST")
    {
        header("Location:/bem-store/orders");
        exit;
    }

    $order = $this->order->find($_POST['id']);

        if(!$order){
        die("Pesanan tidak ditemukan");
    }

    $status = $_POST['status'];

$allowed = [
    "pending",
    "menunggu_verifikasi",
    "diproses",
    "selesai",
    "dibatalkan"
];

if(!in_array($status,$allowed)){
    die("Status tidak valid");
}

$this->order->updateStatus(
    $_POST['id'],
    $status
);

$_SESSION['success'] = "Status pesanan berhasil diperbarui.";

header("Location:/bem-store/orders");
exit;
}

public function report()
{
    if($_SESSION['user']['role'] != "admin")
    {
        die("403 Forbidden");
    }

    $orders = $this->order->report();

    if(isset($_GET['export']))
    {
        if($_GET['export'] == "excel")
        {
            ExportHelper::excel($orders);
        }

        if($_GET['export'] == "pdf")
        {
            ExportHelper::pdf($orders);
        }
    }

    $this->view(
        "order/report",
        [
            "title" => "Laporan Penjualan",
            "orders" => $orders
        ]
    );
}

public function excel()
{
    if($_SESSION['user']['role'] != "admin")
    {
        die("403 Forbidden");
    }

    $reports = $this->order->report();

    header("Content-Type: application/vnd.ms-excel");
    header("Content-Disposition: attachment; filename=Laporan_Penjualan.xls");

    echo "<table border='1'>";

    echo "
    <tr>
        <th>No</th>
        <th>Nama Pembeli</th>
        <th>Total</th>
        <th>Status</th>
        <th>Tanggal</th>
    </tr>";

    $no = 1;

    foreach($reports as $r)
    {
        echo "
        <tr>
            <td>".$no++."</td>
            <td>".$r['nama']."</td>
            <td>Rp ".number_format($r['total'],0,",",".")."</td>
            <td>".$r['status']."</td>
            <td>".$r['created_at']."</td>
        </tr>";
    }

    echo "</table>";

    exit;
}

public function payment()
{
    $id = $_GET['id'] ?? 0;

    $order = $this->order->find($id);

    if(!$order)
    {
        die("Pesanan tidak ditemukan");
    }

    if(
        $_SESSION['user']['role']!="admin"
        &&
        $order['user_id']!=$_SESSION['user']['id']
    )
    {
        die("403 Forbidden");
    }

    $this->view(
        "order/payment",
        [
            "title"=>"Upload Pembayaran",
            "order"=>$order
        ]
    );
}

public function uploadPayment()
{
    if ($_SERVER['REQUEST_METHOD'] != "POST")
    {
        header("Location:/bem-store/orders");
        exit;
    }

    $id = $_POST['id'];

    $order = $this->order->find($id);

    if (!$order)
    {
        die("Pesanan tidak ditemukan");
    }

    $namaFile = null;

    if (!empty($_FILES['bukti']['name']))
    {
        $folder = "assets/images/payment/";

        if (!is_dir($folder))
        {
            mkdir($folder, 0777, true);
        }

        $namaFile = time() . "_" . basename($_FILES['bukti']['name']);

        move_uploaded_file(
            $_FILES['bukti']['tmp_name'],
            $folder . $namaFile
        );
    }

    $this->order->uploadPayment($id, $namaFile);

    $this->order->updateStatus(
        $id,
        "menunggu_verifikasi"
    );
    
    $_SESSION['success'] = "Bukti pembayaran berhasil diupload.";
    
    header("Location:/bem-store/orders");
    exit;
}

public function verifyPayment()
{
    if($_SESSION['user']['role'] != "admin")
    {
        die("403 Forbidden");
    }

    $id = $_GET['id'] ?? 0;

    $this->order->updateStatus($id, "dibayar");

    $_SESSION['success'] = "Pembayaran berhasil diverifikasi.";

    header("Location:/bem-store/orders/detail?id=".$id);
    exit;
}

public function rejectPayment()
{
    if($_SESSION['user']['role'] != "admin")
    {
        die("403 Forbidden");
    }

    $id = $_GET['id'] ?? 0;

    $this->order->updateStatus($id, "ditolak");

    $_SESSION['success'] = "Pembayaran berhasil ditolak.";

    header("Location:/bem-store/orders/detail?id=".$id);
    exit;
}

}