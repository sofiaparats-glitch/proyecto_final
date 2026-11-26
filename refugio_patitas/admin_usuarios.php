<?php
session_start();
require_once 'conexion.php';

if (!isset($_SESSION['usuario_id']) || ($_SESSION['usuario_rol'] ?? '') !== 'admin') {
    header("Location: login.php");
    exit;
}

$mensaje = '';
$tipoAlerta = '';

if (isset($_GET['aviso'])) {
    if ($_GET['aviso'] === 'editado') {
        $mensaje = 'Usuario actualizado correctamente.';
        $tipoAlerta = 'exito';
    } elseif ($_GET['aviso'] === 'archivado') {
        $mensaje = 'Usuario archivado correctamente.';
        $tipoAlerta = 'exito';
    } elseif ($_GET['aviso'] === 'reactivado') {
        $mensaje = 'Usuario reactivado correctamente.';
        $tipoAlerta = 'exito';
    }
}

$busqueda = trim($_GET['busqueda'] ?? '');

if (!empty($busqueda)) {
    $stmt = $pdo->prepare(
        "SELECT id, nombre, email, rol, activo FROM usuarios WHERE activo = 1 AND (nombre LIKE ? OR email LIKE ? OR rol LIKE ?) ORDER BY id DESC"
    );
    $stmt->execute(["%$busqueda%", "%$busqueda%", "%$busqueda%"]);
} else {
    $stmt = $pdo->query("SELECT id, nombre, email, rol, activo FROM usuarios WHERE activo = 1 ORDER BY id DESC");
}
$usuarios = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Administrar Usuarios - Refugio de Patitas</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
    <header>
        <nav class="menu">
            <a href="index.php">Inicio</a>
            <a href="admin_usuarios.php">Usuarios Activos</a>
            <a href="usuarios_archivados.php">Usuarios Archivados</a>
            <a href="panel.php">Panel Voluntario</a>
            <a href="cerrar_sesion.php" style="float: right;">Cerrar Sesión</a>
        </nav>
    </header>

    <main class="contenedor-admin" style="width: 92%; max-width: 1050px; margin: 30px auto;">
        <h2>Administración de Usuarios Activos</h2>
        <p>Sesión iniciada como: <strong><?= htmlspecialchars($_SESSION['usuario_nombre'] ?? '', ENT_QUOTES, 'UTF-8') ?></strong></p>

        <?php if (!empty($mensaje)): ?>
            <div class="alerta <?= $tipoAlerta ?>" style="margin-top: 15px;">
                <?= htmlspecialchars($mensaje, ENT_QUOTES, 'UTF-8') ?>
            </div>
        <?php endif; ?>

        <form method="GET" action="admin_usuarios.php" style="margin: 20px 0; display: flex; gap: 10px; flex-wrap: wrap;">
            <input type="text" name="busqueda" value="<?= htmlspecialchars($busqueda, ENT_QUOTES, 'UTF-8') ?>" placeholder="Buscar por nombre, email o rol..." style="flex: 1; min-width: 220px;">
            <button type="submit" class="btn-submit" style="width: auto; padding: 10px 18px;">Buscar</button>
            <?php if (!empty($busqueda)): ?>
                <a href="admin_usuarios.php" style="align-self: center;">Limpiar</a>
            <?php endif; ?>
        </form>

        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Nombre</th>
                    <th>Email</th>
                    <th>Rol</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                <?php if (count($usuarios) > 0): ?>
                    <?php foreach ($usuarios as $u): ?>
                        <tr>
                            <td><?= (int)$u['id'] ?></td>
                            <td><?= htmlspecialchars($u['nombre'], ENT_QUOTES, 'UTF-8') ?></td>
                            <td><?= htmlspecialchars($u['email'], ENT_QUOTES, 'UTF-8') ?></td>
                            <td><?= htmlspecialchars($u['rol'], ENT_QUOTES, 'UTF-8') ?></td>
                            <td>
                                <a href="editar_usuario.php?id=<?= (int)$u['id'] ?>">Editar</a> |
                                <a href="archivar_usuario.php?id=<?= (int)$u['id'] ?>" onclick="return confirm('¿Archivar este usuario?');">Archivar</a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="5" style="text-align: center;">No hay usuarios activos para mostrar.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </main>
</body>
</html>