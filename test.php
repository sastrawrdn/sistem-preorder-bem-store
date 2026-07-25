<?php

require_once "app/Core/Autoloader.php";

use App\Core\Database;


$db = Database::connect();


echo "Database berhasil terhubung";