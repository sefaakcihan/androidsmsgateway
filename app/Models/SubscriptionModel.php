<?php

declare(strict_types=1);

namespace App\Models;

use RuntimeException;

final class SubscriptionModel extends BaseModel
{
    public function activeForUser(int $userId): ?array
    {
        $statement = $this->db()->prepare(
            'SELECT s.*, p.name AS plan_name, p.daily_sms_limit, p.sms_per_minute_limit, p.device_limit, p.price, p.duration_days
             FROM subscriptions s
             INNER JOIN plans p ON p.id = s.plan_id
             WHERE s.user_id = :user_id AND s.status = :status AND s.ends_at >= NOW()
             ORDER BY s.ends_at DESC
             LIMIT 1'
        );
        $statement->execute([
            'user_id' => $userId,
            'status' => 'active',
        ]);
        $record = $statement->fetch();

        return $record ?: null;
    }

    public function assign(int $userId, int $planId): void
    {
        $plan = (new PlanModel())->find($planId);

        if ($plan === null) {
            return;
        }

        $startedTransaction = !$this->db()->inTransaction();
        if ($startedTransaction) {
            $this->db()->beginTransaction();
        }

        try {
            $this->expireActive($userId);
            $this->insertActive($userId, $planId, (int) $plan['duration_days']);
            if ($startedTransaction) {
                $this->db()->commit();
            }
        } catch (\Throwable $exception) {
            if ($startedTransaction && $this->db()->inTransaction()) {
                $this->db()->rollBack();
            }
            throw $exception;
        }
    }

    public function applyPaidPlanChange(int $userId, int $planId, string $actionType): array
    {
        $plan = (new PlanModel())->find($planId);

        if ($plan === null) {
            throw new RuntimeException('Paket bulunamadi.');
        }

        $normalizedAction = in_array($actionType, ['purchase', 'upgrade', 'extend'], true)
            ? $actionType
            : 'purchase';
        $durationDays = (int) ($plan['duration_days'] ?? 30);
        $active = $this->activeForUser($userId);

        $startedTransaction = !$this->db()->inTransaction();
        if ($startedTransaction) {
            $this->db()->beginTransaction();
        }

        try {
            if ($normalizedAction === 'extend' && $active !== null && (int) $active['plan_id'] === $planId) {
                $baseDate = new \DateTimeImmutable((string) $active['ends_at']);
                $now = new \DateTimeImmutable();
                if ($baseDate < $now) {
                    $baseDate = $now;
                }
                $newEndDate = $baseDate->modify('+' . $durationDays . ' days');

                $statement = $this->db()->prepare(
                    'UPDATE subscriptions
                     SET ends_at = :ends_at, updated_at = NOW()
                     WHERE id = :id'
                );
                $statement->execute([
                    'id' => $active['id'],
                    'ends_at' => $newEndDate->format('Y-m-d H:i:s'),
                ]);

                if ($startedTransaction) {
                    $this->db()->commit();
                }

                return [
                    'mode' => 'extend',
                    'subscription_id' => (int) $active['id'],
                    'starts_at' => (string) $active['starts_at'],
                    'ends_at' => $newEndDate->format('Y-m-d H:i:s'),
                ];
            }

            $this->expireActive($userId);
            $subscriptionId = $this->insertActive($userId, $planId, $durationDays);
            $created = $this->findById($subscriptionId);

            if ($startedTransaction) {
                $this->db()->commit();
            }

            return [
                'mode' => $normalizedAction === 'upgrade' ? 'upgrade' : 'purchase',
                'subscription_id' => $subscriptionId,
                'starts_at' => (string) ($created['starts_at'] ?? date('Y-m-d H:i:s')),
                'ends_at' => (string) ($created['ends_at'] ?? date('Y-m-d H:i:s')),
            ];
        } catch (\Throwable $exception) {
            if ($startedTransaction && $this->db()->inTransaction()) {
                $this->db()->rollBack();
            }
            throw $exception;
        }
    }

    public function estimatedRevenue(): float
    {
        $statement = $this->db()->query(
            'SELECT COALESCE(SUM(p.price), 0) AS revenue
             FROM subscriptions s
             INNER JOIN plans p ON p.id = s.plan_id
             WHERE s.status = "active" AND s.ends_at >= NOW()'
        );
        $row = $statement->fetch();

        return (float) ($row['revenue'] ?? 0);
    }

    public function adminList(int $limit = 300): array
    {
        $statement = $this->db()->prepare(
            'SELECT s.*,
                    u.name AS user_name,
                    u.email AS user_email,
                    p.name AS plan_name,
                    p.price AS plan_price,
                    p.daily_sms_limit,
                    p.sms_per_minute_limit,
                    p.device_limit
             FROM subscriptions s
             INNER JOIN users u ON u.id = s.user_id
             INNER JOIN plans p ON p.id = s.plan_id
             ORDER BY s.created_at DESC
             LIMIT :limit'
        );
        $statement->bindValue(':limit', $limit, \PDO::PARAM_INT);
        $statement->execute();

        return $statement->fetchAll();
    }

    private function expireActive(int $userId): void
    {
        $statement = $this->db()->prepare(
            'UPDATE subscriptions
             SET status = :status, updated_at = NOW()
             WHERE user_id = :user_id AND status = :current'
        );
        $statement->execute([
            'status' => 'expired',
            'user_id' => $userId,
            'current' => 'active',
        ]);
    }

    private function insertActive(int $userId, int $planId, int $durationDays): int
    {
        $statement = $this->db()->prepare(
            'INSERT INTO subscriptions (user_id, plan_id, status, starts_at, ends_at, created_at, updated_at)
             VALUES (:user_id, :plan_id, :status, NOW(), DATE_ADD(NOW(), INTERVAL :days DAY), NOW(), NOW())'
        );
        $statement->bindValue(':user_id', $userId, \PDO::PARAM_INT);
        $statement->bindValue(':plan_id', $planId, \PDO::PARAM_INT);
        $statement->bindValue(':status', 'active');
        $statement->bindValue(':days', $durationDays, \PDO::PARAM_INT);
        $statement->execute();

        return (int) $this->db()->lastInsertId();
    }

    private function findById(int $id): ?array
    {
        $statement = $this->db()->prepare('SELECT * FROM subscriptions WHERE id = :id LIMIT 1');
        $statement->execute(['id' => $id]);
        $record = $statement->fetch();

        return $record ?: null;
    }
}
