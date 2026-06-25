<?php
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
    <main class="mx-auto flex min-h-screen max-w-6xl items-center px-6 py-10">
        <div class="grid w-full gap-8 lg:grid-cols-[1.1fr_0.9fr]">
            <section class="rounded-[2rem] border border-slate-200/70 bg-slate-950 px-8 py-10 text-white shadow-2xl shadow-slate-900/15">
                <div class="mb-10 inline-flex rounded-full bg-white/10 px-4 py-2 text-xs font-bold uppercase tracking-[0.3em] text-teal-200">
                    Android SMS Gateway
                </div>
                <h1 class="max-w-xl text-4xl font-extrabold leading-tight">
                    Kendi Android cihazınızı abonelik tabanlı bir SMS gönderim altyapısına dönüştürün.
                </h1>
                <p class="mt-5 max-w-xl text-base leading-7 text-slate-300">
                    Çoklu cihaz, kuyruk yönetimi, zamanlanmış kampanyalar, durum raporları ve yönetici kontrolü tek panelde.
                </p>
                <div class="mt-10 grid gap-4 sm:grid-cols-3">
                    <div class="rounded-3xl bg-white/5 p-4">
                        <div class="text-sm font-semibold text-teal-200">Cihaz Eşleme</div>
                        <p class="mt-2 text-sm text-slate-300">Tek kullanımlık kod ile hızlı bağlantı.</p>
                    </div>
                    <div class="rounded-3xl bg-white/5 p-4">
                        <div class="text-sm font-semibold text-sky-200">Kuyruk Motoru</div>
                        <p class="mt-2 text-sm text-slate-300">Hız limiti ve zamanlama destekli gönderim.</p>
                    </div>
                    <div class="rounded-3xl bg-white/5 p-4">
                        <div class="text-sm font-semibold text-amber-200">Raporlama</div>
                        <p class="mt-2 text-sm text-slate-300">Her SMS için cihaz bazlı teslim görünürlüğü.</p>
                    </div>
                </div>
            </section>

            <section class="card rounded-[2rem] p-8">
                <?php require base_path('app/Views/partials/flash.php'); ?>
                <?= $content ?>
                <footer class="mt-8 border-t border-slate-100 pt-5 text-center text-sm text-slate-500">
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
            </section>
        </div>
    </main>
</body>
</html>
