<?php

declare(strict_types=1);

namespace App\Services;

final class QrPairStatusService
{
    public function createPending(string $pairToken, int $userId, string $expiresAt): void
    {
        $payload = [
            'user_id' => $userId,
            'status' => 'pending',
            'created_at' => date('Y-m-d H:i:s'),
            'updated_at' => date('Y-m-d H:i:s'),
            'expires_at' => $expiresAt,
            'paired_at' => null,
            'device_id' => null,
            'device_name' => null,
        ];

        $this->write($pairToken, $payload);
    }

    public function markPaired(string $pairToken, int $deviceId, string $deviceName): void
    {
        $current = $this->readRaw($pairToken) ?? [];
        $current['status'] = 'paired';
        $current['paired_at'] = date('Y-m-d H:i:s');
        $current['updated_at'] = date('Y-m-d H:i:s');
        $current['device_id'] = $deviceId;
        $current['device_name'] = $deviceName;

        $this->write($pairToken, $current);
    }

    public function read(string $pairToken): ?array
    {
        $payload = $this->readRaw($pairToken);
        if ($payload === null) {
            return null;
        }

        $status = (string) ($payload['status'] ?? 'pending');
        $expiresAt = (string) ($payload['expires_at'] ?? '');

        if (
            $status === 'pending'
            && $expiresAt !== ''
            && strtotime($expiresAt) !== false
            && strtotime($expiresAt) < time()
        ) {
            $payload['status'] = 'expired';
            $payload['updated_at'] = date('Y-m-d H:i:s');
            $this->write($pairToken, $payload);
        }

        return $payload;
    }

    private function readRaw(string $pairToken): ?array
    {
        $path = $this->path($pairToken);
        if (!is_file($path)) {
            return null;
        }

        $raw = file_get_contents($path);
        if ($raw === false || trim($raw) === '') {
            return null;
        }

        $decoded = json_decode($raw, true);
        return is_array($decoded) ? $decoded : null;
    }

    private function write(string $pairToken, array $payload): void
    {
        $directory = $this->directory();
        if (!is_dir($directory)) {
            @mkdir($directory, 0775, true);
        }

        file_put_contents($this->path($pairToken), json_encode($payload, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES));
    }

    private function path(string $pairToken): string
    {
        return $this->directory() . DIRECTORY_SEPARATOR . hash('sha256', $pairToken) . '.json';
    }

    private function directory(): string
    {
        return base_path('storage/qr_pair_status');
    }
}
