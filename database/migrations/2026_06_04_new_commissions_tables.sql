-- Migration for the new editable Commissions table.
-- Run this once on the same database that already contains the old tables.
-- The migration creates EMPTY copies for the new mode; old imported data remains in the old tables.

CREATE TABLE IF NOT EXISTS `new_meta` LIKE `meta`;
CREATE TABLE IF NOT EXISTS `new_saldo` LIKE `saldo`;
CREATE TABLE IF NOT EXISTS `new_employees` LIKE `employees`;
CREATE TABLE IF NOT EXISTS `new_commissions` LIKE `commissions`;
CREATE TABLE IF NOT EXISTS `new_events` LIKE `events`;
CREATE TABLE IF NOT EXISTS `new_files` LIKE `files`;
CREATE TABLE IF NOT EXISTS `new_property` LIKE `property`;
CREATE TABLE IF NOT EXISTS `new_measures` LIKE `measures`;
CREATE TABLE IF NOT EXISTS `new_actions` LIKE `actions`;

CREATE TABLE IF NOT EXISTS `new_employees_summary` (
  `id` int NOT NULL AUTO_INCREMENT,
  `inn` varchar(12) NOT NULL,
  `workers_count` int DEFAULT NULL COMMENT 'Количество работников, имеющих задолженность',
  `workers_debt` decimal(15,2) DEFAULT NULL COMMENT 'Общая сумма задолженности работников',
  `period` int NOT NULL,
  `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `new_employees_summary_inn_period` (`inn`, `period`),
  KEY `new_employees_summary_period` (`period`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

ALTER TABLE `new_meta`
  ADD UNIQUE KEY `new_meta_inn_period_unique` (`inn`, `period`);

ALTER TABLE `new_property`
  ADD UNIQUE KEY `new_property_inn_period_unique` (`inn`, `period`);

ALTER TABLE `new_measures`
  ADD UNIQUE KEY `new_measures_inn_period_unique` (`inn`, `period`);

ALTER TABLE `new_files`
  ADD KEY `idx_new_files_inn_period` (`inn`, `period`);


DELIMITER //

DROP TRIGGER IF EXISTS `set_period_for_new_actions`//
CREATE TRIGGER `set_period_for_new_actions` BEFORE INSERT ON `new_actions`
FOR EACH ROW
BEGIN
  IF NEW.`period` IS NULL THEN
    SET NEW.`period` = (SELECT `id` FROM `periods` WHERE `is_active` = 1 LIMIT 1);
  END IF;
END//

DROP TRIGGER IF EXISTS `set_period_for_new_commissions`//
CREATE TRIGGER `set_period_for_new_commissions` BEFORE INSERT ON `new_commissions`
FOR EACH ROW
BEGIN
  IF NEW.`period` IS NULL THEN
    SET NEW.`period` = (SELECT `id` FROM `periods` WHERE `is_active` = 1 LIMIT 1);
  END IF;
END//

DROP TRIGGER IF EXISTS `set_period_for_new_events`//
CREATE TRIGGER `set_period_for_new_events` BEFORE INSERT ON `new_events`
FOR EACH ROW
BEGIN
  IF NEW.`period` IS NULL THEN
    SET NEW.`period` = (SELECT `id` FROM `periods` WHERE `is_active` = 1 LIMIT 1);
  END IF;
END//

DROP TRIGGER IF EXISTS `set_period_for_new_files`//
CREATE TRIGGER `set_period_for_new_files` BEFORE INSERT ON `new_files`
FOR EACH ROW
BEGIN
  IF NEW.`period` IS NULL THEN
    SET NEW.`period` = (SELECT `id` FROM `periods` WHERE `is_active` = 1 LIMIT 1);
  END IF;
END//

DROP TRIGGER IF EXISTS `set_period_for_new_employees`//
CREATE TRIGGER `set_period_for_new_employees` BEFORE INSERT ON `new_employees`
FOR EACH ROW
BEGIN
  IF NEW.`period` IS NULL THEN
    SET NEW.`period` = (SELECT `id` FROM `periods` WHERE `is_active` = 1 LIMIT 1);
  END IF;
END//

DROP TRIGGER IF EXISTS `set_period_for_new_measures`//
CREATE TRIGGER `set_period_for_new_measures` BEFORE INSERT ON `new_measures`
FOR EACH ROW
BEGIN
  IF NEW.`period` IS NULL THEN
    SET NEW.`period` = (SELECT `id` FROM `periods` WHERE `is_active` = 1 LIMIT 1);
  END IF;
END//

DROP TRIGGER IF EXISTS `set_period_for_new_meta`//
CREATE TRIGGER `set_period_for_new_meta` BEFORE INSERT ON `new_meta`
FOR EACH ROW
BEGIN
  IF NEW.`period` IS NULL THEN
    SET NEW.`period` = (SELECT `id` FROM `periods` WHERE `is_active` = 1 LIMIT 1);
  END IF;
END//

DROP TRIGGER IF EXISTS `set_period_for_new_property`//
CREATE TRIGGER `set_period_for_new_property` BEFORE INSERT ON `new_property`
FOR EACH ROW
BEGIN
  IF NEW.`period` IS NULL THEN
    SET NEW.`period` = (SELECT `id` FROM `periods` WHERE `is_active` = 1 LIMIT 1);
  END IF;
END//

DROP TRIGGER IF EXISTS `set_period_for_new_saldo`//
CREATE TRIGGER `set_period_for_new_saldo` BEFORE INSERT ON `new_saldo`
FOR EACH ROW
BEGIN
  IF NEW.`period` IS NULL THEN
    SET NEW.`period` = (SELECT `id` FROM `periods` WHERE `is_active` = 1 LIMIT 1);
  END IF;
END//

DELIMITER ;


-- v6: привязка новых записей к региону и пользователю-создателю.
-- Блок можно выполнять повторно: перед ALTER проверяется INFORMATION_SCHEMA.
DELIMITER //
DROP PROCEDURE IF EXISTS `new_commissions_region_scope_migration`//
CREATE PROCEDURE `new_commissions_region_scope_migration`()
BEGIN
  IF NOT EXISTS (
    SELECT 1 FROM INFORMATION_SCHEMA.COLUMNS
    WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'new_meta' AND COLUMN_NAME = 'created_by_user_id'
  ) THEN
    ALTER TABLE `new_meta` ADD COLUMN `created_by_user_id` int DEFAULT NULL COMMENT 'Пользователь, создавший новую запись' AFTER `period`;
  END IF;

  IF NOT EXISTS (
    SELECT 1 FROM INFORMATION_SCHEMA.COLUMNS
    WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'new_meta' AND COLUMN_NAME = 'created_at'
  ) THEN
    ALTER TABLE `new_meta` ADD COLUMN `created_at` datetime DEFAULT NULL COMMENT 'Дата создания новой записи' AFTER `created_by_user_id`;
  END IF;

  IF NOT EXISTS (
    SELECT 1 FROM INFORMATION_SCHEMA.COLUMNS
    WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'new_meta' AND COLUMN_NAME = 'updated_by_user_id'
  ) THEN
    ALTER TABLE `new_meta` ADD COLUMN `updated_by_user_id` int DEFAULT NULL COMMENT 'Пользователь, последний раз изменивший новую запись' AFTER `created_at`;
  END IF;

  IF NOT EXISTS (
    SELECT 1 FROM INFORMATION_SCHEMA.COLUMNS
    WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'new_meta' AND COLUMN_NAME = 'updated_at'
  ) THEN
    ALTER TABLE `new_meta` ADD COLUMN `updated_at` datetime DEFAULT NULL COMMENT 'Дата последнего изменения новой записи' AFTER `updated_by_user_id`;
  END IF;

  IF NOT EXISTS (
    SELECT 1 FROM INFORMATION_SCHEMA.STATISTICS
    WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'new_meta' AND INDEX_NAME = 'idx_new_meta_region_period'
  ) THEN
    ALTER TABLE `new_meta` ADD INDEX `idx_new_meta_region_period` (`region`, `period`);
  END IF;

  IF NOT EXISTS (
    SELECT 1 FROM INFORMATION_SCHEMA.STATISTICS
    WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'new_meta' AND INDEX_NAME = 'idx_new_meta_created_by'
  ) THEN
    ALTER TABLE `new_meta` ADD INDEX `idx_new_meta_created_by` (`created_by_user_id`);
  END IF;
END//
CALL `new_commissions_region_scope_migration`()//
DROP PROCEDURE IF EXISTS `new_commissions_region_scope_migration`//
DELIMITER ;
