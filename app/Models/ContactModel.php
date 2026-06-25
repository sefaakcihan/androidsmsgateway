<?php

declare(strict_types=1);

namespace App\Models;

final class ContactModel extends BaseModel
{
    public function allByUser(int $userId): array
    {
        $statement = $this->db()->prepare(
            'SELECT * FROM contacts WHERE user_id = :user_id ORDER BY created_at DESC'
        );
        $statement->execute(['user_id' => $userId]);

        return $statement->fetchAll();
    }

    public function create(array $data): int
    {
        $statement = $this->db()->prepare(
            'INSERT INTO contacts (user_id, first_name, last_name, phone_number, custom_fields, created_at, updated_at)
             VALUES (:user_id, :first_name, :last_name, :phone_number, :custom_fields, NOW(), NOW())'
        );
        $statement->execute([
            'user_id' => $data['user_id'],
            'first_name' => $data['first_name'],
            'last_name' => $data['last_name'],
            'phone_number' => $data['phone_number'],
            'custom_fields' => $data['custom_fields'] ?? null,
        ]);

        return (int) $this->db()->lastInsertId();
    }

    public function findOwned(int $contactId, int $userId): ?array
    {
        $statement = $this->db()->prepare(
            'SELECT * FROM contacts WHERE id = :id AND user_id = :user_id LIMIT 1'
        );
        $statement->execute([
            'id' => $contactId,
            'user_id' => $userId,
        ]);
        $record = $statement->fetch();

        return $record ?: null;
    }

    public function updateOwned(int $contactId, int $userId, array $data): void
    {
        $statement = $this->db()->prepare(
            'UPDATE contacts
             SET first_name = :first_name, last_name = :last_name, phone_number = :phone_number,
                 custom_fields = :custom_fields, updated_at = NOW()
             WHERE id = :id AND user_id = :user_id'
        );
        $statement->execute([
            'id' => $contactId,
            'user_id' => $userId,
            'first_name' => $data['first_name'],
            'last_name' => $data['last_name'],
            'phone_number' => $data['phone_number'],
            'custom_fields' => $data['custom_fields'] ?? null,
        ]);
    }

    public function deleteOwned(int $contactId, int $userId): void
    {
        $statement = $this->db()->prepare(
            'DELETE FROM contacts WHERE id = :id AND user_id = :user_id'
        );
        $statement->execute([
            'id' => $contactId,
            'user_id' => $userId,
        ]);
    }
}
