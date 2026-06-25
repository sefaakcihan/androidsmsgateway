<?php

declare(strict_types=1);

namespace App\Models;

final class PasswordResetModel extends BaseModel
{
    public function create(int $userId, string $token): void
    {
        $statement = $this->db()->prepare(
            'INSERT INTO password_resets (user_id, token, expires_at, created_at)
             VALUES (:user_id, :token, DATE_ADD(NOW(), INTERVAL 2 HOUR), NOW())'
        );
        $statement->execute([
            'user_id' => $userId,
            'token' => hash('sha256', $token),
        ]);
    }

    public function findActive(string $token): ?array
    {
        $statement = $this->db()->prepare(
            'SELECT * FROM password_resets
             WHERE token = :token AND used_at IS NULL AND expires_at >= NOW()
             ORDER BY id DESC LIMIT 1'
        );
        $statement->execute(['token' => hash('sha256', $token)]);
        $record = $statement->fetch();

        return $record ?: null;
    }

    public function consume(int $id): void
    {
        $statement = $this->db()->prepare('UPDATE password_resets SET used_at = NOW() WHERE id = :id');
        $statement->execute(['id' => $id]);
    }
}
