<?php
require_once 'conexion.php';

$mensaje = '';
$rolesPermitidos = ['usuario', 'voluntario'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nombre         = trim($_POST['nombre'] ?? '');
    $email          = trim($_POST['email'] ?? '');
    $password       = $_POST['password'] ?? '';
    $telefono       = trim($_POST['telefono'] ?? '');
    $localidad      = trim($_POST['localidad'] ?? '');
    $edadRaw        = trim($_POST['edad'] ?? '');
    $disponibilidad = trim($_POST['disponibilidad'] ?? 'Fines de semana');
    $tipoCuenta     = $_POST['rol'] ?? 'voluntario';

    $edad = ($edadRaw !== '') ? (int)$edadRaw : null;

    if ($nombre === '' || $email === '' || $password === '') {
        $mensaje = 'Completá nombre, correo y contraseña.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $mensaje = 'Ingresá un correo electrónico válido.';
    } elseif (!in_array($tipoCuenta, $rolesPermitidos, true)) {
        $mensaje = 'Seleccioná un tipo de cuenta válido.';
    } elseif ($edad !== null && ($edad < 1 || $edad > 120)) {
        $mensaje = 'Ingresá una edad válida.';
    } else {
        $stmt = $pdo->prepare('SELECT id FROM usuarios WHERE email = :email');
        $stmt->execute(['email' => $email]);

        if ($stmt->fetch()) {
            $mensaje = 'Ese correo electrónico ya está registrado.';
        } else {
            // Tu tabla usa ENUM('admin','voluntario'), por eso guardamos 'voluntario' desde el registro público
            $rolParaSql = 'voluntario';
            $dispParaSql = ($disponibilidad !== '') ? $disponibilidad : 'Fines de semana';

            $insert = $pdo->prepare(
                'INSERT INTO usuarios
                    (nombre, email, password_visible, telefono, localidad, edad, disponibilidad, rol, activo)
                VALUES
                    (:nombre, :email, :password_visible, :telefono, :localidad, :edad, :disponibilidad, :rol, :activo)'
            );
            $insert->execute([
                'nombre'           => $nombre,
                'email'            => $email,
                'password_visible' => $password,
                'telefono'         => ($telefono !== '') ? $telefono : null,
                'localidad'        => ($localidad !== '') ? $localidad : null,
                'edad'             => $edad,
                'disponibilidad'   => $dispParaSql,
                'rol'              => $rolParaSql,
                'activo'           => 1
            ]);

            header('Location: login.php?registro=ok');
            exit;
        }
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registro - Refugio de Patitas</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
    <main>
        <h2>Crear cuenta</h2>
        <p>Registrate como usuario nuevo o voluntario del refugio.</p>

        <?php if ($mensaje !== ''): ?>
            <p role="alert"><?= htmlspecialchars($mensaje, ENT_QUOTES, 'UTF-8') ?></p>
        <?php endif; ?>

        <form method="POST" action="registro.php">
            <div>
                <label for="nombre">Nombre completo</label>
                <input type="text" id="nombre" name="nombre" required>
            </div>

            <div>
                <label for="email">Correo electrónico</label>
                <input type="email" id="email" name="email" required>
            </div>

            <div>
                <label for="password">Contraseña</label>
                <input type="password" id="password" name="password" required>
            </div>

            <div>
                <label for="telefono">Teléfono</label>
                <input type="text" id="telefono" name="telefono">
            </div>

            <div>
                <label for="localidad">Localidad</label>
                <input type="text" id="localidad" name="localidad">
            </div>

            <div>
                <label for="edad">Edad</label>
                <input type="number" id="edad" name="edad" min="1" max="120">
            </div>

            <div>
                <label for="disponibilidad">Disponibilidad</label>
                <input type="text" id="disponibilidad" name="disponibilidad" value="Fines de semana">
            </div>

            <div>
                <label for="rol">Tipo de cuenta</label>
                <select id="rol" name="rol" required>
                    <option value="usuario">Usuario nuevo</option>
                    <option value="voluntario">Voluntario</option>
                </select>
            </div>

            <button type="submit">Registrarse</button>
        </form>

        <p>¿Ya tenés cuenta? <a href="login.php">Iniciá sesión</a></p>
    </main>
</body>
</html>