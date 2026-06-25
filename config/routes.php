<?php

declare(strict_types=1);

use App\Controllers\AdminController;
use App\Controllers\ApkController;
use App\Controllers\ApiController;
use App\Controllers\ApiDocsController;
use App\Controllers\AuthController;
use App\Controllers\BillingController;
use App\Controllers\ContactController;
use App\Controllers\DashboardController;
use App\Controllers\DeviceController;
use App\Controllers\LandingController;
use App\Controllers\LegalController;
use App\Controllers\PaymentController;
use App\Controllers\ProfileController;
use App\Controllers\SeoController;
use App\Controllers\SmsController;
use App\Core\Auth;
use App\Core\Router;

$routes = static function (Router $router): void {
    $router->get('/', static function (): void {
        if (Auth::check()) {
            (new DashboardController())->index();
            return;
        }

        (new LandingController())->index();
    });

    $router->get('/robots.txt', [SeoController::class, 'robots']);
    $router->get('/sitemap.xml', [SeoController::class, 'sitemap']);

    $router->get('/login', [AuthController::class, 'showLogin']);
    $router->post('/login', [AuthController::class, 'login']);
    $router->get('/register', [AuthController::class, 'showRegister']);
    $router->post('/register', [AuthController::class, 'register']);
    $router->get('/forgot-password', [AuthController::class, 'showForgot']);
    $router->post('/forgot-password', [AuthController::class, 'sendResetLink']);
    $router->get('/reset-password/{token}', [AuthController::class, 'showReset']);
    $router->post('/reset-password', [AuthController::class, 'reset']);
    $router->get('/verify-email/{token}', [AuthController::class, 'verify']);
    $router->get('/kullanici-sozlesmesi', [LegalController::class, 'terms']);
    $router->post('/logout', [AuthController::class, 'logout']);

    $router->get('/dashboard', [DashboardController::class, 'index']);
    $router->get('/profile', [ProfileController::class, 'edit']);
    $router->post('/profile', [ProfileController::class, 'update']);
    $router->get('/profile/password', [ProfileController::class, 'password']);
    $router->post('/profile/password', [ProfileController::class, 'updatePassword']);
    $router->get('/devices', [DeviceController::class, 'index']);
    $router->get('/devices/create', [DeviceController::class, 'create']);
    $router->get('/devices/statuses', [DeviceController::class, 'statuses']);
    $router->get('/devices/pair/qr-status', [DeviceController::class, 'qrPairStatus']);
    $router->get('/devices/{id}/edit', [DeviceController::class, 'edit']);
    $router->post('/devices/pair', [DeviceController::class, 'pair']);
    $router->post('/devices/pair/qr-token', [DeviceController::class, 'pairQrToken']);
    $router->post('/devices/{id}', [DeviceController::class, 'update']);
    $router->post('/devices/{id}/rename', [DeviceController::class, 'rename']);
    $router->post('/devices/{id}/delete', [DeviceController::class, 'destroy']);
    $router->get('/contacts', [ContactController::class, 'index']);
    $router->get('/contacts/create', [ContactController::class, 'create']);
    $router->get('/contacts/template', [ContactController::class, 'template']);
    $router->post('/contacts', [ContactController::class, 'store']);
    $router->get('/contacts/{id}/edit', [ContactController::class, 'edit']);
    $router->post('/contacts/{id}', [ContactController::class, 'update']);
    $router->post('/contacts/{id}/delete', [ContactController::class, 'destroy']);
    $router->post('/contacts/groups', [ContactController::class, 'createGroup']);
    $router->post('/contacts/import', [ContactController::class, 'import']);
    $router->get('/sms', [SmsController::class, 'index']);
    $router->get('/sms/create', [SmsController::class, 'create']);
    $router->post('/sms', [SmsController::class, 'store']);
    $router->get('/sms/export', [SmsController::class, 'export']);
    $router->get('/api-docs', [ApiDocsController::class, 'index']);
    $router->post('/api-docs/tokens', [ApiDocsController::class, 'createToken']);
    $router->post('/api-docs/tokens/{id}/revoke', [ApiDocsController::class, 'revokeToken']);
    $router->get('/apk', [ApkController::class, 'index']);
    $router->get('/apk/download', [ApkController::class, 'download']);
    $router->get('/billing', [BillingController::class, 'index']);
    $router->post('/billing/checkout', [BillingController::class, 'checkout']);
    $router->get('/billing/pay/{merchant_oid}', [BillingController::class, 'pay']);
    $router->get('/billing/success', [BillingController::class, 'success']);
    $router->get('/billing/fail', [BillingController::class, 'fail']);

    $router->get('/admin', [AdminController::class, 'dashboard']);
    $router->get('/admin/users', [AdminController::class, 'usersIndex']);
    $router->get('/admin/subscriptions', [AdminController::class, 'subscriptionsIndex']);
    $router->get('/admin/subscriptions/create', [AdminController::class, 'subscriptionsCreate']);
    $router->get('/admin/plans', [AdminController::class, 'plansIndex']);
    $router->get('/admin/plans/create', [AdminController::class, 'plansCreate']);
    $router->get('/admin/plans/{id}/edit', [AdminController::class, 'plansEdit']);
    $router->get('/admin/settings', [AdminController::class, 'settingsIndex']);
    $router->get('/admin/payments', [AdminController::class, 'paymentsIndex']);
    $router->get('/admin/payments/settings', [AdminController::class, 'paymentSettingsIndex']);
    $router->get('/admin/apk', [AdminController::class, 'apkIndex']);
    $router->get('/admin/queue', [AdminController::class, 'queueIndex']);
    $router->post('/admin/plans', [AdminController::class, 'savePlan']);
    $router->post('/admin/plans/{id}', [AdminController::class, 'updatePlan']);
    $router->post('/admin/plans/{id}/delete', [AdminController::class, 'deletePlan']);
    $router->post('/admin/users/{id}/status', [AdminController::class, 'updateUserStatus']);
    $router->post('/admin/subscriptions', [AdminController::class, 'assignSubscription']);
    $router->post('/admin/settings', [AdminController::class, 'saveSettings']);
    $router->post('/admin/payments/settings', [AdminController::class, 'savePaymentSettings']);
    $router->post('/admin/apk', [AdminController::class, 'uploadApk']);
    $router->post('/admin/queue/{id}/retry', [AdminController::class, 'retryQueue']);

    $router->post('/payment/paytr/callback', [PaymentController::class, 'paytrCallback']);

    $router->get('/api/v1', [ApiController::class, 'info']);
    $router->post('/api/v1/auth/login', [ApiController::class, 'login']);
    $router->get('/api/v1/me', [ApiController::class, 'me']);
    $router->get('/api/v1/user/devices', [ApiController::class, 'integrationDevices']);
    $router->get('/api/v1/user/groups', [ApiController::class, 'integrationGroups']);
    $router->post('/api/v1/user/groups', [ApiController::class, 'createGroup']);
    $router->get('/api/v1/user/contacts', [ApiController::class, 'integrationContacts']);
    $router->post('/api/v1/user/contacts', [ApiController::class, 'createContact']);
    $router->post('/api/v1/user/sms/send', [ApiController::class, 'sendSms']);
    $router->get('/api/v1/user/sms/history', [ApiController::class, 'smsHistory']);
    $router->post('/api/v1/devices/register', [ApiController::class, 'deviceRegister']);
    $router->post('/api/v1/devices/heartbeat', [ApiController::class, 'deviceHeartbeat']);
    $router->post('/api/v1/devices/pair/qr', [ApiController::class, 'devicePairByQr']);
    $router->get('/api/v1/devices/tasks', [ApiController::class, 'deviceTasks']);
    $router->post('/api/v1/devices/tasks/{id}/result', [ApiController::class, 'deviceTaskResult']);
};
