-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: localhost
-- Generation Time: Nov 17, 2025 at 01:03 PM
-- Server version: 10.4.28-MariaDB
-- PHP Version: 8.2.4

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `crumbin`
--

-- --------------------------------------------------------

--
-- Table structure for table `addresses`
--

CREATE TABLE `addresses` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `type` varchar(255) DEFAULT NULL,
  `address_line` varchar(255) NOT NULL,
  `city` varchar(255) NOT NULL,
  `state` varchar(255) NOT NULL,
  `postal_code` varchar(10) NOT NULL,
  `phone` varchar(15) NOT NULL,
  `is_default` tinyint(1) NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `addresses`
--

INSERT INTO `addresses` (`id`, `user_id`, `type`, `address_line`, `city`, `state`, `postal_code`, `phone`, `is_default`, `created_at`, `updated_at`) VALUES
(4, 2, 'Home', '787 azad nagar indore', 'indore', 'MP', '452001', '7049339943', 0, '2025-10-12 04:16:34', '2025-11-08 08:00:05'),
(5, 2, 'Home', '101 Prinices sky business park , vijay namgr aindore', 'indoer', 'mp', '452001', '7049339943', 1, '2025-10-12 04:17:20', '2025-11-08 08:00:05'),
(6, 2, 'aqweqw', 'eqwe', 'qwe', 'qwe', '452001', '7049339943', 0, '2025-10-12 04:17:37', '2025-11-08 08:00:05'),
(8, 3, '1212', 'Nolkha indore', 'indore', 'Madhya Pradesh', '452001', '7049339943', 1, '2025-10-12 04:44:50', '2025-10-12 04:45:01'),
(12, 1, 'Home', 'f', 'f', 'Madhaya Pradesh', '452001', '7049339943', 1, '2025-11-10 01:54:37', '2025-11-10 01:54:45');

-- --------------------------------------------------------

--
-- Table structure for table `cache`
--

CREATE TABLE `cache` (
  `key` varchar(255) NOT NULL,
  `value` mediumtext NOT NULL,
  `expiration` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `cache_locks`
--

CREATE TABLE `cache_locks` (
  `key` varchar(255) NOT NULL,
  `owner` varchar(255) NOT NULL,
  `expiration` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `carts`
--

CREATE TABLE `carts` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED DEFAULT NULL,
  `session_id` varchar(255) DEFAULT NULL,
  `product_id` bigint(20) UNSIGNED NOT NULL,
  `quantity` int(11) NOT NULL DEFAULT 1,
  `price` decimal(10,2) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `carts`
--

INSERT INTO `carts` (`id`, `user_id`, `session_id`, `product_id`, `quantity`, `price`, `created_at`, `updated_at`) VALUES
(16, NULL, '1swKOPqGdW3kqP0agah2moOpcL9K0CpkIG3zL6G7', 14, 1, 1400.00, '2025-10-09 03:09:53', '2025-10-09 03:09:53'),
(17, NULL, '1swKOPqGdW3kqP0agah2moOpcL9K0CpkIG3zL6G7', 16, 1, 1400.00, '2025-10-09 03:09:56', '2025-10-09 03:09:56'),
(18, NULL, '1swKOPqGdW3kqP0agah2moOpcL9K0CpkIG3zL6G7', 12, 2, 1212.00, '2025-10-09 03:09:57', '2025-10-09 03:09:57'),
(19, NULL, '1swKOPqGdW3kqP0agah2moOpcL9K0CpkIG3zL6G7', 11, 1, 5600.00, '2025-10-09 03:09:59', '2025-10-09 03:09:59'),
(28, NULL, 'xMo3vXHC1EjGvQ8WYCagdfv6HJRAWecy6kpoRINb', 11, 4, 5600.00, '2025-10-11 01:42:37', '2025-10-11 01:43:02'),
(29, NULL, 'xMo3vXHC1EjGvQ8WYCagdfv6HJRAWecy6kpoRINb', 16, 2, 1400.00, '2025-10-11 01:43:04', '2025-10-11 01:43:18'),
(30, NULL, 'xMo3vXHC1EjGvQ8WYCagdfv6HJRAWecy6kpoRINb', 14, 3, 1400.00, '2025-10-11 01:43:05', '2025-10-11 01:43:19'),
(31, NULL, 'xMo3vXHC1EjGvQ8WYCagdfv6HJRAWecy6kpoRINb', 12, 2, 1212.00, '2025-10-11 01:43:07', '2025-10-11 01:43:16'),
(32, NULL, 'CPLenpf1v09t8y0e3hopP2tL5dgOROMxKNO6y3ty', 14, 2, 1400.00, '2025-10-11 01:45:15', '2025-10-11 01:45:17'),
(44, NULL, 'HJhbbkAdplLKl1qVjctkqbt7QJ5bXg1aOOjCRZuO', 71, 1, 123.00, '2025-10-12 04:44:03', '2025-10-12 04:44:03'),
(45, NULL, 'HJhbbkAdplLKl1qVjctkqbt7QJ5bXg1aOOjCRZuO', 1, 1, 69.00, '2025-10-12 04:44:04', '2025-10-12 04:44:04'),
(46, NULL, 'HJhbbkAdplLKl1qVjctkqbt7QJ5bXg1aOOjCRZuO', 2, 1, 119.00, '2025-10-12 04:44:04', '2025-10-12 04:44:04'),
(47, NULL, 'HJhbbkAdplLKl1qVjctkqbt7QJ5bXg1aOOjCRZuO', 3, 1, 159.00, '2025-10-12 04:44:05', '2025-10-12 04:44:05'),
(50, NULL, '2zZKC6QUJhkBRMQhLwbc0ZgH3eUEUbH33kHTcagy', 2, 1, 119.00, '2025-10-13 00:38:19', '2025-10-13 00:38:19'),
(51, NULL, '2zZKC6QUJhkBRMQhLwbc0ZgH3eUEUbH33kHTcagy', 1, 1, 69.00, '2025-10-13 00:38:19', '2025-10-13 00:38:19'),
(77, NULL, 'yJPiwRzZmUrFNJp2BSwDs8FqPCnTeGAq79SrUn8z', 2, 1, 119.00, '2025-10-16 06:20:48', '2025-10-16 06:20:48'),
(80, NULL, 'A1kSUI8yBVAtvMLTUpBWUUb5bum6fAWQOejSCO3T', 3, 1, 159.00, '2025-10-17 07:23:57', '2025-10-17 07:23:57'),
(88, NULL, 'fuP6FL7qT29FTZil6aMGyvUWq0yYca5msqQJafgT', 26, 1, 159.00, '2025-11-08 07:30:50', '2025-11-08 07:30:50'),
(89, NULL, 'fuP6FL7qT29FTZil6aMGyvUWq0yYca5msqQJafgT', 20, 3, 99.00, '2025-11-08 07:31:16', '2025-11-08 07:33:53'),
(90, NULL, 'fuP6FL7qT29FTZil6aMGyvUWq0yYca5msqQJafgT', 13, 1, 199.00, '2025-11-08 07:31:18', '2025-11-08 07:31:18'),
(91, NULL, 'fuP6FL7qT29FTZil6aMGyvUWq0yYca5msqQJafgT', 17, 2, 259.00, '2025-11-08 07:31:30', '2025-11-08 07:31:30'),
(94, 2, NULL, 72, 2, 800.00, '2025-11-08 08:09:08', '2025-11-08 08:09:14'),
(95, 2, NULL, 71, 1, 123.00, '2025-11-08 08:09:11', '2025-11-08 08:09:11'),
(96, 2, NULL, 10, 2, 159.00, '2025-11-08 08:15:20', '2025-11-08 08:15:20'),
(97, NULL, 'SaHN9wcyMoI9Kv4UqcOTRSjb6x3ndyTEwMLE7xD1', 72, 1, 800.00, '2025-11-10 01:44:20', '2025-11-10 01:44:20'),
(103, NULL, 'dWxih5XT9xziQF2vndUKfGXOzkD0lOznvU1bz5ll', 72, 1, 800.00, '2025-11-10 01:57:50', '2025-11-10 01:57:50');

-- --------------------------------------------------------

--
-- Table structure for table `categories`
--

CREATE TABLE `categories` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `desc` text DEFAULT NULL,
  `image` varchar(255) DEFAULT NULL,
  `status` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `categories`
--

INSERT INTO `categories` (`id`, `name`, `desc`, `image`, `status`, `created_at`, `updated_at`) VALUES
(1, 'Western Wear', 'Western Wear', NULL, 1, '2025-10-11 02:11:25', '2025-10-11 02:11:25'),
(2, 'Ethnic Wear', 'Ethnic Wear', NULL, 1, '2025-10-11 02:13:33', '2025-10-11 02:13:33'),
(3, 'Winter & Outerwear', 'Winter & Outerwear', NULL, 1, '2025-10-11 02:15:08', '2025-10-11 02:15:08'),
(4, 'Loungewear & Casuals', 'Loungewear & Casuals', NULL, 1, '2025-10-11 02:16:34', '2025-10-11 02:16:34'),
(5, 'Activewear', 'Activewear', NULL, 1, '2025-10-11 02:18:09', '2025-10-11 02:18:09'),
(6, 'Party & Occasion Wear', 'Party & Occasion Wear', NULL, 1, '2025-10-11 02:18:16', '2025-10-11 02:18:16'),
(7, 'Essentials & Basics', 'Essentials & Basics', NULL, 1, '2025-10-11 02:18:30', '2025-10-11 02:18:30'),
(8, 'New Arrivals', 'New Arrivals', NULL, 1, '2025-10-11 02:18:39', '2025-10-11 02:18:39'),
(9, 'Sale & Offers', 'Sale & Offers', NULL, 1, '2025-10-11 02:18:47', '2025-10-11 02:18:47');

-- --------------------------------------------------------

--
-- Table structure for table `failed_jobs`
--

CREATE TABLE `failed_jobs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `uuid` varchar(255) NOT NULL,
  `connection` text NOT NULL,
  `queue` text NOT NULL,
  `payload` longtext NOT NULL,
  `exception` longtext NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `items`
--

CREATE TABLE `items` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `location_id` bigint(20) UNSIGNED NOT NULL,
  `code` bigint(20) NOT NULL,
  `name` varchar(255) NOT NULL,
  `sub_name` varchar(255) DEFAULT NULL,
  `sku` varchar(255) DEFAULT NULL,
  `ledger` varchar(255) DEFAULT NULL,
  `dashboard` varchar(255) DEFAULT NULL,
  `gl_code` varchar(255) DEFAULT NULL,
  `location_code` varchar(255) DEFAULT NULL,
  `department_code` varchar(255) DEFAULT NULL,
  `kpis` varchar(255) DEFAULT NULL,
  `status` enum('active','deactive') NOT NULL DEFAULT 'active',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `items`
--

INSERT INTO `items` (`id`, `location_id`, `code`, `name`, `sub_name`, `sku`, `ledger`, `dashboard`, `gl_code`, `location_code`, `department_code`, `kpis`, `status`, `created_at`, `updated_at`) VALUES
(1, 1, 443700, 'DAILY NOTES', '', '', 'Default', 'divewailea', '4001', '701', 'D303', 'N', 'active', '2025-07-02 05:48:10', '2025-07-02 05:48:10'),
(2, 1, 448821, 'Grand Wailea Guests - Complimentary Snorkel DemoComp Snorkel Demo', '', '', 'Default', 'divewailea', '4001', '701', 'D303', 'Y', 'active', '2025-07-02 05:48:10', '2025-07-02 05:48:10'),
(3, 1, 448822, 'Introductory Snorkel Tour', '', '', 'Default', 'divewailea', '4001', '701', 'D303', 'Y', 'active', '2025-07-02 05:48:10', '2025-07-02 05:48:10'),
(4, 1, 443699, 'Grand Wailea Guest - Complimentary Scuba DemoComp Scuba Demo', '', '', 'Default', 'divewailea', '4001', '701', 'D303', 'Y', 'active', '2025-07-02 05:48:10', '2025-07-02 05:48:10'),
(5, 1, 443695, 'Bubblemaker', '', '', 'Default', 'divewailea', '4001', '701', 'D303', 'Y', 'active', '2025-07-02 05:48:10', '2025-07-02 05:48:10'),
(6, 1, 443690, 'Discover SCUBA Dive (Pool & Ocean)Discover Scuba', '', '', 'Default', 'divewailea', '4001', '701', 'D303', 'Y', 'active', '2025-07-02 05:48:10', '2025-07-02 05:48:10'),
(7, 1, 443683, 'Shore Dive - House Reef', '', '', 'Default', 'divewailea', '4001', '701', 'D303', 'Y', 'active', '2025-07-02 05:48:10', '2025-07-02 05:48:10'),
(8, 1, 443686, 'Shore Dive – Off Site', '', '', 'Default', 'divewailea', '4001', '701', 'D303', 'Y', 'active', '2025-07-02 05:48:10', '2025-07-02 05:48:10'),
(9, 1, 443687, 'Pool Refresher Dive', '', '', 'Default', 'divewailea', '4001', '701', 'D303', 'Y', 'active', '2025-07-02 05:48:10', '2025-07-02 05:48:10'),
(10, 1, 443693, 'Night Shore Dive', '', '', 'Default', 'divewailea', '4001', '701', 'D303', 'Y', 'active', '2025-07-02 05:48:10', '2025-07-02 05:48:10'),
(11, 1, 450286, 'Open Water Certification Course', '', '', 'Default', 'divewailea', '4001', '701', 'D303', 'Y', 'active', '2025-07-02 05:48:10', '2025-07-02 05:48:10'),
(12, 1, 451540, 'Open Water Referral', '', '', 'Default', 'divewailea', '4001', '701', 'D303', 'Y', 'active', '2025-07-02 05:48:10', '2025-07-02 05:48:10'),
(13, 1, 451545, 'Scuba Diver to OW Upgrade', '', '', 'Default', 'divewailea', '4001', '701', 'D303', 'Y', 'active', '2025-07-02 05:48:10', '2025-07-02 05:48:10'),
(14, 1, 451554, 'Advanced Open Water Certification Course', '', '', 'Default', 'divewailea', '4001', '701', 'D303', 'Y', 'active', '2025-07-02 05:48:10', '2025-07-02 05:48:10'),
(15, 1, 458967, 'Specialty Course', '', '', 'Default', 'divewailea', '4001', '701', 'D303', 'Y', 'active', '2025-07-02 05:48:10', '2025-07-02 05:48:10'),
(16, 1, 486629, 'Gift Card', '', '', 'Default', 'divewailea', '4001', '701', 'D303', 'N', 'active', '2025-07-02 05:48:10', '2025-07-02 05:48:10'),
(17, 1, 543536, 'Gear Rentals', '', '', 'Default', 'divewailea', '4001', '701', 'D303', 'N', 'active', '2025-07-02 05:48:10', '2025-07-02 05:48:10'),
(18, 2, 439014, 'Molokini Deluxe Snorkel Sail', 'MOLOKINI DELUXE', 'MOLOKINI DELUXE', 'Alii Nui Charters', 'aliinuimaui', '4000', '702', 'D301', 'Y', 'active', '2025-07-02 05:48:10', '2025-07-02 05:48:10'),
(19, 2, 630040, 'Molokini Wailea Resort Transportation', 'MOLOKINI WAILEA TRANS', 'MOLOKINI WAILEA TRANS', 'Alii Nui Charters', 'aliinuimaui', '4000', '702', 'D301', 'N', 'active', '2025-07-02 05:48:10', '2025-07-02 05:48:10'),
(20, 2, 629981, 'Molokini West Maui Transportation', 'MOLOKINI WEST TRANS', 'MOLOKINI WEST TRANS', 'Alii Nui Charters', 'aliinuimaui', '4000', '702', 'D301', 'N', 'active', '2025-07-02 05:48:10', '2025-07-02 05:48:10'),
(21, 2, 553114, 'Turtles & Tacos Snorkel', 'TURTLES & TACOS', 'TURTLES & tACOS', 'Alii Nui Charters', 'aliinuimaui', '4000', '702', 'D301', 'Y', 'active', '2025-07-02 05:48:10', '2025-07-02 05:48:10'),
(22, 2, 637770, 'Turtles & Tacos Wailea Resort Transportation', 'T&T WAILEA TRANS', 'T&T WAILEA TRANS', 'Alii Nui Charters', 'aliinuimaui', '4000', '702', 'D301', 'N', 'active', '2025-07-02 05:48:10', '2025-07-02 05:48:10'),
(23, 2, 627029, 'Maui Culture & Cocktail Sail', 'CULTURE & COCKTAIL', 'CULTURE & COCKTAIL', 'Alii Nui Charters', 'aliinuimaui', '4000', '702', 'D301', 'Y', 'active', '2025-07-02 05:48:10', '2025-07-02 05:48:10'),
(24, 2, 637772, 'Culture & Cocktail Wailea Resort Transportation', 'C&C WAILEA TRANS', 'C&C WAILEA TRANS', 'Alii Nui Charters', 'aliinuimaui', '4000', '702', 'D301', 'N', 'active', '2025-07-02 05:48:10', '2025-07-02 05:48:10'),
(25, 2, 472325, 'Day\'s End Sunset Sail', 'SUNSET SAIL', 'SUNSET SAIL', 'Alii Nui Charters', 'aliinuimaui', '4000', '702', 'D301', 'Y', 'active', '2025-07-02 05:48:10', '2025-07-02 05:48:10'),
(26, 2, 637773, 'Day\'s End Wailea Resort Transportation', 'DAYS END WAILEA TRANS', 'DAYS END WAILEA TRANS', 'Alii Nui Charters', 'aliinuimaui', '4000', '702', 'D301', 'N', 'active', '2025-07-02 05:48:10', '2025-07-02 05:48:10'),
(27, 2, 549808, 'Royal Sunset Dinner Sail', 'ROYAL SUNSET', '', 'Alii Nui Charters', 'aliinuimaui', '4000', '702', 'D301', 'Y', 'active', '2025-07-02 05:48:10', '2025-07-02 05:48:10'),
(28, 2, 632968, 'Royal Sunset Wailea Resort Transportation', 'RSS WAILEA TRANS', '', 'Alii Nui Charters', 'aliinuimaui', '4000', '702', 'D301', 'N', 'active', '2025-07-02 05:48:10', '2025-07-02 05:48:10'),
(29, 2, 439079, 'Catamaran Private Charter', 'CAT PRIVATE CHARTER', '', 'Alii Nui Charters', 'aliinuimaui', '4000', '702', 'D301', 'Y', 'active', '2025-07-02 05:48:10', '2025-07-02 05:48:10'),
(30, 2, 575695, 'Ali\'i Nani Private Charter', 'NANI PRIVATE CHARTER', '', 'Nani', 'aliinuimaui', '4000', '706', 'D305', 'Y', 'active', '2025-07-02 05:48:10', '2025-07-02 05:48:10'),
(31, 2, 629992, 'Ali\'i Nui Private Charter', 'NUI PRIVATE CHARTER', '', 'Nani', 'aliinuimaui', '4000', '706', 'D305', 'Y', 'active', '2025-07-02 05:48:10', '2025-07-02 05:48:10'),
(32, 2, 439056, 'Catamaran Whale Watch', 'CAT WHALE WATCH', '', 'Alii Nui Charters', 'aliinuimaui', '4000', '702', 'D301', 'Y', 'active', '2025-07-02 05:48:10', '2025-07-02 05:48:10'),
(33, 2, 637771, 'Whale Watch Wailea Resort Transportation', 'WHALE WATCH WAILEA TRANS', '', 'Alii Nui Charters', 'aliinuimaui', '4000', '702', 'D301', 'N', 'active', '2025-07-02 05:48:10', '2025-07-02 05:48:10'),
(34, 2, 630393, 'Private Transportation', 'PVT TRANS', '', 'Alii Nui Charters', 'aliinuimaui', '4000', '702', 'D301', 'N', 'active', '2025-07-02 05:48:10', '2025-07-02 05:48:10'),
(35, 2, 486626, 'Gift Card', '', '', 'Alii Nui Charters', 'aliinuimaui', '4000', '702', 'D301', 'N', 'active', '2025-07-02 05:48:10', '2025-07-02 05:48:10'),
(36, 2, 439511, '4th of July Fireworks Dinner', '4TH OF JULY ROYAL SUNSET', '', 'Alii Nui Charters', 'aliinuimaui', '4000', '702', 'D301', 'Y', 'active', '2025-07-02 05:48:10', '2025-07-02 05:48:10'),
(37, 2, 522076, 'Thanksgiving Royal Sunset Dinner', 'THANKSGIVING ROYAL SUNSET', '', 'Alii Nui Charters', 'aliinuimaui', '4000', '702', 'D301', 'Y', 'active', '2025-07-02 05:48:10', '2025-07-02 05:48:10'),
(38, 2, 439588, 'Holiday Santa Sail', 'SANTA SAIL', '', 'Alii Nui Charters', 'aliinuimaui', '4000', '702', 'D301', 'Y', 'active', '2025-07-02 05:48:10', '2025-07-02 05:48:10'),
(39, 2, 585170, 'Holiday Brunch Sail', 'HOLIDAY BRUNCH', '', 'Alii Nui Charters', 'aliinuimaui', '4000', '702', 'D301', 'Y', 'active', '2025-07-02 05:48:10', '2025-07-02 05:48:10'),
(40, 2, 585168, 'Christmas Royal Sunset Dinner', 'CHRISTMAS ROYAL SUNSET', '', 'Alii Nui Charters', 'aliinuimaui', '4000', '702', 'D301', 'Y', 'active', '2025-07-02 05:48:10', '2025-07-02 05:48:10'),
(41, 2, 439474, 'New Year\'s Eve Fireworks Sail', 'NYE FIREWORKS', '', 'Alii Nui Charters', 'aliinuimaui', '4000', '702', 'D301', 'Y', 'active', '2025-07-02 05:48:10', '2025-07-02 05:48:10'),
(42, 2, 439465, 'Valentine\'s Royal Sunset Dinner', 'VALENTINE\'S ROYAL SUNSET', '', 'Alii Nui Charters', 'aliinuimaui', '4000', '702', 'D301', 'Y', 'active', '2025-07-02 05:48:10', '2025-07-02 05:48:10'),
(43, 2, 452395, 'Maui Songwriters Festival Snorkel & Whale Watch', 'MAUI SONGWRITERS SNORKEL', '', 'Alii Nui Charters', 'aliinuimaui', '4000', '702', 'D301', 'Y', 'active', '2025-07-02 05:48:10', '2025-07-02 05:48:10'),
(44, 2, 495308, 'Molokini Snorkel Transportation', 'MOLOKINI TRANS', '', 'Alii Nui Charters', 'aliinuimaui', '4000', '702', 'D301', 'N', 'active', '2025-07-02 05:48:10', '2025-07-02 05:48:10'),
(45, 2, 553757, 'Turtles & Tacos Transportation', 'T&T TRANS', '', 'Alii Nui Charters', 'aliinuimaui', '4000', '702', 'D301', 'N', 'active', '2025-07-02 05:48:10', '2025-07-02 05:48:10'),
(46, 2, 505252, 'Whale Watch Transportation', 'WW TRANS', '', 'Alii Nui Charters', 'aliinuimaui', '4000', '702', 'D301', 'N', 'active', '2025-07-02 05:48:10', '2025-07-02 05:48:10'),
(47, 2, 495334, 'Days End Sunset Transportation', 'SUNSET SAIL TRANS', '', 'Alii Nui Charters', 'aliinuimaui', '4000', '702', 'D301', 'N', 'active', '2025-07-02 05:48:10', '2025-07-02 05:48:10'),
(48, 2, 553768, 'Royal Sunset Transportation', 'RSS TRANS', '', 'Alii Nui Charters', 'aliinuimaui', '4000', '702', 'D301', 'N', 'active', '2025-07-02 05:48:10', '2025-07-02 05:48:10'),
(49, 2, 499578, 'Extra Boat Charter', 'EXTRA BOAT CHARTER', '', 'Alii Nui Charters', 'aliinuimaui', '4000', '702', 'D301', 'N', 'active', '2025-07-02 05:48:10', '2025-07-02 05:48:10'),
(50, 2, 577080, 'Merchandise', '', '', 'Alii Nui Charters', 'aliinuimaui', '4003', '702', 'D301', 'N', 'active', '2025-07-02 05:48:10', '2025-07-02 05:48:10'),
(51, 2, 439491, 'Afternoon Turtle Snorkel', 'AN PM SNORKEL', '', 'Alii Nui Charters', 'aliinuimaui', '4000', '702', 'D301', 'Y', 'active', '2025-07-02 05:48:10', '2025-07-02 05:48:10'),
(52, 2, 495323, 'Ali\'i Nui Afternoon Transportation', 'AN PM TRANS', '', 'Alii Nui Charters', 'aliinuimaui', '4000', '702', 'D301', 'N', 'active', '2025-07-02 05:48:10', '2025-07-02 05:48:10'),
(53, 2, 439058, 'Ali\'i Nui Royal Sunset Dinner Cruise', 'AN ROYAL SUNSET', '', 'Alii Nui Charters', 'aliinuimaui', '4000', '702', 'D301', 'Y', 'active', '2025-07-02 05:48:10', '2025-07-02 05:48:10'),
(54, 2, 553769, 'Royal Champagne Brunch Sail', 'ROYAL BRUNCH', '', 'Alii Nui Charters', 'aliinuimaui', '4000', '702', 'D301', 'Y', 'active', '2025-07-02 05:48:10', '2025-07-02 05:48:10'),
(55, 2, 584754, 'Turtles and Tacos', 'NCL - Turtles and Tacos', '', 'Alii Nui Charters', 'aliinuimaui', '4000', '702', 'D285', 'Y', 'active', '2025-07-02 05:48:10', '2025-07-02 05:48:10'),
(56, 2, 584758, 'Whales, Ales & Cocktails', 'NCL - Whales, Ales & Cocktails', '', 'Alii Nui Charters', 'aliinuimaui', '4000', '702', 'D285', 'Y', 'active', '2025-07-02 05:48:10', '2025-07-02 05:48:10'),
(57, 2, 584759, 'Craft Cocktail Sip & Sunset', 'NCL - Sunset', '', 'Alii Nui Charters', 'aliinuimaui', '4000', '702', 'D285', 'Y', 'active', '2025-07-02 05:48:10', '2025-07-02 05:48:10'),
(58, 2, 586599, 'Catamaran Private Charter [NEW]', 'CAT PRIVATE CHARTER', '', 'Alii Nui Charters', 'aliinuimaui', '4000', '702', 'D301', 'Y', 'active', '2025-07-02 05:48:10', '2025-07-02 05:48:10'),
(59, 2, 588232, 'Holiday Party', '', '', 'Alii Nui Charters', 'aliinuimaui', '4000', '702', 'D301', 'Y', 'active', '2025-07-02 05:48:10', '2025-07-02 05:48:10'),
(60, 2, 598228, 'Full Moon Party', 'FULL MOON PARTY', '', 'Alii Nui Charters', 'aliinuimaui', '4000', '702', 'D301', 'Y', 'active', '2025-07-02 05:48:10', '2025-07-02 05:48:10'),
(61, 3, 64477, 'Mimosa Morning Snorkel Sail', '', '', 'Default', 'keywestsebago', '4000', '300', 'D120', 'Y', 'active', '2025-07-02 05:48:10', '2025-07-02 05:48:10'),
(62, 3, 64468, 'Island T\'ing', '', '', 'Default', 'keywestsebago', '4000', '300', 'D120', 'Y', 'active', '2025-07-02 05:48:10', '2025-07-02 05:48:10'),
(63, 3, 416288, 'Locals Lounge', '', '', 'Default', 'keywestsebago', '4000', '300', 'D120', 'Y', 'active', '2025-07-02 05:48:10', '2025-07-02 05:48:10'),
(64, 3, 545501, 'Double Stop Snorkel & Dolphin Watch', '', '', 'Default', 'keywestsebago', '4000', '300', 'D120', 'Y', 'active', '2025-07-02 05:48:10', '2025-07-02 05:48:10'),
(65, 3, 571591, 'Ragin\' Cajun Seafood Snorkel', '', '', 'Default', 'keywestsebago', '4000', '300', 'D120', 'Y', 'active', '2025-07-02 05:48:10', '2025-07-02 05:48:10'),
(66, 3, 64475, 'Key West Afternoon Snorkel', '', '', 'Default', 'keywestsebago', '4000', '300', 'D120', 'Y', 'active', '2025-07-02 05:48:10', '2025-07-02 05:48:10'),
(67, 3, 577266, 'Sandbar Safari', '', '', 'Default', 'keywestsebago', '4000', '300', 'D120', 'Y', 'active', '2025-07-02 05:48:10', '2025-07-02 05:48:10'),
(68, 3, 524007, 'Dolphin Watch', '', '', 'Default', 'keywestsebago', '4000', '300', 'D120', 'Y', 'active', '2025-07-02 05:48:10', '2025-07-02 05:48:10'),
(69, 3, 64481, 'Captain\'s Choice Dolphin Watch Sunset Sail', '', '', 'Default', 'keywestsebago', '4000', '300', 'D120', 'Y', 'active', '2025-07-02 05:48:10', '2025-07-02 05:48:10'),
(70, 3, 64486, 'Land\'s End Sunset Sail', '', '', 'Default', 'keywestsebago', '4000', '300', 'D120', 'Y', 'active', '2025-07-02 05:48:10', '2025-07-02 05:48:10'),
(71, 3, 64485, 'Catamaran Champagne Sunset Sail', '', '', 'Default', 'keywestsebago', '4000', '300', 'D120', 'Y', 'active', '2025-07-02 05:48:10', '2025-07-02 05:48:10'),
(72, 3, 577267, 'Tipsy Tiki Sunset Cruise', '', '', 'Default', 'keywestsebago', '4000', '300', 'D120', 'Y', 'active', '2025-07-02 05:48:10', '2025-07-02 05:48:10'),
(73, 3, 605818, '4th of July Tipsy Tiki Fireworks Sail', '', '', 'Default', 'keywestsebago', '4000', '300', 'D120', 'Y', 'active', '2025-07-02 05:48:10', '2025-07-02 05:48:10'),
(74, 3, 291174, '4th of July Lands\' End Dinner & Fireworks Sail', '', '', 'Default', 'keywestsebago', '4000', '300', 'D120', 'Y', 'active', '2025-07-02 05:48:10', '2025-07-02 05:48:10'),
(75, 3, 291175, '4th of July Champagne, Dinner & Fireworks Sail', '', '', 'Default', 'keywestsebago', '4000', '300', 'D120', 'Y', 'active', '2025-07-02 05:48:10', '2025-07-02 05:48:10'),
(76, 3, 319038, 'Private Charter - 37\' Axopar', '', '', 'Default', 'keywestsebago', '4000', '300', 'D120', 'Y', 'active', '2025-07-02 05:48:10', '2025-07-02 05:48:10'),
(77, 3, 65891, 'Gift Card', '', '', 'Default', 'keywestsebago', '4000', '300', 'D120', 'N', 'active', '2025-07-02 05:48:10', '2025-07-02 05:48:10'),
(78, 3, 600860, 'Blue Angels Key West Airshow Sandbar Viewing', '', '', 'Default', 'keywestsebago', '4000', '300', 'D120', 'Y', 'active', '2025-07-02 05:48:10', '2025-07-02 05:48:10'),
(79, 3, 523813, 'Power Adventure', '', '', 'Default', 'keywestsebago', '4000', '300', 'D120', 'Y', 'active', '2025-07-02 05:48:10', '2025-07-02 05:48:10'),
(80, 3, 64502, 'Parasailing - Seaport', '', '', 'Default', 'keywestsebago', '4000', '300', 'D120', 'Y', 'active', '2025-07-02 05:48:10', '2025-07-02 05:48:10'),
(81, 3, 393710, 'Key West Jet Ski Tour', '', '', 'Default', 'keywestsebago', '4000', '300', 'D120', 'Y', 'active', '2025-07-02 05:48:10', '2025-07-02 05:48:10'),
(82, 3, 555335, 'Sip & Chill', '', '', 'Default', 'keywestsebago', '4000', '300', 'D120', 'Y', 'active', '2025-07-02 05:48:10', '2025-07-02 05:48:10'),
(83, 3, 64480, 'Merchandise', '', '', 'Default', 'keywestsebago', '4003', '300', 'D105', 'N', 'active', '2025-07-02 05:48:10', '2025-07-02 05:48:10'),
(84, 3, 64479, 'Private Charter', '', '', 'Default', 'keywestsebago', '4000', '300', 'D120', 'Y', 'active', '2025-07-02 05:48:10', '2025-07-02 05:48:10'),
(85, 3, 64484, 'Super Boat Races', '', '', 'Default', 'keywestsebago', '4000', '300', 'D120', 'Y', 'active', '2025-07-02 05:48:10', '2025-07-02 05:48:10'),
(86, 3, 64471, 'Power Adventure', '', '', 'Default', 'keywestsebago', '4000', '300', 'D120', 'Y', 'active', '2025-07-02 05:48:10', '2025-07-02 05:48:10'),
(87, 3, 66561, 'Catering & Gratuity', '', '', 'Default', 'keywestsebago', '4004', '300', 'D120', 'N', 'active', '2025-07-02 05:48:10', '2025-07-02 05:48:10'),
(88, 3, 66591, 'Lighted Boat Parade', '', '', 'Default', 'keywestsebago', '4000', '300', 'D120', 'Y', 'active', '2025-07-02 05:48:10', '2025-07-02 05:48:10'),
(89, 3, 393138, 'On-Board Premium Liquor Upgrade', '', '', 'Default', 'keywestsebago', '4000', '300', 'D120', 'N', 'active', '2025-07-02 05:48:10', '2025-07-02 05:48:10'),
(90, 3, 402882, 'On-Board Full Liquor Upgrade', '', '', 'Default', 'keywestsebago', '4000', '300', 'D120', 'N', 'active', '2025-07-02 05:48:10', '2025-07-02 05:48:10'),
(91, 3, 410272, 'Bicycle Rental - Margaritaville', '', '', 'Default', 'keywestsebago', '4002', '300', 'D120', 'N', 'active', '2025-07-02 05:48:10', '2025-07-02 05:48:10'),
(92, 3, 410464, 'Bicycle Rental - Havana Cabana', '', '', 'Default', 'keywestsebago', '4002', '300', 'D120', 'N', 'active', '2025-07-02 05:48:10', '2025-07-02 05:48:10'),
(93, 3, 545049, 'Test Monster', '', '', 'Default', 'keywestsebago', '4000', '300', 'D120', 'N', 'active', '2025-07-02 05:48:10', '2025-07-02 05:48:10'),
(94, 3, 591874, 'MVAS Ragin Cajun', '', '', 'Default', 'keywestsebago', '4000', '300', 'D120', 'Y', 'active', '2025-07-02 05:48:10', '2025-07-02 05:48:10'),
(95, 3, 591892, 'MVAS Sandbar', '', '', 'Default', 'keywestsebago', '4000', '300', 'D120', 'Y', 'active', '2025-07-02 05:48:10', '2025-07-02 05:48:10'),
(96, 3, 601079, 'Full Moon Cruise', '', '', 'Default', 'keywestsebago', '4000', '300', 'D120', 'Y', 'active', '2025-07-02 05:48:10', '2025-07-02 05:48:10'),
(97, 3, 602234, 'Tropical Tiki Sandbar Escape', '', '', 'Default', 'keywestsebago', '4000', '300', 'D120', 'Y', 'active', '2025-07-02 05:48:10', '2025-07-02 05:48:10'),
(98, 3, 609226, 'Rock the Cat', '', '', 'Default', 'keywestsebago', '4000', '300', 'D120', 'Y', 'active', '2025-07-02 05:48:10', '2025-07-02 05:48:10'),
(99, 4, 308791, 'Grace Bay Snorkel Sail', '', '', 'Default', 'ritzcarlton-tcwatersports', '4000', '600', 'D282', 'Y', 'active', '2025-07-02 05:48:10', '2025-07-02 05:48:10'),
(100, 4, 312104, 'Deluxe Half-Day Reef Snorkel', '', '', 'Default', 'ritzcarlton-tcwatersports', '4000', '600', 'D240', 'Y', 'active', '2025-07-02 05:48:10', '2025-07-02 05:48:10'),
(101, 4, 308796, 'Sip & Safari', '', '', 'Default', 'ritzcarlton-tcwatersports', '4000', '600', 'D240', 'Y', 'active', '2025-07-02 05:48:10', '2025-07-02 05:48:10'),
(102, 4, 308798, 'Signature Sunset Sail', '', '', 'Default', 'ritzcarlton-tcwatersports', '4000', '600', 'D240', 'Y', 'active', '2025-07-02 05:48:10', '2025-07-02 05:48:10'),
(103, 4, 419277, 'Deluxe Sunset & Saxophone Sail', '', '', 'Default', 'ritzcarlton-tcwatersports', '4000', '600', 'D240', 'Y', 'active', '2025-07-02 05:48:10', '2025-07-02 05:48:10'),
(104, 4, 511555, 'Christmas Snorkel Sail', '', '', 'Default', 'ritzcarlton-tcwatersports', '4000', '600', 'D240', 'Y', 'active', '2025-07-02 05:48:10', '2025-07-02 05:48:10'),
(105, 4, 511559, 'Boxing Day BBQ Snorkel Sail', '', '', 'Default', 'ritzcarlton-tcwatersports', '4000', '600', 'D240', 'Y', 'active', '2025-07-02 05:48:10', '2025-07-02 05:48:10'),
(106, 4, 338220, 'Lady Grace New Years Eve Fireworks Sail', '', '', 'Default', 'ritzcarlton-tcwatersports', '4000', '600', 'D240', 'Y', 'active', '2025-07-02 05:48:10', '2025-07-02 05:48:10'),
(107, 4, 513961, 'Private NYE Champagne Sail', '', '', 'Default', 'ritzcarlton-tcwatersports', '4000', '600', 'D240', 'Y', 'active', '2025-07-02 05:48:10', '2025-07-02 05:48:10'),
(108, 4, 309738, 'Private Sailing Lessons', '', '', 'Default', 'ritzcarlton-tcwatersports', '4001', '500', 'D230', 'N', 'active', '2025-07-02 05:48:10', '2025-07-02 05:48:10'),
(109, 4, 339713, 'American Sailing Association Certification Course', '', '', 'Default', 'ritzcarlton-tcwatersports', '4001', '500', 'D230', 'N', 'active', '2025-07-02 05:48:10', '2025-07-02 05:48:10'),
(110, 4, 308799, 'Luxury Private Charter', '', '', 'Default', 'ritzcarlton-tcwatersports', '4000', '600', 'D240', 'Y', 'active', '2025-07-02 05:48:10', '2025-07-02 05:48:10'),
(111, 4, 309740, 'Gear Rental', '', '', 'Default', 'ritzcarlton-tcwatersports', '4003', '500', 'D230', 'N', 'active', '2025-07-02 05:48:10', '2025-07-02 05:48:10'),
(112, 4, 327177, 'Complimentary Resort Activities', '', '', 'Default', 'ritzcarlton-tcwatersports', '4001', '500', 'D230', 'N', 'active', '2025-07-02 05:48:10', '2025-07-02 05:48:10'),
(113, 4, 334161, 'Complimentary Bicycle Use', '', '', 'Default', 'ritzcarlton-tcwatersports', '4001', '500', 'D230', 'N', 'active', '2025-07-02 05:48:10', '2025-07-02 05:48:10'),
(114, 4, 339730, 'Ritz Kids Watersports Program', '', '', 'Default', 'ritzcarlton-tcwatersports', '4001', '500', 'D230', 'N', 'active', '2025-07-02 05:48:10', '2025-07-02 05:48:10'),
(115, 4, 346262, 'Out of Bounds Sailing', '', '', 'Default', 'ritzcarlton-tcwatersports', '4001', '500', 'D230', 'N', 'active', '2025-07-02 05:48:10', '2025-07-02 05:48:10'),
(116, 4, 349873, 'Residential Sailing Camp', '', '', 'Default', 'ritzcarlton-tcwatersports', '4001', '500', 'D230', 'N', 'active', '2025-07-02 05:48:10', '2025-07-02 05:48:10'),
(117, 4, 479982, 'Hobie Taxi', '', '', 'Default', 'ritzcarlton-tcwatersports', '4001', '500', 'D230', 'N', 'active', '2025-07-02 05:48:10', '2025-07-02 05:48:10'),
(118, 4, 316606, 'OUTSIDE VENDOR - Big Blue Collective', '', '', 'Default', 'ritzcarlton-tcwatersports', '4002', '500', 'D230', 'N', 'active', '2025-07-02 05:48:10', '2025-07-02 05:48:10'),
(119, 4, 316614, 'OUTSIDE VENDOR - Mac & Cheese Adventures', '', '', 'Default', 'ritzcarlton-tcwatersports', '4002', '500', 'D230', 'N', 'active', '2025-07-02 05:48:10', '2025-07-02 05:48:10'),
(120, 4, 319746, 'OUTSIDE VENDOR - BiteMe', '', '', 'Default', 'ritzcarlton-tcwatersports', '4002', '500', 'D230', 'N', 'active', '2025-07-02 05:48:10', '2025-07-02 05:48:10'),
(121, 4, 335881, 'OUTSIDE VENDOR - Rent-A-Ski', '', '', 'Default', 'ritzcarlton-tcwatersports', '4002', '500', 'D230', 'N', 'active', '2025-07-02 05:48:10', '2025-07-02 05:48:10'),
(122, 4, 338006, 'OUTSIDE VENDOR - Surfside', '', '', 'Default', 'ritzcarlton-tcwatersports', '4002', '500', 'D230', 'N', 'active', '2025-07-02 05:48:10', '2025-07-02 05:48:10'),
(123, 4, 340281, 'OUTSIDE VENDOR - Caribbean Cruisin\'', '', '', 'Default', 'ritzcarlton-tcwatersports', '4002', '500', 'D230', 'N', 'active', '2025-07-02 05:48:10', '2025-07-02 05:48:10'),
(124, 4, 416328, 'OUTSIDE VENDOR - Caicos Island Charters', '', '', 'Default', 'ritzcarlton-tcwatersports', '4002', '500', 'D230', 'N', 'active', '2025-07-02 05:48:10', '2025-07-02 05:48:10'),
(125, 4, 460439, 'Outside Vendor - Get To Know Provo', '', '', 'Default', 'ritzcarlton-tcwatersports', '4002', '500', 'D230', 'N', 'active', '2025-07-02 05:48:10', '2025-07-02 05:48:10'),
(126, 4, 507676, 'OUTSIDE VENDOR - Catch The Wave', '', '', 'Default', 'ritzcarlton-tcwatersports', '4002', '500', 'D230', 'N', 'active', '2025-07-02 05:48:10', '2025-07-02 05:48:10'),
(127, 4, 316612, 'OUTSIDE VENDOR - Okeanos Charters', '', '', 'Default', 'ritzcarlton-tcwatersports', '4002', '500', 'D230', 'N', 'active', '2025-07-02 05:48:10', '2025-07-02 05:48:10'),
(128, 4, 544974, 'Outside Vendor - Unique Tours', '', '', 'Default', 'ritzcarlton-tcwatersports', '4002', '500', 'D230', 'N', 'active', '2025-07-02 05:48:10', '2025-07-02 05:48:10'),
(129, 4, 322079, 'Inside Transportation (Trans Palm)', '', '', 'Default', 'ritzcarlton-tcwatersports', '4002', '500', 'D230', 'N', 'active', '2025-07-02 05:48:10', '2025-07-02 05:48:10'),
(130, 4, 438525, 'Inside Transportation (Top Class)', '', '', 'Default', 'ritzcarlton-tcwatersports', '4002', '500', 'D230', 'N', 'active', '2025-07-02 05:48:10', '2025-07-02 05:48:10'),
(131, 4, 458820, 'Inside Transportation (Uptown)', '', '', 'Default', 'ritzcarlton-tcwatersports', '4002', '500', 'D230', 'N', 'active', '2025-07-02 05:48:10', '2025-07-02 05:48:10'),
(132, 4, 431151, 'OUTSIDE VENDOR - Top Class Transportation', '', '', 'Default', 'ritzcarlton-tcwatersports', '4002', '500', 'D230', 'N', 'active', '2025-07-02 05:48:10', '2025-07-02 05:48:10'),
(133, 4, 431149, 'OUTSIDE VENDOR - Uptown Transportation', '', '', 'Default', 'ritzcarlton-tcwatersports', '4002', '500', 'D230', 'N', 'active', '2025-07-02 05:48:10', '2025-07-02 05:48:10'),
(134, 4, 479504, 'OUTSIDE VENDOR - Skypass', '', '', 'Default', 'ritzcarlton-tcwatersports', '4002', '500', 'D230', 'N', 'active', '2025-07-02 05:48:10', '2025-07-02 05:48:10'),
(135, 4, 380475, 'Off-Site Events', '', '', 'Default', 'ritzcarlton-tcwatersports', '2301', '500', 'D241', 'N', 'active', '2025-07-02 05:48:10', '2025-07-02 05:48:10'),
(136, 4, 370685, 'Gift Card', '', '', 'Default', 'ritzcarlton-tcwatersports', '4000', '600', 'D240', 'N', 'active', '2025-07-02 05:48:10', '2025-07-02 05:48:10'),
(137, 4, 479983, 'Red Hospitality Summer Camp', 'Red Hospitality Summer Sailing Camp', '', 'Default', 'ritzcarlton-tcwatersports', '4001', '500', 'D230', 'N', 'active', '2025-07-02 05:48:10', '2025-07-02 05:48:10'),
(138, 4, 427857, 'Kayak & SUP Lessons', '', '', 'Default', 'ritzcarlton-tcwatersports', '4001', '500', 'D230', 'N', 'active', '2025-07-02 05:48:10', '2025-07-02 05:48:10'),
(139, 4, 543533, 'Outside Vendor - Turks Off-Road (ATV/UTV)', '', '', 'Default', 'ritzcarlton-tcwatersports', '4002', '500', 'D230', 'N', 'active', '2025-07-02 05:48:10', '2025-07-02 05:48:10'),
(140, 4, 551124, 'Luxury Sunset Sail', '', '', 'Default', 'ritzcarlton-tcwatersports', '4000', '600', 'D240', 'Y', 'active', '2025-07-02 05:48:10', '2025-07-02 05:48:10'),
(141, 4, 551125, 'Afternoon Snorkel Sail', '', '', 'Default', 'ritzcarlton-tcwatersports', '4000', '600', 'D240', 'Y', 'active', '2025-07-02 05:48:10', '2025-07-02 05:48:10'),
(142, 4, 308795, 'Afternoon Snorkel Eco Tour', '', '', 'Default', 'ritzcarlton-tcwatersports', '4000', '600', 'D240', 'Y', 'active', '2025-07-02 05:48:10', '2025-07-02 05:48:10'),
(143, 4, 493978, '2-Hour Noon Snorkel', '', '', 'Default', 'ritzcarlton-tcwatersports', '4000', '600', 'D240', 'Y', 'active', '2025-07-02 05:48:10', '2025-07-02 05:48:10'),
(144, 4, 561685, 'Island Brunch Escape', '', '', 'Default', 'ritzcarlton-tcwatersports', '4000', '600', 'D240', 'Y', 'active', '2025-07-02 05:48:10', '2025-07-02 05:48:10'),
(145, 4, 577082, 'Merchandise', '', '', 'Default', 'ritzcarlton-tcwatersports', '4003', '500', 'D240', 'N', 'active', '2025-07-02 05:48:10', '2025-07-02 05:48:10'),
(146, 5, 575804, 'Tacos and Tequila Half Day Reef Snorkel Sail', '', '', 'Default', 'caicosluxurycharters', '4000', '600', 'D240', 'Y', 'active', '2025-07-02 05:48:10', '2025-07-02 05:48:10'),
(147, 5, 581995, 'Full Day Seafood Snorkel Sail & Island BBQ', '', '', 'Default', 'caicosluxurycharters', '4000', '600', 'D240', 'Y', 'active', '2025-07-02 05:48:10', '2025-07-02 05:48:10'),
(148, 5, 581993, 'Champagne Brunch Sail', '', '', 'Default', 'caicosluxurycharters', '4000', '600', 'D240', 'Y', 'active', '2025-07-02 05:48:10', '2025-07-02 05:48:10'),
(149, 5, 575800, 'Lands End Luxury Sunset Sail', '', '', 'Default', 'caicosluxurycharters', '4000', '600', 'D240', 'Y', 'active', '2025-07-02 05:48:10', '2025-07-02 05:48:10'),
(150, 5, 590720, 'Deluxe Sunset & Saxophone Sail', '', '', 'Default', 'caicosluxurycharters', '4000', '600', 'D240', 'Y', 'active', '2025-07-02 05:48:10', '2025-07-02 05:48:10'),
(151, 5, 581996, 'Legends Sunset Dinner Sail', '', '', 'Default', 'caicosluxurycharters', '4000', '600', 'D240', 'Y', 'active', '2025-07-02 05:48:10', '2025-07-02 05:48:10'),
(152, 5, 605169, 'Grace Bay Snorkel Sail', '', '', 'Default', 'caicosluxurycharters', '4000', '600', 'D282', 'Y', 'active', '2025-07-02 05:48:10', '2025-07-02 05:48:10'),
(153, 5, 605512, 'Deluxe Half-Day Reef Snorkel', '', '', 'Default', 'caicosluxurycharters', '4000', '600', 'D240', 'Y', 'active', '2025-07-02 05:48:10', '2025-07-02 05:48:10'),
(154, 5, 605523, 'Signature Sunset Sail', '', '', 'Default', 'caicosluxurycharters', '4000', '600', 'D240', 'Y', 'active', '2025-07-02 05:48:10', '2025-07-02 05:48:10'),
(155, 5, 605540, 'Deluxe Sunset & Saxophone Sail', '', '', 'Default', 'caicosluxurycharters', '4000', '600', 'D240', 'Y', 'active', '2025-07-02 05:48:10', '2025-07-02 05:48:10'),
(156, 5, 627718, 'North Caicos Elite Island Experience', '', '', 'Default', 'caicosluxurycharters', '4000', '600', 'D240', 'Y', 'active', '2025-07-02 05:48:10', '2025-07-02 05:48:10'),
(157, 5, 583016, 'Luxury Private Charter', '', '', 'Default', 'caicosluxurycharters', '4000', '600', 'D240', 'Y', 'active', '2025-07-02 05:48:10', '2025-07-02 05:48:10'),
(158, 5, 573524, '1 Hour Jet Ski Tour', '', '', 'Default', 'caicosluxurycharters', '4000', '600', 'D230', 'Y', 'active', '2025-07-02 05:48:10', '2025-07-02 05:48:10'),
(159, 5, 573883, '2 Hour Jet Ski Tour', '', '', 'Default', 'caicosluxurycharters', '4000', '600', 'D230', 'Y', 'active', '2025-07-02 05:48:10', '2025-07-02 05:48:10'),
(160, 5, 573884, '4 Hour Jet Ski Tour', '', '', 'Default', 'caicosluxurycharters', '4000', '600', 'D230', 'Y', 'active', '2025-07-02 05:48:10', '2025-07-02 05:48:10'),
(161, 5, 573887, 'Axopar 37\' Private Charter - Full Day', '', '', 'Default', 'caicosluxurycharters', '4000', '600', 'D240', 'Y', 'active', '2025-07-02 05:48:10', '2025-07-02 05:48:10'),
(162, 5, 573894, 'Axopar 37\' Private Charter - Half Day', '', '', 'Default', 'caicosluxurycharters', '4000', '600', 'D240', 'Y', 'active', '2025-07-02 05:48:10', '2025-07-02 05:48:10'),
(163, 5, 573895, 'Axopar 37\' Private Charter - Quarter Day', '', '', 'Default', 'caicosluxurycharters', '4000', '600', 'D240', 'Y', 'active', '2025-07-02 05:48:10', '2025-07-02 05:48:10'),
(164, 5, 586200, 'Axopar 37\" Private Charter – GBR Express', '', '', 'Default', 'caicosluxurycharters', '4000', '600', 'D282', 'Y', 'active', '2025-07-02 05:48:10', '2025-07-02 05:48:10'),
(165, 5, 594690, 'Private NYE Champagne Sail', '', '', 'Default', 'caicosluxurycharters', '4000', '600', 'D240', 'Y', 'active', '2025-07-02 05:48:10', '2025-07-02 05:48:10'),
(166, 5, 575691, 'Gift Card', '', '', 'Default', 'caicosluxurycharters', '4000', '600', 'D240', 'N', 'active', '2025-07-02 05:48:10', '2025-07-02 05:48:10'),
(167, 5, 573905, 'OUTSIDE VENDOR - Big Blue Collective', '', '', 'Default', 'caicosluxurycharters', '4002', '500', 'D230', 'N', 'active', '2025-07-02 05:48:10', '2025-07-02 05:48:10'),
(168, 5, 573936, 'OUTSIDE VENDOR - Mac & Cheese Adventures', '', '', 'Default', 'caicosluxurycharters', '4002', '500', 'D230', 'N', 'active', '2025-07-02 05:48:10', '2025-07-02 05:48:10'),
(169, 5, 573999, 'OUTSIDE VENDOR - Caribbean Cruisin\'', '', '', 'Default', 'caicosluxurycharters', '4002', '500', 'D230', 'N', 'active', '2025-07-02 05:48:10', '2025-07-02 05:48:10'),
(170, 5, 574009, 'OUTSIDE VENDOR - Caicos Island Charters', '', '', 'Default', 'caicosluxurycharters', '4002', '500', 'D230', 'N', 'active', '2025-07-02 05:48:10', '2025-07-02 05:48:10'),
(171, 5, 574024, 'OUTSIDE VENDOR - Get To Know Provo', '', '', 'Default', 'caicosluxurycharters', '4002', '500', 'D230', 'N', 'active', '2025-07-02 05:48:10', '2025-07-02 05:48:10'),
(172, 5, 574029, 'OUTSIDE VENDOR - Catch The Wave', '', '', 'Default', 'caicosluxurycharters', '4002', '500', 'D230', 'N', 'active', '2025-07-02 05:48:10', '2025-07-02 05:48:10'),
(173, 5, 574038, 'OUTSIDE VENDOR - Unique Tours', '', '', 'Default', 'caicosluxurycharters', '4002', '500', 'D230', 'N', 'active', '2025-07-02 05:48:10', '2025-07-02 05:48:10'),
(174, 5, 575819, 'OUTSIDE VENDOR - Turks Off-Road (ATV/UTV)', '', '', 'Default', 'caicosluxurycharters', '4002', '500', 'D230', 'N', 'active', '2025-07-02 05:48:10', '2025-07-02 05:48:10'),
(175, 5, 634375, 'OUTSIDE VENDOR - EcoBikes', '', '', 'Default', 'caicosluxurycharters', '4002', '500', 'D230', 'N', 'active', '2025-07-02 05:48:10', '2025-07-02 05:48:10'),
(176, 5, 574045, 'OUTSIDE VENDOR - Top Class Transportation', '', '', 'Default', 'caicosluxurycharters', '4002', '500', 'D230', 'N', 'active', '2025-07-02 05:48:10', '2025-07-02 05:48:10'),
(177, 5, 574052, 'OUTSIDE VENDOR - Uptown Transportation', '', '', 'Default', 'caicosluxurycharters', '4002', '500', 'D230', 'N', 'active', '2025-07-02 05:48:10', '2025-07-02 05:48:10'),
(178, 5, 574053, 'OUTSIDE VENDOR - Skypass', '', '', 'Default', 'caicosluxurycharters', '4002', '500', 'D230', 'N', 'active', '2025-07-02 05:48:10', '2025-07-02 05:48:10'),
(179, 5, 613696, 'OUTSIDE VENDOR - Pure Energy', '', '', 'Default', 'caicosluxurycharters', '4002', '500', 'D230', 'N', 'active', '2025-07-02 05:48:10', '2025-07-02 05:48:10'),
(180, 5, 635303, 'OUTSIDE VENDOR - Turks Tours', '', '', 'Default', 'caicosluxurycharters', '4002', '500', 'D230', 'N', 'active', '2025-07-02 05:48:10', '2025-07-02 05:48:10'),
(181, 5, 574041, 'Inside Transportation (Trans Palm)', '', '', 'Default', 'caicosluxurycharters', '4002', '500', 'D230', 'N', 'active', '2025-07-02 05:48:10', '2025-07-02 05:48:10'),
(182, 5, 574042, 'Inside Transportation (Top Class)', '', '', 'Default', 'caicosluxurycharters', '4002', '500', 'D230', 'N', 'active', '2025-07-02 05:48:10', '2025-07-02 05:48:10'),
(183, 5, 574043, 'Inside Transportation (Uptown)', '', '', 'Default', 'caicosluxurycharters', '4002', '500', 'D230', 'N', 'active', '2025-07-02 05:48:10', '2025-07-02 05:48:10'),
(184, 5, 625602, 'Outside Vendor - Kenard Cruises', '', '', 'Default', 'caicosluxurycharters', '4002', '500', 'D230', 'N', 'active', '2025-07-02 05:48:10', '2025-07-02 05:48:10'),
(185, 5, 574055, 'Off-Site Events', '', '', 'Default', 'caicosluxurycharters', '2301', '500', 'D241', 'N', 'active', '2025-07-02 05:48:10', '2025-07-02 05:48:10'),
(186, 6, 276276, 'Lime Out Snorkel Sail', 'Westin - Lime Out Snorkel Sail', '', 'Cruz Bay Watersports', 'cruzbaywatersports', '4000', '200', 'D170', 'Y', 'active', '2025-07-02 05:48:10', '2025-07-02 05:48:10'),
(187, 6, 57772, 'PiZZA Pi Snorkel', 'Westin - Pizza Pi Snorkel Sail', '', 'Cruz Bay Watersports', 'cruzbaywatersports', '4000', '200', 'D170', 'Y', 'active', '2025-07-02 05:48:10', '2025-07-02 05:48:10'),
(188, 6, 10975, 'Picnic Snorkel Sail', 'Westin - Picnic Snorkel Sail', '', 'Cruz Bay Watersports', 'cruzbaywatersports', '4000', '200', 'D170', 'Y', 'active', '2025-07-02 05:48:10', '2025-07-02 05:48:10'),
(189, 6, 271721, 'Lovango Snorkel Sail', 'Westin - Lovango Snorkel Sail', '', 'Cruz Bay Watersports', 'cruzbaywatersports', '4000', '200', 'D170', 'Y', 'active', '2025-07-02 05:48:10', '2025-07-02 05:48:10'),
(190, 6, 231375, 'Lime Out Snorkel', 'Westin - Lime Out Snorkel', '', 'Cruz Bay Watersports', 'cruzbaywatersports', '4000', '200', 'D170', 'Y', 'active', '2025-07-02 05:48:10', '2025-07-02 05:48:10'),
(191, 6, 10966, 'Discover Jost Van Dyke - British Virgin Islands', 'Westin - Discover Jost', '', 'Cruz Bay Watersports', 'cruzbaywatersports', '4000', '200', 'D170', 'Y', 'active', '2025-07-02 05:48:10', '2025-07-02 05:48:10'),
(192, 6, 10949, 'Discover The Baths of Virgin Gorda - British Virgin Islands', 'Westin - Discover the Baths', '', 'Cruz Bay Watersports', 'cruzbaywatersports', '4000', '200', 'D170', 'Y', 'active', '2025-07-02 05:48:10', '2025-07-02 05:48:10'),
(193, 6, 10995, 'Days End Sunset Sail', 'Westin - Sunset Sail', '', 'Cruz Bay Watersports', 'cruzbaywatersports', '4000', '200', 'D170', 'Y', 'active', '2025-07-02 05:48:10', '2025-07-02 05:48:10'),
(194, 6, 271749, 'Dinner Sail to Lovango', 'Westin - Lovango Dinner Sail', '', 'Cruz Bay Watersports', 'cruzbaywatersports', '4000', '200', 'D170', 'Y', 'active', '2025-07-02 05:48:10', '2025-07-02 05:48:10'),
(195, 6, 231376, 'Island Power Adventure', 'Westin - Power Adventure', '', 'Cruz Bay Watersports', 'cruzbaywatersports', '4000', '200', 'D170', 'Y', 'active', '2025-07-02 05:48:10', '2025-07-02 05:48:10'),
(196, 6, 491003, 'Guided Jet Ski Tours', 'Westin - Jet Ski Tour', '', 'Cruz Bay Watersports', 'cruzbaywatersports', '4000', '200', 'D170', 'Y', 'active', '2025-07-02 05:48:10', '2025-07-02 05:48:10'),
(197, 6, 353281, 'Lime Out Snorkel Sail', 'Ritz - Lime Out Snorkel Sail', '', 'Cruz Bay Watersports', 'cruzbaywatersports', '4000', '200', 'D150', 'Y', 'active', '2025-07-02 05:48:10', '2025-07-02 05:48:10'),
(198, 6, 12000, 'PiZZA Pi Snorkel Sail', 'Ritz - Pizza Pi Snorkel', '', 'Cruz Bay Watersports', 'cruzbaywatersports', '4000', '200', 'D150', 'Y', 'active', '2025-07-02 05:48:10', '2025-07-02 05:48:10'),
(199, 6, 268925, 'Maho Bay Turtle Snorkel Sail', 'Ritz - Maho Snorkel Sail', '', 'Cruz Bay Watersports', 'cruzbaywatersports', '4000', '200', 'D150', 'Y', 'active', '2025-07-02 05:48:10', '2025-07-02 05:48:10'),
(200, 6, 377253, 'Best of St. John Sail - Sail, Snorkel & Shop', 'Ritz - Best of St. John Sail', '', 'Cruz Bay Watersports', 'cruzbaywatersports', '4000', '200', 'D150', 'Y', 'active', '2025-07-02 05:48:10', '2025-07-02 05:48:10'),
(201, 6, 11995, 'Discover Jost Van Dyke - British Virgin Islands', 'Ritz - Discover Jost', '', 'Cruz Bay Watersports', 'cruzbaywatersports', '4000', '200', 'D150', 'Y', 'active', '2025-07-02 05:48:10', '2025-07-02 05:48:10'),
(202, 6, 12001, 'Discover The Baths of Virgin Gorda - British Virgin Islands', 'Ritz - Discover the Baths', '', 'Cruz Bay Watersports', 'cruzbaywatersports', '4000', '200', 'D150', 'Y', 'active', '2025-07-02 05:48:10', '2025-07-02 05:48:10'),
(203, 6, 232429, 'Lime Out Snorkel', 'Ritz - Lime Out Snorkel', '', 'Cruz Bay Watersports', 'cruzbaywatersports', '4000', '200', 'D150', 'Y', 'active', '2025-07-02 05:48:10', '2025-07-02 05:48:10'),
(204, 6, 11999, 'Days End Sunset Sail', 'Ritz - Sunset Sail', '', 'Cruz Bay Watersports', 'cruzbaywatersports', '4000', '200', 'D150', 'Y', 'active', '2025-07-02 05:48:10', '2025-07-02 05:48:10'),
(205, 6, 11996, 'Dinner Sail to St. John', 'Ritz - St. John Dinner Sail', '', 'Cruz Bay Watersports', 'cruzbaywatersports', '4000', '200', 'D150', 'Y', 'active', '2025-07-02 05:48:10', '2025-07-02 05:48:10'),
(206, 6, 271748, 'Dinner Sail to Lovango', 'Ritz - Lovango Dinner Sail', '', 'Cruz Bay Watersports', 'cruzbaywatersports', '4000', '200', 'D150', 'Y', 'active', '2025-07-02 05:48:10', '2025-07-02 05:48:10'),
(207, 6, 527625, 'Legends Luxury Dinner Sail', 'Ritz - Dinner Sail (On-Board)', '', 'Cruz Bay Watersports', 'cruzbaywatersports', '4000', '200', 'D150', 'Y', 'active', '2025-07-02 05:48:10', '2025-07-02 05:48:10'),
(208, 6, 563133, 'Picnic Snorkel Sail', 'Ritz - Picnic Snorkel Sail', '', 'Cruz Bay Watersports', 'cruzbaywatersports', '4000', '200', 'D150', 'Y', 'active', '2025-07-02 05:48:10', '2025-07-02 05:48:10'),
(209, 6, 590936, 'St. John Water Taxi', 'St. John Water Taxi', '', 'Cruz Bay Watersports', 'cruzbaywatersports', '4000', '200', 'D150', 'Y', 'active', '2025-07-02 05:48:10', '2025-07-02 05:48:10'),
(210, 6, 232738, 'Lime Out Snorkel Sail', 'Cruz Bay - Lime Out Snorkel Sail', '', 'Cruz Bay Watersports', 'cruzbaywatersports', '4000', '200', 'D175', 'Y', 'active', '2025-07-02 05:48:10', '2025-07-02 05:48:10'),
(211, 6, 11997, 'Days End Sunset Sail', 'Cruz Bay - Sunset Sail', '', 'Cruz Bay Watersports', 'cruzbaywatersports', '4000', '200', 'D175', 'Y', 'active', '2025-07-02 05:48:10', '2025-07-02 05:48:10'),
(212, 6, 334190, 'Lime Out Snorkel', 'Westin - Lime Out Snorkel Jost Boat', '', 'Cruz Bay Watersports', 'cruzbaywatersports', '4000', '200', 'D170', 'Y', 'active', '2025-07-02 05:48:10', '2025-07-02 05:48:10'),
(213, 6, 334191, 'PiZZA Pi Snorkel', 'Cruz Bay - Pizza Pi Snorkel Sail', '', 'Cruz Bay Watersports', 'cruzbaywatersports', '4000', '200', 'D175', 'Y', 'active', '2025-07-02 05:48:10', '2025-07-02 05:48:10'),
(214, 6, 314907, 'Picnic Snorkel Sail', 'Cruz Bay - Picnic Snorkel Sail', '', 'Cruz Bay Watersports', 'cruzbaywatersports', '4000', '200', 'D175', 'Y', 'active', '2025-07-02 05:48:10', '2025-07-02 05:48:10'),
(215, 6, 306470, 'Scout Rental', '', '', 'Cruz Bay Watersports', 'cruzbaywatersports', '4000', '200', 'D170', 'Y', 'active', '2025-07-02 05:48:10', '2025-07-02 05:48:10'),
(216, 6, 316901, 'Private 37\' Axopar Charter', '', '', 'Cruz Bay Watersports', 'cruzbaywatersports', '4000', '200', '', 'Y', 'active', '2025-07-02 05:48:10', '2025-07-02 05:48:10'),
(217, 6, 11865, 'Private Yacht Charter', '', '', 'Cruz Bay Watersports', 'cruzbaywatersports', '4000', '200', '', 'Y', 'active', '2025-07-02 05:48:10', '2025-07-02 05:48:10'),
(218, 6, 448377, 'Private 37\' Boston Whaler', '', '', 'Cruz Bay Watersports', 'cruzbaywatersports', '4000', '200', '', 'Y', 'active', '2025-07-02 05:48:10', '2025-07-02 05:48:10'),
(219, 6, 469720, 'Private VanDutch 40\' Luxury Yacht Charter', '', '', 'Cruz Bay Watersports', 'cruzbaywatersports', '4000', '200', '', 'Y', 'active', '2025-07-02 05:48:10', '2025-07-02 05:48:10'),
(220, 6, 511898, 'Private 42\' Ultimate Boat', '', '', 'Cruz Bay Watersports', 'cruzbaywatersports', '4000', '200', '', 'Y', 'active', '2025-07-02 05:48:10', '2025-07-02 05:48:10'),
(221, 6, 268609, 'Island Chaser Private Yacht Charters', '', '', 'Cruz Bay Watersports', 'cruzbaywatersports', '4000', '200', '', 'N', 'active', '2025-07-02 05:48:10', '2025-07-02 05:48:10'),
(222, 6, 11993, 'Private Sailing Lessons', 'Ritz - Sailing Lessons', '', 'Cruz Bay Watersports', 'cruzbaywatersports', '4001', '200', 'D140', 'N', 'active', '2025-07-02 05:48:10', '2025-07-02 05:48:10'),
(223, 6, 195725, 'Private Sailing Lessons', 'Westin - Sailing Lessons', '', 'Cruz Bay Watersports', 'cruzbaywatersports', '4001', '200', 'D160', 'N', 'active', '2025-07-02 05:48:10', '2025-07-02 05:48:10'),
(224, 6, 11864, 'Snorkel and Beach Rentals', 'Westin - Rentals', '', 'Cruz Bay Watersports', 'cruzbaywatersports', '4003', '200', 'D161', 'N', 'active', '2025-07-02 05:48:10', '2025-07-02 05:48:10'),
(225, 6, 30278, 'Cruz Bay Watersports Gift Cards', '', '', 'Cruz Bay Watersports', 'cruzbaywatersports', '4000', '200', 'D175', 'Y', 'active', '2025-07-02 05:48:10', '2025-07-02 05:48:10'),
(226, 6, 268832, 'Afternoon Turtle Snorkel Sail', 'Westin - 1/2 Day Snorkel', '', 'Cruz Bay Watersports', 'cruzbaywatersports', '4000', '200', 'D170', 'Y', 'active', '2025-07-02 05:48:10', '2025-07-02 05:48:10'),
(227, 6, 232739, 'Lime Out Snorkel', 'Red Hook & Cruz Bay - Lime Out Snorkel', '', 'Cruz Bay Watersports', 'cruzbaywatersports', '4000', '200', 'D175', 'Y', 'active', '2025-07-02 05:48:10', '2025-07-02 05:48:10'),
(228, 6, 337592, 'Lovango Beach Party Dinner Sail', 'Westin - Lovango Beach Party Dinner Sail', '', 'Cruz Bay Watersports', 'cruzbaywatersports', '4000', '200', 'D170', 'Y', 'active', '2025-07-02 05:48:10', '2025-07-02 05:48:10'),
(229, 6, 245654, 'Picnic Snorkel Sail', 'Ritz - Picnic Snorkel', '', 'Cruz Bay Watersports', 'cruzbaywatersports', '4000', '200', 'D150', 'Y', 'active', '2025-07-02 05:48:10', '2025-07-02 05:48:10'),
(230, 6, 337031, 'Lovango Beach Party Dinner Sail', 'Ritz - Lovango Beach Party Dinner Sail', '', 'Cruz Bay Watersports', 'cruzbaywatersports', '4000', '200', 'D150', 'Y', 'active', '2025-07-02 05:48:10', '2025-07-02 05:48:10'),
(231, 6, 279349, 'Lovango Lunch Sip & Sail', 'Westin - Lovango Sip & Sail', '', 'Cruz Bay Watersports', 'cruzbaywatersports', '4000', '200', 'D170', 'Y', 'active', '2025-07-02 05:48:10', '2025-07-02 05:48:10'),
(232, 6, 279350, 'Lovango Lunch Sip & Sail', 'Ritz - Lovango Sip & Sail', '', 'Cruz Bay Watersports', 'cruzbaywatersports', '4000', '200', 'D150', 'Y', 'active', '2025-07-02 05:48:10', '2025-07-02 05:48:10'),
(233, 6, 209170, 'Lovango Snorkel Sail', 'Ritz - Lovango Snorkel Sail', '', 'Cruz Bay Watersports', 'cruzbaywatersports', '4000', '200', 'D150', 'Y', 'active', '2025-07-02 05:48:10', '2025-07-02 05:48:10'),
(234, 6, 404900, 'Best of BVI', 'Cruz Bay - Best of BVI', '', 'Cruz Bay Watersports', 'cruzbaywatersports', '4000', '200', 'D175', 'Y', 'active', '2025-07-02 05:48:10', '2025-07-02 05:48:10'),
(235, 6, 404901, 'Discover Jost Van Dyke', 'Cruz Bay - Discover Jost', '', 'Cruz Bay Watersports', 'cruzbaywatersports', '4000', '200', 'D175', 'Y', 'active', '2025-07-02 05:48:10', '2025-07-02 05:48:10'),
(236, 6, 232427, 'Island Power Adventure', 'Ritz - Power Adventure', '', 'Cruz Bay Watersports', 'cruzbaywatersports', '4000', '200', 'D150', 'Y', 'active', '2025-07-02 05:48:10', '2025-07-02 05:48:10'),
(237, 6, 12125, 'Residence Club Watersports Pass', 'Residence Club Watersports Pass', '', 'Cruz Bay Watersports', 'cruzbaywatersports', '4001', '200', 'D145', 'N', 'active', '2025-07-02 05:48:10', '2025-07-02 05:48:10'),
(238, 6, 218300, 'Residence Club Pool ONLY Pass', 'Residence Club Pool ONLY Pass', '', 'Cruz Bay Watersports', 'cruzbaywatersports', '4001', '200', 'D145', 'N', 'active', '2025-07-02 05:48:10', '2025-07-02 05:48:10'),
(239, 6, 231373, 'Island T’ing: Hike, Snorkel & Sail', '', '', 'Cruz Bay Watersports', 'cruzbaywatersports', '4000', '200', 'D175', 'Y', 'active', '2025-07-02 05:48:10', '2025-07-02 05:48:10'),
(240, 6, 233316, 'Island T’ing: Hike, Snorkel & Sail', 'Ritz - Island T\'ing', '', 'Cruz Bay Watersports', 'cruzbaywatersports', '4000', '200', 'D150', 'Y', 'active', '2025-07-02 05:48:10', '2025-07-02 05:48:10'),
(241, 6, 156476, 'Jost Boat With The Most - Ritz', '', '', 'Cruz Bay Watersports', 'cruzbaywatersports', '4000', '200', 'D150', 'Y', 'active', '2025-07-02 05:48:10', '2025-07-02 05:48:10'),
(242, 6, 16826, 'Outside Vendor (20%)', '', '', 'Cruz Bay Watersports', 'cruzbaywatersports', '4002', '200', 'D175', 'N', 'active', '2025-07-02 05:48:10', '2025-07-02 05:48:10'),
(243, 6, 12128, 'New Years Eve St. John Sail', 'Ritz - New Years Eve Sail', '', 'Cruz Bay Watersports', 'cruzbaywatersports', '4000', '200', 'D150', 'Y', 'active', '2025-07-02 05:48:10', '2025-07-02 05:48:10'),
(244, 6, 144021, 'Ocean Runner Private Yacht Charters', '', '', 'Cruz Bay Watersports', 'cruzbaywatersports', '4002', '200', 'D175', 'N', 'active', '2025-07-02 05:48:10', '2025-07-02 05:48:10'),
(245, 6, 11702, 'Low Key Watersports SCUBA Diving - Ritz', '', '', 'Cruz Bay Watersports', 'cruzbaywatersports', '4002', '200', 'D175', 'N', 'active', '2025-07-02 05:48:10', '2025-07-02 05:48:10'),
(246, 6, 359965, 'Low Key Watersports SCUBA Diving - Westin', '', '', 'Cruz Bay Watersports', 'cruzbaywatersports', '4002', '200', 'D175', 'N', 'active', '2025-07-02 05:48:10', '2025-07-02 05:48:10'),
(247, 6, 145903, 'Sonic Private Yacht Charters', '', '', 'Cruz Bay Watersports', 'cruzbaywatersports', '4002', '200', 'D175', 'N', 'active', '2025-07-02 05:48:10', '2025-07-02 05:48:10'),
(248, 6, 145915, 'Obsidian/Onyx Private Yacht Charter', '', '', 'Cruz Bay Watersports', 'cruzbaywatersports', '4002', '200', 'D175', 'N', 'active', '2025-07-02 05:48:10', '2025-07-02 05:48:10'),
(249, 6, 145912, 'Local Legend Private Yacht Charter', '', '', 'Cruz Bay Watersports', 'cruzbaywatersports', '4002', '200', 'D175', 'N', 'active', '2025-07-02 05:48:10', '2025-07-02 05:48:10'),
(250, 6, 172389, 'Alliance Point Charters', '', '', 'Cruz Bay Watersports', 'cruzbaywatersports', '4002', '200', 'D175', 'N', 'active', '2025-07-02 05:48:10', '2025-07-02 05:48:10'),
(251, 6, 172401, 'Mixed Bag Fishing Charter', '', '', 'Cruz Bay Watersports', 'cruzbaywatersports', '4002', '200', 'D175', 'N', 'active', '2025-07-02 05:48:10', '2025-07-02 05:48:10'),
(252, 6, 212398, 'Abigail III Deep Sea Fishing', '', '', 'Cruz Bay Watersports', 'cruzbaywatersports', '4002', '200', 'D175', 'N', 'active', '2025-07-02 05:48:10', '2025-07-02 05:48:10'),
(253, 6, 212395, 'Juggerknot', '', '', 'Cruz Bay Watersports', 'cruzbaywatersports', '4002', '200', 'D175', 'N', 'active', '2025-07-02 05:48:10', '2025-07-02 05:48:10'),
(254, 6, 145905, 'Over The Line Charters Private Yacht Charters', '', '', 'Cruz Bay Watersports', 'cruzbaywatersports', '4002', '200', 'D175', 'N', 'active', '2025-07-02 05:48:10', '2025-07-02 05:48:10'),
(255, 6, 11998, 'New Years Day Brunch Snorkel Sail', 'Ritz - Brunch Snorkel Sail', '', 'Cruz Bay Watersports', 'cruzbaywatersports', '4000', '200', 'D150', 'Y', 'active', '2025-07-02 05:48:10', '2025-07-02 05:48:10'),
(256, 6, 335226, 'New Years Day Brunch Snorkel Sail', 'Westin - Brunch Snorkel Sail', '', 'Cruz Bay Watersports', 'cruzbaywatersports', '4000', '200', 'D170', 'Y', 'active', '2025-07-02 05:48:10', '2025-07-02 05:48:10'),
(257, 6, 311680, 'Lovango Sushi Sunday Sip & Sail', 'Ritz - Lovango Sushi Sunday', '', 'Cruz Bay Watersports', 'cruzbaywatersports', '4000', '200', 'D150', 'Y', 'active', '2025-07-02 05:48:10', '2025-07-02 05:48:10'),
(258, 6, 13882, 'Retail', '', '', 'Cruz Bay Watersports', 'cruzbaywatersports', 'N/A - Not in use/no revenue', '200', 'N/A - Not in use/no revenue', 'N', 'active', '2025-07-02 05:48:10', '2025-07-02 05:48:10'),
(259, 6, 112307, 'Ritz-Carlton- Hotel Guest Beach Pass', 'Ritz-Carlton- Hotel Guest Beach Pass', '', 'Cruz Bay Watersports', 'cruzbaywatersports', '4001', '200', 'D140', 'N', 'active', '2025-07-02 05:48:10', '2025-07-02 05:48:10'),
(260, 6, 192558, 'Westin-Picnic Sail With Santa', '', '', 'Cruz Bay Watersports', 'cruzbaywatersports', '4000', '200', 'D170', 'Y', 'active', '2025-07-02 05:48:10', '2025-07-02 05:48:10'),
(261, 6, 192559, 'Ritz-Picnic Sail With Santa', '', '', 'Cruz Bay Watersports', 'cruzbaywatersports', '4000', '200', 'D150', 'Y', 'active', '2025-07-02 05:48:10', '2025-07-02 05:48:10'),
(262, 6, 192822, 'Ritz Hotel Retail Credit Card Charges', '', '', 'Cruz Bay Watersports', 'cruzbaywatersports', '4003', '200', 'D140', 'N', 'active', '2025-07-02 05:48:10', '2025-07-02 05:48:10'),
(263, 6, 12446, 'RentalsRitz - Rentals', '', '', 'Cruz Bay Watersports', 'cruzbaywatersports', '4003', '200', 'D140', 'N', 'active', '2025-07-02 05:48:10', '2025-07-02 05:48:10'),
(264, 6, 192823, 'Ritz Club Retail Credit Card Charges', '', '', 'Cruz Bay Watersports', 'cruzbaywatersports', '4003', '200', 'D145', 'N', 'active', '2025-07-02 05:48:10', '2025-07-02 05:48:10'),
(265, 6, 257981, 'Night Kayak- Westin, STJ', '', '', 'Cruz Bay Watersports', 'cruzbaywatersports', '4002', '200', 'D160', 'N', 'active', '2025-07-02 05:48:10', '2025-07-02 05:48:10'),
(266, 6, 156481, 'Local Mocean Private Yacht Charters', '', '', 'Cruz Bay Watersports', 'cruzbaywatersports', '4002', '200', 'D175', 'N', 'active', '2025-07-02 05:48:10', '2025-07-02 05:48:10'),
(267, 6, 203326, 'Lady Babs', '', '', 'Cruz Bay Watersports', 'cruzbaywatersports', '4002', '200', 'D175', 'N', 'active', '2025-07-02 05:48:10', '2025-07-02 05:48:10'),
(268, 6, 172408, 'Ocean Surfari Fishing Charter', '', '', 'Cruz Bay Watersports', 'cruzbaywatersports', '4002', '200', 'D175', 'N', 'active', '2025-07-02 05:48:10', '2025-07-02 05:48:10'),
(269, 6, 145914, 'Caribbean Alibi Private Yacht Charter', '', '', 'Cruz Bay Watersports', 'cruzbaywatersports', '4002', '200', 'D175', 'N', 'active', '2025-07-02 05:48:10', '2025-07-02 05:48:10'),
(270, 6, 275861, 'Island Buddy Jeep Tours', '', '', 'Cruz Bay Watersports', 'cruzbaywatersports', '4002', '200', 'D175', 'N', 'active', '2025-07-02 05:48:10', '2025-07-02 05:48:10');
INSERT INTO `items` (`id`, `location_id`, `code`, `name`, `sub_name`, `sku`, `ledger`, `dashboard`, `gl_code`, `location_code`, `department_code`, `kpis`, `status`, `created_at`, `updated_at`) VALUES
(271, 6, 276735, 'Beach Dive', 'Ritz - Beach Dive', '', 'Cruz Bay Watersports', 'cruzbaywatersports', '4000', '200', 'D140', 'Y', 'active', '2025-07-02 05:48:10', '2025-07-02 05:48:10'),
(272, 6, 297207, 'Local Flavor Yacht Charters', '', '', 'Cruz Bay Watersports', 'cruzbaywatersports', '4002', '200', 'D175', 'N', 'active', '2025-07-02 05:48:10', '2025-07-02 05:48:10'),
(273, 6, 303345, 'Boat T\'ing VI', '', '', 'Cruz Bay Watersports', 'cruzbaywatersports', '4002', '200', 'D175', 'N', 'active', '2025-07-02 05:48:10', '2025-07-02 05:48:10'),
(274, 6, 324826, 'Get On Board Charters', '', '', 'Cruz Bay Watersports', 'cruzbaywatersports', '4002', '200', 'D175', 'N', 'active', '2025-07-02 05:48:10', '2025-07-02 05:48:10'),
(275, 6, 345750, 'Tropical Adventures Private Yacht Charters', '', '', 'Cruz Bay Watersports', 'cruzbaywatersports', '4002', '200', 'D175', 'N', 'active', '2025-07-02 05:48:10', '2025-07-02 05:48:10'),
(276, 6, 344507, 'New Years Eve - Lovango Beach Party Dinner Sail', 'Westin - NYE Lovango Beach Party Dinner Sail', '', 'Cruz Bay Watersports', 'cruzbaywatersports', '4000', '200', 'D170', 'Y', 'active', '2025-07-02 05:48:10', '2025-07-02 05:48:10'),
(277, 6, 353282, 'Drift Charters', '', '', 'Cruz Bay Watersports', 'cruzbaywatersports', '4002', '200', 'D175', 'N', 'active', '2025-07-02 05:48:10', '2025-07-02 05:48:10'),
(278, 6, 360408, 'Snorkel Gear Rental', '', '', 'Cruz Bay Watersports', 'cruzbaywatersports', '4003', '200', 'D160', 'N', 'active', '2025-07-02 05:48:10', '2025-07-02 05:48:10'),
(279, 6, 360623, 'Wake Up VI', '', '', 'Cruz Bay Watersports', 'cruzbaywatersports', '4002', '200', 'D175', 'N', 'active', '2025-07-02 05:48:10', '2025-07-02 05:48:10'),
(280, 6, 374071, 'Off-Site Events', '', '', 'Cruz Bay Watersports', 'cruzbaywatersports', '2301', '200', 'Blank', 'N', 'active', '2025-07-02 05:48:10', '2025-07-02 05:48:10'),
(281, 6, 379121, 'Goodness Charters', '', '', 'Cruz Bay Watersports', 'cruzbaywatersports', '4002', '200', 'D175', 'N', 'active', '2025-07-02 05:48:10', '2025-07-02 05:48:10'),
(282, 6, 23304, '4th of July Firework Cruise', 'Westin - Firework Cruise', '', 'Cruz Bay Watersports', 'cruzbaywatersports', '4000', '200', 'D170', 'Y', 'active', '2025-07-02 05:48:10', '2025-07-02 05:48:10'),
(283, 6, 12127, '4th of July Firework Cruise', 'Ritz - Firework Cruise', '', 'Cruz Bay Watersports', 'cruzbaywatersports', '4000', '200', 'D150', 'Y', 'active', '2025-07-02 05:48:10', '2025-07-02 05:48:10'),
(284, 6, 622015, 'Frenchman\'s Reef 4th of July Fireworks', 'Frenchman\'s Reef - Firework Cruise', '', 'Cruz Bay Watersports', 'cruzbaywatersports', '4000', '200', 'D272', 'Y', 'active', '2025-07-02 05:48:10', '2025-07-02 05:48:10'),
(285, 6, 387127, 'Vessel Haul-Out', '', '', 'Cruz Bay Watersports', 'cruzbaywatersports', 'N/A - Not in use/no revenue', '200', 'N/A - Not in use/no revenue', 'N', 'active', '2025-07-02 05:48:10', '2025-07-02 05:48:10'),
(286, 6, 397768, 'Full Moon Sail', 'Ritz - Full Moon Sail', '', 'Cruz Bay Watersports', 'cruzbaywatersports', '4000', '200', 'D150', 'Y', 'active', '2025-07-02 05:48:10', '2025-07-02 05:48:10'),
(287, 6, 423237, 'Great Bay Snorkel Tour', 'Ritz - Snorkel Tour', '', 'Cruz Bay Watersports', 'cruzbaywatersports', '4001', '200', 'D140', 'N', 'active', '2025-07-02 05:48:10', '2025-07-02 05:48:10'),
(288, 6, 423239, 'Great Bay Kayak Tour', 'Ritz - Kayak Tour', '', 'Cruz Bay Watersports', 'cruzbaywatersports', '4001', '200', 'D140', 'N', 'active', '2025-07-02 05:48:10', '2025-07-02 05:48:10'),
(289, 6, 424862, 'Frenchman Morning Snorkel Sail', 'Frenchman\'s - AM Snorkel', '', 'Cruz Bay Watersports', 'cruzbaywatersports', '4000', '200', 'D272', 'Y', 'active', '2025-07-02 05:48:10', '2025-07-02 05:48:10'),
(290, 6, 424876, 'Picnic Snorkel Sail', 'Frenchman\'s -Picnic Snorkel Sail', '', 'Cruz Bay Watersports', 'cruzbaywatersports', '4000', '200', 'D272', 'Y', 'active', '2025-07-02 05:48:10', '2025-07-02 05:48:10'),
(291, 6, 424874, 'Frenchman Afternoon Turtle Snorkel', 'Frenchman\'s - Afternoon Turtle Snorkel', '', 'Cruz Bay Watersports', 'cruzbaywatersports', '4000', '200', 'D272', 'Y', 'active', '2025-07-02 05:48:10', '2025-07-02 05:48:10'),
(292, 6, 424875, 'Buck Island Snorkel Sail', 'Frenchman\'s - Buck Island Snorkel', '', 'Cruz Bay Watersports', 'cruzbaywatersports', '4000', '200', 'D272', 'Y', 'active', '2025-07-02 05:48:10', '2025-07-02 05:48:10'),
(293, 6, 424877, 'Pizza Pi Snorkel Sail', 'Frenchman\'s - Pizza Pi Snorkel', '', 'Cruz Bay Watersports', 'cruzbaywatersports', '4000', '200', 'D272', 'Y', 'active', '2025-07-02 05:48:10', '2025-07-02 05:48:10'),
(294, 6, 424878, 'Best of St. John - Sail | Snorkel | Shop', 'Frenchman\'s - Best of St. John', '', 'Cruz Bay Watersports', 'cruzbaywatersports', '4000', '200', 'D272', 'Y', 'active', '2025-07-02 05:48:10', '2025-07-02 05:48:10'),
(295, 6, 606855, 'Lovango Beach Club Snorkel Sail', 'Frenchman\'s - Lovango Snorkel Sail', '', 'Cruz Bay Watersports', 'cruzbaywatersports', '4000', '200', 'D272', 'Y', 'active', '2025-07-02 05:48:10', '2025-07-02 05:48:10'),
(296, 6, 635962, 'Turtles & Tapas', 'Frenchman\'s -Turtles & Tapas', '', 'Cruz Bay Watersports', 'cruzbaywatersports', '4000', '200', 'D272', 'Y', 'active', '2025-07-02 05:48:10', '2025-07-02 05:48:10'),
(297, 6, 232428, 'Lime Out Snorkel', 'Frenchman\'s - Lime Out Snorkel', '', 'Cruz Bay Watersports', 'cruzbaywatersports', '4000', '200', 'D272', 'Y', 'active', '2025-07-02 05:48:10', '2025-07-02 05:48:10'),
(298, 6, 539277, 'Maho Bay Turtle Snorkel', 'Frenchman\'s - Maho Snorkel', '', 'Cruz Bay Watersports', 'cruzbaywatersports', '4000', '200', 'D272', 'Y', 'active', '2025-07-02 05:48:10', '2025-07-02 05:48:10'),
(299, 6, 424879, 'Days End Sunset Sail', 'Frenchman\'s - Sunset', '', 'Cruz Bay Watersports', 'cruzbaywatersports', '4000', '200', 'D272', 'Y', 'active', '2025-07-02 05:48:10', '2025-07-02 05:48:10'),
(300, 6, 573068, 'Rum + Rhythms Sunset Sail', 'Frenchman\'s - Rum + Rhythms Sunset', '', 'Cruz Bay Watersports', 'cruzbaywatersports', '4000', '200', 'D272', 'Y', 'active', '2025-07-02 05:48:10', '2025-07-02 05:48:10'),
(301, 6, 424880, 'Legacy Dinner Sail', 'Frenchman\'s - Dinner Sail (On-Board)', '', 'Cruz Bay Watersports', 'cruzbaywatersports', '4000', '200', 'D272', 'Y', 'active', '2025-07-02 05:48:10', '2025-07-02 05:48:10'),
(302, 6, 492066, 'Guided Jet Ski Tours', 'Frenchman\'s - Jet Ski Tour', '', 'Cruz Bay Watersports', 'cruzbaywatersports', '4000', '200', 'D272', 'Y', 'active', '2025-07-02 05:48:10', '2025-07-02 05:48:10'),
(303, 6, 467545, 'Private Sailing Lessons', 'Frenchman\'s - Sailing Lessons', '', 'Cruz Bay Watersports', 'cruzbaywatersports', '4001', '200', 'D271', 'N', 'active', '2025-07-02 05:48:10', '2025-07-02 05:48:10'),
(304, 6, 483293, 'Beach Day Pass', 'Frenchman\'s - Beach Day Pass', '', 'Cruz Bay Watersports', 'cruzbaywatersports', '4001', '200', 'D271', 'N', 'active', '2025-07-02 05:48:10', '2025-07-02 05:48:10'),
(305, 6, 424881, 'Charlotte Amalie Dinner Sail', 'Frenchman\'s - Dinner Sail (In Town)', '', 'Cruz Bay Watersports', 'cruzbaywatersports', '4000', '200', 'D272', 'Y', 'active', '2025-07-02 05:48:10', '2025-07-02 05:48:10'),
(306, 6, 563081, 'Dinner Sail to St. John', 'Frenchman\'s Reef - St. John Dinner Sail', '', 'Cruz Bay Watersports', 'cruzbaywatersports', '4000', '200', 'D272', 'Y', 'active', '2025-07-02 05:48:10', '2025-07-02 05:48:10'),
(307, 6, 487922, 'Night Kayak - Frenchman\'s Reef, STT', 'Frenchman\'s - Night Kayak', '', 'Cruz Bay Watersports', 'cruzbaywatersports', '4002', '200', 'D271', 'N', 'active', '2025-07-02 05:48:10', '2025-07-02 05:48:10'),
(308, 6, 156464, 'Discover Jost Van Dyke - British Virgin Islands', 'Frenchmans - Discover Jost', '', 'Cruz Bay Watersports', 'cruzbaywatersports', '4000', '200', 'D272', 'Y', 'active', '2025-07-02 05:48:10', '2025-07-02 05:48:10'),
(309, 6, 501947, 'St. John Shuttle - TO Cruz Bay, St. John', 'Frenchman\'s - St. John Shuttle TO Cruz Bay', '', 'Cruz Bay Watersports', 'cruzbaywatersports', '4000', '200', 'D272', 'Y', 'active', '2025-07-02 05:48:10', '2025-07-02 05:48:10'),
(310, 6, 585087, 'Charlotte Amalie Lighted Boat Parade', 'Frenchman\'s - Boat Parade', '', 'Cruz Bay Watersports', 'cruzbaywatersports', '4000', '200', 'D272', 'Y', 'active', '2025-07-02 05:48:10', '2025-07-02 05:48:10'),
(311, 6, 456458, 'Coral World Ocean Park', '', '', 'Cruz Bay Watersports', 'cruzbaywatersports', '4002', '200', 'D175', 'N', 'active', '2025-07-02 05:48:10', '2025-07-02 05:48:10'),
(312, 6, 456478, 'Tree Limin\' Extreme', '', '', 'Cruz Bay Watersports', 'cruzbaywatersports', '4002', '200', 'D175', 'N', 'active', '2025-07-02 05:48:10', '2025-07-02 05:48:10'),
(313, 6, 456485, 'VI Eco Tours', '', '', 'Cruz Bay Watersports', 'cruzbaywatersports', '4002', '200', 'D175', 'N', 'active', '2025-07-02 05:48:10', '2025-07-02 05:48:10'),
(314, 6, 469230, 'King Of The Wing Catamaran Cruise', '', '', 'Cruz Bay Watersports', 'cruzbaywatersports', '4000', '200', 'D175', 'Y', 'active', '2025-07-02 05:48:10', '2025-07-02 05:48:10'),
(315, 6, 479115, 'One Caribbean Charters', '', '', 'Cruz Bay Watersports', 'cruzbaywatersports', '4002', '200', 'D175', 'N', 'active', '2025-07-02 05:48:10', '2025-07-02 05:48:10'),
(316, 6, 508266, 'Private Airport Pickup', 'Transportation - Private Airport Pickup', '', 'Transportation', 'cruzbaywatersports', '4001', '800', '', 'N', 'active', '2025-07-02 05:48:10', '2025-07-02 05:48:10'),
(317, 6, 508279, 'Private Airport Dropoff', 'Transportation - Private Airport Dropoff', '', 'Transportation', 'cruzbaywatersports', '4001', '800', '', 'N', 'active', '2025-07-02 05:48:10', '2025-07-02 05:48:10'),
(318, 6, 508328, 'Shared Airport Shuttle FROM Airport', 'Transportation - Shared Airport Pickup', '', 'Transportation', 'cruzbaywatersports', '4001', '800', '', 'N', 'active', '2025-07-02 05:48:10', '2025-07-02 05:48:10'),
(319, 6, 508335, 'Shared Airport Shuttle FROM Frenchman’s Reef', 'Transportation - Shared Airport Dropoff', '', 'Transportation', 'cruzbaywatersports', '4001', '800', '', 'N', 'active', '2025-07-02 05:48:10', '2025-07-02 05:48:10'),
(320, 6, 508291, 'Private Hourly SUV Chauffeuring', 'Transportation - Private Hourly SUV', '', 'Transportation', 'cruzbaywatersports', '4001', '800', '', 'N', 'active', '2025-07-02 05:48:10', '2025-07-02 05:48:10'),
(321, 6, 512672, 'Private Hourly Van Chauffeuring', 'Transportation - Private Hourly Van', '', 'Transportation', 'cruzbaywatersports', '4001', '800', '', 'N', 'active', '2025-07-02 05:48:10', '2025-07-02 05:48:10'),
(322, 6, 505042, 'DMC Transportation', 'Transportation - DMC', '', 'Transportation', 'cruzbaywatersports', '2301', '800', 'Blank', 'N', 'active', '2025-07-02 05:48:10', '2025-07-02 05:48:10'),
(323, 6, 558638, 'VIPDS- Transportation', '', '', 'Transportation', 'cruzbaywatersports', '2301', '800', 'Blank', 'N', 'active', '2025-07-02 05:48:10', '2025-07-02 05:48:10'),
(324, 6, 502102, 'Donation', '', '', 'Cruz Bay Watersports', 'cruzbaywatersports', 'N/A - Not in use/no revenue', '200', 'N/A - Not in use/no revenue', 'N', 'active', '2025-07-02 05:48:10', '2025-07-02 05:48:10'),
(325, 6, 560917, 'Outside Transportation - Chris Taxi', '', '', 'Cruz Bay Watersports', 'cruzbaywatersports', '2301', '200', 'Blank', 'N', 'active', '2025-07-02 05:48:10', '2025-07-02 05:48:10'),
(326, 6, 434085, 'Healing Hands Worldwide Sunset Sail', '', '', 'Cruz Bay Watersports', 'cruzbaywatersports', '2301', '200', 'Blank', 'N', 'active', '2025-07-02 05:48:10', '2025-07-02 05:48:10'),
(327, 6, 488908, 'Kayak, Hike & Snorkel Tour', 'TMA - Kayak, Hike & Snorkel Tour', '', 'Cruz Bay Watersports', 'cruzbaywatersports', '2301', '200', 'Blank', 'N', 'active', '2025-07-02 05:48:10', '2025-07-02 05:48:10'),
(328, 6, 488909, 'AGA - Buck Island Snorkel Sail', 'AGA - Buck Island Snorkel Sail', '', 'Cruz Bay Watersports', 'cruzbaywatersports', '4000', '200', 'D275', 'Y', 'active', '2025-07-02 05:48:10', '2025-07-02 05:48:10'),
(329, 6, 490993, 'AGA - Coral World General Admission', 'AGA - Coral World General Admission', '', 'Cruz Bay Watersports', 'cruzbaywatersports', '2301', '200', 'Blank', 'N', 'active', '2025-07-02 05:48:10', '2025-07-02 05:48:10'),
(330, 6, 490987, 'AGA - Zipline Tour', 'AGA - Zipline Tour', '', 'Cruz Bay Watersports', 'cruzbaywatersports', '2301', '200', 'Blank', 'N', 'active', '2025-07-02 05:48:10', '2025-07-02 05:48:10'),
(331, 6, 577081, 'Merchandise', '', '', 'Cruz Bay Watersports', 'cruzbaywatersports', 'N/A - Not in use/no revenue', '200', 'N/A - Not in use/no revenue', 'N', 'active', '2025-07-02 05:48:10', '2025-07-02 05:48:10'),
(332, 6, 583449, 'St. John Luxury Yacht Sail & Honeymoon Beach Snorkel Expedition', 'NCL - Honeymoon Beach', '', 'Cruz Bay Watersports', 'cruzbaywatersports', '4000', '200', 'D285', 'Y', 'active', '2025-07-02 05:48:10', '2025-07-02 05:48:10'),
(333, 6, 583450, 'Turtles and Tacos Snorkeling Experience', 'NCL - Turtles and Tacos', '', 'Cruz Bay Watersports', 'cruzbaywatersports', '4000', '200', 'D285', 'Y', 'active', '2025-07-02 05:48:10', '2025-07-02 05:48:10'),
(334, 6, 583452, 'Exclusive VIP Champagne Sunset Sailing Experience', 'NCL - Champagne Sunset', '', 'Cruz Bay Watersports', 'cruzbaywatersports', '4000', '200', 'D285', 'Y', 'active', '2025-07-02 05:48:10', '2025-07-02 05:48:10'),
(335, 6, 583555, 'Water Island Rum and Reggae Sightseeing Adventure', 'NCL - Rum and Reggae (Water Island)', '', 'Cruz Bay Watersports', 'cruzbaywatersports', '4000', '200', 'D285', 'Y', 'active', '2025-07-02 05:48:10', '2025-07-02 05:48:10'),
(336, 6, 583559, 'Buck Island Premium Shipwreck Snorkel Adventure', 'NCL - Buck Island', '', 'Cruz Bay Watersports', 'cruzbaywatersports', '4000', '200', 'D285', 'Y', 'active', '2025-07-02 05:48:10', '2025-07-02 05:48:10'),
(337, 6, 583570, 'St. John Self Explorer', 'NCL - STJ Explorer', '', 'Cruz Bay Watersports', 'cruzbaywatersports', '4000', '200', 'D285', 'Y', 'active', '2025-07-02 05:48:10', '2025-07-02 05:48:10'),
(338, 6, 619999, 'Turtles and Tacos Snorkeling Experience (ROYAL)', 'ROYAL - Turtles and Tacos', '', 'Cruz Bay Watersports', 'cruzbaywatersports', '4000', '200', 'D285', 'Y', 'active', '2025-07-02 05:48:10', '2025-07-02 05:48:10'),
(339, 6, 620000, 'Water Island Rum and Reggae Sightseeing Adventure (ROYAL)', 'ROYAL - Rum and Reggae (Water Island)', '', 'Cruz Bay Watersports', 'cruzbaywatersports', '4000', '200', 'D285', 'Y', 'active', '2025-07-02 05:48:10', '2025-07-02 05:48:10'),
(340, 6, 628556, 'Food Fair Water Taxi', '', '', 'Cruz Bay Watersports', 'cruzbaywatersports', '4000', '200', 'D150', 'Y', 'active', '2025-07-02 05:48:10', '2025-07-02 05:48:10'),
(341, 6, 629937, 'Food Fair Water Taxi Return Leg', '', '', 'Cruz Bay Watersports', 'cruzbaywatersports', '4000', '200', 'D150', 'Y', 'active', '2025-07-02 05:48:10', '2025-07-02 05:48:10'),
(342, 6, 629935, 'St John Yacht Club End of the Season Sail', '', '', 'Cruz Bay Watersports', 'cruzbaywatersports', '4000', '200', 'D175', 'Y', 'active', '2025-07-02 05:48:10', '2025-07-02 05:48:10'),
(343, 6, 630266, 'Neptune Fishing Adventures', '', '', 'Cruz Bay Watersports', 'cruzbaywatersports', '4002', '200', 'D175', 'N', 'active', '2025-07-02 05:48:10', '2025-07-02 05:48:10');

-- --------------------------------------------------------

--
-- Table structure for table `jobs`
--

CREATE TABLE `jobs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `queue` varchar(255) NOT NULL,
  `payload` longtext NOT NULL,
  `attempts` tinyint(3) UNSIGNED NOT NULL,
  `reserved_at` int(10) UNSIGNED DEFAULT NULL,
  `available_at` int(10) UNSIGNED NOT NULL,
  `created_at` int(10) UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `job_batches`
--

CREATE TABLE `job_batches` (
  `id` varchar(255) NOT NULL,
  `name` varchar(255) NOT NULL,
  `total_jobs` int(11) NOT NULL,
  `pending_jobs` int(11) NOT NULL,
  `failed_jobs` int(11) NOT NULL,
  `failed_job_ids` longtext NOT NULL,
  `options` mediumtext DEFAULT NULL,
  `cancelled_at` int(11) DEFAULT NULL,
  `created_at` int(11) NOT NULL,
  `finished_at` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `locations`
--

CREATE TABLE `locations` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `status` enum('active','deactive') NOT NULL DEFAULT 'active',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `locations`
--

INSERT INTO `locations` (`id`, `name`, `status`, `created_at`, `updated_at`) VALUES
(1, 'Dive Wailea', 'active', '2025-07-02 05:48:10', '2025-07-02 05:48:10'),
(2, 'Alii Nui', 'active', '2025-07-02 05:48:10', '2025-07-02 05:48:10'),
(3, 'Sebago', 'active', '2025-07-02 05:48:10', '2025-07-02 05:48:10'),
(4, 'Lady Grace', 'active', '2025-07-02 05:48:10', '2025-07-02 05:48:10'),
(5, 'Caicos Luxury Charters', 'active', '2025-07-02 05:48:10', '2025-07-02 05:48:10'),
(6, 'Cruz Bay', 'active', '2025-07-02 05:48:10', '2025-07-02 05:48:10');

-- --------------------------------------------------------

--
-- Table structure for table `migrations`
--

CREATE TABLE `migrations` (
  `id` int(10) UNSIGNED NOT NULL,
  `migration` varchar(255) NOT NULL,
  `batch` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `migrations`
--

INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
(1, '0001_01_01_000000_create_users_table', 1),
(2, '0001_01_01_000001_create_cache_table', 1),
(3, '0001_01_01_000002_create_jobs_table', 1),
(4, '2025_07_01_072731_create_locations_table', 1),
(5, '2025_07_01_074400_create_items_table', 1),
(6, '2025_10_05_082053_create_categories_table', 2),
(7, '2025_10_05_082059_create_sub_categories_table', 2),
(8, '2025_10_07_070045_create_products_table', 3),
(9, '2025_10_09_073700_create_carts_table', 4),
(10, '2025_10_09_082938_create_orders_table', 5),
(11, '2025_10_09_083001_create_order_items_table', 5),
(12, '2025_10_12_093835_create_addresses_table', 6);

-- --------------------------------------------------------

--
-- Table structure for table `orders`
--

CREATE TABLE `orders` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED DEFAULT NULL,
  `session_id` varchar(255) DEFAULT NULL,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `phone` varchar(255) DEFAULT NULL,
  `address_id` int(155) DEFAULT NULL,
  `billing_address` varchar(255) NOT NULL,
  `shipping_address` varchar(255) DEFAULT NULL,
  `city` varchar(255) DEFAULT NULL,
  `state` varchar(255) DEFAULT NULL,
  `zip_code` varchar(255) DEFAULT NULL,
  `total` decimal(10,2) NOT NULL,
  `payment_method` varchar(255) NOT NULL,
  `payment_status` enum('pending','paid') NOT NULL DEFAULT 'pending',
  `status` enum('placed','shipped','delivered','cancelled') NOT NULL DEFAULT 'placed',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `orders`
--

INSERT INTO `orders` (`id`, `user_id`, `session_id`, `name`, `email`, `phone`, `address_id`, `billing_address`, `shipping_address`, `city`, `state`, `zip_code`, `total`, `payment_method`, `payment_status`, `status`, `created_at`, `updated_at`) VALUES
(1, NULL, '1swKOPqGdW3kqP0agah2moOpcL9K0CpkIG3zL6G7', 'Tofik', 'tofik.sheikh27@gmail.com', '7049339943', NULL, '123 indore ori', '123 indore ori', 'indore', 'mp', '452001', 4012.00, 'cod', 'pending', 'placed', '2025-10-09 03:03:49', '2025-10-09 03:03:49'),
(2, 2, NULL, 'Tofik Sheikh', 'tofik.sheikh27@gmail.com', '7049339943', NULL, '787 azad nagar indore', '787 azad nagar indore', 'indore', 'mp', '452001', 17260.00, 'stripe', 'paid', 'placed', '2025-10-11 01:44:17', '2025-10-11 01:44:17'),
(3, 2, '33SlEzybN5JmLlFjxJy2BmCb3gQ3cAsW2zG4dhqU', 'Home', 'tofik.sheikh27@gmail.com', '7049339943', 5, '101 Prinices sky business park , vijay namgr aindore', '101 Prinices sky business park , vijay namgr aindore', 'indoer', 'mp', '452001', 407.00, 'cod', 'pending', 'placed', '2025-10-12 04:43:30', '2025-10-12 04:43:30'),
(4, 2, 'g4cfhEt7TkMEB53TINJOW6KkAKmNJj8IeonpEa49', 'Home', 'tofik.sheikh27@gmail.com', '7049339943', 5, '101 Prinices sky business park , vijay namgr aindore', '101 Prinices sky business park , vijay namgr aindore', 'indoer', 'mp', '452001', 208.00, 'cod', 'pending', 'placed', '2025-10-12 04:59:30', '2025-10-12 04:59:30'),
(5, 2, 'LFwT9zCdcMNYRnL8A8N8V2F6QKzOhcolZugIfrZv', 'Home', 'tofik.sheikh27@gmail.com', '7049339943', 5, '101 Prinices sky business park , vijay namgr aindore', '101 Prinices sky business park , vijay namgr aindore', 'indoer', 'mp', '452001', 653.00, 'cod', 'pending', 'placed', '2025-10-13 01:17:02', '2025-10-13 01:17:02'),
(6, 3, 'kCZjQdQtgSTLqremSzHxYn9yRZbtGJM9VkaOF9Qc', '1212', 'tofiqraza95@gmail.com', '7049339943', 8, 'Nolkha indore', 'Nolkha indore', 'indore', 'Madhya Pradesh', '452001', 3683.00, 'cod', 'pending', 'placed', '2025-10-13 02:30:46', '2025-10-13 02:30:46'),
(7, 3, 'kCZjQdQtgSTLqremSzHxYn9yRZbtGJM9VkaOF9Qc', '1212', 'tofiqraza95@gmail.com', '7049339943', 8, 'Nolkha indore', 'Nolkha indore', 'indore', 'Madhya Pradesh', '452001', 486.00, 'cod', 'pending', 'placed', '2025-10-13 02:31:52', '2025-10-13 02:31:52'),
(8, 3, 'kCZjQdQtgSTLqremSzHxYn9yRZbtGJM9VkaOF9Qc', '1212', 'tofiqraza95@gmail.com', '7049339943', 8, 'Nolkha indore', 'Nolkha indore', 'indore', 'Madhya Pradesh', '452001', 446.00, 'cod', 'pending', 'placed', '2025-10-13 02:38:49', '2025-10-13 02:38:49'),
(9, 2, 'lZqQfgC1p6IcvZsSmqlEB9PmNCDbi1x3Z2vYKaw7', 'Home', 'tofik.sheikh27@gmail.com', '7049339943', 5, '101 Prinices sky business park , vijay namgr aindore', '101 Prinices sky business park , vijay namgr aindore', 'indoer', 'mp', '452001', 492848.00, 'cod', 'pending', 'placed', '2025-10-16 06:24:10', '2025-10-16 06:24:10'),
(10, 1, '64ExLyFZt0q8Zf4hUH1UM0ktvQF56cuijW2Ei9OQ', '123', 'super.admin@gmail.com', '7049339943', 9, 'asd', 'asd', 'Hilton Head', 'Florida', '328282', 1789.00, 'cod', 'pending', 'placed', '2025-11-05 06:19:00', '2025-11-05 06:19:00'),
(11, 2, 'vi13JEFWf96vC15VGEVCPw1hEbI9LO80Km9g0cPF', 'Home', 'tofik.sheikh27@gmail.com', '7049339943', 4, '787 azad nagar indore', '787 azad nagar indore', 'indore', 'MP', '452001', 939.00, 'cod', 'pending', 'placed', '2025-11-08 07:53:55', '2025-11-08 07:53:55'),
(12, 1, 'PN6KOPaOjDgScfBrfG7EhwbRJJlzShyTnlKk85Az', 'Home', 'super.admin@gmail.com', '7049339943', 12, 'f', 'f', 'f', 'Madhaya Pradesh', '452001', 496831.00, 'cod', 'pending', 'placed', '2025-11-10 01:54:52', '2025-11-10 01:54:52');

-- --------------------------------------------------------

--
-- Table structure for table `order_items`
--

CREATE TABLE `order_items` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `order_id` bigint(20) UNSIGNED NOT NULL,
  `product_id` bigint(20) UNSIGNED NOT NULL,
  `quantity` int(11) NOT NULL,
  `price` decimal(10,2) NOT NULL,
  `total` decimal(10,2) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `order_items`
--

INSERT INTO `order_items` (`id`, `order_id`, `product_id`, `quantity`, `price`, `total`, `created_at`, `updated_at`) VALUES
(1, 1, 16, 1, 1400.00, 1400.00, '2025-10-09 03:03:49', '2025-10-09 03:03:49'),
(2, 1, 14, 1, 1400.00, 1400.00, '2025-10-09 03:03:49', '2025-10-09 03:03:49'),
(3, 1, 12, 1, 1212.00, 1212.00, '2025-10-09 03:03:49', '2025-10-09 03:03:49'),
(4, 2, 16, 8, 1400.00, 11200.00, '2025-10-11 01:44:17', '2025-10-11 01:44:17'),
(5, 2, 12, 5, 1212.00, 6060.00, '2025-10-11 01:44:17', '2025-10-11 01:44:17'),
(6, 3, 1, 1, 89.00, 89.00, '2025-10-12 04:43:30', '2025-10-12 04:43:30'),
(7, 3, 25, 1, 129.00, 129.00, '2025-10-12 04:43:30', '2025-10-12 04:43:30'),
(8, 3, 26, 1, 189.00, 189.00, '2025-10-12 04:43:30', '2025-10-12 04:43:30'),
(9, 4, 1, 1, 89.00, 89.00, '2025-10-12 04:59:30', '2025-10-12 04:59:30'),
(10, 4, 2, 1, 119.00, 119.00, '2025-10-12 04:59:30', '2025-10-12 04:59:30'),
(11, 5, 1, 6, 89.00, 534.00, '2025-10-13 01:17:02', '2025-10-13 01:17:02'),
(12, 5, 2, 1, 119.00, 119.00, '2025-10-13 01:17:02', '2025-10-13 01:17:02'),
(13, 6, 10, 7, 159.00, 1113.00, '2025-10-13 02:30:46', '2025-10-13 02:30:46'),
(14, 6, 1, 6, 89.00, 534.00, '2025-10-13 02:30:46', '2025-10-13 02:30:46'),
(15, 6, 21, 2, 139.00, 278.00, '2025-10-13 02:30:46', '2025-10-13 02:30:46'),
(16, 6, 20, 2, 129.00, 258.00, '2025-10-13 02:30:46', '2025-10-13 02:30:46'),
(17, 6, 3, 4, 189.00, 756.00, '2025-10-13 02:30:46', '2025-10-13 02:30:46'),
(18, 6, 2, 4, 119.00, 476.00, '2025-10-13 02:30:46', '2025-10-13 02:30:46'),
(19, 6, 12, 1, 129.00, 129.00, '2025-10-13 02:30:46', '2025-10-13 02:30:46'),
(20, 6, 11, 1, 139.00, 139.00, '2025-10-13 02:30:46', '2025-10-13 02:30:46'),
(21, 7, 1, 2, 89.00, 178.00, '2025-10-13 02:31:52', '2025-10-13 02:31:52'),
(22, 7, 2, 1, 119.00, 119.00, '2025-10-13 02:31:52', '2025-10-13 02:31:52'),
(23, 7, 3, 1, 189.00, 189.00, '2025-10-13 02:31:52', '2025-10-13 02:31:52'),
(24, 8, 2, 3, 119.00, 357.00, '2025-10-13 02:38:49', '2025-10-13 02:38:49'),
(25, 8, 1, 1, 89.00, 89.00, '2025-10-13 02:38:49', '2025-10-13 02:38:49'),
(26, 9, 71, 4, 123123.00, 492492.00, '2025-10-16 06:24:10', '2025-10-16 06:24:10'),
(27, 9, 1, 4, 89.00, 356.00, '2025-10-16 06:24:10', '2025-10-16 06:24:10'),
(28, 10, 1, 1, 89.00, 89.00, '2025-11-05 06:19:00', '2025-11-05 06:19:00'),
(29, 10, 73, 2, 850.00, 1700.00, '2025-11-05 06:19:00', '2025-11-05 06:19:00'),
(30, 11, 72, 1, 850.00, 850.00, '2025-11-08 07:53:55', '2025-11-08 07:53:55'),
(31, 11, 1, 1, 89.00, 89.00, '2025-11-08 07:53:55', '2025-11-08 07:53:55'),
(32, 12, 71, 4, 123123.00, 492492.00, '2025-11-10 01:54:52', '2025-11-10 01:54:52'),
(33, 12, 72, 3, 850.00, 2550.00, '2025-11-10 01:54:52', '2025-11-10 01:54:52'),
(34, 12, 73, 2, 850.00, 1700.00, '2025-11-10 01:54:52', '2025-11-10 01:54:52'),
(35, 12, 1, 1, 89.00, 89.00, '2025-11-10 01:54:52', '2025-11-10 01:54:52');

-- --------------------------------------------------------

--
-- Table structure for table `password_reset_tokens`
--

CREATE TABLE `password_reset_tokens` (
  `email` varchar(255) NOT NULL,
  `token` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `products`
--

CREATE TABLE `products` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `category_id` bigint(20) UNSIGNED DEFAULT NULL,
  `sub_category_id` bigint(20) UNSIGNED DEFAULT NULL,
  `name` varchar(255) NOT NULL,
  `slug` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `price` decimal(10,2) NOT NULL DEFAULT 0.00,
  `discount_price` decimal(10,2) DEFAULT NULL,
  `status` enum('active','inactive') NOT NULL DEFAULT 'active',
  `sku` varchar(255) DEFAULT NULL,
  `brand` varchar(255) DEFAULT NULL,
  `thumbnail` varchar(255) DEFAULT NULL,
  `gallery` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`gallery`)),
  `variants` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`variants`)),
  `stock` int(11) NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `products`
--

INSERT INTO `products` (`id`, `category_id`, `sub_category_id`, `name`, `slug`, `description`, `price`, `discount_price`, `status`, `sku`, `brand`, `thumbnail`, `gallery`, `variants`, `stock`, `created_at`, `updated_at`) VALUES
(1, 1, 1, 'Floral Puff Sleeve Top', 'floral-puff-sleeve-top', 'Elegant floral puff-sleeve crop top crafted in soft chiffon — perfect for casual or semi-formal occasions.', 89.00, 69.00, 'active', 'ZENZ-WW-001', 'Zenze', '/products/1.png', '[\"products/gallery/6.png\",\"products/gallery/1.jpg\",\"products/gallery/12.jpg\",\"products/gallery/3.png\",\"products/gallery/20.jpg\"]', '{\"size\":[\"S\",\"M\",\"L\"],\"color\":[\"Pink\",\"White\"]}', 35, NULL, NULL),
(2, 1, 2, 'Classic White Shirt', 'classic-white-shirt', 'Timeless white button-down shirt made from breathable cotton. A must-have wardrobe essential.', 119.00, NULL, 'active', 'ZENZ-WW-002', 'Zenze', '/products/2.png', '[\"/uploads/products/shirt1.jpg\",\"/uploads/products/shirt1b.jpg\"]', '{\"size\":[\"S\",\"M\",\"L\",\"XL\"],\"color\":[\"White\"]}', 45, NULL, NULL),
(3, 1, 3, 'Wrap Midi Dress', 'wrap-midi-dress', 'Soft rayon wrap dress featuring a waist tie and floral print — ideal for brunch or outings.', 189.00, 159.00, 'active', 'ZENZ-WW-003', 'UrbanMuse', '/products/3.png', '[\"/uploads/products/dress2.jpg\",\"/uploads/products/dress2b.jpg\"]', '{\"size\":[\"S\",\"M\",\"L\"],\"color\":[\"Navy\",\"Beige\"]}', 30, NULL, NULL),
(4, 1, 5, 'High-Waist Skinny Jeans', 'high-waist-skinny-jeans', 'Slim-fit jeans with a high waist and soft stretch fabric for everyday comfort.', 149.00, NULL, 'active', 'ZENZ-WW-004', 'DenimCo', '/products/4.png', '[\"/uploads/products/jeans2.jpg\",\"/uploads/products/jeans2b.jpg\"]', '{\"size\":[\"26\",\"28\",\"30\",\"32\"],\"color\":[\"Blue\",\"Black\"]}', 50, NULL, NULL),
(5, 1, 7, 'Pleated Skirt', 'pleated-skirt', 'Chic midi pleated skirt in satin finish with an elastic waist. Perfect for work and evening outings.', 139.00, 109.00, 'active', 'ZENZ-WW-005', 'Zenze', '/products/5.png', '[\"/uploads/products/skirt1.jpg\",\"/uploads/products/skirt1b.jpg\"]', '{\"size\":[\"S\",\"M\",\"L\"],\"color\":[\"Peach\",\"Champagne\"]}', 22, NULL, NULL),
(6, 2, 1, 'Cotton Embroidered Kurta', 'cotton-embroidered-kurta', 'Elegant long kurta with hand-embroidered detailing and side slits. Made from soft cotton.', 129.00, 99.00, 'active', 'ZENZ-EW-001', 'EthnicAura', '/products/6.png', '[\"/uploads/products/kurta2.jpg\",\"/uploads/products/kurta2b.jpg\"]', '{\"size\":[\"S\",\"M\",\"L\",\"XL\"],\"color\":[\"Mustard\",\"Teal\"]}', 40, NULL, NULL),
(7, 2, 2, 'Silk Saree with Zari Border', 'silk-saree-zari-border', 'Traditional silk saree with golden zari border and contrast blouse piece.', 329.00, 279.00, 'active', 'ZENZ-EW-002', 'Zenze', '/products/7.png', '[\"/uploads/products/saree1.jpg\",\"/uploads/products/saree1b.jpg\"]', '{\"color\":[\"Maroon\",\"Emerald Green\"]}', 18, NULL, NULL),
(8, 2, 3, 'Cotton Salwar Suit Set', 'cotton-salwar-suit', 'Breathable cotton salwar suit with dupatta — elegant design for daily wear.', 199.00, 159.00, 'active', 'ZENZ-EW-003', 'Aurelia', '/products/8.png', '[\"/uploads/products/salwar2.jpg\",\"/uploads/products/salwar2b.jpg\"]', '{\"size\":[\"S\",\"M\",\"L\"],\"color\":[\"Lavender\",\"Peach\"]}', 32, NULL, NULL),
(9, 2, 4, 'Designer Lehenga Choli', 'designer-lehenga-choli', 'Festive lehenga choli set with sequins, dupatta, and rich embroidery.', 459.00, 389.00, 'active', 'ZENZ-EW-004', 'Rivaah', '/products/9.png', '[\"/uploads/products/lehenga2.jpg\",\"/uploads/products/lehenga2b.jpg\"]', '{\"size\":[\"S\",\"M\",\"L\"],\"color\":[\"Wine\",\"Cream\"]}', 10, NULL, NULL),
(10, 3, 1, 'Wool Blend Sweater', 'wool-blend-sweater', 'Soft-touch wool-blend sweater with ribbed cuffs and hem.', 159.00, NULL, 'active', 'ZENZ-WN-001', 'CozyWear', '/products/10.png', '[\"/uploads/products/sweater1.jpg\",\"/uploads/products/sweater1b.jpg\"]', '{\"size\":[\"S\",\"M\",\"L\"],\"color\":[\"Grey\",\"Brown\"]}', 25, NULL, NULL),
(11, 3, 2, 'Classic Cardigan', 'classic-cardigan', 'Buttoned cardigan made with fine acrylic yarn. Pairs beautifully with jeans or skirts.', 139.00, 109.00, 'active', 'ZENZ-WN-002', 'WarmThreads', '/products/11.png', '[\"/uploads/products/cardigan2.jpg\",\"/uploads/products/cardigan2b.jpg\"]', '{\"size\":[\"S\",\"M\",\"L\"],\"color\":[\"Beige\",\"Olive\"]}', 28, NULL, NULL),
(12, 3, 4, 'Long Shrug', 'long-shrug', 'Light cotton longline shrug with open front design. A perfect layering piece.', 129.00, 99.00, 'active', 'ZENZ-WN-003', 'Zenze', '/products/12.png', '[\"/uploads/products/shrug2.jpg\",\"/uploads/products/shrug2b.jpg\"]', '{\"size\":[\"S\",\"M\",\"L\"],\"color\":[\"Black\",\"White\"]}', 30, NULL, NULL),
(13, 3, 5, 'Blazer with Lapel Collar', 'blazer-with-lapel', 'Formal women’s blazer in a tailored fit with lapel collar — ideal for workwear.', 249.00, 199.00, 'active', 'ZENZ-WN-004', 'Zenze', '/products/13.png', '[\"/uploads/products/blazer1.jpg\",\"/uploads/products/blazer1b.jpg\"]', '{\"size\":[\"S\",\"M\",\"L\",\"XL\"],\"color\":[\"Navy\",\"Charcoal\"]}', 18, NULL, NULL),
(14, 5, 1, 'Sports Bra - FlexFit', 'sports-bra-flexfit', 'Supportive and breathable sports bra with stretch fabric. Ideal for gym and yoga.', 89.00, 69.00, 'active', 'ZENZ-AW-001', 'ZenzeFit', '/products/14.png', '[\"/uploads/products/sportsbra1.jpg\",\"/uploads/products/sportsbra1b.jpg\"]', '{\"size\":[\"S\",\"M\",\"L\"],\"color\":[\"Black\",\"Coral\"]}', 40, NULL, NULL),
(15, 5, 2, 'High Rise Leggings', 'high-rise-leggings', 'Moisture-wicking leggings with high waistband and 4-way stretch.', 109.00, 89.00, 'active', 'ZENZ-AW-002', 'ZenzeFit', '/products/15.png', '[\"/uploads/products/leggings1.jpg\",\"/uploads/products/leggings1b.jpg\"]', '{\"size\":[\"S\",\"M\",\"L\"],\"color\":[\"Grey\",\"Purple\"]}', 45, NULL, NULL),
(16, 5, 4, 'Yoga Tank Top', 'yoga-tank-top', 'Lightweight yoga top made with breathable cotton blend.', 79.00, NULL, 'active', 'ZENZ-AW-003', 'FitMuse', '/products/16.png', '[\"/uploads/products/yogatop1.jpg\",\"/uploads/products/yogatop1b.jpg\"]', '{\"size\":[\"S\",\"M\",\"L\"],\"color\":[\"White\",\"Lavender\"]}', 25, NULL, NULL),
(17, 6, 1, 'Sequin Party Dress', 'sequin-party-dress', 'Shimmering sequin bodycon dress — the perfect showstopper for parties.', 299.00, 259.00, 'active', 'ZENZ-PW-001', 'GlamVibe', '/products/17.png', '[\"/uploads/products/sequin2.jpg\",\"/uploads/products/sequin2b.jpg\"]', '{\"size\":[\"S\",\"M\",\"L\"],\"color\":[\"Silver\",\"Black\"]}', 15, NULL, NULL),
(18, 6, 4, 'Bodycon Midi Dress', 'bodycon-midi-dress', 'Stretchable bodycon midi dress designed to flatter your silhouette.', 189.00, NULL, 'active', 'ZENZ-PW-002', 'Zenze', '/products/18.png', '[\"/uploads/products/bodycon1.jpg\",\"/uploads/products/bodycon1b.jpg\"]', '{\"size\":[\"S\",\"M\",\"L\"],\"color\":[\"Wine\",\"Emerald\"]}', 28, NULL, NULL),
(19, 6, 5, 'Evening Gown with Lace', 'evening-gown-lace', 'Floor-length evening gown crafted with lace details and flare bottom.', 349.00, 299.00, 'active', 'ZENZ-PW-003', 'Eleganza', '/products/19.png', '[\"/uploads/products/gown2.jpg\",\"/uploads/products/gown2b.jpg\"]', '{\"size\":[\"S\",\"M\",\"L\",\"XL\"],\"color\":[\"Navy\",\"Maroon\"]}', 12, NULL, NULL),
(20, 4, 1, 'Cotton Pyjama Set', 'cotton-pyjama-set', 'Soft cotton printed pyjama set with matching top. Lightweight and breathable.', 129.00, 99.00, 'active', 'ZENZ-LW-001', 'SleepEase', '/products/20.png', '[\"/uploads/products/pyjama1.jpg\",\"/uploads/products/pyjama1b.jpg\"]', '{\"size\":[\"S\",\"M\",\"L\",\"XL\"],\"color\":[\"Blue\",\"Lilac\"]}', 50, NULL, NULL),
(21, 4, 2, 'Nightwear Co-ord Set', 'nightwear-coord-set', 'Two-piece cotton co-ord nightwear with soft elastic waist.', 139.00, 109.00, 'active', 'ZENZ-LW-002', 'Zenze', '/products/1.png', '[\"/uploads/products/night1.jpg\",\"/uploads/products/night1b.jpg\"]', '{\"size\":[\"S\",\"M\",\"L\"],\"color\":[\"Beige\",\"Olive\"]}', 34, NULL, NULL),
(24, 8, 1, 'Summer Linen Dress', 'summer-linen-dress', 'Lightweight linen summer dress with front buttons — perfect for warm days.', 159.00, NULL, 'active', 'ZENZ-NA-001', 'Zenze', '/products/11.png', '[\"/uploads/products/summerdress1.jpg\",\"/uploads/products/summerdress1b.jpg\"]', '{\"size\":[\"S\",\"M\",\"L\"],\"color\":[\"Yellow\",\"Ivory\"]}', 40, NULL, NULL),
(25, 8, 4, 'Workwear Blouse', 'workwear-blouse', 'Smart formal blouse in pastel shade for professional comfort.', 129.00, NULL, 'active', 'ZENZ-NA-002', 'OfficeMuse', '/products/15.png', '[\"/uploads/products/blouse1.jpg\",\"/uploads/products/blouse1b.jpg\"]', '{\"size\":[\"S\",\"M\",\"L\"],\"color\":[\"Sky Blue\",\"Beige\"]}', 25, NULL, NULL),
(26, 8, 6, 'Casual Daywear Co-ord', 'casual-daywear-coord', 'Two-piece co-ord outfit in soft rayon fabric with vibrant print.', 189.00, 159.00, 'active', 'ZENZ-NA-003', 'Zenze', '/products/5.png', '[\"/uploads/products/coord2.jpg\",\"/uploads/products/coord2b.jpg\"]', '{\"size\":[\"S\",\"M\",\"L\"],\"color\":[\"Coral\",\"Mint\"]}', 22, NULL, NULL),
(71, 1, 3, 'qweqwe', 'qweqwe-68ea14bd5521f', '12sd', 123123.00, 123.00, 'active', '123123', '123', 'products/rc9RC1o8yyj1ZjAdE0yVGp2RviL23NrMKpMdy6Kv.jpg', '\"[\\\"products\\\\\\/gallery\\\\\\/LE2eoiX5pB676wSpHv0ZMBVWKojhWcoEUlMdxgpE.png\\\",\\\"products\\\\\\/gallery\\\\\\/NOLGxZKaezzIcpDafPJVD79z3LpOBCLTN6VAaChb.jpg\\\"]\"', '\"[{\\\"size\\\":null,\\\"color\\\":null,\\\"stock\\\":null}]\"', 0, '2025-10-11 02:56:37', '2025-10-11 02:56:37'),
(72, 3, 22, 'New Araival', 'new-araival-690b394d0a305', 'Lorem Ipsum is simply dummy text of the printing and typesetting industry. Lorem Ipsum has been the industry\'s standard dummy text ever since the 1500s, when an unknown printer took a galley of type and scrambled it to make a type specimen book. It has survived not only five centuries, but also the leap into electronic typesetting, remaining essentially unchanged. It was popularised in the 1960s with the release of Letraset sheets containing Lorem Ipsum passages, and more recently with desktop publishing software like Aldus PageMaker including versions of Lorem Ipsum.', 850.00, 800.00, 'active', '1200', 'Manual', 'products/cog2wwOvwnbEfH4orp0LjhG4BjBOsg3gallLFbi6.jpg', '\"[\\\"products\\\\\\/gallery\\\\\\/KZsqPyWN8y0uO5fd7vY0TZoq4aYmoTqvsJjuczPU.jpg\\\",\\\"products\\\\\\/gallery\\\\\\/dEwb4hR0g01exdlEUwWVGzb4qjtOtMBPRe0wQ1uG.jpg\\\",\\\"products\\\\\\/gallery\\\\\\/QAmOZe5iiamUqJm6G54KdKNhPepCIaPQCZPLwO6i.jpg\\\"]\"', '\"[{\\\"size\\\":\\\"M\\\",\\\"color\\\":\\\"red\\\",\\\"stock\\\":\\\"10\\\"},{\\\"size\\\":\\\"L\\\",\\\"color\\\":\\\"Red\\\",\\\"stock\\\":\\\"10\\\"}]\"', 10, '2025-11-05 06:17:25', '2025-11-05 06:17:25'),
(73, 3, 22, 'New Araival', 'new-araival-690b395d4988e', 'Lorem Ipsum is simply dummy text of the printing and typesetting industry. Lorem Ipsum has been the industry\'s standard dummy text ever since the 1500s, when an unknown printer took a galley of type and scrambled it to make a type specimen book. It has survived not only five centuries, but also the leap into electronic typesetting, remaining essentially unchanged. It was popularised in the 1960s with the release of Letraset sheets containing Lorem Ipsum passages, and more recently with desktop publishing software like Aldus PageMaker including versions of Lorem Ipsum.', 850.00, 800.00, 'active', '1200wq', 'Manual', 'products/I8JXxTKmkgr7skT9PQi3HvoTmXeJeumiwFVWJ1WZ.jpg', '\"[\\\"products\\\\\\/gallery\\\\\\/DRQThx2vNc66cBkvm0w9ZRhgNNvqwztCYPmXg4g1.jpg\\\",\\\"products\\\\\\/gallery\\\\\\/BKRwjafA74qDSwVjpSYSloTyDr5F70HzIeKWghnt.jpg\\\",\\\"products\\\\\\/gallery\\\\\\/gfeULQpwqLHAl2OafUWZeyRcrdjNv2wLglftjJIq.jpg\\\"]\"', '\"[{\\\"size\\\":\\\"M\\\",\\\"color\\\":\\\"red\\\",\\\"stock\\\":\\\"10\\\"},{\\\"size\\\":\\\"L\\\",\\\"color\\\":\\\"Red\\\",\\\"stock\\\":\\\"10\\\"}]\"', 10, '2025-11-05 06:17:41', '2025-11-05 06:17:41');

-- --------------------------------------------------------

--
-- Table structure for table `reports`
--

CREATE TABLE `reports` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `invoice_order` int(11) DEFAULT NULL,
  `location_id` bigint(20) UNSIGNED NOT NULL,
  `posting_date` date DEFAULT NULL,
  `payout_id` varchar(255) DEFAULT NULL,
  `customer_id` varchar(255) DEFAULT NULL,
  `invoice_number` varchar(255) DEFAULT NULL,
  `net_fee` decimal(10,2) DEFAULT NULL,
  `sales_report` varchar(255) DEFAULT NULL,
  `payout_report` varchar(255) DEFAULT NULL,
  `refund_report` varchar(255) DEFAULT NULL,
  `pivot_group_report` varchar(255) DEFAULT NULL,
  `sage_invoice_report` varchar(255) DEFAULT NULL,
  `status` enum('Processed','Failed','Pending') NOT NULL DEFAULT 'Pending',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `reports`
--

INSERT INTO `reports` (`id`, `invoice_order`, `location_id`, `posting_date`, `payout_id`, `customer_id`, `invoice_number`, `net_fee`, `sales_report`, `payout_report`, `refund_report`, `pivot_group_report`, `sage_invoice_report`, `status`, `created_at`, `updated_at`) VALUES
(1, 1, 4, '2025-07-28', '123164', 'C-0003', 'LADYGRACE072820251', 166.70, '1755773904_Sales Report LadyGrace--2025-07-28--2025-07-29.csv', '1755773904_LadyGrace Payout 07 28 2025 Fee -$166.70.csv', '', '07.28.25.Daily Revenue Entries.6001755773905.xlsx', '07.28.25.Sage Invoice .6001755773905.xlsx', 'Pending', '2025-08-21 10:58:24', '2025-08-21 10:58:25'),
(2, 1, 3, '2025-08-17', '15851952', 'C-0003', 'SEBAGO081720251', 285.36, '1755777512_Sebago---Daily-FH-Revenue-Entry--2025-08-17--2025-08-18.csv', '1755777512_keywestsebago (2).csv', '', '08.17.25.Daily Revenue Entries.3001755777512.xlsx', '08.17.25.Sage Invoice .3001755777512.xlsx', 'Pending', '2025-08-21 11:58:32', '2025-08-21 11:58:32'),
(3, 1, 2, '2025-07-04', '16516', 'C-0003', 'ALIINUI070420251', 233.30, '1755781222_Daily-Sales-by-Item---Alii-Nui--2025-07-04--2025-07-05 (2).csv', '1755781222_Payout aliinuimaui - 04_07 && Fee -$233.30.csv', '', '07.04.25.Daily Revenue Entries.7021755781222.xlsx', '07.04.25.Sage Invoice .7021755781222.xlsx', 'Pending', '2025-08-21 13:00:22', '2025-08-21 13:00:22'),
(4, 1, 4, '2025-05-02', '12312323', 'C-0003', 'LADYGRACE050220251', 171.54, '1755784289_Sales Report LadyGrace--2025-05-02--2025-05-03.csv', '1755784289_LadyGrace Payout 05 02 2025 Fee -$171.54.csv', '', '05.02.25.Daily Revenue Entries.6001755784289.xlsx', '05.02.25.Sage Invoice .6001755784289.xlsx', 'Pending', '2025-08-21 13:51:29', '2025-08-21 13:51:29'),
(5, 1, 2, '2025-08-20', '15870220', 'C-0003', 'ALIINUI082020251', 377.65, '1755868245_Nui---Daily-FH-Revenue-Entry--2025-08-20--2025-08-21.csv', '1755868245_aliinuimaui (8).csv', '', '08.20.25.Daily Revenue Entries.7021755868245.xlsx', '08.20.25.Sage Invoice .7021755868245.xlsx', 'Pending', '2025-08-22 13:10:45', '2025-08-22 13:10:45'),
(6, 1, 1, '2025-08-20', '15871575', 'C-0003', 'DIVEWAILEA082020251', 1.44, '1755868922_DW---Daily-FH-Revenue-Entry--2025-08-20--2025-08-21.csv', '1755868922_divewailea.csv', '', NULL, NULL, 'Pending', '2025-08-22 13:22:02', '2025-08-22 13:22:02'),
(7, 2, 1, '2025-08-20', '15871575', 'C-0003', 'DIVEWAILEA082020252', 1.44, '1755869036_1755868922_DW---Daily-FH-Revenue-Entry--2025-08-20--2025-08-21.csv', '1755869036_1755868922_divewailea.csv', '', NULL, NULL, 'Pending', '2025-08-22 13:23:56', '2025-08-22 13:23:56'),
(8, 2, 2, '2025-08-20', '15870220', 'C-0003', 'ALIINUI082020252', 377.65, '1755869130_Nui---Daily-FH-Revenue-Entry--2025-08-20--2025-08-21.csv', '1755869130_aliinuimaui (1).csv', '', '08.20.25.Daily Revenue Entries.7021755869130.xlsx', '08.20.25.Sage Invoice .7021755869130.xlsx', 'Pending', '2025-08-22 13:25:30', '2025-08-22 13:25:30'),
(9, 3, 1, '2025-08-20', '15871575', 'C-0003', 'DIVEWAILEA082020253', 1.44, '1755880257_1755868922_DW---Daily-FH-Revenue-Entry--2025-08-20--2025-08-21.csv', '1755880257_1755868922_divewailea.csv', '', '08.20.25.Daily Revenue Entries.7011755880257.xlsx', '08.20.25.Sage Invoice .7011755880257.xlsx', 'Pending', '2025-08-22 16:30:57', '2025-08-22 16:30:57'),
(10, 2, 4, '2025-07-28', '1313', 'C-0003', 'LADYGRACE072820252', 166.70, '1756127064_1755773904_Sales Report LadyGrace--2025-07-28--2025-07-29.csv', '1756127064_LadyGrace Payout 07 28 2025 Fee -$166.70.csv', '', '07.28.25.Daily Revenue Entries.6001756127065.xlsx', '07.28.25.Sage Invoice.6001756127065.csv', 'Pending', '2025-08-25 13:04:24', '2025-08-25 13:04:25'),
(38, 1, 2, '2025-08-25', '15915013', 'C-0003', 'ALIINUI082520251', 284.21, '1756301143_Nui---Daily-FH-Revenue-Entry--2025-08-25--2025-08-26.csv', '1756301143_aliinuimaui (10).csv', '', '08.25.25.Daily Revenue Entries.7021756301143.xlsx', '08.25.25.Sage Invoice.7021756301143.csv', 'Pending', '2025-08-27 13:25:43', '2025-08-27 13:25:43'),
(39, 1, 2, '2025-08-19', '15861162', 'C-0003', 'ALIINUI081920251', 126.49, '1756301925_Nani---Daily-FH-Revenue-Entry--2025-08-19--2025-08-19.csv', '1756301925_aliinuimaui (11).csv', '', '08.19.25.Daily Revenue Entries.7021756301925.xlsx', '08.19.25.Sage Invoice.7021756301925.csv', 'Pending', '2025-08-27 13:38:45', '2025-08-27 13:38:45'),
(42, 1, 3, '2025-08-25', '15923651', 'C-0003', 'SEBAGO082520251', 206.63, '1756303668_Sebago---Daily-FH-Revenue-Entry--2025-08-25--2025-08-26.csv', '1756303668_keywestsebago (3).csv', '', '08.25.25.Daily Revenue Entries.3001756303668.xlsx', '08.25.25.Sage Invoice.3001756303669.csv', 'Pending', '2025-08-27 14:07:48', '2025-08-27 14:07:49'),
(45, 2, 1, '2025-08-25', '15916348', 'C-0003', 'DIVEWAILEA082520252', 14.71, '1756304591_DW---Daily-FH-Revenue-Entry--2025-08-25--2025-08-25.csv', '1756304591_divewailea.csv', '', NULL, NULL, 'Pending', '2025-08-27 14:23:11', '2025-08-27 14:23:11'),
(46, 1, 5, '2025-08-25', '15915702', 'C-0003', 'CAICOSLUXURYCHARTERS082520251', 32.02, '1756304858_CLC---Daily-FH-Revenue-Entry--2025-08-25--2025-08-25.csv', '1756304858_caicosluxurycharters.csv', '', '08.25.25.Daily Revenue Entries.6001756304858.xlsx', '08.25.25.Sage Invoice.6001756304859.csv', 'Pending', '2025-08-27 14:27:38', '2025-08-27 14:27:39'),
(47, 1, 4, '2025-08-25', '15917643', 'C-0003', 'LADYGRACE082520251', 114.68, '1756305280_LG---Daily-FH-Revenue-Entry--2025-08-25--2025-08-25.csv', '1756305280_ritzcarlton-tcwatersports (1).csv', '', '08.25.25.Daily Revenue Entries.6001756305280.xlsx', '08.25.25.Sage Invoice.6001756305280.csv', 'Pending', '2025-08-27 14:34:40', '2025-08-27 14:34:40'),
(48, 1, 6, '2025-08-25', '15916285', 'C-0003', 'CRUZBAY082520251', 435.82, '1756305572_CBW---Daily-FH-Revenue-Entry--2025-08-25--2025-08-26.csv', '1756305572_cruzbaywatersports.csv', '', '08.25.25.Daily Revenue Entries.2001756305572.xlsx', '08.25.25.Sage Invoice.2001756305572.csv', 'Pending', '2025-08-27 14:39:32', '2025-08-27 14:39:32'),
(52, 1, 2, '2025-08-26', '15923847', 'C-0003', 'ALIINUI082620251', 234.02, '1756406931_Nui---Daily-FH-Revenue-Entry--2025-08-26--2025-08-27.csv', '1756406931_aliinuimaui (3).csv', '', '08.26.25.Daily Revenue Entries.7021756406931.xlsx', '08.26.25.Sage Invoice.7021756406931.csv', 'Pending', '2025-08-28 18:48:51', '2025-08-28 18:48:51'),
(53, 2, 2, '2025-08-26', '15923847', 'C-0003', 'ALIINUI082620252', 234.02, '1756407202_Nui---Daily-FH-Revenue-Entry--2025-08-26--2025-08-26 (1).csv', '1756407202_aliinuimaui (3).csv', '', NULL, NULL, 'Pending', '2025-08-28 18:53:22', '2025-08-28 18:53:22'),
(54, 2, 2, '2025-08-26', '15923847', 'C-0003', 'ALIINUI082620252', 234.02, '1756407220_Nui---Daily-FH-Revenue-Entry--2025-08-26--2025-08-26 (1).csv', '1756407220_aliinuimaui (3).csv', '', NULL, NULL, 'Pending', '2025-08-28 18:53:40', '2025-08-28 18:53:40'),
(55, 1, 5, '2025-09-02', '15986204', 'C-0003', 'CAICOSLUXURYCHARTERS090220251', 154.95, '1757012062_CLC---Daily-FH-Revenue-Entry--2025-09-02--2025-09-02.csv', '1757012062_caicosluxurycharters.csv', '', '09.02.25.Daily Revenue Entries.6001757012062.xlsx', '09.02.25.Sage Invoice.6001757012062.csv', 'Pending', '2025-09-04 18:54:22', '2025-09-04 18:54:22'),
(56, 1, 4, '2025-09-02', '15988060', 'C-0003', 'LADYGRACE090220251', 53.57, '1757012880_LG---Daily-FH-Revenue-Entry--2025-09-02--2025-09-03.csv', '1757012880_ritzcarlton-tcwatersports.csv', '', '09.02.25.Daily Revenue Entries.6001757012880.xlsx', '09.02.25.Sage Invoice.6001757012880.csv', 'Pending', '2025-09-04 19:08:00', '2025-09-04 19:08:00'),
(57, 1, 1, '2025-09-02', '15986788', 'C-0003', 'DIVEWAILEA090220251', 9.45, '1757013346_DW---Daily-FH-Revenue-Entry--2025-09-01--2025-09-02.csv', '1757013346_divewailea (1).csv', '', NULL, NULL, 'Pending', '2025-09-04 19:15:46', '2025-09-04 19:15:46'),
(58, 1, 1, '2025-09-02', '15986788', 'C-0003', 'DIVEWAILEA090220251', 9.45, '1757013349_DW---Daily-FH-Revenue-Entry--2025-09-01--2025-09-02.csv', '1757013349_divewailea (1).csv', '', NULL, NULL, 'Pending', '2025-09-04 19:15:49', '2025-09-04 19:15:49'),
(59, 1, 2, '2025-09-02', '15985520', 'C-0003', 'ALIINUI090220251', 160.36, '1757013575_Nui---Daily-FH-Revenue-Entry--2025-09-02--2025-09-03.csv', '1757013575_aliinuimaui (4).csv', '', '09.02.25.Daily Revenue Entries.7021757013575.xlsx', '09.02.25.Sage Invoice.7021757013575.csv', 'Pending', '2025-09-04 19:19:35', '2025-09-04 19:19:35'),
(60, 1, 2, '2025-09-01', '12345', 'C-0003', 'ALIINUI090120251', 1.44, '1757048942_Nani---Daily-FH-Revenue-Entry--2025-09-01--2025-09-01.csv', '1757048942_aliinuimaui (4).csv', '', '09.01.25.Daily Revenue Entries.7021757048942.xlsx', '09.01.25.Sage Invoice.7021757048943.csv', 'Pending', '2025-09-05 05:09:02', '2025-09-05 05:09:03'),
(61, 1, 3, '2025-09-02', '12', 'C-0003', 'SEBAGO090220251', 12.00, '1757141135_Sebago---Daily-FH-Revenue-Entry--2025-09-02--2025-09-03 (1).csv', '1757141135_keywestsebago (17) (1).csv', '', '09.02.25.Daily Revenue Entries.3001757141135.xlsx', '09.02.25.Sage Invoice.3001757141135.csv', 'Pending', '2025-09-06 06:45:35', '2025-09-06 06:45:35'),
(62, 2, 3, '2025-09-02', '15993639', 'C-0003', 'SEBAGO090220252', 136.40, '1757142886_Sebago---Daily-FH-Revenue-Entry--2025-09-02--2025-09-03.csv', '1757142886_keywestsebago (17).csv', '', '09.02.25.Daily Revenue Entries.3001757142886.xlsx', '09.02.25.Sage Invoice.3001757142886.csv', 'Pending', '2025-09-06 07:14:46', '2025-09-06 07:14:46'),
(63, 2, 2, '2025-09-01', '12', 'C-0003', 'ALIINUI090120252', 12.00, '1757146869_Nani---Daily-FH-Revenue-Entry--2025-09-01--2025-09-01.csv', '1757146869_aliinuimaui (4).csv', '', '09.01.25.Daily Revenue Entries.7021757146870.xlsx', '09.01.25.Sage Invoice.7021757146870.csv', 'Pending', '2025-09-06 02:51:09', '2025-09-06 02:51:10'),
(64, 3, 2, '2025-09-01', '111', 'C-0003', 'ALIINUI090120253', 12.00, '1757150450_Nani---Daily-FH-Revenue-Entry--2025-09-01--2025-09-01.csv', '1757150450_aliinuimaui (4).csv', '', '09.01.25.Daily Revenue Entries.7021757150450.xlsx', '09.01.25.Sage Invoice.7021757150450.csv', 'Pending', '2025-09-06 03:50:50', '2025-09-06 03:50:50'),
(65, 2, 2, '2025-09-02', '12', 'C-0003', 'ALIINUI090220252', 12.00, '1757150702_Nani---Daily-FH-Revenue-Entry--2025-09-01--2025-09-01.csv', '1757150702_aliinuimaui (4).csv', '', NULL, NULL, 'Pending', '2025-09-06 03:55:02', '2025-09-06 03:55:02'),
(66, 4, 2, '2025-09-01', '12', 'C-0003', 'ALIINUI090120254', 12.00, '1757150706_Nani---Daily-FH-Revenue-Entry--2025-09-01--2025-09-01.csv', '1757150706_aliinuimaui (4).csv', '', '09.01.25.Daily Revenue Entries.7021757150706.xlsx', '09.01.25.Sage Invoice.7021757150706.csv', 'Pending', '2025-09-06 03:55:06', '2025-09-06 03:55:06'),
(67, 5, 2, '2025-09-01', '12', 'C-0003', 'ALIINUI090120255', 1.00, '1757154639_Nani---Daily-FH-Revenue-Entry--2025-09-01--2025-09-01.csv', '1757154639_aliinuimaui (4).csv', '', '09.01.25.Daily Revenue Entries.7021757154639.xlsx', '09.01.25.Sage Invoice.7021757154639.csv', 'Pending', '2025-09-06 05:00:39', '2025-09-06 05:00:39'),
(68, 6, 2, '2025-09-01', '2', 'C-0003', 'ALIINUI090120256', 12.00, '1757154690_Nani---Daily-FH-Revenue-Entry--2025-09-01--2025-09-01.csv', '1757154690_aliinuimaui (4).csv', '', '09.01.25.Daily Revenue Entries.7021757154690.xlsx', '09.01.25.Sage Invoice.7021757154690.csv', 'Pending', '2025-09-06 05:01:30', '2025-09-06 05:01:30'),
(69, 7, 2, '2025-09-01', '12', 'C-0003', 'ALIINUI090120257', 12.00, '1757154757_Nani---Daily-FH-Revenue-Entry--2025-09-01--2025-09-01.csv', '1757154757_aliinuimaui (4).csv', '', '09.01.25.Daily Revenue Entries.7021757154757.xlsx', '09.01.25.Sage Invoice.7021757154757.csv', 'Pending', '2025-09-06 05:02:37', '2025-09-06 05:02:37'),
(70, 8, 2, '2025-09-01', '12', 'C-0003', 'ALIINUI090120258', 12.00, '1757154817_Nani---Daily-FH-Revenue-Entry--2025-09-01--2025-09-01.csv', '1757154817_aliinuimaui (4).csv', '', '09.01.25.Daily Revenue Entries.7021757154817.xlsx', '09.01.25.Sage Invoice.7021757154817.csv', 'Pending', '2025-09-06 05:03:37', '2025-09-06 05:03:37'),
(71, 9, 2, '2025-09-01', '12', 'C-0003', 'ALIINUI090120259', 12.00, '1757154871_Nani---Daily-FH-Revenue-Entry--2025-09-01--2025-09-01.csv', '1757154871_aliinuimaui (4).csv', '', '09.01.25.Daily Revenue Entries.7021757154871.xlsx', '09.01.25.Sage Invoice.7021757154871.csv', 'Pending', '2025-09-06 05:04:31', '2025-09-06 05:04:31'),
(72, 10, 2, '2025-09-01', '21', 'C-0003', 'ALIINUI0901202510', 21.00, '1757154930_Nani---Daily-FH-Revenue-Entry--2025-09-01--2025-09-01.csv', '1757154930_aliinuimaui (4).csv', '', '09.01.25.Daily Revenue Entries.7021757154930.xlsx', '09.01.25.Sage Invoice.7021757154930.csv', 'Pending', '2025-09-06 05:05:30', '2025-09-06 05:05:30'),
(73, 3, 3, '2025-09-02', '21', 'C-0003', 'SEBAGO090220253', 123.00, '1757158576_Sebago---Daily-FH-Revenue-Entry--2025-09-02--2025-09-03.csv', '1757158576_keywestsebago (17).csv', '', '09.02.25.Daily Revenue Entries.3001757158576.xlsx', '09.02.25.Sage Invoice.3001757158576.csv', 'Pending', '2025-09-06 06:06:16', '2025-09-06 06:06:16');

-- --------------------------------------------------------

--
-- Table structure for table `reports_log`
--

CREATE TABLE `reports_log` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `sales_file_name` varchar(255) DEFAULT NULL,
  `payout_file_name` varchar(255) DEFAULT NULL,
  `refund_files_name` varchar(255) DEFAULT NULL,
  `output_file_name` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `sessions`
--

CREATE TABLE `sessions` (
  `id` varchar(255) NOT NULL,
  `user_id` bigint(20) UNSIGNED DEFAULT NULL,
  `ip_address` varchar(45) DEFAULT NULL,
  `user_agent` text DEFAULT NULL,
  `payload` longtext NOT NULL,
  `last_activity` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `sessions`
--

INSERT INTO `sessions` (`id`, `user_id`, `ip_address`, `user_agent`, `payload`, `last_activity`) VALUES
('dWxih5XT9xziQF2vndUKfGXOzkD0lOznvU1bz5ll', NULL, '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiYVFLanZnejFwRWxSbThjdFhhdXhmUDRiZzh3ZkRTek9remREb1hKTCI7czo2OiJfZmxhc2giO2E6Mjp7czozOiJuZXciO2E6MDp7fXM6Mzoib2xkIjthOjA6e319czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6MjE6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMCI7fX0=', 1762762465);

-- --------------------------------------------------------

--
-- Table structure for table `sub_categories`
--

CREATE TABLE `sub_categories` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `category_id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `desc` text DEFAULT NULL,
  `image` varchar(255) DEFAULT NULL,
  `status` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `sub_categories`
--

INSERT INTO `sub_categories` (`id`, `category_id`, `name`, `desc`, `image`, `status`, `created_at`, `updated_at`) VALUES
(1, 1, 'Tops & T-Shirts', 'Tops & T-Shirts', NULL, 1, '2025-10-11 02:11:41', '2025-10-11 02:11:41'),
(2, 1, 'Shirts & Blouses', 'Shirts & Blouses', NULL, 1, '2025-10-11 02:11:51', '2025-10-11 02:11:51'),
(3, 1, 'Dresses', 'Dresses', NULL, 1, '2025-10-11 02:11:59', '2025-10-11 02:11:59'),
(4, 1, 'Jumpsuits & Playsuits', 'Jumpsuits & Playsuits', NULL, 1, '2025-10-11 02:12:15', '2025-10-11 02:12:15'),
(5, 1, 'Jeans & Jeggings', 'Jeans & Jeggings', NULL, 1, '2025-10-11 02:12:30', '2025-10-11 02:12:30'),
(6, 1, 'Trousers & Pants', 'Trousers & Pants', NULL, 1, '2025-10-11 02:12:39', '2025-10-11 02:12:39'),
(7, 1, 'Skirts & Shorts', 'Skirts & Shorts', NULL, 1, '2025-10-11 02:12:49', '2025-10-11 02:12:49'),
(8, 1, 'Co-ords & Sets', 'Co-ords & Sets', NULL, 1, '2025-10-11 02:13:00', '2025-10-11 02:13:00'),
(9, 1, 'Jackets & Blazers', 'Jackets & Blazers', NULL, 1, '2025-10-11 02:13:09', '2025-10-11 02:13:09'),
(10, 1, 'Sweatshirts & Hoodies', 'Sweatshirts & Hoodies', NULL, 1, '2025-10-11 02:13:19', '2025-10-11 02:13:19'),
(11, 2, 'Kurtas & Kurtis', 'Kurtas & Kurtis', NULL, 1, '2025-10-11 02:13:47', '2025-10-11 02:13:47'),
(12, 2, 'Sarees', 'Sarees', NULL, 1, '2025-10-11 02:13:59', '2025-10-11 02:13:59'),
(13, 2, 'Salwar Suits', 'Salwar Suits', NULL, 1, '2025-10-11 02:14:11', '2025-10-11 02:14:11'),
(14, 2, 'Lehengas & Gowns', 'Lehengas & Gowns', NULL, 1, '2025-10-11 02:14:19', '2025-10-11 02:14:19'),
(15, 2, 'Dupattas & Shawls', 'Dupattas & Shawls', NULL, 1, '2025-10-11 02:14:27', '2025-10-11 02:14:27'),
(16, 2, 'Ethnic Bottoms', 'Ethnic Bottoms', NULL, 1, '2025-10-11 02:14:36', '2025-10-11 02:14:36'),
(17, 2, 'Festive Wear', 'Festive Wear', NULL, 1, '2025-10-11 02:14:48', '2025-10-11 02:14:48'),
(18, 2, 'Daily Wear Kurtis', 'Daily Wear Kurtis', NULL, 1, '2025-10-11 02:14:57', '2025-10-11 02:14:57'),
(19, 3, 'Sweaters & Pullovers', 'Sweaters & Pullovers', NULL, 1, '2025-10-11 02:15:24', '2025-10-11 02:15:24'),
(20, 3, 'Cardigans', 'Cardigans', NULL, 1, '2025-10-11 02:15:34', '2025-10-11 02:15:34'),
(21, 3, 'Coats & Jackets', 'Coats & Jackets', NULL, 1, '2025-10-11 02:15:42', '2025-10-11 02:15:42'),
(22, 3, 'Shrugs', 'Shrugs', NULL, 1, '2025-10-11 02:15:51', '2025-10-11 02:15:51'),
(23, 3, 'Blazers', 'Blazers', NULL, 1, '2025-10-11 02:16:00', '2025-10-11 02:16:00'),
(24, 3, 'Sweatshirts', 'Sweatshirts', NULL, 1, '2025-10-11 02:16:09', '2025-10-11 02:16:09'),
(25, 3, 'Hoodies', 'Hoodies', NULL, 1, '2025-10-11 02:16:21', '2025-10-11 02:16:21'),
(26, 4, 'Pyjamas & Lounge Pants', 'Pyjamas & Lounge Pants', NULL, 1, '2025-10-11 02:16:47', '2025-10-11 02:16:47'),
(27, 4, 'Nightwear Sets', 'Nightwear Sets', NULL, 1, '2025-10-11 02:16:59', '2025-10-11 02:16:59'),
(28, 4, 'T-Shirts & Shorts', 'T-Shirts & Shorts', NULL, 1, '2025-10-11 02:17:11', '2025-10-11 02:17:11'),
(29, 4, 'Robes', 'Robes', NULL, 1, '2025-10-11 02:17:19', '2025-10-11 02:17:19'),
(30, 4, 'Track Pants', 'Track Pants', NULL, 1, '2025-10-11 02:17:29', '2025-10-11 02:17:29'),
(31, 4, 'Casual Co-ords', 'Casual Co-ords', NULL, 1, '2025-10-11 02:17:38', '2025-10-11 02:17:38'),
(32, 4, 'Cotton Sets', 'Cotton Sets', NULL, 1, '2025-10-11 02:17:48', '2025-10-11 02:17:48'),
(33, 5, 'Sports Bras', 'Sports Bras', NULL, 1, '2025-10-11 02:20:43', '2025-10-11 02:20:43'),
(34, 5, 'Leggings', 'Leggings', NULL, 1, '2025-10-11 02:20:52', '2025-10-11 02:20:52'),
(35, 5, 'Tracksuits', 'Tracksuits', NULL, 1, '2025-10-11 02:21:03', '2025-10-11 02:21:03'),
(36, 5, 'Gym Tops', 'Gym Tops', NULL, 1, '2025-10-11 02:21:17', '2025-10-11 02:21:17'),
(37, 5, 'Yoga Pants', 'Yoga Pants', NULL, 1, '2025-10-11 02:21:33', '2025-10-11 02:21:33'),
(38, 5, 'Workout Jackets', 'Workout Jackets', NULL, 1, '2025-10-11 02:21:42', '2025-10-11 02:21:42'),
(39, 5, 'Running Shorts', 'Running Shorts', NULL, 1, '2025-10-11 02:21:57', '2025-10-11 02:21:57'),
(40, 6, 'Cocktail Dresses', 'Cocktail Dresses', NULL, 1, '2025-10-11 02:22:14', '2025-10-11 02:22:14'),
(41, 6, 'Gowns', 'Gowns', NULL, 1, '2025-10-11 02:22:24', '2025-10-11 02:22:24'),
(42, 6, 'Party Jumpsuits', 'Party Jumpsuits', NULL, 1, '2025-10-11 02:22:41', '2025-10-11 02:22:41'),
(43, 6, 'Designer Sarees', 'Designer Sarees', NULL, 1, '2025-10-11 02:22:54', '2025-10-11 02:22:54'),
(44, 9, 'Under SAR 100', 'Under SAR 100', NULL, 1, '2025-10-11 02:23:14', '2025-10-11 02:23:14'),
(45, 9, 'Flat 50% Off', 'Flat 50% Off', NULL, 1, '2025-10-11 02:23:22', '2025-10-11 02:23:22'),
(46, 9, 'Clearance Sale', 'Clearance Sale', NULL, 1, '2025-10-11 02:23:34', '2025-10-11 02:23:34'),
(47, 9, 'Buy 1 Get 1', 'Buy 1 Get 1', NULL, 1, '2025-10-11 02:23:45', '2025-10-11 02:23:45'),
(48, 9, 'Limited Time Offers', 'Limited Time Offers', NULL, 1, '2025-10-11 02:23:54', '2025-10-11 02:23:54');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `parent_id` bigint(20) UNSIGNED DEFAULT NULL,
  `created_by` bigint(20) UNSIGNED DEFAULT NULL,
  `first_name` varchar(255) NOT NULL,
  `last_name` varchar(255) DEFAULT NULL,
  `email` varchar(255) NOT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `phone_country_code` varchar(255) DEFAULT NULL,
  `phone` varchar(255) DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `remember_token` varchar(100) DEFAULT NULL,
  `forgot_password_token` varchar(255) DEFAULT NULL,
  `profile_photo` varchar(255) DEFAULT NULL,
  `bio` text DEFAULT NULL,
  `gender` varchar(255) DEFAULT NULL,
  `dob` date DEFAULT NULL,
  `address` varchar(255) DEFAULT NULL,
  `city` varchar(255) DEFAULT NULL,
  `state` varchar(255) DEFAULT NULL,
  `zipcode` varchar(255) DEFAULT NULL,
  `country` varchar(255) DEFAULT NULL,
  `timezone` varchar(255) DEFAULT NULL,
  `role` varchar(255) NOT NULL DEFAULT 'user',
  `permissions` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`permissions`)),
  `status` enum('active','inactive','banned') NOT NULL DEFAULT 'active',
  `last_seen` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `parent_id`, `created_by`, `first_name`, `last_name`, `email`, `email_verified_at`, `phone_country_code`, `phone`, `password`, `remember_token`, `forgot_password_token`, `profile_photo`, `bio`, `gender`, `dob`, `address`, `city`, `state`, `zipcode`, `country`, `timezone`, `role`, `permissions`, `status`, `last_seen`, `created_at`, `updated_at`) VALUES
(1, NULL, NULL, 'Admin', 'User', 'super.admin@gmail.com', '2025-07-02 05:48:09', '+91', '9999999999', '$2y$12$QusONZu/1I1AovokrX6Zq.EO7dFrMT554ZgmVB12WIVxKXdWS2oLC', 'xU1PbShvoNDFEPvpcofa8TJwoa4LbNZas6f2d7EkM9H5Z8LXZOwvihet2C6O', NULL, NULL, 'This is the system admin.', 'male', '1990-01-01', '123 Admin Street', 'Indore', 'Madhya Pradesh', '452001', 'India', 'Asia/Kolkata', 'admin', '[\"manage_users\",\"view_reports\",\"edit_settings\"]', 'active', '2025-07-02 05:48:10', '2025-07-02 05:48:10', '2025-07-02 05:48:10'),
(2, NULL, NULL, 'Tofik Sheikh', NULL, 'tofik.sheikh27@gmail.com', NULL, NULL, NULL, '$2y$12$ogHwx9a1G/Yxma9ciAgPxOyBCbylg8tt10Zm.AVEkWKfMfG4nIYMu', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'user', NULL, 'active', NULL, '2025-10-09 03:17:19', '2025-10-09 03:17:19'),
(3, NULL, NULL, 'Tofik SHeikh', NULL, 'tofiqraza95@gmail.com', NULL, NULL, NULL, '$2y$12$ihq9YKIELGn23FiaRTlCjOKDs40whfR4RbMD/dZhZIn0x10d7Q1eK', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'user', NULL, 'active', NULL, '2025-10-12 03:30:45', '2025-10-12 03:30:45');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `addresses`
--
ALTER TABLE `addresses`
  ADD PRIMARY KEY (`id`),
  ADD KEY `addresses_user_id_foreign` (`user_id`);

--
-- Indexes for table `cache`
--
ALTER TABLE `cache`
  ADD PRIMARY KEY (`key`);

--
-- Indexes for table `cache_locks`
--
ALTER TABLE `cache_locks`
  ADD PRIMARY KEY (`key`);

--
-- Indexes for table `carts`
--
ALTER TABLE `carts`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `categories`
--
ALTER TABLE `categories`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`);

--
-- Indexes for table `items`
--
ALTER TABLE `items`
  ADD PRIMARY KEY (`id`),
  ADD KEY `items_location_id_foreign` (`location_id`);

--
-- Indexes for table `jobs`
--
ALTER TABLE `jobs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `jobs_queue_index` (`queue`);

--
-- Indexes for table `job_batches`
--
ALTER TABLE `job_batches`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `locations`
--
ALTER TABLE `locations`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `migrations`
--
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `orders`
--
ALTER TABLE `orders`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `order_items`
--
ALTER TABLE `order_items`
  ADD PRIMARY KEY (`id`),
  ADD KEY `order_items_order_id_foreign` (`order_id`);

--
-- Indexes for table `password_reset_tokens`
--
ALTER TABLE `password_reset_tokens`
  ADD PRIMARY KEY (`email`);

--
-- Indexes for table `products`
--
ALTER TABLE `products`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `products_slug_unique` (`slug`),
  ADD UNIQUE KEY `products_sku_unique` (`sku`),
  ADD KEY `products_category_id_foreign` (`category_id`),
  ADD KEY `products_sub_category_id_foreign` (`sub_category_id`);

--
-- Indexes for table `reports`
--
ALTER TABLE `reports`
  ADD PRIMARY KEY (`id`),
  ADD KEY `reports_location_id_foreign` (`location_id`);

--
-- Indexes for table `reports_log`
--
ALTER TABLE `reports_log`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `sessions`
--
ALTER TABLE `sessions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `sessions_user_id_index` (`user_id`),
  ADD KEY `sessions_last_activity_index` (`last_activity`);

--
-- Indexes for table `sub_categories`
--
ALTER TABLE `sub_categories`
  ADD PRIMARY KEY (`id`),
  ADD KEY `sub_categories_category_id_foreign` (`category_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `users_email_unique` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `addresses`
--
ALTER TABLE `addresses`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT for table `carts`
--
ALTER TABLE `carts`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=104;

--
-- AUTO_INCREMENT for table `categories`
--
ALTER TABLE `categories`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `items`
--
ALTER TABLE `items`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=344;

--
-- AUTO_INCREMENT for table `jobs`
--
ALTER TABLE `jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `locations`
--
ALTER TABLE `locations`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT for table `orders`
--
ALTER TABLE `orders`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT for table `order_items`
--
ALTER TABLE `order_items`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=36;

--
-- AUTO_INCREMENT for table `products`
--
ALTER TABLE `products`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=74;

--
-- AUTO_INCREMENT for table `reports`
--
ALTER TABLE `reports`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=74;

--
-- AUTO_INCREMENT for table `reports_log`
--
ALTER TABLE `reports_log`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `sub_categories`
--
ALTER TABLE `sub_categories`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=49;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `addresses`
--
ALTER TABLE `addresses`
  ADD CONSTRAINT `addresses_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `items`
--
ALTER TABLE `items`
  ADD CONSTRAINT `items_location_id_foreign` FOREIGN KEY (`location_id`) REFERENCES `locations` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `order_items`
--
ALTER TABLE `order_items`
  ADD CONSTRAINT `order_items_order_id_foreign` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `products`
--
ALTER TABLE `products`
  ADD CONSTRAINT `products_category_id_foreign` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `products_sub_category_id_foreign` FOREIGN KEY (`sub_category_id`) REFERENCES `sub_categories` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `reports`
--
ALTER TABLE `reports`
  ADD CONSTRAINT `reports_location_id_foreign` FOREIGN KEY (`location_id`) REFERENCES `locations` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `sub_categories`
--
ALTER TABLE `sub_categories`
  ADD CONSTRAINT `sub_categories_category_id_foreign` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
