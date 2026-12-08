-- ============================================================================
-- Banking Management System (BMS) — Standalone SQL Export (v2)
-- Author: Md. Bulbul Hasan (Student ID: 093241510003)
-- Compatible with MySQL 8.0+ / MariaDB 10.4+ (XAMPP / phpMyAdmin)
-- ============================================================================

SET NAMES utf8mb4;
SET FOREIGN_KEY_CHECKS = 0;

CREATE DATABASE IF NOT EXISTS `banking_management_system`
  DEFAULT CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE `banking_management_system`;

-- ----------------------------------------------------------------------------
-- Drop existing tables in dependency order
-- ----------------------------------------------------------------------------
DROP TABLE IF EXISTS `audit_logs`;
DROP TABLE IF EXISTS `transactions`;
DROP TABLE IF EXISTS `accounts`;
DROP TABLE IF EXISTS `customers`;
DROP TABLE IF EXISTS `users`;

-- ----------------------------------------------------------------------------
-- 1. Table: users
-- ----------------------------------------------------------------------------
CREATE TABLE `users` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `name` VARCHAR(255) NOT NULL,
  `email` VARCHAR(255) NOT NULL,
  `email_verified_at` TIMESTAMP NULL DEFAULT NULL,
  `password` VARCHAR(255) NOT NULL,
  `role` ENUM('admin', 'staff', 'customer') NOT NULL DEFAULT 'customer',
  `is_active` TINYINT(1) NOT NULL DEFAULT 1,
  `remember_token` VARCHAR(100) NULL DEFAULT NULL,
  `created_at` TIMESTAMP NULL DEFAULT NULL,
  `updated_at` TIMESTAMP NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `users_email_unique` (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ----------------------------------------------------------------------------
-- 2. Table: customers
-- ----------------------------------------------------------------------------
CREATE TABLE `customers` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `user_id` BIGINT UNSIGNED NULL DEFAULT NULL,
  `customer_code` VARCHAR(24) NOT NULL,
  `phone` VARCHAR(30) NOT NULL,
  `address` VARCHAR(255) NOT NULL,
  `nid_number` VARCHAR(40) NOT NULL,
  `date_of_birth` DATE NULL DEFAULT NULL,
  `kyc_status` ENUM('pending', 'verified', 'rejected') NOT NULL DEFAULT 'pending',
  `created_at` TIMESTAMP NULL DEFAULT NULL,
  `updated_at` TIMESTAMP NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `customers_customer_code_unique` (`customer_code`),
  UNIQUE KEY `customers_nid_number_unique` (`nid_number`),
  KEY `customers_user_id_foreign` (`user_id`),
  CONSTRAINT `customers_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ----------------------------------------------------------------------------
-- 3. Table: accounts
-- ----------------------------------------------------------------------------
CREATE TABLE `accounts` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `customer_id` BIGINT UNSIGNED NOT NULL,
  `account_number` VARCHAR(24) NOT NULL,
  `account_type` ENUM('savings', 'checking', 'fixed_deposit') NOT NULL DEFAULT 'savings',
  `balance` DECIMAL(15, 2) NOT NULL DEFAULT 0.00,
  `currency` CHAR(3) NOT NULL DEFAULT 'BDT',
  `status` ENUM('active', 'frozen', 'closed') NOT NULL DEFAULT 'active',
  `created_at` TIMESTAMP NULL DEFAULT NULL,
  `updated_at` TIMESTAMP NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `accounts_account_number_unique` (`account_number`),
  KEY `accounts_customer_id_foreign` (`customer_id`),
  CONSTRAINT `accounts_customer_id_foreign` FOREIGN KEY (`customer_id`) REFERENCES `customers` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ----------------------------------------------------------------------------
-- 4. Table: transactions
-- ----------------------------------------------------------------------------
CREATE TABLE `transactions` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `reference_no` VARCHAR(40) NOT NULL,
  `account_id` BIGINT UNSIGNED NOT NULL,
  `related_account_id` BIGINT UNSIGNED NULL DEFAULT NULL,
  `performed_by` BIGINT UNSIGNED NULL DEFAULT NULL,
  `type` ENUM('deposit', 'withdrawal', 'transfer_in', 'transfer_out') NOT NULL,
  `amount` DECIMAL(15, 2) NOT NULL,
  `balance_before` DECIMAL(15, 2) NOT NULL,
  `balance_after` DECIMAL(15, 2) NOT NULL,
  `description` VARCHAR(255) NULL DEFAULT NULL,
  `status` ENUM('completed', 'failed') NOT NULL DEFAULT 'completed',
  `created_at` TIMESTAMP NULL DEFAULT NULL,
  `updated_at` TIMESTAMP NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `transactions_reference_no_unique` (`reference_no`),
  KEY `transactions_account_id_created_at_index` (`account_id`, `created_at`),
  KEY `transactions_related_account_id_foreign` (`related_account_id`),
  KEY `transactions_performed_by_foreign` (`performed_by`),
  CONSTRAINT `transactions_account_id_foreign` FOREIGN KEY (`account_id`) REFERENCES `accounts` (`id`) ON DELETE CASCADE,
  CONSTRAINT `transactions_related_account_id_foreign` FOREIGN KEY (`related_account_id`) REFERENCES `accounts` (`id`) ON DELETE SET NULL,
  CONSTRAINT `transactions_performed_by_foreign` FOREIGN KEY (`performed_by`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ----------------------------------------------------------------------------
-- 5. Table: audit_logs
-- ----------------------------------------------------------------------------
CREATE TABLE `audit_logs` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `user_id` BIGINT UNSIGNED NULL DEFAULT NULL,
  `action` VARCHAR(80) NOT NULL,
  `entity_type` VARCHAR(60) NOT NULL,
  `entity_id` BIGINT UNSIGNED NULL DEFAULT NULL,
  `ip_address` VARCHAR(45) NULL DEFAULT NULL,
  `metadata` JSON NULL DEFAULT NULL,
  `created_at` TIMESTAMP NULL DEFAULT NULL,
  `updated_at` TIMESTAMP NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `audit_logs_action_created_at_index` (`action`, `created_at`),
  KEY `audit_logs_user_id_foreign` (`user_id`),
  CONSTRAINT `audit_logs_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ----------------------------------------------------------------------------
-- Seed Data (Password for all demo accounts: password123)
-- ----------------------------------------------------------------------------
INSERT INTO `users` (`id`, `name`, `email`, `email_verified_at`, `password`, `role`, `is_active`, `remember_token`, `created_at`, `updated_at`) VALUES
(1, 'Md. Bulbul Hasan', 'admin@bms-demo.com', NOW(), '$2y$12$8r1M650dznCknId5zT3v6emdugCcUwpzO4MC/K/UjcssJfj2893vW', 'admin', 1, NULL, NOW(), NOW()),
(2, 'Nusrat Jahan', 'staff@bms-demo.com', NOW(), '$2y$12$8r1M650dznCknId5zT3v6emdugCcUwpzO4MC/K/UjcssJfj2893vW', 'staff', 1, NULL, NOW(), NOW()),
(3, 'Arifur Rahman', 'arifur@example.com', NOW(), '$2y$12$8r1M650dznCknId5zT3v6emdugCcUwpzO4MC/K/UjcssJfj2893vW', 'customer', 1, NULL, NOW(), NOW()),
(4, 'Farhana Yasmin', 'farhana@example.com', NOW(), '$2y$12$8r1M650dznCknId5zT3v6emdugCcUwpzO4MC/K/UjcssJfj2893vW', 'customer', 1, NULL, NOW(), NOW()),
(5, 'Tanvir Ahmed', 'tanvir@example.com', NOW(), '$2y$12$8r1M650dznCknId5zT3v6emdugCcUwpzO4MC/K/UjcssJfj2893vW', 'customer', 1, NULL, NOW(), NOW());

INSERT INTO `customers` (`id`, `user_id`, `customer_code`, `phone`, `address`, `nid_number`, `date_of_birth`, `kyc_status`, `created_at`, `updated_at`) VALUES
(1, 3, 'CUS-1001', '+8801711-223344', 'House 14, Road 6, Dhanmondi, Dhaka', '1995269100011', '1995-04-18', 'verified', NOW(), NOW()),
(2, 4, 'CUS-1002', '+8801812-334455', 'Sector 7, Uttara, Dhaka', '1997269100022', '1997-09-12', 'verified', NOW(), NOW()),
(3, 5, 'CUS-1003', '+8801913-445566', 'Agrabad C/A, Chattogram', '1993269100033', '1993-11-05', 'pending', NOW(), NOW());

INSERT INTO `accounts` (`id`, `customer_id`, `account_number`, `account_type`, `balance`, `currency`, `status`, `created_at`, `updated_at`) VALUES
(1, 1, 'BMS-10010001', 'savings', 125500.00, 'BDT', 'active', NOW(), NOW()),
(2, 1, 'BMS-10010002', 'checking', 34250.00, 'BDT', 'active', NOW(), NOW()),
(3, 2, 'BMS-10020001', 'savings', 88400.00, 'BDT', 'active', NOW(), NOW()),
(4, 3, 'BMS-10030001', 'fixed_deposit', 250000.00, 'BDT', 'active', NOW(), NOW());

INSERT INTO `transactions` (`id`, `reference_no`, `account_id`, `related_account_id`, `performed_by`, `type`, `amount`, `balance_before`, `balance_after`, `description`, `status`, `created_at`, `updated_at`) VALUES
(1, 'TXN-20260001', 1, NULL, 2, 'deposit', 140000.00, 0.00, 140000.00, 'Initial savings deposit at Dhanmondi Branch', 'completed', NOW(), NOW()),
(2, 'TXN-20260002', 1, NULL, 2, 'withdrawal', 4500.00, 140000.00, 135500.00, 'Counter cash withdrawal', 'completed', NOW(), NOW()),
(3, 'TXN-20260003-OUT', 1, 3, 3, 'transfer_out', 10000.00, 135500.00, 125500.00, 'Transfer to BMS-10020001', 'completed', NOW(), NOW()),
(4, 'TXN-20260003-IN', 3, 1, 3, 'transfer_in', 10000.00, 78400.00, 88400.00, 'Transfer from BMS-10010001', 'completed', NOW(), NOW()),
(5, 'TXN-20260004', 2, NULL, 2, 'deposit', 34250.00, 0.00, 34250.00, 'Checking account opening deposit', 'completed', NOW(), NOW());

INSERT INTO `audit_logs` (`id`, `user_id`, `action`, `entity_type`, `entity_id`, `ip_address`, `metadata`, `created_at`, `updated_at`) VALUES
(1, 1, 'system.seeded', 'System', NULL, '127.0.0.1', '{"note": "Initial BMS evaluation dataset seeded"}', NOW(), NOW()),
(2, 2, 'account.opened', 'Account', 1, '127.0.0.1', '{"account_number": "BMS-10010001"}', NOW(), NOW());

SET FOREIGN_KEY_CHECKS = 1;
