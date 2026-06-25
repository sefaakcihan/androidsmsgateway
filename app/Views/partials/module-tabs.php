<?php if (!empty($moduleTabs ?? [])): ?>
    <div class="mb-6 flex flex-wrap gap-3">
        <?php foreach ($moduleTabs as $tab): ?>
            <a
                href="<?= e((string) $tab['href']) ?>"
                class="<?= !empty($tab['active']) ? 'bg-slate-900 text-white' : 'border border-slate-200 bg-white text-slate-700 hover:bg-slate-100' ?> rounded-2xl px-4 py-2.5 text-sm font-bold transition"
            >
                <?= e((string) $tab['label']) ?>
            </a>
        <?php endforeach; ?>
    </div>
<?php endif; ?>
