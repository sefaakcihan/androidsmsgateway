<?php

declare(strict_types=1);

namespace App\Models;

final class SettingModel extends BaseModel
{
    public function allKeyed(): array
    {
        $rows = $this->db()->query('SELECT `key`, `value` FROM settings')->fetchAll();
        $settings = [];

        foreach ($rows as $row) {
            $settings[$row['key']] = $row['value'];
        }

        return $settings;
    }

    public function upsertMany(array $settings): void
    {
        $statement = $this->db()->prepare(
            'INSERT INTO settings (`key`, `value`, updated_at)
             VALUES (:key, :value, NOW())
             ON DUPLICATE KEY UPDATE `value` = VALUES(`value`), updated_at = NOW()'
        );

        foreach ($settings as $key => $value) {
            $statement->execute([
                'key' => $key,
                'value' => $value,
            ]);
        }
    }
}
