SET @db_name := DATABASE();

SET @has_sms_per_minute_limit := (
    SELECT COUNT(*)
    FROM INFORMATION_SCHEMA.COLUMNS
    WHERE TABLE_SCHEMA = @db_name
      AND TABLE_NAME = 'plans'
      AND COLUMN_NAME = 'sms_per_minute_limit'
);

SET @sql_add_sms_per_minute_limit := IF(
    @has_sms_per_minute_limit = 0,
    'ALTER TABLE plans ADD COLUMN sms_per_minute_limit INT UNSIGNED NOT NULL DEFAULT 30 AFTER daily_sms_limit',
    'SELECT 1'
);

PREPARE stmt_add_sms_per_minute_limit FROM @sql_add_sms_per_minute_limit;
EXECUTE stmt_add_sms_per_minute_limit;
DEALLOCATE PREPARE stmt_add_sms_per_minute_limit;

SET @has_device_limit := (
    SELECT COUNT(*)
    FROM INFORMATION_SCHEMA.COLUMNS
    WHERE TABLE_SCHEMA = @db_name
      AND TABLE_NAME = 'plans'
      AND COLUMN_NAME = 'device_limit'
);

SET @sql_add_device_limit := IF(
    @has_device_limit = 0,
    'ALTER TABLE plans ADD COLUMN device_limit INT UNSIGNED NOT NULL DEFAULT 1 AFTER sms_per_minute_limit',
    'SELECT 1'
);

PREPARE stmt_add_device_limit FROM @sql_add_device_limit;
EXECUTE stmt_add_device_limit;
DEALLOCATE PREPARE stmt_add_device_limit;

UPDATE plans
SET sms_per_minute_limit = CASE
        WHEN name = 'Starter' THEN 30
        WHEN name = 'Growth' THEN 60
        WHEN name = 'Agency' THEN 120
        WHEN sms_per_minute_limit < 1 THEN 30
        ELSE sms_per_minute_limit
    END,
    device_limit = CASE
        WHEN name = 'Starter' THEN 1
        WHEN name = 'Growth' THEN 3
        WHEN name = 'Agency' THEN 10
        WHEN device_limit < 1 THEN 1
        ELSE device_limit
    END,
    updated_at = NOW();
