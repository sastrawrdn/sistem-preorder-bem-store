<?php

namespace App\Core;


class App
{

    public function __construct()
    {

        Router::run();

    }

}