<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION['usuario_id'])) {
    header('Location: ' . BASE_URL . '/views/login.php');
    exit();
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $page_title ?? 'Sistema de Matrícula'; ?></title>
    <link rel="stylesheet" href="<?php echo ASSETS_URL; ?>/css/style.css">
</head>
<body>
    <nav class="navbar">
        <div class="container">
            <h1>Sistema de Matrícula - UNFV</h1>
            <div class="nav-links">
                <span>Bienvenido, <?php echo $_SESSION['usuario_nombre']; ?></span>
                <a href="<?php echo BASE_URL; ?>/controllers/auth.php?action=logout">Cerrar Sesión</a>
            </div>
        </div>
    </nav>
    <main class="container">
