<?php
session_start();
require_once 'conexion.php';

if (!isset($_SESSION['usuario_id'])) {
    header("Location: login.php");
    exit;
}

$stmt = $pdo->prepare("SELECT id, nombre, email, rol, activo FROM usuarios WHERE id = ?");
$stmt->execute([$_SESSION['usuario_id']]);
$usuarioActual = $stmt->fetch();
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mi Panel - Refugio de Patitas</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
    <header>
        <nav class="menu">
            <a href="index.php">Inicio</a>
            <a href="donaciones.php">Donaciones</a>
            <a href="voluntariado.php">Voluntariado</a>
            <a href="contacto.php">Contacto</a>
            <a href="nosotros.php">Nosotros</a>
            <?php if (($usuarioActual['rol'] ?? '') === 'admin'): ?>
                <a href="admin_usuarios.php">Panel Admin</a>
            <?php endif; ?>
            <a href="cerrar_sesion.php" style="float: right;">Cerrar Sesión</a>
        </nav>
    </header>

    <main class="contenedor-panel" style="width: 90%; max-width: 850px; margin: 30px auto;">
        <h2>Panel de Voluntario</h2>
        <p>¡Hola, <strong><?= htmlspecialchars($usuarioActual['nombre'] ?? $_SESSION['usuario_nombre'], ENT_QUOTES, 'UTF-8') ?></strong>!</p>
        <p><strong>Correo:</strong> <?= htmlspecialchars($usuarioActual['email'] ?? '', ENT_QUOTES, 'UTF-8') ?></p>
        <p><strong>Rol:</strong> <?= htmlspecialchars($usuarioActual['rol'] ?? 'voluntario', ENT_QUOTES, 'UTF-8') ?></p>

        <hr style="margin: 20px 0;">
        <p>Desde aquí puedes acceder a las secciones de <a href="voluntariado.php">Voluntariado</a> y <a href="contacto.php">Contacto</a> para coordinar tareas del refugio.</p>
    </main>
</body>
</html>