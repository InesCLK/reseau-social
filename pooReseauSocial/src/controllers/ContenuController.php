<?php

class ContenuController extends Controller
{
    function index()
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            if (!empty($_POST['contenu']) && !empty($_POST['titre'])) {

                PostRepository::createPost(
                    trim($_POST['contenu']),
                    trim($_POST['titre']),
                    1 // ou session si elle marche
                );
            }

            // ❌ SUPPRIME ÇA
            // header('Location: ...');
            // exit;
        }

        // ✅ recharge la page avec les posts
        $posts = PostRepository::getPosts();
         require __DIR__ . "/../../views/main.php";
    }
}