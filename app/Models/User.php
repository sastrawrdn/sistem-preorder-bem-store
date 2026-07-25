<?php

namespace App\Models;

use App\Core\Model;
use PDO;

class User extends Model
{
    protected string $table = "users";

    /*
    |--------------------------------------------------------------------------
    | ENCAPSULATION
    |--------------------------------------------------------------------------
    */

    private int $id;
    private string $nim;
    private string $nama;
    private string $email;
    private string $password;
    private string $role;
    private string $no_hp;
    private string $prodi;
    private string $angkatan;

    /*
    |--------------------------------------------------------------------------
    | Getter Setter
    |--------------------------------------------------------------------------
    */

    public function getId(): int
    {
        return $this->id;
    }

    public function getNim(): string
    {
        return $this->nim;
    }

    public function setNim(string $nim): void
    {
        $this->nim = trim($nim);
    }

    public function getNama(): string
    {
        return $this->nama;
    }

    public function setNama(string $nama): void
    {
        $this->nama = trim($nama);
    }

    public function getEmail(): string
    {
        return $this->email;
    }

    public function setEmail(string $email): void
    {
        $this->email = trim($email);
    }

    public function getPassword(): string
    {
        return $this->password;
    }

    public function setPassword(string $password): void
    {
        $this->password = password_hash($password, PASSWORD_DEFAULT);
    }

    public function getRole(): string
    {
        return $this->role;
    }

    public function setRole(string $role): void
    {
        $this->role = $role;
    }

    public function getNoHp(): string
    {
        return $this->no_hp;
    }

    public function setNoHp(string $noHp): void
    {
        $this->no_hp = trim($noHp);
    }

    public function getProdi(): string
    {
        return $this->prodi;
    }

    public function setProdi(string $prodi): void
    {
        $this->prodi = trim($prodi);
    }

    public function getAngkatan(): string
    {
        return $this->angkatan;
    }

    public function setAngkatan(string $angkatan): void
    {
        $this->angkatan = trim($angkatan);
    }

    /*
    |--------------------------------------------------------------------------
    | LOGIN
    |--------------------------------------------------------------------------
    */

    public function findByEmail(string $email)
    {
        $stmt = $this->db->prepare("
            SELECT *
            FROM users
            WHERE email = :email
            LIMIT 1
        ");

        $stmt->execute([
            ":email" => $email
        ]);

        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    /*
    |--------------------------------------------------------------------------
    | CRUD (Interface)
    |--------------------------------------------------------------------------
    */

    public function all()
    {
        return $this->db
            ->query("
                SELECT *
                FROM users
                ORDER BY id DESC
            ")
            ->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getAll()
    {
        return $this->all();
    }

    public function find(int $id)
    {
        $stmt = $this->db->prepare("
            SELECT *
            FROM users
            WHERE id = :id
        ");

        $stmt->execute([
            ":id" => $id
        ]);

        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function create(array $data)
    {
        $stmt = $this->db->prepare("
            INSERT INTO users
            (
                nim,
                nama,
                email,
                password,
                role,
                no_hp,
                prodi,
                angkatan
            )
            VALUES
            (
                :nim,
                :nama,
                :email,
                :password,
                :role,
                :no_hp,
                :prodi,
                :angkatan
            )
        ");

        return $stmt->execute([
            ":nim" => $data["nim"],
            ":nama" => $data["nama"],
            ":email" => $data["email"],
            ":password" => $data["password"],
            ":role" => $data["role"],
            ":no_hp" => $data["no_hp"],
            ":prodi" => $data["prodi"],
            ":angkatan" => $data["angkatan"]
        ]);
    }

    public function update(array $data)
    {
        $stmt = $this->db->prepare("
            UPDATE users
            SET
                nama = :nama,
                email = :email,
                no_hp = :no_hp,
                prodi = :prodi,
                angkatan = :angkatan
            WHERE id = :id
        ");

        return $stmt->execute([
            ":id" => $data["id"],
            ":nama" => $data["nama"],
            ":email" => $data["email"],
            ":no_hp" => $data["no_hp"],
            ":prodi" => $data["prodi"],
            ":angkatan" => $data["angkatan"]
        ]);
    }

    public function updateProfile(array $data)
    {
        return $this->update($data);
    }

    public function updatePassword($id, $password)
    {
        $stmt = $this->db->prepare("
            UPDATE users
            SET password = :password
            WHERE id = :id
        ");

        return $stmt->execute([
            ":id" => $id,
            ":password" => $password
        ]);
    }

    public function delete(int $id)
    {
        $stmt = $this->db->prepare("
            DELETE FROM users
            WHERE id = :id
        ");

        return $stmt->execute([
            ":id" => $id
        ]);
    }

    /*
    |--------------------------------------------------------------------------
    | Dashboard
    |--------------------------------------------------------------------------
    */

    public function count()
    {
        return $this->db
            ->query("
                SELECT COUNT(*) AS total
                FROM users
            ")
            ->fetch(PDO::FETCH_ASSOC)["total"];
    }

    public function latest($limit = 5)
    {
        $stmt = $this->db->prepare("
            SELECT *
            FROM users
            ORDER BY id DESC
            LIMIT $limit
        ");

        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}