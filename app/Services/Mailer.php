<?php

declare(strict_types=1);

namespace App\Services;

use App\Models\SettingModel;
use RuntimeException;
use Throwable;

final class Mailer
{
    public function send(string $to, string $subject, string $body): void
    {
        $config = $this->resolveConfig();
        $to = $this->sanitizeEmail($to);

        if ($config['smtp_enabled']) {
            try {
                $this->sendViaSmtp($to, $subject, $body, $config);
                $this->logLine(sprintf('[%s] SMTP_OK | %s | %s', date('c'), $to, $subject), $body);
                return;
            } catch (Throwable $exception) {
                $this->logLine(
                    sprintf('[%s] SMTP_ERROR | %s | %s | %s', date('c'), $to, $subject, $exception->getMessage()),
                    $body
                );
                return;
            }
        }

        $headers = [
            'MIME-Version: 1.0',
            'Content-type: text/html; charset=UTF-8',
            'From: ' . $config['from_name'] . ' <' . $config['from_email'] . '>',
        ];

        @mail($to, $subject, $body, implode("\r\n", $headers));
        $this->logLine(sprintf('[%s] MAIL_OK | %s | %s', date('c'), $to, $subject), $body);
    }

    /**
     * @param array{
     *   smtp_enabled: bool,
     *   smtp_host: string,
     *   smtp_port: int,
     *   smtp_username: string,
     *   smtp_password: string,
     *   smtp_encryption: string,
     *   from_email: string,
     *   from_name: string
     * } $config
     */
    private function sendViaSmtp(string $to, string $subject, string $body, array $config): void
    {
        if ($config['smtp_host'] === '') {
            throw new RuntimeException('SMTP host boş.');
        }

        $encryption = $config['smtp_encryption'];
        $host = $encryption === 'ssl' ? 'ssl://' . $config['smtp_host'] : $config['smtp_host'];
        $port = $config['smtp_port'] > 0 ? $config['smtp_port'] : 587;
        $timeout = 20;

        $socket = @stream_socket_client($host . ':' . $port, $errno, $errstr, $timeout, STREAM_CLIENT_CONNECT);
        if (!is_resource($socket)) {
            throw new RuntimeException('SMTP bağlantısı kurulamadı: ' . $errstr . ' (' . $errno . ')');
        }

        stream_set_timeout($socket, $timeout);

        $this->expectResponse($socket, [220]);
        $localHost = parse_url((string) config('app.url', ''), PHP_URL_HOST) ?: 'localhost';
        $this->command($socket, 'EHLO ' . $localHost, [250]);

        if ($encryption === 'tls') {
            $this->command($socket, 'STARTTLS', [220]);
            $cryptoEnabled = @stream_socket_enable_crypto($socket, true, STREAM_CRYPTO_METHOD_TLS_CLIENT);
            if ($cryptoEnabled !== true) {
                throw new RuntimeException('STARTTLS başlatılamadı.');
            }
            $this->command($socket, 'EHLO ' . $localHost, [250]);
        }

        if ($config['smtp_username'] !== '') {
            $this->command($socket, 'AUTH LOGIN', [334]);
            $this->command($socket, base64_encode($config['smtp_username']), [334]);
            $this->command($socket, base64_encode($config['smtp_password']), [235]);
        }

        $fromEmail = $this->sanitizeEmail($config['from_email']);
        $this->command($socket, 'MAIL FROM:<' . $fromEmail . '>', [250]);
        $this->command($socket, 'RCPT TO:<' . $to . '>', [250, 251]);
        $this->command($socket, 'DATA', [354]);

        $data = $this->buildMessage($to, $subject, $body, $fromEmail, $config['from_name']);
        fwrite($socket, $data . "\r\n.\r\n");
        $this->expectResponse($socket, [250]);

        fwrite($socket, "QUIT\r\n");
        fclose($socket);
    }

    private function command($socket, string $command, array $expectedCodes): void
    {
        fwrite($socket, $command . "\r\n");
        $this->expectResponse($socket, $expectedCodes);
    }

    private function expectResponse($socket, array $expectedCodes): void
    {
        $response = $this->readResponse($socket);

        if (!preg_match('/^(\d{3})/', $response, $matches)) {
            throw new RuntimeException('SMTP yanıtı okunamadı: ' . trim($response));
        }

        $code = (int) $matches[1];
        if (!in_array($code, $expectedCodes, true)) {
            throw new RuntimeException('SMTP beklenmeyen yanıt: ' . trim($response));
        }
    }

    private function readResponse($socket): string
    {
        $response = '';

        while (!feof($socket)) {
            $line = fgets($socket, 515);
            if ($line === false) {
                break;
            }

            $response .= $line;

            if (preg_match('/^\d{3}\s/', $line) === 1) {
                break;
            }
        }

        return $response;
    }

    private function buildMessage(string $to, string $subject, string $body, string $fromEmail, string $fromName): string
    {
        $encodedSubject = '=?UTF-8?B?' . base64_encode($subject) . '?=';
        $encodedFromName = '=?UTF-8?B?' . base64_encode($fromName) . '?=';
        $messageId = sprintf('<%s@%s>', bin2hex(random_bytes(8)), parse_url((string) config('app.url', ''), PHP_URL_HOST) ?: 'localhost');

        $headers = [
            'Date: ' . date(DATE_RFC2822),
            'From: ' . $encodedFromName . ' <' . $fromEmail . '>',
            'To: <' . $to . '>',
            'Subject: ' . $encodedSubject,
            'MIME-Version: 1.0',
            'Content-Type: text/html; charset=UTF-8',
            'Content-Transfer-Encoding: 8bit',
            'Message-ID: ' . $messageId,
        ];

        $lines = preg_split("/\r\n|\r|\n/", $body) ?: [];
        $escaped = [];

        foreach ($lines as $line) {
            $line = (string) $line;
            if ($line !== '' && $line[0] === '.') {
                $line = '.' . $line;
            }
            $escaped[] = $line;
        }

        return implode("\r\n", $headers) . "\r\n\r\n" . implode("\r\n", $escaped);
    }

    private function sanitizeEmail(string $email): string
    {
        $email = trim(str_replace(["\r", "\n"], '', $email));

        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            throw new RuntimeException('Geçersiz e-posta adresi: ' . $email);
        }

        return $email;
    }

    /**
     * @return array{
     *   smtp_enabled: bool,
     *   smtp_host: string,
     *   smtp_port: int,
     *   smtp_username: string,
     *   smtp_password: string,
     *   smtp_encryption: string,
     *   from_email: string,
     *   from_name: string
     * }
     */
    private function resolveConfig(): array
    {
        $settings = (new SettingModel())->allKeyed();
        $smtpHost = trim((string) ($settings['smtp_host'] ?? config('app.smtp_host', '')));
        $smtpEnabled = ((string) ($settings['smtp_enabled'] ?? (config('app.smtp_enabled', false) ? '1' : '0'))) === '1'
            || $smtpHost !== '';
        $smtpEncryption = mb_strtolower(trim((string) ($settings['smtp_encryption'] ?? config('app.smtp_encryption', 'tls'))));

        if (!in_array($smtpEncryption, ['none', 'tls', 'ssl'], true)) {
            $smtpEncryption = 'tls';
        }

        return [
            'smtp_enabled' => $smtpEnabled,
            'smtp_host' => $smtpHost,
            'smtp_port' => (int) ($settings['smtp_port'] ?? config('app.smtp_port', 587)),
            'smtp_username' => trim((string) ($settings['smtp_username'] ?? config('app.smtp_username', ''))),
            'smtp_password' => (string) ($settings['smtp_password'] ?? config('app.smtp_password', '')),
            'smtp_encryption' => $smtpEncryption,
            'from_email' => trim((string) ($settings['smtp_from_email'] ?? config('app.smtp_from_email', config('app.mail_from')))),
            'from_name' => trim((string) ($settings['smtp_from_name'] ?? config('app.smtp_from_name', config('app.mail_from_name')))),
        ];
    }

    private function logLine(string $line, string $body): void
    {
        $log = $line . "\n" . strip_tags($body) . "\n\n";
        file_put_contents(base_path('storage/logs/mail.log'), $log, FILE_APPEND);
    }
}
