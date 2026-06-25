<div>
    <div class="mb-8">
        <div class="text-sm font-bold uppercase tracking-[0.25em] text-teal-700">Giriş</div>
        <h2 class="mt-2 text-3xl font-extrabold text-slate-900">Panel oturumu</h2>
        <p class="mt-3 text-sm leading-6 text-slate-500">Kullanıcı veya yönetici hesabınızla giriş yapın.</p>
    </div>

    <form method="post" action="<?= e(route_url('/login')) ?>" class="space-y-5">
        <input type="hidden" name="_token" value="<?= e($csrf) ?>">
        <div>
            <label class="mb-2 block text-sm font-semibold text-slate-700">E-posta</label>
            <input name="email" type="email" value="<?= e((string) old('email')) ?>" class="w-full rounded-2xl border border-slate-200 bg-white px-4 py-3 outline-none transition focus:border-teal-500">
        </div>
        <div>
            <label class="mb-2 block text-sm font-semibold text-slate-700">Parola</label>
            <input name="password" type="password" class="w-full rounded-2xl border border-slate-200 bg-white px-4 py-3 outline-none transition focus:border-teal-500">
        </div>
        <button class="w-full rounded-2xl bg-slate-950 px-4 py-3 text-sm font-bold text-white">Giriş Yap</button>
    </form>

    <div class="mt-6 flex flex-wrap items-center justify-between gap-3 text-sm">
        <a href="<?= e(route_url('/forgot-password')) ?>" class="font-semibold text-slate-600 hover:text-teal-700">Parolamı unuttum</a>
        <a href="<?= e(route_url('/register')) ?>" class="font-semibold text-teal-700">Yeni hesap oluştur</a>
    </div>
</div>
