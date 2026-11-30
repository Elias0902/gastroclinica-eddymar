-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Servidor: 127.0.0.1
-- Tiempo de generación: 30-11-2026 a las 01:49:59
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
-- Base de datos: `gastroclinica_negocio`
--

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `accesos_documento`
--

CREATE TABLE `accesos_documento` (
  `id_acceso` bigint(20) UNSIGNED NOT NULL,
  `id_version` int(10) UNSIGNED NOT NULL,
  `token_hash` char(64) CHARACTER SET ascii COLLATE ascii_bin NOT NULL,
  `fecha_expiracion` datetime NOT NULL,
  `fecha_revocacion` datetime DEFAULT NULL,
  `fecha_creacion` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `accesos_documento`
--

INSERT INTO `accesos_documento` (`id_acceso`, `id_version`, `token_hash`, `fecha_expiracion`, `fecha_revocacion`, `fecha_creacion`) VALUES
(1, 1, 'abed744055af54e9cf07d5ddf51a53cce7fa14110be9d689652e243ef7da9b4c', '2027-05-23 10:00:00', NULL, '2026-11-28 02:06:29'),
(2, 2, '1a98529b44524e4fff8f3f9a8a7716671ff8a65a00a462e82f64576ab77eb0ca', '2027-05-23 10:05:00', NULL, '2026-11-28 02:06:29'),
(3, 3, 'b5d23be98522a77472850b18416a49297d1b148a34da73e4bbeccd48de897ba4', '2027-05-23 10:30:00', NULL, '2026-11-28 02:06:29'),
(4, 4, '4a739f3047bd6d833df27bf24358ca316c430f365a95fda75be382a8d64925d4', '2027-05-26 12:00:00', NULL, '2026-11-28 02:06:29'),
(5, 5, 'f5b0d8a2d099237f12dc970847430ab88f2df8d6914bf06e606fb06bed0e60c6', '2027-05-28 10:20:00', NULL, '2026-11-28 02:06:29');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `alergias`
--

CREATE TABLE `alergias` (
  `id_alergia` int(10) UNSIGNED NOT NULL,
  `id_paciente` int(10) UNSIGNED NOT NULL,
  `sustancia` varchar(200) NOT NULL,
  `reaccion` text DEFAULT NULL,
  `gravedad` varchar(80) DEFAULT NULL,
  `estado` enum('activa','inactiva','no_confirmada') NOT NULL DEFAULT 'no_confirmada',
  `observaciones` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `alergias`
--

INSERT INTO `alergias` (`id_alergia`, `id_paciente`, `sustancia`, `reaccion`, `gravedad`, `estado`, `observaciones`) VALUES
(1, 3, 'Penicilina', 'Erupción cutánea', 'Moderada', 'activa', 'Confirmada por antecedente.'),
(2, 4, 'Ninguna conocida', NULL, NULL, 'no_confirmada', 'Pendiente de evaluación completa.'),
(3, 7, 'Látex', 'Dermatitis de contacto', 'Leve', 'activa', 'Evitar guantes de látex.');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `antecedentes`
--

CREATE TABLE `antecedentes` (
  `id_antecedente` int(10) UNSIGNED NOT NULL,
  `id_paciente` int(10) UNSIGNED NOT NULL,
  `categoria` varchar(100) NOT NULL,
  `descripcion` text NOT NULL,
  `fecha_inicio` date DEFAULT NULL,
  `fecha_fin` date DEFAULT NULL,
  `observaciones` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `antecedentes`
--

INSERT INTO `antecedentes` (`id_antecedente`, `id_paciente`, `categoria`, `descripcion`, `fecha_inicio`, `fecha_fin`, `observaciones`) VALUES
(1, 3, 'Ginecológico', 'Mioma incipiente diagnosticado en ecografía transvaginal.', '2026-11-23', NULL, 'Control semestral.'),
(2, 3, 'Alérgico', 'Niega alergias conocidas.', NULL, NULL, 'Confirmado en consulta.'),
(3, 4, 'Quirúrgico', 'Cesárea segmentaria previa.', '2020-06-10', NULL, 'Sin complicaciones.'),
(4, 5, 'Familiar', 'Madre con cáncer de mama.', NULL, NULL, 'Requiere control mamario anual.'),
(5, 7, 'Ginecológico', 'Menopausia desde los 50 años.', '2020-09-30', NULL, 'Sin terapia de reemplazo hormonal.'),
(6, 8, 'Ginecológico', 'Quiste folicular de ovario izquierdo en control.', '2026-10-15', NULL, 'Ecografía de control pendiente.');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `aplicaciones_pago`
--

CREATE TABLE `aplicaciones_pago` (
  `id_pago` bigint(20) UNSIGNED NOT NULL,
  `id_cargo` bigint(20) UNSIGNED NOT NULL,
  `monto_aplicado` decimal(14,2) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `aplicaciones_pago`
--

INSERT INTO `aplicaciones_pago` (`id_pago`, `id_cargo`, `monto_aplicado`) VALUES
(1, 1, 40.00),
(2, 2, 15.00),
(3, 3, 40.00);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `bitacora_finanzas`
--

CREATE TABLE `bitacora_finanzas` (
  `id_evento` bigint(20) UNSIGNED NOT NULL,
  `id_usuario_seguridad` int(11) NOT NULL,
  `modulo` varchar(80) NOT NULL,
  `accion` varchar(50) NOT NULL,
  `id_registro` bigint(20) UNSIGNED NOT NULL,
  `motivo` varchar(500) DEFAULT NULL,
  `fecha_evento` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `cargos_paciente`
--

CREATE TABLE `cargos_paciente` (
  `id_cargo` bigint(20) UNSIGNED NOT NULL,
  `id_paciente` int(10) UNSIGNED NOT NULL,
  `id_consulta` int(10) UNSIGNED DEFAULT NULL,
  `id_estudio` int(10) UNSIGNED DEFAULT NULL,
  `id_servicio` int(10) UNSIGNED DEFAULT NULL,
  `concepto` varchar(255) NOT NULL,
  `cantidad` decimal(10,3) NOT NULL DEFAULT 1.000,
  `precio_unitario` decimal(14,2) NOT NULL,
  `moneda` char(3) NOT NULL,
  `fecha_cargo` datetime NOT NULL DEFAULT current_timestamp(),
  `estado` enum('vigente','anulado') NOT NULL DEFAULT 'vigente',
  `observaciones` varchar(500) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `cargos_paciente`
--

INSERT INTO `cargos_paciente` (`id_cargo`, `id_paciente`, `id_consulta`, `id_estudio`, `id_servicio`, `concepto`, `cantidad`, `precio_unitario`, `moneda`, `fecha_cargo`, `estado`, `observaciones`) VALUES
(1, 3, 1, NULL, 1, '[DEMO] Consulta HC-0001', 1.000, 40.00, 'USD', '2026-11-28 21:42:13', 'vigente', NULL),
(2, 3, NULL, 1, 2, '[DEMO] Ecosonograma HC-0001', 1.000, 30.00, 'USD', '2026-11-28 21:42:13', 'vigente', NULL),
(3, 4, 2, NULL, 1, '[DEMO] Consulta HC-0002', 1.000, 40.00, 'USD', '2026-11-28 21:42:13', 'vigente', NULL),
(4, 5, 3, NULL, 3, '[DEMO] Procedimiento HC-0003', 1.000, 25.00, 'USD', '2026-11-28 21:42:13', 'vigente', NULL);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `citas`
--

CREATE TABLE `citas` (
  `id_cita` int(10) UNSIGNED NOT NULL,
  `id_paciente` int(10) UNSIGNED NOT NULL,
  `id_profesional` int(10) UNSIGNED NOT NULL,
  `inicio` datetime NOT NULL,
  `fin` datetime DEFAULT NULL,
  `estado` enum('programada','confirmada','atendida','cancelada','no_asistio') NOT NULL DEFAULT 'programada',
  `motivo` varchar(255) DEFAULT NULL,
  `observaciones` text DEFAULT NULL,
  `activo` tinyint(1) NOT NULL DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `citas`
--

INSERT INTO `citas` (`id_cita`, `id_paciente`, `id_profesional`, `inicio`, `fin`, `estado`, `motivo`, `observaciones`, `activo`) VALUES
(1, 3, 1, '2026-11-23 09:00:00', '2026-11-23 09:30:00', 'atendida', 'Prurito vulvar', 'Consulta realizada.', 1),
(2, 4, 1, '2026-11-25 10:00:00', '2026-11-25 10:30:00', 'atendida', 'Control anual', 'Paciente sin sintomatología.', 1),
(3, 5, 1, '2026-11-26 11:00:00', '2026-11-26 11:30:00', 'atendida', 'Dolor pélvico', 'Se solicita ecografía.', 1),
(4, 6, 1, '2026-11-27 14:00:00', '2026-11-27 14:30:00', 'atendida', 'Primera consulta ginecológica', 'Paciente menor, acompañada de su madre.', 1),
(5, 7, 2, '2026-11-28 08:30:00', '2026-11-28 09:00:00', 'programada', 'Control hormonal', 'Paciente menopáusica.', 1),
(6, 8, 1, '2026-11-28 10:00:00', '2026-11-28 10:30:00', 'confirmada', 'Control de quiste ovárico', 'Trae ecografía previa.', 1),
(7, 10, 1, '2026-11-19 18:34:00', '2026-11-28 18:34:00', 'confirmada', NULL, NULL, 1);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `compras_insumos`
--

CREATE TABLE `compras_insumos` (
  `id_compra` bigint(20) UNSIGNED NOT NULL,
  `id_proveedor` int(10) UNSIGNED NOT NULL,
  `fecha_compra` datetime NOT NULL,
  `numero_factura` varchar(100) DEFAULT NULL,
  `moneda` char(3) NOT NULL,
  `estado` enum('borrador','recibida','anulada') NOT NULL DEFAULT 'borrador',
  `observaciones` varchar(500) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `compras_insumos`
--

INSERT INTO `compras_insumos` (`id_compra`, `id_proveedor`, `fecha_compra`, `numero_factura`, `moneda`, `estado`, `observaciones`) VALUES
(1, 1, '2026-11-28 21:42:13', 'DEMO-FAC-001', 'USD', 'recibida', 'Compra inicial de prueba');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `comprobantes_pago_clinica`
--

CREATE TABLE `comprobantes_pago_clinica` (
  `id_pago` bigint(20) UNSIGNED NOT NULL,
  `ruta` varchar(255) NOT NULL,
  `tipo_mime` varchar(30) NOT NULL,
  `fecha_registro` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `consultas`
--

CREATE TABLE `consultas` (
  `id_consulta` int(10) UNSIGNED NOT NULL,
  `id_paciente` int(10) UNSIGNED NOT NULL,
  `id_profesional` int(10) UNSIGNED NOT NULL,
  `id_cita` int(10) UNSIGNED DEFAULT NULL,
  `fecha_atencion` datetime NOT NULL,
  `estado` enum('en_curso','finalizada','anulada') NOT NULL DEFAULT 'en_curso',
  `motivo` text DEFAULT NULL,
  `notas` text DEFAULT NULL,
  `activo` tinyint(1) NOT NULL DEFAULT 1,
  `referido_por` varchar(255) DEFAULT NULL,
  `diagnostico_clinico` text DEFAULT NULL,
  `recomendaciones` text DEFAULT NULL,
  `proxima_cita` datetime DEFAULT NULL,
  `procedimiento_proxima_visita` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `consultas`
--

INSERT INTO `consultas` (`id_consulta`, `id_paciente`, `id_profesional`, `id_cita`, `fecha_atencion`, `estado`, `motivo`, `notas`, `activo`, `referido_por`, `diagnostico_clinico`, `recomendaciones`, `proxima_cita`, `procedimiento_proxima_visita`) VALUES
(1, 3, 1, 1, '2026-11-23 09:00:00', 'finalizada', 'Prurito vulvar', 'Se realiza ecografía transvaginal y colposcopia.', 1, NULL, NULL, NULL, NULL, NULL),
(2, 4, 1, 2, '2026-11-25 10:00:00', 'finalizada', 'Control anual', 'Sin hallazgos patológicos.', 1, NULL, NULL, NULL, NULL, NULL),
(3, 5, 1, 3, '2026-11-26 11:00:00', 'finalizada', 'Dolor pélvico', 'Se solicita ecografía pélvica.', 1, NULL, NULL, NULL, NULL, NULL),
(4, 6, 1, 4, '2026-11-27 14:00:00', 'finalizada', 'Primera consulta ginecológica', 'Paciente adolescente, se indica control.', 1, NULL, NULL, NULL, NULL, NULL),
(5, 7, 2, 5, '2026-11-28 08:30:00', 'en_curso', 'Control hormonal', 'Consulta en curso al momento del corte.', 1, NULL, NULL, NULL, NULL, NULL),
(6, 8, 1, 6, '2026-11-28 10:00:00', 'en_curso', 'Control de quiste ovárico', 'Pendiente revisión de ecografía.', 1, NULL, NULL, NULL, NULL, NULL),
(7, 10, 1, 7, '2026-11-19 18:35:00', 'finalizada', 'Control', 'Mamografia del 28-10-26 birrado 2', 1, 'Wilfredo Pérez', NULL, NULL, NULL, NULL);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `detalle_compra_insumos`
--

CREATE TABLE `detalle_compra_insumos` (
  `id_detalle` bigint(20) UNSIGNED NOT NULL,
  `id_compra` bigint(20) UNSIGNED NOT NULL,
  `id_insumo` int(10) UNSIGNED NOT NULL,
  `cantidad` decimal(12,3) NOT NULL,
  `costo_unitario` decimal(14,2) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `detalle_compra_insumos`
--

INSERT INTO `detalle_compra_insumos` (`id_detalle`, `id_compra`, `id_insumo`, `cantidad`, `costo_unitario`) VALUES
(1, 1, 1, 100.000, 0.35),
(2, 1, 2, 20.000, 1.80),
(3, 1, 3, 10.000, 4.50);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `detalle_prescripcion`
--

CREATE TABLE `detalle_prescripcion` (
  `id_detalle` int(10) UNSIGNED NOT NULL,
  `id_prescripcion` int(10) UNSIGNED NOT NULL,
  `id_medicamento` int(10) UNSIGNED NOT NULL,
  `indicacion` text NOT NULL,
  `dosis` varchar(150) DEFAULT NULL,
  `via_administracion` varchar(150) DEFAULT NULL,
  `frecuencia` varchar(150) DEFAULT NULL,
  `duracion` varchar(150) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `detalle_prescripcion`
--

INSERT INTO `detalle_prescripcion` (`id_detalle`, `id_prescripcion`, `id_medicamento`, `indicacion`, `dosis`, `via_administracion`, `frecuencia`, `duracion`) VALUES
(1, 1, 1, 'Candidiasis genital', '150 mg', 'Oral', 'Dosis única', '1 día'),
(2, 1, 2, 'Candidiasis genital', '100 mg', 'Oral', 'Cada 12 horas', '7 días'),
(3, 2, 3, 'Dolor pélvico', '400 mg', 'Oral', 'Cada 8 horas', '5 días'),
(4, 3, 4, 'Suplemento prenatal', '5 mg', 'Oral', 'Una vez al día', '30 días');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `diagnosticos_informe`
--

CREATE TABLE `diagnosticos_informe` (
  `id_diagnostico` int(10) UNSIGNED NOT NULL,
  `id_version` int(10) UNSIGNED NOT NULL,
  `orden` smallint(5) UNSIGNED NOT NULL,
  `descripcion` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `diagnosticos_informe`
--

INSERT INTO `diagnosticos_informe` (`id_diagnostico`, `id_version`, `orden`, `descripcion`) VALUES
(1, 1, 1, 'Mioma incipiente'),
(2, 1, 2, 'Quiste parauterino en ovario derecho'),
(3, 1, 3, 'Quiste folicular de ovario izquierdo'),
(4, 2, 1, 'Candidiasis genital'),
(5, 3, 1, 'Mioma incipiente'),
(6, 3, 2, 'Candidiasis genital'),
(7, 4, 1, 'Útero y ovarios sin alteraciones significativas'),
(8, 5, 1, 'Folículo dominante en ovario derecho');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `documentos_clinicos`
--

CREATE TABLE `documentos_clinicos` (
  `id_documento` int(10) UNSIGNED NOT NULL,
  `id_consulta` int(10) UNSIGNED NOT NULL,
  `tipo` enum('reposo','constancia','indicacion','otro') NOT NULL,
  `contenido` longtext NOT NULL,
  `fecha_emision` datetime DEFAULT NULL,
  `fecha_desde` date DEFAULT NULL,
  `fecha_hasta` date DEFAULT NULL,
  `estado` enum('borrador','emitido','anulado') NOT NULL DEFAULT 'borrador',
  `activo` tinyint(1) NOT NULL DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `documentos_clinicos`
--

INSERT INTO `documentos_clinicos` (`id_documento`, `id_consulta`, `tipo`, `contenido`, `fecha_emision`, `fecha_desde`, `fecha_hasta`, `estado`, `activo`) VALUES
(1, 1, 'reposo', 'Se indica reposo relativo por 3 días.', '2026-11-23 10:30:00', '2026-11-24', '2026-11-26', 'emitido', 1),
(2, 1, 'constancia', 'Se certifica que la paciente asistió a consulta ginecológica el 23/11/2026.', '2026-11-23 10:35:00', NULL, NULL, 'emitido', 1),
(3, 1, 'indicacion', 'Se indica tratamiento con Fluconazol y Cumifen según prescripción.', '2026-11-23 10:40:00', NULL, NULL, 'emitido', 1),
(4, 3, 'reposo', 'Se indica reposo por 2 días por dolor pélvico.', '2026-11-26 12:00:00', '2026-11-27', '2026-11-28', 'emitido', 1);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `entradas_historia`
--

CREATE TABLE `entradas_historia` (
  `id_entrada` int(10) UNSIGNED NOT NULL,
  `id_paciente` int(10) UNSIGNED NOT NULL,
  `id_profesional` int(10) UNSIGNED NOT NULL,
  `fecha` datetime NOT NULL,
  `titulo` varchar(255) NOT NULL,
  `contenido` text NOT NULL,
  `activo` tinyint(1) NOT NULL DEFAULT 1
) ;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `estructuras_anatomicas`
--

CREATE TABLE `estructuras_anatomicas` (
  `id_estructura` int(10) UNSIGNED NOT NULL,
  `nombre` varchar(150) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `estructuras_anatomicas`
--

INSERT INTO `estructuras_anatomicas` (`id_estructura`, `nombre`) VALUES
(5, 'Cervix'),
(9, 'Endometrio'),
(4, 'Fondo de saco'),
(3, 'Ovario'),
(2, 'Utero'),
(6, 'Vagina'),
(1, 'Vejiga'),
(7, 'Vulva'),
(8, 'Zona perianal');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `estudios`
--

CREATE TABLE `estudios` (
  `id_estudio` int(10) UNSIGNED NOT NULL,
  `id_consulta` int(10) UNSIGNED NOT NULL,
  `id_tipo_estudio` int(10) UNSIGNED NOT NULL,
  `fecha_estudio` datetime NOT NULL,
  `estado` enum('pendiente','realizado','anulado') NOT NULL DEFAULT 'pendiente',
  `observaciones` text DEFAULT NULL,
  `activo` tinyint(1) NOT NULL DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `estudios`
--

INSERT INTO `estudios` (`id_estudio`, `id_consulta`, `id_tipo_estudio`, `fecha_estudio`, `estado`, `observaciones`, `activo`) VALUES
(1, 1, 1, '2026-11-23 09:15:00', 'realizado', 'Ecosonograma transvaginal realizado en consulta.', 1),
(2, 1, 2, '2026-11-23 09:20:00', 'realizado', 'Colposcopia realizada en consulta.', 1),
(3, 3, 1, '2026-11-26 11:15:00', 'realizado', 'Ecografía pélvica por dolor.', 1),
(4, 4, 1, '2026-11-27 14:15:00', 'realizado', 'Primera ecografía de control.', 1),
(5, 6, 1, '2026-11-28 10:15:00', 'pendiente', 'Ecografía de control pendiente de realización.', 1),
(6, 7, 1, '2026-11-19 18:37:00', 'realizado', 'Utero en rvf, miometrio heterogeneo, endometrio lineal. Cuello Aspecto Sano.\r\n Ovario derecho atrofico, ovario izquierdo no visto. Varicocele pelvico', 1);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `evaluaciones_consulta`
--

CREATE TABLE `evaluaciones_consulta` (
  `id_consulta` int(10) UNSIGNED NOT NULL,
  `altura_cm` decimal(5,2) DEFAULT NULL,
  `peso_kg` decimal(6,2) DEFAULT NULL,
  `tension_sistolica` smallint(5) UNSIGNED DEFAULT NULL,
  `tension_diastolica` smallint(5) UNSIGNED DEFAULT NULL,
  `fecha_ultima_menstruacion` date DEFAULT NULL,
  `gestas` smallint(5) UNSIGNED DEFAULT NULL,
  `cesareas` smallint(5) UNSIGNED DEFAULT NULL,
  `abortos` smallint(5) UNSIGNED DEFAULT NULL,
  `observaciones` text DEFAULT NULL,
  `antecedentes_ginecologicos` text DEFAULT NULL,
  `antecedentes_obstetricos` text DEFAULT NULL,
  `examen_fisico` text DEFAULT NULL,
  `partos` smallint(5) UNSIGNED DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `evaluaciones_consulta`
--

INSERT INTO `evaluaciones_consulta` (`id_consulta`, `altura_cm`, `peso_kg`, `tension_sistolica`, `tension_diastolica`, `fecha_ultima_menstruacion`, `gestas`, `cesareas`, `abortos`, `observaciones`, `antecedentes_ginecologicos`, `antecedentes_obstetricos`, `examen_fisico`, `partos`) VALUES
(1, 162.00, 68.50, 110, 70, '2026-11-01', 3, 2, 1, 'M.C: prurito vulvar. Ant: niega.', NULL, NULL, NULL, NULL),
(2, 158.00, 62.00, 105, 65, '2026-11-10', 2, 1, 0, 'Control anual sin hallazgos.', NULL, NULL, NULL, NULL),
(3, 165.00, 70.00, 115, 75, '2026-11-15', 1, 0, 0, 'Dolor pélvico de 2 semanas de evolución.', NULL, NULL, NULL, NULL),
(4, 160.00, 55.00, 100, 60, '2026-11-20', 0, 0, 0, 'Menarquia a los 12 años.', NULL, NULL, NULL, NULL),
(5, 155.00, 65.00, 120, 80, NULL, 4, 3, 1, 'Menopausia desde los 50 años.', NULL, NULL, NULL, NULL),
(6, 168.00, 72.00, 110, 70, '2026-11-18', 0, 0, 0, 'Paciente con quiste ovárico en control.', NULL, NULL, NULL, NULL),
(7, 1.65, 70.00, NULL, NULL, NULL, 3, 2, 1, NULL, NULL, NULL, NULL, 0);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `hallazgos_estudio`
--

CREATE TABLE `hallazgos_estudio` (
  `id_hallazgo` int(10) UNSIGNED NOT NULL,
  `id_estudio` int(10) UNSIGNED NOT NULL,
  `id_estructura` int(10) UNSIGNED NOT NULL,
  `lateralidad` enum('no_aplica','derecha','izquierda','bilateral','no_especificada') NOT NULL DEFAULT 'no_especificada',
  `descripcion` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `hallazgos_estudio`
--

INSERT INTO `hallazgos_estudio` (`id_hallazgo`, `id_estudio`, `id_estructura`, `lateralidad`, `descripcion`) VALUES
(1, 1, 1, 'no_aplica', 'Vejiga llena, paredes de 0,51 cm de espesor con escasos ecos hiperecogénicos.'),
(2, 1, 2, 'no_aplica', 'Útero central en AVF, miometrio heterogéneo, imagen ovalada isoecoica de 0,54 x 0,45 cm cerca de la cavidad endometrial. Endometrio de 0,45 cm. Cuello de 2,61 cm.'),
(3, 1, 3, 'derecha', 'Ovario derecho ovalado, patrón folicular normal, sin folículo dominante. Imagen anecoica de 1,36 x 1,05 cm compatible con Hidátide de Morgagni.'),
(4, 1, 4, 'izquierda', 'Ovario izquierdo redondeado, ecomixto, zona anecoica de paredes finas de 2,25 x 2,01 cm.'),
(5, 1, 5, 'no_aplica', 'Fondo de saco libre.'),
(6, 2, 6, 'no_aplica', 'Cérvix con eritema difuso, secreción tipo micótica escasa. Colposcopia satisfactoria. Aceto negativo. Lugol positivo ligeramente heterogéneo.'),
(7, 2, 7, 'no_aplica', 'Vagina sin alteraciones.'),
(8, 2, 8, 'no_aplica', 'Vulva sin lesiones.'),
(9, 3, 2, 'no_aplica', 'Útero de tamaño normal, endometrio de 0,8 cm.'),
(10, 3, 3, 'derecha', 'Ovario derecho sin alteraciones.'),
(11, 3, 4, 'izquierda', 'Ovario izquierdo sin alteraciones.'),
(12, 4, 2, 'no_aplica', 'Útero de características normales.'),
(13, 4, 3, 'derecha', 'Ovario derecho con folículo dominante de 1,8 cm.'),
(14, 4, 4, 'izquierda', 'Ovario izquierdo sin alteraciones.'),
(15, 6, 2, 'no_aplica', ''),
(16, 6, 9, 'no_aplica', 'Lineal.'),
(17, 6, 3, 'derecha', ''),
(18, 6, 3, 'izquierda', 'No visto.');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `identidades_usuario`
--

CREATE TABLE `identidades_usuario` (
  `id_persona` int(10) UNSIGNED NOT NULL,
  `id_usuario_seguridad` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `identidades_usuario`
--

INSERT INTO `identidades_usuario` (`id_persona`, `id_usuario_seguridad`) VALUES
(1, 1),
(2, 2),
(3, 3);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `imagenes_estudio`
--

CREATE TABLE `imagenes_estudio` (
  `id_imagen` int(10) UNSIGNED NOT NULL,
  `id_estudio` int(10) UNSIGNED NOT NULL,
  `ruta_almacenamiento` varchar(500) NOT NULL,
  `tipo_mime` varchar(100) DEFAULT NULL,
  `descripcion` varchar(255) DEFAULT NULL,
  `fecha_registro` datetime NOT NULL DEFAULT current_timestamp(),
  `activo` tinyint(1) NOT NULL DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `imagenes_estudio`
--

INSERT INTO `imagenes_estudio` (`id_imagen`, `id_estudio`, `ruta_almacenamiento`, `tipo_mime`, `descripcion`, `fecha_registro`, `activo`) VALUES
(1, 1, '/storage/ecos/2026/11/23/valmary_eco_01.jpg', 'image/jpeg', 'Ecografía transvaginal - corte longitudinal uterino', '2026-11-28 02:06:29', 1),
(2, 1, '/storage/ecos/2026/11/23/valmary_eco_02.jpg', 'image/jpeg', 'Ecografía transvaginal - ovario derecho', '2026-11-28 02:06:29', 1),
(3, 1, '/storage/ecos/2026/11/23/valmary_eco_03.jpg', 'image/jpeg', 'Ecografía transvaginal - ovario izquierdo', '2026-11-28 02:06:29', 1),
(4, 1, '/storage/ecos/2026/11/23/valmary_eco_04.jpg', 'image/jpeg', 'Ecografía transvaginal - fondo de saco', '2026-11-28 02:06:29', 1),
(5, 1, '/storage/ecos/2026/11/23/valmary_eco_05.jpg', 'image/jpeg', 'Ecografía transvaginal - Doppler', '2026-11-28 02:06:29', 1),
(6, 1, '/storage/ecos/2026/11/23/valmary_eco_06.jpg', 'image/jpeg', 'Ecografía transvaginal - vejiga', '2026-11-28 02:06:29', 1),
(7, 2, '/storage/colpos/2026/11/23/valmary_colpo_01.jpg', 'image/jpeg', 'Colposcopia - cérvix', '2026-11-28 02:06:29', 1),
(8, 3, '/storage/ecos/2026/11/26/ana_eco_01.jpg', 'image/jpeg', 'Ecografía pélvica - útero', '2026-11-28 02:06:29', 1),
(9, 4, 'storage/clinica/imagenes/6e903e5ccfe50517c9fc29a733cf5542.jpg', 'image/jpeg', 'Ecografía transvaginal - ovario derecho', '2026-11-28 02:06:29', 0),
(10, 6, 'storage/clinica/imagenes/404caf20034f3997ce79961a8a454e05.jpg', 'image/jpeg', NULL, '2026-11-28 20:04:02', 1),
(11, 6, 'storage/clinica/imagenes/f9bee82efa28585b45d4ce888c4d9ba5.jpg', 'image/jpeg', NULL, '2026-11-28 20:04:27', 1),
(12, 6, 'storage/clinica/imagenes/bee508c536799afb2ddc48371af6c886.jpg', 'image/jpeg', NULL, '2026-11-28 20:04:38', 1),
(13, 1, 'storage/clinica/imagenes/94b0bef3f64a7e8aa4bd25193155c31e.jpg', 'image/jpeg', NULL, '2026-11-28 21:22:40', 1);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `informes`
--

CREATE TABLE `informes` (
  `id_informe` int(10) UNSIGNED NOT NULL,
  `id_consulta` int(10) UNSIGNED NOT NULL,
  `tipo` varchar(100) NOT NULL,
  `activo` tinyint(1) NOT NULL DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `informes`
--

INSERT INTO `informes` (`id_informe`, `id_consulta`, `tipo`, `activo`) VALUES
(1, 1, 'Ecosonograma transvaginal', 1),
(2, 1, 'Informe colposcópico', 1),
(3, 1, 'Informe médico', 1),
(4, 3, 'Ecosonograma transvaginal', 1),
(5, 4, 'Ecosonograma transvaginal', 1),
(6, 7, 'Ecosonograma Transvaginal', 1);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `informes_estudios`
--

CREATE TABLE `informes_estudios` (
  `id_informe` int(10) UNSIGNED NOT NULL,
  `id_estudio` int(10) UNSIGNED NOT NULL,
  `id_consulta` int(10) UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `informes_estudios`
--

INSERT INTO `informes_estudios` (`id_informe`, `id_estudio`, `id_consulta`) VALUES
(1, 1, 1),
(2, 2, 1),
(4, 3, 3),
(5, 4, 4);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `insumos_clinica`
--

CREATE TABLE `insumos_clinica` (
  `id_insumo` int(10) UNSIGNED NOT NULL,
  `nombre` varchar(180) NOT NULL,
  `unidad` varchar(40) NOT NULL,
  `stock_minimo` decimal(12,3) NOT NULL DEFAULT 0.000,
  `activo` tinyint(1) NOT NULL DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `insumos_clinica`
--

INSERT INTO `insumos_clinica` (`id_insumo`, `nombre`, `unidad`, `stock_minimo`, `activo`) VALUES
(1, '[DEMO] Guantes de examen', 'par', 20.000, 1),
(2, '[DEMO] Espéculo desechable', 'unidad', 10.000, 1),
(3, '[DEMO] Gel para ecosonografía', 'frasco', 5.000, 1);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `medicamentos`
--

CREATE TABLE `medicamentos` (
  `id_medicamento` int(10) UNSIGNED NOT NULL,
  `nombre` varchar(200) NOT NULL,
  `presentacion` varchar(200) DEFAULT NULL,
  `activo` tinyint(1) NOT NULL DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `medicamentos`
--

INSERT INTO `medicamentos` (`id_medicamento`, `nombre`, `presentacion`, `activo`) VALUES
(1, 'Fluconazol', 'Cápsula 150 mg', 1),
(2, 'Cumifen', 'Tableta 100 mg', 1),
(3, 'Ibuprofeno', 'Tableta 400 mg', 1),
(4, 'Ácido fólico', 'Tableta 5 mg', 1),
(5, 'Metformina', 'Tableta 850 mg', 1),
(6, 'Omeprazol', 'Cápsula 20 mg', 1);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `mediciones_hallazgo`
--

CREATE TABLE `mediciones_hallazgo` (
  `id_medicion` int(10) UNSIGNED NOT NULL,
  `id_hallazgo` int(10) UNSIGNED NOT NULL,
  `nombre` varchar(100) NOT NULL,
  `valor` decimal(12,3) NOT NULL,
  `unidad` varchar(30) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `mediciones_hallazgo`
--

INSERT INTO `mediciones_hallazgo` (`id_medicion`, `id_hallazgo`, `nombre`, `valor`, `unidad`) VALUES
(1, 1, 'Espesor pared vesical', 0.510, 'cm'),
(2, 2, 'Longitud uterina', 8.150, 'cm'),
(3, 2, 'Transverso uterino', 4.520, 'cm'),
(4, 2, 'AP uterino', 3.810, 'cm'),
(5, 2, 'Endometrio', 0.450, 'cm'),
(6, 2, 'Cuello uterino', 2.610, 'cm'),
(7, 3, 'Diámetro mayor', 1.360, 'cm'),
(8, 3, 'Diámetro menor', 1.050, 'cm'),
(9, 4, 'Diámetro mayor', 2.250, 'cm'),
(10, 4, 'Diámetro menor', 2.010, 'cm'),
(11, 15, 'Medida 1', 5.270, 'cm'),
(12, 15, 'Medida 2', 4.320, 'cm'),
(13, 15, 'Medida 3', 3.020, 'cm'),
(14, 17, 'Medida 1', 1.280, 'cm'),
(15, 17, 'Medida 2', 0.720, 'cm');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `metodos_pago_clinica`
--

CREATE TABLE `metodos_pago_clinica` (
  `id_metodo` int(10) UNSIGNED NOT NULL,
  `nombre` varchar(80) NOT NULL,
  `activo` tinyint(1) NOT NULL DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `metodos_pago_clinica`
--

INSERT INTO `metodos_pago_clinica` (`id_metodo`, `nombre`, `activo`) VALUES
(1, 'Efectivo', 1),
(2, 'Pago móvil', 1),
(3, 'Transferencia', 1),
(4, 'Tarjeta de débito', 1),
(5, 'Tarjeta de crédito', 1),
(6, 'Zelle', 1);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `monedas_clinica`
--

CREATE TABLE `monedas_clinica` (
  `codigo` char(3) NOT NULL,
  `nombre` varchar(60) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `monedas_clinica`
--

INSERT INTO `monedas_clinica` (`codigo`, `nombre`) VALUES
('USD', 'Dólar estadounidense'),
('VES', 'Bolívar');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `movimientos_billetera_clinica`
--

CREATE TABLE `movimientos_billetera_clinica` (
  `id_movimiento` bigint(20) UNSIGNED NOT NULL,
  `tipo` enum('ingreso','egreso') NOT NULL,
  `categoria` varchar(40) NOT NULL,
  `concepto` varchar(500) NOT NULL,
  `monto_usd` decimal(14,2) NOT NULL,
  `fecha` datetime NOT NULL,
  `referencia` varchar(120) DEFAULT NULL,
  `destinatario` varchar(150) DEFAULT NULL,
  `id_compra` bigint(20) UNSIGNED DEFAULT NULL,
  `estado` enum('vigente','anulado') NOT NULL DEFAULT 'vigente',
  `motivo_anulacion` varchar(500) DEFAULT NULL,
  `id_usuario` int(11) NOT NULL,
  `fecha_registro` datetime NOT NULL DEFAULT current_timestamp()
) ;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `movimientos_insumo`
--

CREATE TABLE `movimientos_insumo` (
  `id_movimiento` bigint(20) UNSIGNED NOT NULL,
  `id_insumo` int(10) UNSIGNED NOT NULL,
  `id_detalle_compra` bigint(20) UNSIGNED DEFAULT NULL,
  `id_consulta` int(10) UNSIGNED DEFAULT NULL,
  `id_estudio` int(10) UNSIGNED DEFAULT NULL,
  `fecha_movimiento` datetime NOT NULL DEFAULT current_timestamp(),
  `tipo` enum('compra','consumo','ajuste','devolucion') NOT NULL,
  `cantidad_firmada` decimal(12,3) NOT NULL,
  `motivo` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `movimientos_insumo`
--

INSERT INTO `movimientos_insumo` (`id_movimiento`, `id_insumo`, `id_detalle_compra`, `id_consulta`, `id_estudio`, `fecha_movimiento`, `tipo`, `cantidad_firmada`, `motivo`) VALUES
(1, 1, 1, NULL, NULL, '2026-11-28 21:42:13', 'compra', 100.000, '[DEMO] Entrada factura 001'),
(2, 2, 2, NULL, NULL, '2026-11-28 21:42:13', 'compra', 20.000, '[DEMO] Entrada factura 001'),
(3, 3, 3, NULL, NULL, '2026-11-28 21:42:13', 'compra', 10.000, '[DEMO] Entrada factura 001'),
(4, 1, NULL, 1, NULL, '2026-11-28 21:42:13', 'consumo', -5.000, '[DEMO] Uso consulta HC-0001: guantes'),
(5, 2, NULL, 1, NULL, '2026-11-28 21:42:13', 'consumo', -1.000, '[DEMO] Uso consulta HC-0001: espéculo'),
(6, 3, NULL, 1, NULL, '2026-11-28 21:42:13', 'consumo', -2.000, '[DEMO] Uso consulta HC-0001: gel');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `pacientes`
--

CREATE TABLE `pacientes` (
  `id_persona` int(10) UNSIGNED NOT NULL,
  `numero_historia` varchar(40) DEFAULT NULL,
  `edad_menarquia` smallint(5) UNSIGNED DEFAULT NULL,
  `edad_menopausia` smallint(5) UNSIGNED DEFAULT NULL,
  `observaciones_administrativas` text DEFAULT NULL,
  `ocupacion` varchar(255) DEFAULT NULL,
  `sexo` varchar(30) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `pacientes`
--

INSERT INTO `pacientes` (`id_persona`, `numero_historia`, `edad_menarquia`, `edad_menopausia`, `observaciones_administrativas`, `ocupacion`, `sexo`) VALUES
(3, 'HC-0001', 12, NULL, 'Paciente con antecedente de mioma incipiente.', NULL, NULL),
(4, 'HC-0002', 13, NULL, 'Sin observaciones.', NULL, NULL),
(5, 'HC-0003', 11, NULL, 'Paciente joven, control anual.', NULL, NULL),
(6, 'HC-0004', 12, NULL, 'Paciente menor de edad, representada por su madre.', NULL, NULL),
(7, 'HC-0005', 14, 50, 'Paciente menopáusica, control hormonal.', NULL, NULL),
(8, 'HC-0006', 13, NULL, 'Sin observaciones.', NULL, NULL),
(10, 'HC-0007', NULL, 50, NULL, NULL, NULL),
(11, NULL, NULL, NULL, NULL, NULL, NULL);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `pagos_paciente`
--

CREATE TABLE `pagos_paciente` (
  `id_pago` bigint(20) UNSIGNED NOT NULL,
  `id_paciente` int(10) UNSIGNED NOT NULL,
  `id_metodo` int(10) UNSIGNED NOT NULL,
  `monto` decimal(14,2) NOT NULL,
  `moneda` char(3) NOT NULL,
  `fecha_pago` datetime NOT NULL DEFAULT current_timestamp(),
  `referencia` varchar(120) DEFAULT NULL,
  `observaciones` varchar(500) DEFAULT NULL,
  `estado` enum('confirmado','anulado') NOT NULL DEFAULT 'confirmado'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `pagos_paciente`
--

INSERT INTO `pagos_paciente` (`id_pago`, `id_paciente`, `id_metodo`, `monto`, `moneda`, `fecha_pago`, `referencia`, `observaciones`, `estado`) VALUES
(1, 3, 1, 40.00, 'USD', '2026-11-28 21:42:13', 'DEMO-REC-001', 'Pago completo de consulta', 'confirmado'),
(2, 3, 2, 15.00, 'USD', '2026-11-28 21:42:13', 'DEMO-REC-002', 'Abono parcial del ecosonograma', 'confirmado'),
(3, 4, 1, 40.00, 'USD', '2026-11-28 21:42:13', 'DEMO-REC-003', 'Pago completo de consulta', 'confirmado');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `paraclinicos_solicitados`
--

CREATE TABLE `paraclinicos_solicitados` (
  `id_paraclinico` int(10) UNSIGNED NOT NULL,
  `id_consulta` int(10) UNSIGNED NOT NULL,
  `descripcion` varchar(255) NOT NULL,
  `observaciones` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `paraclinicos_solicitados`
--

INSERT INTO `paraclinicos_solicitados` (`id_paraclinico`, `id_consulta`, `descripcion`, `observaciones`) VALUES
(1, 1, 'Laboratorio clínico completo', 'Hemograma, glicemia, perfil lipídico.'),
(2, 1, 'Mamografía bilateral', 'Solicitada por antecedente familiar.'),
(3, 3, 'Ecografía pélvica', 'Ya realizada en la misma consulta.'),
(4, 4, 'Citología cervicovaginal', 'Pendiente de resultado.');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `personas`
--

CREATE TABLE `personas` (
  `id_persona` int(10) UNSIGNED NOT NULL,
  `tipo_documento` varchar(20) DEFAULT NULL,
  `numero_documento` varchar(40) DEFAULT NULL,
  `nombres` varchar(120) NOT NULL,
  `apellidos` varchar(120) NOT NULL,
  `fecha_nacimiento` date DEFAULT NULL,
  `telefono` varchar(40) DEFAULT NULL,
  `correo` varchar(190) DEFAULT NULL,
  `direccion` varchar(255) DEFAULT NULL,
  `fecha_registro` datetime NOT NULL DEFAULT current_timestamp(),
  `activo` tinyint(1) NOT NULL DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `personas`
--

INSERT INTO `personas` (`id_persona`, `tipo_documento`, `numero_documento`, `nombres`, `apellidos`, `fecha_nacimiento`, `telefono`, `correo`, `direccion`, `fecha_registro`, `activo`) VALUES
(1, 'CI', '12535621', 'Eddymar Elena', 'Pérez Martos', '1980-05-12', '0412-127-49-90', 'eddymar.perez@clinica.com', 'Carrera 24 entre Calle 6 y Avenida Moran, Quinta 6-24, Piso 1, Barquisimeto', '2026-11-28 02:06:29', 1),
(2, 'CI', '9876543', 'José Manuel', 'García Rojas', '1975-08-23', '0414-555-12-34', 'jose.garcia@clinica.com', 'Av. Venezuela, Torre Médica, Piso 3, Barquisimeto', '2026-11-28 02:06:29', 1),
(3, 'CI', '20186498', 'Valmary Rebeca', 'Aranguren', '1990-03-15', '0416-127-86-76', 'valmary.aranguren@email.com', 'Calle 15, Casa 4-12, Barquisimeto', '2026-11-28 02:06:29', 1),
(4, 'CI', '18987654', 'María Alejandra', 'Rodríguez Pérez', '1985-07-22', '0424-111-22-33', 'maria.rodriguez@email.com', 'Av. Los Leones, Res. San José, Apto 5-B, Barquisimeto', '2026-11-28 02:06:29', 1),
(5, 'CI', '25456789', 'Ana Gabriela', 'Martínez López', '1995-11-03', '0412-333-44-55', 'ana.martinez@email.com', 'Calle 8, Casa 2-45, Cabudare', '2026-11-28 02:06:29', 1),
(6, 'CI', '30123456', 'Daniela Sofía', 'Fernández Ríos', '2000-01-18', '0416-777-88-99', 'daniela.fernandez@email.com', 'Urb. Nueva Segovia, Calle 3, Quinta 12, Barquisimeto', '2026-11-28 02:06:29', 1),
(7, 'CI', '17234567', 'Carmen Rosa', 'López de Sánchez', '1970-09-30', '0424-888-99-00', 'carmen.lopez@email.com', 'Av. Morán, Edif. Centro Médico, Piso 2, Barquisimeto', '2026-11-28 02:06:29', 1),
(8, 'CI', '28901234', 'Luis Fernando', 'Hernández Moraa', '1993-06-11', '0414-222-33-44', 'luis.hernandez@email.com', 'Calle 20, Casa 7-89, Barquisimeto', '2026-11-28 02:06:29', 1),
(9, 'CI', '15678901', 'Rosa Elena', 'Sánchez de Fernández', '1978-12-05', '0412-555-66-77', 'rosa.sanchez@email.com', 'Urb. Nueva Segovia, Calle 3, Quinta 12, Barquisimeto', '2026-11-28 02:06:29', 1),
(10, 'CI', '9541482', 'Lirio Josefina', 'Teran Matute', '1965-08-21', NULL, NULL, NULL, '2026-11-28 18:33:26', 1),
(11, 'CI', '27290558', 'Yurbelis Lucia', 'Rodriguez', '1999-11-20', '04262269340', NULL, 'Santa Ines', '2026-11-28 19:01:17', 1);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `prescripciones`
--

CREATE TABLE `prescripciones` (
  `id_prescripcion` int(10) UNSIGNED NOT NULL,
  `id_consulta` int(10) UNSIGNED NOT NULL,
  `fecha_prescripcion` datetime NOT NULL,
  `observaciones` text DEFAULT NULL,
  `activo` tinyint(1) NOT NULL DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `prescripciones`
--

INSERT INTO `prescripciones` (`id_prescripcion`, `id_consulta`, `fecha_prescripcion`, `observaciones`, `activo`) VALUES
(1, 1, '2026-11-23 10:15:00', 'Tratamiento para candidiasis genital.', 1),
(2, 3, '2026-11-26 11:45:00', 'Tratamiento sintomático para dolor pélvico.', 1),
(3, 4, '2026-11-27 14:30:00', 'Suplemento de ácido fólico.', 1);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `profesionales`
--

CREATE TABLE `profesionales` (
  `id_persona` int(10) UNSIGNED NOT NULL,
  `numero_mpps` varchar(40) DEFAULT NULL,
  `numero_colegio` varchar(40) DEFAULT NULL,
  `especialidad` varchar(120) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `profesionales`
--

INSERT INTO `profesionales` (`id_persona`, `numero_mpps`, `numero_colegio`, `especialidad`) VALUES
(1, '62921', 'CML-5913', 'Ginecología y Obstetricia'),
(2, '54321', 'CML-4321', 'Ginecología y Obstetricia');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `proveedores_clinica`
--

CREATE TABLE `proveedores_clinica` (
  `id_proveedor` int(10) UNSIGNED NOT NULL,
  `nombre` varchar(180) NOT NULL,
  `documento` varchar(50) DEFAULT NULL,
  `telefono` varchar(40) DEFAULT NULL,
  `correo` varchar(190) DEFAULT NULL,
  `activo` tinyint(1) NOT NULL DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `proveedores_clinica`
--

INSERT INTO `proveedores_clinica` (`id_proveedor`, `nombre`, `documento`, `telefono`, `correo`, `activo`) VALUES
(1, '[DEMO] Suministros Médicos Lara', 'J-40000001-1', '0251-555-0101', 'ventas.demo@proveedor.test', 1);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `representantes_paciente`
--

CREATE TABLE `representantes_paciente` (
  `id_representacion` int(10) UNSIGNED NOT NULL,
  `id_paciente` int(10) UNSIGNED NOT NULL,
  `id_representante` int(10) UNSIGNED NOT NULL,
  `parentesco_o_vinculo` varchar(100) NOT NULL,
  `fecha_inicio` date DEFAULT NULL,
  `fecha_fin` date DEFAULT NULL,
  `observaciones` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `representantes_paciente`
--

INSERT INTO `representantes_paciente` (`id_representacion`, `id_paciente`, `id_representante`, `parentesco_o_vinculo`, `fecha_inicio`, `fecha_fin`, `observaciones`) VALUES
(1, 6, 9, 'Madre', '2020-01-15', NULL, 'Representante legal de la paciente menor de edad.');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `secciones_informe`
--

CREATE TABLE `secciones_informe` (
  `id_seccion` int(10) UNSIGNED NOT NULL,
  `id_version` int(10) UNSIGNED NOT NULL,
  `orden` smallint(5) UNSIGNED NOT NULL,
  `titulo` varchar(150) NOT NULL,
  `contenido` longtext NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `secciones_informe`
--

INSERT INTO `secciones_informe` (`id_seccion`, `id_version`, `orden`, `titulo`, `contenido`) VALUES
(1, 1, 1, 'Vejiga', 'Vejiga llena, paredes de 0,51 cm de espesor con escasos y pequeños ecos hiperecogénicos en su interior.'),
(2, 1, 2, 'Útero', 'Útero central, en AVF, miometrio heterogéneo, imagen ovalada isoecoica, bien definida, cerca de la cavidad endometrial, mide 0,54 cm x 0,45 cm. Endometrio ecorrefringente de 0,45 cm. Cuello de aspecto sano de 2,61 cm. Long: 8,15 cm x Tran: 4,52 cm x AP: 3,81 cm.'),
(3, 1, 3, 'Ovario derecho', 'Ovalado, patrón folicular normal, sin folículo dominante. En la parte superior, imagen redondeada bien definida, anecoica, sin ecos en su interior, Doppler negativo de 1,36 cm x 1,05 cm compatible con Hidátide de Morgagni.'),
(4, 1, 4, 'Ovario izquierdo', 'Redondeado, ecomixto, su parte predominante anecoica de paredes finas sin ecos en su interior de 2,25 cm x 2,01 cm, haciendo cuerpo con esta en su parte baja zona en media luna de patrón folicular normal de 0,84 cm.'),
(5, 1, 5, 'Fondo de saco', 'Libre.'),
(6, 2, 1, 'Cérvix', 'Eritema difuso, secreción tipo micótica en cantidad escasa. Colposcopia satisfactoria. Prueba de Ácido Acético (Hillselman): aceto negativo. Prueba del Lugol (Schiller): positivo, ligeramente heterogéneo.'),
(7, 2, 2, 'Vagina', 'Sin alteraciones.'),
(8, 2, 3, 'Vulva', 'Sin lesiones.'),
(9, 2, 4, 'Zona perianal', 'Sin lesiones.'),
(10, 3, 1, 'Motivo de consulta', 'Prurito vulvar.'),
(11, 3, 2, 'Diagnósticos', '1. Mioma incipiente. 2. Candidiasis genital.'),
(12, 3, 3, 'Paraclínicos solicitados', 'Laboratorio y mamografía.'),
(13, 3, 4, 'Tratamiento indicado', 'Fluconazol. Cumifen.'),
(14, 4, 1, 'Útero', 'Útero de tamaño normal, endometrio de 0,8 cm.'),
(15, 4, 2, 'Ovarios', 'Ovarios sin alteraciones.'),
(16, 5, 1, 'Útero', 'Útero de características normales.'),
(17, 5, 2, 'Ovarios', 'Ovario derecho con folículo dominante de 1,8 cm. Ovario izquierdo sin alteraciones.');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `servicios_clinica`
--

CREATE TABLE `servicios_clinica` (
  `id_servicio` int(10) UNSIGNED NOT NULL,
  `nombre` varchar(150) NOT NULL,
  `descripcion` varchar(500) DEFAULT NULL,
  `precio_referencia` decimal(14,2) DEFAULT NULL,
  `moneda_referencia` char(3) DEFAULT NULL,
  `activo` tinyint(1) NOT NULL DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `servicios_clinica`
--

INSERT INTO `servicios_clinica` (`id_servicio`, `nombre`, `descripcion`, `precio_referencia`, `moneda_referencia`, `activo`) VALUES
(1, '[DEMO] Consulta ginecológica', 'Evaluación ginecológica ambulatoria', 40.00, 'USD', 1),
(2, '[DEMO] Ecosonograma transvaginal', 'Estudio ecográfico', 30.00, 'USD', 1),
(3, '[DEMO] Procedimiento ambulatorio', 'Tratamiento realizado en consultorio', 25.00, 'USD', 1),
(4, '[DEMO] Citología', 'Toma de muestra citológica', 20.00, 'USD', 1),
(5, '[DEMO] Colposcopia', 'Evaluación colposcópica', 30.00, 'USD', 1),
(6, '[DEMO] Ecosonograma mamario', 'Estudio ecográfico mamario', 35.00, 'USD', 1),
(7, '[DEMO] Crema', 'Tratamiento tópico adicional', 12.00, 'USD', 1),
(8, '[DEMO] Consulta obstétrica', 'Atención obstétrica', 40.00, 'USD', 1),
(9, '[DEMO] Consulta urológica', 'Atención urológica', 40.00, 'USD', 1),
(10, '[DEMO] Radiofrecuencia', 'Procedimiento adicional', 45.00, 'USD', 1),
(11, '[DEMO] Otro servicio', 'Servicio adicional personalizable', NULL, 'USD', 1);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `tipos_estudio`
--

CREATE TABLE `tipos_estudio` (
  `id_tipo_estudio` int(10) UNSIGNED NOT NULL,
  `nombre` varchar(150) NOT NULL,
  `descripcion` text DEFAULT NULL,
  `activo` tinyint(1) NOT NULL DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `tipos_estudio`
--

INSERT INTO `tipos_estudio` (`id_tipo_estudio`, `nombre`, `descripcion`, `activo`) VALUES
(1, 'Ecosonograma transvaginal', 'Estudio ginecologico por ultrasonido', 1),
(2, 'Colposcopia', 'Evaluacion colposcopica', 1);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `versiones_informe`
--

CREATE TABLE `versiones_informe` (
  `id_version` int(10) UNSIGNED NOT NULL,
  `id_informe` int(10) UNSIGNED NOT NULL,
  `numero_version` int(10) UNSIGNED NOT NULL,
  `estado` enum('borrador','emitido','anulado') NOT NULL DEFAULT 'borrador',
  `fecha_creacion` datetime NOT NULL DEFAULT current_timestamp(),
  `fecha_emision` datetime DEFAULT NULL,
  `conclusion` text DEFAULT NULL,
  `recomendaciones` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `versiones_informe`
--

INSERT INTO `versiones_informe` (`id_version`, `id_informe`, `numero_version`, `estado`, `fecha_creacion`, `fecha_emision`, `conclusion`, `recomendaciones`) VALUES
(1, 1, 1, 'emitido', '2026-11-23 09:30:00', '2026-11-23 10:00:00', '1. Mioma incipiente. 2. Quiste parauterino en ovario derecho (Hidátide de Morgagni). 3. Quiste folicular de ovario izquierdo.', 'Control ecográfico en 6 meses. Correlacionar con cuadro clínico.'),
(2, 2, 1, 'emitido', '2026-11-23 09:40:00', '2026-11-23 10:05:00', 'Candidiasis genital.', 'Se indica tratamiento con Fluconazol. Toma de citología realizada, pendiente resultado.'),
(3, 3, 1, 'emitido', '2026-11-23 10:10:00', '2026-11-23 10:30:00', '1. Mioma incipiente. 2. Candidiasis genital.', 'Se solicitaron paraclínicos de laboratorio y mamografía. Tratamiento con Fluconazol y Cumifen. Pendiente resultados.'),
(4, 4, 1, 'emitido', '2026-11-26 11:30:00', '2026-11-26 12:00:00', 'Útero y ovarios sin alteraciones significativas.', 'Control anual.'),
(5, 5, 1, 'borrador', '2026-11-28 10:20:00', NULL, 'Ovario derecho con folículo dominante. Resto sin alteraciones.', NULL),
(6, 6, 1, 'borrador', '2026-11-28 18:40:32', NULL, NULL, NULL);

-- --------------------------------------------------------

--
-- Estructura Stand-in para la vista `vista_estado_cobro`
-- (Véase abajo para la vista actual)
--
CREATE TABLE `vista_estado_cobro` (
`id_cargo` bigint(20) unsigned
,`id_paciente` int(10) unsigned
,`concepto` varchar(255)
,`moneda` char(3)
,`total_cargo` decimal(24,5)
,`pagado` decimal(36,2)
,`pendiente` decimal(40,5)
,`estado_pago` varchar(8)
);

-- --------------------------------------------------------

--
-- Estructura Stand-in para la vista `vista_reposicion_insumos`
-- (Véase abajo para la vista actual)
--
CREATE TABLE `vista_reposicion_insumos` (
`id_insumo` int(10) unsigned
,`nombre` varchar(180)
,`unidad` varchar(40)
,`stock_minimo` decimal(12,3)
,`stock_actual` decimal(34,3)
,`requiere_reposicion` int(1)
);

-- --------------------------------------------------------

--
-- Estructura Stand-in para la vista `vista_saldos_cargos`
-- (Véase abajo para la vista actual)
--
CREATE TABLE `vista_saldos_cargos` (
`id_cargo` bigint(20) unsigned
,`id_paciente` int(10) unsigned
,`concepto` varchar(255)
,`moneda` char(3)
,`total_cargo` decimal(24,5)
,`pagado` decimal(36,2)
,`pendiente` decimal(40,5)
);

-- --------------------------------------------------------

--
-- Estructura Stand-in para la vista `vista_stock_insumos`
-- (Véase abajo para la vista actual)
--
CREATE TABLE `vista_stock_insumos` (
`id_insumo` int(10) unsigned
,`nombre` varchar(180)
,`unidad` varchar(40)
,`stock_minimo` decimal(12,3)
,`stock_actual` decimal(34,3)
);

-- --------------------------------------------------------

--
-- Estructura para la vista `vista_estado_cobro`
--
DROP TABLE IF EXISTS `vista_estado_cobro`;

CREATE ALGORITHM=UNDEFINED DEFINER=`root`@`localhost` SQL SECURITY DEFINER VIEW `vista_estado_cobro`  AS SELECT `s`.`id_cargo` AS `id_cargo`, `s`.`id_paciente` AS `id_paciente`, `s`.`concepto` AS `concepto`, `s`.`moneda` AS `moneda`, `s`.`total_cargo` AS `total_cargo`, `s`.`pagado` AS `pagado`, `s`.`pendiente` AS `pendiente`, CASE WHEN `s`.`pagado` = 0 THEN 'sin_pago' WHEN `s`.`pendiente` <= 0 THEN 'pagado' ELSE 'parcial' END AS `estado_pago` FROM `vista_saldos_cargos` AS `s` ;

-- --------------------------------------------------------

--
-- Estructura para la vista `vista_reposicion_insumos`
--
DROP TABLE IF EXISTS `vista_reposicion_insumos`;

CREATE ALGORITHM=UNDEFINED DEFINER=`root`@`localhost` SQL SECURITY DEFINER VIEW `vista_reposicion_insumos`  AS SELECT `s`.`id_insumo` AS `id_insumo`, `s`.`nombre` AS `nombre`, `s`.`unidad` AS `unidad`, `s`.`stock_minimo` AS `stock_minimo`, `s`.`stock_actual` AS `stock_actual`, CASE WHEN `s`.`stock_actual` <= `s`.`stock_minimo` THEN 1 ELSE 0 END AS `requiere_reposicion` FROM `vista_stock_insumos` AS `s` ;

-- --------------------------------------------------------

--
-- Estructura para la vista `vista_saldos_cargos`
--
DROP TABLE IF EXISTS `vista_saldos_cargos`;

CREATE ALGORITHM=UNDEFINED DEFINER=`root`@`localhost` SQL SECURITY DEFINER VIEW `vista_saldos_cargos`  AS SELECT `c`.`id_cargo` AS `id_cargo`, `c`.`id_paciente` AS `id_paciente`, `c`.`concepto` AS `concepto`, `c`.`moneda` AS `moneda`, `c`.`cantidad`* `c`.`precio_unitario` AS `total_cargo`, coalesce(sum(case when `p`.`estado` = 'confirmado' then `a`.`monto_aplicado` else 0 end),0) AS `pagado`, `c`.`cantidad`* `c`.`precio_unitario` - coalesce(sum(case when `p`.`estado` = 'confirmado' then `a`.`monto_aplicado` else 0 end),0) AS `pendiente` FROM ((`cargos_paciente` `c` left join `aplicaciones_pago` `a` on(`a`.`id_cargo` = `c`.`id_cargo`)) left join `pagos_paciente` `p` on(`p`.`id_pago` = `a`.`id_pago`)) WHERE `c`.`estado` = 'vigente' GROUP BY `c`.`id_cargo`, `c`.`id_paciente`, `c`.`concepto`, `c`.`moneda`, `c`.`cantidad`, `c`.`precio_unitario` ;

-- --------------------------------------------------------

--
-- Estructura para la vista `vista_stock_insumos`
--
DROP TABLE IF EXISTS `vista_stock_insumos`;

CREATE ALGORITHM=UNDEFINED DEFINER=`root`@`localhost` SQL SECURITY DEFINER VIEW `vista_stock_insumos`  AS SELECT `i`.`id_insumo` AS `id_insumo`, `i`.`nombre` AS `nombre`, `i`.`unidad` AS `unidad`, `i`.`stock_minimo` AS `stock_minimo`, coalesce(sum(`m`.`cantidad_firmada`),0) AS `stock_actual` FROM (`insumos_clinica` `i` left join `movimientos_insumo` `m` on(`m`.`id_insumo` = `i`.`id_insumo`)) GROUP BY `i`.`id_insumo`, `i`.`nombre`, `i`.`unidad`, `i`.`stock_minimo` ;

--
-- Índices para tablas volcadas
--

--
-- Indices de la tabla `accesos_documento`
--
ALTER TABLE `accesos_documento`
  ADD PRIMARY KEY (`id_acceso`),
  ADD UNIQUE KEY `uq_acceso_token_hash` (`token_hash`),
  ADD KEY `ix_acceso_version` (`id_version`);

--
-- Indices de la tabla `alergias`
--
ALTER TABLE `alergias`
  ADD PRIMARY KEY (`id_alergia`),
  ADD KEY `ix_alergia_paciente` (`id_paciente`);

--
-- Indices de la tabla `antecedentes`
--
ALTER TABLE `antecedentes`
  ADD PRIMARY KEY (`id_antecedente`),
  ADD KEY `ix_antecedente_paciente` (`id_paciente`);

--
-- Indices de la tabla `aplicaciones_pago`
--
ALTER TABLE `aplicaciones_pago`
  ADD PRIMARY KEY (`id_pago`,`id_cargo`),
  ADD KEY `fk_aplicacion_cargo` (`id_cargo`);

--
-- Indices de la tabla `bitacora_finanzas`
--
ALTER TABLE `bitacora_finanzas`
  ADD PRIMARY KEY (`id_evento`),
  ADD KEY `ix_finanzas_modulo_registro` (`modulo`,`id_registro`),
  ADD KEY `ix_finanzas_usuario_fecha` (`id_usuario_seguridad`,`fecha_evento`);

--
-- Indices de la tabla `cargos_paciente`
--
ALTER TABLE `cargos_paciente`
  ADD PRIMARY KEY (`id_cargo`),
  ADD KEY `ix_cargo_paciente_fecha` (`id_paciente`,`fecha_cargo`),
  ADD KEY `ix_cargo_consulta` (`id_consulta`),
  ADD KEY `fk_cargo_estudio` (`id_estudio`),
  ADD KEY `fk_cargo_servicio` (`id_servicio`),
  ADD KEY `fk_cargo_moneda` (`moneda`);

--
-- Indices de la tabla `citas`
--
ALTER TABLE `citas`
  ADD PRIMARY KEY (`id_cita`),
  ADD UNIQUE KEY `uq_cita_paciente` (`id_cita`,`id_paciente`),
  ADD KEY `ix_cita_agenda` (`id_profesional`,`inicio`),
  ADD KEY `ix_cita_paciente_fecha` (`id_paciente`,`inicio`);

--
-- Indices de la tabla `compras_insumos`
--
ALTER TABLE `compras_insumos`
  ADD PRIMARY KEY (`id_compra`),
  ADD KEY `fk_compra_proveedor` (`id_proveedor`),
  ADD KEY `fk_compra_moneda` (`moneda`);

--
-- Indices de la tabla `comprobantes_pago_clinica`
--
ALTER TABLE `comprobantes_pago_clinica`
  ADD PRIMARY KEY (`id_pago`);

--
-- Indices de la tabla `consultas`
--
ALTER TABLE `consultas`
  ADD PRIMARY KEY (`id_consulta`),
  ADD UNIQUE KEY `uq_consulta_cita` (`id_cita`),
  ADD KEY `ix_consulta_paciente_fecha` (`id_paciente`,`fecha_atencion`),
  ADD KEY `fk_consulta_profesional` (`id_profesional`),
  ADD KEY `fk_consulta_cita_paciente` (`id_cita`,`id_paciente`);

--
-- Indices de la tabla `detalle_compra_insumos`
--
ALTER TABLE `detalle_compra_insumos`
  ADD PRIMARY KEY (`id_detalle`),
  ADD KEY `fk_detalle_compra` (`id_compra`),
  ADD KEY `fk_detalle_insumo` (`id_insumo`);

--
-- Indices de la tabla `detalle_prescripcion`
--
ALTER TABLE `detalle_prescripcion`
  ADD PRIMARY KEY (`id_detalle`),
  ADD KEY `ix_detalle_prescripcion` (`id_prescripcion`),
  ADD KEY `fk_detalle_medicamento` (`id_medicamento`);

--
-- Indices de la tabla `diagnosticos_informe`
--
ALTER TABLE `diagnosticos_informe`
  ADD PRIMARY KEY (`id_diagnostico`),
  ADD UNIQUE KEY `uq_diagnostico_orden` (`id_version`,`orden`);

--
-- Indices de la tabla `documentos_clinicos`
--
ALTER TABLE `documentos_clinicos`
  ADD PRIMARY KEY (`id_documento`),
  ADD KEY `ix_documento_consulta` (`id_consulta`);

--
-- Indices de la tabla `entradas_historia`
--
ALTER TABLE `entradas_historia`
  ADD PRIMARY KEY (`id_entrada`),
  ADD KEY `ix_historia_paciente_fecha` (`id_paciente`,`fecha`),
  ADD KEY `fk_entrada_profesional` (`id_profesional`);

--
-- Indices de la tabla `estructuras_anatomicas`
--
ALTER TABLE `estructuras_anatomicas`
  ADD PRIMARY KEY (`id_estructura`),
  ADD UNIQUE KEY `uq_estructura_nombre` (`nombre`);

--
-- Indices de la tabla `estudios`
--
ALTER TABLE `estudios`
  ADD PRIMARY KEY (`id_estudio`),
  ADD UNIQUE KEY `uq_estudio_consulta` (`id_estudio`,`id_consulta`),
  ADD KEY `ix_estudio_consulta` (`id_consulta`),
  ADD KEY `fk_estudio_tipo` (`id_tipo_estudio`);

--
-- Indices de la tabla `evaluaciones_consulta`
--
ALTER TABLE `evaluaciones_consulta`
  ADD PRIMARY KEY (`id_consulta`);

--
-- Indices de la tabla `hallazgos_estudio`
--
ALTER TABLE `hallazgos_estudio`
  ADD PRIMARY KEY (`id_hallazgo`),
  ADD KEY `ix_hallazgo_estudio` (`id_estudio`),
  ADD KEY `fk_hallazgo_estructura` (`id_estructura`);

--
-- Indices de la tabla `identidades_usuario`
--
ALTER TABLE `identidades_usuario`
  ADD PRIMARY KEY (`id_persona`),
  ADD UNIQUE KEY `uq_identidad_usuario_seguridad` (`id_usuario_seguridad`);

--
-- Indices de la tabla `imagenes_estudio`
--
ALTER TABLE `imagenes_estudio`
  ADD PRIMARY KEY (`id_imagen`),
  ADD UNIQUE KEY `uq_imagen_ruta` (`ruta_almacenamiento`),
  ADD KEY `ix_imagen_estudio` (`id_estudio`);

--
-- Indices de la tabla `informes`
--
ALTER TABLE `informes`
  ADD PRIMARY KEY (`id_informe`),
  ADD UNIQUE KEY `uq_informe_consulta` (`id_informe`,`id_consulta`),
  ADD KEY `ix_informe_consulta` (`id_consulta`);

--
-- Indices de la tabla `informes_estudios`
--
ALTER TABLE `informes_estudios`
  ADD PRIMARY KEY (`id_informe`,`id_estudio`),
  ADD KEY `fk_informe_estudio_informe` (`id_informe`,`id_consulta`),
  ADD KEY `fk_informe_estudio_estudio` (`id_estudio`,`id_consulta`);

--
-- Indices de la tabla `insumos_clinica`
--
ALTER TABLE `insumos_clinica`
  ADD PRIMARY KEY (`id_insumo`);

--
-- Indices de la tabla `medicamentos`
--
ALTER TABLE `medicamentos`
  ADD PRIMARY KEY (`id_medicamento`);

--
-- Indices de la tabla `mediciones_hallazgo`
--
ALTER TABLE `mediciones_hallazgo`
  ADD PRIMARY KEY (`id_medicion`),
  ADD KEY `ix_medicion_hallazgo` (`id_hallazgo`);

--
-- Indices de la tabla `metodos_pago_clinica`
--
ALTER TABLE `metodos_pago_clinica`
  ADD PRIMARY KEY (`id_metodo`),
  ADD UNIQUE KEY `nombre` (`nombre`);

--
-- Indices de la tabla `monedas_clinica`
--
ALTER TABLE `monedas_clinica`
  ADD PRIMARY KEY (`codigo`);

--
-- Indices de la tabla `movimientos_billetera_clinica`
--
ALTER TABLE `movimientos_billetera_clinica`
  ADD PRIMARY KEY (`id_movimiento`),
  ADD KEY `ix_billetera_fecha` (`fecha`),
  ADD KEY `fk_billetera_compra` (`id_compra`);

--
-- Indices de la tabla `movimientos_insumo`
--
ALTER TABLE `movimientos_insumo`
  ADD PRIMARY KEY (`id_movimiento`),
  ADD KEY `ix_movimiento_insumo_fecha` (`id_insumo`,`fecha_movimiento`),
  ADD KEY `fk_movimiento_compra` (`id_detalle_compra`),
  ADD KEY `fk_movimiento_consulta` (`id_consulta`),
  ADD KEY `fk_movimiento_estudio` (`id_estudio`);

--
-- Indices de la tabla `pacientes`
--
ALTER TABLE `pacientes`
  ADD PRIMARY KEY (`id_persona`),
  ADD UNIQUE KEY `uq_paciente_historia` (`numero_historia`);

--
-- Indices de la tabla `pagos_paciente`
--
ALTER TABLE `pagos_paciente`
  ADD PRIMARY KEY (`id_pago`),
  ADD KEY `ix_pago_paciente_fecha` (`id_paciente`,`fecha_pago`),
  ADD KEY `fk_pago_metodo` (`id_metodo`),
  ADD KEY `fk_pago_moneda` (`moneda`);

--
-- Indices de la tabla `paraclinicos_solicitados`
--
ALTER TABLE `paraclinicos_solicitados`
  ADD PRIMARY KEY (`id_paraclinico`),
  ADD KEY `ix_paraclinico_consulta` (`id_consulta`);

--
-- Indices de la tabla `personas`
--
ALTER TABLE `personas`
  ADD PRIMARY KEY (`id_persona`),
  ADD UNIQUE KEY `uq_persona_documento` (`tipo_documento`,`numero_documento`);

--
-- Indices de la tabla `prescripciones`
--
ALTER TABLE `prescripciones`
  ADD PRIMARY KEY (`id_prescripcion`),
  ADD KEY `ix_prescripcion_consulta` (`id_consulta`);

--
-- Indices de la tabla `profesionales`
--
ALTER TABLE `profesionales`
  ADD PRIMARY KEY (`id_persona`),
  ADD UNIQUE KEY `uq_profesional_mpps` (`numero_mpps`);

--
-- Indices de la tabla `proveedores_clinica`
--
ALTER TABLE `proveedores_clinica`
  ADD PRIMARY KEY (`id_proveedor`);

--
-- Indices de la tabla `representantes_paciente`
--
ALTER TABLE `representantes_paciente`
  ADD PRIMARY KEY (`id_representacion`),
  ADD KEY `ix_representacion_paciente` (`id_paciente`),
  ADD KEY `ix_representacion_representante` (`id_representante`);

--
-- Indices de la tabla `secciones_informe`
--
ALTER TABLE `secciones_informe`
  ADD PRIMARY KEY (`id_seccion`),
  ADD UNIQUE KEY `uq_seccion_orden` (`id_version`,`orden`);

--
-- Indices de la tabla `servicios_clinica`
--
ALTER TABLE `servicios_clinica`
  ADD PRIMARY KEY (`id_servicio`),
  ADD UNIQUE KEY `nombre` (`nombre`),
  ADD KEY `fk_servicio_moneda` (`moneda_referencia`);

--
-- Indices de la tabla `tipos_estudio`
--
ALTER TABLE `tipos_estudio`
  ADD PRIMARY KEY (`id_tipo_estudio`),
  ADD UNIQUE KEY `uq_tipo_estudio_nombre` (`nombre`);

--
-- Indices de la tabla `versiones_informe`
--
ALTER TABLE `versiones_informe`
  ADD PRIMARY KEY (`id_version`),
  ADD UNIQUE KEY `uq_version_informe` (`id_informe`,`numero_version`);

--
-- AUTO_INCREMENT de las tablas volcadas
--

--
-- AUTO_INCREMENT de la tabla `accesos_documento`
--
ALTER TABLE `accesos_documento`
  MODIFY `id_acceso` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT de la tabla `alergias`
--
ALTER TABLE `alergias`
  MODIFY `id_alergia` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT de la tabla `antecedentes`
--
ALTER TABLE `antecedentes`
  MODIFY `id_antecedente` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT de la tabla `bitacora_finanzas`
--
ALTER TABLE `bitacora_finanzas`
  MODIFY `id_evento` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `cargos_paciente`
--
ALTER TABLE `cargos_paciente`
  MODIFY `id_cargo` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT de la tabla `citas`
--
ALTER TABLE `citas`
  MODIFY `id_cita` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT de la tabla `compras_insumos`
--
ALTER TABLE `compras_insumos`
  MODIFY `id_compra` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT de la tabla `consultas`
--
ALTER TABLE `consultas`
  MODIFY `id_consulta` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT de la tabla `detalle_compra_insumos`
--
ALTER TABLE `detalle_compra_insumos`
  MODIFY `id_detalle` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT de la tabla `detalle_prescripcion`
--
ALTER TABLE `detalle_prescripcion`
  MODIFY `id_detalle` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT de la tabla `diagnosticos_informe`
--
ALTER TABLE `diagnosticos_informe`
  MODIFY `id_diagnostico` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT de la tabla `documentos_clinicos`
--
ALTER TABLE `documentos_clinicos`
  MODIFY `id_documento` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT de la tabla `entradas_historia`
--
ALTER TABLE `entradas_historia`
  MODIFY `id_entrada` int(10) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `estructuras_anatomicas`
--
ALTER TABLE `estructuras_anatomicas`
  MODIFY `id_estructura` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT de la tabla `estudios`
--
ALTER TABLE `estudios`
  MODIFY `id_estudio` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT de la tabla `hallazgos_estudio`
--
ALTER TABLE `hallazgos_estudio`
  MODIFY `id_hallazgo` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=19;

--
-- AUTO_INCREMENT de la tabla `imagenes_estudio`
--
ALTER TABLE `imagenes_estudio`
  MODIFY `id_imagen` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT de la tabla `informes`
--
ALTER TABLE `informes`
  MODIFY `id_informe` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT de la tabla `insumos_clinica`
--
ALTER TABLE `insumos_clinica`
  MODIFY `id_insumo` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT de la tabla `medicamentos`
--
ALTER TABLE `medicamentos`
  MODIFY `id_medicamento` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT de la tabla `mediciones_hallazgo`
--
ALTER TABLE `mediciones_hallazgo`
  MODIFY `id_medicion` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- AUTO_INCREMENT de la tabla `metodos_pago_clinica`
--
ALTER TABLE `metodos_pago_clinica`
  MODIFY `id_metodo` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT de la tabla `movimientos_billetera_clinica`
--
ALTER TABLE `movimientos_billetera_clinica`
  MODIFY `id_movimiento` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `movimientos_insumo`
--
ALTER TABLE `movimientos_insumo`
  MODIFY `id_movimiento` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT de la tabla `pagos_paciente`
--
ALTER TABLE `pagos_paciente`
  MODIFY `id_pago` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT de la tabla `paraclinicos_solicitados`
--
ALTER TABLE `paraclinicos_solicitados`
  MODIFY `id_paraclinico` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT de la tabla `personas`
--
ALTER TABLE `personas`
  MODIFY `id_persona` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT de la tabla `prescripciones`
--
ALTER TABLE `prescripciones`
  MODIFY `id_prescripcion` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT de la tabla `proveedores_clinica`
--
ALTER TABLE `proveedores_clinica`
  MODIFY `id_proveedor` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT de la tabla `representantes_paciente`
--
ALTER TABLE `representantes_paciente`
  MODIFY `id_representacion` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT de la tabla `secciones_informe`
--
ALTER TABLE `secciones_informe`
  MODIFY `id_seccion` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=18;

--
-- AUTO_INCREMENT de la tabla `servicios_clinica`
--
ALTER TABLE `servicios_clinica`
  MODIFY `id_servicio` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT de la tabla `tipos_estudio`
--
ALTER TABLE `tipos_estudio`
  MODIFY `id_tipo_estudio` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT de la tabla `versiones_informe`
--
ALTER TABLE `versiones_informe`
  MODIFY `id_version` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- Restricciones para tablas volcadas
--

--
-- Filtros para la tabla `accesos_documento`
--
ALTER TABLE `accesos_documento`
  ADD CONSTRAINT `fk_acceso_version` FOREIGN KEY (`id_version`) REFERENCES `versiones_informe` (`id_version`);

--
-- Filtros para la tabla `alergias`
--
ALTER TABLE `alergias`
  ADD CONSTRAINT `fk_alergia_paciente` FOREIGN KEY (`id_paciente`) REFERENCES `pacientes` (`id_persona`);

--
-- Filtros para la tabla `antecedentes`
--
ALTER TABLE `antecedentes`
  ADD CONSTRAINT `fk_antecedente_paciente` FOREIGN KEY (`id_paciente`) REFERENCES `pacientes` (`id_persona`);

--
-- Filtros para la tabla `aplicaciones_pago`
--
ALTER TABLE `aplicaciones_pago`
  ADD CONSTRAINT `fk_aplicacion_cargo` FOREIGN KEY (`id_cargo`) REFERENCES `cargos_paciente` (`id_cargo`),
  ADD CONSTRAINT `fk_aplicacion_pago` FOREIGN KEY (`id_pago`) REFERENCES `pagos_paciente` (`id_pago`);

--
-- Filtros para la tabla `cargos_paciente`
--
ALTER TABLE `cargos_paciente`
  ADD CONSTRAINT `fk_cargo_consulta` FOREIGN KEY (`id_consulta`) REFERENCES `consultas` (`id_consulta`),
  ADD CONSTRAINT `fk_cargo_estudio` FOREIGN KEY (`id_estudio`) REFERENCES `estudios` (`id_estudio`),
  ADD CONSTRAINT `fk_cargo_moneda` FOREIGN KEY (`moneda`) REFERENCES `monedas_clinica` (`codigo`),
  ADD CONSTRAINT `fk_cargo_paciente` FOREIGN KEY (`id_paciente`) REFERENCES `pacientes` (`id_persona`),
  ADD CONSTRAINT `fk_cargo_servicio` FOREIGN KEY (`id_servicio`) REFERENCES `servicios_clinica` (`id_servicio`);

--
-- Filtros para la tabla `citas`
--
ALTER TABLE `citas`
  ADD CONSTRAINT `fk_cita_paciente` FOREIGN KEY (`id_paciente`) REFERENCES `pacientes` (`id_persona`),
  ADD CONSTRAINT `fk_cita_profesional` FOREIGN KEY (`id_profesional`) REFERENCES `profesionales` (`id_persona`);

--
-- Filtros para la tabla `compras_insumos`
--
ALTER TABLE `compras_insumos`
  ADD CONSTRAINT `fk_compra_moneda` FOREIGN KEY (`moneda`) REFERENCES `monedas_clinica` (`codigo`),
  ADD CONSTRAINT `fk_compra_proveedor` FOREIGN KEY (`id_proveedor`) REFERENCES `proveedores_clinica` (`id_proveedor`);

--
-- Filtros para la tabla `comprobantes_pago_clinica`
--
ALTER TABLE `comprobantes_pago_clinica`
  ADD CONSTRAINT `fk_comprobante_pago_clinica` FOREIGN KEY (`id_pago`) REFERENCES `pagos_paciente` (`id_pago`);

--
-- Filtros para la tabla `consultas`
--
ALTER TABLE `consultas`
  ADD CONSTRAINT `fk_consulta_cita_paciente` FOREIGN KEY (`id_cita`,`id_paciente`) REFERENCES `citas` (`id_cita`, `id_paciente`),
  ADD CONSTRAINT `fk_consulta_paciente` FOREIGN KEY (`id_paciente`) REFERENCES `pacientes` (`id_persona`),
  ADD CONSTRAINT `fk_consulta_profesional` FOREIGN KEY (`id_profesional`) REFERENCES `profesionales` (`id_persona`);

--
-- Filtros para la tabla `detalle_compra_insumos`
--
ALTER TABLE `detalle_compra_insumos`
  ADD CONSTRAINT `fk_detalle_compra` FOREIGN KEY (`id_compra`) REFERENCES `compras_insumos` (`id_compra`),
  ADD CONSTRAINT `fk_detalle_insumo` FOREIGN KEY (`id_insumo`) REFERENCES `insumos_clinica` (`id_insumo`);

--
-- Filtros para la tabla `detalle_prescripcion`
--
ALTER TABLE `detalle_prescripcion`
  ADD CONSTRAINT `fk_detalle_medicamento` FOREIGN KEY (`id_medicamento`) REFERENCES `medicamentos` (`id_medicamento`),
  ADD CONSTRAINT `fk_detalle_prescripcion` FOREIGN KEY (`id_prescripcion`) REFERENCES `prescripciones` (`id_prescripcion`);

--
-- Filtros para la tabla `diagnosticos_informe`
--
ALTER TABLE `diagnosticos_informe`
  ADD CONSTRAINT `fk_diagnostico_version` FOREIGN KEY (`id_version`) REFERENCES `versiones_informe` (`id_version`);

--
-- Filtros para la tabla `documentos_clinicos`
--
ALTER TABLE `documentos_clinicos`
  ADD CONSTRAINT `fk_documento_consulta` FOREIGN KEY (`id_consulta`) REFERENCES `consultas` (`id_consulta`);

--
-- Filtros para la tabla `entradas_historia`
--
ALTER TABLE `entradas_historia`
  ADD CONSTRAINT `fk_entrada_paciente` FOREIGN KEY (`id_paciente`) REFERENCES `pacientes` (`id_persona`),
  ADD CONSTRAINT `fk_entrada_profesional` FOREIGN KEY (`id_profesional`) REFERENCES `profesionales` (`id_persona`);

--
-- Filtros para la tabla `estudios`
--
ALTER TABLE `estudios`
  ADD CONSTRAINT `fk_estudio_consulta` FOREIGN KEY (`id_consulta`) REFERENCES `consultas` (`id_consulta`),
  ADD CONSTRAINT `fk_estudio_tipo` FOREIGN KEY (`id_tipo_estudio`) REFERENCES `tipos_estudio` (`id_tipo_estudio`);

--
-- Filtros para la tabla `evaluaciones_consulta`
--
ALTER TABLE `evaluaciones_consulta`
  ADD CONSTRAINT `fk_evaluacion_consulta` FOREIGN KEY (`id_consulta`) REFERENCES `consultas` (`id_consulta`);

--
-- Filtros para la tabla `hallazgos_estudio`
--
ALTER TABLE `hallazgos_estudio`
  ADD CONSTRAINT `fk_hallazgo_estructura` FOREIGN KEY (`id_estructura`) REFERENCES `estructuras_anatomicas` (`id_estructura`),
  ADD CONSTRAINT `fk_hallazgo_estudio` FOREIGN KEY (`id_estudio`) REFERENCES `estudios` (`id_estudio`);

--
-- Filtros para la tabla `identidades_usuario`
--
ALTER TABLE `identidades_usuario`
  ADD CONSTRAINT `fk_identidad_persona` FOREIGN KEY (`id_persona`) REFERENCES `personas` (`id_persona`);

--
-- Filtros para la tabla `imagenes_estudio`
--
ALTER TABLE `imagenes_estudio`
  ADD CONSTRAINT `fk_imagen_estudio` FOREIGN KEY (`id_estudio`) REFERENCES `estudios` (`id_estudio`);

--
-- Filtros para la tabla `informes`
--
ALTER TABLE `informes`
  ADD CONSTRAINT `fk_informe_consulta` FOREIGN KEY (`id_consulta`) REFERENCES `consultas` (`id_consulta`);

--
-- Filtros para la tabla `informes_estudios`
--
ALTER TABLE `informes_estudios`
  ADD CONSTRAINT `fk_informe_estudio_estudio` FOREIGN KEY (`id_estudio`,`id_consulta`) REFERENCES `estudios` (`id_estudio`, `id_consulta`),
  ADD CONSTRAINT `fk_informe_estudio_informe` FOREIGN KEY (`id_informe`,`id_consulta`) REFERENCES `informes` (`id_informe`, `id_consulta`);

--
-- Filtros para la tabla `mediciones_hallazgo`
--
ALTER TABLE `mediciones_hallazgo`
  ADD CONSTRAINT `fk_medicion_hallazgo` FOREIGN KEY (`id_hallazgo`) REFERENCES `hallazgos_estudio` (`id_hallazgo`);

--
-- Filtros para la tabla `movimientos_billetera_clinica`
--
ALTER TABLE `movimientos_billetera_clinica`
  ADD CONSTRAINT `fk_billetera_compra` FOREIGN KEY (`id_compra`) REFERENCES `compras_insumos` (`id_compra`);

--
-- Filtros para la tabla `movimientos_insumo`
--
ALTER TABLE `movimientos_insumo`
  ADD CONSTRAINT `fk_movimiento_compra` FOREIGN KEY (`id_detalle_compra`) REFERENCES `detalle_compra_insumos` (`id_detalle`),
  ADD CONSTRAINT `fk_movimiento_consulta` FOREIGN KEY (`id_consulta`) REFERENCES `consultas` (`id_consulta`),
  ADD CONSTRAINT `fk_movimiento_estudio` FOREIGN KEY (`id_estudio`) REFERENCES `estudios` (`id_estudio`),
  ADD CONSTRAINT `fk_movimiento_insumo` FOREIGN KEY (`id_insumo`) REFERENCES `insumos_clinica` (`id_insumo`);

--
-- Filtros para la tabla `pacientes`
--
ALTER TABLE `pacientes`
  ADD CONSTRAINT `fk_paciente_persona` FOREIGN KEY (`id_persona`) REFERENCES `personas` (`id_persona`);

--
-- Filtros para la tabla `pagos_paciente`
--
ALTER TABLE `pagos_paciente`
  ADD CONSTRAINT `fk_pago_metodo` FOREIGN KEY (`id_metodo`) REFERENCES `metodos_pago_clinica` (`id_metodo`),
  ADD CONSTRAINT `fk_pago_moneda` FOREIGN KEY (`moneda`) REFERENCES `monedas_clinica` (`codigo`),
  ADD CONSTRAINT `fk_pago_paciente` FOREIGN KEY (`id_paciente`) REFERENCES `pacientes` (`id_persona`);

--
-- Filtros para la tabla `paraclinicos_solicitados`
--
ALTER TABLE `paraclinicos_solicitados`
  ADD CONSTRAINT `fk_paraclinico_consulta` FOREIGN KEY (`id_consulta`) REFERENCES `consultas` (`id_consulta`);

--
-- Filtros para la tabla `prescripciones`
--
ALTER TABLE `prescripciones`
  ADD CONSTRAINT `fk_prescripcion_consulta` FOREIGN KEY (`id_consulta`) REFERENCES `consultas` (`id_consulta`);

--
-- Filtros para la tabla `profesionales`
--
ALTER TABLE `profesionales`
  ADD CONSTRAINT `fk_profesional_persona` FOREIGN KEY (`id_persona`) REFERENCES `personas` (`id_persona`);

--
-- Filtros para la tabla `representantes_paciente`
--
ALTER TABLE `representantes_paciente`
  ADD CONSTRAINT `fk_representacion_paciente` FOREIGN KEY (`id_paciente`) REFERENCES `pacientes` (`id_persona`),
  ADD CONSTRAINT `fk_representacion_persona` FOREIGN KEY (`id_representante`) REFERENCES `personas` (`id_persona`);

--
-- Filtros para la tabla `secciones_informe`
--
ALTER TABLE `secciones_informe`
  ADD CONSTRAINT `fk_seccion_version` FOREIGN KEY (`id_version`) REFERENCES `versiones_informe` (`id_version`);

--
-- Filtros para la tabla `servicios_clinica`
--
ALTER TABLE `servicios_clinica`
  ADD CONSTRAINT `fk_servicio_moneda` FOREIGN KEY (`moneda_referencia`) REFERENCES `monedas_clinica` (`codigo`);

--
-- Filtros para la tabla `versiones_informe`
--
ALTER TABLE `versiones_informe`
  ADD CONSTRAINT `fk_version_informe` FOREIGN KEY (`id_informe`) REFERENCES `informes` (`id_informe`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
