-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Servidor: 127.0.0.1
-- Tiempo de generación: 15-02-2026 a las 22:54:35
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
-- Base de datos: `elegancestudio`
--

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `categorias`
--

CREATE TABLE `categorias` (
  `id_categoria` int(11) NOT NULL,
  `nombre` varchar(50) NOT NULL,
  `imagen_cat` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `categorias`
--

INSERT INTO `categorias` (`id_categoria`, `nombre`, `imagen_cat`) VALUES
(1, 'Manicura', 'manicura.jpg'),
(2, 'Pedicura', 'pedicura.jpg'),
(3, 'Pestañas', 'pestanas.jpg'),
(4, 'Cejas', 'cejas.jpg'),
(5, 'Depilación Facial', 'depilacion.jpg'),
(6, 'Limpieza Facial', 'limpieza.jpg'),
(7, 'Extras de Servicios', 'extras.jpg');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `colores`
--

CREATE TABLE `colores` (
  `id_color` int(11) NOT NULL,
  `nombre` varchar(50) NOT NULL,
  `codigo_hex` varchar(7) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `colores`
--

INSERT INTO `colores` (`id_color`, `nombre`, `codigo_hex`) VALUES
(1, 'Rojo Escarlata', '#B22222'),
(2, 'Desnudo Rosado', '#BC8F8F'),
(3, 'Ónix Negro', '#000000'),
(4, 'Blanco Lechoso', '#f8f8ff'),
(5, 'Oro Brillante', '#D4AF37'),
(6, 'Azul Eléctrico', '#0000FF'),
(7, 'Niebla Lavanda', '#E6E6FA'),
(8, 'Sorbete Melocotón', '#FFDAB9'),
(9, 'Verde Bosque', '#228B22'),
(10, 'Rosa Neón', '#FF1493');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `comentarios`
--

CREATE TABLE `comentarios` (
  `id_comentario` int(11) NOT NULL,
  `id_usuario` int(11) NOT NULL,
  `id_servicio` int(11) NOT NULL,
  `comentario` text NOT NULL,
  `puntuacion` int(11) NOT NULL,
  `fecha` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `favoritos_colores`
--

CREATE TABLE `favoritos_colores` (
  `id_fav` int(11) NOT NULL,
  `id_usuario` int(11) NOT NULL,
  `id_color` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `reservas`
--

CREATE TABLE `reservas` (
  `id_reserva` int(11) NOT NULL,
  `id_usuario` int(11) NOT NULL,
  `id_servicio` int(11) NOT NULL,
  `fecha` datetime NOT NULL,
  `hora` time NOT NULL,
  `estado` enum('pendiente','confirmada','cancelada','completada') NOT NULL DEFAULT 'pendiente',
  `notas_admin` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `reservas`
--

INSERT INTO `reservas` (`id_reserva`, `id_usuario`, `id_servicio`, `fecha`, `hora`, `estado`, `notas_admin`) VALUES
(14, 2, 2, '2026-02-14 00:00:00', '09:00:00', 'cancelada', NULL),
(15, 2, 21, '2026-02-15 00:00:00', '12:00:00', 'completada', NULL),
(16, 2, 1, '2026-02-14 00:00:00', '12:00:00', 'completada', NULL),
(17, 3, 8, '2026-02-14 00:00:00', '16:00:00', 'completada', NULL),
(18, 3, 17, '2026-02-15 00:00:00', '10:00:00', 'confirmada', 'Disculpa las molestias te la tengo que modificar.');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `servicios`
--

CREATE TABLE `servicios` (
  `id_servicio` int(11) NOT NULL,
  `nombre` varchar(100) NOT NULL,
  `descripcion` text DEFAULT NULL,
  `precio` decimal(6,2) NOT NULL,
  `id_categoria` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `servicios`
--

INSERT INTO `servicios` (`id_servicio`, `nombre`, `descripcion`, `precio`, `id_categoria`) VALUES
(1, 'Manicura Básica', 'Limado, cortado y tratamiento de cutícula para un mantenimiento diario.', 10.00, 1),
(2, 'Manicura Semipermanente', 'Esmaltado de larga duración con acabado profesional.', 15.00, 1),
(3, 'Manicura Nivelación', 'Técnica avanzada para un acabado uniforme y mayor resistencia.', 20.00, 1),
(4, 'Manicura Semipermanente SPA', 'Esmaltado con tratamiento completo de exfoliación e hidratación.', 25.00, 1),
(5, 'Manicura Tradicional SPA', 'Cuidado clásico con masaje relajante y esmaltado tradicional.', 25.00, 1),
(6, 'Primera Puesta Soft Gel', 'Extensiones de uñas con sistema Soft Gel para un look natural.', 35.00, 1),
(7, 'Relleno Soft Gel', 'Mantenimiento y refuerzo para extensiones de Soft Gel.', 25.00, 1),
(8, 'Pedicura Semipermanente SPA', 'Cuidado integral de pies con baño, exfoliación y esmalte duradero.', 30.00, 2),
(9, 'Depilación de Cejas', 'Diseño personalizado y eliminación de vello para resaltar la mirada.', 4.00, 5),
(10, 'Limpieza Facial Express', 'Tratamiento rápido de limpieza e hidratación para el rostro.', 20.00, 6),
(11, 'Pedicura Tradicional', 'Opta por el clásico cuidado de uñas con nuestra pedicura tradicional. Limado, tratamiento de cutículas y esmalte de calidad se unen para ofrecerte un acabado natural y pulido.', 20.00, 2),
(12, 'Pedicura Básica', 'Cuida tus pies con corte, limado y cutículas; Aplica esmalte premium para un acabado renovado.', 15.00, 2),
(13, 'Restauración de Uña', 'Restaura tus uñas individualmente dañadas recuperando su forma y función mediante materiales específicos.', 5.00, 7),
(14, 'Retirada de Soft Gel, Acrílico y GEL', 'Retira de forma cuidadosa la capa de soft gel, acrílico y gel sin dañar la uña, garantizando seguridad y preservando su aspecto natural.', 10.00, 7),
(15, 'Nail Art', 'Crea diseños artísticos en uñas con técnicas innovadoras, colores vivos y detalles únicos que realzan tu originalidad.', 8.00, 7),
(16, 'Depilación Labio Superior', 'Elimina el vello del labio superior de forma suave y eficaz; Técnica precisa que deja un aspecto ideal.', 5.00, 5),
(17, 'Depilación Mentón', 'Elimina el vello del mentón con precisión y cuidado; Técnica segura que deja piel suave, impecable y con aspecto natural.', 6.00, 5),
(18, 'Depilación Nariz', 'Elimina vello de la nariz con técnica precisa y de un método seguro.', 5.00, 5),
(19, 'Microblading', 'Redibuja tus cejas con precisión, simulando pelos tatuados naturales para lograr un acabado perfecto, definido y de aspecto real.', 150.00, 4),
(20, 'Tinte de Cejas', 'Potencia el tono natural de tus cejas con tintes de calidad; consigue definición, intensidad, y acabado armonioso.', 12.00, 4),
(21, 'Lifting de Pestañas', 'Eleva y define tus pestañas; Disfruta de un lifting natural, rejuvenecedor y armonioso.', 35.00, 3),
(22, 'Permanente de Pestañas', 'Realza tus pestañas con curvatura y volumen natural; Luce una permanente rejuvenecedora y armoniosa.', 30.00, 3);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `usuarios`
--

CREATE TABLE `usuarios` (
  `id_usuario` int(11) NOT NULL,
  `nombre` varchar(50) NOT NULL,
  `email` varchar(100) NOT NULL,
  `contraseña` varchar(255) NOT NULL,
  `rol` enum('cliente','admin') NOT NULL DEFAULT 'cliente',
  `fecha_registro` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `usuarios`
--

INSERT INTO `usuarios` (`id_usuario`, `nombre`, `email`, `contraseña`, `rol`, `fecha_registro`) VALUES
(1, 'Administrador', 'elegancestudio@gmail.com', '$2y$10$ZRoxi6fC48fcH8ZaU.XMAufBvys9N3pM1MQ1zGUVGaL3xmcwSg7SK', 'admin', '2026-01-25 17:04:56'),
(2, 'Nerea', 'nerea@gmail.com', '$2y$10$k2UYZJMpTDtLoEmS8cfJ..mEol/nA6qItfzMQI5n1uN17sFQMqq2e', 'cliente', '2026-01-25 17:04:56'),
(3, 'Alba', 'alba@gmail.com', '$2y$10$FWqW0CLiIuZ1FWcqaecS0eXMfUrK8WBGLbkeGJODmXwxh7wB0.bf2', 'cliente', '2026-01-25 17:04:56');

--
-- Índices para tablas volcadas
--

--
-- Indices de la tabla `categorias`
--
ALTER TABLE `categorias`
  ADD PRIMARY KEY (`id_categoria`);

--
-- Indices de la tabla `colores`
--
ALTER TABLE `colores`
  ADD PRIMARY KEY (`id_color`);

--
-- Indices de la tabla `comentarios`
--
ALTER TABLE `comentarios`
  ADD PRIMARY KEY (`id_comentario`),
  ADD KEY `id_usuario` (`id_usuario`),
  ADD KEY `id_servicio` (`id_servicio`);

--
-- Indices de la tabla `favoritos_colores`
--
ALTER TABLE `favoritos_colores`
  ADD PRIMARY KEY (`id_fav`),
  ADD KEY `id_usuario` (`id_usuario`),
  ADD KEY `id_color` (`id_color`);

--
-- Indices de la tabla `reservas`
--
ALTER TABLE `reservas`
  ADD PRIMARY KEY (`id_reserva`),
  ADD KEY `id_usuario` (`id_usuario`),
  ADD KEY `id_servicio` (`id_servicio`);

--
-- Indices de la tabla `servicios`
--
ALTER TABLE `servicios`
  ADD PRIMARY KEY (`id_servicio`);

--
-- Indices de la tabla `usuarios`
--
ALTER TABLE `usuarios`
  ADD PRIMARY KEY (`id_usuario`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT de las tablas volcadas
--

--
-- AUTO_INCREMENT de la tabla `categorias`
--
ALTER TABLE `categorias`
  MODIFY `id_categoria` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT de la tabla `colores`
--
ALTER TABLE `colores`
  MODIFY `id_color` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT de la tabla `comentarios`
--
ALTER TABLE `comentarios`
  MODIFY `id_comentario` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT de la tabla `favoritos_colores`
--
ALTER TABLE `favoritos_colores`
  MODIFY `id_fav` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT de la tabla `reservas`
--
ALTER TABLE `reservas`
  MODIFY `id_reserva` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=19;

--
-- AUTO_INCREMENT de la tabla `servicios`
--
ALTER TABLE `servicios`
  MODIFY `id_servicio` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=27;

--
-- AUTO_INCREMENT de la tabla `usuarios`
--
ALTER TABLE `usuarios`
  MODIFY `id_usuario` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=23;

--
-- Restricciones para tablas volcadas
--

--
-- Filtros para la tabla `comentarios`
--
ALTER TABLE `comentarios`
  ADD CONSTRAINT `comentarios_ibfk_1` FOREIGN KEY (`id_usuario`) REFERENCES `usuarios` (`id_usuario`) ON DELETE CASCADE,
  ADD CONSTRAINT `comentarios_ibfk_2` FOREIGN KEY (`id_servicio`) REFERENCES `servicios` (`id_servicio`) ON DELETE CASCADE;

--
-- Filtros para la tabla `favoritos_colores`
--
ALTER TABLE `favoritos_colores`
  ADD CONSTRAINT `favoritos_colores_ibfk_1` FOREIGN KEY (`id_usuario`) REFERENCES `usuarios` (`id_usuario`) ON DELETE CASCADE,
  ADD CONSTRAINT `favoritos_colores_ibfk_2` FOREIGN KEY (`id_color`) REFERENCES `colores` (`id_color`) ON DELETE CASCADE;

--
-- Filtros para la tabla `reservas`
--
ALTER TABLE `reservas`
  ADD CONSTRAINT `reservas_ibfk_1` FOREIGN KEY (`id_usuario`) REFERENCES `usuarios` (`id_usuario`) ON DELETE CASCADE,
  ADD CONSTRAINT `reservas_ibfk_2` FOREIGN KEY (`id_servicio`) REFERENCES `servicios` (`id_servicio`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
