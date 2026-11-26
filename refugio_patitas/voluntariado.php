<?php
session_start();
require_once 'conexion.php';
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Voluntariado - Refugio de Patitas</title>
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

            <?php if (isset($_SESSION['usuario_nombre'])): ?>
                <a href="cerrar_sesion.php" style="float: right;">Cerrar Sesión</a>
            <?php else: ?>
                <a href="login.php" style="float: right;">Iniciar Sesión</a>
            <?php endif; ?>
        </nav>
    </header>

    <main class="contenedor-principal" style="width: 90%; max-width: 900px; margin: 30px auto;">
        <h1>Voluntariado</h1>
        <p>Súmate a nuestro equipo para colaborar en rescates, paseos, jornadas de adopción y difusión.</p>

        <?php if (isset($_SESSION['usuario_nombre'])): ?>
            <p style="margin-top: 15px;">¡Gracias por formar parte, <strong><?= htmlspecialchars($_SESSION['usuario_nombre'], ENT_QUOTES, 'UTF-8') ?></strong>! Puedes revisar tu <a href="panel.php">panel de voluntario</a>.</p>
        <?php else: ?>
            <p style="margin-top: 15px;">¿Quieres sumarte? <a href="registro (1).php">Regístrate aquí</a> o <a href="login.php">inicia sesión</a>.</p>
        <?php endif; ?>
    </main>
</body>
</html>