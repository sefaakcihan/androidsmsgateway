<?php

declare(strict_types=1);

namespace App\Services;

use RuntimeException;

final class PaytrService
{
    public function createIframeToken(array $config, array $payload): string
    {
        $merchantId = trim((string) ($config['merchant_id'] ?? ''));
        $merchantKey = trim((string) ($config['merchant_key'] ?? ''));
        $merchantSalt = trim((string) ($config['merchant_salt'] ?? ''));

        if ($merchantId === '' || $merchantKey === '' || $merchantSalt === '') {
            throw new RuntimeException('PayTR ayarlari eksik. Merchant ID / Key / Salt alanlarini doldurun.');
        }

        $post = [
            'merchant_id' => $merchantId,
            'user_ip' => (string) ($payload['user_ip'] ?? '127.0.0.1'),
            'merchant_oid' => (string) ($payload['merchant_oid'] ?? ''),
            'email' => (string) ($payload['email'] ?? ''),
            'payment_amount' => (string) ($payload['payment_amount'] ?? '0'),
            'paytr_token' => '',
            'user_basket' => (string) ($payload['user_basket'] ?? ''),
            'debug_on' => (string) ($payload['debug_on'] ?? '0'),
            'no_installment' => (string) ($payload['no_installment'] ?? '0'),
            'max_installment' => (string) ($payload['max_installment'] ?? '0'),
            'user_name' => (string) ($payload['user_name'] ?? ''),
            'user_address' => (string) ($payload['user_address'] ?? ''),
            'user_phone' => (string) ($payload['user_phone'] ?? ''),
            'merchant_ok_url' => (string) ($payload['merchant_ok_url'] ?? ''),
            'merchant_fail_url' => (string) ($payload['merchant_fail_url'] ?? ''),
            'timeout_limit' => (string) ($payload['timeout_limit'] ?? '30'),
            'currency' => (string) ($payload['currency'] ?? 'TL'),
            'test_mode' => (string) ($payload['test_mode'] ?? '0'),
            'lang' => (string) ($payload['lang'] ?? 'tr'),
        ];

        $merchantOid = trim($post['merchant_oid']);
        if ($merchantOid === '') {
            throw new RuntimeException('PayTR merchant_oid bos olamaz.');
        }
        if (mb_strlen($merchantOid) > 64) {
            throw new RuntimeException('PayTR merchant_oid en fazla 64 karakter olmalidir.');
        }
        if (!preg_match('/^[A-Za-z0-9]+$/', $merchantOid)) {
            throw new RuntimeException('PayTR merchant_oid sadece alfanumerik karakter icermelidir.');
        }

        $hashString = $post['merchant_id']
            . $post['user_ip']
            . $post['merchant_oid']
            . $post['email']
            . $post['payment_amount']
            . $post['user_basket']
            . $post['no_installment']
            . $post['max_installment']
            . $post['currency']
            . $post['test_mode'];

        $post['paytr_token'] = base64_encode(hash_hmac('sha256', $hashString . $merchantSalt, $merchantKey, true));
        $result = $this->postForm('https://www.paytr.com/odeme/api/get-token', $post);
        $decoded = json_decode($result, true);

        if (!is_array($decoded)) {
            throw new RuntimeException('PayTR yaniti okunamadi.');
        }

        if (($decoded['status'] ?? '') !== 'success' || empty($decoded['token'])) {
            $reason = (string) ($decoded['reason'] ?? 'bilinmeyen_hata');
            throw new RuntimeException('PayTR token uretilemedi: ' . $reason);
        }

        return (string) $decoded['token'];
    }

    public function verifyCallbackHash(array $config, array $payload): bool
    {
        $merchantKey = trim((string) ($config['merchant_key'] ?? ''));
        $merchantSalt = trim((string) ($config['merchant_salt'] ?? ''));

        if ($merchantKey === '' || $merchantSalt === '') {
            return false;
        }

        $merchantOid = (string) ($payload['merchant_oid'] ?? '');
        $status = (string) ($payload['status'] ?? '');
        $totalAmount = (string) ($payload['total_amount'] ?? '');
        $hash = (string) ($payload['hash'] ?? '');
        $expected = base64_encode(hash_hmac('sha256', $merchantOid . $merchantSalt . $status . $totalAmount, $merchantKey, true));

        return hash_equals($expected, $hash);
    }

    private function postForm(string $url, array $data): string
    {
        if (function_exists('curl_init')) {
            $ch = curl_init($url);
            if ($ch === false) {
                throw new RuntimeException('cURL baslatilamadi.');
            }

            curl_setopt_array($ch, [
                CURLOPT_RETURNTRANSFER => true,
                CURLOPT_POST => true,
                CURLOPT_POSTFIELDS => http_build_query($data),
                CURLOPT_TIMEOUT => 30,
                CURLOPT_CONNECTTIMEOUT => 10,
                CURLOPT_HTTPHEADER => ['Content-Type: application/x-www-form-urlencoded'],
            ]);

            $response = curl_exec($ch);
            $error = curl_error($ch);
            $statusCode = (int) curl_getinfo($ch, CURLINFO_HTTP_CODE);
            curl_close($ch);

            if ($response === false) {
                throw new RuntimeException('PayTR baglanti hatasi: ' . ($error !== '' ? $error : 'bilinmeyen_hata'));
            }

            if ($statusCode < 200 || $statusCode >= 300) {
                throw new RuntimeException('PayTR HTTP hatasi: ' . $statusCode);
            }

            return (string) $response;
        }

        $context = stream_context_create([
            'http' => [
                'method' => 'POST',
                'header' => "Content-Type: application/x-www-form-urlencoded\r\n",
                'content' => http_build_query($data),
                'timeout' => 30,
            ],
        ]);

        $response = @file_get_contents($url, false, $context);

        if ($response === false) {
            throw new RuntimeException('PayTR baglanti hatasi.');
        }

        return $response;
    }
}
