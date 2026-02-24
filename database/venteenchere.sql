-- phpMyAdmin SQL Dump
-- version 5.2.2
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Jan 29, 2026 at 02:33 PM
-- Server version: 8.4.3
-- PHP Version: 8.3.30

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `venteenchere`
--

-- --------------------------------------------------------

--
-- Table structure for table `categories`
--

CREATE TABLE `categories` (
  `id` int UNSIGNED NOT NULL,
  `parent_id` int UNSIGNED DEFAULT NULL,
  `order` int NOT NULL DEFAULT '1',
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `slug` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `categories`
--

INSERT INTO `categories` (`id`, `parent_id`, `order`, `name`, `slug`, `created_at`, `updated_at`) VALUES
(1, NULL, 1, 'Category 1', 'category-1', '2026-01-26 15:05:27', '2026-01-26 15:05:27'),
(2, NULL, 1, 'Category 2', 'category-2', '2026-01-26 15:05:27', '2026-01-26 15:05:27');

-- --------------------------------------------------------

--
-- Table structure for table `data_rows`
--

CREATE TABLE `data_rows` (
  `id` int UNSIGNED NOT NULL,
  `data_type_id` int UNSIGNED NOT NULL,
  `field` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `type` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `display_name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `required` tinyint(1) NOT NULL DEFAULT '0',
  `browse` tinyint(1) NOT NULL DEFAULT '1',
  `read` tinyint(1) NOT NULL DEFAULT '1',
  `edit` tinyint(1) NOT NULL DEFAULT '1',
  `add` tinyint(1) NOT NULL DEFAULT '1',
  `delete` tinyint(1) NOT NULL DEFAULT '1',
  `details` text COLLATE utf8mb4_unicode_ci,
  `order` int NOT NULL DEFAULT '1'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `data_rows`
--

INSERT INTO `data_rows` (`id`, `data_type_id`, `field`, `type`, `display_name`, `required`, `browse`, `read`, `edit`, `add`, `delete`, `details`, `order`) VALUES
(1, 1, 'id', 'number', 'ID', 1, 0, 0, 0, 0, 0, NULL, 1),
(2, 1, 'name', 'text', 'Name', 1, 1, 1, 1, 1, 1, NULL, 2),
(3, 1, 'email', 'text', 'Email', 1, 1, 1, 1, 1, 1, NULL, 3),
(4, 1, 'password', 'password', 'Password', 1, 0, 0, 1, 1, 0, NULL, 4),
(5, 1, 'remember_token', 'text', 'Remember Token', 0, 0, 0, 0, 0, 0, NULL, 5),
(6, 1, 'created_at', 'timestamp', 'Created At', 0, 1, 1, 0, 0, 0, NULL, 6),
(7, 1, 'updated_at', 'timestamp', 'Updated At', 0, 0, 0, 0, 0, 0, NULL, 7),
(8, 1, 'avatar', 'image', 'Avatar', 0, 1, 1, 1, 1, 1, NULL, 8),
(9, 1, 'user_belongsto_role_relationship', 'relationship', 'Role', 0, 1, 1, 1, 1, 0, '{\"model\":\"TCG\\\\Voyager\\\\Models\\\\Role\",\"table\":\"roles\",\"type\":\"belongsTo\",\"column\":\"role_id\",\"key\":\"id\",\"label\":\"display_name\",\"pivot_table\":\"roles\",\"pivot\":0}', 10),
(10, 1, 'user_belongstomany_role_relationship', 'relationship', 'Roles', 0, 1, 1, 1, 1, 0, '{\"model\":\"TCG\\\\Voyager\\\\Models\\\\Role\",\"table\":\"roles\",\"type\":\"belongsToMany\",\"column\":\"id\",\"key\":\"id\",\"label\":\"display_name\",\"pivot_table\":\"user_roles\",\"pivot\":\"1\",\"taggable\":\"0\"}', 11),
(11, 1, 'settings', 'hidden', 'Settings', 0, 0, 0, 0, 0, 0, NULL, 12),
(12, 2, 'id', 'number', 'ID', 1, 0, 0, 0, 0, 0, NULL, 1),
(13, 2, 'name', 'text', 'Name', 1, 1, 1, 1, 1, 1, NULL, 2),
(14, 2, 'created_at', 'timestamp', 'Created At', 0, 0, 0, 0, 0, 0, NULL, 3),
(15, 2, 'updated_at', 'timestamp', 'Updated At', 0, 0, 0, 0, 0, 0, NULL, 4),
(16, 3, 'id', 'number', 'ID', 1, 0, 0, 0, 0, 0, NULL, 1),
(17, 3, 'name', 'text', 'Name', 1, 1, 1, 1, 1, 1, NULL, 2),
(18, 3, 'created_at', 'timestamp', 'Created At', 0, 0, 0, 0, 0, 0, NULL, 3),
(19, 3, 'updated_at', 'timestamp', 'Updated At', 0, 0, 0, 0, 0, 0, NULL, 4),
(20, 3, 'display_name', 'text', 'Display Name', 1, 1, 1, 1, 1, 1, NULL, 5),
(21, 1, 'role_id', 'text', 'Role', 1, 1, 1, 1, 1, 1, NULL, 9),
(22, 4, 'id', 'number', 'ID', 1, 0, 0, 0, 0, 0, NULL, 1),
(23, 4, 'parent_id', 'select_dropdown', 'Parent', 0, 0, 1, 1, 1, 1, '{\"default\":\"\",\"null\":\"\",\"options\":{\"\":\"-- None --\"},\"relationship\":{\"key\":\"id\",\"label\":\"name\"}}', 2),
(24, 4, 'order', 'text', 'Order', 1, 1, 1, 1, 1, 1, '{\"default\":1}', 3),
(25, 4, 'name', 'text', 'Name', 1, 1, 1, 1, 1, 1, NULL, 4),
(26, 4, 'slug', 'text', 'Slug', 1, 1, 1, 1, 1, 1, '{\"slugify\":{\"origin\":\"name\"}}', 5),
(27, 4, 'created_at', 'timestamp', 'Created At', 0, 0, 1, 0, 0, 0, NULL, 6),
(28, 4, 'updated_at', 'timestamp', 'Updated At', 0, 0, 0, 0, 0, 0, NULL, 7),
(29, 5, 'id', 'number', 'ID', 1, 0, 0, 0, 0, 0, NULL, 1),
(30, 5, 'author_id', 'text', 'Author', 1, 0, 1, 1, 0, 1, NULL, 2),
(31, 5, 'category_id', 'text', 'Category', 1, 0, 1, 1, 1, 0, NULL, 3),
(32, 5, 'title', 'text', 'Title', 1, 1, 1, 1, 1, 1, NULL, 4),
(33, 5, 'excerpt', 'text_area', 'Excerpt', 1, 0, 1, 1, 1, 1, NULL, 5),
(34, 5, 'body', 'rich_text_box', 'Body', 1, 0, 1, 1, 1, 1, NULL, 6),
(35, 5, 'image', 'image', 'Post Image', 0, 1, 1, 1, 1, 1, '{\"resize\":{\"width\":\"1000\",\"height\":\"null\"},\"quality\":\"70%\",\"upsize\":true,\"thumbnails\":[{\"name\":\"medium\",\"scale\":\"50%\"},{\"name\":\"small\",\"scale\":\"25%\"},{\"name\":\"cropped\",\"crop\":{\"width\":\"300\",\"height\":\"250\"}}]}', 7),
(36, 5, 'slug', 'text', 'Slug', 1, 0, 1, 1, 1, 1, '{\"slugify\":{\"origin\":\"title\",\"forceUpdate\":true},\"validation\":{\"rule\":\"unique:posts,slug\"}}', 8),
(37, 5, 'meta_description', 'text_area', 'Meta Description', 1, 0, 1, 1, 1, 1, NULL, 9),
(38, 5, 'meta_keywords', 'text_area', 'Meta Keywords', 1, 0, 1, 1, 1, 1, NULL, 10),
(39, 5, 'status', 'select_dropdown', 'Status', 1, 1, 1, 1, 1, 1, '{\"default\":\"DRAFT\",\"options\":{\"PUBLISHED\":\"published\",\"DRAFT\":\"draft\",\"PENDING\":\"pending\"}}', 11),
(40, 5, 'created_at', 'timestamp', 'Created At', 0, 1, 1, 0, 0, 0, NULL, 12),
(41, 5, 'updated_at', 'timestamp', 'Updated At', 0, 0, 0, 0, 0, 0, NULL, 13),
(42, 5, 'seo_title', 'text', 'SEO Title', 0, 1, 1, 1, 1, 1, NULL, 14),
(43, 5, 'featured', 'checkbox', 'Featured', 1, 1, 1, 1, 1, 1, NULL, 15),
(44, 6, 'id', 'number', 'ID', 1, 0, 0, 0, 0, 0, NULL, 1),
(45, 6, 'author_id', 'text', 'Author', 1, 0, 0, 0, 0, 0, NULL, 2),
(46, 6, 'title', 'text', 'Title', 1, 1, 1, 1, 1, 1, NULL, 3),
(47, 6, 'excerpt', 'text_area', 'Excerpt', 1, 0, 1, 1, 1, 1, NULL, 4),
(48, 6, 'body', 'rich_text_box', 'Body', 1, 0, 1, 1, 1, 1, NULL, 5),
(49, 6, 'slug', 'text', 'Slug', 1, 0, 1, 1, 1, 1, '{\"slugify\":{\"origin\":\"title\"},\"validation\":{\"rule\":\"unique:pages,slug\"}}', 6),
(50, 6, 'meta_description', 'text', 'Meta Description', 1, 0, 1, 1, 1, 1, NULL, 7),
(51, 6, 'meta_keywords', 'text', 'Meta Keywords', 1, 0, 1, 1, 1, 1, NULL, 8),
(52, 6, 'status', 'select_dropdown', 'Status', 1, 1, 1, 1, 1, 1, '{\"default\":\"INACTIVE\",\"options\":{\"INACTIVE\":\"INACTIVE\",\"ACTIVE\":\"ACTIVE\"}}', 9),
(53, 6, 'created_at', 'timestamp', 'Created At', 1, 1, 1, 0, 0, 0, NULL, 10),
(54, 6, 'updated_at', 'timestamp', 'Updated At', 1, 0, 0, 0, 0, 0, NULL, 11),
(55, 6, 'image', 'image', 'Page Image', 0, 1, 1, 1, 1, 1, NULL, 12),
(56, 9, 'id', 'text', 'Id', 1, 0, 0, 0, 0, 0, '{}', 1),
(57, 9, 'encherisseur_nom', 'text', 'Encherisseur Nom', 0, 1, 1, 1, 1, 1, '{}', 2),
(58, 9, 'encherisseur_prenom', 'text', 'Encherisseur Prenom', 0, 1, 1, 1, 1, 1, '{}', 3),
(59, 9, 'encherisseur_email', 'text', 'Encherisseur Email', 0, 1, 1, 1, 1, 1, '{}', 4),
(60, 9, 'encherisseur_contact', 'text', 'Encherisseur Contact', 0, 1, 1, 1, 1, 1, '{}', 5),
(61, 9, 'encherisseur_offre', 'text', 'Encherisseur Offre', 0, 1, 1, 1, 1, 1, '{}', 6),
(62, 9, 'encherisseur_qte', 'text', 'Encherisseur Qte', 0, 1, 1, 1, 1, 1, '{}', 7),
(63, 9, 'disposal_articles_id', 'text', 'Disposal Articles Id', 0, 1, 1, 1, 1, 1, '{}', 8),
(64, 9, 'created_at', 'timestamp', 'Created At', 0, 1, 1, 1, 0, 1, '{}', 9),
(65, 9, 'updated_at', 'timestamp', 'Updated At', 0, 0, 0, 0, 0, 0, '{}', 10),
(66, 10, 'id', 'text', 'Id', 1, 0, 0, 0, 0, 0, '{}', 1),
(67, 10, 'name', 'text', 'Name', 1, 1, 1, 1, 1, 1, '{}', 2),
(68, 10, 'image', 'image', 'Image', 0, 1, 1, 1, 1, 1, '{}', 3),
(69, 10, 'created_at', 'timestamp', 'Created At', 0, 1, 1, 1, 0, 1, '{}', 4),
(70, 10, 'updated_at', 'timestamp', 'Updated At', 0, 0, 0, 0, 0, 0, '{}', 5),
(71, 10, 'date_cloture', 'timestamp', 'Date Cloture', 0, 1, 1, 1, 1, 1, '{}', 6),
(72, 10, 'slug', 'text', 'Slug', 0, 1, 1, 1, 1, 1, '{}', 7),
(73, 11, 'id', 'text', 'Id', 1, 0, 0, 0, 0, 0, '{}', 1),
(74, 11, 'disposal_lots_id', 'text', 'Disposal Lots Id', 1, 1, 1, 1, 1, 1, '{}', 2),
(75, 11, 'nom', 'text', 'Nom', 1, 1, 1, 1, 1, 1, '{}', 3),
(76, 11, 'prix', 'text', 'Prix', 1, 1, 1, 1, 1, 1, '{}', 4),
(77, 11, 'condition', 'text', 'Condition', 1, 1, 1, 1, 1, 1, '{}', 5),
(78, 11, 'description', 'text', 'Description', 0, 1, 1, 1, 1, 1, '{}', 6),
(79, 11, 'image', 'text', 'Image', 0, 1, 1, 1, 1, 1, '{}', 7),
(80, 11, 'images', 'text', 'Images', 0, 1, 1, 1, 1, 1, '{}', 8),
(81, 11, 'immatriculation', 'text', 'Immatriculation', 0, 1, 1, 1, 1, 1, '{}', 9),
(82, 11, 'marque', 'text', 'Marque', 0, 1, 1, 1, 1, 1, '{}', 10),
(83, 11, 'model', 'text', 'Model', 0, 1, 1, 1, 1, 1, '{}', 11),
(84, 11, 'numero_chassis', 'text', 'Numero Chassis', 0, 1, 1, 1, 1, 1, '{}', 12),
(85, 11, 'emplacement', 'text', 'Emplacement', 0, 1, 1, 1, 1, 1, '{}', 13),
(86, 11, 'montant_douane', 'text', 'Montant Douane', 0, 1, 1, 1, 1, 1, '{}', 14),
(87, 11, 'date_acquisition', 'text', 'Date Acquisition', 0, 1, 1, 1, 1, 1, '{}', 15),
(88, 11, 'numero_serie', 'text', 'Numero Serie', 0, 1, 1, 1, 1, 1, '{}', 16),
(89, 11, 'type_equipement', 'text', 'Type Equipement', 0, 1, 1, 1, 1, 1, '{}', 17),
(90, 11, 'numero_actif', 'text', 'Numero Actif', 0, 1, 1, 1, 1, 1, '{}', 18),
(91, 11, 'ram_go', 'text', 'Ram Go', 0, 1, 1, 1, 1, 1, '{}', 19),
(92, 11, 'hdd_go', 'text', 'Hdd Go', 0, 1, 1, 1, 1, 1, '{}', 20),
(93, 11, 'quantite', 'text', 'Quantite', 1, 1, 1, 1, 1, 1, '{}', 21),
(94, 11, 'slug', 'text', 'Slug', 1, 1, 1, 1, 1, 1, '{}', 22),
(95, 11, 'etat', 'text', 'Etat', 0, 1, 1, 1, 1, 1, '{}', 23),
(96, 11, 'updated_at', 'timestamp', 'Updated At', 0, 0, 0, 0, 0, 0, '{}', 24),
(97, 11, 'created_at', 'timestamp', 'Created At', 0, 1, 1, 1, 0, 1, '{}', 25);

-- --------------------------------------------------------

--
-- Table structure for table `data_types`
--

CREATE TABLE `data_types` (
  `id` int UNSIGNED NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `slug` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `display_name_singular` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `display_name_plural` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `icon` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `model_name` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `policy_name` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `controller` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `description` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `generate_permissions` tinyint(1) NOT NULL DEFAULT '0',
  `server_side` tinyint NOT NULL DEFAULT '0',
  `details` text COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `data_types`
--

INSERT INTO `data_types` (`id`, `name`, `slug`, `display_name_singular`, `display_name_plural`, `icon`, `model_name`, `policy_name`, `controller`, `description`, `generate_permissions`, `server_side`, `details`, `created_at`, `updated_at`) VALUES
(1, 'users', 'users', 'User', 'Users', 'voyager-person', 'TCG\\Voyager\\Models\\User', 'TCG\\Voyager\\Policies\\UserPolicy', 'TCG\\Voyager\\Http\\Controllers\\VoyagerUserController', '', 1, 0, NULL, '2026-01-26 15:05:27', '2026-01-26 15:05:27'),
(2, 'menus', 'menus', 'Menu', 'Menus', 'voyager-list', 'TCG\\Voyager\\Models\\Menu', NULL, '', '', 1, 0, NULL, '2026-01-26 15:05:27', '2026-01-26 15:05:27'),
(3, 'roles', 'roles', 'Role', 'Roles', 'voyager-lock', 'TCG\\Voyager\\Models\\Role', NULL, 'TCG\\Voyager\\Http\\Controllers\\VoyagerRoleController', '', 1, 0, NULL, '2026-01-26 15:05:27', '2026-01-26 15:05:27'),
(4, 'categories', 'categories', 'Category', 'Categories', 'voyager-categories', 'TCG\\Voyager\\Models\\Category', NULL, '', '', 1, 0, NULL, '2026-01-26 15:05:27', '2026-01-26 15:05:27'),
(5, 'posts', 'posts', 'Post', 'Posts', 'voyager-news', 'TCG\\Voyager\\Models\\Post', 'TCG\\Voyager\\Policies\\PostPolicy', '', '', 1, 0, NULL, '2026-01-26 15:05:28', '2026-01-26 15:05:28'),
(6, 'pages', 'pages', 'Page', 'Pages', 'voyager-file-text', 'TCG\\Voyager\\Models\\Page', NULL, '', '', 1, 0, NULL, '2026-01-26 15:05:28', '2026-01-26 15:05:28'),
(9, 'encherissements', 'encherissements', 'Encherissement', 'Encherissements', 'voyager-wand', 'App\\Models\\Encherissement', NULL, NULL, NULL, 1, 0, '{\"order_column\":null,\"order_display_column\":null,\"order_direction\":\"asc\",\"default_search_key\":null,\"scope\":null}', '2026-01-26 16:10:30', '2026-01-29 13:59:13'),
(10, 'disposal_lots', 'disposal-lots', 'Disposal Lot', 'Disposal Lots', 'voyager-harddrive', 'App\\Models\\DisposalLot', NULL, NULL, NULL, 1, 0, '{\"order_column\":null,\"order_display_column\":null,\"order_direction\":\"asc\",\"default_search_key\":null,\"scope\":null}', '2026-01-26 16:48:28', '2026-01-29 14:04:38'),
(11, 'disposal_articles', 'disposal-articles', 'Disposal Article', 'Disposal Articles', 'voyager-sun', 'App\\Models\\DisposalArticle', NULL, NULL, NULL, 1, 0, '{\"order_column\":null,\"order_display_column\":null,\"order_direction\":\"asc\",\"default_search_key\":null,\"scope\":null}', '2026-01-26 16:48:55', '2026-01-29 14:06:15');

-- --------------------------------------------------------

--
-- Table structure for table `disposal_articles`
--

CREATE TABLE `disposal_articles` (
  `id` int UNSIGNED NOT NULL,
  `disposal_lots_id` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `nom` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `prix` int NOT NULL,
  `condition` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `image` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `images` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `immatriculation` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `marque` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `model` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `numero_chassis` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `emplacement` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `montant_douane` int DEFAULT NULL,
  `date_acquisition` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `numero_serie` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `type_equipement` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `numero_actif` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `ram_go` int DEFAULT NULL,
  `hdd_go` int DEFAULT NULL,
  `quantite` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT '1',
  `slug` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `etat` int DEFAULT '1',
  `updated_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `disposal_articles`
--

INSERT INTO `disposal_articles` (`id`, `disposal_lots_id`, `nom`, `prix`, `condition`, `description`, `image`, `images`, `immatriculation`, `marque`, `model`, `numero_chassis`, `emplacement`, `montant_douane`, `date_acquisition`, `numero_serie`, `type_equipement`, `numero_actif`, `ram_go`, `hdd_go`, `quantite`, `slug`, `etat`, `updated_at`, `created_at`) VALUES
(1, '1', 'TOYOTA HILUX 4545FG01', 1500000, 'Reparable', 'Les images peuvent ne pas refléter l\'état réel des articles en vente. Tous les articles sont vendus tels quels. Pas de remboursement, pas d\'échange.\nLa possibilité est offerte à toute personne de passer sur les différents sites pour vérifier l\'état des articles dans la période indiquée.', 'disposal-articles/May2025/pbVnwcRvilkfo4FKpve1.jpg', '[\"disposal-articles\\/May2025\\/3ygR8DAFNJghfrGbHrqK.jpg\",\"disposal-articles\\/May2025\\/tLmeihtZxCogWuboRFra.jpg\",\"disposal-articles\\/May2025\\/Ut39KIq2kQaw5ATYcPiu.jpg\",\"disposal-articles\\/May2025\\/N2AYuOAh1SGGoeR065YX.jpg\",\"disposal-articles\\/May2025\\/XX2Xl78yTyUZdiH0CSSg.jpg\",\"disposal-articles\\/May2025\\/5n52v6bNfCTekcdFFcWM.jpg\"]', '4545FG01', 'TOYOTA', 'HILUX', 'AHTFK22G703050423', 'YAMOUSSOUKRO', 721727, '2010-01-01 00:00:00', NULL, 'VEHICULE', NULL, NULL, NULL, '1', 'toyota-hilux-4545fg01', 1, '2025-05-12 08:27:13', '2025-05-06 12:11:00'),
(2, '1', 'TOYOTA LANDCRUISER 2313FS01', 3000000, 'Reparable', 'Les images peuvent ne pas refléter l\'état réel des articles en vente. Tous les articles sont vendus tels quels. Pas de remboursement, pas d\'échange.\r\nLa possibilité est offerte à toute personne de passer sur les différents sites pour vérifier l\'état des articles dans la période indiquée.', 'disposal-articles/May2025/8U68Kr5yxHo4FbXFOoeP.png', NULL, '2313FS01', 'TOYOTA', 'LANDCRUISER', 'JTEEB71JX07013048', 'KORHOGO', 1372033, '2012-01-01 00:00:00', NULL, 'VEHICULE', NULL, NULL, NULL, '1', 'toyota-landcruiser-2313fs01', 1, '2025-05-12 09:13:39', '2025-05-06 12:11:00'),
(3, '1', 'TOYOTA HILUX 7753GN01', 2000000, 'Reparable', 'Les images peuvent ne pas refléter l\'état réel des articles en vente. Tous les articles sont vendus tels quels. Pas de remboursement, pas d\'échange.\r\nLa possibilité est offerte à toute personne de passer sur les différents sites pour vérifier l\'état des articles dans la période indiquée.', 'disposal-articles/May2025/9FM1t0KsT5EBR6PAZgv2.jpg', '[\"disposal-articles\\/May2025\\/0eCyOgmaMMZ3IFTBY9gn.jpg\",\"disposal-articles\\/May2025\\/k3kwocrTR6XL5Rc7x6Zo.jpg\",\"disposal-articles\\/May2025\\/UzJfAV9jh4hW4RnRGN6B.jpg\"]', '7753GN01', 'TOYOTA', 'HILUX', 'AHTFK22G003086325', 'MAN', 833372, '2014-01-01 00:00:00', NULL, 'VEHICULE', NULL, NULL, NULL, '1', 'toyota-hilux-7753gn01', 1, '2025-05-12 08:58:08', '2025-05-06 12:11:00'),
(4, '1', 'TOYOTA LANDCRUISER 2459HG01', 3000000, 'Reparable', 'Les images peuvent ne pas refléter l\'état réel des articles en vente. Tous les articles sont vendus tels quels. Pas de remboursement, pas d\'échange.\r\nLa possibilité est offerte à toute personne de passer sur les différents sites pour vérifier l\'état des articles dans la période indiquée.', 'disposal-articles/May2025/mCwxUidJ6SeaItQoMRoS.jpg', '[\"disposal-articles\\/May2025\\/Q9gAT7fiOknHq1Rj8GNT.jpg\",\"disposal-articles\\/May2025\\/4jcr22RCOkyqKeNm5eU3.jpg\",\"disposal-articles\\/May2025\\/2Vywk2leXkBcawJ3aeYk.jpg\"]', '2459HG01', 'TOYOTA', 'LANDCRUISER', 'JTEEB71J107033365', 'MAN', 1898494, '2016-01-01 00:00:00', NULL, 'VEHICULE', NULL, NULL, NULL, '1', 'toyota-landcruiser-2459hg01', 1, '2025-05-12 09:01:55', '2025-05-06 12:11:00'),
(5, '1', 'TOYOTA LANDCRUISER 9131FY01', 2000000, 'Reparable', 'Les images peuvent ne pas refléter l\'état réel des articles en vente. Tous les articles sont vendus tels quels. Pas de remboursement, pas d\'échange.\r\nLa possibilité est offerte à toute personne de passer sur les différents sites pour vérifier l\'état des articles dans la période indiquée.', 'disposal-articles/May2025/cqhbIC2UDptH7eG4XbRZ.jpg', '[\"disposal-articles\\/May2025\\/tdLvh0K1cJ1WTWE940lN.jpg\",\"disposal-articles\\/May2025\\/04uEVxebjmBksXg7xsbv.jpg\"]', '9131FY01', 'TOYOTA', 'LANDCRUISER', 'JTERB7IJX00067248', 'MAN', 1593687, '2013-01-01 00:00:00', NULL, 'VEHICULE', NULL, NULL, NULL, '1', 'toyota-landcruiser-9131fy01', 1, '2025-05-12 09:06:04', '2025-05-06 12:11:00'),
(6, '1', 'RENAULT LODGY 637HS01', 3000000, 'Reparable', 'Les images peuvent ne pas refléter l\'état réel des articles en vente. Tous les articles sont vendus tels quels. Pas de remboursement, pas d\'échange.\r\nLa possibilité est offerte à toute personne de passer sur les différents sites pour vérifier l\'état des articles dans la période indiquée.', 'disposal-articles/May2025/X0eetAlox3f19XfUfRcW.jpg', NULL, '637HS01', 'RENAULT', 'LODGY', 'VF1JSRFB454441401', 'ABIDJAN', NULL, '2017-01-01 00:00:00', NULL, 'VEHICULE', NULL, NULL, NULL, '1', 'renault-lodgy-637hs01', 1, '2025-05-13 08:55:46', '2025-05-06 12:11:00'),
(7, '1', 'TOYOTA FORTUNER 5749HP01', 3000000, 'Reparable', 'Les images peuvent ne pas refléter l\'état réel des articles en vente. Tous les articles sont vendus tels quels. Pas de remboursement, pas d\'échange.\r\nLa possibilité est offerte à toute personne de passer sur les différents sites pour vérifier l\'état des articles dans la période indiquée.', 'disposal-articles/May2025/Lwg1evEK7GCI5E5LFkB2.png', NULL, '5749HP01', 'TOYOTA', 'FORTUNER', 'AHTKK8FS-200070404', 'ABIDJAN', 1810890, '2017-01-01 00:00:00', NULL, 'VEHICULE', NULL, NULL, NULL, '1', 'toyota-fortuner-5749hp01', 1, '2025-05-12 09:53:06', '2025-05-06 12:11:00'),
(8, '1', 'RENAULT DUSTER 9930HV01', 2000000, 'Reparable', 'Les images peuvent ne pas refléter l\'état réel des articles en vente. Tous les articles sont vendus tels quels. Pas de remboursement, pas d\'échange.\r\nLa possibilité est offerte à toute personne de passer sur les différents sites pour vérifier l\'état des articles dans la période indiquée.', 'disposal-articles/May2025/Mvq4nrOtHzdfDdQ3s2x9.jpg', '[\"disposal-articles\\/May2025\\/qYxMitn3obuVqV5woaYG.png\",\"disposal-articles\\/May2025\\/Yz38arkLoCJhGX5xkRBu.jpg\"]', '9930HV01', 'RENAULT', 'DUSTER', 'VF1HSRC95HA705018', 'ABIDJAN', 1807276, '2017-01-01 00:00:00', NULL, 'VEHICULE', NULL, NULL, NULL, '1', 'renault-duster-9930hv01', 1, '2025-05-12 09:30:57', '2025-05-06 12:11:00'),
(9, '1', 'TOYOTA HILUX 5748HP01', 3000000, 'Reparable', 'Les images peuvent ne pas refléter l\'état réel des articles en vente. Tous les articles sont vendus tels quels. Pas de remboursement, pas d\'échange.\r\nLa possibilité est offerte à toute personne de passer sur les différents sites pour vérifier l\'état des articles dans la période indiquée.', 'disposal-articles/May2025/CGzUVNMGrZ4gukYwLSvy.png', NULL, '5748HP01', 'TOYOTA', 'HILUX', 'AHTFK8CD-500322038', 'KORHOGO', 1639129, '2017-01-01 00:00:00', NULL, 'VEHICULE', NULL, NULL, NULL, '1', 'toyota-hilux-5748hp01', 1, '2025-05-12 09:10:08', '2025-05-06 12:11:00'),
(10, '1', 'TOYOTA LANDCRUISER 1314JF01', 3000000, 'Reparable', 'Les images peuvent ne pas refléter l\'état réel des articles en vente. Tous les articles sont vendus tels quels. Pas de remboursement, pas d\'échange.\r\nLa possibilité est offerte à toute personne de passer sur les différents sites pour vérifier l\'état des articles dans la période indiquée.', 'disposal-articles/May2025/5rlDqLnLocbkGxAiKPjM.png', NULL, '1314JF01', 'TOYOTA', 'LANDCRUISER', 'JTEEB71J207040292', 'KORHOGO', NULL, '2018-01-01 00:00:00', NULL, 'VEHICULE', NULL, NULL, NULL, '1', 'toyota-landcruiser-1314jf01', 1, '2025-05-12 09:12:20', '2025-05-06 12:11:00'),
(11, '1', 'TOYOTA HILUX 2366 GG 01', 1500000, 'Reparable', 'Les images peuvent ne pas refléter l\'état réel des articles en vente. Tous les articles sont vendus tels quels. Pas de remboursement, pas d\'échange.\r\nLa possibilité est offerte à toute personne de passer sur les différents sites pour vérifier l\'état des articles dans la période indiquée.', 'disposal-articles/May2025/mWLJDyZiJuQu8DXMmqOF.png', NULL, '2366 GG 01', 'TOYOTA', 'HILUX', 'AHTFK22G403080740', 'ABIDJAN', 848958, '2016-01-01 00:00:00', NULL, 'VEHICULE', NULL, NULL, NULL, '1', 'toyota-hilux-2366-gg-01', 1, '2025-05-12 09:33:10', '2025-05-06 12:11:00'),
(12, '2', 'MOTORCYCLE YAMAHA 9641 JK 01', 250000, 'Utilisable', 'Les images peuvent ne pas refléter l\'état réel des articles en vente. Tous les articles sont vendus tels quels. Pas de remboursement, pas d\'échange.\r\nLa possibilité est offerte à toute personne de passer sur les différents sites pour vérifier l\'état des articles dans la période indiquée.', 'disposal-articles/May2025/oAfpnT2vAYxebAypA5NR.png', '[\"disposal-articles\\/May2025\\/b63SO3PUVJTdQytsyugb.png\",\"disposal-articles\\/May2025\\/E65FpYJAMacJCAmts10T.png\"]', '9641 JK 01', 'YAMAHA', NULL, NULL, 'YAMOUSSOUKRO', 0, '04/01/2019', 'LBPKE1351J0062715', 'MOTORCYCLE', NULL, NULL, NULL, '1', 'motorcycle-yamaha-9641-jk-01', 1, '2025-05-15 08:54:33', '2025-05-06 12:11:00'),
(13, '2', 'MOTORCYCLE YAMAHA 1835 JV 01', 250000, 'Utilisable', 'Les images peuvent ne pas refléter l\'état réel des articles en vente. Tous les articles sont vendus tels quels. Pas de remboursement, pas d\'échange.\r\nLa possibilité est offerte à toute personne de passer sur les différents sites pour vérifier l\'état des articles dans la période indiquée.', 'disposal-articles/May2025/auU4jmlKDdpxIfEhwJJh.png', '[\"disposal-articles\\/May2025\\/PwQBGQzlVoRfXXQKK8ag.png\",\"disposal-articles\\/May2025\\/Tfia21OuXF5nTgFGkZ3G.png\"]', '1835 JV 01', 'YAMAHA', NULL, NULL, 'YAMOUSSOUKRO', 0, '2/13/2020', 'LBPKE1352K0067780', 'MOTORCYCLE', NULL, NULL, NULL, '1', 'motorcycle-yamaha-1835-jv-01', 1, '2025-05-15 08:54:18', '2025-05-06 12:11:00'),
(14, '2', 'MOTORCYCLE YAMAHA 4196 JY 01', 250000, 'Utilisable', 'Les images peuvent ne pas refléter l\'état réel des articles en vente. Tous les articles sont vendus tels quels. Pas de remboursement, pas d\'échange.\r\nLa possibilité est offerte à toute personne de passer sur les différents sites pour vérifier l\'état des articles dans la période indiquée.', 'disposal-articles/May2025/NJMhWSgxc4jYEPQkA8jF.png', '[\"disposal-articles\\/May2025\\/1eLpo49rxe2pQ82tatCI.png\",\"disposal-articles\\/May2025\\/KKmDk8J9XmbujNp4ji97.png\"]', '4196 JY 01', 'YAMAHA', NULL, NULL, 'YAMOUSSOUKRO', 0, '08/10/2020', 'LBPKE1357K0067483', 'MOTORCYCLE', NULL, NULL, NULL, '1', 'motorcycle-yamaha-4196-jy-01', 1, '2025-05-15 08:54:05', '2025-05-06 12:11:00'),
(15, '2', 'MOTORCYCLE YAMAHA 4233 JY 01', 250000, 'Utilisable', 'Les images peuvent ne pas refléter l\'état réel des articles en vente. Tous les articles sont vendus tels quels. Pas de remboursement, pas d\'échange.\r\nLa possibilité est offerte à toute personne de passer sur les différents sites pour vérifier l\'état des articles dans la période indiquée.', 'disposal-articles/May2025/HNgVGKfFASxFzh6VjeIv.png', '[\"disposal-articles\\/May2025\\/hmDfqT72lnZkrQlWlr2d.png\",\"disposal-articles\\/May2025\\/pBhGuVpGMnCKtr2LMIFJ.png\"]', '4233 JY 01', 'YAMAHA', NULL, NULL, 'YAMOUSSOUKRO', 0, '08/10/2020', 'LBPKE1350K0067812', 'MOTORCYCLE', NULL, NULL, NULL, '1', 'motorcycle-yamaha-4233-jy-01', 1, '2025-05-15 08:53:51', '2025-05-06 12:11:00'),
(16, '2', 'MOTORCYCLE YAMAHA 1587 GA 01', 250000, 'Utilisable', 'Les images peuvent ne pas refléter l\'état réel des articles en vente. Tous les articles sont vendus tels quels. Pas de remboursement, pas d\'échange.\r\nLa possibilité est offerte à toute personne de passer sur les différents sites pour vérifier l\'état des articles dans la période indiquée.', 'disposal-articles/May2025/Ug43sMW8DhhCp4vWHR2r.png', '[\"disposal-articles\\/May2025\\/5yC3FPKI4ErtUcOjAPln.png\",\"disposal-articles\\/May2025\\/6olppt1Yy08PuxluO3tn.png\"]', '1587 GA 01', 'YAMAHA', NULL, NULL, 'YAMOUSSOUKRO', 0, '4/24/2013', 'LBPKE1357D0012373', 'MOTORCYCLE', NULL, NULL, NULL, '1', 'motorcycle-yamaha-1587-ga-01', 1, '2025-05-15 08:53:32', '2025-05-06 12:11:00'),
(17, '2', 'MOTORCYCLE YAMAHA 1842 JV 01', 250000, 'Utilisable', 'Les images peuvent ne pas refléter l\'état réel des articles en vente. Tous les articles sont vendus tels quels. Pas de remboursement, pas d\'échange.\r\nLa possibilité est offerte à toute personne de passer sur les différents sites pour vérifier l\'état des articles dans la période indiquée.', 'disposal-articles/May2025/CobwX81GsC4W0VdfcMOD.jpg', '[\"disposal-articles\\/May2025\\/YZEyBygpbc8Mf7tZnPS5.jpg\",\"disposal-articles\\/May2025\\/Xtyqt5imn4YlNm3c975R.jpg\",\"disposal-articles\\/May2025\\/ZrrqARll5M7ZZ0gXxbjF.jpg\",\"disposal-articles\\/May2025\\/d2hjeNYVRDNjN2ulpf0e.jpg\"]', '1842 JV 01', 'YAMAHA', NULL, NULL, 'YAMOUSSOUKRO', 0, '2/13/2020', 'LBPKE1350K0067776', 'MOTORCYCLE', NULL, NULL, NULL, '1', 'motorcycle-yamaha-1842-jv-01', 1, '2025-05-15 08:53:16', '2025-05-06 12:11:00'),
(18, '2', 'MOTORCYCLE YAMAHA 4231 JY 01', 250000, 'Utilisable', 'Les images peuvent ne pas refléter l\'état réel des articles en vente. Tous les articles sont vendus tels quels. Pas de remboursement, pas d\'échange.\r\nLa possibilité est offerte à toute personne de passer sur les différents sites pour vérifier l\'état des articles dans la période indiquée.', 'disposal-articles/May2025/oTdN9mvaa8Y3zg2K9Ay0.png', '[\"disposal-articles\\/May2025\\/JDl6c0jUou51Y6PKUrj7.png\",\"disposal-articles\\/May2025\\/BssTzllDTC3d0bGBmm59.png\"]', '4231 JY 01', 'YAMAHA', NULL, NULL, 'YAMOUSSOUKRO', 0, '08/10/2020', 'LBPKE1352K0067887', 'MOTORCYCLE', NULL, NULL, NULL, '1', 'motorcycle-yamaha-4231-jy-01', 1, '2025-05-15 08:53:04', '2025-05-06 12:11:00'),
(19, '2', 'MOTORCYCLE YAMAHA 462 HB 01', 250000, 'Utilisable', 'Les images peuvent ne pas refléter l\'état réel des articles en vente. Tous les articles sont vendus tels quels. Pas de remboursement, pas d\'échange.\r\nLa possibilité est offerte à toute personne de passer sur les différents sites pour vérifier l\'état des articles dans la période indiquée.', 'disposal-articles/May2025/xZQOQIX5auo2H0e6G315.png', '[\"disposal-articles\\/May2025\\/FDLWQ5xjg5Yd3nBZnSem.png\",\"disposal-articles\\/May2025\\/yvigcjkPtWH6bNy2dI7X.png\"]', '462 HB 01', 'YAMAHA', NULL, NULL, 'YAMOUSSOUKRO', 0, '5/24/2016', 'LBPKE1351F0044240', 'MOTORCYCLE', NULL, NULL, NULL, '1', 'motorcycle-yamaha-462-hb-01', 1, '2025-05-15 08:52:25', '2025-05-06 12:11:00'),
(20, '2', 'MOTORCYCLE YAMAHA 9869 HK01', 250000, 'Utilisable', 'Les images peuvent ne pas refléter l\'état réel des articles en vente. Tous les articles sont vendus tels quels. Pas de remboursement, pas d\'échange.\r\nLa possibilité est offerte à toute personne de passer sur les différents sites pour vérifier l\'état des articles dans la période indiquée.', 'disposal-articles/May2025/zSNyOt2MrmV6wjdCater.jpg', '[\"disposal-articles\\/May2025\\/pu7iQ9BVNhqOSZPDSxUq.jpg\",\"disposal-articles\\/May2025\\/1sEQAJaPd9abcbGaK28m.jpg\",\"disposal-articles\\/May2025\\/L1OWAeTa71TSuTEFeOD0.jpg\",\"disposal-articles\\/May2025\\/f1p7rkvJjOKU9eTspIJf.jpg\"]', '9869 HK01', 'YAMAHA', NULL, NULL, 'ABIDJAN', 0, '06/04/2017', 'LBPKE1356G0048799', 'MOTORCYCLE', NULL, NULL, NULL, '1', 'motorcycle-yamaha-9869-hk01', 1, '2025-05-15 08:52:01', '2025-05-06 12:11:00'),
(21, '2', 'MOTORCYCLE YAMAHA  3851 HE 01', 250000, 'Utilisable', 'Les images peuvent ne pas refléter l\'état réel des articles en vente. Tous les articles sont vendus tels quels. Pas de remboursement, pas d\'échange.\r\nLa possibilité est offerte à toute personne de passer sur les différents sites pour vérifier l\'état des articles dans la période indiquée.', 'disposal-articles/May2025/Cti0m8Gep255UR2EnVZT.jpg', '[\"disposal-articles\\/May2025\\/D3BFlm0sXCswizJxcy4I.jpg\",\"disposal-articles\\/May2025\\/5IKbmiejg5LhUlhaRCSq.jpg\",\"disposal-articles\\/May2025\\/BJDtmKMcP0xaNZsLJuqe.jpg\",\"disposal-articles\\/May2025\\/y2KRAAanfQhJNCJy3GPl.jpg\"]', '3851 HE 01', 'YAMAHA', NULL, NULL, 'ABIDJAN', 0, '03/08/2016', 'LBPKE1359G0048683', 'MOTORCYCLE', NULL, NULL, NULL, '1', 'motorcycle-yamaha-3851-he-01', 1, '2025-05-15 08:51:48', '2025-05-06 12:11:00'),
(22, '2', 'MOTORCYCLE YAMAHA 3706 HL01', 250000, 'Utilisable', 'Les images peuvent ne pas refléter l\'état réel des articles en vente. Tous les articles sont vendus tels quels. Pas de remboursement, pas d\'échange.\r\nLa possibilité est offerte à toute personne de passer sur les différents sites pour vérifier l\'état des articles dans la période indiquée.', 'disposal-articles/May2025/7XIkRknNUy6ePv97QIam.jpg', '[\"disposal-articles\\/May2025\\/JHBUvWPYlOXNMSMFZ2Mn.jpg\",\"disposal-articles\\/May2025\\/Zf9LCEt1D77FMmMP1Oxb.jpg\",\"disposal-articles\\/May2025\\/8icEgJfbtb7okFYXtwaE.jpg\",\"disposal-articles\\/May2025\\/tcjYA5vewmGQsG7Asi8R.jpg\"]', '3706 HL01', 'YAMAHA', NULL, NULL, 'ABIDJAN', 0, '06/04/2017', 'LBPKE1359G0049803', 'MOTORCYCLE', NULL, NULL, NULL, '1', 'motorcycle-yamaha-3706-hl01', 1, '2025-05-15 08:51:34', '2025-05-06 12:11:00'),
(23, '2', 'MOTORCYCLE YAMAHA 3942 HE01', 250000, 'Utilisable', 'Les images peuvent ne pas refléter l\'état réel des articles en vente. Tous les articles sont vendus tels quels. Pas de remboursement, pas d\'échange.\r\nLa possibilité est offerte à toute personne de passer sur les différents sites pour vérifier l\'état des articles dans la période indiquée.', 'disposal-articles/May2025/yeGtY7LVFA0lsnZzVTrg.jpg', '[\"disposal-articles\\/May2025\\/piNJRdcQout2iWrxQe4g.jpg\",\"disposal-articles\\/May2025\\/kkuLPp6k43MpwCha6RtT.jpg\",\"disposal-articles\\/May2025\\/NXYq4GT6Ep4XbpJrBkN7.jpg\",\"disposal-articles\\/May2025\\/wQnd1NF1iCNqENBIcDFe.jpg\"]', '3942 HE01', 'YAMAHA', NULL, NULL, 'ABIDJAN', 0, '03/08/2016', NULL, 'MOTORCYCLE', NULL, NULL, NULL, '1', 'motorcycle-yamaha-3942-he01', 1, '2025-05-15 08:51:20', '2025-05-06 12:11:00'),
(24, '2', 'MOTORCYCLE YAMAHA 5847 HF 01', 250000, 'Utilisable', 'Les images peuvent ne pas refléter l\'état réel des articles en vente. Tous les articles sont vendus tels quels. Pas de remboursement, pas d\'échange.\r\nLa possibilité est offerte à toute personne de passer sur les différents sites pour vérifier l\'état des articles dans la période indiquée.', 'disposal-articles/May2025/0mT5NFWqr1pCOC9SAu5S.jpg', '[\"disposal-articles\\/May2025\\/ZK4yUKWZPbPRh8gs3keH.jpg\",\"disposal-articles\\/May2025\\/bqXoGIN316NUPKoUgGET.jpg\",\"disposal-articles\\/May2025\\/iAsaIpyYJFKwVIRTYiOF.jpg\",\"disposal-articles\\/May2025\\/C0qjJHtmCNJtYdJ0C1s0.jpg\"]', '5847 HF 01', 'YAMAHA', NULL, NULL, 'ABIDJAN', 0, '25/09/2016', 'LBPKE1355G0048275', 'MOTORCYCLE', NULL, NULL, NULL, '1', 'motorcycle-yamaha-5847-hf-01', 1, '2025-05-15 08:51:10', '2025-05-06 12:11:00'),
(25, '2', 'MOTORCYCLE YAMAHA 2799 KP01', 250000, 'Utilisable', 'Les images peuvent ne pas refléter l\'état réel des articles en vente. Tous les articles sont vendus tels quels. Pas de remboursement, pas d\'échange.\r\nLa possibilité est offerte à toute personne de passer sur les différents sites pour vérifier l\'état des articles dans la période indiquée.', 'disposal-articles/May2025/1xeIEkIKH5mUTZJXG9OD.jpg', NULL, '2799 KP01', 'YAMAHA', NULL, NULL, 'ABIDJAN', 0, '30/06/2021', 'LBPKE1352MO077731', 'MOTORCYCLE', NULL, NULL, NULL, '1', 'motorcycle-yamaha-2799-kp01', 1, '2025-05-15 08:50:56', '2025-05-06 12:11:00'),
(26, '2', 'MOTORCYCLE YAMAHA 7929JC01', 250000, 'Utilisable', 'Les images peuvent ne pas refléter l\'état réel des articles en vente. Tous les articles sont vendus tels quels. Pas de remboursement, pas d\'échange.\r\nLa possibilité est offerte à toute personne de passer sur les différents sites pour vérifier l\'état des articles dans la période indiquée.', 'disposal-articles/May2025/oDcxATjQ2a2nVpaRckgP.jpg', '[\"disposal-articles\\/May2025\\/0kLgd9PoyYOQTuCR9IuC.jpg\",\"disposal-articles\\/May2025\\/KXMtXIMWDHuVBxZfNhtp.jpg\",\"disposal-articles\\/May2025\\/xK79Suz0fr0RE3GMRd0x.jpg\",\"disposal-articles\\/May2025\\/doLciCyE5u8WvmSHfrZA.jpg\"]', '7929JC01', 'YAMAHA', NULL, NULL, 'KORHOGO', 0, '25/01/2018', 'LBPKE1363J0059688', 'MOTORCYCLE', NULL, NULL, NULL, '1', 'motorcycle-yamaha-7929jc01', 1, '2025-05-15 08:50:21', '2025-05-06 12:11:00'),
(27, '2', 'MOTORCYCLE YAMAHA 7930JC01', 250000, 'Utilisable', 'Les images peuvent ne pas refléter l\'état réel des articles en vente. Tous les articles sont vendus tels quels. Pas de remboursement, pas d\'échange.\r\nLa possibilité est offerte à toute personne de passer sur les différents sites pour vérifier l\'état des articles dans la période indiquée.', 'disposal-articles/May2025/LP5R0sTqptYKbpjaHPev.jpg', '[\"disposal-articles\\/May2025\\/EVp8KslZMuEgPTwTiiYw.jpg\",\"disposal-articles\\/May2025\\/md884bXfuu7hjfunfmpj.jpg\",\"disposal-articles\\/May2025\\/HbwzXGvbjKCj6cnAYBnJ.jpg\",\"disposal-articles\\/May2025\\/vgdiZnQcqo2GChnIPY5o.jpg\"]', '7930JC01', 'YAMAHA', NULL, NULL, 'KORHOGO', 0, '25/01/2018', 'LBPKE1359J0059741', 'MOTORCYCLE', NULL, NULL, NULL, '1', 'motorcycle-yamaha-7930jc01', 1, '2025-05-15 08:50:11', '2025-05-06 12:11:00'),
(28, '2', 'MOTORCYCLE YAMAHA 7931JC01', 250000, 'Utilisable', 'Les images peuvent ne pas refléter l\'état réel des articles en vente. Tous les articles sont vendus tels quels. Pas de remboursement, pas d\'échange.\r\nLa possibilité est offerte à toute personne de passer sur les différents sites pour vérifier l\'état des articles dans la période indiquée.', 'disposal-articles/May2025/Uz4muqPRdUlR5PVJbsSH.jpg', NULL, '7931JC01', 'YAMAHA', NULL, NULL, 'KORHOGO', 0, '25/01/2018', 'LBPKE1358J0059830', 'MOTORCYCLE', NULL, NULL, NULL, '1', 'motorcycle-yamaha-7931jc01', 1, '2025-05-15 08:49:57', '2025-05-06 12:11:00'),
(29, '2', 'MOTORCYCLE YAMAHA 7932JC01', 250000, 'Utilisable', 'Les images peuvent ne pas refléter l\'état réel des articles en vente. Tous les articles sont vendus tels quels. Pas de remboursement, pas d\'échange.\r\nLa possibilité est offerte à toute personne de passer sur les différents sites pour vérifier l\'état des articles dans la période indiquée.', 'disposal-articles/May2025/aslxFCBBFgCaY8RXE4bk.jpg', '[\"disposal-articles\\/May2025\\/BfE6MvSkkW0S9r3tqFmN.jpg\",\"disposal-articles\\/May2025\\/UbN3xYwapil8GM0FVpaU.jpg\",\"disposal-articles\\/May2025\\/g5F8z6PNqicwWaC6Tcqc.jpg\",\"disposal-articles\\/May2025\\/RcHPHxx6ANRVyJwAWGxj.jpg\"]', '7932JC01', 'YAMAHA', NULL, NULL, 'KORHOGO', 0, '25/01/2018', 'LBPKE1350H0057662', 'MOTORCYCLE', NULL, NULL, NULL, '1', 'motorcycle-yamaha-7932jc01', 1, '2025-05-15 08:49:34', '2025-05-06 12:11:00'),
(30, '2', 'MOTORCYCLE YAMAHA 7933JC01', 250000, 'Utilisable', 'Les images peuvent ne pas refléter l\'état réel des articles en vente. Tous les articles sont vendus tels quels. Pas de remboursement, pas d\'échange.\r\nLa possibilité est offerte à toute personne de passer sur les différents sites pour vérifier l\'état des articles dans la période indiquée.', 'disposal-articles/May2025/BIfB4tuOxdVGE0KiCRda.jpg', '[\"disposal-articles\\/May2025\\/sJlqGLrKZ4RekTFlMI2y.jpg\",\"disposal-articles\\/May2025\\/HItPFYzruwy0o4BW4bOc.jpg\",\"disposal-articles\\/May2025\\/v5rWZiiMVkY3eGW9tY1p.jpg\",\"disposal-articles\\/May2025\\/1ZFHnZZugFd8SWwKIFsJ.jpg\"]', '7933JC01', 'YAMAHA', NULL, NULL, 'KORHOGO', 0, '25/01/2018', 'LBPKE1358H0057988', 'MOTORCYCLE', NULL, NULL, NULL, '1', 'motorcycle-yamaha-7933jc01', 1, '2025-05-15 08:49:24', '2025-05-06 12:11:00'),
(31, '2', 'MOTORCYCLE YAMAHA 7934JC01', 250000, 'Utilisable', 'Les images peuvent ne pas refléter l\'état réel des articles en vente. Tous les articles sont vendus tels quels. Pas de remboursement, pas d\'échange.\r\nLa possibilité est offerte à toute personne de passer sur les différents sites pour vérifier l\'état des articles dans la période indiquée.', 'disposal-articles/May2025/ScILi98ARwphkAg6Hqk3.jpg', '[\"disposal-articles\\/May2025\\/qMK5jmiGuofwY0kMZLVu.jpg\",\"disposal-articles\\/May2025\\/r2kRfWVsnjvLzi4yLEtq.jpg\",\"disposal-articles\\/May2025\\/Ckb1Di1QSItP5mHnug3h.jpg\",\"disposal-articles\\/May2025\\/e4G7PeLhIFEEEgUnqqlT.jpg\"]', '7934JC01', 'YAMAHA', NULL, NULL, 'KORHOGO', 0, '25/01/2019', 'LBPKE1353J00597966', 'MOTORCYCLE', NULL, NULL, NULL, '1', 'motorcycle-yamaha-7934jc01', 1, '2025-05-15 08:49:15', '2025-05-06 12:11:00'),
(32, '2', 'MOTORCYCLE YAMAHA 7935JC01', 250000, 'Utilisable', 'Les images peuvent ne pas refléter l\'état réel des articles en vente. Tous les articles sont vendus tels quels. Pas de remboursement, pas d\'échange.\r\nLa possibilité est offerte à toute personne de passer sur les différents sites pour vérifier l\'état des articles dans la période indiquée.', 'disposal-articles/May2025/VleUV3KuSmKNQEVr2hiG.jpg', NULL, '7935JC01', 'YAMAHA', NULL, NULL, 'KORHOGO', 0, '25/01/2020', 'LBPKE1352H0057681', 'MOTORCYCLE', NULL, NULL, NULL, '1', 'motorcycle-yamaha-7935jc01', 1, '2025-05-15 08:49:08', '2025-05-06 12:11:00'),
(33, '2', 'MOTORCYCLE YAMAHA 7936JC01', 250000, 'Utilisable', 'Les images peuvent ne pas refléter l\'état réel des articles en vente. Tous les articles sont vendus tels quels. Pas de remboursement, pas d\'échange.\r\nLa possibilité est offerte à toute personne de passer sur les différents sites pour vérifier l\'état des articles dans la période indiquée.', 'disposal-articles/May2025/jLrDjAwFPsuTiugRojgc.jpg', '[\"disposal-articles\\/May2025\\/5PmALcD30SgydJrjbr5I.jpg\",\"disposal-articles\\/May2025\\/VS690GGUmyEBKY6XdmtB.jpg\"]', '7936JC01', 'YAMAHA', NULL, NULL, 'KORHOGO', 0, '25/01/2021', 'LBPKE1352H0057682', 'MOTORCYCLE', NULL, NULL, NULL, '1', 'motorcycle-yamaha-7936jc01', 1, '2025-05-15 08:48:52', '2025-05-06 12:11:00'),
(34, '2', 'MOTORCYCLE SUZUKI 292 KS01', 250000, 'Utilisable', 'Les images peuvent ne pas refléter l\'état réel des articles en vente. Tous les articles sont vendus tels quels. Pas de remboursement, pas d\'échange.\r\nLa possibilité est offerte à toute personne de passer sur les différents sites pour vérifier l\'état des articles dans la période indiquée.', 'disposal-articles/May2025/yp429392c6POOklFGtG6.jpg', NULL, '292 KS01', 'SUZUKI', NULL, NULL, 'KORHOGO', 0, '17/08/2021', 'LC6PCJK63M0005479', 'MOTORCYCLE', NULL, NULL, NULL, '1', 'motorcycle-suzuki-292-ks01', 1, '2025-05-15 09:51:40', '2025-05-06 12:11:00'),
(35, '2', 'MOTORCYCLE SUZUKI 4917 LE01', 500000, 'Utilisable', 'Les images peuvent ne pas refléter l\'état réel des articles en vente. Tous les articles sont vendus tels quels. Pas de remboursement, pas d\'échange.\r\nLa possibilité est offerte à toute personne de passer sur les différents sites pour vérifier l\'état des articles dans la période indiquée.', 'disposal-articles/May2025/Cf0tJqcW8Mta3FVCzHH9.jpg', NULL, '4917 LE01', 'SUZUKI', NULL, NULL, 'KORHOGO', 0, '14/06/2022', 'LC6PCJK65N0006957', 'MOTORCYCLE', NULL, NULL, NULL, '1', 'motorcycle-suzuki-4917-le01', 1, '2025-05-15 09:53:03', '2025-05-06 12:11:00'),
(36, '2', 'MOTORCYCLE SUZUKI 4919 LE01', 500000, 'Utilisable', 'Les images peuvent ne pas refléter l\'état réel des articles en vente. Tous les articles sont vendus tels quels. Pas de remboursement, pas d\'échange.\r\nLa possibilité est offerte à toute personne de passer sur les différents sites pour vérifier l\'état des articles dans la période indiquée.', 'disposal-articles/May2025/LY4zMR1plfg0iTXM3vni.jpg', NULL, '4919 LE01', 'SUZUKI', NULL, NULL, 'KORHOGO', 0, '14/06/2022', 'LC6PCJK67N0006992', 'MOTORCYCLE', NULL, NULL, NULL, '1', 'motorcycle-suzuki-4919-le01', 1, '2025-05-15 08:38:33', '2025-05-06 12:11:00'),
(37, '2', 'MOTORCYCLE SUZUKI 4920 LE01', 500000, 'Utilisable', 'Les images peuvent ne pas refléter l\'état réel des articles en vente. Tous les articles sont vendus tels quels. Pas de remboursement, pas d\'échange.\r\nLa possibilité est offerte à toute personne de passer sur les différents sites pour vérifier l\'état des articles dans la période indiquée.', 'disposal-articles/May2025/LNInmH5YkNXARYKAMFL2.jpg', NULL, '4920 LE01', 'SUZUKI', NULL, NULL, 'KORHOGO', 0, '14/06/2022', 'LC6PCJK65N0006988176850', 'MOTORCYCLE', NULL, NULL, NULL, '1', 'motorcycle-suzuki-4920-le01', 1, '2025-05-15 09:52:22', '2025-05-06 12:11:00'),
(38, '2', 'MOTORCYCLE SUZUKI 4921 LE01', 500000, 'Utilisable', 'Les images peuvent ne pas refléter l\'état réel des articles en vente. Tous les articles sont vendus tels quels. Pas de remboursement, pas d\'échange.\r\nLa possibilité est offerte à toute personne de passer sur les différents sites pour vérifier l\'état des articles dans la période indiquée.', 'disposal-articles/May2025/OB1PQEwB2aptbunD0czd.jpg', NULL, '4921 LE01', 'SUZUKI', NULL, NULL, 'KORHOGO', 0, '14/06/2022', 'LC6PCJK63N0006956176851', 'MOTORCYCLE', NULL, NULL, NULL, '1', 'motorcycle-suzuki-4921-le01', 1, '2025-05-15 10:00:30', '2025-05-06 12:11:00'),
(39, '2', 'MOTORCYCLE SUZUKI 4918 LE01', 500000, 'Utilisable', 'Les images peuvent ne pas refléter l\'état réel des articles en vente. Tous les articles sont vendus tels quels. Pas de remboursement, pas d\'échange.\r\nLa possibilité est offerte à toute personne de passer sur les différents sites pour vérifier l\'état des articles dans la période indiquée.', 'disposal-articles/May2025/hdrzPs6VHpjXbPru5GYM.jpg', NULL, '4918 LE01', 'SUZUKI', NULL, NULL, 'KORHOGO', 0, '14/06/2022', 'LC6PCJK6XN0006968', 'MOTORCYCLE', NULL, NULL, NULL, '1', 'motorcycle-suzuki-4918-le01', 1, '2025-05-15 10:00:04', '2025-05-06 12:11:00'),
(40, '2', 'MOTORCYCLE YAMAHA 8418 GS 01', 250000, 'Utilisable', 'Les images peuvent ne pas refléter l\'état réel des articles en vente. Tous les articles sont vendus tels quels. Pas de remboursement, pas d\'échange.\r\nLa possibilité est offerte à toute personne de passer sur les différents sites pour vérifier l\'état des articles dans la période indiquée.', 'disposal-articles/May2025/TyThYGqnOdsNHwTCGOqG.jpg', '[\"disposal-articles\\/May2025\\/8QAqIf7u5ZMSpMSF9s44.jpg\",\"disposal-articles\\/May2025\\/Ocd3U9JJ2EeZgWxbLEo0.jpg\",\"disposal-articles\\/May2025\\/1CEXp8bmmpgjf2DR5rUb.jpg\",\"disposal-articles\\/May2025\\/VErmQ3ntEE390KaRJrCN.jpg\"]', '8418 GS 01', 'YAMAHA', NULL, NULL, 'KORHOGO', 0, '17/02/2015', 'LBPKE1352F0040942', 'MOTORCYCLE', NULL, NULL, NULL, '1', 'motorcycle-yamaha-8418-gs-01', 1, '2025-05-15 08:48:38', '2025-05-06 12:11:00'),
(41, '2', 'MOTORCYCLE YAMAHA 8417 GS 01', 250000, 'Utilisable', 'Les images peuvent ne pas refléter l\'état réel des articles en vente. Tous les articles sont vendus tels quels. Pas de remboursement, pas d\'échange.\r\nLa possibilité est offerte à toute personne de passer sur les différents sites pour vérifier l\'état des articles dans la période indiquée.', 'disposal-articles/May2025/Leip4FmJ4kciAB5bwhkK.jpg', '[\"disposal-articles\\/May2025\\/vy5wEXWERHJAK3GbCyHA.jpg\",\"disposal-articles\\/May2025\\/XuSDZyYiijl3KNKJrgoj.jpg\",\"disposal-articles\\/May2025\\/vYjXi5YdYFUs0y7F3RbA.jpg\",\"disposal-articles\\/May2025\\/QxKOExma0eURxJNyCQBP.jpg\"]', '8417 GS 01', 'YAMAHA', NULL, NULL, 'KORHOGO', 0, '17/02/2015', 'LBPKE1358F0040945', 'MOTORCYCLE', NULL, NULL, NULL, '1', 'motorcycle-yamaha-8417-gs-01', 1, '2025-05-15 08:48:25', '2025-05-06 12:11:00'),
(42, '2', 'MOTORCYCLE YAMAHA 8424 GS01', 250000, 'Utilisable', 'Les images peuvent ne pas refléter l\'état réel des articles en vente. Tous les articles sont vendus tels quels. Pas de remboursement, pas d\'échange.\r\nLa possibilité est offerte à toute personne de passer sur les différents sites pour vérifier l\'état des articles dans la période indiquée.', 'disposal-articles/May2025/tRSPq8BKLuLuPOF31ZeA.jpg', '[\"disposal-articles\\/May2025\\/NslI8Afa7QnFOc2cM8vP.jpg\",\"disposal-articles\\/May2025\\/y0CDJbBKV8zRCjTP35ej.jpg\",\"disposal-articles\\/May2025\\/jAQh9w2g7rRZIdULxzRc.jpg\",\"disposal-articles\\/May2025\\/kaFs7nPcYmaXAWfZGDUJ.jpg\"]', '8424 GS01', 'YAMAHA', NULL, NULL, 'KORHOGO', 0, '17/02/2015', 'LBPKE1351F0040558', 'MOTORCYCLE', NULL, NULL, NULL, '1', 'motorcycle-yamaha-8424-gs01', 1, '2025-05-15 08:48:13', '2025-05-06 12:11:00'),
(43, '2', 'MOTORCYCLE YAMAHA 4237 JY 01', 250000, 'Utilisable', 'Les images peuvent ne pas refléter l\'état réel des articles en vente. Tous les articles sont vendus tels quels. Pas de remboursement, pas d\'échange.\r\nLa possibilité est offerte à toute personne de passer sur les différents sites pour vérifier l\'état des articles dans la période indiquée.', 'disposal-articles/May2025/m7i9LoGs93PXPSoY1eNk.jpg', NULL, '4237 JY 01', 'YAMAHA', NULL, NULL, 'KORHOGO', 0, '08/10/2020', 'LBPKE1351K0067477', 'MOTORCYCLE', NULL, NULL, NULL, '1', 'motorcycle-yamaha-4237-jy-01', 1, '2025-05-15 08:48:05', '2025-05-06 12:11:00'),
(44, '2', 'MOTORCYCLE YAMAHA 9639JK01', 250000, 'Utilisable', 'Les images peuvent ne pas refléter l\'état réel des articles en vente. Tous les articles sont vendus tels quels. Pas de remboursement, pas d\'échange.\r\nLa possibilité est offerte à toute personne de passer sur les différents sites pour vérifier l\'état des articles dans la période indiquée.', 'disposal-articles/May2025/GGNGVi2xPOHtdnM0hHlD.jpg', '[\"disposal-articles\\/May2025\\/AFrxVreApverjBpRCVnm.jpg\",\"disposal-articles\\/May2025\\/H6OkSqLgZaWG1oqAaWPv.jpg\",\"disposal-articles\\/May2025\\/5uu6vOjoNtmsbxjA2QmW.jpg\",\"disposal-articles\\/May2025\\/pXGDe83OdYbWQHhAmNlG.jpg\"]', '9639JK01', 'YAMAHA', NULL, NULL, 'KORHOGO', 0, '04/01/2019', 'LBPKE1359J0062865', 'MOTORCYCLE', NULL, NULL, NULL, '1', 'motorcycle-yamaha-9639jk01', 1, '2025-05-15 08:47:44', '2025-05-06 12:11:00'),
(45, '2', 'MOTORCYCLE YAMAHA 9640JK01', 250000, 'Utilisable', 'Les images peuvent ne pas refléter l\'état réel des articles en vente. Tous les articles sont vendus tels quels. Pas de remboursement, pas d\'échange.\r\nLa possibilité est offerte à toute personne de passer sur les différents sites pour vérifier l\'état des articles dans la période indiquée.', 'disposal-articles/May2025/C7wSENFeck0Avf47Votw.jpg', '[\"disposal-articles\\/May2025\\/epwm9wcdsGFlhivpkeRI.jpg\",\"disposal-articles\\/May2025\\/iZLVFmLDuDklnGptKQfH.jpg\",\"disposal-articles\\/May2025\\/5Pm15QDAkUmsNcElLlf4.jpg\",\"disposal-articles\\/May2025\\/972FsAZ0Fu6BfEPcQgK4.jpg\"]', '9640JK01', 'YAMAHA', NULL, NULL, 'KORHOGO', 0, '04/01/2019', 'LBPKE1357J0062864', 'MOTORCYCLE', NULL, NULL, NULL, '1', 'motorcycle-yamaha-9640jk01', 0, '2025-05-26 17:46:03', '2025-05-06 12:11:00'),
(46, '2', 'MOTORCYCLE YAMAHA 1840JV01', 250000, 'Utilisable', 'Les images peuvent ne pas refléter l\'état réel des articles en vente. Tous les articles sont vendus tels quels. Pas de remboursement, pas d\'échange.\r\nLa possibilité est offerte à toute personne de passer sur les différents sites pour vérifier l\'état des articles dans la période indiquée.', 'disposal-articles/May2025/0Mz5uQZabVTZF0aqtVEj.jpg', '[\"disposal-articles\\/May2025\\/o2lVUReIzdwzqXCYn0sw.jpg\",\"disposal-articles\\/May2025\\/RyzPh5fGemXy33ZUcCSt.jpg\",\"disposal-articles\\/May2025\\/SphnrPHPewJ9JkkjDA0i.jpg\",\"disposal-articles\\/May2025\\/R6Ivot1DLQKI4tx36qLF.jpg\"]', '1840JV01', 'YAMAHA', NULL, NULL, 'KORHOGO', 0, '2/13/2020', 'LBPKE1351K0066166', 'MOTORCYCLE', NULL, NULL, NULL, '1', 'motorcycle-yamaha-1840jv01', 1, '2025-05-15 08:46:58', '2025-05-06 12:11:00'),
(47, '2', 'MOTORCYCLE HONDA 9394GY01', 250000, 'Utilisable', 'Les images peuvent ne pas refléter l\'état réel des articles en vente. Tous les articles sont vendus tels quels. Pas de remboursement, pas d\'échange.\r\nLa possibilité est offerte à toute personne de passer sur les différents sites pour vérifier l\'état des articles dans la période indiquée.', 'disposal-articles/May2025/1x8qVHZIuwkCPfydqZ84.jpg', NULL, '9394GY01', 'HONDA', NULL, NULL, 'MAN', 0, '15/12/2015', 'LALPCJH5683603513', 'MOTORCYCLE', NULL, NULL, NULL, '1', 'motorcycle-honda-9394gy01', 1, '2025-05-15 09:48:35', '2025-05-06 12:11:00'),
(48, '2', 'MOTORCYCLE HONDA 9396GY01', 250000, 'Utilisable', 'Les images peuvent ne pas refléter l\'état réel des articles en vente. Tous les articles sont vendus tels quels. Pas de remboursement, pas d\'échange.\r\nLa possibilité est offerte à toute personne de passer sur les différents sites pour vérifier l\'état des articles dans la période indiquée.', 'disposal-articles/May2025/fvqlMd1b3sO6XfL8ysrx.jpg', NULL, '9396GY01', 'HONDA', NULL, NULL, 'MAN', 0, '15/12/2015', 'LALPCJH5883603531', 'MOTORCYCLE', NULL, NULL, NULL, '1', 'motorcycle-honda-9396gy01', 1, '2025-05-15 09:50:02', '2025-05-06 12:11:00'),
(49, '2', 'MOTORCYCLE HONDA 9395GY01', 250000, 'Utilisable', 'Les images peuvent ne pas refléter l\'état réel des articles en vente. Tous les articles sont vendus tels quels. Pas de remboursement, pas d\'échange.\r\nLa possibilité est offerte à toute personne de passer sur les différents sites pour vérifier l\'état des articles dans la période indiquée.', 'disposal-articles/May2025/JJkKZL90qg3jG4xfFwZa.jpg', NULL, '9395GY01', 'HONDA', NULL, NULL, 'MAN', 0, '15/12/2015', 'LALPCJH5383603579', 'MOTORCYCLE', NULL, NULL, NULL, '1', 'motorcycle-honda-9395gy01', 1, '2025-05-15 09:50:48', '2025-05-06 12:11:00'),
(50, '2', 'MOTORCYCLE HONDA 9393GY01', 250000, 'Utilisable', 'Les images peuvent ne pas refléter l\'état réel des articles en vente. Tous les articles sont vendus tels quels. Pas de remboursement, pas d\'échange.\r\nLa possibilité est offerte à toute personne de passer sur les différents sites pour vérifier l\'état des articles dans la période indiquée.', 'disposal-articles/May2025/lDFgeG9pG9oITtf5PS4z.jpg', NULL, '9393GY01', 'HONDA', NULL, NULL, 'MAN', 0, '15/12/2015', 'LALPCJH5283603573', 'MOTORCYCLE', NULL, NULL, NULL, '1', 'motorcycle-honda-9393gy01', 1, '2025-05-15 09:49:23', '2025-05-06 12:11:00'),
(51, '2', 'MOTORCYCLE ZONGSHEN 7984 HC01', 250000, 'Utilisable', 'Les images peuvent ne pas refléter l\'état réel des articles en vente. Tous les articles sont vendus tels quels. Pas de remboursement, pas d\'échange.\r\nLa possibilité est offerte à toute personne de passer sur les différents sites pour vérifier l\'état des articles dans la période indiquée.', '', NULL, '7984 HC01', 'ZONGSHEN', NULL, NULL, 'MAN', 0, '24/06/2016', 'LZSJCJL05C5301852', 'MOTORCYCLE', NULL, NULL, NULL, '1', 'motorcycle-zongshen-7984-hc01', 1, '2025-05-15 08:57:03', '2025-05-06 12:11:00'),
(52, '2', 'MOTORCYCLE ZONGSHEN 7969HC01', 250000, 'Utilisable', 'Les images peuvent ne pas refléter l\'état réel des articles en vente. Tous les articles sont vendus tels quels. Pas de remboursement, pas d\'échange.\r\nLa possibilité est offerte à toute personne de passer sur les différents sites pour vérifier l\'état des articles dans la période indiquée.', 'disposal-articles/May2025/stCs7jxcgzlzavVLv8iq.jpg', NULL, '7969HC01', 'ZONGSHEN', NULL, NULL, 'MAN', 0, '24/06/2016', 'LZSJCJL09D5200623', 'MOTORCYCLE', NULL, NULL, NULL, '1', 'motorcycle-zongshen-7969hc01', 1, '2025-05-15 09:54:03', '2025-05-06 12:11:00'),
(53, '2', 'MOTORCYCLE YAMAHA 3873JE01', 250000, 'Utilisable', 'Les images peuvent ne pas refléter l\'état réel des articles en vente. Tous les articles sont vendus tels quels. Pas de remboursement, pas d\'échange.\r\nLa possibilité est offerte à toute personne de passer sur les différents sites pour vérifier l\'état des articles dans la période indiquée.', 'disposal-articles/May2025/PnrYEMZRqMs9SMrwk8RL.jpg', '[\"disposal-articles\\/May2025\\/RI1VwbgbkTm6cNjZtwc0.jpg\",\"disposal-articles\\/May2025\\/tcP8upCAUDMgqDdxRORv.jpg\",\"disposal-articles\\/May2025\\/DJR2DbPfdm81stR2K2zh.jpg\",\"disposal-articles\\/May2025\\/bUrycmM5HbrfWeDXRPZF.jpg\"]', '3873JE01', 'YAMAHA', NULL, NULL, 'MAN', 0, '09/03/2018', 'LBPKE1356J0059955', 'MOTORCYCLE', NULL, NULL, NULL, '1', 'motorcycle-yamaha-3873je01', 1, '2025-05-15 08:46:37', '2025-05-06 12:11:00'),
(54, '2', 'MOTORCYCLE YAMAHA 3871JE01', 250000, 'Utilisable', 'Les images peuvent ne pas refléter l\'état réel des articles en vente. Tous les articles sont vendus tels quels. Pas de remboursement, pas d\'échange.\r\nLa possibilité est offerte à toute personne de passer sur les différents sites pour vérifier l\'état des articles dans la période indiquée.', 'disposal-articles/May2025/ZIVpKu08ByhUmwqOtF2s.jpg', '[\"disposal-articles\\/May2025\\/3kFsaD5N3Hr5ul4PyHBa.jpg\",\"disposal-articles\\/May2025\\/4gDBjHbnWw3ImrGwmWVs.jpg\",\"disposal-articles\\/May2025\\/KQtWjBfxrTEe3LtSWr0F.jpg\",\"disposal-articles\\/May2025\\/UVkLSXMt8Qt2ioPUn8yQ.jpg\"]', '3871JE01', 'YAMAHA', NULL, NULL, 'MAN', 0, '09/03/2018', 'LBPKE1356J0059941', 'MOTORCYCLE', NULL, NULL, NULL, '1', 'motorcycle-yamaha-3871je01', 1, '2025-05-15 08:46:25', '2025-05-06 12:11:00'),
(55, '2', 'MOTORCYCLE YAMAHA 3881JE01', 250000, 'Utilisable', 'Les images peuvent ne pas refléter l\'état réel des articles en vente. Tous les articles sont vendus tels quels. Pas de remboursement, pas d\'échange.\r\nLa possibilité est offerte à toute personne de passer sur les différents sites pour vérifier l\'état des articles dans la période indiquée.', 'disposal-articles/May2025/ua1fAnnKSxpD8RBGnk4g.jpg', '[\"disposal-articles\\/May2025\\/7eTsjVCUz0VOAwcMLn91.jpg\",\"disposal-articles\\/May2025\\/7FExLwsbybYuYzfQsRbz.jpg\",\"disposal-articles\\/May2025\\/aMbZgatcWLqfl3jiYP98.jpg\",\"disposal-articles\\/May2025\\/KKyxN4cCwXtsek1talz3.jpg\"]', '3881JE01', 'YAMAHA', NULL, NULL, 'MAN', 0, '09/03/2018', 'LBPKE1359J0059349', 'MOTORCYCLE', NULL, NULL, NULL, '1', 'motorcycle-yamaha-3881je01', 1, '2025-05-15 08:46:14', '2025-05-06 12:11:00'),
(56, '2', 'MOTORCYCLE YAMAHA 3875JE01', 250000, 'Utilisable', 'Les images peuvent ne pas refléter l\'état réel des articles en vente. Tous les articles sont vendus tels quels. Pas de remboursement, pas d\'échange.\r\nLa possibilité est offerte à toute personne de passer sur les différents sites pour vérifier l\'état des articles dans la période indiquée.', 'disposal-articles/May2025/R6kGUpnNPZnqsqsjUtZ6.jpg', '[\"disposal-articles\\/May2025\\/Bn4eGeP6cSQAKrkdiBJD.jpg\",\"disposal-articles\\/May2025\\/ThD9lzt4CpUS823QLUMJ.jpg\",\"disposal-articles\\/May2025\\/iBFm8TaCO75EXZqxt1Vb.jpg\",\"disposal-articles\\/May2025\\/zQra3I4wD3wHc0ExtqE9.jpg\"]', '3875JE01', 'YAMAHA', NULL, NULL, 'MAN', 0, '09/03/2018', 'LBPKE1359J0060002', 'MOTORCYCLE', NULL, NULL, NULL, '1', 'motorcycle-yamaha-3875je01', 1, '2025-05-16 09:15:47', '2025-05-06 12:11:00'),
(57, '2', 'MOTORCYCLE YAMAHA 3888JE01', 250000, 'Utilisable', 'Les images peuvent ne pas refléter l\'état réel des articles en vente. Tous les articles sont vendus tels quels. Pas de remboursement, pas d\'échange.\r\nLa possibilité est offerte à toute personne de passer sur les différents sites pour vérifier l\'état des articles dans la période indiquée.', 'disposal-articles/May2025/ZwGQhBEQuE4xjSaroA4f.jpg', '[\"disposal-articles\\/May2025\\/c2TDtmIFR2QgARLyvEny.jpg\",\"disposal-articles\\/May2025\\/0EweUneU6vga88iLXc9A.jpg\",\"disposal-articles\\/May2025\\/WkD3asuM304byC1LQ9N1.jpg\",\"disposal-articles\\/May2025\\/qCD0vbjIoloGoxApxmGH.jpg\"]', '3888JE01', 'YAMAHA', NULL, NULL, 'MAN', 0, '09/03/2018', 'LBPKE135XJ0059988', 'MOTORCYCLE', NULL, NULL, NULL, '1', 'motorcycle-yamaha-3888je01', 1, '2025-05-15 08:45:42', '2025-05-06 12:11:00'),
(58, '3', 'Lenovo X270 104064', 32200, 'Reparable', 'Les images peuvent ne pas refléter l\'état réel des articles en vente. Tous les articles sont vendus tels quels. Pas de remboursement, pas d\'échange.\r\nLa possibilité est offerte à toute personne de passer sur les différents sites pour vérifier l\'état des articles dans la période indiquée.', 'disposal-articles/May2025/4eO8DvkNffc2vwl3IG1n.jpg', '[\"disposal-articles\\/May2025\\/JfbhdDlzgel7vhVX0y4J.jpg\",\"disposal-articles\\/May2025\\/gChnAS3H9vpQC4E6XQxE.jpg\",\"disposal-articles\\/May2025\\/XfKJQaXx0ZxJHC5Pk8PK.jpg\",\"disposal-articles\\/May2025\\/m1P8gPCFa0F8msexmRs7.jpg\",\"disposal-articles\\/May2025\\/dTUThvYuSx3HF5Pxygk8.jpg\"]', NULL, 'Lenovo', 'X270', NULL, 'ABIDJAN', 0, '2017-11-09 00:00:00', NULL, 'LAPTOP', '104064', 0, 500, '1', 'lenovo-x270-104064', 1, '2025-05-19 10:35:57', '2025-05-06 12:11:00'),
(59, '3', 'Lenovo X270 104046', 32150, 'Reparable', 'Les images peuvent ne pas refléter l\'état réel des articles en vente. Tous les articles sont vendus tels quels. Pas de remboursement, pas d\'échange.\r\nLa possibilité est offerte à toute personne de passer sur les différents sites pour vérifier l\'état des articles dans la période indiquée.', 'disposal-articles/May2025/eJSVyiHeeHvb8IXIIbBs.jpg', '[\"disposal-articles\\/May2025\\/4HxhYlwzTYRjI2fp0tWt.jpg\",\"disposal-articles\\/May2025\\/vBH1mY1mZM9P66okZTsw.jpg\",\"disposal-articles\\/May2025\\/7aB9h2rgCkkjmoyEfYWp.jpg\",\"disposal-articles\\/May2025\\/W4MHwaCobRhyFhViNmGL.jpg\",\"disposal-articles\\/May2025\\/rJR4o7oe20kX6AqsQRYU.jpg\"]', NULL, 'Lenovo', 'X270', NULL, 'ABIDJAN', 0, '2017-11-09 00:00:00', NULL, 'LAPTOP', '104046', 8, 256, '1', 'lenovo-x270-104046', 1, '2025-05-19 10:35:36', '2025-05-06 12:11:00'),
(60, '3', 'Lenovo X270 104289', 31250, 'Reparable', 'Les images peuvent ne pas refléter l\'état réel des articles en vente. Tous les articles sont vendus tels quels. Pas de remboursement, pas d\'échange.\r\nLa possibilité est offerte à toute personne de passer sur les différents sites pour vérifier l\'état des articles dans la période indiquée.', 'disposal-articles/May2025/aUt4BdOXOnKmgrJc6CRr.jpg', '[\"disposal-articles\\/May2025\\/dhqwZe7yZsqg46K9orZs.jpg\",\"disposal-articles\\/May2025\\/7X75dYytUqQRTZoD9vW0.jpg\",\"disposal-articles\\/May2025\\/T4LGf9e7vycV7HcAbfqW.jpg\",\"disposal-articles\\/May2025\\/Vk3tHM5X9rnftudkmjfB.jpg\",\"disposal-articles\\/May2025\\/0zzhpiBX7zayFEuP6fzJ.jpg\"]', NULL, 'Lenovo', 'X270', NULL, 'ABIDJAN', 0, '2018-02-14 00:00:00', NULL, 'LAPTOP', '104289', 8, 256, '1', 'lenovo-x270-104289', 1, '2025-05-19 10:35:07', '2025-05-06 12:11:00'),
(61, '3', 'Lenovo L480 151928', 36500, 'Reparable', 'Les images peuvent ne pas refléter l\'état réel des articles en vente. Tous les articles sont vendus tels quels. Pas de remboursement, pas d\'échange.\r\nLa possibilité est offerte à toute personne de passer sur les différents sites pour vérifier l\'état des articles dans la période indiquée.', 'disposal-articles/May2025/gZllAcRNPfkPnxpnyd0V.jpg', '[\"disposal-articles\\/May2025\\/bHflAeP1CnePPWpf3owT.jpg\",\"disposal-articles\\/May2025\\/feWRNGDebdc2wcYfNiO1.jpg\",\"disposal-articles\\/May2025\\/Y8DrybrrslSM38aXnEGH.jpg\",\"disposal-articles\\/May2025\\/mV6UZA75ynyqOllkWsge.jpg\"]', NULL, 'Lenovo', 'L480', NULL, 'ABIDJAN', 0, '2019-02-28 00:00:00', NULL, 'LAPTOP', '151928', 8, 256, '1', 'lenovo-l480-151928', 1, '2025-05-19 10:34:49', '2025-05-06 12:11:00'),
(62, '3', 'Lenovo X280 152131', 42500, 'Reparable', 'Les images peuvent ne pas refléter l\'état réel des articles en vente. Tous les articles sont vendus tels quels. Pas de remboursement, pas d\'échange.\r\nLa possibilité est offerte à toute personne de passer sur les différents sites pour vérifier l\'état des articles dans la période indiquée.', 'disposal-articles/May2025/eQlKPZFRbEAkpHPmf1Yt.jpg', '[\"disposal-articles\\/May2025\\/MfawecSkAvjo45LZMhF2.jpg\",\"disposal-articles\\/May2025\\/xCFdMTux8dY9jyhxTuG1.jpg\",\"disposal-articles\\/May2025\\/THNkm0lSbZPEkDdhAfSP.jpg\",\"disposal-articles\\/May2025\\/454wXxILXa3B748ZGqkC.jpg\"]', NULL, 'Lenovo', 'X280', NULL, 'ABIDJAN', 0, '2019-06-25 00:00:00', NULL, 'LAPTOP', '152131', 8, 256, '1', 'lenovo-x280-152131', 1, '2025-05-19 10:37:02', '2025-05-06 12:11:00'),
(63, '3', 'Lenovo L480 152233', 34000, 'Reparable', 'Les images peuvent ne pas refléter l\'état réel des articles en vente. Tous les articles sont vendus tels quels. Pas de remboursement, pas d\'échange.\r\nLa possibilité est offerte à toute personne de passer sur les différents sites pour vérifier l\'état des articles dans la période indiquée.', 'disposal-articles/May2025/v5L8NTP9cDUGCPnKOQAK.jpg', '[\"disposal-articles\\/May2025\\/RQLyjCvhNF1IVZVfSuXt.jpg\",\"disposal-articles\\/May2025\\/naN6ShZJgMsMLq64FZmb.jpg\",\"disposal-articles\\/May2025\\/VTyS3VaNEE0QCA8TiFoF.jpg\",\"disposal-articles\\/May2025\\/nc6mg9qYTgL3nA9p0XMs.jpg\"]', NULL, 'Lenovo', 'L480', NULL, 'ABIDJAN', 0, '2019-05-09 00:00:00', NULL, 'LAPTOP', '152233', 8, 256, '1', 'lenovo-l480-152233', 1, '2025-05-19 10:36:46', '2025-05-06 12:11:00'),
(64, '3', 'Lenovo X270 104047', 32150, 'Reparable', 'Les images peuvent ne pas refléter l\'état réel des articles en vente. Tous les articles sont vendus tels quels. Pas de remboursement, pas d\'échange.\r\nLa possibilité est offerte à toute personne de passer sur les différents sites pour vérifier l\'état des articles dans la période indiquée.', 'disposal-articles/May2025/ZOUM1b25E8Ezq3HMeT72.jpg', '[\"disposal-articles\\/May2025\\/qH6h2REoCCLRT677koBU.jpg\",\"disposal-articles\\/May2025\\/y6s5IiCiNIsy75oKgjMl.jpg\",\"disposal-articles\\/May2025\\/2sSCjM1hL55qwTbdTeLJ.jpg\",\"disposal-articles\\/May2025\\/Twomf13xJFjE9fRbmIR4.jpg\",\"disposal-articles\\/May2025\\/2Qyc8xxbDim7J6ZA2YEC.jpg\"]', NULL, 'Lenovo', 'X270', NULL, 'ABIDJAN', 0, '2017-11-09 00:00:00', NULL, 'LAPTOP', '104047', 8, 256, '1', 'lenovo-x270-104047', 1, '2025-05-19 10:36:37', '2025-05-06 12:11:00'),
(65, '3', 'Lenovo X270 104056', 32150, 'Reparable', 'Les images peuvent ne pas refléter l\'état réel des articles en vente. Tous les articles sont vendus tels quels. Pas de remboursement, pas d\'échange.\r\nLa possibilité est offerte à toute personne de passer sur les différents sites pour vérifier l\'état des articles dans la période indiquée.', 'disposal-articles/May2025/5Ky7OreYCCyrEgHNg3i4.jpg', '[\"disposal-articles\\/May2025\\/hhofcjd9OA2ZAC3tpiH0.jpg\",\"disposal-articles\\/May2025\\/nPDgsxQmN9JeS2MuUhb9.jpg\",\"disposal-articles\\/May2025\\/EgTIM2vaL7eJWc9ICkR7.jpg\",\"disposal-articles\\/May2025\\/ly3prMp2YN9KaLOIsLdm.jpg\",\"disposal-articles\\/May2025\\/2ypV7sI0pcoyeKHR9zsE.jpg\"]', NULL, 'Lenovo', 'X270', NULL, 'ABIDJAN', 0, '2017-11-09 00:00:00', NULL, 'LAPTOP', '104056', 8, 256, '1', 'lenovo-x270-104056', 1, '2025-05-19 10:36:31', '2025-05-06 12:11:00');
INSERT INTO `disposal_articles` (`id`, `disposal_lots_id`, `nom`, `prix`, `condition`, `description`, `image`, `images`, `immatriculation`, `marque`, `model`, `numero_chassis`, `emplacement`, `montant_douane`, `date_acquisition`, `numero_serie`, `type_equipement`, `numero_actif`, `ram_go`, `hdd_go`, `quantite`, `slug`, `etat`, `updated_at`, `created_at`) VALUES
(66, '3', 'Lenovo X270 104052', 32150, 'Reparable', 'Les images peuvent ne pas refléter l\'état réel des articles en vente. Tous les articles sont vendus tels quels. Pas de remboursement, pas d\'échange.\r\nLa possibilité est offerte à toute personne de passer sur les différents sites pour vérifier l\'état des articles dans la période indiquée.', 'disposal-articles/May2025/ojqP1h7kwa6OTxGBvzP7.jpg', '[\"disposal-articles\\/May2025\\/X5nrRLPeYBBNlWiASUAB.jpg\",\"disposal-articles\\/May2025\\/w7yNTFODEKRDWznA1kMw.jpg\",\"disposal-articles\\/May2025\\/LVTIY6LpAm3fKZ7SDvJA.jpg\",\"disposal-articles\\/May2025\\/lc100Psme5YYidNe3eIK.jpg\",\"disposal-articles\\/May2025\\/Cwev62DkOIRwF1ZdJ2f9.jpg\"]', NULL, 'Lenovo', 'X270', NULL, 'ABIDJAN', 0, '2017-11-09 00:00:00', NULL, 'LAPTOP', '104052', 8, 256, '1', 'lenovo-x270-104052', 1, '2025-05-19 10:38:11', '2025-05-06 12:11:00'),
(67, '3', 'Lenovo X270 104061', 32150, 'Reparable', 'Les images peuvent ne pas refléter l\'état réel des articles en vente. Tous les articles sont vendus tels quels. Pas de remboursement, pas d\'échange.\r\nLa possibilité est offerte à toute personne de passer sur les différents sites pour vérifier l\'état des articles dans la période indiquée.', 'disposal-articles/May2025/GMKLKTpBW3nmxhnWVHoa.jpg', '[\"disposal-articles\\/May2025\\/g33pxztU4FG18HtE5Owi.jpg\",\"disposal-articles\\/May2025\\/WQpYhO1c6Npej5W7PIw2.jpg\",\"disposal-articles\\/May2025\\/65wlIugZ7btGu7IFR4FI.jpg\",\"disposal-articles\\/May2025\\/3mUXkvKbevjH2dFp9fYm.jpg\",\"disposal-articles\\/May2025\\/V0WAuzpdGIcQBg8ooQG7.jpg\"]', NULL, 'Lenovo', 'X270', NULL, 'ABIDJAN', 0, '2017-11-09 00:00:00', NULL, 'LAPTOP', '104061', 8, 256, '1', 'lenovo-x270-104061', 1, '2025-05-19 10:38:03', '2025-05-06 12:11:00'),
(68, '3', 'Lenovo L480 151575', 32000, 'Reparable', 'Les images peuvent ne pas refléter l\'état réel des articles en vente. Tous les articles sont vendus tels quels. Pas de remboursement, pas d\'échange.\r\nLa possibilité est offerte à toute personne de passer sur les différents sites pour vérifier l\'état des articles dans la période indiquée.', 'disposal-articles/May2025/HO8OH5BG73QUJSbfdjZ7.jpg', '[\"disposal-articles\\/May2025\\/g9RHrVdOF5GWSEPsN1dx.jpg\",\"disposal-articles\\/May2025\\/ypFI3hbNUYr00ixRZM8U.jpg\",\"disposal-articles\\/May2025\\/aXO1YpVuGBQeTAHFZdPu.jpg\",\"disposal-articles\\/May2025\\/3nEfcBVhq4qzKKDsV8ci.jpg\"]', NULL, 'Lenovo', 'L480', NULL, 'ABIDJAN', 0, '2018-08-08 00:00:00', NULL, 'LAPTOP', '151575', 8, 500, '1', 'lenovo-l480-151575', 1, '2025-05-19 10:37:56', '2025-05-06 12:11:00'),
(69, '3', 'Lenovo X390 1491610', 27300, 'Reparable', 'Les images peuvent ne pas refléter l\'état réel des articles en vente. Tous les articles sont vendus tels quels. Pas de remboursement, pas d\'échange.\r\nLa possibilité est offerte à toute personne de passer sur les différents sites pour vérifier l\'état des articles dans la période indiquée.', 'disposal-articles/May2025/js04sorTf5oYhn4rgoIc.jpg', '[\"disposal-articles\\/May2025\\/FI9btIJc7AUuj3D1o1bZ.jpg\",\"disposal-articles\\/May2025\\/o86HtVjNWLPaKbDNq7oq.jpg\",\"disposal-articles\\/May2025\\/iKgrH9RRh71SReskKt0r.jpg\"]', NULL, 'Lenovo', 'X390', NULL, 'ABIDJAN', 0, '2020-02-21 00:00:00', NULL, 'LAPTOP', '1491610', 8, 256, '1', 'lenovo-x390-1491610', 1, '2025-05-13 11:20:01', '2025-05-06 12:11:00'),
(70, '3', 'Lenovo X390 1491825', 27300, 'Reparable', 'Les images peuvent ne pas refléter l\'état réel des articles en vente. Tous les articles sont vendus tels quels. Pas de remboursement, pas d\'échange.\r\nLa possibilité est offerte à toute personne de passer sur les différents sites pour vérifier l\'état des articles dans la période indiquée.', 'disposal-articles/May2025/dn6JemplPgxOWM54vbUy.jpg', '[\"disposal-articles\\/May2025\\/ok6AWIQEYFtuamIrlp4O.jpg\",\"disposal-articles\\/May2025\\/yb5vMslfqxLqTzDWQUyG.jpg\",\"disposal-articles\\/May2025\\/sH6pNpDx0bUWO1xstzED.jpg\"]', NULL, 'Lenovo', 'X390', NULL, 'ABIDJAN', 0, '2020-02-21 00:00:00', NULL, 'LAPTOP', '1491825', 8, 256, '1', 'lenovo-x390-1491825', 1, '2025-05-19 10:39:01', '2025-05-06 12:11:00'),
(71, '3', 'Lenovo X390 1491839', 27300, 'Reparable', 'Les images peuvent ne pas refléter l\'état réel des articles en vente. Tous les articles sont vendus tels quels. Pas de remboursement, pas d\'échange.\r\nLa possibilité est offerte à toute personne de passer sur les différents sites pour vérifier l\'état des articles dans la période indiquée.', 'disposal-articles/May2025/Bq9qRNueCtJ61HJ0fElY.jpg', '[\"disposal-articles\\/May2025\\/Pgwg5DUT3UEfvBZ3raXM.jpg\",\"disposal-articles\\/May2025\\/iMSJfxMjoWO1mypZvajA.jpg\",\"disposal-articles\\/May2025\\/ELFk1uiksL0XbgDnKqQj.jpg\"]', NULL, 'Lenovo', 'X390', NULL, 'ABIDJAN', 0, '2020-02-21 00:00:00', NULL, 'LAPTOP', '1491839', 8, 256, '1', 'lenovo-x390-1491839', 1, '2025-05-19 10:38:55', '2025-05-06 12:11:00'),
(72, '3', 'Lenovo X390 1491782', 27300, 'Reparable', 'Les images peuvent ne pas refléter l\'état réel des articles en vente. Tous les articles sont vendus tels quels. Pas de remboursement, pas d\'échange.\r\nLa possibilité est offerte à toute personne de passer sur les différents sites pour vérifier l\'état des articles dans la période indiquée.', 'disposal-articles/May2025/83DxepsVU2QhujAyIPaU.jpg', '[\"disposal-articles\\/May2025\\/g72b2vGgUY4Ff289Wftj.jpg\",\"disposal-articles\\/May2025\\/h8xgjm0qyXrKh25nZlQ9.jpg\",\"disposal-articles\\/May2025\\/YpeXUZlMP2TgyFaCsJFf.jpg\"]', NULL, 'Lenovo', 'X390', NULL, 'ABIDJAN', 0, '2020-02-21 00:00:00', NULL, 'LAPTOP', '1491782', 8, 256, '1', 'lenovo-x390-1491782', 1, '2025-05-19 10:38:46', '2025-05-06 12:11:00'),
(73, '3', 'Lenovo L490 1491823', 23700, 'Reparable', 'Les images peuvent ne pas refléter l\'état réel des articles en vente. Tous les articles sont vendus tels quels. Pas de remboursement, pas d\'échange.\r\nLa possibilité est offerte à toute personne de passer sur les différents sites pour vérifier l\'état des articles dans la période indiquée.', 'disposal-articles/May2025/GXtE23lrkN24j2FZkS7u.jpg', '[\"disposal-articles\\/May2025\\/Op2qrtzhaZozwqk82fFK.jpg\",\"disposal-articles\\/May2025\\/avvNNT0pzxxxs8sby3C8.jpg\",\"disposal-articles\\/May2025\\/InA4LPXEg71lQ0TUvwWw.jpg\",\"disposal-articles\\/May2025\\/3wtfOEvwX5MHwwGQpccp.jpg\"]', NULL, 'Lenovo', 'L490', NULL, 'ABIDJAN', 0, '2/21/2020', NULL, 'LAPTOP', '1491823', 8, 256, '1', 'lenovo-l490-1491823', 1, '2025-05-19 10:38:39', '2025-05-06 12:11:00'),
(74, '3', 'Lenovo L490 1491701', 23700, 'Reparable', 'Les images peuvent ne pas refléter l\'état réel des articles en vente. Tous les articles sont vendus tels quels. Pas de remboursement, pas d\'échange.\r\nLa possibilité est offerte à toute personne de passer sur les différents sites pour vérifier l\'état des articles dans la période indiquée.', 'disposal-articles/May2025/hx0KxKlStLlueMG32ADd.jpg', '[\"disposal-articles\\/May2025\\/Ui15Mm6yKa2R1EpN6ePL.jpg\",\"disposal-articles\\/May2025\\/ridozL5xciuENGw8nnZR.jpg\",\"disposal-articles\\/May2025\\/1nzUhyO13LQMwQFrjwtZ.jpg\",\"disposal-articles\\/May2025\\/mTMnHbIjgMcJxEIHFUML.jpg\"]', NULL, 'Lenovo', 'L490', NULL, 'ABIDJAN', 0, '2/21/2020', NULL, 'LAPTOP', '1491701', 8, 256, '1', 'lenovo-l490-1491701', 1, '2025-05-19 10:40:03', '2025-05-06 12:11:00'),
(75, '3', 'Lenovo L490 152429', 42200, 'Reparable', 'Les images peuvent ne pas refléter l\'état réel des articles en vente. Tous les articles sont vendus tels quels. Pas de remboursement, pas d\'échange.\r\nLa possibilité est offerte à toute personne de passer sur les différents sites pour vérifier l\'état des articles dans la période indiquée.', 'disposal-articles/May2025/8CNsHU8ysyP06muvhzuQ.jpg', '[\"disposal-articles\\/May2025\\/dzAVWMoxRerxhbiSSzFx.jpg\",\"disposal-articles\\/May2025\\/ZV5n8e2Jqsn4X8p5K7rs.jpg\",\"disposal-articles\\/May2025\\/g0ISQV5ZseYmMIf5slyv.jpg\",\"disposal-articles\\/May2025\\/vrfjvXPOggsfsvvsU6e7.jpg\"]', NULL, 'Lenovo', 'L490', NULL, 'MAN', 0, '5/29/2020', NULL, 'LAPTOP', '152429', 8, 256, '1', 'lenovo-l490-152429', 1, '2025-05-19 10:39:54', '2025-05-06 12:11:00'),
(76, '3', 'Lenovo X270 104586', 33000, 'Reparable', 'Les images peuvent ne pas refléter l\'état réel des articles en vente. Tous les articles sont vendus tels quels. Pas de remboursement, pas d\'échange.\r\nLa possibilité est offerte à toute personne de passer sur les différents sites pour vérifier l\'état des articles dans la période indiquée.', 'disposal-articles/May2025/lDZ3XiodHsdrxESqTIke.jpg', '[\"disposal-articles\\/May2025\\/mN1BWftWnZzzE0kUKlTR.jpg\",\"disposal-articles\\/May2025\\/0JF8TUj14JGrm3CfDajg.jpg\",\"disposal-articles\\/May2025\\/cv4u9OfFL5PkBwXNcStM.jpg\",\"disposal-articles\\/May2025\\/U4a4IE1jRwVsUdNgeBjl.jpg\",\"disposal-articles\\/May2025\\/UKYx9Yd15YNzJkzy4ayz.jpg\"]', NULL, 'Lenovo', 'X270', NULL, 'MAN', 0, '2018-05-28 00:00:00', NULL, 'LAPTOP', '104586', 8, 500, '1', 'lenovo-x270-104586', 1, '2025-05-19 10:39:48', '2025-05-06 12:11:00'),
(77, '3', 'Lenovo X390 1491830', 27300, 'Reparable', 'Les images peuvent ne pas refléter l\'état réel des articles en vente. Tous les articles sont vendus tels quels. Pas de remboursement, pas d\'échange.\r\nLa possibilité est offerte à toute personne de passer sur les différents sites pour vérifier l\'état des articles dans la période indiquée.', 'disposal-articles/May2025/jrOi4nIM6Mh9RgLWpa6I.jpg', '[\"disposal-articles\\/May2025\\/zvJ8OGqxduWPlfrhjYRS.jpg\",\"disposal-articles\\/May2025\\/43bMOal4gS3RTUsUdQrb.jpg\",\"disposal-articles\\/May2025\\/FTT9Ciui3w4IvOIXeElv.jpg\"]', NULL, 'Lenovo', 'X390', NULL, 'MAN', 0, '2020-02-21 00:00:00', NULL, 'LAPTOP', '1491830', 8, 256, '1', 'lenovo-x390-1491830', 1, '2025-05-19 10:39:41', '2025-05-06 12:11:00'),
(78, '3', 'Lenovo X390 1491779', 27300, 'Reparable', 'Les images peuvent ne pas refléter l\'état réel des articles en vente. Tous les articles sont vendus tels quels. Pas de remboursement, pas d\'échange.\r\nLa possibilité est offerte à toute personne de passer sur les différents sites pour vérifier l\'état des articles dans la période indiquée.', 'disposal-articles/May2025/YUcNtxR454sy87ERtmaj.jpg', '[\"disposal-articles\\/May2025\\/iUUd9ntJMGLHD1gquWiC.jpg\",\"disposal-articles\\/May2025\\/k5Jct1sN7qmDMmWFW7QB.jpg\",\"disposal-articles\\/May2025\\/kGLC2BUAjVOoIGHjph0O.jpg\"]', NULL, 'Lenovo', 'X390', NULL, 'MAN', 0, '2020-02-21 00:00:00', NULL, 'LAPTOP', '1491779', 8, 256, '1', 'lenovo-x390-1491779', 1, '2025-05-19 10:41:03', '2025-05-06 12:11:00'),
(79, '3', 'Lenovo X390 1491809', 27300, 'Reparable', 'Les images peuvent ne pas refléter l\'état réel des articles en vente. Tous les articles sont vendus tels quels. Pas de remboursement, pas d\'échange.\r\nLa possibilité est offerte à toute personne de passer sur les différents sites pour vérifier l\'état des articles dans la période indiquée.', 'disposal-articles/May2025/OvaodmLcgNgz2CGbxQOY.jpg', '[\"disposal-articles\\/May2025\\/0zRwo3fCUSTBln3iek07.jpg\",\"disposal-articles\\/May2025\\/imwdrklc3nR2TG7dUPyV.jpg\",\"disposal-articles\\/May2025\\/M7XE2jcYsGxDyYsMVLKW.jpg\"]', NULL, 'Lenovo', 'X390', NULL, 'MAN', 0, '2020-02-21 00:00:00', NULL, 'LAPTOP', '1491809', 8, 256, '1', 'lenovo-x390-1491809', 1, '2025-05-19 10:40:51', '2025-05-06 12:11:00'),
(80, '3', 'Lenovo L490 1491759', 23700, 'Reparable', 'Les images peuvent ne pas refléter l\'état réel des articles en vente. Tous les articles sont vendus tels quels. Pas de remboursement, pas d\'échange.\r\nLa possibilité est offerte à toute personne de passer sur les différents sites pour vérifier l\'état des articles dans la période indiquée.', 'disposal-articles/May2025/tP0YcvxqMSkvqnXJQ72h.jpg', '[\"disposal-articles\\/May2025\\/UqN5IG0OyoYfUoewoOWO.jpg\",\"disposal-articles\\/May2025\\/fpxWa47gajyu3Y2puFUv.jpg\",\"disposal-articles\\/May2025\\/ePYBRica3VWEPiyj8Hj7.jpg\",\"disposal-articles\\/May2025\\/JOSsDU3HbaTHWkLnCq54.jpg\"]', NULL, 'Lenovo', 'L490', NULL, 'MAN', 0, '2/21/2020', NULL, 'LAPTOP', '1491759', 8, 256, '1', 'lenovo-l490-1491759', 1, '2025-05-19 10:40:41', '2025-05-06 12:11:00'),
(81, '3', 'Lenovo L490 1491769', 23700, 'Reparable', 'Les images peuvent ne pas refléter l\'état réel des articles en vente. Tous les articles sont vendus tels quels. Pas de remboursement, pas d\'échange.\r\nLa possibilité est offerte à toute personne de passer sur les différents sites pour vérifier l\'état des articles dans la période indiquée.', 'disposal-articles/May2025/XFGxKEdL7bUkz1dCaaXs.jpg', '[\"disposal-articles\\/May2025\\/IMBXxJOZhNr3hev7FGKe.jpg\",\"disposal-articles\\/May2025\\/BahlIsVuvfHZ8qPKBFpH.jpg\",\"disposal-articles\\/May2025\\/BRgJf9KjfC35Umzdd6oF.jpg\",\"disposal-articles\\/May2025\\/YoAY4kuH3ePNWnNxtVnK.jpg\"]', NULL, 'Lenovo', 'L490', NULL, 'MAN', 0, '2/21/2020', NULL, 'LAPTOP', '1491769', 8, 256, '1', 'lenovo-l490-1491769', 1, '2025-05-19 10:40:35', '2025-05-06 12:11:00'),
(82, '3', 'Lenovo L490 1491754', 23700, 'Reparable', 'Les images peuvent ne pas refléter l\'état réel des articles en vente. Tous les articles sont vendus tels quels. Pas de remboursement, pas d\'échange.\r\nLa possibilité est offerte à toute personne de passer sur les différents sites pour vérifier l\'état des articles dans la période indiquée.', 'disposal-articles/May2025/uvkMjLHWvXVH5nqC71fZ.jpg', '[\"disposal-articles\\/May2025\\/u6u5Ziz4xJmV1mN4RGEL.jpg\",\"disposal-articles\\/May2025\\/AoAruzP76UxEFJJyMsUs.jpg\",\"disposal-articles\\/May2025\\/cKqcSLPqHjVl3bW6wnfP.jpg\",\"disposal-articles\\/May2025\\/eRKE5h5CAPfzGfbCKhgW.jpg\"]', NULL, 'Lenovo', 'L490', NULL, 'MAN', 0, '2/21/2020', NULL, 'LAPTOP', '1491754', 8, 256, '1', 'lenovo-l490-1491754', 1, '2025-05-19 10:41:48', '2025-05-06 12:11:00'),
(83, '3', 'Lenovo T540P 95514', 19500, 'Reparable', 'Les images peuvent ne pas refléter l\'état réel des articles en vente. Tous les articles sont vendus tels quels. Pas de remboursement, pas d\'échange.\r\nLa possibilité est offerte à toute personne de passer sur les différents sites pour vérifier l\'état des articles dans la période indiquée.', '', NULL, NULL, 'Lenovo', 'T540P', NULL, 'MAN', 0, '10/19/2015', NULL, 'LAPTOP', '95514', 0, 0, '1', 'lenovo-t540p-95514', 1, '2025-05-19 10:41:43', '2025-05-06 12:11:00'),
(84, '3', 'HP P2035n 88230', 9800, 'Reparable', 'Les images peuvent ne pas refléter l\'état réel des articles en vente. Tous les articles sont vendus tels quels. Pas de remboursement, pas d\'échange.\r\nLa possibilité est offerte à toute personne de passer sur les différents sites pour vérifier l\'état des articles dans la période indiquée.', '', NULL, NULL, 'HP', 'P2035n', NULL, 'MAN', 0, '3/29/2013', NULL, 'LAPTOP', '88230', 0, 0, '1', 'hp-p2035n-88230', 1, '2025-05-19 10:31:20', '2025-05-06 12:11:00'),
(85, '3', 'HP COMPAQ 610 54738', 9000, 'Reparable', 'Les images peuvent ne pas refléter l\'état réel des articles en vente. Tous les articles sont vendus tels quels. Pas de remboursement, pas d\'échange.\r\nLa possibilité est offerte à toute personne de passer sur les différents sites pour vérifier l\'état des articles dans la période indiquée.', '', NULL, NULL, 'HP', 'COMPAQ 610', NULL, 'MAN', 0, '04/02/2010', NULL, 'LAPTOP', '54738', 0, 0, '1', 'hp-compaq-610-54738', 1, '2025-05-19 10:31:31', '2025-05-06 12:11:00'),
(86, '3', 'HP COMPAQ 610 54830', 9000, 'Reparable', 'Les images peuvent ne pas refléter l\'état réel des articles en vente. Tous les articles sont vendus tels quels. Pas de remboursement, pas d\'échange.\r\nLa possibilité est offerte à toute personne de passer sur les différents sites pour vérifier l\'état des articles dans la période indiquée.', '', NULL, NULL, 'HP', 'COMPAQ 610', NULL, 'MAN', 0, '04/02/2010', NULL, 'LAPTOP', '54830', 0, 0, '1', 'hp-compaq-610-54830', 1, '2025-05-19 10:31:47', '2025-05-06 12:11:00'),
(87, '3', 'HP M125nw 104189', 6100, 'Reparable', 'Les images peuvent ne pas refléter l\'état réel des articles en vente. Tous les articles sont vendus tels quels. Pas de remboursement, pas d\'échange.\r\nLa possibilité est offerte à toute personne de passer sur les différents sites pour vérifier l\'état des articles dans la période indiquée.', '', NULL, '', 'HP', 'M125nw', '', 'MAN', 0, '11/18/2016', '', 'Imprimante', '104189', 0, 0, '1', 'hp-m125nw-104189', 1, '2025-05-06 12:11:21', '2025-05-06 12:11:21'),
(88, '3', 'HP SCANJET 5590 54827', 4700, 'Reparable', 'Les images peuvent ne pas refléter l\'état réel des articles en vente. Tous les articles sont vendus tels quels. Pas de remboursement, pas d\'échange.\r\nLa possibilité est offerte à toute personne de passer sur les différents sites pour vérifier l\'état des articles dans la période indiquée.', '', NULL, '', 'HP', 'SCANJET 5590', '', 'MAN', 0, '1/25/2010', '', 'Scanner', '54827', 0, 0, '1', 'hp-scanjet-5590-54827', 1, '2025-05-06 12:11:21', '2025-05-06 12:11:21'),
(89, '3', 'HP P2015 44223', 3600, 'Reparable', 'Les images peuvent ne pas refléter l\'état réel des articles en vente. Tous les articles sont vendus tels quels. Pas de remboursement, pas d\'échange.\r\nLa possibilité est offerte à toute personne de passer sur les différents sites pour vérifier l\'état des articles dans la période indiquée.', '', NULL, '', 'HP', 'P2015', '', 'MAN', 0, '8/22/2008', '', 'Imprimante', '44223', 0, 0, '1', 'hp-p2015-44223', 1, '2025-05-06 12:11:21', '2025-05-06 12:11:21'),
(90, '3', 'HP G2410 94858', 1400, 'Reparable', 'Les images peuvent ne pas refléter l\'état réel des articles en vente. Tous les articles sont vendus tels quels. Pas de remboursement, pas d\'échange.\r\nLa possibilité est offerte à toute personne de passer sur les différents sites pour vérifier l\'état des articles dans la période indiquée.', '', NULL, '', 'HP', 'G2410', '', 'MAN', 0, '5/25/2012', '', 'Scanner', '94858', 0, 0, '1', 'hp-g2410-94858', 1, '2025-05-06 12:11:21', '2025-05-06 12:11:21'),
(91, '3', 'HUAWEI ORANGE B310S-927 104582', 850, 'Reparable', 'Les images peuvent ne pas refléter l\'état réel des articles en vente. Tous les articles sont vendus tels quels. Pas de remboursement, pas d\'échange.\r\nLa possibilité est offerte à toute personne de passer sur les différents sites pour vérifier l\'état des articles dans la période indiquée.', '', NULL, '', 'HUAWEI ORANGE', 'B310S-927', '', 'MAN', 0, '5/18/2018', '', 'ROUTER', '104582', 0, 0, '1', 'huawei-orange-b310s-927-104582', 1, '2025-05-06 12:11:21', '2025-05-06 12:11:21'),
(92, '3', 'LENOVO X280 152213', 44250, 'Reparable', 'Les images peuvent ne pas refléter l\'état réel des articles en vente. Tous les articles sont vendus tels quels. Pas de remboursement, pas d\'échange.\r\nLa possibilité est offerte à toute personne de passer sur les différents sites pour vérifier l\'état des articles dans la période indiquée.', 'disposal-articles/May2025/LhUd9VJW1wPU9V2KeTog.jpg', '[\"disposal-articles\\/May2025\\/aozXpcRlaHtEN1CdGodM.jpg\",\"disposal-articles\\/May2025\\/FHRKgdfGNI6BnI2uvWUL.jpg\",\"disposal-articles\\/May2025\\/tdg5EjJqUMeWe0RS8dnY.jpg\",\"disposal-articles\\/May2025\\/iKQKZ8GFLTjJSSRQ5mFg.jpg\"]', NULL, 'LENOVO', 'X280', NULL, 'YAMOUSSOUKRO', 0, '2019-08-08 00:00:00', NULL, 'LAPTOP', '152213', 8, 256, '1', 'lenovo-x280-152213', 1, '2025-05-19 10:41:37', '2025-05-06 12:11:00'),
(93, '3', 'LENOVO L480 152320', 34000, 'Reparable', 'Les images peuvent ne pas refléter l\'état réel des articles en vente. Tous les articles sont vendus tels quels. Pas de remboursement, pas d\'échange.\r\nLa possibilité est offerte à toute personne de passer sur les différents sites pour vérifier l\'état des articles dans la période indiquée.', 'disposal-articles/May2025/Wf7esWt0Uz6bElFo1xAr.jpg', '[\"disposal-articles\\/May2025\\/aIpr5nwmjRI0OBAK3g9j.jpg\",\"disposal-articles\\/May2025\\/GBDDeDXyuNKvtJrFVIAr.jpg\",\"disposal-articles\\/May2025\\/Ju0tKexc7BVFi07nf50N.jpg\",\"disposal-articles\\/May2025\\/llWkXk2DC6gwtmegbozh.jpg\"]', NULL, 'LENOVO', 'L480', NULL, 'YAMOUSSOUKRO', 0, '2019-11-14 00:00:00', NULL, 'LAPTOP', '152320', 8, 256, '1', 'lenovo-l480-152320', 1, '2025-05-19 10:41:29', '2025-05-06 12:11:00'),
(94, '3', 'LENOVO X270 104248', 31250, 'Reparable', 'Les images peuvent ne pas refléter l\'état réel des articles en vente. Tous les articles sont vendus tels quels. Pas de remboursement, pas d\'échange.\r\nLa possibilité est offerte à toute personne de passer sur les différents sites pour vérifier l\'état des articles dans la période indiquée.', 'disposal-articles/May2025/SGs36pYDfSlCjIRfDRLe.jpg', '[\"disposal-articles\\/May2025\\/O5hp1jPdHinwnoM9GMhe.jpg\",\"disposal-articles\\/May2025\\/vNS8beADAHb5rgMx7f7j.jpg\",\"disposal-articles\\/May2025\\/N9VN6FPpxIkphzo74tBi.jpg\",\"disposal-articles\\/May2025\\/pMVimr0ZDAEzKxL3d5Of.jpg\",\"disposal-articles\\/May2025\\/vX9dgK4S3zxyV6x4T3tE.jpg\"]', NULL, 'LENOVO', 'X270', NULL, 'YAMOUSSOUKRO', 0, '2018-02-14 00:00:00', NULL, 'LAPTOP', '104248', 8, 256, '1', 'lenovo-x270-104248', 1, '2025-05-19 10:43:32', '2025-05-06 12:11:00'),
(95, '3', 'LENOVO X390 1491776', 27300, 'Reparable', 'Les images peuvent ne pas refléter l\'état réel des articles en vente. Tous les articles sont vendus tels quels. Pas de remboursement, pas d\'échange.\r\nLa possibilité est offerte à toute personne de passer sur les différents sites pour vérifier l\'état des articles dans la période indiquée.', 'disposal-articles/May2025/b0IPmHhBAQobfF4ER095.jpg', '[\"disposal-articles\\/May2025\\/z7Vd3uTs6UA6XUCirYgW.jpg\",\"disposal-articles\\/May2025\\/LTtxeDmk3X0b1lDSEMgO.jpg\",\"disposal-articles\\/May2025\\/ajpEx8yQWq6J3DNpA5fd.jpg\"]', NULL, 'LENOVO', 'X390', NULL, 'YAMOUSSOUKRO', 0, '2020-02-21 00:00:00', NULL, 'LAPTOP', '1491776', 8, 256, '1', 'lenovo-x390-1491776', 1, '2025-05-19 10:43:25', '2025-05-06 12:11:00'),
(96, '3', 'LENOVO X390 1491858', 27300, 'Reparable', 'Les images peuvent ne pas refléter l\'état réel des articles en vente. Tous les articles sont vendus tels quels. Pas de remboursement, pas d\'échange.\r\nLa possibilité est offerte à toute personne de passer sur les différents sites pour vérifier l\'état des articles dans la période indiquée.', 'disposal-articles/May2025/EWkMsP0Zx30osL1jhWpW.jpg', '[\"disposal-articles\\/May2025\\/XbFWL0AogriDitYwTvS8.jpg\",\"disposal-articles\\/May2025\\/ooSaCTUgDu9U7STinqN1.jpg\",\"disposal-articles\\/May2025\\/tetln3UUvBseqw4uQXOB.jpg\"]', NULL, 'LENOVO', 'X390', NULL, 'YAMOUSSOUKRO', 0, '2020-02-21 00:00:00', NULL, 'LAPTOP', '1491858', 8, 256, '1', 'lenovo-x390-1491858', 1, '2025-05-19 10:43:20', '2025-05-06 12:11:00'),
(97, '3', 'LENOVO L490 1491783', 23700, 'Reparable', 'Les images peuvent ne pas refléter l\'état réel des articles en vente. Tous les articles sont vendus tels quels. Pas de remboursement, pas d\'échange.\r\nLa possibilité est offerte à toute personne de passer sur les différents sites pour vérifier l\'état des articles dans la période indiquée.', 'disposal-articles/May2025/mzy6ONoqXNrs35xzSgdZ.jpg', '[\"disposal-articles\\/May2025\\/Sg2c9k7c6bbFHhvoYsTP.jpg\",\"disposal-articles\\/May2025\\/VUG2zpGOjyn36IpZYqWh.jpg\",\"disposal-articles\\/May2025\\/UfXGKCgxqdy04QVnnzf0.jpg\",\"disposal-articles\\/May2025\\/2TFv1vaudCft2pvoNNXR.jpg\"]', NULL, 'LENOVO', 'L490', NULL, 'YAMOUSSOUKRO', 0, '2020-02-21 00:00:00', NULL, 'LAPTOP', '1491783', 8, 256, '1', 'lenovo-l490-1491783', 1, '2025-05-19 10:43:12', '2025-05-06 12:11:00'),
(98, '3', 'LENOVO L490 1491713', 23700, 'Reparable', 'Les images peuvent ne pas refléter l\'état réel des articles en vente. Tous les articles sont vendus tels quels. Pas de remboursement, pas d\'échange.\r\nLa possibilité est offerte à toute personne de passer sur les différents sites pour vérifier l\'état des articles dans la période indiquée.', 'disposal-articles/May2025/RtuTCXWUqGN5RVkfDNVs.jpg', '[\"disposal-articles\\/May2025\\/2dydluyxKaIw8ITMb80d.jpg\",\"disposal-articles\\/May2025\\/op8KNCaS6Jd02v16iISr.jpg\",\"disposal-articles\\/May2025\\/kEj03SOsyqIBYZnz0KwS.jpg\",\"disposal-articles\\/May2025\\/aEYArHZZmW1hiPkUyMAr.jpg\"]', NULL, 'LENOVO', 'L490', NULL, 'YAMOUSSOUKRO', 0, '2020-02-21 00:00:00', NULL, 'LAPTOP', '1491713', 8, 256, '1', 'lenovo-l490-1491713', 1, '2025-05-19 10:49:41', '2025-05-06 12:11:00'),
(99, '3', 'LENOVO L490 1491764', 23700, 'Reparable', 'Les images peuvent ne pas refléter l\'état réel des articles en vente. Tous les articles sont vendus tels quels. Pas de remboursement, pas d\'échange.\r\nLa possibilité est offerte à toute personne de passer sur les différents sites pour vérifier l\'état des articles dans la période indiquée.', 'disposal-articles/May2025/W0fkGaMtT16hcw5G3JHN.jpg', '[\"disposal-articles\\/May2025\\/xQQ5R5WSvqrV8crojbKc.jpg\",\"disposal-articles\\/May2025\\/flRgxcn4xmRoHOJChYDZ.jpg\",\"disposal-articles\\/May2025\\/etGqaIhJvPY4pIpZfQlq.jpg\",\"disposal-articles\\/May2025\\/LFiMXTaKr2hSp5W3HYio.jpg\"]', NULL, 'LENOVO', 'L490', NULL, 'YAMOUSSOUKRO', 0, '2020-02-21 00:00:00', NULL, 'LAPTOP', '1491764', 8, 256, '1', 'lenovo-l490-1491764', 1, '2025-05-19 10:49:35', '2025-05-06 12:11:00'),
(100, '3', 'LENOVO L490 1491645', 23700, 'Reparable', 'Les images peuvent ne pas refléter l\'état réel des articles en vente. Tous les articles sont vendus tels quels. Pas de remboursement, pas d\'échange.\r\nLa possibilité est offerte à toute personne de passer sur les différents sites pour vérifier l\'état des articles dans la période indiquée.', 'disposal-articles/May2025/ClIgSrdd17ieU9RHSy7u.jpg', '[\"disposal-articles\\/May2025\\/nGD1K0IexUHgjxCFnEZr.jpg\",\"disposal-articles\\/May2025\\/A1TASbqpjfwN4XSx6rLf.jpg\",\"disposal-articles\\/May2025\\/rXiWLp1zCc2H03nlcyOQ.jpg\",\"disposal-articles\\/May2025\\/XoOsUxPAOa6qnKz8NXzC.jpg\"]', NULL, 'LENOVO', 'L490', NULL, 'YAMOUSSOUKRO', 0, '2020-02-21 00:00:00', NULL, 'LAPTOP', '1491645', 8, 256, '1', 'lenovo-l490-1491645', 1, '2025-05-19 10:44:48', '2025-05-06 12:11:00'),
(101, '3', 'LENOVO L490 1491749', 23700, 'Reparable', 'Les images peuvent ne pas refléter l\'état réel des articles en vente. Tous les articles sont vendus tels quels. Pas de remboursement, pas d\'échange.\r\nLa possibilité est offerte à toute personne de passer sur les différents sites pour vérifier l\'état des articles dans la période indiquée.', 'disposal-articles/May2025/wcFQHW7l46fc20bc6QoY.jpg', '[\"disposal-articles\\/May2025\\/K2XIC3sbNB0bNMIK3094.jpg\",\"disposal-articles\\/May2025\\/jIBYI0YTSvnwHkL8ZR2X.jpg\",\"disposal-articles\\/May2025\\/86VJfygrlND90dEjXrrK.jpg\",\"disposal-articles\\/May2025\\/uPeic4JqX6EF1s6uBtJS.jpg\"]', NULL, 'LENOVO', 'L490', NULL, 'YAMOUSSOUKRO', 0, '2020-02-21 00:00:00', NULL, 'LAPTOP', '1491749', 8, 256, '1', 'lenovo-l490-1491749', 1, '2025-05-19 10:44:43', '2025-05-06 12:11:00'),
(102, '3', 'HP HP Compaq dx 7400 44236', 7500, 'Reparable', 'Les images peuvent ne pas refléter l\'état réel des articles en vente. Tous les articles sont vendus tels quels. Pas de remboursement, pas d\'échange.\r\nLa possibilité est offerte à toute personne de passer sur les différents sites pour vérifier l\'état des articles dans la période indiquée.', '', NULL, '', 'HP', 'HP Compaq dx 7400', '', 'YAMOUSSOUKRO', 0, '6/14/2008', '', 'DESKTOP', '44236', 4, 1000, '1', 'hp-hp-compaq-dx-7400-44236', 1, '2025-05-06 12:11:21', '2025-05-06 12:11:21'),
(103, '3', 'TP-LINK SF1008D 94695', 500, 'Reparable', 'Les images peuvent ne pas refléter l\'état réel des articles en vente. Tous les articles sont vendus tels quels. Pas de remboursement, pas d\'échange.\r\nLa possibilité est offerte à toute personne de passer sur les différents sites pour vérifier l\'état des articles dans la période indiquée.', '', NULL, '', 'TP-LINK', 'SF1008D', '', 'YAMOUSSOUKRO', 0, '9/20/2016', '', 'SWITCH', '94695', 0, 0, '1', 'tp-link-sf1008d-94695', 1, '2025-05-06 12:11:21', '2025-05-06 12:11:21'),
(104, '3', 'CANON IR1133 102450', 150000, 'Reparable', 'Les images peuvent ne pas refléter l\'état réel des articles en vente. Tous les articles sont vendus tels quels. Pas de remboursement, pas d\'échange.\r\nLa possibilité est offerte à toute personne de passer sur les différents sites pour vérifier l\'état des articles dans la période indiquée.', '', NULL, NULL, 'CANON', 'IR1133', NULL, 'YAMOUSSOUKRO', 0, '2016-09-30 00:00:00', NULL, 'IMPRIMANTE', '102450', 0, 0, '1', 'canon-ir1133-102450', 1, '2025-05-19 10:50:39', '2025-05-06 12:11:00'),
(105, '3', 'Dell R320 103779', 150000, 'Utilisable', 'Les images peuvent ne pas refléter l\'état réel des articles en vente. Tous les articles sont vendus tels quels. Pas de remboursement, pas d\'échange.\r\nLa possibilité est offerte à toute personne de passer sur les différents sites pour vérifier l\'état des articles dans la période indiquée.', 'disposal-articles/May2025/xo7MQrs8JCJHy8xVOUgB.jpg', '[\"disposal-articles\\/May2025\\/HltgckXhp0kvBqUvCAlN.jpg\",\"disposal-articles\\/May2025\\/ncV88Ym6FuvqmsoERYon.jpg\"]', NULL, 'Dell', 'R320', NULL, 'ABIDJAN', 0, '30/06/2017', NULL, 'Server', '103779', 0, 0, '1', 'dell-r320-103779', 1, '2025-05-13 12:16:57', '2025-05-06 12:11:00'),
(106, '3', 'CISCO SF300-24 88316', 100000, 'Utilisable', 'Les images peuvent ne pas refléter l\'état réel des articles en vente. Tous les articles sont vendus tels quels. Pas de remboursement, pas d\'échange.\r\nLa possibilité est offerte à toute personne de passer sur les différents sites pour vérifier l\'état des articles dans la période indiquée.', 'disposal-articles/May2025/NXptNnHLyAyO1e7Qe2cu.jpg', '[\"disposal-articles\\/May2025\\/DyRbmlbs80uMpSg9YHvp.jpg\",\"disposal-articles\\/May2025\\/N4vbeHDmvHP6iBWmTNEc.jpg\"]', NULL, 'CISCO', 'SF300-24', NULL, 'ABIDJAN', 0, '27/05/2013', NULL, 'SWITCH', '88316', 0, 0, '1', 'cisco-sf300-24-88316', 1, '2025-05-19 10:51:36', '2025-05-06 12:11:00'),
(107, '3', 'CISCO SF300-24 88317', 99999, 'Utilisable', 'Les images peuvent ne pas refléter l\'état réel des articles en vente. Tous les articles sont vendus tels quels. Pas de remboursement, pas d\'échange.\r\nLa possibilité est offerte à toute personne de passer sur les différents sites pour vérifier l\'état des articles dans la période indiquée.', 'disposal-articles/May2025/z56MmgQt5VhjY4yLDz9V.jpg', '[\"disposal-articles\\/May2025\\/UZW6zhLvA1zpj3DNId0r.jpg\",\"disposal-articles\\/May2025\\/1sIxfvB7IifqEE2lIlqP.jpg\"]', NULL, 'CISCO', 'SF300-24', NULL, 'ABIDJAN', 0, '27/05/2013', NULL, 'SWITCH', '88317', 0, 0, '1', 'cisco-sf300-24-88317', 1, '2025-05-15 09:09:10', '2025-05-06 12:11:00'),
(108, '3', 'CISCO SF300-24 88315', 100000, 'Utilisable', 'Les images peuvent ne pas refléter l\'état réel des articles en vente. Tous les articles sont vendus tels quels. Pas de remboursement, pas d\'échange.\r\nLa possibilité est offerte à toute personne de passer sur les différents sites pour vérifier l\'état des articles dans la période indiquée.', 'disposal-articles/May2025/JU8VtvY1Omg9dXpfplF7.jpg', '[\"disposal-articles\\/May2025\\/brM0Z1TLgPM6OFMteJcN.jpg\",\"disposal-articles\\/May2025\\/8dD0Q69dY3Qp753utQRh.jpg\"]', NULL, 'CISCO', 'SF300-24', NULL, 'ABIDJAN', 0, NULL, NULL, 'SWITCH', '88315', 0, 0, '1', 'cisco-sf300-24-88315', 1, '2025-05-15 09:09:20', '2025-05-06 12:11:00'),
(109, '3', 'CISCO SF300-24 88237', 100000, 'Utilisable', 'Les images peuvent ne pas refléter l\'état réel des articles en vente. Tous les articles sont vendus tels quels. Pas de remboursement, pas d\'échange.\r\nLa possibilité est offerte à toute personne de passer sur les différents sites pour vérifier l\'état des articles dans la période indiquée.', 'disposal-articles/May2025/IFnPtO3iQc2XOsdNkXBE.jpg', '[\"disposal-articles\\/May2025\\/nwMLntblU1tCw53LKrG5.jpg\",\"disposal-articles\\/May2025\\/zd7SHj9e3blCTNARtwnJ.jpg\"]', NULL, 'CISCO', 'SF300-24', NULL, 'ABIDJAN', 0, NULL, NULL, 'SWITCH', '88237', 0, 0, '1', 'cisco-sf300-24-88237', 1, '2025-05-15 09:09:27', '2025-05-06 12:11:00'),
(110, '3', 'CISCO SF300-24 88316', 100000, 'Utilisable', 'Les images peuvent ne pas refléter l\'état réel des articles en vente. Tous les articles sont vendus tels quels. Pas de remboursement, pas d\'échange.\r\nLa possibilité est offerte à toute personne de passer sur les différents sites pour vérifier l\'état des articles dans la période indiquée.', 'disposal-articles/May2025/IzKSm5FC3GqnFCsoPBbC.jpg', '[\"disposal-articles\\/May2025\\/uoirluomMDlMiEfLmVhL.jpg\",\"disposal-articles\\/May2025\\/rOvA0rW06janToP9rZaG.jpg\"]', NULL, 'CISCO', 'SF300-24', NULL, 'ABIDJAN', 0, NULL, NULL, 'SWITCH', '88316', 0, 0, '1', 'cisco-sf300-2488316', 1, '2025-05-13 14:25:28', '2025-05-06 12:11:00'),
(111, '3', 'CYBEROAM CR50iNG 103724', 100000, 'Utilisable', 'Les images peuvent ne pas refléter l\'état réel des articles en vente. Tous les articles sont vendus tels quels. Pas de remboursement, pas d\'échange.\r\nLa possibilité est offerte à toute personne de passer sur les différents sites pour vérifier l\'état des articles dans la période indiquée.', 'disposal-articles/May2025/RF3UjFbV6g0pex58UTh0.jpg', '[\"disposal-articles\\/May2025\\/SJs2Tfhy9UTJnVKRmo9i.jpg\",\"disposal-articles\\/May2025\\/ccG446wzC4QkAVNt3ZM6.jpg\"]', NULL, 'CYBEROAM', 'CR50iNG', NULL, 'ABIDJAN', 0, NULL, NULL, 'FIREWALL', '103724', 0, 0, '1', 'cyberoam-cr50ing-103724', 1, '2025-05-13 14:27:26', '2025-05-06 12:11:00'),
(112, '3', 'CYBEROAM CR50iNG 95476', 100000, 'Utilisable', 'Les images peuvent ne pas refléter l\'état réel des articles en vente. Tous les articles sont vendus tels quels. Pas de remboursement, pas d\'échange.\r\nLa possibilité est offerte à toute personne de passer sur les différents sites pour vérifier l\'état des articles dans la période indiquée.', 'disposal-articles/May2025/oqHs7tItxpfLgpfVJUQL.jpg', '[\"disposal-articles\\/May2025\\/3UcG7TcqSDs4RARoFnl5.jpg\",\"disposal-articles\\/May2025\\/ag5K232nZMTpyTeKzDTg.jpg\"]', NULL, 'CYBEROAM', 'CR50iNG', NULL, 'ABIDJAN', 0, NULL, NULL, 'FIREWALL', '95476', 0, 0, '1', 'cyberoam-cr50ing-95476', 1, '2025-05-13 14:28:09', '2025-05-06 12:11:00'),
(113, '3', 'CYBEROAM CR35iNG 103775', 100000, 'Utilisable', 'Les images peuvent ne pas refléter l\'état réel des articles en vente. Tous les articles sont vendus tels quels. Pas de remboursement, pas d\'échange.\r\nLa possibilité est offerte à toute personne de passer sur les différents sites pour vérifier l\'état des articles dans la période indiquée.', 'disposal-articles/May2025/3q9ksXPoEIt5gUDU0F2H.jpg', '[\"disposal-articles\\/May2025\\/uq7WtsDC1pmzwKqcdsFl.jpg\",\"disposal-articles\\/May2025\\/Njn8iwRsl2HE91xjY04r.jpg\"]', NULL, 'CYBEROAM', 'CR35iNG', NULL, 'ABIDJAN', 0, NULL, NULL, 'FIREWALL', '103775', 0, 0, '1', 'cyberoam-cr35ing-103775', 1, '2025-05-13 14:49:55', '2025-05-06 12:11:00'),
(114, '3', 'CISCO SG300-28 102454', 100000, 'Utilisable', 'Les images peuvent ne pas refléter l\'état réel des articles en vente. Tous les articles sont vendus tels quels. Pas de remboursement, pas d\'échange.\r\nLa possibilité est offerte à toute personne de passer sur les différents sites pour vérifier l\'état des articles dans la période indiquée.', 'disposal-articles/May2025/lqHgXJZJK8hIqLYFVINl.jpg', '[\"disposal-articles\\/May2025\\/JZjPlbGo1yPMgEL9TrAp.jpg\",\"disposal-articles\\/May2025\\/zqeSqFmD4niqaJkoCNZR.jpg\"]', NULL, 'CISCO', 'SG300-28', NULL, 'ABIDJAN', 0, NULL, NULL, 'SWITCH', '102454', 0, 0, '1', 'cisco-sg300-28-102454', 1, '2025-05-15 09:10:00', '2025-05-06 12:11:00'),
(115, '3', 'CISCO SG300-24 103777', 100000, 'Utilisable', 'Les images peuvent ne pas refléter l\'état réel des articles en vente. Tous les articles sont vendus tels quels. Pas de remboursement, pas d\'échange.\r\nLa possibilité est offerte à toute personne de passer sur les différents sites pour vérifier l\'état des articles dans la période indiquée.', 'disposal-articles/May2025/JeJJ0hK5ePqPtFQIpjVw.jpg', '[\"disposal-articles\\/May2025\\/HDEdCYvc6sc90dQN9383.jpg\",\"disposal-articles\\/May2025\\/9jZ8RVE93dT53ZP4xnoa.jpg\"]', NULL, 'CISCO', 'SG300-28', NULL, 'ABIDJAN', 0, NULL, NULL, 'SWITCH', '103777', 0, 0, '1', 'cisco-sg300-24-103777', 1, '2025-05-15 09:09:52', '2025-05-06 12:11:00'),
(116, '3', 'Dell R320', 150000, 'Utilisable', 'Les images peuvent ne pas refléter l\'état réel des articles en vente. Tous les articles sont vendus tels quels. Pas de remboursement, pas d\'échange.\r\nLa possibilité est offerte à toute personne de passer sur les différents sites pour vérifier l\'état des articles dans la période indiquée.', 'disposal-articles/May2025/vE0HDFMHqqy7rTVGxu65.jpg', '[\"disposal-articles\\/May2025\\/F6306vt3yRAHoIpr4l3M.jpg\",\"disposal-articles\\/May2025\\/SXo16RZUaRmDMqGCFahj.jpg\"]', NULL, 'Dell', 'R320', NULL, 'ABIDJAN', 0, NULL, NULL, 'Server', NULL, 8, 2500, '1', 'dell-r320', 1, '2025-05-15 09:09:40', '2025-05-06 12:11:00'),
(117, '3', 'Lenovo L480 152228', 34000, 'Utilisable', 'Les images peuvent ne pas refléter l\'état réel des articles en vente. Tous les articles sont vendus tels quels. Pas de remboursement, pas d\'échange.\r\nLa possibilité est offerte à toute personne de passer sur les différents sites pour vérifier l\'état des articles dans la période indiquée.', 'disposal-articles/May2025/3JyCguqXGq5EHN7V19iQ.jpg', '[\"disposal-articles\\/May2025\\/7aIxMvaFXudW4J4PPDCG.jpg\",\"disposal-articles\\/May2025\\/41MDOxbnEWTrb3Pg9Zok.jpg\",\"disposal-articles\\/May2025\\/o7b1km8f2BGPxN8HzIO5.jpg\",\"disposal-articles\\/May2025\\/pW5Kpth5HhqclDLFOend.jpg\"]', NULL, 'Lenovo', 'L480', NULL, 'ABIDJAN', 0, '2025-05-08 00:00:00', NULL, 'LAPTOP', '152228', 0, 0, '1', 'lenovo-l480-152228', 1, '2025-05-19 10:53:31', '2025-05-06 12:11:00'),
(118, '3', 'Lenovo X280 151927', 44250, 'Utilisable', 'Les images peuvent ne pas refléter l\'état réel des articles en vente. Tous les articles sont vendus tels quels. Pas de remboursement, pas d\'échange.\r\nLa possibilité est offerte à toute personne de passer sur les différents sites pour vérifier l\'état des articles dans la période indiquée.', 'disposal-articles/May2025/pBogtwR1wYJGvAcT6WZV.jpg', '[\"disposal-articles\\/May2025\\/EJSWh3TSs3Aml1mIWI3W.jpg\",\"disposal-articles\\/May2025\\/mM9y0JDEycgjmHHacOMp.jpg\",\"disposal-articles\\/May2025\\/E8vR3c34PUOP4IQTgLCc.jpg\",\"disposal-articles\\/May2025\\/ofiMFnTtheYmcgjK2he6.jpg\"]', NULL, 'Lenovo', 'X280', NULL, 'ABIDJAN', 0, '28/02/2019', NULL, 'LAPTOP', '151927', 8, 256, '1', 'lenovo-x280-151927', 1, '2025-05-19 10:53:27', '2025-05-06 12:11:00'),
(119, '3', 'Lenovo X390 1491827', 75000, 'Utilisable', 'Les images peuvent ne pas refléter l\'état réel des articles en vente. Tous les articles sont vendus tels quels. Pas de remboursement, pas d\'échange.\r\nLa possibilité est offerte à toute personne de passer sur les différents sites pour vérifier l\'état des articles dans la période indiquée.', 'disposal-articles/May2025/1LYjCjr4Cy7C6JbYi0Ha.jpg', '[\"disposal-articles\\/May2025\\/hjXQk4Z0DWXgI6FKCSxb.jpg\",\"disposal-articles\\/May2025\\/sNAM78z8MREemSMZKXf6.jpg\",\"disposal-articles\\/May2025\\/qq8pVIbymkErcN7LaPU1.jpg\"]', NULL, 'Lenovo', 'X390', NULL, 'ABIDJAN', 0, '2020-01-02 00:00:00', NULL, 'LAPTOP', '1491827', 8, 256, '1', 'lenovo-x390-1491827', 1, '2025-05-19 10:52:52', '2025-05-06 12:11:00'),
(120, '3', 'Lenovo X280 176768', 65000, 'Utilisable', 'Les images peuvent ne pas refléter l\'état réel des articles en vente. Tous les articles sont vendus tels quels. Pas de remboursement, pas d\'échange.\r\nLa possibilité est offerte à toute personne de passer sur les différents sites pour vérifier l\'état des articles dans la période indiquée.', 'disposal-articles/May2025/cdcUAdEYxZ4HN0alsttG.jpg', '[\"disposal-articles\\/May2025\\/cIuBsqsAC46bGQrZYwv4.jpg\",\"disposal-articles\\/May2025\\/TTUgPvUoREQeixgeAsGy.jpg\",\"disposal-articles\\/May2025\\/7gzeWSPUNLzfGINBlFlx.jpg\",\"disposal-articles\\/May2025\\/mN5khtmsRyqi6RtW4UtJ.jpg\"]', NULL, 'Lenovo', 'X280', NULL, 'ABIDJAN', 0, '2025-05-08 00:00:00', NULL, 'LAPTOP', '176768', 8, 256, '1', 'lenovo-x280-176768', 1, '2025-05-19 10:52:47', '2025-05-06 12:11:00'),
(121, '3', 'Lenovo X390 1491794', 75000, 'Utilisable', 'Les images peuvent ne pas refléter l\'état réel des articles en vente. Tous les articles sont vendus tels quels. Pas de remboursement, pas d\'échange.\r\nLa possibilité est offerte à toute personne de passer sur les différents sites pour vérifier l\'état des articles dans la période indiquée.', 'disposal-articles/May2025/dJ9VogjtPDZrkQWbqIjj.jpg', '[\"disposal-articles\\/May2025\\/u5DmF4f78VDuNQ60h1eq.jpg\",\"disposal-articles\\/May2025\\/TZSEmNnXRFvS18WD2bN8.jpg\",\"disposal-articles\\/May2025\\/da1pVSxZAJmrONDNleoQ.jpg\"]', NULL, 'Lenovo', 'X390', NULL, 'ABIDJAN', 0, '2020-01-02 00:00:00', NULL, 'LAPTOP', '1491794', 8, 256, '1', 'lenovo-x390-1491794', 1, '2025-05-19 10:55:56', '2025-05-06 12:11:00'),
(122, '3', 'Lenovo L480 152232', 34000, 'Utilisable', 'Les images peuvent ne pas refléter l\'état réel des articles en vente. Tous les articles sont vendus tels quels. Pas de remboursement, pas d\'échange.\r\nLa possibilité est offerte à toute personne de passer sur les différents sites pour vérifier l\'état des articles dans la période indiquée.', 'disposal-articles/May2025/vN5e6llHvOrN9SmeN8vM.jpg', '[\"disposal-articles\\/May2025\\/RemZbcjGY70Vm1UrFOOU.jpg\",\"disposal-articles\\/May2025\\/elnMSXFhKIrwOO9iGwlt.jpg\",\"disposal-articles\\/May2025\\/v99uLCyo0FlDKHGCxCqK.jpg\",\"disposal-articles\\/May2025\\/I7QuICl3hNJLK1AGjAuc.jpg\"]', NULL, 'Lenovo', 'L480', NULL, 'ABIDJAN', 0, '2019-05-09 00:00:00', NULL, 'LAPTOP', '152232', 8, 256, '1', 'lenovo-l480-152232', 1, '2025-05-19 10:55:48', '2025-05-06 12:11:00'),
(123, '3', 'Lenovo L480 152132', 34000, 'Utilisable', 'Les images peuvent ne pas refléter l\'état réel des articles en vente. Tous les articles sont vendus tels quels. Pas de remboursement, pas d\'échange.\r\nLa possibilité est offerte à toute personne de passer sur les différents sites pour vérifier l\'état des articles dans la période indiquée.', 'disposal-articles/May2025/mSGxCKNxbgUscJvhkdmO.jpg', '[\"disposal-articles\\/May2025\\/4AU5SHvezaAjGjfG08uN.jpg\",\"disposal-articles\\/May2025\\/76q45j22yyVzX7R6ZMEg.jpg\",\"disposal-articles\\/May2025\\/z3ynVVqWZWXC4E2oE5q6.jpg\",\"disposal-articles\\/May2025\\/ouLVhPg7QUzEB91kGbhu.jpg\"]', NULL, 'Lenovo', 'L480', NULL, 'ABIDJAN', 0, '21/06/2019', NULL, 'LAPTOP', '152132', 8, 256, '1', 'lenovo-l480-152132', 1, '2025-05-19 10:55:45', '2025-05-06 12:11:00'),
(124, '3', 'Lenovo L490 176104', 98000, 'Utilisable', 'Les images peuvent ne pas refléter l\'état réel des articles en vente. Tous les articles sont vendus tels quels. Pas de remboursement, pas d\'échange.\r\nLa possibilité est offerte à toute personne de passer sur les différents sites pour vérifier l\'état des articles dans la période indiquée.', 'disposal-articles/May2025/JFa3zNfJyAQt6acoKFXo.jpg', '[\"disposal-articles\\/May2025\\/dnzi4AuiBnmuKipCeCRI.jpg\",\"disposal-articles\\/May2025\\/AAwwtU5fwPGYZRKTpBlm.jpg\",\"disposal-articles\\/May2025\\/toHBNJ7adSGx82c1D79J.jpg\",\"disposal-articles\\/May2025\\/oWK8HlyK4OBSSZVKCNuB.jpg\"]', NULL, 'Lenovo', 'L490', NULL, 'ABIDJAN', 0, '2020-07-24 00:00:00', NULL, 'LAPTOP', '176104', 8, 256, '1', 'lenovo-l490-176104', 1, '2025-05-19 10:55:37', '2025-05-06 12:11:00'),
(125, '3', 'Lenovo L480 152136', 34000, 'Utilisable', 'Les images peuvent ne pas refléter l\'état réel des articles en vente. Tous les articles sont vendus tels quels. Pas de remboursement, pas d\'échange.\r\nLa possibilité est offerte à toute personne de passer sur les différents sites pour vérifier l\'état des articles dans la période indiquée.', 'disposal-articles/May2025/WQzjhRFF5DQPAoTgqiuG.jpg', '[\"disposal-articles\\/May2025\\/beHQCS6k7NjN41K5RJMt.jpg\",\"disposal-articles\\/May2025\\/LvP37yTzvcdDvb4BNe4T.jpg\",\"disposal-articles\\/May2025\\/dWCJS60abkiGlEoqOgJy.jpg\",\"disposal-articles\\/May2025\\/4oSqXihcqCaKyn0rvZKf.jpg\"]', NULL, 'Lenovo', 'L480', NULL, 'ABIDJAN', 0, '2019-06-21 00:00:00', NULL, 'LAPTOP', '152136', 8, 256, '1', 'lenovo-l480-152136', 1, '2025-05-19 10:59:47', '2025-05-06 12:11:00'),
(126, '3', 'Lenovo L490 1491707', 98000, 'Utilisable', 'Les images peuvent ne pas refléter l\'état réel des articles en vente. Tous les articles sont vendus tels quels. Pas de remboursement, pas d\'échange.\r\nLa possibilité est offerte à toute personne de passer sur les différents sites pour vérifier l\'état des articles dans la période indiquée.', 'disposal-articles/May2025/ASy3RaXEWylzrBQKimX2.jpg', '[\"disposal-articles\\/May2025\\/PRGrPXanJkbhthtXlDYg.jpg\",\"disposal-articles\\/May2025\\/EMBhVttv2FTqnh8yiROO.jpg\",\"disposal-articles\\/May2025\\/h9jUY6BXW5ZWPvomtiRW.jpg\",\"disposal-articles\\/May2025\\/YXxdIoDT3ZNaJyQnF9WO.jpg\"]', NULL, 'Lenovo', 'L490', NULL, 'ABIDJAN', 0, '2020-02-01 00:00:00', NULL, 'LAPTOP', '1491707', 8, 256, '1', 'lenovo-l490-1491707', 1, '2025-05-19 10:59:40', '2025-05-06 12:11:00'),
(127, '3', 'Lenovo L490 1491793', 98000, 'Utilisable', 'Les images peuvent ne pas refléter l\'état réel des articles en vente. Tous les articles sont vendus tels quels. Pas de remboursement, pas d\'échange.\r\nLa possibilité est offerte à toute personne de passer sur les différents sites pour vérifier l\'état des articles dans la période indiquée.', 'disposal-articles/May2025/wDkbsigYUgiBV03RSIBD.jpg', '[\"disposal-articles\\/May2025\\/PPUR3QhYsZuPcBQX72gE.jpg\",\"disposal-articles\\/May2025\\/IKdtFYvNsUz7n9dEdf59.jpg\",\"disposal-articles\\/May2025\\/Y6TZ8ot28kG3ynvximrX.jpg\",\"disposal-articles\\/May2025\\/N9KxSv8Vpguo3Bf69RXt.jpg\"]', NULL, 'Lenovo', 'L490', NULL, 'ABIDJAN', 0, '2020-02-01 00:00:00', NULL, 'LAPTOP', '1491793', 8, 256, '1', 'lenovo-l490-1491793', 1, '2025-05-19 10:59:34', '2025-05-06 12:11:00'),
(128, '3', 'Lenovo L490 1491798', 98000, 'Utilisable', 'Les images peuvent ne pas refléter l\'état réel des articles en vente. Tous les articles sont vendus tels quels. Pas de remboursement, pas d\'échange.\r\nLa possibilité est offerte à toute personne de passer sur les différents sites pour vérifier l\'état des articles dans la période indiquée.', 'disposal-articles/May2025/Jebr3B9kul1wTuGDUPVU.jpg', '[\"disposal-articles\\/May2025\\/s8ggYkOn2uonSFSj4Hzd.jpg\",\"disposal-articles\\/May2025\\/Fi94GJWqIJQXe3kvLg5H.jpg\",\"disposal-articles\\/May2025\\/Yoc4Msywvz7Fi1ye1syY.jpg\",\"disposal-articles\\/May2025\\/m5veXacpgUr5KkiLZkpc.jpg\"]', NULL, 'Lenovo', 'L490', NULL, 'ABIDJAN', 0, '2020-02-01 00:00:00', NULL, 'LAPTOP', '1491798', 8, 256, '1', 'lenovo-l490-1491798', 1, '2025-05-19 10:59:31', '2025-05-06 12:11:00'),
(129, '3', 'Lenovo L490 1491762', 98000, 'Utilisable', 'Les images peuvent ne pas refléter l\'état réel des articles en vente. Tous les articles sont vendus tels quels. Pas de remboursement, pas d\'échange.\r\nLa possibilité est offerte à toute personne de passer sur les différents sites pour vérifier l\'état des articles dans la période indiquée.', 'disposal-articles/May2025/Q6HFFG8viz5J07KtxeRS.jpg', '[\"disposal-articles\\/May2025\\/7zNTNMcKPITsKMscS3ep.jpg\",\"disposal-articles\\/May2025\\/NI1LM4ZpqOmmIlADuNHF.jpg\",\"disposal-articles\\/May2025\\/masS9MoGFbl9a9BT9XxU.jpg\",\"disposal-articles\\/May2025\\/ucfWeJEV2kaeD5TonBuk.jpg\"]', NULL, 'Lenovo', 'L490', NULL, 'ABIDJAN', 0, '2020-02-01 00:00:00', NULL, 'LAPTOP', '1491762', 8, 256, '1', 'lenovo-l490-1491762', 1, '2025-05-19 11:03:53', '2025-05-06 12:11:00'),
(130, '3', 'Lenovo L490 1491738', 98000, 'Utilisable', 'Les images peuvent ne pas refléter l\'état réel des articles en vente. Tous les articles sont vendus tels quels. Pas de remboursement, pas d\'échange.\r\nLa possibilité est offerte à toute personne de passer sur les différents sites pour vérifier l\'état des articles dans la période indiquée.', 'disposal-articles/May2025/sNXMQFEtJt3WcCxMiDUo.jpg', '[\"disposal-articles\\/May2025\\/hvMxe64ux6dah4hByiAJ.jpg\",\"disposal-articles\\/May2025\\/o3UwqZmqJXMSVPPDrYxT.jpg\",\"disposal-articles\\/May2025\\/vmfSJwnh5Lg8OsDs0ltP.jpg\",\"disposal-articles\\/May2025\\/Uo5wHZlEYYWTGILkmrd9.jpg\"]', NULL, 'Lenovo', 'L490', NULL, 'ABIDJAN', 0, '2020-02-01 00:00:00', NULL, 'LAPTOP', '1491738', 8, 256, '1', 'lenovo-l490-1491738', 1, '2025-05-19 11:03:48', '2025-05-06 12:11:00'),
(131, '3', 'Lenovo L490 1491735', 98000, 'Utilisable', 'Les images peuvent ne pas refléter l\'état réel des articles en vente. Tous les articles sont vendus tels quels. Pas de remboursement, pas d\'échange.\r\nLa possibilité est offerte à toute personne de passer sur les différents sites pour vérifier l\'état des articles dans la période indiquée.', 'disposal-articles/May2025/t03RAS56rl59wz0837Sv.jpg', '[\"disposal-articles\\/May2025\\/yFqZGaUvGxeZOzLkUMXg.jpg\",\"disposal-articles\\/May2025\\/2GyHasW1u5zXuCzNcTww.jpg\",\"disposal-articles\\/May2025\\/4pvK7yvAdI8Ic8pQBuE0.jpg\",\"disposal-articles\\/May2025\\/6zdsRbO8fY1A1dfTaPH7.jpg\"]', NULL, 'Lenovo', 'L490', NULL, 'ABIDJAN', 0, '2020-02-01 00:00:00', NULL, 'LAPTOP', '1491735', 8, 256, '1', 'lenovo-l490-1491735', 1, '2025-05-19 11:03:47', '2025-05-06 12:11:00'),
(132, '3', 'Lenovo L480 152135', 34000, 'Utilisable', 'Les images peuvent ne pas refléter l\'état réel des articles en vente. Tous les articles sont vendus tels quels. Pas de remboursement, pas d\'échange.\r\nLa possibilité est offerte à toute personne de passer sur les différents sites pour vérifier l\'état des articles dans la période indiquée.', 'disposal-articles/May2025/2s1bc00ow4K9YDu7phGa.jpg', '[\"disposal-articles\\/May2025\\/RQXzFoO1yOzdg3qLk2Ak.jpg\",\"disposal-articles\\/May2025\\/DFGbmmDtZufjGQ3GLFAy.jpg\",\"disposal-articles\\/May2025\\/2EGErWQMQRBVH0AmTbl2.jpg\",\"disposal-articles\\/May2025\\/ZiRyOGRTvDgT1BdCYxOG.jpg\"]', NULL, 'Lenovo', 'L480', NULL, 'ABIDJAN', 0, '2019-06-21 00:00:00', NULL, 'LAPTOP', '152135', 8, 256, '1', 'lenovo-l480-152135', 1, '2025-05-19 11:03:34', '2025-05-06 12:11:00');
INSERT INTO `disposal_articles` (`id`, `disposal_lots_id`, `nom`, `prix`, `condition`, `description`, `image`, `images`, `immatriculation`, `marque`, `model`, `numero_chassis`, `emplacement`, `montant_douane`, `date_acquisition`, `numero_serie`, `type_equipement`, `numero_actif`, `ram_go`, `hdd_go`, `quantite`, `slug`, `etat`, `updated_at`, `created_at`) VALUES
(133, '3', 'Lenovo L480 151602', 34000, 'Utilisable', 'Les images peuvent ne pas refléter l\'état réel des articles en vente. Tous les articles sont vendus tels quels. Pas de remboursement, pas d\'échange.\r\nLa possibilité est offerte à toute personne de passer sur les différents sites pour vérifier l\'état des articles dans la période indiquée.', 'disposal-articles/May2025/W3LI2hzbOW79WUvwxPgY.jpg', '[\"disposal-articles\\/May2025\\/KuNvUuFu4gYwIX5JTZuj.jpg\",\"disposal-articles\\/May2025\\/3HNd82XkZiqv07Rz39Qn.jpg\",\"disposal-articles\\/May2025\\/CiFH61WjxYNypPnpUcxl.jpg\",\"disposal-articles\\/May2025\\/dH4GGEou2UJ1FWQddGch.jpg\"]', NULL, 'Lenovo', 'L480', NULL, 'ABIDJAN', 0, '2018-02-10 00:00:00', NULL, 'LAPTOP', '151602', 8, 256, '1', 'lenovo-l480-151602', 1, '2025-05-19 11:05:13', '2025-05-06 12:11:00'),
(134, '3', 'Lenovo L490 1491648', 98000, 'Utilisable', 'Les images peuvent ne pas refléter l\'état réel des articles en vente. Tous les articles sont vendus tels quels. Pas de remboursement, pas d\'échange.\r\nLa possibilité est offerte à toute personne de passer sur les différents sites pour vérifier l\'état des articles dans la période indiquée.', 'disposal-articles/May2025/DefPxB4WoHzIdPmut8mI.jpg', '[\"disposal-articles\\/May2025\\/jNdmVmsBLz3QCw00CxCi.jpg\",\"disposal-articles\\/May2025\\/98cEBGmPjLggJzNA1KdO.jpg\",\"disposal-articles\\/May2025\\/NLCkIQcMxlXIAtjsLUH2.jpg\",\"disposal-articles\\/May2025\\/LNSU5zFxfdk6wQ5XFAX3.jpg\"]', NULL, 'Lenovo', 'L490', NULL, 'ABIDJAN', 0, '2020-02-01 00:00:00', NULL, 'LAPTOP', '1491648', 8, 256, '1', 'lenovo-l490-1491648', 1, '2025-05-19 11:05:03', '2025-05-06 12:11:00'),
(135, '3', 'Lenovo L490 1491715', 98000, 'Utilisable', 'Les images peuvent ne pas refléter l\'état réel des articles en vente. Tous les articles sont vendus tels quels. Pas de remboursement, pas d\'échange.\r\nLa possibilité est offerte à toute personne de passer sur les différents sites pour vérifier l\'état des articles dans la période indiquée.', 'disposal-articles/May2025/Vj3QucHvwKIB0qKUqVNi.jpg', '[\"disposal-articles\\/May2025\\/QHnmbfkFQQo8vwAuVyyv.jpg\",\"disposal-articles\\/May2025\\/gF331eR5xHUVqWXsSRs5.jpg\",\"disposal-articles\\/May2025\\/D6awocJoF6sRmmSi38rT.jpg\",\"disposal-articles\\/May2025\\/Lz21Q3vSA8M5FZ4UFpqG.jpg\"]', NULL, 'Lenovo', 'L490', NULL, 'ABIDJAN', 0, '2020-02-01 00:00:00', NULL, 'LAPTOP', '1491715', 8, 256, '1', 'lenovo-l490-1491715', 1, '2025-05-19 11:04:56', '2025-05-06 12:11:00'),
(136, '3', 'Lenovo L480 151603', 34000, 'Utilisable', 'Les images peuvent ne pas refléter l\'état réel des articles en vente. Tous les articles sont vendus tels quels. Pas de remboursement, pas d\'échange.\r\nLa possibilité est offerte à toute personne de passer sur les différents sites pour vérifier l\'état des articles dans la période indiquée.', 'disposal-articles/May2025/GkiIRT8gSQklllln90Wn.jpg', '[\"disposal-articles\\/May2025\\/WQcZed1FtmEgXK1tkcez.jpg\",\"disposal-articles\\/May2025\\/Wy2URBoLQBAPomQSx59T.jpg\",\"disposal-articles\\/May2025\\/iJUj6KUdcXzAi0nw5zyt.jpg\",\"disposal-articles\\/May2025\\/5b0AwWqT7kNA1s5Fbm3g.jpg\"]', NULL, 'Lenovo', 'L480', NULL, 'ABIDJAN', 0, '2018-02-10 00:00:00', NULL, 'LAPTOP', '151603', 8, 256, '1', 'lenovo-l480-151603', 1, '2025-05-19 11:04:50', '2025-05-06 12:11:00'),
(137, '3', 'Lenovo L490 1491799', 98000, 'Utilisable', 'Les images peuvent ne pas refléter l\'état réel des articles en vente. Tous les articles sont vendus tels quels. Pas de remboursement, pas d\'échange.\r\nLa possibilité est offerte à toute personne de passer sur les différents sites pour vérifier l\'état des articles dans la période indiquée.', 'disposal-articles/May2025/garb0UMxxDhLU6tQU27u.jpg', '[\"disposal-articles\\/May2025\\/XuyFmhru8W0J7ddaMuut.jpg\",\"disposal-articles\\/May2025\\/aeGtZ91HEJmpwzm6UMHs.jpg\",\"disposal-articles\\/May2025\\/WnueUfRkPMau4g5N7qfu.jpg\",\"disposal-articles\\/May2025\\/IrWqRL1lfuNzFQq4LAHf.jpg\"]', NULL, 'Lenovo', 'L490', NULL, 'ABIDJAN', 0, '2022-02-21 00:00:00', NULL, 'LAPTOP', '1491799', 8, 256, '1', 'lenovo-l490-1491799', 1, '2025-05-19 11:06:25', '2025-05-06 12:11:00'),
(138, '3', 'Lenovo L490 176103', 98000, 'Utilisable', 'Les images peuvent ne pas refléter l\'état réel des articles en vente. Tous les articles sont vendus tels quels. Pas de remboursement, pas d\'échange.\r\nLa possibilité est offerte à toute personne de passer sur les différents sites pour vérifier l\'état des articles dans la période indiquée.', 'disposal-articles/May2025/S1Pv2yMhfzOYEW4vtlZM.jpg', '[\"disposal-articles\\/May2025\\/PgE48v6IAauOpS3Vh82G.jpg\",\"disposal-articles\\/May2025\\/e4BPEZBrxcaDyu7qrwYt.jpg\",\"disposal-articles\\/May2025\\/LbxDZBa4EqRlnSolYCz3.jpg\",\"disposal-articles\\/May2025\\/iofBhaZBQdZdpzpz4mkY.jpg\"]', NULL, 'Lenovo', 'L490', NULL, 'ABIDJAN', 0, '2020-07-24 00:00:00', NULL, 'LAPTOP', '176103', 8, 256, '1', 'lenovo-l490-176103', 1, '2025-05-19 11:06:15', '2025-05-06 12:11:00'),
(139, '3', 'Lenovo L490 1491797', 98000, 'Utilisable', 'Les images peuvent ne pas refléter l\'état réel des articles en vente. Tous les articles sont vendus tels quels. Pas de remboursement, pas d\'échange.\r\nLa possibilité est offerte à toute personne de passer sur les différents sites pour vérifier l\'état des articles dans la période indiquée.', 'disposal-articles/May2025/tm1I8l0YgST6ssxhr9no.jpg', '[\"disposal-articles\\/May2025\\/MvLf6kYZ86KpCyJHMZz8.jpg\",\"disposal-articles\\/May2025\\/AWccJnke23mavbKrT8oi.jpg\",\"disposal-articles\\/May2025\\/R4aKhKbvKPAJvs5kAmXp.jpg\",\"disposal-articles\\/May2025\\/xDVY66yUdG7b2dQjDKOU.jpg\"]', NULL, 'Lenovo', 'L490', NULL, 'ABIDJAN', 0, '2025-05-08 00:00:00', NULL, 'LAPTOP', '1491797', 8, 256, '1', 'lenovo-l490-1491797', 1, '2025-05-19 11:06:09', '2025-05-06 12:11:00'),
(140, '3', 'Lenovo L490 1491763', 98000, 'Utilisable', 'Les images peuvent ne pas refléter l\'état réel des articles en vente. Tous les articles sont vendus tels quels. Pas de remboursement, pas d\'échange.\r\nLa possibilité est offerte à toute personne de passer sur les différents sites pour vérifier l\'état des articles dans la période indiquée.', 'disposal-articles/May2025/SNQzH2mtmAh3bVUue04H.jpg', '[\"disposal-articles\\/May2025\\/Rdzt0JFwNFNl21hAxPqU.jpg\",\"disposal-articles\\/May2025\\/IRyNTT67RiflAxABjzzN.jpg\",\"disposal-articles\\/May2025\\/irTAAz7Uz4ozCB90BGeg.jpg\",\"disposal-articles\\/May2025\\/szVQGJi5nj8diTn8xmhk.jpg\"]', NULL, 'Lenovo', 'L490', NULL, 'ABIDJAN', 0, '2025-05-08 00:00:00', NULL, 'LAPTOP', '1491763', 8, 256, '1', 'lenovo-l490-1491763', 1, '2025-05-19 11:06:04', '2025-05-06 12:11:00'),
(141, '3', 'Lenovo L490 1491784', 98000, 'Utilisable', 'Les images peuvent ne pas refléter l\'état réel des articles en vente. Tous les articles sont vendus tels quels. Pas de remboursement, pas d\'échange.\r\nLa possibilité est offerte à toute personne de passer sur les différents sites pour vérifier l\'état des articles dans la période indiquée.', 'disposal-articles/May2025/SjSjUDSxXm2mldF3K76P.jpg', '[\"disposal-articles\\/May2025\\/Fo5TukhPs6AXddBa7SWU.jpg\",\"disposal-articles\\/May2025\\/W9AuIci0im6PjqW236OX.jpg\",\"disposal-articles\\/May2025\\/AAWJCosXO8hgE7z3pceg.jpg\",\"disposal-articles\\/May2025\\/zbTNkf8bNmuaslhFSJsq.jpg\"]', NULL, 'Lenovo', 'L490', NULL, 'ABIDJAN', 0, '2025-05-08 00:00:00', NULL, 'LAPTOP', '1491784', 8, 256, '1', 'lenovo-l490-1491784', 1, '2025-05-19 11:07:44', '2025-05-06 12:11:00'),
(142, '3', 'Lenovo L490 1491746', 98000, 'Utilisable', 'Les images peuvent ne pas refléter l\'état réel des articles en vente. Tous les articles sont vendus tels quels. Pas de remboursement, pas d\'échange.\r\nLa possibilité est offerte à toute personne de passer sur les différents sites pour vérifier l\'état des articles dans la période indiquée.', 'disposal-articles/May2025/exc33BV7rwlbFABmzFTd.jpg', '[\"disposal-articles\\/May2025\\/ztCgzigXmIkdCDoajg2F.jpg\",\"disposal-articles\\/May2025\\/SpTrlxVbwOTcAbHYVdnc.jpg\",\"disposal-articles\\/May2025\\/5PjmFnlUMReW0z29zuqW.jpg\",\"disposal-articles\\/May2025\\/EgqPABh0Wjfm5qtHjp9I.jpg\"]', NULL, 'Lenovo', 'L490', NULL, 'ABIDJAN', 0, '2020-02-01 00:00:00', NULL, 'LAPTOP', '1491746', 8, 256, '1', 'lenovo-l490-1491746', 1, '2025-05-19 11:07:36', '2025-05-06 12:11:00'),
(143, '3', 'Lenovo X390 1491832', 75000, 'Utilisable', 'Les images peuvent ne pas refléter l\'état réel des articles en vente. Tous les articles sont vendus tels quels. Pas de remboursement, pas d\'échange.\r\nLa possibilité est offerte à toute personne de passer sur les différents sites pour vérifier l\'état des articles dans la période indiquée.', 'disposal-articles/May2025/inJVJuviGK0z9oO3Roxm.jpg', '[\"disposal-articles\\/May2025\\/fvXbpzZqNuyPW6cCQ06O.jpg\",\"disposal-articles\\/May2025\\/siG0KM7PqkgZKvQsH6y9.jpg\",\"disposal-articles\\/May2025\\/GCUNnfTlWyCWTtaD98P5.jpg\"]', NULL, 'Lenovo', 'X390', NULL, 'ABIDJAN', 0, '2025-05-08 00:00:00', NULL, 'LAPTOP', '1491832', 8, 256, '1', 'lenovo-x390-1491832', 1, '2025-05-19 11:07:31', '2025-05-06 12:11:00'),
(144, '3', 'Lenovo L490 1491805', 98000, 'Utilisable', 'Les images peuvent ne pas refléter l\'état réel des articles en vente. Tous les articles sont vendus tels quels. Pas de remboursement, pas d\'échange.\r\nLa possibilité est offerte à toute personne de passer sur les différents sites pour vérifier l\'état des articles dans la période indiquée.', 'disposal-articles/May2025/WVPC9xGBaIgzE0LyLO43.jpg', '[\"disposal-articles\\/May2025\\/coqiV3QCSvNObTtDAOvE.jpg\",\"disposal-articles\\/May2025\\/LNdoTFoBWhkOgkSFmrlS.jpg\",\"disposal-articles\\/May2025\\/t258ndSCbrilxlQmHqDz.jpg\",\"disposal-articles\\/May2025\\/vyL6s6AXoZx92ZFiKsKv.jpg\"]', NULL, 'Lenovo', 'L490', NULL, 'ABIDJAN', 0, '2020-02-01 00:00:00', NULL, 'LAPTOP', '1491805', 8, 256, '1', 'lenovo-l490-1491805', 1, '2025-05-19 11:07:27', '2025-05-06 12:11:00'),
(145, '3', 'Lenovo L490 1491781', 98000, 'Utilisable', 'Les images peuvent ne pas refléter l\'état réel des articles en vente. Tous les articles sont vendus tels quels. Pas de remboursement, pas d\'échange.\r\nLa possibilité est offerte à toute personne de passer sur les différents sites pour vérifier l\'état des articles dans la période indiquée.', 'disposal-articles/May2025/Ru1uoAiHyQnFM9AQocn3.jpg', '[\"disposal-articles\\/May2025\\/ZIpqDihbQP4BCAOmCuBI.jpg\",\"disposal-articles\\/May2025\\/H1zSUKnS29ezF2ZLNfor.jpg\",\"disposal-articles\\/May2025\\/a097dlHeNcG8JUSjgCju.jpg\",\"disposal-articles\\/May2025\\/w6qnhvgPf9FVTp7ALobk.jpg\"]', NULL, 'Lenovo', 'L490', NULL, 'ABIDJAN', 0, '2020-02-01 00:00:00', NULL, 'LAPTOP', '1491781', 8, 256, '1', 'lenovo-l490-1491781', 1, '2025-05-19 11:08:52', '2025-05-06 12:11:00'),
(146, '3', 'Lenovo X390 1491837', 75000, 'Utilisable', 'Les images peuvent ne pas refléter l\'état réel des articles en vente. Tous les articles sont vendus tels quels. Pas de remboursement, pas d\'échange.\r\nLa possibilité est offerte à toute personne de passer sur les différents sites pour vérifier l\'état des articles dans la période indiquée.', 'disposal-articles/May2025/Orb6KmSyytdHjf6FdKMX.jpg', '[\"disposal-articles\\/May2025\\/9WyJn99Rrgi4Lcfnl0OX.jpg\",\"disposal-articles\\/May2025\\/LsTm3uxAYTRuZontw87K.jpg\",\"disposal-articles\\/May2025\\/3GNMrvKLHGvmkTG7bhwv.jpg\"]', NULL, 'Lenovo', 'X390', NULL, 'ABIDJAN', 0, '2020-02-01 00:00:00', NULL, 'LAPTOP', '1491837', 8, 256, '1', 'lenovo-x390-1491837', 1, '2025-05-19 11:08:43', '2025-05-06 12:11:00'),
(147, '3', 'HUAWEI LIVEBOX RZ2 104017', 20000, 'Utilisable', 'Les images peuvent ne pas refléter l\'état réel des articles en vente. Tous les articles sont vendus tels quels. Pas de remboursement, pas d\'échange.\r\nLa possibilité est offerte à toute personne de passer sur les différents sites pour vérifier l\'état des articles dans la période indiquée.', '', NULL, NULL, 'HUAWEI', 'LIVEBOX RZ2', NULL, 'ABIDJAN', 0, '3/31/2022', NULL, 'BOX INTERNET', '104017', 0, 0, '1', 'huawei-livebox-rz2-104017', 1, '2025-05-21 11:24:23', '2025-05-06 12:11:00'),
(148, '3', 'HUAWEI B612-233 176438', 20000, 'Utilisable', 'Les images peuvent ne pas refléter l\'état réel des articles en vente. Tous les articles sont vendus tels quels. Pas de remboursement, pas d\'échange.\r\nLa possibilité est offerte à toute personne de passer sur les différents sites pour vérifier l\'état des articles dans la période indiquée.', '', NULL, NULL, 'HUAWEI', 'B612-233', NULL, 'ABIDJAN', 0, '3/31/2022', NULL, 'BOX INTERNET', '176438', 0, 0, '1', 'huawei-b612-233-176438', 1, '2025-05-21 11:24:16', '2025-05-06 12:11:00'),
(149, '3', 'HUAWEI B315s-22 151661', 20000, 'Utilisable', 'Les images peuvent ne pas refléter l\'état réel des articles en vente. Tous les articles sont vendus tels quels. Pas de remboursement, pas d\'échange.\r\nLa possibilité est offerte à toute personne de passer sur les différents sites pour vérifier l\'état des articles dans la période indiquée.', '', NULL, NULL, 'HUAWEI', 'B315s-22', NULL, 'ABIDJAN', 0, '3/31/2022', NULL, 'BOX INTERNET', '151661', 0, 0, '1', 'huawei-b315s-22-151661', 1, '2025-05-21 11:24:11', '2025-05-06 12:11:00'),
(150, '3', 'LENOVO M720Q 176287', 120000, 'Utilisable', 'Les images peuvent ne pas refléter l\'état réel des articles en vente. Tous les articles sont vendus tels quels. Pas de remboursement, pas d\'échange.\r\nLa possibilité est offerte à toute personne de passer sur les différents sites pour vérifier l\'état des articles dans la période indiquée.', '', NULL, NULL, 'LENOVO', 'M720Q', NULL, 'ABIDJAN', 0, '3/31/2022', NULL, 'DESKTOP', '176287', 8, 256, '1', 'lenovo-m720q-176287', 1, '2025-05-21 11:24:05', '2025-05-06 12:11:00'),
(151, '3', 'HP PRO4500fn1 103767', 120000, 'Utilisable', 'Les images peuvent ne pas refléter l\'état réel des articles en vente. Tous les articles sont vendus tels quels. Pas de remboursement, pas d\'échange.\r\nLa possibilité est offerte à toute personne de passer sur les différents sites pour vérifier l\'état des articles dans la période indiquée.', '', NULL, NULL, 'HP', 'PRO4500fn1', NULL, 'ABIDJAN', 0, '3/31/2022', NULL, 'SCANNER', '103767', 0, 0, '1', 'hp-pro4500fn1-103767', 1, '2025-05-21 11:25:12', '2025-05-06 12:11:00'),
(152, '3', 'HP 250G7 176501', 90000, 'Utilisable', 'Les images peuvent ne pas refléter l\'état réel des articles en vente. Tous les articles sont vendus tels quels. Pas de remboursement, pas d\'échange.\r\nLa possibilité est offerte à toute personne de passer sur les différents sites pour vérifier l\'état des articles dans la période indiquée.', 'disposal-articles/May2025/wCh42g0CkHIvf2GemZ4a.png', NULL, NULL, 'HP', '250G7', NULL, 'ABIDJAN', 0, '2024-01-02 00:00:00', NULL, 'LAPTOP', '176501', 8, 256, '1', 'hp-250g7-176501', 1, '2025-05-21 11:11:56', '2025-05-06 12:11:00'),
(153, '3', 'LENOVO L490 1491767', 98000, 'Utilisable', 'Les images peuvent ne pas refléter l\'état réel des articles en vente. Tous les articles sont vendus tels quels. Pas de remboursement, pas d\'échange.\r\nLa possibilité est offerte à toute personne de passer sur les différents sites pour vérifier l\'état des articles dans la période indiquée.', 'disposal-articles/May2025/HcY6qIdtKfU0iK2XAuj8.jpg', '[\"disposal-articles\\/May2025\\/uvKnFmLlXZ6dnDww09uu.jpg\",\"disposal-articles\\/May2025\\/0tu2SdFMdSUaoH8A9wF8.jpg\",\"disposal-articles\\/May2025\\/uC4CUJa2iwXfi2e5npW4.jpg\",\"disposal-articles\\/May2025\\/gJwKlmGy3UcOPLHvrKf8.jpg\"]', NULL, 'LENOVO', 'L490', NULL, 'ABIDJAN', 0, '2022-03-31 00:00:00', NULL, 'LAPTOP', '1491767', 8, 256, '1', 'lenovo-l490-1491767', 1, '2025-05-21 11:11:46', '2025-05-06 12:11:00'),
(154, '3', 'LENOVO L490 1491733', 98000, 'Utilisable', 'Les images peuvent ne pas refléter l\'état réel des articles en vente. Tous les articles sont vendus tels quels. Pas de remboursement, pas d\'échange.\r\nLa possibilité est offerte à toute personne de passer sur les différents sites pour vérifier l\'état des articles dans la période indiquée.', 'disposal-articles/May2025/1znP6XVCh5tjyugFYOe6.jpg', '[\"disposal-articles\\/May2025\\/3hNR57s46KIBLKh2E2jM.jpg\",\"disposal-articles\\/May2025\\/g9xFbSoZUoKaK10bTKjX.jpg\",\"disposal-articles\\/May2025\\/YSb4ZpRAY4dnNKbzD7OS.jpg\",\"disposal-articles\\/May2025\\/BrJk7ZhZ6o0qF6lpYrya.jpg\"]', NULL, 'LENOVO', 'L490', NULL, 'ABIDJAN', 0, '2022-03-31 00:00:00', NULL, 'LAPTOP', '1491733', 8, 256, '1', 'lenovo-l490-1491733', 1, '2025-05-21 11:11:38', '2025-05-06 12:11:00'),
(155, '3', 'LENOVO L490 1491802', 98000, 'Utilisable', 'Les images peuvent ne pas refléter l\'état réel des articles en vente. Tous les articles sont vendus tels quels. Pas de remboursement, pas d\'échange.\r\nLa possibilité est offerte à toute personne de passer sur les différents sites pour vérifier l\'état des articles dans la période indiquée.', 'disposal-articles/May2025/s6qzFp6j31Ci0oyzY3W5.jpg', '[\"disposal-articles\\/May2025\\/zz7pyrqD7rTTRXHZi4yg.jpg\",\"disposal-articles\\/May2025\\/MdfQQivSd9Gck7OlzvNm.jpg\",\"disposal-articles\\/May2025\\/zVOcypNZcFHadqMd80YM.jpg\",\"disposal-articles\\/May2025\\/ckCrYQDHlmMU0BttsGs5.jpg\"]', NULL, 'LENOVO', 'L490', NULL, 'ABIDJAN', 0, '2022-03-31 00:00:00', NULL, 'LAPTOP', '1491802', 8, 256, '1', 'lenovo-l490-1491802', 1, '2025-05-21 11:11:27', '2025-05-06 12:11:00'),
(156, '3', 'LENOVO L490 1491813', 98000, 'Utilisable', 'Les images peuvent ne pas refléter l\'état réel des articles en vente. Tous les articles sont vendus tels quels. Pas de remboursement, pas d\'échange.\r\nLa possibilité est offerte à toute personne de passer sur les différents sites pour vérifier l\'état des articles dans la période indiquée.', 'disposal-articles/May2025/CA35kg2A4AYExhuxOpoY.jpg', '[\"disposal-articles\\/May2025\\/vhZ7FWqL6vD8bJARWw3D.jpg\",\"disposal-articles\\/May2025\\/2zEHhe9mGCQwEMJ2QNeo.jpg\",\"disposal-articles\\/May2025\\/YoGYgbi6BAOOhbK7W1Dg.jpg\",\"disposal-articles\\/May2025\\/x2NxCGjmXKRAlVy0Wonj.jpg\"]', NULL, 'LENOVO', 'L490', NULL, 'ABIDJAN', 0, '2022-03-31 00:00:00', NULL, 'LAPTOP', '1491813', 8, 256, '1', 'lenovo-l490-1491813', 1, '2025-05-21 11:12:57', '2025-05-06 12:11:00'),
(157, '3', 'LENOVO X390 1491806', 75000, 'Utilisable', 'Les images peuvent ne pas refléter l\'état réel des articles en vente. Tous les articles sont vendus tels quels. Pas de remboursement, pas d\'échange.\r\nLa possibilité est offerte à toute personne de passer sur les différents sites pour vérifier l\'état des articles dans la période indiquée.', 'disposal-articles/May2025/GIhcJuhbuQDgKESyTahN.jpg', '[\"disposal-articles\\/May2025\\/V9PuwtxJbftSg0vLSQuW.jpg\",\"disposal-articles\\/May2025\\/dVxMMppry3SBBw6AEjat.jpg\",\"disposal-articles\\/May2025\\/dw6nVXdcW7EqZD8xslst.jpg\"]', NULL, 'LENOVO', 'X390', NULL, 'ABIDJAN', 0, '2022-03-31 00:00:00', NULL, 'LAPTOP', '1491806', 8, 256, '1', 'lenovo-x390-1491806', 1, '2025-05-21 11:12:51', '2025-05-06 12:11:00'),
(158, '3', 'LENOVO L490 1491808', 98000, 'Utilisable', 'Les images peuvent ne pas refléter l\'état réel des articles en vente. Tous les articles sont vendus tels quels. Pas de remboursement, pas d\'échange.\r\nLa possibilité est offerte à toute personne de passer sur les différents sites pour vérifier l\'état des articles dans la période indiquée.', 'disposal-articles/May2025/XEOjm68Fy64I8S8GFzsS.jpg', '[\"disposal-articles\\/May2025\\/KsehBeTB7RyMgJJT6INw.jpg\",\"disposal-articles\\/May2025\\/lLcAp3RKVk6GI8ilFZwJ.jpg\",\"disposal-articles\\/May2025\\/u1PBWRkr8gvtnvbePk2R.jpg\",\"disposal-articles\\/May2025\\/j671FL6Y7ORDmcEr8OOq.jpg\"]', NULL, 'LENOVO', 'L490', NULL, 'ABIDJAN', 0, '2022-03-31 00:00:00', NULL, NULL, '1491808', 8, 256, '1', 'lenovo-l490-1491808', 1, '2025-05-21 11:12:44', '2025-05-06 12:11:00'),
(159, '3', 'LENOVO L490 1491752', 98000, 'Utilisable', 'Les images peuvent ne pas refléter l\'état réel des articles en vente. Tous les articles sont vendus tels quels. Pas de remboursement, pas d\'échange.\r\nLa possibilité est offerte à toute personne de passer sur les différents sites pour vérifier l\'état des articles dans la période indiquée.', 'disposal-articles/May2025/BSK0Qi1D3oHlhU4ZJsec.jpg', '[\"disposal-articles\\/May2025\\/HvYjkU0unLGCZlEMO6Wc.jpg\",\"disposal-articles\\/May2025\\/fhl4VXAPd3le7zHh8nJj.jpg\",\"disposal-articles\\/May2025\\/S9tnvFNjZHOM0pdhdeqm.jpg\",\"disposal-articles\\/May2025\\/i2PxgWE6kLg6elF8Dy3R.jpg\"]', NULL, 'LENOVO', 'L490', NULL, 'ABIDJAN', 0, '2022-03-31 00:00:00', NULL, NULL, '1491752', 8, 256, '1', 'lenovo-l490-1491752', 1, '2025-05-21 11:12:37', '2025-05-06 12:11:00'),
(160, '3', 'LENOVO L490 1491693', 98000, 'Utilisable', 'Les images peuvent ne pas refléter l\'état réel des articles en vente. Tous les articles sont vendus tels quels. Pas de remboursement, pas d\'échange.\r\nLa possibilité est offerte à toute personne de passer sur les différents sites pour vérifier l\'état des articles dans la période indiquée.', 'disposal-articles/May2025/ZRTYITCBida4LsUpwTPI.jpg', '[\"disposal-articles\\/May2025\\/WAFCb89Hk8N3X9O5g3F8.jpg\",\"disposal-articles\\/May2025\\/8EV2YXLgK2B0RQcZuzod.jpg\",\"disposal-articles\\/May2025\\/zgIKtTbuskxj9jX2V6x4.jpg\",\"disposal-articles\\/May2025\\/N9TTIp2tVC6dwBzdva1r.jpg\"]', NULL, 'LENOVO', 'L490', NULL, 'ABIDJAN', 0, '2022-03-31 00:00:00', NULL, NULL, '1491693', 8, 256, '1', 'lenovo-l490-1491693', 1, '2025-05-21 11:14:15', '2025-05-06 12:11:00'),
(161, '3', 'LENOVO L490 1491760', 98000, 'Utilisable', 'Les images peuvent ne pas refléter l\'état réel des articles en vente. Tous les articles sont vendus tels quels. Pas de remboursement, pas d\'échange.\r\nLa possibilité est offerte à toute personne de passer sur les différents sites pour vérifier l\'état des articles dans la période indiquée.', 'disposal-articles/May2025/n2mwb3ls3PkZTU4UZCxu.jpg', '[\"disposal-articles\\/May2025\\/ORWWVc0cwvOaMdkk7arS.jpg\",\"disposal-articles\\/May2025\\/OdAGYmGsv4QWlqCdowXx.jpg\",\"disposal-articles\\/May2025\\/8S2k8Gmfvvwvt7GwS5ty.jpg\",\"disposal-articles\\/May2025\\/nIHdJtnGmRaWel6lcfYd.jpg\"]', NULL, 'LENOVO', 'L490', NULL, 'ABIDJAN', 0, '2022-03-31 00:00:00', NULL, NULL, '1491760', 8, 256, '1', 'lenovo-l490-1491760', 1, '2025-05-21 11:14:05', '2025-05-06 12:11:00'),
(162, '3', 'LENOVO X390 1491788', 75000, 'Utilisable', 'Les images peuvent ne pas refléter l\'état réel des articles en vente. Tous les articles sont vendus tels quels. Pas de remboursement, pas d\'échange.\r\nLa possibilité est offerte à toute personne de passer sur les différents sites pour vérifier l\'état des articles dans la période indiquée.', 'disposal-articles/May2025/b5oWvwS1NXDBjBKgZL2u.jpg', '[\"disposal-articles\\/May2025\\/3LcCJlv3hewvsZk2ip0E.jpg\",\"disposal-articles\\/May2025\\/YdUyxo5CYOUsmILV5D4Y.jpg\",\"disposal-articles\\/May2025\\/ZrcBl13dldwJIzszt0Av.jpg\"]', NULL, 'LENOVO', 'X390', NULL, 'ABIDJAN', 0, '2022-03-31 00:00:00', NULL, NULL, '1491788', 8, 256, '1', 'lenovo-x390-1491788', 1, '2025-05-21 11:13:58', '2025-05-06 12:11:00'),
(163, '3', 'LENOVO X390 1491803', 75000, 'Utilisable', 'Les images peuvent ne pas refléter l\'état réel des articles en vente. Tous les articles sont vendus tels quels. Pas de remboursement, pas d\'échange.\r\nLa possibilité est offerte à toute personne de passer sur les différents sites pour vérifier l\'état des articles dans la période indiquée.', 'disposal-articles/May2025/ycLUSHJWItz8r020BlxL.jpg', '[\"disposal-articles\\/May2025\\/4aNvgb13DF5ccy5uTIQ5.jpg\",\"disposal-articles\\/May2025\\/8jaL2xTwwkrHreuRows6.jpg\",\"disposal-articles\\/May2025\\/Az4q4Uw2jQBL7hexd0P5.jpg\"]', NULL, 'LENOVO', 'X390', NULL, 'ABIDJAN', 0, '2022-03-31 00:00:00', NULL, NULL, '1491803', 8, 256, '1', 'lenovo-x390-1491803', 1, '2025-05-21 11:13:51', '2025-05-06 12:11:00'),
(164, '3', 'LENOVO L490 1491766', 98000, 'Utilisable', 'Les images peuvent ne pas refléter l\'état réel des articles en vente. Tous les articles sont vendus tels quels. Pas de remboursement, pas d\'échange.\r\nLa possibilité est offerte à toute personne de passer sur les différents sites pour vérifier l\'état des articles dans la période indiquée.', 'disposal-articles/May2025/azhtcuRQF3Hsjts8X80J.jpg', '[\"disposal-articles\\/May2025\\/Aci7UJYy6a5scUjw3LDk.jpg\",\"disposal-articles\\/May2025\\/uoKF16LxlQCaZx1Hk7wJ.jpg\",\"disposal-articles\\/May2025\\/ydOVqf3arN32In04bNks.jpg\",\"disposal-articles\\/May2025\\/aJmQopmWW1DUgumw7bhN.jpg\"]', NULL, 'LENOVO', 'L490', NULL, 'ABIDJAN', 0, '2022-03-31 00:00:00', NULL, NULL, '1491766', 8, 256, '1', 'lenovo-l490-1491766', 1, '2025-05-21 11:15:28', '2025-05-06 12:11:00'),
(165, '3', 'LENOVO L490 1491712', 98000, 'Utilisable', 'Les images peuvent ne pas refléter l\'état réel des articles en vente. Tous les articles sont vendus tels quels. Pas de remboursement, pas d\'échange.\r\nLa possibilité est offerte à toute personne de passer sur les différents sites pour vérifier l\'état des articles dans la période indiquée.', 'disposal-articles/May2025/CTwrnNfsmXlFDgAoHEUC.jpg', '[\"disposal-articles\\/May2025\\/txExsoEkXNVLvFgjej0C.jpg\",\"disposal-articles\\/May2025\\/vb7j9UMuc7okKFEuUAsA.jpg\",\"disposal-articles\\/May2025\\/4Z8d2l66RpOcWyezejzw.jpg\",\"disposal-articles\\/May2025\\/cb2zWTVyDwRlDhT6ld6L.jpg\"]', NULL, 'LENOVO', 'L490', NULL, 'ABIDJAN', 0, '2022-03-31 00:00:00', NULL, NULL, '1491712', 8, 256, '1', 'lenovo-l490-1491712', 1, '2025-05-21 11:15:22', '2025-05-06 12:11:00'),
(166, '3', 'LENOVO L490 1491755', 98000, 'Utilisable', 'Les images peuvent ne pas refléter l\'état réel des articles en vente. Tous les articles sont vendus tels quels. Pas de remboursement, pas d\'échange.\r\nLa possibilité est offerte à toute personne de passer sur les différents sites pour vérifier l\'état des articles dans la période indiquée.', 'disposal-articles/May2025/KoUFJwwCIZOftTXriWv4.jpg', '[\"disposal-articles\\/May2025\\/58ZBSnRPQeU6JdNvR2Wh.jpg\",\"disposal-articles\\/May2025\\/H3kp4jv9YndG9JpxY3l6.jpg\",\"disposal-articles\\/May2025\\/GyXZAZAL6Jy4uP0y5PGB.jpg\",\"disposal-articles\\/May2025\\/mxaKpox6r180vMOmYCpD.jpg\"]', NULL, 'LENOVO', 'L490', NULL, 'ABIDJAN', 0, '2022-03-31 00:00:00', NULL, NULL, '1491755', 8, 256, '1', 'lenovo-l490-1491755', 1, '2025-05-21 11:15:15', '2025-05-06 12:11:00'),
(167, '3', 'LENOVO L480 152319', 98000, 'Utilisable', 'Les images peuvent ne pas refléter l\'état réel des articles en vente. Tous les articles sont vendus tels quels. Pas de remboursement, pas d\'échange.\r\nLa possibilité est offerte à toute personne de passer sur les différents sites pour vérifier l\'état des articles dans la période indiquée.', 'disposal-articles/May2025/0pHhhEl6jueIugrPyTWg.jpg', '[\"disposal-articles\\/May2025\\/1XvOWq2pfbrbupEO5KYU.jpg\",\"disposal-articles\\/May2025\\/RDuZicK9jSTXLrLE9auS.jpg\",\"disposal-articles\\/May2025\\/RvuAC3e66OoXECGXQzQq.jpg\",\"disposal-articles\\/May2025\\/hlEg3wMsl4P7ffsQqFNu.jpg\"]', NULL, 'LENOVO', 'L480', NULL, 'ABIDJAN', 0, '2024-03-21 00:00:00', NULL, NULL, '152319', 8, 256, '1', 'lenovo-l480-152319', 1, '2025-05-21 11:15:07', '2025-05-06 12:11:00'),
(168, '3', 'LENOVO i3 95368', 75000, 'Utilisable', 'Les images peuvent ne pas refléter l\'état réel des articles en vente. Tous les articles sont vendus tels quels. Pas de remboursement, pas d\'échange.\r\nLa possibilité est offerte à toute personne de passer sur les différents sites pour vérifier l\'état des articles dans la période indiquée.', '', NULL, NULL, 'LENOVO', 'i3', NULL, 'MAN', 0, '12/16/2023', NULL, 'LAPTOP', '95368', 8, 256, '1', 'lenovo-i3-95368', 1, '2025-05-19 10:33:45', '2025-05-06 12:11:00'),
(169, '3', 'HP 250 G6 176503', 90000, 'Utilisable', 'Les images peuvent ne pas refléter l\'état réel des articles en vente. Tous les articles sont vendus tels quels. Pas de remboursement, pas d\'échange.\r\nLa possibilité est offerte à toute personne de passer sur les différents sites pour vérifier l\'état des articles dans la période indiquée.', 'disposal-articles/May2025/fR62Oc7zsVDplQgszPZv.jpg', '[\"disposal-articles\\/May2025\\/fpqehn8349F9ZNIKGHzf.jpg\",\"disposal-articles\\/May2025\\/2fcf9mRzaxCYsPJEKLBj.jpg\",\"disposal-articles\\/May2025\\/G7rreWfpBnLyGiYwFymZ.jpg\"]', NULL, 'HP', NULL, NULL, 'ABIDJAN', 0, '3/31/2022', NULL, NULL, '176503', 8, 256, '1', 'hp-250-g6-176503', 1, '2025-05-21 11:16:35', '2025-05-06 12:11:00'),
(170, '3', 'LENOVO X280 152210', 65000, 'Utilisable', 'Les images peuvent ne pas refléter l\'état réel des articles en vente. Tous les articles sont vendus tels quels. Pas de remboursement, pas d\'échange.\r\nLa possibilité est offerte à toute personne de passer sur les différents sites pour vérifier l\'état des articles dans la période indiquée.', 'disposal-articles/May2025/13S2jQqqpiTbYFfRBRK3.jpg', '[\"disposal-articles\\/May2025\\/pYuh6cEYaHgKAtzzegET.jpg\",\"disposal-articles\\/May2025\\/p6Qmt6dqsEzwkGvzjLSk.jpg\",\"disposal-articles\\/May2025\\/TyMUbhQvGOKr5zQk1h8B.jpg\",\"disposal-articles\\/May2025\\/kFQZIc34twd1uVvrPqGj.jpg\"]', NULL, 'LENOVO', 'X280', NULL, 'ABIDJAN', 0, '2022-03-31 00:00:00', NULL, NULL, '152210', 8, 256, '1', 'lenovo-x280-152210', 1, '2025-05-21 11:16:14', '2025-05-06 12:11:00'),
(171, '3', 'HP HP 250 G6 152350', 90000, 'Utilisable', 'Les images peuvent ne pas refléter l\'état réel des articles en vente. Tous les articles sont vendus tels quels. Pas de remboursement, pas d\'échange.\r\nLa possibilité est offerte à toute personne de passer sur les différents sites pour vérifier l\'état des articles dans la période indiquée.', 'disposal-articles/May2025/aavv5QRczD9QiMwouzDw.jpg', '[\"disposal-articles\\/May2025\\/suzY6Yp6yf7qtCd9rqdq.jpg\",\"disposal-articles\\/May2025\\/ERxciUDqTNQXR8PrgGtJ.jpg\",\"disposal-articles\\/May2025\\/F4FzYNKIgsmVebVq6m2t.jpg\"]', NULL, 'HP', 'HP 250 G6', NULL, 'ABIDJAN', 0, '2022-03-31 00:00:00', NULL, NULL, '152350', 8, 256, '1', 'hp-hp-250-g6-152350', 1, '2025-05-21 11:16:08', '2025-05-06 12:11:00'),
(172, '3', 'HP 250 G6 176497', 90000, 'Utilisable', 'Les images peuvent ne pas refléter l\'état réel des articles en vente. Tous les articles sont vendus tels quels. Pas de remboursement, pas d\'échange.\r\nLa possibilité est offerte à toute personne de passer sur les différents sites pour vérifier l\'état des articles dans la période indiquée.', 'disposal-articles/May2025/RxpuWBxRgVUyl7R0eBx6.jpg', '[\"disposal-articles\\/May2025\\/jgYzqh7mGvhJCcUT7K4g.jpg\",\"disposal-articles\\/May2025\\/tBONRpRSns3ynwUaxAKi.jpg\",\"disposal-articles\\/May2025\\/z9UavdCI508Gummr4JvO.jpg\"]', NULL, 'HP', NULL, NULL, 'ABIDJAN', 0, '3/31/2022', NULL, NULL, '176497', 8, 256, '1', 'hp-250-g6-176497', 1, '2025-05-21 11:16:01', '2025-05-06 12:11:00'),
(173, '3', 'LENOVO L480 152257', 98000, 'Utilisable', 'Les images peuvent ne pas refléter l\'état réel des articles en vente. Tous les articles sont vendus tels quels. Pas de remboursement, pas d\'échange.\r\nLa possibilité est offerte à toute personne de passer sur les différents sites pour vérifier l\'état des articles dans la période indiquée.', 'disposal-articles/May2025/V6Ft9bd8VGYxo0spKLDT.jpg', '[\"disposal-articles\\/May2025\\/yYpzi1GuzaiMojp06eUP.jpg\",\"disposal-articles\\/May2025\\/pg2xgqWts2fNvIQEUWxl.jpg\",\"disposal-articles\\/May2025\\/szmgKgrjQVksS9MR118Y.jpg\",\"disposal-articles\\/May2025\\/SR9JYKmOdIlJCx6xYrJE.jpg\"]', NULL, 'LENOVO', 'L480', NULL, 'ABIDJAN', 0, '2022-03-31 00:00:00', NULL, NULL, '152257', 8, 256, '1', 'lenovo-l480-152257', 1, '2025-05-21 11:17:30', '2025-05-06 12:11:00'),
(174, '3', 'LENOVO X270 104246', 65000, 'Utilisable', 'Les images peuvent ne pas refléter l\'état réel des articles en vente. Tous les articles sont vendus tels quels. Pas de remboursement, pas d\'échange.\r\nLa possibilité est offerte à toute personne de passer sur les différents sites pour vérifier l\'état des articles dans la période indiquée.', 'disposal-articles/May2025/w6aT8DZcAq7FtVap1uVY.jpg', '[\"disposal-articles\\/May2025\\/m6fb6PZ8EOSMqGBa9NCS.jpg\",\"disposal-articles\\/May2025\\/UpnidUDMVTToGJhtzN2D.jpg\",\"disposal-articles\\/May2025\\/Po8xALaJXAw2KcFXIG6t.jpg\",\"disposal-articles\\/May2025\\/brOH0XQb8TNknIzZtxSc.jpg\",\"disposal-articles\\/May2025\\/QYP510yB25eB29EbINJ7.jpg\"]', NULL, 'LENOVO', 'X270', NULL, 'ABIDJAN', 0, '2022-03-31 00:00:00', NULL, NULL, '104246', 8, 256, '1', 'lenovo-x270-104246', 1, '2025-05-21 11:17:22', '2025-05-06 12:11:00'),
(175, '3', 'LENOVO THINK PAD X270 104048', 65000, 'Utilisable', 'Les images peuvent ne pas refléter l\'état réel des articles en vente. Tous les articles sont vendus tels quels. Pas de remboursement, pas d\'échange.\r\nLa possibilité est offerte à toute personne de passer sur les différents sites pour vérifier l\'état des articles dans la période indiquée.', 'disposal-articles/May2025/VKaAZHhLR2VAa7f66K4S.jpg', '[\"disposal-articles\\/May2025\\/fdzXkSthMFlALMjcMpsk.jpg\",\"disposal-articles\\/May2025\\/eRwN6yCFLc6L7FfKK1zW.jpg\",\"disposal-articles\\/May2025\\/9Svk0FUeX9PzYNnlj1Qd.jpg\",\"disposal-articles\\/May2025\\/0pr5Nv7V4z86rqpCotET.jpg\",\"disposal-articles\\/May2025\\/ogbPaFjQTsku6BJcb07S.jpg\"]', NULL, 'LENOVO', 'THINK PAD X270', NULL, 'ABIDJAN', 0, '2022-03-31 00:00:00', NULL, NULL, '104048', 8, 256, '1', 'lenovo-think-pad-x270-104048', 1, '2025-05-21 11:17:15', '2025-05-06 12:11:00'),
(176, '3', 'HP 250 G6 152199', 90000, 'Utilisable', 'Les images peuvent ne pas refléter l\'état réel des articles en vente. Tous les articles sont vendus tels quels. Pas de remboursement, pas d\'échange.\r\nLa possibilité est offerte à toute personne de passer sur les différents sites pour vérifier l\'état des articles dans la période indiquée.', 'disposal-articles/May2025/6DQizy9OI6BMOqet29nX.jpg', '[\"disposal-articles\\/May2025\\/VZkTE2qRx43SEfg36Lgg.jpg\",\"disposal-articles\\/May2025\\/EO9slDPVKmsIIRTaKYCT.jpg\",\"disposal-articles\\/May2025\\/B0yhwPqVhXiqpP7oKaJZ.jpg\"]', NULL, 'HP', '250 G6', NULL, 'ABIDJAN', 0, '2022-03-31 00:00:00', NULL, NULL, '152199', 8, 256, '1', 'hp-250-g6-152199', 1, '2025-05-21 11:17:07', '2025-05-06 12:11:00'),
(177, '3', 'LENOVO X270 104062', 65000, 'Utilisable', 'Les images peuvent ne pas refléter l\'état réel des articles en vente. Tous les articles sont vendus tels quels. Pas de remboursement, pas d\'échange.\r\nLa possibilité est offerte à toute personne de passer sur les différents sites pour vérifier l\'état des articles dans la période indiquée.', 'disposal-articles/May2025/rCXnLr5vGhBkWIX1ltH2.jpg', '[\"disposal-articles\\/May2025\\/l8Og5BYBLxFzPnwSVzMd.jpg\",\"disposal-articles\\/May2025\\/7nSEGudIvNs72kM1xgJb.jpg\",\"disposal-articles\\/May2025\\/9GXB5qRRdfyOEtZqSzKE.jpg\",\"disposal-articles\\/May2025\\/9B0Hc1rFRNrkKM8y35Mr.jpg\",\"disposal-articles\\/May2025\\/U2A83WQxLRYsnzMc12cp.jpg\"]', NULL, 'LENOVO', 'X270', NULL, 'ABIDJAN', 0, '2022-03-31 00:00:00', NULL, NULL, '104062', 8, 256, '1', 'lenovo-x270-104062', 1, '2025-05-21 11:18:20', '2025-05-06 12:11:00'),
(178, '3', 'LENOVO L480 152231', 98000, 'Utilisable', 'Les images peuvent ne pas refléter l\'état réel des articles en vente. Tous les articles sont vendus tels quels. Pas de remboursement, pas d\'échange.\r\nLa possibilité est offerte à toute personne de passer sur les différents sites pour vérifier l\'état des articles dans la période indiquée.', 'disposal-articles/May2025/YBWXdyVpdmpWekKH9r6a.jpg', '[\"disposal-articles\\/May2025\\/c2B2e2tWWix2jjbqVVuR.jpg\",\"disposal-articles\\/May2025\\/cdMEgbVsZjGZHOmCh5zv.jpg\",\"disposal-articles\\/May2025\\/sNCBVnK45gWBC2sfLdbF.jpg\",\"disposal-articles\\/May2025\\/v2an30SPzmIYKKYPMGiP.jpg\"]', NULL, 'LENOVO', 'L480', NULL, 'ABIDJAN', 0, '2022-03-31 00:00:00', NULL, NULL, '152231', 8, 256, '1', 'lenovo-l480-152231', 1, '2025-05-21 11:18:14', '2025-05-06 12:11:00'),
(179, '3', 'LENOVO X270 104058', 65000, 'Utilisable', 'Les images peuvent ne pas refléter l\'état réel des articles en vente. Tous les articles sont vendus tels quels. Pas de remboursement, pas d\'échange.\r\nLa possibilité est offerte à toute personne de passer sur les différents sites pour vérifier l\'état des articles dans la période indiquée.', 'disposal-articles/May2025/wv26REFCLxuL5GkttffD.jpg', '[\"disposal-articles\\/May2025\\/nLKAg2dnwRSLvm8iCpkc.jpg\",\"disposal-articles\\/May2025\\/Jy8gstscd2GiPVuVtCld.jpg\",\"disposal-articles\\/May2025\\/ugJSQg3LhZMKatXcZC0u.jpg\",\"disposal-articles\\/May2025\\/yFKZdAvOe5cI4BhpWVC8.jpg\",\"disposal-articles\\/May2025\\/MCFRMXhEu84peHpn6YHn.jpg\"]', NULL, 'LENOVO', 'X270', NULL, 'ABIDJAN', 0, '2022-03-31 00:00:00', NULL, NULL, '104058', 8, 256, '1', 'lenovo-x270-104058', 1, '2025-05-21 11:18:06', '2025-05-06 12:11:00'),
(180, '3', 'HP MFP M428FDW 176943', 120000, 'Utilisable', 'Les images peuvent ne pas refléter l\'état réel des articles en vente. Tous les articles sont vendus tels quels. Pas de remboursement, pas d\'échange.\r\nLa possibilité est offerte à toute personne de passer sur les différents sites pour vérifier l\'état des articles dans la période indiquée.', '', NULL, NULL, 'HP', 'MFP M428FDW', NULL, 'ABIDJAN', 0, '03/07/2023', NULL, 'IMPRIMANTE', '176943', 0, 0, '1', 'hp-mfp-m428fdw-176943', 1, '2025-05-21 11:25:05', '2025-05-06 12:11:00'),
(181, '3', 'HP M428 FDW 176472', 120000, 'Utilisable', 'Les images peuvent ne pas refléter l\'état réel des articles en vente. Tous les articles sont vendus tels quels. Pas de remboursement, pas d\'échange.\r\nLa possibilité est offerte à toute personne de passer sur les différents sites pour vérifier l\'état des articles dans la période indiquée.', 'disposal-articles/May2025/TZXHo9iu9nQPUzVXUWgc.png', NULL, NULL, 'HP', 'M428 FDW', NULL, 'MAN', 0, '2022-03-31 00:00:00', NULL, 'IMPRIMANTE', '176472', 0, 0, '1', 'hp-m428-fdw-176472', 1, '2025-05-21 11:19:27', '2025-05-06 12:11:00'),
(182, '3', 'CANON MF 416dw 152236', 120000, 'Utilisable', 'Les images peuvent ne pas refléter l\'état réel des articles en vente. Tous les articles sont vendus tels quels. Pas de remboursement, pas d\'échange.\r\nLa possibilité est offerte à toute personne de passer sur les différents sites pour vérifier l\'état des articles dans la période indiquée.', '', NULL, NULL, 'CANON', NULL, NULL, 'ABIDJAN', 0, '3/31/2022', NULL, 'IMPRIMANTE', '152236', 0, 0, '1', 'canon-mf-416dw-152236', 1, '2025-05-21 11:24:59', '2025-05-06 12:11:00'),
(183, '3', 'HP M506 104085', 120000, 'Utilisable', 'Les images peuvent ne pas refléter l\'état réel des articles en vente. Tous les articles sont vendus tels quels. Pas de remboursement, pas d\'échange.\r\nLa possibilité est offerte à toute personne de passer sur les différents sites pour vérifier l\'état des articles dans la période indiquée.', 'disposal-articles/May2025/p7CGBaZ7K7BqN3McsTaX.png', NULL, NULL, 'HP', 'M506', NULL, 'MAN', 0, '2022-03-31 00:00:00', NULL, 'IMPRIMANTE', '104085', 0, 0, '1', 'hp-m506-104085', 1, '2025-05-21 11:19:21', '2025-05-06 12:11:00'),
(184, '3', 'HP LASERJET M428 DW 152401', 120000, 'Utilisable', 'Les images peuvent ne pas refléter l\'état réel des articles en vente. Tous les articles sont vendus tels quels. Pas de remboursement, pas d\'échange.\r\nLa possibilité est offerte à toute personne de passer sur les différents sites pour vérifier l\'état des articles dans la période indiquée.', 'disposal-articles/May2025/DjoXA94GyM2KarRGijXq.png', NULL, NULL, 'HP', 'LASERJET M428 DW', NULL, 'MAN', 0, '2022-03-31 00:00:00', NULL, 'IMPRIMANTE', '152401', 0, 0, '1', 'hp-laserjet-m428-dw-152401', 1, '2025-05-21 11:19:14', '2025-05-06 12:11:00'),
(185, '3', 'LENOVO X280 152208', 65000, 'Utilisable', 'Les images peuvent ne pas refléter l\'état réel des articles en vente. Tous les articles sont vendus tels quels. Pas de remboursement, pas d\'échange.\r\nLa possibilité est offerte à toute personne de passer sur les différents sites pour vérifier l\'état des articles dans la période indiquée.', 'disposal-articles/May2025/jUe1uYUH5vZDkRZLsA84.jpg', '[\"disposal-articles\\/May2025\\/cB0J9VdDok3swujFtqtp.jpg\",\"disposal-articles\\/May2025\\/Jnvgl9UqMtQsXPTGAMXs.jpg\",\"disposal-articles\\/May2025\\/0djCBLA1TeXu3TbTwIru.jpg\",\"disposal-articles\\/May2025\\/NJJxYIZnaB129QEbzphQ.jpg\"]', NULL, 'LENOVO', 'X280', NULL, 'ABIDJAN', 0, '2022-03-31 00:00:00', NULL, NULL, '152208', 8, 256, '1', 'lenovo-x280-152208', 1, '2025-05-21 11:19:06', '2025-05-06 12:11:00'),
(186, '3', 'LENOVO THINK PAD X270 104053', 65000, 'Utilisable', 'Les images peuvent ne pas refléter l\'état réel des articles en vente. Tous les articles sont vendus tels quels. Pas de remboursement, pas d\'échange.\r\nLa possibilité est offerte à toute personne de passer sur les différents sites pour vérifier l\'état des articles dans la période indiquée.', 'disposal-articles/May2025/a4IDhVghfvrk1vbvreDP.jpg', '[\"disposal-articles\\/May2025\\/rGDqotm3BX27Dp0UMjQX.jpg\",\"disposal-articles\\/May2025\\/u55YT1IMV3yBNd36EKKW.jpg\",\"disposal-articles\\/May2025\\/5FprFDsQd7r04NdRN054.jpg\",\"disposal-articles\\/May2025\\/Kay8Dd5L4nX6mnweBnrb.jpg\",\"disposal-articles\\/May2025\\/9fpzvw3AzOhnnGvTGghf.jpg\"]', NULL, 'LENOVO', 'THINK PAD X270', NULL, 'ABIDJAN', 0, '2022-03-31 00:00:00', NULL, NULL, '104053', 8, 256, '1', 'lenovo-think-pad-x270-104053', 1, '2025-05-21 11:20:24', '2025-05-06 12:11:00'),
(187, '3', 'LENOVO L490 1491718', 98000, 'Utilisable', 'Les images peuvent ne pas refléter l\'état réel des articles en vente. Tous les articles sont vendus tels quels. Pas de remboursement, pas d\'échange.\r\nLa possibilité est offerte à toute personne de passer sur les différents sites pour vérifier l\'état des articles dans la période indiquée.', 'disposal-articles/May2025/bteGxdYP7mu4D2BvsPhs.jpg', '[\"disposal-articles\\/May2025\\/DVP91FMcAvtK7LvM0nCh.jpg\",\"disposal-articles\\/May2025\\/e2plAbWRW0Bi15XZEOws.jpg\",\"disposal-articles\\/May2025\\/inTnN4SZa5KFmLu52fYD.jpg\",\"disposal-articles\\/May2025\\/Ej1tWHpliI89surkCWdF.jpg\"]', NULL, 'LENOVO', 'L490', NULL, 'ABIDJAN', 0, '2022-03-31 00:00:00', NULL, NULL, '1491718', 8, 256, '1', 'lenovo-l490-1491718', 1, '2025-05-21 11:20:15', '2025-05-06 12:11:00'),
(188, '3', 'LENOVO L490 1491704', 98000, 'Utilisable', 'Les images peuvent ne pas refléter l\'état réel des articles en vente. Tous les articles sont vendus tels quels. Pas de remboursement, pas d\'échange.\r\nLa possibilité est offerte à toute personne de passer sur les différents sites pour vérifier l\'état des articles dans la période indiquée.', 'disposal-articles/May2025/Bbv7QL9hmZn66uMrye6j.jpg', '[\"disposal-articles\\/May2025\\/YWhH72fGHxugPjoRgtUj.jpg\",\"disposal-articles\\/May2025\\/zMgEHF0Gkqguq0WDTqKg.jpg\",\"disposal-articles\\/May2025\\/CnKSfhAZdNTprkzDSIjv.jpg\",\"disposal-articles\\/May2025\\/83XuRaq2C2r5iYOhGzlA.jpg\"]', NULL, 'LENOVO', 'L490', NULL, 'ABIDJAN', 0, '2022-03-31 00:00:00', NULL, NULL, '1491704', 8, 256, '1', 'lenovo-l490-1491704', 1, '2025-05-21 11:20:06', '2025-05-06 12:11:00'),
(189, '3', 'LENOVO L480 151601', 98000, 'Utilisable', 'Les images peuvent ne pas refléter l\'état réel des articles en vente. Tous les articles sont vendus tels quels. Pas de remboursement, pas d\'échange.\r\nLa possibilité est offerte à toute personne de passer sur les différents sites pour vérifier l\'état des articles dans la période indiquée.', 'disposal-articles/May2025/3QiIskKFFl2WbhmZYEu7.jpg', '[\"disposal-articles\\/May2025\\/hZOzwZNFs38GrJtc7z4L.jpg\",\"disposal-articles\\/May2025\\/ra59FHECK2hWYVXy1zJA.jpg\",\"disposal-articles\\/May2025\\/aICZ1lS95xsQvwGIIZyu.jpg\",\"disposal-articles\\/May2025\\/gIlVxqnCPfS3wglxpnpP.jpg\"]', NULL, 'LENOVO', 'L480', NULL, 'ABIDJAN', 0, '2023-07-12 00:00:00', NULL, NULL, '151601', 8, 256, '1', 'lenovo-l480-151601', 1, '2025-05-21 11:19:59', '2025-05-06 12:11:00'),
(190, '3', 'SAMSUNG GALAXY TAB A7 LITE 176592', 40000, 'Utilisable', 'Les images peuvent ne pas refléter l\'état réel des articles en vente. Tous les articles sont vendus tels quels. Pas de remboursement, pas d\'échange.\r\nLa possibilité est offerte à toute personne de passer sur les différents sites pour vérifier l\'état des articles dans la période indiquée.', 'disposal-articles/May2025/DcV31HF4HbrkfTWg4R9g.jpg', NULL, NULL, 'SAMSUNG', 'GALAXY TAB A7 LITE', NULL, 'ABIDJAN', 0, '2025-05-08 00:00:00', NULL, 'TABLETTE', '176592', 3, 32, '1', 'samsung-galaxy-tab-a7-lite-176592', 1, '2025-05-21 11:22:26', '2025-05-06 12:11:00'),
(191, '3', 'SAMSUNG GALAXY TAB A7 LITE 176593', 40000, 'Utilisable', 'Les images peuvent ne pas refléter l\'état réel des articles en vente. Tous les articles sont vendus tels quels. Pas de remboursement, pas d\'échange.\r\nLa possibilité est offerte à toute personne de passer sur les différents sites pour vérifier l\'état des articles dans la période indiquée.', 'disposal-articles/May2025/OsnDPIh895xamIhmYxqf.jpg', NULL, NULL, 'SAMSUNG', 'GALAXY TAB A7 LITE', NULL, 'ABIDJAN', 0, '2025-05-08 00:00:00', NULL, 'TABLETTE', '176593', 3, 32, '1', 'samsung-galaxy-tab-a7-lite-176593', 1, '2025-05-21 11:22:11', '2025-05-06 12:11:00'),
(192, '3', 'SAMSUNG GALAXY TAB A7 LITE 176597', 40000, 'Utilisable', 'Les images peuvent ne pas refléter l\'état réel des articles en vente. Tous les articles sont vendus tels quels. Pas de remboursement, pas d\'échange.\r\nLa possibilité est offerte à toute personne de passer sur les différents sites pour vérifier l\'état des articles dans la période indiquée.', 'disposal-articles/May2025/Wgy3ONuuyAYgix88Jbhb.jpg', NULL, NULL, 'SAMSUNG', 'GALAXY TAB A7 LITE', NULL, 'ABIDJAN', 0, '2025-05-08 00:00:00', NULL, 'TABLETTE', '176597', 3, 32, '1', 'samsung-galaxy-tab-a7-lite-176597', 1, '2025-05-21 11:22:06', '2025-05-06 12:11:00'),
(193, '3', 'SAMSUNG GALAXY TAB A7 LITE 176599', 40000, 'Utilisable', 'Les images peuvent ne pas refléter l\'état réel des articles en vente. Tous les articles sont vendus tels quels. Pas de remboursement, pas d\'échange.\r\nLa possibilité est offerte à toute personne de passer sur les différents sites pour vérifier l\'état des articles dans la période indiquée.', 'disposal-articles/May2025/3Dlct2xdkPsqQ3tp5qQR.jpg', NULL, NULL, 'SAMSUNG', 'GALAXY TAB A7 LITE', NULL, 'ABIDJAN', 0, '2025-05-08 00:00:00', NULL, NULL, '176599', 3, 32, '1', 'samsung-galaxy-tab-a7-lite-176599', 1, '2025-05-21 11:21:32', '2025-05-06 12:11:00'),
(194, '3', 'SAMSUNG GALAXY TAB A7 LITE 176600', 40000, 'Utilisable', 'Les images peuvent ne pas refléter l\'état réel des articles en vente. Tous les articles sont vendus tels quels. Pas de remboursement, pas d\'échange.\r\nLa possibilité est offerte à toute personne de passer sur les différents sites pour vérifier l\'état des articles dans la période indiquée.', 'disposal-articles/May2025/3yhG4T5runpkAKpZanab.jpg', NULL, NULL, 'SAMSUNG', 'GALAXY TAB A7 LITE', NULL, 'ABIDJAN', 0, '2025-05-08 00:00:00', NULL, NULL, '176600', 3, 32, '1', 'samsung-galaxy-tab-a7-lite-176600', 1, '2025-05-21 11:21:23', '2025-05-06 12:11:00'),
(195, '3', 'SAMSUNG GALAXY TAB A7 LITE 176601', 40000, 'Utilisable', 'Les images peuvent ne pas refléter l\'état réel des articles en vente. Tous les articles sont vendus tels quels. Pas de remboursement, pas d\'échange.\r\nLa possibilité est offerte à toute personne de passer sur les différents sites pour vérifier l\'état des articles dans la période indiquée.', 'disposal-articles/May2025/qSx7VnSQnEUSwBD9lFGS.jpg', NULL, NULL, 'SAMSUNG', 'GALAXY TAB A7 LITE', NULL, 'ABIDJAN', 0, '2025-05-08 00:00:00', NULL, NULL, '176601', 3, 32, '1', 'samsung-galaxy-tab-a7-lite-176601', 1, '2025-05-21 11:21:16', '2025-05-06 12:11:00'),
(196, '3', 'SAMSUNG GALAXY TAB A7 LITE 176603', 40000, 'Utilisable', 'Les images peuvent ne pas refléter l\'état réel des articles en vente. Tous les articles sont vendus tels quels. Pas de remboursement, pas d\'échange.\r\nLa possibilité est offerte à toute personne de passer sur les différents sites pour vérifier l\'état des articles dans la période indiquée.', 'disposal-articles/May2025/fO4VtciRgv8A2d3PZKkZ.jpg', NULL, NULL, 'SAMSUNG', 'GALAXY TAB A7 LITE', NULL, 'ABIDJAN', 0, '2025-05-08 00:00:00', NULL, NULL, '176603', 3, 32, '1', 'samsung-galaxy-tab-a7-lite-176603', 1, '2025-05-21 11:21:11', '2025-05-06 12:11:00'),
(197, '3', 'SAMSUNG GALAXY TAB A7 LITE 176604', 40000, 'Utilisable', 'Les images peuvent ne pas refléter l\'état réel des articles en vente. Tous les articles sont vendus tels quels. Pas de remboursement, pas d\'échange.\r\nLa possibilité est offerte à toute personne de passer sur les différents sites pour vérifier l\'état des articles dans la période indiquée.', 'disposal-articles/May2025/mh4bv3whHysIBgmowY4u.jpg', NULL, NULL, 'SAMSUNG', 'GALAXY TAB A7 LITE', NULL, 'ABIDJAN', 0, '2025-05-08 00:00:00', NULL, 'TABLETTE', '176604', 3, 32, '1', 'samsung-galaxy-tab-a7-lite-176604', 1, '2025-05-21 10:54:03', '2025-05-06 12:11:00'),
(198, '3', 'SAMSUNG GALAXY TAB A7 LITE 176606', 40000, 'Utilisable', 'Les images peuvent ne pas refléter l\'état réel des articles en vente. Tous les articles sont vendus tels quels. Pas de remboursement, pas d\'échange.\r\nLa possibilité est offerte à toute personne de passer sur les différents sites pour vérifier l\'état des articles dans la période indiquée.', 'disposal-articles/May2025/OrnyRQpjYYBwd4xoubOQ.jpg', NULL, NULL, 'SAMSUNG', 'GALAXY TAB A7 LITE', NULL, 'ABIDJAN', 0, '2025-05-08 00:00:00', NULL, 'TABLETTE', '176606', 3, 32, '1', 'samsung-galaxy-tab-a7-lite-176606', 1, '2025-05-21 10:53:37', '2025-05-06 12:11:00');
INSERT INTO `disposal_articles` (`id`, `disposal_lots_id`, `nom`, `prix`, `condition`, `description`, `image`, `images`, `immatriculation`, `marque`, `model`, `numero_chassis`, `emplacement`, `montant_douane`, `date_acquisition`, `numero_serie`, `type_equipement`, `numero_actif`, `ram_go`, `hdd_go`, `quantite`, `slug`, `etat`, `updated_at`, `created_at`) VALUES
(199, '3', 'SAMSUNG GALAXY TAB A7 LITE 176607', 40000, 'Utilisable', 'Les images peuvent ne pas refléter l\'état réel des articles en vente. Tous les articles sont vendus tels quels. Pas de remboursement, pas d\'échange.\r\nLa possibilité est offerte à toute personne de passer sur les différents sites pour vérifier l\'état des articles dans la période indiquée.', 'disposal-articles/May2025/uYXXsYWeLkRxCh8PD0TQ.jpg', NULL, NULL, 'SAMSUNG', 'GALAXY TAB A7 LITE', NULL, 'ABIDJAN', 0, '2025-05-08 00:00:00', NULL, 'TABLETTE', '176607', 3, 32, '1', 'samsung-galaxy-tab-a7-lite-176607', 1, '2025-05-21 10:53:31', '2025-05-06 12:11:00'),
(200, '3', 'SAMSUNG GALAXY TAB A7 LITE 176306', 40000, 'Utilisable', 'Les images peuvent ne pas refléter l\'état réel des articles en vente. Tous les articles sont vendus tels quels. Pas de remboursement, pas d\'échange.\r\nLa possibilité est offerte à toute personne de passer sur les différents sites pour vérifier l\'état des articles dans la période indiquée.', 'disposal-articles/May2025/k4fsrOVWNtzrBOqRFrkg.jpg', NULL, NULL, 'SAMSUNG', 'GALAXY TAB A7 LITE', NULL, 'ABIDJAN', 0, '2025-05-08 00:00:00', NULL, 'TABLETTE', '176306', 3, 32, '1', 'samsung-galaxy-tab-a7-lite-176306', 1, '2025-05-21 10:53:25', '2025-05-06 12:11:00'),
(201, '3', 'SAMSUNG GALAXY TAB A7 LITE 176325', 40000, 'Utilisable', 'Les images peuvent ne pas refléter l\'état réel des articles en vente. Tous les articles sont vendus tels quels. Pas de remboursement, pas d\'échange.\r\nLa possibilité est offerte à toute personne de passer sur les différents sites pour vérifier l\'état des articles dans la période indiquée.', 'disposal-articles/May2025/lipaOEI8Y8qmCl6fDM0f.jpg', NULL, NULL, 'SAMSUNG', 'GALAXY TAB A7 LITE', NULL, 'ABIDJAN', 0, '2025-05-08 00:00:00', NULL, 'TABLETTE', '176325', 3, 32, '1', 'samsung-galaxy-tab-a7-lite-176325', 1, '2025-05-21 10:56:01', '2025-05-06 12:11:00'),
(202, '3', 'SAMSUNG GALAXY TAB A7 LITE 176326', 40000, 'Utilisable', 'Les images peuvent ne pas refléter l\'état réel des articles en vente. Tous les articles sont vendus tels quels. Pas de remboursement, pas d\'échange.\r\nLa possibilité est offerte à toute personne de passer sur les différents sites pour vérifier l\'état des articles dans la période indiquée.', 'disposal-articles/May2025/BGqU6rbc9f6aEub18zJR.jpg', NULL, NULL, 'SAMSUNG', 'GALAXY TAB A7 LITE', NULL, 'ABIDJAN', 0, '2025-05-08 00:00:00', NULL, 'TABLETTE', '176326', 3, 32, '1', 'samsung-galaxy-tab-a7-lite-176326', 1, '2025-05-21 10:55:28', '2025-05-06 12:11:00'),
(203, '3', 'SAMSUNG GALAXY TAB A7 LITE 176327', 40000, 'Utilisable', 'Les images peuvent ne pas refléter l\'état réel des articles en vente. Tous les articles sont vendus tels quels. Pas de remboursement, pas d\'échange.\r\nLa possibilité est offerte à toute personne de passer sur les différents sites pour vérifier l\'état des articles dans la période indiquée.', 'disposal-articles/May2025/LICsx4HhpVP2tflVbCaj.jpg', NULL, NULL, 'SAMSUNG', 'GALAXY TAB A7 LITE', NULL, 'ABIDJAN', 0, '2025-05-08 00:00:00', NULL, 'TABLETTE', '176327', 3, 32, '1', 'samsung-galaxy-tab-a7-lite-176327', 1, '2025-05-21 10:55:22', '2025-05-06 12:11:00'),
(204, '3', 'SAMSUNG GALAXY TAB A7 LITE 176309', 40000, 'Utilisable', 'Les images peuvent ne pas refléter l\'état réel des articles en vente. Tous les articles sont vendus tels quels. Pas de remboursement, pas d\'échange.\r\nLa possibilité est offerte à toute personne de passer sur les différents sites pour vérifier l\'état des articles dans la période indiquée.', 'disposal-articles/May2025/Vzz4ARIa0U2XDTXcaJDc.jpg', NULL, NULL, 'SAMSUNG', 'GALAXY TAB A7 LITE', NULL, 'ABIDJAN', 0, '2025-05-08 00:00:00', NULL, 'TABLETTE', '176309', 3, 32, '1', 'samsung-galaxy-tab-a7-lite-176309', 1, '2025-05-21 10:55:17', '2025-05-06 12:11:00'),
(205, '3', 'SAMSUNG GALAXY TAB A7 LITE 176308', 40000, 'Utilisable', 'Les images peuvent ne pas refléter l\'état réel des articles en vente. Tous les articles sont vendus tels quels. Pas de remboursement, pas d\'échange.\r\nLa possibilité est offerte à toute personne de passer sur les différents sites pour vérifier l\'état des articles dans la période indiquée.', 'disposal-articles/May2025/ioImcJ8D9bDOFiBapoPC.jpg', NULL, NULL, 'SAMSUNG', 'GALAXY TAB A7 LITE', NULL, 'ABIDJAN', 0, '2025-05-08 00:00:00', NULL, 'TABLETTE', '176308', 3, 32, '1', 'samsung-galaxy-tab-a7-lite-176308', 1, '2025-05-21 10:56:57', '2025-05-06 12:11:00'),
(206, '3', 'SAMSUNG GALAXY TAB A7 LITE 176598', 40000, 'Utilisable', 'Les images peuvent ne pas refléter l\'état réel des articles en vente. Tous les articles sont vendus tels quels. Pas de remboursement, pas d\'échange.\r\nLa possibilité est offerte à toute personne de passer sur les différents sites pour vérifier l\'état des articles dans la période indiquée.', 'disposal-articles/May2025/Kel4k0GhC3XNkMolQ7UT.jpg', NULL, NULL, 'SAMSUNG', 'GALAXY TAB A7 LITE', NULL, 'ABIDJAN', 0, '2025-05-08 00:00:00', NULL, 'TABLETTE', '176598', 3, 32, '1', 'samsung-galaxy-tab-a7-lite-176598', 1, '2025-05-21 10:56:51', '2025-05-06 12:11:00'),
(207, '3', 'LENOVO M720Q 176287', 60000, 'Utilisable', 'Les images peuvent ne pas refléter l\'état réel des articles en vente. Tous les articles sont vendus tels quels. Pas de remboursement, pas d\'échange.\r\nLa possibilité est offerte à toute personne de passer sur les différents sites pour vérifier l\'état des articles dans la période indiquée.', 'disposal-articles/May2025/WQcIX3uBsiZHmCzQJ1Hs.jpg', NULL, NULL, 'LENOVO', 'M720Q', NULL, 'ABIDJAN', 0, '2025-05-08 00:00:00', NULL, 'DESKTOP', '176287', 8, 256, '1', 'lenovo-m720-176287', 1, '2025-05-21 10:56:46', '2025-05-06 12:11:00'),
(208, '3', 'ZTE ZTE ZXHN F680 176321', 20000, 'Utilisable', 'Les images peuvent ne pas refléter l\'état réel des articles en vente. Tous les articles sont vendus tels quels. Pas de remboursement, pas d\'échange.\r\nLa possibilité est offerte à toute personne de passer sur les différents sites pour vérifier l\'état des articles dans la période indiquée.', '', NULL, NULL, 'ZTE', 'ZTE ZXHN F680', NULL, 'ABIDJAN', 0, NULL, NULL, NULL, '176321', 8, 256, '1', 'zte-zte-zxhn-f680-176321', 1, '2025-05-21 11:24:53', '2025-05-06 12:11:00'),
(209, '3', 'D-LINK DWR-932 176312', 20000, 'Utilisable', 'Les images peuvent ne pas refléter l\'état réel des articles en vente. Tous les articles sont vendus tels quels. Pas de remboursement, pas d\'échange.\r\nLa possibilité est offerte à toute personne de passer sur les différents sites pour vérifier l\'état des articles dans la période indiquée.', 'disposal-articles/May2025/QXfddcl550XsztMI5Mo7.png', NULL, NULL, 'D-LINK', 'DWR-932', NULL, 'ABIDJAN', 0, '2025-05-08 00:00:00', NULL, 'ROUTER', '176312', 0, 0, '1', 'd-link-dwr-932-176312', 1, '2025-05-21 10:57:26', '2025-05-06 12:11:00'),
(210, '3', 'D-LINK DWR-932 176313', 20000, 'Utilisable', 'Les images peuvent ne pas refléter l\'état réel des articles en vente. Tous les articles sont vendus tels quels. Pas de remboursement, pas d\'échange.\r\nLa possibilité est offerte à toute personne de passer sur les différents sites pour vérifier l\'état des articles dans la période indiquée.', 'disposal-articles/May2025/tJfnFLWqpWV5vsxfxx4o.png', NULL, NULL, 'D-LINK', 'DWR-932', NULL, 'ABIDJAN', 0, '2025-05-08 00:00:00', NULL, 'ROUTER', '176313', 0, 0, '1', 'd-link-dwr-932-176313', 1, '2025-05-21 10:59:27', '2025-05-06 12:11:00'),
(211, '3', 'D-LINK DWR-932 176311', 20000, 'Utilisable', 'Les images peuvent ne pas refléter l\'état réel des articles en vente. Tous les articles sont vendus tels quels. Pas de remboursement, pas d\'échange.\r\nLa possibilité est offerte à toute personne de passer sur les différents sites pour vérifier l\'état des articles dans la période indiquée.', 'disposal-articles/May2025/E4P1ytrh8JH6ffwxnn0e.png', NULL, NULL, 'D-LINK', 'DWR-932', NULL, 'ABIDJAN', 0, '2025-05-08 00:00:00', NULL, 'ROUTER', '176311', 0, 0, '1', 'd-link-dwr-932-176311', 1, '2025-05-21 10:59:25', '2025-05-06 12:11:00'),
(212, '3', 'HP 250 G7 176499', 90000, 'Utilisable', 'Les images peuvent ne pas refléter l\'état réel des articles en vente. Tous les articles sont vendus tels quels. Pas de remboursement, pas d\'échange.\r\nLa possibilité est offerte à toute personne de passer sur les différents sites pour vérifier l\'état des articles dans la période indiquée.', 'disposal-articles/May2025/lkJjwU0IlPCzxibsLzOP.jpg', '[\"disposal-articles\\/May2025\\/lyPDRWqZkBr9jzqQLsKn.jpg\",\"disposal-articles\\/May2025\\/BvI2vEcJuS2MfIdQfYsg.jpg\",\"disposal-articles\\/May2025\\/W9HV0XvXsHZQnCjCpORd.jpg\"]', NULL, 'HP', '250 G6', NULL, 'ABIDJAN', 0, '2022-03-31 00:00:00', NULL, 'LAPTOP', '176499', 8, 256, '1', 'hp-250-g7-176499', 1, '2025-05-21 10:59:14', '2025-05-06 12:11:00'),
(213, '3', 'HP HP 250 G6 152351', 90000, 'Utilisable', 'Les images peuvent ne pas refléter l\'état réel des articles en vente. Tous les articles sont vendus tels quels. Pas de remboursement, pas d\'échange.\r\nLa possibilité est offerte à toute personne de passer sur les différents sites pour vérifier l\'état des articles dans la période indiquée.', 'disposal-articles/May2025/TGg1xIktdOP6O99gpE9z.jpg', '[\"disposal-articles\\/May2025\\/RUYDIInenRhHUOucEnZh.jpg\",\"disposal-articles\\/May2025\\/rZlddD88Gv5HZUJT9Fg6.jpg\",\"disposal-articles\\/May2025\\/q8yIBpQI5T1etiOAcZZL.jpg\"]', NULL, 'HP', 'HP 250 G6', NULL, 'ABIDJAN', 0, '2022-03-31 00:00:00', NULL, 'LAPTOP', '152351', 8, 256, '1', 'hp-hp-250-g6-152351', 1, '2025-05-21 10:59:09', '2025-05-06 12:11:00'),
(214, '3', 'HP HP 250 G6 152349', 90000, 'Utilisable', 'Les images peuvent ne pas refléter l\'état réel des articles en vente. Tous les articles sont vendus tels quels. Pas de remboursement, pas d\'échange.\r\nLa possibilité est offerte à toute personne de passer sur les différents sites pour vérifier l\'état des articles dans la période indiquée.', 'disposal-articles/May2025/NLh4z00qRTxj0ncI6BoG.jpg', '[\"disposal-articles\\/May2025\\/zlnts1ZL6viqkAXIBbWP.jpg\",\"disposal-articles\\/May2025\\/edVqNCTm2R1nnHF0abb2.jpg\",\"disposal-articles\\/May2025\\/nQ3NISaD4RhHr584T3x4.jpg\"]', NULL, 'HP', 'HP 250 G6', NULL, 'ABIDJAN', 0, '2022-03-31 00:00:00', NULL, 'LAPTOP', '152349', 8, 256, '1', 'hp-hp-250-g6-152349', 1, '2025-05-21 11:01:14', '2025-05-06 12:11:00'),
(215, '3', 'HP HP 250 G6 152348', 90000, 'Utilisable', 'Les images peuvent ne pas refléter l\'état réel des articles en vente. Tous les articles sont vendus tels quels. Pas de remboursement, pas d\'échange.\r\nLa possibilité est offerte à toute personne de passer sur les différents sites pour vérifier l\'état des articles dans la période indiquée.', 'disposal-articles/May2025/lP6z86MVpLS0KtqcPMEq.jpg', '[\"disposal-articles\\/May2025\\/lDqh0j2MS8BIjelETtCM.jpg\",\"disposal-articles\\/May2025\\/ub3sfMDGa5x6YL84PZdG.jpg\",\"disposal-articles\\/May2025\\/0Mxaj8DkUqiA8o9jZupr.jpg\"]', NULL, 'HP', 'HP 250 G6', NULL, 'ABIDJAN', 0, '2022-03-31 00:00:00', NULL, 'LAPTOP', '152348', 8, 256, '1', 'hp-hp-250-g6-152348', 1, '2025-05-21 11:01:07', '2025-05-06 12:11:00'),
(216, '3', 'HP HP 250 G6 152347', 90000, 'Utilisable', 'Les images peuvent ne pas refléter l\'état réel des articles en vente. Tous les articles sont vendus tels quels. Pas de remboursement, pas d\'échange.\r\nLa possibilité est offerte à toute personne de passer sur les différents sites pour vérifier l\'état des articles dans la période indiquée.', 'disposal-articles/May2025/7xIJ0tLyorZ1BAFwZiEZ.jpg', '[\"disposal-articles\\/May2025\\/jbsfzXmOZ1xud3hZjK4D.jpg\",\"disposal-articles\\/May2025\\/O1Q2bl6vfaK4lETNvJut.jpg\",\"disposal-articles\\/May2025\\/q06WsSbKK1qgh8pDz3jX.jpg\"]', NULL, 'HP', 'HP 250 G6', NULL, 'ABIDJAN', 0, '2022-03-31 00:00:00', NULL, 'LAPTOP', '152347', 8, 256, '1', 'hp-hp-250-g6-152347', 1, '2025-05-21 11:01:01', '2025-05-06 12:11:00'),
(217, '3', 'HP HP 250 G6 152346', 90000, 'Utilisable', 'Les images peuvent ne pas refléter l\'état réel des articles en vente. Tous les articles sont vendus tels quels. Pas de remboursement, pas d\'échange.\r\nLa possibilité est offerte à toute personne de passer sur les différents sites pour vérifier l\'état des articles dans la période indiquée.', 'disposal-articles/May2025/7McnNufwEpHUfh3RO1TL.jpg', '[\"disposal-articles\\/May2025\\/2NH37V0cWybqckp0hfXt.jpg\",\"disposal-articles\\/May2025\\/zPPkUha5Fdp6a5qaoYXH.jpg\",\"disposal-articles\\/May2025\\/ZmotXGMjzYsWp9qTyfz8.jpg\"]', NULL, 'HP', 'HP 250 G6', NULL, 'ABIDJAN', 0, '2022-03-31 00:00:00', NULL, 'LAPTOP', '152346', 8, 256, '1', 'hp-hp-250-g6-152346', 1, '2025-05-21 11:00:55', '2025-05-06 12:11:00'),
(218, '3', 'HP HP 250 G6 152345', 90000, 'Utilisable', 'Les images peuvent ne pas refléter l\'état réel des articles en vente. Tous les articles sont vendus tels quels. Pas de remboursement, pas d\'échange.\r\nLa possibilité est offerte à toute personne de passer sur les différents sites pour vérifier l\'état des articles dans la période indiquée.', 'disposal-articles/May2025/VDXlIHQIdLW5Cq0Jxadr.jpg', '[\"disposal-articles\\/May2025\\/Veu0Co55y6C00Y4mqobz.jpg\",\"disposal-articles\\/May2025\\/i84iKnWDBWl4jujPeex9.jpg\",\"disposal-articles\\/May2025\\/t4tV1D91jOaeEhenWJQs.jpg\"]', NULL, 'HP', 'HP 250 G6', NULL, 'ABIDJAN', 0, '2022-03-31 00:00:00', NULL, 'LAPTOP', '152345', 8, 256, '1', 'hp-hp-250-g6-152345', 1, '2025-05-21 11:02:54', '2025-05-06 12:11:00'),
(219, '3', 'HP HP 250 G6 152344', 90000, 'Utilisable', 'Les images peuvent ne pas refléter l\'état réel des articles en vente. Tous les articles sont vendus tels quels. Pas de remboursement, pas d\'échange.\r\nLa possibilité est offerte à toute personne de passer sur les différents sites pour vérifier l\'état des articles dans la période indiquée.', 'disposal-articles/May2025/506NiSqtpYRmv4EicEnP.jpg', '[\"disposal-articles\\/May2025\\/9dnFRYi5hngCgQOgdIPN.jpg\",\"disposal-articles\\/May2025\\/nS4xYdbaJH7oNshr2Bd5.jpg\",\"disposal-articles\\/May2025\\/UrbUPGiVw4gcqnGhFV2n.jpg\"]', NULL, 'HP', 'HP 250 G6', NULL, 'ABIDJAN', 0, '2022-03-31 00:00:00', NULL, 'LAPTOP', '152344', 8, 256, '1', 'hp-hp-250-g6-152344', 1, '2025-05-21 11:02:47', '2025-05-06 12:11:00'),
(220, '3', 'HP HP 250 G6 152343', 90000, 'Utilisable', 'Les images peuvent ne pas refléter l\'état réel des articles en vente. Tous les articles sont vendus tels quels. Pas de remboursement, pas d\'échange.\r\nLa possibilité est offerte à toute personne de passer sur les différents sites pour vérifier l\'état des articles dans la période indiquée.', 'disposal-articles/May2025/AlNeWc2Df9NQpOun1nUg.jpg', '[\"disposal-articles\\/May2025\\/ii0n7kJWL8CAMu4uxJZH.jpg\",\"disposal-articles\\/May2025\\/TQenEfsKZrvQdueuP4YR.jpg\",\"disposal-articles\\/May2025\\/bDPDOSgrBT7ctQMSbKB1.jpg\"]', NULL, 'HP', 'HP 250 G6', NULL, 'ABIDJAN', 0, '2022-03-31 00:00:00', NULL, 'LAPTOP', '152343', 8, 256, '1', 'hp-hp-250-g6-152343', 1, '2025-05-21 11:02:42', '2025-05-06 12:11:00'),
(221, '3', 'HP HP 250 G6 152342', 90000, 'Utilisable', 'Les images peuvent ne pas refléter l\'état réel des articles en vente. Tous les articles sont vendus tels quels. Pas de remboursement, pas d\'échange.\r\nLa possibilité est offerte à toute personne de passer sur les différents sites pour vérifier l\'état des articles dans la période indiquée.', 'disposal-articles/May2025/Sctmn0Oq2qrzEqq4jD12.jpg', '[\"disposal-articles\\/May2025\\/PfVXfNT4eiwqHiB1Pf1F.jpg\",\"disposal-articles\\/May2025\\/JkVrmZus5NWT1yRP3DvA.jpg\",\"disposal-articles\\/May2025\\/o3jTzylS2Ue0ZYPvndGu.jpg\"]', NULL, 'HP', 'HP 250 G6', NULL, 'ABIDJAN', 0, '2022-03-31 00:00:00', NULL, 'LAPTOP', '152342', 8, 256, '1', 'hp-hp-250-g6-152342', 1, '2025-05-21 11:02:37', '2025-05-06 12:11:00'),
(222, '3', 'HP HP 250 G6 152341', 90000, 'Utilisable', 'Les images peuvent ne pas refléter l\'état réel des articles en vente. Tous les articles sont vendus tels quels. Pas de remboursement, pas d\'échange.\r\nLa possibilité est offerte à toute personne de passer sur les différents sites pour vérifier l\'état des articles dans la période indiquée.', 'disposal-articles/May2025/oMo09nRRYkmMgb4FPBPU.jpg', '[\"disposal-articles\\/May2025\\/ot17ckJqqgXOeUyW8Tho.jpg\",\"disposal-articles\\/May2025\\/RbSceACnH14ecyUiJ2Pz.jpg\",\"disposal-articles\\/May2025\\/qkPHfr6J4bMrZBaUIIQQ.jpg\"]', NULL, 'HP', 'HP 250 G6', NULL, 'ABIDJAN', 0, '2022-03-31 00:00:00', NULL, 'LAPTOP', '152341', 8, 256, '1', 'hp-hp-250-g6-152341', 1, '2025-05-21 11:03:50', '2025-05-06 12:11:00'),
(223, '3', 'HP HP 250 G6 152339', 90000, 'Utilisable', 'Les images peuvent ne pas refléter l\'état réel des articles en vente. Tous les articles sont vendus tels quels. Pas de remboursement, pas d\'échange.\r\nLa possibilité est offerte à toute personne de passer sur les différents sites pour vérifier l\'état des articles dans la période indiquée.', 'disposal-articles/May2025/Slw79iiv9pRI9XvSkZpD.jpg', '[\"disposal-articles\\/May2025\\/gSvuZqTAwwD99G9yD1VZ.jpg\",\"disposal-articles\\/May2025\\/FODgxLQQUJEmYI4vMYAy.jpg\",\"disposal-articles\\/May2025\\/IgGIvBGjNQ8kpeuTwggb.jpg\"]', NULL, 'HP', 'HP 250 G6', NULL, 'ABIDJAN', 0, '2022-03-31 00:00:00', NULL, 'LAPTOP', '152339', 8, 256, '1', 'hp-hp-250-g6-152339', 1, '2025-05-21 11:03:44', '2025-05-06 12:11:00'),
(224, '3', 'HP HP 250 G6 152338', 90000, 'Utilisable', 'Les images peuvent ne pas refléter l\'état réel des articles en vente. Tous les articles sont vendus tels quels. Pas de remboursement, pas d\'échange.\r\nLa possibilité est offerte à toute personne de passer sur les différents sites pour vérifier l\'état des articles dans la période indiquée.', 'disposal-articles/May2025/SyQBQW6MvNlrOc5gUMs4.jpg', '[\"disposal-articles\\/May2025\\/6qumblZ8peEGLxPnhIuq.jpg\",\"disposal-articles\\/May2025\\/exUdnv9tu3H4poes3QuW.jpg\",\"disposal-articles\\/May2025\\/b5GE5gbst8EEqsGOtczL.jpg\"]', NULL, 'HP', 'HP 250 G6', NULL, 'ABIDJAN', 0, '2022-03-31 00:00:00', NULL, 'LAPTOP', '152338', 8, 256, '1', 'hp-hp-250-g6-152338', 1, '2025-05-21 11:03:40', '2025-05-06 12:11:00'),
(225, '3', 'HP HP 250 G6 152337', 90000, 'Utilisable', 'Les images peuvent ne pas refléter l\'état réel des articles en vente. Tous les articles sont vendus tels quels. Pas de remboursement, pas d\'échange.\r\nLa possibilité est offerte à toute personne de passer sur les différents sites pour vérifier l\'état des articles dans la période indiquée.', 'disposal-articles/May2025/Lbk2RxMaJfBjNbrYIP8u.jpg', '[\"disposal-articles\\/May2025\\/vxLmmnOBsHMPvPZPbtg0.jpg\",\"disposal-articles\\/May2025\\/60irQWQjMw06tOCNaksk.jpg\",\"disposal-articles\\/May2025\\/LsEgPlF9cZsWj5mSvuED.jpg\"]', NULL, 'HP', 'HP 250 G6', NULL, 'ABIDJAN', 0, '2022-03-31 00:00:00', NULL, 'LAPTOP', '152337', 8, 256, '1', 'hp-hp-250-g6-152337', 1, '2025-05-21 11:03:31', '2025-05-06 12:11:00'),
(226, '3', 'HP HP 250 G6 152336', 90000, 'Utilisable', 'Les images peuvent ne pas refléter l\'état réel des articles en vente. Tous les articles sont vendus tels quels. Pas de remboursement, pas d\'échange.\r\nLa possibilité est offerte à toute personne de passer sur les différents sites pour vérifier l\'état des articles dans la période indiquée.', 'disposal-articles/May2025/w6JbDyBe6S6mKa7LnRKR.jpg', '[\"disposal-articles\\/May2025\\/j98NHQXyDFuWAHLsBUrX.jpg\",\"disposal-articles\\/May2025\\/AdglVvl2Ipa4L3elA3WQ.jpg\",\"disposal-articles\\/May2025\\/Bd9vCPGKpr7aMm6D3f6n.jpg\"]', NULL, 'HP', 'HP 250 G6', NULL, 'ABIDJAN', 0, '2022-03-31 00:00:00', NULL, 'LAPTOP', '152336', 8, 256, '1', 'hp-hp-250-g6-152336', 1, '2025-05-21 11:04:58', '2025-05-06 12:11:00'),
(227, '3', 'HP HP 250 G6 152335', 90000, 'Utilisable', 'Les images peuvent ne pas refléter l\'état réel des articles en vente. Tous les articles sont vendus tels quels. Pas de remboursement, pas d\'échange.\r\nLa possibilité est offerte à toute personne de passer sur les différents sites pour vérifier l\'état des articles dans la période indiquée.', 'disposal-articles/May2025/PIPAgIRyj4IOCMl4vc12.jpg', '[\"disposal-articles\\/May2025\\/GCwCuA94Oq4dX24DR3PS.jpg\",\"disposal-articles\\/May2025\\/kGdY0qZ6Li3JjKYNjoZy.jpg\",\"disposal-articles\\/May2025\\/0zeo8DSY86O5Lkcn2r71.jpg\"]', NULL, 'HP', 'HP 250 G6', NULL, 'ABIDJAN', 0, '2022-03-31 00:00:00', NULL, 'LAPTOP', '152335', 8, 256, '1', 'hp-hp-250-g6-152335', 1, '2025-05-21 11:04:53', '2025-05-06 12:11:00'),
(228, '3', 'HP HP 250 G6 152334', 90000, 'Utilisable', 'Les images peuvent ne pas refléter l\'état réel des articles en vente. Tous les articles sont vendus tels quels. Pas de remboursement, pas d\'échange.\r\nLa possibilité est offerte à toute personne de passer sur les différents sites pour vérifier l\'état des articles dans la période indiquée.', 'disposal-articles/May2025/H55Gi9WMJsvdEKvxhMbx.jpg', '[\"disposal-articles\\/May2025\\/UXzbf8laDKz0yIiOt9pW.jpg\",\"disposal-articles\\/May2025\\/R3CWtEfZveAt3Sutu8Z3.jpg\",\"disposal-articles\\/May2025\\/4qxuVYhxdDbes7qUfvGO.jpg\"]', NULL, 'HP', 'HP 250 G6', NULL, 'ABIDJAN', 0, '2022-03-31 00:00:00', NULL, 'LAPTOP', '152334', 8, 256, '1', 'hp-hp-250-g6-152334', 1, '2025-05-21 11:04:46', '2025-05-06 12:11:00'),
(229, '3', 'HP HP 250 G6 152333', 90000, 'Utilisable', 'Les images peuvent ne pas refléter l\'état réel des articles en vente. Tous les articles sont vendus tels quels. Pas de remboursement, pas d\'échange.\r\nLa possibilité est offerte à toute personne de passer sur les différents sites pour vérifier l\'état des articles dans la période indiquée.', 'disposal-articles/May2025/BwHywDDYey4YDdKQQnOP.jpg', '[\"disposal-articles\\/May2025\\/868QRoCSGluPMdJTrHkQ.jpg\",\"disposal-articles\\/May2025\\/Pgwa4ldnmj1OjhgBWFdX.jpg\",\"disposal-articles\\/May2025\\/KLxlc1EuYSM8Wx4M2uBq.jpg\"]', NULL, 'HP', 'HP 250 G6', NULL, 'ABIDJAN', 0, '2022-03-31 00:00:00', NULL, 'LAPTOP', '152333', 8, 256, '1', 'hp-hp-250-g6-152333', 1, '2025-05-21 11:04:41', '2025-05-06 12:11:00'),
(230, '3', 'HP 250 G6 152193', 90000, 'Utilisable', 'Les images peuvent ne pas refléter l\'état réel des articles en vente. Tous les articles sont vendus tels quels. Pas de remboursement, pas d\'échange.\r\nLa possibilité est offerte à toute personne de passer sur les différents sites pour vérifier l\'état des articles dans la période indiquée.', 'disposal-articles/May2025/aIQwA60Wn3B4B1q9XArE.jpg', '[\"disposal-articles\\/May2025\\/5shyXosTg3zjlKxUz1gJ.jpg\",\"disposal-articles\\/May2025\\/Kg9sPI2nGNJyB2udrXZ1.jpg\",\"disposal-articles\\/May2025\\/6J1JJQJkbnxuD4qssoZV.jpg\"]', NULL, 'HP', '250 G6', NULL, 'ABIDJAN', 0, '2022-03-31 00:00:00', NULL, 'LAPTOP', '152193', 8, 256, '1', 'hp-250-g6-152193', 1, '2025-05-21 11:06:04', '2025-05-06 12:11:00'),
(231, '3', 'HP 250 G6 152192', 90000, 'Utilisable', 'Les images peuvent ne pas refléter l\'état réel des articles en vente. Tous les articles sont vendus tels quels. Pas de remboursement, pas d\'échange.\r\nLa possibilité est offerte à toute personne de passer sur les différents sites pour vérifier l\'état des articles dans la période indiquée.', 'disposal-articles/May2025/prDeMvVpw9JizFFXrqeh.jpg', '[\"disposal-articles\\/May2025\\/aiPQZsMzUZ9U5L2ndsQC.jpg\",\"disposal-articles\\/May2025\\/o4DFdS5u8KXrTK5Raya3.jpg\",\"disposal-articles\\/May2025\\/aEa2Msk2FnuIgfPVawtG.jpg\"]', NULL, 'HP', '250 G6', NULL, 'ABIDJAN', 0, '2022-03-31 00:00:00', NULL, 'LAPTOP', '152192', 8, 256, '1', 'hp-250-g6-152192', 1, '2025-05-21 11:05:55', '2025-05-06 12:11:00'),
(232, '3', 'HP 250 G6 152191', 90000, 'Utilisable', 'Les images peuvent ne pas refléter l\'état réel des articles en vente. Tous les articles sont vendus tels quels. Pas de remboursement, pas d\'échange.\r\nLa possibilité est offerte à toute personne de passer sur les différents sites pour vérifier l\'état des articles dans la période indiquée.', 'disposal-articles/May2025/lhSIH9x1VJRSmnprJSL7.jpg', '[\"disposal-articles\\/May2025\\/15BdJFjb9r2d8xUPY7L1.jpg\",\"disposal-articles\\/May2025\\/BjtzI1tXUUnf46YufW6k.jpg\",\"disposal-articles\\/May2025\\/NxCnF19CmTxx8jrwKSRX.jpg\"]', NULL, 'HP', '250 G6', NULL, 'ABIDJAN', 0, '2022-03-31 00:00:00', NULL, 'LAPTOP', '152191', 8, 256, '1', 'hp-250-g6-152191', 1, '2025-05-21 11:05:38', '2025-05-06 12:11:00'),
(233, '3', 'HP 250 G6 152186', 90000, 'Utilisable', 'Les images peuvent ne pas refléter l\'état réel des articles en vente. Tous les articles sont vendus tels quels. Pas de remboursement, pas d\'échange.\r\nLa possibilité est offerte à toute personne de passer sur les différents sites pour vérifier l\'état des articles dans la période indiquée.', 'disposal-articles/May2025/ggTeTGF4nxCsFvxZmR1V.jpg', '[\"disposal-articles\\/May2025\\/l6b1xxuH38vI3nboZJgJ.jpg\",\"disposal-articles\\/May2025\\/fQSnTaUXbKoujXTOjAt4.jpg\",\"disposal-articles\\/May2025\\/NFLrZHr4HjOa3IojbZUs.jpg\"]', NULL, 'HP', '250 G6', NULL, 'ABIDJAN', 0, '2022-03-31 00:00:00', NULL, 'LAPTOP', '152186', 8, 256, '1', 'hp-250-g6-152186', 1, '2025-05-21 11:05:32', '2025-05-06 12:11:00'),
(234, '3', 'HP 250 G6 152176', 90000, 'Utilisable', 'Les images peuvent ne pas refléter l\'état réel des articles en vente. Tous les articles sont vendus tels quels. Pas de remboursement, pas d\'échange.\r\nLa possibilité est offerte à toute personne de passer sur les différents sites pour vérifier l\'état des articles dans la période indiquée.', 'disposal-articles/May2025/SRESpzSho4qvkiFb6lzG.jpg', '[\"disposal-articles\\/May2025\\/J1ou8u9iKKJJRUEcyKH5.jpg\",\"disposal-articles\\/May2025\\/fNIXW8cEBujZ3eXNDh7W.jpg\",\"disposal-articles\\/May2025\\/JJkikps435Wj7PYyyb3g.jpg\"]', NULL, 'HP', '250 G6', NULL, 'ABIDJAN', 0, '2022-03-31 00:00:00', NULL, NULL, '152176', 8, 256, '1', 'hp-250-g6-152176', 1, '2025-05-21 11:07:04', '2025-05-06 12:11:00'),
(235, '3', 'HP 250 G6 152175', 90000, 'Utilisable', 'Les images peuvent ne pas refléter l\'état réel des articles en vente. Tous les articles sont vendus tels quels. Pas de remboursement, pas d\'échange.\r\nLa possibilité est offerte à toute personne de passer sur les différents sites pour vérifier l\'état des articles dans la période indiquée.', 'disposal-articles/May2025/9tkaO30gWeYRovlGkCsB.jpg', '[\"disposal-articles\\/May2025\\/kvnG2ZABZiYdRxbuI6oK.jpg\",\"disposal-articles\\/May2025\\/YvhtaCpsSGsF7Wol9ZKV.jpg\",\"disposal-articles\\/May2025\\/XnI3MYACwgFl1syWfn2T.jpg\"]', NULL, 'HP', '250 G6', NULL, 'ABIDJAN', 0, '2022-03-31 00:00:00', NULL, 'LAPTOP', '152175', 8, 256, '1', 'hp-250-g6-152175', 1, '2025-05-21 11:06:56', '2025-05-06 12:11:00'),
(236, '3', 'HP 250 G6 152172', 90000, 'Utilisable', 'Les images peuvent ne pas refléter l\'état réel des articles en vente. Tous les articles sont vendus tels quels. Pas de remboursement, pas d\'échange.\r\nLa possibilité est offerte à toute personne de passer sur les différents sites pour vérifier l\'état des articles dans la période indiquée.', 'disposal-articles/May2025/h5Ur4jGVtVJhqYJUQbAn.jpg', '[\"disposal-articles\\/May2025\\/s3BtN27iA2Zm8DNGPjPW.jpg\",\"disposal-articles\\/May2025\\/ymsPgAl7Fgvhqz8g2tFO.jpg\",\"disposal-articles\\/May2025\\/vlDxkZlxddkZAjteKzKc.jpg\"]', NULL, 'HP', '250 G6', NULL, 'ABIDJAN', 0, '2022-03-31 00:00:00', NULL, 'LAPTOP', '152172', 8, 256, '1', 'hp-250-g6-152172', 1, '2025-05-21 11:06:50', '2025-05-06 12:11:00'),
(237, '3', 'HP 250 G6 152164', 90000, 'Utilisable', 'Les images peuvent ne pas refléter l\'état réel des articles en vente. Tous les articles sont vendus tels quels. Pas de remboursement, pas d\'échange.\r\nLa possibilité est offerte à toute personne de passer sur les différents sites pour vérifier l\'état des articles dans la période indiquée.', 'disposal-articles/May2025/H2FdDE5RERn6zObwQoqD.jpg', '[\"disposal-articles\\/May2025\\/wIGLLkSTxh77p3BjWkjA.jpg\",\"disposal-articles\\/May2025\\/BncTlsSDMtH7xtbFrJJS.jpg\",\"disposal-articles\\/May2025\\/yqtMJDg2e7kdLuoUQSBz.jpg\"]', NULL, 'HP', '250 G6', NULL, 'ABIDJAN', 0, '2022-03-31 00:00:00', NULL, 'LAPTOP', '152164', 8, 256, '1', 'hp-250-g6-152164', 1, '2025-05-21 11:06:42', '2025-05-06 12:11:00'),
(238, '4', 'Groupe électrogène P15S  PERKINS', 300000, 'Utilisable', 'Les images peuvent ne pas refléter l\'état réel des articles en vente. Tous les articles sont vendus tels quels. Pas de remboursement, pas d\'échange.\r\nLa possibilité est offerte à toute personne de passer sur les différents sites pour vérifier l\'état des articles dans la période indiquée.', 'disposal-articles/May2025/iCZzwStaZvbYEDXFoifJ.jpg', NULL, NULL, NULL, 'P15S', NULL, 'KORHOGO', 0, NULL, NULL, 'Groupe électrogène', NULL, NULL, NULL, '1', 'groupe-electrogene-p15s-perkins', 1, '2025-05-16 07:59:23', '2025-05-06 12:11:00'),
(239, '4', 'Groupe électrogène P490  PERKINS', 500000, 'Utilisable', 'Les images peuvent ne pas refléter l\'état réel des articles en vente. Tous les articles sont vendus tels quels. Pas de remboursement, pas d\'échange.\r\nLa possibilité est offerte à toute personne de passer sur les différents sites pour vérifier l\'état des articles dans la période indiquée.', 'disposal-articles/May2025/Ysbe6pp9Zr4TWYBh4LxS.jpg', NULL, NULL, NULL, 'P490', NULL, 'MAN', 0, NULL, NULL, 'Groupe électrogène', NULL, NULL, NULL, '1', 'groupe-electrogene-p490-perkins', 1, '2025-05-15 14:00:36', '2025-05-06 12:11:00'),
(240, '4', 'Groupe électrogène 5 KVA HIGHLIGHT 5 KVA', 100000, 'Utilisable', 'Les images peuvent ne pas refléter l\'état réel des articles en vente. Tous les articles sont vendus tels quels. Pas de remboursement, pas d\'échange.\r\nLa possibilité est offerte à toute personne de passer sur les différents sites pour vérifier l\'état des articles dans la période indiquée.', 'disposal-articles/May2025/YuBXj8LkWKd5wG7PL3ai.jpg', '[\"disposal-articles\\/May2025\\/cR5PDymOL06kdRchrQWc.jpg\",\"disposal-articles\\/May2025\\/QQeSthW0ACQKXnFUMEGQ.jpg\",\"disposal-articles\\/May2025\\/SvGt0j84HWL6oOdp0Bqm.jpg\",\"disposal-articles\\/May2025\\/DfeuSgQgo3zcsyoV3MG8.jpg\"]', NULL, NULL, '5 KVA', NULL, 'YAMOUSSOUKRO', 0, NULL, NULL, 'Groupe électrogène', NULL, NULL, NULL, '1', 'groupe-electrogene-5-kva-highlight-5-kva', 1, '2025-05-16 07:44:34', '2025-05-06 12:11:00'),
(241, '5', 'Conteneur préfabriqué   5m sur 2m', 750000, 'Utilisable', 'Les images peuvent ne pas refléter l\'état réel des articles en vente. Tous les articles sont vendus tels quels. Pas de remboursement, pas d\'échange.\r\nLa possibilité est offerte à toute personne de passer sur les différents sites pour vérifier l\'état des articles dans la période indiquée.', 'disposal-articles/May2025/mBEeusC5OSCZkWL6jwCN.jpg', NULL, NULL, NULL, NULL, NULL, 'KORHOGO', 0, NULL, NULL, 'Conteneur préfabriqué', NULL, NULL, NULL, '1', 'conteneur-prefabrique-5m-sur-2m', 1, '2025-05-15 14:36:23', '2025-05-06 12:11:00'),
(242, '5', 'Conteneur préfabriqué   5m sur 2m', 750000, 'Utilisable', 'Les images peuvent ne pas refléter l\'état réel des articles en vente. Tous les articles sont vendus tels quels. Pas de remboursement, pas d\'échange.\r\nLa possibilité est offerte à toute personne de passer sur les différents sites pour vérifier l\'état des articles dans la période indiquée.', 'disposal-articles/May2025/hhmb28MIkyzMP0CgOG3G.jpg', NULL, NULL, NULL, NULL, NULL, 'KORHOGO', 0, NULL, NULL, 'Conteneur préfabriqué', NULL, NULL, NULL, '1', 'conteneur-prefabrique2-5m-sur-2m', 1, '2025-05-15 14:37:09', '2025-05-06 12:11:00'),
(243, '6', 'Débroussailleuse 2 temps STHIL FS 400', 50000, 'Utilisable', 'Les images peuvent ne pas refléter l\'état réel des articles en vente. Tous les articles sont vendus tels quels. Pas de remboursement, pas d\'échange.\r\nLa possibilité est offerte à toute personne de passer sur les différents sites pour vérifier l\'état des articles dans la période indiquée.', 'disposal-articles/May2025/r3pSF9b8Y89ORPtMn2cO.jpg', '[\"disposal-articles\\/May2025\\/bOw9E7r1i4nJSWm2xr9z.jpg\",\"disposal-articles\\/May2025\\/pbELlDHDCHRgPVDZzRwx.jpg\",\"disposal-articles\\/May2025\\/NBq3xPKZJowNI3kj93vX.jpg\"]', NULL, NULL, NULL, NULL, 'YAMOUSSOUKRO', 0, NULL, NULL, NULL, NULL, 0, 0, '1', 'debroussailleuse-2-temps-sthil-fs-400', 1, '2025-05-16 07:41:11', '2025-05-06 12:11:00'),
(244, '6', 'Table de réunion  Bois ciré 3m sur 2m', 100000, 'Utilisable', 'Les images peuvent ne pas refléter l\'état réel des articles en vente. Tous les articles sont vendus tels quels. Pas de remboursement, pas d\'échange.\r\nLa possibilité est offerte à toute personne de passer sur les différents sites pour vérifier l\'état des articles dans la période indiquée.', 'disposal-articles/May2025/663GnwarzRnlxLIqlVDw.jpg', '[\"disposal-articles\\/May2025\\/gh6iKxxoKJkHGXd4f3wX.jpg\",\"disposal-articles\\/May2025\\/4kBZ2U8ckpc4AZECbC0H.jpg\"]', NULL, NULL, NULL, NULL, 'MAN', 0, NULL, NULL, NULL, NULL, 0, 0, '1', 'table-de-reunion-bois-cire-3m-sur-2m', 1, '2025-05-21 11:10:02', '2025-05-06 12:11:00'),
(245, '6', 'Armoire de rangement  Deux Battant vitré', 40000, 'Utilisable', 'Les images peuvent ne pas refléter l\'état réel des articles en vente. Tous les articles sont vendus tels quels. Pas de remboursement, pas d\'échange.\r\nLa possibilité est offerte à toute personne de passer sur les différents sites pour vérifier l\'état des articles dans la période indiquée.', 'disposal-articles/May2025/mIMfzQxrwVInDxr6Rz7i.jpg', NULL, NULL, NULL, NULL, NULL, 'MAN', 0, NULL, NULL, NULL, NULL, 0, 0, '2', 'armoire-de-rangement-deux-battant-vitre', 1, '2025-05-15 14:28:01', '2025-05-06 12:11:00'),
(246, '6', 'Fauteuil agent + Chaise avec accoudoir', 15000, 'Utilisable', 'Les images peuvent ne pas refléter l\'état réel des articles en vente. Tous les articles sont vendus tels quels. Pas de remboursement, pas d\'échange.\r\nLa possibilité est offerte à toute personne de passer sur les différents sites pour vérifier l\'état des articles dans la période indiquée.', 'disposal-articles/May2025/uH0MWwXpEwMDV8CcVq8z.jpg', NULL, NULL, NULL, NULL, NULL, 'MAN', 0, NULL, NULL, NULL, NULL, 0, 0, '7', 'fauteuil-agent-chaise-avec-accoudoir', 1, '2025-05-21 11:09:52', '2025-05-06 12:11:00'),
(247, '6', 'Gazinière  04 feux', 40000, 'Utilisable', 'Les images peuvent ne pas refléter l\'état réel des articles en vente. Tous les articles sont vendus tels quels. Pas de remboursement, pas d\'échange.\r\nLa possibilité est offerte à toute personne de passer sur les différents sites pour vérifier l\'état des articles dans la période indiquée.', 'disposal-articles/May2025/KvX6Mknt68e5Nlt3H5ds.jpg', NULL, NULL, NULL, NULL, NULL, 'MAN', 0, NULL, NULL, NULL, NULL, 0, 0, '1', 'gaziniere-04-feux', 1, '2025-05-21 11:09:43', '2025-05-06 12:11:00'),
(248, '6', 'Open space 04 positions', 60000, 'Utilisable', 'Les images peuvent ne pas refléter l\'état réel des articles en vente. Tous les articles sont vendus tels quels. Pas de remboursement, pas d\'échange.\r\nLa possibilité est offerte à toute personne de passer sur les différents sites pour vérifier l\'état des articles dans la période indiquée.', 'disposal-articles/May2025/468a8IyrjTBwpceOhJKP.jpg', NULL, NULL, NULL, NULL, NULL, 'MAN', 0, NULL, NULL, NULL, NULL, 0, 0, '1', 'open-space-04-positions', 1, '2025-05-21 11:09:18', '2025-05-06 12:11:00'),
(249, '6', 'Open Space 02 positions  02 positions', 30000, 'Utilisable', 'Les images peuvent ne pas refléter l\'état réel des articles en vente. Tous les articles sont vendus tels quels. Pas de remboursement, pas d\'échange.\r\nLa possibilité est offerte à toute personne de passer sur les différents sites pour vérifier l\'état des articles dans la période indiquée.', 'disposal-articles/May2025/VwvhnaHYBQHYCFhmKddt.jpg', '[\"disposal-articles\\/May2025\\/1VbjX8n3oA0UnREJ5vTx.jpg\",\"disposal-articles\\/May2025\\/zC4j8nzFRyDYKKxASg6K.jpg\"]', NULL, NULL, NULL, NULL, 'MAN', 0, NULL, NULL, NULL, NULL, 0, 0, '1', 'open-space-02-positions-02-positions', 1, '2025-05-15 14:27:08', '2025-05-06 12:11:00'),
(250, '6', 'Télévision 50 pouces  Smart', 150000, 'Utilisable', 'Les images peuvent ne pas refléter l\'état réel des articles en vente. Tous les articles sont vendus tels quels. Pas de remboursement, pas d\'échange.\r\nLa possibilité est offerte à toute personne de passer sur les différents sites pour vérifier l\'état des articles dans la période indiquée.', 'disposal-articles/May2025/0mNfcj0EoIhu4bcUCxJs.jpg', NULL, NULL, NULL, NULL, NULL, 'KORHOGO', 0, NULL, NULL, NULL, NULL, 0, 0, '1', 'television-50-pouces-smart', 1, '2025-05-16 07:57:48', '2025-05-06 12:11:00'),
(251, '6', 'Télévision 24 pouces  Smart', 25000, 'Utilisable', 'Les images peuvent ne pas refléter l\'état réel des articles en vente. Tous les articles sont vendus tels quels. Pas de remboursement, pas d\'échange.\r\nLa possibilité est offerte à toute personne de passer sur les différents sites pour vérifier l\'état des articles dans la période indiquée.', 'disposal-articles/May2025/Ub9ESURsHJsVy7pqxKDj.jpg', NULL, NULL, NULL, NULL, NULL, 'MAN', 0, NULL, NULL, NULL, NULL, 0, 0, '1', 'television-24-pouces-smart', 1, '2025-05-15 14:01:21', '2025-05-06 12:11:00'),
(252, '6', 'Fauteuil de direction', 40000, 'Utilisable', 'Les images peuvent ne pas refléter l\'état réel des articles en vente. Tous les articles sont vendus tels quels. Pas de remboursement, pas d\'échange.\r\nLa possibilité est offerte à toute personne de passer sur les différents sites pour vérifier l\'état des articles dans la période indiquée.', 'disposal-articles/May2025/2Fc2Wm61g3G4zWthbdpG.jpg', '[\"disposal-articles\\/May2025\\/7hzIJerRqOeacRIzNBSP.jpg\",\"disposal-articles\\/May2025\\/E3Z6Zgxd7f4rn3qb5wkc.jpg\",\"disposal-articles\\/May2025\\/7gyImHo1pfip7kMv2qe0.jpg\"]', NULL, NULL, NULL, NULL, 'MAN', 0, NULL, NULL, NULL, NULL, 0, 0, '3', 'fauteuil-de-direction', 1, '2025-05-21 11:09:11', '2025-05-06 12:11:00'),
(253, '6', 'Chaise rouge de ceremonie', 1500, 'Utilisable', 'Les images peuvent ne pas refléter l\'état réel des articles en vente. Tous les articles sont vendus tels quels. Pas de remboursement, pas d\'échange.\r\nLa possibilité est offerte à toute personne de passer sur les différents sites pour vérifier l\'état des articles dans la période indiquée.', 'disposal-articles/May2025/AiyEJwXG3hRRvdvLBzJT.jpg', NULL, NULL, NULL, NULL, NULL, 'MAN', 0, NULL, NULL, NULL, NULL, 0, 0, '2', 'chaise-rouge-de-ceremonie', 1, '2025-05-21 11:09:04', '2025-05-06 12:11:00'),
(254, '6', 'Bureau en bois  1,5 m sur 1m', 10000, 'Utilisable', 'Les images peuvent ne pas refléter l\'état réel des articles en vente. Tous les articles sont vendus tels quels. Pas de remboursement, pas d\'échange.\r\nLa possibilité est offerte à toute personne de passer sur les différents sites pour vérifier l\'état des articles dans la période indiquée.', 'disposal-articles/May2025/dOxK5qVHuvNfvY2r6wIM.jpg', NULL, NULL, NULL, NULL, NULL, 'MAN', 0, NULL, NULL, NULL, NULL, 0, 0, '5', 'bureau-en-bois-1-5-m-sur-1m', 1, '2025-05-21 11:08:52', '2025-05-06 12:11:00'),
(255, '6', 'Etagère en bois  Trois niveaux', 10000, 'Utilisable', 'Les images peuvent ne pas refléter l\'état réel des articles en vente. Tous les articles sont vendus tels quels. Pas de remboursement, pas d\'échange.\r\nLa possibilité est offerte à toute personne de passer sur les différents sites pour vérifier l\'état des articles dans la période indiquée.', 'disposal-articles/May2025/KlyUrEXrjdE81fW2bXJy.jpg', '[\"disposal-articles\\/May2025\\/d13a7Z4Ksis3bg2Y048B.jpg\",\"disposal-articles\\/May2025\\/LwIms3w6DLHUfdkQJeQl.jpg\"]', NULL, NULL, NULL, NULL, 'MAN', 0, NULL, NULL, NULL, NULL, 0, 0, '2', 'etagere-en-bois-trois-niveaux', 1, '2025-05-21 11:08:42', '2025-05-06 12:11:00'),
(256, '6', 'Table en bois simple  2 m sur 1 m', 5000, 'Utilisable', 'Les images peuvent ne pas refléter l\'état réel des articles en vente. Tous les articles sont vendus tels quels. Pas de remboursement, pas d\'échange.\r\nLa possibilité est offerte à toute personne de passer sur les différents sites pour vérifier l\'état des articles dans la période indiquée.', 'disposal-articles/May2025/SfbVUatP6Iy7NHcwYhDO.jpg', NULL, NULL, NULL, NULL, NULL, 'MAN', 0, NULL, NULL, NULL, NULL, 0, 0, '1', 'table-en-bois-simple-2-m-sur-1-m', 1, '2025-05-21 11:26:03', '2025-05-06 12:11:00'),
(257, '6', 'Futs de 1000 Litres  Plastique 1000 Litres', 35000, 'Utilisable', 'Les images peuvent ne pas refléter l\'état réel des articles en vente. Tous les articles sont vendus tels quels. Pas de remboursement, pas d\'échange.\r\nLa possibilité est offerte à toute personne de passer sur les différents sites pour vérifier l\'état des articles dans la période indiquée.', 'disposal-articles/May2025/wHtORoTVVFloCrs92NXg.jpg', NULL, NULL, NULL, NULL, NULL, 'MAN', 0, NULL, NULL, NULL, NULL, 0, 0, '10', 'futs-de-1000-litres-plastique-1000-litres', 1, '2025-05-15 14:10:30', '2025-05-06 12:11:00'),
(258, '6', 'Chaise en bois rembourrée', 1000, 'Utilisable', 'Les images peuvent ne pas refléter l\'état réel des articles en vente. Tous les articles sont vendus tels quels. Pas de remboursement, pas d\'échange.\r\nLa possibilité est offerte à toute personne de passer sur les différents sites pour vérifier l\'état des articles dans la période indiquée.', 'disposal-articles/May2025/AjSPRXzePRe0DORtg9qS.jpg', NULL, NULL, NULL, NULL, NULL, 'MAN', NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', 'chaise-en-bois-rembourree', 1, '2025-05-15 14:07:31', '2025-05-15 14:07:31');

-- --------------------------------------------------------

--
-- Table structure for table `disposal_lots`
--

CREATE TABLE `disposal_lots` (
  `id` int UNSIGNED NOT NULL,
  `name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `image` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `date_cloture` timestamp NULL DEFAULT NULL,
  `slug` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `disposal_lots`
--

INSERT INTO `disposal_lots` (`id`, `name`, `image`, `created_at`, `updated_at`, `date_cloture`, `slug`) VALUES
(1, 'LOT 1 : VEHICULES', 'disposal-lots\\January2026\\REhyrlLZnMPJ5zBW3Zcf.jpg', '2025-05-05 17:24:00', '2026-01-28 15:29:26', '2026-03-30 17:45:00', 'lot-1-vehicules'),
(2, 'LOT 2 : MOTOS', 'disposal-lots\\January2026\\q8FLOg3qKvVhQ57KVp6d.jpg', '2025-05-05 17:26:00', '2026-01-28 15:31:37', '2026-03-30 17:45:00', 'lot-2-motos'),
(3, 'LOT 3 : EQUIPEMENTS INFORMATIQUES', 'disposal-lots\\January2026\\Cy0dRBIzS4mO4OgK4nsz.jpg', '2025-05-05 17:32:00', '2026-01-28 15:33:25', '2026-03-30 17:45:00', 'lot-3-equipements-informatiques'),
(4, 'LOT 4 : GROUPE ELECTROGENE', 'disposal-lots\\January2026\\SYgS13hLTPleIVKc9Kc4.png', '2025-05-06 09:56:00', '2026-01-28 15:35:01', '2026-03-30 17:45:00', 'lot-4-groupe-electrogene'),
(5, 'LOT 5 : CONTENEUR PREFABRIQUE', 'disposal-lots\\January2026\\T8rm9LdriWmUFrYhJ9uV.jpg', '2025-05-06 09:57:00', '2026-01-28 15:36:06', '2026-03-30 17:45:00', 'lot-5-conteneur-prefabrique'),
(6, 'LOT 6 : DIVERS', 'disposal-lots\\January2026\\LE1hmbxDrz0UrSPaSKLj.png', '2025-05-06 09:58:00', '2026-01-29 10:28:43', '2026-03-30 17:45:00', 'lot-6-divers');

-- --------------------------------------------------------

--
-- Table structure for table `encherissements`
--

CREATE TABLE `encherissements` (
  `id` int UNSIGNED NOT NULL,
  `encherisseur_nom` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `encherisseur_prenom` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `encherisseur_email` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `encherisseur_contact` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `encherisseur_offre` int DEFAULT NULL,
  `encherisseur_qte` int DEFAULT NULL,
  `disposal_articles_id` int DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `failed_jobs`
--

CREATE TABLE `failed_jobs` (
  `id` bigint UNSIGNED NOT NULL,
  `uuid` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `connection` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `queue` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `exception` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `menus`
--

CREATE TABLE `menus` (
  `id` int UNSIGNED NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `menus`
--

INSERT INTO `menus` (`id`, `name`, `created_at`, `updated_at`) VALUES
(1, 'admin', '2026-01-26 15:05:27', '2026-01-26 15:05:27'),
(2, 'front-menu', '2026-01-26 16:54:23', '2026-01-26 16:54:23');

-- --------------------------------------------------------

--
-- Table structure for table `menu_items`
--

CREATE TABLE `menu_items` (
  `id` int UNSIGNED NOT NULL,
  `menu_id` int UNSIGNED DEFAULT NULL,
  `title` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `url` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `target` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT '_self',
  `icon_class` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `color` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `parent_id` int DEFAULT NULL,
  `order` int NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `route` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `parameters` text COLLATE utf8mb4_unicode_ci
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `menu_items`
--

INSERT INTO `menu_items` (`id`, `menu_id`, `title`, `url`, `target`, `icon_class`, `color`, `parent_id`, `order`, `created_at`, `updated_at`, `route`, `parameters`) VALUES
(1, 1, 'Dashboard', '', '_self', 'voyager-boat', NULL, NULL, 1, '2026-01-26 15:05:27', '2026-01-26 15:05:27', 'voyager.dashboard', NULL),
(2, 1, 'Media', '', '_self', 'voyager-images', NULL, NULL, 7, '2026-01-26 15:05:27', '2026-01-29 13:59:48', 'voyager.media.index', NULL),
(3, 1, 'Users', '', '_self', 'voyager-person', NULL, NULL, 6, '2026-01-26 15:05:27', '2026-01-29 13:59:55', 'voyager.users.index', NULL),
(4, 1, 'Roles', '', '_self', 'voyager-lock', NULL, NULL, 5, '2026-01-26 15:05:27', '2026-01-29 13:59:55', 'voyager.roles.index', NULL),
(5, 1, 'Tools', '', '_self', 'voyager-tools', NULL, NULL, 11, '2026-01-26 15:05:27', '2026-01-29 13:59:48', NULL, NULL),
(6, 1, 'Menu Builder', '', '_self', 'voyager-list', NULL, 5, 1, '2026-01-26 15:05:27', '2026-01-29 13:59:42', 'voyager.menus.index', NULL),
(7, 1, 'Database', '', '_self', 'voyager-data', NULL, 5, 2, '2026-01-26 15:05:27', '2026-01-29 13:59:42', 'voyager.database.index', NULL),
(8, 1, 'Compass', '', '_self', 'voyager-compass', NULL, 5, 3, '2026-01-26 15:05:27', '2026-01-29 13:59:42', 'voyager.compass.index', NULL),
(9, 1, 'BREAD', '', '_self', 'voyager-bread', NULL, 5, 4, '2026-01-26 15:05:27', '2026-01-29 13:59:42', 'voyager.bread.index', NULL),
(10, 1, 'Settings', '', '_self', 'voyager-settings', NULL, NULL, 12, '2026-01-26 15:05:27', '2026-01-29 13:59:48', 'voyager.settings.index', NULL),
(11, 1, 'Categories', '', '_self', 'voyager-categories', NULL, NULL, 10, '2026-01-26 15:05:27', '2026-01-29 13:59:48', 'voyager.categories.index', NULL),
(12, 1, 'Posts', '', '_self', 'voyager-news', NULL, NULL, 8, '2026-01-26 15:05:28', '2026-01-29 13:59:48', 'voyager.posts.index', NULL),
(13, 1, 'Pages', '', '_self', 'voyager-file-text', NULL, NULL, 9, '2026-01-26 15:05:28', '2026-01-29 13:59:48', 'voyager.pages.index', NULL),
(14, 1, 'Encherissements', '', '_self', 'voyager-wand', '#000000', NULL, 2, '2026-01-26 16:10:30', '2026-01-29 14:00:33', 'voyager.encherissements.index', 'null'),
(15, 1, 'Disposal Lots', '', '_self', 'voyager-harddrive', '#000000', NULL, 3, '2026-01-26 16:48:29', '2026-01-29 14:01:38', 'voyager.disposal-lots.index', 'null'),
(16, 1, 'Disposal Articles', '', '_self', 'voyager-sun', '#000000', NULL, 4, '2026-01-26 16:48:56', '2026-01-29 14:01:57', 'voyager.disposal-articles.index', 'null'),
(17, 2, 'Accueil', '/', '_self', NULL, '#000000', NULL, 1, '2026-01-26 16:54:50', '2026-01-29 10:33:13', NULL, ''),
(21, 2, 'LOT 1 : Véhicules', '/disposal-categorie/lot-1-vehicules', '_self', 'cat-news', '#000000', NULL, 2, '2026-01-28 11:51:02', '2026-01-29 10:35:14', NULL, ''),
(22, 2, 'LOT 2 : Motos', '/disposal-categorie/lot-2-motos', '_self', 'cat-lifestyle', '#000000', NULL, 3, '2026-01-28 11:52:00', '2026-01-29 10:35:25', NULL, ''),
(23, 2, 'LOT 3 : Equipements informatiques', '/disposal-categorie/lot-3-equipements-informatiques', '_self', 'cat-sports', '#000000', NULL, 4, '2026-01-28 11:53:03', '2026-01-29 10:35:52', NULL, ''),
(24, 2, 'LOT 6 : Divers', '/disposal-categorie/lot-6-divers', '_self', 'cat-business', '#000000', NULL, 7, '2026-01-28 11:54:06', '2026-01-29 10:37:19', NULL, ''),
(25, 2, 'LOT 4 : Groupe électrogène', '/disposal-categorie/lot-4-groupe-electrogene', '_self', 'cat-showtime', '#000000', NULL, 5, '2026-01-29 10:33:07', '2026-01-29 10:51:34', NULL, ''),
(26, 2, 'LOT 5 : Conteneur préfabriqué', '/disposal-categorie/lot-5-conteneur-prefabrique', '_self', 'cat-extra', '#000000', NULL, 6, '2026-01-29 10:33:55', '2026-01-29 10:51:58', NULL, '');

-- --------------------------------------------------------

--
-- Table structure for table `migrations`
--

CREATE TABLE `migrations` (
  `id` int UNSIGNED NOT NULL,
  `migration` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `batch` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `migrations`
--

INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
(1, '2014_10_12_000000_create_users_table', 1),
(2, '2014_10_12_100000_create_password_reset_tokens_table', 1),
(3, '2016_01_01_000000_add_voyager_user_fields', 1),
(4, '2016_01_01_000000_create_data_types_table', 1),
(5, '2016_05_19_173453_create_menu_table', 1),
(6, '2016_10_21_190000_create_roles_table', 1),
(7, '2016_10_21_190000_create_settings_table', 1),
(8, '2016_11_30_135954_create_permission_table', 1),
(9, '2016_11_30_141208_create_permission_role_table', 1),
(10, '2016_12_26_201236_data_types__add__server_side', 1),
(11, '2017_01_13_000000_add_route_to_menu_items_table', 1),
(12, '2017_01_14_005015_create_translations_table', 1),
(13, '2017_01_15_000000_make_table_name_nullable_in_permissions_table', 1),
(14, '2017_03_06_000000_add_controller_to_data_types_table', 1),
(15, '2017_04_21_000000_add_order_to_data_rows_table', 1),
(16, '2017_07_05_210000_add_policyname_to_data_types_table', 1),
(17, '2017_08_05_000000_add_group_to_settings_table', 1),
(18, '2017_11_26_013050_add_user_role_relationship', 1),
(19, '2017_11_26_015000_create_user_roles_table', 1),
(20, '2018_03_11_000000_add_user_settings', 1),
(21, '2018_03_14_000000_add_details_to_data_types_table', 1),
(22, '2018_03_16_000000_make_settings_value_nullable', 1),
(23, '2019_08_19_000000_create_failed_jobs_table', 1),
(24, '2019_12_14_000001_create_personal_access_tokens_table', 1),
(25, '2016_01_01_000000_create_pages_table', 2),
(26, '2016_01_01_000000_create_posts_table', 2),
(27, '2016_02_15_204651_create_categories_table', 2),
(28, '2017_04_11_000000_alter_post_nullable_fields_table', 2);

-- --------------------------------------------------------

--
-- Table structure for table `pages`
--

CREATE TABLE `pages` (
  `id` int UNSIGNED NOT NULL,
  `author_id` int NOT NULL,
  `title` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `excerpt` text COLLATE utf8mb4_unicode_ci,
  `body` text COLLATE utf8mb4_unicode_ci,
  `image` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `slug` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `meta_description` text COLLATE utf8mb4_unicode_ci,
  `meta_keywords` text COLLATE utf8mb4_unicode_ci,
  `status` enum('ACTIVE','INACTIVE') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'INACTIVE',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `pages`
--

INSERT INTO `pages` (`id`, `author_id`, `title`, `excerpt`, `body`, `image`, `slug`, `meta_description`, `meta_keywords`, `status`, `created_at`, `updated_at`) VALUES
(1, 0, 'Hello World', 'Hang the jib grog grog blossom grapple dance the hempen jig gangway pressgang bilge rat to go on account lugger. Nelsons folly gabion line draught scallywag fire ship gaff fluke fathom case shot. Sea Legs bilge rat sloop matey gabion long clothes run a shot across the bow Gold Road cog league.', '<p>Hello World. Scallywag grog swab Cat o\'nine tails scuttle rigging hardtack cable nipper Yellow Jack. Handsomely spirits knave lad killick landlubber or just lubber deadlights chantey pinnace crack Jennys tea cup. Provost long clothes black spot Yellow Jack bilged on her anchor league lateen sail case shot lee tackle.</p>\n<p>Ballast spirits fluke topmast me quarterdeck schooner landlubber or just lubber gabion belaying pin. Pinnace stern galleon starboard warp carouser to go on account dance the hempen jig jolly boat measured fer yer chains. Man-of-war fire in the hole nipperkin handsomely doubloon barkadeer Brethren of the Coast gibbet driver squiffy.</p>', 'pages/page1.jpg', 'hello-world', 'Yar Meta Description', 'Keyword1, Keyword2', 'ACTIVE', '2026-01-26 15:05:28', '2026-01-26 15:05:28');

-- --------------------------------------------------------

--
-- Table structure for table `password_reset_tokens`
--

CREATE TABLE `password_reset_tokens` (
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `token` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `permissions`
--

CREATE TABLE `permissions` (
  `id` bigint UNSIGNED NOT NULL,
  `key` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `table_name` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `permissions`
--

INSERT INTO `permissions` (`id`, `key`, `table_name`, `created_at`, `updated_at`) VALUES
(1, 'browse_admin', NULL, '2026-01-26 15:05:27', '2026-01-26 15:05:27'),
(2, 'browse_bread', NULL, '2026-01-26 15:05:27', '2026-01-26 15:05:27'),
(3, 'browse_database', NULL, '2026-01-26 15:05:27', '2026-01-26 15:05:27'),
(4, 'browse_media', NULL, '2026-01-26 15:05:27', '2026-01-26 15:05:27'),
(5, 'browse_compass', NULL, '2026-01-26 15:05:27', '2026-01-26 15:05:27'),
(6, 'browse_menus', 'menus', '2026-01-26 15:05:27', '2026-01-26 15:05:27'),
(7, 'read_menus', 'menus', '2026-01-26 15:05:27', '2026-01-26 15:05:27'),
(8, 'edit_menus', 'menus', '2026-01-26 15:05:27', '2026-01-26 15:05:27'),
(9, 'add_menus', 'menus', '2026-01-26 15:05:27', '2026-01-26 15:05:27'),
(10, 'delete_menus', 'menus', '2026-01-26 15:05:27', '2026-01-26 15:05:27'),
(11, 'browse_roles', 'roles', '2026-01-26 15:05:27', '2026-01-26 15:05:27'),
(12, 'read_roles', 'roles', '2026-01-26 15:05:27', '2026-01-26 15:05:27'),
(13, 'edit_roles', 'roles', '2026-01-26 15:05:27', '2026-01-26 15:05:27'),
(14, 'add_roles', 'roles', '2026-01-26 15:05:27', '2026-01-26 15:05:27'),
(15, 'delete_roles', 'roles', '2026-01-26 15:05:27', '2026-01-26 15:05:27'),
(16, 'browse_users', 'users', '2026-01-26 15:05:27', '2026-01-26 15:05:27'),
(17, 'read_users', 'users', '2026-01-26 15:05:27', '2026-01-26 15:05:27'),
(18, 'edit_users', 'users', '2026-01-26 15:05:27', '2026-01-26 15:05:27'),
(19, 'add_users', 'users', '2026-01-26 15:05:27', '2026-01-26 15:05:27'),
(20, 'delete_users', 'users', '2026-01-26 15:05:27', '2026-01-26 15:05:27'),
(21, 'browse_settings', 'settings', '2026-01-26 15:05:27', '2026-01-26 15:05:27'),
(22, 'read_settings', 'settings', '2026-01-26 15:05:27', '2026-01-26 15:05:27'),
(23, 'edit_settings', 'settings', '2026-01-26 15:05:27', '2026-01-26 15:05:27'),
(24, 'add_settings', 'settings', '2026-01-26 15:05:27', '2026-01-26 15:05:27'),
(25, 'delete_settings', 'settings', '2026-01-26 15:05:27', '2026-01-26 15:05:27'),
(26, 'browse_categories', 'categories', '2026-01-26 15:05:27', '2026-01-26 15:05:27'),
(27, 'read_categories', 'categories', '2026-01-26 15:05:27', '2026-01-26 15:05:27'),
(28, 'edit_categories', 'categories', '2026-01-26 15:05:27', '2026-01-26 15:05:27'),
(29, 'add_categories', 'categories', '2026-01-26 15:05:27', '2026-01-26 15:05:27'),
(30, 'delete_categories', 'categories', '2026-01-26 15:05:27', '2026-01-26 15:05:27'),
(31, 'browse_posts', 'posts', '2026-01-26 15:05:28', '2026-01-26 15:05:28'),
(32, 'read_posts', 'posts', '2026-01-26 15:05:28', '2026-01-26 15:05:28'),
(33, 'edit_posts', 'posts', '2026-01-26 15:05:28', '2026-01-26 15:05:28'),
(34, 'add_posts', 'posts', '2026-01-26 15:05:28', '2026-01-26 15:05:28'),
(35, 'delete_posts', 'posts', '2026-01-26 15:05:28', '2026-01-26 15:05:28'),
(36, 'browse_pages', 'pages', '2026-01-26 15:05:28', '2026-01-26 15:05:28'),
(37, 'read_pages', 'pages', '2026-01-26 15:05:28', '2026-01-26 15:05:28'),
(38, 'edit_pages', 'pages', '2026-01-26 15:05:28', '2026-01-26 15:05:28'),
(39, 'add_pages', 'pages', '2026-01-26 15:05:28', '2026-01-26 15:05:28'),
(40, 'delete_pages', 'pages', '2026-01-26 15:05:28', '2026-01-26 15:05:28'),
(41, 'browse_encherissements', 'encherissements', '2026-01-26 16:10:30', '2026-01-26 16:10:30'),
(42, 'read_encherissements', 'encherissements', '2026-01-26 16:10:30', '2026-01-26 16:10:30'),
(43, 'edit_encherissements', 'encherissements', '2026-01-26 16:10:30', '2026-01-26 16:10:30'),
(44, 'add_encherissements', 'encherissements', '2026-01-26 16:10:30', '2026-01-26 16:10:30'),
(45, 'delete_encherissements', 'encherissements', '2026-01-26 16:10:30', '2026-01-26 16:10:30'),
(46, 'browse_disposal_lots', 'disposal_lots', '2026-01-26 16:48:29', '2026-01-26 16:48:29'),
(47, 'read_disposal_lots', 'disposal_lots', '2026-01-26 16:48:29', '2026-01-26 16:48:29'),
(48, 'edit_disposal_lots', 'disposal_lots', '2026-01-26 16:48:29', '2026-01-26 16:48:29'),
(49, 'add_disposal_lots', 'disposal_lots', '2026-01-26 16:48:29', '2026-01-26 16:48:29'),
(50, 'delete_disposal_lots', 'disposal_lots', '2026-01-26 16:48:29', '2026-01-26 16:48:29'),
(51, 'browse_disposal_articles', 'disposal_articles', '2026-01-26 16:48:56', '2026-01-26 16:48:56'),
(52, 'read_disposal_articles', 'disposal_articles', '2026-01-26 16:48:56', '2026-01-26 16:48:56'),
(53, 'edit_disposal_articles', 'disposal_articles', '2026-01-26 16:48:56', '2026-01-26 16:48:56'),
(54, 'add_disposal_articles', 'disposal_articles', '2026-01-26 16:48:56', '2026-01-26 16:48:56'),
(55, 'delete_disposal_articles', 'disposal_articles', '2026-01-26 16:48:56', '2026-01-26 16:48:56');

-- --------------------------------------------------------

--
-- Table structure for table `permission_role`
--

CREATE TABLE `permission_role` (
  `permission_id` bigint UNSIGNED NOT NULL,
  `role_id` bigint UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `permission_role`
--

INSERT INTO `permission_role` (`permission_id`, `role_id`) VALUES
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
(52, 1),
(53, 1),
(54, 1),
(55, 1);

-- --------------------------------------------------------

--
-- Table structure for table `personal_access_tokens`
--

CREATE TABLE `personal_access_tokens` (
  `id` bigint UNSIGNED NOT NULL,
  `tokenable_type` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `tokenable_id` bigint UNSIGNED NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `token` varchar(64) COLLATE utf8mb4_unicode_ci NOT NULL,
  `abilities` text COLLATE utf8mb4_unicode_ci,
  `last_used_at` timestamp NULL DEFAULT NULL,
  `expires_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `posts`
--

CREATE TABLE `posts` (
  `id` int UNSIGNED NOT NULL,
  `author_id` int NOT NULL,
  `category_id` int DEFAULT NULL,
  `title` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `seo_title` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `excerpt` text COLLATE utf8mb4_unicode_ci,
  `body` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `image` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `slug` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `meta_description` text COLLATE utf8mb4_unicode_ci,
  `meta_keywords` text COLLATE utf8mb4_unicode_ci,
  `status` enum('PUBLISHED','DRAFT','PENDING') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'DRAFT',
  `featured` tinyint(1) NOT NULL DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `posts`
--

INSERT INTO `posts` (`id`, `author_id`, `category_id`, `title`, `seo_title`, `excerpt`, `body`, `image`, `slug`, `meta_description`, `meta_keywords`, `status`, `featured`, `created_at`, `updated_at`) VALUES
(1, 0, NULL, 'Lorem Ipsum Post', NULL, 'This is the excerpt for the Lorem Ipsum Post', '<p>This is the body of the lorem ipsum post</p>', 'posts/post1.jpg', 'lorem-ipsum-post', 'This is the meta description', 'keyword1, keyword2, keyword3', 'PUBLISHED', 0, '2026-01-26 15:05:28', '2026-01-26 15:05:28'),
(2, 0, NULL, 'My Sample Post', NULL, 'This is the excerpt for the sample Post', '<p>This is the body for the sample post, which includes the body.</p>\n                <h2>We can use all kinds of format!</h2>\n                <p>And include a bunch of other stuff.</p>', 'posts/post2.jpg', 'my-sample-post', 'Meta Description for sample post', 'keyword1, keyword2, keyword3', 'PUBLISHED', 0, '2026-01-26 15:05:28', '2026-01-26 15:05:28'),
(3, 0, NULL, 'Latest Post', NULL, 'This is the excerpt for the latest post', '<p>This is the body for the latest post</p>', 'posts/post3.jpg', 'latest-post', 'This is the meta description', 'keyword1, keyword2, keyword3', 'PUBLISHED', 0, '2026-01-26 15:05:28', '2026-01-26 15:05:28'),
(4, 0, NULL, 'Yarr Post', NULL, 'Reef sails nipperkin bring a spring upon her cable coffer jury mast spike marooned Pieces of Eight poop deck pillage. Clipper driver coxswain galleon hempen halter come about pressgang gangplank boatswain swing the lead. Nipperkin yard skysail swab lanyard Blimey bilge water ho quarter Buccaneer.', '<p>Swab deadlights Buccaneer fire ship square-rigged dance the hempen jig weigh anchor cackle fruit grog furl. Crack Jennys tea cup chase guns pressgang hearties spirits hogshead Gold Road six pounders fathom measured fer yer chains. Main sheet provost come about trysail barkadeer crimp scuttle mizzenmast brig plunder.</p>\n<p>Mizzen league keelhaul galleon tender cog chase Barbary Coast doubloon crack Jennys tea cup. Blow the man down lugsail fire ship pinnace cackle fruit line warp Admiral of the Black strike colors doubloon. Tackle Jack Ketch come about crimp rum draft scuppers run a shot across the bow haul wind maroon.</p>\n<p>Interloper heave down list driver pressgang holystone scuppers tackle scallywag bilged on her anchor. Jack Tar interloper draught grapple mizzenmast hulk knave cable transom hogshead. Gaff pillage to go on account grog aft chase guns piracy yardarm knave clap of thunder.</p>', 'posts/post4.jpg', 'yarr-post', 'this be a meta descript', 'keyword1, keyword2, keyword3', 'PUBLISHED', 0, '2026-01-26 15:05:28', '2026-01-26 15:05:28');

-- --------------------------------------------------------

--
-- Table structure for table `roles`
--

CREATE TABLE `roles` (
  `id` bigint UNSIGNED NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `display_name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `roles`
--

INSERT INTO `roles` (`id`, `name`, `display_name`, `created_at`, `updated_at`) VALUES
(1, 'admin', 'Administrator', '2026-01-26 15:05:27', '2026-01-26 15:05:27'),
(2, 'user', 'Normal User', '2026-01-26 15:05:27', '2026-01-26 15:05:27');

-- --------------------------------------------------------

--
-- Table structure for table `settings`
--

CREATE TABLE `settings` (
  `id` int UNSIGNED NOT NULL,
  `key` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `display_name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `value` text COLLATE utf8mb4_unicode_ci,
  `details` text COLLATE utf8mb4_unicode_ci,
  `type` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `order` int NOT NULL DEFAULT '1',
  `group` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `settings`
--

INSERT INTO `settings` (`id`, `key`, `display_name`, `value`, `details`, `type`, `order`, `group`) VALUES
(1, 'site.title', 'Site Title', 'Disposal IRC', '', 'text', 1, 'Site'),
(2, 'site.description', 'Site Description', 'IRC met en oeuvre le Projet de Renforcement des Opportunités pour les Jeunes avec le partenariat de la «Mastercard Foundation», afin de répondre aux besoins de 10 000 jeunes ivoiriens de 15 à 30 ans défavorisés sur le plan économique sur une période de 5 ans.', '', 'text', 2, 'Site'),
(3, 'site.logo', 'Site Logo', 'settings\\January2026\\pkDKzNN3g5EHp3rZgnGV.jpg', '', 'image', 3, 'Site'),
(4, 'site.google_analytics_tracking_id', 'Google Analytics Tracking ID', NULL, '', 'text', 4, 'Site'),
(5, 'admin.bg_image', 'Admin Background Image', 'settings\\September2021\\8cIwE1a5jfp4ZdeeJULr.jpg', '', 'image', 5, 'Admin'),
(6, 'admin.title', 'Admin Title', 'Disposal IRC', '', 'text', 1, 'Admin'),
(7, 'admin.description', 'Admin Description', 'Innover-Entreprendre-Evoluer', '', 'text', 2, 'Admin'),
(8, 'admin.loader', 'Admin Loader', '', '', 'image', 3, 'Admin'),
(9, 'admin.icon_image', 'Admin Icon Image', 'settings\\January2026\\Aj6DySAmu5X7EaqVKdaT.jpg', '', 'image', 4, 'Admin'),
(10, 'admin.google_analytics_client_id', 'Google Analytics Client ID (used for admin dashboard)', NULL, '', 'text', 1, 'Admin'),
(11, 'site.favicon', 'Site Icon Image', 'settings\\January2026\\JID9gMB4yoVtKVnk6Flc.jpg', NULL, 'image', 6, 'Site'),
(12, 'site.Copyright', 'Copyright', 'Copyright © 2026 - Disposal IRC, Développé par Jularis', NULL, 'text', 7, 'Site'),
(19, 'site.googleApi', 'Google API', 'AIzaSyC_VVwtAhchqsINCTqin22MG1AzMn7d6gk', NULL, 'text', 8, 'Site'),
(20, 'site.googleMaps', 'Google Map Coordonate', '5.374637,-3.9904025', NULL, 'text', 9, 'Site'),
(21, 'site.ContactEmail', 'Contact Email', 'projeunes@rescue.org', NULL, 'text', 10, 'Site'),
(22, 'site.ContactPhone', 'Contact Phone', NULL, NULL, 'text', 11, 'Site'),
(23, 'site.ContactAddr', 'Situation géographique', 'Abidjan - II Plateaux Vallon, Ilot 183 Lot 2136 / 27 BP 705 Abidjan 27', NULL, 'text', 12, 'Site'),
(24, 'site.SocialFacebook', 'Facebook', 'https://web.facebook.com/Projeunes-107422076637168/', NULL, 'text', 13, 'Site'),
(25, 'site.SocialTwitter', 'Twitter', 'https://twitter.com/pro_jeunes', NULL, 'text', 14, 'Site'),
(26, 'site.SocialYoutube', 'Youtube', 'https://www.youtube.com/channel/UCkvfObG4kd03pVW8tzmpWyQ', NULL, 'text', 15, 'Site'),
(27, 'site.SocialLinkedin', 'Linkedin', '#', NULL, 'text', 16, 'Site'),
(35, 'site.googleAnalyticsCode', 'Google Analytics Code', '<!-- Global site tag (gtag.js) - Google Analytics -->\r\n<script async src=\"https://www.googletagmanager.com/gtag/js?id=G-8F45HE4YX3\"></script>\r\n<script>\r\n  window.dataLayer = window.dataLayer || [];\r\n  function gtag(){dataLayer.push(arguments);}\r\n  gtag(\'js\', new Date());\r\n\r\n  gtag(\'config\', \'G-8F45HE4YX3\');\r\n</script>', NULL, 'text_area', 25, 'Site'),
(36, 'site.MetaKeywords', 'Meta Keywords', 'PRO-Jeunes, Côte d\'Ivoire, Energie, energie solaire, TIC, lipton, thé, communication, communauté, community manager, agriculture, descolarisé, relance économique, abidjan, korhogo, ferké, bassam, grand-bassam, zagal, abel, centre abel, michele yakice, michèle yakice, communauté abel, lancement, cohorte, actualité, formations, formation, galerie, galeries, photos, photo, vidéo, vidéos, e-Learning, apprentissage en ligne, opportunités, opportunité, agenda,abidjan,grand-bassam,korhogo,ferke', NULL, 'text_area', 27, 'Site'),
(38, 'site.SocialWhatsapp', 'Whatsapp', NULL, NULL, 'text', 24, 'Site'),
(39, 'site.FacebookAPI', 'Facebook API Code', '<div id=\"fb-root\"></div>\r\n<script>(function(d, s, id) {\r\n  var js, fjs = d.getElementsByTagName(s)[0];\r\n  if (d.getElementById(id)) return;\r\n  js = d.createElement(s); js.id = id;\r\n  js.src = \'https://connect.facebook.net/fr_FR/sdk.js#xfbml=1&version=v2.11&appId=1344581922250755\';\r\n  fjs.parentNode.insertBefore(js, fjs);\r\n}(document, \'script\', \'facebook-jssdk\'));</script>', NULL, 'text_area', 28, 'Site'),
(41, 'site.MetaDescription', 'Meta description', 'IRC met en oeuvre le Projet de Renforcement des Opportunités pour les Jeunes avec le partenariat de la «Mastercard Foundation», afin de répondre aux besoins de 10 000 jeunes ivoiriens de 15 à 30 ans défavorisés sur le plan économique sur une période de 5 ans.', NULL, 'text_area', 30, 'Site'),
(43, 'site.FacebookAppID', 'Facebook APP ID', '1434485893304231', NULL, 'text', 32, 'Site'),
(47, 'site.ContactFix', 'Contact Fixe', '+225 27 22 52 30 50', NULL, 'text', 35, 'Site'),
(48, 'site.ContactPostale', 'Contact Postale', '27 BP 705 Abidjan 27', NULL, 'text', 36, 'Site'),
(52, 'site.chatwhatsapp', 'Chat Whatsapp', NULL, NULL, 'text_area', 38, 'Site'),
(53, 'site.showMsgHome', 'Afficher Message d\'accueil', 'non', '{\r\n    \"default\": \"NON\",\r\n    \"options\": {\r\n        \"non\": \"NON\",\r\n        \"oui\": \"OUI\" \r\n    }\r\n}', 'select_dropdown', 48, 'Site'),
(59, 'site.google-site-verification', 'Google Site Verification', 'ctlTRMHyTS8pnGQPsS0OovI4PKnWVNeis5SmWY3y-Bo', NULL, 'text', 39, 'Site'),
(60, 'site.msgHomeUrl', 'Url Message d\'accueil', '#', NULL, 'text', 50, 'Site'),
(61, 'site.Mastercard', 'Logo MasterCard Fundation', 'settings\\September2021\\m9BH535VdyKfklLaRjLm.png', NULL, 'image', 46, 'Site'),
(62, 'site.irc', 'Logo IRC', 'settings\\January2026\\eLSLGPQKf3bOyHDrMf3n.jpg', NULL, 'image', 47, 'Site'),
(65, 'site.msgHome', 'Image du Message d\'accueil', 'settings/December2023/enHWh7ZJ3QKkzACVObV6.jpg', NULL, 'image', 49, 'Site'),
(66, 'site.desc_disposal', 'Description disposal', '<h1 class=\"title\">AVIS DE VENTE AUX ENCH&Egrave;RES D&rsquo;ARTICLES : 2CIV/FY26/001</h1>\r\n<p>International Rescue Committee ci-apr&egrave;s d&eacute;sign&eacute; comme &laquo; IRC &raquo;, est une agence humanitaire &agrave; but non lucratif dont la mission est d&rsquo;aider les personnes dont les vies et les moyens de subsistance sont &eacute;branl&eacute;s par les conflits et les catastrophes &agrave; survivre, se relever, et prendre en main leur avenir.</p>\r\n<p>IRC proc&eacute;dera &agrave; la vente aux ench&egrave;res d&rsquo;articles divers ayant d&eacute;j&agrave; servi sur le programme pays.</p>\r\n<p>Les biens seront adjug&eacute;s au mieux-disant des ench&eacute;risseurs &agrave; l\'issue d\'un proc&eacute;d&eacute; de mise en concurrence ouvert et transparent.</p>\r\n<p>Le mieux-disant des ench&eacute;risseurs fera acquisition du bien adjug&eacute; &agrave; son profit sans possibilit&eacute; de renonciation sous un d&eacute;lai de 48 heures apr&egrave;s la publication de la liste des adjudicataires ; l&rsquo;adjudicataire sera tenu d\'en payer le prix pass&eacute; ce d&eacute;lai.</p>\r\n<p>Ces ventes sont ouvertes &agrave; toute personne majeure pouvant ench&eacute;rir disposant de la capacit&eacute; juridique et aucune entrave ne pourra &ecirc;tre port&eacute;e &agrave; la libert&eacute; des ench&egrave;res.</p>\r\n<p>IRC tient &agrave; pr&eacute;ciser que les v&eacute;hicules ont &eacute;t&eacute; acquis par un processus de d&eacute;douanement par exon&eacute;ration, et par cons&eacute;quence l&rsquo;ench&eacute;risseur retenu devra s&rsquo;acquitter des frais de douane avant la r&eacute;cup&eacute;ration de tout v&eacute;hicule au bureau de l&rsquo;IRC.</p>\r\n<p>Les biens sont vendus en l&rsquo;&eacute;tat ou ils se trouvent et tels qu&rsquo;ils se pr&eacute;sentent.</p>\r\n<p>L&rsquo;IRC ne donne aucune garantie quant &agrave; l&rsquo;&eacute;tat des articles vendus.</p>\r\n<p>Les acheteurs devront faire des d&eacute;p&ocirc;ts par versement sur le compte bancaire de l&rsquo;IRC dont les d&eacute;tails du compte seront transmis aux adjudicataires.</p>\r\n<h2 class=\"title\">1) Liste des &eacute;quipements</h2>\r\n<p>L&rsquo;ensemble des &eacute;quipements en vente est regroup&eacute; dans le fichier disponible via le lien ci-dessous : <a href=\"https://www.ci-disposalirc.org/\" target=\"_blank\" rel=\"noopener\">https://www.ci-disposalirc.org/</a></p>\r\n<h2 class=\"title\">2) Lieu de Visite</h2>\r\n<p>Les locaux seront ouverts &agrave; toute personne d&eacute;sireuse de voir les articles mis en vente&nbsp;<strong>du lundi 19 au mercredi 21 mai 2025 de 9:00 &agrave; 12:00 au si&egrave;ge de IRC &agrave; Abidjan ainsi qu\'aux Bureaux terrain ci-dessous</strong>, en fonction des emplacements mentionn&eacute;s dans la liste des articles :</p>\r\n<ul class=\"puce\">\r\n<li>A&nbsp;<strong>Man</strong>&nbsp;: Quartier Domoraud, carrefour du Coll&egrave;ge CSMO &ndash; T&eacute;l :&nbsp;<strong>05 64 09 49 11 / 05 54 09 57 11&nbsp;</strong></li>\r\n<li>A&nbsp;<strong>Yamoussoukro</strong>&nbsp;: Quartier Habitat, en face du lac aux ca&iuml;mans &ndash; T&eacute;l :&nbsp;<strong>05 46 00 78 55 ou 05 86 64 99 83</strong></li>\r\n<li>A&nbsp;<strong>Abidjan</strong>&nbsp;: II Plateaux, Vallon, Rue J59 &ndash; T&eacute;l :&nbsp;<strong>27 22 52 30 50 / 05 02 99 22 94</strong></li>\r\n</ul>\r\n<h2 class=\"title\">3) Participation &agrave; l&rsquo;appel &agrave; propositions</h2>\r\n<p>Le pr&eacute;sent appel est ouvert &agrave; &eacute;galit&eacute; de conditions aux personnes physiques et aux entreprises ou groupements d&rsquo;entreprises &eacute;tablies en C&ocirc;te d&rsquo;Ivoire.</p>\r\n<h2 class=\"title\">4) Situation d&rsquo;exclusion</h2>\r\n<p>Tout soumissionnaire ne respectant pas les bonnes pratiques commerciales ou impliqu&eacute; dans une organisation criminelle (liste non exhaustive) sera exclu du processus de s&eacute;lection.</p>\r\n<h2 class=\"title\">5) Date limite de soumission des offres</h2>\r\n<p>La date limite de soumission est fix&eacute;e&nbsp;<strong>au 27 mai 2025 &agrave; 17H 45 GMT</strong>. Aucune offre ne sera accept&eacute;e apr&egrave;s cette date et heure.</p>\r\n<h2 class=\"title\">6) D&eacute;p&ocirc;t des offres</h2>\r\n<p>Les offres doivent &ecirc;tre soumises via le lien suivant : <a href=\"https://www.ci-disposalirc.org/\" target=\"_blank\" rel=\"noopener\">https://www.ci-disposalirc.org/</a></p>\r\n<h2 class=\"title\">7) Formalit&eacute;s d&rsquo;enl&egrave;vement des articles</h2>\r\n<p>Les enl&egrave;vements des articles sous soumis :</p>\r\n<ul class=\"puce\">\r\n<li>Au paiement int&eacute;gral, dans les 48 heures, des montants dus apr&egrave;s publication de la liste des adjudicataires ;</li>\r\n<li>A la signature des documents de cessions ;</li>\r\n<li>A la cl&ocirc;ture de toutes les proc&eacute;dures de mutation pour les motos ;</li>\r\n<li>A la cl&ocirc;ture de toutes les proc&eacute;dures de mutation, d&rsquo;immatriculation et de d&eacute;douanement pour les v&eacute;hicules.</li>\r\n</ul>\r\n<p><span style=\"color: rgb(224, 62, 45);\"><strong>NB : les frais de mutation, d&rsquo;immatriculation et de d&eacute;douanement pour les v&eacute;hicules sont &agrave; la charge de l&rsquo;acqu&eacute;reur. Sont &agrave; la charge de l&rsquo;acqu&eacute;reur &eacute;galement les frais de manutention de transport et d&rsquo;enl&egrave;vement des biens acquis.</strong></span></p>', NULL, 'rich_text_box', 51, 'Site');

-- --------------------------------------------------------

--
-- Table structure for table `translations`
--

CREATE TABLE `translations` (
  `id` int UNSIGNED NOT NULL,
  `table_name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `column_name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `foreign_key` int UNSIGNED NOT NULL,
  `locale` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `value` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `translations`
--

INSERT INTO `translations` (`id`, `table_name`, `column_name`, `foreign_key`, `locale`, `value`, `created_at`, `updated_at`) VALUES
(1, 'data_types', 'display_name_singular', 5, 'pt', 'Post', '2026-01-26 15:05:28', '2026-01-26 15:05:28'),
(2, 'data_types', 'display_name_singular', 6, 'pt', 'Página', '2026-01-26 15:05:28', '2026-01-26 15:05:28'),
(3, 'data_types', 'display_name_singular', 1, 'pt', 'Utilizador', '2026-01-26 15:05:28', '2026-01-26 15:05:28'),
(4, 'data_types', 'display_name_singular', 4, 'pt', 'Categoria', '2026-01-26 15:05:28', '2026-01-26 15:05:28'),
(5, 'data_types', 'display_name_singular', 2, 'pt', 'Menu', '2026-01-26 15:05:28', '2026-01-26 15:05:28'),
(6, 'data_types', 'display_name_singular', 3, 'pt', 'Função', '2026-01-26 15:05:28', '2026-01-26 15:05:28'),
(7, 'data_types', 'display_name_plural', 5, 'pt', 'Posts', '2026-01-26 15:05:28', '2026-01-26 15:05:28'),
(8, 'data_types', 'display_name_plural', 6, 'pt', 'Páginas', '2026-01-26 15:05:28', '2026-01-26 15:05:28'),
(9, 'data_types', 'display_name_plural', 1, 'pt', 'Utilizadores', '2026-01-26 15:05:28', '2026-01-26 15:05:28'),
(10, 'data_types', 'display_name_plural', 4, 'pt', 'Categorias', '2026-01-26 15:05:28', '2026-01-26 15:05:28'),
(11, 'data_types', 'display_name_plural', 2, 'pt', 'Menus', '2026-01-26 15:05:28', '2026-01-26 15:05:28'),
(12, 'data_types', 'display_name_plural', 3, 'pt', 'Funções', '2026-01-26 15:05:28', '2026-01-26 15:05:28'),
(13, 'categories', 'slug', 1, 'pt', 'categoria-1', '2026-01-26 15:05:28', '2026-01-26 15:05:28'),
(14, 'categories', 'name', 1, 'pt', 'Categoria 1', '2026-01-26 15:05:28', '2026-01-26 15:05:28'),
(15, 'categories', 'slug', 2, 'pt', 'categoria-2', '2026-01-26 15:05:28', '2026-01-26 15:05:28'),
(16, 'categories', 'name', 2, 'pt', 'Categoria 2', '2026-01-26 15:05:28', '2026-01-26 15:05:28'),
(17, 'pages', 'title', 1, 'pt', 'Olá Mundo', '2026-01-26 15:05:28', '2026-01-26 15:05:28'),
(18, 'pages', 'slug', 1, 'pt', 'ola-mundo', '2026-01-26 15:05:28', '2026-01-26 15:05:28'),
(19, 'pages', 'body', 1, 'pt', '<p>Olá Mundo. Scallywag grog swab Cat o\'nine tails scuttle rigging hardtack cable nipper Yellow Jack. Handsomely spirits knave lad killick landlubber or just lubber deadlights chantey pinnace crack Jennys tea cup. Provost long clothes black spot Yellow Jack bilged on her anchor league lateen sail case shot lee tackle.</p>\r\n<p>Ballast spirits fluke topmast me quarterdeck schooner landlubber or just lubber gabion belaying pin. Pinnace stern galleon starboard warp carouser to go on account dance the hempen jig jolly boat measured fer yer chains. Man-of-war fire in the hole nipperkin handsomely doubloon barkadeer Brethren of the Coast gibbet driver squiffy.</p>', '2026-01-26 15:05:28', '2026-01-26 15:05:28'),
(20, 'menu_items', 'title', 1, 'pt', 'Painel de Controle', '2026-01-26 15:05:28', '2026-01-26 15:05:28'),
(21, 'menu_items', 'title', 2, 'pt', 'Media', '2026-01-26 15:05:28', '2026-01-26 15:05:28'),
(22, 'menu_items', 'title', 12, 'pt', 'Publicações', '2026-01-26 15:05:28', '2026-01-26 15:05:28'),
(23, 'menu_items', 'title', 3, 'pt', 'Utilizadores', '2026-01-26 15:05:28', '2026-01-26 15:05:28'),
(24, 'menu_items', 'title', 11, 'pt', 'Categorias', '2026-01-26 15:05:28', '2026-01-26 15:05:28'),
(25, 'menu_items', 'title', 13, 'pt', 'Páginas', '2026-01-26 15:05:28', '2026-01-26 15:05:28'),
(26, 'menu_items', 'title', 4, 'pt', 'Funções', '2026-01-26 15:05:28', '2026-01-26 15:05:28'),
(27, 'menu_items', 'title', 5, 'pt', 'Ferramentas', '2026-01-26 15:05:28', '2026-01-26 15:05:28'),
(28, 'menu_items', 'title', 6, 'pt', 'Menus', '2026-01-26 15:05:28', '2026-01-26 15:05:28'),
(29, 'menu_items', 'title', 7, 'pt', 'Base de dados', '2026-01-26 15:05:28', '2026-01-26 15:05:28'),
(30, 'menu_items', 'title', 10, 'pt', 'Configurações', '2026-01-26 15:05:28', '2026-01-26 15:05:28');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` bigint UNSIGNED NOT NULL,
  `role_id` bigint UNSIGNED DEFAULT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `avatar` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT 'users/default.png',
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `remember_token` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `settings` text COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `role_id`, `name`, `email`, `avatar`, `email_verified_at`, `password`, `remember_token`, `settings`, `created_at`, `updated_at`) VALUES
(1, 1, 'Admin', 'juliuskouame@gmail.com', 'users/default.png', NULL, '$2y$12$78fQTc9agBUuHp8vo9cIseyYCeaGzoO.pT0kQmBTPiChmLc5Of6lO', 'mtIGa0KY6TdqiDBB9OI5uIYZhIOrugw2mBYbF8mDE8l2KPGx7T5HGluGNmJf', '{\"locale\":\"fr\"}', '2026-01-26 15:05:28', '2026-01-26 15:10:50');

-- --------------------------------------------------------

--
-- Table structure for table `user_roles`
--

CREATE TABLE `user_roles` (
  `user_id` bigint UNSIGNED NOT NULL,
  `role_id` bigint UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Indexes for dumped tables
--

--
-- Indexes for table `categories`
--
ALTER TABLE `categories`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `categories_slug_unique` (`slug`),
  ADD KEY `categories_parent_id_foreign` (`parent_id`);

--
-- Indexes for table `data_rows`
--
ALTER TABLE `data_rows`
  ADD PRIMARY KEY (`id`),
  ADD KEY `data_rows_data_type_id_foreign` (`data_type_id`);

--
-- Indexes for table `data_types`
--
ALTER TABLE `data_types`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `data_types_name_unique` (`name`),
  ADD UNIQUE KEY `data_types_slug_unique` (`slug`);

--
-- Indexes for table `disposal_articles`
--
ALTER TABLE `disposal_articles`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `disposal_lots`
--
ALTER TABLE `disposal_lots`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `encherissements`
--
ALTER TABLE `encherissements`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`);

--
-- Indexes for table `menus`
--
ALTER TABLE `menus`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `menus_name_unique` (`name`);

--
-- Indexes for table `menu_items`
--
ALTER TABLE `menu_items`
  ADD PRIMARY KEY (`id`),
  ADD KEY `menu_items_menu_id_foreign` (`menu_id`);

--
-- Indexes for table `migrations`
--
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `pages`
--
ALTER TABLE `pages`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `pages_slug_unique` (`slug`);

--
-- Indexes for table `password_reset_tokens`
--
ALTER TABLE `password_reset_tokens`
  ADD PRIMARY KEY (`email`);

--
-- Indexes for table `permissions`
--
ALTER TABLE `permissions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `permissions_key_index` (`key`);

--
-- Indexes for table `permission_role`
--
ALTER TABLE `permission_role`
  ADD PRIMARY KEY (`permission_id`,`role_id`),
  ADD KEY `permission_role_permission_id_index` (`permission_id`),
  ADD KEY `permission_role_role_id_index` (`role_id`);

--
-- Indexes for table `personal_access_tokens`
--
ALTER TABLE `personal_access_tokens`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `personal_access_tokens_token_unique` (`token`),
  ADD KEY `personal_access_tokens_tokenable_type_tokenable_id_index` (`tokenable_type`,`tokenable_id`);

--
-- Indexes for table `posts`
--
ALTER TABLE `posts`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `posts_slug_unique` (`slug`);

--
-- Indexes for table `roles`
--
ALTER TABLE `roles`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `roles_name_unique` (`name`);

--
-- Indexes for table `settings`
--
ALTER TABLE `settings`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `settings_key_unique` (`key`);

--
-- Indexes for table `translations`
--
ALTER TABLE `translations`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `translations_table_name_column_name_foreign_key_locale_unique` (`table_name`,`column_name`,`foreign_key`,`locale`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `users_email_unique` (`email`),
  ADD KEY `users_role_id_foreign` (`role_id`);

--
-- Indexes for table `user_roles`
--
ALTER TABLE `user_roles`
  ADD PRIMARY KEY (`user_id`,`role_id`),
  ADD KEY `user_roles_user_id_index` (`user_id`),
  ADD KEY `user_roles_role_id_index` (`role_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `categories`
--
ALTER TABLE `categories`
  MODIFY `id` int UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `data_rows`
--
ALTER TABLE `data_rows`
  MODIFY `id` int UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=98;

--
-- AUTO_INCREMENT for table `data_types`
--
ALTER TABLE `data_types`
  MODIFY `id` int UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT for table `disposal_articles`
--
ALTER TABLE `disposal_articles`
  MODIFY `id` int UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=259;

--
-- AUTO_INCREMENT for table `disposal_lots`
--
ALTER TABLE `disposal_lots`
  MODIFY `id` int UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `encherissements`
--
ALTER TABLE `encherissements`
  MODIFY `id` int UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `menus`
--
ALTER TABLE `menus`
  MODIFY `id` int UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `menu_items`
--
ALTER TABLE `menu_items`
  MODIFY `id` int UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=27;

--
-- AUTO_INCREMENT for table `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=29;

--
-- AUTO_INCREMENT for table `pages`
--
ALTER TABLE `pages`
  MODIFY `id` int UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `permissions`
--
ALTER TABLE `permissions`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=56;

--
-- AUTO_INCREMENT for table `personal_access_tokens`
--
ALTER TABLE `personal_access_tokens`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `posts`
--
ALTER TABLE `posts`
  MODIFY `id` int UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `roles`
--
ALTER TABLE `roles`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `settings`
--
ALTER TABLE `settings`
  MODIFY `id` int UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=67;

--
-- AUTO_INCREMENT for table `translations`
--
ALTER TABLE `translations`
  MODIFY `id` int UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=31;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `categories`
--
ALTER TABLE `categories`
  ADD CONSTRAINT `categories_parent_id_foreign` FOREIGN KEY (`parent_id`) REFERENCES `categories` (`id`) ON DELETE SET NULL ON UPDATE CASCADE;

--
-- Constraints for table `data_rows`
--
ALTER TABLE `data_rows`
  ADD CONSTRAINT `data_rows_data_type_id_foreign` FOREIGN KEY (`data_type_id`) REFERENCES `data_types` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `menu_items`
--
ALTER TABLE `menu_items`
  ADD CONSTRAINT `menu_items_menu_id_foreign` FOREIGN KEY (`menu_id`) REFERENCES `menus` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `permission_role`
--
ALTER TABLE `permission_role`
  ADD CONSTRAINT `permission_role_permission_id_foreign` FOREIGN KEY (`permission_id`) REFERENCES `permissions` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `permission_role_role_id_foreign` FOREIGN KEY (`role_id`) REFERENCES `roles` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `users`
--
ALTER TABLE `users`
  ADD CONSTRAINT `users_role_id_foreign` FOREIGN KEY (`role_id`) REFERENCES `roles` (`id`);

--
-- Constraints for table `user_roles`
--
ALTER TABLE `user_roles`
  ADD CONSTRAINT `user_roles_role_id_foreign` FOREIGN KEY (`role_id`) REFERENCES `roles` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `user_roles_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
