<?php

declare(strict_types=1);

return [
    'name' => env('APP_NAME', 'SMS Portal'),
    'env' => env('APP_ENV', 'production'),
    'debug' => filter_var((string) env('APP_DEBUG', 'false'), FILTER_VALIDATE_BOOL),
    'url' => rtrim((string) env('APP_URL', 'http://localhost:8000'), '/'),
    'timezone' => env('APP_TIMEZONE', 'Europe/Istanbul'),
    'mail_from' => env('MAIL_FROM', 'noreply@example.com'),
    'mail_from_name' => env('MAIL_FROM_NAME', 'SMS Portal'),
    'smtp_enabled' => filter_var((string) env('SMTP_ENABLED', 'false'), FILTER_VALIDATE_BOOL),
    'smtp_host' => env('SMTP_HOST', ''),
    'smtp_port' => (int) env('SMTP_PORT', 587),
    'smtp_username' => env('SMTP_USERNAME', ''),
    'smtp_password' => env('SMTP_PASSWORD', ''),
    'smtp_encryption' => env('SMTP_ENCRYPTION', 'tls'),
    'smtp_from_email' => env('SMTP_FROM_EMAIL', env('MAIL_FROM', 'noreply@example.com')),
    'smtp_from_name' => env('SMTP_FROM_NAME', env('MAIL_FROM_NAME', 'SMS Portal')),
    'paytr_enabled' => filter_var((string) env('PAYTR_ENABLED', 'false'), FILTER_VALIDATE_BOOL),
    'paytr_merchant_id' => env('PAYTR_MERCHANT_ID', ''),
    'paytr_merchant_key' => env('PAYTR_MERCHANT_KEY', ''),
    'paytr_merchant_salt' => env('PAYTR_MERCHANT_SALT', ''),
    'paytr_test_mode' => filter_var((string) env('PAYTR_TEST_MODE', 'false'), FILTER_VALIDATE_BOOL),
    'paytr_debug_on' => filter_var((string) env('PAYTR_DEBUG_ON', 'false'), FILTER_VALIDATE_BOOL),
    'rate_limit_per_minute' => (int) env('RATE_LIMIT_PER_MINUTE', 120),
    'device_rate_limit_per_minute' => (int) env('DEVICE_RATE_LIMIT_PER_MINUTE', 1200),
    'device_task_batch_limit' => (int) env('DEVICE_TASK_BATCH_LIMIT', 20),
];
