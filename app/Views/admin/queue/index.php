<?php $adminActive = 'queue'; ?>
<section class="card rounded-[2rem] p-6">
    <div class="mb-4">
        <h1 class="text-2xl font-extrabold">SMS Kuyrugu</h1>
        <p class="mt-2 text-sm text-slate-500">Bekleyen, tamamlanan ve hatali kuyruk kayitlarini ayri ekrandan yonetin.</p>
    </div>
    <?php require base_path('app/Views/admin/partials/tabs.php'); ?>

    <div class="mb-6 grid gap-3 sm:grid-cols-3">
        <?php foreach ($queueSnapshot as $row): ?>
            <div class="rounded-2xl border border-slate-100 px-4 py-3">
                <div class="text-xs uppercase tracking-[0.2em] text-slate-500"><?= e((string) $row['status']) ?></div>
                <div class="mt-1 text-2xl font-extrabold"><?= e((string) $row['total']) ?></div>
            </div>
        <?php endforeach; ?>
    </div>

    <div class="overflow-x-auto">
        <table class="min-w-full text-left text-sm">
            <thead class="text-slate-500">
                <tr>
                    <th class="pb-3 pr-4">ID</th>
                    <th class="pb-3 pr-4">Kullanici</th>
                    <th class="pb-3 pr-4">Telefon</th>
                    <th class="pb-3 pr-4">Mesaj</th>
                    <th class="pb-3 pr-4">Durum</th>
                    <th class="pb-3 pr-4">Cihaz</th>
                    <th class="pb-3 pr-4">Planlanan</th>
                    <th class="pb-3">Islem</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                <?php foreach ($queueItems as $item): ?>
                    <tr>
                        <td class="py-3 pr-4"><?= e((string) $item['id']) ?></td>
                        <td class="py-3 pr-4">
                            <div class="font-semibold"><?= e((string) $item['user_name']) ?></div>
                            <div class="text-xs text-slate-500"><?= e((string) $item['user_email']) ?></div>
                        </td>
                        <td class="py-3 pr-4"><?= e((string) $item['phone_number']) ?></td>
                        <td class="py-3 pr-4"><?= e(mb_strimwidth((string) $item['message'], 0, 60, '...')) ?></td>
                        <td class="py-3 pr-4">
                            <span class="badge <?= ($item['status'] ?? '') === 'sent' ? 'badge-success' : (($item['status'] ?? '') === 'failed' ? 'badge-danger' : 'badge-warning') ?>">
                                <?= e((string) $item['status']) ?>
                            </span>
                        </td>
                        <td class="py-3 pr-4"><?= e((string) ($item['device_name'] ?? '-')) ?></td>
                        <td class="py-3 pr-4"><?= e((string) ($item['scheduled_at'] ?? '-')) ?></td>
                        <td class="py-3">
                            <?php if (($item['status'] ?? '') === 'failed'): ?>
                                <form method="post" action="<?= e(route_url('/admin/queue/' . $item['id'] . '/retry')) ?>">
                                    <input type="hidden" name="_token" value="<?= e((string) $csrf) ?>">
                                    <button class="rounded-2xl border border-slate-200 px-3 py-2 text-xs font-bold text-slate-700">Yeniden Dene</button>
                                </form>
                            <?php else: ?>
                                <span class="text-xs text-slate-400">-</span>
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</section>
