<?php

namespace App\Controllers;

use App\Core\Controller;
use App\Models\User;

class ProfileController extends Controller
{
    private User $user;

    public function __construct()
    {
        if (!isset($_SESSION['user'])) {
            header("Location: /bem-store/login");
            exit;
        }

        $this->user = new User();
    }

    public function index()
    {
        $user = $this->user->find($_SESSION['user']['id']);

        $this->view(
            "profile/index",
            [
                "title" => "Profil",
                "user"  => $user
            ]
        );
    }

    public function update()
    {
        if ($_SERVER['REQUEST_METHOD'] != 'POST') {
            header("Location: /bem-store/profile");
            exit;
        }

        $data = [

            "id" => $_SESSION['user']['id'],

            "nama" => $_POST['nama'],

            "email" => $_POST['email'],

            "no_hp" => $_POST['no_hp'],

            "prodi" => $_POST['prodi'],

            "angkatan" => $_POST['angkatan']

        ];

        $this->user->updateProfile($data);

        if (!empty($_POST['password'])) {

            $this->user->updatePassword(

                $_SESSION['user']['id'],

                password_hash($_POST['password'], PASSWORD_DEFAULT)

            );

        }

        // Update session
        $_SESSION['user'] = $this->user->find($_SESSION['user']['id']);

        header("Location: /bem-store/profile");
        exit;
    }
}