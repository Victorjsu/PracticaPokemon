-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Servidor: 127.0.0.1
-- Tiempo de generación: 09-11-2026 a las 20:30:00
-- Versión del servidor: 10.4.32-MariaDB
-- Versión de PHP: 8.0.30

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Base de datos: `pokemon`
--

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `carta`
--

CREATE TABLE `carta` (
  `id_carta` int(11) NOT NULL,
  `nombre` varchar(100) NOT NULL,
  `descripcion` varchar(500) NOT NULL,
  `tipo` varchar(30) NOT NULL,
  `generacion` int(11) NOT NULL,
  `id_user` int(11) NOT NULL,
  `imagen` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_spanish_ci;

--
-- Volcado de datos para la tabla `carta`
--

INSERT INTO `carta` (`id_carta`, `nombre`, `descripcion`, `tipo`, `generacion`, `id_user`, `imagen`) VALUES
(7, 'Pikachu', 'Pikachu es una criatura de Pokémon con aspecto de pequeño roedor y cuerpo cubierto de pelaje amarillo.', 'rayo', 1, 2, '../img/6af08e914e253.jpg'),
(8, 'Arcanine', 'Arcanine es un conocido Pokémon de tipo Fuego introducido en la primera generación, que evoluciona de Growlithe al exponerlo a una Piedra Fuego', 'fuego', 1, 3, '../img/6af21cb090bbf.jpg'),
(9, 'Donphan', 'Se le clasifica como el Pokémon Coraza debido a la armadura rocosa y dura que recorre su espalda y su trompa.', 'tierra', 2, 3, '../img/6af21d3342b2e.jpg'),
(10, 'Pikachu', 'Pikachu es un Pokémon de tipo Eléctrico introducido en la primera generación. Es el ícono global y la mascota oficial de la franquicia Pokémon. ', 'rayo', 1, 3, '../img/6af21da3e2f7f.jpg'),
(11, 'Articuno del Team Rocket', 'Es capaz de congelar la humedad del aire con el batir de sus alas, provocando fuertes ventiscas a su paso.', 'agua', 1, 3, '../img/6af21ec336c25.jpg');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `noticia`
--

CREATE TABLE `noticia` (
  `id_noticia` int(11) NOT NULL,
  `titulo` varchar(50) NOT NULL,
  `texto` varchar(500) NOT NULL,
  `tipo` varchar(30) NOT NULL,
  `fecha` datetime NOT NULL DEFAULT current_timestamp(),
  `id_user` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_spanish_ci;

--
-- Volcado de datos para la tabla `noticia`
--

INSERT INTO `noticia` (`id_noticia`, `titulo`, `texto`, `tipo`, `fecha`, `id_user`) VALUES
(2, '¡Nuevos eventos llegan al mundo Pokémon!', 'Descubre los próximos eventos y prepárate para disfrutar de nuevas aventuras junto a tus Pokémon favoritos.\r\n\r\n', 'Evento', '2026-11-04 21:46:28', 3),
(3, 'Comparte tu pasión por Pokémon', 'La comunidad crece cuando compartimos nuestras colecciones y disfrutamos juntos de esta afición.', 'Comunidad', '2026-11-09 18:03:57', 3),
(4, 'Consejos para organizar tu colección de cartas', 'Ordena tus cartas, descubre cuáles tienes y mantén tu colección organizada desde PokéPortal.', 'Cartas', '2026-11-09 18:03:57', 3);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `usuario`
--

CREATE TABLE `usuario` (
  `id_user` int(11) NOT NULL,
  `nombre` varchar(100) NOT NULL,
  `apellidos` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `nombre_user` varchar(30) NOT NULL,
  `email` varchar(255) NOT NULL,
  `rol` int(11) NOT NULL,
  `bloqueado` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_spanish_ci;

--
-- Volcado de datos para la tabla `usuario`
--

INSERT INTO `usuario` (`id_user`, `nombre`, `apellidos`, `password`, `nombre_user`, `email`, `rol`, `bloqueado`) VALUES
(1, 'Javier', 'Garcia', '1234', 'Elpuche', 'javier@gmail.com', 0, 1),
(2, 'Diego', 'Gregorio', '1234', 'digo777', 'diego@gmail.com', 0, 0),
(3, 'Victor', 'Cedeño', '1234', 'victorjsu', 'victor@gmail.com', 1, 0),
(14, 'Lucia', 'Catalana', '1234', 'lucy', 'lucia@gmail.com', 0, 0);

--
-- Índices para tablas volcadas
--

--
-- Indices de la tabla `carta`
--
ALTER TABLE `carta`
  ADD PRIMARY KEY (`id_carta`),
  ADD KEY `id_user` (`id_user`);

--
-- Indices de la tabla `noticia`
--
ALTER TABLE `noticia`
  ADD PRIMARY KEY (`id_noticia`),
  ADD KEY `id_user` (`id_user`);

--
-- Indices de la tabla `usuario`
--
ALTER TABLE `usuario`
  ADD PRIMARY KEY (`id_user`),
  ADD UNIQUE KEY `nombre_user` (`nombre_user`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT de las tablas volcadas
--

--
-- AUTO_INCREMENT de la tabla `carta`
--
ALTER TABLE `carta`
  MODIFY `id_carta` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT de la tabla `noticia`
--
ALTER TABLE `noticia`
  MODIFY `id_noticia` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT de la tabla `usuario`
--
ALTER TABLE `usuario`
  MODIFY `id_user` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- Restricciones para tablas volcadas
--

--
-- Filtros para la tabla `carta`
--
ALTER TABLE `carta`
  ADD CONSTRAINT `carta_ibfk_1` FOREIGN KEY (`id_user`) REFERENCES `usuario` (`id_user`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Filtros para la tabla `noticia`
--
ALTER TABLE `noticia`
  ADD CONSTRAINT `noticia_ibfk_1` FOREIGN KEY (`id_user`) REFERENCES `usuario` (`id_user`) ON DELETE CASCADE ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
