<?php
session_start();
require_once 'conexion.php';

if (!isset($_SESSION['usuario_id']) || ($_SESSION['usuario_rol'] ?? '') !== 'admin') {
    header("Location: login.php");
    exit;
}

if (isset($_GET['reactivar'])) {
    $idReactivar = filter_input(INPUT_GET, 'reactivar', FILTER_VALIDATE_INT);
    if ($idReactivar) {
        $stmtReact = $pdo->prepare("UPDATE usuarios SET activo = 1 WHERE id = ?");
        $stmtReact->execute([$idReactivar]);
        header("Location: usuarios_archivados.php?aviso=reactivado");
        exit;
    }
}

$stmt = $pdo->query("SELECT id, nombre, email, rol, activo FROM usuarios WHERE activo = 0 ORDER BY id DESC");
$archivados = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Usuarios Archivados - Refugio de Patitas</title>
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

    <main class="contenedor-admin" style="width: 92%; max-width: 1050px; margin: 30px auto;">
        <h2>Usuarios Archivados</h2>
        <p>Desde aquí puedes restaurar cuentas inactivas o archivadas.</p>

        <?php if (isset($_GET['aviso']) && $_GET['aviso'] === 'reactivado'): ?>
            <div class="alerta exito" style="margin-top: 15px;">
                Usuario reactivado correctamente.
            </div>
        <?php endif; ?>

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
                <?php if (count($archivados) > 0): ?>
                    <?php foreach ($archivados as $u): ?>
                        <tr>
                            <td><?= (int)$u['id'] ?></td>
                            <td><?= htmlspecialchars($u['nombre'], ENT_QUOTES, 'UTF-8') ?></td>
                            <td><?= htmlspecialchars($u['email'], ENT_QUOTES, 'UTF-8') ?></td>
                            <td><?= htmlspecialchars($u['rol'], ENT_QUOTES, 'UTF-8') ?></td>
                            <td>
                                <a href="usuarios_archivados.php?reactivar=<?= (int)$u['id'] ?>" onclick="return confirm('¿Reactivar este usuario?');">Reactivar</a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="5" style="text-align: center;">No hay usuarios archivados.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </main>
</body>
</html>