<?php

namespace App\Models;

use App\Core\Model;
use PDO;

class OrderItem extends Model
{
    protected string $table = "order_items";

    public function create(array $data)
    {
        $sql="INSERT INTO order_items
        (
            order_id,
            product_id,
            qty,
            harga,
            subtotal
        )
        VALUES
        (
            :order_id,
            :product_id,
            :qty,
            :harga,
            :subtotal
        )";

        $stmt=$this->db->prepare($sql);

        return $stmt->execute($data);
    }

    public function getByOrder($orderId)
    {
        $stmt=$this->db->prepare(

            "SELECT
                oi.*,
                p.nama,
                p.gambar
            FROM order_items oi
            JOIN products p
            ON p.id=oi.product_id
            WHERE oi.order_id=:id"

        );

        $stmt->execute([
            "id"=>$orderId
        ]);

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

}