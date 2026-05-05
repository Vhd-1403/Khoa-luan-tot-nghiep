-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Apr 17, 2026 at 01:35 PM
-- Server version: 10.4.28-MariaDB
-- PHP Version: 8.0.28

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `web_ban_hang`
--

-- --------------------------------------------------------

--
-- Table structure for table `attributes`
--

CREATE TABLE `attributes` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `attributes`
--

INSERT INTO `attributes` (`id`, `name`, `created_at`, `updated_at`) VALUES
(1, 'CPU', '2026-04-16 02:47:33', NULL),
(2, 'RAM', '2026-04-16 02:47:33', NULL),
(3, 'Ổ cứng SSD', '2026-04-16 02:47:33', NULL),
(4, 'Màn hình', '2026-04-16 02:47:33', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `attribute_values`
--

CREATE TABLE `attribute_values` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `attribute_id` bigint(20) UNSIGNED NOT NULL,
  `value` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `attribute_values`
--

INSERT INTO `attribute_values` (`id`, `attribute_id`, `value`, `created_at`, `updated_at`) VALUES
(1, 1, 'Intel Core i5', '2026-04-16 02:47:33', NULL),
(2, 1, 'Intel Core i7', '2026-04-16 02:47:33', NULL),
(3, 1, 'Apple M3 Chip', '2026-04-16 02:47:33', NULL),
(4, 2, '8GB', '2026-04-16 02:47:33', NULL),
(5, 2, '16GB', '2026-04-16 02:47:33', NULL),
(6, 2, '32GB', '2026-04-16 02:47:33', NULL),
(7, 3, '256GB SSD', '2026-04-16 02:47:33', NULL),
(8, 3, '512GB SSD', '2026-04-16 02:47:33', NULL),
(9, 3, '1TB SSD', '2026-04-16 02:47:33', NULL),
(10, 4, '13.3 inch', '2026-04-16 02:47:33', NULL),
(11, 4, '14 inch', '2026-04-16 02:47:33', NULL),
(12, 4, '16 inch', '2026-04-16 02:47:33', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `banners`
--

CREATE TABLE `banners` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `title` varchar(255) NOT NULL,
  `image` varchar(255) NOT NULL,
  `link` varchar(255) DEFAULT NULL,
  `position` int(11) NOT NULL DEFAULT 0,
  `status` int(11) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `banners`
--

INSERT INTO `banners` (`id`, `title`, `image`, `link`, `position`, `status`, `created_at`, `updated_at`) VALUES
(1, 'Sale Khủng RTX 4090', 'storage/products/vga.png', '#', 0, 1, '2026-04-16 02:47:33', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `blogs`
--

CREATE TABLE `blogs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `author_id` bigint(20) UNSIGNED DEFAULT NULL,
  `title` varchar(255) NOT NULL,
  `slug` varchar(255) NOT NULL,
  `thumbnail` varchar(255) DEFAULT NULL,
  `tags` varchar(255) DEFAULT NULL,
  `summary` text DEFAULT NULL,
  `content` longtext DEFAULT NULL,
  `status` int(11) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `brands`
--

CREATE TABLE `brands` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `slug` varchar(255) NOT NULL,
  `logo` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `brands`
--

INSERT INTO `brands` (`id`, `name`, `slug`, `logo`, `created_at`, `updated_at`) VALUES
(1, 'Apple', 'apple', NULL, '2026-04-16 02:47:33', '2026-04-16 02:47:33'),
(2, 'Dell', 'dell', NULL, '2026-04-16 02:47:33', '2026-04-16 02:47:33'),
(3, 'ASUS', 'asus', NULL, '2026-04-16 02:47:33', '2026-04-16 02:47:33'),
(4, 'HP', 'hp', NULL, '2026-04-16 02:47:33', '2026-04-16 02:47:33'),
(5, 'MSI', 'msi', NULL, '2026-04-16 02:47:33', '2026-04-16 02:47:33'),
(6, 'Lenovo', 'lenovo', NULL, '2026-04-16 02:47:33', '2026-04-16 02:47:33'),
(7, 'Acer', 'acer', NULL, '2026-04-16 02:47:33', '2026-04-16 02:47:33'),
(8, 'Razer', 'razer', NULL, '2026-04-16 02:47:33', '2026-04-16 02:47:33'),
(9, 'Microsoft', 'microsoft', NULL, '2026-04-16 02:47:33', '2026-04-16 02:47:33'),
(10, 'Gigabyte', 'gigabyte', NULL, '2026-04-16 02:47:33', '2026-04-16 02:47:33'),
(11, 'LG', 'lg', NULL, '2026-04-16 02:47:33', '2026-04-16 02:47:33'),
(12, 'Logitech', 'logitech', NULL, '2026-04-16 02:47:34', '2026-04-16 02:47:34'),
(13, 'Cooler Master', 'cooler-master', NULL, '2026-04-16 02:47:34', '2026-04-16 02:47:34');

-- --------------------------------------------------------

--
-- Table structure for table `categories`
--

CREATE TABLE `categories` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `parent_id` bigint(20) UNSIGNED DEFAULT NULL,
  `name` varchar(255) NOT NULL,
  `slug` varchar(255) NOT NULL,
  `icon` varchar(255) DEFAULT NULL,
  `position` int(11) NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `categories`
--

INSERT INTO `categories` (`id`, `parent_id`, `name`, `slug`, `icon`, `position`, `created_at`, `updated_at`) VALUES
(1, NULL, 'Laptop Gaming', 'laptop-gaming', 'fas fa-gamepad', 1, '2026-04-16 02:47:33', '2026-04-16 02:47:33'),
(2, NULL, 'Laptop Văn phòng', 'laptop-van-phong', 'fas fa-briefcase', 2, '2026-04-16 02:47:33', '2026-04-16 02:47:33'),
(3, NULL, 'MacBook', 'macbook', 'fab fa-apple', 3, '2026-04-16 02:47:33', '2026-04-16 02:47:33'),
(4, NULL, 'Laptop Workstation', 'laptop-workstation', 'fas fa-laptop-code', 4, '2026-04-16 02:47:33', '2026-04-16 02:47:33'),
(5, NULL, 'Laptop Ultrabook', 'laptop-ultrabook', 'fas fa-rocket', 5, '2026-04-16 02:47:33', '2026-04-16 02:47:33'),
(6, NULL, 'Laptop 2-trong-1', 'laptop-2-trong-1', 'fas fa-sync-alt', 6, '2026-04-16 02:47:33', '2026-04-16 02:47:33'),
(7, NULL, 'Laptop Sinh viên - HS', 'laptop-sinh-vien', 'fas fa-user-graduate', 7, '2026-04-16 02:47:33', '2026-04-16 02:47:33'),
(8, NULL, 'Laptop Đồ họa', 'laptop-do-hoa', 'fas fa-paint-brush', 8, '2026-04-16 02:47:33', '2026-04-16 02:47:33'),
(9, NULL, 'Laptop Cũ giá rẻ', 'laptop-cu', 'fas fa-history', 9, '2026-04-16 02:47:33', '2026-04-16 02:47:33'),
(10, NULL, 'Linh kiện Laptop', 'linh-kien-laptop', 'fas fa-tools', 10, '2026-04-16 02:47:33', '2026-04-16 02:47:33'),
(11, NULL, 'Phụ kiện Laptop', 'phu-kien-laptop', 'fas fa-mouse', 11, '2026-04-16 02:47:33', '2026-04-16 02:47:33');

-- --------------------------------------------------------

--
-- Table structure for table `contacts`
--

CREATE TABLE `contacts` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `phone` varchar(255) DEFAULT NULL,
  `subject` varchar(255) DEFAULT NULL,
  `message` text NOT NULL,
  `is_read` int(11) NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `coupons`
--

CREATE TABLE `coupons` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `code` varchar(255) NOT NULL,
  `type` varchar(255) NOT NULL,
  `value` decimal(15,2) NOT NULL,
  `min_order_amount` decimal(15,2) NOT NULL DEFAULT 0.00,
  `start_date` datetime NOT NULL,
  `end_date` datetime NOT NULL,
  `usage_limit` int(11) NOT NULL DEFAULT 0,
  `used_count` int(11) NOT NULL DEFAULT 0,
  `status` int(11) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `coupons`
--

INSERT INTO `coupons` (`id`, `code`, `type`, `value`, `min_order_amount`, `start_date`, `end_date`, `usage_limit`, `used_count`, `status`, `created_at`, `updated_at`) VALUES
(1, 'TESTCOUPON2026', 'fixed', 50000.00, 200000.00, '2026-03-25 00:00:00', '2026-04-25 00:00:00', 100, 0, 1, '2026-03-25 03:37:24', '2026-03-25 03:37:24'),
(2, 'giam500k', 'fixed', 500000.00, 100.00, '2026-03-25 00:00:00', '2026-06-25 00:00:00', 100000, 4, 1, '2026-03-25 03:39:47', '2026-03-26 03:45:46');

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
(1, '2014_10_12_000000_create_users_table', 1),
(2, '2014_10_12_100000_create_password_resets_table', 1),
(3, '2019_08_19_000000_create_failed_jobs_table', 1),
(4, '2019_12_14_000001_create_personal_access_tokens_table', 1),
(5, '2026_03_19_100000_recreate_missing_tables', 1),
(6, '2026_03_19_131530_fix_purchase_order_and_stock_log_columns', 1),
(7, '2026_03_19_200000_add_missing_columns', 1),
(8, '2026_03_23_200000_add_missing_columns_to_coupons_table', 1),
(9, '2026_03_25_200000_rename_blog_image_to_thumbnail', 2),
(10, '2026_03_25_210000_add_missing_fields_to_blogs_table', 3),
(11, '2026_04_14_164335_add_specifications_to_products_and_variants_table', 4),
(12, '2026_04_17_103840_create_product_attribute_values_table', 5);

-- --------------------------------------------------------

--
-- Table structure for table `orders`
--

CREATE TABLE `orders` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED DEFAULT NULL,
  `order_code` varchar(255) NOT NULL,
  `coupon_id` bigint(20) UNSIGNED DEFAULT NULL,
  `total_amount` decimal(15,2) NOT NULL,
  `discount_amount` decimal(15,2) NOT NULL DEFAULT 0.00,
  `shipping_fee` decimal(15,2) NOT NULL DEFAULT 0.00,
  `tax_amount` decimal(15,2) NOT NULL DEFAULT 0.00,
  `final_amount` decimal(15,2) NOT NULL,
  `status` varchar(255) NOT NULL DEFAULT 'pending',
  `payment_method` varchar(255) DEFAULT NULL,
  `payment_status` varchar(255) NOT NULL DEFAULT 'unpaid',
  `shipping_address` text DEFAULT NULL,
  `note` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `orders`
--

INSERT INTO `orders` (`id`, `user_id`, `order_code`, `coupon_id`, `total_amount`, `discount_amount`, `shipping_fee`, `tax_amount`, `final_amount`, `status`, `payment_method`, `payment_status`, `shipping_address`, `note`, `created_at`, `updated_at`) VALUES
(1, 1, 'ORD-JJAKJMF3CZ', NULL, 34960000.00, 0.00, 30000.00, 0.00, 34990000.00, 'pending', 'VNPAY', 'paid', 'AB, Hồ Chí Minh (Người nhận: Admin PC Tech, SĐT: 0988888888)', 'CCC', '2026-04-16 02:51:22', '2026-04-16 02:51:52');

-- --------------------------------------------------------

--
-- Table structure for table `order_items`
--

CREATE TABLE `order_items` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `order_id` bigint(20) UNSIGNED NOT NULL,
  `variant_id` bigint(20) UNSIGNED NOT NULL,
  `quantity` int(11) NOT NULL,
  `price` decimal(15,2) NOT NULL,
  `variant_info` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `order_items`
--

INSERT INTO `order_items` (`id`, `order_id`, `variant_id`, `quantity`, `price`, `variant_info`, `created_at`, `updated_at`) VALUES
(1, 1, 53, 1, 34960000.00, '{\"name\":\"Dell Latitude 7490 (Used)\",\"sku\":\"DELL-JSHWWKF6\"}', '2026-04-16 02:51:22', '2026-04-16 02:51:22');

-- --------------------------------------------------------

--
-- Table structure for table `password_resets`
--

CREATE TABLE `password_resets` (
  `email` varchar(255) NOT NULL,
  `token` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `personal_access_tokens`
--

CREATE TABLE `personal_access_tokens` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `tokenable_type` varchar(255) NOT NULL,
  `tokenable_id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `token` varchar(64) NOT NULL,
  `abilities` text DEFAULT NULL,
  `last_used_at` timestamp NULL DEFAULT NULL,
  `expires_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `products`
--

CREATE TABLE `products` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `category_id` bigint(20) UNSIGNED NOT NULL,
  `brand_id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `slug` varchar(255) NOT NULL,
  `thumbnail` varchar(255) DEFAULT NULL,
  `summary` text DEFAULT NULL,
  `description` longtext DEFAULT NULL,
  `specifications` longtext DEFAULT NULL,
  `status` int(11) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `products`
--

INSERT INTO `products` (`id`, `category_id`, `brand_id`, `name`, `slug`, `thumbnail`, `summary`, `description`, `specifications`, `status`, `created_at`, `updated_at`) VALUES
(1, 1, 3, 'ASUS ROG Strix SCAR 18 2024', 'asus-rog-strix-scar-18-2024', 'uploads/products/thumbnails/1776421436_XPR3tpHO1q.png', '<p>Sản phẩm ASUS ROG Strix SCAR 18 2024 chính hãng, hiệu năng đỉnh cao, thiết kế sang trọng phù hợp mọi nhu cầu.</p>', '<h3>Giới thiệu sản phẩm</h3><p>ASUS ROG Strix SCAR 18 2024 là một trong những sản phẩm hàng đầu trong phân khúc, mang lại trải nghiệm người dùng tuyệt vời với độ bền cao và hiệu suất ổn định.</p>', '<p>Vi xử lý (CPU)Intel Core i7-1355UBộ nhớ (RAM)32GB DDR5 5200MHzỔ cứng (SSD)512GB PCIe Gen4 NVMeCard đồ họa (GPU)NVIDIA GeForce RTX 4070 8GBMàn hình14.0 inch FHD+ IPSPin4-cell, 75WhrTrọng lượng2.5 kgHệ điều hànhWindows 11 Home bản quyềnBảo hànhChính hãng 24 thángCổng kết nối2x USB-C (Thunderbolt 4), 1x HDMI 2.1, 1x Jack 3.5mm</p>', 1, '2026-04-16 02:47:33', '2026-04-17 03:23:56'),
(2, 1, 5, 'MSI Raider GE78 HX', 'msi-raider-ge78-hx', 'https://loremflickr.com/600/600/laptop,gaming,msi,raider?lock=282', 'Sản phẩm MSI Raider GE78 HX chính hãng, hiệu năng đỉnh cao, thiết kế sang trọng phù hợp mọi nhu cầu.', '<h3>Giới thiệu sản phẩm</h3><p>MSI Raider GE78 HX là một trong những sản phẩm hàng đầu trong phân khúc, mang lại trải nghiệm người dùng tuyệt vời với độ bền cao và hiệu suất ổn định.</p>', '<table class=\'table table-bordered\'>\n            <tr><th>Vi xử lý (CPU)</th><td>Intel Core i7-1355U</td></tr>\n            <tr><th>Bộ nhớ (RAM)</th><td>32GB DDR5 5200MHz</td></tr>\n            <tr><th>Ổ cứng (SSD)</th><td>512GB PCIe Gen4 NVMe</td></tr>\n            <tr><th>Card đồ họa (GPU)</th><td>NVIDIA GeForce RTX 4070 8GB</td></tr>\n            <tr><th>Màn hình</th><td>14.0 inch FHD+ IPS</td></tr>\n            <tr><th>Pin</th><td>4-cell, 75Whr</td></tr>\n            <tr><th>Trọng lượng</th><td>2.5 kg</td></tr>\n            <tr><th>Hệ điều hành</th><td>Windows 11 Home bản quyền</td></tr>\n            <tr><th>Bảo hành</th><td>Chính hãng 24 tháng</td></tr>\n            <tr><th>Cổng kết nối</th><td>2x USB-C (Thunderbolt 4), 1x HDMI 2.1, 1x Jack 3.5mm</td></tr>\n        </table>', 1, '2026-04-16 02:47:33', '2026-04-16 02:47:33'),
(3, 1, 7, 'Acer Predator Helios Neo 16', 'acer-predator-helios-neo-16', 'https://loremflickr.com/600/600/laptop,gaming,acer,predator?lock=843', 'Sản phẩm Acer Predator Helios Neo 16 chính hãng, hiệu năng đỉnh cao, thiết kế sang trọng phù hợp mọi nhu cầu.', '<h3>Giới thiệu sản phẩm</h3><p>Acer Predator Helios Neo 16 là một trong những sản phẩm hàng đầu trong phân khúc, mang lại trải nghiệm người dùng tuyệt vời với độ bền cao và hiệu suất ổn định.</p>', '<table class=\'table table-bordered\'>\n            <tr><th>Vi xử lý (CPU)</th><td>Intel Core i7-1355U</td></tr>\n            <tr><th>Bộ nhớ (RAM)</th><td>32GB DDR5 5200MHz</td></tr>\n            <tr><th>Ổ cứng (SSD)</th><td>512GB PCIe Gen4 NVMe</td></tr>\n            <tr><th>Card đồ họa (GPU)</th><td>NVIDIA GeForce RTX 4070 8GB</td></tr>\n            <tr><th>Màn hình</th><td>16.0 inch 2.5K 165Hz</td></tr>\n            <tr><th>Pin</th><td>4-cell, 75Whr</td></tr>\n            <tr><th>Trọng lượng</th><td>2.5 kg</td></tr>\n            <tr><th>Hệ điều hành</th><td>Windows 11 Home bản quyền</td></tr>\n            <tr><th>Bảo hành</th><td>Chính hãng 24 tháng</td></tr>\n            <tr><th>Cổng kết nối</th><td>2x USB-C (Thunderbolt 4), 1x HDMI 2.1, 1x Jack 3.5mm</td></tr>\n        </table>', 1, '2026-04-16 02:47:33', '2026-04-16 02:47:33'),
(4, 1, 6, 'Lenovo Legion Pro 7i Gen 8', 'lenovo-legion-pro-7i-gen-8', 'https://loremflickr.com/600/600/laptop,gaming,lenovo,legion?lock=751', 'Sản phẩm Lenovo Legion Pro 7i Gen 8 chính hãng, hiệu năng đỉnh cao, thiết kế sang trọng phù hợp mọi nhu cầu.', '<h3>Giới thiệu sản phẩm</h3><p>Lenovo Legion Pro 7i Gen 8 là một trong những sản phẩm hàng đầu trong phân khúc, mang lại trải nghiệm người dùng tuyệt vời với độ bền cao và hiệu suất ổn định.</p>', '<table class=\'table table-bordered\'>\n            <tr><th>Vi xử lý (CPU)</th><td>Intel Core i7-1355U</td></tr>\n            <tr><th>Bộ nhớ (RAM)</th><td>32GB DDR5 5200MHz</td></tr>\n            <tr><th>Ổ cứng (SSD)</th><td>512GB PCIe Gen4 NVMe</td></tr>\n            <tr><th>Card đồ họa (GPU)</th><td>NVIDIA GeForce RTX 4070 8GB</td></tr>\n            <tr><th>Màn hình</th><td>14.0 inch FHD+ IPS</td></tr>\n            <tr><th>Pin</th><td>4-cell, 75Whr</td></tr>\n            <tr><th>Trọng lượng</th><td>2.5 kg</td></tr>\n            <tr><th>Hệ điều hành</th><td>Windows 11 Home bản quyền</td></tr>\n            <tr><th>Bảo hành</th><td>Chính hãng 24 tháng</td></tr>\n            <tr><th>Cổng kết nối</th><td>2x USB-C (Thunderbolt 4), 1x HDMI 2.1, 1x Jack 3.5mm</td></tr>\n        </table>', 1, '2026-04-16 02:47:33', '2026-04-16 02:47:33'),
(5, 1, 4, 'HP Omen 16 2024', 'hp-omen-16-2024', 'https://loremflickr.com/600/600/laptop,gaming,hp,omen?lock=829', '<p>Sản phẩm HP Omen 16 2024 chính hãng, hiệu năng đỉnh cao, thiết kế sang trọng phù hợp mọi nhu cầu.</p>', '<h3>Giới thiệu sản phẩm</h3><p>HP Omen 16 2024 là một trong những sản phẩm hàng đầu trong phân khúc, mang lại trải nghiệm người dùng tuyệt vời với độ bền cao và hiệu suất ổn định.</p>', '<table class=\'table table-bordered\'>\n            <tr><th>Vi xử lý (CPU)</th><td>Intel Core i7-1355U</td></tr>\n            <tr><th>Bộ nhớ (RAM)</th><td>32GB DDR5 5200MHz</td></tr>\n            <tr><th>Ổ cứng (SSD)</th><td>512GB PCIe Gen4 NVMe</td></tr>\n            <tr><th>Card đồ họa (GPU)</th><td>NVIDIA GeForce RTX 4070 8GB</td></tr>\n            <tr><th>Màn hình</th><td>16.0 inch 2.5K 165Hz</td></tr>\n            <tr><th>Pin</th><td>4-cell, 75Whr</td></tr>\n            <tr><th>Trọng lượng</th><td>2.5 kg</td></tr>\n            <tr><th>Hệ điều hành</th><td>Windows 11 Home bản quyền</td></tr>\n            <tr><th>Bảo hành</th><td>Chính hãng 24 tháng</td></tr>\n            <tr><th>Cổng kết nối</th><td>2x USB-C (Thunderbolt 4), 1x HDMI 2.1, 1x Jack 3.5mm</td></tr>\n        </table>', 1, '2026-04-16 02:47:33', '2026-04-17 04:23:26'),
(6, 1, 8, 'Razer Blade 16 2024', 'razer-blade-16-2024', 'https://loremflickr.com/600/600/laptop,gaming,razer,blade?lock=68', 'Sản phẩm Razer Blade 16 2024 chính hãng, hiệu năng đỉnh cao, thiết kế sang trọng phù hợp mọi nhu cầu.', '<h3>Giới thiệu sản phẩm</h3><p>Razer Blade 16 2024 là một trong những sản phẩm hàng đầu trong phân khúc, mang lại trải nghiệm người dùng tuyệt vời với độ bền cao và hiệu suất ổn định.</p>', '<table class=\'table table-bordered\'>\n            <tr><th>Vi xử lý (CPU)</th><td>Intel Core i7-1355U</td></tr>\n            <tr><th>Bộ nhớ (RAM)</th><td>32GB DDR5 5200MHz</td></tr>\n            <tr><th>Ổ cứng (SSD)</th><td>512GB PCIe Gen4 NVMe</td></tr>\n            <tr><th>Card đồ họa (GPU)</th><td>NVIDIA GeForce RTX 4070 8GB</td></tr>\n            <tr><th>Màn hình</th><td>16.0 inch 2.5K 165Hz</td></tr>\n            <tr><th>Pin</th><td>4-cell, 75Whr</td></tr>\n            <tr><th>Trọng lượng</th><td>2.5 kg</td></tr>\n            <tr><th>Hệ điều hành</th><td>Windows 11 Home bản quyền</td></tr>\n            <tr><th>Bảo hành</th><td>Chính hãng 24 tháng</td></tr>\n            <tr><th>Cổng kết nối</th><td>2x USB-C (Thunderbolt 4), 1x HDMI 2.1, 1x Jack 3.5mm</td></tr>\n        </table>', 1, '2026-04-16 02:47:33', '2026-04-16 02:47:33'),
(7, 1, 2, 'Dell Alienware m18 R2', 'dell-alienware-m18-r2', 'https://loremflickr.com/600/600/laptop,gaming,alienware?lock=198', '<p>Sản phẩm Dell Alienware m18 R2 chính hãng, hiệu năng đỉnh cao, thiết kế sang trọng phù hợp mọi nhu cầu.</p>', '<h3>Giới thiệu sản phẩm</h3><p>Dell Alienware m18 R2 là một trong những sản phẩm hàng đầu trong phân khúc, mang lại trải nghiệm người dùng tuyệt vời với độ bền cao và hiệu suất ổn định.</p>', '<table class=\'table table-bordered\'>\n            <tr><th>Vi xử lý (CPU)</th><td>Intel Core i7-1355U</td></tr>\n            <tr><th>Bộ nhớ (RAM)</th><td>32GB DDR5 5200MHz</td></tr>\n            <tr><th>Ổ cứng (SSD)</th><td>512GB PCIe Gen4 NVMe</td></tr>\n            <tr><th>Card đồ họa (GPU)</th><td>NVIDIA GeForce RTX 4070 8GB</td></tr>\n            <tr><th>Màn hình</th><td>14.0 inch FHD+ IPS</td></tr>\n            <tr><th>Pin</th><td>4-cell, 75Whr</td></tr>\n            <tr><th>Trọng lượng</th><td>2.5 kg</td></tr>\n            <tr><th>Hệ điều hành</th><td>Windows 11 Home bản quyền</td></tr>\n            <tr><th>Bảo hành</th><td>Chính hãng 24 tháng</td></tr>\n            <tr><th>Cổng kết nối</th><td>2x USB-C (Thunderbolt 4), 1x HDMI 2.1, 1x Jack 3.5mm</td></tr>\n        </table>', 1, '2026-04-16 02:47:33', '2026-04-17 04:24:29'),
(8, 2, 2, 'Dell Inspiron 14 5430', 'dell-inspiron-14-5430', 'https://loremflickr.com/600/600/laptop,office,dell,inspiron?lock=22', 'Sản phẩm Dell Inspiron 14 5430 chính hãng, hiệu năng đỉnh cao, thiết kế sang trọng phù hợp mọi nhu cầu.', '<h3>Giới thiệu sản phẩm</h3><p>Dell Inspiron 14 5430 là một trong những sản phẩm hàng đầu trong phân khúc, mang lại trải nghiệm người dùng tuyệt vời với độ bền cao và hiệu suất ổn định.</p>', '<table class=\'table table-bordered\'>\n            <tr><th>Vi xử lý (CPU)</th><td>Intel Core i7-1355U</td></tr>\n            <tr><th>Bộ nhớ (RAM)</th><td>16GB LPDDR5</td></tr>\n            <tr><th>Ổ cứng (SSD)</th><td>512GB PCIe Gen4 NVMe</td></tr>\n            <tr><th>Card đồ họa (GPU)</th><td>Intel Iris Xe Graphics</td></tr>\n            <tr><th>Màn hình</th><td>14.0 inch FHD+ IPS</td></tr>\n            <tr><th>Pin</th><td>4-cell, 75Whr</td></tr>\n            <tr><th>Trọng lượng</th><td>1.3 kg</td></tr>\n            <tr><th>Hệ điều hành</th><td>Windows 11 Home bản quyền</td></tr>\n            <tr><th>Bảo hành</th><td>Chính hãng 24 tháng</td></tr>\n            <tr><th>Cổng kết nối</th><td>2x USB-C (Thunderbolt 4), 1x HDMI 2.1, 1x Jack 3.5mm</td></tr>\n        </table>', 1, '2026-04-16 02:47:33', '2026-04-16 02:47:33'),
(9, 2, 4, 'HP Pavilion 15 eg3000', 'hp-pavilion-15-eg3000', 'https://loremflickr.com/600/600/laptop,office,hp,pavilion?lock=688', 'Sản phẩm HP Pavilion 15 eg3000 chính hãng, hiệu năng đỉnh cao, thiết kế sang trọng phù hợp mọi nhu cầu.', '<h3>Giới thiệu sản phẩm</h3><p>HP Pavilion 15 eg3000 là một trong những sản phẩm hàng đầu trong phân khúc, mang lại trải nghiệm người dùng tuyệt vời với độ bền cao và hiệu suất ổn định.</p>', '<table class=\'table table-bordered\'>\n            <tr><th>Vi xử lý (CPU)</th><td>Intel Core i7-1355U</td></tr>\n            <tr><th>Bộ nhớ (RAM)</th><td>16GB LPDDR5</td></tr>\n            <tr><th>Ổ cứng (SSD)</th><td>512GB PCIe Gen4 NVMe</td></tr>\n            <tr><th>Card đồ họa (GPU)</th><td>Intel Iris Xe Graphics</td></tr>\n            <tr><th>Màn hình</th><td>14.0 inch FHD+ IPS</td></tr>\n            <tr><th>Pin</th><td>4-cell, 75Whr</td></tr>\n            <tr><th>Trọng lượng</th><td>1.3 kg</td></tr>\n            <tr><th>Hệ điều hành</th><td>Windows 11 Home bản quyền</td></tr>\n            <tr><th>Bảo hành</th><td>Chính hãng 24 tháng</td></tr>\n            <tr><th>Cổng kết nối</th><td>2x USB-C (Thunderbolt 4), 1x HDMI 2.1, 1x Jack 3.5mm</td></tr>\n        </table>', 1, '2026-04-16 02:47:33', '2026-04-16 02:47:33'),
(10, 2, 3, 'ASUS Vivobook 15 OLED', 'asus-vivobook-15-oled', 'https://loremflickr.com/600/600/laptop,office,asus,vivobook?lock=214', 'Sản phẩm ASUS Vivobook 15 OLED chính hãng, hiệu năng đỉnh cao, thiết kế sang trọng phù hợp mọi nhu cầu.', '<h3>Giới thiệu sản phẩm</h3><p>ASUS Vivobook 15 OLED là một trong những sản phẩm hàng đầu trong phân khúc, mang lại trải nghiệm người dùng tuyệt vời với độ bền cao và hiệu suất ổn định.</p>', '<table class=\'table table-bordered\'>\n            <tr><th>Vi xử lý (CPU)</th><td>Intel Core i7-1355U</td></tr>\n            <tr><th>Bộ nhớ (RAM)</th><td>16GB LPDDR5</td></tr>\n            <tr><th>Ổ cứng (SSD)</th><td>512GB PCIe Gen4 NVMe</td></tr>\n            <tr><th>Card đồ họa (GPU)</th><td>Intel Iris Xe Graphics</td></tr>\n            <tr><th>Màn hình</th><td>14.0 inch FHD+ IPS</td></tr>\n            <tr><th>Pin</th><td>4-cell, 75Whr</td></tr>\n            <tr><th>Trọng lượng</th><td>1.3 kg</td></tr>\n            <tr><th>Hệ điều hành</th><td>Windows 11 Home bản quyền</td></tr>\n            <tr><th>Bảo hành</th><td>Chính hãng 24 tháng</td></tr>\n            <tr><th>Cổng kết nối</th><td>2x USB-C (Thunderbolt 4), 1x HDMI 2.1, 1x Jack 3.5mm</td></tr>\n        </table>', 1, '2026-04-16 02:47:33', '2026-04-16 02:47:33'),
(11, 2, 6, 'Lenovo IdeaPad Slim 5', 'lenovo-ideapad-slim-5', 'https://loremflickr.com/600/600/laptop,office,lenovo,ideapad?lock=334', 'Sản phẩm Lenovo IdeaPad Slim 5 chính hãng, hiệu năng đỉnh cao, thiết kế sang trọng phù hợp mọi nhu cầu.', '<h3>Giới thiệu sản phẩm</h3><p>Lenovo IdeaPad Slim 5 là một trong những sản phẩm hàng đầu trong phân khúc, mang lại trải nghiệm người dùng tuyệt vời với độ bền cao và hiệu suất ổn định.</p>', '<table class=\'table table-bordered\'>\n            <tr><th>Vi xử lý (CPU)</th><td>Intel Core i7-1355U</td></tr>\n            <tr><th>Bộ nhớ (RAM)</th><td>16GB LPDDR5</td></tr>\n            <tr><th>Ổ cứng (SSD)</th><td>512GB PCIe Gen4 NVMe</td></tr>\n            <tr><th>Card đồ họa (GPU)</th><td>Intel Iris Xe Graphics</td></tr>\n            <tr><th>Màn hình</th><td>14.0 inch FHD+ IPS</td></tr>\n            <tr><th>Pin</th><td>4-cell, 75Whr</td></tr>\n            <tr><th>Trọng lượng</th><td>1.3 kg</td></tr>\n            <tr><th>Hệ điều hành</th><td>Windows 11 Home bản quyền</td></tr>\n            <tr><th>Bảo hành</th><td>Chính hãng 24 tháng</td></tr>\n            <tr><th>Cổng kết nối</th><td>2x USB-C (Thunderbolt 4), 1x HDMI 2.1, 1x Jack 3.5mm</td></tr>\n        </table>', 1, '2026-04-16 02:47:33', '2026-04-16 02:47:33'),
(12, 2, 7, 'Acer Swift Go 14', 'acer-swift-go-14', 'https://loremflickr.com/600/600/laptop,office,acer,swift?lock=897', 'Sản phẩm Acer Swift Go 14 chính hãng, hiệu năng đỉnh cao, thiết kế sang trọng phù hợp mọi nhu cầu.', '<h3>Giới thiệu sản phẩm</h3><p>Acer Swift Go 14 là một trong những sản phẩm hàng đầu trong phân khúc, mang lại trải nghiệm người dùng tuyệt vời với độ bền cao và hiệu suất ổn định.</p>', '<table class=\'table table-bordered\'>\n            <tr><th>Vi xử lý (CPU)</th><td>Intel Core i7-1355U</td></tr>\n            <tr><th>Bộ nhớ (RAM)</th><td>16GB LPDDR5</td></tr>\n            <tr><th>Ổ cứng (SSD)</th><td>512GB PCIe Gen4 NVMe</td></tr>\n            <tr><th>Card đồ họa (GPU)</th><td>Intel Iris Xe Graphics</td></tr>\n            <tr><th>Màn hình</th><td>14.0 inch FHD+ IPS</td></tr>\n            <tr><th>Pin</th><td>4-cell, 75Whr</td></tr>\n            <tr><th>Trọng lượng</th><td>1.3 kg</td></tr>\n            <tr><th>Hệ điều hành</th><td>Windows 11 Home bản quyền</td></tr>\n            <tr><th>Bảo hành</th><td>Chính hãng 24 tháng</td></tr>\n            <tr><th>Cổng kết nối</th><td>2x USB-C (Thunderbolt 4), 1x HDMI 2.1, 1x Jack 3.5mm</td></tr>\n        </table>', 1, '2026-04-16 02:47:33', '2026-04-16 02:47:33'),
(13, 3, 1, 'MacBook Air 13 M3 2024', 'macbook-air-13-m3-2024', 'https://loremflickr.com/600/600/macbook,air,silver?lock=637', 'Sản phẩm MacBook Air 13 M3 2024 chính hãng, hiệu năng đỉnh cao, thiết kế sang trọng phù hợp mọi nhu cầu.', '<h3>Giới thiệu sản phẩm</h3><p>MacBook Air 13 M3 2024 là một trong những sản phẩm hàng đầu trong phân khúc, mang lại trải nghiệm người dùng tuyệt vời với độ bền cao và hiệu suất ổn định.</p>', '<table class=\'table table-bordered\'>\n            <tr><th>Vi xử lý (CPU)</th><td>Apple M3 Chip</td></tr>\n            <tr><th>Bộ nhớ (RAM)</th><td>16GB LPDDR5</td></tr>\n            <tr><th>Ổ cứng (SSD)</th><td>512GB PCIe Gen4 NVMe</td></tr>\n            <tr><th>Card đồ họa (GPU)</th><td>Intel Iris Xe Graphics</td></tr>\n            <tr><th>Màn hình</th><td>14.0 inch FHD+ IPS</td></tr>\n            <tr><th>Pin</th><td>4-cell, 75Whr</td></tr>\n            <tr><th>Trọng lượng</th><td>1.3 kg</td></tr>\n            <tr><th>Hệ điều hành</th><td>Windows 11 Home bản quyền</td></tr>\n            <tr><th>Bảo hành</th><td>Chính hãng 24 tháng</td></tr>\n            <tr><th>Cổng kết nối</th><td>2x USB-C (Thunderbolt 4), 1x HDMI 2.1, 1x Jack 3.5mm</td></tr>\n        </table>', 1, '2026-04-16 02:47:33', '2026-04-16 02:47:33'),
(14, 3, 1, 'MacBook Pro 14 M3 Max', 'macbook-pro-14-m3-max', 'https://loremflickr.com/600/600/macbook,pro,spacegrey?lock=475', 'Sản phẩm MacBook Pro 14 M3 Max chính hãng, hiệu năng đỉnh cao, thiết kế sang trọng phù hợp mọi nhu cầu.', '<h3>Giới thiệu sản phẩm</h3><p>MacBook Pro 14 M3 Max là một trong những sản phẩm hàng đầu trong phân khúc, mang lại trải nghiệm người dùng tuyệt vời với độ bền cao và hiệu suất ổn định.</p>', '<table class=\'table table-bordered\'>\n            <tr><th>Vi xử lý (CPU)</th><td>Apple M3 Chip</td></tr>\n            <tr><th>Bộ nhớ (RAM)</th><td>16GB LPDDR5</td></tr>\n            <tr><th>Ổ cứng (SSD)</th><td>512GB PCIe Gen4 NVMe</td></tr>\n            <tr><th>Card đồ họa (GPU)</th><td>Intel Iris Xe Graphics</td></tr>\n            <tr><th>Màn hình</th><td>14.0 inch FHD+ IPS</td></tr>\n            <tr><th>Pin</th><td>4-cell, 75Whr</td></tr>\n            <tr><th>Trọng lượng</th><td>1.3 kg</td></tr>\n            <tr><th>Hệ điều hành</th><td>Windows 11 Home bản quyền</td></tr>\n            <tr><th>Bảo hành</th><td>Chính hãng 24 tháng</td></tr>\n            <tr><th>Cổng kết nối</th><td>2x USB-C (Thunderbolt 4), 1x HDMI 2.1, 1x Jack 3.5mm</td></tr>\n        </table>', 1, '2026-04-16 02:47:33', '2026-04-16 02:47:33'),
(15, 3, 1, 'MacBook Air 15 M3 2024', 'macbook-air-15-m3-2024', 'https://loremflickr.com/600/600/macbook,air,15?lock=341', 'Sản phẩm MacBook Air 15 M3 2024 chính hãng, hiệu năng đỉnh cao, thiết kế sang trọng phù hợp mọi nhu cầu.', '<h3>Giới thiệu sản phẩm</h3><p>MacBook Air 15 M3 2024 là một trong những sản phẩm hàng đầu trong phân khúc, mang lại trải nghiệm người dùng tuyệt vời với độ bền cao và hiệu suất ổn định.</p>', '<table class=\'table table-bordered\'>\n            <tr><th>Vi xử lý (CPU)</th><td>Apple M3 Chip</td></tr>\n            <tr><th>Bộ nhớ (RAM)</th><td>16GB LPDDR5</td></tr>\n            <tr><th>Ổ cứng (SSD)</th><td>512GB PCIe Gen4 NVMe</td></tr>\n            <tr><th>Card đồ họa (GPU)</th><td>Intel Iris Xe Graphics</td></tr>\n            <tr><th>Màn hình</th><td>14.0 inch FHD+ IPS</td></tr>\n            <tr><th>Pin</th><td>4-cell, 75Whr</td></tr>\n            <tr><th>Trọng lượng</th><td>1.3 kg</td></tr>\n            <tr><th>Hệ điều hành</th><td>Windows 11 Home bản quyền</td></tr>\n            <tr><th>Bảo hành</th><td>Chính hãng 24 tháng</td></tr>\n            <tr><th>Cổng kết nối</th><td>2x USB-C (Thunderbolt 4), 1x HDMI 2.1, 1x Jack 3.5mm</td></tr>\n        </table>', 1, '2026-04-16 02:47:33', '2026-04-16 02:47:33'),
(16, 3, 1, 'MacBook Pro 16 M3 Max', 'macbook-pro-16-m3-max', 'https://loremflickr.com/600/600/macbook,pro,16?lock=904', 'Sản phẩm MacBook Pro 16 M3 Max chính hãng, hiệu năng đỉnh cao, thiết kế sang trọng phù hợp mọi nhu cầu.', '<h3>Giới thiệu sản phẩm</h3><p>MacBook Pro 16 M3 Max là một trong những sản phẩm hàng đầu trong phân khúc, mang lại trải nghiệm người dùng tuyệt vời với độ bền cao và hiệu suất ổn định.</p>', '<table class=\'table table-bordered\'>\n            <tr><th>Vi xử lý (CPU)</th><td>Apple M3 Chip</td></tr>\n            <tr><th>Bộ nhớ (RAM)</th><td>16GB LPDDR5</td></tr>\n            <tr><th>Ổ cứng (SSD)</th><td>512GB PCIe Gen4 NVMe</td></tr>\n            <tr><th>Card đồ họa (GPU)</th><td>Intel Iris Xe Graphics</td></tr>\n            <tr><th>Màn hình</th><td>16.0 inch 2.5K 165Hz</td></tr>\n            <tr><th>Pin</th><td>4-cell, 75Whr</td></tr>\n            <tr><th>Trọng lượng</th><td>1.3 kg</td></tr>\n            <tr><th>Hệ điều hành</th><td>Windows 11 Home bản quyền</td></tr>\n            <tr><th>Bảo hành</th><td>Chính hãng 24 tháng</td></tr>\n            <tr><th>Cổng kết nối</th><td>2x USB-C (Thunderbolt 4), 1x HDMI 2.1, 1x Jack 3.5mm</td></tr>\n        </table>', 1, '2026-04-16 02:47:33', '2026-04-16 02:47:33'),
(17, 4, 2, 'Dell Precision 7680', 'dell-precision-7680', 'https://loremflickr.com/600/600/laptop,workstation,precision?lock=551', 'Sản phẩm Dell Precision 7680 chính hãng, hiệu năng đỉnh cao, thiết kế sang trọng phù hợp mọi nhu cầu.', '<h3>Giới thiệu sản phẩm</h3><p>Dell Precision 7680 là một trong những sản phẩm hàng đầu trong phân khúc, mang lại trải nghiệm người dùng tuyệt vời với độ bền cao và hiệu suất ổn định.</p>', '<table class=\'table table-bordered\'>\n            <tr><th>Vi xử lý (CPU)</th><td>Intel Core i7-1355U</td></tr>\n            <tr><th>Bộ nhớ (RAM)</th><td>32GB DDR5 5200MHz</td></tr>\n            <tr><th>Ổ cứng (SSD)</th><td>512GB PCIe Gen4 NVMe</td></tr>\n            <tr><th>Card đồ họa (GPU)</th><td>Intel Iris Xe Graphics</td></tr>\n            <tr><th>Màn hình</th><td>14.0 inch FHD+ IPS</td></tr>\n            <tr><th>Pin</th><td>4-cell, 75Whr</td></tr>\n            <tr><th>Trọng lượng</th><td>1.3 kg</td></tr>\n            <tr><th>Hệ điều hành</th><td>Windows 11 Home bản quyền</td></tr>\n            <tr><th>Bảo hành</th><td>Chính hãng 24 tháng</td></tr>\n            <tr><th>Cổng kết nối</th><td>2x USB-C (Thunderbolt 4), 1x HDMI 2.1, 1x Jack 3.5mm</td></tr>\n        </table>', 1, '2026-04-16 02:47:33', '2026-04-16 02:47:33'),
(18, 4, 4, 'HP ZBook Studio G10', 'hp-zbook-studio-g10', 'https://loremflickr.com/600/600/laptop,workstation,zbook?lock=968', 'Sản phẩm HP ZBook Studio G10 chính hãng, hiệu năng đỉnh cao, thiết kế sang trọng phù hợp mọi nhu cầu.', '<h3>Giới thiệu sản phẩm</h3><p>HP ZBook Studio G10 là một trong những sản phẩm hàng đầu trong phân khúc, mang lại trải nghiệm người dùng tuyệt vời với độ bền cao và hiệu suất ổn định.</p>', '<table class=\'table table-bordered\'>\n            <tr><th>Vi xử lý (CPU)</th><td>Intel Core i7-1355U</td></tr>\n            <tr><th>Bộ nhớ (RAM)</th><td>32GB DDR5 5200MHz</td></tr>\n            <tr><th>Ổ cứng (SSD)</th><td>512GB PCIe Gen4 NVMe</td></tr>\n            <tr><th>Card đồ họa (GPU)</th><td>Intel Iris Xe Graphics</td></tr>\n            <tr><th>Màn hình</th><td>14.0 inch FHD+ IPS</td></tr>\n            <tr><th>Pin</th><td>4-cell, 75Whr</td></tr>\n            <tr><th>Trọng lượng</th><td>1.3 kg</td></tr>\n            <tr><th>Hệ điều hành</th><td>Windows 11 Home bản quyền</td></tr>\n            <tr><th>Bảo hành</th><td>Chính hãng 24 tháng</td></tr>\n            <tr><th>Cổng kết nối</th><td>2x USB-C (Thunderbolt 4), 1x HDMI 2.1, 1x Jack 3.5mm</td></tr>\n        </table>', 1, '2026-04-16 02:47:33', '2026-04-16 02:47:33'),
(19, 4, 6, 'Lenovo ThinkPad P16 Gen 2', 'lenovo-thinkpad-p16-gen-2', 'https://loremflickr.com/600/600/laptop,workstation,thinkpad?lock=475', 'Sản phẩm Lenovo ThinkPad P16 Gen 2 chính hãng, hiệu năng đỉnh cao, thiết kế sang trọng phù hợp mọi nhu cầu.', '<h3>Giới thiệu sản phẩm</h3><p>Lenovo ThinkPad P16 Gen 2 là một trong những sản phẩm hàng đầu trong phân khúc, mang lại trải nghiệm người dùng tuyệt vời với độ bền cao và hiệu suất ổn định.</p>', '<table class=\'table table-bordered\'>\n            <tr><th>Vi xử lý (CPU)</th><td>Intel Core i7-1355U</td></tr>\n            <tr><th>Bộ nhớ (RAM)</th><td>32GB DDR5 5200MHz</td></tr>\n            <tr><th>Ổ cứng (SSD)</th><td>512GB PCIe Gen4 NVMe</td></tr>\n            <tr><th>Card đồ họa (GPU)</th><td>Intel Iris Xe Graphics</td></tr>\n            <tr><th>Màn hình</th><td>16.0 inch 2.5K 165Hz</td></tr>\n            <tr><th>Pin</th><td>4-cell, 75Whr</td></tr>\n            <tr><th>Trọng lượng</th><td>1.3 kg</td></tr>\n            <tr><th>Hệ điều hành</th><td>Windows 11 Home bản quyền</td></tr>\n            <tr><th>Bảo hành</th><td>Chính hãng 24 tháng</td></tr>\n            <tr><th>Cổng kết nối</th><td>2x USB-C (Thunderbolt 4), 1x HDMI 2.1, 1x Jack 3.5mm</td></tr>\n        </table>', 1, '2026-04-16 02:47:33', '2026-04-16 02:47:33'),
(20, 7, 7, 'Acer Aspire 5 A515', 'acer-aspire-5-a515', 'https://loremflickr.com/600/600/laptop,student,aspire?lock=938', 'Sản phẩm Acer Aspire 5 A515 chính hãng, hiệu năng đỉnh cao, thiết kế sang trọng phù hợp mọi nhu cầu.', '<h3>Giới thiệu sản phẩm</h3><p>Acer Aspire 5 A515 là một trong những sản phẩm hàng đầu trong phân khúc, mang lại trải nghiệm người dùng tuyệt vời với độ bền cao và hiệu suất ổn định.</p>', '<table class=\'table table-bordered\'>\n            <tr><th>Vi xử lý (CPU)</th><td>Intel Core i7-1355U</td></tr>\n            <tr><th>Bộ nhớ (RAM)</th><td>16GB LPDDR5</td></tr>\n            <tr><th>Ổ cứng (SSD)</th><td>512GB PCIe Gen4 NVMe</td></tr>\n            <tr><th>Card đồ họa (GPU)</th><td>Intel Iris Xe Graphics</td></tr>\n            <tr><th>Màn hình</th><td>14.0 inch FHD+ IPS</td></tr>\n            <tr><th>Pin</th><td>4-cell, 75Whr</td></tr>\n            <tr><th>Trọng lượng</th><td>1.3 kg</td></tr>\n            <tr><th>Hệ điều hành</th><td>Windows 11 Home bản quyền</td></tr>\n            <tr><th>Bảo hành</th><td>Chính hãng 24 tháng</td></tr>\n            <tr><th>Cổng kết nối</th><td>2x USB-C (Thunderbolt 4), 1x HDMI 2.1, 1x Jack 3.5mm</td></tr>\n        </table>', 1, '2026-04-16 02:47:33', '2026-04-16 02:47:33'),
(21, 7, 3, 'Asus Vivobook Go 14', 'asus-vivobook-go-14', 'https://loremflickr.com/600/600/laptop,student,vivobook?lock=283', 'Sản phẩm Asus Vivobook Go 14 chính hãng, hiệu năng đỉnh cao, thiết kế sang trọng phù hợp mọi nhu cầu.', '<h3>Giới thiệu sản phẩm</h3><p>Asus Vivobook Go 14 là một trong những sản phẩm hàng đầu trong phân khúc, mang lại trải nghiệm người dùng tuyệt vời với độ bền cao và hiệu suất ổn định.</p>', '<table class=\'table table-bordered\'>\n            <tr><th>Vi xử lý (CPU)</th><td>Intel Core i7-1355U</td></tr>\n            <tr><th>Bộ nhớ (RAM)</th><td>16GB LPDDR5</td></tr>\n            <tr><th>Ổ cứng (SSD)</th><td>512GB PCIe Gen4 NVMe</td></tr>\n            <tr><th>Card đồ họa (GPU)</th><td>Intel Iris Xe Graphics</td></tr>\n            <tr><th>Màn hình</th><td>14.0 inch FHD+ IPS</td></tr>\n            <tr><th>Pin</th><td>4-cell, 75Whr</td></tr>\n            <tr><th>Trọng lượng</th><td>1.3 kg</td></tr>\n            <tr><th>Hệ điều hành</th><td>Windows 11 Home bản quyền</td></tr>\n            <tr><th>Bảo hành</th><td>Chính hãng 24 tháng</td></tr>\n            <tr><th>Cổng kết nối</th><td>2x USB-C (Thunderbolt 4), 1x HDMI 2.1, 1x Jack 3.5mm</td></tr>\n        </table>', 1, '2026-04-16 02:47:33', '2026-04-16 02:47:33'),
(22, 7, 4, 'HP 245 G10', 'hp-245-g10', 'https://loremflickr.com/600/600/laptop,student,hp245?lock=699', 'Sản phẩm HP 245 G10 chính hãng, hiệu năng đỉnh cao, thiết kế sang trọng phù hợp mọi nhu cầu.', '<h3>Giới thiệu sản phẩm</h3><p>HP 245 G10 là một trong những sản phẩm hàng đầu trong phân khúc, mang lại trải nghiệm người dùng tuyệt vời với độ bền cao và hiệu suất ổn định.</p>', '<table class=\'table table-bordered\'>\n            <tr><th>Vi xử lý (CPU)</th><td>Intel Core i7-1355U</td></tr>\n            <tr><th>Bộ nhớ (RAM)</th><td>16GB LPDDR5</td></tr>\n            <tr><th>Ổ cứng (SSD)</th><td>512GB PCIe Gen4 NVMe</td></tr>\n            <tr><th>Card đồ họa (GPU)</th><td>Intel Iris Xe Graphics</td></tr>\n            <tr><th>Màn hình</th><td>14.0 inch FHD+ IPS</td></tr>\n            <tr><th>Pin</th><td>4-cell, 75Whr</td></tr>\n            <tr><th>Trọng lượng</th><td>1.3 kg</td></tr>\n            <tr><th>Hệ điều hành</th><td>Windows 11 Home bản quyền</td></tr>\n            <tr><th>Bảo hành</th><td>Chính hãng 24 tháng</td></tr>\n            <tr><th>Cổng kết nối</th><td>2x USB-C (Thunderbolt 4), 1x HDMI 2.1, 1x Jack 3.5mm</td></tr>\n        </table>', 1, '2026-04-16 02:47:33', '2026-04-16 02:47:33'),
(23, 7, 6, 'Lenovo V15 G4', 'lenovo-v15-g4', 'https://loremflickr.com/600/600/laptop,student,lenovov15?lock=576', 'Sản phẩm Lenovo V15 G4 chính hãng, hiệu năng đỉnh cao, thiết kế sang trọng phù hợp mọi nhu cầu.', '<h3>Giới thiệu sản phẩm</h3><p>Lenovo V15 G4 là một trong những sản phẩm hàng đầu trong phân khúc, mang lại trải nghiệm người dùng tuyệt vời với độ bền cao và hiệu suất ổn định.</p>', '<table class=\'table table-bordered\'>\n            <tr><th>Vi xử lý (CPU)</th><td>Intel Core i7-1355U</td></tr>\n            <tr><th>Bộ nhớ (RAM)</th><td>16GB LPDDR5</td></tr>\n            <tr><th>Ổ cứng (SSD)</th><td>512GB PCIe Gen4 NVMe</td></tr>\n            <tr><th>Card đồ họa (GPU)</th><td>Intel Iris Xe Graphics</td></tr>\n            <tr><th>Màn hình</th><td>14.0 inch FHD+ IPS</td></tr>\n            <tr><th>Pin</th><td>4-cell, 75Whr</td></tr>\n            <tr><th>Trọng lượng</th><td>1.3 kg</td></tr>\n            <tr><th>Hệ điều hành</th><td>Windows 11 Home bản quyền</td></tr>\n            <tr><th>Bảo hành</th><td>Chính hãng 24 tháng</td></tr>\n            <tr><th>Cổng kết nối</th><td>2x USB-C (Thunderbolt 4), 1x HDMI 2.1, 1x Jack 3.5mm</td></tr>\n        </table>', 1, '2026-04-16 02:47:33', '2026-04-16 02:47:33'),
(24, 8, 3, 'ASUS ProArt Studiobook 16', 'asus-proart-studiobook-16', 'https://loremflickr.com/600/600/laptop,graphic,proart?lock=518', 'Sản phẩm ASUS ProArt Studiobook 16 chính hãng, hiệu năng đỉnh cao, thiết kế sang trọng phù hợp mọi nhu cầu.', '<h3>Giới thiệu sản phẩm</h3><p>ASUS ProArt Studiobook 16 là một trong những sản phẩm hàng đầu trong phân khúc, mang lại trải nghiệm người dùng tuyệt vời với độ bền cao và hiệu suất ổn định.</p>', '<table class=\'table table-bordered\'>\n            <tr><th>Vi xử lý (CPU)</th><td>Intel Core i7-1355U</td></tr>\n            <tr><th>Bộ nhớ (RAM)</th><td>16GB LPDDR5</td></tr>\n            <tr><th>Ổ cứng (SSD)</th><td>512GB PCIe Gen4 NVMe</td></tr>\n            <tr><th>Card đồ họa (GPU)</th><td>Intel Iris Xe Graphics</td></tr>\n            <tr><th>Màn hình</th><td>16.0 inch 2.5K 165Hz</td></tr>\n            <tr><th>Pin</th><td>4-cell, 75Whr</td></tr>\n            <tr><th>Trọng lượng</th><td>1.3 kg</td></tr>\n            <tr><th>Hệ điều hành</th><td>Windows 11 Home bản quyền</td></tr>\n            <tr><th>Bảo hành</th><td>Chính hãng 24 tháng</td></tr>\n            <tr><th>Cổng kết nối</th><td>2x USB-C (Thunderbolt 4), 1x HDMI 2.1, 1x Jack 3.5mm</td></tr>\n        </table>', 1, '2026-04-16 02:47:33', '2026-04-16 02:47:33'),
(25, 8, 5, 'MSI Creator Z17 HX', 'msi-creator-z17-hx', 'https://loremflickr.com/600/600/laptop,graphic,creator?lock=266', 'Sản phẩm MSI Creator Z17 HX chính hãng, hiệu năng đỉnh cao, thiết kế sang trọng phù hợp mọi nhu cầu.', '<h3>Giới thiệu sản phẩm</h3><p>MSI Creator Z17 HX là một trong những sản phẩm hàng đầu trong phân khúc, mang lại trải nghiệm người dùng tuyệt vời với độ bền cao và hiệu suất ổn định.</p>', '<table class=\'table table-bordered\'>\n            <tr><th>Vi xử lý (CPU)</th><td>Intel Core i7-1355U</td></tr>\n            <tr><th>Bộ nhớ (RAM)</th><td>16GB LPDDR5</td></tr>\n            <tr><th>Ổ cứng (SSD)</th><td>512GB PCIe Gen4 NVMe</td></tr>\n            <tr><th>Card đồ họa (GPU)</th><td>Intel Iris Xe Graphics</td></tr>\n            <tr><th>Màn hình</th><td>14.0 inch FHD+ IPS</td></tr>\n            <tr><th>Pin</th><td>4-cell, 75Whr</td></tr>\n            <tr><th>Trọng lượng</th><td>1.3 kg</td></tr>\n            <tr><th>Hệ điều hành</th><td>Windows 11 Home bản quyền</td></tr>\n            <tr><th>Bảo hành</th><td>Chính hãng 24 tháng</td></tr>\n            <tr><th>Cổng kết nối</th><td>2x USB-C (Thunderbolt 4), 1x HDMI 2.1, 1x Jack 3.5mm</td></tr>\n        </table>', 1, '2026-04-16 02:47:33', '2026-04-16 02:47:33'),
(26, 8, 10, 'Gigabyte Aero 16 OLED', 'gigabyte-aero-16-oled', 'https://loremflickr.com/600/600/laptop,graphic,aero?lock=211', 'Sản phẩm Gigabyte Aero 16 OLED chính hãng, hiệu năng đỉnh cao, thiết kế sang trọng phù hợp mọi nhu cầu.', '<h3>Giới thiệu sản phẩm</h3><p>Gigabyte Aero 16 OLED là một trong những sản phẩm hàng đầu trong phân khúc, mang lại trải nghiệm người dùng tuyệt vời với độ bền cao và hiệu suất ổn định.</p>', '<table class=\'table table-bordered\'>\n            <tr><th>Vi xử lý (CPU)</th><td>Intel Core i7-1355U</td></tr>\n            <tr><th>Bộ nhớ (RAM)</th><td>16GB LPDDR5</td></tr>\n            <tr><th>Ổ cứng (SSD)</th><td>512GB PCIe Gen4 NVMe</td></tr>\n            <tr><th>Card đồ họa (GPU)</th><td>Intel Iris Xe Graphics</td></tr>\n            <tr><th>Màn hình</th><td>16.0 inch 2.5K 165Hz</td></tr>\n            <tr><th>Pin</th><td>4-cell, 75Whr</td></tr>\n            <tr><th>Trọng lượng</th><td>1.3 kg</td></tr>\n            <tr><th>Hệ điều hành</th><td>Windows 11 Home bản quyền</td></tr>\n            <tr><th>Bảo hành</th><td>Chính hãng 24 tháng</td></tr>\n            <tr><th>Cổng kết nối</th><td>2x USB-C (Thunderbolt 4), 1x HDMI 2.1, 1x Jack 3.5mm</td></tr>\n        </table>', 1, '2026-04-16 02:47:33', '2026-04-16 02:47:33'),
(27, 9, 2, 'Dell Latitude 7490 (Used)', 'dell-latitude-7490-used', 'https://loremflickr.com/600/600/laptop,used,latitude?lock=201', 'Sản phẩm Dell Latitude 7490 (Used) chính hãng, hiệu năng đỉnh cao, thiết kế sang trọng phù hợp mọi nhu cầu.', '<h3>Giới thiệu sản phẩm</h3><p>Dell Latitude 7490 (Used) là một trong những sản phẩm hàng đầu trong phân khúc, mang lại trải nghiệm người dùng tuyệt vời với độ bền cao và hiệu suất ổn định.</p>', '<table class=\'table table-bordered\'>\n            <tr><th>Vi xử lý (CPU)</th><td>Intel Core i7-1355U</td></tr>\n            <tr><th>Bộ nhớ (RAM)</th><td>16GB LPDDR5</td></tr>\n            <tr><th>Ổ cứng (SSD)</th><td>512GB PCIe Gen4 NVMe</td></tr>\n            <tr><th>Card đồ họa (GPU)</th><td>Intel Iris Xe Graphics</td></tr>\n            <tr><th>Màn hình</th><td>14.0 inch FHD+ IPS</td></tr>\n            <tr><th>Pin</th><td>4-cell, 75Whr</td></tr>\n            <tr><th>Trọng lượng</th><td>1.3 kg</td></tr>\n            <tr><th>Hệ điều hành</th><td>Windows 11 Home bản quyền</td></tr>\n            <tr><th>Bảo hành</th><td>Chính hãng 24 tháng</td></tr>\n            <tr><th>Cổng kết nối</th><td>2x USB-C (Thunderbolt 4), 1x HDMI 2.1, 1x Jack 3.5mm</td></tr>\n        </table>', 1, '2026-04-16 02:47:33', '2026-04-16 02:47:33'),
(28, 9, 6, 'ThinkPad X1 Carbon Gen 6 (Used)', 'thinkpad-x1-carbon-gen-6-used', 'https://loremflickr.com/600/600/laptop,used,thinkpad?lock=173', 'Sản phẩm ThinkPad X1 Carbon Gen 6 (Used) chính hãng, hiệu năng đỉnh cao, thiết kế sang trọng phù hợp mọi nhu cầu.', '<h3>Giới thiệu sản phẩm</h3><p>ThinkPad X1 Carbon Gen 6 (Used) là một trong những sản phẩm hàng đầu trong phân khúc, mang lại trải nghiệm người dùng tuyệt vời với độ bền cao và hiệu suất ổn định.</p>', '<table class=\'table table-bordered\'>\n            <tr><th>Vi xử lý (CPU)</th><td>Intel Core i7-1355U</td></tr>\n            <tr><th>Bộ nhớ (RAM)</th><td>16GB LPDDR5</td></tr>\n            <tr><th>Ổ cứng (SSD)</th><td>512GB PCIe Gen4 NVMe</td></tr>\n            <tr><th>Card đồ họa (GPU)</th><td>Intel Iris Xe Graphics</td></tr>\n            <tr><th>Màn hình</th><td>14.0 inch FHD+ IPS</td></tr>\n            <tr><th>Pin</th><td>4-cell, 75Whr</td></tr>\n            <tr><th>Trọng lượng</th><td>1.3 kg</td></tr>\n            <tr><th>Hệ điều hành</th><td>Windows 11 Home bản quyền</td></tr>\n            <tr><th>Bảo hành</th><td>Chính hãng 24 tháng</td></tr>\n            <tr><th>Cổng kết nối</th><td>2x USB-C (Thunderbolt 4), 1x HDMI 2.1, 1x Jack 3.5mm</td></tr>\n        </table>', 1, '2026-04-16 02:47:33', '2026-04-16 02:47:33'),
(29, 9, 4, 'HP EliteBook 840 G5 (Used)', 'hp-elitebook-840-g5-used', 'https://loremflickr.com/600/600/laptop,used,elitebook?lock=608', 'Sản phẩm HP EliteBook 840 G5 (Used) chính hãng, hiệu năng đỉnh cao, thiết kế sang trọng phù hợp mọi nhu cầu.', '<h3>Giới thiệu sản phẩm</h3><p>HP EliteBook 840 G5 (Used) là một trong những sản phẩm hàng đầu trong phân khúc, mang lại trải nghiệm người dùng tuyệt vời với độ bền cao và hiệu suất ổn định.</p>', '<table class=\'table table-bordered\'>\n            <tr><th>Vi xử lý (CPU)</th><td>Intel Core i7-1355U</td></tr>\n            <tr><th>Bộ nhớ (RAM)</th><td>16GB LPDDR5</td></tr>\n            <tr><th>Ổ cứng (SSD)</th><td>512GB PCIe Gen4 NVMe</td></tr>\n            <tr><th>Card đồ họa (GPU)</th><td>Intel Iris Xe Graphics</td></tr>\n            <tr><th>Màn hình</th><td>14.0 inch FHD+ IPS</td></tr>\n            <tr><th>Pin</th><td>4-cell, 75Whr</td></tr>\n            <tr><th>Trọng lượng</th><td>1.3 kg</td></tr>\n            <tr><th>Hệ điều hành</th><td>Windows 11 Home bản quyền</td></tr>\n            <tr><th>Bảo hành</th><td>Chính hãng 24 tháng</td></tr>\n            <tr><th>Cổng kết nối</th><td>2x USB-C (Thunderbolt 4), 1x HDMI 2.1, 1x Jack 3.5mm</td></tr>\n        </table>', 1, '2026-04-16 02:47:33', '2026-04-16 02:47:33'),
(30, 10, 2, 'Pin Laptop Dell 65Wh', 'pin-laptop-dell-65wh', 'https://loremflickr.com/600/600/laptop,battery?lock=634', 'Sản phẩm Pin Laptop Dell 65Wh chính hãng, hiệu năng đỉnh cao, thiết kế sang trọng phù hợp mọi nhu cầu.', '<h3>Giới thiệu sản phẩm</h3><p>Pin Laptop Dell 65Wh là một trong những sản phẩm hàng đầu trong phân khúc, mang lại trải nghiệm người dùng tuyệt vời với độ bền cao và hiệu suất ổn định.</p>', '<table class=\'table table-bordered\'>\n                <tr><th>Thương hiệu</th><td>Chính hãng</td></tr>\n                <tr><th>Bảo hành</th><td>12 tháng</td></tr>\n                <tr><th>Tình trạng</th><td>Mới 100%</td></tr>\n            </table>', 1, '2026-04-16 02:47:33', '2026-04-16 02:47:33'),
(31, 10, 3, 'Sạc Laptop ASUS 19V-3.42A', 'sac-laptop-asus-19v-342a', 'https://loremflickr.com/600/600/laptop,adapter?lock=450', 'Sản phẩm Sạc Laptop ASUS 19V-3.42A chính hãng, hiệu năng đỉnh cao, thiết kế sang trọng phù hợp mọi nhu cầu.', '<h3>Giới thiệu sản phẩm</h3><p>Sạc Laptop ASUS 19V-3.42A là một trong những sản phẩm hàng đầu trong phân khúc, mang lại trải nghiệm người dùng tuyệt vời với độ bền cao và hiệu suất ổn định.</p>', '<table class=\'table table-bordered\'>\n                <tr><th>Thương hiệu</th><td>Chính hãng</td></tr>\n                <tr><th>Bảo hành</th><td>12 tháng</td></tr>\n                <tr><th>Tình trạng</th><td>Mới 100%</td></tr>\n            </table>', 1, '2026-04-16 02:47:34', '2026-04-16 02:47:34'),
(32, 10, 6, 'Bàn phím Laptop Lenovo ThinkPad', 'ban-phim-laptop-lenovo-thinkpad', 'https://loremflickr.com/600/600/laptop,keyboard?lock=488', 'Sản phẩm Bàn phím Laptop Lenovo ThinkPad chính hãng, hiệu năng đỉnh cao, thiết kế sang trọng phù hợp mọi nhu cầu.', '<h3>Giới thiệu sản phẩm</h3><p>Bàn phím Laptop Lenovo ThinkPad là một trong những sản phẩm hàng đầu trong phân khúc, mang lại trải nghiệm người dùng tuyệt vời với độ bền cao và hiệu suất ổn định.</p>', '<table class=\'table table-bordered\'>\n                <tr><th>Thương hiệu</th><td>Chính hãng</td></tr>\n                <tr><th>Bảo hành</th><td>12 tháng</td></tr>\n                <tr><th>Tình trạng</th><td>Mới 100%</td></tr>\n            </table>', 1, '2026-04-16 02:47:34', '2026-04-16 02:47:34'),
(33, 11, 12, 'Chuột không dây Logitech M331', 'chuot-khong-day-logitech-m331', 'https://loremflickr.com/600/600/mouse,logitech?lock=444', 'Sản phẩm Chuột không dây Logitech M331 chính hãng, hiệu năng đỉnh cao, thiết kế sang trọng phù hợp mọi nhu cầu.', '<h3>Giới thiệu sản phẩm</h3><p>Chuột không dây Logitech M331 là một trong những sản phẩm hàng đầu trong phân khúc, mang lại trải nghiệm người dùng tuyệt vời với độ bền cao và hiệu suất ổn định.</p>', '<table class=\'table table-bordered\'>\n                <tr><th>Thương hiệu</th><td>Chính hãng</td></tr>\n                <tr><th>Bảo hành</th><td>12 tháng</td></tr>\n                <tr><th>Tình trạng</th><td>Mới 100%</td></tr>\n            </table>', 1, '2026-04-16 02:47:34', '2026-04-16 02:47:34'),
(34, 11, 5, 'Balo Laptop Chống nước Mark Ryden', 'balo-laptop-chong-nuoc-mark-ryden', 'https://loremflickr.com/600/600/laptop,bag?lock=115', 'Sản phẩm Balo Laptop Chống nước Mark Ryden chính hãng, hiệu năng đỉnh cao, thiết kế sang trọng phù hợp mọi nhu cầu.', '<h3>Giới thiệu sản phẩm</h3><p>Balo Laptop Chống nước Mark Ryden là một trong những sản phẩm hàng đầu trong phân khúc, mang lại trải nghiệm người dùng tuyệt vời với độ bền cao và hiệu suất ổn định.</p>', '<table class=\'table table-bordered\'>\n                <tr><th>Thương hiệu</th><td>Chính hãng</td></tr>\n                <tr><th>Bảo hành</th><td>12 tháng</td></tr>\n                <tr><th>Tình trạng</th><td>Mới 100%</td></tr>\n            </table>', 1, '2026-04-16 02:47:34', '2026-04-16 02:47:34'),
(35, 11, 13, 'Đế tản nhiệt Laptop Cooling Pad', 'de-tan-nhiet-laptop-cooling-pad', 'https://loremflickr.com/600/600/laptop,cooling?lock=213', 'Sản phẩm Đế tản nhiệt Laptop Cooling Pad chính hãng, hiệu năng đỉnh cao, thiết kế sang trọng phù hợp mọi nhu cầu.', '<h3>Giới thiệu sản phẩm</h3><p>Đế tản nhiệt Laptop Cooling Pad là một trong những sản phẩm hàng đầu trong phân khúc, mang lại trải nghiệm người dùng tuyệt vời với độ bền cao và hiệu suất ổn định.</p>', '<table class=\'table table-bordered\'>\n                <tr><th>Thương hiệu</th><td>Chính hãng</td></tr>\n                <tr><th>Bảo hành</th><td>12 tháng</td></tr>\n                <tr><th>Tình trạng</th><td>Mới 100%</td></tr>\n            </table>', 1, '2026-04-16 02:47:34', '2026-04-16 02:47:34');

-- --------------------------------------------------------

--
-- Table structure for table `product_attribute_values`
--

CREATE TABLE `product_attribute_values` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `product_id` bigint(20) UNSIGNED NOT NULL,
  `attribute_value_id` bigint(20) UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `product_attribute_values`
--

INSERT INTO `product_attribute_values` (`id`, `product_id`, `attribute_value_id`, `created_at`, `updated_at`) VALUES
(1, 1, 1, NULL, NULL),
(2, 1, 5, NULL, NULL),
(3, 1, 7, NULL, NULL),
(4, 1, 10, NULL, NULL),
(5, 5, 2, NULL, NULL),
(6, 5, 5, NULL, NULL),
(7, 5, 9, NULL, NULL),
(8, 5, 11, NULL, NULL),
(9, 7, 2, NULL, NULL),
(10, 7, 4, NULL, NULL),
(11, 7, 8, NULL, NULL),
(12, 7, 10, NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `product_images`
--

CREATE TABLE `product_images` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `product_id` bigint(20) UNSIGNED NOT NULL,
  `image_path` varchar(255) NOT NULL,
  `position` int(11) NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `product_images`
--

INSERT INTO `product_images` (`id`, `product_id`, `image_path`, `position`, `created_at`, `updated_at`) VALUES
(4, 2, 'https://loremflickr.com/800/800/laptop,gaming,msi,raider,side?lock=1075', 1, '2026-04-16 02:47:33', '2026-04-16 02:47:33'),
(5, 2, 'https://loremflickr.com/800/800/laptop,gaming,msi,raider,side?lock=1018', 2, '2026-04-16 02:47:33', '2026-04-16 02:47:33'),
(6, 2, 'https://loremflickr.com/800/800/laptop,gaming,msi,raider,side?lock=1030', 3, '2026-04-16 02:47:33', '2026-04-16 02:47:33'),
(7, 3, 'https://loremflickr.com/800/800/laptop,gaming,acer,predator,side?lock=1028', 1, '2026-04-16 02:47:33', '2026-04-16 02:47:33'),
(8, 3, 'https://loremflickr.com/800/800/laptop,gaming,acer,predator,side?lock=1056', 2, '2026-04-16 02:47:33', '2026-04-16 02:47:33'),
(9, 3, 'https://loremflickr.com/800/800/laptop,gaming,acer,predator,side?lock=1039', 3, '2026-04-16 02:47:33', '2026-04-16 02:47:33'),
(10, 4, 'https://loremflickr.com/800/800/laptop,gaming,lenovo,legion,side?lock=1031', 1, '2026-04-16 02:47:33', '2026-04-16 02:47:33'),
(11, 4, 'https://loremflickr.com/800/800/laptop,gaming,lenovo,legion,side?lock=1016', 2, '2026-04-16 02:47:33', '2026-04-16 02:47:33'),
(12, 4, 'https://loremflickr.com/800/800/laptop,gaming,lenovo,legion,side?lock=1072', 3, '2026-04-16 02:47:33', '2026-04-16 02:47:33'),
(13, 5, 'https://loremflickr.com/800/800/laptop,gaming,hp,omen,side?lock=1071', 1, '2026-04-16 02:47:33', '2026-04-16 02:47:33'),
(14, 5, 'https://loremflickr.com/800/800/laptop,gaming,hp,omen,side?lock=1056', 2, '2026-04-16 02:47:33', '2026-04-16 02:47:33'),
(15, 5, 'https://loremflickr.com/800/800/laptop,gaming,hp,omen,side?lock=1032', 3, '2026-04-16 02:47:33', '2026-04-16 02:47:33'),
(16, 6, 'https://loremflickr.com/800/800/laptop,gaming,razer,blade,side?lock=1011', 1, '2026-04-16 02:47:33', '2026-04-16 02:47:33'),
(17, 6, 'https://loremflickr.com/800/800/laptop,gaming,razer,blade,side?lock=1040', 2, '2026-04-16 02:47:33', '2026-04-16 02:47:33'),
(18, 6, 'https://loremflickr.com/800/800/laptop,gaming,razer,blade,side?lock=1016', 3, '2026-04-16 02:47:33', '2026-04-16 02:47:33'),
(19, 7, 'https://loremflickr.com/800/800/laptop,gaming,alienware,side?lock=1011', 1, '2026-04-16 02:47:33', '2026-04-16 02:47:33'),
(20, 7, 'https://loremflickr.com/800/800/laptop,gaming,alienware,side?lock=1031', 2, '2026-04-16 02:47:33', '2026-04-16 02:47:33'),
(21, 7, 'https://loremflickr.com/800/800/laptop,gaming,alienware,side?lock=1092', 3, '2026-04-16 02:47:33', '2026-04-16 02:47:33'),
(22, 8, 'https://loremflickr.com/800/800/laptop,office,dell,inspiron,side?lock=1002', 1, '2026-04-16 02:47:33', '2026-04-16 02:47:33'),
(23, 8, 'https://loremflickr.com/800/800/laptop,office,dell,inspiron,side?lock=1006', 2, '2026-04-16 02:47:33', '2026-04-16 02:47:33'),
(24, 8, 'https://loremflickr.com/800/800/laptop,office,dell,inspiron,side?lock=1026', 3, '2026-04-16 02:47:33', '2026-04-16 02:47:33'),
(25, 9, 'https://loremflickr.com/800/800/laptop,office,hp,pavilion,side?lock=1063', 1, '2026-04-16 02:47:33', '2026-04-16 02:47:33'),
(26, 9, 'https://loremflickr.com/800/800/laptop,office,hp,pavilion,side?lock=1021', 2, '2026-04-16 02:47:33', '2026-04-16 02:47:33'),
(27, 9, 'https://loremflickr.com/800/800/laptop,office,hp,pavilion,side?lock=1013', 3, '2026-04-16 02:47:33', '2026-04-16 02:47:33'),
(28, 10, 'https://loremflickr.com/800/800/laptop,office,asus,vivobook,side?lock=1040', 1, '2026-04-16 02:47:33', '2026-04-16 02:47:33'),
(29, 10, 'https://loremflickr.com/800/800/laptop,office,asus,vivobook,side?lock=1047', 2, '2026-04-16 02:47:33', '2026-04-16 02:47:33'),
(30, 10, 'https://loremflickr.com/800/800/laptop,office,asus,vivobook,side?lock=1081', 3, '2026-04-16 02:47:33', '2026-04-16 02:47:33'),
(31, 11, 'https://loremflickr.com/800/800/laptop,office,lenovo,ideapad,side?lock=1101', 1, '2026-04-16 02:47:33', '2026-04-16 02:47:33'),
(32, 11, 'https://loremflickr.com/800/800/laptop,office,lenovo,ideapad,side?lock=1041', 2, '2026-04-16 02:47:33', '2026-04-16 02:47:33'),
(33, 11, 'https://loremflickr.com/800/800/laptop,office,lenovo,ideapad,side?lock=1100', 3, '2026-04-16 02:47:33', '2026-04-16 02:47:33'),
(34, 12, 'https://loremflickr.com/800/800/laptop,office,acer,swift,side?lock=1079', 1, '2026-04-16 02:47:33', '2026-04-16 02:47:33'),
(35, 12, 'https://loremflickr.com/800/800/laptop,office,acer,swift,side?lock=1049', 2, '2026-04-16 02:47:33', '2026-04-16 02:47:33'),
(36, 12, 'https://loremflickr.com/800/800/laptop,office,acer,swift,side?lock=1022', 3, '2026-04-16 02:47:33', '2026-04-16 02:47:33'),
(37, 13, 'https://loremflickr.com/800/800/macbook,air,silver,side?lock=1060', 1, '2026-04-16 02:47:33', '2026-04-16 02:47:33'),
(38, 13, 'https://loremflickr.com/800/800/macbook,air,silver,side?lock=1031', 2, '2026-04-16 02:47:33', '2026-04-16 02:47:33'),
(39, 13, 'https://loremflickr.com/800/800/macbook,air,silver,side?lock=1097', 3, '2026-04-16 02:47:33', '2026-04-16 02:47:33'),
(40, 14, 'https://loremflickr.com/800/800/macbook,pro,spacegrey,side?lock=1051', 1, '2026-04-16 02:47:33', '2026-04-16 02:47:33'),
(41, 14, 'https://loremflickr.com/800/800/macbook,pro,spacegrey,side?lock=1080', 2, '2026-04-16 02:47:33', '2026-04-16 02:47:33'),
(42, 14, 'https://loremflickr.com/800/800/macbook,pro,spacegrey,side?lock=1052', 3, '2026-04-16 02:47:33', '2026-04-16 02:47:33'),
(43, 15, 'https://loremflickr.com/800/800/macbook,air,15,side?lock=1031', 1, '2026-04-16 02:47:33', '2026-04-16 02:47:33'),
(44, 15, 'https://loremflickr.com/800/800/macbook,air,15,side?lock=1056', 2, '2026-04-16 02:47:33', '2026-04-16 02:47:33'),
(45, 15, 'https://loremflickr.com/800/800/macbook,air,15,side?lock=1004', 3, '2026-04-16 02:47:33', '2026-04-16 02:47:33'),
(46, 16, 'https://loremflickr.com/800/800/macbook,pro,16,side?lock=1027', 1, '2026-04-16 02:47:33', '2026-04-16 02:47:33'),
(47, 16, 'https://loremflickr.com/800/800/macbook,pro,16,side?lock=1070', 2, '2026-04-16 02:47:33', '2026-04-16 02:47:33'),
(48, 16, 'https://loremflickr.com/800/800/macbook,pro,16,side?lock=1076', 3, '2026-04-16 02:47:33', '2026-04-16 02:47:33'),
(49, 17, 'https://loremflickr.com/800/800/laptop,workstation,precision,side?lock=1060', 1, '2026-04-16 02:47:33', '2026-04-16 02:47:33'),
(50, 17, 'https://loremflickr.com/800/800/laptop,workstation,precision,side?lock=1033', 2, '2026-04-16 02:47:33', '2026-04-16 02:47:33'),
(51, 17, 'https://loremflickr.com/800/800/laptop,workstation,precision,side?lock=1057', 3, '2026-04-16 02:47:33', '2026-04-16 02:47:33'),
(52, 18, 'https://loremflickr.com/800/800/laptop,workstation,zbook,side?lock=1097', 1, '2026-04-16 02:47:33', '2026-04-16 02:47:33'),
(53, 18, 'https://loremflickr.com/800/800/laptop,workstation,zbook,side?lock=1053', 2, '2026-04-16 02:47:33', '2026-04-16 02:47:33'),
(54, 18, 'https://loremflickr.com/800/800/laptop,workstation,zbook,side?lock=1012', 3, '2026-04-16 02:47:33', '2026-04-16 02:47:33'),
(55, 19, 'https://loremflickr.com/800/800/laptop,workstation,thinkpad,side?lock=1003', 1, '2026-04-16 02:47:33', '2026-04-16 02:47:33'),
(56, 19, 'https://loremflickr.com/800/800/laptop,workstation,thinkpad,side?lock=1006', 2, '2026-04-16 02:47:33', '2026-04-16 02:47:33'),
(57, 19, 'https://loremflickr.com/800/800/laptop,workstation,thinkpad,side?lock=1055', 3, '2026-04-16 02:47:33', '2026-04-16 02:47:33'),
(58, 20, 'https://loremflickr.com/800/800/laptop,student,aspire,side?lock=1029', 1, '2026-04-16 02:47:33', '2026-04-16 02:47:33'),
(59, 20, 'https://loremflickr.com/800/800/laptop,student,aspire,side?lock=1018', 2, '2026-04-16 02:47:33', '2026-04-16 02:47:33'),
(60, 20, 'https://loremflickr.com/800/800/laptop,student,aspire,side?lock=1024', 3, '2026-04-16 02:47:33', '2026-04-16 02:47:33'),
(61, 21, 'https://loremflickr.com/800/800/laptop,student,vivobook,side?lock=1007', 1, '2026-04-16 02:47:33', '2026-04-16 02:47:33'),
(62, 21, 'https://loremflickr.com/800/800/laptop,student,vivobook,side?lock=1015', 2, '2026-04-16 02:47:33', '2026-04-16 02:47:33'),
(63, 21, 'https://loremflickr.com/800/800/laptop,student,vivobook,side?lock=1025', 3, '2026-04-16 02:47:33', '2026-04-16 02:47:33'),
(64, 22, 'https://loremflickr.com/800/800/laptop,student,hp245,side?lock=1098', 1, '2026-04-16 02:47:33', '2026-04-16 02:47:33'),
(65, 22, 'https://loremflickr.com/800/800/laptop,student,hp245,side?lock=1070', 2, '2026-04-16 02:47:33', '2026-04-16 02:47:33'),
(66, 22, 'https://loremflickr.com/800/800/laptop,student,hp245,side?lock=1064', 3, '2026-04-16 02:47:33', '2026-04-16 02:47:33'),
(67, 23, 'https://loremflickr.com/800/800/laptop,student,lenovov15,side?lock=1037', 1, '2026-04-16 02:47:33', '2026-04-16 02:47:33'),
(68, 23, 'https://loremflickr.com/800/800/laptop,student,lenovov15,side?lock=1024', 2, '2026-04-16 02:47:33', '2026-04-16 02:47:33'),
(69, 23, 'https://loremflickr.com/800/800/laptop,student,lenovov15,side?lock=1041', 3, '2026-04-16 02:47:33', '2026-04-16 02:47:33'),
(70, 24, 'https://loremflickr.com/800/800/laptop,graphic,proart,side?lock=1062', 1, '2026-04-16 02:47:33', '2026-04-16 02:47:33'),
(71, 24, 'https://loremflickr.com/800/800/laptop,graphic,proart,side?lock=1048', 2, '2026-04-16 02:47:33', '2026-04-16 02:47:33'),
(72, 24, 'https://loremflickr.com/800/800/laptop,graphic,proart,side?lock=1018', 3, '2026-04-16 02:47:33', '2026-04-16 02:47:33'),
(73, 25, 'https://loremflickr.com/800/800/laptop,graphic,creator,side?lock=1062', 1, '2026-04-16 02:47:33', '2026-04-16 02:47:33'),
(74, 25, 'https://loremflickr.com/800/800/laptop,graphic,creator,side?lock=1033', 2, '2026-04-16 02:47:33', '2026-04-16 02:47:33'),
(75, 25, 'https://loremflickr.com/800/800/laptop,graphic,creator,side?lock=1036', 3, '2026-04-16 02:47:33', '2026-04-16 02:47:33'),
(76, 26, 'https://loremflickr.com/800/800/laptop,graphic,aero,side?lock=1099', 1, '2026-04-16 02:47:33', '2026-04-16 02:47:33'),
(77, 26, 'https://loremflickr.com/800/800/laptop,graphic,aero,side?lock=1049', 2, '2026-04-16 02:47:33', '2026-04-16 02:47:33'),
(78, 26, 'https://loremflickr.com/800/800/laptop,graphic,aero,side?lock=1027', 3, '2026-04-16 02:47:33', '2026-04-16 02:47:33'),
(79, 27, 'https://loremflickr.com/800/800/laptop,used,latitude,side?lock=1087', 1, '2026-04-16 02:47:33', '2026-04-16 02:47:33'),
(80, 27, 'https://loremflickr.com/800/800/laptop,used,latitude,side?lock=1055', 2, '2026-04-16 02:47:33', '2026-04-16 02:47:33'),
(81, 27, 'https://loremflickr.com/800/800/laptop,used,latitude,side?lock=1033', 3, '2026-04-16 02:47:33', '2026-04-16 02:47:33'),
(82, 28, 'https://loremflickr.com/800/800/laptop,used,thinkpad,side?lock=1020', 1, '2026-04-16 02:47:33', '2026-04-16 02:47:33'),
(83, 28, 'https://loremflickr.com/800/800/laptop,used,thinkpad,side?lock=1004', 2, '2026-04-16 02:47:33', '2026-04-16 02:47:33'),
(84, 28, 'https://loremflickr.com/800/800/laptop,used,thinkpad,side?lock=1095', 3, '2026-04-16 02:47:33', '2026-04-16 02:47:33'),
(85, 29, 'https://loremflickr.com/800/800/laptop,used,elitebook,side?lock=1014', 1, '2026-04-16 02:47:33', '2026-04-16 02:47:33'),
(86, 29, 'https://loremflickr.com/800/800/laptop,used,elitebook,side?lock=1027', 2, '2026-04-16 02:47:33', '2026-04-16 02:47:33'),
(87, 29, 'https://loremflickr.com/800/800/laptop,used,elitebook,side?lock=1089', 3, '2026-04-16 02:47:33', '2026-04-16 02:47:33'),
(88, 30, 'https://loremflickr.com/800/800/laptop,battery,side?lock=1056', 1, '2026-04-16 02:47:34', '2026-04-16 02:47:34'),
(89, 30, 'https://loremflickr.com/800/800/laptop,battery,side?lock=1087', 2, '2026-04-16 02:47:34', '2026-04-16 02:47:34'),
(90, 30, 'https://loremflickr.com/800/800/laptop,battery,side?lock=1008', 3, '2026-04-16 02:47:34', '2026-04-16 02:47:34'),
(91, 31, 'https://loremflickr.com/800/800/laptop,adapter,side?lock=1098', 1, '2026-04-16 02:47:34', '2026-04-16 02:47:34'),
(92, 31, 'https://loremflickr.com/800/800/laptop,adapter,side?lock=1070', 2, '2026-04-16 02:47:34', '2026-04-16 02:47:34'),
(93, 31, 'https://loremflickr.com/800/800/laptop,adapter,side?lock=1071', 3, '2026-04-16 02:47:34', '2026-04-16 02:47:34'),
(94, 32, 'https://loremflickr.com/800/800/laptop,keyboard,side?lock=1082', 1, '2026-04-16 02:47:34', '2026-04-16 02:47:34'),
(95, 32, 'https://loremflickr.com/800/800/laptop,keyboard,side?lock=1074', 2, '2026-04-16 02:47:34', '2026-04-16 02:47:34'),
(96, 32, 'https://loremflickr.com/800/800/laptop,keyboard,side?lock=1050', 3, '2026-04-16 02:47:34', '2026-04-16 02:47:34'),
(97, 33, 'https://loremflickr.com/800/800/mouse,logitech,side?lock=1010', 1, '2026-04-16 02:47:34', '2026-04-16 02:47:34'),
(98, 33, 'https://loremflickr.com/800/800/mouse,logitech,side?lock=1093', 2, '2026-04-16 02:47:34', '2026-04-16 02:47:34'),
(99, 33, 'https://loremflickr.com/800/800/mouse,logitech,side?lock=1013', 3, '2026-04-16 02:47:34', '2026-04-16 02:47:34'),
(100, 34, 'https://loremflickr.com/800/800/laptop,bag,side?lock=1011', 1, '2026-04-16 02:47:34', '2026-04-16 02:47:34'),
(101, 34, 'https://loremflickr.com/800/800/laptop,bag,side?lock=1093', 2, '2026-04-16 02:47:34', '2026-04-16 02:47:34'),
(102, 34, 'https://loremflickr.com/800/800/laptop,bag,side?lock=1075', 3, '2026-04-16 02:47:34', '2026-04-16 02:47:34'),
(103, 35, 'https://loremflickr.com/800/800/laptop,cooling,side?lock=1062', 1, '2026-04-16 02:47:34', '2026-04-16 02:47:34'),
(104, 35, 'https://loremflickr.com/800/800/laptop,cooling,side?lock=1021', 2, '2026-04-16 02:47:34', '2026-04-16 02:47:34'),
(105, 35, 'https://loremflickr.com/800/800/laptop,cooling,side?lock=1075', 3, '2026-04-16 02:47:34', '2026-04-16 02:47:34'),
(106, 1, 'uploads/products/gallery/1/1776421426_2gUqAuNEW3.png', 0, '2026-04-17 03:23:46', '2026-04-17 03:23:46'),
(107, 1, 'uploads/products/gallery/1/1776421426_QH2otYA8zo.png', 0, '2026-04-17 03:23:46', '2026-04-17 03:23:46'),
(108, 1, 'uploads/products/gallery/1/1776421426_wsxTVJ11bb.png', 0, '2026-04-17 03:23:46', '2026-04-17 03:23:46');

-- --------------------------------------------------------

--
-- Table structure for table `product_variants`
--

CREATE TABLE `product_variants` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `product_id` bigint(20) UNSIGNED NOT NULL,
  `sku` varchar(255) NOT NULL,
  `purchase_price` decimal(15,2) NOT NULL DEFAULT 0.00,
  `price` decimal(15,2) NOT NULL,
  `sale_price` decimal(15,2) DEFAULT NULL,
  `stock` int(11) NOT NULL DEFAULT 0,
  `variant_image` varchar(255) DEFAULT NULL,
  `specifications` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `product_variants`
--

INSERT INTO `product_variants` (`id`, `product_id`, `sku`, `purchase_price`, `price`, `sale_price`, `stock`, `variant_image`, `specifications`, `created_at`, `updated_at`) VALUES
(1, 1, 'ASUS-SC41UXLG', 39100000.00, 46000000.00, NULL, 26, 'uploads/products/variants/1/1776421326_2w5EX6iUE4.png', 'Cấu hình tùy chọn: 13.3 inch', '2026-04-16 02:47:33', '2026-04-17 03:22:06'),
(2, 1, 'ASUS-X9HLPOYA', 33150000.00, 39000000.00, 35880000.00, 12, 'uploads/products/variants/1/1776421341_K7IApGf5Ov.png', 'Cấu hình tùy chọn: 14 inch', '2026-04-16 02:47:33', '2026-04-17 03:22:21'),
(3, 2, 'MSI-R-VRNE47GB', 25500000.00, 30000000.00, NULL, 14, 'https://loremflickr.com/600/600/laptop,gaming,msi,raider,laptop?lock=2009', 'Cấu hình tùy chọn: Intel Core i7', '2026-04-16 02:47:33', '2026-04-16 02:47:33'),
(4, 2, 'MSI-R-QTOP4DCG', 42500000.00, 50000000.00, NULL, 81, 'https://loremflickr.com/600/600/laptop,gaming,msi,raider,laptop?lock=2088', 'Cấu hình tùy chọn: Apple M3 Chip', '2026-04-16 02:47:33', '2026-04-16 02:47:33'),
(5, 3, 'ACER-DEW0QQHM', 44200000.00, 52000000.00, NULL, 84, 'https://loremflickr.com/600/600/laptop,gaming,acer,predator,laptop?lock=2039', 'Cấu hình tùy chọn: 16GB', '2026-04-16 02:47:33', '2026-04-16 02:47:33'),
(6, 3, 'ACER-GNQYJC4I', 28050000.00, 33000000.00, NULL, 80, 'https://loremflickr.com/600/600/laptop,gaming,acer,predator,laptop?lock=2045', 'Cấu hình tùy chọn: 32GB', '2026-04-16 02:47:33', '2026-04-16 02:47:33'),
(7, 4, 'LENOV-LZCWGQLJ', 33150000.00, 39000000.00, NULL, 92, 'https://loremflickr.com/600/600/laptop,gaming,lenovo,legion,laptop?lock=2043', 'Cấu hình tùy chọn: 8GB', '2026-04-16 02:47:33', '2026-04-16 02:47:33'),
(8, 4, 'LENOV-EFXNWFVE', 41650000.00, 49000000.00, NULL, 60, 'https://loremflickr.com/600/600/laptop,gaming,lenovo,legion,laptop?lock=2080', 'Cấu hình tùy chọn: 32GB', '2026-04-16 02:47:33', '2026-04-16 02:47:33'),
(9, 5, 'HP-OM-YGRDCE7F', 36550000.00, 43000000.00, NULL, 54, 'https://loremflickr.com/600/600/laptop,gaming,hp,omen,laptop?lock=2003', 'Cấu hình tùy chọn: 13.3 inch', '2026-04-16 02:47:33', '2026-04-16 02:47:33'),
(10, 5, 'HP-OM-QQ6SIFNK', 26350000.00, 31000000.00, NULL, 90, 'https://loremflickr.com/600/600/laptop,gaming,hp,omen,laptop?lock=2039', 'Cấu hình tùy chọn: 16 inch', '2026-04-16 02:47:33', '2026-04-16 02:47:33'),
(11, 6, 'RAZER-YWYLTEOB', 51850000.00, 61000000.00, NULL, 98, 'https://loremflickr.com/600/600/laptop,gaming,razer,blade,laptop?lock=2020', 'Cấu hình tùy chọn: 8GB', '2026-04-16 02:47:33', '2026-04-16 02:47:33'),
(12, 6, 'RAZER-VOFORHBV', 34850000.00, 41000000.00, NULL, 28, 'https://loremflickr.com/600/600/laptop,gaming,razer,blade,laptop?lock=2091', 'Cấu hình tùy chọn: 16GB', '2026-04-16 02:47:33', '2026-04-16 02:47:33'),
(13, 7, 'DELL-ZF5WZB4P', 28900000.00, 34000000.00, NULL, 73, 'https://loremflickr.com/600/600/laptop,gaming,alienware,laptop?lock=2069', 'Cấu hình tùy chọn: 8GB', '2026-04-16 02:47:33', '2026-04-16 02:47:33'),
(14, 7, 'DELL-MRGAN2EL', 19550000.00, 23000000.00, 21160000.00, 26, 'https://loremflickr.com/600/600/laptop,gaming,alienware,laptop?lock=2060', 'Cấu hình tùy chọn: 16GB', '2026-04-16 02:47:33', '2026-04-16 02:47:33'),
(15, 8, 'DELL-OOAALYRY', 32300000.00, 38000000.00, NULL, 18, 'https://loremflickr.com/600/600/laptop,office,dell,inspiron,laptop?lock=2019', 'Cấu hình tùy chọn: Intel Core i7', '2026-04-16 02:47:33', '2026-04-16 02:47:33'),
(16, 8, 'DELL-SJDUWA4E', 51000000.00, 60000000.00, 55200000.00, 77, 'https://loremflickr.com/600/600/laptop,office,dell,inspiron,laptop?lock=2048', 'Cấu hình tùy chọn: Apple M3 Chip', '2026-04-16 02:47:33', '2026-04-16 02:47:33'),
(17, 9, 'HP-PA-XJ9EJSMS', 22950000.00, 27000000.00, NULL, 33, 'https://loremflickr.com/600/600/laptop,office,hp,pavilion,laptop?lock=2069', 'Cấu hình tùy chọn: 256GB SSD', '2026-04-16 02:47:33', '2026-04-16 02:47:33'),
(18, 9, 'HP-PA-SHCPHW96', 14450000.00, 17000000.00, NULL, 75, 'https://loremflickr.com/600/600/laptop,office,hp,pavilion,laptop?lock=2019', 'Cấu hình tùy chọn: 1TB SSD', '2026-04-16 02:47:33', '2026-04-16 02:47:33'),
(19, 10, 'ASUS-YYAPFMXK', 14450000.00, 17000000.00, 15640000.00, 25, 'https://loremflickr.com/600/600/laptop,office,asus,vivobook,laptop?lock=2021', 'Cấu hình tùy chọn: 512GB SSD', '2026-04-16 02:47:33', '2026-04-16 02:47:33'),
(20, 10, 'ASUS-IFWCHXO9', 31450000.00, 37000000.00, NULL, 39, 'https://loremflickr.com/600/600/laptop,office,asus,vivobook,laptop?lock=2059', 'Cấu hình tùy chọn: 1TB SSD', '2026-04-16 02:47:33', '2026-04-16 02:47:33'),
(21, 11, 'LENOV-8V89QBJZ', 28050000.00, 33000000.00, 30360000.00, 51, 'https://loremflickr.com/600/600/laptop,office,lenovo,ideapad,laptop?lock=2049', 'Cấu hình tùy chọn: 512GB SSD', '2026-04-16 02:47:33', '2026-04-16 02:47:33'),
(22, 11, 'LENOV-DQGJUEWH', 13600000.00, 16000000.00, 14720000.00, 87, 'https://loremflickr.com/600/600/laptop,office,lenovo,ideapad,laptop?lock=2011', 'Cấu hình tùy chọn: 1TB SSD', '2026-04-16 02:47:33', '2026-04-16 02:47:33'),
(23, 12, 'ACER-TNVMVEX0', 22100000.00, 26000000.00, NULL, 93, 'https://loremflickr.com/600/600/laptop,office,acer,swift,laptop?lock=2052', 'Cấu hình tùy chọn: 8GB', '2026-04-16 02:47:33', '2026-04-16 02:47:33'),
(24, 12, 'ACER-QVVIHVWF', 42500000.00, 50000000.00, NULL, 26, 'https://loremflickr.com/600/600/laptop,office,acer,swift,laptop?lock=2028', 'Cấu hình tùy chọn: 16GB', '2026-04-16 02:47:33', '2026-04-16 02:47:33'),
(25, 13, 'MACBO-FZR86KGD', 22100000.00, 26000000.00, NULL, 37, 'https://loremflickr.com/600/600/macbook,air,silver,laptop?lock=2032', 'Cấu hình tùy chọn: 256GB SSD', '2026-04-16 02:47:33', '2026-04-16 02:47:33'),
(26, 13, 'MACBO-JUAJ48NB', 40800000.00, 48000000.00, NULL, 85, 'https://loremflickr.com/600/600/macbook,air,silver,laptop?lock=2008', 'Cấu hình tùy chọn: 1TB SSD', '2026-04-16 02:47:33', '2026-04-16 02:47:33'),
(27, 14, 'MACBO-0MRRXQ6F', 39100000.00, 46000000.00, NULL, 84, 'https://loremflickr.com/600/600/macbook,pro,spacegrey,laptop?lock=2083', 'Cấu hình tùy chọn: 13.3 inch', '2026-04-16 02:47:33', '2026-04-16 02:47:33'),
(28, 14, 'MACBO-BNX8YEST', 32300000.00, 38000000.00, NULL, 90, 'https://loremflickr.com/600/600/macbook,pro,spacegrey,laptop?lock=2092', 'Cấu hình tùy chọn: 14 inch', '2026-04-16 02:47:33', '2026-04-16 02:47:33'),
(29, 15, 'MACBO-DNIEQKUQ', 48450000.00, 57000000.00, 52440000.00, 81, 'https://loremflickr.com/600/600/macbook,air,15,laptop?lock=2081', 'Cấu hình tùy chọn: 256GB SSD', '2026-04-16 02:47:33', '2026-04-16 02:47:33'),
(30, 15, 'MACBO-LFPKTYVU', 43350000.00, 51000000.00, 46920000.00, 42, 'https://loremflickr.com/600/600/macbook,air,15,laptop?lock=2066', 'Cấu hình tùy chọn: 512GB SSD', '2026-04-16 02:47:33', '2026-04-16 02:47:33'),
(31, 16, 'MACBO-XD29J97N', 54400000.00, 64000000.00, NULL, 32, 'https://loremflickr.com/600/600/macbook,pro,16,laptop?lock=2099', 'Cấu hình tùy chọn: 8GB', '2026-04-16 02:47:33', '2026-04-16 02:47:33'),
(32, 16, 'MACBO-IRW1LRXK', 34000000.00, 40000000.00, NULL, 39, 'https://loremflickr.com/600/600/macbook,pro,16,laptop?lock=2020', 'Cấu hình tùy chọn: 32GB', '2026-04-16 02:47:33', '2026-04-16 02:47:33'),
(33, 17, 'DELL-A8CZZYTC', 20400000.00, 24000000.00, NULL, 56, 'https://loremflickr.com/600/600/laptop,workstation,precision,laptop?lock=2049', 'Cấu hình tùy chọn: 13.3 inch', '2026-04-16 02:47:33', '2026-04-16 02:47:33'),
(34, 17, 'DELL-GSLJ0ECP', 15300000.00, 18000000.00, NULL, 68, 'https://loremflickr.com/600/600/laptop,workstation,precision,laptop?lock=2017', 'Cấu hình tùy chọn: 14 inch', '2026-04-16 02:47:33', '2026-04-16 02:47:33'),
(35, 18, 'HP-ZB-2X6Y0FP3', 17000000.00, 20000000.00, NULL, 69, 'https://loremflickr.com/600/600/laptop,workstation,zbook,laptop?lock=2096', 'Cấu hình tùy chọn: 8GB', '2026-04-16 02:47:33', '2026-04-16 02:47:33'),
(36, 18, 'HP-ZB-VZDHKLH6', 26350000.00, 31000000.00, 28520000.00, 62, 'https://loremflickr.com/600/600/laptop,workstation,zbook,laptop?lock=2016', 'Cấu hình tùy chọn: 32GB', '2026-04-16 02:47:33', '2026-04-16 02:47:33'),
(37, 19, 'LENOV-IXG4ZG1C', 30600000.00, 36000000.00, 33120000.00, 38, 'https://loremflickr.com/600/600/laptop,workstation,thinkpad,laptop?lock=2089', 'Cấu hình tùy chọn: 8GB', '2026-04-16 02:47:33', '2026-04-16 02:47:33'),
(38, 19, 'LENOV-E1HN3CTV', 50150000.00, 59000000.00, NULL, 41, 'https://loremflickr.com/600/600/laptop,workstation,thinkpad,laptop?lock=2039', 'Cấu hình tùy chọn: 32GB', '2026-04-16 02:47:33', '2026-04-16 02:47:33'),
(39, 20, 'ACER-YC1OW7YE', 29750000.00, 35000000.00, 32200000.00, 40, 'https://loremflickr.com/600/600/laptop,student,aspire,laptop?lock=2022', 'Cấu hình tùy chọn: 13.3 inch', '2026-04-16 02:47:33', '2026-04-16 02:47:33'),
(40, 20, 'ACER-AFD7KJEF', 45900000.00, 54000000.00, 49680000.00, 15, 'https://loremflickr.com/600/600/laptop,student,aspire,laptop?lock=2079', 'Cấu hình tùy chọn: 16 inch', '2026-04-16 02:47:33', '2026-04-16 02:47:33'),
(41, 21, 'ASUS-QRWDU2JS', 25500000.00, 30000000.00, NULL, 46, 'https://loremflickr.com/600/600/laptop,student,vivobook,laptop?lock=2063', 'Cấu hình tùy chọn: 256GB SSD', '2026-04-16 02:47:33', '2026-04-16 02:47:33'),
(42, 21, 'ASUS-MJJQMO7N', 37400000.00, 44000000.00, NULL, 70, 'https://loremflickr.com/600/600/laptop,student,vivobook,laptop?lock=2028', 'Cấu hình tùy chọn: 512GB SSD', '2026-04-16 02:47:33', '2026-04-16 02:47:33'),
(43, 22, 'HP-24-DNLXDFYR', 21250000.00, 25000000.00, 23000000.00, 23, 'https://loremflickr.com/600/600/laptop,student,hp245,laptop?lock=2056', 'Cấu hình tùy chọn: Intel Core i5', '2026-04-16 02:47:33', '2026-04-16 02:47:33'),
(44, 22, 'HP-24-DGHYLRCE', 25500000.00, 30000000.00, 27600000.00, 45, 'https://loremflickr.com/600/600/laptop,student,hp245,laptop?lock=2091', 'Cấu hình tùy chọn: Apple M3 Chip', '2026-04-16 02:47:33', '2026-04-16 02:47:33'),
(45, 23, 'LENOV-YVOZMHUY', 19550000.00, 23000000.00, NULL, 65, 'https://loremflickr.com/600/600/laptop,student,lenovov15,laptop?lock=2040', 'Cấu hình tùy chọn: 14 inch', '2026-04-16 02:47:33', '2026-04-16 02:47:33'),
(46, 23, 'LENOV-JUABYYG8', 16150000.00, 19000000.00, NULL, 15, 'https://loremflickr.com/600/600/laptop,student,lenovov15,laptop?lock=2050', 'Cấu hình tùy chọn: 16 inch', '2026-04-16 02:47:33', '2026-04-16 02:47:33'),
(47, 24, 'ASUS-RA8G6KWW', 22950000.00, 27000000.00, 24840000.00, 25, 'https://loremflickr.com/600/600/laptop,graphic,proart,laptop?lock=2087', 'Cấu hình tùy chọn: 512GB SSD', '2026-04-16 02:47:33', '2026-04-16 02:47:33'),
(48, 24, 'ASUS-UMNVYP58', 35700000.00, 42000000.00, NULL, 96, 'https://loremflickr.com/600/600/laptop,graphic,proart,laptop?lock=2039', 'Cấu hình tùy chọn: 1TB SSD', '2026-04-16 02:47:33', '2026-04-16 02:47:33'),
(49, 25, 'MSI-C-C4I6HYFO', 47600000.00, 56000000.00, NULL, 55, 'https://loremflickr.com/600/600/laptop,graphic,creator,laptop?lock=2050', 'Cấu hình tùy chọn: 16GB', '2026-04-16 02:47:33', '2026-04-16 02:47:33'),
(50, 25, 'MSI-C-HJCJVZAJ', 16150000.00, 19000000.00, NULL, 30, 'https://loremflickr.com/600/600/laptop,graphic,creator,laptop?lock=2038', 'Cấu hình tùy chọn: 32GB', '2026-04-16 02:47:33', '2026-04-16 02:47:33'),
(51, 26, 'GIGAB-Y3XUUS29', 45900000.00, 54000000.00, NULL, 51, 'https://loremflickr.com/600/600/laptop,graphic,aero,laptop?lock=2095', 'Cấu hình tùy chọn: 16GB', '2026-04-16 02:47:33', '2026-04-16 02:47:33'),
(52, 26, 'GIGAB-5L4W3E7R', 12750000.00, 15000000.00, 13800000.00, 75, 'https://loremflickr.com/600/600/laptop,graphic,aero,laptop?lock=2078', 'Cấu hình tùy chọn: 32GB', '2026-04-16 02:47:33', '2026-04-16 02:47:33'),
(53, 27, 'DELL-JSHWWKF6', 32300000.00, 38000000.00, 34960000.00, 15, 'https://loremflickr.com/600/600/laptop,used,latitude,laptop?lock=2047', 'Cấu hình tùy chọn: 256GB SSD', '2026-04-16 02:47:33', '2026-04-16 02:51:22'),
(54, 27, 'DELL-ECNVIKGG', 44200000.00, 52000000.00, NULL, 70, 'https://loremflickr.com/600/600/laptop,used,latitude,laptop?lock=2024', 'Cấu hình tùy chọn: 512GB SSD', '2026-04-16 02:47:33', '2026-04-16 02:47:33'),
(55, 28, 'THINK-B7QYEOYL', 15300000.00, 18000000.00, NULL, 27, 'https://loremflickr.com/600/600/laptop,used,thinkpad,laptop?lock=2091', 'Cấu hình tùy chọn: 13.3 inch', '2026-04-16 02:47:33', '2026-04-16 02:47:33'),
(56, 28, 'THINK-LPWPWFIJ', 27200000.00, 32000000.00, NULL, 82, 'https://loremflickr.com/600/600/laptop,used,thinkpad,laptop?lock=2061', 'Cấu hình tùy chọn: 14 inch', '2026-04-16 02:47:33', '2026-04-16 02:47:33'),
(57, 29, 'HP-EL-BS8QEAOC', 39100000.00, 46000000.00, NULL, 67, 'https://loremflickr.com/600/600/laptop,used,elitebook,laptop?lock=2007', 'Cấu hình tùy chọn: 14 inch', '2026-04-16 02:47:33', '2026-04-16 02:47:33'),
(58, 29, 'HP-EL-K6NZRMFN', 33150000.00, 39000000.00, NULL, 93, 'https://loremflickr.com/600/600/laptop,used,elitebook,laptop?lock=2003', 'Cấu hình tùy chọn: 16 inch', '2026-04-16 02:47:33', '2026-04-16 02:47:33'),
(59, 30, 'PIN-L-RFPFSNPZ', 36550000.00, 43000000.00, NULL, 69, 'https://loremflickr.com/600/600/laptop,battery,laptop?lock=2033', 'Cấu hình tùy chọn: 256GB SSD', '2026-04-16 02:47:34', '2026-04-16 02:47:34'),
(60, 30, 'PIN-L-OSB6LFG4', 20400000.00, 24000000.00, NULL, 58, 'https://loremflickr.com/600/600/laptop,battery,laptop?lock=2027', 'Cấu hình tùy chọn: 1TB SSD', '2026-04-16 02:47:34', '2026-04-16 02:47:34'),
(61, 31, 'SAC-L-0WP6SUP9', 28900000.00, 34000000.00, 31280000.00, 32, 'uploads/products/variants/31/1776421231_4D59G0I1PF.png', 'Cấu hình tùy chọn: 8GB', '2026-04-16 02:47:34', '2026-04-17 03:20:31'),
(62, 31, 'SAC-L-FRUIFTRX', 22950000.00, 27000000.00, NULL, 95, 'uploads/products/variants/31/1776421247_IafeCbVxJR.png', 'Cấu hình tùy chọn: 16GB', '2026-04-16 02:47:34', '2026-04-17 03:20:47'),
(63, 32, 'BAN-P-MIYTVCIJ', 34000000.00, 40000000.00, NULL, 18, 'https://loremflickr.com/600/600/laptop,keyboard,laptop?lock=2097', 'Cấu hình tùy chọn: Intel Core i7', '2026-04-16 02:47:34', '2026-04-16 02:47:34'),
(64, 32, 'BAN-P-GISBBZOD', 28900000.00, 34000000.00, 31280000.00, 67, 'https://loremflickr.com/600/600/laptop,keyboard,laptop?lock=2037', 'Cấu hình tùy chọn: Apple M3 Chip', '2026-04-16 02:47:34', '2026-04-16 02:47:34'),
(65, 33, 'CHUOT-J9VZSZZN', 19550000.00, 23000000.00, NULL, 76, 'https://loremflickr.com/600/600/mouse,logitech,laptop?lock=2036', 'Cấu hình tùy chọn: 256GB SSD', '2026-04-16 02:47:34', '2026-04-16 02:47:34'),
(66, 33, 'CHUOT-CDA5YKFN', 31450000.00, 37000000.00, 34040000.00, 38, 'https://loremflickr.com/600/600/mouse,logitech,laptop?lock=2088', 'Cấu hình tùy chọn: 1TB SSD', '2026-04-16 02:47:34', '2026-04-16 02:47:34'),
(67, 34, 'BALO-JS0JFWIK', 18700000.00, 22000000.00, NULL, 91, 'https://loremflickr.com/600/600/laptop,bag,laptop?lock=2066', 'Cấu hình tùy chọn: 256GB SSD', '2026-04-16 02:47:34', '2026-04-16 02:47:34'),
(68, 34, 'BALO-EBUIMT0O', 48450000.00, 57000000.00, NULL, 39, 'https://loremflickr.com/600/600/laptop,bag,laptop?lock=2026', 'Cấu hình tùy chọn: 512GB SSD', '2026-04-16 02:47:34', '2026-04-16 02:47:34'),
(69, 35, 'DE-TA-YPWM5KTG', 24650000.00, 29000000.00, NULL, 39, 'https://loremflickr.com/600/600/laptop,cooling,laptop?lock=2059', 'Cấu hình tùy chọn: 14 inch', '2026-04-16 02:47:34', '2026-04-16 02:47:34'),
(70, 35, 'DE-TA-2HIP5NIS', 42500000.00, 50000000.00, NULL, 100, 'https://loremflickr.com/600/600/laptop,cooling,laptop?lock=2077', 'Cấu hình tùy chọn: 16 inch', '2026-04-16 02:47:34', '2026-04-16 02:47:34');

-- --------------------------------------------------------

--
-- Table structure for table `purchase_orders`
--

CREATE TABLE `purchase_orders` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `supplier_id` bigint(20) UNSIGNED NOT NULL,
  `po_code` varchar(255) NOT NULL,
  `total_amount` decimal(15,2) NOT NULL,
  `status` varchar(255) NOT NULL,
  `note` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `purchase_order_details`
--

CREATE TABLE `purchase_order_details` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `purchase_order_id` bigint(20) UNSIGNED NOT NULL,
  `variant_id` bigint(20) UNSIGNED NOT NULL,
  `quantity` int(11) NOT NULL,
  `import_price` decimal(15,2) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `reviews`
--

CREATE TABLE `reviews` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `product_id` bigint(20) UNSIGNED NOT NULL,
  `rating` int(11) NOT NULL,
  `comment` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `roles`
--

CREATE TABLE `roles` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `roles`
--

INSERT INTO `roles` (`id`, `name`, `created_at`, `updated_at`) VALUES
(1, 'Admin', '2026-03-25 01:09:21', NULL),
(2, 'User', '2026-03-25 01:09:21', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `settings`
--

CREATE TABLE `settings` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `key_name` varchar(255) NOT NULL,
  `key_value` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `settings`
--

INSERT INTO `settings` (`id`, `key_name`, `key_value`, `created_at`, `updated_at`) VALUES
(1, 'company_name', 'TECH PC EXTREME', '2026-04-16 02:47:33', NULL),
(2, 'site_title', 'Hệ thống Bán lẻ Linh kiện PC Cao cấp', '2026-04-16 02:47:33', NULL),
(3, 'site_slogan', 'Đỉnh cao linh kiện, trọn niềm đam mê', '2026-04-16 02:47:33', NULL),
(4, 'address', '123 Đường Công Nghệ, Cầu Giấy, Hà Nội', '2026-04-16 02:47:33', NULL),
(5, 'phone', '024 1234 5678', '2026-04-16 02:47:33', NULL),
(6, 'email', 'contact@techpc.com', '2026-04-16 02:47:33', NULL),
(7, 'google_maps', 'https://www.google.com/maps/embed?pb=...', '2026-04-16 02:47:33', NULL),
(8, 'bank_info', 'Vietcombank - 123456789 - NGUYEN VAN A', '2026-04-16 02:47:33', NULL),
(9, 'order_phone', '0988 888 888', '2026-04-16 02:47:33', NULL),
(10, 'shipping_fee', '30000', '2026-04-16 02:47:33', NULL),
(11, 'meta_keywords', 'pc gaming, rtx 4090, i9-14900k, linh kien pc', '2026-04-16 02:47:33', NULL),
(12, 'meta_description', 'Chuyên cung cấp linh kiện máy tính gaming hi-end hàng đầu Việt Nam.', '2026-04-16 02:47:33', NULL),
(13, 'facebook_url', 'https://facebook.com/techpcextreme', '2026-04-16 02:47:33', NULL),
(14, 'tiktok_url', 'https://tiktok.com/@techpcextreme', '2026-04-16 02:47:33', NULL),
(15, 'zalo_phone', '0988 888 888', '2026-04-16 02:47:33', NULL),
(16, 'site_logo', 'uploads/settings/1776332994_vABieYnQsK.png', '2026-04-16 02:47:33', '2026-04-16 02:49:54'),
(17, 'site_favicon', 'settings/favicon.png', '2026-04-16 02:47:33', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `stock_logs`
--

CREATE TABLE `stock_logs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `variant_id` bigint(20) UNSIGNED NOT NULL,
  `type` varchar(255) NOT NULL,
  `quantity` int(11) NOT NULL,
  `remaining_stock` int(11) DEFAULT NULL,
  `note` varchar(255) DEFAULT NULL,
  `reference_id` bigint(20) UNSIGNED DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `stock_logs`
--

INSERT INTO `stock_logs` (`id`, `variant_id`, `type`, `quantity`, `remaining_stock`, `note`, `reference_id`, `created_at`, `updated_at`) VALUES
(1, 53, 'out', 1, NULL, NULL, NULL, '2026-04-16 02:51:22', '2026-04-16 02:51:22');

-- --------------------------------------------------------

--
-- Table structure for table `suppliers`
--

CREATE TABLE `suppliers` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) DEFAULT NULL,
  `phone` varchar(255) DEFAULT NULL,
  `address` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `suppliers`
--

INSERT INTO `suppliers` (`id`, `name`, `email`, `phone`, `address`, `created_at`, `updated_at`) VALUES
(1, 'Phân phối Viễn Sơn', 'sales@vienson.vn', '028 3925 0707', NULL, '2026-04-16 02:47:33', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `role_id` bigint(20) UNSIGNED DEFAULT NULL,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `phone` varchar(255) DEFAULT NULL,
  `avatar` varchar(255) DEFAULT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `remember_token` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `role_id`, `name`, `email`, `phone`, `avatar`, `email_verified_at`, `password`, `remember_token`, `created_at`, `updated_at`) VALUES
(1, 1, 'Admin PC Tech', 'admin@gmail.com', '0988888888', NULL, NULL, '$2y$10$4B0lWEiiepHffeJabYEs..Eo4vV2EDiMP0J2qaaTgnluK9ieiVgoq', NULL, '2026-03-25 01:09:21', '2026-03-25 01:09:21'),
(2, NULL, 'Nguyen Huy', 'nguyenhuy@gmail.com', '0222333555', NULL, NULL, '$2y$10$6AxWagaIrSebwoL/PlMQ7.6r4/Fq7VbqJCUR2X91S2Xbd6aH4KbLy', NULL, '2026-03-26 03:45:19', '2026-03-26 03:45:19');

-- --------------------------------------------------------

--
-- Table structure for table `variant_attribute_values`
--

CREATE TABLE `variant_attribute_values` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `variant_id` bigint(20) UNSIGNED NOT NULL,
  `attribute_value_id` bigint(20) UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `variant_attribute_values`
--

INSERT INTO `variant_attribute_values` (`id`, `variant_id`, `attribute_value_id`) VALUES
(1, 1, 10),
(2, 2, 11),
(3, 3, 2),
(4, 4, 3),
(5, 5, 5),
(6, 6, 6),
(7, 7, 4),
(8, 8, 6),
(9, 9, 10),
(10, 10, 12),
(11, 11, 4),
(12, 12, 5),
(13, 13, 4),
(14, 14, 5),
(15, 15, 2),
(16, 16, 3),
(17, 17, 7),
(18, 18, 9),
(19, 19, 8),
(20, 20, 9),
(21, 21, 8),
(22, 22, 9),
(23, 23, 4),
(24, 24, 5),
(25, 25, 7),
(26, 26, 9),
(27, 27, 10),
(28, 28, 11),
(29, 29, 7),
(30, 30, 8),
(31, 31, 4),
(32, 32, 6),
(33, 33, 10),
(34, 34, 11),
(35, 35, 4),
(36, 36, 6),
(37, 37, 4),
(38, 38, 6),
(39, 39, 10),
(40, 40, 12),
(41, 41, 7),
(42, 42, 8),
(43, 43, 1),
(44, 44, 3),
(45, 45, 11),
(46, 46, 12),
(47, 47, 8),
(48, 48, 9),
(49, 49, 5),
(50, 50, 6),
(51, 51, 5),
(52, 52, 6),
(53, 53, 7),
(54, 54, 8),
(55, 55, 10),
(56, 56, 11),
(57, 57, 11),
(58, 58, 12),
(59, 59, 7),
(60, 60, 9),
(61, 61, 4),
(62, 62, 5),
(63, 63, 2),
(64, 64, 3),
(65, 65, 7),
(66, 66, 9),
(67, 67, 7),
(68, 68, 8),
(69, 69, 11),
(70, 70, 12),
(71, 1, 1),
(72, 1, 4),
(73, 1, 7),
(74, 2, 1),
(75, 2, 5),
(76, 2, 7);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `attributes`
--
ALTER TABLE `attributes`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `attribute_values`
--
ALTER TABLE `attribute_values`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `banners`
--
ALTER TABLE `banners`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `blogs`
--
ALTER TABLE `blogs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `blogs_slug_unique` (`slug`);

--
-- Indexes for table `brands`
--
ALTER TABLE `brands`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `brands_slug_unique` (`slug`);

--
-- Indexes for table `categories`
--
ALTER TABLE `categories`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `categories_slug_unique` (`slug`);

--
-- Indexes for table `contacts`
--
ALTER TABLE `contacts`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `coupons`
--
ALTER TABLE `coupons`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `coupons_code_unique` (`code`);

--
-- Indexes for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`);

--
-- Indexes for table `migrations`
--
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `orders`
--
ALTER TABLE `orders`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `orders_order_code_unique` (`order_code`);

--
-- Indexes for table `order_items`
--
ALTER TABLE `order_items`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `password_resets`
--
ALTER TABLE `password_resets`
  ADD PRIMARY KEY (`email`);

--
-- Indexes for table `personal_access_tokens`
--
ALTER TABLE `personal_access_tokens`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `personal_access_tokens_token_unique` (`token`),
  ADD KEY `personal_access_tokens_tokenable_type_tokenable_id_index` (`tokenable_type`,`tokenable_id`);

--
-- Indexes for table `products`
--
ALTER TABLE `products`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `products_slug_unique` (`slug`);

--
-- Indexes for table `product_attribute_values`
--
ALTER TABLE `product_attribute_values`
  ADD PRIMARY KEY (`id`),
  ADD KEY `product_attribute_values_product_id_foreign` (`product_id`),
  ADD KEY `product_attribute_values_attribute_value_id_foreign` (`attribute_value_id`);

--
-- Indexes for table `product_images`
--
ALTER TABLE `product_images`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `product_variants`
--
ALTER TABLE `product_variants`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `product_variants_sku_unique` (`sku`);

--
-- Indexes for table `purchase_orders`
--
ALTER TABLE `purchase_orders`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `purchase_orders_po_code_unique` (`po_code`);

--
-- Indexes for table `purchase_order_details`
--
ALTER TABLE `purchase_order_details`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `reviews`
--
ALTER TABLE `reviews`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `roles`
--
ALTER TABLE `roles`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `settings`
--
ALTER TABLE `settings`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `settings_key_name_unique` (`key_name`);

--
-- Indexes for table `stock_logs`
--
ALTER TABLE `stock_logs`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `suppliers`
--
ALTER TABLE `suppliers`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `users_email_unique` (`email`);

--
-- Indexes for table `variant_attribute_values`
--
ALTER TABLE `variant_attribute_values`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `attributes`
--
ALTER TABLE `attributes`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `attribute_values`
--
ALTER TABLE `attribute_values`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT for table `banners`
--
ALTER TABLE `banners`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `blogs`
--
ALTER TABLE `blogs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `brands`
--
ALTER TABLE `brands`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT for table `categories`
--
ALTER TABLE `categories`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT for table `contacts`
--
ALTER TABLE `contacts`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `coupons`
--
ALTER TABLE `coupons`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT for table `orders`
--
ALTER TABLE `orders`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `order_items`
--
ALTER TABLE `order_items`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `personal_access_tokens`
--
ALTER TABLE `personal_access_tokens`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `products`
--
ALTER TABLE `products`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=36;

--
-- AUTO_INCREMENT for table `product_attribute_values`
--
ALTER TABLE `product_attribute_values`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT for table `product_images`
--
ALTER TABLE `product_images`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=109;

--
-- AUTO_INCREMENT for table `product_variants`
--
ALTER TABLE `product_variants`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=71;

--
-- AUTO_INCREMENT for table `purchase_orders`
--
ALTER TABLE `purchase_orders`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `purchase_order_details`
--
ALTER TABLE `purchase_order_details`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `reviews`
--
ALTER TABLE `reviews`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `roles`
--
ALTER TABLE `roles`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `settings`
--
ALTER TABLE `settings`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=18;

--
-- AUTO_INCREMENT for table `stock_logs`
--
ALTER TABLE `stock_logs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `suppliers`
--
ALTER TABLE `suppliers`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `variant_attribute_values`
--
ALTER TABLE `variant_attribute_values`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=77;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `product_attribute_values`
--
ALTER TABLE `product_attribute_values`
  ADD CONSTRAINT `product_attribute_values_attribute_value_id_foreign` FOREIGN KEY (`attribute_value_id`) REFERENCES `attribute_values` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `product_attribute_values_product_id_foreign` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
