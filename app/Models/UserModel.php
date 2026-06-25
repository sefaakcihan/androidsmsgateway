<?php

declare(strict_types=1);

namespace App\Models;

final class UserModel extends BaseModel
{
    public function create(array $data): int
    {
        $statement = $this->db()->prepare(
            'INSERT INTO users (name, email, password_hash, role, status, created_at, updated_at)
             VALUES (:name, :email, :password_hash, :role, :status, NOW(), NOW())'
        );

        $statement->execute([
            'name' => $data['name'],
            'email' => $data['email'],
            'password_hash' => $data['password_hash'],
            'role' => $data['role'] ?? 'user',
            'status' => $data['status'] ?? 'active',
        ]);

        return (int) $this->db()->lastInsertId();
    }

    public function find(int $id): ?array
    {
        $statement = $this->db()->prepare('SELECT * FROM users WHERE id = :id LIMIT 1');
        $statement->execute(['id' => $id]);
        $record = $statement->fetch();

        return $record ?: null;
    }

    public function findByEmail(string $email): ?array
    {
        $statement = $this->db()->prepare('SELECT * FROM users WHERE email = :email LIMIT 1');
        $statement->execute(['email' => mb_strtolower($email)]);
        $record = $statement->fetch();

        return $record ?: null;
    }

    public function existsWithEmailExcept(string $email, int $exceptId): bool
    {
        $statement = $this->db()->prepare(
            'SELECT id FROM users WHERE email = :email AND id != :id LIMIT 1'
        );
        $statement->execute([
            'email' => mb_strtolower($email),
            'id' => $exceptId,
        ]);

        return (bool) $statement->fetchColumn();
    }

    public function allWithSubscription(): array
    {
        $sql = <<<SQL
            SELECT u.*,
                   s.ends_at AS subscription_ends_at,
                   p.name AS plan_name
            FROM users u
            LEFT JOIN subscriptions s ON s.user_id = u.id AND s.status = 'active'
            LEFT JOIN plans p ON p.id = s.plan_id
            ORDER BY u.created_at DESC
        SQL;

        return $this->db()->query($sql)->fetchAll();
    }

    public function setStatus(int $id, string $status): void
    {
        $statement = $this->db()->prepare('UPDATE users SET status = :status, updated_at = NOW() WHERE id = :id');
        $statement->execute([
            'id' => $id,
            'status' => $status,
        ]);
    }

    public function updateProfile(int $id, array $data): void
    {
        $statement = $this->db()->prepare(
            'UPDATE users
             SET name = :name,
                 email = :email,
                 email_verified_at = :email_verified_at,
                 updated_at = NOW()
             WHERE id = :id'
        );

        $statement->execute([
            'id' => $id,
            'name' => $data['name'],
            'email' => mb_strtolower((string) $data['email']),
            'email_verified_at' => $data['email_verified_at'],
        ]);
    }

    public function updatePassword(int $id, string $passwordHash): void
    {
        $statement = $this->db()->prepare(
            'UPDATE users SET password_hash = :password_hash, updated_at = NOW() WHERE id = :id'
        );

        $statement->execute([
            'id' => $id,
            'password_hash' => $passwordHash,
        ]);
    }

    public function markEmailVerified(int $id): void
    {
        $statement = $this->db()->prepare('UPDATE users SET email_verified_at = NOW(), updated_at = NOW() WHERE id = :id');
        $statement->execute(['id' => $id]);
    }
}
