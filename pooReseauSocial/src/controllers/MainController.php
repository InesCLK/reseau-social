<?php

class MainController extends Controller
{
    public function index()
    {
        $posts = PostRepository::getPosts();
        if (!is_array($posts)) {
            $posts = [];
        }

        require_once '../views/main.php';
    }
}
