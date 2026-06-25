<?php
$moduleTabs = [
    ['label' => 'Cihaz Listesi', 'href' => route_url('/devices'), 'active' => false],
    ['label' => 'Cihaz Ekle', 'href' => route_url('/devices/create'), 'active' => false],
    ['label' => 'Cihaz Yönet', 'href' => route_url('/devices/' . $device['id'] . '/edit'), 'active' => true],
];
$currentMode = ($device['status'] ?? '') === 'paused' ? 'paused' : 'active';
?>
<section class="card rounded-[2rem] p-6">
    <div class="mb-4">
        <h1 class="text-2xl font-extrabold">Cihaz Yönet</h1>
        <p class="mt-2 text-sm text-slate-500">Cihaz adını güncelleyebilir ve gönderim durumunu kontrol edebilirsiniz.</p>
    </div>
    <?php require base_path('app/Views/partials/module-tabs.php'); ?>
    <div class="grid gap-6 xl:grid-cols-[0.9fr_1.1fr]">
        <div class="rounded-3xl border border-slate-100 p-5">
            <form method="post" action="<?= e(route_url('/devices/' . $device['id'])) ?>" class="space-y-4">
                <input type="hidden" name="_token" value="<?= e((string) $csrf) ?>">
                <div>
                    <label class="mb-2 block text-sm font-semibold text-slate-700">Cihaz Adı</label>
                    <input name="device_name" value="<?= e((string) ($device['device_name'] ?? '')) ?>" class="w-full rounded-2xl border border-slate-200 px-4 py-3 outline-none focus:border-teal-500">
                </div>
                <div>
                    <label class="mb-2 block text-sm font-semibold text-slate-700">Telefon</label>
                    <input name="phone_number" value="<?= e((string) ($device['phone_number'] ?? '')) ?>" class="w-full rounded-2xl border border-slate-200 px-4 py-3 outline-none focus:border-teal-500">
                </div>
                <div>
                    <label class="mb-2 block text-sm font-semibold text-slate-700">Gönderim Modu</label>
                    <select name="mode" class="w-full rounded-2xl border border-slate-200 px-4 py-3 outline-none focus:border-teal-500">
                        <option value="active" <?= $currentMode === 'active' ? 'selected' : '' ?>>Aktif</option>
                        <option value="paused" <?= $currentMode === 'paused' ? 'selected' : '' ?>>Duraklat</option>
                    </select>
                </div>
                <button class="w-full rounded-2xl bg-slate-950 px-4 py-3 text-sm font-bold text-white">Değişiklikleri Kaydet</button>
            </form>
        </div>
        <div class="space-y-6">
            <div class="rounded-3xl border border-slate-100 p-5">
                <div class="text-lg font-extrabold">Cihaz Özeti</div>
                <div class="mt-4 space-y-3 text-sm text-slate-600">
                    <div>Kod: <span class="font-mono font-bold text-slate-900"><?= e((string) ($device['pairing_code'] ?? '-')) ?></span></div>
                    <div>Marka / Model: <span class="font-semibold text-slate-900"><?= e((string) ($device['brand'] ?? '-')) ?> / <?= e((string) ($device['model'] ?? '-')) ?></span></div>
                    <div>Android: <span class="font-semibold text-slate-900"><?= e((string) ($device['android_version'] ?? '-')) ?></span></div>
                    <div>Uygulama Sürümü: <span class="font-semibold text-slate-900"><?= e((string) ($device['app_version'] ?? '-')) ?></span></div>
                    <div>Son Görülme: <span class="font-semibold text-slate-900"><?= e((string) ($device['last_seen_at'] ?? '-')) ?></span></div>
                </div>
            </div>

            <div class="rounded-3xl border border-rose-100 p-5">
                <div class="text-lg font-extrabold text-rose-700">Cihazı Sil</div>
                <p class="mt-3 text-sm text-slate-600">Silinen cihazın tokenı iptal edilir. Cihaz uygulaması tekrar kayıt olmak zorunda kalır.</p>
                <form method="post" action="<?= e(route_url('/devices/' . $device['id'] . '/delete')) ?>" class="mt-4">
                    <input type="hidden" name="_token" value="<?= e((string) $csrf) ?>">
                    <button data-confirm="Bu cihazı kalıcı olarak silmek istiyor musunuz?" class="rounded-2xl border border-rose-200 px-4 py-3 text-sm font-bold text-rose-600">Cihazı Sil</button>
                </form>
            </div>
        </div>
    </div>
</section>
