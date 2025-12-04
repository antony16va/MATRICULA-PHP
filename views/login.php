<?php
require_once __DIR__ . '/../config/config.php';
session_start();

if (isset($_SESSION['usuario_id'])) {
    header('Location: dashboard.php');
    exit();
}

$error = $_SESSION['error'] ?? '';
unset($_SESSION['error']);
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Iniciar Sesión - UNFV</title>
    <link href="<?php echo ASSETS_URL; ?>/css/style.css" rel="stylesheet">
</head>
<body class="login-page">
    <div class="contenedor">
        <h2>Iniciar Sesión</h2>
        <?php if ($error): ?>
            <div class="error-message"><?php echo htmlspecialchars($error); ?></div>
        <?php endif; ?>
        <form name="forma" method="POST" action="<?php echo BASE_URL; ?>/controllers/auth.php?action=login">
            <div class="elemento">
                <label for="usuario">Usuario/Correo</label>
                <input type="text" id="usuario" name="usuario" required>
            </div>
            <div class="elemento">
                <label for="password">Contraseña</label>
                <input type="password" id="password" name="password" required>
            </div>
            <div class="extras">
                <input type="checkbox" id="recordar" name="recordar">
                <label for="recordar">Recordar Contraseña</label>
                <a href="#">Olvidé mi contraseña</a>
            </div>
            <div class="botones">
                <input type="submit" id="boton-ingresar" value="Ingresar">
            </div>
        </form>
    </div>
</body>
</html>
