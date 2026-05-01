<?php

class   LikeController extends Controller
{
    public function index()
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {

            if (isset($_POST['id'])) {

                $user_id = $_SESSION['user_id'];
                $post_id = $_POST['id'];
                LikeRepository::addLike($user_id, $post_id);

                header('Location: /');
                exit;
            }
        }
    }
}
