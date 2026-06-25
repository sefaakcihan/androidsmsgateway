<?php

declare(strict_types=1);

namespace App\Services;

use App\Models\ContactModel;
use App\Models\GroupModel;
use App\Models\SmsQueueModel;
use App\Models\SubscriptionModel;
use RuntimeException;

final class SmsQueueService
{
    public function createCampaign(int $userId, array $payload): array
    {
        $subscription = (new SubscriptionModel())->activeForUser($userId);

        if ($subscription === null) {
            throw new RuntimeException('Aktif abonelik bulunmuyor.');
        }

        $recipients = $this->resolveRecipients($userId, $payload);

        if ($recipients === []) {
            throw new RuntimeException('Seçilen hedef için alıcı bulunamadı.');
        }

        $sentToday = (new SmsQueueModel())->countsForUser($userId)['sent_today'];
        $quota = (int) ($subscription['daily_sms_limit'] ?? 0);

        if (($sentToday + count($recipients)) > $quota) {
            throw new RuntimeException('Günlük SMS kotası aşılıyor.');
        }

        $scheduledAt = !empty($payload['scheduled_at']) ? new \DateTimeImmutable((string) $payload['scheduled_at']) : new \DateTimeImmutable();
        $speedPerMinute = max(1, min(600, (int) ($subscription['sms_per_minute_limit'] ?? 30)));
        $spacingSeconds = max(1, (int) ceil(60 / $speedPerMinute));

        $model = new SmsQueueModel();
        $batchId = $model->createBatch([
            'user_id' => $userId,
            'title' => $payload['title'] ?? 'Kampanya',
            'audience_type' => $payload['audience_type'],
            'group_id' => $payload['group_id'] ?: null,
            'preferred_device_id' => $payload['preferred_device_id'] ?: null,
            'speed_per_minute' => $speedPerMinute,
            'scheduled_at' => $scheduledAt->format('Y-m-d H:i:s'),
        ]);

        foreach ($recipients as $index => $recipient) {
            $message = $this->replaceVariables((string) $payload['message'], $recipient);
            $deliveryTime = $scheduledAt->modify('+' . ($index * $spacingSeconds) . ' seconds');

            $model->createItem([
                'batch_id' => $batchId,
                'user_id' => $userId,
                'contact_id' => $recipient['id'] ?? null,
                'preferred_device_id' => $payload['preferred_device_id'] ?: null,
                'phone_number' => $recipient['phone_number'],
                'message' => $message,
                'scheduled_at' => $deliveryTime->format('Y-m-d H:i:s'),
            ]);
        }

        return [
            'batch_id' => $batchId,
            'recipient_count' => count($recipients),
            'speed_per_minute' => $speedPerMinute,
        ];
    }

    private function resolveRecipients(int $userId, array $payload): array
    {
        if (($payload['audience_type'] ?? '') === 'single') {
            $phoneNumber = preg_replace('/[^\d\+]/', '', (string) $payload['phone_number']);

            return $phoneNumber === '' ? [] : [[
                'phone_number' => $phoneNumber,
                'first_name' => (string) ($payload['first_name'] ?? ''),
                'last_name' => (string) ($payload['last_name'] ?? ''),
            ]];
        }

        if (($payload['audience_type'] ?? '') === 'group' && !empty($payload['group_id'])) {
            return (new GroupModel())->contacts((int) $payload['group_id'], $userId);
        }

        return array_values(array_filter(
            (new ContactModel())->allByUser($userId),
            static fn (array $contact): bool => trim((string) ($contact['phone_number'] ?? '')) !== ''
        ));
    }

    private function replaceVariables(string $message, array $recipient): string
    {
        return strtr($message, [
            '{ad}' => (string) ($recipient['first_name'] ?? ''),
            '{soyad}' => (string) ($recipient['last_name'] ?? ''),
        ]);
    }
}
