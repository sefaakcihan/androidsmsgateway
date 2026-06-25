<?php
$active = (string) ($adminActive ?? 'dashboard');
$adminTabMap = [
    'dashboard' => ['label' => 'Ozet', 'path' => '/admin'],
    'users' => ['label' => 'Kullanicilar', 'path' => '/admin/users'],
    'subscriptions' => ['label' => 'Abonelikler', 'path' => '/admin/subscriptions'],
    'subscription-create' => ['label' => 'Yeni Abonelik', 'path' => '/admin/subscriptions/create'],
    'plans' => ['label' => 'Paketler', 'path' => '/admin/plans'],
    'settings' => ['label' => 'Ayarlar', 'path' => '/admin/settings'],
    'payments' => ['label' => 'Ödeme Kayıtları', 'path' => '/admin/payments'],
    'payment-settings' => ['label' => 'PayTR Ayarları', 'path' => '/admin/payments/settings'],
    'apk' => ['label' => 'APK', 'path' => '/admin/apk'],
    'queue' => ['label' => 'SMS Kuyrugu', 'path' => '/admin/queue'],
];

$moduleTabs = [];

foreach ($adminTabMap as $key => $tab) {
    $moduleTabs[] = [
        'label' => $tab['label'],
        'href' => route_url($tab['path']),
        'active' => $key === $active,
    ];
}

require base_path('app/Views/partials/module-tabs.php');
