<?php $adminActive = 'subscriptions'; ?>
<section class="card rounded-[2rem] p-6">
    <div class="mb-4 flex flex-wrap items-center justify-between gap-3">
        <div>
            <h1 class="text-2xl font-extrabold">Abonelikler</h1>
            <p class="mt-2 text-sm text-slate-500">Tum abonelik kayitlarini ayri listede inceleyin.</p>
        </div>
        <a href="<?= e(route_url('/admin/subscriptions/create')) ?>" class="rounded-2xl bg-slate-950 px-4 py-2.5 text-sm font-bold text-white">Yeni Abonelik Ekle</a>
    </div>
    <?php require base_path('app/Views/admin/partials/tabs.php'); ?>

    <div class="overflow-x-auto">
        <table class="min-w-full text-left text-sm">
            <thead class="text-slate-500">
                <tr>
                    <th class="pb-3 pr-4">Kullanici</th>
                    <th class="pb-3 pr-4">Paket</th>
                    <th class="pb-3 pr-4">Fiyat</th>
                    <th class="pb-3 pr-4">Gunluk Limit</th>
                    <th class="pb-3 pr-4">Dakika Limiti</th>
                    <th class="pb-3 pr-4">Cihaz Limiti</th>
                    <th class="pb-3 pr-4">Baslangic</th>
                    <th class="pb-3 pr-4">Bitis</th>
                    <th class="pb-3">Durum</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                <?php foreach ($subscriptions as $subscription): ?>
                    <tr>
                        <td class="py-3 pr-4">
                            <div class="font-semibold"><?= e((string) $subscription['user_name']) ?></div>
                            <div class="text-xs text-slate-500"><?= e((string) $subscription['user_email']) ?></div>
                        </td>
                        <td class="py-3 pr-4"><?= e((string) $subscription['plan_name']) ?></td>
                        <td class="py-3 pr-4"><?= e(number_format((float) $subscription['plan_price'], 2)) ?> TL</td>
                        <td class="py-3 pr-4"><?= e((string) $subscription['daily_sms_limit']) ?></td>
                        <td class="py-3 pr-4"><?= e((string) ($subscription['sms_per_minute_limit'] ?? '0')) ?></td>
                        <td class="py-3 pr-4"><?= e((string) ($subscription['device_limit'] ?? '0')) ?></td>
                        <td class="py-3 pr-4"><?= e((string) $subscription['starts_at']) ?></td>
                        <td class="py-3 pr-4"><?= e((string) $subscription['ends_at']) ?></td>
                        <td class="py-3">
                            <span class="badge <?= ($subscription['status'] ?? '') === 'active' ? 'badge-success' : 'badge-warning' ?>">
                                <?= e((string) $subscription['status']) ?>
                            </span>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</section>
