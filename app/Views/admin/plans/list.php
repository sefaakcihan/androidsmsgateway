<?php $adminActive = 'plans'; ?>
<section class="card rounded-[2rem] p-6">
    <div class="mb-4">
        <h1 class="text-2xl font-extrabold">Paketler</h1>
        <p class="mt-2 text-sm text-slate-500">Abonelik paketlerini ayri sayfada listeleyin ve yonetin.</p>
    </div>
    <?php require base_path('app/Views/admin/partials/tabs.php'); ?>

    <div class="mb-4 flex justify-end">
        <a href="<?= e(route_url('/admin/plans/create')) ?>" class="rounded-2xl bg-slate-950 px-4 py-2.5 text-sm font-bold text-white">Paket Ekle</a>
    </div>

    <div class="space-y-3">
        <?php foreach ($plans as $plan): ?>
            <div class="flex flex-wrap items-center justify-between gap-4 rounded-2xl border border-slate-100 px-4 py-4">
                <div>
                    <div class="font-semibold"><?= e((string) $plan['name']) ?></div>
                    <div class="text-sm text-slate-500">
                        <?= e(number_format((float) $plan['price'], 2)) ?> TL /
                        <?= e((string) $plan['duration_days']) ?> gun /
                        Gunluk <?= e((string) $plan['daily_sms_limit']) ?> SMS /
                        Dakikada <?= e((string) ($plan['sms_per_minute_limit'] ?? '0')) ?> SMS /
                        <?= e((string) ($plan['device_limit'] ?? '0')) ?> cihaz
                    </div>
                </div>
                <div class="flex flex-wrap gap-2">
                    <a href="<?= e(route_url('/admin/plans/' . $plan['id'] . '/edit')) ?>" class="rounded-2xl border border-slate-200 px-4 py-2 text-sm font-bold text-slate-700">Duzenle</a>
                    <form method="post" action="<?= e(route_url('/admin/plans/' . $plan['id'] . '/delete')) ?>">
                        <input type="hidden" name="_token" value="<?= e((string) $csrf) ?>">
                        <button data-confirm="Bu paketi silmek istiyor musunuz?" class="rounded-2xl border border-rose-200 px-4 py-2 text-sm font-bold text-rose-600">Sil</button>
                    </form>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
</section>
