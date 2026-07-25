<?php

namespace App\Controllers;

use App\Core\Controller;
use App\Services\AuthService;


class AuthController extends Controller
{

    private AuthService $authService;


    public function __construct()
    {
        $this->authService = new AuthService();
    }



    public function login()
    {

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {


            $email = $_POST['email'];

            $password = $_POST['password'];



            if ($this->authService->login($email,$password)) {


                header("Location: /bem-store/dashboard");

                exit;


            }


            $error = "Email atau Password salah!";

        }



        $this->view(
            "guest/login",
            [

                "title"=>"Login",

                "error"=>$error ?? null

            ]
        );

    }





    public function register()
    {


        if ($_SERVER['REQUEST_METHOD'] === 'POST') {


            $result = $this->authService->register([


                "nim" => $_POST["nim"],

                "nama" => $_POST["nama"],

                "email" => $_POST["email"],

                "password" => $_POST["password"],

                "no_hp" => $_POST["no_hp"],

                "prodi" => $_POST["prodi"],

                "angkatan" => $_POST["angkatan"],

                "role" => $_POST["role"]


            ]);



            if($result)
            {

                header("Location: /bem-store/login");

                exit;

            }


            $error = "Email sudah digunakan!";

        }



        $this->view(
            "guest/register",
            [

                "title"=>"Register",

                "error"=>$error ?? null

            ]
        );

    }





    public function logout()
    {


        $this->authService->logout();


        header("Location: /bem-store/login");


        exit;


    }


}