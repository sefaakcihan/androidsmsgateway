<section class="grid gap-4 md:grid-cols-2 xl:grid-cols-5">
    <div class="card rounded-[2rem] p-5">
        <div class="text-sm font-semibold text-slate-500">Bagli Cihaz</div>
        <div class="mt-2 text-3xl font-extrabold"><?= e((string) $stats['device_count']) ?></div>
    </div>
    <div class="card rounded-[2rem] p-5">
        <div class="text-sm font-semibold text-slate-500">Rehber</div>
        <div class="mt-2 text-3xl font-extrabold"><?= e((string) $stats['contact_count']) ?></div>
    </div>
    <div class="card rounded-[2rem] p-5">
        <div class="text-sm font-semibold text-slate-500">Bekleyen</div>
        <div class="mt-2 text-3xl font-extrabold"><?= e((string) $stats['pending_count']) ?></div>
    </div>
    <div class="card rounded-[2rem] p-5">
        <div class="text-sm font-semibold text-slate-500">Bugun Gonderilen</div>
        <div class="mt-2 text-3xl font-extrabold"><?= e((string) $stats['sent_today']) ?></div>
    </div>
    <div class="card rounded-[2rem] p-5">
        <div class="text-sm font-semibold text-slate-500">Kalan Kota</div>
        <div class="mt-2 text-3xl font-extrabold"><?= e((string) $stats['quota_remaining']) ?></div>
    </div>
</section>

<section class="grid gap-6 xl:grid-cols-[1.25fr_0.75fr]">
    <div class="card rounded-[2rem] p-6">
        <div class="flex items-center justify-between">
            <div>
                <h2 class="text-xl font-extrabold">Son SMS Kayitlari</h2>
                <p class="mt-1 text-sm text-slate-500">Cihaz bazli durum gorunumu.</p>
            </div>
            <a href="<?= e(route_url('/sms')) ?>" class="rounded-2xl bg-slate-950 px-4 py-2 text-sm font-bold text-white">SMS Gonder</a>
        </div>
        <div class="mt-6 overflow-x-auto">
            <table class="min-w-full text-left text-sm">
                <thead class="text-slate-500">
                    <tr>
                        <th class="pb-3 pr-4">Telefon</th>
                        <th class="pb-3 pr-4">Durum</th>
                        <th class="pb-3 pr-4">Cihaz</th>
                        <th class="pb-3">Zaman</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    <?php foreach ($recentMessages as $message): ?>
                        <tr>
                            <td class="py-3 pr-4"><?= e((string) $message['phone_number']) ?></td>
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
    </div>

    <div class="space-y-6">
        <div class="card rounded-[2rem] p-6">
            <div class="flex items-center justify-between gap-3">
                <h2 class="text-xl font-extrabold">Abonelik</h2>
                <a href="<?= e(route_url('/billing')) ?>" class="rounded-2xl bg-slate-950 px-3 py-1.5 text-xs font-bold text-white">Paketleri Gor</a>
            </div>
            <?php if ($stats['subscription']): ?>
                <div class="mt-4 space-y-3 text-sm">
                    <div class="flex items-center justify-between"><span class="text-slate-500">Paket</span><span class="font-bold"><?= e((string) $stats['subscription']['plan_name']) ?></span></div>
                    <div class="flex items-center justify-between"><span class="text-slate-500">Bitis</span><span class="font-bold"><?= e((string) $stats['subscription']['ends_at']) ?></span></div>
                    <div class="flex items-center justify-between"><span class="text-slate-500">Gunluk Limit</span><span class="font-bold"><?= e((string) $stats['subscription']['daily_sms_limit']) ?></span></div>
                    <div class="flex items-center justify-between"><span class="text-slate-500">Dakika Limiti</span><span class="font-bold"><?= e((string) ($stats['subscription']['sms_per_minute_limit'] ?? '0')) ?> SMS</span></div>
                    <div class="flex items-center justify-between"><span class="text-slate-500">Cihaz Limiti</span><span class="font-bold"><?= e((string) ($stats['subscription']['device_limit'] ?? '0')) ?></span></div>
                </div>
            <?php else: ?>
                <p class="mt-4 text-sm text-slate-500">Aktif abonelik yok. Paket satin almak veya sure uzatmak icin Abonelik menusu kullanilabilir.</p>
            <?php endif; ?>
        </div>

        <div class="card rounded-[2rem] p-6">
            <h2 class="text-xl font-extrabold">Cihaz Durumu</h2>
            <div class="mt-4 space-y-3">
                <?php foreach ($devices as $device): ?>
                    <div class="rounded-2xl border border-slate-100 p-4">
                        <div class="flex items-center justify-between">
                            <div class="font-semibold"><?= e((string) $device['device_name']) ?></div>
                            <span class="badge <?= ($device['computed_status'] ?? '') === 'online' ? 'badge-success' : 'badge-danger' ?>">
                                <?= e((string) $device['computed_status']) ?>
                            </span>
                        </div>
                        <div class="mt-2 text-xs text-slate-500">
                            Pil: <?= e((string) ($device['battery_level'] ?? '-')) ?>% |
                            Sinyal: <?= e((string) ($device['signal_strength'] ?? '-')) ?> |
                            Son Gorulme: <?= e((string) ($device['last_seen_at'] ?? '-')) ?>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
</section>
