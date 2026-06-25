<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Auth;
use App\Core\Controller;
use App\Core\Csrf;
use App\Models\DeviceModel;
use App\Models\SmsQueueModel;
use App\Services\StatsService;

final class DashboardController extends Controller
{
    public function index(): void
    {
        $user = Auth::requireUser();
        $stats = (new StatsService())->userDashboard((int) $user['id']);

        $this->render('dashboard.index', [
            'csrf' => Csrf::token(),
            'user' => $user,
            'stats' => $stats,
            'devices' => array_slice((new DeviceModel())->allByUser((int) $user['id']), 0, 5),
            'recentMessages' => (new SmsQueueModel())->recentByUser((int) $user['id'], 10),
        ]);
    }
}
