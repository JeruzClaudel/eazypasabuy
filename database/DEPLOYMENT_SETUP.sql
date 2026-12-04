-- Pasabuy Database Setup SQL for InfinityFree
-- This file contains all necessary database tables
-- Use this if 'php artisan migrate' cannot be run via SSH

-- Users Table
CREATE TABLE IF NOT EXISTS `users` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `username` varchar(60) COLLATE utf8mb4_unicode_ci NOT NULL UNIQUE,
  `facebook_name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci,
  `password` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `role` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'customer',
  `remember_token` varchar(100) COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `users_username_unique` (`username`),
  KEY `users_role_index` (`role`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Sessions Table
CREATE TABLE IF NOT EXISTS `pasabuy_sessions` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `title` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` text COLLATE utf8mb4_unicode_ci,
  `session_date` date NOT NULL,
  `start_datetime` datetime,
  `end_datetime` datetime,
  `status` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'upcoming',
  `created_by` bigint unsigned NOT NULL,
  `snapshot_at` datetime,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `pasabuy_sessions_status_index` (`status`),
  KEY `pasabuy_sessions_created_by_foreign` (`created_by`),
  CONSTRAINT `pasabuy_sessions_created_by_foreign` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Products Table
CREATE TABLE IF NOT EXISTS `products` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `pasabuy_session_id` bigint unsigned NOT NULL,
  `product_name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` text COLLATE utf8mb4_unicode_ci,
  `image` varchar(255) COLLATE utf8mb4_unicode_ci,
  `original_price` decimal(10,2) NOT NULL,
  `pasabuy_price` decimal(10,2) NOT NULL,
  `available_quantity` int,
  `status` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'available',
  `original_price_snapshot` decimal(10,2),
  `pasabuy_price_snapshot` decimal(10,2),
  `snapshot_at` datetime,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `products_pasabuy_session_id_foreign` (`pasabuy_session_id`),
  KEY `products_status_index` (`status`),
  CONSTRAINT `products_pasabuy_session_id_foreign` FOREIGN KEY (`pasabuy_session_id`) REFERENCES `pasabuy_sessions` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Carts Table
CREATE TABLE IF NOT EXISTS `carts` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `user_id` bigint unsigned NOT NULL,
  `pasabuy_session_id` bigint unsigned NOT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `carts_user_id_pasabuy_session_id_unique` (`user_id`, `pasabuy_session_id`),
  KEY `carts_pasabuy_session_id_foreign` (`pasabuy_session_id`),
  CONSTRAINT `carts_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`),
  CONSTRAINT `carts_pasabuy_session_id_foreign` FOREIGN KEY (`pasabuy_session_id`) REFERENCES `pasabuy_sessions` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Cart Items Table
CREATE TABLE IF NOT EXISTS `cart_items` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `cart_id` bigint unsigned NOT NULL,
  `product_id` bigint unsigned NOT NULL,
  `quantity` int unsigned NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `cart_items_cart_id_product_id_unique` (`cart_id`, `product_id`),
  KEY `cart_items_product_id_foreign` (`product_id`),
  CONSTRAINT `cart_items_cart_id_foreign` FOREIGN KEY (`cart_id`) REFERENCES `carts` (`id`),
  CONSTRAINT `cart_items_product_id_foreign` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Purchase Transactions Table
CREATE TABLE IF NOT EXISTS `purchase_transactions` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `pasabuy_session_id` bigint unsigned NOT NULL,
  `product_id` bigint unsigned NOT NULL,
  `quantity_purchased` int unsigned NOT NULL,
  `original_unit_cost` decimal(10,2) NOT NULL,
  `total_purchase_cost` decimal(10,2) NOT NULL,
  `remarks` text COLLATE utf8mb4_unicode_ci,
  `recorded_by` bigint unsigned NOT NULL,
  `purchased_at` datetime NOT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `purchase_transactions_pasabuy_session_id_foreign` (`pasabuy_session_id`),
  KEY `purchase_transactions_product_id_foreign` (`product_id`),
  KEY `purchase_transactions_recorded_by_foreign` (`recorded_by`),
  CONSTRAINT `purchase_transactions_pasabuy_session_id_foreign` FOREIGN KEY (`pasabuy_session_id`) REFERENCES `pasabuy_sessions` (`id`),
  CONSTRAINT `purchase_transactions_product_id_foreign` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`),
  CONSTRAINT `purchase_transactions_recorded_by_foreign` FOREIGN KEY (`recorded_by`) REFERENCES `users` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Item Requests Table
CREATE TABLE IF NOT EXISTS `item_requests` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `user_id` bigint unsigned NOT NULL,
  `pasabuy_session_id` bigint unsigned NOT NULL,
  `item_name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` text COLLATE utf8mb4_unicode_ci,
  `photo` varchar(255) COLLATE utf8mb4_unicode_ci,
  `quantity` int unsigned NOT NULL,
  `status` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'pending',
  `admin_note` text COLLATE utf8mb4_unicode_ci,
  `reviewed_by` bigint unsigned,
  `reviewed_at` datetime,
  `product_id` bigint unsigned,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `item_requests_user_id_foreign` (`user_id`),
  KEY `item_requests_pasabuy_session_id_foreign` (`pasabuy_session_id`),
  KEY `item_requests_status_index` (`status`),
  KEY `item_requests_reviewed_by_foreign` (`reviewed_by`),
  KEY `item_requests_product_id_foreign` (`product_id`),
  CONSTRAINT `item_requests_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`),
  CONSTRAINT `item_requests_pasabuy_session_id_foreign` FOREIGN KEY (`pasabuy_session_id`) REFERENCES `pasabuy_sessions` (`id`),
  CONSTRAINT `item_requests_reviewed_by_foreign` FOREIGN KEY (`reviewed_by`) REFERENCES `users` (`id`),
  CONSTRAINT `item_requests_product_id_foreign` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Sessions Table (Laravel migrations tracking)
CREATE TABLE IF NOT EXISTS `migrations` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `migration` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `batch` int NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Create Initial Admin User
-- Username: admin
-- Password: admin123 (bcrypt hashed)
-- Hash: $2y$12$1234567890123456789012345678901234567890
-- Note: Change this password after first login!
INSERT INTO `users` (`username`, `facebook_name`, `password`, `role`, `created_at`, `updated_at`)
VALUES ('admin', 'Administrator', '$2y$12$R9h7cIPz0gi.URNNX3kh2OPST9/PgBkqquzi.Ee0lh3LgI.LDLJYC', 'admin', NOW(), NOW())
ON DUPLICATE KEY UPDATE `username`=`username`;

-- Create Sample Session (Optional - remove if not needed)
INSERT INTO `pasabuy_sessions` (`title`, `description`, `session_date`, `start_datetime`, `end_datetime`, `status`, `created_by`, `created_at`, `updated_at`)
VALUES ('Sample Pasabuy Session', 'This is a sample session for testing', CURDATE(), NOW(), DATE_ADD(NOW(), INTERVAL 1 DAY), 'upcoming', 1, NOW(), NOW())
ON DUPLICATE KEY UPDATE `title`=`title`;

-- Indexes for performance
CREATE INDEX idx_sessions_status ON pasabuy_sessions(status);
CREATE INDEX idx_products_session ON products(pasabuy_session_id);
CREATE INDEX idx_carts_user_session ON carts(user_id, pasabuy_session_id);
CREATE INDEX idx_purchases_session ON purchase_transactions(pasabuy_session_id);
CREATE INDEX idx_requests_status ON item_requests(status);
