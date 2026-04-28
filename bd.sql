-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Servidor: localhost:3306
-- Tiempo de generación: 28-04-2026 a las 09:48:25
-- Versión del servidor: 10.6.20-MariaDB-cll-lve
-- Versión de PHP: 8.1.34

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Base de datos: `ywftzdct_retail`
--

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `CategoriaProducto`
--

CREATE TABLE `CategoriaProducto` (
  `IdCategoria` int(11) NOT NULL,
  `NombreCategoria` varchar(100) NOT NULL,
  `DescripcionCategoria` varchar(200) NOT NULL
) ENGINE=MyISAM DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `Clientes`
--

CREATE TABLE `Clientes` (
  `contador` int(11) NOT NULL,
  `Identidad` varchar(100) NOT NULL,
  `NombreCliente` varchar(100) NOT NULL,
  `Departamento` varchar(100) NOT NULL,
  `Municipio` varchar(100) NOT NULL,
  `Direccion` varchar(100) NOT NULL,
  `Telefono` varchar(25) NOT NULL,
  `Email` varchar(150) NOT NULL,
  `FechaRegistro` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=MyISAM DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Volcado de datos para la tabla `Clientes`
--

INSERT INTO `Clientes` (`contador`, `Identidad`, `NombreCliente`, `Departamento`, `Municipio`, `Direccion`, `Telefono`, `Email`, `FechaRegistro`) VALUES
(1, '0808191919191555', 'david', '', '', '', '444444', '', '2025-07-24 04:47:48'),
(2, '0801198709601', 'david', '', '', '', '444444', '', '2025-08-05 15:59:41'),
(3, '0801198709601', 'david', '', '', '', '444444', '', '2025-08-05 16:02:51'),
(4, '0808191919191911', 'david', '', '', '', '444444', '', '2026-01-19 16:21:14'),
(5, '0808191919191911', 'david', '', '', '', '444444', '', '2026-01-19 16:22:45'),
(6, '0808191919191911', 'david', '', '', '', '444444', '', '2026-01-19 16:25:15'),
(7, '0808191919191911', 'david', '', '', '', '444444', '', '2026-01-19 16:28:14'),
(8, '080819191919190', 'david', '', '', '', '33661295', '', '2026-01-19 16:40:15'),
(9, '080819191', 'Nombre envia', '', '', '', '444444', '', '2026-01-28 17:36:03'),
(10, '0000000000000', 'ELSA MOLINA', '', '', '', '97071605', '', '2026-02-02 22:47:16'),
(11, '00000000000001', 'JOHIS ROBLES', '', '', '', '8858-7535', '', '2026-02-03 20:14:10'),
(12, '00000000000002', 'KAREN LOPEZ', '', '', '', '96205981', '', '2026-02-03 20:18:08'),
(13, '00000000000003', 'IVONNE RAMOS', '', '', '', '9707-5444', '', '2026-02-03 22:45:22'),
(14, '00000000000004', 'KEYDI AGUSTIN', '', '', '', '3344-8406', '', '2026-02-03 23:26:08'),
(15, '00000000000005', 'ERICA MIRANDA', '', '', '', '9775-1590', '', '2026-02-03 23:34:09'),
(16, '00000000000006', 'NOE BANEGAS', '', '', '', '9556-7348', '', '2026-02-03 23:56:04'),
(17, '0107199600979', 'ANA DISCUA', '', '', '', '33552878', '', '2026-02-25 02:45:46'),
(18, '0801198610954', 'Brenda Delarca', '', '', '', '99043492', '', '2026-02-25 02:50:07'),
(19, '0801200314432', 'XENIA ULLOA', '', '', '', '89191738', '', '2026-02-25 02:55:49'),
(20, '0801200314432', 'XENIA ULLOA', '', '', '', '89191738', '', '2026-02-25 02:55:49'),
(21, '0502199502891', 'DAMARIS JUAREZ', '', '', '', '96317643', '', '2026-02-25 20:00:16'),
(22, '0000000000002', 'MELISSA TABORA', '', '', '', '98506062', '', '2026-02-25 20:15:39'),
(23, '0503199300860', 'ALEJANDRA SALAVARRIA', '', '', '', '31749623', '', '2026-02-25 20:19:29'),
(24, '0501195302874', 'YOLANDA VILLATORO', '', '', '', '95428855', '', '2026-02-25 20:27:54'),
(25, '0000000000003', 'LORENA ROMERO', '', '', '', '98727900', '', '2026-02-25 20:35:16'),
(26, '0502199402770', 'CESIA FUENTES', '', '', '', '88157200', '', '2026-02-25 20:40:49'),
(27, '0306198700704', 'ISABEL VASQUEZ', '', '', '', '93453552', '', '2026-02-25 20:43:52'),
(28, '00000000000008', 'HEMIS BARAHONA', '', '', '', '93698704', '', '2026-02-25 20:45:54'),
(29, '1803197900196', 'BLANCA AMAYA', '', '', '', '95878702', '', '2026-02-25 20:47:53'),
(30, '00000000000009', 'BADER ACOSTA', '', '', '', '9629-8439', '', '2026-02-25 20:53:07'),
(31, '1201198900114', 'DELMIS VASQUEZ', '', '', '', '99254406', '', '2026-02-25 21:01:01'),
(32, '0202199300343', 'EUGENIA SANCHEZ', '', '', '', '9684-8929', '', '2026-02-25 21:10:39'),
(33, '0101198805601', 'RUTH TORRES', '', '', '', '32699046', '', '2026-02-25 21:15:16'),
(34, '00000000000010', 'ERIKA RODRIGUEZ', '', '', '', '9648-5385', '', '2026-02-25 21:16:15'),
(35, '0801199009095', 'MARIANELA GONZALES', '', '', '', '9500-0893', '', '2026-02-25 21:19:32'),
(36, '0501200001737', 'EIMY FUENTES', '', '', '', '98108145', '', '2026-02-25 21:22:15'),
(37, '040120070744', 'FABIOLA PINEDA', '', '', '', '9641-5432', '', '2026-02-25 21:25:02'),
(38, '0501199405288', 'VICENTE AMAYA', '', '', '', '96670379', '', '2026-02-25 21:26:18'),
(39, '0301200001254', 'SEYDI HERNANDEZ', '', '', '', '97987202', '', '2026-02-25 21:30:12'),
(40, '0000000000004', 'LIXY CHAVARRIA', '', '', '', '99468951', '', '2026-02-25 21:41:22'),
(41, '0208197401002', 'AZIZA LOPEZ', '', '', '', '97474606', '', '2026-02-25 21:52:00'),
(42, '0801198008578', 'ANA RAUDALES', '', '', '', '87586842', '', '2026-02-25 22:01:32'),
(43, '0501202115888', 'ABIGAIL ULLOA', '', '', '', '97769964', '', '2026-02-25 22:06:33'),
(44, '00000000000011', 'SILVIA GARCIA', '', '', '', '9588-8193', '', '2026-02-25 22:13:27'),
(45, '0000000000005', 'LESLY CABALLERO', '', '', '', '99192486', '', '2026-02-25 22:15:44'),
(46, '505730612', 'LIDIA PAVON', '', '', '', '+1 786 262 1676', '', '2026-02-25 22:17:48'),
(47, '1622199700419', 'MARCIO GARCIA', '', '', '', '9541-0835', '', '2026-02-25 22:22:37'),
(48, '0000000000006', 'ABEL PEÑA', '', '', '', '93985696', '', '2026-02-25 22:23:41'),
(49, '0101196901670', 'ILSE SAYBE', '', '', '', '96502517', '', '2026-02-25 22:28:04'),
(50, '0801198600346', 'GUSTAVO CHAVEZ ', '', '', '', '88456129', '', '2026-02-25 22:29:06'),
(51, '0507 2003 00407', 'DANELIA HERNANDEZ', '', '', '', '9330-3917', '', '2026-02-25 22:33:04'),
(52, '000000000000012', 'SALVADORA PORTILLO', '', '', '', '9248-7026', '', '2026-02-25 22:36:32'),
(53, '0000000000012', 'CARMEN HERNANDEZ', '', '', '', '9892 1492', '', '2026-02-25 22:42:00'),
(54, '0708 1995 00261', 'CESAR CARBAJAL', '', '', '', '8768-4726', '', '2026-02-25 22:48:17'),
(55, '1703198800198', 'MARIA RIVAS', '', '', '', '88361348', '', '2026-02-25 22:49:01'),
(56, '0101196401929', 'MARIA RODRIGUEZ', '', '', '', '99949546', '', '2026-02-25 22:56:00'),
(57, '0801199215841', 'ANA GONZALEZ', '', '', '', '94557970', '', '2026-02-25 23:38:08'),
(58, '0801197703798', 'GLENDA RIVERA', '', '', '', '96557071', '', '2026-02-25 23:43:27'),
(59, '0304198700219', 'BELSY GONZALEZ', '', '', '', '33473907', '', '2026-02-25 23:49:59'),
(60, '1810198100420', 'NERY PINEDA', '', '', '', '88166806', '', '2026-02-25 23:53:34'),
(61, '0501199411535', 'ELIZABETH ERAZO', '', '', '', '92971164', '', '2026-02-26 00:02:00'),
(62, '0801197501992', 'SUYAPA NUÑEZ', '', '', '', '92712205', '', '2026-02-26 15:35:19'),
(63, '0000000000007', 'CARMEN ALMENDARES', '', '', '', '99879115', '', '2026-02-26 15:40:55'),
(64, '1009197700122', 'ANASTACIA LOPEZ', '', '', '', '95946448', '', '2026-02-26 15:58:19'),
(65, '0501199813959', 'LARISA VASQUEZ', '', '', '', '99460481', '', '2026-02-26 16:02:02'),
(66, '0508198400006', 'GLADYS GONZALEZ', '', '', '', '97425328', '', '2026-02-26 16:08:54'),
(67, '1501999704172', 'OSCAR GALVEZ', '', '', '', '97928105', '', '2026-02-26 16:12:08'),
(68, '0506198902761', 'LIDIA BARDALES', '', '', '', '96096638', '', '2026-02-26 16:15:48'),
(69, '0506196700324', 'LUCIA SOLORZANO', '', '', '', '97429817', '', '2026-02-26 16:20:07'),
(70, '0611199800435', 'NIDIA FUNES', '', '', '', '89567550', '', '2026-02-26 16:24:40'),
(71, '0703199303787', 'BANI BODDEN', '', '', '', '88644737', '', '2026-02-26 16:34:05'),
(72, '0301199502251', 'ANDREA BANEGAS', '', '', '', '96986993', '', '2026-02-26 16:41:51'),
(73, '1613200100971', 'YESSICA HERNANDEZ', '', '', '', '96182969', '', '2026-02-26 16:47:24'),
(74, '1806199300132', 'JACKELINE ALVARADO', '', '', '', '95112096', '', '2026-02-27 20:28:33'),
(75, '0511199901266', 'ERIKA LARA', '', '', '', '96180712', '', '2026-02-27 20:43:49'),
(76, '0417196500035', 'AMANDA LOPEZ', '', '', '', '92919685', '', '2026-02-27 20:50:59'),
(77, '0501198905035', 'MARYOLIN HERNANDEZ', '', '', '', '97291652', '', '2026-02-27 20:53:17'),
(78, '1401197000375', 'ANA VASQUEZ', '', '', '', '98309553', '', '2026-02-27 20:58:17'),
(79, '000000000000013', 'ANA JUAREZ', '', '', '', '95487959', '', '2026-02-27 21:19:43'),
(80, '0801197205016', 'ROSA REYES', '', '', '', '8808-9462', '', '2026-02-27 21:22:58'),
(81, '0801198308410', 'FANNY ALVARADO', '', '', '', '88445388', '', '2026-02-27 21:26:16'),
(82, '0501197905698', 'LUIS MACHADO', '', '', '', '9450-3304', '', '2026-02-27 21:28:55'),
(83, '0509199800548', 'DEGNI OVIEDO', '', '', '', '96235986', '', '2026-03-05 23:43:05'),
(84, '0509199800546', 'DEGNI ALVARADO', '', '', '', '96235787', '', '2026-04-07 19:32:50'),
(85, '1101196300023', 'NOLA RODRIGUEZ', '', '', '', '88502352', '', '2026-04-07 19:36:19'),
(86, '0601199205028', 'NANCY CAROLINA MARTINEZ', '', '', '', '98085173', '', '2026-04-07 19:39:16'),
(87, '1801198800664', 'ALEJANDRA GEORGE', '', '', '', '96911149', '', '2026-04-07 21:04:08'),
(88, '1804 1976 028000', 'LOURDES AVILA', '', '', '', '94134969', '', '2026-04-10 21:48:07'),
(89, '1304 1976 03000', 'ISELA IZAGUIRRE', '', '', '', '94134969', '', '2026-04-10 21:57:30'),
(90, '0402 1968 00228', 'NORMA CASTRO', '', '', '', '92066948', '', '2026-04-10 22:10:27');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `clientes`
--

CREATE TABLE `clientes` (
  `contador` int(11) NOT NULL,
  `identidad` varchar(30) NOT NULL,
  `PrimerNombre` varchar(60) NOT NULL,
  `Apellido` varchar(60) NOT NULL,
  `Telefono` varchar(10) NOT NULL,
  `Sexo` varchar(10) NOT NULL,
  `fechanacimiento` date NOT NULL,
  `Email` varchar(60) NOT NULL,
  `depto` varchar(200) NOT NULL,
  `Ciudad` varchar(60) NOT NULL,
  `Direccion` varchar(300) NOT NULL,
  `perfil` varchar(60) NOT NULL,
  `casillero` varchar(60) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_spanish2_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `envios`
--

CREATE TABLE `envios` (
  `contador` int(7) NOT NULL,
  `CodigoRetail` varchar(20) NOT NULL,
  `CodigoMaestro` varchar(20) NOT NULL,
  `NueroGuia` varchar(30) NOT NULL,
  `TotalLibras` decimal(7,2) NOT NULL,
  `RangoPeso` varchar(15) NOT NULL,
  `MontoLbs` double(7,2) NOT NULL,
  `TotalMonto` decimal(7,2) NOT NULL,
  `OperadorLogistico` varchar(15) NOT NULL,
  `MetodoPago` varchar(15) NOT NULL,
  `Banco` varchar(12) NOT NULL,
  `DescripcionProducto` varchar(600) NOT NULL,
  `DepartamentoEnvio` varchar(200) NOT NULL,
  `MunicipioDestino` varchar(200) NOT NULL,
  `IdentidadEnvia` varchar(15) NOT NULL,
  `NombreEnvia` varchar(200) NOT NULL,
  `CelularEnvia` varchar(15) NOT NULL,
  `NombreRecibe` varchar(200) NOT NULL,
  `CelularRecibe` varchar(15) NOT NULL,
  `DireccionDestino` varchar(600) NOT NULL,
  `TipoCliente` varchar(30) NOT NULL,
  `Cliente` varchar(10) NOT NULL,
  `NombrePromocion` varchar(60) NOT NULL,
  `PorcenPromocion` decimal(10,0) NOT NULL,
  `SaldoConDespuesto` decimal(10,2) NOT NULL,
  `FechaRegistro` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `Estado` int(7) NOT NULL
) ENGINE=MyISAM DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Volcado de datos para la tabla `envios`
--

INSERT INTO `envios` (`contador`, `CodigoRetail`, `CodigoMaestro`, `NueroGuia`, `TotalLibras`, `RangoPeso`, `MontoLbs`, `TotalMonto`, `OperadorLogistico`, `MetodoPago`, `Banco`, `DescripcionProducto`, `DepartamentoEnvio`, `MunicipioDestino`, `IdentidadEnvia`, `NombreEnvia`, `CelularEnvia`, `NombreRecibe`, `CelularRecibe`, `DireccionDestino`, `TipoCliente`, `Cliente`, `NombrePromocion`, `PorcenPromocion`, `SaldoConDespuesto`, `FechaRegistro`, `Estado`) VALUES
(18, 'RP04256', '', '20260203-YT', 2.00, '', 1255.00, 2510.00, 'PGHN', 'Efectivo', '', 'MEDICAMENTOS/DULCES', 'Francisco Morazan', 'TEGUCIGALPA', '00000000000005', 'CARLOS MUNGUIA', '3145-8066', 'LIDIA MEJIA', '904 4447861', '4614 Putnam Ave Jacksonville FL 32107', 'Cliente existente', 'Estandar', '', 0, 0.00, '2026-02-03 23:51:47', 1),
(17, 'RP04256', '', '20260203-8Z', 5.00, '', 690.00, 3450.00, 'PGHN', 'Transferencia', 'Atlántida', 'CAFE/PAN/CHURROS/MEDICAMENTOS\r\n(PROMOCION DE ENVIAR 10LBS Y CANCELAR 5LBS)', 'Copan', 'SANTA ROSA DE COPAN', '00000000000005', 'ERICA MIRANDA', '9775-1590', 'MAIVEL BENITEZ', '8393136495', '933 JACKSON AVE COLUMBIA SUR CAROLINA 29203', 'Cliente nuevo', 'Estandar', '', 0, 0.00, '2026-02-03 23:34:09', 1),
(16, 'RP04256', '', '20260203-ER', 21.00, '', 410.14, 8613.00, 'PGHN', 'Deposito', 'Occidente', 'PAN/ROPA/CAFE/CHURROS/DULCES', 'Santa Barbara', 'SINUAPA', '00000000000004', 'KEYDI AGUSTIN', '3344-8406', 'LUIS AMAYA', '+1 602 617-5600', '1021 E Scott Ave Gilbert Phoenix/Arizona ', 'Cliente nuevo', 'Express', '', 0, 0.00, '2026-02-03 23:26:08', 1),
(6, 'RP14432', '', '20260202-1T', 5.00, '', 1015.20, 5076.00, 'PGHN', 'Transferencia', 'Occidente', 'PAN DE CASA ', 'Intibuca', 'LA ESPERANZA', '0000000000000', 'ELSA MOLINA', '97071605', 'JUAN SANCHEZ', '19015671734', '1212 OLD SAMARIA RD CLANTON AL 35045 USA', 'Cliente nuevo', 'Express', '', 0, 0.00, '2026-02-02 22:47:16', 1),
(14, 'RP04256', '', '20260203-EA', 5.00, '', 690.00, 3450.00, 'PGHN', 'Deposito', 'Ficohsa', 'ROPA/QUESO/MEDICAMENTOS/CAFE \r\n(PROMOCION APLICADA DE ENVIAR 10LBS Y CANCELAR 5LBS)', 'Francisco Morazan', 'TEGUCIGALPA', '00000000000002', 'KAREN LOPEZ', '96205981', 'FREDY ESPINOZA', '512 993 4835', '6200 LOYOLA APT 231 AUSTIN,TEXAS 78724', 'Cliente existente', 'Estandar', '', 0, 0.00, '2026-02-03 22:42:08', 1),
(15, 'RP04256', '', '20260203-OC', 2.00, '', 1255.00, 2510.00, 'PGHN', 'Transferencia', 'Banpais', 'LENTES', 'Cortes', 'SAN PEDRO SULA', '00000000000003', 'IVONNE RAMOS', '9707-5444', 'ILANA ACIEGO', '2', '253 HUDSON AVENUE. HAMILTON,OHIO 45011', 'Cliente nuevo', 'Estandar', '', 0, 0.00, '2026-02-03 22:45:22', 1),
(11, 'RP04256', '', '20260203-HR', 11.00, '', 297.00, 3267.00, 'PGHN', 'Transferencia', 'BAC', 'CAFE/SHAMPOO/ROPA/ACCESORIOS', 'Cortes', 'SAN PEDRO SULA', '00000000000001', 'JOHIS ROBLES', '8858-7535', 'ANA ROBLES', '0000000000001', 'Hialeah,FL,United States', 'Cliente nuevo', 'Estandar', '', 0, 0.00, '2026-02-03 20:14:10', 1),
(19, 'RP04256', '', '20260203-P0', 2.00, '', 1255.00, 2510.00, 'PGHN', 'Transferencia', 'Banpais', 'CAMISAS/MEDICAMENTOS', 'Cortes', 'SAN PEDRO SULA', '00000000000006', 'NOE BANEGAS', '9556-7348', 'BRAYAN BANEGAS', '405 638-1119', '304 NW 84th St, Oklahoma City, OK Código postal 73114\r\n', 'Cliente nuevo', 'Estandar', '', 0, 0.00, '2026-02-03 23:56:04', 1),
(20, 'RP14432', '', '20260225-NS', 14.00, '', 497.57, 6966.00, 'PGHN', 'Transferencia', 'Atlántida', 'PAN DE CASA, MED, TE PROMOCION EXPRESS FEBRERO 2026', 'Atlantida', 'ARIZONA', '0107199600979', 'ANA DISCUA', '33552878', 'ALBA MEJIA', '1 225 515 9419', '11636 CATALPA ST BATON ROUGE LA 70815 EE.UU', 'Cliente nuevo', 'Express', '', 0, 0.00, '2026-02-25 02:45:46', 1),
(21, 'RP14432', '', '20260225-NL', 6.00, '', 589.67, 3538.00, 'PGHN', 'Transferencia', 'Atlántida', 'CHURROS MED DULCES PROMOCION FEBRERO 2026 ECONOMYBOX', 'Francisco Morazan', 'DISTRITO CENTRAL', '0801198610954', 'Brenda Delarca', '99043492', 'JAVIER RAMOS', '1 703 627 5734', '5404 1ST ST NE WASHINGTON DC EE.66', 'Cliente nuevo', 'Estandar', '', 0, 0.00, '2026-02-25 02:50:07', 1),
(22, 'RP14432', '', '20260225-7F', 11.00, '', 297.00, 3267.00, 'PGHN', 'Transferencia', 'Occidente', 'MED TAJADAS ROSQUILLAS', 'Francisco Morazan', 'DISTRITO CENTRAL', '0801200314432', 'XENIA ULLOA', '89191738', 'ANGELA GALLO', '1 912 675 2223', '9717 SALT LAKE AVE APT C SOUTH GATE CA 90280 EE.UU', 'Cliente nuevo', 'Estandar', '', 0, 0.00, '2026-02-25 02:55:49', 1),
(23, 'RP14432', '', '20260225-7F', 11.00, '', 297.00, 3267.00, 'PGHN', 'Transferencia', 'Occidente', 'MED TAJADAS ROSQUILLAS', 'Francisco Morazan', 'DISTRITO CENTRAL', '0801200314432', 'XENIA ULLOA', '89191738', 'ANGELA GALLO', '1 912 675 2223', '9717 SALT LAKE AVE APT C SOUTH GATE CA 90280 EE.UU', 'Cliente nuevo', 'Estandar', '', 0, 0.00, '2026-02-25 02:55:49', 1),
(24, 'RP14432', '', '20260225-AC', 13.00, '', 297.00, 3861.00, 'PGHN', 'Transferencia', 'Atlántida', 'ROPA ROSQUILLAS PINOL', 'Cortes', 'DISTRITO CENTRAL', '0502199502891', 'DAMARIS JUAREZ', '96317643', 'ERICK SORTO', '1 561 779 1444', '1000 NE 214TH ST MIAMI FL 33179 EE.UU', 'Cliente nuevo', 'Estandar', '', 0, 0.00, '2026-02-25 20:00:16', 1),
(25, 'RP14432', '', '20260225-IN', 10.00, '', 442.00, 4420.00, 'PGHN', 'Transferencia', 'Occidente', 'CAFE CHURROS DULCES PROMOCION PAGA 5X10', 'Cortes', 'DISTRITO CENTRAL', '0000000000002', 'MELISSA TABORA', '98506062', 'DELMY TABORA', '1 609 638 3651', '50 STEINERT AVE HAMILTON TOWNSHIP NJ 08619 EE.UU', 'Cliente nuevo', 'Estandar', '', 0, 0.00, '2026-02-25 20:15:39', 1),
(26, 'RP14432', '', '20260225-67', 10.00, '', 442.00, 4420.00, 'PGHN', 'Transferencia', 'Occidente', 'MED ROPA CHURROS DULCES PROMOCION 5X10', 'Cortes', 'SAN PEDRO SULA', '0503199300860', 'ALEJANDRA SALAVARRIA', '31749623', 'SANTOS SALAVARRIA', '1 603 404 3496', '351 LAKE AVE APT 2 MANCHESTER NH 03103 EE.UU ', 'Cliente nuevo', 'Estandar', '', 0, 0.00, '2026-02-25 20:19:29', 1),
(27, 'RP14432', '', '20260225-54', 11.00, '', 297.00, 3267.00, 'PGHN', 'Deposito', 'Banpais', 'MED PANES ROPA ACCESORIO DULCES JUGUETES ', 'Cortes', 'CHAMELECON', '0501195302874', 'YOLANDA VILLATORO', '95428855', 'KEILY VALLADARES', '1 678 357 2131', '9525 KILPATRICK AVE OAK LAWN IL 60453 EE.UU ', 'Cliente nuevo', 'Estandar', '', 0, 0.00, '2026-02-25 20:27:54', 1),
(28, 'RP14432', '', '20260225-Y3', 10.00, '', 442.00, 4420.00, 'PGHN', 'Deposito', 'BAC', 'CAFE CHURROS PINOL DULCES PROMOCION 5X10', 'Comayagua', 'SIGUATEPEQUE', '0000000000003', 'LORENA ROMERO', '98727900', 'JAVIER OSEGUERA', '1 214 282 8942', '2101 N HASKELL AVE EDIFICIO 2 APT 2305 CODE 0217# DALLAS TX EE.UU ', 'Cliente nuevo', 'Estandar', '', 0, 0.00, '2026-02-25 20:35:16', 1),
(29, 'RP04256', '', '20260225-H1', 5.00, '', 690.00, 3450.00, 'PGHN', 'Deposito', 'Ficohsa', 'PROMOCION ENVIAR 10 LIBRAS CANCELAR 5 LIBRAS \r\nMEDICAMENTOS/CAFE', 'Cortes', 'CHOLOMA', '0502199402770', 'CESIA FUENTES', '88157200', 'CARLOS FUENTES', '512 979 0901', '5901 E Stassney Ln Austin Texas Apar 202 78744', 'Cliente nuevo', 'Estandar', '', 0, 0.00, '2026-02-25 20:40:49', 1),
(30, 'RP14432', '', '20260225-XD', 32.00, '', 243.00, 7776.00, 'PGHN', 'Transferencia', 'Banpais', 'PANES CAFE PINOL GORRA BATANA ', 'Comayagua', 'COMAYAGUA', '0306198700704', 'ISABEL VASQUEZ', '93453552', 'IDANIA VASQUEZ', '1 225 317 4063', '5308 STANLEY AVE FORTH WORTH TX 76115 EE.UU', 'Cliente nuevo', 'Estandar', '', 0, 0.00, '2026-02-25 20:43:52', 1),
(31, 'RP04256', '', '20260225-5L', 16.00, '', 283.50, 4536.00, 'PGHN', 'Deposito', 'Ficohsa', 'PAN/CAFE/DULCES', 'Francisco Morazan', 'TEGUCIGALPA', '00000000000008', 'HEMIS BARAHONA', '93698704', 'WENDY BARAHONA', '0000000000002', '816 Windstream Way Unidad D Edgewood MD 21040 UNIDAD D ', 'Cliente nuevo', 'Estandar', '', 0, 0.00, '2026-02-25 20:45:54', 1),
(32, 'RP14432', '', '20260225-IF', 16.00, '', 283.50, 4536.00, 'PGHN', 'Deposito', 'Occidente', 'PANES MED DULCES CHURROS', 'Yoro', 'EL NEGRITO', '1803197900196', 'BLANCA AMAYA', '95878702', 'JOSUE HENRIQUEZ', '1 769 232 2526', '3356 FLEETWOOD DR JACKSON MS 39212 EE.UU', 'Cliente nuevo', 'Estandar', '', 0, 0.00, '2026-02-25 20:47:53', 1),
(33, 'RP04256', '', '20260225-DD', 5.00, '', 690.00, 3450.00, 'PGHN', 'Transferencia', 'Atlántida', 'PROMOCION DE ENVIAR 10 LBS Y CANCELAR 5 LIBRAS\r\nADORNOS/LIBROS', 'Cortes', 'CHOLOMA', '00000000000009', 'BADER ACOSTA', '9629-8439', 'MADHYA HUSTA', '+1 786447 8980', '4224 Harbour Island Dr Jacksonville FL 32225', 'Cliente nuevo', 'Estandar', '', 0, 0.00, '2026-02-25 20:53:07', 1),
(34, 'RP14432', '', '20260225-15', 4.00, '', 718.00, 2872.00, 'PGHN', 'Deposito', 'Atlántida', 'CHURROS MED DULCES ', 'La Paz', 'AJUTERIQUE', '1201198900114', 'DELMIS VASQUEZ', '99254406', 'CHASITY BONIN', '1 205 445 4489', '190 Co Rd 111 MONTEVALLO AL 35115 EE.UU', 'Cliente nuevo', 'Estandar', '', 0, 0.00, '2026-02-25 21:01:01', 1),
(35, 'RP04256', '', '20260225-CG', 7.00, '', 790.71, 5534.97, 'PGHN', 'Transferencia', 'Ficohsa', 'PROMOCION DE ENVIAR 14 LIBRAS Y CANCELAR 7 LIBRAS\r\nQUESO/PAN/CAMISAS', 'Cortes', 'SAN PEDRO SULA', '0202199300343', 'EUGENIA SANCHEZ', '9684-8929', 'ALEJANDRINA SANCHEZ', '+1 803 677 6933', '940 Buffalo Creek Rd Kershaw SC 29067', 'Cliente nuevo', 'Express', '', 0, 0.00, '2026-02-25 21:10:39', 1),
(36, 'RP14432', '', '20260225-I5', 12.00, '', 297.00, 3564.00, 'PGHN', 'Transferencia', 'BAC', 'ROSQUILLAS MED PANES TOSTACAS', 'Atlantida', 'LA CEIBA', '0101198805601', 'RUTH TORRES', '32699046', 'ANGY TORRES', '1 346 446 2546', '9502 WILLOW CROSSING DR HOUSTON TX 77064 EE.UU', 'Cliente nuevo', 'Estandar', '', 0, 0.00, '2026-02-25 21:15:16', 1),
(37, 'RP04256', '', '20260225-J8', 11.00, '', 297.00, 3267.00, 'PGHN', 'Deposito', 'Ficohsa', 'MEDICAMENTOS/PAN', 'Cortes', 'SAN PEDRO SULA', '00000000000010', 'ERIKA RODRIGUEZ', '9648-5385', 'MARIA VILLEDA', '516 967 4736', '143-26 97TH Ave Jamaica NY 11435', 'Cliente nuevo', 'Estandar', '', 0, 0.00, '2026-02-25 21:16:15', 1),
(38, 'RP04256', '', '20260225-IA', 5.00, '', 690.00, 3450.00, 'PGHN', 'Bpago', 'BAC', 'DEVOLUCION DE AMAZON', 'Francisco Morazan', 'TEGUCIGALPA', '0801199009095', 'MARIANELA GONZALES', '9500-0893', 'SEAGATE TECHNOLOGY LLC ', '0000000000002', '19901 S Western Ave Torrence CA 90501 ', 'Cliente nuevo', 'Estandar', '', 0, 0.00, '2026-02-25 21:19:32', 1),
(39, 'RP14432', '', '20260225-ZF', 6.00, '', 589.67, 3538.00, 'PGHN', 'Transferencia', 'Banpais', 'PANES MED DULCES PROMOCION 3X6', 'Cortes', 'SAN PEDRO SULA', '0501200001737', 'EIMY FUENTES', '98108145', 'OSMAN FUENTES', '1 704 835 5201', '1521 choyce ave Charlotte nc 28217 EE.UU', 'Cliente nuevo', 'Estandar', '', 0, 0.00, '2026-02-25 21:22:15', 1),
(40, 'RP04256', '', '20260225-GM', 14.00, '', 297.00, 4158.00, 'PGHN', 'Transferencia', 'Occidente', 'PAN/DULCES/CAFE', 'Copan', 'SANTA ROSA DE COPAN', '040120070744', 'FABIOLA PINEDA', '9641-5432', 'GREYCI CARCAMO', '+1 314 885 0109', '444 Cordes ST O Fallon MO 63366', 'Cliente nuevo', 'Estandar', '', 0, 0.00, '2026-02-25 21:25:02', 1),
(41, 'RP14432', '', '20260225-XL', 6.00, '', 589.67, 3538.00, 'PGHN', 'Transferencia', 'Banpais', 'ROPA MED DULCES', 'Cortes', 'POTRERILLOS', '0501199405288', 'VICENTE AMAYA', '96670379', 'ROSA AMAYA', '1 919 244 0222', '460 WESTCLIFF CT APT 460 RALEIGH NC 27606 EE.UU', 'Cliente nuevo', 'Estandar', '', 0, 0.00, '2026-02-25 21:26:18', 1),
(42, 'RP14432', '', '20260225-FF', 10.00, '', 442.00, 4420.00, 'PGHN', 'Transferencia', 'Banpais', 'CAFE ROPA RETRATO LIBRO PROMOCION 5X10', 'Comayagua', 'COMAYAGUA', '0301200001254', 'SEYDI HERNANDEZ', '97987202', 'ALEX MEJIA', '1 904 994 7625', '10960 BEACH BLVD LOT 557 JACKSONVILLE FL 32246 EE.UU', 'Cliente nuevo', 'Estandar', '', 0, 0.00, '2026-02-25 21:30:12', 1),
(43, 'RP14432', '', '20260225-1W', 1.00, '', 3996.00, 3996.00, 'PGHN', 'Transferencia', 'BAC', 'MED DULCES', 'Cortes', 'SAN PEDRO SULA', '0000000000004', 'LIXY CHAVARRIA', '99468951', 'REYNALDO CASTRO', '1 305 781 4512', '3916 OARKBRIAR LN COLLEYVILLE TX 76034 EE.UU', 'Cliente nuevo', 'Express', '', 0, 0.00, '2026-02-25 21:41:22', 1),
(44, 'RP14432', '', '20260225-GQ', 15.00, '', 297.00, 4455.00, 'PGHN', 'Deposito', 'Banpais', 'CAFE PINOL ROSQUILLAS', 'Yoro', 'OLANCHITO', '0208197401002', 'AZIZA LOPEZ', '97474606', 'YOLANDA LOPEZ', '1 313 913 5313', '15529 CHAMPAIGN RD ALLEN PARK MI 48101 EE.UU', 'Cliente nuevo', 'Estandar', '', 0, 0.00, '2026-02-25 21:52:00', 1),
(45, 'RP14432', '', '20260225-0R', 7.00, '', 790.71, 5534.97, 'PGHN', 'Deposito', 'Atlántida', 'ROSQUILLAS ROPA\r\nMED ARREGLO \r\n', 'Francisco Morazan', 'DISTRITO CENTRAL', '0801198008578', 'ANA RAUDALES', '87586842', 'SAYRA BETETA', '1 816 552 7767', '16630 EAST 35TH ST S INDEPENDENCE MO 64055 EE.UU', 'Cliente nuevo', 'Express', '', 0, 0.00, '2026-02-25 22:01:32', 1),
(46, 'RP14432', '', '20260225-S7', 4.00, '', 718.00, 2872.00, 'PGHN', 'Deposito', 'Occidente', 'REGALO DULCES MED ', 'Cortes', 'COFRADIA', '0501202115888', 'ABIGAIL ULLOA', '97769964', 'MAYNOR AYALA', '1 980 219 0560', '6028 MCDANIEL LN LOT 170 CHARLOTTE NC 28213 EE.UU', 'Cliente nuevo', 'Estandar', '', 0, 0.00, '2026-02-25 22:06:33', 1),
(47, 'RP04256', '', '20260225-QG', 27.00, '', 344.00, 9288.00, 'PGHN', 'Transferencia', 'BAC', 'PAN/LACTEOS/CAFE', 'Comayagua', 'VILLA DE SAN ANTONIO', '00000000000011', 'SILVIA GARCIA', '9588-8193', 'ISIS GARCIA', '+1 316 621 1175', '4060 Reed Ave #1428 Maize KS 67101', 'Cliente nuevo', 'Express', '', 0, 0.00, '2026-02-25 22:13:27', 1),
(48, 'RP14432', '', '20260225-RQ', 7.00, '', 542.29, 3796.00, 'PGHN', 'Transferencia', 'Occidente', 'HARINA CHURROS', 'Comayagua', 'LA LIBERTAD', '0000000000005', 'LESLY CABALLERO', '99192486', 'BRENDA CABALLERO', '1 330 439 9935', '919 HOSTETLER RD LOT 5 ORRVILLE OH 44667 EE.UU', 'Cliente nuevo', 'Estandar', '', 0, 0.00, '2026-02-25 22:15:44', 1),
(49, 'RP04256', '', '20260225-3B', 4.00, '', 1181.25, 4725.00, 'PGHN', 'Efectivo', '', 'MEDICAMENTOS/PAN/DULCES', 'Francisco Morazan', 'TEGUCIGALPA', '505730612', 'LIDIA PAVON', '+1 786 262 1676', 'LEONARDO PAVON', '+1 786 495 1363', '4630 NW 12th PL MIAMI FL 33142', 'Cliente nuevo', 'Express', '', 0, 0.00, '2026-02-25 22:17:48', 1),
(50, 'RP04256', '', '20260225-QC', 7.00, '', 790.71, 5535.00, 'PGHN', 'Deposito', 'Occidente', 'PAN/CAFE/MEDICAMENTOS/DULCES', 'Santa Barbara', 'SANTA BARBARA', '1622199700419', 'MARCIO GARCIA', '9541-0835', 'BRAYAN GARCIA', '+1 225 427 4615', '16352 Old Hammond Hwy Baton Rouge LA 70816', 'Cliente nuevo', 'Express', '', 0, 0.00, '2026-02-25 22:22:37', 1),
(51, 'RP14432', '', '20260225-GS', 12.00, '', 297.00, 3564.00, 'PGHN', 'Transferencia', 'BAC', 'PRODUCTOS PARA LA PIEL', 'Francisco Morazan', 'DISTRITO CENTRAL', '0000000000006', 'ABEL PEÑA', '93985696', 'MARIA MANUELES', '1 201 539 9158', '39 S MUNN AVE APT 35 EAST ORANGE NJ 07018 EE.UU', 'Cliente nuevo', 'Estandar', '', 0, 0.00, '2026-02-25 22:23:41', 1),
(52, 'RP14432', '', '20260225-B5', 12.00, '', 297.00, 3564.00, 'PGHN', 'Deposito', 'BAC', 'CHURROS PANES DULCES', 'Cortes', 'SAN PEDRO SULA', '0101196901670', 'ILSE SAYBE', '96502517', 'MARIANA SAYBE', '1 651 481 6908', '1358 ARDEN VIEW DR ARDEN HILLS MN 55112 EE.UU', 'Cliente nuevo', 'Estandar', '', 0, 0.00, '2026-02-25 22:28:04', 1),
(53, 'RP04256', '', '20260225-8W', 1.00, '', 2200.00, 2200.00, 'PGHN', 'Efectivo', '', 'DOCUMENTO/MEDICAMENTOS/DULCES', 'Francisco Morazan', 'TEGUCIGALPA', '0801198600346', 'GUSTAVO CHAVEZ ', '88456129', 'SANTOS SIERRA', '+1 618 467 9997', '2228 Gaty Ave East ST Louis IL 62205', 'Cliente nuevo', 'Estandar', '', 0, 0.00, '2026-02-25 22:29:06', 1),
(54, 'RP04256', '', '20260225-BW', 4.00, '', 718.00, 2872.00, 'PGHN', 'Deposito', 'Ficohsa', 'REGALOS', 'Cortes', 'SAN ANTONIO DE CORTES', '0507 2003 00407', 'DANELIA HERNANDEZ', '9330-3917', 'YESSEL LOPEZ', '+1 659 291 8113', '5299 Dorchester Rd North Charleston SC 29418', 'Cliente nuevo', 'Estandar', '', 0, 0.00, '2026-02-25 22:33:04', 1),
(55, 'RP04256', '', '20260225-G7', 13.00, '', 297.00, 3861.00, 'PGHN', 'Deposito', 'Ficohsa', 'PAN/MEDICAMENTOS/ROPA/DULCES', 'Francisco Morazan', 'TEGUCIGALPA', '000000000000012', 'SALVADORA PORTILLO', '9248-7026', 'MILGIA SORIANO', '+1 770 616 6830', '750 Franklin Gateway SE Marietta GA 30067', 'Cliente nuevo', 'Estandar', '', 0, 0.00, '2026-02-25 22:36:32', 1),
(56, 'RP04256', '', '20260225-K6', 5.00, '', 690.00, 3450.00, 'PGHN', 'Deposito', 'Banpais', 'PROMOCION DE ENVIAR 10 LIBRAS Y CANCELAR 5 LIBRAS\r\nROPA/MEDICAMENTOS/PAN/DULCES', 'Comayagua', 'COMAYAGUA', '0000000000012', 'CARMEN HERNANDEZ', '9892 1492', 'ABRAHAM ALCANTARA', '203 4345 508', '108 W Cedar St Apar 305 Norwalk CT 06854 ', 'Cliente nuevo', 'Estandar', '', 0, 0.00, '2026-02-25 22:42:00', 1),
(57, 'RP04256', '', '20260225-2D', 7.00, '', 790.71, 5534.97, 'PGHN', 'Deposito', 'Occidente', 'PROMOCION DE PAGAR 7 LBS Y ENVIAR 14 LBS.\r\nPAN/CAFE', 'Intibuca', 'JESUS DE OTORO', '0708 1995 00261', 'CESAR CARBAJAL', '8768-4726', 'BRAYAN CARVAJAL', '+1 5408 1540 09', '4201 Vermont Ave NW Roanoke VA 24017', 'Cliente nuevo', 'Express', '', 0, 0.00, '2026-02-25 22:48:17', 1),
(58, 'RP14432', '', '20260225-9Y', 41.00, '', 216.00, 8856.00, 'PGHN', 'Deposito', 'Occidente', 'MED ROPA', 'Valle', 'SAN LORENZO', '1703198800198', 'MARIA RIVAS', '88361348', 'MARIA ZAVALA', '00000000000', '313 PAULINE AVE HATTIESBURG MS 39401 EE.UU', 'Cliente nuevo', 'Estandar', '', 0, 0.00, '2026-02-25 22:49:01', 1),
(59, 'RP14432', '', '20260225-1V', 11.00, '', 297.00, 3267.00, 'PGHN', 'Deposito', 'BAC', 'DULCES CONDIMENTOS ACCESORIOS AGUA BENDITA', 'Atlantida', 'LA CEIBA', '0101196401929', 'MARIA RODRIGUEZ', '99949546', 'SINDY GONZALES', '1 615 588 8859', '819 OLD HUNTERS POINT PIKE NORTH LEBANON TN 37087 EE.UU\r\n\r\n', 'Cliente nuevo', 'Estandar', '', 0, 0.00, '2026-02-25 22:56:00', 1),
(60, 'RP14432', '', '20260225-SS', 6.00, '', 589.67, 3538.00, 'PGHN', 'Bpago', 'BAC', 'PANES PROMOCION 3X6', 'Francisco Morazan', 'DISTRITO CENTRAL', '0801199215841', 'ANA GONZALEZ', '94557970', 'LUCY PONCE', '1 862 290 6221', '205 OLIVER ST APT 1 NEWARK NJ 07105 EE.UU', 'Cliente nuevo', 'Estandar', '', 0, 0.00, '2026-02-25 23:38:08', 1),
(61, 'RP14432', '', '20260225-Z6', 15.00, '', 297.00, 4455.00, 'PGHN', 'Bpago', 'BAC', 'TAJADITAS PANES DULCES ', 'Francisco Morazan', 'DISTRITO CENTRAL', '0801197703798', 'GLENDA RIVERA', '96557071', 'MAYCOL VIERA', '1 281 960 4007', '8034 ANTOINE DR APT 239 HOUSTON TX 77088 EE.UU ', 'Cliente nuevo', 'Estandar', '', 0, 0.00, '2026-02-25 23:43:27', 1),
(62, 'RP14432', '', '20260225-KN', 17.00, '', 283.50, 4819.50, 'PGHN', 'Transferencia', 'Atlántida', 'GORRA ACCESORIOS\r\nCHURROS DULCES\r\n', 'Francisco Morazan', 'DISTRITO CENTRAL', '0304198700219', 'BELSY GONZALEZ', '33473907', 'GUSTAVO GONZALES', '1 919 912 4044', '115 TOMAHAWK TRAIL TRL 115 WOODLAND NC 27897 EE.UU', 'Cliente nuevo', 'Estandar', '', 0, 0.00, '2026-02-25 23:49:59', 1),
(63, 'RP14432', '', '20260225-AL', 13.00, '', 297.00, 3861.00, 'PGHN', 'Deposito', 'Atlántida', 'ROSQUILLAS QUESADILLAS PINOL DOCUMENTO', 'Francisco Morazan', 'DISTRITO CENTRAL', '1810198100420', 'NERY PINEDA', '88166806', 'DUNIA GALVEZ', '1 817 223 0367', '1616 GRACE ST ARLINGTON TX  76010 EE.UU\r\n', 'Cliente nuevo', 'Estandar', '', 0, 0.00, '2026-02-25 23:53:34', 1),
(64, 'RP14432', '', '20260225-7O', 19.00, '', 432.00, 8208.00, 'PGHN', 'Transferencia', 'Banpais', 'TORTILLAS DE HARINA CONDIMENTOS DULCES QUESO ', 'Cortes', 'SAN PEDRO SULA', '0501199411535', 'ELIZABETH ERAZO', '92971164', 'MELKIN GUTIERREZ', '1 936 444 8062', '20116 BLUEWATER TRL MONTGOMERY TX 77356 EE.UU\r\n', 'Cliente nuevo', 'Express', '', 0, 0.00, '2026-02-26 00:02:00', 1),
(65, 'RP14432', '', '20260226-78', 1.00, '', 2200.00, 2200.00, 'PGHN', 'Deposito', 'Occidente', 'ROPA ACCESORIO', 'Francisco Morazan', 'DISTRITO CENTRAL', '0801197501992', 'SUYAPA NUÑEZ', '92712205', 'CARLOS NUÑEZ', '1 843 814 4835', '1088 BERKELEY ST APT 4 HANAHAN SC 29410 EE.UU', 'Cliente nuevo', 'Estandar', '', 0, 0.00, '2026-02-26 15:35:19', 1),
(66, 'RP14432', '', '20260226-8G', 13.00, '', 297.00, 3861.00, 'PGHN', 'Transferencia', 'Atlántida', 'CHURROS ROSQUILLAS DULCES GALLETAS', 'Francisco Morazan', 'DISTRITO CENTRAL', '0000000000007', 'CARMEN ALMENDARES', '99879115', 'SERGIO RIVAS', '1 000 000 0000', '451 S BRAINARD ST UNIVERSITY CENTRAL NORTH COLLAGE CODE CM2132 NAPERVILLE IL 60540 EE.UU', 'Cliente nuevo', 'Estandar', '', 0, 0.00, '2026-02-26 15:40:55', 1),
(67, 'RP14432', '', '20260226-5Q', 20.00, '', 270.00, 5400.00, 'PGHN', 'Deposito', 'Atlántida', 'CHURROS CONDIMENTOS ROPA ACCESORIOS CARTAS PANES', 'Colon', 'TOCOA', '1009197700122', 'ANASTACIA LOPEZ', '95946448', 'SIMEX LOPEZ', '1 470 416 4601', '4982 ARCADO RD SW LILBURN GA 30047 EE.UU\r\n', 'Cliente nuevo', 'Estandar', '', 0, 0.00, '2026-02-26 15:58:19', 1),
(68, 'RP14432', '', '20260226-P4', 3.00, '', 888.00, 2664.00, 'PGHN', 'Transferencia', 'BAC', 'LAMPARA CAMISA AGENDA CHOCOLATES CAJITA MUSICAL LIBRO', 'Cortes', 'SAN PEDRO SULA', '0501199813959', 'LARISA VASQUEZ', '99460481', 'KEVIN LEIVA', '1 502 718 8390', '1010 SOUTHERN AVE LOUISVILLE KY 40218 EE.UU\r\n', 'Cliente nuevo', 'Estandar', '', 0, 0.00, '2026-02-26 16:02:02', 1),
(69, 'RP14432', '', '20260226-ZD', 10.00, '', 442.00, 4420.00, 'PGHN', 'Transferencia', 'Occidente', 'CHURROS PANES DULCES PROMOCION 5X10', 'Copan', 'SANTA ROSA DE COPAN', '0508198400006', 'GLADYS GONZALEZ', '97425328', 'ADA GUTIERREZ', '1 843 290 0603', '100 KENSINGTON BLVD APT 714 CODE 6603 BLUFFTON SC 29910 EE.UU', 'Cliente nuevo', 'Estandar', '', 0, 0.00, '2026-02-26 16:08:54', 1),
(70, 'RP14432', '', '20260226-73', 15.00, '', 297.00, 4455.00, 'PGHN', 'Deposito', 'Banpais', 'CHURROS MED PANES ROSQUILLAS COLADOR', 'Colon', 'SONAGUERA', '1501999704172', 'OSCAR GALVEZ', '97928105', 'KAROLINA GALVEZ', '1 704 630 2972', '3011 PATRIOTS POINT LN CHARLOTTE NC 28214 EE.UU\r\n', 'Cliente nuevo', 'Estandar', '', 0, 0.00, '2026-02-26 16:12:08', 1),
(71, 'RP14432', '', '20260226-28', 24.00, '', 270.00, 6480.00, 'PGHN', 'Deposito', 'BAC', 'REFRESCOS CAFE MANTECA FRIJOLES', 'Cortes', 'SAN PEDRO SULA', '0506198902761', 'LIDIA BARDALES', '96096638', 'MARIA MARTINEZ', '1 323 979 4052', '1239 ½ W 93RD ST LOS ANGELES CA 90044 EE.UU\r\n', 'Cliente nuevo', 'Estandar', '', 0, 0.00, '2026-02-26 16:15:48', 1),
(72, 'RP14432', '', '20260226-UZ', 10.00, '', 442.00, 4420.00, 'PGHN', 'Deposito', 'Atlántida', 'CAFE PANES DULCES CHURROS QUESO PROMOCION PAGA 5X10', 'Cortes', 'COFRADIA', '0506196700324', 'LUCIA SOLORZANO', '97429817', 'FANY HERNANDEZ', '678 347 3900', '715 ALABAMA ST CARROLLTON GA 30117 EE.UU\r\n', 'Cliente nuevo', 'Estandar', '', 0, 0.00, '2026-02-26 16:20:08', 1),
(73, 'RP14432', '', '20260226-UM', 4.00, '', 718.00, 2872.00, 'PGHN', 'Transferencia', 'Atlántida', 'SNACKS ACCESORIOS CHURROS DULCES MED\r\n', 'Choluteca', 'CHOLUTECA', '0611199800435', 'NIDIA FUNES', '89567550', 'OSNI FUNEZ', '1 765 769 6653', '1141 PHILLIPS AVE DAYTON OH 45410 EE.UU\r\n', 'Cliente nuevo', 'Estandar', '', 0, 0.00, '2026-02-26 16:24:40', 1),
(74, 'RP14432', '', '20260226-MS', 4.00, '', 718.00, 2872.00, 'PGHN', 'Transferencia', 'Atlántida', 'CHURROS DULCES MED', 'Atlantida', 'TELA', '0703199303787', 'BANI BODDEN', '88644737', 'BLANCA BANEGAS', '1 718 781 9290', '287 LINDEN BLVD APT A14 BROOKLYN NY 11226 EE.UU\r\n', 'Cliente nuevo', 'Estandar', '', 0, 0.00, '2026-02-26 16:34:05', 1),
(75, 'RP14432', '', '20260226-3A', 10.00, '', 442.00, 4420.00, 'PGHN', 'Deposito', 'Atlántida', 'CHURROS DULCES FOTOGRAFIAS ROPA PROMOCION 5X10', 'Yoro', 'EL PROGRESO', '0301199502251', 'ANDREA BANEGAS', '96986993', 'PETER CASTILLO', '1 615 240 0715', '6216 BAINBRIDGE RD CHARLOTTE NC 28212 EE.UU\r\n', 'Cliente nuevo', 'Estandar', '', 0, 0.00, '2026-02-26 16:41:51', 1),
(76, 'RP14432', '', '20260226-SS', 36.00, '', 216.00, 7776.00, 'PGHN', 'Transferencia', 'Atlántida', 'PAN DE CASA QUESO ENCURTIDOS MED DULCES', 'Santa Barbara', 'AZACUALPA', '1613200100971', 'YESSICA HERNANDEZ', '96182969', 'MAINOR PORTILLO', '1 530 315 7903', '1910 MCKINLEY AVE CORNING CA 96021 EE.UU\r\n', 'Cliente nuevo', 'Estandar', '', 0, 0.00, '2026-02-26 16:47:24', 1),
(77, 'RP14432', '', '20260227-ZR', 17.00, '', 283.50, 4819.50, 'PGHN', 'Transferencia', 'Occidente', 'LACTEOS TAJADAS ROPA', 'Copan', 'CORQUIN', '1806199300132', 'JACKELINE ALVARADO', '95112096', 'MARIO ROSALES', '1 845 857 8692', 'MARIA´S AND MIX KITCHEN\r\n215 WUASSAICK AVE SUITE 101A NEW WINDSOR NY 12553 EE.UU\r\n', 'Cliente nuevo', 'Estandar', '', 0, 0.00, '2026-02-27 20:28:33', 1),
(78, 'RP14432', '', '20260227-OG', 12.00, '', 297.00, 3564.00, 'PGHN', 'Deposito', 'Atlántida', 'QUESO \r\nROSQUILLAS HOJAS SECAS\r\n', 'Yoro', 'OLANCHITO', '0208197401002', 'AZIZA LOPEZ', '97474606', 'YOLANDA LOPEZ', '1 313 913 5313', '15529 CHAMPAIGN RD ALLEN PARK MI 48101 EE.UU\r\n', 'Cliente existente', 'Estandar', '', 0, 0.00, '2026-02-27 20:41:08', 1),
(79, 'RP14432', '', '20260227-4W', 6.00, '', 589.67, 3538.00, 'PGHN', 'Transferencia', 'BAC', 'CAFE ROPA TAJADITAS CARTAS', 'Cortes', 'SAN PEDRO SULA', '0511199901266', 'ERIKA LARA', '96180712', 'KEVIN PINEDA', '1 815 370 4439', '5116 LAKEVIEW CT AUSTELL GA 30106 EE.UU\r\n\r\n', 'Cliente nuevo', 'Estandar', '', 0, 0.00, '2026-02-27 20:43:49', 1),
(80, 'RP14432', '', '20260227-9I', 10.00, '', 442.00, 4420.00, 'PGHN', 'Deposito', 'Occidente', 'MED DULCES ROSQUILLAS PROMO 5X10', 'Cortes', 'PEÑA BLANCA', '0417196500035', 'AMANDA LOPEZ', '92919685', 'ANA GUARDADO', '1 203 528 2451', '35 WILLIAMS AVE TORRINGTON CT 06790 EE.UU \r\n', 'Cliente nuevo', 'Estandar', '', 0, 0.00, '2026-02-27 20:50:59', 1),
(81, 'RP14432', '', '20260227-B0', 3.00, '', 888.00, 2664.00, 'PGHN', 'Deposito', 'Banpais', 'ROPA ACCESORIOS\r\nOBSEQUIOS\r\n', 'Cortes', 'SAN PEDRO SULA', '0501198905035', 'MARYOLIN HERNANDEZ', '97291652', 'ELVIN ZELAYA', '1 301 442 6680', '183 N COTTAGE RD STERLING VA 20164 EE.UU\r\n', 'Cliente nuevo', 'Estandar', '', 0, 0.00, '2026-02-27 20:53:17', 1),
(82, 'RP14432', '', '20260227-B1', 1.00, '', 3996.00, 3996.00, 'PGHN', 'Deposito', 'BAC', 'CAMISAS LLAVEROS MED', 'Cortes', 'SAN PEDRO SULA', '1401197000375', 'ANA VASQUEZ', '98309553', 'RAFAEL HERNANDEZ', '1 909 769 5015', 'R&N completed auto repair and services\r\n18563 Valley Blvd LA PUENTE CA 91744 EE.UU\r\n', 'Cliente nuevo', 'Express', '', 0, 0.00, '2026-02-27 20:58:17', 1),
(83, 'RP04256', '', '20260227-1I', 3.00, '', 888.00, 2664.00, 'PGHN', 'Transferencia', 'Atlántida', 'PROMOCION DE ENVIAR 6 LB Y CANCELAR 3 LB', 'Atlantida', 'LA CEIBA', '000000000000013', 'ANA JUAREZ', '95487959', 'YASINIA MOYA', '713-620-8950', '722 Martin St Houston TX 77018', 'Cliente nuevo', 'Estandar', '', 0, 0.00, '2026-02-27 21:19:43', 1),
(84, 'RP04256', '', '20260227-FF', 20.00, '', 270.00, 5400.00, 'PGHN', 'Deposito', 'BAC', 'PAN/CAFE/ROPA/DULCES', 'Francisco Morazan', 'TEGUCIGALPA', '0801197205016', 'ROSA REYES', '8808-9462', 'XIOMARA NUÑEZ', '+1 843 227-2557', '1662 Stiney Road Hardeeville Sur Carolina Sur 29927', 'Cliente nuevo', 'Estandar', '', 0, 0.00, '2026-02-27 21:22:58', 1),
(85, 'RP04256', '', '20260227-8I', 3.00, '', 888.00, 2664.00, 'PGHN', 'Transferencia', 'BAC', 'PROMOCION DE ENVIAR 6 LIBRAS Y CANCELAR 3 LIBRAS\r\nMEDICAMENTOS/PAN', 'Francisco Morazan', 'TEGUCIGALPA', '0801198308410', 'FANNY ALVARADO', '88445388', 'CINDY COLINDRES', '832 352=08410', '660 Maxey Rd #122 Houston TX 77013', 'Cliente nuevo', 'Estandar', '', 0, 0.00, '2026-02-27 21:26:16', 1),
(86, 'RP04256', '', '20260227-5F', 17.00, '', 283.50, 4819.50, 'PGHN', 'Deposito', 'Occidente', 'PAN/MEDICAMENTOS/ROPA/ADORNOS/DULCES', 'Cortes', 'SAN PEDRO SULA', '0501197905698', 'LUIS MACHADO', '9450-3304', 'LIZBETH RIOS', '801-599-8168', '244 W Vine St Apt. #B611 Murray UT 84107', 'Cliente nuevo', 'Estandar', '', 0, 0.00, '2026-02-27 21:28:55', 1),
(87, 'RP14432', '', '20260305-KG', 6.00, '', 882.00, 5292.00, 'PGHN', 'Transferencia', 'BAC', 'churros reposteria ', 'Cortes', 'SAN MANUEL', '0509199800548', 'DEGNI OVIEDO', '96235986', 'JOHN GRIBBLE', '1 651 491 6767', '20235 OLINDA TRAIL NORTH MARINE ON ST CROIX MN 55047', 'Cliente nuevo', 'Express', '', 0, 0.00, '2026-03-05 23:43:05', 1),
(88, 'RP14432', '', '20260407-O1', 6.00, '', 882.00, 5292.00, 'PGHN', 'Transferencia', 'BAC', 'reposteria ', 'Cortes', 'SAN MANUEL', '0509199800546', 'DEGNI ALVARADO', '96235787', 'JOHN GRIBBLE', '1 651 491 676', '20235 OLINDA TRAIL NORTH MARINE ON ST CROIX MN 55047', 'Cliente nuevo', 'Express', '', 0, 0.00, '2026-04-07 19:32:50', 1),
(89, 'RP14432', '', '20260407-ZL', 56.00, '', 202.50, 11340.00, 'PGHN', 'Transferencia', 'Ficohsa', 'CHURROS CAZABE REFRESCOS', 'Atlantida', 'LA CEIBA', '1101196300023', 'NOLA RODRIGUEZ', '88502352', 'FUROS DELONEY', '1 617 680 0367', '311 BLUEHILL AVE 02121 DORCHESTER APT 212', 'Cliente nuevo', 'Estandar', '', 0, 0.00, '2026-04-07 19:36:19', 1),
(90, 'RP14432', '', '20260407-1Y', 2.00, '', 1255.00, 2510.00, 'PGHN', 'Transferencia', 'BAC', 'HOJAS SECAS MEDICAMENTOS ', 'Francisco Morazan', 'TEGUCIGALPA', '0601199205028', 'NANCY CAROLINA MARTINEZ', '98085173', 'PORFIRIO ANTONIO VASQUEZ', '1 832 466 8839', '4650 CALLERY CREEK DR HOUSTON TX 77053', 'Cliente nuevo', 'Estandar', '', 0, 0.00, '2026-04-07 19:39:16', 1),
(91, 'RP14432', '', '20260407-YU', 10.00, '', 442.00, 4420.00, 'PGHN', 'Transferencia', 'Occidente', 'ROPA CAFE SNACKS ZAPATOS', 'Santa Barbara', 'SAN NICOLAS ', '0000000000004', 'CARMEN VARGAS', '92529056', 'PORFIRIO VASQUEZ', '1 201 238 9064', '3 GARRISON AVE JERSEY CITY NJ 07306 APT 1', 'Cliente existente', 'Estandar', '', 0, 0.00, '2026-04-07 19:42:33', 1),
(92, 'RP14432', '', '20260407-9U', 27.00, '', 256.50, 6925.50, 'PGHN', 'Deposito', 'BAC', 'PANES ROSQUILLAS EN MIEL ROSQUILLAS CAFÉ', 'Cortes', 'CHOLOMA', '1801198800664', 'ALEJANDRA GEORGE', '96911149', 'FRANCISCO ZAVALA', '1 561 970 8147', 'ARMOR COURTS LLC 3477 HIGH RIDGE RD BOYNTON BEACH FL 33426', 'Cliente nuevo', 'Estandar', '', 0, 0.00, '2026-04-07 21:04:08', 1),
(93, 'RP14432', '', '20260410-H2', 6.00, '', 589.67, 3538.00, 'PGHN', 'Transferencia', 'Banpais', 'CHURROS SNACKS VARIOS  PROMO 6X3', 'Cortes', 'SAN PEDRO SULA', '1804 1976 02800', 'LOURDES AVILA', '94134969', 'DIOSANA CASTRO', '1 919 257 1457', '2611 ATLAS AVE SACRAMENTO CA 95820 EE.UU', 'Cliente nuevo', 'Estandar', '', 0, 0.00, '2026-04-10 21:48:07', 1),
(94, 'RP14432', '', '20260410-A7', 24.00, '', 270.00, 6480.00, 'PGHN', 'Transferencia', 'Banpais', 'CHURROS CONDIMENTOS DULCES PANES', 'Cortes', 'SAN PEDRO SULA', '1304 1976 03000', 'ISELA IZAGUIRRE', '94134969', 'DIOXANA IZAGUIRRE', '916 258 1353', '2520 ATLAS AVE SACRAMENTO CA 95820 EE.UU', 'Cliente nuevo', 'Estandar', '', 0, 0.00, '2026-04-10 21:57:30', 1),
(95, 'RP14432', '', '20260410-38', 21.00, '', 270.00, 5670.00, 'PGHN', 'Transferencia', '', 'PANES TORTILLAS DULCES ROPA', 'Cortes', 'CHOLOMA', '0402 1968 00228', 'NORMA CASTRO', '92066948', 'NORMA ZEPEDA', '1 227 722 3340', '13533 GEORGIA AVE SILVER SPRING MD 20906 EE.UU', 'Cliente nuevo', 'Estandar', '', 0, 0.00, '2026-04-10 22:10:27', 1);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `login`
--

CREATE TABLE `login` (
  `cont` int(20) NOT NULL,
  `nombre` varchar(300) NOT NULL,
  `Usuario` varchar(30) NOT NULL,
  `pass` varchar(30) NOT NULL,
  `email` varchar(300) NOT NULL,
  `perfil` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_spanish2_ci;

--
-- Volcado de datos para la tabla `login`
--

INSERT INTO `login` (`cont`, `nombre`, `Usuario`, `pass`, `email`, `perfil`) VALUES
(1, 'David Valeriano', 'Shamag', '1234', 'david.valerianoc@gmail.com', 'Admin');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `Productos`
--

CREATE TABLE `Productos` (
  `Contador` int(11) NOT NULL,
  `NombreProducto` varchar(100) NOT NULL,
  `PrecioCompra` decimal(7,0) NOT NULL,
  `PrecioVenta` decimal(7,0) NOT NULL,
  `Categoria` varchar(60) NOT NULL,
  `Peso` decimal(7,0) NOT NULL,
  `Stock` int(11) NOT NULL,
  `FechaRegistro` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `CodigoRetail` varchar(60) NOT NULL,
  `CodigoMaestro` varchar(60) NOT NULL
) ENGINE=MyISAM DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Volcado de datos para la tabla `Productos`
--

INSERT INTO `Productos` (`Contador`, `NombreProducto`, `PrecioCompra`, `PrecioVenta`, `Categoria`, `Peso`, `Stock`, `FechaRegistro`, `CodigoRetail`, `CodigoMaestro`) VALUES
(1, 'asasd', 12, 12, 'Bocadillos', 12, 5, '2025-03-18 22:26:36', 'RP09601', ''),
(2, 'Prueba 2', 22, 23, 'Bocadillos', 233, 55, '2025-03-19 22:49:50', 'RP09601', '');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `Promociones`
--

CREATE TABLE `Promociones` (
  `contador` int(11) NOT NULL,
  `NombrePromocion` varchar(100) NOT NULL,
  `ProcentajePromocion` int(3) NOT NULL,
  `Descripcion` varchar(200) NOT NULL,
  `Estado` int(1) NOT NULL,
  `FechaCreacion` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=MyISAM DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Volcado de datos para la tabla `Promociones`
--

INSERT INTO `Promociones` (`contador`, `NombrePromocion`, `ProcentajePromocion`, `Descripcion`, `Estado`, `FechaCreacion`) VALUES
(1, 'Prueba Promo 2', 5, 'sdfsdfsd', 1, '2025-07-24 04:48:20'),
(2, 'envia 10 paga 5', 50, 'prueba promociones', 1, '2026-01-14 22:34:17');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `ReporteGeneradosLog`
--

CREATE TABLE `ReporteGeneradosLog` (
  `contador` int(7) NOT NULL,
  `FechaInicio` date NOT NULL,
  `FechaFinal` date NOT NULL,
  `FechaGeneracion` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=MyISAM DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Volcado de datos para la tabla `ReporteGeneradosLog`
--

INSERT INTO `ReporteGeneradosLog` (`contador`, `FechaInicio`, `FechaFinal`, `FechaGeneracion`) VALUES
(1, '2026-01-01', '2026-02-24', '2026-02-23 21:31:56'),
(2, '2026-01-01', '2026-02-23', '2026-02-23 21:33:23'),
(3, '2026-02-01', '2026-03-03', '2026-03-03 15:18:56');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `seguimiento`
--

CREATE TABLE `seguimiento` (
  `contador` int(11) NOT NULL,
  `CodigoRetail` varchar(20) CHARACTER SET utf8mb3 COLLATE utf8mb3_spanish2_ci NOT NULL,
  `guia` varchar(100) CHARACTER SET utf8mb3 COLLATE utf8mb3_spanish2_ci NOT NULL,
  `fecha` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `seguimiento` varchar(500) CHARACTER SET utf8mb3 COLLATE utf8mb3_spanish2_ci NOT NULL,
  `status` varchar(40) CHARACTER SET utf8mb3 COLLATE utf8mb3_spanish2_ci NOT NULL
) ENGINE=MyISAM DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Volcado de datos para la tabla `seguimiento`
--

INSERT INTO `seguimiento` (`contador`, `CodigoRetail`, `guia`, `fecha`, `seguimiento`, `status`) VALUES
(1, 'RP09601', '20250226-IA', '2025-03-03 17:10:46', 'Prueba', 'En plantel principal'),
(2, 'RP09601', '20250226-IA', '2025-03-02 17:10:21', 'Prueba 2', 'Paquete en transito'),
(3, '', '20250122-JTJO', '2025-07-04 17:35:54', 'se aplica promocion', 'En transito'),
(4, '', '20250122-JTJO', '2025-07-04 17:38:29', 'prueba', 'En transito'),
(5, '', '20250703-50', '2025-07-04 17:43:35', 'Se aplica descuento', 'En transito'),
(6, '', '20250122-BQE8', '2025-07-23 20:59:50', 'prueba', 'En transito'),
(7, '', '20240823-OVTO', '2025-07-23 21:13:40', 'prueba', 'En transito'),
(8, '', '20250723-PL', '2025-07-23 22:05:42', 'PRUEBA', 'En transito'),
(9, '', '20250724-H6', '2025-07-24 04:49:48', 'asdf', 'En transito'),
(10, '', '20250724-H6', '2026-01-14 22:34:46', 'prueba', 'En transito'),
(11, '', '20260119-1A', '2026-01-19 16:41:02', 'prueba', 'En transito'),
(12, '', '20260202-1T', '2026-04-07 20:08:59', 'N', 'Paquete entregado'),
(13, '', '20260407-YU', '2026-04-07 21:00:33', 'J', 'En transito'),
(14, '', '20260407-9U', '2026-04-10 21:17:02', 'm', 'En transito');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `Techos`
--

CREATE TABLE `Techos` (
  `contador` int(11) NOT NULL,
  `CodigoVendedor` varchar(20) NOT NULL,
  `Techo` int(11) NOT NULL,
  `MesActivacion` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=MyISAM DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Volcado de datos para la tabla `Techos`
--

INSERT INTO `Techos` (`contador`, `CodigoVendedor`, `Techo`, `MesActivacion`) VALUES
(2, 'RP11923', 200000, '2025-07-26 19:47:56'),
(3, 'RP00201', 150000, '2025-07-26 19:53:24'),
(4, 'RP00123', 0, '2025-07-26 19:53:43'),
(5, 'RP09603', 1500, '2025-07-30 20:12:34'),
(6, 'RP09601', 18000, '2025-08-19 17:26:05'),
(7, 'RP14432', 3000, '2025-08-05 15:07:37');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `tracking`
--

CREATE TABLE `tracking` (
  `contador` int(11) NOT NULL DEFAULT 0,
  `casillero` varchar(20) CHARACTER SET utf8mb3 COLLATE utf8mb3_spanish2_ci NOT NULL,
  `fecharegistro` date NOT NULL,
  `numeroguia` varchar(60) CHARACTER SET utf8mb3 COLLATE utf8mb3_spanish2_ci NOT NULL,
  `descripcion` varchar(300) CHARACTER SET utf8mb3 COLLATE utf8mb3_spanish2_ci NOT NULL,
  `estatus` varchar(20) CHARACTER SET utf8mb3 COLLATE utf8mb3_spanish2_ci NOT NULL,
  `proveedor` varchar(300) CHARACTER SET utf8mb3 COLLATE utf8mb3_spanish2_ci NOT NULL,
  `seguimiento` varchar(300) CHARACTER SET utf8mb3 COLLATE utf8mb3_spanish2_ci NOT NULL
) ENGINE=MyISAM DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `Users`
--

CREATE TABLE `Users` (
  `contador` int(7) NOT NULL,
  `Identidad` varchar(20) NOT NULL,
  `CodigoVendedor` varchar(20) NOT NULL,
  `CodigoMaestro` varchar(20) NOT NULL,
  `Nombre` varchar(80) NOT NULL,
  `Sexo` varchar(5) NOT NULL,
  `FechaNacimiento` date NOT NULL,
  `Departamento` varchar(100) NOT NULL,
  `Ciudad` varchar(80) NOT NULL,
  `Usuario` varchar(40) NOT NULL,
  `Contrasena` varchar(255) NOT NULL,
  `Email` varchar(60) NOT NULL,
  `Perfil` varchar(60) NOT NULL,
  `Direccion` varchar(400) NOT NULL,
  `session_id` varchar(255) NOT NULL,
  `Estado` int(11) NOT NULL,
  `FechaRegistro` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=MyISAM DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Volcado de datos para la tabla `Users`
--

INSERT INTO `Users` (`contador`, `Identidad`, `CodigoVendedor`, `CodigoMaestro`, `Nombre`, `Sexo`, `FechaNacimiento`, `Departamento`, `Ciudad`, `Usuario`, `Contrasena`, `Email`, `Perfil`, `Direccion`, `session_id`, `Estado`, `FechaRegistro`) VALUES
(1, '0801198709601', 'RP09601', '', 'David Valeriano', 'M', '1987-06-02', 'Francisco Morazan', 'Tegucigalpa', 'Admin', '$2y$10$XZ.BfEe/jgfMMoaFFtlVMeYDsCMCjuqv4Fjm.TXBjXz4cPupyZwI6', 'david.valerianoc@gmail.com', 'Administrador', 'Res. Aleman 2da Etapa Bloque Ll', '929b35a19394f7b06f02427271532901', 1, '2026-03-27 23:17:39'),
(2, '0801198709602', 'RP09603', '', 'David Valeriano', 'M', '2025-02-23', 'Valle', 'Tegucigalpa', 'Prueba', '$2y$10$d6v8QFHA53SzLXFNKPyqcOG7s/BCtKawHdS9cMtXgv.K/BbUvLYhW', 'david.valerianoc@gmail.com', 'Retail', 'Res. Aleman 2da Etapa Bloque Ll', '', 0, '2025-06-26 14:26:09'),
(5, '0801-1987-09602', 'RP09602', 'RP09601', 'uu', 'F', '2025-02-26', 'Olancho', 'Tegucigalpa', 'UUU', '$2y$10$hpo00O3ZEj2UD3CzdUgIoeCsZYj2oLzxxzhbLZDyZ2659AB2EAK9q', 'david.valerianoc@gmail.com', 'Administrador', 'Res. Aleman 2da Etapa Bloque Ll', '', 1, '2025-02-26 21:47:27'),
(6, '080119871111', 'RP71111', '', 'Pmaria', 'F', '2025-03-05', 'Copan', 'Corquin', 'Pmaria', '$2y$10$xNWqq2./hHupBD9isTu8iO9HsFrtcA0y9XbMWlL.X4.qLtGvkZmoS', 'david.valerianoc@gmail.com', 'Administrador', 'Res. Aleman 2da Etapa Bloque Ll', '0bn6chr0bie0dve2k120835f5s', 1, '2025-03-05 22:17:37'),
(7, '0801-2002-198076', 'RP98076', '', 'David Valeriano', 'M', '2025-03-25', 'Lempira', 'Tegucigalpa', 'Prueba123', '$2y$10$H544Ssb7SPA/Y1VKH2mtoONaQEAsPVHfP5.E95M7p84kpl1xuSGaC', 'prueba@prueba.com', 'Administrador', 'Res. Aleman 2da Etapa Bloque Ll', '26ggd2egjfmltm33qprkaiim37', 1, '2025-03-24 17:45:40'),
(8, '0801-2002-0001', 'RP-0001', 'RP98076', 'Prueba User', 'M', '2025-03-24', 'Ocotepeque', 'Tegucigalpa', 'UserRed', '$2y$10$iPHraJdwCzZsU0pPP5.ga.sSG8bpXaLfClShlAorTkP.GlhYxVezu', 'david.valerianoc@gmail.com', 'Elige una opción', 'Res. Aleman 2da Etapa Bloque Ll', 'gbo6hoors68p0d1qss8bmggntk', 1, '2025-03-24 17:50:06'),
(10, '0801198000123', 'RP00123', '', 'Prueba', 'M', '2025-06-26', 'Atlantida', 'Tegucigalpa', 'demo', '$2y$10$VTlQkpdRH42lyQCrqQEu3ud1fcvt5zPhZ88UG/eZATqaKbJZc3lnC', 'david.valerianoc@gmail.com', 'Retail', 'Res. Aleman 2da Etapa Bloque Ll', '', 1, '2025-06-26 16:27:28'),
(16, '0801-2003-14432', 'RP14432', 'RP09601', 'Eymi Ramos', 'F', '2003-05-14', 'Francisco Morazan', 'Tegucigalpa', 'Eramos', '$2y$10$fsPI4vTchs7CNIUH/YBYy.l.OhGANVSH2cBTm3p8o0jkyJWYrwHX.', 'david.valerianoc@gmail.com', 'Retail', 'Tegucigalpa', '17241497ab790f40576866385693b4b6', 1, '2026-04-10 21:33:07'),
(11, '08011987654', 'RP87654', '', 'David Valeriano C', 'M', '2025-06-27', 'Olancho', 'Tegucigalpa', 'root', '$2y$10$HVPtyqswJNcYBa9geb0Ic.kShmCAploluuGh3oQq0EVY0AJiDUqwG', 'david.valerianoc@gmail.com', 'Retail', 'Res. Aleman 2da Etapa Bloque', '2611d8a31a0f1416a793505a93e3c064', 1, '2025-07-30 17:29:09'),
(19, '1626198800116', 'RP00116', '', 'Leonardo antonio paredes rivera', 'M', '2026-02-02', 'Francisco Morazan', 'Tegucigalpa', 'Lparedes', '$2y$10$J2/muTKasBXihgJTf5UWOOsLcMyZfNOicFTJ8IFGG7bt6P7nDcGUm', 'agentes@multibox.hn', 'Agentes', '', '01be1e2e7d5113728667d3c8cd4f7c17', 1, '2026-02-23 21:15:50'),
(18, '0801-1977-11802', 'RP11802', '', 'Rivaldo Abraham Casco Betancourth', 'M', '2026-01-15', 'Francisco Morazan', 'Tegucigalpa', 'Rabraham', '$2y$10$HX3v6J5sYuJPPJe.F1brT.bb/kWiTRw6GNECChuR/6WcGOgilljF2', 'david.valerianoc@gmail.com', 'Retail', '', '', 1, '2026-01-15 16:13:39'),
(17, '0801-2005-04256', 'RP04256', 'RP09601', 'Alejandra Fiorella Machado Canales', 'F', '2026-01-15', 'Francisco Morazan', 'Tegucigalpa', 'Amachado', '$2y$10$i9AuUwApSKfcHtKi4D/YyuQ.Tcj6w.C2Q5MLpSCGQDi/gduNLqRaS', 'david.valerianoc@gmail.com', 'Retail', '', '3db396629f5910e452045eea5d47ba17', 1, '2026-03-06 17:31:29');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `Usuarios`
--

CREATE TABLE `Usuarios` (
  `CodUsuario` int(11) NOT NULL,
  `casillero` varchar(60) NOT NULL,
  `Usuario` varchar(20) NOT NULL,
  `Passw` varchar(60) NOT NULL,
  `NombreCompleto` varchar(90) NOT NULL,
  `Perfil` int(1) NOT NULL,
  `Estado` int(1) NOT NULL
) ENGINE=MyISAM DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Volcado de datos para la tabla `Usuarios`
--

INSERT INTO `Usuarios` (`CodUsuario`, `casillero`, `Usuario`, `Passw`, `NombreCompleto`, `Perfil`, `Estado`) VALUES
(34, 'MB0801198709601', '', 'Multibox%2024', 'David Valeriano', 1, 1),
(232, 'RP12347', '', 'RetailPlus%2024', 'David Valeriano', 2, 1),
(231, 'MB09603', '', 'RetailPlus%2024', 'David Valeriano', 2, 1),
(230, 'MB09691', '', 'Multibox%2024', 'David Valeriano', 2, 1),
(229, 'MB09605', '', 'Multibox%2024', 'David Valeriano', 2, 1),
(233, 'RP09607', 'FM-RP09607', 'RetailPlus%2024', 'David Valeriano', 2, 1),
(234, 'RP00001', 'FM-RP00001', 'RetailPlus%2024', 'Diana Casco', 2, 1),
(235, 'RP00002', 'FM-RP00002', 'RetailPlus%2024', 'Diana Casco', 2, 1);

--
-- Índices para tablas volcadas
--

--
-- Indices de la tabla `CategoriaProducto`
--
ALTER TABLE `CategoriaProducto`
  ADD PRIMARY KEY (`IdCategoria`);

--
-- Indices de la tabla `Clientes`
--
ALTER TABLE `Clientes`
  ADD PRIMARY KEY (`contador`);

--
-- Indices de la tabla `clientes`
--
ALTER TABLE `clientes`
  ADD PRIMARY KEY (`contador`);

--
-- Indices de la tabla `envios`
--
ALTER TABLE `envios`
  ADD PRIMARY KEY (`contador`);

--
-- Indices de la tabla `login`
--
ALTER TABLE `login`
  ADD PRIMARY KEY (`cont`);

--
-- Indices de la tabla `Productos`
--
ALTER TABLE `Productos`
  ADD PRIMARY KEY (`Contador`);

--
-- Indices de la tabla `Promociones`
--
ALTER TABLE `Promociones`
  ADD PRIMARY KEY (`contador`);

--
-- Indices de la tabla `ReporteGeneradosLog`
--
ALTER TABLE `ReporteGeneradosLog`
  ADD PRIMARY KEY (`contador`);

--
-- Indices de la tabla `seguimiento`
--
ALTER TABLE `seguimiento`
  ADD PRIMARY KEY (`contador`);

--
-- Indices de la tabla `Techos`
--
ALTER TABLE `Techos`
  ADD PRIMARY KEY (`contador`);

--
-- Indices de la tabla `Users`
--
ALTER TABLE `Users`
  ADD PRIMARY KEY (`contador`);

--
-- Indices de la tabla `Usuarios`
--
ALTER TABLE `Usuarios`
  ADD PRIMARY KEY (`CodUsuario`);

--
-- AUTO_INCREMENT de las tablas volcadas
--

--
-- AUTO_INCREMENT de la tabla `CategoriaProducto`
--
ALTER TABLE `CategoriaProducto`
  MODIFY `IdCategoria` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `Clientes`
--
ALTER TABLE `Clientes`
  MODIFY `contador` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=91;

--
-- AUTO_INCREMENT de la tabla `clientes`
--
ALTER TABLE `clientes`
  MODIFY `contador` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `envios`
--
ALTER TABLE `envios`
  MODIFY `contador` int(7) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=96;

--
-- AUTO_INCREMENT de la tabla `login`
--
ALTER TABLE `login`
  MODIFY `cont` int(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT de la tabla `Productos`
--
ALTER TABLE `Productos`
  MODIFY `Contador` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT de la tabla `Promociones`
--
ALTER TABLE `Promociones`
  MODIFY `contador` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT de la tabla `ReporteGeneradosLog`
--
ALTER TABLE `ReporteGeneradosLog`
  MODIFY `contador` int(7) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT de la tabla `seguimiento`
--
ALTER TABLE `seguimiento`
  MODIFY `contador` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT de la tabla `Techos`
--
ALTER TABLE `Techos`
  MODIFY `contador` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT de la tabla `Users`
--
ALTER TABLE `Users`
  MODIFY `contador` int(7) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=20;

--
-- AUTO_INCREMENT de la tabla `Usuarios`
--
ALTER TABLE `Usuarios`
  MODIFY `CodUsuario` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=236;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
