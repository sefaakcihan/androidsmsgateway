<?php
$currentPath = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';
$basePath = app_base_path();
$pageWide = !empty($pageWide ?? false);
$siteDisplayName = (string) config('app.name');
$siteContactPhone = '';
$siteContactAddress = '';

try {
    $siteSettings = (new \App\Models\SettingModel())->allKeyed();
    $siteDisplayName = trim((string) ($siteSettings['site_name'] ?? '')) ?: (string) config('app.name');
    $siteContactPhone = trim((string) ($siteSettings['contact_phone'] ?? ''));
    $siteContactAddress = trim((string) ($siteSettings['contact_address'] ?? ''));
} catch (\Throwable) {
    $siteDisplayName = (string) config('app.name');
    $siteContactPhone = '';
    $siteContactAddress = '';
}

if ($basePath !== '' && str_starts_with($currentPath, $basePath)) {
    $currentPath = substr($currentPath, strlen($basePath)) ?: '/';
}

$navItems = [
    '/dashboard' => 'Dashboard',
    '/profile' => 'Profil',
    '/devices' => 'Cihazlar',
    '/contacts' => 'Rehber',
    '/sms' => 'SMS',
    '/billing' => 'Abonelik',
    '/apk' => 'APK',
    '/api-docs' => 'API',
];

if (($user['role'] ?? 'user') === 'admin') {
    $navItems['/admin'] = 'Yönetim';
}

$dashboardActive = $currentPath === '/' || $currentPath === '/dashboard';
$containerWidth = $pageWide ? 'max-w-[1600px]' : 'max-w-7xl';
?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($siteDisplayName) ?></title>
    <meta name="robots" content="noindex,nofollow">
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Manrope:wght@400;500;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.datatables.net/2.0.8/css/dataTables.dataTables.min.css">
    <link rel="stylesheet" href="<?= e(asset('assets/css/app.css')) ?>">
    <script defer src="https://cdn.datatables.net/2.0.8/js/dataTables.min.js"></script>
    <script defer src="<?= e(asset('assets/js/app.js')) ?>"></script>
</head>
<body class="min-h-screen">
    <div class="mx-auto <?= e($containerWidth) ?> px-4 py-4 sm:px-6 lg:px-8">
        <div class="grid gap-6 lg:grid-cols-[260px_minmax(0,1fr)]">
            <aside class="card rounded-[2rem] p-6">
                <div class="mb-8">
                    <div class="text-xs font-bold uppercase tracking-[0.3em] text-teal-700"><?= e($siteDisplayName) ?></div>
                    <div class="mt-3 text-2xl font-extrabold"><?= e($siteDisplayName) ?></div>
                    <p class="mt-2 text-sm text-slate-500">Android tabanlı self-hosted SMS gateway paneli.</p>
                </div>

                <nav class="space-y-2">
                    <?php foreach ($navItems as $path => $label): ?>
                        <?php
                        $isActive = $path === '/dashboard'
                            ? $dashboardActive
                            : ($currentPath === $path || str_starts_with($currentPath, $path . '/'));
                        ?>
                        <a
                            href="<?= e(route_url($path)) ?>"
                            class="<?= $isActive ? 'bg-slate-900 text-white' : 'text-slate-600 hover:bg-slate-100' ?> flex items-center rounded-2xl px-4 py-3 text-sm font-semibold transition"
                        >
                            <?= e($label) ?>
                        </a>
                    <?php endforeach; ?>
                </nav>

                <div class="mt-8 rounded-3xl bg-slate-950 p-5 text-white">
                    <div class="text-sm font-semibold"><?= e((string) ($user['name'] ?? '')) ?></div>
                    <div class="mt-1 text-xs uppercase tracking-[0.25em] text-slate-400"><?= e((string) ($user['role'] ?? 'user')) ?></div>
                    <div class="mt-4 text-sm text-slate-300"><?= e((string) ($user['email'] ?? '')) ?></div>
                    <a href="<?= e(route_url('/profile')) ?>" class="mt-5 block rounded-2xl border border-slate-700 px-4 py-2.5 text-center text-sm font-bold text-white transition hover:bg-slate-800">
                        Profili Düzenle
                    </a>
                    <form method="post" action="<?= e(route_url('/logout')) ?>" class="mt-5">
                        <input type="hidden" name="_token" value="<?= e((string) ($csrf ?? '')) ?>">
                        <button class="w-full rounded-2xl bg-white px-4 py-2.5 text-sm font-bold text-slate-900">
                            Oturumu Kapat
                        </button>
                    </form>
                </div>
            </aside>

            <main class="space-y-6">
                <?php require base_path('app/Views/partials/flash.php'); ?>
                <?= $content ?>
                <footer class="border-t border-slate-100 pt-5 text-center text-sm text-slate-500">
                    <?php if ($siteContactPhone !== '' || $siteContactAddress !== ''): ?>
                        <div class="mb-2 flex flex-wrap items-center justify-center gap-3 text-xs text-slate-500">
                            <?php if ($siteContactPhone !== ''): ?>
                                <span>Telefon: <?= e($siteContactPhone) ?></span>
                            <?php endif; ?>
                            <?php if ($siteContactAddress !== ''): ?>
                                <span>Adres: <?= e($siteContactAddress) ?></span>
                            <?php endif; ?>
                        </div>
                    <?php endif; ?>
                    <a href="<?= e(route_url('/kullanici-sozlesmesi')) ?>" class="font-semibold text-teal-700 hover:underline">Kullanıcı Sözleşmesi</a>
                </footer>
            </main>
        </div>
    </div>
</body>
</html>
