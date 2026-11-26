<?php
// Archivo: conexion.php
// Conexión PDO centralizada para la base de datos "refugio_patitas"

$host = "localhost";
$dbname = "refugio_patitas";
$username = "root";
$password = "";

try {
    $pdo = new PDO(
        "mysql:host=$host;dbname=$dbname;charset=utf8mb4",
        $username,
        $password,
        [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES   => false,
        ]
    );

    // Mantiene compatibilidad si algún archivo usa $conexion en lugar de $pdo
    $conexion = $pdo;

} catch (PDOException $e) {
    die("Error de conexión a la base de datos: " . $e->getMessage());
}
?>