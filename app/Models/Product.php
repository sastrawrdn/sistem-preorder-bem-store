<?php

namespace App\Models;

use App\Core\Model;
use App\Interfaces\CrudInterface;
use PDO;


class Product extends Model implements CrudInterface
{
    protected string $table = "products";

    // ===========================
    // Encapsulation
    // ===========================

    private int $category_id;
    private string $nama;
    private string $slug;
    private string $deskripsi;
    private float $harga;
    private int $stok;
    private ?string $gambar;
    private string $status;
    private string $jenis_produk;
    private ?string $po_mulai;
    private ?string $po_selesai;
    private int $kuota;

    // ===========================
    // Getter & Setter
    // ===========================

    public function getCategoryId(): int
    {
        return $this->category_id;
    }

    public function setCategoryId(int $id): void
    {
        $this->category_id = $id;
    }

    public function getNama(): string
    {
        return $this->nama;
    }

    public function setNama(string $nama): void
    {
        $this->nama = trim($nama);
    }

    public function getSlug(): string
    {
        return $this->slug;
    }

    public function setSlug(string $slug): void
    {
        $this->slug = strtolower(trim($slug));
    }

    public function getHarga(): float
    {
        return $this->harga;
    }

    public function setHarga(float $harga): void
    {
        if ($harga < 0) {
            throw new \InvalidArgumentException("Harga tidak boleh negatif.");
        }

        $this->harga = $harga;
    }

    public function getStok(): int
    {
        return $this->stok;
    }

    public function setStok(int $stok): void
    {
        if ($stok < 0) {
            throw new \InvalidArgumentException("Stok tidak boleh negatif.");
        }

        $this->stok = $stok;
    }

    // ===========================
    // Produk Terbaru
    // ===========================

    public function latest($limit = 4)
    {
        $stmt = $this->db->prepare("
            SELECT
                p.*,
                c.nama AS kategori
            FROM products p
            JOIN categories c
                ON c.id = p.category_id
            WHERE p.status='aktif'
            ORDER BY p.id DESC
            LIMIT $limit
        ");

        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // ===========================
    // Semua Produk Aktif
    // ===========================

    public function allActive()
    {
        return $this->db
            ->query("
                SELECT
                    p.*,
                    c.nama AS kategori
                FROM products p
                JOIN categories c
                    ON c.id = p.category_id
                WHERE p.status='aktif'
                ORDER BY p.id DESC
            ")
            ->fetchAll(PDO::FETCH_ASSOC);
    }

    // ===========================
    // Filter Produk
    // ===========================

    public function filter($keyword = "", $category = "")
{
    $sql = "
        SELECT
            p.*,
            c.nama AS kategori
        FROM products p
        JOIN categories c
            ON c.id = p.category_id
        WHERE p.status = 'aktif'
    ";

    $params = [];

    if (!empty($keyword)) {
        $sql .= " AND p.nama LIKE :keyword";
        $params[':keyword'] = "%{$keyword}%";
    }

    if (!empty($category)) {
        $sql .= " AND p.category_id = :category";
        $params[':category'] = $category;
    }

    $sql .= " ORDER BY p.id DESC";

    $stmt = $this->db->prepare($sql);
    $stmt->execute($params);

    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

    // ===========================
    // Search Produk
    // ===========================

    public function search($keyword = "")
    {
        $stmt = $this->db->prepare("
            SELECT
                p.*,
                c.nama AS kategori
            FROM products p
            JOIN categories c
                ON c.id = p.category_id
            WHERE p.status='aktif'
            AND (
                p.nama LIKE :keyword
                OR c.nama LIKE :keyword
            )
            ORDER BY p.id DESC
        ");

        $stmt->execute([
            ":keyword" => "%".$keyword."%"
        ]);

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // ===========================
    // Detail Produk
    // ===========================

    public function findBySlug(string $slug)
    {
        $stmt = $this->db->prepare("
            SELECT
                p.*,
                c.nama AS kategori
            FROM products p
            JOIN categories c
                ON c.id = p.category_id
            WHERE p.slug = :slug
            LIMIT 1
        ");

        $stmt->execute([
            ":slug" => $slug
        ]);

        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function find(int $id)
    {
        $stmt = $this->db->prepare("
            SELECT *
            FROM products
            WHERE id = :id
        ");

        $stmt->execute([
            ":id" => $id
        ]);

        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

        // ===========================
    // CRUD
    // ===========================

    public function create(array $data)
    {
        $stmt = $this->db->prepare("
            INSERT INTO products
            (
                category_id,
                nama,
                slug,
                deskripsi,
                harga,
                stok,
                gambar,
                status,
                jenis_produk,
                po_mulai,
                po_selesai,
                kuota
            )
            VALUES
            (
                :category_id,
                :nama,
                :slug,
                :deskripsi,
                :harga,
                :stok,
                :gambar,
                :status,
                :jenis_produk,
                :po_mulai,
                :po_selesai,
                :kuota
            )
        ");

        return $stmt->execute($data);
    }

    public function update(array $data)
    {
        $stmt = $this->db->prepare("
            UPDATE products
            SET
                category_id = :category_id,
                nama = :nama,
                slug = :slug,
                deskripsi = :deskripsi,
                harga = :harga,
                stok = :stok,
                gambar = :gambar,
                status = :status,
                jenis_produk = :jenis_produk,
                po_mulai = :po_mulai,
                po_selesai = :po_selesai,
                kuota = :kuota
            WHERE id = :id
        ");

        return $stmt->execute($data);
    }

    public function delete(int $id)
    {
        $stmt = $this->db->prepare("
            DELETE FROM products
            WHERE id = :id
        ");

        return $stmt->execute([
            ":id" => $id
        ]);
    }

    // ===========================
    // Update Stok
    // ===========================

    public function updateStock($id, $stok)
    {
        $stmt = $this->db->prepare("
            UPDATE products
            SET stok = :stok
            WHERE id = :id
        ");

        return $stmt->execute([
            ":stok" => $stok,
            ":id"   => $id
        ]);
    }

    // ===========================
    // Status Pre Order
    // ===========================

    public function isPreOrderOpen(array $product)
    {
        if ($product['jenis_produk'] != "preorder") {
            return true;
        }

        $today = date("Y-m-d");

        if ($today < $product['po_mulai']) {
            return false;
        }

        if ($today > $product['po_selesai']) {
            return false;
        }

        if ($product['kuota'] <= 0) {
            return false;
        }

        return true;
    }

    // ===========================
    // Jumlah Produk
    // ===========================

    public function count()
    {
        return $this->db
            ->query("SELECT COUNT(*) AS total FROM products")
            ->fetch(PDO::FETCH_ASSOC)['total'];
    }
}