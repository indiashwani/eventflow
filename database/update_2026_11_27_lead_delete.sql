-- Run this in phpMyAdmin ONLY if you already imported the previous eventflow_mysql.sql
-- and want to add lead deletion permission without dropping your existing tables.

ALTER TABLE `event_team_members`
  ADD COLUMN `can_delete_leads` TINYINT(1) NOT NULL DEFAULT 0 AFTER `access_pin`;

INSERT IGNORE INTO `migrations` (`migration`, `batch`)
VALUES ('2026_01_01_000011_add_can_delete_leads_to_event_team_members', 2);
