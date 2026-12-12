-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1:3306
-- Generation Time: Dec 12, 2026 at 06:10 AM
-- Server version: 8.4.7
-- PHP Version: 8.2.29

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `panaderia`
--

-- --------------------------------------------------------

--
-- Table structure for table `cache`
--

DROP TABLE IF EXISTS `cache`;
CREATE TABLE IF NOT EXISTS `cache` (
  `key` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `value` mediumtext CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `expiration` int NOT NULL,
  PRIMARY KEY (`key`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `cache`
--

INSERT INTO `cache` (`key`, `value`, `expiration`) VALUES
('laravel_cache_spatie.permission.cache', 'a:3:{s:5:\"alias\";a:4:{s:1:\"a\";s:2:\"id\";s:1:\"b\";s:4:\"name\";s:1:\"c\";s:10:\"guard_name\";s:1:\"r\";s:5:\"roles\";}s:11:\"permissions\";a:51:{i:0;a:4:{s:1:\"a\";i:1;s:1:\"b\";s:13:\"dashboard.ver\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:4:{i:0;i:1;i:1;i:2;i:2;i:3;i:3;i:5;}}i:1;a:4:{s:1:\"a\";i:2;s:1:\"b\";s:12:\"usuarios.ver\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:1;}}i:2;a:4:{s:1:\"a\";i:3;s:1:\"b\";s:14:\"usuarios.crear\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:1;}}i:3;a:4:{s:1:\"a\";i:4;s:1:\"b\";s:15:\"usuarios.editar\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:1;}}i:4;a:4:{s:1:\"a\";i:5;s:1:\"b\";s:17:\"usuarios.eliminar\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:1;}}i:5;a:4:{s:1:\"a\";i:6;s:1:\"b\";s:9:\"roles.ver\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:1;}}i:6;a:4:{s:1:\"a\";i:7;s:1:\"b\";s:11:\"roles.crear\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:1;}}i:7;a:4:{s:1:\"a\";i:8;s:1:\"b\";s:12:\"roles.editar\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:1;}}i:8;a:4:{s:1:\"a\";i:9;s:1:\"b\";s:14:\"roles.eliminar\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:1;}}i:9;a:4:{s:1:\"a\";i:10;s:1:\"b\";s:22:\"roles.asignar_permisos\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:1;}}i:10;a:4:{s:1:\"a\";i:11;s:1:\"b\";s:13:\"productos.ver\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:3:{i:0;i:1;i:1;i:2;i:2;i:3;}}i:11;a:4:{s:1:\"a\";i:12;s:1:\"b\";s:15:\"productos.crear\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:1;}}i:12;a:4:{s:1:\"a\";i:13;s:1:\"b\";s:16:\"productos.editar\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:1;}}i:13;a:4:{s:1:\"a\";i:14;s:1:\"b\";s:17:\"productos.activar\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:1;}}i:14;a:4:{s:1:\"a\";i:15;s:1:\"b\";s:20:\"productos.desactivar\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:1;}}i:15;a:4:{s:1:\"a\";i:16;s:1:\"b\";s:11:\"insumos.ver\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:3:{i:0;i:1;i:1;i:2;i:2;i:3;}}i:16;a:4:{s:1:\"a\";i:17;s:1:\"b\";s:13:\"insumos.crear\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:1;}}i:17;a:4:{s:1:\"a\";i:18;s:1:\"b\";s:14:\"insumos.editar\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:1;}}i:18;a:4:{s:1:\"a\";i:19;s:1:\"b\";s:15:\"insumos.activar\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:1;}}i:19;a:4:{s:1:\"a\";i:20;s:1:\"b\";s:18:\"insumos.desactivar\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:1;}}i:20;a:4:{s:1:\"a\";i:21;s:1:\"b\";s:15:\"proveedores.ver\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:1;}}i:21;a:4:{s:1:\"a\";i:22;s:1:\"b\";s:17:\"proveedores.crear\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:1;}}i:22;a:4:{s:1:\"a\";i:23;s:1:\"b\";s:18:\"proveedores.editar\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:1;}}i:23;a:4:{s:1:\"a\";i:24;s:1:\"b\";s:20:\"proveedores.eliminar\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:1;}}i:24;a:4:{s:1:\"a\";i:25;s:1:\"b\";s:11:\"compras.ver\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:1;}}i:25;a:4:{s:1:\"a\";i:26;s:1:\"b\";s:13:\"compras.crear\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:1;}}i:26;a:4:{s:1:\"a\";i:27;s:1:\"b\";s:14:\"compras.editar\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:1;}}i:27;a:4:{s:1:\"a\";i:28;s:1:\"b\";s:17:\"compras.confirmar\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:1;}}i:28;a:4:{s:1:\"a\";i:29;s:1:\"b\";s:14:\"compras.anular\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:1;}}i:29;a:4:{s:1:\"a\";i:30;s:1:\"b\";s:14:\"inventario.ver\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:3:{i:0;i:1;i:1;i:2;i:2;i:3;}}i:30;a:4:{s:1:\"a\";i:31;s:1:\"b\";s:22:\"inventario.movimientos\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:1;}}i:31;a:4:{s:1:\"a\";i:32;s:1:\"b\";s:18:\"inventario.ajustar\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:1;}}i:32;a:4:{s:1:\"a\";i:33;s:1:\"b\";s:8:\"caja.ver\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:2:{i:0;i:1;i:1;i:5;}}i:33;a:4:{s:1:\"a\";i:34;s:1:\"b\";s:10:\"caja.abrir\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:2:{i:0;i:1;i:1;i:5;}}i:34;a:4:{s:1:\"a\";i:35;s:1:\"b\";s:26:\"caja.registrar_movimientos\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:2:{i:0;i:1;i:1;i:5;}}i:35;a:4:{s:1:\"a\";i:36;s:1:\"b\";s:11:\"caja.cerrar\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:2:{i:0;i:1;i:1;i:5;}}i:36;a:4:{s:1:\"a\";i:37;s:1:\"b\";s:12:\"caja.reabrir\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:1;}}i:37;a:4:{s:1:\"a\";i:38;s:1:\"b\";s:14:\"produccion.ver\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:3:{i:0;i:1;i:1;i:2;i:2;i:3;}}i:38;a:4:{s:1:\"a\";i:39;s:1:\"b\";s:20:\"produccion.registrar\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:3:{i:0;i:1;i:1;i:2;i:2;i:3;}}i:39;a:4:{s:1:\"a\";i:40;s:1:\"b\";s:20:\"produccion.finalizar\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:2:{i:0;i:1;i:1;i:2;}}i:40;a:4:{s:1:\"a\";i:41;s:1:\"b\";s:10:\"ventas.ver\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:2:{i:0;i:1;i:1;i:5;}}i:41;a:4:{s:1:\"a\";i:42;s:1:\"b\";s:12:\"ventas.crear\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:2:{i:0;i:1;i:1;i:5;}}i:42;a:4:{s:1:\"a\";i:43;s:1:\"b\";s:13:\"ventas.anular\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:1;}}i:43;a:4:{s:1:\"a\";i:44;s:1:\"b\";s:19:\"ventas.devoluciones\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:1;}}i:44;a:4:{s:1:\"a\";i:45;s:1:\"b\";s:12:\"reportes.ver\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:1;}}i:45;a:4:{s:1:\"a\";i:46;s:1:\"b\";s:17:\"reportes.exportar\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:1;}}i:46;a:4:{s:1:\"a\";i:47;s:1:\"b\";s:15:\"medios_pago.ver\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:1;}}i:47;a:4:{s:1:\"a\";i:48;s:1:\"b\";s:23:\"medios_pago.administrar\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:1;}}i:48;a:4:{s:1:\"a\";i:49;s:1:\"b\";s:16:\"compras.eliminar\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:1;}}i:49;a:4:{s:1:\"a\";i:50;s:1:\"b\";s:22:\"repartidor.ver_pedidos\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:2:{i:0;i:1;i:1;i:6;}}i:50;a:4:{s:1:\"a\";i:51;s:1:\"b\";s:29:\"repartidor.actualizar_entrega\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:2:{i:0;i:1;i:1;i:6;}}}s:5:\"roles\";a:5:{i:0;a:3:{s:1:\"a\";i:1;s:1:\"b\";s:13:\"administrador\";s:1:\"c\";s:3:\"web\";}i:1;a:3:{s:1:\"a\";i:2;s:1:\"b\";s:16:\"maestro_panadero\";s:1:\"c\";s:3:\"web\";}i:2;a:3:{s:1:\"a\";i:3;s:1:\"b\";s:8:\"ayudante\";s:1:\"c\";s:3:\"web\";}i:3;a:3:{s:1:\"a\";i:5;s:1:\"b\";s:14:\"encargado_caja\";s:1:\"c\";s:3:\"web\";}i:4;a:3:{s:1:\"a\";i:6;s:1:\"b\";s:10:\"repartidor\";s:1:\"c\";s:3:\"web\";}}}', 1797102205);

-- --------------------------------------------------------

--
-- Table structure for table `cache_locks`
--

DROP TABLE IF EXISTS `cache_locks`;
CREATE TABLE IF NOT EXISTS `cache_locks` (
  `key` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `owner` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `expiration` int NOT NULL,
  PRIMARY KEY (`key`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `cajas`
--

DROP TABLE IF EXISTS `cajas`;
CREATE TABLE IF NOT EXISTS `cajas` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `fecha` date NOT NULL,
  `usuario_apertura_id` bigint UNSIGNED NOT NULL,
  `usuario_cierre_id` bigint UNSIGNED DEFAULT NULL,
  `monto_apertura` decimal(14,2) NOT NULL DEFAULT '0.00',
  `monto_esperado` decimal(14,2) NOT NULL DEFAULT '0.00',
  `monto_cierre` decimal(14,2) DEFAULT NULL,
  `diferencia` decimal(14,2) DEFAULT NULL,
  `estado` varchar(20) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'abierta',
  `abierta_en` timestamp NULL DEFAULT NULL,
  `cerrada_en` timestamp NULL DEFAULT NULL,
  `observaciones` varchar(500) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `cajas_fecha_unique` (`fecha`),
  KEY `cajas_usuario_apertura_id_foreign` (`usuario_apertura_id`),
  KEY `cajas_usuario_cierre_id_foreign` (`usuario_cierre_id`),
  KEY `cajas_estado_fecha_index` (`estado`,`fecha`)
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `cajas`
--

INSERT INTO `cajas` (`id`, `fecha`, `usuario_apertura_id`, `usuario_cierre_id`, `monto_apertura`, `monto_esperado`, `monto_cierre`, `diferencia`, `estado`, `abierta_en`, `cerrada_en`, `observaciones`, `created_at`, `updated_at`) VALUES
(3, '2026-12-03', 1, NULL, 0.00, 2.00, NULL, NULL, 'abierta', '2026-12-03 12:41:29', NULL, NULL, '2026-12-03 12:41:29', '2026-12-03 15:25:30'),
(4, '2026-12-11', 1, NULL, 100.00, 100.00, NULL, NULL, 'abierta', '2026-12-11 14:09:11', NULL, NULL, '2026-12-11 14:09:11', '2026-12-12 02:38:31'),
(5, '2026-12-12', 1, NULL, 0.00, 0.00, NULL, NULL, 'abierta', '2026-12-12 05:49:56', NULL, NULL, '2026-12-12 05:49:56', '2026-12-12 05:49:56');

-- --------------------------------------------------------

--
-- Table structure for table `categorias`
--

DROP TABLE IF EXISTS `categorias`;
CREATE TABLE IF NOT EXISTS `categorias` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `nombre` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `tipo` enum('producto','insumo') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `descripcion` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `activo` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `categorias_tipo_nombre_unique` (`tipo`,`nombre`)
) ENGINE=InnoDB AUTO_INCREMENT=14 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `categorias`
--

INSERT INTO `categorias` (`id`, `nombre`, `tipo`, `descripcion`, `activo`, `created_at`, `updated_at`) VALUES
(5, 'Panes', 'producto', 'Productos de panadería elaborados a base de harina y otros ingredientes.', 1, '2026-11-25 01:57:44', '2026-11-26 15:24:08'),
(7, 'Materia prima', 'insumo', 'Ingredientes básicos utilizados en la elaboración de productos de panadería.', 1, '2026-11-26 15:22:35', '2026-11-26 15:22:35'),
(8, 'Leudantes', 'insumo', 'Ingredientes utilizados para favorecer el crecimiento y fermentación de las masas.', 1, '2026-11-26 15:22:54', '2026-11-26 15:22:54'),
(9, 'Grasas y aceites', 'insumo', 'Ingredientes grasos utilizados para mejorar la textura, suavidad y sabor de los productos.', 1, '2026-11-26 15:23:17', '2026-12-03 00:34:22'),
(10, 'Otros insumos', 'insumo', 'Materiales e ingredientes complementarios utilizados en la producción.', 1, '2026-11-26 15:23:33', '2026-11-26 15:23:33'),
(11, 'Pasteles y tortas', 'producto', 'Productos horneados de repostería elaborados con diferentes ingredientes y preparaciones.', 1, '2026-11-26 15:24:37', '2026-12-12 00:10:39');

-- --------------------------------------------------------

--
-- Table structure for table `clientes`
--

DROP TABLE IF EXISTS `clientes`;
CREATE TABLE IF NOT EXISTS `clientes` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `user_id` bigint UNSIGNED NOT NULL,
  `celular` varchar(20) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `direccion` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `clientes_user_id_unique` (`user_id`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `clientes`
--

INSERT INTO `clientes` (`id`, `user_id`, `celular`, `direccion`, `created_at`, `updated_at`) VALUES
(1, 2, '999999999', 'Dirección de prueba', '2026-11-24 01:07:42', '2026-11-24 01:07:42'),
(2, 3, '959239204', NULL, '2026-11-24 01:48:05', '2026-11-24 01:48:05'),
(3, 7, NULL, NULL, '2026-11-26 12:24:59', '2026-11-26 12:24:59');

-- --------------------------------------------------------

--
-- Table structure for table `compras`
--

DROP TABLE IF EXISTS `compras`;
CREATE TABLE IF NOT EXISTS `compras` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `codigo` varchar(40) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `proveedor_id` bigint UNSIGNED NOT NULL,
  `usuario_id` bigint UNSIGNED DEFAULT NULL,
  `fecha_compra` date NOT NULL,
  `tipo_documento` varchar(30) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `numero_documento` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `observaciones` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `subtotal` decimal(14,2) NOT NULL DEFAULT '0.00',
  `total` decimal(14,2) NOT NULL DEFAULT '0.00',
  `estado` varchar(20) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'pendiente',
  `confirmada_en` datetime DEFAULT NULL,
  `anulada_en` datetime DEFAULT NULL,
  `motivo_anulacion` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `compras_codigo_unique` (`codigo`),
  KEY `compras_usuario_id_foreign` (`usuario_id`),
  KEY `compras_estado_fecha_compra_index` (`estado`,`fecha_compra`),
  KEY `compras_proveedor_id_index` (`proveedor_id`)
) ENGINE=InnoDB AUTO_INCREMENT=12 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `compras`
--

INSERT INTO `compras` (`id`, `codigo`, `proveedor_id`, `usuario_id`, `fecha_compra`, `tipo_documento`, `numero_documento`, `observaciones`, `subtotal`, `total`, `estado`, `confirmada_en`, `anulada_en`, `motivo_anulacion`, `created_at`, `updated_at`) VALUES
(6, 'COMP-20261126191738-D9CB8E', 9, 1, '2026-11-26', NULL, NULL, NULL, 350.00, 350.00, 'pendiente', NULL, NULL, NULL, '2026-11-27 00:17:38', '2026-11-27 00:17:38'),
(7, 'COMP-20261126191829-ACF00E', 10, 1, '2026-11-26', NULL, NULL, NULL, 174.00, 174.00, 'pendiente', NULL, NULL, NULL, '2026-11-27 00:18:29', '2026-11-27 00:25:49'),
(8, 'COMP-20261126202657-B27DAE', 9, 1, '2026-11-26', NULL, NULL, NULL, 200.00, 200.00, 'pendiente', NULL, NULL, NULL, '2026-11-27 01:26:57', '2026-11-27 01:27:59'),
(9, 'COMP-20261126203156-2B37F7', 9, 1, '2026-11-26', NULL, NULL, NULL, 350.00, 350.00, 'pendiente', NULL, NULL, NULL, '2026-11-27 01:31:56', '2026-11-27 01:31:56'),
(10, 'COMP-20261126203808-58D309', 10, 1, '2026-11-26', NULL, NULL, NULL, 374.00, 374.00, 'pendiente', NULL, NULL, NULL, '2026-11-27 01:38:08', '2026-11-27 01:38:08'),
(11, 'COMP-20261211090633-968722', 10, 1, '2026-12-11', NULL, NULL, NULL, 300.00, 300.00, 'confirmada', '2026-12-11 09:06:51', NULL, NULL, '2026-12-11 14:06:33', '2026-12-11 14:06:51');

-- --------------------------------------------------------

--
-- Table structure for table `compra_detalles`
--

DROP TABLE IF EXISTS `compra_detalles`;
CREATE TABLE IF NOT EXISTS `compra_detalles` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `compra_id` bigint UNSIGNED NOT NULL,
  `insumo_id` bigint UNSIGNED NOT NULL,
  `presentacion_id` bigint UNSIGNED DEFAULT NULL,
  `presentacion_nombre` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `tipo_contenido` varchar(20) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `cantidad_presentaciones` decimal(14,4) NOT NULL,
  `cantidad_contenido` decimal(14,4) DEFAULT NULL,
  `unidad_medida_id` bigint UNSIGNED DEFAULT NULL,
  `unidad_medida_nombre` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `unidad_medida_abreviatura` varchar(15) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `unidades_por_presentacion` decimal(14,4) DEFAULT NULL,
  `gramos_por_unidad` decimal(14,4) DEFAULT NULL,
  `cantidad_base` decimal(14,4) NOT NULL,
  `costo_presentacion` decimal(14,4) NOT NULL,
  `costo_unitario_base` decimal(14,4) NOT NULL,
  `subtotal` decimal(14,2) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `compra_detalles_insumo_id_foreign` (`insumo_id`),
  KEY `compra_detalles_presentacion_id_foreign` (`presentacion_id`),
  KEY `compra_detalles_unidad_medida_id_foreign` (`unidad_medida_id`),
  KEY `compra_detalles_compra_id_insumo_id_index` (`compra_id`,`insumo_id`)
) ENGINE=InnoDB AUTO_INCREMENT=22 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `compra_detalles`
--

INSERT INTO `compra_detalles` (`id`, `compra_id`, `insumo_id`, `presentacion_id`, `presentacion_nombre`, `tipo_contenido`, `cantidad_presentaciones`, `cantidad_contenido`, `unidad_medida_id`, `unidad_medida_nombre`, `unidad_medida_abreviatura`, `unidades_por_presentacion`, `gramos_por_unidad`, `cantidad_base`, `costo_presentacion`, `costo_unitario_base`, `subtotal`, `created_at`, `updated_at`) VALUES
(7, 6, 4, 5, 'Caja de 50 unds.', 'compuesta', 1.0000, 500.0000, 7, 'gramo', 'g', 50.0000, NULL, 25000.0000, 350.0000, 0.0140, 350.00, '2026-11-27 00:17:38', '2026-11-27 00:17:38'),
(14, 7, 4, 5, 'Caja de 50 unds.', 'compuesta', 1.0000, 500.0000, 7, 'gramo', 'g', 50.0000, NULL, 25000.0000, 150.0000, 0.0060, 150.00, '2026-11-27 00:37:07', '2026-11-27 00:37:07'),
(15, 7, 7, 8, 'Saco de 24 unds.', 'compuesta', 1.0000, 1.0000, 1, 'Kilogramo', 'kg', 24.0000, NULL, 24000.0000, 24.0000, 0.0010, 24.00, '2026-11-27 00:37:07', '2026-11-27 00:37:07'),
(17, 8, 1, 1, 'Saco de 50 kg', 'medida', 1.0000, 50.0000, 1, 'Kilogramo', 'kg', NULL, NULL, 50.0000, 200.0000, 4.0000, 200.00, '2026-11-27 01:27:59', '2026-11-27 01:27:59'),
(18, 9, 4, 5, 'Caja de 50 unds.', 'compuesta', 1.0000, 500.0000, 7, 'gramo', 'g', 50.0000, NULL, 25000.0000, 350.0000, 0.0140, 350.00, '2026-11-27 01:31:56', '2026-11-27 01:31:56'),
(19, 10, 4, 5, 'Caja de 50 unds.', 'compuesta', 1.0000, 500.0000, 7, 'gramo', 'g', 50.0000, NULL, 25000.0000, 350.0000, 0.0140, 350.00, '2026-11-27 01:38:08', '2026-11-27 01:38:08'),
(20, 10, 7, 8, 'Saco de 24 unds.', 'compuesta', 1.0000, 1.0000, 1, 'Kilogramo', 'kg', 24.0000, NULL, 24000.0000, 24.0000, 0.0010, 24.00, '2026-11-27 01:38:08', '2026-11-27 01:38:08'),
(21, 11, 9, 10, 'und.', 'medida', 100.0000, 10.0000, 7, 'gramo', 'g', NULL, NULL, 1000.0000, 3.0000, 0.3000, 300.00, '2026-12-11 14:06:33', '2026-12-11 14:06:33');

-- --------------------------------------------------------

--
-- Table structure for table `comprobantes`
--

DROP TABLE IF EXISTS `comprobantes`;
CREATE TABLE IF NOT EXISTS `comprobantes` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `venta_id` bigint UNSIGNED NOT NULL,
  `serie` varchar(10) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'T001',
  `correlativo` bigint UNSIGNED NOT NULL,
  `numero` varchar(30) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `emitido_en` timestamp NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `comprobantes_serie_correlativo_unique` (`serie`,`correlativo`),
  UNIQUE KEY `comprobantes_venta_id_unique` (`venta_id`),
  UNIQUE KEY `comprobantes_numero_unique` (`numero`)
) ENGINE=InnoDB AUTO_INCREMENT=12 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `comprobantes`
--

INSERT INTO `comprobantes` (`id`, `venta_id`, `serie`, `correlativo`, `numero`, `emitido_en`, `created_at`, `updated_at`) VALUES
(5, 5, 'T001', 1, 'T001-00000001', '2026-12-03 13:02:43', '2026-12-03 13:02:43', '2026-12-03 13:02:43'),
(6, 6, 'T001', 2, 'T001-00000002', '2026-12-03 15:17:36', '2026-12-03 15:17:36', '2026-12-03 15:17:36'),
(7, 7, 'T001', 3, 'T001-00000003', '2026-12-03 15:19:34', '2026-12-03 15:19:34', '2026-12-03 15:19:34'),
(8, 8, 'T001', 4, 'T001-00000004', '2026-12-03 15:22:36', '2026-12-03 15:22:36', '2026-12-03 15:22:36'),
(9, 9, 'T001', 5, 'T001-00000005', '2026-12-03 15:24:55', '2026-12-03 15:24:55', '2026-12-03 15:24:55'),
(10, 10, 'T001', 6, 'T001-00000006', '2026-12-11 14:09:57', '2026-12-11 14:09:57', '2026-12-11 14:09:57'),
(11, 11, 'T001', 7, 'T001-00000007', '2026-12-11 17:22:27', '2026-12-11 17:22:27', '2026-12-11 17:22:27');

-- --------------------------------------------------------

--
-- Table structure for table `configuracion_contactos`
--

DROP TABLE IF EXISTS `configuracion_contactos`;
CREATE TABLE IF NOT EXISTS `configuracion_contactos` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `whatsapp` varchar(30) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `telefono` varchar(30) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `facebook_url` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `instagram_url` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `tiktok_url` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `youtube_url` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `mensaje_whatsapp` varchar(500) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `whatsapp_activo` tinyint(1) NOT NULL DEFAULT '0',
  `telefono_activo` tinyint(1) NOT NULL DEFAULT '0',
  `facebook_activo` tinyint(1) NOT NULL DEFAULT '0',
  `instagram_activo` tinyint(1) NOT NULL DEFAULT '0',
  `tiktok_activo` tinyint(1) NOT NULL DEFAULT '0',
  `youtube_activo` tinyint(1) NOT NULL DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `configuracion_contactos`
--

INSERT INTO `configuracion_contactos` (`id`, `whatsapp`, `telefono`, `facebook_url`, `instagram_url`, `tiktok_url`, `youtube_url`, `mensaje_whatsapp`, `whatsapp_activo`, `telefono_activo`, `facebook_activo`, `instagram_activo`, `tiktok_activo`, `youtube_activo`, `created_at`, `updated_at`) VALUES
(1, '51959341368', NULL, 'https://www.facebook.com/?locale=es_LA', 'https://www.instagram.com/', 'https://www.tiktok.com/explore?lang=es', 'https://www.youtube.com/', 'Hola, quisiera más información', 1, 0, 1, 1, 1, 1, '2026-12-12 00:25:52', '2026-12-12 00:55:58');

-- --------------------------------------------------------

--
-- Table structure for table `configuracion_pagos`
--

DROP TABLE IF EXISTS `configuracion_pagos`;
CREATE TABLE IF NOT EXISTS `configuracion_pagos` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `numero_yape` varchar(30) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `qr_path` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `activo` tinyint(1) NOT NULL DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `configuracion_pagos`
--

INSERT INTO `configuracion_pagos` (`id`, `numero_yape`, `qr_path`, `activo`, `created_at`, `updated_at`) VALUES
(1, '959341368', 'configuracion-pagos/OodxGnx5DkMiOC6MGd0HQ2HJnx6hursDQUP46zLQ.jpg', 1, '2026-11-27 12:27:37', '2026-11-27 14:03:02');

-- --------------------------------------------------------

--
-- Table structure for table `configuracion_pedidos`
--

DROP TABLE IF EXISTS `configuracion_pedidos`;
CREATE TABLE IF NOT EXISTS `configuracion_pedidos` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `maximo_sin_adelanto` decimal(14,2) NOT NULL DEFAULT '30.00',
  `monto_desde_adelanto` decimal(14,2) NOT NULL DEFAULT '50.00',
  `adelanto_minimo_intermedio` decimal(14,2) NOT NULL DEFAULT '10.00',
  `porcentaje_adelanto` decimal(5,2) NOT NULL DEFAULT '50.00',
  `permitir_pagos_parciales` tinyint(1) NOT NULL DEFAULT '1',
  `permitir_efectivo` tinyint(1) NOT NULL DEFAULT '1',
  `permitir_yape` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `costo_delivery` decimal(10,2) NOT NULL DEFAULT '3.00',
  `delivery_activo` tinyint(1) NOT NULL DEFAULT '1',
  `pedidos_activos` tinyint(1) NOT NULL DEFAULT '1',
  `horario_recepcion` json DEFAULT NULL,
  `horario_recojo` json DEFAULT NULL,
  `horario_delivery` json DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `configuracion_pedidos`
--

INSERT INTO `configuracion_pedidos` (`id`, `maximo_sin_adelanto`, `monto_desde_adelanto`, `adelanto_minimo_intermedio`, `porcentaje_adelanto`, `permitir_pagos_parciales`, `permitir_efectivo`, `permitir_yape`, `created_at`, `updated_at`, `costo_delivery`, `delivery_activo`, `pedidos_activos`, `horario_recepcion`, `horario_recojo`, `horario_delivery`) VALUES
(1, 20.00, 50.00, 10.00, 50.00, 0, 1, 1, '2026-11-27 12:53:12', '2026-12-12 02:33:49', 3.00, 1, 1, '{\"lunes\": {\"activo\": true, \"hora_fin\": null, \"hora_inicio\": null, \"todo_el_dia\": true}, \"jueves\": {\"activo\": true, \"hora_fin\": null, \"hora_inicio\": null, \"todo_el_dia\": true}, \"martes\": {\"activo\": true, \"hora_fin\": null, \"hora_inicio\": null, \"todo_el_dia\": true}, \"sabado\": {\"activo\": true, \"hora_fin\": null, \"hora_inicio\": null, \"todo_el_dia\": true}, \"domingo\": {\"activo\": true, \"hora_fin\": null, \"hora_inicio\": null, \"todo_el_dia\": true}, \"viernes\": {\"activo\": true, \"hora_fin\": null, \"hora_inicio\": null, \"todo_el_dia\": true}, \"miercoles\": {\"activo\": true, \"hora_fin\": null, \"hora_inicio\": null, \"todo_el_dia\": true}}', '{\"lunes\": {\"activo\": true, \"hora_fin\": null, \"hora_inicio\": null, \"todo_el_dia\": true}, \"jueves\": {\"activo\": true, \"hora_fin\": null, \"hora_inicio\": null, \"todo_el_dia\": true}, \"martes\": {\"activo\": true, \"hora_fin\": null, \"hora_inicio\": null, \"todo_el_dia\": true}, \"sabado\": {\"activo\": false, \"hora_fin\": null, \"hora_inicio\": null, \"todo_el_dia\": false}, \"domingo\": {\"activo\": true, \"hora_fin\": null, \"hora_inicio\": null, \"todo_el_dia\": true}, \"viernes\": {\"activo\": true, \"hora_fin\": null, \"hora_inicio\": null, \"todo_el_dia\": true}, \"miercoles\": {\"activo\": true, \"hora_fin\": null, \"hora_inicio\": null, \"todo_el_dia\": true}}', '{\"lunes\": {\"activo\": true, \"hora_fin\": null, \"hora_inicio\": null, \"todo_el_dia\": true}, \"jueves\": {\"activo\": true, \"hora_fin\": null, \"hora_inicio\": null, \"todo_el_dia\": true}, \"martes\": {\"activo\": true, \"hora_fin\": null, \"hora_inicio\": null, \"todo_el_dia\": true}, \"sabado\": {\"activo\": false, \"hora_fin\": null, \"hora_inicio\": null, \"todo_el_dia\": false}, \"domingo\": {\"activo\": true, \"hora_fin\": null, \"hora_inicio\": null, \"todo_el_dia\": true}, \"viernes\": {\"activo\": true, \"hora_fin\": null, \"hora_inicio\": null, \"todo_el_dia\": true}, \"miercoles\": {\"activo\": true, \"hora_fin\": null, \"hora_inicio\": null, \"todo_el_dia\": true}}');

-- --------------------------------------------------------

--
-- Table structure for table `failed_jobs`
--

DROP TABLE IF EXISTS `failed_jobs`;
CREATE TABLE IF NOT EXISTS `failed_jobs` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `uuid` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `connection` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `queue` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `payload` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `exception` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `historial_costos_insumos`
--

DROP TABLE IF EXISTS `historial_costos_insumos`;
CREATE TABLE IF NOT EXISTS `historial_costos_insumos` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `insumo_id` bigint UNSIGNED NOT NULL,
  `usuario_id` bigint UNSIGNED DEFAULT NULL,
  `costo_anterior` decimal(14,4) NOT NULL,
  `costo_nuevo` decimal(14,4) NOT NULL,
  `observacion` varchar(500) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `historial_costos_insumos_usuario_id_foreign` (`usuario_id`),
  KEY `historial_costos_insumos_insumo_id_created_at_index` (`insumo_id`,`created_at`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `historial_costos_insumos`
--

INSERT INTO `historial_costos_insumos` (`id`, `insumo_id`, `usuario_id`, `costo_anterior`, `costo_nuevo`, `observacion`, `created_at`, `updated_at`) VALUES
(1, 4, 1, 0.0000, 0.0140, 'Costo registrado durante el inventario inicial.', '2026-12-03 02:46:38', '2026-12-03 02:46:38'),
(2, 6, 1, 0.0000, 3.0000, 'Costo registrado durante el inventario inicial.', '2026-12-03 02:46:38', '2026-12-03 02:46:38'),
(3, 7, 1, 0.0000, 0.0010, 'Costo registrado durante el inventario inicial.', '2026-12-03 02:46:38', '2026-12-03 02:46:38'),
(4, 9, 1, 0.0000, 0.2500, 'Costo registrado durante el inventario inicial.', '2026-12-03 02:46:38', '2026-12-03 02:46:38');

-- --------------------------------------------------------

--
-- Table structure for table `insumos`
--

DROP TABLE IF EXISTS `insumos`;
CREATE TABLE IF NOT EXISTS `insumos` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `categoria_id` bigint UNSIGNED NOT NULL,
  `unidad_medida_id` bigint UNSIGNED NOT NULL,
  `nombre` varchar(150) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `descripcion` varchar(500) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `costo_unitario` decimal(14,4) NOT NULL DEFAULT '0.0000',
  `stock_actual` decimal(14,4) NOT NULL DEFAULT '0.0000',
  `activo` tinyint(1) NOT NULL DEFAULT '1',
  `controla_stock` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `insumos_categoria_id_foreign` (`categoria_id`),
  KEY `insumos_unidad_medida_id_foreign` (`unidad_medida_id`),
  KEY `insumos_activo_nombre_index` (`activo`,`nombre`)
) ENGINE=InnoDB AUTO_INCREMENT=10 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `insumos`
--

INSERT INTO `insumos` (`id`, `categoria_id`, `unidad_medida_id`, `nombre`, `descripcion`, `costo_unitario`, `stock_actual`, `activo`, `controla_stock`, `created_at`, `updated_at`) VALUES
(1, 7, 1, 'Harina', NULL, 4.0000, 470.9000, 1, 1, '2026-11-25 01:59:22', '2026-12-11 14:16:16'),
(4, 8, 7, 'Levadura', NULL, 0.0140, 24692.5000, 1, 1, '2026-11-26 17:10:50', '2026-12-11 14:16:16'),
(5, 7, 2, 'Agua', NULL, 0.0000, 0.0000, 1, 0, '2026-11-26 17:13:11', '2026-12-03 03:00:09'),
(6, 7, 1, 'Azucar', NULL, 3.0000, 99.4150, 1, 1, '2026-11-26 17:13:29', '2026-12-11 14:16:16'),
(7, 7, 7, 'Sal', NULL, 0.0010, 23484.9300, 1, 1, '2026-11-26 17:14:06', '2026-12-11 14:16:16'),
(8, 7, 1, 'Harina de trigo', NULL, 0.0000, 0.0000, 1, 1, '2026-11-26 23:42:58', '2026-11-26 23:42:58'),
(9, 9, 7, 'Mantequilla', NULL, 0.2927, 170.0000, 1, 1, '2026-11-26 23:47:39', '2026-12-11 14:07:59');

-- --------------------------------------------------------

--
-- Table structure for table `jobs`
--

DROP TABLE IF EXISTS `jobs`;
CREATE TABLE IF NOT EXISTS `jobs` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `queue` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `payload` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `attempts` tinyint UNSIGNED NOT NULL,
  `reserved_at` int UNSIGNED DEFAULT NULL,
  `available_at` int UNSIGNED NOT NULL,
  `created_at` int UNSIGNED NOT NULL,
  PRIMARY KEY (`id`),
  KEY `jobs_queue_index` (`queue`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `job_batches`
--

DROP TABLE IF EXISTS `job_batches`;
CREATE TABLE IF NOT EXISTS `job_batches` (
  `id` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `total_jobs` int NOT NULL,
  `pending_jobs` int NOT NULL,
  `failed_jobs` int NOT NULL,
  `failed_job_ids` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `options` mediumtext CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `cancelled_at` int DEFAULT NULL,
  `created_at` int NOT NULL,
  `finished_at` int DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `medios_pago`
--

DROP TABLE IF EXISTS `medios_pago`;
CREATE TABLE IF NOT EXISTS `medios_pago` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `nombre` varchar(20) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `activo` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `instrucciones` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `requiere_comprobante` tinyint(1) NOT NULL DEFAULT '0',
  `pago_al_recibir` tinyint(1) NOT NULL DEFAULT '0',
  PRIMARY KEY (`id`),
  UNIQUE KEY `medios_pago_nombre_unique` (`nombre`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `medios_pago`
--

INSERT INTO `medios_pago` (`id`, `nombre`, `activo`, `created_at`, `updated_at`, `instrucciones`, `requiere_comprobante`, `pago_al_recibir`) VALUES
(1, 'Efectivo', 1, '2026-11-26 11:42:11', '2026-11-26 11:56:06', NULL, 0, 1),
(2, 'Yape', 1, '2026-11-26 11:42:11', '2026-11-26 11:42:11', NULL, 1, 0),
(3, 'Plin', 1, '2026-11-26 11:49:06', '2026-11-26 11:50:02', NULL, 0, 0);

-- --------------------------------------------------------

--
-- Table structure for table `migrations`
--

DROP TABLE IF EXISTS `migrations`;
CREATE TABLE IF NOT EXISTS `migrations` (
  `id` int UNSIGNED NOT NULL AUTO_INCREMENT,
  `migration` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `batch` int NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=53 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `migrations`
--

INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
(1, '0001_01_01_000000_create_users_table', 1),
(2, '0001_01_01_000001_create_cache_table', 1),
(3, '0001_01_01_000002_create_jobs_table', 1),
(4, '2026_11_23_182616_create_permission_tables', 1),
(5, '2026_11_23_191844_create_clientes_table', 1),
(6, '2026_11_23_212255_create_unidades_medida_table', 2),
(7, '2026_11_23_213045_create_proveedores_table', 3),
(8, '2026_11_24_160000_create_categorias_table', 4),
(9, '2026_11_24_160100_create_productos_table', 4),
(10, '2026_11_24_160200_create_insumos_table', 4),
(11, '2026_11_24_160300_add_imagen_to_productos_table', 5),
(12, '2026_11_25_180000_add_account_status_to_users_table', 6),
(13, '2026_11_25_194258_add_stock_actual_to_productos_and_insumos_tables', 7),
(14, '2026_11_25_194302_create_recetas_table', 7),
(15, '2026_11_25_194303_create_receta_detalles_table', 7),
(16, '2026_11_25_194304_create_producciones_table', 7),
(17, '2026_11_25_194305_create_produccion_detalles_table', 7),
(18, '2026_11_25_194317_create_movimientos_inventario_table', 7),
(19, '2026_11_25_210713_create_compras_table', 8),
(20, '2026_11_25_210713_create_presentaciones_insumo_table', 8),
(21, '2026_11_25_210714_create_compra_detalles_table', 8),
(22, '2026_11_25_210716_add_compra_id_to_movimientos_inventario_table', 8),
(23, '2026_11_26_061626_create_pagos_compra_table', 9),
(24, '2026_11_26_070000_create_medios_pago_table', 10),
(25, '2026_11_26_080000_create_cajas_table', 11),
(26, '2026_11_26_080100_create_ventas_table', 11),
(27, '2026_11_26_080200_create_venta_detalles_table', 11),
(28, '2026_11_26_080300_create_comprobantes_table', 11),
(29, '2026_11_26_080400_create_movimientos_caja_table', 11),
(30, '2026_11_26_172500_add_resultados_to_producciones_table', 12),
(31, '2026_11_26_220413_create_pedidos_table', 13),
(32, '2026_11_26_220414_create_pedido_detalles_table', 13),
(33, '2026_11_26_220417_create_pago_pedidos_table', 13),
(34, '2026_11_26_221915_add_modalidad_venta_to_productos_table', 14),
(35, '2026_11_27_001121_add_fecha_entrega_to_pedidos_table', 15),
(36, '2026_11_27_070849_create_configuracion_pagos_table', 16),
(37, '2026_11_27_074525_create_configuracion_pedidos_table', 17),
(38, '2026_12_02_185913_add_preparacion_to_recetas_table', 18),
(39, '2026_12_02_210000_create_historial_costos_insumos_table', 19),
(40, '2026_12_02_215411_add_controla_stock_to_insumos_table', 20),
(41, '2026_12_03_120000_add_venta_id_to_pedidos_table', 21),
(42, '2026_12_03_111235_ajustar_precision_pedido_detalles', 22),
(43, '2026_12_03_114854_add_delivery_settings_to_configuracion_pedidos_table', 23),
(44, '2026_12_03_121700_add_pedidos_activos_to_configuracion_pedidos_table', 24),
(45, '2026_12_03_130000_add_configuracion_to_medios_pago_table', 25),
(46, '2026_12_11_064612_add_horarios_to_configuracion_pedidos_table', 26),
(47, '2026_12_11_075240_add_delivery_fields_to_pedidos_table', 27),
(48, '2026_12_11_081049_create_notifications_table', 28),
(49, '2026_12_11_093030_add_delivery_confirmation_fields_to_pedidos_table', 29),
(50, '2026_12_11_112917_add_pedido_id_to_movimientos_inventario_table', 30),
(51, '2026_12_11_190000_create_configuracion_contactos_table', 31),
(52, '2026_12_11_203309_add_pago_pedido_id_to_movimientos_caja_table', 32);

-- --------------------------------------------------------

--
-- Table structure for table `model_has_permissions`
--

DROP TABLE IF EXISTS `model_has_permissions`;
CREATE TABLE IF NOT EXISTS `model_has_permissions` (
  `permission_id` bigint UNSIGNED NOT NULL,
  `model_type` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `model_id` bigint UNSIGNED NOT NULL,
  PRIMARY KEY (`permission_id`,`model_id`,`model_type`),
  KEY `model_has_permissions_model_id_model_type_index` (`model_id`,`model_type`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `model_has_roles`
--

DROP TABLE IF EXISTS `model_has_roles`;
CREATE TABLE IF NOT EXISTS `model_has_roles` (
  `role_id` bigint UNSIGNED NOT NULL,
  `model_type` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `model_id` bigint UNSIGNED NOT NULL,
  PRIMARY KEY (`role_id`,`model_id`,`model_type`),
  KEY `model_has_roles_model_id_model_type_index` (`model_id`,`model_type`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `model_has_roles`
--

INSERT INTO `model_has_roles` (`role_id`, `model_type`, `model_id`) VALUES
(1, 'App\\Models\\User', 1),
(4, 'App\\Models\\User', 2),
(4, 'App\\Models\\User', 3),
(3, 'App\\Models\\User', 4),
(2, 'App\\Models\\User', 5),
(5, 'App\\Models\\User', 6),
(4, 'App\\Models\\User', 7),
(6, 'App\\Models\\User', 8);

-- --------------------------------------------------------

--
-- Table structure for table `movimientos_caja`
--

DROP TABLE IF EXISTS `movimientos_caja`;
CREATE TABLE IF NOT EXISTS `movimientos_caja` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `caja_id` bigint UNSIGNED NOT NULL,
  `venta_id` bigint UNSIGNED DEFAULT NULL,
  `usuario_id` bigint UNSIGNED NOT NULL,
  `tipo` varchar(20) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `concepto` varchar(180) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `monto` decimal(14,2) NOT NULL,
  `medio` varchar(40) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `observacion` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `pago_pedido_id` bigint UNSIGNED DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `movimientos_caja_pago_pedido_id_unique` (`pago_pedido_id`),
  KEY `movimientos_caja_venta_id_foreign` (`venta_id`),
  KEY `movimientos_caja_usuario_id_foreign` (`usuario_id`),
  KEY `movimientos_caja_caja_id_tipo_index` (`caja_id`,`tipo`)
) ENGINE=InnoDB AUTO_INCREMENT=17 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `movimientos_caja`
--

INSERT INTO `movimientos_caja` (`id`, `caja_id`, `venta_id`, `usuario_id`, `tipo`, `concepto`, `monto`, `medio`, `observacion`, `created_at`, `updated_at`, `pago_pedido_id`) VALUES
(6, 3, 5, 1, 'ingreso', 'Venta VTA-261203080243-0MLR', 0.50, 'Efectivo', NULL, '2026-12-03 13:02:43', '2026-12-03 13:02:43', NULL),
(7, 3, 6, 1, 'ingreso', 'Venta VTA-261203101736-TDAB', 1.00, 'Yape', NULL, '2026-12-03 15:17:36', '2026-12-03 15:17:36', NULL),
(8, 3, 7, 1, 'ingreso', 'Venta VTA-261203101934-SVOR', 1.00, 'Efectivo', NULL, '2026-12-03 15:19:34', '2026-12-03 15:19:34', NULL),
(9, 3, 6, 1, 'egreso', 'Anulación VTA-261203101736-TDAB', 1.00, 'Yape', 'producto devuelto', '2026-12-03 15:21:13', '2026-12-03 15:21:13', NULL),
(10, 3, 8, 1, 'ingreso', 'Venta VTA-261203102236-MDJ5', 0.50, 'Efectivo', NULL, '2026-12-03 15:22:36', '2026-12-03 15:22:36', NULL),
(11, 3, 9, 1, 'ingreso', 'Venta VTA-261203102455-LVET', 0.50, 'Efectivo', NULL, '2026-12-03 15:24:55', '2026-12-03 15:24:55', NULL),
(12, 3, 9, 1, 'egreso', 'Anulación VTA-261203102455-LVET', 0.50, 'Efectivo', 'algo paso', '2026-12-03 15:25:30', '2026-12-03 15:25:30', NULL),
(13, 4, 10, 1, 'ingreso', 'Venta VTA-261211090957-ZTIY', 0.50, 'Efectivo', NULL, '2026-12-11 14:09:57', '2026-12-11 14:09:57', NULL),
(14, 4, 11, 1, 'ingreso', 'Venta VTA-261211122227-NVDX', 0.50, 'Efectivo', NULL, '2026-12-11 17:22:27', '2026-12-11 17:22:27', NULL),
(15, 4, NULL, 1, 'ingreso', 'Pago de pedido PED-20261211-KF2ZEJ - Efectivo', 2.00, 'Efectivo', 'Efectivo recibido y registrado por el administrador.', '2026-12-12 02:35:41', '2026-12-12 02:35:41', 17),
(16, 4, NULL, 1, 'egreso', 'agua', 3.00, NULL, NULL, '2026-12-12 02:38:31', '2026-12-12 02:38:31', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `movimientos_inventario`
--

DROP TABLE IF EXISTS `movimientos_inventario`;
CREATE TABLE IF NOT EXISTS `movimientos_inventario` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `producto_id` bigint UNSIGNED DEFAULT NULL,
  `insumo_id` bigint UNSIGNED DEFAULT NULL,
  `produccion_id` bigint UNSIGNED DEFAULT NULL,
  `pedido_id` bigint UNSIGNED DEFAULT NULL,
  `compra_id` bigint UNSIGNED DEFAULT NULL,
  `usuario_id` bigint UNSIGNED DEFAULT NULL,
  `tipo` varchar(20) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `origen` varchar(30) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'produccion',
  `cantidad` decimal(14,4) NOT NULL,
  `stock_anterior` decimal(14,4) NOT NULL,
  `stock_nuevo` decimal(14,4) NOT NULL,
  `observacion` varchar(500) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `movimientos_inventario_usuario_id_foreign` (`usuario_id`),
  KEY `movimientos_inventario_producto_id_created_at_index` (`producto_id`,`created_at`),
  KEY `movimientos_inventario_insumo_id_created_at_index` (`insumo_id`,`created_at`),
  KEY `movimientos_inventario_produccion_id_tipo_index` (`produccion_id`,`tipo`),
  KEY `movimientos_inventario_compra_id_foreign` (`compra_id`),
  KEY `movimientos_inventario_pedido_id_producto_id_index` (`pedido_id`,`producto_id`)
) ENGINE=InnoDB AUTO_INCREMENT=42 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `movimientos_inventario`
--

INSERT INTO `movimientos_inventario` (`id`, `producto_id`, `insumo_id`, `produccion_id`, `pedido_id`, `compra_id`, `usuario_id`, `tipo`, `origen`, `cantidad`, `stock_anterior`, `stock_nuevo`, `observacion`, `created_at`, `updated_at`) VALUES
(7, NULL, 1, NULL, NULL, NULL, 1, 'entrada', 'inventario_inicial', 500.0000, 0.0000, 500.0000, 'Registro de inventario inicial.', '2026-12-03 02:46:38', '2026-12-03 02:46:38'),
(8, NULL, 4, NULL, NULL, NULL, 1, 'entrada', 'inventario_inicial', 25000.0000, 0.0000, 25000.0000, 'Registro de inventario inicial.', '2026-12-03 02:46:38', '2026-12-03 02:46:38'),
(9, NULL, 6, NULL, NULL, NULL, 1, 'entrada', 'inventario_inicial', 100.0000, 0.0000, 100.0000, 'Registro de inventario inicial.', '2026-12-03 02:46:38', '2026-12-03 02:46:38'),
(10, NULL, 7, NULL, NULL, NULL, 1, 'entrada', 'inventario_inicial', 24000.0000, 0.0000, 24000.0000, 'Registro de inventario inicial.', '2026-12-03 02:46:38', '2026-12-03 02:46:38'),
(11, NULL, 9, NULL, NULL, NULL, 1, 'entrada', 'inventario_inicial', 200.0000, 0.0000, 200.0000, 'Registro de inventario inicial.', '2026-12-03 02:46:38', '2026-12-03 02:46:38'),
(12, NULL, 1, 5, NULL, NULL, 1, 'salida', 'produccion', 0.7500, 500.0000, 499.2500, 'Consumo de insumos para producción PROD-261203061625-QLMMM', '2026-12-03 11:18:51', '2026-12-03 11:18:51'),
(13, NULL, 4, 5, NULL, NULL, 1, 'salida', 'produccion', 7.5000, 25000.0000, 24992.5000, 'Consumo de insumos para producción PROD-261203061625-QLMMM', '2026-12-03 11:18:51', '2026-12-03 11:18:51'),
(14, NULL, 6, 5, NULL, NULL, 1, 'salida', 'produccion', 0.0150, 100.0000, 99.9850, 'Consumo de insumos para producción PROD-261203061625-QLMMM', '2026-12-03 11:18:51', '2026-12-03 11:18:51'),
(15, NULL, 7, 5, NULL, NULL, 1, 'salida', 'produccion', 15.0000, 24000.0000, 23985.0000, 'Consumo de insumos para producción PROD-261203061625-QLMMM', '2026-12-03 11:18:51', '2026-12-03 11:18:51'),
(16, NULL, 9, 5, NULL, NULL, 1, 'salida', 'produccion', 30.0000, 200.0000, 170.0000, 'Consumo de insumos para producción PROD-261203061625-QLMMM', '2026-12-03 11:18:51', '2026-12-03 11:18:51'),
(17, 1, NULL, 5, NULL, NULL, 1, 'entrada', 'produccion', 13.0000, -126.0000, -113.0000, 'Producto terminado de producción PROD-261203061625-QLMMM', '2026-12-03 11:18:51', '2026-12-03 11:18:51'),
(18, 1, NULL, NULL, NULL, NULL, 1, 'salida', 'venta', 2.0000, 13.0000, 11.0000, 'Venta VTA-261203080243-0MLR', '2026-12-03 13:02:43', '2026-12-03 13:02:43'),
(19, 1, NULL, NULL, NULL, NULL, 1, 'salida', 'venta', 4.0000, 11.0000, 7.0000, 'Venta VTA-261203101736-TDAB', '2026-12-03 15:17:36', '2026-12-03 15:17:36'),
(20, 1, NULL, NULL, NULL, NULL, 1, 'salida', 'venta', 4.0000, 7.0000, 3.0000, 'Venta VTA-261203101934-SVOR', '2026-12-03 15:19:34', '2026-12-03 15:19:34'),
(21, 1, NULL, NULL, NULL, NULL, 1, 'entrada', 'anulacion_venta', 4.0000, 3.0000, 7.0000, 'Reversión de venta VTA-261203101736-TDAB. Motivo: producto devuelto', '2026-12-03 15:21:13', '2026-12-03 15:21:13'),
(22, 1, NULL, NULL, NULL, NULL, 1, 'salida', 'venta', 2.0000, 7.0000, 5.0000, 'Venta VTA-261203102236-MDJ5', '2026-12-03 15:22:36', '2026-12-03 15:22:36'),
(23, 1, NULL, NULL, NULL, NULL, 1, 'salida', 'venta', 2.0000, 5.0000, 3.0000, 'Venta VTA-261203102455-LVET', '2026-12-03 15:24:55', '2026-12-03 15:24:55'),
(24, 1, NULL, NULL, NULL, NULL, 1, 'entrada', 'anulacion_venta', 2.0000, 3.0000, 5.0000, 'Reversión de venta VTA-261203102455-LVET. Motivo: algo paso', '2026-12-03 15:25:30', '2026-12-03 15:25:30'),
(25, NULL, 9, NULL, NULL, 11, 1, 'entrada', 'compra', 1000.0000, 170.0000, 1170.0000, 'Entrada por compra COMP-20261211090633-968722', '2026-12-11 14:06:51', '2026-12-11 14:06:51'),
(26, NULL, 1, 6, NULL, NULL, 1, 'salida', 'produccion', 25.0000, 499.2500, 474.2500, 'Consumo de insumos para producción PROD-261211090736-EDGZR', '2026-12-11 14:07:59', '2026-12-11 14:07:59'),
(27, NULL, 4, 6, NULL, NULL, 1, 'salida', 'produccion', 250.0000, 24992.5000, 24742.5000, 'Consumo de insumos para producción PROD-261211090736-EDGZR', '2026-12-11 14:07:59', '2026-12-11 14:07:59'),
(28, NULL, 6, 6, NULL, NULL, 1, 'salida', 'produccion', 0.5000, 99.9850, 99.4850, 'Consumo de insumos para producción PROD-261211090736-EDGZR', '2026-12-11 14:07:59', '2026-12-11 14:07:59'),
(29, NULL, 7, 6, NULL, NULL, 1, 'salida', 'produccion', 500.0000, 23985.0000, 23485.0000, 'Consumo de insumos para producción PROD-261211090736-EDGZR', '2026-12-11 14:07:59', '2026-12-11 14:07:59'),
(30, NULL, 9, 6, NULL, NULL, 1, 'salida', 'produccion', 1000.0000, 1170.0000, 170.0000, 'Consumo de insumos para producción PROD-261211090736-EDGZR', '2026-12-11 14:07:59', '2026-12-11 14:07:59'),
(31, 1, NULL, 6, NULL, NULL, 1, 'entrada', 'produccion', 510.0000, 5.0000, 515.0000, 'Producto terminado de producción PROD-261211090736-EDGZR', '2026-12-11 14:07:59', '2026-12-11 14:07:59'),
(32, 1, NULL, NULL, NULL, NULL, 1, 'salida', 'venta', 2.0000, 515.0000, 513.0000, 'Venta VTA-261211090957-ZTIY', '2026-12-11 14:09:57', '2026-12-11 14:09:57'),
(33, NULL, 1, 7, NULL, NULL, 1, 'salida', 'produccion', 3.3500, 474.2500, 470.9000, 'Consumo de insumos para producción PROD-261211091602-BD4YN', '2026-12-11 14:16:16', '2026-12-11 14:16:16'),
(34, NULL, 4, 7, NULL, NULL, 1, 'salida', 'produccion', 50.0000, 24742.5000, 24692.5000, 'Consumo de insumos para producción PROD-261211091602-BD4YN', '2026-12-11 14:16:16', '2026-12-11 14:16:16'),
(35, NULL, 6, 7, NULL, NULL, 1, 'salida', 'produccion', 0.0700, 99.4850, 99.4150, 'Consumo de insumos para producción PROD-261211091602-BD4YN', '2026-12-11 14:16:16', '2026-12-11 14:16:16'),
(36, NULL, 7, 7, NULL, NULL, 1, 'salida', 'produccion', 0.0700, 23485.0000, 23484.9300, 'Consumo de insumos para producción PROD-261211091602-BD4YN', '2026-12-11 14:16:16', '2026-12-11 14:16:16'),
(37, 7, NULL, 7, NULL, NULL, 1, 'entrada', 'produccion', 120.0000, 0.0000, 120.0000, 'Producto terminado de producción PROD-261211091602-BD4YN', '2026-12-11 14:16:16', '2026-12-11 14:16:16'),
(38, 1, NULL, NULL, NULL, NULL, 1, 'salida', 'venta', 2.0000, 513.0000, 511.0000, 'Venta VTA-261211122227-NVDX', '2026-12-11 17:22:27', '2026-12-11 17:22:27'),
(41, 1, NULL, NULL, 15, NULL, 1, 'salida', 'pedido', 8.0000, 511.0000, 503.0000, 'Pedido PED-20261211-KF2ZEJ', '2026-12-12 02:34:57', '2026-12-12 02:34:57');

-- --------------------------------------------------------

--
-- Table structure for table `notifications`
--

DROP TABLE IF EXISTS `notifications`;
CREATE TABLE IF NOT EXISTS `notifications` (
  `id` char(36) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `type` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `notifiable_type` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `notifiable_id` bigint UNSIGNED NOT NULL,
  `data` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `read_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `notifications_notifiable_type_notifiable_id_index` (`notifiable_type`,`notifiable_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `notifications`
--

INSERT INTO `notifications` (`id`, `type`, `notifiable_type`, `notifiable_id`, `data`, `read_at`, `created_at`, `updated_at`) VALUES
('53fd4f2b-89d6-4661-ad62-2932b3010893', 'App\\Notifications\\NotificacionSistema', 'App\\Models\\User', 1, '{\"titulo\":\"Nuevo comprobante Yape\",\"mensaje\":\"El pedido PED-20261211-MHOB0T tiene un comprobante pendiente de verificaci\\u00f3n.\",\"pedido_id\":16,\"codigo\":\"PED-20261211-MHOB0T\",\"tipo\":\"comprobante\"}', NULL, '2026-12-12 02:43:22', '2026-12-12 02:43:22'),
('626817ea-4d2e-4df2-ab68-e1420a9ae307', 'App\\Notifications\\NotificacionSistema', 'App\\Models\\User', 1, '{\"titulo\":\"Nuevo pedido registrado\",\"mensaje\":\"Se registr\\u00f3 el pedido PED-20261211-WTPNP6. Revisa sus detalles y el pago.\",\"pedido_id\":20,\"codigo\":\"PED-20261211-WTPNP6\",\"tipo\":\"pedido\"}', '2026-12-12 05:51:22', '2026-12-12 04:54:40', '2026-12-12 05:51:22'),
('76d588df-1d3d-4d06-b484-89bf8e0d565c', 'App\\Notifications\\NotificacionSistema', 'App\\Models\\User', 1, '{\"titulo\":\"Nuevo pedido registrado\",\"mensaje\":\"Se registr\\u00f3 el pedido PED-20261211-KF2ZEJ. Revisa sus detalles y el pago.\",\"pedido_id\":15,\"codigo\":\"PED-20261211-KF2ZEJ\",\"tipo\":\"pedido\"}', NULL, '2026-12-12 02:34:05', '2026-12-12 02:34:05'),
('7a57aa1e-8495-4ce9-8aa7-6b363aff6c83', 'App\\Notifications\\NotificacionSistema', 'App\\Models\\User', 1, '{\"titulo\":\"Nuevo comprobante Yape\",\"mensaje\":\"El pedido PED-20261211-IRDSI0 tiene un comprobante pendiente de verificaci\\u00f3n.\",\"pedido_id\":17,\"codigo\":\"PED-20261211-IRDSI0\",\"tipo\":\"comprobante\"}', '2026-12-12 02:45:14', '2026-12-12 02:43:58', '2026-12-12 02:45:14'),
('8ace9bc4-3b9b-467a-b3a3-7e6e2c0fd4b7', 'App\\Notifications\\NotificacionSistema', 'App\\Models\\User', 1, '{\"titulo\":\"Nuevo pedido registrado\",\"mensaje\":\"Se registr\\u00f3 el pedido PED-20261211-MHOB0T. Revisa sus detalles y el pago.\",\"pedido_id\":16,\"codigo\":\"PED-20261211-MHOB0T\",\"tipo\":\"pedido\"}', NULL, '2026-12-12 02:43:22', '2026-12-12 02:43:22'),
('a5916de1-8b57-43b1-9078-4723735422db', 'App\\Notifications\\NotificacionSistema', 'App\\Models\\User', 1, '{\"titulo\":\"Nuevo pedido registrado\",\"mensaje\":\"Se registr\\u00f3 el pedido PED-20261211-YK6BE7. Revisa sus detalles y el pago.\",\"pedido_id\":18,\"codigo\":\"PED-20261211-YK6BE7\",\"tipo\":\"pedido\"}', NULL, '2026-12-12 03:19:14', '2026-12-12 03:19:14'),
('abd9eb05-0f47-47b7-86a4-d6eb7b3a9f68', 'App\\Notifications\\NotificacionSistema', 'App\\Models\\User', 1, '{\"titulo\":\"Nuevo comprobante Yape\",\"mensaje\":\"El pedido PED-20261211-AE8ZPW tiene un comprobante pendiente de verificaci\\u00f3n.\",\"pedido_id\":19,\"codigo\":\"PED-20261211-AE8ZPW\",\"tipo\":\"comprobante\"}', NULL, '2026-12-12 03:40:25', '2026-12-12 03:40:25'),
('b324694f-d7f6-469c-81d5-5c248d3b7f46', 'App\\Notifications\\NotificacionSistema', 'App\\Models\\User', 3, '{\"titulo\":\"Pedido entregado\",\"mensaje\":\"Tu pedido PED-20261211-KF2ZEJ fue marcado como entregado.\",\"pedido_id\":15,\"codigo\":\"PED-20261211-KF2ZEJ\",\"tipo\":\"entrega\"}', '2026-12-12 04:51:00', '2026-12-12 02:36:00', '2026-12-12 04:51:00'),
('be35d08e-7cec-45a5-97f2-f930e8e56788', 'App\\Notifications\\NotificacionSistema', 'App\\Models\\User', 3, '{\"titulo\":\"Pedido confirmado\",\"mensaje\":\"Tu pedido PED-20261211-AE8ZPW ha sido confirmado por la panader\\u00eda.\",\"pedido_id\":19,\"codigo\":\"PED-20261211-AE8ZPW\",\"tipo\":\"pedido_confirmado\"}', NULL, '2026-12-12 05:49:29', '2026-12-12 05:49:29'),
('c1a8f983-8e1d-4b4c-bc2c-622f4bc6469d', 'App\\Notifications\\NotificacionSistema', 'App\\Models\\User', 1, '{\"titulo\":\"Nuevo pedido registrado\",\"mensaje\":\"Se registr\\u00f3 el pedido PED-20261211-AE8ZPW. Revisa sus detalles y el pago.\",\"pedido_id\":19,\"codigo\":\"PED-20261211-AE8ZPW\",\"tipo\":\"pedido\"}', NULL, '2026-12-12 03:40:25', '2026-12-12 03:40:25'),
('c7dc3915-6f7a-4f35-ae53-b53606f8995f', 'App\\Notifications\\NotificacionSistema', 'App\\Models\\User', 1, '{\"titulo\":\"Nuevo comprobante Yape\",\"mensaje\":\"El pedido PED-20261211-WTPNP6 tiene un comprobante pendiente de verificaci\\u00f3n.\",\"pedido_id\":20,\"codigo\":\"PED-20261211-WTPNP6\",\"tipo\":\"comprobante\"}', NULL, '2026-12-12 04:54:40', '2026-12-12 04:54:40'),
('c89eac7f-4e32-44db-85c0-9777924e2366', 'App\\Notifications\\NotificacionSistema', 'App\\Models\\User', 3, '{\"titulo\":\"Pedido listo para despacho\",\"mensaje\":\"Tu pedido PED-20261211-KF2ZEJ est\\u00e1 listo para despacho o recojo.\",\"pedido_id\":15,\"codigo\":\"PED-20261211-KF2ZEJ\",\"tipo\":\"entrega\"}', '2026-12-12 04:51:00', '2026-12-12 02:34:57', '2026-12-12 04:51:00'),
('d23ad98c-8358-4cfb-a4f3-f15ce32f0fef', 'App\\Notifications\\NotificacionSistema', 'App\\Models\\User', 1, '{\"titulo\":\"Nuevo comprobante Yape\",\"mensaje\":\"El pedido PED-20261211-YK6BE7 tiene un comprobante pendiente de verificaci\\u00f3n.\",\"pedido_id\":18,\"codigo\":\"PED-20261211-YK6BE7\",\"tipo\":\"comprobante\"}', NULL, '2026-12-12 03:19:14', '2026-12-12 03:19:14'),
('d548a06f-719e-4cf6-8960-c4f170d165b1', 'App\\Notifications\\NotificacionSistema', 'App\\Models\\User', 3, '{\"titulo\":\"Pedido confirmado\",\"mensaje\":\"Tu pedido PED-20261211-MHOB0T ha sido confirmado por la panader\\u00eda.\",\"pedido_id\":16,\"codigo\":\"PED-20261211-MHOB0T\",\"tipo\":\"pedido_confirmado\"}', '2026-12-12 04:51:00', '2026-12-12 02:44:56', '2026-12-12 04:51:00'),
('fc06a5e3-5ce8-4190-b0f3-b81814a3e504', 'App\\Notifications\\NotificacionSistema', 'App\\Models\\User', 3, '{\"titulo\":\"Pedido confirmado\",\"mensaje\":\"Tu pedido PED-20261211-KF2ZEJ ha sido confirmado por la panader\\u00eda.\",\"pedido_id\":15,\"codigo\":\"PED-20261211-KF2ZEJ\",\"tipo\":\"pedido_confirmado\"}', '2026-12-12 04:51:00', '2026-12-12 02:34:46', '2026-12-12 04:51:00'),
('ff015ffc-189f-4cfe-a81d-462e37dae5a2', 'App\\Notifications\\NotificacionSistema', 'App\\Models\\User', 1, '{\"titulo\":\"Nuevo pedido registrado\",\"mensaje\":\"Se registr\\u00f3 el pedido PED-20261211-IRDSI0. Revisa sus detalles y el pago.\",\"pedido_id\":17,\"codigo\":\"PED-20261211-IRDSI0\",\"tipo\":\"pedido\"}', NULL, '2026-12-12 02:43:58', '2026-12-12 02:43:58');

-- --------------------------------------------------------

--
-- Table structure for table `pagos_compra`
--

DROP TABLE IF EXISTS `pagos_compra`;
CREATE TABLE IF NOT EXISTS `pagos_compra` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `compra_id` bigint UNSIGNED NOT NULL,
  `usuario_id` bigint UNSIGNED DEFAULT NULL,
  `fecha_pago` date NOT NULL,
  `monto` decimal(14,2) NOT NULL,
  `medio_pago` varchar(20) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `referencia` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `observacion` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `pagos_compra_usuario_id_foreign` (`usuario_id`),
  KEY `pagos_compra_compra_id_fecha_pago_index` (`compra_id`,`fecha_pago`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `pago_pedidos`
--

DROP TABLE IF EXISTS `pago_pedidos`;
CREATE TABLE IF NOT EXISTS `pago_pedidos` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `pedido_id` bigint UNSIGNED NOT NULL,
  `medio_pago_id` bigint UNSIGNED NOT NULL,
  `tipo_pago` varchar(20) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `monto` decimal(14,2) NOT NULL,
  `estado` varchar(20) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'pendiente',
  `comprobante_archivo` varchar(500) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `referencia` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `pagado_en` timestamp NULL DEFAULT NULL,
  `observacion` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `pago_pedidos_medio_pago_id_foreign` (`medio_pago_id`),
  KEY `pago_pedidos_pedido_id_estado_index` (`pedido_id`,`estado`)
) ENGINE=InnoDB AUTO_INCREMENT=23 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `pago_pedidos`
--

INSERT INTO `pago_pedidos` (`id`, `pedido_id`, `medio_pago_id`, `tipo_pago`, `monto`, `estado`, `comprobante_archivo`, `referencia`, `pagado_en`, `observacion`, `created_at`, `updated_at`) VALUES
(17, 15, 1, 'Efectivo', 2.00, 'confirmado', NULL, NULL, '2026-12-12 02:35:41', 'Efectivo recibido y registrado por el administrador.', '2026-12-12 02:35:41', '2026-12-12 02:35:41'),
(18, 16, 2, 'Yape', 1.00, 'pendiente', 'comprobantes-pedidos/UclsuwmGccmLlW2vylvE7SLetxoWH8LvnqoALCmQ.jpg', NULL, NULL, NULL, '2026-12-12 02:43:22', '2026-12-12 02:43:22'),
(19, 17, 2, 'Yape', 1.00, 'pendiente', 'comprobantes-pedidos/z15iCrR6XFdTwJC5lIMc9uDcBfW1cuCzcsfHHHcL.jpg', NULL, NULL, NULL, '2026-12-12 02:43:58', '2026-12-12 02:43:58'),
(20, 18, 2, 'Yape', 1.00, 'pendiente', 'comprobantes-pedidos/721133bd-0922-49ce-8472-5c951e8dba87.jpg', NULL, NULL, NULL, '2026-12-12 03:19:14', '2026-12-12 03:19:14'),
(21, 19, 2, 'Yape', 2.00, 'pendiente', 'comprobantes-pedidos/1775301c-39ec-4c64-940c-ad628204f8d1.jpg', NULL, NULL, NULL, '2026-12-12 03:40:25', '2026-12-12 03:40:25'),
(22, 20, 2, 'Yape', 2.00, 'pendiente', 'comprobantes-pedidos/6d63b4a3-4efe-4d69-866d-dcf2efc22000.jpg', NULL, NULL, NULL, '2026-12-12 04:54:40', '2026-12-12 04:54:40');

-- --------------------------------------------------------

--
-- Table structure for table `password_reset_tokens`
--

DROP TABLE IF EXISTS `password_reset_tokens`;
CREATE TABLE IF NOT EXISTS `password_reset_tokens` (
  `email` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `token` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `pedidos`
--

DROP TABLE IF EXISTS `pedidos`;
CREATE TABLE IF NOT EXISTS `pedidos` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `codigo` varchar(40) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `cliente_id` bigint UNSIGNED DEFAULT NULL,
  `cliente_nombre` varchar(150) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `cliente_celular` varchar(30) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `fecha_entrega` date DEFAULT NULL,
  `hora_entrega_solicitada` time DEFAULT NULL,
  `hora_entrega_acordada` time DEFAULT NULL,
  `repartidor_id` bigint UNSIGNED DEFAULT NULL,
  `estado_entrega` varchar(30) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'pendiente_preparacion',
  `tipo_entrega` varchar(20) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `direccion_entrega` varchar(500) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `modalidad_pago` varchar(20) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `subtotal` decimal(14,2) NOT NULL,
  `costo_entrega` decimal(14,2) NOT NULL DEFAULT '0.00',
  `total` decimal(14,2) NOT NULL,
  `adelanto_requerido` decimal(14,2) NOT NULL DEFAULT '0.00',
  `monto_pagado` decimal(14,2) NOT NULL DEFAULT '0.00',
  `saldo_pendiente` decimal(14,2) NOT NULL,
  `estado_pedido` varchar(30) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'pendiente',
  `estado_pago` varchar(30) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'pendiente',
  `observaciones` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `venta_id` bigint UNSIGNED DEFAULT NULL,
  `constancia_entrega_archivo` varchar(500) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `recibido_por` varchar(150) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `observacion_entrega` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `entregado_en` timestamp NULL DEFAULT NULL,
  `entregado_por_id` bigint UNSIGNED DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `pedidos_codigo_unique` (`codigo`),
  UNIQUE KEY `pedidos_venta_id_unique` (`venta_id`),
  KEY `pedidos_cliente_id_foreign` (`cliente_id`),
  KEY `pedidos_estado_pedido_created_at_index` (`estado_pedido`,`created_at`),
  KEY `pedidos_estado_pago_created_at_index` (`estado_pago`,`created_at`),
  KEY `pedidos_estado_entrega_fecha_entrega_index` (`estado_entrega`,`fecha_entrega`),
  KEY `pedidos_repartidor_id_index` (`repartidor_id`),
  KEY `pedidos_entregado_por_id_foreign` (`entregado_por_id`)
) ENGINE=InnoDB AUTO_INCREMENT=21 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `pedidos`
--

INSERT INTO `pedidos` (`id`, `codigo`, `cliente_id`, `cliente_nombre`, `cliente_celular`, `fecha_entrega`, `hora_entrega_solicitada`, `hora_entrega_acordada`, `repartidor_id`, `estado_entrega`, `tipo_entrega`, `direccion_entrega`, `modalidad_pago`, `subtotal`, `costo_entrega`, `total`, `adelanto_requerido`, `monto_pagado`, `saldo_pendiente`, `estado_pedido`, `estado_pago`, `observaciones`, `created_at`, `updated_at`, `venta_id`, `constancia_entrega_archivo`, `recibido_por`, `observacion_entrega`, `entregado_en`, `entregado_por_id`) VALUES
(15, 'PED-20261211-KF2ZEJ', 2, 'kayla', '959239204', '2026-12-11', '22:00:00', NULL, NULL, 'entregado', 'recojo', NULL, 'Efectivo', 2.00, 0.00, 2.00, 0.00, 2.00, 0.00, 'confirmado', 'pagado', NULL, '2026-12-12 02:34:05', '2026-12-12 02:36:00', NULL, NULL, NULL, NULL, '2026-12-12 02:36:00', 1),
(16, 'PED-20261211-MHOB0T', 2, 'kayla', '959239204', '2026-12-11', '22:00:00', NULL, NULL, 'pendiente_preparacion', 'recojo', NULL, 'Yape', 1.00, 0.00, 1.00, 0.00, 0.00, 1.00, 'confirmado', 'pendiente', NULL, '2026-12-12 02:43:22', '2026-12-12 02:44:56', NULL, NULL, NULL, NULL, NULL, NULL),
(17, 'PED-20261211-IRDSI0', 2, 'kayla', '959239204', '2026-12-11', '22:00:00', NULL, NULL, 'pendiente_preparacion', 'recojo', NULL, 'Yape', 1.00, 0.00, 1.00, 0.00, 0.00, 1.00, 'pendiente', 'pendiente', NULL, '2026-12-12 02:43:58', '2026-12-12 02:43:58', NULL, NULL, NULL, NULL, NULL, NULL),
(18, 'PED-20261211-YK6BE7', 2, 'kayla', '959239204', '2026-12-11', '22:30:00', NULL, NULL, 'pendiente_preparacion', 'recojo', NULL, 'Yape', 1.00, 0.00, 1.00, 0.00, 0.00, 1.00, 'pendiente', 'pendiente', NULL, '2026-12-12 03:19:14', '2026-12-12 03:19:14', NULL, NULL, NULL, NULL, NULL, NULL),
(19, 'PED-20261211-AE8ZPW', 2, 'kayla', '959239204', '2026-12-11', '23:00:00', NULL, NULL, 'pendiente_preparacion', 'recojo', NULL, 'Yape', 2.00, 0.00, 2.00, 0.00, 0.00, 2.00, 'confirmado', 'pendiente', NULL, '2026-12-12 03:40:25', '2026-12-12 05:49:29', NULL, NULL, NULL, NULL, NULL, NULL),
(20, 'PED-20261211-WTPNP6', 2, 'kayla', '959239204', '2026-12-13', '06:30:00', NULL, NULL, 'pendiente_preparacion', 'recojo', NULL, 'Yape', 2.00, 0.00, 2.00, 0.00, 0.00, 2.00, 'pendiente', 'pendiente', NULL, '2026-12-12 04:54:40', '2026-12-12 04:54:40', NULL, NULL, NULL, NULL, NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `pedido_detalles`
--

DROP TABLE IF EXISTS `pedido_detalles`;
CREATE TABLE IF NOT EXISTS `pedido_detalles` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `pedido_id` bigint UNSIGNED NOT NULL,
  `producto_id` bigint UNSIGNED NOT NULL,
  `producto_nombre` varchar(150) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `cantidad` decimal(14,4) NOT NULL,
  `cantidad_presentacion` decimal(12,3) NOT NULL,
  `unidad_medida` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `precio_unitario` decimal(14,4) NOT NULL,
  `subtotal` decimal(14,2) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `pedido_detalles_pedido_id_foreign` (`pedido_id`),
  KEY `pedido_detalles_producto_id_index` (`producto_id`)
) ENGINE=InnoDB AUTO_INCREMENT=23 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `pedido_detalles`
--

INSERT INTO `pedido_detalles` (`id`, `pedido_id`, `producto_id`, `producto_nombre`, `cantidad`, `cantidad_presentacion`, `unidad_medida`, `precio_unitario`, `subtotal`, `created_at`, `updated_at`) VALUES
(17, 15, 1, 'pan normal', 8.0000, 4.000, 'und', 0.2500, 2.00, '2026-12-12 02:34:05', '2026-12-12 02:34:05'),
(18, 16, 7, 'Pan esquinado', 4.0000, 4.000, 'und', 0.2500, 1.00, '2026-12-12 02:43:22', '2026-12-12 02:43:22'),
(19, 17, 7, 'Pan esquinado', 4.0000, 4.000, 'und', 0.2500, 1.00, '2026-12-12 02:43:58', '2026-12-12 02:43:58'),
(20, 18, 7, 'Pan esquinado', 4.0000, 4.000, 'und', 0.2500, 1.00, '2026-12-12 03:19:14', '2026-12-12 03:19:14'),
(21, 19, 1, 'pan normal', 8.0000, 4.000, 'und', 0.2500, 2.00, '2026-12-12 03:40:25', '2026-12-12 03:40:25'),
(22, 20, 1, 'pan normal', 8.0000, 4.000, 'und', 0.2500, 2.00, '2026-12-12 04:54:40', '2026-12-12 04:54:40');

-- --------------------------------------------------------

--
-- Table structure for table `permissions`
--

DROP TABLE IF EXISTS `permissions`;
CREATE TABLE IF NOT EXISTS `permissions` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `guard_name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `permissions_name_guard_name_unique` (`name`,`guard_name`)
) ENGINE=InnoDB AUTO_INCREMENT=52 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `permissions`
--

INSERT INTO `permissions` (`id`, `name`, `guard_name`, `created_at`, `updated_at`) VALUES
(1, 'dashboard.ver', 'web', '2026-11-25 23:04:41', '2026-11-25 23:04:41'),
(2, 'usuarios.ver', 'web', '2026-11-25 23:04:41', '2026-11-25 23:04:41'),
(3, 'usuarios.crear', 'web', '2026-11-25 23:04:41', '2026-11-25 23:04:41'),
(4, 'usuarios.editar', 'web', '2026-11-25 23:04:41', '2026-11-25 23:04:41'),
(5, 'usuarios.eliminar', 'web', '2026-11-25 23:04:41', '2026-11-25 23:04:41'),
(6, 'roles.ver', 'web', '2026-11-25 23:04:41', '2026-11-25 23:04:41'),
(7, 'roles.crear', 'web', '2026-11-25 23:04:41', '2026-11-25 23:04:41'),
(8, 'roles.editar', 'web', '2026-11-25 23:04:41', '2026-11-25 23:04:41'),
(9, 'roles.eliminar', 'web', '2026-11-25 23:04:41', '2026-11-25 23:04:41'),
(10, 'roles.asignar_permisos', 'web', '2026-11-25 23:04:41', '2026-11-25 23:04:41'),
(11, 'productos.ver', 'web', '2026-11-25 23:04:41', '2026-11-25 23:04:41'),
(12, 'productos.crear', 'web', '2026-11-25 23:04:41', '2026-11-25 23:04:41'),
(13, 'productos.editar', 'web', '2026-11-25 23:04:41', '2026-11-25 23:04:41'),
(14, 'productos.activar', 'web', '2026-11-25 23:04:41', '2026-11-25 23:04:41'),
(15, 'productos.desactivar', 'web', '2026-11-25 23:04:41', '2026-11-25 23:04:41'),
(16, 'insumos.ver', 'web', '2026-11-25 23:04:41', '2026-11-25 23:04:41'),
(17, 'insumos.crear', 'web', '2026-11-25 23:04:41', '2026-11-25 23:04:41'),
(18, 'insumos.editar', 'web', '2026-11-25 23:04:41', '2026-11-25 23:04:41'),
(19, 'insumos.activar', 'web', '2026-11-25 23:04:41', '2026-11-25 23:04:41'),
(20, 'insumos.desactivar', 'web', '2026-11-25 23:04:41', '2026-11-25 23:04:41'),
(21, 'proveedores.ver', 'web', '2026-11-25 23:04:41', '2026-11-25 23:04:41'),
(22, 'proveedores.crear', 'web', '2026-11-25 23:04:41', '2026-11-25 23:04:41'),
(23, 'proveedores.editar', 'web', '2026-11-25 23:04:41', '2026-11-25 23:04:41'),
(24, 'proveedores.eliminar', 'web', '2026-11-25 23:04:41', '2026-11-25 23:04:41'),
(25, 'compras.ver', 'web', '2026-11-25 23:04:41', '2026-11-25 23:04:41'),
(26, 'compras.crear', 'web', '2026-11-25 23:04:41', '2026-11-25 23:04:41'),
(27, 'compras.editar', 'web', '2026-11-25 23:04:41', '2026-11-25 23:04:41'),
(28, 'compras.confirmar', 'web', '2026-11-25 23:04:41', '2026-11-25 23:04:41'),
(29, 'compras.anular', 'web', '2026-11-25 23:04:41', '2026-11-25 23:04:41'),
(30, 'inventario.ver', 'web', '2026-11-25 23:04:41', '2026-11-25 23:04:41'),
(31, 'inventario.movimientos', 'web', '2026-11-25 23:04:41', '2026-11-25 23:04:41'),
(32, 'inventario.ajustar', 'web', '2026-11-25 23:04:41', '2026-11-25 23:04:41'),
(33, 'caja.ver', 'web', '2026-11-25 23:04:41', '2026-11-25 23:04:41'),
(34, 'caja.abrir', 'web', '2026-11-25 23:04:41', '2026-11-25 23:04:41'),
(35, 'caja.registrar_movimientos', 'web', '2026-11-25 23:04:41', '2026-11-25 23:04:41'),
(36, 'caja.cerrar', 'web', '2026-11-25 23:04:41', '2026-11-25 23:04:41'),
(37, 'caja.reabrir', 'web', '2026-11-25 23:04:41', '2026-11-25 23:04:41'),
(38, 'produccion.ver', 'web', '2026-11-25 23:04:41', '2026-11-25 23:04:41'),
(39, 'produccion.registrar', 'web', '2026-11-25 23:04:41', '2026-11-25 23:04:41'),
(40, 'produccion.finalizar', 'web', '2026-11-25 23:04:41', '2026-11-25 23:04:41'),
(41, 'ventas.ver', 'web', '2026-11-25 23:04:41', '2026-11-25 23:04:41'),
(42, 'ventas.crear', 'web', '2026-11-25 23:04:41', '2026-11-25 23:04:41'),
(43, 'ventas.anular', 'web', '2026-11-25 23:04:41', '2026-11-25 23:04:41'),
(44, 'ventas.devoluciones', 'web', '2026-11-25 23:04:41', '2026-11-25 23:04:41'),
(45, 'reportes.ver', 'web', '2026-11-25 23:04:41', '2026-11-25 23:04:41'),
(46, 'reportes.exportar', 'web', '2026-11-25 23:04:41', '2026-11-25 23:04:41'),
(47, 'medios_pago.ver', 'web', '2026-11-26 11:42:19', '2026-11-26 11:42:19'),
(48, 'medios_pago.administrar', 'web', '2026-11-26 11:42:19', '2026-11-26 11:42:19'),
(49, 'compras.eliminar', 'web', '2026-11-26 14:21:48', '2026-11-26 14:21:48'),
(50, 'repartidor.ver_pedidos', 'web', '2026-12-11 13:20:06', '2026-12-11 13:20:06'),
(51, 'repartidor.actualizar_entrega', 'web', '2026-12-11 13:20:06', '2026-12-11 13:20:06');

-- --------------------------------------------------------

--
-- Table structure for table `presentaciones_insumo`
--

DROP TABLE IF EXISTS `presentaciones_insumo`;
CREATE TABLE IF NOT EXISTS `presentaciones_insumo` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `insumo_id` bigint UNSIGNED NOT NULL,
  `nombre` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `tipo_contenido` varchar(20) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'medida',
  `cantidad_contenido` decimal(14,4) DEFAULT NULL,
  `unidad_medida_id` bigint UNSIGNED DEFAULT NULL,
  `unidades_por_presentacion` decimal(14,4) DEFAULT NULL,
  `gramos_por_unidad` decimal(14,4) DEFAULT NULL,
  `activo` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `presentaciones_insumo_nombre_unique` (`insumo_id`,`nombre`),
  KEY `presentaciones_insumo_unidad_medida_id_foreign` (`unidad_medida_id`)
) ENGINE=InnoDB AUTO_INCREMENT=11 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `presentaciones_insumo`
--

INSERT INTO `presentaciones_insumo` (`id`, `insumo_id`, `nombre`, `tipo_contenido`, `cantidad_contenido`, `unidad_medida_id`, `unidades_por_presentacion`, `gramos_por_unidad`, `activo`, `created_at`, `updated_at`) VALUES
(1, 1, 'Saco de 50 kg', 'medida', 50.0000, 1, NULL, NULL, 1, '2026-11-26 03:16:16', '2026-11-26 10:54:58'),
(4, 5, 'Consumo de agua', 'medida', 1.0000, 2, NULL, NULL, 1, '2026-11-26 17:23:47', '2026-11-26 17:23:47'),
(5, 4, 'Caja de 50 unds.', 'compuesta', 500.0000, 7, 50.0000, NULL, 1, '2026-11-26 17:29:04', '2026-11-26 17:29:04'),
(7, 6, 'Saco de 50 kg', 'medida', 50.0000, 1, NULL, NULL, 1, '2026-11-26 17:31:08', '2026-11-26 17:31:08'),
(8, 7, 'Saco de 24 unds.', 'compuesta', 1.0000, 1, 24.0000, NULL, 1, '2026-11-26 17:36:29', '2026-11-26 17:36:29'),
(9, 8, 'Saco de 50 kg', 'medida', 50.0000, 1, NULL, NULL, 1, '2026-11-26 23:43:30', '2026-11-26 23:43:30'),
(10, 9, 'und.', 'medida', 10.0000, 7, NULL, NULL, 1, '2026-11-27 00:16:37', '2026-11-27 00:16:37');

-- --------------------------------------------------------

--
-- Table structure for table `producciones`
--

DROP TABLE IF EXISTS `producciones`;
CREATE TABLE IF NOT EXISTS `producciones` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `codigo` varchar(30) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `receta_id` bigint UNSIGNED NOT NULL,
  `producto_id` bigint UNSIGNED NOT NULL,
  `usuario_id` bigint UNSIGNED DEFAULT NULL,
  `cantidad_producir` decimal(14,4) NOT NULL,
  `cantidad_elaborada` decimal(14,4) DEFAULT NULL,
  `cantidad_defectuosa` decimal(14,4) DEFAULT NULL,
  `rendimiento_receta` decimal(14,4) NOT NULL,
  `estado` varchar(20) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'pendiente',
  `observaciones` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `fecha_produccion` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `producciones_codigo_unique` (`codigo`),
  KEY `producciones_receta_id_foreign` (`receta_id`),
  KEY `producciones_producto_id_foreign` (`producto_id`),
  KEY `producciones_usuario_id_foreign` (`usuario_id`),
  KEY `producciones_estado_created_at_index` (`estado`,`created_at`)
) ENGINE=InnoDB AUTO_INCREMENT=8 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `producciones`
--

INSERT INTO `producciones` (`id`, `codigo`, `receta_id`, `producto_id`, `usuario_id`, `cantidad_producir`, `cantidad_elaborada`, `cantidad_defectuosa`, `rendimiento_receta`, `estado`, `observaciones`, `fecha_produccion`, `created_at`, `updated_at`) VALUES
(5, 'PROD-261203061625-QLMMM', 2, 1, 1, 15.0000, 13.0000, NULL, 10.0000, 'finalizada', NULL, '2026-12-03 11:18:51', '2026-12-03 11:16:25', '2026-12-03 11:18:51'),
(6, 'PROD-261211090736-EDGZR', 2, 1, 1, 500.0000, 510.0000, NULL, 10.0000, 'finalizada', NULL, '2026-12-11 14:07:59', '2026-12-11 14:07:36', '2026-12-11 14:07:59'),
(7, 'PROD-261211091602-BD4YN', 6, 7, 1, 100.0000, 120.0000, NULL, 10.0000, 'finalizada', NULL, '2026-12-11 14:16:16', '2026-12-11 14:16:02', '2026-12-11 14:16:16');

-- --------------------------------------------------------

--
-- Table structure for table `produccion_detalles`
--

DROP TABLE IF EXISTS `produccion_detalles`;
CREATE TABLE IF NOT EXISTS `produccion_detalles` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `produccion_id` bigint UNSIGNED NOT NULL,
  `receta_detalle_id` bigint UNSIGNED DEFAULT NULL,
  `insumo_id` bigint UNSIGNED NOT NULL,
  `unidad_medida` varchar(30) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `cantidad_requerida` decimal(14,4) NOT NULL,
  `cantidad_consumida` decimal(14,4) DEFAULT NULL,
  `costo_unitario` decimal(14,4) DEFAULT NULL,
  `costo_total` decimal(14,4) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `produccion_detalles_receta_detalle_id_foreign` (`receta_detalle_id`),
  KEY `produccion_detalles_insumo_id_foreign` (`insumo_id`),
  KEY `produccion_detalles_produccion_id_insumo_id_index` (`produccion_id`,`insumo_id`)
) ENGINE=InnoDB AUTO_INCREMENT=72 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `produccion_detalles`
--

INSERT INTO `produccion_detalles` (`id`, `produccion_id`, `receta_detalle_id`, `insumo_id`, `unidad_medida`, `cantidad_requerida`, `cantidad_consumida`, `costo_unitario`, `costo_total`, `created_at`, `updated_at`) VALUES
(55, 5, 41, 1, 'kg', 0.7500, 0.7500, 4.0000, 3.0000, '2026-12-03 11:17:20', '2026-12-03 11:18:51'),
(56, 5, 42, 4, 'g', 7.5000, 7.5000, 0.0140, 0.1050, '2026-12-03 11:17:20', '2026-12-03 11:18:51'),
(57, 5, 43, 5, 'L', 0.4500, 0.4500, 0.0000, 0.0000, '2026-12-03 11:17:20', '2026-12-03 11:18:51'),
(58, 5, 44, 6, 'kg', 0.0150, 0.0150, 3.0000, 0.0450, '2026-12-03 11:17:20', '2026-12-03 11:18:51'),
(59, 5, 45, 7, 'g', 15.0000, 15.0000, 0.0010, 0.0150, '2026-12-03 11:17:20', '2026-12-03 11:18:51'),
(60, 5, 46, 9, 'g', 30.0000, 30.0000, 0.2500, 7.5000, '2026-12-03 11:17:20', '2026-12-03 11:18:51'),
(61, 6, 41, 1, 'kg', 25.0000, 25.0000, 4.0000, 100.0000, '2026-12-11 14:07:36', '2026-12-11 14:07:59'),
(62, 6, 42, 4, 'g', 250.0000, 250.0000, 0.0140, 3.5000, '2026-12-11 14:07:36', '2026-12-11 14:07:59'),
(63, 6, 43, 5, 'L', 15.0000, 15.0000, 0.0000, 0.0000, '2026-12-11 14:07:36', '2026-12-11 14:07:59'),
(64, 6, 44, 6, 'kg', 0.5000, 0.5000, 3.0000, 1.5000, '2026-12-11 14:07:36', '2026-12-11 14:07:59'),
(65, 6, 45, 7, 'g', 500.0000, 500.0000, 0.0010, 0.5000, '2026-12-11 14:07:36', '2026-12-11 14:07:59'),
(66, 6, 46, 9, 'g', 1000.0000, 1000.0000, 0.2927, 292.7000, '2026-12-11 14:07:36', '2026-12-11 14:07:59'),
(67, 7, 52, 1, 'kg', 3.3500, 3.3500, 4.0000, 13.4000, '2026-12-11 14:16:02', '2026-12-11 14:16:16'),
(68, 7, 54, 4, 'g', 50.0000, 50.0000, 0.0140, 0.7000, '2026-12-11 14:16:02', '2026-12-11 14:16:16'),
(69, 7, 53, 5, 'L', 1.9000, 1.9000, 0.0000, 0.0000, '2026-12-11 14:16:02', '2026-12-11 14:16:16'),
(70, 7, 55, 6, 'kg', 0.0700, 0.0700, 3.0000, 0.2100, '2026-12-11 14:16:02', '2026-12-11 14:16:16'),
(71, 7, 56, 7, 'g', 0.0700, 0.0700, 0.0010, 0.0001, '2026-12-11 14:16:02', '2026-12-11 14:16:16');

-- --------------------------------------------------------

--
-- Table structure for table `productos`
--

DROP TABLE IF EXISTS `productos`;
CREATE TABLE IF NOT EXISTS `productos` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `categoria_id` bigint UNSIGNED NOT NULL,
  `unidad_medida_id` bigint UNSIGNED NOT NULL,
  `nombre` varchar(150) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `descripcion` varchar(500) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `imagen` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `cantidad_presentacion` decimal(12,3) NOT NULL DEFAULT '1.000',
  `precio_presentacion` decimal(12,2) NOT NULL,
  `modalidad_venta` varchar(20) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'presentacion',
  `stock_actual` decimal(14,4) NOT NULL DEFAULT '0.0000',
  `activo` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `productos_categoria_id_foreign` (`categoria_id`),
  KEY `productos_unidad_medida_id_foreign` (`unidad_medida_id`),
  KEY `productos_activo_nombre_index` (`activo`,`nombre`)
) ENGINE=InnoDB AUTO_INCREMENT=8 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `productos`
--

INSERT INTO `productos` (`id`, `categoria_id`, `unidad_medida_id`, `nombre`, `descripcion`, `imagen`, `cantidad_presentacion`, `precio_presentacion`, `modalidad_venta`, `stock_actual`, `activo`, `created_at`, `updated_at`) VALUES
(1, 5, 3, 'pan normal', NULL, 'imagenes-productos/LrJYl5k8PKj3ZzRFbeAeKyPe3bxroHLzav3MW4lj.jpg', 4.000, 1.00, 'presentacion', 503.0000, 1, '2026-11-25 03:30:50', '2026-12-12 02:34:57'),
(5, 5, 3, 'Pan trigo', NULL, NULL, 5.000, 1.00, 'presentacion', 0.0000, 1, '2026-11-26 16:03:11', '2026-11-26 16:03:11'),
(7, 5, 3, 'Pan esquinado', NULL, 'imagenes-productos/HWHgkF22e21PebRHd04ndTcFEkSJihAH9rRob2hk.png', 4.000, 1.00, 'presentacion', 120.0000, 1, '2026-11-27 13:15:01', '2026-12-11 19:05:14');

-- --------------------------------------------------------

--
-- Table structure for table `proveedores`
--

DROP TABLE IF EXISTS `proveedores`;
CREATE TABLE IF NOT EXISTS `proveedores` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `tipo_documento` varchar(15) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'RUC',
  `numero_documento` varchar(20) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `razon_social` varchar(150) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `nombre_comercial` varchar(150) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `contacto` varchar(120) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `celular` varchar(20) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `telefono` varchar(20) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `email` varchar(150) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `direccion` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `observaciones` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `activo` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `proveedores_numero_documento_unique` (`numero_documento`)
) ENGINE=InnoDB AUTO_INCREMENT=11 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `proveedores`
--

INSERT INTO `proveedores` (`id`, `tipo_documento`, `numero_documento`, `razon_social`, `nombre_comercial`, `contacto`, `celular`, `telefono`, `email`, `direccion`, `observaciones`, `activo`, `created_at`, `updated_at`) VALUES
(9, 'DNI', '89878787', 'Sofia', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, '2026-11-24 23:59:20', '2026-11-26 15:17:51'),
(10, 'DNI', '83745754', 'Lurdes', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, '2026-11-24 23:59:39', '2026-11-24 23:59:39');

-- --------------------------------------------------------

--
-- Table structure for table `recetas`
--

DROP TABLE IF EXISTS `recetas`;
CREATE TABLE IF NOT EXISTS `recetas` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `producto_id` bigint UNSIGNED NOT NULL,
  `nombre` varchar(150) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `rendimiento` decimal(14,4) NOT NULL,
  `descripcion` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `preparacion` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `activo` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `recetas_producto_id_unique` (`producto_id`)
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `recetas`
--

INSERT INTO `recetas` (`id`, `producto_id`, `nombre`, `rendimiento`, `descripcion`, `preparacion`, `activo`, `created_at`, `updated_at`) VALUES
(2, 1, 'Receta de Pan Normal', 10.0000, NULL, NULL, 1, '2026-11-26 17:48:15', '2026-11-26 23:50:14'),
(3, 5, 'Receta de pan trigo', 10.0000, NULL, NULL, 1, '2026-11-26 17:50:17', '2026-11-26 23:46:50'),
(6, 7, 'Pan esquinado', 10.0000, NULL, '1. Mezclar los secos y activar: En un tazón, mezcla la harina con el azúcar y la levadura. Agrega la sal por un costado (evitando que toque directo a la levadura al inicio) e incorpora poco a poco el agua tibia hasta formar una masa rústica.\r\n2. Amasar: Pasa la masa a una superficie limpia y amasa durante 10 a 12 minutos hasta que quede lisa, suave y no se pegue en las manos. Si está muy seca en zonas frías o de altura, añade apenas unas gotas más de agua.\r\n3. Primer reposo: Forma una bola, tápala con un paño húmedo o bolsa limpia y déjala reposar 30 a 40 minutos en un lugar tibio para que relaje el gluten.\r\n4. Dividir y formar las 3 puntas: Divide la masa en 10 porciones iguales (de ~54 g cada una) y boléalas. Luego aplana ligeramente cada bolita formando un círculo y dobla tres lados hacia el centro presionando ligeramente los bordes para marcar bien las tres puntas o esquinas características.\r\n5. Fermentación final: Coloca los panes en una bandeja ligeramente enharinada o engrasada, cúbrelos y deja que leven entre 45 y 60 minutos (en climas fríos puede tomar hasta 75 minutos) hasta que dupliquen su volumen.\r\n6. Hornear: Precalienta el horno a 210 °C – 220 °C (puedes poner un recipiente metálico con un poco de agua en la base del horno para generar vapor y lograr corteza crocante). Hornea de 14 a 18 minutos hasta que estén bien dorados.', 1, '2026-12-11 14:15:36', '2026-12-11 14:15:36');

-- --------------------------------------------------------

--
-- Table structure for table `receta_detalles`
--

DROP TABLE IF EXISTS `receta_detalles`;
CREATE TABLE IF NOT EXISTS `receta_detalles` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `receta_id` bigint UNSIGNED NOT NULL,
  `insumo_id` bigint UNSIGNED NOT NULL,
  `cantidad` decimal(14,4) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `receta_detalles_receta_insumo_unique` (`receta_id`,`insumo_id`),
  KEY `receta_detalles_insumo_id_foreign` (`insumo_id`)
) ENGINE=InnoDB AUTO_INCREMENT=57 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `receta_detalles`
--

INSERT INTO `receta_detalles` (`id`, `receta_id`, `insumo_id`, `cantidad`, `created_at`, `updated_at`) VALUES
(23, 3, 4, 10.0000, '2026-11-26 23:48:23', '2026-11-26 23:48:23'),
(24, 3, 5, 0.3000, '2026-11-26 23:48:23', '2026-11-26 23:48:23'),
(25, 3, 6, 0.0200, '2026-11-26 23:48:23', '2026-11-26 23:48:23'),
(26, 3, 7, 10.0000, '2026-11-26 23:48:23', '2026-11-26 23:48:23'),
(27, 3, 8, 0.5000, '2026-11-26 23:48:23', '2026-11-26 23:48:23'),
(28, 3, 9, 15.0000, '2026-11-26 23:48:23', '2026-11-26 23:48:23'),
(41, 2, 1, 0.5000, '2026-11-26 23:58:01', '2026-11-26 23:58:01'),
(42, 2, 4, 5.0000, '2026-11-26 23:58:01', '2026-11-26 23:58:01'),
(43, 2, 5, 0.3000, '2026-11-26 23:58:01', '2026-11-26 23:58:01'),
(44, 2, 6, 0.0100, '2026-11-26 23:58:01', '2026-11-26 23:58:01'),
(45, 2, 7, 10.0000, '2026-11-26 23:58:01', '2026-11-26 23:58:01'),
(46, 2, 9, 20.0000, '2026-11-26 23:58:01', '2026-11-26 23:58:01'),
(52, 6, 1, 0.3350, '2026-12-11 14:15:36', '2026-12-11 14:15:36'),
(53, 6, 5, 0.1900, '2026-12-11 14:15:36', '2026-12-11 14:15:36'),
(54, 6, 4, 5.0000, '2026-12-11 14:15:36', '2026-12-11 14:15:36'),
(55, 6, 6, 0.0070, '2026-12-11 14:15:36', '2026-12-11 14:15:36'),
(56, 6, 7, 0.0070, '2026-12-11 14:15:36', '2026-12-11 14:15:36');

-- --------------------------------------------------------

--
-- Table structure for table `roles`
--

DROP TABLE IF EXISTS `roles`;
CREATE TABLE IF NOT EXISTS `roles` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `guard_name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `roles_name_guard_name_unique` (`name`,`guard_name`)
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `roles`
--

INSERT INTO `roles` (`id`, `name`, `guard_name`, `created_at`, `updated_at`) VALUES
(1, 'administrador', 'web', '2026-11-24 00:58:40', '2026-11-24 00:58:40'),
(2, 'maestro_panadero', 'web', '2026-11-24 00:58:40', '2026-11-24 00:58:40'),
(3, 'ayudante', 'web', '2026-11-24 00:58:40', '2026-11-24 00:58:40'),
(4, 'cliente', 'web', '2026-11-24 00:58:40', '2026-11-24 00:58:40'),
(5, 'encargado_caja', 'web', '2026-11-25 23:27:43', '2026-11-25 23:27:43'),
(6, 'repartidor', 'web', '2026-12-11 13:20:06', '2026-12-11 13:20:06');

-- --------------------------------------------------------

--
-- Table structure for table `role_has_permissions`
--

DROP TABLE IF EXISTS `role_has_permissions`;
CREATE TABLE IF NOT EXISTS `role_has_permissions` (
  `permission_id` bigint UNSIGNED NOT NULL,
  `role_id` bigint UNSIGNED NOT NULL,
  PRIMARY KEY (`permission_id`,`role_id`),
  KEY `role_has_permissions_role_id_foreign` (`role_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `role_has_permissions`
--

INSERT INTO `role_has_permissions` (`permission_id`, `role_id`) VALUES
(1, 1),
(2, 1),
(3, 1),
(4, 1),
(5, 1),
(6, 1),
(7, 1),
(8, 1),
(9, 1),
(10, 1),
(11, 1),
(12, 1),
(13, 1),
(14, 1),
(15, 1),
(16, 1),
(17, 1),
(18, 1),
(19, 1),
(20, 1),
(21, 1),
(22, 1),
(23, 1),
(24, 1),
(25, 1),
(26, 1),
(27, 1),
(28, 1),
(29, 1),
(30, 1),
(31, 1),
(32, 1),
(33, 1),
(34, 1),
(35, 1),
(36, 1),
(37, 1),
(38, 1),
(39, 1),
(40, 1),
(41, 1),
(42, 1),
(43, 1),
(44, 1),
(45, 1),
(46, 1),
(47, 1),
(48, 1),
(49, 1),
(50, 1),
(51, 1),
(1, 2),
(11, 2),
(16, 2),
(30, 2),
(38, 2),
(39, 2),
(40, 2),
(1, 3),
(11, 3),
(16, 3),
(30, 3),
(38, 3),
(39, 3),
(1, 5),
(33, 5),
(34, 5),
(35, 5),
(36, 5),
(41, 5),
(42, 5),
(50, 6),
(51, 6);

-- --------------------------------------------------------

--
-- Table structure for table `sessions`
--

DROP TABLE IF EXISTS `sessions`;
CREATE TABLE IF NOT EXISTS `sessions` (
  `id` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `user_id` bigint UNSIGNED DEFAULT NULL,
  `ip_address` varchar(45) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `user_agent` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `payload` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `last_activity` int NOT NULL,
  PRIMARY KEY (`id`),
  KEY `sessions_user_id_index` (`user_id`),
  KEY `sessions_last_activity_index` (`last_activity`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `sessions`
--

INSERT INTO `sessions` (`id`, `user_id`, `ip_address`, `user_agent`, `payload`, `last_activity`) VALUES
('9q9HoYsFd2LHFVls7DxGJupbUjOEilaCwaw4fEA1', 1, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36', 'YTo1OntzOjY6Il90b2tlbiI7czo0MDoiVlRTQUVzNWJDUzUwTEhSS3FzcTYwVFdwaTJZaUZkYnJwdlNSVkhEcSI7czo2OiJfZmxhc2giO2E6Mjp7czozOiJuZXciO2E6MDp7fXM6Mzoib2xkIjthOjA6e319czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6NTM6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMC9wZWRpZG9zLzIwL3BhZ29zLzIyL2NvbXByb2JhbnRlIjtzOjU6InJvdXRlIjtzOjI1OiJhZG1pbi5wZWRpZG9zLmNvbXByb2JhbnRlIjt9czo1MDoibG9naW5fd2ViXzU5YmEzNmFkZGMyYjJmOTQwMTU4MGYwMTRjN2Y1OGVhNGUzMDk4OWQiO2k6MTtzOjE3OiJwYXNzd29yZF9oYXNoX3dlYiI7czo2NDoiOTVmM2Y3Nzg2NzgyMjk1NDEwYzVjNDQ1MDBhMTg3ZjliM2NhMTBkNmVhYTkzMjgwZGI3ZWExYTJiY2I5NGViZSI7fQ==', 1797054683),
('AjpY9RZ5h58wk8SXPWGMpPAEJcAQMJC1rShcksB1', 3, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36 Edg/158.0.0.0', 'YTo1OntzOjY6Il90b2tlbiI7czo0MDoiUGtBeHlTTG9vanBpV09qcHdaM1MweWh3cER1R21ra0piZ3phSFVvNSI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MzA6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMC9jYXRhbG9nbyI7czo1OiJyb3V0ZSI7czo4OiJjYXRhbG9nbyI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fXM6NTA6ImxvZ2luX3dlYl81OWJhMzZhZGRjMmIyZjk0MDE1ODBmMDE0YzdmNThlYTRlMzA5ODlkIjtpOjM7czoxNzoicGFzc3dvcmRfaGFzaF93ZWIiO3M6NjQ6IjhjZmRkMjhiYTgwN2VlOTljMDVmNzUwOWNjMzEzNjk5OWJmMmNlZGFlNzBhNWE3Y2M4OTY3MWQ5ZWZkYzQzZGEiO30=', 1797046826),
('cq991VtgQo7fBb8ryQf81mVd8OuzBEX8UkTW6ZmG', 1, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36 OPR/141.0.0.0', 'YTo2OntzOjY6Il90b2tlbiI7czo0MDoiTkc4R1dhMG1LbHlMNjZ2ekl4QkpuYnFlYktxRUhCamFvR21kNjRCYSI7czozOiJ1cmwiO2E6MTp7czo4OiJpbnRlbmRlZCI7czo1MzoiaHR0cDovLzEyNy4wLjAuMTo4MDAwL3BlZGlkb3MvMjAvcGFnb3MvMjIvY29tcHJvYmFudGUiO31zOjk6Il9wcmV2aW91cyI7YToyOntzOjM6InVybCI7czo1MzoiaHR0cDovLzEyNy4wLjAuMTo4MDAwL3BlZGlkb3MvMjAvcGFnb3MvMjIvY29tcHJvYmFudGUiO3M6NToicm91dGUiO3M6MjU6ImFkbWluLnBlZGlkb3MuY29tcHJvYmFudGUiO31zOjY6Il9mbGFzaCI7YToyOntzOjM6Im9sZCI7YTowOnt9czozOiJuZXciO2E6MDp7fX1zOjUwOiJsb2dpbl93ZWJfNTliYTM2YWRkYzJiMmY5NDAxNTgwZjAxNGM3ZjU4ZWE0ZTMwOTg5ZCI7aToxO3M6MTc6InBhc3N3b3JkX2hhc2hfd2ViIjtzOjY0OiI5NWYzZjc3ODY3ODIyOTU0MTBjNWM0NDUwMGExODdmOWIzY2ExMGQ2ZWFhOTMyODBkYjdlYTFhMmJjYjk0ZWJlIjt9', 1797053572);

-- --------------------------------------------------------

--
-- Table structure for table `unidades_medida`
--

DROP TABLE IF EXISTS `unidades_medida`;
CREATE TABLE IF NOT EXISTS `unidades_medida` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `nombre` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `abreviatura` varchar(15) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `tipo` varchar(30) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `factor_conversion` decimal(15,6) NOT NULL DEFAULT '1.000000',
  `unidad_base_id` bigint UNSIGNED DEFAULT NULL,
  `activo` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `unidades_medida_nombre_unique` (`nombre`),
  UNIQUE KEY `unidades_medida_abreviatura_unique` (`abreviatura`),
  KEY `unidades_medida_unidad_base_id_foreign` (`unidad_base_id`)
) ENGINE=InnoDB AUTO_INCREMENT=8 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `unidades_medida`
--

INSERT INTO `unidades_medida` (`id`, `nombre`, `abreviatura`, `tipo`, `factor_conversion`, `unidad_base_id`, `activo`, `created_at`, `updated_at`) VALUES
(1, 'Kilogramo', 'kg', 'peso', 1.000000, NULL, 1, '2026-11-24 02:29:51', '2026-11-24 02:29:51'),
(2, 'Litro', 'L', 'volumen', 1.000000, NULL, 1, '2026-11-24 02:29:51', '2026-11-24 02:29:51'),
(3, 'Unidad', 'und', 'unidad', 1.000000, NULL, 1, '2026-11-24 02:29:51', '2026-11-24 02:29:51'),
(5, 'Mililitro', 'ml', 'volumen', 0.001000, 2, 1, '2026-11-24 02:29:51', '2026-11-24 02:29:51'),
(7, 'gramo', 'g', 'peso', 0.001000, 1, 1, '2026-11-24 19:59:19', '2026-11-24 19:59:19');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

DROP TABLE IF EXISTS `users`;
CREATE TABLE IF NOT EXISTS `users` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `activo` tinyint(1) NOT NULL DEFAULT '1',
  `remember_token` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `desactivado_at` timestamp NULL DEFAULT NULL,
  `desactivado_por` bigint UNSIGNED DEFAULT NULL,
  `motivo_desactivacion` varchar(500) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `users_email_unique` (`email`),
  KEY `users_desactivado_por_foreign` (`desactivado_por`)
) ENGINE=InnoDB AUTO_INCREMENT=9 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `email_verified_at`, `password`, `activo`, `remember_token`, `created_at`, `updated_at`, `desactivado_at`, `desactivado_por`, `motivo_desactivacion`) VALUES
(1, 'Marleny Conza', 'admin@panaderia.com', NULL, '$2y$12$1N6jX4GsIn7/p..6N1GOOeH3MYy6GDw5CJ31E/0Y4y3Oq72DdBQTS', 1, NULL, '2026-11-24 01:00:27', '2026-12-03 15:41:06', NULL, NULL, NULL),
(2, 'Cliente Prueba', 'clienteprueba@gmail.com', NULL, '$2y$12$FD.JwpeL/OWvm9.es4pgL.a70OCOzUWFeGzmk259XSNusRDAfHW1.', 1, NULL, '2026-11-24 01:07:42', '2026-11-24 01:07:42', NULL, NULL, NULL),
(3, 'kayla', 'kaylaconza@gmail.com', NULL, '$2y$12$datHSXHcHKnyiK7vjrECpOO.KNmX2cVgWIfXU1i4Jw/m.QkLsVHNy', 1, '4NIHwp3zSAu9Jn44j1eJ8jXWo63yCrHIKi3BQCtCX2aDR8fxekK7jBqhbnom', '2026-11-24 01:48:05', '2026-12-11 00:32:17', NULL, NULL, NULL),
(4, 'Yasmin', 'yasmin@gmail.com', NULL, '$2y$12$JOxDeuAnyRfjREz0DYP5BuoxOSW.tJxdvPWOJCWI.jZWQ/7uYfS8S', 1, NULL, '2026-11-25 00:41:07', '2026-11-25 00:41:07', NULL, NULL, NULL),
(5, 'Carlos Mendoza', 'maestro@panaderia.com', NULL, '$2y$12$9fZPIzE..zJGDqmUJcqRIepwpMq.ixrzm1OHlQlq3vTl4uJBUjKmC', 1, NULL, '2026-11-26 00:17:33', '2026-11-26 00:17:33', NULL, NULL, NULL),
(6, 'Rosa Quispe', 'caja@panaderia.com', NULL, '$2y$12$NpKtvtke/P6f4Sm9v97qA.2cpU/96AfRR1dpP4PI9w2xEI.AaIMV6', 1, NULL, '2026-11-26 00:17:33', '2026-11-26 00:17:33', NULL, NULL, NULL),
(7, 'mariaj', 'maria@gmail.com', NULL, '$2y$12$zdP9s8sWaCACFYP.fpV3s.r6w4jWyl1F.ONJ6mfLbtDMUa7X4QWPS', 1, NULL, '2026-11-26 12:24:59', '2026-11-26 12:25:31', NULL, NULL, NULL),
(8, 'Marleny', 'kaylamarlenyct@gmail.com', NULL, '$2y$12$E4pmV2FaQoC5kn/WX9FmBeITkU9pUKL71hZPIQNC6SZVJ1NKgj1VG', 1, NULL, '2026-12-11 13:48:35', '2026-12-11 13:48:35', NULL, NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `ventas`
--

DROP TABLE IF EXISTS `ventas`;
CREATE TABLE IF NOT EXISTS `ventas` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `codigo` varchar(40) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `caja_id` bigint UNSIGNED NOT NULL,
  `cliente_id` bigint UNSIGNED DEFAULT NULL,
  `usuario_id` bigint UNSIGNED NOT NULL,
  `medio_pago_id` bigint UNSIGNED NOT NULL,
  `subtotal` decimal(14,2) NOT NULL,
  `descuento` decimal(14,2) NOT NULL DEFAULT '0.00',
  `total` decimal(14,2) NOT NULL,
  `estado` varchar(20) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'completada',
  `observaciones` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `motivo_anulacion` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `anulada_por` bigint UNSIGNED DEFAULT NULL,
  `anulada_en` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `ventas_codigo_unique` (`codigo`),
  KEY `ventas_cliente_id_foreign` (`cliente_id`),
  KEY `ventas_usuario_id_foreign` (`usuario_id`),
  KEY `ventas_medio_pago_id_foreign` (`medio_pago_id`),
  KEY `ventas_anulada_por_foreign` (`anulada_por`),
  KEY `ventas_caja_id_estado_index` (`caja_id`,`estado`),
  KEY `ventas_created_at_estado_index` (`created_at`,`estado`)
) ENGINE=InnoDB AUTO_INCREMENT=12 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `ventas`
--

INSERT INTO `ventas` (`id`, `codigo`, `caja_id`, `cliente_id`, `usuario_id`, `medio_pago_id`, `subtotal`, `descuento`, `total`, `estado`, `observaciones`, `motivo_anulacion`, `anulada_por`, `anulada_en`, `created_at`, `updated_at`) VALUES
(5, 'VTA-261203080243-0MLR', 3, NULL, 1, 1, 0.50, 0.00, 0.50, 'completada', NULL, NULL, NULL, NULL, '2026-12-03 13:02:43', '2026-12-03 13:02:43'),
(6, 'VTA-261203101736-TDAB', 3, NULL, 1, 2, 1.00, 0.00, 1.00, 'anulada', NULL, 'producto devuelto', 1, '2026-12-03 15:21:13', '2026-12-03 15:17:36', '2026-12-03 15:21:13'),
(7, 'VTA-261203101934-SVOR', 3, NULL, 1, 1, 1.00, 0.00, 1.00, 'completada', NULL, NULL, NULL, NULL, '2026-12-03 15:19:34', '2026-12-03 15:19:34'),
(8, 'VTA-261203102236-MDJ5', 3, NULL, 1, 1, 0.50, 0.00, 0.50, 'completada', NULL, NULL, NULL, NULL, '2026-12-03 15:22:36', '2026-12-03 15:22:36'),
(9, 'VTA-261203102455-LVET', 3, NULL, 1, 1, 0.50, 0.00, 0.50, 'anulada', NULL, 'algo paso', 1, '2026-12-03 15:25:30', '2026-12-03 15:24:55', '2026-12-03 15:25:30'),
(10, 'VTA-261211090957-ZTIY', 4, NULL, 1, 1, 0.50, 0.00, 0.50, 'completada', NULL, NULL, NULL, NULL, '2026-12-11 14:09:57', '2026-12-11 14:09:57'),
(11, 'VTA-261211122227-NVDX', 4, NULL, 1, 1, 0.50, 0.00, 0.50, 'completada', NULL, NULL, NULL, NULL, '2026-12-11 17:22:27', '2026-12-11 17:22:27');

-- --------------------------------------------------------

--
-- Table structure for table `venta_detalles`
--

DROP TABLE IF EXISTS `venta_detalles`;
CREATE TABLE IF NOT EXISTS `venta_detalles` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `venta_id` bigint UNSIGNED NOT NULL,
  `producto_id` bigint UNSIGNED NOT NULL,
  `producto_nombre` varchar(150) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `cantidad` decimal(14,4) NOT NULL,
  `precio_unitario` decimal(14,4) NOT NULL,
  `subtotal` decimal(14,2) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `venta_detalles_venta_id_foreign` (`venta_id`),
  KEY `venta_detalles_producto_id_created_at_index` (`producto_id`,`created_at`)
) ENGINE=InnoDB AUTO_INCREMENT=12 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `venta_detalles`
--

INSERT INTO `venta_detalles` (`id`, `venta_id`, `producto_id`, `producto_nombre`, `cantidad`, `precio_unitario`, `subtotal`, `created_at`, `updated_at`) VALUES
(5, 5, 1, 'pan normal', 2.0000, 0.2500, 0.50, '2026-12-03 13:02:43', '2026-12-03 13:02:43'),
(6, 6, 1, 'pan normal', 4.0000, 0.2500, 1.00, '2026-12-03 15:17:36', '2026-12-03 15:17:36'),
(7, 7, 1, 'pan normal', 4.0000, 0.2500, 1.00, '2026-12-03 15:19:34', '2026-12-03 15:19:34'),
(8, 8, 1, 'pan normal', 2.0000, 0.2500, 0.50, '2026-12-03 15:22:36', '2026-12-03 15:22:36'),
(9, 9, 1, 'pan normal', 2.0000, 0.2500, 0.50, '2026-12-03 15:24:55', '2026-12-03 15:24:55'),
(10, 10, 1, 'pan normal', 2.0000, 0.2500, 0.50, '2026-12-11 14:09:57', '2026-12-11 14:09:57'),
(11, 11, 1, 'pan normal', 2.0000, 0.2500, 0.50, '2026-12-11 17:22:27', '2026-12-11 17:22:27');

--
-- Constraints for dumped tables
--

--
-- Constraints for table `cajas`
--
ALTER TABLE `cajas`
  ADD CONSTRAINT `cajas_usuario_apertura_id_foreign` FOREIGN KEY (`usuario_apertura_id`) REFERENCES `users` (`id`) ON DELETE RESTRICT,
  ADD CONSTRAINT `cajas_usuario_cierre_id_foreign` FOREIGN KEY (`usuario_cierre_id`) REFERENCES `users` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `clientes`
--
ALTER TABLE `clientes`
  ADD CONSTRAINT `clientes_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `compras`
--
ALTER TABLE `compras`
  ADD CONSTRAINT `compras_proveedor_id_foreign` FOREIGN KEY (`proveedor_id`) REFERENCES `proveedores` (`id`) ON DELETE RESTRICT,
  ADD CONSTRAINT `compras_usuario_id_foreign` FOREIGN KEY (`usuario_id`) REFERENCES `users` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `compra_detalles`
--
ALTER TABLE `compra_detalles`
  ADD CONSTRAINT `compra_detalles_compra_id_foreign` FOREIGN KEY (`compra_id`) REFERENCES `compras` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `compra_detalles_insumo_id_foreign` FOREIGN KEY (`insumo_id`) REFERENCES `insumos` (`id`) ON DELETE RESTRICT,
  ADD CONSTRAINT `compra_detalles_presentacion_id_foreign` FOREIGN KEY (`presentacion_id`) REFERENCES `presentaciones_insumo` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `compra_detalles_unidad_medida_id_foreign` FOREIGN KEY (`unidad_medida_id`) REFERENCES `unidades_medida` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `comprobantes`
--
ALTER TABLE `comprobantes`
  ADD CONSTRAINT `comprobantes_venta_id_foreign` FOREIGN KEY (`venta_id`) REFERENCES `ventas` (`id`) ON DELETE RESTRICT;

--
-- Constraints for table `historial_costos_insumos`
--
ALTER TABLE `historial_costos_insumos`
  ADD CONSTRAINT `historial_costos_insumos_insumo_id_foreign` FOREIGN KEY (`insumo_id`) REFERENCES `insumos` (`id`) ON DELETE RESTRICT,
  ADD CONSTRAINT `historial_costos_insumos_usuario_id_foreign` FOREIGN KEY (`usuario_id`) REFERENCES `users` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `insumos`
--
ALTER TABLE `insumos`
  ADD CONSTRAINT `insumos_categoria_id_foreign` FOREIGN KEY (`categoria_id`) REFERENCES `categorias` (`id`) ON DELETE RESTRICT,
  ADD CONSTRAINT `insumos_unidad_medida_id_foreign` FOREIGN KEY (`unidad_medida_id`) REFERENCES `unidades_medida` (`id`) ON DELETE RESTRICT;

--
-- Constraints for table `model_has_permissions`
--
ALTER TABLE `model_has_permissions`
  ADD CONSTRAINT `model_has_permissions_permission_id_foreign` FOREIGN KEY (`permission_id`) REFERENCES `permissions` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `model_has_roles`
--
ALTER TABLE `model_has_roles`
  ADD CONSTRAINT `model_has_roles_role_id_foreign` FOREIGN KEY (`role_id`) REFERENCES `roles` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `movimientos_caja`
--
ALTER TABLE `movimientos_caja`
  ADD CONSTRAINT `movimientos_caja_caja_id_foreign` FOREIGN KEY (`caja_id`) REFERENCES `cajas` (`id`) ON DELETE RESTRICT,
  ADD CONSTRAINT `movimientos_caja_pago_pedido_id_foreign` FOREIGN KEY (`pago_pedido_id`) REFERENCES `pago_pedidos` (`id`) ON DELETE RESTRICT,
  ADD CONSTRAINT `movimientos_caja_usuario_id_foreign` FOREIGN KEY (`usuario_id`) REFERENCES `users` (`id`) ON DELETE RESTRICT,
  ADD CONSTRAINT `movimientos_caja_venta_id_foreign` FOREIGN KEY (`venta_id`) REFERENCES `ventas` (`id`) ON DELETE RESTRICT;

--
-- Constraints for table `movimientos_inventario`
--
ALTER TABLE `movimientos_inventario`
  ADD CONSTRAINT `movimientos_inventario_compra_id_foreign` FOREIGN KEY (`compra_id`) REFERENCES `compras` (`id`) ON DELETE RESTRICT,
  ADD CONSTRAINT `movimientos_inventario_insumo_id_foreign` FOREIGN KEY (`insumo_id`) REFERENCES `insumos` (`id`) ON DELETE RESTRICT,
  ADD CONSTRAINT `movimientos_inventario_pedido_id_foreign` FOREIGN KEY (`pedido_id`) REFERENCES `pedidos` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `movimientos_inventario_produccion_id_foreign` FOREIGN KEY (`produccion_id`) REFERENCES `producciones` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `movimientos_inventario_producto_id_foreign` FOREIGN KEY (`producto_id`) REFERENCES `productos` (`id`) ON DELETE RESTRICT,
  ADD CONSTRAINT `movimientos_inventario_usuario_id_foreign` FOREIGN KEY (`usuario_id`) REFERENCES `users` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `pagos_compra`
--
ALTER TABLE `pagos_compra`
  ADD CONSTRAINT `pagos_compra_compra_id_foreign` FOREIGN KEY (`compra_id`) REFERENCES `compras` (`id`) ON DELETE RESTRICT,
  ADD CONSTRAINT `pagos_compra_usuario_id_foreign` FOREIGN KEY (`usuario_id`) REFERENCES `users` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `pago_pedidos`
--
ALTER TABLE `pago_pedidos`
  ADD CONSTRAINT `pago_pedidos_medio_pago_id_foreign` FOREIGN KEY (`medio_pago_id`) REFERENCES `medios_pago` (`id`) ON DELETE RESTRICT,
  ADD CONSTRAINT `pago_pedidos_pedido_id_foreign` FOREIGN KEY (`pedido_id`) REFERENCES `pedidos` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `pedidos`
--
ALTER TABLE `pedidos`
  ADD CONSTRAINT `pedidos_cliente_id_foreign` FOREIGN KEY (`cliente_id`) REFERENCES `clientes` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `pedidos_entregado_por_id_foreign` FOREIGN KEY (`entregado_por_id`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `pedidos_repartidor_id_foreign` FOREIGN KEY (`repartidor_id`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `pedidos_venta_id_foreign` FOREIGN KEY (`venta_id`) REFERENCES `ventas` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `pedido_detalles`
--
ALTER TABLE `pedido_detalles`
  ADD CONSTRAINT `pedido_detalles_pedido_id_foreign` FOREIGN KEY (`pedido_id`) REFERENCES `pedidos` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `pedido_detalles_producto_id_foreign` FOREIGN KEY (`producto_id`) REFERENCES `productos` (`id`) ON DELETE RESTRICT;

--
-- Constraints for table `presentaciones_insumo`
--
ALTER TABLE `presentaciones_insumo`
  ADD CONSTRAINT `presentaciones_insumo_insumo_id_foreign` FOREIGN KEY (`insumo_id`) REFERENCES `insumos` (`id`) ON DELETE RESTRICT,
  ADD CONSTRAINT `presentaciones_insumo_unidad_medida_id_foreign` FOREIGN KEY (`unidad_medida_id`) REFERENCES `unidades_medida` (`id`) ON DELETE RESTRICT;

--
-- Constraints for table `producciones`
--
ALTER TABLE `producciones`
  ADD CONSTRAINT `producciones_producto_id_foreign` FOREIGN KEY (`producto_id`) REFERENCES `productos` (`id`) ON DELETE RESTRICT,
  ADD CONSTRAINT `producciones_receta_id_foreign` FOREIGN KEY (`receta_id`) REFERENCES `recetas` (`id`) ON DELETE RESTRICT,
  ADD CONSTRAINT `producciones_usuario_id_foreign` FOREIGN KEY (`usuario_id`) REFERENCES `users` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `produccion_detalles`
--
ALTER TABLE `produccion_detalles`
  ADD CONSTRAINT `produccion_detalles_insumo_id_foreign` FOREIGN KEY (`insumo_id`) REFERENCES `insumos` (`id`) ON DELETE RESTRICT,
  ADD CONSTRAINT `produccion_detalles_produccion_id_foreign` FOREIGN KEY (`produccion_id`) REFERENCES `producciones` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `produccion_detalles_receta_detalle_id_foreign` FOREIGN KEY (`receta_detalle_id`) REFERENCES `receta_detalles` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `productos`
--
ALTER TABLE `productos`
  ADD CONSTRAINT `productos_categoria_id_foreign` FOREIGN KEY (`categoria_id`) REFERENCES `categorias` (`id`) ON DELETE RESTRICT,
  ADD CONSTRAINT `productos_unidad_medida_id_foreign` FOREIGN KEY (`unidad_medida_id`) REFERENCES `unidades_medida` (`id`) ON DELETE RESTRICT;

--
-- Constraints for table `recetas`
--
ALTER TABLE `recetas`
  ADD CONSTRAINT `recetas_producto_id_foreign` FOREIGN KEY (`producto_id`) REFERENCES `productos` (`id`) ON DELETE RESTRICT;

--
-- Constraints for table `receta_detalles`
--
ALTER TABLE `receta_detalles`
  ADD CONSTRAINT `receta_detalles_insumo_id_foreign` FOREIGN KEY (`insumo_id`) REFERENCES `insumos` (`id`) ON DELETE RESTRICT,
  ADD CONSTRAINT `receta_detalles_receta_id_foreign` FOREIGN KEY (`receta_id`) REFERENCES `recetas` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `role_has_permissions`
--
ALTER TABLE `role_has_permissions`
  ADD CONSTRAINT `role_has_permissions_permission_id_foreign` FOREIGN KEY (`permission_id`) REFERENCES `permissions` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `role_has_permissions_role_id_foreign` FOREIGN KEY (`role_id`) REFERENCES `roles` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `unidades_medida`
--
ALTER TABLE `unidades_medida`
  ADD CONSTRAINT `unidades_medida_unidad_base_id_foreign` FOREIGN KEY (`unidad_base_id`) REFERENCES `unidades_medida` (`id`) ON DELETE RESTRICT;

--
-- Constraints for table `users`
--
ALTER TABLE `users`
  ADD CONSTRAINT `users_desactivado_por_foreign` FOREIGN KEY (`desactivado_por`) REFERENCES `users` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `ventas`
--
ALTER TABLE `ventas`
  ADD CONSTRAINT `ventas_anulada_por_foreign` FOREIGN KEY (`anulada_por`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `ventas_caja_id_foreign` FOREIGN KEY (`caja_id`) REFERENCES `cajas` (`id`) ON DELETE RESTRICT,
  ADD CONSTRAINT `ventas_cliente_id_foreign` FOREIGN KEY (`cliente_id`) REFERENCES `clientes` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `ventas_medio_pago_id_foreign` FOREIGN KEY (`medio_pago_id`) REFERENCES `medios_pago` (`id`) ON DELETE RESTRICT,
  ADD CONSTRAINT `ventas_usuario_id_foreign` FOREIGN KEY (`usuario_id`) REFERENCES `users` (`id`) ON DELETE RESTRICT;

--
-- Constraints for table `venta_detalles`
--
ALTER TABLE `venta_detalles`
  ADD CONSTRAINT `venta_detalles_producto_id_foreign` FOREIGN KEY (`producto_id`) REFERENCES `productos` (`id`) ON DELETE RESTRICT,
  ADD CONSTRAINT `venta_detalles_venta_id_foreign` FOREIGN KEY (`venta_id`) REFERENCES `ventas` (`id`) ON DELETE RESTRICT;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
