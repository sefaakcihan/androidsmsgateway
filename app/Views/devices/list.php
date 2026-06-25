<?php
$moduleTabs = [
    ['label' => 'Cihaz Listesi', 'href' => route_url('/devices'), 'active' => true],
    ['label' => 'Cihaz Ekle', 'href' => route_url('/devices/create'), 'active' => false],
];
?>
<section class="card rounded-[2rem] p-6">
    <div class="mb-4">
        <h1 class="text-2xl font-extrabold">Bağlı Cihazlar</h1>
        <p class="mt-2 text-sm text-slate-500">Cihazları görüntüleyebilir, adını düzenleyebilir, duraklatabilir veya silebilirsiniz.</p>
    </div>
    <?php require base_path('app/Views/partials/module-tabs.php'); ?>
    <div class="overflow-x-auto">
        <table class="min-w-full text-left text-sm">
            <thead class="text-slate-500">
                <tr>
                    <th class="pb-3 pr-4">Cihaz</th>
                    <th class="pb-3 pr-4">Kod</th>
                    <th class="pb-3 pr-4">Durum</th>
                    <th class="pb-3 pr-4">Pil</th>
                    <th class="pb-3 pr-4">Son Görülme</th>
                    <th class="pb-3">İşlem</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                <?php foreach ($devices as $device): ?>
                    <tr data-device-id="<?= e((string) $device['id']) ?>">
                        <td class="py-3 pr-4">
                            <div class="font-semibold"><?= e((string) $device['device_name']) ?></div>
                            <div class="text-xs text-slate-500">
                                <?= e((string) $device['brand']) ?> / <?= e((string) $device['model']) ?>
                                <?php if (!empty($device['phone_number'])): ?>
                                    / <?= e((string) $device['phone_number']) ?>
                                <?php endif; ?>
                            </div>
                        </td>
                        <td class="py-3 pr-4 font-mono font-bold"><?= e((string) $device['pairing_code']) ?></td>
                        <td class="py-3 pr-4">
                            <?php
                            $badgeClass = match ((string) ($device['computed_status'] ?? 'offline')) {
                                'online' => 'badge-success',
                                'paused' => 'badge-warning',
                                default => 'badge-danger',
                            };
                            ?>
                            <span class="badge <?= $badgeClass ?>" data-device-status="<?= e((string) $device['id']) ?>">
                                <?= e((string) $device['computed_status']) ?>
                            </span>
                        </td>
                        <td class="py-3 pr-4" data-device-battery="<?= e((string) $device['id']) ?>"><?= e((string) ($device['battery_level'] ?? '-')) ?>%</td>
                        <td class="py-3 pr-4" data-device-last-seen="<?= e((string) $device['id']) ?>"><?= e((string) ($device['last_seen_at'] ?? '-')) ?></td>
                        <td class="py-3">
                            <div class="flex flex-wrap items-center gap-2">
                                <form method="post" action="<?= e(route_url('/devices/' . $device['id'] . '/rename')) ?>" class="flex items-center gap-2">
                                    <input type="hidden" name="_token" value="<?= e((string) $csrf) ?>">
                                    <input
                                        type="text"
                                        name="device_name"
                                        value="<?= e((string) $device['device_name']) ?>"
                                        class="w-40 rounded-xl border border-slate-200 px-3 py-2 text-xs outline-none focus:border-teal-500"
                                        maxlength="190"
                                        required
                                    >
                                    <button class="rounded-xl border border-teal-200 px-3 py-2 text-xs font-bold text-teal-700">Adı Kaydet</button>
                                </form>

                                <a href="<?= e(route_url('/devices/' . $device['id'] . '/edit')) ?>" class="rounded-2xl border border-slate-200 px-3 py-2 text-xs font-bold text-slate-700">Yönet</a>

                                <form method="post" action="<?= e(route_url('/devices/' . $device['id'] . '/delete')) ?>">
                                    <input type="hidden" name="_token" value="<?= e((string) $csrf) ?>">
                                    <button data-confirm="Bu cihazı silmek istiyor musunuz?" class="rounded-2xl border border-rose-200 px-3 py-2 text-xs font-bold text-rose-600">Sil</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</section>

<script>
    (function () {
        const endpoint = <?= json_encode(route_url('/devices/statuses'), JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) ?>;
        const mapStatusClass = (status) => {
            if (status === 'online') return 'badge-success';
            if (status === 'paused') return 'badge-warning';
            return 'badge-danger';
        };

        const refresh = async () => {
            try {
                const response = await fetch(endpoint, {
                    method: 'GET',
                    headers: { 'Accept': 'application/json' }
                });
                const payload = await response.json();
                if (!response.ok || !payload.success || !Array.isArray(payload.devices)) {
                    return;
                }

                payload.devices.forEach((device) => {
                    const id = String(device.id || '');
                    if (!id) return;

                    const statusElement = document.querySelector('[data-device-status="' + id + '"]');
                    if (statusElement) {
                        statusElement.classList.remove('badge-success', 'badge-warning', 'badge-danger');
                        statusElement.classList.add(mapStatusClass(device.status));
                        statusElement.textContent = device.status || 'offline';
                    }

                    const batteryElement = document.querySelector('[data-device-battery="' + id + '"]');
                    if (batteryElement) {
                        const value = Number.isFinite(Number(device.battery_level)) ? String(device.battery_level) : '-';
                        batteryElement.textContent = value + '%';
                    }

                    const lastSeenElement = document.querySelector('[data-device-last-seen="' + id + '"]');
                    if (lastSeenElement) {
                        lastSeenElement.textContent = device.last_seen_at && String(device.last_seen_at).trim() !== '' ? String(device.last_seen_at) : '-';
                    }
                });
            } catch (error) {
                // geçici ağ hatalarında sessizce devam
            }
        };

        refresh();
        setInterval(refresh, 10000);
    })();
</script>
