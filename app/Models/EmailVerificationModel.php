<?php

declare(strict_types=1);

namespace App\Models;

final class EmailVerificationModel extends BaseModel
{
    public function create(int $userId, string $token): void
    {
        $statement = $this->db()->prepare(
            'INSERT INTO email_verifications (user_id, token, expires_at, created_at)
             VALUES (:user_id, :token, DATE_ADD(NOW(), INTERVAL 1 DAY), NOW())'
        );
        $statement->execute([
            'user_id' => $userId,
            'token' => hash('sha256', $token),
        ]);
    }

    public function findActive(string $token): ?array
    {
        $statement = $this->db()->prepare(
            'SELECT * FROM email_verifications
             WHERE token = :token AND used_at IS NULL AND expires_at >= NOW()
             ORDER BY id DESC LIMIT 1'
        );
        $statement->execute(['token' => hash('sha256', $token)]);
        $record = $statement->fetch();

        return $record ?: null;
    }

    public function consume(int $id): void
    {
        $statement = $this->db()->prepare('UPDATE email_verifications SET used_at = NOW() WHERE id = :id');
        $statement->execute(['id' => $id]);
    }
}
