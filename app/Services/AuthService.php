<?php

namespace App\Services;

use App\Models\User;

class AuthService
{

    private User $user;


    public function __construct()
    {
        $this->user = new User();
    }


    public function register(array $data): bool
{
    if ($this->user->findByEmail($data['email'])) {
        return false;
    }

    // Menggunakan Setter (Encapsulation)
    $this->user->setNim($data['nim']);
    $this->user->setNama($data['nama']);
    $this->user->setEmail($data['email']);
    $this->user->setPassword($data['password']);
    $this->user->setRole($data['role'] ?? 'mahasiswa');
    $this->user->setNoHp($data['no_hp']);
    $this->user->setProdi($data['prodi']);
    $this->user->setAngkatan($data['angkatan']);

    $insert = [

        "nim"       => $this->user->getNim(),
        "nama"      => $this->user->getNama(),
        "email"     => $this->user->getEmail(),
        "password"  => $this->user->getPassword(),
        "role"      => $this->user->getRole(),
        "no_hp"     => $this->user->getNoHp(),
        "prodi"     => $this->user->getProdi(),
        "angkatan"  => $this->user->getAngkatan()

    ];

    return $this->user->create($insert);
}



    public function login(
        string $email,
        string $password
    )
    {

        $user = $this->user->findByEmail($email);


        if(!$user)
        {

            return false;

        }


        if(!password_verify($password,$user['password']))
        {

            return false;

        }


        $_SESSION['user'] = [

            "id" => $user['id'],

            "nama" => $user['nama'],

            "email" => $user['email'],

            "role" => $user['role']

        ];


        return true;

    }



    public function logout()
    {

        $_SESSION = [];

        session_destroy();

    }

}