<form method="post" action="<?= e((string) $formAction) ?>" class="space-y-4">
    <input type="hidden" name="_token" value="<?= e((string) $csrf) ?>">
    <div class="grid gap-4 sm:grid-cols-2">
        <div>
            <label class="mb-2 block text-sm font-semibold text-slate-700">Ad</label>
            <input name="first_name" value="<?= e((string) ($contact['first_name'] ?? '')) ?>" class="w-full rounded-2xl border border-slate-200 px-4 py-3 outline-none focus:border-teal-500">
        </div>
        <div>
            <label class="mb-2 block text-sm font-semibold text-slate-700">Soyad</label>
            <input name="last_name" value="<?= e((string) ($contact['last_name'] ?? '')) ?>" class="w-full rounded-2xl border border-slate-200 px-4 py-3 outline-none focus:border-teal-500">
        </div>
    </div>
    <div>
        <label class="mb-2 block text-sm font-semibold text-slate-700">Telefon</label>
        <input name="phone_number" value="<?= e((string) ($contact['phone_number'] ?? '')) ?>" class="w-full rounded-2xl border border-slate-200 px-4 py-3 outline-none focus:border-teal-500">
    </div>
    <div>
        <label class="mb-2 block text-sm font-semibold text-slate-700">Grup</label>
        <select name="group_id" class="w-full rounded-2xl border border-slate-200 px-4 py-3 outline-none focus:border-teal-500">
            <option value="0">Grup seçin</option>
            <?php foreach ($groups as $group): ?>
                <option value="<?= e((string) $group['id']) ?>" <?= (int) $selectedGroupId === (int) $group['id'] ? 'selected' : '' ?>>
                    <?= e((string) $group['name']) ?>
                </option>
            <?php endforeach; ?>
        </select>
    </div>
    <button class="w-full rounded-2xl bg-slate-950 px-4 py-3 text-sm font-bold text-white"><?= e((string) $submitLabel) ?></button>
</form>
