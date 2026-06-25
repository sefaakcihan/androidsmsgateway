<?php

declare(strict_types=1);

namespace App\Services;

use App\Core\Database;
use App\Models\ContactModel;
use App\Models\DeviceModel;
use App\Models\SmsQueueModel;
use App\Models\SubscriptionModel;
use App\Models\UserModel;

final class StatsService
{
    public function userDashboard(int $userId): array
    {
        $devices = (new DeviceModel())->allByUser($userId);
        $contacts = (new ContactModel())->allByUser($userId);
        $queueCounts = (new SmsQueueModel())->countsForUser($userId);
        $subscription = (new SubscriptionModel())->activeForUser($userId);

        $quotaRemaining = 0;

        if ($subscription !== null) {
            $quotaRemaining = max(0, (int) $subscription['daily_sms_limit'] - $queueCounts['sent_today']);
        }

        return [
            'device_count' => count($devices),
            'contact_count' => count($contacts),
            'pending_count' => $queueCounts['pending_count'],
            'sent_today' => $queueCounts['sent_today'],
            'failed_count' => $queueCounts['failed_count'],
            'subscription' => $subscription,
            'quota_remaining' => $quotaRemaining,
        ];
    }

    public function adminDashboard(): array
    {
        $statement = Database::connection()->query(
            'SELECT COUNT(*) AS total_users,
                    (SELECT COUNT(*) FROM devices WHERE last_seen_at >= DATE_SUB(NOW(), INTERVAL 3 MINUTE)) AS active_devices,
                    (SELECT COUNT(*) FROM sms_queue WHERE status = "sent" AND DATE(sent_at) = CURDATE()) AS today_sent'
        );
        $totals = $statement->fetch() ?: [];

        return [
            'total_users' => (int) ($totals['total_users'] ?? 0),
            'active_devices' => (int) ($totals['active_devices'] ?? 0),
            'today_sent' => (int) ($totals['today_sent'] ?? 0),
            'estimated_revenue' => (new SubscriptionModel())->estimatedRevenue(),
            'queue_snapshot' => (new SmsQueueModel())->adminQueueSnapshot(),
            'users' => (new UserModel())->allWithSubscription(),
        ];
    }
}
