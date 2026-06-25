<?php $adminActive = 'apk'; ?>
<section class="card rounded-[2rem] p-6">
    <div class="mb-4 flex flex-wrap items-center justify-between gap-3">
        <div>
            <h1 class="text-2xl font-extrabold">APK Yonetimi</h1>
            <p class="mt-2 text-sm text-slate-500">Guncel Android uygulama paketini ayri ekrandan yayinlayin.</p>
        </div>
        <a href="<?= e(route_url('/apk')) ?>" class="rounded-2xl border border-slate-200 px-4 py-2.5 text-sm font-bold text-slate-700">Kullanici Indirme Sayfasi</a>
    </div>
    <?php require base_path('app/Views/admin/partials/tabs.php'); ?>

    <?php if ($apkInfo !== null): ?>
        <div class="mt-5 rounded-3xl border border-slate-100 bg-slate-50 p-4 text-sm text-slate-600">
            <div>Surum: <span class="font-semibold text-slate-900"><?= e((string) ($apkInfo['version'] ?: '-')) ?></span></div>
            <div class="mt-1">Dosya: <span class="font-semibold text-slate-900"><?= e((string) $apkInfo['download_name']) ?></span></div>
            <div class="mt-1">Boyut: <span class="font-semibold text-slate-900"><?= e(number_format(((int) $apkInfo['size']) / 1024 / 1024, 2)) ?> MB</span></div>
            <div class="mt-1">Yuklenme: <span class="font-semibold text-slate-900"><?= e((string) ($apkInfo['uploaded_at'] ?: '-')) ?></span></div>
            <?php if (!empty($apkInfo['notes'])): ?>
                <div class="mt-3 rounded-2xl bg-white px-4 py-3"><?= nl2br(e((string) $apkInfo['notes'])) ?></div>
            <?php endif; ?>
        </div>
    <?php else: ?>
        <div class="mt-5 rounded-2xl border border-amber-200 bg-amber-50 px-4 py-3 text-sm text-amber-700">
            Henuz yuklenmis APK bulunmuyor.
        </div>
    <?php endif; ?>

    <form method="post" action="<?= e(route_url('/admin/apk')) ?>" enctype="multipart/form-data" class="mt-5 grid gap-4">
        <input type="hidden" name="_token" value="<?= e((string) $csrf) ?>">
        <input name="apk_version" placeholder="APK surumu" class="rounded-2xl border border-slate-200 px-4 py-3 outline-none focus:border-teal-500">
        <textarea name="apk_notes" rows="4" placeholder="Surum notlari" class="rounded-2xl border border-slate-200 px-4 py-3 outline-none focus:border-teal-500"></textarea>
        <input type="file" name="apk_file" accept=".apk,application/vnd.android.package-archive" class="rounded-2xl border border-slate-200 px-4 py-3">
        <button class="rounded-2xl bg-slate-950 px-4 py-3 text-sm font-bold text-white">Guncel APK Yukle</button>
    </form>
</section>
