-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Sep 02, 2025 at 07:14 PM
-- Server version: 5.7.23-23
-- PHP Version: 8.1.33

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `adrizhnr_adrizaa_db`
--

-- --------------------------------------------------------

--
-- Table structure for table `agents`
--

CREATE TABLE `agents` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `parent_id` bigint(20) UNSIGNED DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `agents`
--

INSERT INTO `agents` (`id`, `user_id`, `parent_id`, `created_at`, `updated_at`) VALUES
(15, 26, NULL, '2025-07-02 10:50:25', '2025-07-02 10:50:25'),
(20, 37, 26, '2025-07-18 14:45:55', '2025-07-18 14:45:55'),
(21, 38, 26, '2025-07-18 14:49:46', '2025-07-18 14:49:46'),
(22, 39, 26, '2025-07-18 14:51:32', '2025-07-18 14:51:32'),
(23, 40, 26, '2025-07-18 14:53:40', '2025-07-18 14:53:40'),
(24, 41, 26, '2025-07-18 14:55:26', '2025-07-18 14:55:26');

-- --------------------------------------------------------

--
-- Table structure for table `commissions`
--

CREATE TABLE `commissions` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `investment_id` bigint(20) UNSIGNED NOT NULL,
  `agent_id` bigint(20) UNSIGNED NOT NULL,
  `amount` decimal(15,2) NOT NULL,
  `level` int(11) NOT NULL DEFAULT '0',
  `month` date NOT NULL,
  `settled_at` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `failed_jobs`
--

CREATE TABLE `failed_jobs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `uuid` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `connection` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `queue` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `exception` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `fund_requests`
--

CREATE TABLE `fund_requests` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `amount` decimal(10,2) NOT NULL,
  `screenshot` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `status` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'pending',
  `payment_id` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_by` bigint(20) UNSIGNED DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `interest_vouchers`
--

CREATE TABLE `interest_vouchers` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `investment_id` bigint(20) UNSIGNED NOT NULL,
  `investor_id` bigint(20) UNSIGNED NOT NULL,
  `interest_amount` decimal(12,2) NOT NULL,
  `month` date NOT NULL,
  `settled` tinyint(1) NOT NULL DEFAULT '0',
  `closed_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `investments`
--

CREATE TABLE `investments` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `investor_id` bigint(20) UNSIGNED NOT NULL,
  `plan_id` bigint(20) UNSIGNED NOT NULL,
  `amount` decimal(15,2) NOT NULL,
  `invested_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `closed_at` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `payment_screenshot` text COLLATE utf8mb4_unicode_ci,
  `status` enum('pending','approved','rejected') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'pending'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `investors`
--

CREATE TABLE `investors` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `agent_id` bigint(20) UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `logs`
--

CREATE TABLE `logs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `ip_address` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `sysinfo` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `action_perform` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `migrations`
--

CREATE TABLE `migrations` (
  `id` int(10) UNSIGNED NOT NULL,
  `migration` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `batch` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `migrations`
--

INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
(1, '2014_10_12_100000_create_password_resets_table', 1),
(2, '2019_08_19_000000_create_failed_jobs_table', 1),
(3, '2019_12_14_000001_create_personal_access_tokens_table', 1),
(4, '2024_10_23_052654_create_logs_table', 1),
(5, '2025_05_26_123742_create_users_table', 1),
(6, '2025_05_26_123757_create_agents_table', 1),
(7, '2025_05_26_123811_create_investors_table', 1),
(8, '2025_05_26_123829_create_plans_table', 1),
(9, '2025_05_26_123856_create_investments_table', 1),
(10, '2025_05_26_132016_create_commissions_table', 1),
(11, '2025_05_29_075750_create_interest_vouchers_table', 1),
(12, '2025_07_01_155116_add_is_active_to_users_table', 2),
(13, '2025_07_01_163131_add_status_and_payment_screenshot_to_investments_table', 3),
(14, '2025_07_12_170313_create_fund_requests_table', 4),
(15, '2025_07_13_120714_add_fund_wallet_to_users_table', 5),
(16, '2025_07_14_152919_create_withdrawals_table', 6),
(17, '2025_07_15_151309_create_topups_table', 7),
(18, '2025_07_16_202303_create_voucher_settlements_table', 8),
(19, '2025_07_16_210924_create_upline_commissions_table', 9);

-- --------------------------------------------------------

--
-- Table structure for table `password_resets`
--

CREATE TABLE `password_resets` (
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `token` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `personal_access_tokens`
--

CREATE TABLE `personal_access_tokens` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `tokenable_type` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `tokenable_id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `token` varchar(64) COLLATE utf8mb4_unicode_ci NOT NULL,
  `abilities` text COLLATE utf8mb4_unicode_ci,
  `last_used_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `plans`
--

CREATE TABLE `plans` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` text COLLATE utf8mb4_unicode_ci,
  `min_investment` decimal(15,2) NOT NULL DEFAULT '0.00',
  `max_investment` decimal(15,2) DEFAULT NULL,
  `roi_percentage` decimal(5,2) NOT NULL DEFAULT '0.00',
  `duration_days` int(11) NOT NULL DEFAULT '30',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `plans`
--

INSERT INTO `plans` (`id`, `name`, `description`, `min_investment`, `max_investment`, `roi_percentage`, `duration_days`, `created_at`, `updated_at`) VALUES
(1, 'Plan A', 'Plan A', 10000.00, NULL, 3.00, 12, '2025-06-04 14:44:36', '2025-07-03 11:08:59'),
(2, 'Plan B', 'Plan B', 10000.00, NULL, 8.00, 25, '2025-06-05 07:04:54', '2025-07-03 11:09:06');

-- --------------------------------------------------------

--
-- Table structure for table `topups`
--

CREATE TABLE `topups` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `plan_id` bigint(20) UNSIGNED NOT NULL,
  `amount` decimal(15,2) NOT NULL,
  `invested_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `created_by` bigint(20) UNSIGNED DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `closed_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `upline_commissions`
--

CREATE TABLE `upline_commissions` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `topup_id` bigint(20) UNSIGNED NOT NULL,
  `from_user_id` bigint(20) UNSIGNED NOT NULL,
  `to_user_id` bigint(20) UNSIGNED NOT NULL,
  `level` int(11) NOT NULL,
  `percentage` decimal(5,2) NOT NULL,
  `amount` decimal(12,2) NOT NULL,
  `date` date NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `password` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `role` enum('admin','agent','investor') COLLATE utf8mb4_unicode_ci NOT NULL,
  `mobile` varchar(20) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `gurdian` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `dob` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `gender` varchar(20) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `country` varchar(50) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `state` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `ifsc` varchar(50) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `bnk_nm` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `branch` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `acc_no` varchar(50) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `acc_nm` varchar(50) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `acc_type` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `pan_no` varchar(50) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `referral_code` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `parent_id` int(11) DEFAULT NULL,
  `created_by` int(11) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `fund_wallet` decimal(10,2) NOT NULL DEFAULT '0.00',
  `working_wallet` decimal(10,2) NOT NULL DEFAULT '0.00'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `user_id`, `name`, `email`, `is_active`, `password`, `role`, `mobile`, `gurdian`, `dob`, `gender`, `country`, `state`, `ifsc`, `bnk_nm`, `branch`, `acc_no`, `acc_nm`, `acc_type`, `pan_no`, `referral_code`, `parent_id`, `created_by`, `created_at`, `email_verified_at`, `updated_at`, `fund_wallet`, `working_wallet`) VALUES
(1, 'ADMN00001', 'Admin', 'unitedadrizaa@gmail.com', 1, '$2y$12$P4W.FhA1TrCN5Oj2kwbGAe0QmS1n7INMKz3OJGr723.6F5ji0CPmK', 'admin', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2025-06-04 14:23:08', NULL, '2025-06-05 06:52:43', 0.00, 0.00),
(42, 'AU856716', 'Koushik Ruidas', 'koushikruidas97@gmail.com', 1, '$2y$10$4yeChFru/c0pAKS1aNSw5u.t.egUoR8Zv9Shbs6y9dIid9Y0olYYS', 'agent', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'BJQ9EVNE', NULL, NULL, '2025-07-20 17:14:34', '2025-07-20 17:14:34', '2025-07-20 17:14:34', 0.00, 0.00),
(43, 'AU623308', 'NVSG ASSOCIATES', 'surajkumar12001@gmail.com', 1, '$2y$10$A0BlqYpmUolZ9j08Zvg1zOJfeBWmzbgB22rXw2/ATQjx8O5wzC9FG', 'agent', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'NTLXKURM', NULL, NULL, '2025-07-20 17:18:25', '2025-07-20 17:18:25', '2025-07-20 17:18:25', 0.00, 0.00),
(44, 'AU136048', 'NVSG ASSOCIATES', 'surajkumar12001@gmail.com', 1, '$2y$10$iaOYqQTfI5F.UcwTOAmH4.MCniAue3gHZwuI6ouIi6NFlwkkHgQM.', 'agent', '8287935670', NULL, NULL, NULL, 'India', 'Delhi', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'O5XCCSNT', 43, 43, '2025-07-20 17:20:15', NULL, '2025-07-20 17:20:15', 0.00, 0.00),
(45, 'AU110738', 'NVSG ASSOCIATES', 'surajkumar12001@gmail.com', 1, '$2y$10$qq0okQ4VTL.vW6HeWcr/iuVIz4JFfUcxzsafFpL33QrN8tEhXbxyy', 'agent', '8287935670', NULL, NULL, NULL, 'Antarctica', 'Daman and Diu', NULL, NULL, NULL, NULL, NULL, NULL, NULL, '90TOXJW6', 43, 43, '2025-07-20 17:20:41', NULL, '2025-07-20 17:20:41', 0.00, 0.00),
(46, 'AU213818', 'NVSG ASSOCIATES', 'surajkumar12001@gmail.com', 1, '$2y$10$bciofK.izuntPt7YDl3pnOcvhFJKscF7LjhkgY0RNLfGscasQh/JO', 'agent', '8287935670', NULL, NULL, NULL, 'Antarctica', 'Dadra and Nagar Haveli', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'IXYUEITE', 43, 43, '2025-07-20 17:22:21', NULL, '2025-07-20 17:22:21', 0.00, 0.00),
(47, 'AU167961', 'NVSG ASSOCIATES', 'surajkumar12001@gmail.com', 1, '$2y$10$XhT9Gg29s0Kj2/Z.JatTF.mq.grZkCwU752HzsasTw9SlfYuLrCNy', 'agent', '8287935670', NULL, NULL, NULL, 'Antigua And Barbuda', 'Daman and Diu', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'ZDNQI9XS', 43, 43, '2025-07-20 17:22:48', NULL, '2025-07-20 17:22:48', 0.00, 0.00),
(48, 'AU899452', 'NVSG ASSOCIATES', 'surajkumar12001@gmail.com', 1, '$2y$10$0AV.VSDGOOUz7GHT4cnOieK/09LT1pzDonyhNR/S/BPQsoP1gSySK', 'agent', '8287935670', NULL, NULL, NULL, 'Antarctica', 'Daman and Diu', NULL, NULL, NULL, NULL, NULL, NULL, NULL, '4X7PDIOA', 43, 43, '2025-07-20 17:23:05', NULL, '2025-07-20 17:23:05', 0.00, 0.00),
(49, 'AU270943', 'NVSG ASSOCIATES', 'surajkumar12001@gmail.com', 1, '$2y$10$gWLl6diYPqDbf3A.6qbdU.m1PTMeBx3.ruhxQtQdJugBI0HWqEANy', 'agent', '8287935670', NULL, NULL, NULL, 'Antarctica', 'Dadra and Nagar Haveli', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'CLPHPSSV', 43, 43, '2025-07-20 17:23:23', NULL, '2025-07-20 17:23:23', 0.00, 0.00),
(50, 'AU738564', 'NVSG ASSOCIATES', 'surajkumar12001@gmail.com', 1, '$2y$10$mKt36Bfii0PnVgobUmh0Gumr1QtumzweyROX0SzocDofFiyKtYrqm', 'agent', '8287935670', NULL, NULL, NULL, 'Antarctica', 'Dadra and Nagar Haveli', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'HBOVLPJ9', 43, 43, '2025-07-20 17:23:55', NULL, '2025-07-20 17:23:55', 0.00, 0.00),
(51, 'AU782584', 'Naba kumar manna', 'surajkumar12001@gmail.com', 1, '$2y$10$X2BMsEjwT2R9En2O5dH1CuoUx4L0FTtl2DgTcXeyx4BqpF3iCI7Si', 'agent', '8287935670', NULL, NULL, NULL, 'Antigua And Barbuda', 'Dadra and Nagar Haveli', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'XE8RGTHK', 44, 44, '2025-07-20 17:28:26', NULL, '2025-07-20 17:28:26', 0.00, 0.00),
(52, 'AU163779', 'Suraj kumar', 'surajkumar12001@gmail.com', 1, '$2y$10$iZzUx/0k3HwqKlD7sJ/sRe5TNRHYsfGstDQPYk2dbSuE5NbBv85GW', 'agent', '8287935670', NULL, NULL, NULL, 'Antarctica', 'Dadra and Nagar Haveli', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'ATPMV9XH', 44, 44, '2025-07-21 02:02:04', NULL, '2025-07-21 02:02:04', 0.00, 0.00),
(53, 'AU887595', 'Biswajit Mondal', 'biswajitdgp93@gmail.com', 1, '$2y$10$Jg.pTjSwfItsU03655lLIOqNyq0lpB9S3NmZRj8XXI814OvIvzNz.', 'agent', '7501262527', NULL, NULL, NULL, 'Antarctica', 'Dadra and Nagar Haveli', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'MMGYRUJD', 44, 44, '2025-07-21 02:04:24', NULL, '2025-07-21 02:04:24', 0.00, 0.00),
(54, 'AU998406', 'Goutam Dutta', 'goutammmm10@gmail.com', 1, '$2y$10$/Eae7GbF4mKuaVknL48DD.xUs4F.t9n8.EbI/X97wkCWrg84uBfti', 'agent', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'HI8WEQIS', NULL, NULL, '2025-07-21 02:18:25', '2025-07-21 02:18:25', '2025-07-21 02:18:25', 0.00, 0.00),
(55, 'AU362790', 'Goutam Dutta', 'goutammmm10@gmail.com', 1, '$2y$10$QuyruCXHZrrdp4zhh3EJnu4U3.CvuTAOEp84rK3Z.taFsXsz4Ayf.', 'agent', '7903987180', NULL, NULL, NULL, 'Antigua And Barbuda', 'Dadra and Nagar Haveli', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'BH40DINH', 52, 52, '2025-07-21 02:21:06', NULL, '2025-07-21 02:21:06', 0.00, 0.00),
(56, 'AU889453', 'SOUMEN DUBEY', 'soumendubey0508@gmail.com', 1, '$2y$10$lcbPoM16o5bXWMrYQnyrZ.zFdJm8bFr.8RVtE8AEHHATGesukjRaC', 'agent', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'WINWYWPG', NULL, NULL, '2025-07-23 12:42:15', '2025-07-23 12:42:15', '2025-07-23 12:42:15', 0.00, 0.00),
(57, 'AU176820', 'SIKHA MONDAL', 'mondalshikha0@gmail.com', 1, '$2y$10$eXRZPqP7SyERTW2Rol6.3Ob8ATYILezabcUbt6.joumAHhq8a1Mwq', 'agent', '8637306528', NULL, NULL, NULL, 'India', 'West Bengal', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'ULXULHE8', 53, 53, '2025-07-23 13:04:40', NULL, '2025-07-23 13:04:40', 0.00, 0.00),
(58, 'AU618485', 'Dinbandhu pal', 'paldinabandhu1973@gmail.com', 1, '$2y$10$05Fw3051vVY.44HsoKktGeTSX6cQvODZyyu.FvLmOsfbIZoK54Yl.', 'agent', '8918585898', NULL, NULL, NULL, 'India', 'West Bengal', NULL, NULL, NULL, NULL, NULL, NULL, NULL, '4KBWCXXI', 55, 55, '2025-07-23 13:25:42', NULL, '2025-07-23 13:25:42', 0.00, 0.00);

-- --------------------------------------------------------

--
-- Table structure for table `voucher_settlements`
--

CREATE TABLE `voucher_settlements` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `topup_id` bigint(20) UNSIGNED NOT NULL,
  `month` int(11) NOT NULL,
  `is_settled` tinyint(1) NOT NULL DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `withdrawals`
--

CREATE TABLE `withdrawals` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `agent_id` bigint(20) UNSIGNED NOT NULL,
  `wallet_name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `amount` decimal(10,2) NOT NULL,
  `pay_through` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `bank_name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `acc_name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `acc_no` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `ifsc` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `pan_no` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `redeem_with` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'inr',
  `status` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'pending',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `withdrawals`
--

INSERT INTO `withdrawals` (`id`, `agent_id`, `wallet_name`, `amount`, `pay_through`, `bank_name`, `acc_name`, `acc_no`, `ifsc`, `pan_no`, `redeem_with`, `status`, `created_at`, `updated_at`) VALUES
(1, 26, 'working', 200.00, 'bank', 'RBL', '323232', '6565656', 'BDBL00001Q', 'AQEPK1146R', 'inr', 'pending', '2025-07-14 10:30:37', NULL);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `agents`
--
ALTER TABLE `agents`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `commissions`
--
ALTER TABLE `commissions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `commissions_investment_id_foreign` (`investment_id`),
  ADD KEY `commissions_agent_id_foreign` (`agent_id`);

--
-- Indexes for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`);

--
-- Indexes for table `fund_requests`
--
ALTER TABLE `fund_requests`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fund_requests_user_id_foreign` (`user_id`);

--
-- Indexes for table `interest_vouchers`
--
ALTER TABLE `interest_vouchers`
  ADD PRIMARY KEY (`id`),
  ADD KEY `interest_vouchers_investment_id_foreign` (`investment_id`),
  ADD KEY `interest_vouchers_investor_id_foreign` (`investor_id`);

--
-- Indexes for table `investments`
--
ALTER TABLE `investments`
  ADD PRIMARY KEY (`id`),
  ADD KEY `investments_investor_id_foreign` (`investor_id`),
  ADD KEY `investments_plan_id_foreign` (`plan_id`);

--
-- Indexes for table `investors`
--
ALTER TABLE `investors`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `investors_user_id_unique` (`user_id`),
  ADD KEY `investors_agent_id_foreign` (`agent_id`);

--
-- Indexes for table `logs`
--
ALTER TABLE `logs`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `migrations`
--
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `password_resets`
--
ALTER TABLE `password_resets`
  ADD KEY `password_resets_email_index` (`email`);

--
-- Indexes for table `personal_access_tokens`
--
ALTER TABLE `personal_access_tokens`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `personal_access_tokens_token_unique` (`token`),
  ADD KEY `personal_access_tokens_tokenable_type_tokenable_id_index` (`tokenable_type`,`tokenable_id`);

--
-- Indexes for table `plans`
--
ALTER TABLE `plans`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `plans_name_unique` (`name`);

--
-- Indexes for table `topups`
--
ALTER TABLE `topups`
  ADD PRIMARY KEY (`id`),
  ADD KEY `topups_user_id_foreign` (`user_id`),
  ADD KEY `topups_plan_id_foreign` (`plan_id`);

--
-- Indexes for table `upline_commissions`
--
ALTER TABLE `upline_commissions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `upline_commissions_topup_id_foreign` (`topup_id`),
  ADD KEY `upline_commissions_from_user_id_foreign` (`from_user_id`),
  ADD KEY `upline_commissions_to_user_id_foreign` (`to_user_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `user_id` (`user_id`),
  ADD UNIQUE KEY `referral_code` (`referral_code`);

--
-- Indexes for table `voucher_settlements`
--
ALTER TABLE `voucher_settlements`
  ADD PRIMARY KEY (`id`),
  ADD KEY `voucher_settlements_topup_id_foreign` (`topup_id`);

--
-- Indexes for table `withdrawals`
--
ALTER TABLE `withdrawals`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `agents`
--
ALTER TABLE `agents`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=25;

--
-- AUTO_INCREMENT for table `commissions`
--
ALTER TABLE `commissions`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `fund_requests`
--
ALTER TABLE `fund_requests`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `interest_vouchers`
--
ALTER TABLE `interest_vouchers`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `investments`
--
ALTER TABLE `investments`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT for table `investors`
--
ALTER TABLE `investors`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `logs`
--
ALTER TABLE `logs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=20;

--
-- AUTO_INCREMENT for table `personal_access_tokens`
--
ALTER TABLE `personal_access_tokens`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `plans`
--
ALTER TABLE `plans`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `topups`
--
ALTER TABLE `topups`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `upline_commissions`
--
ALTER TABLE `upline_commissions`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=59;

--
-- AUTO_INCREMENT for table `voucher_settlements`
--
ALTER TABLE `voucher_settlements`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `withdrawals`
--
ALTER TABLE `withdrawals`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `commissions`
--
ALTER TABLE `commissions`
  ADD CONSTRAINT `commissions_agent_id_foreign` FOREIGN KEY (`agent_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `commissions_investment_id_foreign` FOREIGN KEY (`investment_id`) REFERENCES `investments` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `fund_requests`
--
ALTER TABLE `fund_requests`
  ADD CONSTRAINT `fund_requests_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `interest_vouchers`
--
ALTER TABLE `interest_vouchers`
  ADD CONSTRAINT `interest_vouchers_investment_id_foreign` FOREIGN KEY (`investment_id`) REFERENCES `investments` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `interest_vouchers_investor_id_foreign` FOREIGN KEY (`investor_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `investments`
--
ALTER TABLE `investments`
  ADD CONSTRAINT `investments_investor_id_foreign` FOREIGN KEY (`investor_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `investments_plan_id_foreign` FOREIGN KEY (`plan_id`) REFERENCES `plans` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `investors`
--
ALTER TABLE `investors`
  ADD CONSTRAINT `investors_agent_id_foreign` FOREIGN KEY (`agent_id`) REFERENCES `agents` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `investors_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `topups`
--
ALTER TABLE `topups`
  ADD CONSTRAINT `topups_plan_id_foreign` FOREIGN KEY (`plan_id`) REFERENCES `plans` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `topups_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `upline_commissions`
--
ALTER TABLE `upline_commissions`
  ADD CONSTRAINT `upline_commissions_from_user_id_foreign` FOREIGN KEY (`from_user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `upline_commissions_to_user_id_foreign` FOREIGN KEY (`to_user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `upline_commissions_topup_id_foreign` FOREIGN KEY (`topup_id`) REFERENCES `topups` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `voucher_settlements`
--
ALTER TABLE `voucher_settlements`
  ADD CONSTRAINT `voucher_settlements_topup_id_foreign` FOREIGN KEY (`topup_id`) REFERENCES `topups` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
