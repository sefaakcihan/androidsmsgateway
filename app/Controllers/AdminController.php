<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Auth;
use App\Core\Controller;
use App\Core\Csrf;
use App\Core\Request;
use App\Core\Session;
use App\Models\PaymentTransactionModel;
use App\Models\PlanModel;
use App\Models\SettingModel;
use App\Models\SmsQueueModel;
use App\Models\SubscriptionModel;
use App\Models\UserModel;
use App\Services\StatsService;

final class AdminController extends Controller
{
    public function dashboard(): void
    {
        $admin = Auth::requireAdmin();

        $this->render('admin.dashboard', [
            'csrf' => Csrf::token(),
            'user' => $admin,
            'stats' => (new StatsService())->adminDashboard(),
        ]);
    }

    public function usersIndex(): void
    {
        $admin = Auth::requireAdmin();

        $this->render('admin.users.list', [
            'csrf' => Csrf::token(),
            'user' => $admin,
            'users' => (new UserModel())->allWithSubscription(),
        ]);
    }

    public function subscriptionsIndex(): void
    {
        $admin = Auth::requireAdmin();

        $this->render('admin.subscriptions.list', [
            'csrf' => Csrf::token(),
            'user' => $admin,
            'subscriptions' => (new SubscriptionModel())->adminList(),
        ]);
    }

    public function subscriptionsCreate(): void
    {
        $admin = Auth::requireAdmin();

        $this->render('admin.subscriptions.create', [
            'csrf' => Csrf::token(),
            'user' => $admin,
            'users' => (new UserModel())->allWithSubscription(),
            'plans' => (new PlanModel())->all(),
        ]);
    }

    public function settingsIndex(): void
    {
        $admin = Auth::requireAdmin();

        $this->render('admin.settings.index', [
            'csrf' => Csrf::token(),
            'user' => $admin,
            'settings' => (new SettingModel())->allKeyed(),
        ]);
    }

    public function apkIndex(): void
    {
        $admin = Auth::requireAdmin();

        $this->render('admin.apk.index', [
            'csrf' => Csrf::token(),
            'user' => $admin,
            'apkInfo' => ApkController::currentInfo(),
        ]);
    }

    public function queueIndex(): void
    {
        $admin = Auth::requireAdmin();
        $queueModel = new SmsQueueModel();

        $this->render('admin.queue.index', [
            'csrf' => Csrf::token(),
            'user' => $admin,
            'queueSnapshot' => $queueModel->adminQueueSnapshot(),
            'queueItems' => $queueModel->adminRecent(),
        ]);
    }

    public function paymentsIndex(): void
    {
        $admin = Auth::requireAdmin();

        $this->render('admin.payments.list', [
            'csrf' => Csrf::token(),
            'user' => $admin,
            'payments' => (new PaymentTransactionModel())->adminRecent(),
        ]);
    }

    public function paymentSettingsIndex(): void
    {
        $admin = Auth::requireAdmin();

        $this->render('admin.payments.settings', [
            'csrf' => Csrf::token(),
            'user' => $admin,
            'settings' => (new SettingModel())->allKeyed(),
        ]);
    }

    public function plansIndex(): void
    {
        $admin = Auth::requireAdmin();

        $this->render('admin.plans.list', [
            'csrf' => Csrf::token(),
            'user' => $admin,
            'plans' => (new PlanModel())->all(),
        ]);
    }

    public function plansCreate(): void
    {
        $admin = Auth::requireAdmin();

        $this->render('admin.plans.form', [
            'csrf' => Csrf::token(),
            'user' => $admin,
            'plan' => null,
            'formAction' => route_url('/admin/plans'),
            'submitLabel' => 'Paketi Kaydet',
            'pageTitle' => 'Paket Ekle',
            'pageDescription' => 'Yeni abonelik paketi tanimlayin.',
        ]);
    }

    public function plansEdit(Request $request, string $id): void
    {
        $admin = Auth::requireAdmin();
        $plan = (new PlanModel())->find((int) $id);

        if ($plan === null) {
            Session::flash('error', 'Paket bulunamadi.');
            $this->redirect('/admin/plans');
        }

        $this->render('admin.plans.form', [
            'csrf' => Csrf::token(),
            'user' => $admin,
            'plan' => $plan,
            'formAction' => route_url('/admin/plans/' . $plan['id']),
            'submitLabel' => 'Degisiklikleri Kaydet',
            'pageTitle' => 'Paket Duzenle',
            'pageDescription' => 'Mevcut abonelik paketini guncelleyin.',
        ]);
    }

    public function savePlan(Request $request): void
    {
        $this->requireCsrf($request);
        Auth::requireAdmin();

        $durationDays = max(1, (int) $request->input('duration_days'));
        $dailySmsLimit = max(1, (int) $request->input('daily_sms_limit'));
        $smsPerMinuteLimit = max(1, min(600, (int) $request->input('sms_per_minute_limit')));
        $deviceLimit = max(1, min(500, (int) $request->input('device_limit')));

        (new PlanModel())->save([
            'name' => trim((string) $request->input('name')),
            'price' => max(0, (float) $request->input('price')),
            'duration_days' => $durationDays,
            'daily_sms_limit' => $dailySmsLimit,
            'sms_per_minute_limit' => $smsPerMinuteLimit,
            'device_limit' => $deviceLimit,
        ]);

        Session::flash('success', 'Paket kaydedildi.');
        $this->redirect('/admin/plans');
    }

    public function updatePlan(Request $request, string $id): void
    {
        $this->requireCsrf($request);
        Auth::requireAdmin();

        $durationDays = max(1, (int) $request->input('duration_days'));
        $dailySmsLimit = max(1, (int) $request->input('daily_sms_limit'));
        $smsPerMinuteLimit = max(1, min(600, (int) $request->input('sms_per_minute_limit')));
        $deviceLimit = max(1, min(500, (int) $request->input('device_limit')));

        (new PlanModel())->save([
            'id' => (int) $id,
            'name' => trim((string) $request->input('name')),
            'price' => max(0, (float) $request->input('price')),
            'duration_days' => $durationDays,
            'daily_sms_limit' => $dailySmsLimit,
            'sms_per_minute_limit' => $smsPerMinuteLimit,
            'device_limit' => $deviceLimit,
        ]);

        Session::flash('success', 'Paket guncellendi.');
        $this->redirect('/admin/plans');
    }

    public function deletePlan(Request $request, string $id): void
    {
        $this->requireCsrf($request);
        Auth::requireAdmin();
        (new PlanModel())->delete((int) $id);
        Session::flash('success', 'Paket silindi.');
        $this->redirect('/admin/plans');
    }

    public function updateUserStatus(Request $request, string $id): void
    {
        $this->requireCsrf($request);
        Auth::requireAdmin();
        (new UserModel())->setStatus((int) $id, (string) $request->input('status', 'active'));
        Session::flash('success', 'Kullanici durumu guncellendi.');
        $this->redirect('/admin/users');
    }

    public function assignSubscription(Request $request): void
    {
        $this->requireCsrf($request);
        Auth::requireAdmin();

        $userId = (int) $request->input('user_id');
        $planId = (int) $request->input('plan_id');

        if ($userId <= 0 || $planId <= 0) {
            Session::flash('error', 'Kullanici ve paket secimi zorunludur.');
            $this->redirect('/admin/subscriptions/create');
        }

        (new SubscriptionModel())->assign($userId, $planId);
        Session::flash('success', 'Abonelik tanimlandi.');
        $this->redirect('/admin/subscriptions');
    }

    public function saveSettings(Request $request): void
    {
        $this->requireCsrf($request);
        Auth::requireAdmin();

        $settingModel = new SettingModel();
        $existing = $settingModel->allKeyed();

        $smtpPort = (int) $request->input('smtp_port', 587);
        if ($smtpPort < 1 || $smtpPort > 65535) {
            $smtpPort = 587;
        }

        $smtpEncryption = mb_strtolower(trim((string) $request->input('smtp_encryption', 'tls')));
        if (!in_array($smtpEncryption, ['none', 'tls', 'ssl'], true)) {
            $smtpEncryption = 'tls';
        }

        $rawPassword = trim((string) $request->input('smtp_password'));
        $smtpPassword = $rawPassword !== '' ? $rawPassword : (string) ($existing['smtp_password'] ?? '');

        $settingModel->upsertMany([
            'site_name' => trim((string) $request->input('site_name')),
            'contact_email' => trim((string) $request->input('contact_email')),
            'contact_phone' => trim((string) $request->input('contact_phone')),
            'contact_address' => trim((string) $request->input('contact_address')),
            'whatsapp_number' => trim((string) $request->input('whatsapp_number')),
            'api_rate_limit' => trim((string) $request->input('api_rate_limit')),
            'notification_channel' => trim((string) $request->input('notification_channel')),
            'smtp_enabled' => $request->input('smtp_enabled') === '1' ? '1' : '0',
            'smtp_host' => trim((string) $request->input('smtp_host')),
            'smtp_port' => (string) $smtpPort,
            'smtp_username' => trim((string) $request->input('smtp_username')),
            'smtp_password' => $smtpPassword,
            'smtp_encryption' => $smtpEncryption,
            'smtp_from_email' => trim((string) $request->input('smtp_from_email')),
            'smtp_from_name' => trim((string) $request->input('smtp_from_name')),
        ]);

        Session::flash('success', 'Ayarlar kaydedildi.');
        $this->redirect('/admin/settings');
    }

    public function savePaymentSettings(Request $request): void
    {
        $this->requireCsrf($request);
        Auth::requireAdmin();

        $settingModel = new SettingModel();
        $existing = $settingModel->allKeyed();

        $rawMerchantId = trim((string) $request->input('paytr_merchant_id'));
        $rawMerchantKey = trim((string) $request->input('paytr_merchant_key'));
        $rawMerchantSalt = trim((string) $request->input('paytr_merchant_salt'));
        $merchantId = $rawMerchantId !== '' ? $rawMerchantId : (string) ($existing['paytr_merchant_id'] ?? '');
        $merchantKey = $rawMerchantKey !== '' ? $rawMerchantKey : (string) ($existing['paytr_merchant_key'] ?? '');
        $merchantSalt = $rawMerchantSalt !== '' ? $rawMerchantSalt : (string) ($existing['paytr_merchant_salt'] ?? '');
        $maxInstallment = max(0, min(12, (int) $request->input('paytr_max_installment', 0)));
        $timeoutLimit = max(5, min(60, (int) $request->input('paytr_timeout_limit', 30)));

        $settingModel->upsertMany([
            'paytr_enabled' => $request->input('paytr_enabled') === '1' ? '1' : '0',
            'paytr_merchant_id' => $merchantId,
            'paytr_merchant_key' => $merchantKey,
            'paytr_merchant_salt' => $merchantSalt,
            'paytr_test_mode' => $request->input('paytr_test_mode') === '1' ? '1' : '0',
            'paytr_debug_on' => $request->input('paytr_debug_on') === '1' ? '1' : '0',
            'paytr_no_installment' => $request->input('paytr_no_installment') === '1' ? '1' : '0',
            'paytr_max_installment' => (string) $maxInstallment,
            'paytr_timeout_limit' => (string) $timeoutLimit,
        ]);

        Session::flash('success', 'PayTR ayarları kaydedildi.');
        $this->redirect('/admin/payments/settings');
    }

    public function retryQueue(Request $request, string $id): void
    {
        $this->requireCsrf($request);
        Auth::requireAdmin();
        (new SmsQueueModel())->retryFailed((int) $id);
        Session::flash('success', 'Kuyruk kaydi yeniden beklemeye alindi.');
        $this->redirect('/admin/queue');
    }

    public function uploadApk(Request $request): void
    {
        $this->requireCsrf($request);
        Auth::requireAdmin();

        $file = $request->file('apk_file');

        if (($file['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_OK) {
            Session::flash('error', 'APK dosyasi yuklenemedi.');
            $this->redirect('/admin/apk');
        }

        $extension = strtolower(pathinfo((string) ($file['name'] ?? ''), PATHINFO_EXTENSION));

        if ($extension !== 'apk') {
            Session::flash('error', 'Sadece APK dosyasi yukleyebilirsiniz.');
            $this->redirect('/admin/apk');
        }

        $version = trim((string) $request->input('apk_version'));

        if ($version === '') {
            Session::flash('error', 'APK surumu zorunludur.');
            $this->redirect('/admin/apk');
        }

        $directory = base_path('storage/uploads/apk');

        if (!is_dir($directory) && !mkdir($directory, 0775, true) && !is_dir($directory)) {
            Session::flash('error', 'APK klasoru olusturulamadi.');
            $this->redirect('/admin/apk');
        }

        $settings = new SettingModel();
        $existing = $settings->allKeyed();
        $oldRelativePath = trim((string) ($existing['latest_apk_path'] ?? ''));
        $safeVersion = preg_replace('/[^a-zA-Z0-9._-]+/', '-', $version) ?: 'latest';
        $targetName = 'sms-gateway-' . $safeVersion . '-' . date('YmdHis') . '.apk';
        $targetRelativePath = 'storage/uploads/apk/' . $targetName;
        $targetAbsolutePath = base_path($targetRelativePath);

        if (!move_uploaded_file((string) $file['tmp_name'], $targetAbsolutePath)) {
            Session::flash('error', 'APK dosyasi sunucuya tasinamadi.');
            $this->redirect('/admin/apk');
        }

        if ($oldRelativePath !== '') {
            $oldAbsolutePath = base_path($oldRelativePath);

            if (is_file($oldAbsolutePath) && $oldAbsolutePath !== $targetAbsolutePath) {
                @unlink($oldAbsolutePath);
            }
        }

        $settings->upsertMany([
            'latest_apk_path' => $targetRelativePath,
            'latest_apk_name' => (string) ($file['name'] ?? basename($targetAbsolutePath)),
            'latest_apk_version' => $version,
            'latest_apk_notes' => trim((string) $request->input('apk_notes')),
            'latest_apk_uploaded_at' => date('Y-m-d H:i:s'),
        ]);

        Session::flash('success', 'Guncel APK yuklendi.');
        $this->redirect('/admin/apk');
    }
}
