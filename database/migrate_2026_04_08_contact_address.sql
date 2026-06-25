INSERT INTO settings (`key`, `value`, updated_at)
VALUES
    ('contact_address', '', NOW())
ON DUPLICATE KEY UPDATE updated_at = updated_at;
