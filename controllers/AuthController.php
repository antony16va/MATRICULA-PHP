<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../models/Usuario.php';

class AuthController {
    private $db;
    private $usuarioModel;

    public function __construct() {
        global $mysqldb;
        $this->db = $mysqldb;
        $this->usuarioModel = new Usuario($this->db);
    }

    public function login() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $usuario = $_POST['usuario'] ?? '';
            $password = $_POST['password'] ?? '';

            $resultado = $this->usuarioModel->autenticar($usuario, $password);

            if ($resultado) {
                session_start();
                $_SESSION['usuario_id'] = $resultado['id'];
                $_SESSION['usuario_nombre'] = $resultado['nombre'];
                $_SESSION['usuario_tipo'] = $resultado['tipo'];
                header('Location: /PHP/views/dashboard.php');
                exit();
            } else {
                session_start();
                $_SESSION['error'] = 'Usuario o contraseña incorrectos';
                header('Location: /PHP/views/login.php');
                exit();
            }
        }
    }

    public function logout() {
        session_start();
        session_destroy();
        header('Location: /PHP/index.php');
        exit();
    }
}
?>
