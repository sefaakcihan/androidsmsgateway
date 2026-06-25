<div>
    <div class="mb-8">
        <div class="text-sm font-bold uppercase tracking-[0.25em] text-teal-700">Parola</div>
        <h2 class="mt-2 text-3xl font-extrabold text-slate-900">Sıfırlama bağlantısı isteyin</h2>
        <p class="mt-3 text-sm leading-6 text-slate-500">Kayıtlı e-posta adresinize tek kullanımlık bir bağlantı gönderilir.</p>
    </div>

    <form method="post" action="<?= e(route_url('/forgot-password')) ?>" class="space-y-5">
        <input type="hidden" name="_token" value="<?= e($csrf) ?>">
        <div>
            <label class="mb-2 block text-sm font-semibold text-slate-700">E-posta</label>
            <input name="email" type="email" class="w-full rounded-2xl border border-slate-200 bg-white px-4 py-3 outline-none transition focus:border-teal-500">
        </div>
        <button class="w-full rounded-2xl bg-slate-950 px-4 py-3 text-sm font-bold text-white">Bağlantı Gönder</button>
    </form>
</div>
