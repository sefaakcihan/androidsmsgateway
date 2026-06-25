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
use App\Models\SubscriptionModel;
use App\Services\PaytrService;

final class BillingController extends Controller
{
    public function index(): void
    {
        $user = Auth::requireUser();
        $this->renderBillingIndex($user);
    }

    public function checkout(Request $request): void
    {
        $this->requireCsrf($request);
        $user = Auth::requireUser();
        $planId = (int) $request->input('plan_id');
        $actionType = (string) $request->input('action_type', 'purchase');
        $allowedActions = ['purchase', 'upgrade', 'extend'];

        if (!in_array($actionType, $allowedActions, true)) {
            $actionType = 'purchase';
        }

        $plan = (new PlanModel())->find($planId);
        if ($plan === null) {
            Session::flash('error', 'Seçilen paket bulunamadı.');
            $this->redirect('/billing');
        }

        $currentSubscription = (new SubscriptionModel())->activeForUser((int) $user['id']);
        if ($actionType === 'extend' && ($currentSubscription === null || (int) $currentSubscription['plan_id'] !== $planId)) {
            Session::flash('error', 'Uzatma işlemi sadece mevcut aktif paket için yapılabilir.');
            $this->redirect('/billing');
        }

        $paytrConfig = $this->paytrConfig();
        if (!$paytrConfig['enabled']) {
            Session::flash('error', 'Online ödeme şu an aktif değil. Lütfen yöneticiyle iletişime geçin.');
            $this->redirect('/billing');
        }

        if ($paytrConfig['merchant_id'] === '' || $paytrConfig['merchant_key'] === '' || $paytrConfig['merchant_salt'] === '') {
            Session::flash('error', 'PayTR ayarları tamamlanmamış. Yöneticiden kontrol edilmesini isteyin.');
            $this->redirect('/billing');
        }

        $amount = (float) ($plan['price'] ?? 0);
        if ($amount <= 0) {
            Session::flash('error', 'Bu paket için online ödeme başlatılamadı.');
            $this->redirect('/billing');
        }

        $merchantOid = $this->generateMerchantOid((int) $user['id']);
        $transactionModel = new PaymentTransactionModel();
        $transactionId = $transactionModel->createPending([
            'user_id' => (int) $user['id'],
            'plan_id' => $planId,
            'provider' => 'paytr',
            'action_type' => $actionType,
            'merchant_oid' => $merchantOid,
            'amount' => $amount,
            'currency' => 'TRY',
            'status' => 'pending',
        ]);

        $planName = (string) ($plan['name'] ?? 'Paket');
        $basket = base64_encode(json_encode([
            [$planName . ' Paketi', number_format($amount, 2, '.', ''), 1],
        ], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES));

        $phone = preg_replace('/\D+/', '', (string) ($paytrConfig['support_phone'] ?? ''));
        if ($phone === null || $phone === '') {
            $phone = '0000000000';
        }

        try {
            $token = (new PaytrService())->createIframeToken($paytrConfig, [
                'user_ip' => $request->ip(),
                'merchant_oid' => $merchantOid,
                'email' => (string) ($user['email'] ?? ''),
                'payment_amount' => (string) max(1, (int) round($amount * 100)),
                'user_basket' => $basket,
                'debug_on' => $paytrConfig['debug_on'] ? '1' : '0',
                'no_installment' => $paytrConfig['no_installment'] ? '1' : '0',
                'max_installment' => (string) $paytrConfig['max_installment'],
                'user_name' => (string) ($user['name'] ?? 'Kullanici'),
                'user_address' => (string) ($paytrConfig['support_address'] !== '' ? $paytrConfig['support_address'] : 'Turkiye'),
                'user_phone' => $phone,
                'merchant_ok_url' => route_url('/billing/success?oid=' . urlencode($merchantOid)),
                'merchant_fail_url' => route_url('/billing/fail?oid=' . urlencode($merchantOid)),
                'timeout_limit' => (string) $paytrConfig['timeout_limit'],
                'currency' => 'TL',
                'test_mode' => $paytrConfig['test_mode'] ? '1' : '0',
                'lang' => 'tr',
            ]);
        } catch (\Throwable $exception) {
            $transactionModel->markFailedByMerchantOid($merchantOid, $exception->getMessage(), [
                'source' => 'checkout_create',
                'transaction_id' => $transactionId,
            ]);
            Session::flash('error', 'Ödeme başlatılamadı: ' . $exception->getMessage());
            $this->redirect('/billing');
        }

        $transactionModel->setCheckoutToken($transactionId, $token);
        $this->redirect('/billing/pay/' . $merchantOid);
    }

    public function pay(Request $request, string $merchantOid): void
    {
        $user = Auth::requireUser();
        $transaction = (new PaymentTransactionModel())->findOwnedByMerchantOid((int) $user['id'], $merchantOid);

        if ($transaction === null) {
            Session::flash('error', 'Ödeme kaydı bulunamadı.');
            $this->redirect('/billing');
        }

        if (($transaction['status'] ?? '') !== 'pending') {
            Session::flash('error', 'Bu ödeme işlemi artık açık değil.');
            $this->redirect('/billing');
        }

        $checkoutToken = (string) ($transaction['checkout_token'] ?? '');
        if ($checkoutToken === '') {
            Session::flash('error', 'Ödeme token bilgisi eksik.');
            $this->redirect('/billing');
        }

        $paytrConfig = $this->paytrConfig();
        $this->render('billing.pay', [
            'csrf' => Csrf::token(),
            'user' => $user,
            'transaction' => $transaction,
            'checkoutToken' => $checkoutToken,
            'supportContact' => [
                'phone' => (string) ($paytrConfig['support_phone'] ?? ''),
                'address' => (string) ($paytrConfig['support_address'] ?? ''),
            ],
        ]);
    }

    public function success(): void
    {
        Auth::requireUser();
        Session::flash('success', 'Ödeme bildirimi alındı. Banka onayına göre aboneliğiniz kısa süre içinde aktifleşir.');
        $this->redirect('/billing');
    }

    public function fail(): void
    {
        Auth::requireUser();
        Session::flash('error', 'Ödeme tamamlanamadı veya iptal edildi. Tekrar deneyebilirsiniz.');
        $this->redirect('/billing');
    }

    private function renderBillingIndex(array $user): void
    {
        $subscriptionModel = new SubscriptionModel();
        $paytrConfig = $this->paytrConfig();
        $bankTransferConfig = $this->bankTransferConfig();

        $this->render('billing.index', [
            'csrf' => Csrf::token(),
            'user' => $user,
            'plans' => (new PlanModel())->all(),
            'currentSubscription' => $subscriptionModel->activeForUser((int) $user['id']),
            'payments' => (new PaymentTransactionModel())->recentByUser((int) $user['id']),
            'paytrConfig' => [
                'enabled' => $paytrConfig['enabled'],
            ],
            'bankTransferConfig' => $bankTransferConfig,
        ]);
    }

    private function paytrConfig(): array
    {
        $settings = (new SettingModel())->allKeyed();

        $settingOrDefault = static function (array $all, string $key, string $default = ''): string {
            if (array_key_exists($key, $all)) {
                $value = (string) $all[$key];
                if (trim($value) !== '') {
                    return $value;
                }
            }

            return $default;
        };

        $enabled = $settingOrDefault($settings, 'paytr_enabled', config('app.paytr_enabled', false) ? '1' : '0') === '1';
        $merchantId = trim($settingOrDefault($settings, 'paytr_merchant_id', (string) config('app.paytr_merchant_id', '')));
        $merchantKey = trim($settingOrDefault($settings, 'paytr_merchant_key', (string) config('app.paytr_merchant_key', '')));
        $merchantSalt = trim($settingOrDefault($settings, 'paytr_merchant_salt', (string) config('app.paytr_merchant_salt', '')));
        $testMode = $settingOrDefault($settings, 'paytr_test_mode', config('app.paytr_test_mode', false) ? '1' : '0') === '1';
        $debugOn = $settingOrDefault($settings, 'paytr_debug_on', config('app.paytr_debug_on', false) ? '1' : '0') === '1';
        $noInstallment = $settingOrDefault($settings, 'paytr_no_installment', '0') === '1';
        $maxInstallment = max(0, min(12, (int) $settingOrDefault($settings, 'paytr_max_installment', '0')));
        $timeoutLimit = max(5, min(60, (int) $settingOrDefault($settings, 'paytr_timeout_limit', '30')));
        $supportPhone = trim((string) ($settings['contact_phone'] ?? ''));
        $supportAddress = trim((string) ($settings['contact_address'] ?? ''));

        return [
            'enabled' => $enabled,
            'merchant_id' => $merchantId,
            'merchant_key' => $merchantKey,
            'merchant_salt' => $merchantSalt,
            'test_mode' => $testMode,
            'debug_on' => $debugOn,
            'no_installment' => $noInstallment,
            'max_installment' => $maxInstallment,
            'timeout_limit' => $timeoutLimit,
            'support_phone' => $supportPhone,
            'support_address' => $supportAddress,
        ];
    }

    private function generateMerchantOid(int $userId): string
    {
        try {
            $suffix = strtoupper(bin2hex(random_bytes(6)));
        } catch (\Throwable) {
            $suffix = (string) mt_rand(100000000000, 999999999999);
        }

        // PayTR kurali: merchant_oid alfanumerik olmali ve ozel karakter icermemeli.
        $oid = 'SMSP' . $userId . date('YmdHis') . $suffix;
        $oid = preg_replace('/[^A-Za-z0-9]/', '', $oid) ?? '';
        if ($oid === '') {
            $oid = 'SMSP' . date('YmdHis') . $suffix;
        }

        return mb_substr($oid, 0, 64);
    }

    private function bankTransferConfig(): array
    {
        $settings = (new SettingModel())->allKeyed();
        $rawWhatsapp = trim((string) ($settings['whatsapp_number'] ?? $settings['contact_phone'] ?? ''));
        $whatsappNumber = preg_replace('/\D+/', '', $rawWhatsapp) ?? '';

        if (str_starts_with($whatsappNumber, '00')) {
            $whatsappNumber = substr($whatsappNumber, 2);
        }

        if (mb_strlen($whatsappNumber) === 11 && str_starts_with($whatsappNumber, '0')) {
            $whatsappNumber = '9' . $whatsappNumber;
        } elseif (mb_strlen($whatsappNumber) === 10) {
            $whatsappNumber = '90' . $whatsappNumber;
        }

        return [
            'enabled' => $whatsappNumber !== '',
            'whatsapp_number' => $whatsappNumber,
        ];
    }
}
