-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Servidor: 127.0.0.1
-- Tiempo de generación: 07-11-2025 a las 21:42:50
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
-- Base de datos: `users`
--

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `login`
--

CREATE TABLE `login` (
  `id` int(11) NOT NULL,
  `usuario` varchar(255) NOT NULL,
  `email` text NOT NULL,
  `password` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `login`
--

INSERT INTO `login` (`id`, `usuario`, `email`, `password`) VALUES
(4, 'Mario Esteban', 'elcrackmario56@gmail.com', '147'),
(5, 'Yael Athizn', 'maeslo_valla2000@hotmail.com', '123'),
(6, 'Imanol', 'rt20100013@upeg.edu.mx', '789'),
(7, 'Juan', 'bago@gmail.com', '456');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `tbldetallesventa`
--

CREATE TABLE `tbldetallesventa` (
  `ID` int(11) NOT NULL,
  `IDVENTA` int(11) NOT NULL,
  `IDPRODUCTO` int(11) NOT NULL,
  `PRECIOUNITARIO` decimal(20,2) NOT NULL,
  `CANTIDAD` int(11) NOT NULL,
  `DESCARGAR` int(1) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `tbldetallesventa`
--

INSERT INTO `tbldetallesventa` (`ID`, `IDVENTA`, `IDPRODUCTO`, `PRECIOUNITARIO`, `CANTIDAD`, `DESCARGAR`) VALUES
(1, 7, 3, 1600.00, 1, 0),
(2, 7, 4, 500.00, 1, 0),
(3, 8, 3, 1600.00, 1, 0),
(4, 8, 4, 500.00, 1, 0),
(5, 8, 2, 800.00, 1, 0),
(6, 10, 2, 800.00, 1, 0),
(7, 10, 4, 500.00, 1, 0),
(8, 11, 2, 800.00, 1, 0),
(9, 11, 4, 500.00, 1, 0),
(10, 12, 2, 800.00, 1, 0),
(11, 12, 4, 500.00, 1, 0),
(12, 13, 2, 800.00, 1, 0),
(13, 13, 4, 500.00, 1, 0),
(14, 14, 2, 800.00, 1, 0),
(15, 14, 4, 500.00, 1, 0),
(16, 15, 2, 800.00, 1, 0),
(17, 15, 4, 500.00, 1, 0),
(18, 16, 2, 800.00, 1, 0),
(19, 16, 4, 500.00, 1, 0),
(20, 17, 2, 800.00, 1, 0),
(21, 17, 4, 500.00, 1, 0),
(22, 18, 2, 800.00, 1, 0),
(23, 18, 4, 500.00, 1, 0),
(24, 19, 2, 800.00, 1, 0),
(25, 19, 4, 500.00, 1, 0),
(26, 20, 2, 800.00, 1, 0),
(27, 20, 4, 500.00, 1, 0),
(28, 21, 1, 1300.00, 1, 0),
(29, 21, 2, 800.00, 1, 0),
(30, 22, 1, 1300.00, 1, 0),
(31, 23, 1, 1300.00, 1, 0),
(32, 24, 2, 800.00, 1, 0),
(33, 25, 2, 800.00, 1, 0),
(34, 26, 2, 800.00, 1, 0),
(35, 27, 2, 800.00, 1, 0);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `tblproductos`
--

CREATE TABLE `tblproductos` (
  `ID` int(11) NOT NULL,
  `Nombre` varchar(255) NOT NULL,
  `Precio` decimal(20,0) NOT NULL,
  `Descripcion` text NOT NULL,
  `Imagen` varchar(500) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `tblproductos`
--

INSERT INTO `tblproductos` (`ID`, `Nombre`, `Precio`, `Descripcion`, `Imagen`) VALUES
(1, 'FC 25', 1300, 'EA Sports FC 25 (también conocido como FC 25) es un videojuego de fútbol, desarrollado por EA, y publicado por EA Sports. Es la segunda entrega de la serie EA Sports FC y la trigésimo segunda si se incluyen las entregas bajo el nombre de EA Sports FIFA, conocido popularmente como FIFA. ', 'https://www.notebookcheck.org/fileadmin/Notebooks/News/_nc4/EA-Sports-FC-25-logo42.jpg'),
(2, 'Resident Evil 4', 800, 'La nueva versión remake del RE 4 original, de la misma forma como ocurrió con el remake de Resident Evil 2 y Resident Evil 3. Fue lanzado el 24 de marzo de 2023 para PlayStation 4, PlayStation 5, Xbox Series X/S y PC a través de Steam.', 'https://sc.filehippo.net/images/t_app-icon-l/p/cc313fc2-9ac2-4601-8337-cf6ad7e4df52/2517692210/resident-evil-4-logo'),
(3, 'Black ops 7', 1600, 'El Multijugador de Black Ops 7 irrumpe desde el principio con 16 emocionantes mapas 6c6 y dos mapas 20c20 en el lanzamiento. Desde las futuristas vistas de Tokio hasta las salvajes tierras heladas de Alaska, cada entorno está repleto de peligro y oportunidades. Domina un arsenal de vanguardia y supera a tus enemigos con un sistema de movimiento omnidireccional de alto nivel.\r\n\r\n', 'https://image.api.playstation.com/vulcan/ap/rnd/202508/2119/0d573ddff80c5ff89bd63651313b74147e110fb62936e452.png'),
(4, 'Halo Reach', 500, 'Halo: Reach es un juego de Disparos en Primera Persona (FPS), desarrollado por Bungie y distribuido por Microsoft Studios. La historia se sitúa en el año 2552, 21 años después de los hechos de Halo Wars, y semanas antes de los eventos ocurridos (y el final en apenas unos segundos) en Halo: Combat Evolved, lo que lo convierte en su precuela directa. El juego fue anunciado en el E3 2009 por Joe Staten y su lanzamiento fue en Septiembre 14 de 2010 exclusivamente para la consola Xbox 360. La fecha originalmente planeada para su lanzamiento fue el 30 de Marzo, pero las programaciones del videojuego fueron las razones del retraso.', 'https://m.media-amazon.com/images/M/MV5BOTVmZGI4Y2QtOTA0Yi00MzU0LWJlNWQtNWQ5MDI1NzdjMDk3XkEyXkFqcGc@._V1_FMjpg_UX1000_.jpg');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `tblventas`
--

CREATE TABLE `tblventas` (
  `ID` int(11) NOT NULL,
  `ClaveTransaccion` varchar(250) NOT NULL,
  `PaypalDatos` text NOT NULL,
  `Fecha` datetime NOT NULL,
  `Correo` varchar(5000) NOT NULL,
  `Total` decimal(60,0) NOT NULL,
  `status` varchar(200) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `tblventas`
--

INSERT INTO `tblventas` (`ID`, `ClaveTransaccion`, `PaypalDatos`, `Fecha`, `Correo`, `Total`, `status`) VALUES
(1, '12345678910', '', '2025-10-30 10:59:52', 'elcrackmario56@gmail.com', 1600, 'pendiente'),
(2, '12345678910', '', '2025-10-30 10:59:52', 'elcrackmario56@gmail.com', 1600, 'pendiente'),
(3, 'nueph7nec3c38iipc44tv3e7c4', '', '2025-10-30 13:48:46', 'elcrackmario56@gmail.com', 1600, 'pendiente'),
(4, 'nueph7nec3c38iipc44tv3e7c4', '', '2025-10-30 14:09:51', 'elcrackmario56@gmail.com', 1600, 'pendiente'),
(5, 'nueph7nec3c38iipc44tv3e7c4', '', '2025-10-30 14:11:18', 'elcrackmario56@gmail.com', 1600, 'pendiente'),
(6, 'nueph7nec3c38iipc44tv3e7c4', '', '2025-10-30 14:15:42', 'elcrackmario56@gmail.com', 2100, 'pendiente'),
(7, 'nueph7nec3c38iipc44tv3e7c4', '', '2025-10-30 14:19:47', 'elcrackmario56@gmail.com', 2100, 'pendiente'),
(8, 'nueph7nec3c38iipc44tv3e7c4', '', '2025-10-30 14:31:10', 'rt20100013@upeg.edu.mx', 2900, 'pendiente'),
(9, 'nueph7nec3c38iipc44tv3e7c4', '', '2025-10-30 15:00:07', 'rt20100013@upeg.edu.mx', 0, 'pendiente'),
(10, 'nueph7nec3c38iipc44tv3e7c4', '', '2025-10-30 16:14:10', 'rt20100013@upeg.edu.mx', 1300, 'pendiente'),
(11, 'nueph7nec3c38iipc44tv3e7c4', '', '2025-10-30 16:46:39', 'rt20100013@upeg.edu.mx', 1300, 'pendiente'),
(12, 'nueph7nec3c38iipc44tv3e7c4', '', '2025-10-30 16:54:51', 'rt20100013@upeg.edu.mx', 1300, 'pendiente'),
(13, 'nueph7nec3c38iipc44tv3e7c4', '', '2025-10-30 18:19:10', 'elcrackmario56@gmail.com', 1300, 'pendiente'),
(14, 'nueph7nec3c38iipc44tv3e7c4', '', '2025-11-03 12:00:58', 'elcrackmario56@gmail.com', 1300, 'pendiente'),
(15, 'nueph7nec3c38iipc44tv3e7c4', '', '2025-11-03 12:01:27', 'elcrackmario56@gmail.com', 1300, 'pendiente'),
(16, 'nueph7nec3c38iipc44tv3e7c4', '', '2025-11-03 14:38:59', 'elcrackmario56@gmail.com', 1300, 'pendiente'),
(17, 'nueph7nec3c38iipc44tv3e7c4', '', '2025-11-03 16:28:48', 'elcrackmario56@gmail.com', 1300, 'pendiente'),
(18, 'nueph7nec3c38iipc44tv3e7c4', '', '2025-11-03 16:33:41', 'elcrackmario56@gmail.com', 1300, 'pendiente'),
(19, 'nueph7nec3c38iipc44tv3e7c4', '', '2025-11-04 09:45:43', 'elcrackmario56@gmail.com', 1300, 'pendiente'),
(20, 'nueph7nec3c38iipc44tv3e7c4', '', '2025-11-04 09:57:48', 'elcrackmario56@gmail.com', 1300, 'pendiente'),
(21, 'bdv6ebdblinm4hspoamb1f3a7u', '', '2025-11-04 14:45:52', 'elcrackmario56@gmail.com', 2100, 'pendiente'),
(22, '62cnohv1mn3uveshrqkbieplpe', '', '2025-11-04 17:03:14', 'elcrackmario56@gmail.com', 1300, 'pendiente'),
(23, '1vkf8g1enmgmnjsjcmtu75l51i', '', '2025-11-04 23:08:56', 'elcrackmario56@gmail.com', 1300, 'pendiente'),
(24, '1vkf8g1enmgmnjsjcmtu75l51i', '', '2025-11-05 12:03:31', 'rt20100013@upeg.edu.mx', 800, 'pendiente'),
(25, '1vkf8g1enmgmnjsjcmtu75l51i', '', '2025-11-05 12:04:43', 'elcrackmario56@gmail.com', 800, 'pendiente'),
(26, '1vkf8g1enmgmnjsjcmtu75l51i', '', '2025-11-05 13:02:55', 'elcrackmario56@gmail.com', 800, 'pendiente'),
(27, '1vkf8g1enmgmnjsjcmtu75l51i', '', '2025-11-05 13:03:36', 'elcrackmario56@gmail.com', 800, 'pendiente');

--
-- Índices para tablas volcadas
--

--
-- Indices de la tabla `login`
--
ALTER TABLE `login`
  ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `tbldetallesventa`
--
ALTER TABLE `tbldetallesventa`
  ADD PRIMARY KEY (`ID`),
  ADD KEY `IDVENTA` (`IDVENTA`),
  ADD KEY `IDPRODUCTO` (`IDPRODUCTO`);

--
-- Indices de la tabla `tblproductos`
--
ALTER TABLE `tblproductos`
  ADD PRIMARY KEY (`ID`);

--
-- Indices de la tabla `tblventas`
--
ALTER TABLE `tblventas`
  ADD PRIMARY KEY (`ID`);

--
-- AUTO_INCREMENT de las tablas volcadas
--

--
-- AUTO_INCREMENT de la tabla `login`
--
ALTER TABLE `login`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT de la tabla `tbldetallesventa`
--
ALTER TABLE `tbldetallesventa`
  MODIFY `ID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=36;

--
-- AUTO_INCREMENT de la tabla `tblproductos`
--
ALTER TABLE `tblproductos`
  MODIFY `ID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT de la tabla `tblventas`
--
ALTER TABLE `tblventas`
  MODIFY `ID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=28;

--
-- Restricciones para tablas volcadas
--

--
-- Filtros para la tabla `tbldetallesventa`
--
ALTER TABLE `tbldetallesventa`
  ADD CONSTRAINT `tbldetallesventa_ibfk_1` FOREIGN KEY (`IDVENTA`) REFERENCES `tblventas` (`ID`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `tbldetallesventa_ibfk_2` FOREIGN KEY (`IDPRODUCTO`) REFERENCES `tblproductos` (`ID`) ON DELETE CASCADE ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
