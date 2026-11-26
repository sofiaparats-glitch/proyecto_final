<?php
session_start();
require_once 'conexion.php';

$mascotas = [];
try {
    $stmt = $pdo->query("SELECT id, nombre, especie, edad_aprox, descripcion, estado FROM mascotas_adopcion WHERE estado != 'Adoptado' ORDER BY id DESC LIMIT 6");
    $mascotas = $stmt->fetchAll();
} catch (PDOException $e) {
    $mascotas = [];
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inicio - Refugio_voluntariado</title>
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
                <div class="sesion-info sesion-derecha">
                    <span>Hola, <strong><?= htmlspecialchars($_SESSION['usuario_nombre'], ENT_QUOTES, 'UTF-8') ?></strong></span>
                    <?php if (($_SESSION['usuario_rol'] ?? '') === 'admin'): ?>
                        <a href="admin_usuarios.php">Panel Admin</a>
                    <?php else: ?>
                        <a href="panel.php">Mi Panel</a>
                    <?php endif; ?>
                    <a href="cerrar_sesion.php">Cerrar Sesión</a>
                </div>
            <?php else: ?>
                <div class="sesion-info sesion-derecha">
                    <a href="login.php">Iniciar Sesión</a>
                    <a href="registro (1).php">Registrarse</a>
                </div>
            <?php endif; ?>
        </nav>
    </header>

    <main class="contenedor-principal contenedor-ancho">

        <section class="hero">
            <h1>Bienvenidos a Refugio de Patitas</h1>
            <p>Rescatamos, rehabilitamos y buscamos familias responsables para perros y gatos que necesitan una segunda oportunidad.</p>
            <div class="hero-botones">
                <a href="voluntariado.php" class="btn-hero">Quiero ser Voluntario</a>
                <a href="donaciones.php" class="btn-hero secundario">Hacer una Donación</a>
            </div>
        </section>

        <?php if (isset($_SESSION['usuario_nombre'])): ?>
            <div class="alerta exito">
                Sesión activa como <strong><?= htmlspecialchars($_SESSION['usuario_nombre'], ENT_QUOTES, 'UTF-8') ?></strong>
                (Rol: <?= htmlspecialchars($_SESSION['usuario_rol'] ?? 'voluntario', ENT_QUOTES, 'UTF-8') ?>).
            </div>
        <?php endif; ?>

        <section class="seccion-bloque">
            <h2>Nuestros Rescatados en Busca de Hogar</h2>
            <p>Conoce a algunos de los animales que actualmente cuidamos en el refugio:</p>

            <div class="grid-cards">
                <?php if (count($mascotas) > 0): ?>
                    <?php foreach ($mascotas as $m): ?>
                        <article class="card-item">
                            <span class="badge-estado"><?= htmlspecialchars($m['estado'], ENT_QUOTES, 'UTF-8') ?></span>
                            <h3><?= htmlspecialchars($m['nombre'], ENT_QUOTES, 'UTF-8') ?> (<?= htmlspecialchars($m['especie'], ENT_QUOTES, 'UTF-8') ?>)</h3>
                            <p><strong>Edad aproximada:</strong> <?= htmlspecialchars($m['edad_aprox'], ENT_QUOTES, 'UTF-8') ?></p>
                            <p class="card-descripcion"><?= htmlspecialchars($m['descripcion'], ENT_QUOTES, 'UTF-8') ?></p>
                            <p class="card-enlace"><a href="contacto.php">Consultar por adopción &rarr;</a></p>
                        </article>
                    <?php endforeach; ?>
                <?php else: ?>
                    <article class="card-item">
                        <span class="badge-estado">Disponible</span>
                        <h3>Toby (Perro)</h3>
                        <p><strong>Edad aproximada:</strong> 2 años</p>
                        <p class="card-descripcion">Muy juguetón, vacunado y desparasitado. Ideal para familia con patio.</p>
                        <p class="card-enlace"><a href="contacto.php">Consultar por adopción &rarr;</a></p>
                    </article>

                    <article class="card-item">
                        <span class="badge-estado">Disponible</span>
                        <h3>Luna (Gato)</h3>
                        <p><strong>Edad aproximada:</strong> 8 meses</p>
                        <p class="card-descripcion">Cariñosa, castrada y acostumbrada a convivir con otros gatos.</p>
                        <p class="card-enlace"><a href="contacto.php">Consultar por adopción &rarr;</a></p>
                    </article>

                    <article class="card-item">
                        <span class="badge-estado">En tratamiento</span>
                        <h3>Milo (Perro)</h3>
                        <p><strong>Edad aproximada:</strong> 4 años</p>
                        <p class="card-descripcion">Tranquilo y compañero, actualmente en recuperación nutricional.</p>
                        <p class="card-enlace"><a href="contacto.php">Consultar por tránsito &rarr;</a></p>
                    </article>
                <?php endif; ?>
            </div>
        </section>

        <section class="seccion-bloque">
            <h2>¿Cómo puedes colaborar?</h2>
            <div class="grid-cards">
                <div class="card-item">
                    <h3>1. Adoptá</h3>
                    <p>Brindá un hogar definitivo y responsable a uno de nuestros rescatados.</p>
                </div>
                <div class="card-item">
                    <h3>2. Sumate como Voluntario</h3>
                    <p>Ayudanos en traslados veterinarios, paseos, limpieza o jornadas de adopción.</p>
                </div>
                <div class="card-item">
                    <h3>3. Doná Insumos</h3>
                    <p>Cada aporte de alimento balanceado, mantas o medicación salva vidas.</p>
                </div>
            </div>
        </section>

    </main>
</body>
</html>