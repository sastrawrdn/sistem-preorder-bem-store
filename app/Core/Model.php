<?php

namespace App\Core;

class Model
{
    protected $db;

    public function __construct()
    {
        $this->db = Database::connect();
    }

    /**
     * Mengembalikan koneksi database
     */
    public function getDB()
    {
        return $this->db;
    }
}