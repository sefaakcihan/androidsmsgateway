<div>
    <div class="mb-8">
        <div class="text-sm font-bold uppercase tracking-[0.25em] text-teal-700">Parola</div>
        <h2 class="mt-2 text-3xl font-extrabold text-slate-900">Yeni parola belirleyin</h2>
    </div>

    <form method="post" action="<?= e(route_url('/reset-password')) ?>" class="space-y-5">
        <input type="hidden" name="_token" value="<?= e($csrf) ?>">
        <input type="hidden" name="token" value="<?= e($token) ?>">
        <div>
            <label class="mb-2 block text-sm font-semibold text-slate-700">Yeni Parola</label>
            <input name="password" type="password" class="w-full rounded-2xl border border-slate-200 bg-white px-4 py-3 outline-none transition focus:border-teal-500">
        </div>
        <div>
            <label class="mb-2 block text-sm font-semibold text-slate-700">Parola Tekrar</label>
            <input name="password_confirmation" type="password" class="w-full rounded-2xl border border-slate-200 bg-white px-4 py-3 outline-none transition focus:border-teal-500">
        </div>
        <button class="w-full rounded-2xl bg-slate-950 px-4 py-3 text-sm font-bold text-white">Parolayı Güncelle</button>
    </form>
</div>
