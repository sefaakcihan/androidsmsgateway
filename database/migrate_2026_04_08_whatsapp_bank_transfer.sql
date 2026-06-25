INSERT INTO settings (`key`, `value`, updated_at)
VALUES
    ('whatsapp_number', '', NOW())
ON DUPLICATE KEY UPDATE `value` = VALUES(`value`), updated_at = VALUES(updated_at);
