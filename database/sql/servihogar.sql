-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Host: db
-- Generation Time: Nov 26, 2026 at 04:02 AM
-- Server version: 8.4.13
-- PHP Version: 8.3.36

--
-- ServiHogar - REST API Proyecto final - Modulo 9 PHP - DGTIC UNAM Database schema and sample data
--
SET FOREIGN_KEY_CHECKS=0;
SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `servihogar`
--

-- --------------------------------------------------------

--
-- Table structure for table `bookings`
--

CREATE TABLE `bookings` (
  `id` bigint UNSIGNED NOT NULL,
  `service_id` bigint UNSIGNED NOT NULL,
  `scheduled_at` datetime NOT NULL,
  `status` varchar(45) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'pendiente',
  `total` decimal(10,2) NOT NULL,
  `notes` text COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `bookings`
--

INSERT INTO `bookings` (`id`, `service_id`, `scheduled_at`, `status`, `total`, `notes`, `created_at`, `updated_at`) VALUES
(1, 1, '2026-12-15 10:00:00', 'pendiente', 500.00, 'Limpieza general de sala, comedor y habitaciones.', '2026-11-26 03:44:02', '2026-11-26 03:44:02'),
(2, 2, '2026-12-16 09:00:00', 'pendiente', 800.00, 'Limpieza profunda de cocina y baños.', '2026-11-26 03:44:04', '2026-11-26 03:44:04'),
(3, 3, '2026-12-17 12:00:00', 'pendiente', 350.00, 'Revisar una fuga de agua debajo del lavabo.', '2026-11-26 03:44:06', '2026-11-26 03:44:06'),
(4, 6, '2026-12-18 11:00:00', 'pendiente', 400.00, 'Instalación de dos lámparas en la sala.', '2026-11-26 03:44:08', '2026-11-26 03:44:08');

-- --------------------------------------------------------

--
-- Table structure for table `categories`
--

CREATE TABLE `categories` (
  `id` bigint UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` text COLLATE utf8mb4_unicode_ci,
  `status` tinyint(1) NOT NULL DEFAULT '1'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `categories`
--

INSERT INTO `categories` (`id`, `created_at`, `updated_at`, `name`, `description`, `status`) VALUES
(1, '2026-11-26 03:21:16', '2026-11-26 03:21:16', 'Limpieza', 'Servicios de limpieza para casas y oficinas.', 1),
(2, '2026-11-26 03:21:19', '2026-11-26 03:21:19', 'Plomería', 'Servicios relacionados con tuberías, fugas e instalaciones de agua.', 1),
(3, '2026-11-26 03:21:21', '2026-11-26 03:21:21', 'Electricidad', 'Instalaciones y reparaciones eléctricas.', 1);

-- --------------------------------------------------------

--
-- Table structure for table `services`
--

CREATE TABLE `services` (
  `id` bigint UNSIGNED NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `category_id` bigint UNSIGNED NOT NULL,
  `description` text COLLATE utf8mb4_unicode_ci,
  `base_price` decimal(10,2) NOT NULL,
  `estimated_duration` int DEFAULT NULL,
  `status` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `services`
--

INSERT INTO `services` (`id`, `name`, `category_id`, `description`, `base_price`, `estimated_duration`, `status`, `created_at`, `updated_at`) VALUES
(1, 'Limpieza básica', 1, 'Limpieza general del hogar.', 500.00, 180, 1, '2026-11-26 03:26:47', '2026-11-26 03:26:47'),
(2, 'Limpieza profunda', 1, 'Cocina, baño y áreas difíciles.', 800.00, 300, 1, '2026-11-26 03:26:50', '2026-11-26 03:26:50'),
(3, 'Reparación de fugas', 2, 'Baños, cocinas, lavabos y tuberías.', 350.00, 90, 1, '2026-11-26 03:26:51', '2026-11-26 03:26:51'),
(4, 'Instalación de grifos', 2, 'Llaves y mezcladoras.', 400.00, 60, 1, '2026-11-26 03:26:53', '2026-11-26 03:26:53'),
(5, 'Instalación de contactos', 3, 'Contactos y apagadores.', 350.00, 60, 1, '2026-11-26 03:26:55', '2026-11-26 03:26:55'),
(6, 'Instalación de lámparas', 3, 'Lámparas y focos decorativos.', 400.00, 60, 1, '2026-11-26 03:26:57', '2026-11-26 03:26:57');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `bookings`
--
ALTER TABLE `bookings`
  ADD PRIMARY KEY (`id`),
  ADD KEY `bookings_service_id_foreign` (`service_id`);

--
-- Indexes for table `categories`
--
ALTER TABLE `categories`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `categories_name_unique` (`name`);

--
-- Indexes for table `services`
--
ALTER TABLE `services`
  ADD PRIMARY KEY (`id`),
  ADD KEY `services_category_id_foreign` (`category_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `bookings`
--
ALTER TABLE `bookings`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `categories`
--
ALTER TABLE `categories`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `services`
--
ALTER TABLE `services`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `bookings`
--
ALTER TABLE `bookings`
  ADD CONSTRAINT `bookings_service_id_foreign` FOREIGN KEY (`service_id`) REFERENCES `services` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE;

--
-- Constraints for table `services`
--
ALTER TABLE `services`
  ADD CONSTRAINT `services_category_id_foreign` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE;
SET FOREIGN_KEY_CHECKS=1;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
