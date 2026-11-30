-- ========================================================
-- Lolucloud Technologies - Enterprise MySQL 8.0+ Database Schema
-- Multi-Brand Ecosystem: Lolucloud, CS Networking Specialist, Salis IT Consulting
-- Framework: Laravel 12
-- Compatible with MySQL 8.0+, MariaDB 10.4+, and XAMPP phpMyAdmin
-- ========================================================

CREATE DATABASE IF NOT EXISTS `lolucloud` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE `lolucloud`;

SET FOREIGN_KEY_CHECKS = 0;

-- --------------------------------------------------------
-- 1. Table structure for `users`
-- --------------------------------------------------------
DROP TABLE IF EXISTS `users`;
CREATE TABLE `users` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(191) NOT NULL,
  `email` varchar(191) NOT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `role` varchar(50) NOT NULL DEFAULT 'admin', -- 'superadmin', 'admin', 'editor'
  `avatar` varchar(500) DEFAULT NULL,
  `last_login_at` timestamp NULL DEFAULT NULL,
  `remember_token` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `users_email_unique` (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------
-- 2. Table structure for `audit_logs`
-- --------------------------------------------------------
DROP TABLE IF EXISTS `audit_logs`;
CREATE TABLE `audit_logs` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `user_id` bigint unsigned DEFAULT NULL,
  `action` varchar(100) NOT NULL, -- create, update, delete, login, logout
  `module` varchar(100) DEFAULT NULL, -- slides, services, portfolio, settings, auth
  `model_type` varchar(191) DEFAULT NULL,
  `model_id` bigint unsigned DEFAULT NULL,
  `description` text NOT NULL,
  `ip_address` varchar(45) DEFAULT NULL,
  `user_agent` text DEFAULT NULL,
  `payload` json DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `audit_logs_user_id_foreign` (`user_id`),
  CONSTRAINT `audit_logs_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------
-- 3. Table structure for `slides` (Hero Slider Revolution Style)
-- --------------------------------------------------------
DROP TABLE IF EXISTS `slides`;
CREATE TABLE `slides` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `badge_en` varchar(191) DEFAULT NULL,
  `badge_tet` varchar(191) DEFAULT NULL,
  `badge_pt` varchar(191) DEFAULT NULL,
  `badge_id` varchar(191) DEFAULT NULL,
  `title_en` varchar(191) NOT NULL,
  `title_tet` varchar(191) DEFAULT NULL,
  `title_pt` varchar(191) DEFAULT NULL,
  `title_id` varchar(191) DEFAULT NULL,
  `subtitle_en` varchar(191) DEFAULT NULL,
  `subtitle_tet` varchar(191) DEFAULT NULL,
  `subtitle_pt` varchar(191) DEFAULT NULL,
  `subtitle_id` varchar(191) DEFAULT NULL,
  `description_en` text DEFAULT NULL,
  `description_tet` text DEFAULT NULL,
  `description_pt` text DEFAULT NULL,
  `description_id` text DEFAULT NULL,
  `button_primary_text_en` varchar(100) DEFAULT NULL,
  `button_primary_text_tet` varchar(100) DEFAULT NULL,
  `button_primary_text_pt` varchar(100) DEFAULT NULL,
  `button_primary_text_id` varchar(100) DEFAULT NULL,
  `button_primary_url` varchar(255) DEFAULT NULL,
  `button_secondary_text_en` varchar(100) DEFAULT NULL,
  `button_secondary_text_tet` varchar(100) DEFAULT NULL,
  `button_secondary_text_pt` varchar(100) DEFAULT NULL,
  `button_secondary_text_id` varchar(100) DEFAULT NULL,
  `button_secondary_url` varchar(255) DEFAULT NULL,
  `bg_image` varchar(500) DEFAULT NULL,
  `bg_gradient` varchar(255) DEFAULT 'linear-gradient(135deg, rgba(8, 15, 38, 0.92) 0%, rgba(13, 27, 62, 0.85) 100%)',
  `animation_effect` varchar(50) NOT NULL DEFAULT 'fade-up',
  `sort_order` int NOT NULL DEFAULT '0',
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------
-- 4. Table structure for `services`
-- --------------------------------------------------------
DROP TABLE IF EXISTS `services`;
CREATE TABLE `services` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `slug` varchar(191) NOT NULL,
  `category` varchar(100) NOT NULL, -- software, cybersecurity, cloud, consulting, networking
  `icon` varchar(100) NOT NULL DEFAULT 'bi-cpu',
  `brand_focus` varchar(100) DEFAULT NULL, -- Lolucloud, CS Networking Specialist, Salis IT Consulting
  `title_en` varchar(191) NOT NULL,
  `title_tet` varchar(191) DEFAULT NULL,
  `title_pt` varchar(191) DEFAULT NULL,
  `title_id` varchar(191) DEFAULT NULL,
  `summary_en` text NOT NULL,
  `summary_tet` text DEFAULT NULL,
  `summary_pt` text DEFAULT NULL,
  `summary_id` text DEFAULT NULL,
  `description_en` longtext NOT NULL,
  `description_tet` longtext DEFAULT NULL,
  `description_pt` longtext DEFAULT NULL,
  `description_id` longtext DEFAULT NULL,
  `features_en` json DEFAULT NULL,
  `features_tet` json DEFAULT NULL,
  `features_pt` json DEFAULT NULL,
  `features_id` json DEFAULT NULL,
  `tech_stack` json DEFAULT NULL,
  `price_starting` decimal(12,2) DEFAULT NULL, -- Financial decimal type for enterprise pricing
  `price_unit` varchar(50) DEFAULT '/project',
  `featured_badge` varchar(100) DEFAULT NULL,
  `sort_order` int NOT NULL DEFAULT '0',
  `is_featured` tinyint(1) NOT NULL DEFAULT '0',
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `services_slug_unique` (`slug`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------
-- 5. Table structure for `portfolios` (Case Studies)
-- --------------------------------------------------------
DROP TABLE IF EXISTS `portfolios`;
CREATE TABLE `portfolios` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `slug` varchar(191) NOT NULL,
  `category` varchar(100) NOT NULL,
  `client_name` varchar(191) NOT NULL,
  `client_industry` varchar(100) DEFAULT NULL,
  `project_year` varchar(10) NOT NULL DEFAULT '2025',
  `title_en` varchar(191) NOT NULL,
  `title_tet` varchar(191) DEFAULT NULL,
  `title_pt` varchar(191) DEFAULT NULL,
  `title_id` varchar(191) DEFAULT NULL,
  `summary_en` text NOT NULL,
  `summary_tet` text DEFAULT NULL,
  `summary_pt` text DEFAULT NULL,
  `summary_id` text DEFAULT NULL,
  `challenge_en` longtext NOT NULL,
  `challenge_tet` longtext DEFAULT NULL,
  `challenge_pt` longtext DEFAULT NULL,
  `challenge_id` longtext DEFAULT NULL,
  `solution_en` longtext NOT NULL,
  `solution_tet` longtext DEFAULT NULL,
  `solution_pt` longtext DEFAULT NULL,
  `solution_id` longtext DEFAULT NULL,
  `results_en` longtext NOT NULL,
  `results_tet` longtext DEFAULT NULL,
  `results_pt` longtext DEFAULT NULL,
  `results_id` longtext DEFAULT NULL,
  `metrics` json DEFAULT NULL,
  `tech_stack` json DEFAULT NULL,
  `image_url` varchar(500) DEFAULT NULL,
  `gallery` json DEFAULT NULL,
  `project_url` varchar(255) DEFAULT NULL,
  `is_featured` tinyint(1) NOT NULL DEFAULT '0',
  `sort_order` int NOT NULL DEFAULT '0',
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `portfolios_slug_unique` (`slug`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------
-- 6. Table structure for `clients`
-- --------------------------------------------------------
DROP TABLE IF EXISTS `clients`;
CREATE TABLE `clients` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(191) NOT NULL,
  `logo_url` varchar(500) DEFAULT NULL,
  `website_url` varchar(255) DEFAULT NULL,
  `industry` varchar(100) DEFAULT NULL,
  `sort_order` int NOT NULL DEFAULT '0',
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------
-- 7. Table structure for `partnerships`
-- --------------------------------------------------------
DROP TABLE IF EXISTS `partnerships`;
CREATE TABLE `partnerships` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(191) NOT NULL,
  `logo_url` varchar(500) DEFAULT NULL,
  `tier` varchar(100) NOT NULL DEFAULT 'Certified Partner',
  `description_en` text DEFAULT NULL,
  `description_tet` text DEFAULT NULL,
  `description_pt` text DEFAULT NULL,
  `description_id` text DEFAULT NULL,
  `website_url` varchar(255) DEFAULT NULL,
  `sort_order` int NOT NULL DEFAULT '0',
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------
-- 8. Table structure for `testimonials`
-- --------------------------------------------------------
DROP TABLE IF EXISTS `testimonials`;
CREATE TABLE `testimonials` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `client_name` varchar(191) NOT NULL,
  `client_role` varchar(191) NOT NULL,
  `company_name` varchar(191) NOT NULL,
  `avatar_url` varchar(500) DEFAULT NULL,
  `rating` tinyint unsigned NOT NULL DEFAULT '5',
  `quote_en` text NOT NULL,
  `quote_tet` text DEFAULT NULL,
  `quote_pt` text DEFAULT NULL,
  `quote_id` text DEFAULT NULL,
  `sort_order` int NOT NULL DEFAULT '0',
  `is_published` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------
-- 9. Table structure for `contact_messages` (Inquiries)
-- --------------------------------------------------------
DROP TABLE IF EXISTS `contact_messages`;
CREATE TABLE `contact_messages` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(191) NOT NULL,
  `email` varchar(191) NOT NULL,
  `phone` varchar(50) DEFAULT NULL,
  `company` varchar(191) DEFAULT NULL,
  `service_interest` varchar(100) DEFAULT NULL,
  `budget_range` varchar(100) DEFAULT NULL,
  `message` text NOT NULL,
  `ip_address` varchar(45) DEFAULT NULL,
  `status` varchar(50) NOT NULL DEFAULT 'new', -- new, read, replied, archived
  `admin_notes` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------
-- 10. Table structure for `chat_conversations` & `chat_messages`
-- --------------------------------------------------------
DROP TABLE IF EXISTS `chat_messages`;
DROP TABLE IF EXISTS `chat_conversations`;

CREATE TABLE `chat_conversations` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `session_token` varchar(64) NOT NULL,
  `visitor_name` varchar(191) NOT NULL DEFAULT 'Visitor',
  `visitor_email` varchar(191) DEFAULT NULL,
  `visitor_phone` varchar(50) DEFAULT NULL,
  `department` varchar(50) NOT NULL DEFAULT 'general',
  `status` varchar(50) NOT NULL DEFAULT 'active', -- active, waiting, closed
  `ip_address` varchar(45) DEFAULT NULL,
  `user_agent` text DEFAULT NULL,
  `last_activity_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `chat_conversations_token_unique` (`session_token`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `chat_messages` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `conversation_id` bigint unsigned NOT NULL,
  `sender_type` varchar(50) NOT NULL DEFAULT 'visitor', -- visitor, agent, bot
  `sender_name` varchar(191) DEFAULT NULL,
  `message` text NOT NULL,
  `is_read` tinyint(1) NOT NULL DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `chat_messages_conv_id_foreign` (`conversation_id`),
  CONSTRAINT `chat_messages_conv_id_foreign` FOREIGN KEY (`conversation_id`) REFERENCES `chat_conversations` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------
-- 11. Table structure for `settings` & `translation_caches`
-- --------------------------------------------------------
DROP TABLE IF EXISTS `settings`;
CREATE TABLE `settings` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `key` varchar(191) NOT NULL,
  `value` longtext DEFAULT NULL,
  `group` varchar(50) NOT NULL DEFAULT 'general',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `settings_key_unique` (`key`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

DROP TABLE IF EXISTS `translation_caches`;
CREATE TABLE `translation_caches` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `source_hash` varchar(64) NOT NULL,
  `source_locale` varchar(10) NOT NULL DEFAULT 'en',
  `target_locale` varchar(10) NOT NULL,
  `source_text` text NOT NULL,
  `translated_text` text NOT NULL,
  `provider` varchar(50) NOT NULL DEFAULT 'google_translate',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `trans_cache_unique` (`source_hash`, `target_locale`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

SET FOREIGN_KEY_CHECKS = 1;
