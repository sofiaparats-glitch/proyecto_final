-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Servidor: localhost
-- Tiempo de generación: 19-11-2026 a las 12:49:35
-- Versión del servidor: 10.4.32-MariaDB
-- Versión de PHP: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Base de datos: `refugio_patitas`
--

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `consultas_contacto`
--

CREATE TABLE `consultas_contacto` (
  `id` int(10) UNSIGNED NOT NULL,
  `nombre` varchar(120) NOT NULL,
  `email` varchar(150) NOT NULL,
  `telefono` varchar(30) DEFAULT NULL,
  `asunto` varchar(120) NOT NULL,
  `mensaje` text NOT NULL,
  `leido` tinyint(1) NOT NULL DEFAULT 0,
  `fecha_envio` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `donaciones_registro`
--

CREATE TABLE `donaciones_registro` (
  `id` int(10) UNSIGNED NOT NULL,
  `usuario_id` int(10) UNSIGNED DEFAULT NULL,
  `donante_nombre` varchar(120) NOT NULL,
  `tipo_aporte` enum('Dinero','Alimento','Medicamentos','Insumos') NOT NULL DEFAULT 'Dinero',
  `detalle` varchar(255) NOT NULL,
  `fecha_donacion` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `mascotas_adopcion`
--

CREATE TABLE `mascotas_adopcion` (
  `id` int(10) UNSIGNED NOT NULL,
  `nombre` varchar(80) NOT NULL,
  `especie` enum('Perro','Gato','Otro') NOT NULL DEFAULT 'Perro',
  `edad_aprox` varchar(50) NOT NULL,
  `descripcion` text NOT NULL,
  `estado` enum('Disponible','En tratamiento','Adoptado') NOT NULL DEFAULT 'Disponible',
  `fecha_ingreso` date NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `mascotas_adopcion`
--

INSERT INTO `mascotas_adopcion` (`id`, `nombre`, `especie`, `edad_aprox`, `descripcion`, `estado`, `fecha_ingreso`) VALUES
(1, 'Toby', 'Perro', '2 años', 'Muy juguetón, vacunado y desparasitado. Ideal para familia con patio.', 'Disponible', '2026-10-15'),
(2, 'Luna', 'Gato', '8 meses', 'Cariñosa, castrada y acostumbrada a convivir con otros gatos.', 'Disponible', '2026-11-01'),
(3, 'Milo', 'Perro', '4 años', 'Tranquilo y compañero, en recuperación nutricional.', 'En tratamiento', '2026-11-10'),
(4, 'Toby', 'Perro', '2 años', 'Muy juguetón, vacunado y desparasitado. Ideal para familia con patio.', 'Disponible', '2026-10-15'),
(5, 'Luna', 'Gato', '8 meses', 'Cariñosa, castrada y acostumbrada a convivir con otros gatos.', 'Disponible', '2026-11-01'),
(6, 'Milo', 'Perro', '4 años', 'Tranquilo y compañero, en recuperación nutricional.', 'En tratamiento', '2026-11-10'),
(7, 'Toby', 'Perro', '2 años', 'Muy juguetón, vacunado y desparasitado. Ideal para familia con patio.', 'Disponible', '2026-10-15'),
(8, 'Luna', 'Gato', '8 meses', 'Cariñosa, castrada y acostumbrada a convivir con otros gatos.', 'Disponible', '2026-11-01'),
(9, 'Milo', 'Perro', '4 años', 'Tranquilo y compañero, en recuperación nutricional.', 'En tratamiento', '2026-11-10');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `usuarios`
--

CREATE TABLE `usuarios` (
  `id` int(10) UNSIGNED NOT NULL,
  `nombre` varchar(120) NOT NULL,
  `email` varchar(150) NOT NULL,
  `password_visible` varchar(255) NOT NULL,
  `telefono` varchar(30) DEFAULT NULL,
  `localidad` varchar(100) DEFAULT NULL,
  `edad` tinyint(3) UNSIGNED DEFAULT NULL,
  `disponibilidad` varchar(100) DEFAULT 'Fines de semana',
  `rol` enum('admin','voluntario') NOT NULL DEFAULT 'voluntario',
  `activo` tinyint(1) NOT NULL DEFAULT 1,
  `fecha_registro` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `usuarios`
--

INSERT INTO `usuarios` (`id`, `nombre`, `email`, `password_visible`, `telefono`, `localidad`, `edad`, `disponibilidad`, `rol`, `activo`, `fecha_registro`) VALUES
(1, 'Administrador Refugio', 'admin@patitas.com', 'admin123', '1155550001', 'CABA', 28, 'Todos los días', 'admin', 1, '2026-11-19 11:11:42'),
(2, 'Lucas Voluntario', 'lucas@patitas.com', 'voluntario1', '1155550002', 'Avellaneda', 22, 'Fines de semana', 'voluntario', 1, '2026-11-19 11:11:42'),
(3, 'Sofía Pérez', 'sofia@patitas.com', 'patitas2026', '1155550003', 'Lanús', 19, 'Tardes', 'voluntario', 1, '2026-11-19 11:11:42'),
(4, 'Usuario Archivado', 'archivado@patitas.com', 'clave123', '1155550004', 'Quilmes', 30, 'Mañanas', 'voluntario', 0, '2026-11-19 11:11:42');

--
-- Índices para tablas volcadas
--

--
-- Indices de la tabla `consultas_contacto`
--
ALTER TABLE `consultas_contacto`
  ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `donaciones_registro`
--
ALTER TABLE `donaciones_registro`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_donaciones_usuario` (`usuario_id`);

--
-- Indices de la tabla `mascotas_adopcion`
--
ALTER TABLE `mascotas_adopcion`
  ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `usuarios`
--
ALTER TABLE `usuarios`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_usuarios_email` (`email`);

--
-- AUTO_INCREMENT de las tablas volcadas
--

--
-- AUTO_INCREMENT de la tabla `consultas_contacto`
--
ALTER TABLE `consultas_contacto`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `donaciones_registro`
--
ALTER TABLE `donaciones_registro`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `mascotas_adopcion`
--
ALTER TABLE `mascotas_adopcion`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT de la tabla `usuarios`
--
ALTER TABLE `usuarios`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- Restricciones para tablas volcadas
--

--
-- Filtros para la tabla `donaciones_registro`
--
ALTER TABLE `donaciones_registro`
  ADD CONSTRAINT `fk_donaciones_usuario` FOREIGN KEY (`usuario_id`) REFERENCES `usuarios` (`id`) ON DELETE SET NULL ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
