<?php

declare(strict_types=1);

namespace App\Models;

final class PlanModel extends BaseModel
{
    public function all(): array
    {
        return $this->db()->query('SELECT * FROM plans ORDER BY price ASC')->fetchAll();
    }

    public function find(int $id): ?array
    {
        $statement = $this->db()->prepare('SELECT * FROM plans WHERE id = :id LIMIT 1');
        $statement->execute(['id' => $id]);
        $record = $statement->fetch();

        return $record ?: null;
    }

    public function save(array $data): void
    {
        if (!empty($data['id'])) {
            $statement = $this->db()->prepare(
                'UPDATE plans SET name = :name, price = :price, duration_days = :duration_days,
                 daily_sms_limit = :daily_sms_limit, sms_per_minute_limit = :sms_per_minute_limit,
                 device_limit = :device_limit, updated_at = NOW() WHERE id = :id'
            );
            $statement->execute([
                'id' => $data['id'],
                'name' => $data['name'],
                'price' => $data['price'],
                'duration_days' => $data['duration_days'],
                'daily_sms_limit' => $data['daily_sms_limit'],
                'sms_per_minute_limit' => $data['sms_per_minute_limit'],
                'device_limit' => $data['device_limit'],
            ]);
            return;
        }

        $statement = $this->db()->prepare(
            'INSERT INTO plans (name, price, duration_days, daily_sms_limit, sms_per_minute_limit, device_limit, created_at, updated_at)
             VALUES (:name, :price, :duration_days, :daily_sms_limit, :sms_per_minute_limit, :device_limit, NOW(), NOW())'
        );
        $statement->execute([
            'name' => $data['name'],
            'price' => $data['price'],
            'duration_days' => $data['duration_days'],
            'daily_sms_limit' => $data['daily_sms_limit'],
            'sms_per_minute_limit' => $data['sms_per_minute_limit'],
            'device_limit' => $data['device_limit'],
        ]);
    }

    public function delete(int $id): void
    {
        $statement = $this->db()->prepare('DELETE FROM plans WHERE id = :id');
        $statement->execute(['id' => $id]);
    }
}
