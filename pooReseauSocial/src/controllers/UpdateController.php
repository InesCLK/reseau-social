<?php

class UpdateController extends Controller
{
    public function index()
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {

            if (isset($_POST['id'], $_POST['contenu'], $_POST['titre'])) {

                PostRepository::updatePost(
                    $_POST['id'],
                    trim($_POST['contenu']),
                    trim($_POST['titre'])
                );
            }
        }

        header('Location: /pooReseauSocial/public/index.php');
        exit;
    }
}