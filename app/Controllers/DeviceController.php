<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Auth;
use App\Core\Controller;
use App\Core\Csrf;
use App\Core\Request;
use App\Core\Session;
use App\Models\ApiTokenModel;
use App\Models\DeviceModel;
use App\Models\SubscriptionModel;
use App\Services\QrPairStatusService;

final class DeviceController extends Controller
{
    public function index(): void
    {
        $user = Auth::requireUser();

        $this->render('devices.list', [
            'csrf' => Csrf::token(),
            'user' => $user,
            'devices' => (new DeviceModel())->allByUser((int) $user['id']),
        ]);
    }

    public function create(): void
    {
        $user = Auth::requireUser();
        $userId = (int) $user['id'];
        $deviceModel = new DeviceModel();
        $devices = $deviceModel->allByUser($userId);
        $subscription = (new SubscriptionModel())->activeForUser($userId);
        $deviceLimit = $subscription !== null ? max(1, (int) ($subscription['device_limit'] ?? 1)) : 0;
        $deviceCount = count($devices);
        $canPair = $subscription !== null && $deviceCount < $deviceLimit;

        $this->render('devices.create', [
            'csrf' => Csrf::token(),
            'user' => $user,
            'devices' => $devices,
            'subscription' => $subscription,
            'deviceLimit' => $deviceLimit,
            'deviceCount' => $deviceCount,
            'canPair' => $canPair,
        ]);
    }

    public function statuses(): void
    {
        $user = Auth::requireUser();
        $items = (new DeviceModel())->statusSnapshotByUser((int) $user['id']);

        $this->json([
            'success' => true,
            'devices' => array_map(static function (array $item): array {
                return [
                    'id' => (int) ($item['id'] ?? 0),
                    'status' => (string) ($item['computed_status'] ?? 'offline'),
                    'battery_level' => (int) ($item['battery_level'] ?? 0),
                    'last_seen_at' => (string) ($item['last_seen_at'] ?? ''),
                ];
            }, $items),
            'server_time' => date('Y-m-d H:i:s'),
        ]);
    }

    public function edit(Request $request, string $id): void
    {
        $user = Auth::requireUser();
        $device = (new DeviceModel())->findOwned((int) $id, (int) $user['id']);

        if ($device === null) {
            Session::flash('error', 'Cihaz bulunamadi.');
            $this->redirect('/devices');
        }

        $this->render('devices.edit', [
            'csrf' => Csrf::token(),
            'user' => $user,
            'device' => $device,
        ]);
    }

    public function pair(Request $request): void
    {
        $this->requireCsrf($request);
        $user = Auth::requireUser();
        $userId = (int) $user['id'];
        $code = strtoupper(trim((string) $request->input('pairing_code')));

        if ($code === '') {
            Session::flash('error', 'Eslestirme kodu zorunludur.');
            $this->redirect('/devices/create');
        }

        $subscription = (new SubscriptionModel())->activeForUser($userId);
        if ($subscription === null) {
            Session::flash('error', 'Yeni cihaz eklemek icin aktif abonelik gereklidir.');
            $this->redirect('/billing');
        }

        $deviceLimit = max(1, (int) ($subscription['device_limit'] ?? 1));
        $deviceModel = new DeviceModel();
        $device = $deviceModel->findByPairingCode($code);

        if ($device === null) {
            Session::flash('error', 'Eslestirme kodu bulunamadi.');
            $this->redirect('/devices/create');
        }

        $currentDeviceCount = $deviceModel->countByUser($userId);
        $isAlreadyOwned = (int) ($device['user_id'] ?? 0) === $userId;

        if (!$isAlreadyOwned && $currentDeviceCount >= $deviceLimit) {
            Session::flash('error', 'Paket cihaz sinirina ulastiniz. Limit: ' . $deviceLimit . ' cihaz.');
            $this->redirect('/devices/create');
        }

        $deviceModel->pairToUser((int) $device['id'], $userId);
        Session::flash('success', 'Cihaz hesabiniza baglandi.');
        $this->redirect('/devices');
    }

    public function pairQrToken(Request $request): void
    {
        $this->requireCsrf($request);
        $user = Auth::requireUser();
        $userId = (int) $user['id'];

        $subscription = (new SubscriptionModel())->activeForUser($userId);
        if ($subscription === null) {
            $this->json([
                'success' => false,
                'message' => 'QR ile cihaz baglamak icin aktif abonelik gereklidir.',
            ], 422);
            return;
        }

        $deviceLimit = max(1, (int) ($subscription['device_limit'] ?? 1));
        $deviceModel = new DeviceModel();
        $currentDeviceCount = $deviceModel->countByUser($userId);

        if ($currentDeviceCount >= $deviceLimit) {
            $this->json([
                'success' => false,
                'message' => 'Paket cihaz limitine ulastiniz.',
            ], 422);
            return;
        }

        $expiresAt = date('Y-m-d H:i:s', strtotime('+5 minutes'));
        $pairToken = (new ApiTokenModel())->issue('user', $userId, 'qr-pair', $expiresAt);
        $payload = 'SMSPORTAL_PAIR:' . $pairToken;
        (new QrPairStatusService())->createPending($pairToken, $userId, $expiresAt);

        $this->json([
            'success' => true,
            'pair_token' => $pairToken,
            'qr_payload' => $payload,
            'expires_at' => $expiresAt,
        ]);
    }

    public function qrPairStatus(Request $request): void
    {
        $user = Auth::requireUser();
        $pairToken = trim((string) $request->input('pair_token', ''));

        if ($pairToken === '') {
            $this->json([
                'success' => false,
                'message' => 'pair_token zorunludur.',
            ], 422);
            return;
        }

        $state = (new QrPairStatusService())->read($pairToken);
        if ($state === null) {
            $this->json([
                'success' => true,
                'status' => 'unknown',
            ]);
            return;
        }

        if ((int) ($state['user_id'] ?? 0) !== (int) $user['id']) {
            $this->json([
                'success' => false,
                'message' => 'Bu QR oturumuna erisim yetkiniz yok.',
            ], 403);
            return;
        }

        $this->json([
            'success' => true,
            'status' => (string) ($state['status'] ?? 'pending'),
            'expires_at' => (string) ($state['expires_at'] ?? ''),
            'paired_at' => (string) ($state['paired_at'] ?? ''),
            'device' => [
                'id' => (int) ($state['device_id'] ?? 0),
                'name' => (string) ($state['device_name'] ?? ''),
            ],
        ]);
    }

    public function update(Request $request, string $id): void
    {
        $this->requireCsrf($request);
        $user = Auth::requireUser();
        $deviceId = (int) $id;
        $deviceModel = new DeviceModel();
        $device = $deviceModel->findOwned($deviceId, (int) $user['id']);

        if ($device === null) {
            Session::flash('error', 'Cihaz bulunamadi.');
            $this->redirect('/devices');
        }

        $deviceName = trim((string) $request->input('device_name'));

        if ($deviceName === '') {
            Session::flash('error', 'Cihaz adi zorunludur.');
            $this->redirect('/devices/' . $deviceId . '/edit');
        }

        $mode = (string) $request->input('mode', 'active');

        $deviceModel->updateOwned($deviceId, (int) $user['id'], [
            'device_name' => $deviceName,
            'phone_number' => trim((string) $request->input('phone_number')),
            'status' => $mode === 'paused' ? 'paused' : 'offline',
        ]);

        Session::flash('success', 'Cihaz bilgileri guncellendi.');
        $this->redirect('/devices');
    }

    public function rename(Request $request, string $id): void
    {
        $this->requireCsrf($request);
        $user = Auth::requireUser();
        $deviceId = (int) $id;
        $deviceModel = new DeviceModel();
        $device = $deviceModel->findOwned($deviceId, (int) $user['id']);

        if ($device === null) {
            Session::flash('error', 'Cihaz bulunamadi.');
            $this->redirect('/devices');
        }

        $deviceName = trim((string) $request->input('device_name'));

        if ($deviceName === '') {
            Session::flash('error', 'Cihaz adi zorunludur.');
            $this->redirect('/devices');
        }

        if (mb_strlen($deviceName) > 190) {
            Session::flash('error', 'Cihaz adi en fazla 190 karakter olabilir.');
            $this->redirect('/devices');
        }

        $deviceModel->updateNameOwned($deviceId, (int) $user['id'], $deviceName);
        Session::flash('success', 'Cihaz adi guncellendi.');
        $this->redirect('/devices');
    }

    public function destroy(Request $request, string $id): void
    {
        $this->requireCsrf($request);
        $user = Auth::requireUser();
        $deviceId = (int) $id;
        $device = (new DeviceModel())->findOwned($deviceId, (int) $user['id']);

        if ($device === null) {
            Session::flash('error', 'Cihaz bulunamadi.');
            $this->redirect('/devices');
        }

        (new ApiTokenModel())->revokeByOwner('device', $deviceId);
        (new DeviceModel())->deleteOwned($deviceId, (int) $user['id']);
        Session::flash('success', 'Cihaz silindi.');
        $this->redirect('/devices');
    }
}
