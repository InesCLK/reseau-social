<?php

class LoginController extends Controller
{
    public function index()
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {

            $user = UserRepository::getUserByEmail($_POST['email']);

            if ($user && password_verify($_POST['password'], $user['password'])) {

                $_SESSION['user'] = $user;

                header('Location: /pooReseauSocial/public/index.php');
                exit;
            }
        }

        require __DIR__ . "/../../views/login.php";
    }
}