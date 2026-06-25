<section class="card rounded-[2rem] p-6">
    <div class="mb-4 flex flex-wrap items-center justify-between gap-3">
        <div>
            <h1 class="text-2xl font-extrabold">Güncel Android APK</h1>
            <p class="mt-2 text-sm text-slate-500">En son yayınlanan Android uygulamasını bu sayfadan indirebilirsiniz.</p>
        </div>
        <?php if ($apkInfo !== null): ?>
            <a href="<?= e(route_url('/apk/download')) ?>" class="rounded-2xl bg-slate-950 px-5 py-3 text-sm font-bold text-white">APK İndir</a>
        <?php endif; ?>
    </div>

    <?php if ($apkInfo === null): ?>
        <div class="rounded-3xl border border-slate-100 bg-slate-50 p-6 text-sm text-slate-600">
            Yönetici henüz indirilebilir bir APK yayınlamadı.
        </div>
    <?php else: ?>
        <div class="grid gap-6 xl:grid-cols-[0.95fr_1.05fr]">
            <div class="rounded-3xl border border-slate-100 p-5">
                <div class="text-lg font-extrabold">Sürüm Bilgisi</div>
                <div class="mt-4 space-y-3 text-sm text-slate-600">
                    <div>Sürüm: <span class="font-semibold text-slate-900"><?= e((string) ($apkInfo['version'] ?: '-')) ?></span></div>
                    <div>Dosya Adı: <span class="font-semibold text-slate-900"><?= e((string) $apkInfo['download_name']) ?></span></div>
                    <div>Boyut: <span class="font-semibold text-slate-900"><?= e(number_format(((int) $apkInfo['size']) / 1024 / 1024, 2)) ?> MB</span></div>
                    <div>Yayın Tarihi: <span class="font-semibold text-slate-900"><?= e((string) ($apkInfo['uploaded_at'] ?: '-')) ?></span></div>
                </div>
            </div>
            <div class="rounded-3xl border border-slate-100 p-5">
                <div class="text-lg font-extrabold">Sürüm Notları</div>
                <div class="mt-4 text-sm leading-6 text-slate-600">
                    <?= !empty($apkInfo['notes']) ? nl2br(e((string) $apkInfo['notes'])) : 'Bu sürüm için not girilmedi.' ?>
                </div>
            </div>
        </div>
    <?php endif; ?>
</section>
