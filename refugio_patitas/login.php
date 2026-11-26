<?php
session_start();
require_once 'conexion.php';

$mensaje = '';
$tipoAlerta = '';

if (isset($_GET['registro']) && $_GET['registro'] === 'exito') {
    $mensaje = '¡Registro exitoso! Ya puedes iniciar sesión con tus datos.';
    $tipoAlerta = 'exito';
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $correo = trim($_POST['correo'] ?? '');
    $pass   = $_POST['password'] ?? '';

    if (empty($correo) || empty($pass)) {
        $mensaje = 'Por favor, completa todos los campos.';
        $tipoAlerta = 'error';
    } else {
        try {
            $stmt = $pdo->prepare("SELECT id, nombre, email, password_visible, rol, activo FROM usuarios WHERE email = ?");
            $stmt->execute([$correo]);
            $usuario = $stmt->fetch();

            if ($usuario && $pass === $usuario['password_visible']) {
                if (isset($usuario['activo']) && (int)$usuario['activo'] === 0) {
                    $mensaje = 'Tu cuenta se encuentra inactiva o archivada. Comunícate con la administración.';
                    $tipoAlerta = 'error';
                } else {
                    $_SESSION['usuario_id']     = $usuario['id'];
                    $_SESSION['usuario_nombre'] = $usuario['nombre'];
                    $_SESSION['usuario_rol']    = $usuario['rol'];

                    header("Location: index.php");
                    exit;
                }
            } else {
                $mensaje = 'Correo electrónico o contraseña incorrectos.';
                $tipoAlerta = 'error';
            }
        } catch (PDOException $e) {
            $mensaje = 'Error al iniciar sesión: ' . $e->getMessage();
            $tipoAlerta = 'error';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Iniciar Sesión - Refugio de Patitas</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
    <div class="contenedor-form">
        <h2>Iniciar Sesión</h2>
        <p class="subtitulo">Ingresa al portal del refugio</p>

        <?php if (!empty($mensaje)): ?>
            <div class="alerta <?= $tipoAlerta ?>">
                <?= htmlspecialchars($mensaje, ENT_QUOTES, 'UTF-8') ?>
            </div>
        <?php endif; ?>

        <form action="login.php" method="POST" autocomplete="off">
            <div class="campo-grupo">
                <label for="correo">Correo Electrónico:</label>
                <input type="email" id="correo" name="correo" value="<?= htmlspecialchars($_POST['correo'] ?? '', ENT_QUOTES, 'UTF-8') ?>" required>
            </div>

            <div class="campo-grupo">
                <label for="password">Contraseña:</label>
                <input type="password" id="password" name="password" required>
            </div>

            <button type="submit" class="btn-submit">Ingresar</button>
        </form>

        <p class="enlace-secundario">¿No tienes cuenta? <a href="registro.php">Regístrate aquí</a></p>
    </div>
</body>
</html>