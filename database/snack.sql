-- --------------------------------------------------------
-- Host:                         127.0.0.1
-- Server version:               8.4.3 - MySQL Community Server - GPL
-- Server OS:                    Win64
-- HeidiSQL Version:             12.8.0.6908
-- --------------------------------------------------------

/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET NAMES utf8 */;
/*!50503 SET NAMES utf8mb4 */;
/*!40103 SET @OLD_TIME_ZONE=@@TIME_ZONE */;
/*!40103 SET TIME_ZONE='+00:00' */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*!40111 SET @OLD_SQL_NOTES=@@SQL_NOTES, SQL_NOTES=0 */;


-- Dumping database structure for snackshop_db
CREATE DATABASE IF NOT EXISTS `snackshop_db` /*!40100 DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci */ /*!80016 DEFAULT ENCRYPTION='N' */;
USE `snackshop_db`;

-- Dumping structure for table snackshop_db.addresses
CREATE TABLE IF NOT EXISTS `addresses` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `user_id` bigint unsigned NOT NULL,
  `receiver_name` varchar(120) COLLATE utf8mb4_unicode_ci NOT NULL,
  `receiver_phone` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL,
  `address_line` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `ward` varchar(120) COLLATE utf8mb4_unicode_ci NOT NULL,
  `district` varchar(120) COLLATE utf8mb4_unicode_ci NOT NULL,
  `province` varchar(120) COLLATE utf8mb4_unicode_ci NOT NULL,
  `is_default` tinyint(1) NOT NULL DEFAULT '0',
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_addresses_user` (`user_id`),
  CONSTRAINT `fk_addresses_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table snackshop_db.addresses: ~2 rows (approximately)
INSERT IGNORE INTO `addresses` (`id`, `user_id`, `receiver_name`, `receiver_phone`, `address_line`, `ward`, `district`, `province`, `is_default`, `created_at`, `updated_at`) VALUES
	(1, 2, 'Nguyễn An', '0900000002', '12 Đường Số 1', 'Phường 1', 'Quận 3', 'TP. Hồ Chí Minh', 1, '2026-10-29 18:40:35', '2026-10-29 18:45:25'),
	(2, 3, 'Trần Bình', '0900000003', '48 Đường Số 2', 'Phường 2', 'Quận 10', 'TP. Hồ Chí Minh', 1, '2026-10-29 18:40:35', '2026-10-29 18:40:35');

-- Dumping structure for table snackshop_db.carts
CREATE TABLE IF NOT EXISTS `carts` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `user_id` bigint unsigned NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_carts_user` (`user_id`),
  CONSTRAINT `fk_carts_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table snackshop_db.carts: ~2 rows (approximately)
INSERT IGNORE INTO `carts` (`id`, `user_id`, `created_at`, `updated_at`) VALUES
	(1, 2, '2026-10-29 18:40:35', '2026-10-29 18:42:32'),
	(2, 3, '2026-10-29 18:40:35', '2026-10-29 18:40:15');

-- Dumping structure for table snackshop_db.cart_items
CREATE TABLE IF NOT EXISTS `cart_items` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `cart_id` bigint unsigned NOT NULL,
  `variant_id` bigint unsigned NOT NULL,
  `quantity` int unsigned NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_cart_variant` (`cart_id`,`variant_id`),
  KEY `idx_cart_items_variant` (`variant_id`),
  CONSTRAINT `fk_cart_items_cart` FOREIGN KEY (`cart_id`) REFERENCES `carts` (`id`) ON DELETE CASCADE,
  CONSTRAINT `fk_cart_items_variant` FOREIGN KEY (`variant_id`) REFERENCES `product_variants` (`id`) ON DELETE RESTRICT,
  CONSTRAINT `ck_cart_items_qty` CHECK ((`quantity` > 0))
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table snackshop_db.cart_items: ~3 rows (approximately)
INSERT IGNORE INTO `cart_items` (`id`, `cart_id`, `variant_id`, `quantity`, `created_at`, `updated_at`) VALUES
	(1, 1, 8, 1, '2026-10-29 18:40:35', '2026-10-29 18:40:42'),
	(2, 1, 9, 2, '2026-10-29 18:40:35', '2026-10-29 18:43:35'),
	(3, 2, 7, 1, '2026-10-29 18:40:35', '2026-10-29 18:40:42');

-- Dumping structure for table snackshop_db.categories
CREATE TABLE IF NOT EXISTS `categories` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `parent_id` bigint unsigned DEFAULT NULL,
  `name` varchar(120) COLLATE utf8mb4_unicode_ci NOT NULL,
  `slug` varchar(160) COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` text COLLATE utf8mb4_unicode_ci,
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_categories_slug` (`slug`),
  KEY `idx_categories_parent` (`parent_id`),
  CONSTRAINT `fk_categories_parent` FOREIGN KEY (`parent_id`) REFERENCES `categories` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table snackshop_db.categories: ~4 rows (approximately)
INSERT IGNORE INTO `categories` (`id`, `parent_id`, `name`, `slug`, `description`, `is_active`, `created_at`, `updated_at`) VALUES
	(1, NULL, 'Khô và snack mặn', 'kho-snack-man', 'Đồ ăn vặt vị mặn, khô gà, khô bò', 1, '2026-10-29 18:40:35', '2026-10-29 18:42:33'),
	(2, NULL, 'Bánh và đồ ngọt', 'banh-do-ngot', 'Bánh, kẹo và món ngọt', 1, '2026-10-29 18:40:35', '2026-10-29 18:42:33'),
	(3, NULL, 'Các loại hạt', 'cac-loai-hat', 'Hạt rang, hạt tẩm vị', 1, '2026-10-29 18:40:35', '2026-10-29 18:45:43'),
	(4, NULL, 'Trái cây sấy', 'trai-cay-say', 'Trái cây sấy giòn hoặc dẻo', 1, '2026-10-29 18:40:35', '2026-10-29 18:45:43');

-- Dumping structure for table snackshop_db.orders
CREATE TABLE IF NOT EXISTS `orders` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `order_code` varchar(32) COLLATE utf8mb4_unicode_ci NOT NULL,
  `user_id` bigint unsigned NOT NULL,
  `address_id` bigint unsigned DEFAULT NULL,
  `promotion_id` bigint unsigned DEFAULT NULL,
  `promotion_code_snapshot` varchar(40) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `recipient_name` varchar(120) COLLATE utf8mb4_unicode_ci NOT NULL,
  `recipient_phone` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL,
  `shipping_address_line` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `shipping_ward` varchar(120) COLLATE utf8mb4_unicode_ci NOT NULL,
  `shipping_district` varchar(120) COLLATE utf8mb4_unicode_ci NOT NULL,
  `shipping_province` varchar(120) COLLATE utf8mb4_unicode_ci NOT NULL,
  `order_status` enum('pending','confirmed','shipping','delivered','cancelled') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'pending',
  `payment_status` enum('unpaid','paid','refunded') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'unpaid',
  `payment_method` enum('cod','bank_transfer') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'cod',
  `subtotal` decimal(12,0) NOT NULL,
  `discount_amount` decimal(12,0) NOT NULL DEFAULT '0',
  `shipping_fee` decimal(12,0) NOT NULL DEFAULT '0',
  `grand_total` decimal(12,0) NOT NULL,
  `note` text COLLATE utf8mb4_unicode_ci,
  `placed_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `delivered_at` datetime DEFAULT NULL,
  `cancelled_at` datetime DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_orders_code` (`order_code`),
  KEY `idx_orders_user_placed` (`user_id`,`placed_at`),
  KEY `idx_orders_status_placed` (`order_status`,`placed_at`),
  KEY `idx_orders_address` (`address_id`),
  KEY `idx_orders_promotion` (`promotion_id`),
  CONSTRAINT `fk_orders_address` FOREIGN KEY (`address_id`) REFERENCES `addresses` (`id`) ON DELETE SET NULL,
  CONSTRAINT `fk_orders_promotion` FOREIGN KEY (`promotion_id`) REFERENCES `promotions` (`id`) ON DELETE RESTRICT,
  CONSTRAINT `fk_orders_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE RESTRICT,
  CONSTRAINT `ck_orders_amounts` CHECK (((`subtotal` >= 0) and (`discount_amount` >= 0) and (`discount_amount` <= `subtotal`) and (`shipping_fee` >= 0) and (`grand_total` = ((`subtotal` - `discount_amount`) + `shipping_fee`))))
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table snackshop_db.orders: ~4 rows (approximately)
INSERT IGNORE INTO `orders` (`id`, `order_code`, `user_id`, `address_id`, `promotion_id`, `promotion_code_snapshot`, `recipient_name`, `recipient_phone`, `shipping_address_line`, `shipping_ward`, `shipping_district`, `shipping_province`, `order_status`, `payment_status`, `payment_method`, `subtotal`, `discount_amount`, `shipping_fee`, `grand_total`, `note`, `placed_at`, `delivered_at`, `cancelled_at`, `created_at`, `updated_at`) VALUES
	(1, 'AV-DEMO-0001', 2, 1, 1, 'ANVAT10', 'Nguyễn An', '0900000002', '12 Đường Số 1', 'Phường 1', 'Quận 3', 'TP. Hồ Chí Minh', 'delivered', 'paid', 'cod', 150000, 15000, 15000, 150000, NULL, '2026-10-26 01:40:35', '2026-10-28 01:40:35', NULL, '2026-10-29 18:40:35', '2026-10-29 18:40:35'),
	(2, 'AV-DEMO-0002', 3, 2, NULL, NULL, 'Trần Bình', '0900000003', '48 Đường Số 2', 'Phường 2', 'Quận 10', 'TP. Hồ Chí Minh', 'delivered', 'paid', 'bank_transfer', 155000, 0, 15000, 170000, NULL, '2026-10-27 01:40:35', '2026-10-29 01:40:35', NULL, '2026-10-29 18:40:35', '2026-10-29 18:40:35'),
	(3, 'AV-DEMO-0003', 2, 1, NULL, NULL, 'Nguyễn An', '0900000002', '12 Đường Số 1', 'Phường 1', 'Quận 3', 'TP. Hồ Chí Minh', 'pending', 'unpaid', 'cod', 64000, 0, 15000, 79000, NULL, '2026-10-29 01:40:35', NULL, NULL, '2026-10-29 18:40:35', '2026-10-29 18:40:35'),
	(4, 'AV-DEMO-0004', 3, 2, NULL, NULL, 'Trần Bình', '0900000003', '48 Đường Số 2', 'Phường 2', 'Quận 10', 'TP. Hồ Chí Minh', 'cancelled', 'unpaid', 'cod', 48000, 0, 15000, 63000, NULL, '2026-10-28 01:40:35', NULL, '2026-10-29 01:40:35', '2026-10-29 18:40:35', '2026-10-29 18:40:35');

-- Dumping structure for table snackshop_db.order_items
CREATE TABLE IF NOT EXISTS `order_items` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `order_id` bigint unsigned NOT NULL,
  `variant_id` bigint unsigned NOT NULL,
  `product_name_snapshot` varchar(180) COLLATE utf8mb4_unicode_ci NOT NULL,
  `sku_snapshot` varchar(64) COLLATE utf8mb4_unicode_ci NOT NULL,
  `variant_label_snapshot` varchar(180) COLLATE utf8mb4_unicode_ci NOT NULL,
  `unit_price` decimal(12,0) NOT NULL,
  `quantity` int unsigned NOT NULL,
  `line_total` decimal(12,0) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_order_items_variant` (`order_id`,`variant_id`),
  KEY `idx_order_items_variant` (`variant_id`),
  CONSTRAINT `fk_order_items_order` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE RESTRICT,
  CONSTRAINT `fk_order_items_variant` FOREIGN KEY (`variant_id`) REFERENCES `product_variants` (`id`) ON DELETE RESTRICT,
  CONSTRAINT `ck_order_items_values` CHECK (((`unit_price` >= 0) and (`quantity` > 0) and (`line_total` = (`unit_price` * `quantity`))))
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table snackshop_db.order_items: ~6 rows (approximately)
INSERT IGNORE INTO `order_items` (`id`, `order_id`, `variant_id`, `product_name_snapshot`, `sku_snapshot`, `variant_label_snapshot`, `unit_price`, `quantity`, `line_total`, `created_at`) VALUES
	(1, 1, 1, 'Khô gà lá chanh', 'KG-100-IT', 'Lá chanh, ít cay, 100g', 39000, 2, 78000, '2026-10-29 18:40:06'),
	(2, 1, 2, 'Khô gà lá chanh', 'KG-200-IT', 'Lá chanh, ít cay, 200g', 72000, 1, 72000, '2026-10-29 18:40:06'),
	(3, 2, 4, 'Khô bò miếng', 'KB-100', 'Truyền thống, 100g', 65000, 1, 65000, '2026-10-29 18:40:06'),
	(4, 2, 7, 'Hạt điều rang muối', 'HD-250', 'Rang muối, 250g', 90000, 1, 90000, '2026-10-29 18:40:06'),
	(5, 3, 9, 'Kẹo dẻo trái cây', 'KD-150', 'Trái cây, 150g', 32000, 2, 64000, '2026-10-29 18:40:06'),
	(6, 4, 10, 'Đậu phộng tỏi ớt', 'DP-200', 'Tỏi ớt, 200g', 48000, 1, 48000, '2026-10-29 18:40:06');

-- Dumping structure for table snackshop_db.payments
CREATE TABLE IF NOT EXISTS `payments` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `order_id` bigint unsigned NOT NULL,
  `method` enum('cod','bank_transfer') COLLATE utf8mb4_unicode_ci NOT NULL,
  `transaction_ref` varchar(120) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `amount` decimal(12,0) NOT NULL,
  `status` enum('pending','success','failed','refunded') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'pending',
  `paid_at` datetime DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_payments_reference` (`transaction_ref`),
  KEY `idx_payments_order_status` (`order_id`,`status`),
  CONSTRAINT `fk_payments_order` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE RESTRICT,
  CONSTRAINT `ck_payments_amount` CHECK ((`amount` >= 0))
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table snackshop_db.payments: ~3 rows (approximately)
INSERT IGNORE INTO `payments` (`id`, `order_id`, `method`, `transaction_ref`, `amount`, `status`, `paid_at`, `created_at`, `updated_at`) VALUES
	(1, 1, 'cod', 'DEMO-COD-0001', 150000, 'success', '2026-10-28 01:40:35', '2026-10-29 18:40:35', '2026-10-29 20:40:35'),
	(2, 2, 'bank_transfer', 'DEMO-BANK-0002', 170000, 'success', '2026-10-28 01:40:35', '2026-10-29 18:40:35', '2026-10-29 20:41:24'),
	(3, 3, 'cod', NULL, 79000, 'pending', NULL, '2026-10-29 18:40:35', '2026-10-29 20:42:09');

-- Dumping structure for table snackshop_db.products
CREATE TABLE IF NOT EXISTS `products` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `category_id` bigint unsigned NOT NULL,
  `name` varchar(180) COLLATE utf8mb4_unicode_ci NOT NULL,
  `slug` varchar(210) COLLATE utf8mb4_unicode_ci NOT NULL,
  `short_description` varchar(500) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `description` text COLLATE utf8mb4_unicode_ci,
  `ingredients` text COLLATE utf8mb4_unicode_ci,
  `allergens` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `origin` varchar(120) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `storage_instructions` text COLLATE utf8mb4_unicode_ci,
  `shelf_life_days` smallint unsigned DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_products_slug` (`slug`),
  KEY `idx_products_category_active` (`category_id`,`is_active`),
  KEY `idx_products_newest` (`is_active`,`created_at`),
  CONSTRAINT `fk_products_category` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`) ON DELETE RESTRICT,
  CONSTRAINT `ck_products_shelf_life` CHECK (((`shelf_life_days` is null) or (`shelf_life_days` > 0)))
) ENGINE=InnoDB AUTO_INCREMENT=9 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table snackshop_db.products: ~8 rows (approximately)
INSERT IGNORE INTO `products` (`id`, `category_id`, `name`, `slug`, `short_description`, `description`, `ingredients`, `allergens`, `origin`, `storage_instructions`, `shelf_life_days`, `is_active`, `created_at`, `updated_at`) VALUES
	(1, 1, 'Khô gà lá chanh', 'kho-ga-la-chanh', 'Khô gà thơm lá chanh', NULL, 'Thịt gà, lá chanh, gia vị', 'Có thể chứa đậu nành', 'Việt Nam', 'Bảo quản nơi khô ráo, đậy kín sau khi mở', 180, 1, '2026-10-29 18:40:35', '2026-10-29 18:40:35'),
	(2, 1, 'Khô bò miếng', 'kho-bo-mieng', 'Khô bò tẩm gia vị', NULL, 'Thịt bò, đường, tiêu', 'Không công bố', 'Việt Nam', 'Tránh ánh nắng trực tiếp', 150, 1, '2026-10-29 18:40:35', '2026-10-29 18:40:35'),
	(3, 1, 'Bánh tráng trộn', 'banh-trang-tron', 'Bánh tráng trộn đóng gói', NULL, 'Bánh tráng, sa tế, đậu phộng', 'Đậu phộng', 'Việt Nam', 'Dùng sớm sau khi mở gói', 30, 1, '2026-10-29 18:40:35', '2026-10-29 18:40:35'),
	(4, 2, 'Bánh quy bơ', 'banh-quy-bo', 'Bánh quy giòn', NULL, 'Bột mì, bơ, đường', 'Sữa, gluten', 'Việt Nam', 'Bảo quản ở nhiệt độ phòng', 270, 1, '2026-10-29 18:40:35', '2026-10-29 18:40:35'),
	(5, 3, 'Hạt điều rang muối', 'hat-dieu-rang-muoi', 'Hạt điều giòn', NULL, 'Hạt điều, muối', 'Hạt cây', 'Việt Nam', 'Đậy kín tránh ẩm', 240, 1, '2026-10-29 18:40:35', '2026-10-29 18:40:35'),
	(6, 4, 'Xoài sấy dẻo', 'xoai-say-deo', 'Xoài sấy vị tự nhiên', NULL, 'Xoài, đường', 'Không công bố', 'Việt Nam', 'Đậy kín tránh ẩm', 180, 1, '2026-10-29 18:40:35', '2026-10-29 18:40:35'),
	(7, 2, 'Kẹo dẻo trái cây', 'keo-deo-trai-cay', 'Kẹo dẻo vị trái cây', NULL, 'Đường, pectin, hương trái cây', 'Không công bố', 'Việt Nam', 'Bảo quản nơi mát', 300, 1, '2026-10-29 18:40:35', '2026-10-29 18:40:35'),
	(8, 3, 'Đậu phộng tỏi ớt', 'dau-phong-toi-ot', 'Đậu phộng cay', NULL, 'Đậu phộng, tỏi, ớt', 'Đậu phộng', 'Việt Nam', 'Đậy kín tránh ẩm', 210, 1, '2026-10-29 18:40:35', '2026-10-29 18:40:35');

-- Dumping structure for table snackshop_db.product_images
CREATE TABLE IF NOT EXISTS `product_images` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `product_id` bigint unsigned NOT NULL,
  `image_path` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `alt_text` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `sort_order` smallint unsigned NOT NULL DEFAULT '0',
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_images_product_sort` (`product_id`,`sort_order`),
  CONSTRAINT `fk_images_product` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=9 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table snackshop_db.product_images: ~8 rows (approximately)
INSERT IGNORE INTO `product_images` (`id`, `product_id`, `image_path`, `alt_text`, `sort_order`, `created_at`) VALUES
	(1, 1, 'products/kho-ga.jpg', 'Khô gà lá chanh', 0, '2026-10-29 18:40:35'),
	(2, 2, 'products/kho-bo.jpg', 'Khô bò miếng', 0, '2026-10-29 18:40:35'),
	(3, 3, 'products/banh-trang.jpg', 'Bánh tráng trộn', 0, '2026-10-29 18:40:35'),
	(4, 4, 'products/banh-quy.jpg', 'Bánh quy bơ', 0, '2026-10-29 18:40:35'),
	(5, 5, 'products/hat-dieu.jpg', 'Hạt điều', 0, '2026-10-29 18:40:35'),
	(6, 6, 'products/xoai-say.jpg', 'Xoài sấy dẻo', 0, '2026-10-29 18:40:35'),
	(7, 7, 'products/keo-deo.jpg', 'Kẹo dẻo', 0, '2026-10-29 18:40:35'),
	(8, 8, 'products/dau-phong.jpg', 'Đậu phộng tỏi ớt', 0, '2026-10-29 18:40:35');

-- Dumping structure for table snackshop_db.product_variants
CREATE TABLE IF NOT EXISTS `product_variants` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `product_id` bigint unsigned NOT NULL,
  `sku` varchar(64) COLLATE utf8mb4_unicode_ci NOT NULL,
  `flavor` varchar(80) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'Nguyên bản',
  `spice_level` enum('none','mild','medium','hot','extra_hot') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'none',
  `net_weight_g` decimal(8,2) NOT NULL,
  `packaging_type` enum('bag','box','jar','pack') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'bag',
  `price` decimal(12,0) NOT NULL,
  `stock_quantity` int unsigned NOT NULL DEFAULT '0',
  `low_stock_threshold` int unsigned NOT NULL DEFAULT '10',
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_variants_sku` (`sku`),
  UNIQUE KEY `uq_variants_option` (`product_id`,`flavor`,`spice_level`,`net_weight_g`,`packaging_type`),
  KEY `idx_variants_product_active` (`product_id`,`is_active`),
  KEY `idx_variants_price` (`price`),
  CONSTRAINT `fk_variants_product` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE RESTRICT,
  CONSTRAINT `ck_variants_price` CHECK ((`price` >= 0)),
  CONSTRAINT `ck_variants_weight` CHECK ((`net_weight_g` > 0))
) ENGINE=InnoDB AUTO_INCREMENT=11 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table snackshop_db.product_variants: ~10 rows (approximately)
INSERT IGNORE INTO `product_variants` (`id`, `product_id`, `sku`, `flavor`, `spice_level`, `net_weight_g`, `packaging_type`, `price`, `stock_quantity`, `low_stock_threshold`, `is_active`, `created_at`, `updated_at`) VALUES
	(1, 1, 'KG-100-IT', 'Lá chanh', 'mild', 100.00, 'bag', 39000, 80, 10, 1, '2026-10-29 18:40:35', '2026-10-29 18:40:35'),
	(2, 1, 'KG-200-IT', 'Lá chanh', 'mild', 200.00, 'bag', 72000, 35, 10, 1, '2026-10-29 18:40:35', '2026-10-29 18:40:35'),
	(3, 1, 'KG-100-CAY', 'Lá chanh', 'hot', 100.00, 'bag', 41000, 8, 10, 1, '2026-10-29 18:40:35', '2026-10-29 18:40:35'),
	(4, 2, 'KB-100', 'Truyền thống', 'medium', 100.00, 'bag', 65000, 40, 10, 1, '2026-10-29 18:40:35', '2026-10-29 18:40:35'),
	(5, 3, 'BT-150', 'Sa tế', 'hot', 150.00, 'box', 30000, 18, 10, 1, '2026-10-29 18:40:35', '2026-10-29 18:40:35'),
	(6, 4, 'BQ-200', 'Bơ', 'none', 200.00, 'box', 55000, 0, 10, 1, '2026-10-29 18:40:35', '2026-10-29 18:40:35'),
	(7, 5, 'HD-250', 'Rang muối', 'none', 250.00, 'jar', 90000, 45, 10, 1, '2026-10-29 18:40:35', '2026-10-29 18:40:35'),
	(8, 6, 'XS-200', 'Nguyên bản', 'none', 200.00, 'bag', 60000, 15, 10, 1, '2026-10-29 18:40:35', '2026-10-29 18:40:35'),
	(9, 7, 'KD-150', 'Trái cây', 'none', 150.00, 'bag', 32000, 80, 10, 1, '2026-10-29 18:40:35', '2026-10-29 18:40:35'),
	(10, 8, 'DP-200', 'Tỏi ớt', 'hot', 200.00, 'jar', 48000, 6, 10, 1, '2026-10-29 18:40:35', '2026-10-29 18:40:35');

-- Dumping structure for table snackshop_db.promotions
CREATE TABLE IF NOT EXISTS `promotions` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `code` varchar(40) COLLATE utf8mb4_unicode_ci NOT NULL,
  `name` varchar(180) COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` text COLLATE utf8mb4_unicode_ci,
  `discount_type` enum('percent','fixed') COLLATE utf8mb4_unicode_ci NOT NULL,
  `discount_value` decimal(12,2) NOT NULL,
  `max_discount_amount` decimal(12,0) DEFAULT NULL,
  `min_order_amount` decimal(12,0) NOT NULL DEFAULT '0',
  `usage_limit` int unsigned DEFAULT NULL,
  `used_count` int unsigned NOT NULL DEFAULT '0',
  `starts_at` datetime NOT NULL,
  `ends_at` datetime NOT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_promotions_code` (`code`),
  KEY `idx_promotions_active_period` (`is_active`,`starts_at`,`ends_at`),
  CONSTRAINT `ck_promotions_amounts` CHECK ((((`max_discount_amount` is null) or (`max_discount_amount` >= 0)) and (`min_order_amount` >= 0) and ((`usage_limit` is null) or (`used_count` <= `usage_limit`)))),
  CONSTRAINT `ck_promotions_dates` CHECK ((`ends_at` > `starts_at`)),
  CONSTRAINT `ck_promotions_value` CHECK ((((`discount_type` = _utf8mb4'percent') and (`discount_value` > 0) and (`discount_value` <= 100)) or ((`discount_type` = _utf8mb4'fixed') and (`discount_value` > 0))))
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table snackshop_db.promotions: ~2 rows (approximately)
INSERT IGNORE INTO `promotions` (`id`, `code`, `name`, `description`, `discount_type`, `discount_value`, `max_discount_amount`, `min_order_amount`, `usage_limit`, `used_count`, `starts_at`, `ends_at`, `is_active`, `created_at`, `updated_at`) VALUES
	(1, 'ANVAT10', 'Giảm 10 phần trăm', NULL, 'percent', 10.00, 30000, 100000, 100, 1, '2026-09-30 01:40:35', '2026-11-29 01:40:35', 1, '2026-10-29 18:40:35', '2026-10-29 18:40:35'),
	(2, 'FREESHIP15', 'Giảm 15.000 đồng', NULL, 'fixed', 15000.00, NULL, 150000, 50, 0, '2026-09-30 01:40:35', '2026-11-29 01:40:35', 1, '2026-10-29 18:40:35', '2026-10-29 18:40:35');

-- Dumping structure for table snackshop_db.reviews
CREATE TABLE IF NOT EXISTS `reviews` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `user_id` bigint unsigned NOT NULL,
  `product_id` bigint unsigned NOT NULL,
  `order_item_id` bigint unsigned NOT NULL,
  `rating` tinyint unsigned NOT NULL,
  `comment` text COLLATE utf8mb4_unicode_ci,
  `status` enum('pending','approved','rejected') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'pending',
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_reviews_order_item` (`order_item_id`),
  KEY `idx_reviews_product_status` (`product_id`,`status`),
  KEY `idx_reviews_user` (`user_id`),
  CONSTRAINT `fk_reviews_order_item` FOREIGN KEY (`order_item_id`) REFERENCES `order_items` (`id`) ON DELETE RESTRICT,
  CONSTRAINT `fk_reviews_product` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE RESTRICT,
  CONSTRAINT `fk_reviews_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE RESTRICT,
  CONSTRAINT `ck_reviews_rating` CHECK ((`rating` between 1 and 5))
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table snackshop_db.reviews: ~3 rows (approximately)
INSERT IGNORE INTO `reviews` (`id`, `user_id`, `product_id`, `order_item_id`, `rating`, `comment`, `status`, `created_at`, `updated_at`) VALUES
	(1, 2, 1, 1, 5, 'Khô gà ngon, giao nhanh', 'approved', '2026-10-29 18:40:35', '2026-10-29 18:00:48'),
	(2, 3, 2, 3, 4, 'Đậm vị, hơi cay', 'approved', '2026-10-29 18:40:35', '2026-10-29 18:00:48'),
	(3, 3, 5, 4, 5, 'Hạt điều giòn', 'approved', '2026-10-29 18:40:35', '2026-10-29 18:20:13');

-- Dumping structure for table snackshop_db.users
CREATE TABLE IF NOT EXISTS `users` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `full_name` varchar(120) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(190) COLLATE utf8mb4_unicode_ci NOT NULL,
  `phone` varchar(20) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `password` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `role` enum('customer','admin') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'customer',
  `status` enum('active','blocked') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'active',
  `email_verified_at` datetime DEFAULT NULL,
  `remember_token` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_users_email` (`email`),
  UNIQUE KEY `uq_users_phone` (`phone`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table snackshop_db.users: ~3 rows (approximately)
INSERT IGNORE INTO `users` (`id`, `full_name`, `email`, `phone`, `password`, `role`, `status`, `email_verified_at`, `remember_token`, `created_at`, `updated_at`) VALUES
	(1, 'Quản trị viên Demo', 'admin@snack.local', '0900000001', '$2y$12$mAf/vHqgfxyb1Oen9S4hT.Ml8kndOqEIDUc2wpOOMuDL6kV/Lxloy', 'admin', 'active', NULL, NULL, '2026-10-29 18:40:35', '2026-10-29 18:03:00'),
	(2, 'Nguyễn An', 'an@snack.local', '0900000002', '$2y$12$mAf/vHqgfxyb1Oen9S4hT.Ml8kndOqEIDUc2wpOOMuDL6kV/Lxloy', 'customer', 'active', NULL, NULL, '2026-10-29 18:40:35', '2026-10-29 18:40:36'),
	(3, 'Trần Bình', 'binh@snack.local', '0900000003', '$2y$12$mAf/vHqgfxyb1Oen9S4hT.Ml8kndOqEIDUc2wpOOMuDL6kV/Lxloy', 'customer', 'active', NULL, NULL, '2026-10-29 18:40:35', '2026-10-29 19:40:35');

/*!40103 SET TIME_ZONE=IFNULL(@OLD_TIME_ZONE, 'system') */;
/*!40101 SET SQL_MODE=IFNULL(@OLD_SQL_MODE, '') */;
/*!40014 SET FOREIGN_KEY_CHECKS=IFNULL(@OLD_FOREIGN_KEY_CHECKS, 1) */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40111 SET SQL_NOTES=IFNULL(@OLD_SQL_NOTES, 1) */;
