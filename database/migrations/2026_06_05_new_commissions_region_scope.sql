-- v6 migration for existing installations of the new editable Commissions table.
-- Run this if 2026_06_04_new_commissions_tables.sql was already executed before v6.
-- It does not copy old data. It only adds audit fields and indexes used by the region-scoped new table.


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

-- Rows created before v6 remain visible strictly by new_meta.region.
-- created_by_user_id can be filled manually from new_actions if needed.
