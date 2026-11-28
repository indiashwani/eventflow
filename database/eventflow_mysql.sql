-- ============================================================================
-- EventFlow SaaS — MySQL / MariaDB Database Dump for Hostinger phpMyAdmin
-- Generated directly from Laravel 11 migrations & DatabaseSeeder
-- Compatible with MySQL 8.0+ / MariaDB 10.4+ (Hostinger Shared & Cloud)
-- ============================================================================

SET NAMES utf8mb4;
SET FOREIGN_KEY_CHECKS = 0;
SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";

-- ----------------------------
-- 1. Table Structures
-- ----------------------------

DROP TABLE IF EXISTS `migrations`;

CREATE TABLE `migrations` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `migration` varchar(255) NOT NULL,
  `batch` int NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

DROP TABLE IF EXISTS `users`;

create table `users` (`id` bigint unsigned not null auto_increment primary key, `name` varchar(255) not null, `email` varchar(255) not null, `phone` varchar(30) null, `role` enum('super_admin', 'organizer', 'staff') not null default 'organizer', `is_active` tinyint(1) not null default '1', `otp_code` varchar(10) null, `otp_expires_at` timestamp null, `email_verified_at` timestamp null, `last_login_at` timestamp null, `password` varchar(255) not null, `remember_token` varchar(100) null, `created_at` timestamp null, `updated_at` timestamp null) default character set utf8mb4 collate 'utf8mb4_unicode_ci' engine = InnoDB;

alter table `users` add unique `users_email_unique`(`email`);

alter table `users` add index `users_phone_index`(`phone`);

alter table `users` add index `users_role_index`(`role`);

alter table `users` add index `users_is_active_index`(`is_active`);

DROP TABLE IF EXISTS `password_reset_tokens`;

create table `password_reset_tokens` (`email` varchar(255) not null, `token` varchar(255) not null, `created_at` timestamp null, primary key (`email`)) default character set utf8mb4 collate 'utf8mb4_unicode_ci' engine = InnoDB;

DROP TABLE IF EXISTS `sessions`;

create table `sessions` (`id` varchar(255) not null, `user_id` bigint unsigned null, `ip_address` varchar(45) null, `user_agent` text null, `payload` longtext not null, `last_activity` int not null, primary key (`id`)) default character set utf8mb4 collate 'utf8mb4_unicode_ci' engine = InnoDB;

alter table `sessions` add index `sessions_user_id_index`(`user_id`);

alter table `sessions` add index `sessions_last_activity_index`(`last_activity`);

DROP TABLE IF EXISTS `cache`;

create table `cache` (`key` varchar(255) not null, `value` mediumtext not null, `expiration` int not null, primary key (`key`)) default character set utf8mb4 collate 'utf8mb4_unicode_ci' engine = InnoDB;

DROP TABLE IF EXISTS `cache_locks`;

create table `cache_locks` (`key` varchar(255) not null, `owner` varchar(255) not null, `expiration` int not null, primary key (`key`)) default character set utf8mb4 collate 'utf8mb4_unicode_ci' engine = InnoDB;

DROP TABLE IF EXISTS `jobs`;

create table `jobs` (`id` bigint unsigned not null auto_increment primary key, `queue` varchar(255) not null, `payload` longtext not null, `attempts` tinyint unsigned not null, `reserved_at` int unsigned null, `available_at` int unsigned not null, `created_at` int unsigned not null) default character set utf8mb4 collate 'utf8mb4_unicode_ci' engine = InnoDB;

alter table `jobs` add index `jobs_queue_index`(`queue`);

DROP TABLE IF EXISTS `job_batches`;

create table `job_batches` (`id` varchar(255) not null, `name` varchar(255) not null, `total_jobs` int not null, `pending_jobs` int not null, `failed_jobs` int not null, `failed_job_ids` longtext not null, `options` mediumtext null, `cancelled_at` int null, `created_at` int not null, `finished_at` int null, primary key (`id`)) default character set utf8mb4 collate 'utf8mb4_unicode_ci' engine = InnoDB;

DROP TABLE IF EXISTS `failed_jobs`;

create table `failed_jobs` (`id` bigint unsigned not null auto_increment primary key, `uuid` varchar(255) not null, `connection` text not null, `queue` text not null, `payload` longtext not null, `exception` longtext not null, `failed_at` timestamp not null default CURRENT_TIMESTAMP) default character set utf8mb4 collate 'utf8mb4_unicode_ci' engine = InnoDB;

alter table `failed_jobs` add unique `failed_jobs_uuid_unique`(`uuid`);

DROP TABLE IF EXISTS `organizations`;

create table `organizations` (`id` bigint unsigned not null auto_increment primary key, `owner_id` bigint unsigned not null, `name` varchar(255) not null, `slug` varchar(255) not null, `logo_path` varchar(255) null, `banner_path` varchar(255) null, `bio` text null, `contact_email` varchar(255) null, `contact_phone` varchar(30) null, `website_url` varchar(255) null, `brand_color` varchar(20) not null default '#4f46e5', `is_active` tinyint(1) not null default '1', `created_at` timestamp null, `updated_at` timestamp null) default character set utf8mb4 collate 'utf8mb4_unicode_ci' engine = InnoDB;

alter table `organizations` add constraint `organizations_owner_id_foreign` foreign key (`owner_id`) references `users` (`id`) on delete cascade;

alter table `organizations` add unique `organizations_slug_unique`(`slug`);

alter table `organizations` add index `organizations_is_active_index`(`is_active`);

DROP TABLE IF EXISTS `plans`;

create table `plans` (`id` bigint unsigned not null auto_increment primary key, `name` varchar(255) not null, `slug` varchar(255) not null, `description` text null, `base_visitor_limit` int unsigned not null, `base_price` decimal(10, 2) not null default '0', `increment_step` int unsigned not null default '0', `addon_block_price` decimal(10, 2) not null default '0', `max_extra_blocks` int unsigned not null default '20', `max_team_members` int unsigned not null default '2', `max_events` int unsigned null, `validity_days` int unsigned not null default '30', `is_trial` tinyint(1) not null default '0', `is_featured` tinyint(1) not null default '0', `is_active` tinyint(1) not null default '1', `sort_order` int unsigned not null default '0', `features` json null, `created_at` timestamp null, `updated_at` timestamp null) default character set utf8mb4 collate 'utf8mb4_unicode_ci' engine = InnoDB;

alter table `plans` add unique `plans_slug_unique`(`slug`);

alter table `plans` add index `plans_is_trial_index`(`is_trial`);

alter table `plans` add index `plans_is_active_index`(`is_active`);

DROP TABLE IF EXISTS `subscriptions`;

create table `subscriptions` (`id` bigint unsigned not null auto_increment primary key, `organization_id` bigint unsigned not null, `plan_id` bigint unsigned not null, `extra_blocks` int unsigned not null default '0', `total_visitor_quota` int unsigned not null, `used_visitors` int unsigned not null default '0', `amount_paid` decimal(10, 2) not null default '0', `gst_amount` decimal(10, 2) not null default '0', `discount_amount` decimal(10, 2) not null default '0', `coupon_code` varchar(50) null, `payment_gateway_id` varchar(255) null, `status` enum('active', 'expired', 'purged', 'pending_payment') not null default 'active', `is_trial` tinyint(1) not null default '0', `starts_at` timestamp null, `expires_at` timestamp null, `trial_ends_at` timestamp null, `purge_warning_sent_at` timestamp null, `created_at` timestamp null, `updated_at` timestamp null) default character set utf8mb4 collate 'utf8mb4_unicode_ci' engine = InnoDB;

alter table `subscriptions` add constraint `subscriptions_organization_id_foreign` foreign key (`organization_id`) references `organizations` (`id`) on delete cascade;

alter table `subscriptions` add constraint `subscriptions_plan_id_foreign` foreign key (`plan_id`) references `plans` (`id`) on delete restrict;

alter table `subscriptions` add index `subscriptions_organization_id_status_index`(`organization_id`, `status`);

alter table `subscriptions` add index `subscriptions_status_index`(`status`);

alter table `subscriptions` add index `subscriptions_is_trial_index`(`is_trial`);

alter table `subscriptions` add index `subscriptions_expires_at_index`(`expires_at`);

alter table `subscriptions` add index `subscriptions_trial_ends_at_index`(`trial_ends_at`);

DROP TABLE IF EXISTS `events`;

create table `events` (`id` bigint unsigned not null auto_increment primary key, `organization_id` bigint unsigned not null, `title` varchar(255) not null, `slug` varchar(255) not null, `category` varchar(100) not null default 'Business Conference', `description` longtext null, `banner_path` varchar(255) null, `contact_email` varchar(255) null, `contact_phone` varchar(30) null, `website_url` varchar(255) null, `venue_name` varchar(255) not null, `venue_address` varchar(255) null, `city` varchar(100) null, `state` varchar(100) null, `country` varchar(100) not null default 'India', `venue_map_url` varchar(255) null, `event_start_at` timestamp not null, `event_end_at` timestamp null, `checkin_opens_time` varchar(20) null, `checkin_closes_time` varchar(20) null, `registration_opens_at` timestamp null, `registration_closes_at` timestamp null, `max_registrations` int unsigned null, `approval_mode` enum('manual', 'auto') not null default 'manual', `require_visitor_email_verification` tinyint(1) not null default '0', `allow_multiple_registrations` tinyint(1) not null default '0', `enable_checkout_tracking` tinyint(1) not null default '0', `confirmation_message` text null, `terms_conditions` longtext null, `privacy_consent_text` text null, `reminder_preference` enum('both', '10_days', '5_days', '1_day_only', 'none') not null default 'both', `reminder_eve_times` json null, `custom_form_schema` json null, `ticket_categories` json null, `gates` json null, `status` enum('draft', 'published', 'postponed', 'cancelled', 'completed', 'suspended') not null default 'draft', `created_at` timestamp null, `updated_at` timestamp null) default character set utf8mb4 collate 'utf8mb4_unicode_ci' engine = InnoDB;

alter table `events` add constraint `events_organization_id_foreign` foreign key (`organization_id`) references `organizations` (`id`) on delete cascade;

alter table `events` add unique `events_organization_id_slug_unique`(`organization_id`, `slug`);

alter table `events` add index `events_organization_id_status_index`(`organization_id`, `status`);

alter table `events` add index `events_event_start_at_index`(`event_start_at`);

alter table `events` add index `events_status_index`(`status`);

DROP TABLE IF EXISTS `event_team_members`;

create table `event_team_members` (`id` bigint unsigned not null auto_increment primary key, `organization_id` bigint unsigned not null, `event_id` bigint unsigned not null, `user_id` bigint unsigned not null, `role` enum('event_manager', 'checkin_staff', 'viewer') not null default 'checkin_staff', `assigned_gate` varchar(100) not null default 'Main Gate', `access_pin` varchar(12) not null, `is_active` tinyint(1) not null default '1', `assigned_by` bigint unsigned null, `created_at` timestamp null, `updated_at` timestamp null) default character set utf8mb4 collate 'utf8mb4_unicode_ci' engine = InnoDB;

alter table `event_team_members` add constraint `event_team_members_organization_id_foreign` foreign key (`organization_id`) references `organizations` (`id`) on delete cascade;

alter table `event_team_members` add constraint `event_team_members_event_id_foreign` foreign key (`event_id`) references `events` (`id`) on delete cascade;

alter table `event_team_members` add constraint `event_team_members_user_id_foreign` foreign key (`user_id`) references `users` (`id`) on delete cascade;

alter table `event_team_members` add constraint `event_team_members_assigned_by_foreign` foreign key (`assigned_by`) references `users` (`id`) on delete set null;

alter table `event_team_members` add unique `event_team_members_event_id_user_id_unique`(`event_id`, `user_id`);

alter table `event_team_members` add index `event_team_members_organization_id_event_id_index`(`organization_id`, `event_id`);

DROP TABLE IF EXISTS `registrations`;

create table `registrations` (`id` bigint unsigned not null auto_increment primary key, `organization_id` bigint unsigned not null, `event_id` bigint unsigned not null, `reference_code` varchar(40) not null, `full_name` varchar(255) not null, `email` varchar(255) not null, `phone` varchar(30) not null, `company` varchar(255) null, `designation` varchar(255) null, `city` varchar(100) null, `ticket_category` varchar(80) not null default 'General', `form_responses` json null, `photo_path` varchar(255) null, `status` enum('pending', 'approved', 'declined', 'cancelled', 'waitlisted') not null default 'pending', `approval_token` varchar(80) null, `approval_token_expires_at` timestamp null, `verification_token` varchar(80) null, `email_verified_at` timestamp null, `signed_token` text null, `qr_token_hash` varchar(64) null, `qr_image_path` varchar(255) null, `approved_by` bigint unsigned null, `approved_at` timestamp null, `declined_by` bigint unsigned null, `declined_at` timestamp null, `decline_reason` varchar(255) null, `checked_in_at` timestamp null, `checked_in_by` bigint unsigned null, `checked_in_gate` varchar(100) null, `checked_out_at` timestamp null, `reminder_10d_sent_at` timestamp null, `reminder_5d_sent_at` timestamp null, `reminder_1d_morning_sent_at` timestamp null, `reminder_1d_afternoon_sent_at` timestamp null, `reminder_1d_evening_sent_at` timestamp null, `consent_accepted` tinyint(1) not null default '1', `created_at` timestamp null, `updated_at` timestamp null) default character set utf8mb4 collate 'utf8mb4_unicode_ci' engine = InnoDB;

alter table `registrations` add constraint `registrations_organization_id_foreign` foreign key (`organization_id`) references `organizations` (`id`) on delete cascade;

alter table `registrations` add constraint `registrations_event_id_foreign` foreign key (`event_id`) references `events` (`id`) on delete cascade;

alter table `registrations` add constraint `registrations_approved_by_foreign` foreign key (`approved_by`) references `users` (`id`) on delete set null;

alter table `registrations` add constraint `registrations_declined_by_foreign` foreign key (`declined_by`) references `users` (`id`) on delete set null;

alter table `registrations` add constraint `registrations_checked_in_by_foreign` foreign key (`checked_in_by`) references `users` (`id`) on delete set null;

alter table `registrations` add index `registrations_organization_id_event_id_status_index`(`organization_id`, `event_id`, `status`);

alter table `registrations` add index `registrations_event_id_email_index`(`event_id`, `email`);

alter table `registrations` add index `registrations_event_id_phone_index`(`event_id`, `phone`);

alter table `registrations` add unique `registrations_reference_code_unique`(`reference_code`);

alter table `registrations` add index `registrations_email_index`(`email`);

alter table `registrations` add index `registrations_phone_index`(`phone`);

alter table `registrations` add index `registrations_status_index`(`status`);

alter table `registrations` add unique `registrations_approval_token_unique`(`approval_token`);

alter table `registrations` add unique `registrations_verification_token_unique`(`verification_token`);

alter table `registrations` add unique `registrations_qr_token_hash_unique`(`qr_token_hash`);

alter table `registrations` add index `registrations_checked_in_at_index`(`checked_in_at`);

DROP TABLE IF EXISTS `scan_logs`;

create table `scan_logs` (`id` bigint unsigned not null auto_increment primary key, `organization_id` bigint unsigned not null, `event_id` bigint unsigned not null, `registration_id` bigint unsigned null, `scanned_by` bigint unsigned null, `gate_name` varchar(100) not null default 'Main Gate', `raw_token_hash` varchar(64) null, `result` enum('valid', 'duplicate', 'invalid', 'manual_checkin', 'checkout') not null, `message` varchar(255) not null, `ip_address` varchar(45) null, `user_agent` varchar(255) null, `scanned_at` timestamp not null default CURRENT_TIMESTAMP, `created_at` timestamp null, `updated_at` timestamp null) default character set utf8mb4 collate 'utf8mb4_unicode_ci' engine = InnoDB;

alter table `scan_logs` add constraint `scan_logs_organization_id_foreign` foreign key (`organization_id`) references `organizations` (`id`) on delete cascade;

alter table `scan_logs` add constraint `scan_logs_event_id_foreign` foreign key (`event_id`) references `events` (`id`) on delete cascade;

alter table `scan_logs` add constraint `scan_logs_registration_id_foreign` foreign key (`registration_id`) references `registrations` (`id`) on delete set null;

alter table `scan_logs` add constraint `scan_logs_scanned_by_foreign` foreign key (`scanned_by`) references `users` (`id`) on delete set null;

alter table `scan_logs` add index `scan_logs_event_id_result_index`(`event_id`, `result`);

alter table `scan_logs` add index `scan_logs_raw_token_hash_index`(`raw_token_hash`);

alter table `scan_logs` add index `scan_logs_result_index`(`result`);

alter table `scan_logs` add index `scan_logs_scanned_at_index`(`scanned_at`);

DROP TABLE IF EXISTS `payment_transactions`;

create table `payment_transactions` (`id` bigint unsigned not null auto_increment primary key, `organization_id` bigint unsigned not null, `subscription_id` bigint unsigned null, `plan_id` bigint unsigned not null, `extra_blocks` int unsigned not null default '0', `gateway` varchar(40) not null default 'razorpay', `invoice_number` varchar(50) null, `razorpay_order_id` varchar(255) null, `razorpay_payment_id` varchar(255) null, `razorpay_signature` varchar(255) null, `amount` decimal(10, 2) not null, `gst_amount` decimal(10, 2) not null default '0', `discount_amount` decimal(10, 2) not null default '0', `total_amount` decimal(10, 2) not null, `coupon_code` varchar(50) null, `currency` varchar(10) not null default 'INR', `status` enum('created', 'captured', 'failed', 'refunded') not null default 'created', `webhook_payload` json null, `paid_at` timestamp null, `created_at` timestamp null, `updated_at` timestamp null) default character set utf8mb4 collate 'utf8mb4_unicode_ci' engine = InnoDB;

alter table `payment_transactions` add constraint `payment_transactions_organization_id_foreign` foreign key (`organization_id`) references `organizations` (`id`) on delete cascade;

alter table `payment_transactions` add constraint `payment_transactions_subscription_id_foreign` foreign key (`subscription_id`) references `subscriptions` (`id`) on delete set null;

alter table `payment_transactions` add constraint `payment_transactions_plan_id_foreign` foreign key (`plan_id`) references `plans` (`id`) on delete restrict;

alter table `payment_transactions` add unique `payment_transactions_invoice_number_unique`(`invoice_number`);

alter table `payment_transactions` add index `payment_transactions_razorpay_order_id_index`(`razorpay_order_id`);

alter table `payment_transactions` add index `payment_transactions_razorpay_payment_id_index`(`razorpay_payment_id`);

alter table `payment_transactions` add index `payment_transactions_status_index`(`status`);

DROP TABLE IF EXISTS `settings`;

create table `settings` (`id` bigint unsigned not null auto_increment primary key, `key` varchar(255) not null, `group` varchar(50) not null default 'general', `value` text null, `is_encrypted` tinyint(1) not null default '0', `created_at` timestamp null, `updated_at` timestamp null) default character set utf8mb4 collate 'utf8mb4_unicode_ci' engine = InnoDB;

alter table `settings` add unique `settings_key_unique`(`key`);

alter table `settings` add index `settings_group_index`(`group`);

DROP TABLE IF EXISTS `email_logs`;

create table `email_logs` (`id` bigint unsigned not null auto_increment primary key, `organization_id` bigint unsigned null, `event_id` bigint unsigned null, `registration_id` bigint unsigned null, `recipient_email` varchar(255) not null, `email_type` varchar(60) not null, `subject` varchar(255) not null, `notification_key` varchar(255) null, `status` enum('queued', 'sent', 'failed') not null default 'queued', `error_message` text null, `sent_at` timestamp null, `created_at` timestamp null, `updated_at` timestamp null) default character set utf8mb4 collate 'utf8mb4_unicode_ci' engine = InnoDB;

alter table `email_logs` add constraint `email_logs_organization_id_foreign` foreign key (`organization_id`) references `organizations` (`id`) on delete cascade;

alter table `email_logs` add constraint `email_logs_event_id_foreign` foreign key (`event_id`) references `events` (`id`) on delete cascade;

alter table `email_logs` add constraint `email_logs_registration_id_foreign` foreign key (`registration_id`) references `registrations` (`id`) on delete cascade;

alter table `email_logs` add index `email_logs_recipient_email_index`(`recipient_email`);

alter table `email_logs` add index `email_logs_email_type_index`(`email_type`);

alter table `email_logs` add unique `email_logs_notification_key_unique`(`notification_key`);

alter table `email_logs` add index `email_logs_status_index`(`status`);

DROP TABLE IF EXISTS `audit_logs`;

create table `audit_logs` (`id` bigint unsigned not null auto_increment primary key, `organization_id` bigint unsigned null, `user_id` bigint unsigned null, `action` varchar(100) not null, `subject_type` varchar(255) null, `subject_id` bigint unsigned null, `metadata` json null, `ip_address` varchar(45) null, `created_at` timestamp null, `updated_at` timestamp null) default character set utf8mb4 collate 'utf8mb4_unicode_ci' engine = InnoDB;

alter table `audit_logs` add constraint `audit_logs_organization_id_foreign` foreign key (`organization_id`) references `organizations` (`id`) on delete cascade;

alter table `audit_logs` add constraint `audit_logs_user_id_foreign` foreign key (`user_id`) references `users` (`id`) on delete set null;

alter table `audit_logs` add index `audit_logs_action_index`(`action`);

DROP TABLE IF EXISTS `coupons`;

create table `coupons` (`id` bigint unsigned not null auto_increment primary key, `code` varchar(50) not null, `discount_type` enum('percent', 'fixed') not null default 'percent', `discount_value` decimal(10, 2) not null, `max_uses` int unsigned null, `used_count` int unsigned not null default '0', `expires_at` timestamp null, `is_active` tinyint(1) not null default '1', `created_at` timestamp null, `updated_at` timestamp null) default character set utf8mb4 collate 'utf8mb4_unicode_ci' engine = InnoDB;

alter table `coupons` add unique `coupons_code_unique`(`code`);

DROP TABLE IF EXISTS `support_tickets`;

create table `support_tickets` (`id` bigint unsigned not null auto_increment primary key, `organization_id` bigint unsigned not null, `user_id` bigint unsigned not null, `subject` varchar(255) not null, `category` varchar(60) not null default 'General', `priority` enum('low', 'medium', 'high') not null default 'medium', `message` text not null, `status` enum('open', 'in_progress', 'resolved', 'closed') not null default 'open', `admin_reply` text null, `created_at` timestamp null, `updated_at` timestamp null) default character set utf8mb4 collate 'utf8mb4_unicode_ci' engine = InnoDB;

alter table `support_tickets` add constraint `support_tickets_organization_id_foreign` foreign key (`organization_id`) references `organizations` (`id`) on delete cascade;

alter table `support_tickets` add constraint `support_tickets_user_id_foreign` foreign key (`user_id`) references `users` (`id`) on delete cascade;

alter table `support_tickets` add index `support_tickets_status_index`(`status`);

alter table `event_team_members` add `can_delete_leads` tinyint(1) not null default '0' after `access_pin`;

alter table `organizations` add `default_approval_mode` enum('auto', 'manual') not null default 'auto' after `brand_color`;

DROP TABLE IF EXISTS `contact_inquiries`;

create table `contact_inquiries` (`id` bigint unsigned not null auto_increment primary key, `name` varchar(150) not null, `email` varchar(150) not null, `phone` varchar(30) not null, `event_type` varchar(100) null, `event_date` date null, `estimated_visitors` varchar(60) null, `message` text not null, `source_page` varchar(60) not null default 'homepage', `status` enum('new', 'contacted', 'resolved') not null default 'new', `admin_notes` text null, `ip_address` varchar(45) null, `created_at` timestamp null, `updated_at` timestamp null) default character set utf8mb4 collate 'utf8mb4_unicode_ci' engine = InnoDB;

alter table `contact_inquiries` add index `contact_inquiries_email_index`(`email`);

alter table `contact_inquiries` add index `contact_inquiries_status_index`(`status`);

-- ----------------------------
-- 2. Default Seed Data (Super Admin, Plans, Settings & Demo Org)
-- ----------------------------

INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (1, '0001_01_01_000000_create_users_table', 1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (2, '0001_01_01_000001_create_cache_table', 1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (3, '0001_01_01_000002_create_jobs_table', 1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (4, '2026_01_01_000001_create_organizations_table', 1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (5, '2026_01_01_000002_create_plans_table', 1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (6, '2026_01_01_000003_create_subscriptions_table', 1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (7, '2026_01_01_000004_create_events_table', 1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (8, '2026_01_01_000005_create_event_team_members_table', 1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (9, '2026_01_01_000006_create_registrations_table', 1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (10, '2026_01_01_000007_create_scan_logs_table', 1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (11, '2026_01_01_000008_create_payment_transactions_table', 1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (12, '2026_01_01_000009_create_settings_table', 1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (13, '2026_01_01_000010_create_supporting_saas_tables', 1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (14, '2026_01_01_000011_add_can_delete_leads_to_event_team_members', 1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (15, '2026_01_01_000012_add_default_approval_mode_to_organizations', 1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (16, '2026_01_01_000013_create_contact_inquiries_table', 1);
INSERT INTO `users` (`id`, `name`, `email`, `phone`, `role`, `is_active`, `otp_code`, `otp_expires_at`, `email_verified_at`, `last_login_at`, `password`, `remember_token`, `created_at`, `updated_at`) VALUES (1, 'Platform Super Admin', 'admin@eventflow.test', '+91 90000 00001', 'super_admin', 1, NULL, NULL, '2026-11-27 23:16:41', NULL, '$2y$12$Nn35SzFaZQX88puKfP7pVepjXoQ8sRTiG/FaQYUAHUIcLQoR0mLgO', NULL, '2026-11-27 23:16:41', '2026-11-27 23:16:41');
INSERT INTO `users` (`id`, `name`, `email`, `phone`, `role`, `is_active`, `otp_code`, `otp_expires_at`, `email_verified_at`, `last_login_at`, `password`, `remember_token`, `created_at`, `updated_at`) VALUES (2, 'Aarav Mehta', 'organizer@eventflow.test', '+91 98765 43210', 'organizer', 1, NULL, NULL, '2026-11-27 23:16:41', NULL, '$2y$12$y58KKd2.a//NKeGoN52.1.gEcSOjF7CBa45/klZ9u84S5RzL64xTK', NULL, '2026-11-27 23:16:42', '2026-11-27 23:16:42');
INSERT INTO `users` (`id`, `name`, `email`, `phone`, `role`, `is_active`, `otp_code`, `otp_expires_at`, `email_verified_at`, `last_login_at`, `password`, `remember_token`, `created_at`, `updated_at`) VALUES (3, 'Rohan Gate Staff', 'staff@eventflow.test', '+91 98765 11111', 'staff', 1, NULL, NULL, '2026-11-27 23:16:42', NULL, '$2y$12$/2kJ7B2NFHg9iOxCm9oiEuaJhm1LZUOiHvuFJLrPoUrWyNCLyvmVC', NULL, '2026-11-27 23:16:42', '2026-11-27 23:16:42');
INSERT INTO `organizations` (`id`, `owner_id`, `name`, `slug`, `logo_path`, `banner_path`, `bio`, `contact_email`, `contact_phone`, `website_url`, `brand_color`, `is_active`, `created_at`, `updated_at`, `default_approval_mode`) VALUES (1, 2, 'Royal Events & Summits', 'royal-events', NULL, NULL, 'Premier corporate conferences, tech summits, and executive networking experiences across India.', 'organizer@eventflow.test', '+91 98765 43210', NULL, '#4f46e5', 1, '2026-11-27 23:16:42', '2026-11-27 23:16:42', 'auto');
INSERT INTO `plans` (`id`, `name`, `slug`, `description`, `base_visitor_limit`, `base_price`, `increment_step`, `addon_block_price`, `max_extra_blocks`, `max_team_members`, `max_events`, `validity_days`, `is_trial`, `is_featured`, `is_active`, `sort_order`, `features`, `created_at`, `updated_at`) VALUES (1, 'Free Trial', 'free-trial', 'Test full QR ticketing & gate check-in for 5 days with up to 10 visitors.', 10, 0, 0, 0, 0, 2, 1, 5, 1, 0, 1, 1, '[\"Max 10 Approved Visitors\",\"5-Day Trial Retention\",\"Dynamic Registration Form\",\"Signed QR Pass + PDF Ticket\",\"Mobile Camera Gate Scanner\"]', '2026-11-27 23:16:41', '2026-11-27 23:16:41');
INSERT INTO `plans` (`id`, `name`, `slug`, `description`, `base_visitor_limit`, `base_price`, `increment_step`, `addon_block_price`, `max_extra_blocks`, `max_team_members`, `max_events`, `validity_days`, `is_trial`, `is_featured`, `is_active`, `sort_order`, `features`, `created_at`, `updated_at`) VALUES (2, 'Starter 100', 'starter-100', 'Ideal for meetups, workshops & private events. Scale in +100 visitor blocks.', 100, 499, 100, 350, 20, 2, NULL, 30, 0, 0, 1, 2, '[\"100 Base Visitors (+100 Stepper)\",\"Discounted \\u20b9350 per +100 Extra Block\",\"Unlimited Events (30-Day Validity)\",\"2 Gate Scanner Team Members\",\"Automated 10d \\/ 5d \\/ 1d Reminders\"]', '2026-11-27 23:16:41', '2026-11-27 23:16:41');
INSERT INTO `plans` (`id`, `name`, `slug`, `description`, `base_visitor_limit`, `base_price`, `increment_step`, `addon_block_price`, `max_extra_blocks`, `max_team_members`, `max_events`, `validity_days`, `is_trial`, `is_featured`, `is_active`, `sort_order`, `features`, `created_at`, `updated_at`) VALUES (3, 'Growth 500', 'growth-500', 'Built for corporate summits & conferences. Scale effortlessly in +500 visitor blocks.', 500, 799, 500, 550, 20, 3, NULL, 30, 0, 0, 1, 3, '[\"500 Base Visitors (+500 Stepper)\",\"Discounted \\u20b9550 per +500 Extra Block\",\"3 Gate Scanner Team Members\",\"Live Present vs. No-Show CSV Export\",\"Multi-Gate Check-in Support\"]', '2026-11-27 23:16:41', '2026-11-27 23:16:41');
INSERT INTO `plans` (`id`, `name`, `slug`, `description`, `base_visitor_limit`, `base_price`, `increment_step`, `addon_block_price`, `max_extra_blocks`, `max_team_members`, `max_events`, `validity_days`, `is_trial`, `is_featured`, `is_active`, `sort_order`, `features`, `created_at`, `updated_at`) VALUES (4, 'Pro Scale 1,000', 'pro-scale-1000', 'Flagship conference & exhibition plan. ₹999 base + discounted ₹700 per +1,000 extra block.', 1000, 999, 1000, 700, 25, 5, NULL, 30, 0, 1, 1, 4, '[\"1,000 Base Visitors (+1,000 Stepper)\",\"Only \\u20b9700 per +1,000 Extra Block (\\u20b9299 Saved)\",\"Up to 5 Gate Scanner Staff per Event\",\"Branded PDF Passes & Priority Queue\",\"Full Attendance & No-Show Analytics\"]', '2026-11-27 23:16:41', '2026-11-27 23:16:41');
INSERT INTO `subscriptions` (`id`, `organization_id`, `plan_id`, `extra_blocks`, `total_visitor_quota`, `used_visitors`, `amount_paid`, `gst_amount`, `discount_amount`, `coupon_code`, `payment_gateway_id`, `status`, `is_trial`, `starts_at`, `expires_at`, `trial_ends_at`, `purge_warning_sent_at`, `created_at`, `updated_at`) VALUES (1, 1, 4, 1, 2000, 0, 1699, 0, 0, NULL, NULL, 'active', 0, '2026-11-27 23:16:42', '2026-12-27 23:16:42', NULL, NULL, '2026-11-27 23:16:42', '2026-11-27 23:16:42');
INSERT INTO `events` (`id`, `organization_id`, `title`, `slug`, `category`, `description`, `banner_path`, `contact_email`, `contact_phone`, `website_url`, `venue_name`, `venue_address`, `city`, `state`, `country`, `venue_map_url`, `event_start_at`, `event_end_at`, `checkin_opens_time`, `checkin_closes_time`, `registration_opens_at`, `registration_closes_at`, `max_registrations`, `approval_mode`, `require_visitor_email_verification`, `allow_multiple_registrations`, `enable_checkout_tracking`, `confirmation_message`, `terms_conditions`, `privacy_consent_text`, `reminder_preference`, `reminder_eve_times`, `custom_form_schema`, `ticket_categories`, `gates`, `status`, `created_at`, `updated_at`) VALUES (1, 1, 'India SaaS & AI Summit 2027', 'india-saas-ai-summit-2027', 'Business Conference', 'Join 2,000+ founders, product architects, and engineering leaders for keynotes, live demos, and executive networking.', NULL, 'organizer@eventflow.test', '+91 98765 43210', NULL, 'JW Marriott Convention Center', 'Senapati Bapat Road', 'Pune', 'Maharashtra', 'India', 'https://maps.google.com/?q=Pune+Convention+Center', '2026-12-12 10:00:00', '2026-12-12 18:00:00', '08:30 AM', '05:00 PM', NULL, NULL, NULL, 'auto', 0, 0, 0, NULL, NULL, NULL, 'both', '[\"09:00\",\"14:00\",\"19:00\"]', '[{\"id\":\"full_name\",\"label\":\"Full Name\",\"type\":\"text\",\"required\":true,\"system\":true,\"placeholder\":\"Enter your full name\"},{\"id\":\"email\",\"label\":\"Email Address\",\"type\":\"email\",\"required\":true,\"system\":true,\"placeholder\":\"you@example.com\"},{\"id\":\"phone\",\"label\":\"Mobile Number\",\"type\":\"tel\",\"required\":true,\"system\":true,\"placeholder\":\"+91 98765 43210\"},{\"id\":\"company\",\"label\":\"Company \\/ Organization\",\"type\":\"text\",\"required\":false,\"system\":true,\"placeholder\":\"Acme Corp\"},{\"id\":\"designation\",\"label\":\"Designation \\/ Role\",\"type\":\"text\",\"required\":false,\"system\":true,\"placeholder\":\"Product Manager\"},{\"id\":\"city\",\"label\":\"City\",\"type\":\"text\",\"required\":false,\"system\":true,\"placeholder\":\"Pune\"},{\"id\":\"industry\",\"label\":\"Industry\",\"type\":\"select\",\"required\":true,\"options\":[\"SaaS \\/ Technology\",\"FinTech\",\"Healthcare\",\"Education\",\"Manufacturing\"]},{\"id\":\"expectation\",\"label\":\"What are you expecting from this summit?\",\"type\":\"textarea\",\"required\":false,\"placeholder\":\"Networking, AI workshops, investor connect...\"}]', '[\"General\",\"VIP\",\"Speaker\",\"Sponsor\"]', '[\"Main Gate\",\"VIP Gate\",\"Speaker Lounge\"]', 'published', '2026-11-27 23:16:42', '2026-11-27 23:16:42');
INSERT INTO `event_team_members` (`id`, `organization_id`, `event_id`, `user_id`, `role`, `assigned_gate`, `access_pin`, `is_active`, `assigned_by`, `created_at`, `updated_at`, `can_delete_leads`) VALUES (1, 1, 1, 3, 'checkin_staff', 'Main Gate', '482910', 1, 2, '2026-11-27 23:16:42', '2026-11-27 23:16:42', 0);
INSERT INTO `settings` (`id`, `key`, `group`, `value`, `is_encrypted`, `created_at`, `updated_at`) VALUES (1, 'site_name', 'general', 'EventFlow SaaS', 0, '2026-11-27 23:16:41', '2026-11-27 23:16:41');
INSERT INTO `settings` (`id`, `key`, `group`, `value`, `is_encrypted`, `created_at`, `updated_at`) VALUES (2, 'gst_percentage', 'general', '18', 0, '2026-11-27 23:16:41', '2026-11-27 23:16:41');
INSERT INTO `settings` (`id`, `key`, `group`, `value`, `is_encrypted`, `created_at`, `updated_at`) VALUES (3, 'trial_max_visitors', 'trial', '10', 0, '2026-11-27 23:16:41', '2026-11-27 23:16:41');
INSERT INTO `settings` (`id`, `key`, `group`, `value`, `is_encrypted`, `created_at`, `updated_at`) VALUES (4, 'trial_retention_days', 'trial', '5', 0, '2026-11-27 23:16:41', '2026-11-27 23:16:41');
SET FOREIGN_KEY_CHECKS = 1;
