<?php
$supportPhone = trim((string) (($supportContact['phone'] ?? '')));
$supportAddress = trim((string) (($supportContact['address'] ?? '')));
?>
<section class="card rounded-[2rem] p-6">
    <div class="mb-4">
        <h1 class="text-2xl font-extrabold">Güvenli Ödeme Ekranı</h1>
        <p class="mt-2 text-sm text-slate-500">
            Ödeme adımını tamamlamak için aşağıdaki PayTR ekranını kullanın. İşlem sonucu otomatik olarak hesabınıza yansıtılır.
        </p>
    </div>

    <div class="grid gap-4 md:grid-cols-3">
        <div class="rounded-2xl border border-slate-200 bg-slate-50 px-4 py-3">
            <div class="text-xs font-semibold uppercase tracking-wide text-slate-500">Paket</div>
            <div class="mt-1 text-base font-bold text-slate-900"><?= e((string) $transaction['plan_name']) ?></div>
        </div>
        <div class="rounded-2xl border border-slate-200 bg-slate-50 px-4 py-3">
            <div class="text-xs font-semibold uppercase tracking-wide text-slate-500">İşlem Tipi</div>
            <div class="mt-1 text-base font-bold text-slate-900"><?= e((string) $transaction['action_type']) ?></div>
        </div>
        <div class="rounded-2xl border border-slate-200 bg-slate-50 px-4 py-3">
            <div class="text-xs font-semibold uppercase tracking-wide text-slate-500">Tutar</div>
            <div class="mt-1 text-base font-bold text-slate-900"><?= e(number_format((float) $transaction['amount'], 2)) ?> TL</div>
        </div>
    </div>

    <div class="mt-6 overflow-hidden rounded-3xl border border-slate-200">
        <iframe
            src="https://www.paytr.com/odeme/guvenli/<?= e((string) $checkoutToken) ?>"
            id="paytriframe"
            frameborder="0"
            scrolling="no"
            style="width: 100%; min-height: 720px;"
            title="PayTR Ödeme"
        ></iframe>
    </div>
    <script src="https://www.paytr.com/js/iframeResizer.min.js"></script>
    <script>
        if (typeof iFrameResize === 'function') {
            iFrameResize({}, '#paytriframe');
        }
    </script>

    <div class="mt-4 rounded-2xl border border-blue-200 bg-blue-50 px-4 py-3 text-sm text-blue-900">
        Ödeme tamamlandığında otomatik olarak abonelik sayfasına yönlendirilirsiniz. İşlem kodu:
        <span class="font-mono font-semibold"><?= e((string) $transaction['merchant_oid']) ?></span>
    </div>

    <?php if ($supportPhone !== '' || $supportAddress !== ''): ?>
        <div class="mt-4 rounded-2xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm text-slate-700">
            <?php if ($supportPhone !== ''): ?>
                <div><span class="font-semibold">Telefon:</span> <?= e($supportPhone) ?></div>
            <?php endif; ?>
            <?php if ($supportAddress !== ''): ?>
                <div class="mt-1"><span class="font-semibold">Adres:</span> <?= e($supportAddress) ?></div>
            <?php endif; ?>
        </div>
    <?php endif; ?>

    <div class="mt-4">
        <a href="<?= e(route_url('/billing')) ?>" class="rounded-2xl border border-slate-200 px-4 py-2 text-sm font-bold text-slate-700">
            Abonelik Sayfasına Dön
        </a>
    </div>
</section>
