CREATE TABLE IF NOT EXISTS payment_transactions (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    user_id INT UNSIGNED NOT NULL,
    plan_id INT UNSIGNED NOT NULL,
    provider ENUM('paytr') NOT NULL DEFAULT 'paytr',
    action_type ENUM('purchase', 'extend', 'upgrade') NOT NULL DEFAULT 'purchase',
    merchant_oid VARCHAR(80) NOT NULL UNIQUE,
    amount DECIMAL(10,2) NOT NULL,
    currency CHAR(3) NOT NULL DEFAULT 'TRY',
    status ENUM('pending', 'paid', 'failed') NOT NULL DEFAULT 'pending',
    checkout_token VARCHAR(255) NULL,
    fail_reason VARCHAR(255) NULL,
    provider_reference VARCHAR(120) NULL,
    callback_payload JSON NULL,
    paid_at DATETIME NULL,
    created_at DATETIME NOT NULL,
    updated_at DATETIME NOT NULL,
    CONSTRAINT fk_payment_transactions_user FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    CONSTRAINT fk_payment_transactions_plan FOREIGN KEY (plan_id) REFERENCES plans(id) ON DELETE RESTRICT,
    INDEX idx_payment_transactions_user_status (user_id, status),
    INDEX idx_payment_transactions_created_at (created_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO settings (`key`, `value`, updated_at)
VALUES
    ('paytr_enabled', '0', NOW()),
    ('paytr_merchant_id', '', NOW()),
    ('paytr_merchant_key', '', NOW()),
    ('paytr_merchant_salt', '', NOW()),
    ('paytr_test_mode', '1', NOW()),
    ('paytr_debug_on', '0', NOW()),
    ('paytr_no_installment', '0', NOW()),
    ('paytr_max_installment', '0', NOW()),
    ('paytr_timeout_limit', '30', NOW())
ON DUPLICATE KEY UPDATE `value` = VALUES(`value`), updated_at = VALUES(updated_at);
