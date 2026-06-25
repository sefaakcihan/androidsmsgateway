<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Auth;
use App\Core\Controller;
use App\Core\Request;
use App\Models\ApiTokenModel;
use App\Models\ContactModel;
use App\Models\DeviceModel;
use App\Models\GroupModel;
use App\Models\SmsQueueModel;
use App\Models\SubscriptionModel;
use App\Models\UserModel;
use App\Services\QrPairStatusService;
use App\Services\RateLimiter;
use App\Services\SmsQueueService;
use App\Services\StatsService;
use App\Services\TokenService;

final class ApiController extends Controller
{
    public function info(): void
    {
        $this->json([
            'success' => true,
            'service' => 'sms-gateway-api',
            'version' => '1.1.0',
            'time' => date('c'),
            'docs_url' => route_url('/api-docs'),
        ]);
    }

    private function guardRateLimit(Request $request, string $scope): void
    {
        $token = $request->bearerToken();
        $identityKey = $token !== null && $token !== ''
            ? hash('sha256', $token)
            : $request->ip();
        $limit = str_starts_with($scope, 'device-')
            ? (int) config('app.device_rate_limit_per_minute', 1200)
            : (int) config('app.rate_limit_per_minute', 120);
        $allowed = (new RateLimiter())->ensure($scope . ':' . $identityKey, $limit);

        if (!$allowed) {
            $this->json([
                'success' => false,
                'message' => 'Rate limit aşıldı.',
            ], 429);
            exit;
        }
    }

    private function requireBearer(Request $request, string $ownerType): array
    {
        $identity = Auth::resolveApiIdentity($request->bearerToken());

        if ($identity === null || ($identity['owner_type'] ?? '') !== $ownerType) {
            $this->json([
                'success' => false,
                'message' => 'Yetkisiz istek.',
            ], 401);
            exit;
        }

        return $identity;
    }

    private function requireUserIdentity(Request $request): array
    {
        $identity = $this->requireBearer($request, 'user');
        $user = (new UserModel())->find((int) $identity['owner_id']);

        if ($user === null || ($user['status'] ?? 'active') !== 'active') {
            $this->json([
                'success' => false,
                'message' => 'Kullanıcı aktif değil veya bulunamadı.',
            ], 403);
            exit;
        }

        return [
            'identity' => $identity,
            'user' => $user,
        ];
    }

    public function login(Request $request): void
    {
        $this->guardRateLimit($request, 'api-login');

        $user = (new UserModel())->findByEmail((string) $request->input('email'));

        if ($user === null || !password_verify((string) $request->input('password'), (string) $user['password_hash'])) {
            $this->json([
                'success' => false,
                'message' => 'Kimlik bilgileri hatalı.',
            ], 422);
            return;
        }

        $token = (new ApiTokenModel())->issue('user', (int) $user['id'], 'web-api', date('Y-m-d H:i:s', strtotime('+30 days')));

        $this->json([
            'success' => true,
            'token' => $token,
            'user' => [
                'id' => (int) $user['id'],
                'name' => $user['name'],
                'email' => $user['email'],
                'role' => $user['role'],
            ],
        ]);
    }

    public function me(Request $request): void
    {
        $this->guardRateLimit($request, 'api-me');
        $identity = $this->requireUserIdentity($request);
        $user = $identity['user'];
        $stats = (new StatsService())->userDashboard((int) $user['id']);

        $this->json([
            'success' => true,
            'user' => [
                'id' => (int) $user['id'],
                'name' => $user['name'],
                'email' => $user['email'],
                'role' => $user['role'],
            ],
            'subscription' => $stats['subscription'],
            'quota_remaining' => $stats['quota_remaining'],
            'sent_today' => $stats['sent_today'],
            'pending_count' => $stats['pending_count'],
        ]);
    }

    public function integrationDevices(Request $request): void
    {
        $this->guardRateLimit($request, 'api-user-devices');
        $identity = $this->requireUserIdentity($request);
        $devices = (new DeviceModel())->allByUser((int) $identity['user']['id']);

        $this->json([
            'success' => true,
            'devices' => $devices,
        ]);
    }

    public function integrationGroups(Request $request): void
    {
        $this->guardRateLimit($request, 'api-user-groups');
        $identity = $this->requireUserIdentity($request);
        $groups = (new GroupModel())->allByUser((int) $identity['user']['id']);

        $this->json([
            'success' => true,
            'groups' => $groups,
        ]);
    }

    public function createGroup(Request $request): void
    {
        $this->guardRateLimit($request, 'api-create-group');
        $identity = $this->requireUserIdentity($request);
        $name = trim((string) $request->input('name'));

        if ($name === '') {
            $this->json([
                'success' => false,
                'message' => 'Grup adı zorunludur.',
            ], 422);
            return;
        }

        $groupId = (new GroupModel())->create((int) $identity['user']['id'], $name);

        $this->json([
            'success' => true,
            'group' => [
                'id' => $groupId,
                'name' => $name,
            ],
        ], 201);
    }

    public function integrationContacts(Request $request): void
    {
        $this->guardRateLimit($request, 'api-user-contacts');
        $identity = $this->requireUserIdentity($request);
        $contacts = (new ContactModel())->allByUser((int) $identity['user']['id']);
        $limit = max(1, min(500, (int) $request->input('limit', 100)));

        $this->json([
            'success' => true,
            'contacts' => array_slice($contacts, 0, $limit),
            'count' => count($contacts),
        ]);
    }

    public function createContact(Request $request): void
    {
        $this->guardRateLimit($request, 'api-create-contact');
        $identity = $this->requireUserIdentity($request);
        $phoneNumber = preg_replace('/[^\d\+]/', '', (string) $request->input('phone_number'));

        if ($phoneNumber === '') {
            $this->json([
                'success' => false,
                'message' => 'Telefon numarası zorunludur.',
            ], 422);
            return;
        }

        $contactId = (new ContactModel())->create([
            'user_id' => (int) $identity['user']['id'],
            'first_name' => trim((string) $request->input('first_name')),
            'last_name' => trim((string) $request->input('last_name')),
            'phone_number' => $phoneNumber,
            'custom_fields' => $request->isJson() ? json_encode($request->json(), JSON_UNESCAPED_UNICODE) : null,
        ]);

        $groupId = (int) $request->input('group_id', 0);

        if ($groupId > 0) {
            (new GroupModel())->addContact($groupId, $contactId);
        }

        $this->json([
            'success' => true,
            'contact' => [
                'id' => $contactId,
                'phone_number' => $phoneNumber,
            ],
        ], 201);
    }

    public function sendSms(Request $request): void
    {
        $this->guardRateLimit($request, 'api-send-sms');
        $identity = $this->requireUserIdentity($request);

        if (trim((string) $request->input('message')) === '') {
            $this->json([
                'success' => false,
                'message' => 'Mesaj alanı zorunludur.',
            ], 422);
            return;
        }

        try {
            $result = (new SmsQueueService())->createCampaign((int) $identity['user']['id'], [
                'title' => trim((string) $request->input('title', 'API Kampanyası')),
                'audience_type' => (string) $request->input('audience_type', 'single'),
                'group_id' => (int) $request->input('group_id', 0),
                'phone_number' => (string) $request->input('phone_number'),
                'first_name' => (string) $request->input('first_name'),
                'last_name' => (string) $request->input('last_name'),
                'message' => (string) $request->input('message'),
                'scheduled_at' => (string) $request->input('scheduled_at'),
                'preferred_device_id' => (int) $request->input('preferred_device_id', 0),
            ]);
        } catch (\Throwable $exception) {
            $this->json([
                'success' => false,
                'message' => $exception->getMessage(),
            ], 422);
            return;
        }

        $this->json([
            'success' => true,
            'batch_id' => $result['batch_id'],
            'recipient_count' => $result['recipient_count'],
            'speed_per_minute' => $result['speed_per_minute'],
        ], 201);
    }

    public function smsHistory(Request $request): void
    {
        $this->guardRateLimit($request, 'api-sms-history');
        $identity = $this->requireUserIdentity($request);
        $limit = max(1, min(200, (int) $request->input('limit', 50)));
        $messages = (new SmsQueueModel())->recentByUser((int) $identity['user']['id'], $limit);

        $this->json([
            'success' => true,
            'messages' => $messages,
        ]);
    }

    public function deviceRegister(Request $request): void
    {
        $this->guardRateLimit($request, 'device-register');
        $tokenService = new TokenService();
        $deviceModel = new DeviceModel();

        $deviceId = $deviceModel->register([
            'device_uuid' => trim((string) $request->input('device_uuid')),
            'device_name' => trim((string) $request->input('device_name', 'Android Device')),
            'brand' => trim((string) $request->input('brand', 'Unknown')),
            'model' => trim((string) $request->input('model', 'Unknown')),
            'android_version' => trim((string) $request->input('android_version', 'Unknown')),
            'phone_number' => trim((string) $request->input('phone_number', '')),
            'app_version' => trim((string) $request->input('app_version', '1.0.0')),
            'pairing_code' => $tokenService->pairingCode(),
        ]);

        $device = $deviceModel->findById($deviceId);
        $token = (new ApiTokenModel())->issue('device', $deviceId, 'android-device', null);

        $this->json([
            'success' => true,
            'device' => [
                'id' => $deviceId,
                'pairing_code' => $device['pairing_code'],
                'user_id' => $device['user_id'],
            ],
            'token' => $token,
        ]);
    }

    public function deviceHeartbeat(Request $request): void
    {
        $this->guardRateLimit($request, 'device-heartbeat');
        $identity = $this->requireBearer($request, 'device');

        (new DeviceModel())->updateHeartbeat((int) $identity['owner_id'], [
            'battery_level' => (int) $request->input('battery_level', 0),
            'signal_strength' => (string) $request->input('signal_strength', 'unknown'),
            'network_type' => (string) $request->input('network_type', 'unknown'),
            'status' => (string) $request->input('status', 'online'),
        ]);

        $device = (new DeviceModel())->findById((int) $identity['owner_id']);

        $this->json([
            'success' => true,
            'paired' => !empty($device['user_id']),
            'device' => [
                'pairing_code' => $device['pairing_code'],
            ],
        ]);
    }

    public function deviceTasks(Request $request): void
    {
        $this->guardRateLimit($request, 'device-tasks');
        $identity = $this->requireBearer($request, 'device');
        $device = (new DeviceModel())->findById((int) $identity['owner_id']);

        if ($device === null || empty($device['user_id'])) {
            $this->json([
                'success' => true,
                'tasks' => [],
                'message' => 'Cihaz henüz eşleştirilmemiş.',
            ]);
            return;
        }

        if (($device['status'] ?? '') === 'paused') {
            $this->json([
                'success' => true,
                'tasks' => [],
                'message' => 'Cihaz gönderim için duraklatılmış.',
            ]);
            return;
        }

        $defaultLimit = max(1, min(200, (int) config('app.device_task_batch_limit', 20)));
        $limit = max(1, min(200, (int) $request->input('limit', $defaultLimit)));
        $tasks = (new SmsQueueModel())->dueTasksForDevice((int) $device['user_id'], (int) $device['id'], $limit);

        $this->json([
            'success' => true,
            'tasks' => array_map(static function (array $task): array {
                return [
                    'id' => (int) $task['id'],
                    'phone_number' => $task['phone_number'],
                    'message' => $task['message'],
                ];
            }, $tasks),
        ]);
    }

    public function deviceTaskResult(Request $request, string $id): void
    {
        $this->guardRateLimit($request, 'device-task-result');
        $identity = $this->requireBearer($request, 'device');

        $status = (string) $request->input('status', 'failed');
        $mappedStatus = match ($status) {
            'success', 'sent' => 'sent',
            'pending' => 'pending',
            default => 'failed',
        };

        try {
            $updated = (new SmsQueueModel())->markResult(
                (int) $id,
                (int) $identity['owner_id'],
                $mappedStatus,
                $mappedStatus === 'failed' ? (string) $request->input('error_message', 'Bilinmeyen hata') : null
            );
        } catch (\Throwable $exception) {
            $logLine = sprintf(
                "[%s] task_result_exception task_id=%d device_id=%d message=%s\n",
                date('c'),
                (int) $id,
                (int) $identity['owner_id'],
                $exception->getMessage()
            );
            file_put_contents(base_path('storage/logs/api.log'), $logLine, FILE_APPEND);

            $this->json([
                'success' => false,
                'message' => 'Kuyruk kaydı güncellenirken hata oluştu.',
            ], 500);
            return;
        }

        if (!$updated) {
            $logLine = sprintf(
                "[%s] task_result_noop task_id=%d device_id=%d status=%s\n",
                date('c'),
                (int) $id,
                (int) $identity['owner_id'],
                $mappedStatus
            );
            file_put_contents(base_path('storage/logs/api.log'), $logLine, FILE_APPEND);

            $this->json([
                'success' => false,
                'message' => 'Kuyruk kaydı güncellenemedi.',
            ], 409);
            return;
        }

        $this->json([
            'success' => true,
        ]);
    }

    public function devicePairByQr(Request $request): void
    {
        $this->guardRateLimit($request, 'device-pair-qr');
        $identity = $this->requireBearer($request, 'device');
        $pairToken = trim((string) $request->input('pair_token', ''));

        if ($pairToken === '') {
            $this->json([
                'success' => false,
                'message' => 'pair_token zorunludur.',
            ], 422);
            return;
        }

        $pairIdentity = Auth::resolveApiIdentity($pairToken);
        if (
            $pairIdentity === null
            || ($pairIdentity['owner_type'] ?? '') !== 'user'
            || (string) ($pairIdentity['name'] ?? '') !== 'qr-pair'
        ) {
            $this->json([
                'success' => false,
                'message' => 'QR token gecersiz veya suresi dolmus.',
            ], 422);
            return;
        }

        $userId = (int) ($pairIdentity['owner_id'] ?? 0);
        $user = (new UserModel())->find($userId);
        if ($user === null || ($user['status'] ?? 'active') !== 'active') {
            $this->json([
                'success' => false,
                'message' => 'Hedef kullanici aktif degil.',
            ], 403);
            return;
        }

        $subscription = (new SubscriptionModel())->activeForUser($userId);
        if ($subscription === null) {
            $this->json([
                'success' => false,
                'message' => 'Kullanici icin aktif abonelik bulunamadi.',
            ], 422);
            return;
        }

        $deviceId = (int) $identity['owner_id'];
        $deviceModel = new DeviceModel();
        $device = $deviceModel->findById($deviceId);

        if ($device === null) {
            $this->json([
                'success' => false,
                'message' => 'Cihaz bulunamadi.',
            ], 404);
            return;
        }

        $deviceLimit = max(1, (int) ($subscription['device_limit'] ?? 1));
        $currentDeviceCount = $deviceModel->countByUser($userId);
        $isAlreadyOwned = (int) ($device['user_id'] ?? 0) === $userId;

        if (!$isAlreadyOwned && $currentDeviceCount >= $deviceLimit) {
            $this->json([
                'success' => false,
                'message' => 'Paket cihaz limiti dolu.',
            ], 422);
            return;
        }

        $deviceModel->pairToUser($deviceId, $userId);
        $updatedDevice = $deviceModel->findById($deviceId);
        (new QrPairStatusService())->markPaired(
            $pairToken,
            $deviceId,
            (string) ($updatedDevice['device_name'] ?? 'Android Device')
        );
        (new ApiTokenModel())->revokeById((int) $pairIdentity['id']);

        $this->json([
            'success' => true,
            'paired' => true,
            'message' => 'Cihaz hesaba baglandi.',
            'device' => [
                'id' => $deviceId,
                'pairing_code' => (string) ($updatedDevice['pairing_code'] ?? ''),
                'user_id' => $userId,
            ],
        ]);
    }
}
