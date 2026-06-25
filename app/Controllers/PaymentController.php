<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Controller;
use App\Core\Database;
use App\Core\Request;
use App\Models\PaymentTransactionModel;
use App\Models\SettingModel;
use App\Models\SubscriptionModel;
use App\Services\PaytrService;

final class PaymentController extends Controller
{
    public function paytrCallback(Request $request): void
    {
        $payload = $request->all();
        $merchantOid = trim((string) ($payload['merchant_oid'] ?? ''));

        if ($merchantOid === '') {
            http_response_code(400);
            echo 'PAYTR notification failed';
            return;
        }

        $transactionModel = new PaymentTransactionModel();
        $transaction = $transactionModel->findByMerchantOid($merchantOid);

        if ($transaction === null) {
            $this->log('callback_transaction_not_found', $payload);
            echo 'OK';
            return;
        }

        $config = $this->paytrConfig();
        $paytr = new PaytrService();

        if (!$paytr->verifyCallbackHash($config, $payload)) {
            $this->log('callback_bad_hash', $payload);
            http_response_code(400);
            echo 'PAYTR notification failed';
            return;
        }

        $status = (string) ($payload['status'] ?? 'failed');

        if ($status === 'success') {
            if (($transaction['status'] ?? '') === 'paid') {
                echo 'OK';
                return;
            }

            try {
                $db = Database::connection();
                $db->beginTransaction();

                $transactionModel->markPaidByMerchantOid(
                    $merchantOid,
                    (string) ($payload['payment_type'] ?? ''),
                    $payload
                );

                (new SubscriptionModel())->applyPaidPlanChange(
                    (int) $transaction['user_id'],
                    (int) $transaction['plan_id'],
                    (string) $transaction['action_type']
                );

                $db->commit();
            } catch (\Throwable $exception) {
                $db = Database::connection();
                if ($db->inTransaction()) {
                    $db->rollBack();
                }
                $this->log('callback_process_exception', [
                    'error' => $exception->getMessage(),
                    'payload' => $payload,
                ]);
                http_response_code(500);
                echo 'PAYTR notification failed';
                return;
            }

            echo 'OK';
            return;
        }

        if (($transaction['status'] ?? '') !== 'paid') {
            $reason = trim((string) ($payload['failed_reason_msg'] ?? $payload['failed_reason_code'] ?? 'Odeme basarisiz'));
            $transactionModel->markFailedByMerchantOid($merchantOid, $reason, $payload);
        }

        echo 'OK';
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

        return [
            'merchant_key' => trim($settingOrDefault($settings, 'paytr_merchant_key', (string) config('app.paytr_merchant_key', ''))),
            'merchant_salt' => trim($settingOrDefault($settings, 'paytr_merchant_salt', (string) config('app.paytr_merchant_salt', ''))),
        ];
    }

    private function log(string $event, array $context): void
    {
        $directory = base_path('storage/logs');
        if (!is_dir($directory)) {
            @mkdir($directory, 0775, true);
        }

        $line = sprintf(
            "[%s] %s %s\n",
            date('c'),
            $event,
            json_encode($context, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES)
        );
        file_put_contents($directory . DIRECTORY_SEPARATOR . 'payments.log', $line, FILE_APPEND);
    }
}
