-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Servidor: 127.0.0.1
-- Tiempo de generación: 14-07-2026 a las 05:49:28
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
-- Base de datos: `tienda`
--

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `cliente`
--

CREATE TABLE `cliente` (
  `id_cliente` int(11) NOT NULL,
  `nombre` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `direccion` varchar(200) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `cliente`
--

INSERT INTO `cliente` (`id_cliente`, `nombre`, `email`, `direccion`) VALUES
(1, 'María González', 'maria@gmail.com', 'San Felipe'),
(2, 'Juan Pérez', 'juan@gmail.com', 'Los Andes'),
(3, 'Camila Soto', 'camila@gmail.com', 'Quillota'),
(4, 'Gabriel Cadiz', 'gabriel@gmail.com', 'San Felipe'),
(5, 'Simon Cadiz', 'simon@gmail.com', 'San Esteban');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `compra`
--

CREATE TABLE `compra` (
  `id_compra` int(11) NOT NULL,
  `cantidad` int(11) NOT NULL,
  `total` decimal(10,2) NOT NULL,
  `fecha` date NOT NULL,
  `id_producto` int(11) NOT NULL,
  `id_cliente` int(11) NOT NULL,
  `estado` varchar(20) NOT NULL DEFAULT 'Pendiente'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `compra`
--

INSERT INTO `compra` (`id_compra`, `cantidad`, `total`, `fecha`, `id_producto`, `id_cliente`, `estado`) VALUES
(1, 1, 650000.00, '2026-07-13', 1, 1, 'Pendiente'),
(2, 2, 37980.00, '2026-07-13', 2, 2, 'Pendiente'),
(3, 1, 45990.00, '2026-07-13', 3, 3, 'Pendiente'),
(4, 1, 18990.00, '2026-07-13', 2, 1, 'Pendiente'),
(5, 1, 650000.00, '2026-07-13', 1, 1, 'Pendiente'),
(6, 2, 91980.00, '2026-07-13', 3, 2, 'Pendiente'),
(7, 1, 18990.00, '2026-07-13', 2, 1, 'Pendiente'),
(8, 1, 45990.00, '2026-07-13', 3, 3, 'Pendiente'),
(9, 1, 18990.00, '2026-07-13', 2, 2, 'Pendiente'),
(10, 1, 650000.00, '2026-07-13', 1, 1, 'Pendiente'),
(11, 1, 650000.00, '2026-07-13', 1, 5, 'Pendiente');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `producto`
--

CREATE TABLE `producto` (
  `id_producto` int(11) NOT NULL,
  `nombre` varchar(100) NOT NULL,
  `descripcion` varchar(255) NOT NULL,
  `precio` decimal(10,2) NOT NULL,
  `stock` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `producto`
--

INSERT INTO `producto` (`id_producto`, `nombre`, `descripcion`, `precio`, `stock`) VALUES
(1, 'Notebook Lenovo', 'Notebook 15 pulgadas', 650000.00, 4),
(2, 'Mouse Logitech', 'Mouse inalámbrico', 18990.00, 20),
(3, 'Teclado Mecánico', 'Teclado RGB', 45990.00, 11),
(4, 'Notebook Lenovo', 'Notebook 15 pulgadas', 650000.00, 1),
(5, 'Notebook Lenovo', 'Notebook 15 pulgadas', 650000.00, 5),
(6, 'Notebook Lenovo', 'Notebook 15 pulgadas', 650000.00, 5),
(7, 'Notebook Lenovo', 'Notebook 15 pulgadas', 650000.00, 5);

--
-- Índices para tablas volcadas
--

--
-- Indices de la tabla `cliente`
--
ALTER TABLE `cliente`
  ADD PRIMARY KEY (`id_cliente`);

--
-- Indices de la tabla `compra`
--
ALTER TABLE `compra`
  ADD PRIMARY KEY (`id_compra`),
  ADD KEY `fk_producto` (`id_producto`),
  ADD KEY `fk_cliente` (`id_cliente`);

--
-- Indices de la tabla `producto`
--
ALTER TABLE `producto`
  ADD PRIMARY KEY (`id_producto`);

--
-- AUTO_INCREMENT de las tablas volcadas
--

--
-- AUTO_INCREMENT de la tabla `cliente`
--
ALTER TABLE `cliente`
  MODIFY `id_cliente` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT de la tabla `compra`
--
ALTER TABLE `compra`
  MODIFY `id_compra` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT de la tabla `producto`
--
ALTER TABLE `producto`
  MODIFY `id_producto` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- Restricciones para tablas volcadas
--

--
-- Filtros para la tabla `compra`
--
ALTER TABLE `compra`
  ADD CONSTRAINT `fk_cliente` FOREIGN KEY (`id_cliente`) REFERENCES `cliente` (`id_cliente`),
  ADD CONSTRAINT `fk_producto` FOREIGN KEY (`id_producto`) REFERENCES `producto` (`id_producto`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
