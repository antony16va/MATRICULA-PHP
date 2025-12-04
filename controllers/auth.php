<?php
require_once __DIR__ . '/AuthController.php';

$controller = new AuthController();
$action = $_GET['action'] ?? '';

switch ($action) {
    case 'login':
        $controller->login();
        break;
    case 'logout':
        $controller->logout();
        break;
    default:
        header('Location: /PHP/views/login.php');
        exit();
}
?>
