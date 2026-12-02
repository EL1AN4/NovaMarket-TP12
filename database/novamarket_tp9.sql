-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Servidor: 127.0.0.1
-- Tiempo de generación: 01-12-2026 a las 09:17:53
-- Versión del servidor: 10.11.16-MariaDB
-- Versión de PHP: 8.5.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Base de datos: `novamarket_tp9`
--

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `notificaciones`
--

CREATE TABLE `notificaciones` (
  `id` int(11) NOT NULL,
  `titulo` varchar(100) NOT NULL,
  `mensaje` text NOT NULL,
  `tipo` varchar(30) NOT NULL DEFAULT 'info',
  `leida` tinyint(1) NOT NULL DEFAULT 0,
  `fecha_creacion` timestamp NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `notificaciones`
--

INSERT INTO `notificaciones` (`id`, `titulo`, `mensaje`, `tipo`, `leida`, `fecha_creacion`) VALUES
(1, 'Prueba de WebSocket', 'La notificación se recibió correctamente desde NovaMarket.', 'info', 1, '2026-12-01 06:06:55'),
(2, 'Nuevo producto registrado', 'Se agregó el producto: Mouse Inalambrico Genius Nx', 'success', 1, '2026-12-01 06:36:56');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `productos`
--

CREATE TABLE `productos` (
  `id` int(11) NOT NULL,
  `nombre` varchar(100) NOT NULL,
  `categoria` varchar(50) NOT NULL,
  `precio` decimal(10,2) NOT NULL,
  `stock` int(11) NOT NULL,
  `descripcion` text DEFAULT NULL,
  `fecha_creacion` timestamp NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `productos`
--

INSERT INTO `productos` (`id`, `nombre`, `categoria`, `precio`, `stock`, `descripcion`, `fecha_creacion`) VALUES
(1, 'Notebook Lenovo IdeaPad', 'Computadoras', 850000.00, 10, 'Notebook para trabajo y estudio', '2026-11-06 01:13:02'),
(2, 'Mouse Logitech M170', 'Accesorios', 18500.00, 25, 'Mouse inalámbrico', '2026-11-06 01:13:02'),
(3, 'Teclado Redragon Kumara', 'Accesorios', 65000.00, 15, 'Teclado mecánico', '2026-11-06 01:13:02'),
(4, 'Monitor Samsung 24 pulgadas', 'Monitores', 320000.00, 8, 'Monitor Full HD', '2026-11-06 01:13:02'),
(5, 'Auriculares HyperX Cloud', 'Audio', 120000.00, 12, 'Auriculares para gaming', '2026-11-06 01:13:02'),
(7, 'Notebook HP 15', 'Computadoras', 920000.00, 7, 'Notebook para trabajo, estudio y uso diario.', '2026-11-09 04:11:17'),
(8, 'Samsung Galaxy A15', 'Celulares', 285000.00, 12, 'Smartphone con pantalla AMOLED y almacenamiento amplio.', '2026-11-09 04:18:20'),
(9, 'Mouse Logitech G203', 'Accesorios', 42000.00, 18, 'Mouse gamer con iluminación RGB.', '2026-11-09 04:19:08'),
(10, 'Teclado Logitech K380', 'Accesorios', 58000.00, 4, 'Teclado inalámbrico compacto multidispositivo.', '2026-11-09 04:19:51'),
(12, 'SSD Kingston 1TB', 'Almacenamiento', 125000.00, 15, 'Unidad de almacenamiento solido de 1TB', '2026-11-09 04:21:53'),
(13, 'Memoria RAM Kingston 16GB', 'Componentes', 78000.00, 7, 'Memoria RAM DDR4 de 16GB', '2026-11-09 04:21:53'),
(14, 'Monitor LG 27 pulgadas', 'Monitores', 410000.00, 6, 'Monitor Full HD de 27 pulgadas', '2026-11-09 04:21:53'),
(15, 'Webcam Logitech C920', 'Accesorios', 145000.00, 11, 'Camara web Full HD para videollamadas', '2026-11-09 04:21:53'),
(16, 'Auriculares Sony WH-CH520', 'Audio', 110000.00, 20, 'Auriculares inalambricos Bluetooth', '2026-11-09 04:21:53'),
(17, 'Samsung Galaxy A55', 'Celulares', 700000.00, 5, 'El celular Samsung Galaxy A55 ofrece una pantalla Super AMOLED', '2026-11-09 22:16:44'),
(18, 'Notebook HP 14', 'Computadoras', 850000.00, 3, 'Computadora Notebook HP 14', '2026-11-24 13:41:27'),
(19, 'Samsung Galaxy A45', 'Celulares', 320000.00, 4, 'Celular Samsung Galaxy A45', '2026-12-01 02:08:41'),
(20, 'Auriculares Sony WH', 'Audio', 255000.00, 8, 'Auriculares inalámbricos plegables con cancelación de ruido y diseño ligero', '2026-12-01 04:11:20'),
(21, 'Mouse Inalambrico Genius Nx', 'Accesorios', 15000.00, 8, 'Mouse Inalambrico Genius con sensor óptico', '2026-12-01 06:36:55');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `usuarios`
--

CREATE TABLE `usuarios` (
  `id` int(11) NOT NULL,
  `nombre` varchar(80) NOT NULL,
  `apellido` varchar(80) NOT NULL,
  `email` varchar(120) NOT NULL,
  `password` varchar(255) NOT NULL,
  `rol` enum('administrador','empleado') NOT NULL DEFAULT 'empleado',
  `activo` tinyint(1) NOT NULL DEFAULT 1,
  `fecha_creacion` timestamp NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `usuarios`
--

INSERT INTO `usuarios` (`id`, `nombre`, `apellido`, `email`, `password`, `rol`, `activo`, `fecha_creacion`) VALUES
(1, 'Mario', 'Diaz', 'admin@novamarket.com', '$2y$12$gO9NfpRwCX1gXFpFsFzxyOQJPHoYpgbIvoKaAWhJp/G1m2/skOdf.', 'administrador', 1, '2026-12-01 01:32:01'),
(2, 'Lucía', 'Caminos', 'lucia@gmail.com', '$2y$12$/hfBl9KDFYrwjG8dF2/dx.qFIvqf6jKzMY4VJ7aYoWXN6.dCgDqSe', 'empleado', 1, '2026-12-01 01:50:04'),
(4, 'Emilio', 'Palacios', 'emilio@gmail.com', '$2y$12$5FhUZkJJlJRZeWhMyQp65.7SSv81MPfSRp3O9E6XyrIbBRa216VWS', 'empleado', 1, '2026-12-01 04:47:12');

--
-- Índices para tablas volcadas
--

--
-- Indices de la tabla `notificaciones`
--
ALTER TABLE `notificaciones`
  ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `productos`
--
ALTER TABLE `productos`
  ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `usuarios`
--
ALTER TABLE `usuarios`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT de las tablas volcadas
--

--
-- AUTO_INCREMENT de la tabla `notificaciones`
--
ALTER TABLE `notificaciones`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT de la tabla `productos`
--
ALTER TABLE `productos`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=22;

--
-- AUTO_INCREMENT de la tabla `usuarios`
--
ALTER TABLE `usuarios`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
