<?php
$moduleTabs = [
    ['label' => 'Gönderim Listesi', 'href' => route_url('/sms'), 'active' => true],
    ['label' => 'Yeni SMS', 'href' => route_url('/sms/create'), 'active' => false],
];
?>
<section class="card rounded-[2rem] p-6">
    <div class="mb-4 flex flex-wrap items-center justify-between gap-3">
        <div>
            <h1 class="text-2xl font-extrabold">Gönderim Raporları</h1>
            <p class="mt-2 text-sm text-slate-500">Liste ve yeni gönderim ekranları ayrıldı.</p>
        </div>
        <a href="<?= e(route_url('/sms/export')) ?>" class="rounded-2xl bg-slate-950 px-4 py-2.5 text-sm font-bold text-white">Excel Dışa Aktar</a>
    </div>
    <?php require base_path('app/Views/partials/module-tabs.php'); ?>
    <div class="overflow-x-auto">
        <table class="min-w-full text-left text-sm">
            <thead class="text-slate-500">
                <tr>
                    <th class="pb-3 pr-4">Telefon</th>
                    <th class="pb-3 pr-4">Mesaj</th>
                    <th class="pb-3 pr-4">Durum</th>
                    <th class="pb-3 pr-4">Cihaz</th>
                    <th class="pb-3">Tarih</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                <?php foreach ($messages as $message): ?>
                    <tr>
                        <td class="py-3 pr-4"><?= e((string) $message['phone_number']) ?></td>
                        <td class="py-3 pr-4"><?= e(mb_strimwidth((string) $message['message'], 0, 55, '...')) ?></td>
                        <td class="py-3 pr-4">
                            <span class="badge <?= ($message['status'] ?? '') === 'sent' ? 'badge-success' : (($message['status'] ?? '') === 'failed' ? 'badge-danger' : 'badge-warning') ?>">
                                <?= e((string) $message['status']) ?>
                            </span>
                        </td>
                        <td class="py-3 pr-4"><?= e((string) ($message['device_name'] ?? '-')) ?></td>
                        <td class="py-3"><?= e((string) $message['created_at']) ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</section>
