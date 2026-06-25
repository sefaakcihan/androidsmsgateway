<?php
$moduleTabs = [
    ['label' => 'Profil Bilgileri', 'href' => route_url('/profile'), 'active' => true],
    ['label' => 'Şifre Değiştir', 'href' => route_url('/profile/password'), 'active' => false],
];
?>
<section class="card rounded-[2rem] p-6">
    <div class="mb-4">
        <h1 class="text-2xl font-extrabold">Profil Bilgileri</h1>
        <p class="mt-2 text-sm text-slate-500">Ad soyad ve e-posta adresinizi bu ekrandan güncelleyebilirsiniz.</p>
    </div>
    <?php require base_path('app/Views/partials/module-tabs.php'); ?>
    <div class="grid gap-6 xl:grid-cols-[0.9fr_1.1fr]">
        <div class="rounded-3xl border border-slate-100 p-5">
            <form method="post" action="<?= e(route_url('/profile')) ?>" class="space-y-4">
                <input type="hidden" name="_token" value="<?= e((string) $csrf) ?>">
                <div>
                    <label class="mb-2 block text-sm font-semibold text-slate-700">Ad Soyad</label>
                    <input name="name" value="<?= e((string) old('name', (string) ($user['name'] ?? ''))) ?>" class="w-full rounded-2xl border border-slate-200 px-4 py-3 outline-none focus:border-teal-500">
                </div>
                <div>
                    <label class="mb-2 block text-sm font-semibold text-slate-700">E-posta</label>
                    <input name="email" type="email" value="<?= e((string) old('email', (string) ($user['email'] ?? ''))) ?>" class="w-full rounded-2xl border border-slate-200 px-4 py-3 outline-none focus:border-teal-500">
                </div>
                <button class="w-full rounded-2xl bg-slate-950 px-4 py-3 text-sm font-bold text-white">Profili Kaydet</button>
            </form>
        </div>
        <div class="rounded-3xl border border-slate-100 p-5">
            <div class="text-lg font-extrabold">Hesap Durumu</div>
            <div class="mt-4 space-y-3 text-sm text-slate-600">
                <div>Rol: <span class="font-semibold text-slate-900"><?= e((string) ($user['role'] ?? 'user')) ?></span></div>
                <div>Durum: <span class="font-semibold text-slate-900"><?= e((string) ($user['status'] ?? 'active')) ?></span></div>
                <div>E-posta doğrulama:
                    <span class="font-semibold text-slate-900">
                        <?= !empty($user['email_verified_at']) ? 'Doğrulandı' : 'Bekliyor' ?>
                    </span>
                </div>
                <div>Kayıt tarihi: <span class="font-semibold text-slate-900"><?= e((string) ($user['created_at'] ?? '-')) ?></span></div>
                <div>E-posta adresinizi değiştirirseniz yeni adres için tekrar doğrulama istenir.</div>
            </div>
        </div>
    </div>
</section>
