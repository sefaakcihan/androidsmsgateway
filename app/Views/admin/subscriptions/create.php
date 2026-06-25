<?php $adminActive = 'subscription-create'; ?>
<section class="card rounded-[2rem] p-6">
    <div class="mb-4">
        <h1 class="text-2xl font-extrabold">Yeni Abonelik Ekle</h1>
        <p class="mt-2 text-sm text-slate-500">Kullaniciyi ve paketi secip yeni abonelik tanimlayin.</p>
    </div>
    <?php require base_path('app/Views/admin/partials/tabs.php'); ?>

    <form method="post" action="<?= e(route_url('/admin/subscriptions')) ?>" class="grid gap-4 md:grid-cols-2">
        <input type="hidden" name="_token" value="<?= e((string) $csrf) ?>">
        <div class="md:col-span-2">
            <label class="mb-2 block text-sm font-semibold text-slate-700">Kullanici</label>
            <select name="user_id" class="w-full rounded-2xl border border-slate-200 px-4 py-3 outline-none focus:border-teal-500">
                <option value="">Kullanici secin</option>
                <?php foreach ($users as $account): ?>
                    <option value="<?= e((string) $account['id']) ?>">
                        <?= e((string) $account['name']) ?> - <?= e((string) $account['email']) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="md:col-span-2">
            <label class="mb-2 block text-sm font-semibold text-slate-700">Paket</label>
            <select name="plan_id" class="w-full rounded-2xl border border-slate-200 px-4 py-3 outline-none focus:border-teal-500">
                <option value="">Paket secin</option>
                <?php foreach ($plans as $plan): ?>
                    <option value="<?= e((string) $plan['id']) ?>">
                        <?= e((string) $plan['name']) ?> -
                        <?= e(number_format((float) $plan['price'], 2)) ?> TL /
                        <?= e((string) $plan['duration_days']) ?> gun /
                        <?= e((string) $plan['daily_sms_limit']) ?> gunluk SMS /
                        <?= e((string) ($plan['sms_per_minute_limit'] ?? '0')) ?> SMS/dk /
                        <?= e((string) ($plan['device_limit'] ?? '0')) ?> cihaz
                    </option>
                <?php endforeach; ?>
            </select>
        </div>

        <button class="rounded-2xl bg-slate-950 px-4 py-3 text-sm font-bold text-white md:col-span-2">Abonelik Tanimla</button>
    </form>
</section>
