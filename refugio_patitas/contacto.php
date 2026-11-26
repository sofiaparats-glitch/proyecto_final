<?php
session_start();
require_once 'conexion.php';
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contacto - Refugio de Patitas</title>
    <link rel="stylesheet" href="styles.css">
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
    <style>
        #mapa-gps {
            width: 100%;
            height: 400px;
            border-radius: 8px;
            margin-top: 15px;
        }
    </style>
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
        <h1>Contacto</h1>
        <p>Escríbenos para consultas sobre adopciones, rescates o visitas al refugio.</p>

        <ul style="list-style: none; padding: 0; margin-top: 15px;">
            <li><strong>Email:</strong> contacto@refugiopatitas.org</li>
            <li><strong>Teléfono:</strong> +54 9 11 5555-1234</li>
            <li><strong>Ubicación:</strong> Buenos Aires, Argentina</li>
        </ul>

        <div style="margin-top: 25px;">
            <h2>Ubicación y GPS en Tiempo Real</h2>
            <div id="mapa-gps"></div>
        </div>
    </main>

    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
    <script>
        const map = L.map('mapa-gps').setView([-34.6037, -58.3816], 13);

        L.tileLayer('https://tile.openstreetmap.org/{z}/{x}/{y}.png', {
            maxZoom: 19,
            attribution: '&copy; OpenStreetMap'
        }).addTo(map);

        L.marker([-34.6037, -58.3816]).addTo(map)
            .bindPopup('<b>Refugio de Patitas</b><br>Punto de referencia')
            .openPopup();

        if (navigator.geolocation) {
            let marcadorUsuario = null;
            navigator.geolocation.watchPosition(
                function (pos) {
                    const lat = pos.coords.latitude;
                    const lng = pos.coords.longitude;
                    if (marcadorUsuario) {
                        marcadorUsuario.setLatLng([lat, lng]);
                    } else {
                        marcadorUsuario = L.marker([lat, lng]).addTo(map)
                            .bindPopup('Tu ubicación actual');
                    }
                },
                function (err) {
                    console.warn('Geolocalización no disponible o denegada:', err.message);
                },
                { enableHighAccuracy: true }
            );
        }
    </script>
</body>
</html>