<?php
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../config/database.php';
$page_title = 'Dashboard';
require_once __DIR__ . '/../includes/header.php';
?>

<div class="dashboard">
    <h2>Panel de Control</h2>

    <div class="dashboard-cards">
        <?php if ($_SESSION['usuario_tipo'] === 'estudiante'): ?>
            <div class="card">
                <h3>Mis Cursos</h3>
                <a href="mis-cursos.php" class="btn">Ver Cursos</a>
            </div>
            <div class="card">
                <h3>Matricularme</h3>
                <a href="matricula.php" class="btn">Nueva Matrícula</a>
            </div>
        <?php elseif ($_SESSION['usuario_tipo'] === 'docente'): ?>
            <div class="card">
                <h3>Mis Cursos</h3>
                <a href="cursos-docente.php" class="btn">Ver Cursos</a>
            </div>
            <div class="card">
                <h3>Estudiantes</h3>
                <a href="estudiantes.php" class="btn">Ver Estudiantes</a>
            </div>
        <?php elseif ($_SESSION['usuario_tipo'] === 'admin'): ?>
            <div class="card">
                <h3>Usuarios</h3>
                <a href="usuarios.php" class="btn">Gestionar</a>
            </div>
            <div class="card">
                <h3>Cursos</h3>
                <a href="cursos.php" class="btn">Gestionar</a>
            </div>
            <div class="card">
                <h3>Matrículas</h3>
                <a href="matriculas.php" class="btn">Gestionar</a>
            </div>
        <?php endif; ?>
    </div>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
