-- Safe idempotent SQL update for existing Hostinger MySQL / MariaDB databases
-- Safe to run in phpMyAdmin even if earlier incremental updates were already applied.

DELIMITER $$
DROP PROCEDURE IF EXISTS `eventflow_apply_patch` $$
CREATE PROCEDURE `eventflow_apply_patch`()
BEGIN
    IF NOT EXISTS (
        SELECT 1 FROM information_schema.COLUMNS
        WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'event_team_members' AND COLUMN_NAME = 'can_delete_leads'
    ) THEN
        ALTER TABLE `event_team_members`
            ADD COLUMN `can_delete_leads` TINYINT(1) NOT NULL DEFAULT 0 AFTER `access_pin`;
    END IF;

    IF NOT EXISTS (
        SELECT 1 FROM information_schema.COLUMNS
        WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'organizations' AND COLUMN_NAME = 'default_approval_mode'
    ) THEN
        ALTER TABLE `organizations`
            ADD COLUMN `default_approval_mode` ENUM('auto', 'manual') NOT NULL DEFAULT 'auto' AFTER `brand_color`;
    END IF;
END $$
DELIMITER ;

CALL `eventflow_apply_patch`();
DROP PROCEDURE IF EXISTS `eventflow_apply_patch`;

CREATE TABLE IF NOT EXISTS `contact_inquiries` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(150) NOT NULL,
  `email` varchar(150) NOT NULL,
  `phone` varchar(30) NOT NULL,
  `event_type` varchar(100) DEFAULT NULL,
  `event_date` date DEFAULT NULL,
  `estimated_visitors` varchar(60) DEFAULT NULL,
  `message` text NOT NULL,
  `source_page` varchar(60) NOT NULL DEFAULT 'homepage',
  `status` enum('new','contacted','resolved') NOT NULL DEFAULT 'new',
  `admin_notes` text DEFAULT NULL,
  `ip_address` varchar(45) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `contact_inquiries_email_index` (`email`),
  KEY `contact_inquiries_status_index` (`status`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT IGNORE INTO `migrations` (`migration`, `batch`) VALUES
  ('2026_01_01_000011_add_can_delete_leads_to_event_team_members', 2),
  ('2026_01_01_000012_add_default_approval_mode_to_organizations', 2),
  ('2026_01_01_000013_create_contact_inquiries_table', 2);
