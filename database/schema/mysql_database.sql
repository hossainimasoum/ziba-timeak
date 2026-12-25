-- =====================================================================
-- Nobatino (نوبتینو) — Full MySQL 8 / MariaDB Schema
-- Mirrors all Laravel migrations (0001_01_01_000000 through 2026_01_01_000017)
-- =====================================================================

CREATE DATABASE IF NOT EXISTS `nobatino_salons`
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE `nobatino_salons`;

SET NAMES utf8mb4;
SET FOREIGN_KEY_CHECKS = 0;

-- 1. Users & Auth
CREATE TABLE IF NOT EXISTS `users` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `name` VARCHAR(255) NOT NULL,
  `email` VARCHAR(255) NOT NULL,
  `phone` VARCHAR(30) NULL,
  `role` VARCHAR(30) NOT NULL DEFAULT 'customer',
  `preferred_locale` VARCHAR(5) NOT NULL DEFAULT 'en',
  `avatar_path` VARCHAR(255) NULL,
  `is_active` TINYINT(1) NOT NULL DEFAULT 1,
  `city` VARCHAR(100) NULL,
  `email_verified_at` TIMESTAMP NULL,
  `password` VARCHAR(255) NOT NULL,
  `remember_token` VARCHAR(100) NULL,
  `otp_code` VARCHAR(10) NULL,
  `otp_sent_at` TIMESTAMP NULL,
  `otp_attempts` TINYINT UNSIGNED NOT NULL DEFAULT 0,
  `otp_locked_until` TIMESTAMP NULL,
  `created_at` TIMESTAMP NULL,
  `updated_at` TIMESTAMP NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `users_email_unique` (`email`),
  KEY `users_role_index` (`role`),
  KEY `users_is_active_index` (`is_active`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `password_reset_tokens` (
  `email` VARCHAR(255) NOT NULL,
  `token` VARCHAR(255) NOT NULL,
  `created_at` TIMESTAMP NULL,
  PRIMARY KEY (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `sessions` (
  `id` VARCHAR(255) NOT NULL,
  `user_id` BIGINT UNSIGNED NULL,
  `ip_address` VARCHAR(45) NULL,
  `user_agent` TEXT NULL,
  `payload` LONGTEXT NOT NULL,
  `last_activity` INT NOT NULL,
  PRIMARY KEY (`id`),
  KEY `sessions_user_id_index` (`user_id`),
  KEY `sessions_last_activity_index` (`last_activity`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `cache` (
  `key` VARCHAR(255) NOT NULL,
  `value` MEDIUMTEXT NOT NULL,
  `expiration` INT NOT NULL,
  PRIMARY KEY (`key`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `cache_locks` (
  `key` VARCHAR(255) NOT NULL,
  `owner` VARCHAR(255) NOT NULL,
  `expiration` INT NOT NULL,
  PRIMARY KEY (`key`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `jobs` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `queue` VARCHAR(255) NOT NULL,
  `payload` LONGTEXT NOT NULL,
  `attempts` TINYINT UNSIGNED NOT NULL,
  `reserved_at` INT UNSIGNED NULL,
  `available_at` INT UNSIGNED NOT NULL,
  `created_at` INT UNSIGNED NOT NULL,
  PRIMARY KEY (`id`),
  KEY `jobs_queue_index` (`queue`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `job_batches` (
  `id` VARCHAR(255) NOT NULL,
  `name` VARCHAR(255) NOT NULL,
  `total_jobs` INT NOT NULL,
  `pending_jobs` INT NOT NULL,
  `failed_jobs` INT NOT NULL,
  `failed_job_ids` LONGTEXT NOT NULL,
  `options` MEDIUMTEXT NULL,
  `cancelled_at` INT NULL,
  `created_at` INT NOT NULL,
  `finished_at` INT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `failed_jobs` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `uuid` VARCHAR(255) NOT NULL,
  `connection` TEXT NOT NULL,
  `queue` TEXT NOT NULL,
  `payload` LONGTEXT NOT NULL,
  `exception` LONGTEXT NOT NULL,
  `failed_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 2. Salons (categories: women, men, unisex)
CREATE TABLE IF NOT EXISTS `salons` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `owner_id` BIGINT UNSIGNED NOT NULL,
  `slug` VARCHAR(255) NOT NULL,
  `name_en` VARCHAR(255) NOT NULL,
  `name_fa` VARCHAR(255) NOT NULL,
  `category` VARCHAR(30) NOT NULL DEFAULT 'unisex' COMMENT 'women, men, unisex',
  `city_en` VARCHAR(100) NOT NULL,
  `city_fa` VARCHAR(100) NOT NULL,
  `address_en` VARCHAR(255) NOT NULL,
  `address_fa` VARCHAR(255) NOT NULL,
  `phone` VARCHAR(30) NOT NULL,
  `description_en` TEXT NULL,
  `description_fa` TEXT NULL,
  `opening_hours` VARCHAR(255) NOT NULL DEFAULT '09:00 - 21:00',
  `working_schedule` JSON NULL,
  `deposit_card_info` TEXT NULL,
  `status` VARCHAR(20) NOT NULL DEFAULT 'pending' COMMENT 'pending, approved, rejected',
  `pro_plan` VARCHAR(40) NULL,
  `pro_started_at` TIMESTAMP NULL,
  `pro_expires_at` TIMESTAMP NULL,
  `pro_last_payment_ref` VARCHAR(80) NULL,
  `admin_note` TEXT NULL,
  `cover_image` VARCHAR(255) NULL,
  `trial_ends_at` TIMESTAMP NULL,
  `pro_plan` VARCHAR(40) NULL,
  `pro_started_at` TIMESTAMP NULL,
  `pro_expires_at` TIMESTAMP NULL,
  `pro_last_payment_ref` VARCHAR(80) NULL,
  `created_at` TIMESTAMP NULL,
  `updated_at` TIMESTAMP NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `salons_slug_unique` (`slug`),
  KEY `salons_owner_id_foreign` (`owner_id`),
  KEY `salons_category_index` (`category`),
  KEY `salons_city_en_index` (`city_en`),
  KEY `salons_status_index` (`status`),
  KEY `salons_pro_expires_at_index` (`pro_expires_at`),
  CONSTRAINT `salons_owner_id_foreign` FOREIGN KEY (`owner_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 3. Mobile / Freelance Stylists
CREATE TABLE IF NOT EXISTS `mobile_stylists` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `user_id` BIGINT UNSIGNED NOT NULL,
  `slug` VARCHAR(255) NOT NULL,
  `display_name_en` VARCHAR(255) NOT NULL,
  `display_name_fa` VARCHAR(255) NOT NULL,
  `specialty` VARCHAR(30) NOT NULL DEFAULT 'unisex' COMMENT 'mens_barber, womens_stylist, unisex',
  `city_en` VARCHAR(100) NOT NULL,
  `city_fa` VARCHAR(100) NOT NULL,
  `coverage_areas_en` TEXT NOT NULL,
  `coverage_areas_fa` TEXT NOT NULL,
  `max_radius_km` INT UNSIGNED NOT NULL DEFAULT 15,
  `travel_fee` DECIMAL(12, 2) NOT NULL DEFAULT 0.00,
  `phone` VARCHAR(30) NOT NULL,
  `bio_en` TEXT NULL,
  `bio_fa` TEXT NULL,
  `deposit_card_info` TEXT NULL,
  `is_available` TINYINT(1) NOT NULL DEFAULT 1,
  `working_schedule` JSON NULL,
  `status` VARCHAR(20) NOT NULL DEFAULT 'pending' COMMENT 'pending, approved, rejected',
  `pro_plan` VARCHAR(40) NULL,
  `pro_started_at` TIMESTAMP NULL,
  `pro_expires_at` TIMESTAMP NULL,
  `pro_last_payment_ref` VARCHAR(80) NULL,
  `admin_note` TEXT NULL,
  `created_at` TIMESTAMP NULL,
  `updated_at` TIMESTAMP NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `mobile_stylists_slug_unique` (`slug`),
  KEY `mobile_stylists_user_id_foreign` (`user_id`),
  KEY `mobile_stylists_specialty_index` (`specialty`),
  KEY `mobile_stylists_city_en_index` (`city_en`),
  KEY `mobile_stylists_is_available_index` (`is_available`),
  KEY `mobile_stylists_status_index` (`status`),
  CONSTRAINT `mobile_stylists_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 4. Services (single name & description, polymorphic to salons or mobile_stylists)
CREATE TABLE IF NOT EXISTS `services` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `serviceable_type` VARCHAR(255) NOT NULL,
  `serviceable_id` BIGINT UNSIGNED NOT NULL,
  `name` VARCHAR(150) NULL,
  `description` TEXT NULL,
  `name_en` VARCHAR(255) NULL,
  `name_fa` VARCHAR(255) NULL,
  `description_en` TEXT NULL,
  `description_fa` TEXT NULL,
  `duration_minutes` INT UNSIGNED NOT NULL DEFAULT 45,
  `price` DECIMAL(12, 2) NOT NULL,
  `deposit_amount` DECIMAL(12, 2) NOT NULL DEFAULT 0.00,
  `is_active` TINYINT(1) NOT NULL DEFAULT 1,
  `created_at` TIMESTAMP NULL,
  `updated_at` TIMESTAMP NULL,
  PRIMARY KEY (`id`),
  KEY `services_serviceable_type_serviceable_id_index` (`serviceable_type`, `serviceable_id`),
  KEY `services_is_active_index` (`is_active`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 5. Bookings (status: pending_deposit, awaiting_confirmation, deposit_rejected, confirmed, completed, cancelled)
CREATE TABLE IF NOT EXISTS `bookings` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `booking_code` VARCHAR(32) NOT NULL,
  `customer_id` BIGINT UNSIGNED NOT NULL,
  `bookable_type` VARCHAR(255) NOT NULL,
  `bookable_id` BIGINT UNSIGNED NOT NULL,
  `service_id` BIGINT UNSIGNED NOT NULL,
  `appointment_at` DATETIME NOT NULL,
  `customer_address` TEXT NULL,
  `customer_notes` TEXT NULL,
  `total_price` DECIMAL(12, 2) NOT NULL,
  `deposit_amount` DECIMAL(12, 2) NOT NULL DEFAULT 0.00,
  `deposit_reference` VARCHAR(120) NULL,
  `deposit_receipt_note` TEXT NULL,
  `deposit_receipt_path` VARCHAR(255) NULL,
  `deposit_submitted_at` TIMESTAMP NULL,
  `status` VARCHAR(30) NOT NULL DEFAULT 'pending_deposit',
  `provider_note` TEXT NULL,
  `cancelled_by` VARCHAR(30) NULL,
  `cancelled_at` TIMESTAMP NULL,
  `created_at` TIMESTAMP NULL,
  `updated_at` TIMESTAMP NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `bookings_booking_code_unique` (`booking_code`),
  KEY `bookings_customer_id_foreign` (`customer_id`),
  KEY `bookings_bookable_type_bookable_id_index` (`bookable_type`, `bookable_id`),
  KEY `bookings_service_id_foreign` (`service_id`),
  KEY `bookings_appointment_at_index` (`appointment_at`),
  KEY `bookings_status_index` (`status`),
  CONSTRAINT `bookings_customer_id_foreign` FOREIGN KEY (`customer_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  CONSTRAINT `bookings_service_id_foreign` FOREIGN KEY (`service_id`) REFERENCES `services` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 6. Booking Waitlist (status: waiting, offered, expired, converted, cancelled)
CREATE TABLE IF NOT EXISTS `booking_waitlist` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `customer_id` BIGINT UNSIGNED NOT NULL,
  `bookable_type` VARCHAR(255) NOT NULL,
  `bookable_id` BIGINT UNSIGNED NOT NULL,
  `service_id` BIGINT UNSIGNED NOT NULL,
  `appointment_at` DATETIME NOT NULL,
  `customer_address` TEXT NULL,
  `customer_notes` TEXT NULL,
  `status` VARCHAR(30) NOT NULL DEFAULT 'waiting',
  `offered_at` TIMESTAMP NULL,
  `offer_expires_at` TIMESTAMP NULL,
  `converted_booking_id` BIGINT UNSIGNED NULL,
  `created_at` TIMESTAMP NULL,
  `updated_at` TIMESTAMP NULL,
  PRIMARY KEY (`id`),
  KEY `booking_waitlist_customer_id_foreign` (`customer_id`),
  KEY `booking_waitlist_bookable_type_bookable_id_index` (`bookable_type`, `bookable_id`),
  KEY `booking_waitlist_service_id_foreign` (`service_id`),
  KEY `booking_waitlist_appointment_at_index` (`appointment_at`),
  KEY `booking_waitlist_status_index` (`status`),
  KEY `booking_waitlist_offer_expires_at_index` (`offer_expires_at`),
  KEY `waitlist_slot_status_idx` (`bookable_type`, `bookable_id`, `appointment_at`, `status`),
  CONSTRAINT `booking_waitlist_customer_id_foreign` FOREIGN KEY (`customer_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  CONSTRAINT `booking_waitlist_service_id_foreign` FOREIGN KEY (`service_id`) REFERENCES `services` (`id`) ON DELETE CASCADE,
  CONSTRAINT `booking_waitlist_converted_booking_id_foreign` FOREIGN KEY (`converted_booking_id`) REFERENCES `bookings` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 7. Reviews
CREATE TABLE IF NOT EXISTS `reviews` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `booking_id` BIGINT UNSIGNED NOT NULL,
  `customer_id` BIGINT UNSIGNED NOT NULL,
  `reviewable_type` VARCHAR(255) NOT NULL,
  `reviewable_id` BIGINT UNSIGNED NOT NULL,
  `rating` TINYINT UNSIGNED NOT NULL,
  `comment` TEXT NULL,
  `is_visible` TINYINT(1) NOT NULL DEFAULT 1,
  `created_at` TIMESTAMP NULL,
  `updated_at` TIMESTAMP NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `reviews_booking_id_unique` (`booking_id`),
  KEY `reviews_customer_id_foreign` (`customer_id`),
  KEY `reviews_reviewable_type_reviewable_id_index` (`reviewable_type`, `reviewable_id`),
  KEY `reviews_is_visible_index` (`is_visible`),
  CONSTRAINT `reviews_booking_id_foreign` FOREIGN KEY (`booking_id`) REFERENCES `bookings` (`id`) ON DELETE CASCADE,
  CONSTRAINT `reviews_customer_id_foreign` FOREIGN KEY (`customer_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 8. Reports / Complaints
CREATE TABLE IF NOT EXISTS `reports` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `reporter_id` BIGINT UNSIGNED NOT NULL,
  `reportable_type` VARCHAR(255) NOT NULL,
  `reportable_id` BIGINT UNSIGNED NOT NULL,
  `reason` VARCHAR(150) NOT NULL,
  `details` TEXT NOT NULL,
  `status` VARCHAR(20) NOT NULL DEFAULT 'open' COMMENT 'open, investigating, resolved, dismissed',
  `admin_resolution_note` TEXT NULL,
  `resolved_by` BIGINT UNSIGNED NULL,
  `resolved_at` TIMESTAMP NULL,
  `created_at` TIMESTAMP NULL,
  `updated_at` TIMESTAMP NULL,
  PRIMARY KEY (`id`),
  KEY `reports_reporter_id_foreign` (`reporter_id`),
  KEY `reports_reportable_type_reportable_id_index` (`reportable_type`, `reportable_id`),
  KEY `reports_status_index` (`status`),
  KEY `reports_resolved_by_foreign` (`resolved_by`),
  CONSTRAINT `reports_reporter_id_foreign` FOREIGN KEY (`reporter_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  CONSTRAINT `reports_resolved_by_foreign` FOREIGN KEY (`resolved_by`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 9. Booking Chat Messages
CREATE TABLE IF NOT EXISTS `booking_messages` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `booking_id` BIGINT UNSIGNED NOT NULL,
  `sender_id` BIGINT UNSIGNED NOT NULL,
  `message_type` VARCHAR(20) NOT NULL DEFAULT 'text',
  `message` TEXT NULL,
  `attachment_path` VARCHAR(255) NULL,
  `read_at` TIMESTAMP NULL,
  `created_at` TIMESTAMP NULL,
  `updated_at` TIMESTAMP NULL,
  PRIMARY KEY (`id`),
  KEY `booking_messages_booking_id_foreign` (`booking_id`),
  KEY `booking_messages_sender_id_foreign` (`sender_id`),
  CONSTRAINT `booking_messages_booking_id_foreign` FOREIGN KEY (`booking_id`) REFERENCES `bookings` (`id`) ON DELETE CASCADE,
  CONSTRAINT `booking_messages_sender_id_foreign` FOREIGN KEY (`sender_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 10. WebRTC Voice Call Signals
CREATE TABLE IF NOT EXISTS `call_signals` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `booking_id` BIGINT UNSIGNED NOT NULL,
  `caller_id` BIGINT UNSIGNED NOT NULL,
  `callee_id` BIGINT UNSIGNED NOT NULL,
  `signal_type` VARCHAR(20) NOT NULL,
  `payload` LONGTEXT NULL,
  `consumed_at` TIMESTAMP NULL,
  `created_at` TIMESTAMP NULL,
  `updated_at` TIMESTAMP NULL,
  PRIMARY KEY (`id`),
  KEY `call_signals_booking_id_foreign` (`booking_id`),
  KEY `call_signals_caller_id_foreign` (`caller_id`),
  KEY `call_signals_callee_id_foreign` (`callee_id`),
  KEY `call_signals_signal_type_index` (`signal_type`),
  KEY `call_signals_consumed_at_index` (`consumed_at`),
  CONSTRAINT `call_signals_booking_id_foreign` FOREIGN KEY (`booking_id`) REFERENCES `bookings` (`id`) ON DELETE CASCADE,
  CONSTRAINT `call_signals_caller_id_foreign` FOREIGN KEY (`caller_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  CONSTRAINT `call_signals_callee_id_foreign` FOREIGN KEY (`callee_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 11. Provider Portfolio Photos
CREATE TABLE IF NOT EXISTS `provider_photos` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `photoable_type` VARCHAR(255) NOT NULL,
  `photoable_id` BIGINT UNSIGNED NOT NULL,
  `path` VARCHAR(255) NOT NULL,
  `caption_en` VARCHAR(150) NULL,
  `caption_fa` VARCHAR(150) NULL,
  `description` TEXT NULL,
  `sort_order` INT UNSIGNED NOT NULL DEFAULT 0,
  `created_at` TIMESTAMP NULL,
  `updated_at` TIMESTAMP NULL,
  PRIMARY KEY (`id`),
  KEY `provider_photos_photoable_type_photoable_id_index` (`photoable_type`, `photoable_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 12. In-App User Notifications
CREATE TABLE IF NOT EXISTS `user_notifications` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `user_id` BIGINT UNSIGNED NOT NULL,
  `type` VARCHAR(40) NOT NULL,
  `title_en` VARCHAR(255) NOT NULL,
  `title_fa` VARCHAR(255) NOT NULL,
  `body_en` TEXT NULL,
  `body_fa` TEXT NULL,
  `link` VARCHAR(255) NULL,
  `read_at` TIMESTAMP NULL,
  `created_at` TIMESTAMP NULL,
  `updated_at` TIMESTAMP NULL,
  PRIMARY KEY (`id`),
  KEY `user_notifications_user_id_foreign` (`user_id`),
  KEY `user_notifications_type_index` (`type`),
  KEY `user_notifications_read_at_index` (`read_at`),
  CONSTRAINT `user_notifications_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 13. Provider Time Blocks
CREATE TABLE IF NOT EXISTS `provider_time_blocks` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `blockable_type` VARCHAR(255) NOT NULL,
  `blockable_id` BIGINT UNSIGNED NOT NULL,
  `starts_at` DATETIME NOT NULL,
  `ends_at` DATETIME NOT NULL,
  `reason` VARCHAR(150) NULL,
  `created_at` TIMESTAMP NULL,
  `updated_at` TIMESTAMP NULL,
  PRIMARY KEY (`id`),
  KEY `provider_time_blocks_blockable_type_blockable_id_index` (`blockable_type`, `blockable_id`),
  KEY `provider_time_blocks_starts_at_index` (`starts_at`),
  KEY `provider_time_blocks_ends_at_index` (`ends_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

SET FOREIGN_KEY_CHECKS = 1;
