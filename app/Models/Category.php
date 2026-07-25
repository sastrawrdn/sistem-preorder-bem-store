<?php

namespace App\Models;

use App\Core\Model;
use App\Interfaces\CrudInterface;
use PDO;

class Category extends Model implements CrudInterface
{
    protected string $table = "categories";

    /**
     * Menampilkan semua kategori
     */
    public function all()
    {
        $sql = "SELECT * FROM categories ORDER BY nama ASC";

        return $this->db
            ->query($sql)
            ->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * Mencari kategori berdasarkan ID
     */
    public function find(int $id)
    {
        $stmt = $this->db->prepare(
            "SELECT * FROM categories WHERE id = :id"
        );

        $stmt->execute([
            ":id" => $id
        ]);

        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    /**
     * Menambah kategori
     */
    public function create(array $data)
    {
        $stmt = $this->db->prepare(
            "INSERT INTO categories (nama)
             VALUES (:nama)"
        );

        return $stmt->execute($data);
    }

    /**
     * Mengubah kategori
     */
    public function update(array $data)
    {
        $stmt = $this->db->prepare(
            "UPDATE categories
             SET nama = :nama
             WHERE id = :id"
        );

        return $stmt->execute($data);
    }

    /**
     * Menghapus kategori
     */
    public function delete(int $id)
    {
        $stmt = $this->db->prepare(
            "DELETE FROM categories
             WHERE id = :id"
        );

        return $stmt->execute([
            ":id" => $id
        ]);
    }
}