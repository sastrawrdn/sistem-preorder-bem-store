<?php

namespace App\Core;

use PDO;
use PDOException;
use App\Config\Config;

class Database
{
    private static ?PDO $connection = null;

    public static function connect(): PDO
    {
        if (self::$connection === null) {

            try {

                self::$connection = new PDO(

                    "mysql:host=" . Config::DB_HOST . ";dbname=" . Config::DB_NAME,

                    Config::DB_USER,

                    Config::DB_PASS

                );

                self::$connection->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

                self::$connection->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);

            } catch (PDOException $e) {

                die("Database Error : " . $e->getMessage());

            }

        }

        return self::$connection;
    }
}