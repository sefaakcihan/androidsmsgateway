<?php $adminActive = 'plans'; ?>
<section class="card rounded-[2rem] p-6">
    <div class="mb-4">
        <h1 class="text-2xl font-extrabold"><?= e((string) $pageTitle) ?></h1>
        <p class="mt-2 text-sm text-slate-500"><?= e((string) $pageDescription) ?></p>
    </div>
    <?php require base_path('app/Views/admin/partials/tabs.php'); ?>

    <form method="post" action="<?= e((string) $formAction) ?>" class="grid gap-4 md:grid-cols-2">
        <input type="hidden" name="_token" value="<?= e((string) $csrf) ?>">
        <input name="name" value="<?= e((string) ($plan['name'] ?? '')) ?>" placeholder="Paket adi" class="rounded-2xl border border-slate-200 px-4 py-3 outline-none focus:border-teal-500">
        <input name="price" type="number" step="0.01" min="0" value="<?= e((string) ($plan['price'] ?? '')) ?>" placeholder="Fiyat (TL)" class="rounded-2xl border border-slate-200 px-4 py-3 outline-none focus:border-teal-500">
        <input name="duration_days" type="number" min="1" value="<?= e((string) ($plan['duration_days'] ?? '')) ?>" placeholder="Sure (gun)" class="rounded-2xl border border-slate-200 px-4 py-3 outline-none focus:border-teal-500">
        <input name="daily_sms_limit" type="number" min="1" value="<?= e((string) ($plan['daily_sms_limit'] ?? '')) ?>" placeholder="Gunluk SMS limiti" class="rounded-2xl border border-slate-200 px-4 py-3 outline-none focus:border-teal-500">
        <input name="sms_per_minute_limit" type="number" min="1" max="600" value="<?= e((string) ($plan['sms_per_minute_limit'] ?? '30')) ?>" placeholder="Dakikadaki SMS limiti" class="rounded-2xl border border-slate-200 px-4 py-3 outline-none focus:border-teal-500">
        <input name="device_limit" type="number" min="1" max="500" value="<?= e((string) ($plan['device_limit'] ?? '1')) ?>" placeholder="Cihaz limiti" class="rounded-2xl border border-slate-200 px-4 py-3 outline-none focus:border-teal-500">
        <button class="rounded-2xl bg-slate-950 px-4 py-3 text-sm font-bold text-white md:col-span-2"><?= e((string) $submitLabel) ?></button>
    </form>
</section>
