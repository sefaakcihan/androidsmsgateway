<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Auth;
use App\Core\Controller;
use App\Core\Csrf;
use App\Core\Request;
use App\Core\Session;
use App\Models\SettingModel;

final class ApkController extends Controller
{
    public function index(Request $request): void
    {
        $user = Auth::requireUser();
        $settings = (new SettingModel())->allKeyed();
        $apkInfo = $this->resolveApkInfo($settings);

        $this->render('downloads.apk', [
            'csrf' => Csrf::token(),
            'user' => $user,
            'apkInfo' => $apkInfo,
        ]);
    }

    public function download(Request $request): void
    {
        Auth::requireUser();
        $settings = (new SettingModel())->allKeyed();
        $apkInfo = $this->resolveApkInfo($settings);

        if ($apkInfo === null) {
            Session::flash('error', 'Henüz indirilebilir bir APK yüklenmedi.');
            $this->redirect('/apk');
        }

        header('Content-Type: application/vnd.android.package-archive');
        header('Content-Length: ' . (string) filesize($apkInfo['absolute_path']));
        header('Content-Disposition: attachment; filename="' . basename($apkInfo['download_name']) . '"');
        readfile($apkInfo['absolute_path']);
        exit;
    }

    public static function currentInfo(): ?array
    {
        return (new self())->resolveApkInfo((new SettingModel())->allKeyed());
    }

    private function resolveApkInfo(array $settings): ?array
    {
        $relativePath = trim((string) ($settings['latest_apk_path'] ?? ''));

        if ($relativePath === '') {
            return null;
        }

        $absolutePath = base_path($relativePath);

        if (!is_file($absolutePath)) {
            return null;
        }

        return [
            'relative_path' => $relativePath,
            'absolute_path' => $absolutePath,
            'download_name' => (string) ($settings['latest_apk_name'] ?? basename($absolutePath)),
            'version' => (string) ($settings['latest_apk_version'] ?? ''),
            'notes' => (string) ($settings['latest_apk_notes'] ?? ''),
            'uploaded_at' => (string) ($settings['latest_apk_uploaded_at'] ?? ''),
            'size' => (int) filesize($absolutePath),
        ];
    }
}
