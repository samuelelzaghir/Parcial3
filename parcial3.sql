-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Servidor: 127.0.0.1:3306
-- Tiempo de generación: 01-07-2026 a las 16:35:10
-- Versión del servidor: 8.0.42
-- Versión de PHP: 8.3.28

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Base de datos: `parcial3`
--

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `colaboradores`
--

DROP TABLE IF EXISTS `colaboradores`;
CREATE TABLE IF NOT EXISTS `colaboradores` (
  `id` int NOT NULL AUTO_INCREMENT,
  `documento` varchar(30) NOT NULL,
  `nombre` varchar(80) NOT NULL,
  `apellido` varchar(80) NOT NULL,
  `edad` int NOT NULL,
  `tipo_sangre` varchar(10) NOT NULL,
  `sexo` varchar(20) NOT NULL,
  `nacionalidad` varchar(50) NOT NULL,
  `ruta` varchar(80) NOT NULL,
  `departamento` varchar(80) NOT NULL,
  `estado_civil` varchar(30) NOT NULL,
  `correo` varchar(120) NOT NULL,
  `celular` varchar(20) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Volcado de datos para la tabla `colaboradores`
--

INSERT INTO `colaboradores` (`id`, `documento`, `nombre`, `apellido`, `edad`, `tipo_sangre`, `sexo`, `nacionalidad`, `ruta`, `departamento`, `estado_civil`, `correo`, `celular`) VALUES
(1, '50568974', 'Joao', 'Cancelo', 32, 'AB+', 'Masculino', 'Portuguesa', 'Campo Limbergh', '', '', 'joaocancelo14@gmail.com', '60665897'),
(2, '35689963', 'Pablo', 'Páez Gavira', 21, 'A+', 'Masculino', 'Española', 'Mañanitas', '', '', 'pablogavi6@hotmail.com', '65488470'),
(3, '42525687', 'Julián', 'Álvarez', 25, 'B+', 'Masculino', 'Argentina', 'La Siesta', 'Ventas', 'Divorciado', 'futuro9@gmail.com', '62448986');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `perfiles_laborales`
--

DROP TABLE IF EXISTS `perfiles_laborales`;
CREATE TABLE IF NOT EXISTS `perfiles_laborales` (
  `id` int NOT NULL AUTO_INCREMENT,
  `colaborador_id` int NOT NULL,
  `codigo_empleado` varchar(30) NOT NULL,
  `ocupacion` varchar(100) NOT NULL,
  `planilla` varchar(50) NOT NULL,
  `tipo_empleado` varchar(50) NOT NULL,
  `salario` decimal(10,2) NOT NULL,
  `fecha_inicio` date NOT NULL,
  `fecha_fin` date DEFAULT NULL,
  `activo` varchar(10) NOT NULL,
  `motivo_baja` text,
  `firma_digital` text,
  PRIMARY KEY (`id`),
  KEY `colaborador_id` (`colaborador_id`)
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Volcado de datos para la tabla `perfiles_laborales`
--

INSERT INTO `perfiles_laborales` (`id`, `colaborador_id`, `codigo_empleado`, `ocupacion`, `planilla`, `tipo_empleado`, `salario`, `fecha_inicio`, `fecha_fin`, `activo`, `motivo_baja`, `firma_digital`) VALUES
(1, 1, '0002', 'Programador', 'Permanente', 'Tecnico', 2000.00, '1989-07-31', '2026-07-01', 'No', 'Cambio de cargo', '50408d6b4bbe42b8d3512b607db26c0b98f79aea7f1e9ee682820df9ff80ea16'),
(2, 2, '0003', 'Diseñador de Interfaces de Usuario', 'Permanente', 'Operativo', 2500.00, '2004-05-08', NULL, 'Si', '', '273303ca2d8ee2db5fe229411a13ca6dfc72ed09d6c805912664907165007b2c'),
(3, 1, '0002', 'Gerente de Ventas', 'Permanente', 'Tecnico', 2200.00, '2026-07-01', '2026-07-01', 'No', 'Cambio de cargo', '4093ebfe69cdff593b8bb389bf458ccfa9a3641d550215e4ee682733c478cb66'),
(4, 1, '0002', 'Manager RRHH', 'Permanente', 'Administrativo', 2250.00, '2026-07-01', NULL, 'Si', '', 'cc9149f2a989e23edc6235702bf1f166ce6afbb196d88714895b5811e1dfdb30'),
(5, 3, '0004', 'Asesor', 'Eventual', 'Tecnico', 2600.00, '2025-05-07', NULL, 'Si', '', '58bbeff4369eab56f188868f1cd89119b36235bab5b2e6170b94a4fc603c5087');

--
-- Restricciones para tablas volcadas
--

--
-- Filtros para la tabla `perfiles_laborales`
--
ALTER TABLE `perfiles_laborales`
  ADD CONSTRAINT `perfiles_laborales_ibfk_1` FOREIGN KEY (`colaborador_id`) REFERENCES `colaboradores` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
