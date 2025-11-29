-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Nov 29, 2025 at 06:47 PM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `pos`
--

-- --------------------------------------------------------

--
-- Table structure for table `categories`
--

CREATE TABLE `categories` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(100) NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `role_permission_user_id` varchar(50) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `categories`
--

INSERT INTO `categories` (`id`, `name`, `user_id`, `role_permission_user_id`, `created_at`, `updated_at`) VALUES
(2, 'Powder Milk', 2, NULL, '2025-10-16 11:08:48', '2025-10-16 11:08:48'),
(3, 'sampoo', 2, NULL, '2025-10-16 11:09:06', '2025-10-16 11:09:06'),
(7, 'ATTA', 2, NULL, '2025-10-16 11:09:31', '2025-10-16 11:09:31'),
(8, 'Suger', 2, NULL, '2025-10-16 11:12:02', '2025-10-16 11:12:02'),
(12, 'jali', 2, NULL, '2025-11-08 01:08:56', '2025-11-08 01:08:56'),
(18, 'Noodlesss', 3, NULL, '2025-11-15 07:56:09', '2025-11-15 07:56:16'),
(36, 'ATTA', 3, NULL, '2025-11-19 21:27:02', '2025-11-19 21:27:02'),
(41, 'kamrul', 3, NULL, '2025-11-19 21:58:49', '2025-11-19 21:58:59'),
(44, 'superadmin', 3, NULL, '2025-11-28 07:38:00', '2025-11-28 07:38:00'),
(47, 'suger', 8, NULL, '2025-11-29 11:35:52', '2025-11-29 11:37:44'),
(50, 'chips', 8, NULL, '2025-11-29 11:43:35', '2025-11-29 11:43:35'),
(51, 'saban', 8, NULL, '2025-11-29 11:43:47', '2025-11-29 11:43:47');

-- --------------------------------------------------------

--
-- Table structure for table `customers`
--

CREATE TABLE `customers` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `mobile` varchar(255) DEFAULT NULL,
  `address` longtext DEFAULT NULL,
  `city` varchar(255) DEFAULT NULL,
  `country` varchar(255) DEFAULT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `role_permission_user_id` varchar(60) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `customers`
--

INSERT INTO `customers` (`id`, `name`, `email`, `mobile`, `address`, `city`, `country`, `user_id`, `role_permission_user_id`, `created_at`, `updated_at`) VALUES
(2, 'Nina Howe', 'vycugud@mailinator.com', '+1 (714) 988-7794', 'Minus unde sit nulla', 'Cum eos rerum earum', 'Facere natus quidem', 2, NULL, '2025-11-08 01:12:34', '2025-11-08 01:12:34'),
(4, 'Sean Mccormick', 'caduved@mailinator.com', '+1 (421) 631-2428', 'Mollitia iste molest', 'Beatae consequatur', 'Cillum sint dolore e', 2, NULL, '2025-11-08 01:13:37', '2025-11-08 01:14:24'),
(5, 'Gay Camacho', 'qufyk@mailinator.com', '0189765430', 'Ea Nam earum minus h', 'Numquam rerum aut co', 'Voluptas ex ducimus', 2, NULL, '2025-11-08 01:51:36', '2025-11-08 01:51:36'),
(6, 'Jerome Bird', 'dehezudy@mailinator.com', '+1 (514) 862-9208', 'Est ea nulla expedit', 'Est tempora aut vel', 'Quis et sunt vitae v', 3, NULL, '2025-11-15 07:57:29', '2025-11-15 07:57:29'),
(9, 'Leonard Myers', 'gyqab@mailinator.com', '+1 (663) 428-3281', 'Nobis ut sint rerum', 'Omnis dolore laborum', 'Qui quaerat exercita', 3, NULL, '2025-11-28 08:07:14', '2025-11-28 08:07:14'),
(14, 'Aline Wise', 'jopi@mailinator.com', '+1 (567) 853-8451', 'Quam adipisicing mol', 'Qui quod omnis nihil', 'Voluptas velit neces', 8, '53', '2025-11-29 11:38:22', '2025-11-29 11:38:22');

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
(15, '2014_10_12_000000_create_users_table', 1),
(16, '2014_10_12_100000_create_password_reset_tokens_table', 1),
(17, '2019_08_19_000000_create_failed_jobs_table', 1),
(18, '2019_12_14_000001_create_personal_access_tokens_table', 1),
(19, '2025_09_03_181033_create_categories_table', 1),
(20, '2025_09_12_163344_create_customers_table', 1),
(21, '2025_09_26_123032_create_permission_tables', 1),
(22, '2025_10_22_041025_add_created_by_to_role_has_permissions_table', 2),
(23, '2025_10_22_041238_add_created_by_to_role_has_permissions_table', 2),
(25, '2025_10_31_130729_create_user_role_permission_lists_table', 3),
(26, '2025_11_01_081829_add_is_admin_to_users_table', 4),
(27, '2025_11_01_082726_add_is_admin_to_users_table', 4),
(28, '2025_11_06_040754_create_vendor_menu_permissions_table', 5);

-- --------------------------------------------------------

--
-- Table structure for table `model_has_permissions`
--

CREATE TABLE `model_has_permissions` (
  `permission_id` bigint(20) UNSIGNED NOT NULL,
  `model_type` varchar(255) NOT NULL,
  `model_id` bigint(20) UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `model_has_roles`
--

CREATE TABLE `model_has_roles` (
  `role_id` bigint(20) UNSIGNED NOT NULL,
  `model_type` varchar(255) NOT NULL,
  `model_id` bigint(20) UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `model_has_roles`
--

INSERT INTO `model_has_roles` (`role_id`, `model_type`, `model_id`) VALUES
(13, 'App\\Models\\UserRolePermissionList', 43),
(13, 'App\\Models\\UserRolePermissionList', 46),
(13, 'App\\Models\\UserRolePermissionList', 50),
(13, 'App\\Models\\UserRolePermissionList', 52),
(13, 'App\\Models\\UserRolePermissionList', 53),
(14, 'App\\Models\\UserRolePermissionList', 45),
(14, 'App\\Models\\UserRolePermissionList', 48);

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
-- Table structure for table `permissions`
--

CREATE TABLE `permissions` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `guard_name` varchar(255) NOT NULL,
  `group_name` varchar(255) DEFAULT NULL,
  `created_by` bigint(20) UNSIGNED DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `permissions`
--

INSERT INTO `permissions` (`id`, `name`, `guard_name`, `group_name`, `created_by`, `created_at`, `updated_at`) VALUES
(22, 'category.store', 'web', 'category', 3, '2025-11-15 04:03:47', '2025-11-15 04:03:47'),
(23, 'category.edit', 'web', 'category', 3, '2025-11-15 04:04:11', '2025-11-15 04:04:11'),
(24, 'category.delete', 'web', 'category', 3, '2025-11-15 04:04:27', '2025-11-15 04:04:27'),
(29, 'category.menu', 'web', 'category', 3, '2025-11-15 08:25:56', '2025-11-15 08:25:56'),
(33, 'customer.menu', 'web', 'customer', 3, '2025-11-28 09:39:07', '2025-11-28 09:39:07'),
(34, 'customer.store', 'web', 'customer', 3, '2025-11-28 09:39:52', '2025-11-28 09:39:52'),
(35, 'customer.edit', 'web', 'customer', 3, '2025-11-28 09:40:05', '2025-11-28 09:40:05'),
(36, 'customer.delete', 'web', 'customer', 3, '2025-11-28 09:40:28', '2025-11-28 09:40:28');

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
-- Table structure for table `roles`
--

CREATE TABLE `roles` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `created_by` bigint(20) UNSIGNED DEFAULT NULL,
  `guard_name` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `roles`
--

INSERT INTO `roles` (`id`, `name`, `created_by`, `guard_name`, `created_at`, `updated_at`) VALUES
(13, 'Accountant', 3, 'web', '2025-11-15 04:05:04', '2025-11-15 04:05:04'),
(14, 'Operator', 3, 'web', '2025-11-15 04:05:10', '2025-11-15 04:05:10');

-- --------------------------------------------------------

--
-- Table structure for table `role_has_permissions`
--

CREATE TABLE `role_has_permissions` (
  `permission_id` bigint(20) UNSIGNED NOT NULL,
  `role_id` bigint(20) UNSIGNED NOT NULL,
  `created_by` bigint(20) UNSIGNED DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `role_has_permissions`
--

INSERT INTO `role_has_permissions` (`permission_id`, `role_id`, `created_by`) VALUES
(22, 14, 2),
(23, 14, 2),
(24, 14, 2),
(29, 14, 2),
(24, 13, 8),
(29, 13, 8),
(33, 13, 8),
(35, 13, 8);

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `firstName` varchar(50) DEFAULT NULL,
  `lastName` varchar(50) DEFAULT NULL,
  `email` varchar(50) DEFAULT NULL,
  `mobile` varchar(50) DEFAULT NULL,
  `password` varchar(255) DEFAULT NULL,
  `photo` varchar(500) DEFAULT NULL,
  `is_admin` tinyint(4) DEFAULT NULL COMMENT 'superadmin=1, user=2, inactive = 0',
  `otp` varchar(10) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `firstName`, `lastName`, `email`, `mobile`, `password`, `photo`, `is_admin`, `otp`, `created_at`, `updated_at`) VALUES
(2, 'Md Mashum Iftear', 'Khan', 'masum@gmail.com', '01538309325', '$2y$10$W5XM.DR42KxGH9MriLXdiOH/aPrCTE2EN/d.5EDPLtR2ix7nZr/xa', '/backend/asset/img/profile/1764418971_2.jpeg', 0, '16762', '2025-10-12 02:07:32', '2025-11-29 11:03:48'),
(3, 'Md Mashum Arafat', 'Noor', 'superadmin@example.com', '01920797782', '$2y$10$tc8sfNipKfeZkaO2YVMMBu9u3UtQ6yE4wRojQkOmmQsq0kmi/8H8O', '/backend/asset/img/profile/1764413779_3.jpeg', 1, NULL, '2025-11-01 02:53:12', '2025-11-29 06:22:07'),
(7, 'Saidul Islam', 'Sheik', 'saidul@gmail.com', '01940897785', '$2y$10$NRej2bRq07xfNbbS/e691.GLgvKrGg5y/dGYqw/k3tTM36U9C/7K.', NULL, 0, '0', '2025-11-19 22:02:55', '2025-11-29 02:08:08'),
(8, 'yamim', 'arafat Noor', 'yamim@gmail.com', '01950897763', '$2y$10$cKpDnjO.5c3TZkZ86rVkDe3U9h.RdVfafjnTbXHN405PzYT/bElYq', NULL, 2, '0', '2025-11-29 11:00:47', '2025-11-29 17:06:36');

-- --------------------------------------------------------

--
-- Table structure for table `user_role_permission_lists`
--

CREATE TABLE `user_role_permission_lists` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) DEFAULT NULL,
  `password` varchar(255) DEFAULT NULL,
  `email` varchar(255) NOT NULL,
  `mobile` varchar(255) DEFAULT NULL,
  `photo` varchar(255) DEFAULT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `role` varchar(50) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `user_role_permission_lists`
--

INSERT INTO `user_role_permission_lists` (`id`, `name`, `password`, `email`, `mobile`, `photo`, `user_id`, `role`, `created_at`, `updated_at`) VALUES
(45, 'Kasimir Paul', '$2y$10$D8GNjyoNvOX1u.tq4q2z0.wfUnTFnccRf3jmhlYR888pX25VXMZAe', 'cemabu@mailinator.com', 'Harum iste error ver', 'uploads/admin_photos/1763228349_Screenshot 2025-11-15 224543.png', 2, 'Operator', '2025-11-15 17:39:09', '2025-11-15 11:39:09'),
(46, 'Armand Day', '$2y$10$Xyyp56lKWkAIqDcDVKY3..j2D1GUwz3Fqs6gU.VoPcbshO/C8Y1Dm', 'fikan@mailinator.com', 'Odit sed rerum minim', 'uploads/admin_photos/1763228453_Screenshot 2025-11-15 224543.png', 2, 'Accountant', '2025-11-15 17:40:53', '2025-11-15 11:40:53'),
(48, 'Heidi Jackson', '$2y$10$.jEaXpr9fA9fY5IFujArYuFQFYqKVGHZaznryuwXVCsFkqPT3dJje', 'xepy@mailinator.com', 'Omnis officiis in do', 'uploads/admin_photos/1763316484_Screenshot 2025-11-16 150234.png', 2, 'Operator', '2025-11-16 18:08:04', '2025-11-16 12:08:04'),
(53, 'Yasin Arafat Noor', '$2y$10$yX6w.KmdLjjlR0dCz.ctpeercTEeDyHvxRIneYyhEulpVLQ5qpFrC', 'yasin@gmail.com', '01970985548', 'uploads/admin_photos/1764437638_download.jpeg', 8, 'Accountant', '2025-11-29 17:33:59', '2025-11-29 11:33:59');

-- --------------------------------------------------------

--
-- Table structure for table `vendor_menu_permissions`
--

CREATE TABLE `vendor_menu_permissions` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL COMMENT 'Vendor user ID from users table',
  `permission_id` bigint(20) UNSIGNED NOT NULL COMMENT 'Permission ID',
  `created_by` bigint(20) UNSIGNED DEFAULT NULL COMMENT 'Super admin who granted',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `vendor_menu_permissions`
--

INSERT INTO `vendor_menu_permissions` (`id`, `user_id`, `permission_id`, `created_by`, `created_at`, `updated_at`) VALUES
(100, 8, 22, 3, '2025-11-29 11:45:17', '2025-11-29 11:45:17'),
(101, 8, 23, 3, '2025-11-29 11:45:17', '2025-11-29 11:45:17'),
(102, 8, 24, 3, '2025-11-29 11:45:17', '2025-11-29 11:45:17'),
(103, 8, 29, 3, '2025-11-29 11:45:17', '2025-11-29 11:45:17'),
(104, 8, 33, 3, '2025-11-29 11:45:17', '2025-11-29 11:45:17'),
(105, 8, 34, 3, '2025-11-29 11:45:17', '2025-11-29 11:45:17'),
(106, 8, 35, 3, '2025-11-29 11:45:17', '2025-11-29 11:45:17'),
(107, 8, 36, 3, '2025-11-29 11:45:17', '2025-11-29 11:45:17');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `categories`
--
ALTER TABLE `categories`
  ADD PRIMARY KEY (`id`),
  ADD KEY `categories_user_id_foreign` (`user_id`);

--
-- Indexes for table `customers`
--
ALTER TABLE `customers`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `customers_email_unique` (`email`),
  ADD KEY `customers_user_id_foreign` (`user_id`);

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
-- Indexes for table `model_has_permissions`
--
ALTER TABLE `model_has_permissions`
  ADD PRIMARY KEY (`permission_id`,`model_id`,`model_type`),
  ADD KEY `model_has_permissions_model_id_model_type_index` (`model_id`,`model_type`);

--
-- Indexes for table `model_has_roles`
--
ALTER TABLE `model_has_roles`
  ADD PRIMARY KEY (`role_id`,`model_id`,`model_type`),
  ADD KEY `model_has_roles_model_id_model_type_index` (`model_id`,`model_type`);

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
  ADD UNIQUE KEY `permissions_name_guard_name_unique` (`name`,`guard_name`),
  ADD KEY `permissions_created_by_foreign` (`created_by`);

--
-- Indexes for table `personal_access_tokens`
--
ALTER TABLE `personal_access_tokens`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `personal_access_tokens_token_unique` (`token`),
  ADD KEY `personal_access_tokens_tokenable_type_tokenable_id_index` (`tokenable_type`,`tokenable_id`);

--
-- Indexes for table `roles`
--
ALTER TABLE `roles`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `roles_name_guard_name_unique` (`name`,`guard_name`),
  ADD KEY `roles_created_by_foreign` (`created_by`);

--
-- Indexes for table `role_has_permissions`
--
ALTER TABLE `role_has_permissions`
  ADD PRIMARY KEY (`permission_id`,`role_id`) USING BTREE,
  ADD KEY `role_has_permissions_role_id_foreign` (`role_id`) USING BTREE,
  ADD KEY `role_has_permissions_created_by_foreign` (`created_by`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `users_email_unique` (`email`);

--
-- Indexes for table `user_role_permission_lists`
--
ALTER TABLE `user_role_permission_lists`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `user_role_permission_lists_email_unique` (`email`),
  ADD KEY `user_role_permission_lists_user_id_foreign` (`user_id`);

--
-- Indexes for table `vendor_menu_permissions`
--
ALTER TABLE `vendor_menu_permissions`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `vendor_menu_unique` (`user_id`,`permission_id`),
  ADD KEY `vendor_menu_permissions_permission_id_foreign` (`permission_id`),
  ADD KEY `vendor_menu_permissions_created_by_foreign` (`created_by`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `categories`
--
ALTER TABLE `categories`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=52;

--
-- AUTO_INCREMENT for table `customers`
--
ALTER TABLE `customers`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- AUTO_INCREMENT for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=29;

--
-- AUTO_INCREMENT for table `permissions`
--
ALTER TABLE `permissions`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=37;

--
-- AUTO_INCREMENT for table `personal_access_tokens`
--
ALTER TABLE `personal_access_tokens`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `roles`
--
ALTER TABLE `roles`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `user_role_permission_lists`
--
ALTER TABLE `user_role_permission_lists`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=54;

--
-- AUTO_INCREMENT for table `vendor_menu_permissions`
--
ALTER TABLE `vendor_menu_permissions`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=108;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `categories`
--
ALTER TABLE `categories`
  ADD CONSTRAINT `categories_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`);

--
-- Constraints for table `customers`
--
ALTER TABLE `customers`
  ADD CONSTRAINT `customers_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON UPDATE CASCADE;

--
-- Constraints for table `model_has_permissions`
--
ALTER TABLE `model_has_permissions`
  ADD CONSTRAINT `model_has_permissions_permission_id_foreign` FOREIGN KEY (`permission_id`) REFERENCES `permissions` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `model_has_roles`
--
ALTER TABLE `model_has_roles`
  ADD CONSTRAINT `model_has_roles_role_id_foreign` FOREIGN KEY (`role_id`) REFERENCES `roles` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `permissions`
--
ALTER TABLE `permissions`
  ADD CONSTRAINT `permissions_created_by_foreign` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `roles`
--
ALTER TABLE `roles`
  ADD CONSTRAINT `roles_created_by_foreign` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `role_has_permissions`
--
ALTER TABLE `role_has_permissions`
  ADD CONSTRAINT `role_has_permissions_created_by_foreign` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `role_has_permissions_permission_id_foreign` FOREIGN KEY (`permission_id`) REFERENCES `permissions` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `role_has_permissions_role_id_foreign` FOREIGN KEY (`role_id`) REFERENCES `roles` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `user_role_permission_lists`
--
ALTER TABLE `user_role_permission_lists`
  ADD CONSTRAINT `user_role_permission_lists_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON UPDATE CASCADE;

--
-- Constraints for table `vendor_menu_permissions`
--
ALTER TABLE `vendor_menu_permissions`
  ADD CONSTRAINT `vendor_menu_permissions_created_by_foreign` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `vendor_menu_permissions_permission_id_foreign` FOREIGN KEY (`permission_id`) REFERENCES `permissions` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `vendor_menu_permissions_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
