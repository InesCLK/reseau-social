<?php

class Router
{
    public function start()
    {
        try {
            $uri = $_SERVER["REQUEST_URI"];

            $parts = explode("/", trim($uri, "/"));


            $parts = array_values(array_filter($parts, function ($part) {
                return $part !== 'pooReseauSocial'
                    && $part !== 'public'
                    && $part !== 'index.php';
            }));


            if (!empty($parts[0])) {
                $controller = ucfirst($parts[0]) . "Controller";
            } else {
                $controller = "MainController";
            }


            if (class_exists($controller)) {
                $instance = new $controller();
                $instance->index();
            } else {
                throw new Exception("404");
            }
        } catch (\Throwable $e) {
            echo $e->getMessage();
        }
    }
}
