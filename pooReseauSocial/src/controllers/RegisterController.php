<?php

class RegisterController extends Controller
{
    public function index()
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {

            if (!empty($_POST['email']) && !empty($_POST['password'])) {

                UserRepository::registerUser(
                    $_POST['email'],
                    $_POST['password']
                );

                // ✅ BONNE REDIRECTION
                header('Location: /pooReseauSocial/public/index.php/login');
                exit;
            }
        }

        require __DIR__ . "/../../views/register.php";
    }
}