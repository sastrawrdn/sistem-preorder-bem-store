<?php

namespace App\Models;

use App\Core\Model;
use PDO;


class Order extends Model
{

    protected string $table = "orders";


    /*
    |--------------------------------------------------------------------------
    | ENCAPSULATION
    |--------------------------------------------------------------------------
    */

    private int $user_id;

    private string $nama_penerima;

    private string $no_hp;

    private string $alamat;

    private float $total;

    private string $status;



    /*
    |--------------------------------------------------------------------------
    | Getter Setter
    |--------------------------------------------------------------------------
    */


    public function getUserId(): int
    {
        return $this->user_id;
    }


    public function setUserId(int $id): void
    {
        $this->user_id = $id;
    }



    public function getNamaPenerima(): string
    {
        return $this->nama_penerima;
    }


    public function setNamaPenerima(string $nama): void
    {
        $this->nama_penerima = trim($nama);
    }



    public function getNoHp(): string
    {
        return $this->no_hp;
    }


    public function setNoHp(string $noHp): void
    {
        $this->no_hp = trim($noHp);
    }



    public function getAlamat(): string
    {
        return $this->alamat;
    }


    public function setAlamat(string $alamat): void
    {
        $this->alamat = trim($alamat);
    }



    public function getTotal(): float
    {
        return $this->total;
    }


    public function setTotal(float $total): void
    {

        if($total < 0)
        {
            throw new \Exception(
                "Total tidak boleh negatif"
            );
        }


        $this->total = $total;

    }



    public function getStatus(): string
    {
        return $this->status;
    }


    public function setStatus(string $status): void
    {
        $this->status = $status;
    }



    /*
    |--------------------------------------------------------------------------
    | CREATE
    |--------------------------------------------------------------------------
    */


    public function create(array $data)
    {

        $sql = "

        INSERT INTO orders

        (
            user_id,
            nama_penerima,
            no_hp,
            alamat,
            total,
            status
        )

        VALUES

        (
            :user_id,
            :nama_penerima,
            :no_hp,
            :alamat,
            :total,
            :status
        )

        ";


        $stmt = $this->db->prepare($sql);


        $stmt->execute($data);


        return $this->db->lastInsertId();

    }



    /*
    |--------------------------------------------------------------------------
    | READ ALL
    |--------------------------------------------------------------------------
    */


    public function all()
    {

        return $this->db

        ->query("

            SELECT

                o.*,

                u.nama

            FROM orders o

            JOIN users u

            ON u.id=o.user_id

            ORDER BY o.id DESC

        ")

        ->fetchAll(PDO::FETCH_ASSOC);

    }



    /*
    |--------------------------------------------------------------------------
    | READ FIND
    |--------------------------------------------------------------------------
    */


    public function find(int $id)
    {

        $stmt=$this->db->prepare("

            SELECT *

            FROM orders

            WHERE id=:id

        ");


        $stmt->execute([

            ":id"=>$id

        ]);


        return $stmt->fetch(PDO::FETCH_ASSOC);

    }



    /*
    |--------------------------------------------------------------------------
    | UPDATE
    |--------------------------------------------------------------------------
    */


    public function update(array $data)
    {

        $stmt=$this->db->prepare("

            UPDATE orders

            SET

                nama_penerima=:nama_penerima,

                no_hp=:no_hp,

                alamat=:alamat,

                total=:total,

                status=:status


            WHERE id=:id

        ");


        return $stmt->execute($data);

    }



    /*
    |--------------------------------------------------------------------------
    | DELETE
    |--------------------------------------------------------------------------
    */


    public function delete(int $id)
    {

        $stmt=$this->db->prepare("

            DELETE FROM orders

            WHERE id=:id

        ");


        return $stmt->execute([

            ":id"=>$id

        ]);

    }



    /*
    |--------------------------------------------------------------------------
    | ORDER USER
    |--------------------------------------------------------------------------
    */


    public function getByUser($userId)
{
    $stmt = $this->db->prepare("
        SELECT
            o.*,
            u.nama
        FROM orders o
        JOIN users u
            ON u.id = o.user_id
        WHERE o.user_id = :id
        ORDER BY o.id DESC
    ");

    $stmt->execute([
        "id" => $userId
    ]);

    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}



    /*
    |--------------------------------------------------------------------------
    | UPDATE STATUS
    |--------------------------------------------------------------------------
    */


    public function updateStatus($id,$status)
    {

        $stmt=$this->db->prepare("

            UPDATE orders

            SET status=:status

            WHERE id=:id

        ");


        return $stmt->execute([

            ":status"=>$status,

            ":id"=>$id

        ]);

    }



    /*
    |--------------------------------------------------------------------------
    | PAYMENT
    |--------------------------------------------------------------------------
    */


    public function uploadPayment($id,$gambar)
    {

        $stmt=$this->db->prepare("

            UPDATE orders

            SET

            bukti_transfer=:gambar,

            status='menunggu_verifikasi'


            WHERE id=:id

        ");


        return $stmt->execute([

            ":gambar"=>$gambar,

            ":id"=>$id

        ]);

    }



    /*
    |--------------------------------------------------------------------------
    | DASHBOARD
    |--------------------------------------------------------------------------
    */


    public function count()
    {

        return $this->db

        ->query("

            SELECT COUNT(*) total

            FROM orders

        ")

        ->fetch(PDO::FETCH_ASSOC)['total'];

    }




    public function totalRevenue()
    {

        return $this->db

        ->query("

            SELECT

            IFNULL(SUM(total),0) total

            FROM orders

            WHERE status!='dibatalkan'

        ")

        ->fetch(PDO::FETCH_ASSOC)['total'];

    }



    public function latest($limit=5)
    {

        $stmt=$this->db->prepare("

            SELECT

            o.*,

            u.nama

            FROM orders o

            JOIN users u

            ON u.id=o.user_id

            ORDER BY o.id DESC

            LIMIT $limit

        ");


        $stmt->execute();


        return $stmt->fetchAll(PDO::FETCH_ASSOC);

    }



    /*
    |--------------------------------------------------------------------------
    | REPORT
    |--------------------------------------------------------------------------
    */


    public function report()
    {

        return $this->db

        ->query("

            SELECT

                o.*,

                u.nama

            FROM orders o

            JOIN users u

            ON u.id=o.user_id

            ORDER BY o.created_at DESC

        ")

        ->fetchAll(PDO::FETCH_ASSOC);

    }



    public function monthlySales()
    {

        return $this->db

        ->query("

            SELECT

            MONTHNAME(created_at) bulan,

            SUM(total) total


            FROM orders


            WHERE YEAR(created_at)=YEAR(CURDATE())


            GROUP BY MONTH(created_at)


            ORDER BY MONTH(created_at)

        ")

        ->fetchAll(PDO::FETCH_ASSOC);

    }


}