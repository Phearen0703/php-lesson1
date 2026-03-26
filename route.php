<?php
require_once dirname(__DIR__,1) . "/config/database.php";
require_once dirname(__DIR__,1) . "/models/User.php";
require_once dirname(__DIR__,1) . "/controllers/UserController.php";

$database = new Database();
$db = $database->getConnection();

$studentController = new UserController($db);

$action = isset($_GET['action']) ? $_GET['action'] : 'dashboard';

switch($action){
    //login
    case 'login_page':
        include "../views/auth/login.php";
        break;

    case 'login_process':
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            if ($studentController->authentication($_POST)) {
                header("Location: route.php?action=dashboard");
            } else {
                header("Location: route.php?action=login_page&error=invalid");
            }
        }
        break;
    //dashboard
    case 'dashboard':
        include dirname(__DIR__,1) . "/views/index.php";
        break;


    //student

    
    default:
        include dirname(__DIR__,1) . "/views/auth/login.php";
        break;
        
}

?>