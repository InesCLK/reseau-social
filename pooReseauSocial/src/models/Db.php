<?php

class Db {
    private static $instance;

    protected static function getInstance(){
        if (self::$instance == null) {
            try {
                self::$instance = new PDO(
                    "mysql:host=localhost;dbname=reseausocial",
                    "root",
                    ""
                );
                self::$instance->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            } catch (\Throwable $e) {
                echo $e->getMessage();
                die;
            }
        }
        return self::$instance;
    }
}