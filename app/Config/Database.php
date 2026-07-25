<?php

class Database
{

    private $host = "localhost";

    private $dbname = "bem_store";

    private $username = "root";

    private $password = "";

    protected $conn;

    public function connect()
    {

        if ($this->conn == null) {

            $this->conn = new PDO(

                "mysql:host={$this->host};dbname={$this->dbname};charset=utf8",

                $this->username,

                $this->password

            );

        }

        return $this->conn;

    }

}