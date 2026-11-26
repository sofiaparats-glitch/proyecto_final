<?php
session_start();
require_once 'conexion.php';
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Nosotros - Refugio de Patitas</title>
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
        <h1>Sobre Nosotros</h1>
        <p>En <strong>Refugio de Patitas</strong> trabajamos junto a voluntarios y vecinos para brindar tránsito, salud veterinaria y segundas oportunidades a perros y gatos.</p>

        <h2 style="margin-top: 20px;">Nuestra Misión</h2>
        <p>Promover la adopción responsable, la castración y el respeto hacia todos los animales.</p>
    </main>
</body>
</html>