<?php

declare(strict_types=1);

namespace App\Models;

final class DeviceModel extends BaseModel
{
    public function findByUuid(string $uuid): ?array
    {
        $statement = $this->db()->prepare('SELECT * FROM devices WHERE device_uuid = :uuid LIMIT 1');
        $statement->execute(['uuid' => $uuid]);
        $record = $statement->fetch();

        return $record ?: null;
    }

    public function findById(int $id): ?array
    {
        $statement = $this->db()->prepare('SELECT * FROM devices WHERE id = :id LIMIT 1');
        $statement->execute(['id' => $id]);
        $record = $statement->fetch();

        return $record ?: null;
    }

    public function findOwned(int $id, int $userId): ?array
    {
        $statement = $this->db()->prepare(
            'SELECT * FROM devices WHERE id = :id AND user_id = :user_id LIMIT 1'
        );
        $statement->execute([
            'id' => $id,
            'user_id' => $userId,
        ]);
        $record = $statement->fetch();

        return $record ?: null;
    }

    public function register(array $data): int
    {
        $existing = $this->findByUuid($data['device_uuid']);

        if ($existing !== null) {
            $incomingDeviceName = trim((string) ($data['device_name'] ?? ''));
            $currentDeviceName = trim((string) ($existing['device_name'] ?? ''));
            $hasPairedUser = !empty($existing['user_id']);

            // Kullanıcı tarafından verilen özel adı koru; cihaz yeniden kayıt olduğunda ezilmesin.
            $resolvedDeviceName = ($hasPairedUser && $currentDeviceName !== '')
                ? $currentDeviceName
                : ($incomingDeviceName !== '' ? $incomingDeviceName : 'Android Device');

            $statement = $this->db()->prepare(
                'UPDATE devices
                 SET device_name = :device_name, brand = :brand, model = :model, android_version = :android_version,
                     phone_number = :phone_number, app_version = :app_version, pairing_code = :pairing_code,
                     status = :status, updated_at = NOW()
                 WHERE id = :id'
            );
            $statement->execute([
                'id' => $existing['id'],
                'device_name' => $resolvedDeviceName,
                'brand' => $data['brand'],
                'model' => $data['model'],
                'android_version' => $data['android_version'],
                'phone_number' => $data['phone_number'],
                'app_version' => $data['app_version'],
                'pairing_code' => $existing['pairing_code'] ?: $data['pairing_code'],
                'status' => 'online',
            ]);

            return (int) $existing['id'];
        }

        $statement = $this->db()->prepare(
            'INSERT INTO devices (user_id, device_uuid, device_name, brand, model, android_version, phone_number, app_version,
             pairing_code, status, created_at, updated_at)
             VALUES (NULL, :device_uuid, :device_name, :brand, :model, :android_version, :phone_number, :app_version,
             :pairing_code, :status, NOW(), NOW())'
        );
        $statement->execute([
            'device_uuid' => $data['device_uuid'],
            'device_name' => $data['device_name'],
            'brand' => $data['brand'],
            'model' => $data['model'],
            'android_version' => $data['android_version'],
            'phone_number' => $data['phone_number'],
            'app_version' => $data['app_version'],
            'pairing_code' => $data['pairing_code'],
            'status' => 'online',
        ]);

        return (int) $this->db()->lastInsertId();
    }

    public function findByPairingCode(string $code): ?array
    {
        $statement = $this->db()->prepare('SELECT * FROM devices WHERE pairing_code = :pairing_code LIMIT 1');
        $statement->execute(['pairing_code' => strtoupper($code)]);
        $record = $statement->fetch();

        return $record ?: null;
    }

    public function pairToUser(int $deviceId, int $userId): void
    {
        $statement = $this->db()->prepare(
            'UPDATE devices
             SET user_id = :user_id, paired_at = COALESCE(paired_at, NOW()), updated_at = NOW()
             WHERE id = :id'
        );
        $statement->execute([
            'id' => $deviceId,
            'user_id' => $userId,
        ]);
    }

    public function allByUser(int $userId): array
    {
        $statement = $this->db()->prepare(
            'SELECT *,
             CASE
                WHEN status = "paused" THEN "paused"
                WHEN last_seen_at >= DATE_SUB(NOW(), INTERVAL 1 MINUTE) THEN "online"
                ELSE "offline"
             END AS computed_status
             FROM devices
             WHERE user_id = :user_id
             ORDER BY created_at DESC'
        );
        $statement->execute(['user_id' => $userId]);

        return $statement->fetchAll();
    }

    public function statusSnapshotByUser(int $userId): array
    {
        $statement = $this->db()->prepare(
            'SELECT id, battery_level, last_seen_at,
             CASE
                WHEN status = "paused" THEN "paused"
                WHEN last_seen_at >= DATE_SUB(NOW(), INTERVAL 1 MINUTE) THEN "online"
                ELSE "offline"
             END AS computed_status
             FROM devices
             WHERE user_id = :user_id'
        );
        $statement->execute(['user_id' => $userId]);

        return $statement->fetchAll();
    }

    public function countByUser(int $userId): int
    {
        $statement = $this->db()->prepare(
            'SELECT COUNT(*) AS total FROM devices WHERE user_id = :user_id'
        );
        $statement->execute(['user_id' => $userId]);
        $row = $statement->fetch();

        return (int) ($row['total'] ?? 0);
    }

    public function updateHeartbeat(int $deviceId, array $data): void
    {
        $statement = $this->db()->prepare(
            'UPDATE devices
             SET battery_level = :battery_level, signal_strength = :signal_strength, network_type = :network_type,
                 status = CASE WHEN status = "paused" THEN "paused" ELSE :status END,
                 last_seen_at = NOW(), updated_at = NOW()
             WHERE id = :id'
        );
        $statement->execute([
            'id' => $deviceId,
            'battery_level' => $data['battery_level'],
            'signal_strength' => $data['signal_strength'],
            'network_type' => $data['network_type'],
            'status' => $data['status'] ?? 'online',
        ]);
    }

    public function activeCount(): int
    {
        $statement = $this->db()->query(
            'SELECT COUNT(*) AS total
             FROM devices
             WHERE status != "paused"
               AND last_seen_at >= DATE_SUB(NOW(), INTERVAL 1 MINUTE)'
        );
        $row = $statement->fetch();

        return (int) ($row['total'] ?? 0);
    }

    public function updateOwned(int $deviceId, int $userId, array $data): void
    {
        $statement = $this->db()->prepare(
            'UPDATE devices
             SET device_name = :device_name,
                 phone_number = :phone_number,
                 status = :status,
                 updated_at = NOW()
             WHERE id = :id AND user_id = :user_id'
        );
        $statement->execute([
            'id' => $deviceId,
            'user_id' => $userId,
            'device_name' => $data['device_name'],
            'phone_number' => $data['phone_number'],
            'status' => $data['status'],
        ]);
    }

    public function updateNameOwned(int $deviceId, int $userId, string $deviceName): void
    {
        $statement = $this->db()->prepare(
            'UPDATE devices
             SET device_name = :device_name,
                 updated_at = NOW()
             WHERE id = :id AND user_id = :user_id'
        );
        $statement->execute([
            'id' => $deviceId,
            'user_id' => $userId,
            'device_name' => $deviceName,
        ]);
    }

    public function deleteOwned(int $deviceId, int $userId): void
    {
        $statement = $this->db()->prepare(
            'DELETE FROM devices WHERE id = :id AND user_id = :user_id'
        );
        $statement->execute([
            'id' => $deviceId,
            'user_id' => $userId,
        ]);
    }
}
