CREATE DATABASE IF NOT EXISTS `refugio_patitas`
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE `refugio_patitas`;

CREATE TABLE IF NOT EXISTS `usuarios` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `nombre` VARCHAR(120) NOT NULL,
  `email` VARCHAR(150) NOT NULL,
  `password_visible` VARCHAR(255) NOT NULL,
  `rol` ENUM('admin', 'voluntario') NOT NULL DEFAULT 'voluntario',
  `activo` TINYINT(1) NOT NULL DEFAULT 1,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_usuarios_email` (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `usuarios` (`nombre`, `email`, `password_visible`, `rol`, `activo`) VALUES
('Administrador Refugio', 'admin@patitas.com', 'admin123', 'admin', 1),
('Lucas Voluntario', 'lucas@patitas.com', 'voluntario1', 'voluntario', 1),
('Usuario Archivado', 'archivado@patitas.com', 'clave123', 'voluntario', 0)
ON DUPLICATE KEY UPDATE
  `nombre` = VALUES(`nombre`),
  `password_visible` = VALUES(`password_visible`),
  `rol` = VALUES(`rol`),
  `activo` = VALUES(`activo`);