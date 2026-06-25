<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Auth;
use App\Core\Controller;
use App\Core\Csrf;
use App\Core\Request;
use App\Core\Session;
use App\Models\ApiTokenModel;
use App\Services\StatsService;

final class ApiDocsController extends Controller
{
    public function index(): void
    {
        $user = Auth::requireUser();

        $this->render('api.docs', [
            'csrf' => Csrf::token(),
            'user' => $user,
            'stats' => (new StatsService())->userDashboard((int) $user['id']),
            'apiTokens' => (new ApiTokenModel())->allByOwner('user', (int) $user['id']),
            'apiBaseUrl' => route_url('/api/v1'),
            'newApiToken' => flash('new_api_token'),
            'pageWide' => true,
        ]);
    }

    public function createToken(Request $request): void
    {
        $this->requireCsrf($request);
        $user = Auth::requireUser();

        $name = trim((string) $request->input('name', 'Web Entegrasyonu'));
        $expiresInDays = (int) $request->input('expires_in_days', 365);

        if ($name === '') {
            Session::flash('error', 'API anahtarı adı zorunludur.');
            $this->redirect('/api-docs');
        }

        $expiresAt = null;

        if ($expiresInDays > 0) {
            $expiresAt = date('Y-m-d H:i:s', strtotime('+' . $expiresInDays . ' days'));
        }

        $plainToken = (new ApiTokenModel())->issue('user', (int) $user['id'], $name, $expiresAt);

        Session::flash('success', 'Yeni API anahtarı oluşturuldu.');
        Session::flash('new_api_token', $plainToken);
        $this->redirect('/api-docs');
    }

    public function revokeToken(Request $request, string $id): void
    {
        $this->requireCsrf($request);
        $user = Auth::requireUser();

        (new ApiTokenModel())->revokeOwned((int) $id, 'user', (int) $user['id']);
        Session::flash('success', 'API anahtarı iptal edildi.');
        $this->redirect('/api-docs');
    }
}
