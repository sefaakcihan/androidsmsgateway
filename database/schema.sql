-- Import this file into an already selected database.
-- Shared hosting users often do not have CREATE DATABASE permission.
-- If you have root/admin privileges and want SQL to create the database too,
-- use database/create_database.sql first, then import this file.

CREATE TABLE IF NOT EXISTS users (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(120) NOT NULL,
    email VARCHAR(190) NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL,
    role ENUM('admin', 'user') NOT NULL DEFAULT 'user',
    status ENUM('active', 'suspended') NOT NULL DEFAULT 'active',
    email_verified_at DATETIME NULL,
    created_at DATETIME NOT NULL,
    updated_at DATETIME NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS email_verifications (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    user_id INT UNSIGNED NOT NULL,
    token CHAR(64) NOT NULL,
    expires_at DATETIME NOT NULL,
    used_at DATETIME NULL,
    created_at DATETIME NOT NULL,
    CONSTRAINT fk_email_verifications_user FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    INDEX idx_email_verifications_token (token)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS password_resets (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    user_id INT UNSIGNED NOT NULL,
    token CHAR(64) NOT NULL,
    expires_at DATETIME NOT NULL,
    used_at DATETIME NULL,
    created_at DATETIME NOT NULL,
    CONSTRAINT fk_password_resets_user FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    INDEX idx_password_resets_token (token)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS plans (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(120) NOT NULL,
    price DECIMAL(10,2) NOT NULL DEFAULT 0.00,
    duration_days INT UNSIGNED NOT NULL,
    daily_sms_limit INT UNSIGNED NOT NULL,
    sms_per_minute_limit INT UNSIGNED NOT NULL DEFAULT 30,
    device_limit INT UNSIGNED NOT NULL DEFAULT 1,
    created_at DATETIME NOT NULL,
    updated_at DATETIME NOT NULL,
    UNIQUE KEY uniq_plans_name (name)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS subscriptions (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    user_id INT UNSIGNED NOT NULL,
    plan_id INT UNSIGNED NOT NULL,
    status ENUM('active', 'expired', 'cancelled') NOT NULL DEFAULT 'active',
    starts_at DATETIME NOT NULL,
    ends_at DATETIME NOT NULL,
    created_at DATETIME NOT NULL,
    updated_at DATETIME NOT NULL,
    CONSTRAINT fk_subscriptions_user FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    CONSTRAINT fk_subscriptions_plan FOREIGN KEY (plan_id) REFERENCES plans(id) ON DELETE RESTRICT,
    INDEX idx_subscriptions_user_status (user_id, status)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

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

CREATE TABLE IF NOT EXISTS api_tokens (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    owner_type ENUM('user', 'device') NOT NULL,
    owner_id INT UNSIGNED NOT NULL,
    name VARCHAR(120) NOT NULL,
    token_hash CHAR(64) NOT NULL UNIQUE,
    last_used_at DATETIME NULL,
    expires_at DATETIME NULL,
    created_at DATETIME NOT NULL,
    updated_at DATETIME NOT NULL,
    INDEX idx_api_tokens_owner (owner_type, owner_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS devices (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    user_id INT UNSIGNED NULL,
    device_uuid VARCHAR(190) NOT NULL UNIQUE,
    device_name VARCHAR(190) NOT NULL,
    brand VARCHAR(120) NULL,
    model VARCHAR(120) NULL,
    android_version VARCHAR(50) NULL,
    phone_number VARCHAR(50) NULL,
    app_version VARCHAR(30) NULL,
    pairing_code VARCHAR(12) NOT NULL UNIQUE,
    status ENUM('online', 'offline', 'paused') NOT NULL DEFAULT 'offline',
    battery_level TINYINT UNSIGNED NULL,
    signal_strength VARCHAR(40) NULL,
    network_type VARCHAR(40) NULL,
    paired_at DATETIME NULL,
    last_seen_at DATETIME NULL,
    created_at DATETIME NOT NULL,
    updated_at DATETIME NOT NULL,
    CONSTRAINT fk_devices_user FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL,
    INDEX idx_devices_user (user_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS contacts (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    user_id INT UNSIGNED NOT NULL,
    first_name VARCHAR(120) NULL,
    last_name VARCHAR(120) NULL,
    phone_number VARCHAR(50) NOT NULL,
    custom_fields JSON NULL,
    created_at DATETIME NOT NULL,
    updated_at DATETIME NOT NULL,
    CONSTRAINT fk_contacts_user FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    INDEX idx_contacts_user (user_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS contact_groups (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    user_id INT UNSIGNED NOT NULL,
    name VARCHAR(120) NOT NULL,
    created_at DATETIME NOT NULL,
    updated_at DATETIME NOT NULL,
    CONSTRAINT fk_contact_groups_user FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    UNIQUE KEY uniq_contact_groups_user_name (user_id, name)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS group_contacts (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    group_id INT UNSIGNED NOT NULL,
    contact_id INT UNSIGNED NOT NULL,
    created_at DATETIME NOT NULL,
    CONSTRAINT fk_group_contacts_group FOREIGN KEY (group_id) REFERENCES contact_groups(id) ON DELETE CASCADE,
    CONSTRAINT fk_group_contacts_contact FOREIGN KEY (contact_id) REFERENCES contacts(id) ON DELETE CASCADE,
    UNIQUE KEY uniq_group_contact (group_id, contact_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS sms_batches (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    user_id INT UNSIGNED NOT NULL,
    title VARCHAR(190) NOT NULL,
    audience_type ENUM('single', 'group', 'all') NOT NULL DEFAULT 'single',
    group_id INT UNSIGNED NULL,
    preferred_device_id INT UNSIGNED NULL,
    speed_per_minute INT UNSIGNED NOT NULL DEFAULT 30,
    scheduled_at DATETIME NOT NULL,
    created_at DATETIME NOT NULL,
    updated_at DATETIME NOT NULL,
    CONSTRAINT fk_sms_batches_user FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    CONSTRAINT fk_sms_batches_group FOREIGN KEY (group_id) REFERENCES contact_groups(id) ON DELETE SET NULL,
    CONSTRAINT fk_sms_batches_device FOREIGN KEY (preferred_device_id) REFERENCES devices(id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS sms_queue (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    batch_id INT UNSIGNED NOT NULL,
    user_id INT UNSIGNED NOT NULL,
    contact_id INT UNSIGNED NULL,
    device_id INT UNSIGNED NULL,
    preferred_device_id INT UNSIGNED NULL,
    phone_number VARCHAR(50) NOT NULL,
    message TEXT NOT NULL,
    status ENUM('pending', 'processing', 'sent', 'failed') NOT NULL DEFAULT 'pending',
    error_message VARCHAR(255) NULL,
    attempts INT UNSIGNED NOT NULL DEFAULT 0,
    scheduled_at DATETIME NOT NULL,
    last_attempt_at DATETIME NULL,
    sent_at DATETIME NULL,
    created_at DATETIME NOT NULL,
    updated_at DATETIME NOT NULL,
    CONSTRAINT fk_sms_queue_batch FOREIGN KEY (batch_id) REFERENCES sms_batches(id) ON DELETE CASCADE,
    CONSTRAINT fk_sms_queue_user FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    CONSTRAINT fk_sms_queue_contact FOREIGN KEY (contact_id) REFERENCES contacts(id) ON DELETE SET NULL,
    CONSTRAINT fk_sms_queue_device FOREIGN KEY (device_id) REFERENCES devices(id) ON DELETE SET NULL,
    CONSTRAINT fk_sms_queue_preferred_device FOREIGN KEY (preferred_device_id) REFERENCES devices(id) ON DELETE SET NULL,
    INDEX idx_sms_queue_status_schedule (status, scheduled_at),
    INDEX idx_sms_queue_user (user_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS settings (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `key` VARCHAR(120) NOT NULL UNIQUE,
    `value` TEXT NULL,
    updated_at DATETIME NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS user_agreement_acceptances (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    user_id INT UNSIGNED NOT NULL,
    document_key VARCHAR(60) NOT NULL,
    document_version VARCHAR(40) NOT NULL,
    accepted_at DATETIME NOT NULL,
    ip_address VARCHAR(64) NOT NULL,
    user_agent VARCHAR(255) NULL,
    created_at DATETIME NOT NULL,
    CONSTRAINT fk_user_agreement_acceptances_user FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    INDEX idx_user_agreement_acceptances_user (user_id),
    INDEX idx_user_agreement_acceptances_document (document_key, document_version)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO users (name, email, password_hash, role, status, email_verified_at, created_at, updated_at)
VALUES (
    'Platform Admin',
    'admin@example.com',
    '$2y$10$rq61AbuBFDvHq/MafBc23OXCJvTl3TwvW8dOxLRE3ZDPa32Daas1m',
    'admin',
    'active',
    NOW(),
    NOW(),
    NOW()
)
ON DUPLICATE KEY UPDATE updated_at = VALUES(updated_at);

INSERT INTO plans (name, price, duration_days, daily_sms_limit, sms_per_minute_limit, device_limit, created_at, updated_at)
VALUES
    ('Starter', 19.90, 30, 250, 30, 1, NOW(), NOW()),
    ('Growth', 49.90, 30, 1000, 60, 3, NOW(), NOW()),
    ('Agency', 99.90, 30, 5000, 120, 10, NOW(), NOW())
ON DUPLICATE KEY UPDATE updated_at = VALUES(updated_at);

INSERT INTO settings (`key`, `value`, updated_at)
VALUES
    ('site_name', 'SMS Portal', NOW()),
    ('contact_email', 'support@example.com', NOW()),
    ('contact_phone', '+90 555 555 5555', NOW()),
    ('contact_address', 'Istanbul, Turkiye', NOW()),
    ('whatsapp_number', '+90 555 555 5555', NOW()),
    ('api_rate_limit', '120', NOW()),
    ('notification_channel', 'polling', NOW()),
    ('smtp_enabled', '0', NOW()),
    ('smtp_host', '', NOW()),
    ('smtp_port', '587', NOW()),
    ('smtp_username', '', NOW()),
    ('smtp_password', '', NOW()),
    ('smtp_encryption', 'tls', NOW()),
    ('smtp_from_email', 'noreply@example.com', NOW()),
    ('smtp_from_name', 'SMS Portal', NOW()),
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
