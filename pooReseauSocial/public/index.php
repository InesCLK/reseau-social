
<?php 
session_start();
require_once "../core/Router.php";
require_once "../src/models/Db.php";



// //repositories
require_once "../src/models/repositories/UserRepository.php";
require_once "../src/models/repositories/PostRepository.php";


// //modeles
require_once "../src/models/User.php";
require_once "../src/models/Post.php";


// //controller 
require_once "../src/controllers/controller.php";
require_once "../src/controllers/RegisterController.php";
require_once "../src/controllers/LoginController.php";
require_once "../src/controllers/LogoutController.php";
require_once "../src/controllers/contenuController.php";
require_once "../src/controllers/MainController.php";
require_once "../src/controllers/DeleteController.php";
require_once "../src/controllers/UpdateController.php";
require_once "../src/controllers/LikeController.php";

$router = new Router();
$router->start();