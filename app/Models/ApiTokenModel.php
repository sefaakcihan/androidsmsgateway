<?php

declare(strict_types=1);

namespace App\Models;

final class ApiTokenModel extends BaseModel
{
    public function issue(string $ownerType, int $ownerId, string $name, ?string $expiresAt = null): string
    {
        $plain = bin2hex(random_bytes(32));
        $statement = $this->db()->prepare(
            'INSERT INTO api_tokens (owner_type, owner_id, name, token_hash, expires_at, created_at, updated_at)
             VALUES (:owner_type, :owner_id, :name, :token_hash, :expires_at, NOW(), NOW())'
        );
        $statement->execute([
            'owner_type' => $ownerType,
            'owner_id' => $ownerId,
            'name' => $name,
            'token_hash' => hash('sha256', $plain),
            'expires_at' => $expiresAt,
        ]);

        return $plain;
    }

    public function findByPlainText(string $plain): ?array
    {
        $statement = $this->db()->prepare(
            'SELECT * FROM api_tokens
             WHERE token_hash = :token_hash AND (expires_at IS NULL OR expires_at >= NOW())
             LIMIT 1'
        );
        $statement->execute(['token_hash' => hash('sha256', $plain)]);
        $record = $statement->fetch();

        if (!$record) {
            return null;
        }

        $this->touch((int) $record['id']);

        return $record;
    }

    public function touch(int $id): void
    {
        $statement = $this->db()->prepare('UPDATE api_tokens SET last_used_at = NOW(), updated_at = NOW() WHERE id = :id');
        $statement->execute(['id' => $id]);
    }

    public function allByOwner(string $ownerType, int $ownerId): array
    {
        $statement = $this->db()->prepare(
            'SELECT id, name, last_used_at, expires_at, created_at, updated_at
             FROM api_tokens
             WHERE owner_type = :owner_type AND owner_id = :owner_id
             ORDER BY created_at DESC'
        );
        $statement->execute([
            'owner_type' => $ownerType,
            'owner_id' => $ownerId,
        ]);

        return $statement->fetchAll();
    }

    public function revokeOwned(int $id, string $ownerType, int $ownerId): void
    {
        $statement = $this->db()->prepare(
            'DELETE FROM api_tokens
             WHERE id = :id AND owner_type = :owner_type AND owner_id = :owner_id'
        );
        $statement->execute([
            'id' => $id,
            'owner_type' => $ownerType,
            'owner_id' => $ownerId,
        ]);
    }

    public function revokeByOwner(string $ownerType, int $ownerId): void
    {
        $statement = $this->db()->prepare(
            'DELETE FROM api_tokens
             WHERE owner_type = :owner_type AND owner_id = :owner_id'
        );
        $statement->execute([
            'owner_type' => $ownerType,
            'owner_id' => $ownerId,
        ]);
    }

    public function revokeById(int $id): void
    {
        $statement = $this->db()->prepare('DELETE FROM api_tokens WHERE id = :id');
        $statement->execute(['id' => $id]);
    }
}
