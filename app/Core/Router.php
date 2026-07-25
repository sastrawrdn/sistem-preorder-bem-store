<?php

namespace App\Core;


class Router
{

    private static array $routes = [];


    public static function loadRoutes()
    {

        self::$routes = require __DIR__ . "/../../routes/web.php";

    }


    public static function run()
    {

        self::loadRoutes();


        $url = $_GET['url'] ?? '/';


        $url = "/" . trim($url, "/");


        if(isset(self::$routes[$url]))
        {

            $route = self::$routes[$url];


            $controllerName = 
            "App\\Controllers\\" . 
            $route['controller'];


            $method = $route['method'];


            if(class_exists($controllerName))
            {

                $controller = new $controllerName();


                if(method_exists($controller,$method))
                {

                    $controller->$method();

                    return;

                }

            }

        }


        echo "404 - Halaman tidak ditemukan";

    }

}