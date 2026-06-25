<?php
$hasActiveSubscription = $currentSubscription !== null;
$paytrEnabled = (bool) ($paytrConfig['enabled'] ?? false);
$bankTransferEnabled = (bool) ($bankTransferConfig['enabled'] ?? false);
$bankTransferWhatsappNumber = (string) ($bankTransferConfig['whatsapp_number'] ?? '');
?>
<section class="card rounded-[2rem] p-6">
    <div class="mb-4">
        <h1 class="text-2xl font-extrabold">Abonelik ve Odeme</h1>
        <p class="mt-2 text-sm text-slate-500">
            Paket satin alma, sure uzatma ve paket yukseltme islemlerini bu ekrandan PayTR veya Havale/EFT ile yapabilirsiniz.
        </p>
    </div>

    <div class="grid gap-4 xl:grid-cols-5">
        <div class="rounded-2xl border border-slate-200 bg-slate-50 p-4">
            <div class="text-xs font-semibold uppercase tracking-wide text-slate-500">Aktif Paket</div>
            <div class="mt-1 text-lg font-extrabold text-slate-900">
                <?= $hasActiveSubscription ? e((string) $currentSubscription['plan_name']) : 'Yok' ?>
            </div>
        </div>
        <div class="rounded-2xl border border-slate-200 bg-slate-50 p-4">
            <div class="text-xs font-semibold uppercase tracking-wide text-slate-500">Bitis Tarihi</div>
            <div class="mt-1 text-lg font-extrabold text-slate-900">
                <?= $hasActiveSubscription ? e((string) $currentSubscription['ends_at']) : '-' ?>
            </div>
        </div>
        <div class="rounded-2xl border border-slate-200 bg-slate-50 p-4">
            <div class="text-xs font-semibold uppercase tracking-wide text-slate-500">Gunluk SMS Limiti</div>
            <div class="mt-1 text-lg font-extrabold text-slate-900">
                <?= $hasActiveSubscription ? e((string) $currentSubscription['daily_sms_limit']) : '0' ?>
            </div>
        </div>
        <div class="rounded-2xl border border-slate-200 bg-slate-50 p-4">
            <div class="text-xs font-semibold uppercase tracking-wide text-slate-500">Dakikadaki SMS Limiti</div>
            <div class="mt-1 text-lg font-extrabold text-slate-900">
                <?= $hasActiveSubscription ? e((string) ($currentSubscription['sms_per_minute_limit'] ?? '0')) : '0' ?>
            </div>
        </div>
        <div class="rounded-2xl border border-slate-200 bg-slate-50 p-4">
            <div class="text-xs font-semibold uppercase tracking-wide text-slate-500">Cihaz Limiti</div>
            <div class="mt-1 text-lg font-extrabold text-slate-900">
                <?= $hasActiveSubscription ? e((string) ($currentSubscription['device_limit'] ?? '0')) : '0' ?>
            </div>
        </div>
    </div>

    <?php if (!$paytrEnabled): ?>
        <div class="mt-4 rounded-2xl border border-amber-300 bg-amber-50 px-4 py-3 text-sm text-amber-900">
            Online odeme gecici olarak kapali. Paket satin alma islemi icin yoneticiyle iletisime gecin.
        </div>
    <?php endif; ?>

    <div class="mt-4 rounded-2xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-900">
        <div class="font-bold">Havale/EFT Secenegi</div>
        <div class="mt-1">
            PayTR disinda havale/EFT ile odeme almak icin paket kartlarindaki WhatsApp butonunu kullanabilirsiniz.
            Dekont kontrolu sonrasinda abonelik yonetici tarafindan tanimlanir.
        </div>
    </div>

    <div class="mt-5 rounded-2xl border border-blue-200 bg-blue-50 p-4 text-sm text-blue-900">
        <div class="font-bold">Bilgilendirme Metni</div>
        <ul class="mt-2 space-y-1">
            <li>Yeni satin alma: Secilen paket hemen baslar.</li>
            <li>Paket uzatma: Sadece aktif paketinize ekstra sure ekler.</li>
            <li>Paket yukseltme: Mevcut aktif paket kapatilir, secilen yeni paket hemen aktif olur.</li>
            <li>Gonderim hizi paket limitinden otomatik gelir; kullanici degistiremez.</li>
            <li>Tum fiyatlar sadece TL uzerindendir.</li>
        </ul>
    </div>
</section>

<section class="grid gap-4 xl:grid-cols-3">
    <?php foreach ($plans as $plan): ?>
        <?php
        $planId = (int) $plan['id'];
        $isCurrentPlan = $hasActiveSubscription && (int) $currentSubscription['plan_id'] === $planId;
        if ($isCurrentPlan) {
            $actionType = 'extend';
            $buttonLabel = 'Paketi Uzat';
        } elseif ($hasActiveSubscription) {
            $actionType = 'upgrade';
            $buttonLabel = 'Bu Pakete Gec';
        } else {
            $actionType = 'purchase';
            $buttonLabel = 'Paketi Satin Al';
        }

        $actionText = $actionType === 'extend'
            ? 'paket uzatma'
            : ($actionType === 'upgrade' ? 'paket yukseltme' : 'yeni paket satin alma');
        $whatsAppMessage = sprintf(
            'Merhaba, %s paketi icin %s talebi olusturmak istiyorum. Hesap e-posta: %s',
            (string) ($plan['name'] ?? 'Paket'),
            $actionText,
            (string) ($user['email'] ?? '-')
        );
        $whatsAppUrl = $bankTransferEnabled
            ? 'https://wa.me/' . $bankTransferWhatsappNumber . '?text=' . rawurlencode($whatsAppMessage)
            : '';
        ?>
        <article class="card rounded-[2rem] p-5">
            <div class="flex items-start justify-between gap-3">
                <div>
                    <h2 class="text-xl font-extrabold"><?= e((string) $plan['name']) ?></h2>
                    <p class="mt-1 text-sm text-slate-500"><?= e((string) $plan['duration_days']) ?> gunluk paket</p>
                </div>
                <?php if ($isCurrentPlan): ?>
                    <span class="badge badge-success">Aktif Paket</span>
                <?php endif; ?>
            </div>

            <div class="mt-5 text-3xl font-extrabold">
                <?= e(number_format((float) $plan['price'], 2)) ?> <span class="text-base font-semibold text-slate-500">TL</span>
            </div>

            <div class="mt-4 space-y-2 text-sm text-slate-600">
                <div>Gunluk SMS Limiti: <span class="font-semibold text-slate-900"><?= e((string) $plan['daily_sms_limit']) ?></span></div>
                <div>Dakikadaki SMS Limiti: <span class="font-semibold text-slate-900"><?= e((string) ($plan['sms_per_minute_limit'] ?? '0')) ?></span></div>
                <div>Cihaz Limiti: <span class="font-semibold text-slate-900"><?= e((string) ($plan['device_limit'] ?? '0')) ?></span></div>
                <div>Sure: <span class="font-semibold text-slate-900"><?= e((string) $plan['duration_days']) ?> gun</span></div>
            </div>

            <form method="post" action="<?= e(route_url('/billing/checkout')) ?>" class="mt-5">
                <input type="hidden" name="_token" value="<?= e((string) $csrf) ?>">
                <input type="hidden" name="plan_id" value="<?= e((string) $planId) ?>">
                <input type="hidden" name="action_type" value="<?= e($actionType) ?>">
                <button <?= $paytrEnabled ? '' : 'disabled' ?> class="w-full rounded-2xl bg-slate-950 px-4 py-3 text-sm font-bold text-white disabled:cursor-not-allowed disabled:bg-slate-400">
                    <?= e($buttonLabel) ?>
                </button>
            </form>

            <?php if ($bankTransferEnabled): ?>
                <a href="<?= e($whatsAppUrl) ?>" target="_blank" rel="noopener noreferrer" class="mt-3 block w-full rounded-2xl border border-emerald-300 bg-emerald-100 px-4 py-3 text-center text-sm font-bold text-emerald-800 transition hover:bg-emerald-200">
                    Havale/EFT icin WhatsApp
                </a>
            <?php else: ?>
                <div class="mt-3 rounded-2xl border border-slate-200 bg-slate-50 px-4 py-3 text-center text-xs text-slate-500">
                    Havale/EFT WhatsApp hatti henuz tanimlanmadi.
                </div>
            <?php endif; ?>
        </article>
    <?php endforeach; ?>
</section>

<section class="card rounded-[2rem] p-6">
    <div class="mb-4">
            <h2 class="text-xl font-extrabold">Odeme Gecmisi</h2>
            <p class="mt-1 text-sm text-slate-500">Baslatilan ve tamamlanan tum odeme islemleriniz listelenir.</p>
    </div>

    <div class="overflow-x-auto">
        <table class="min-w-full text-left text-sm">
            <thead class="text-slate-500">
                <tr>
                    <th class="pb-3 pr-4">Tarih</th>
                    <th class="pb-3 pr-4">Paket</th>
                    <th class="pb-3 pr-4">Islem</th>
                    <th class="pb-3 pr-4">Tutar</th>
                    <th class="pb-3 pr-4">Durum</th>
                    <th class="pb-3 pr-4">Odeme Kodu</th>
                    <th class="pb-3">Hata</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                <?php foreach ($payments as $payment): ?>
                    <tr>
                        <td class="py-3 pr-4"><?= e((string) $payment['created_at']) ?></td>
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
