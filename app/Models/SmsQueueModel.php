<?php

declare(strict_types=1);

namespace App\Models;

final class SmsQueueModel extends BaseModel
{
    public function createBatch(array $data): int
    {
        $statement = $this->db()->prepare(
            'INSERT INTO sms_batches (user_id, title, audience_type, group_id, preferred_device_id, speed_per_minute,
             scheduled_at, created_at, updated_at)
             VALUES (:user_id, :title, :audience_type, :group_id, :preferred_device_id, :speed_per_minute,
             :scheduled_at, NOW(), NOW())'
        );
        $statement->execute([
            'user_id' => $data['user_id'],
            'title' => $data['title'],
            'audience_type' => $data['audience_type'],
            'group_id' => $data['group_id'],
            'preferred_device_id' => $data['preferred_device_id'],
            'speed_per_minute' => $data['speed_per_minute'],
            'scheduled_at' => $data['scheduled_at'],
        ]);

        return (int) $this->db()->lastInsertId();
    }

    public function createItem(array $data): void
    {
        $statement = $this->db()->prepare(
            'INSERT INTO sms_queue (batch_id, user_id, contact_id, preferred_device_id, phone_number, message,
             status, scheduled_at, created_at, updated_at)
             VALUES (:batch_id, :user_id, :contact_id, :preferred_device_id, :phone_number, :message,
             :status, :scheduled_at, NOW(), NOW())'
        );
        $statement->execute([
            'batch_id' => $data['batch_id'],
            'user_id' => $data['user_id'],
            'contact_id' => $data['contact_id'],
            'preferred_device_id' => $data['preferred_device_id'],
            'phone_number' => $data['phone_number'],
            'message' => $data['message'],
            'status' => $data['status'] ?? 'pending',
            'scheduled_at' => $data['scheduled_at'],
        ]);
    }

    public function recentByUser(int $userId, int $limit = 50): array
    {
        $statement = $this->db()->prepare(
            'SELECT q.*, d.device_name
             FROM sms_queue q
             LEFT JOIN devices d ON d.id = q.device_id
             WHERE q.user_id = :user_id
             ORDER BY q.created_at DESC
             LIMIT :limit'
        );
        $statement->bindValue(':user_id', $userId, \PDO::PARAM_INT);
        $statement->bindValue(':limit', $limit, \PDO::PARAM_INT);
        $statement->execute();

        return $statement->fetchAll();
    }

    public function exportByUser(int $userId): array
    {
        $statement = $this->db()->prepare(
            'SELECT q.id, q.phone_number, q.message, q.status, q.error_message, q.scheduled_at, q.sent_at,
                    d.device_name, q.created_at
             FROM sms_queue q
             LEFT JOIN devices d ON d.id = q.device_id
             WHERE q.user_id = :user_id
             ORDER BY q.created_at DESC'
        );
        $statement->execute(['user_id' => $userId]);

        return $statement->fetchAll();
    }

    public function dueTasksForDevice(int $userId, int $deviceId, int $limit = 20): array
    {
        try {
            $this->db()->beginTransaction();

            $statement = $this->db()->prepare(
                'SELECT * FROM sms_queue
                 WHERE user_id = :user_id
                   AND status = :status
                   AND scheduled_at <= NOW()
                   AND (preferred_device_id IS NULL OR preferred_device_id = :device_id)
                 ORDER BY scheduled_at ASC
                 LIMIT :limit
                 FOR UPDATE'
            );
            $statement->bindValue(':user_id', $userId, \PDO::PARAM_INT);
            $statement->bindValue(':status', 'pending');
            $statement->bindValue(':device_id', $deviceId, \PDO::PARAM_INT);
            $statement->bindValue(':limit', $limit, \PDO::PARAM_INT);
            $statement->execute();
            $rows = $statement->fetchAll();

            if ($rows !== []) {
                $update = $this->db()->prepare(
                    'UPDATE sms_queue
                     SET status = :status, device_id = :device_id, last_attempt_at = NOW(),
                         attempts = attempts + 1, updated_at = NOW()
                     WHERE id = :id'
                );

                foreach ($rows as $row) {
                    $update->execute([
                        'status' => 'processing',
                        'device_id' => $deviceId,
                        'id' => $row['id'],
                    ]);
                }
            }

            $this->db()->commit();
            return $rows;
        } catch (\Throwable $exception) {
            if ($this->db()->inTransaction()) {
                $this->db()->rollBack();
            }

            throw $exception;
        }
    }

    public function markResult(int $id, int $deviceId, string $status, ?string $errorMessage = null): bool
    {
        if ($status === 'sent') {
            $statement = $this->db()->prepare(
                'UPDATE sms_queue
                 SET status = :status, error_message = :error_message, sent_at = NOW(), updated_at = NOW()
                 WHERE id = :id AND device_id = :device_id'
            );
        } else {
            $statement = $this->db()->prepare(
                'UPDATE sms_queue
                 SET status = :status, error_message = :error_message, updated_at = NOW()
                 WHERE id = :id AND device_id = :device_id'
            );
        }

        $statement->execute([
            'id' => $id,
            'device_id' => $deviceId,
            'status' => $status,
            'error_message' => $errorMessage,
        ]);

        return $statement->rowCount() > 0;
    }

    public function countsForUser(int $userId): array
    {
        $statement = $this->db()->prepare(
            'SELECT
                SUM(CASE WHEN status = "pending" THEN 1 ELSE 0 END) AS pending_count,
                SUM(CASE WHEN status = "sent" THEN 1 ELSE 0 END) AS sent_count,
                SUM(CASE WHEN status = "failed" THEN 1 ELSE 0 END) AS failed_count,
                SUM(CASE WHEN status = "sent" AND DATE(sent_at) = CURDATE() THEN 1 ELSE 0 END) AS sent_today
             FROM sms_queue
             WHERE user_id = :user_id'
        );
        $statement->execute(['user_id' => $userId]);
        $row = $statement->fetch();

        return [
            'pending_count' => (int) ($row['pending_count'] ?? 0),
            'sent_count' => (int) ($row['sent_count'] ?? 0),
            'failed_count' => (int) ($row['failed_count'] ?? 0),
            'sent_today' => (int) ($row['sent_today'] ?? 0),
        ];
    }

    public function adminQueueSnapshot(): array
    {
        return $this->db()->query(
            'SELECT status, COUNT(*) AS total
             FROM sms_queue
             GROUP BY status'
        )->fetchAll();
    }

    public function retryFailed(int $id): void
    {
        $statement = $this->db()->prepare(
            'UPDATE sms_queue
             SET status = :status, error_message = NULL, scheduled_at = NOW(), updated_at = NOW()
             WHERE id = :id AND status = :failed'
        );
        $statement->execute([
            'id' => $id,
            'status' => 'pending',
            'failed' => 'failed',
        ]);
    }

    public function adminRecent(int $limit = 300): array
    {
        $statement = $this->db()->prepare(
            'SELECT q.*,
                    u.name AS user_name,
                    u.email AS user_email,
                    d.device_name
             FROM sms_queue q
             INNER JOIN users u ON u.id = q.user_id
             LEFT JOIN devices d ON d.id = q.device_id
             ORDER BY q.created_at DESC
             LIMIT :limit'
        );
        $statement->bindValue(':limit', $limit, \PDO::PARAM_INT);
        $statement->execute();

        return $statement->fetchAll();
    }
}
