<?php

namespace App\Controllers;

use App\Core\Controller;

class BaseAdminController extends Controller
{
    public function __construct()
    {
        if (
            !isset($_SESSION['user']) ||
            $_SESSION['user']['role'] != 'admin'
        ) {
            die("403 Forbidden");
        }
    }
}