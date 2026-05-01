<?php

class UserRepository extends Db
{
    public static function registerUser($email, $password)
    {
        $password = password_hash($password, PASSWORD_DEFAULT);

        $sql = self::getInstance()->prepare(
            "INSERT INTO users (email, password) VALUES (:email, :password)"
        );

        $sql->execute([
            "email" => $email,
            "password" => $password
        ]);
    }

    public static function getUserByEmail($email)
    {
        $sql = self::getInstance()->prepare(
            "SELECT * FROM users WHERE email = :email"
        );

        $sql->execute(["email" => $email]);
        return $sql->fetch(PDO::FETCH_ASSOC);
    }
}
