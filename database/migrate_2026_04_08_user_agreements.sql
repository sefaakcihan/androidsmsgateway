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
