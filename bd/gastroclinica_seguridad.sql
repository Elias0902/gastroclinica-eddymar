-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Servidor: 127.0.0.1
-- Tiempo de generación: 30-11-2026 a las 01:51:19
-- Versión del servidor: 10.4.32-MariaDB-log
-- Versión de PHP: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Base de datos: `gastroclinica_seguridad`
--

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `accesos`
--

CREATE TABLE `accesos` (
  `id_accesos` int(11) NOT NULL,
  `id_rol` int(11) NOT NULL,
  `id_modulo` int(11) NOT NULL,
  `id_permiso` int(11) NOT NULL,
  `status` tinyint(4) NOT NULL DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `accesos`
--

INSERT INTO `accesos` (`id_accesos`, `id_rol`, `id_modulo`, `id_permiso`, `status`) VALUES
(1, 5, 11, 1, 1),
(2, 5, 11, 6, 1),
(3, 5, 11, 9, 1),
(4, 5, 11, 2, 1),
(5, 5, 11, 10, 1),
(6, 5, 11, 4, 1),
(7, 5, 11, 5, 1),
(8, 5, 11, 8, 1),
(9, 5, 11, 3, 1),
(10, 5, 11, 7, 1),
(11, 5, 2, 1, 1),
(12, 5, 2, 6, 1),
(13, 5, 2, 9, 1),
(14, 5, 2, 2, 1),
(15, 5, 2, 10, 1),
(16, 5, 2, 4, 1),
(17, 5, 2, 5, 1),
(18, 5, 2, 8, 1),
(19, 5, 2, 3, 1),
(20, 5, 2, 7, 1),
(21, 5, 3, 1, 1),
(22, 5, 3, 6, 1),
(23, 5, 3, 9, 1),
(24, 5, 3, 2, 1),
(25, 5, 3, 10, 1),
(26, 5, 3, 4, 1),
(27, 5, 3, 5, 1),
(28, 5, 3, 8, 1),
(29, 5, 3, 3, 1),
(30, 5, 3, 7, 1),
(31, 5, 8, 1, 1),
(32, 5, 8, 6, 1),
(33, 5, 8, 9, 1),
(34, 5, 8, 2, 1),
(35, 5, 8, 10, 1),
(36, 5, 8, 4, 1),
(37, 5, 8, 5, 1),
(38, 5, 8, 8, 1),
(39, 5, 8, 3, 1),
(40, 5, 8, 7, 1),
(41, 5, 4, 1, 1),
(42, 5, 4, 6, 1),
(43, 5, 4, 9, 1),
(44, 5, 4, 2, 1),
(45, 5, 4, 10, 1),
(46, 5, 4, 4, 1),
(47, 5, 4, 5, 1),
(48, 5, 4, 8, 1),
(49, 5, 4, 3, 1),
(50, 5, 4, 7, 1),
(51, 5, 6, 1, 1),
(52, 5, 6, 6, 1),
(53, 5, 6, 9, 1),
(54, 5, 6, 2, 1),
(55, 5, 6, 10, 1),
(56, 5, 6, 4, 1),
(57, 5, 6, 5, 1),
(58, 5, 6, 8, 1),
(59, 5, 6, 3, 1),
(60, 5, 6, 7, 1),
(61, 5, 5, 1, 1),
(62, 5, 5, 6, 1),
(63, 5, 5, 9, 1),
(64, 5, 5, 2, 1),
(65, 5, 5, 10, 1),
(66, 5, 5, 4, 1),
(67, 5, 5, 5, 1),
(68, 5, 5, 8, 1),
(69, 5, 5, 3, 1),
(70, 5, 5, 7, 1),
(71, 5, 1, 1, 1),
(72, 5, 1, 6, 1),
(73, 5, 1, 9, 1),
(74, 5, 1, 2, 1),
(75, 5, 1, 10, 1),
(76, 5, 1, 4, 1),
(77, 5, 1, 5, 1),
(78, 5, 1, 8, 1),
(79, 5, 1, 3, 1),
(80, 5, 1, 7, 1),
(81, 5, 7, 1, 1),
(82, 5, 7, 6, 1),
(83, 5, 7, 9, 1),
(84, 5, 7, 2, 1),
(85, 5, 7, 10, 1),
(86, 5, 7, 4, 1),
(87, 5, 7, 5, 1),
(88, 5, 7, 8, 1),
(89, 5, 7, 3, 1),
(90, 5, 7, 7, 1),
(91, 5, 10, 1, 1),
(92, 5, 10, 6, 1),
(93, 5, 10, 9, 1),
(94, 5, 10, 2, 1),
(95, 5, 10, 10, 1),
(96, 5, 10, 4, 1),
(97, 5, 10, 5, 1),
(98, 5, 10, 8, 1),
(99, 5, 10, 3, 1),
(100, 5, 10, 7, 1),
(101, 5, 9, 1, 1),
(102, 5, 9, 6, 1),
(103, 5, 9, 9, 1),
(104, 5, 9, 2, 1),
(105, 5, 9, 10, 1),
(106, 5, 9, 4, 1),
(107, 5, 9, 5, 1),
(108, 5, 9, 8, 1),
(109, 5, 9, 3, 1),
(110, 5, 9, 7, 1);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `bitacoras`
--

CREATE TABLE `bitacoras` (
  `id_bitacora` bigint(20) NOT NULL,
  `id_usuario` int(11) NOT NULL,
  `modulo` varchar(100) NOT NULL,
  `accion` varchar(100) NOT NULL,
  `descripcion` varchar(500) NOT NULL DEFAULT '',
  `fecha_bitacora` datetime(6) NOT NULL DEFAULT current_timestamp(6)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `bitacoras`
--

INSERT INTO `bitacoras` (`id_bitacora`, `id_usuario`, `modulo`, `accion`, `descripcion`, `fecha_bitacora`) VALUES
(1, 1, 'Autenticator', 'LOGIN', 'El usuario @superusuario inició sesión en el sistema.', '2026-11-28 01:16:06.000000'),
(2, 1, 'Autenticator', 'LOGIN', 'El usuario @superusuario inició sesión en el sistema.', '2026-11-28 01:31:11.000000'),
(3, 1, 'Autenticator', 'LOGIN', 'El usuario @superusuario inició sesión en el sistema.', '2026-11-28 01:47:22.000000'),
(4, 1, 'Autenticator', 'LOGIN', 'El usuario @superusuario inició sesión en el sistema.', '2026-11-28 01:52:03.000000'),
(5, 1, 'Autenticator', 'LOGIN', 'El usuario @superusuario inició sesión en el sistema.', '2026-11-28 01:55:13.000000'),
(6, 1, 'Autenticator', 'LOGIN', 'El usuario @superusuario inició sesión en el sistema.', '2026-11-28 01:56:55.000000'),
(7, 1, 'Autenticator', 'LOGIN', 'El usuario @superusuario inició sesión en el sistema.', '2026-11-28 01:57:09.000000'),
(8, 1, 'Autenticator', 'LOGIN', 'El usuario @superusuario inició sesión en el sistema.', '2026-11-28 02:01:58.000000'),
(9, 1, 'Autenticator', 'LOGIN', 'El usuario @superusuario inició sesión en el sistema.', '2026-11-28 02:37:56.000000'),
(10, 1, 'Autenticator', 'LOGIN', 'El usuario @superusuario inició sesión en el sistema.', '2026-11-28 02:41:53.000000'),
(11, 1, 'Autenticator', 'LOGIN', 'El usuario @superusuario inició sesión en el sistema.', '2026-11-28 02:41:54.000000'),
(12, 1, 'Autenticator', 'LOGIN', 'El usuario @superusuario inició sesión en el sistema.', '2026-11-28 02:43:37.000000'),
(13, 1, 'Autenticator', 'LOGIN', 'El usuario @superusuario inició sesión en el sistema.', '2026-11-28 02:52:26.000000'),
(14, 1, 'Autenticator', 'LOGIN', 'El usuario @superusuario inició sesión en el sistema.', '2026-11-28 02:56:38.000000'),
(15, 1, 'Autenticator', 'LOGIN', 'El usuario @superusuario inició sesión en el sistema.', '2026-11-28 09:27:32.000000'),
(16, 1, 'Autenticator', 'LOGIN', 'El usuario @superusuario inició sesión en el sistema.', '2026-11-28 09:27:54.000000'),
(17, 1, 'Autenticator', 'LOGIN', 'El usuario @superusuario inició sesión en el sistema.', '2026-11-28 09:28:01.000000'),
(18, 1, 'Autenticator', 'LOGIN', 'El usuario @superusuario inició sesión en el sistema.', '2026-11-28 09:28:46.000000'),
(19, 1, 'Autenticator', 'LOGIN', 'El usuario @superusuario inició sesión en el sistema.', '2026-11-28 09:37:27.000000'),
(20, 1, 'Autenticator', 'LOGIN', 'El usuario @superusuario inició sesión en el sistema.', '2026-11-28 10:01:31.000000'),
(21, 1, 'Autenticator', 'LOGIN', 'El usuario @superusuario inició sesión en el sistema.', '2026-11-28 10:20:55.000000'),
(22, 1, 'Autenticator', 'LOGIN', 'El usuario @superusuario inició sesión en el sistema.', '2026-11-28 10:32:08.000000'),
(23, 1, 'Autenticator', 'LOGIN', 'El usuario @superusuario inició sesión en el sistema.', '2026-11-28 10:32:09.000000'),
(24, 1, 'Autenticator', 'LOGIN', 'El usuario @superusuario inició sesión en el sistema.', '2026-11-28 10:37:00.000000'),
(25, 1, 'Autenticator', 'LOGIN', 'El usuario @superusuario inició sesión en el sistema.', '2026-11-28 10:52:51.000000'),
(26, 1, 'Autenticator', 'LOGIN', 'El usuario @superusuario inició sesión en el sistema.', '2026-11-28 10:55:32.000000'),
(27, 1, 'Autenticator', 'LOGIN', 'El usuario @superusuario inició sesión en el sistema.', '2026-11-28 11:05:35.000000'),
(28, 1, 'Autenticator', 'LOGIN', 'El usuario @superusuario inició sesión en el sistema.', '2026-11-28 11:06:07.000000'),
(29, 1, 'Autenticator', 'LOGIN', 'El usuario @superusuario inició sesión en el sistema.', '2026-11-28 11:17:36.000000'),
(30, 1, 'Autenticator', 'LOGIN', 'El usuario @superusuario inició sesión en el sistema.', '2026-11-28 11:19:18.000000'),
(31, 1, 'Autenticator', 'LOGIN', 'El usuario @superusuario inició sesión en el sistema.', '2026-11-28 11:29:19.000000'),
(32, 1, 'Autenticator', 'LOGIN', 'El usuario @superusuario inició sesión en el sistema.', '2026-11-28 11:33:15.000000'),
(33, 1, 'Autenticator', 'LOGIN', 'El usuario @superusuario inició sesión en el sistema.', '2026-11-28 11:48:50.000000'),
(34, 1, 'Autenticator', 'LOGIN', 'El usuario @superusuario inició sesión en el sistema.', '2026-11-28 11:52:36.000000'),
(35, 1, 'Autenticator', 'LOGIN', 'El usuario @superusuario inició sesión en el sistema.', '2026-11-28 14:17:05.000000'),
(36, 1, 'Autenticator', 'LOGIN', 'El usuario @superusuario inició sesión en el sistema.', '2026-11-28 14:28:58.000000'),
(37, 1, 'Autenticator', 'LOGIN', 'El usuario @superusuario inició sesión en el sistema.', '2026-11-28 14:30:03.000000'),
(38, 1, 'Autenticator', 'LOGIN', 'El usuario @superusuario inició sesión en el sistema.', '2026-11-28 14:53:42.000000'),
(39, 1, 'Autenticator', 'LOGIN', 'El usuario @superusuario inició sesión en el sistema.', '2026-11-28 15:41:29.000000'),
(40, 1, 'Autenticator', 'LOGIN', 'El usuario @superusuario inició sesión en el sistema.', '2026-11-28 16:00:21.000000'),
(41, 1, 'Autenticator', 'LOGIN', 'El usuario @superusuario inició sesión en el sistema.', '2026-11-28 17:43:45.000000'),
(42, 1, 'Autenticator', 'LOGIN', 'El usuario @superusuario inició sesión en el sistema.', '2026-11-28 18:23:13.000000'),
(43, 1, 'Autenticator', 'LOGIN', 'El usuario @superusuario inició sesión en el sistema.', '2026-11-28 19:12:38.000000'),
(44, 1, 'Autenticator', 'LOGIN', 'El usuario @superusuario inició sesión en el sistema.', '2026-11-28 19:46:55.000000'),
(45, 1, 'Autenticator', 'LOGIN', 'El usuario @superusuario inició sesión en el sistema.', '2026-11-28 20:19:59.000000'),
(46, 1, 'Autenticator', 'LOGIN', 'El usuario @superusuario inició sesión en el sistema.', '2026-11-28 20:20:02.000000'),
(47, 1, 'Autenticator', 'LOGIN', 'El usuario @superusuario inició sesión en el sistema.', '2026-11-28 20:28:07.000000'),
(48, 1, 'Autenticator', 'LOGIN', 'El usuario @superusuario inició sesión en el sistema.', '2026-11-28 20:28:07.000000'),
(49, 1, 'Autenticator', 'LOGIN', 'El usuario @superusuario inició sesión en el sistema.', '2026-11-28 20:35:01.000000'),
(50, 1, 'Autenticator', 'LOGIN', 'El usuario @superusuario inició sesión en el sistema.', '2026-11-28 21:01:53.000000');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `modulos`
--

CREATE TABLE `modulos` (
  `id_modulo` int(11) NOT NULL,
  `nombre_modulo` varchar(100) NOT NULL,
  `descripcion` varchar(255) NOT NULL DEFAULT '',
  `status` tinyint(4) NOT NULL DEFAULT 1,
  `tipo_modulo` enum('Seguridad','Negocio') NOT NULL,
  `ruta` varchar(100) NOT NULL DEFAULT '',
  `icono` varchar(50) NOT NULL DEFAULT 'fa-circle'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `modulos`
--

INSERT INTO `modulos` (`id_modulo`, `nombre_modulo`, `descripcion`, `status`, `tipo_modulo`, `ruta`, `icono`) VALUES
(1, 'Pacientes', 'Registro y consulta de pacientes', 1, 'Negocio', 'pacientes', 'fa-users'),
(2, 'Citas', 'Agenda de citas', 1, 'Negocio', 'citas', 'fa-calendar'),
(3, 'Consultas', 'Atencion clinica', 1, 'Negocio', 'consultas', 'fa-stethoscope'),
(4, 'Estudios', 'Ecosonogramas y colposcopias', 1, 'Negocio', 'estudios', 'fa-microscope'),
(5, 'Informes', 'Informes clinicos', 1, 'Negocio', 'informes', 'fa-file-medical'),
(6, 'Imagenes', 'Imagenes de estudios', 1, 'Negocio', 'imagenes', 'fa-images'),
(7, 'Prescripciones', 'Tratamientos e indicaciones', 1, 'Negocio', 'prescripciones', 'fa-prescription'),
(8, 'Documentos', 'Reposos y constancias', 1, 'Negocio', 'documentos', 'fa-file-alt'),
(9, 'Usuarios', 'Cuentas de acceso', 1, 'Seguridad', 'usuarios', 'fa-user-lock'),
(10, 'Roles', 'Roles y permisos', 1, 'Seguridad', 'roles', 'fa-shield-alt'),
(11, 'Bitacora', 'Registro de acciones', 1, 'Seguridad', 'bitacora', 'fa-history');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `notificaciones`
--

CREATE TABLE `notificaciones` (
  `id_notificaciones` bigint(20) NOT NULL,
  `id_usuario` int(11) NOT NULL,
  `titulo` varchar(150) NOT NULL,
  `descripcion_notificacion` varchar(500) NOT NULL DEFAULT '',
  `enlace` varchar(255) DEFAULT NULL,
  `fecha_notificacion` datetime(6) NOT NULL DEFAULT current_timestamp(6),
  `leido` tinyint(4) NOT NULL DEFAULT 0,
  `tipo` varchar(50) NOT NULL DEFAULT 'informativa',
  `status` tinyint(4) NOT NULL DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `permisos`
--

CREATE TABLE `permisos` (
  `id_permisos` int(11) NOT NULL,
  `nombre_permiso` varchar(100) NOT NULL,
  `tipo` enum('CRUD','Especial') NOT NULL DEFAULT 'Especial'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `permisos`
--

INSERT INTO `permisos` (`id_permisos`, `nombre_permiso`, `tipo`) VALUES
(1, 'Agregar', 'CRUD'),
(2, 'Consultar', 'CRUD'),
(3, 'Modificar', 'CRUD'),
(4, 'Eliminar', 'CRUD'),
(5, 'Emitir informe', 'Especial'),
(6, 'Anular informe', 'Especial'),
(7, 'Prescribir', 'Especial'),
(8, 'Emitir reposo', 'Especial'),
(9, 'Compartir documento', 'Especial'),
(10, 'Consultar historia clinica', 'Especial');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `permisos_usuario`
--

CREATE TABLE `permisos_usuario` (
  `id_permiso_usuario` int(11) NOT NULL,
  `id_usuario` int(11) NOT NULL,
  `id_modulo` int(11) NOT NULL,
  `id_permiso` int(11) NOT NULL,
  `status` tinyint(4) NOT NULL DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `roles`
--

CREATE TABLE `roles` (
  `id_rol` int(11) NOT NULL,
  `nombre_rol` varchar(100) NOT NULL,
  `descripcion` varchar(255) NOT NULL DEFAULT '',
  `status` tinyint(4) NOT NULL DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `roles`
--

INSERT INTO `roles` (`id_rol`, `nombre_rol`, `descripcion`, `status`) VALUES
(1, 'Administrador', 'Administracion del sistema', 1),
(2, 'Medico', 'Profesional de salud', 1),
(3, 'Recepcionista', 'Atencion administrativa', 1),
(4, 'Paciente', 'Acceso del paciente cuando se implemente', 1),
(5, 'Superusuario', 'Administracion inicial de la clinica', 1);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `tokens`
--

CREATE TABLE `tokens` (
  `id_tokens` bigint(20) NOT NULL,
  `id_usuario` int(11) NOT NULL,
  `token_hash` char(64) CHARACTER SET ascii COLLATE ascii_bin NOT NULL,
  `proposito` enum('recuperacion','verificacion_correo') NOT NULL,
  `expira` datetime NOT NULL,
  `usado` tinyint(4) NOT NULL DEFAULT 0,
  `fecha_creacion` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `usuarios`
--

CREATE TABLE `usuarios` (
  `id_usuario` int(11) NOT NULL,
  `nombre_usuario` varchar(100) NOT NULL,
  `password_usuario` varchar(255) NOT NULL COMMENT 'Hash generado por la aplicacion; nunca contrasena en claro',
  `email_usuario` varchar(190) NOT NULL,
  `email_verificado` tinyint(4) NOT NULL DEFAULT 0,
  `id_rol_usuario` int(11) NOT NULL,
  `avatar` varchar(255) DEFAULT NULL,
  `ultimo_acceso` datetime(6) DEFAULT NULL,
  `fecha_registro` datetime(6) NOT NULL DEFAULT current_timestamp(6),
  `status` tinyint(4) NOT NULL DEFAULT 1,
  `intentos_login` int(10) UNSIGNED NOT NULL DEFAULT 0,
  `bloqueado_hasta` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `usuarios`
--

INSERT INTO `usuarios` (`id_usuario`, `nombre_usuario`, `password_usuario`, `email_usuario`, `email_verificado`, `id_rol_usuario`, `avatar`, `ultimo_acceso`, `fecha_registro`, `status`, `intentos_login`, `bloqueado_hasta`) VALUES
(1, '@superusuario', '$2y$12$BTPm5B5MzCh814MC98Jdqe7RSgpkcGn0Poj66B9xipe7y0P64nMJS', 'eddymar@gmail.com', 1, 5, NULL, NULL, '2026-11-28 01:07:40.389486', 1, 0, NULL);

--
-- Índices para tablas volcadas
--

--
-- Indices de la tabla `accesos`
--
ALTER TABLE `accesos`
  ADD PRIMARY KEY (`id_accesos`),
  ADD UNIQUE KEY `uq_accesos_rol_modulo_permiso` (`id_rol`,`id_modulo`,`id_permiso`),
  ADD KEY `ix_accesos_modulo` (`id_modulo`),
  ADD KEY `ix_accesos_permiso` (`id_permiso`);

--
-- Indices de la tabla `bitacoras`
--
ALTER TABLE `bitacoras`
  ADD PRIMARY KEY (`id_bitacora`),
  ADD KEY `ix_bitacoras_usuario_fecha` (`id_usuario`,`fecha_bitacora`),
  ADD KEY `ix_bitacoras_fecha` (`fecha_bitacora`);

--
-- Indices de la tabla `modulos`
--
ALTER TABLE `modulos`
  ADD PRIMARY KEY (`id_modulo`),
  ADD UNIQUE KEY `uq_modulos_nombre` (`nombre_modulo`);

--
-- Indices de la tabla `notificaciones`
--
ALTER TABLE `notificaciones`
  ADD PRIMARY KEY (`id_notificaciones`),
  ADD KEY `ix_notificaciones_usuario` (`id_usuario`,`leido`,`fecha_notificacion`);

--
-- Indices de la tabla `permisos`
--
ALTER TABLE `permisos`
  ADD PRIMARY KEY (`id_permisos`),
  ADD UNIQUE KEY `uq_permisos_nombre` (`nombre_permiso`);

--
-- Indices de la tabla `permisos_usuario`
--
ALTER TABLE `permisos_usuario`
  ADD PRIMARY KEY (`id_permiso_usuario`),
  ADD UNIQUE KEY `uq_permiso_usuario` (`id_usuario`,`id_modulo`,`id_permiso`),
  ADD KEY `ix_permiso_usuario_modulo` (`id_modulo`),
  ADD KEY `ix_permiso_usuario_permiso` (`id_permiso`);

--
-- Indices de la tabla `roles`
--
ALTER TABLE `roles`
  ADD PRIMARY KEY (`id_rol`),
  ADD UNIQUE KEY `uq_roles_nombre` (`nombre_rol`);

--
-- Indices de la tabla `tokens`
--
ALTER TABLE `tokens`
  ADD PRIMARY KEY (`id_tokens`),
  ADD UNIQUE KEY `uq_tokens_hash` (`token_hash`),
  ADD KEY `ix_tokens_usuario` (`id_usuario`);

--
-- Indices de la tabla `usuarios`
--
ALTER TABLE `usuarios`
  ADD PRIMARY KEY (`id_usuario`),
  ADD UNIQUE KEY `uq_usuarios_nombre` (`nombre_usuario`),
  ADD UNIQUE KEY `uq_usuarios_email` (`email_usuario`),
  ADD KEY `ix_usuarios_rol` (`id_rol_usuario`);

--
-- AUTO_INCREMENT de las tablas volcadas
--

--
-- AUTO_INCREMENT de la tabla `accesos`
--
ALTER TABLE `accesos`
  MODIFY `id_accesos` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=111;

--
-- AUTO_INCREMENT de la tabla `bitacoras`
--
ALTER TABLE `bitacoras`
  MODIFY `id_bitacora` bigint(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=51;

--
-- AUTO_INCREMENT de la tabla `modulos`
--
ALTER TABLE `modulos`
  MODIFY `id_modulo` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT de la tabla `notificaciones`
--
ALTER TABLE `notificaciones`
  MODIFY `id_notificaciones` bigint(20) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `permisos`
--
ALTER TABLE `permisos`
  MODIFY `id_permisos` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT de la tabla `permisos_usuario`
--
ALTER TABLE `permisos_usuario`
  MODIFY `id_permiso_usuario` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `roles`
--
ALTER TABLE `roles`
  MODIFY `id_rol` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT de la tabla `tokens`
--
ALTER TABLE `tokens`
  MODIFY `id_tokens` bigint(20) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `usuarios`
--
ALTER TABLE `usuarios`
  MODIFY `id_usuario` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- Restricciones para tablas volcadas
--

--
-- Filtros para la tabla `accesos`
--
ALTER TABLE `accesos`
  ADD CONSTRAINT `fk_accesos_modulo` FOREIGN KEY (`id_modulo`) REFERENCES `modulos` (`id_modulo`),
  ADD CONSTRAINT `fk_accesos_permiso` FOREIGN KEY (`id_permiso`) REFERENCES `permisos` (`id_permisos`),
  ADD CONSTRAINT `fk_accesos_rol` FOREIGN KEY (`id_rol`) REFERENCES `roles` (`id_rol`);

--
-- Filtros para la tabla `bitacoras`
--
ALTER TABLE `bitacoras`
  ADD CONSTRAINT `fk_bitacoras_usuario` FOREIGN KEY (`id_usuario`) REFERENCES `usuarios` (`id_usuario`);

--
-- Filtros para la tabla `notificaciones`
--
ALTER TABLE `notificaciones`
  ADD CONSTRAINT `fk_notificaciones_usuario` FOREIGN KEY (`id_usuario`) REFERENCES `usuarios` (`id_usuario`);

--
-- Filtros para la tabla `permisos_usuario`
--
ALTER TABLE `permisos_usuario`
  ADD CONSTRAINT `fk_permiso_usuario_modulo` FOREIGN KEY (`id_modulo`) REFERENCES `modulos` (`id_modulo`),
  ADD CONSTRAINT `fk_permiso_usuario_permiso` FOREIGN KEY (`id_permiso`) REFERENCES `permisos` (`id_permisos`),
  ADD CONSTRAINT `fk_permiso_usuario_usuario` FOREIGN KEY (`id_usuario`) REFERENCES `usuarios` (`id_usuario`);

--
-- Filtros para la tabla `tokens`
--
ALTER TABLE `tokens`
  ADD CONSTRAINT `fk_tokens_usuario` FOREIGN KEY (`id_usuario`) REFERENCES `usuarios` (`id_usuario`);

--
-- Filtros para la tabla `usuarios`
--
ALTER TABLE `usuarios`
  ADD CONSTRAINT `fk_usuarios_roles` FOREIGN KEY (`id_rol_usuario`) REFERENCES `roles` (`id_rol`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
