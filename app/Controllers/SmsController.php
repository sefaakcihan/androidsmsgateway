<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Auth;
use App\Core\Controller;
use App\Core\Csrf;
use App\Core\Request;
use App\Core\Session;
use App\Models\ContactModel;
use App\Models\DeviceModel;
use App\Models\GroupModel;
use App\Models\SmsQueueModel;
use App\Models\SubscriptionModel;
use App\Services\ExcelExportService;
use App\Services\SmsQueueService;

final class SmsController extends Controller
{
    public function index(): void
    {
        $user = Auth::requireUser();

        $this->render('sms.list', [
            'csrf' => Csrf::token(),
            'user' => $user,
            'messages' => (new SmsQueueModel())->recentByUser((int) $user['id']),
        ]);
    }

    public function create(): void
    {
        $user = Auth::requireUser();
        $groups = (new GroupModel())->allByUser((int) $user['id']);
        $devices = (new DeviceModel())->allByUser((int) $user['id']);
        $subscription = (new SubscriptionModel())->activeForUser((int) $user['id']);
        $totalContacts = count((new ContactModel())->allByUser((int) $user['id']));
        $onlineDeviceCount = count(array_filter(
            $devices,
            static fn (array $device): bool => ($device['computed_status'] ?? '') === 'online' && ($device['status'] ?? '') !== 'paused'
        ));

        $this->render('sms.create', [
            'csrf' => Csrf::token(),
            'user' => $user,
            'groups' => $groups,
            'devices' => $devices,
            'subscription' => $subscription,
            'totalContacts' => $totalContacts,
            'onlineDeviceCount' => $onlineDeviceCount,
        ]);
    }

    public function store(Request $request): void
    {
        $this->requireCsrf($request);
        $user = Auth::requireUser();

        if (trim((string) $request->input('message')) === '') {
            Session::flash('error', 'Mesaj içeriği zorunludur.');
            $this->redirect('/sms/create');
        }

        try {
            $result = (new SmsQueueService())->createCampaign((int) $user['id'], [
                'title' => trim((string) $request->input('title', 'Yeni kampanya')),
                'audience_type' => (string) $request->input('audience_type', 'single'),
                'group_id' => (int) $request->input('group_id', 0),
                'phone_number' => (string) $request->input('phone_number'),
                'first_name' => (string) $request->input('first_name'),
                'last_name' => (string) $request->input('last_name'),
                'message' => (string) $request->input('message'),
                'scheduled_at' => (string) $request->input('scheduled_at'),
                'preferred_device_id' => (int) $request->input('preferred_device_id', 0),
            ]);

            Session::flash('success', 'Kampanya kuyruğa alındı. Toplam alıcı: ' . $result['recipient_count']);
        } catch (\Throwable $exception) {
            Session::flash('error', $exception->getMessage());
            $this->redirect('/sms/create');
        }

        $this->redirect('/sms');
    }

    public function export(): void
    {
        $user = Auth::requireUser();
        $rows = (new SmsQueueModel())->exportByUser((int) $user['id']);

        $sheetRows = [];
        foreach ($rows as $row) {
            $sheetRows[] = [
                (string) $row['id'],
                (string) $row['phone_number'],
                (string) $row['message'],
                (string) $row['status'],
                (string) ($row['error_message'] ?? ''),
                (string) ($row['scheduled_at'] ?? ''),
                (string) ($row['sent_at'] ?? ''),
                (string) ($row['device_name'] ?? ''),
                (string) ($row['created_at'] ?? ''),
            ];
        }

        (new ExcelExportService())->download(
            'sms-raporu.xlsx',
            ['ID', 'Telefon', 'Mesaj', 'Durum', 'Hata', 'Planlanan', 'Gönderilen', 'Cihaz', 'Oluşturulma'],
            $sheetRows
        );
    }
}
