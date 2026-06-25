<?php

declare(strict_types=1);

namespace App\Models;

final class GroupModel extends BaseModel
{
    public function allByUser(int $userId): array
    {
        $statement = $this->db()->prepare(
            'SELECT g.*, COUNT(gc.contact_id) AS contact_count
             FROM contact_groups g
             LEFT JOIN group_contacts gc ON gc.group_id = g.id
             WHERE g.user_id = :user_id
             GROUP BY g.id
             ORDER BY g.created_at DESC'
        );
        $statement->execute(['user_id' => $userId]);

        return $statement->fetchAll();
    }

    public function create(int $userId, string $name): int
    {
        $existing = $this->findByName($userId, $name);

        if ($existing !== null) {
            return (int) $existing['id'];
        }

        $statement = $this->db()->prepare(
            'INSERT INTO contact_groups (user_id, name, created_at, updated_at)
             VALUES (:user_id, :name, NOW(), NOW())'
        );
        $statement->execute([
            'user_id' => $userId,
            'name' => $name,
        ]);

        return (int) $this->db()->lastInsertId();
    }

    public function findByName(int $userId, string $name): ?array
    {
        $statement = $this->db()->prepare(
            'SELECT * FROM contact_groups WHERE user_id = :user_id AND name = :name LIMIT 1'
        );
        $statement->execute([
            'user_id' => $userId,
            'name' => $name,
        ]);
        $record = $statement->fetch();

        return $record ?: null;
    }

    public function addContact(int $groupId, int $contactId): void
    {
        $statement = $this->db()->prepare(
            'INSERT IGNORE INTO group_contacts (group_id, contact_id, created_at)
             VALUES (:group_id, :contact_id, NOW())'
        );
        $statement->execute([
            'group_id' => $groupId,
            'contact_id' => $contactId,
        ]);
    }

    public function removeAllForContact(int $contactId): void
    {
        $statement = $this->db()->prepare('DELETE FROM group_contacts WHERE contact_id = :contact_id');
        $statement->execute(['contact_id' => $contactId]);
    }

    public function firstGroupIdForContact(int $contactId, int $userId): ?int
    {
        $statement = $this->db()->prepare(
            'SELECT gc.group_id
             FROM group_contacts gc
             INNER JOIN contact_groups g ON g.id = gc.group_id
             WHERE gc.contact_id = :contact_id AND g.user_id = :user_id
             ORDER BY gc.id ASC
             LIMIT 1'
        );
        $statement->execute([
            'contact_id' => $contactId,
            'user_id' => $userId,
        ]);
        $record = $statement->fetch();

        return $record ? (int) $record['group_id'] : null;
    }

    public function syncSingleGroup(int $contactId, int $userId, ?int $groupId): void
    {
        $this->removeAllForContact($contactId);

        if ($groupId === null || $groupId <= 0) {
            return;
        }

        $statement = $this->db()->prepare(
            'SELECT id FROM contact_groups WHERE id = :id AND user_id = :user_id LIMIT 1'
        );
        $statement->execute([
            'id' => $groupId,
            'user_id' => $userId,
        ]);

        if ($statement->fetch()) {
            $this->addContact($groupId, $contactId);
        }
    }

    public function contacts(int $groupId, int $userId): array
    {
        $statement = $this->db()->prepare(
            'SELECT c.* FROM contacts c
             INNER JOIN group_contacts gc ON gc.contact_id = c.id
             INNER JOIN contact_groups g ON g.id = gc.group_id
             WHERE gc.group_id = :group_id AND g.user_id = :user_id
             ORDER BY c.first_name, c.last_name'
        );
        $statement->execute([
            'group_id' => $groupId,
            'user_id' => $userId,
        ]);

        return $statement->fetchAll();
    }
}
