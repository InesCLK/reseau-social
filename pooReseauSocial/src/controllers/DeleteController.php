<?php

class DeleteController extends Controller
{
    public function index()
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {

            if (isset($_POST['id'])) {

                PostRepository::deletePost($_POST['id']);
            
                     header('Location: /pooReseauSocial/public/index.php');
                    exit;
                }
            }
            
      
        }

        
    }
