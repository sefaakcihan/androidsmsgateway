<?php $adminActive = 'payments'; ?>
<section class="card rounded-[2rem] p-6">
    <div class="mb-4">
        <h1 class="text-2xl font-extrabold">Ödeme Kayıtları</h1>
        <p class="mt-2 text-sm text-slate-500">PayTR işlemlerinin tüm kayıtlarını bu ekrandan izleyin.</p>
    </div>
    <?php require base_path('app/Views/admin/partials/tabs.php'); ?>

    <div class="mt-5 overflow-x-auto">
        <table class="min-w-full text-left text-sm">
            <thead class="text-slate-500">
                <tr>
                    <th class="pb-3 pr-4">Tarih</th>
                    <th class="pb-3 pr-4">Kullanıcı</th>
                    <th class="pb-3 pr-4">Paket</th>
                    <th class="pb-3 pr-4">İşlem Tipi</th>
                    <th class="pb-3 pr-4">Tutar</th>
                    <th class="pb-3 pr-4">Durum</th>
                    <th class="pb-3 pr-4">Merchant OID</th>
                    <th class="pb-3">Hata</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                <?php foreach ($payments as $payment): ?>
                    <tr>
                        <td class="py-3 pr-4"><?= e((string) $payment['created_at']) ?></td>
                        <td class="py-3 pr-4">
                            <div class="font-semibold"><?= e((string) $payment['user_name']) ?></div>
                            <div class="text-xs text-slate-500"><?= e((string) $payment['user_email']) ?></div>
                        </td>
                        <td class="py-3 pr-4"><?= e((string) $payment['plan_name']) ?></td>
                        <td class="py-3 pr-4"><?= e((string) $payment['action_type']) ?></td>
                        <td class="py-3 pr-4"><?= e(number_format((float) $payment['amount'], 2)) ?> TL</td>
                        <td class="py-3 pr-4">
                            <span class="badge <?= ($payment['status'] ?? '') === 'paid' ? 'badge-success' : (($payment['status'] ?? '') === 'failed' ? 'badge-danger' : 'badge-warning') ?>">
                                <?= e((string) $payment['status']) ?>
                            </span>
                        </td>
                        <td class="py-3 pr-4 font-mono text-xs"><?= e((string) $payment['merchant_oid']) ?></td>
                        <td class="py-3"><?= e((string) ($payment['fail_reason'] ?? '-')) ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</section>
