<?php

declare(strict_types=1);

namespace App\Models;

final class PaymentTransactionModel extends BaseModel
{
    public function createPending(array $data): int
    {
        $statement = $this->db()->prepare(
            'INSERT INTO payment_transactions (
                user_id, plan_id, provider, action_type, merchant_oid, amount, currency, status,
                checkout_token, fail_reason, provider_reference, callback_payload, paid_at, created_at, updated_at
             ) VALUES (
                :user_id, :plan_id, :provider, :action_type, :merchant_oid, :amount, :currency, :status,
                :checkout_token, :fail_reason, :provider_reference, :callback_payload, :paid_at, NOW(), NOW()
             )'
        );

        $statement->execute([
            'user_id' => $data['user_id'],
            'plan_id' => $data['plan_id'],
            'provider' => $data['provider'] ?? 'paytr',
            'action_type' => $data['action_type'] ?? 'purchase',
            'merchant_oid' => $data['merchant_oid'],
            'amount' => $data['amount'],
            'currency' => $data['currency'] ?? 'TRY',
            'status' => $data['status'] ?? 'pending',
            'checkout_token' => $data['checkout_token'] ?? null,
            'fail_reason' => $data['fail_reason'] ?? null,
            'provider_reference' => $data['provider_reference'] ?? null,
            'callback_payload' => $data['callback_payload'] ?? null,
            'paid_at' => $data['paid_at'] ?? null,
        ]);

        return (int) $this->db()->lastInsertId();
    }

    public function findByMerchantOid(string $merchantOid): ?array
    {
        $statement = $this->db()->prepare(
            'SELECT t.*, p.name AS plan_name, p.duration_days, p.daily_sms_limit
             FROM payment_transactions t
             INNER JOIN plans p ON p.id = t.plan_id
             WHERE t.merchant_oid = :merchant_oid
             LIMIT 1'
        );
        $statement->execute(['merchant_oid' => $merchantOid]);
        $record = $statement->fetch();

        return $record ?: null;
    }

    public function findOwnedByMerchantOid(int $userId, string $merchantOid): ?array
    {
        $statement = $this->db()->prepare(
            'SELECT t.*, p.name AS plan_name, p.duration_days, p.daily_sms_limit
             FROM payment_transactions t
             INNER JOIN plans p ON p.id = t.plan_id
             WHERE t.user_id = :user_id AND t.merchant_oid = :merchant_oid
             LIMIT 1'
        );
        $statement->execute([
            'user_id' => $userId,
            'merchant_oid' => $merchantOid,
        ]);
        $record = $statement->fetch();

        return $record ?: null;
    }

    public function setCheckoutToken(int $id, string $token): void
    {
        $statement = $this->db()->prepare(
            'UPDATE payment_transactions
             SET checkout_token = :checkout_token, updated_at = NOW()
             WHERE id = :id'
        );
        $statement->execute([
            'id' => $id,
            'checkout_token' => $token,
        ]);
    }

    public function markPaidByMerchantOid(string $merchantOid, ?string $providerReference, array $callbackPayload): void
    {
        $statement = $this->db()->prepare(
            'UPDATE payment_transactions
             SET status = :status,
                 provider_reference = :provider_reference,
                 callback_payload = :callback_payload,
                 fail_reason = NULL,
                 paid_at = NOW(),
                 updated_at = NOW()
             WHERE merchant_oid = :merchant_oid'
        );
        $statement->execute([
            'status' => 'paid',
            'provider_reference' => $providerReference,
            'callback_payload' => json_encode($callbackPayload, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES),
            'merchant_oid' => $merchantOid,
        ]);
    }

    public function markFailedByMerchantOid(string $merchantOid, string $failReason, array $callbackPayload): void
    {
        $statement = $this->db()->prepare(
            'UPDATE payment_transactions
             SET status = :status,
                 fail_reason = :fail_reason,
                 callback_payload = :callback_payload,
                 updated_at = NOW()
             WHERE merchant_oid = :merchant_oid'
        );
        $statement->execute([
            'status' => 'failed',
            'fail_reason' => $failReason,
            'callback_payload' => json_encode($callbackPayload, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES),
            'merchant_oid' => $merchantOid,
        ]);
    }

    public function recentByUser(int $userId, int $limit = 100): array
    {
        $statement = $this->db()->prepare(
            'SELECT t.*, p.name AS plan_name
             FROM payment_transactions t
             INNER JOIN plans p ON p.id = t.plan_id
             WHERE t.user_id = :user_id
             ORDER BY t.created_at DESC
             LIMIT :limit'
        );
        $statement->bindValue(':user_id', $userId, \PDO::PARAM_INT);
        $statement->bindValue(':limit', $limit, \PDO::PARAM_INT);
        $statement->execute();

        return $statement->fetchAll();
    }

    public function adminRecent(int $limit = 500): array
    {
        $statement = $this->db()->prepare(
            'SELECT t.*,
                    u.name AS user_name,
                    u.email AS user_email,
                    p.name AS plan_name
             FROM payment_transactions t
             INNER JOIN users u ON u.id = t.user_id
             INNER JOIN plans p ON p.id = t.plan_id
             ORDER BY t.created_at DESC
             LIMIT :limit'
        );
        $statement->bindValue(':limit', $limit, \PDO::PARAM_INT);
        $statement->execute();

        return $statement->fetchAll();
    }
}
