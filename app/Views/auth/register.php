<div>
    <div class="mb-8">
        <div class="text-sm font-bold uppercase tracking-[0.25em] text-teal-700">Kayıt</div>
        <h2 class="mt-2 text-3xl font-extrabold text-slate-900">Yeni hesap oluştur</h2>
        <p class="mt-3 text-sm leading-6 text-slate-500">Kayıt sonrası e-posta doğrulaması ile hesabınızı aktifleştirin.</p>
    </div>

    <form method="post" action="<?= e(route_url('/register')) ?>" class="space-y-5">
        <input type="hidden" name="_token" value="<?= e((string) $csrf) ?>">
        <div>
            <label class="mb-2 block text-sm font-semibold text-slate-700">Ad Soyad</label>
            <input name="name" value="<?= e((string) old('name')) ?>" class="w-full rounded-2xl border border-slate-200 bg-white px-4 py-3 outline-none transition focus:border-teal-500">
        </div>
        <div>
            <label class="mb-2 block text-sm font-semibold text-slate-700">E-posta</label>
            <input name="email" type="email" value="<?= e((string) old('email')) ?>" class="w-full rounded-2xl border border-slate-200 bg-white px-4 py-3 outline-none transition focus:border-teal-500">
        </div>
        <div class="grid gap-5 sm:grid-cols-2">
            <div>
                <label class="mb-2 block text-sm font-semibold text-slate-700">Parola</label>
                <input name="password" type="password" class="w-full rounded-2xl border border-slate-200 bg-white px-4 py-3 outline-none transition focus:border-teal-500">
            </div>
            <div>
                <label class="mb-2 block text-sm font-semibold text-slate-700">Parola Tekrar</label>
                <input name="password_confirmation" type="password" class="w-full rounded-2xl border border-slate-200 bg-white px-4 py-3 outline-none transition focus:border-teal-500">
            </div>
        </div>

        <label class="flex items-start gap-3 rounded-2xl border border-slate-200 bg-slate-50 px-4 py-4 text-sm text-slate-700">
            <input type="checkbox" name="accept_terms" value="1" <?= old('accept_terms') ? 'checked' : '' ?> class="mt-1 h-4 w-4 rounded border-slate-300 text-teal-700 focus:ring-teal-500">
            <span>
                <a href="<?= e(route_url('/kullanici-sozlesmesi')) ?>" target="_blank" class="font-bold text-teal-700 underline">Kullanıcı Sözleşmesi</a>
                metnini okudum ve kabul ediyorum. Onay kaydım tarih, IP adresi ve tarayıcı bilgisi ile saklanır.
            </span>
        </label>

        <button class="w-full rounded-2xl bg-slate-950 px-4 py-3 text-sm font-bold text-white">Kayıt Ol</button>
    </form>

    <div class="mt-6 text-sm">
        <a href="<?= e(route_url('/login')) ?>" class="font-semibold text-teal-700">Zaten hesabım var</a>
    </div>
</div>
