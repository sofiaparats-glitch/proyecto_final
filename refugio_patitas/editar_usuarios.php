<?php
session_start();
require_once 'conexion.php';

if (!isset($_SESSION['usuario_id']) || ($_SESSION['usuario_rol'] ?? '') !== 'admin') {
    header("Location: login.php");
    exit;
}

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT) ?: filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);

if (!$id) {
    header("Location: admin_usuarios.php");
    exit;
}

$mensaje = '';
$tipoAlerta = '';

$stmt = $pdo->prepare("SELECT id, nombre, email, password_visible, rol, activo FROM usuarios WHERE id = ?");
$stmt->execute([$id]);
$usuario = $stmt->fetch();

if (!$usuario) {
    header("Location: admin_usuarios.php");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nombre = trim($_POST['nombre'] ?? '');
    $email  = trim($_POST['email'] ?? '');
    $rol    = $_POST['rol'] ?? 'voluntario';
    $pass   = $_POST['password_visible'] ?? '';
    $activo = isset($_POST['activo']) ? 1 : 0;

    if (empty($nombre) || empty($email)) {
        $mensaje = 'El nombre y el correo electrónico son obligatorios.';
        $tipoAlerta = 'error';
    } elseif (!in_array($rol, ['admin', 'voluntario'], true)) {
        $mensaje = 'Rol no válido.';
        $tipoAlerta = 'error';
    } else {
        try {
            if (!empty($pass)) {
                $stmtUpdate = $pdo->prepare(
                    "UPDATE usuarios SET nombre = ?, email = ?, rol = ?, password_visible = ?, activo = ? WHERE id = ?"
                );
                $stmtUpdate->execute([$nombre, $email, $rol, $pass, $activo, $id]);
            } else {
                $stmtUpdate = $pdo->prepare(
                    "UPDATE usuarios SET nombre = ?, email = ?, rol = ?, activo = ? WHERE id = ?"
                );
                $stmtUpdate->execute([$nombre, $email, $rol, $activo, $id]);
            }

            header("Location: admin_usuarios.php?aviso=editado");
            exit;
        } catch (PDOException $e) {
            $mensaje = 'Error al actualizar usuario: ' . $e->getMessage();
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
    <title>Editar Usuario - Refugio de Patitas</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
    <header>
        <nav class="menu">
            <a href="index.php">Inicio</a>
            <a href="admin_usuarios.php">Usuarios Activos</a>
            <a href="usuarios_archivados.php">Usuarios Archivados</a>
            <a href="cerrar_sesion.php" style="float: right;">Cerrar Sesión</a>
        </nav>
    </header>

    <div class="contenedor-form">
        <h2>Editar Usuario #<?= (int)$usuario['id'] ?></h2>
        <p class="subtitulo">Modifica los datos de la cuenta</p>

        <?php if (!empty($mensaje)): ?>
            <div class="alerta <?= $tipoAlerta ?>">
                <?= htmlspecialchars($mensaje, ENT_QUOTES, 'UTF-8') ?>
            </div>
        <?php endif; ?>

        <form action="editar_usuario.php?id=<?= (int)$usuario['id'] ?>" method="POST" autocomplete="off">
            <input type="hidden" name="id" value="<?= (int)$usuario['id'] ?>">

            <div class="campo-grupo">
                <label for="nombre">Nombre:</label>
                <input type="text" id="nombre" name="nombre" value="<?= htmlspecialchars($usuario['nombre'], ENT_QUOTES, 'UTF-8') ?>" required>
            </div>

            <div class="campo-grupo">
                <label for="email">Correo Electrónico:</label>
                <input type="email" id="email" name="email" value="<?= htmlspecialchars($usuario['email'], ENT_QUOTES, 'UTF-8') ?>" required>
            </div>

            <div class="campo-grupo">
                <label for="rol">Rol:</label>
                <select id="rol" name="rol" style="width: 100%; padding: 10px 12px; border: 1px solid #cbd5e1; border-radius: 6px; font-size: 1rem;">
                    <option value="voluntario" <?= $usuario['rol'] === 'voluntario' ? 'selected' : '' ?>>Voluntario</option>
                    <option value="admin" <?= $usuario['rol'] === 'admin' ? 'selected' : '' ?>>Administrador</option>
                </select>
            </div>

            <div class="campo-grupo">
                <label for="password_visible">Nueva Contraseña (dejar vacío para mantener la actual):</label>
                <input type="text" id="password_visible" name="password_visible" value="<?= htmlspecialchars($usuario['password_visible'] ?? '', ENT_QUOTES, 'UTF-8') ?>">
            </div>

            <div class="campo-grupo">
                <label style="display: flex; align-items: center; gap: 8px; font-weight: normal;">
                    <input type="checkbox" name="activo" value="1" <?= (int)$usuario['activo'] === 1 ? 'checked' : '' ?> style="width: auto;">
                    Cuenta activa
                </label>
            </div>

            <button type="submit" class="btn-submit">Guardar Cambios</button>
        </form>

        <p class="enlace-secundario"><a href="admin_usuarios.php">Volver a Usuarios Activos</a></p>
    </div>
</body>
</html>