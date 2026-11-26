<?php
session_start();
require_once 'conexion.php';
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Donaciones - Refugio de Patitas</title>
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
        <h1>Donaciones</h1>
        <p>Tu ayuda nos permite comprar alimento balanceado, insumos médicos y cubrir tratamientos veterinarios.</p>

        <div class="tarjeta-donacion" style="background: #f9f9f9; padding: 20px; border-radius: 8px; margin-top: 20px; border: 1px solid #ddd;">
            <h2>Datos para colaborar</h2>
            <p><strong>Alias:</strong> refugio.patitas.mp</p>
            <p><strong>CVU:</strong> 0000003100000000000000</p>
            <p><strong>Insumos necesarios:</strong> Alimento para perros y gatos, pipetas, mantas y gasas.</p>
        </div>
    </main>
</body>
</html>