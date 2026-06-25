<?php

declare(strict_types=1);

namespace App\Services;

final class RateLimiter
{
    public function ensure(string $key, int $limitPerMinute): bool
    {
        $directory = base_path('storage/rate_limits');

        if (!is_dir($directory)) {
            mkdir($directory, 0777, true);
        }

        $file = $directory . DIRECTORY_SEPARATOR . sha1($key) . '.json';
        $entries = [];

        if (is_file($file)) {
            $decoded = json_decode((string) file_get_contents($file), true);
            $entries = is_array($decoded) ? $decoded : [];
        }

        $cutoff = time() - 60;
        $entries = array_values(array_filter($entries, static fn ($timestamp) => (int) $timestamp >= $cutoff));

        if (count($entries) >= $limitPerMinute) {
            file_put_contents($file, json_encode($entries));
            return false;
        }

        $entries[] = time();
        file_put_contents($file, json_encode($entries));

        return true;
    }
}
