<?php
$moduleTabs = [
    ['label' => 'Profil Bilgileri', 'href' => route_url('/profile'), 'active' => false],
    ['label' => 'Şifre Değiştir', 'href' => route_url('/profile/password'), 'active' => true],
];
?>
<section class="card rounded-[2rem] p-6">
    <div class="mb-4">
        <h1 class="text-2xl font-extrabold">Şifre Değiştir</h1>
        <p class="mt-2 text-sm text-slate-500">Güvenliğiniz için mevcut şifrenizi doğrulayıp yeni şifre belirleyin.</p>
    </div>
    <?php require base_path('app/Views/partials/module-tabs.php'); ?>
    <div class="grid gap-6 xl:grid-cols-[0.9fr_1.1fr]">
        <div class="rounded-3xl border border-slate-100 p-5">
            <form method="post" action="<?= e(route_url('/profile/password')) ?>" class="space-y-4">
                <input type="hidden" name="_token" value="<?= e((string) $csrf) ?>">
                <div>
                    <label class="mb-2 block text-sm font-semibold text-slate-700">Mevcut Şifre</label>
                    <input name="current_password" type="password" class="w-full rounded-2xl border border-slate-200 px-4 py-3 outline-none focus:border-teal-500">
                </div>
                <div>
                    <label class="mb-2 block text-sm font-semibold text-slate-700">Yeni Şifre</label>
                    <input name="password" type="password" class="w-full rounded-2xl border border-slate-200 px-4 py-3 outline-none focus:border-teal-500">
                </div>
                <div>
                    <label class="mb-2 block text-sm font-semibold text-slate-700">Yeni Şifre Tekrarı</label>
                    <input name="password_confirmation" type="password" class="w-full rounded-2xl border border-slate-200 px-4 py-3 outline-none focus:border-teal-500">
                </div>
                <button class="w-full rounded-2xl bg-slate-950 px-4 py-3 text-sm font-bold text-white">Şifreyi Güncelle</button>
            </form>
        </div>
        <div class="rounded-3xl border border-slate-100 p-5">
            <div class="text-lg font-extrabold">Şifre Kuralları</div>
            <div class="mt-4 space-y-3 text-sm text-slate-600">
                <div>Yeni şifre en az 6 karakter olmalıdır.</div>
                <div>Mevcut şifre ile aynı şifre tekrar kullanılamaz.</div>
                <div>Değişiklik yapıldıktan sonra mevcut oturumunuz açık kalır.</div>
            </div>
        </div>
    </div>
</section>
