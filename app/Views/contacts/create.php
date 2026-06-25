<?php
$moduleTabs = [
    ['label' => 'Kişi Listesi', 'href' => route_url('/contacts'), 'active' => false],
    ['label' => 'Kişi Ekle', 'href' => route_url('/contacts/create'), 'active' => true],
];
?>
<section class="card rounded-[2rem] p-6">
    <div class="mb-4">
        <h1 class="text-2xl font-extrabold"><?= e((string) $pageTitle) ?></h1>
        <p class="mt-2 text-sm text-slate-500"><?= e((string) $pageDescription) ?></p>
    </div>
    <?php require base_path('app/Views/partials/module-tabs.php'); ?>
    <div class="grid gap-6 xl:grid-cols-[0.9fr_1.1fr]">
        <div class="rounded-3xl border border-slate-100 p-5">
            <?php require base_path('app/Views/contacts/_form.php'); ?>
        </div>
        <div class="rounded-3xl border border-slate-100 p-5">
            <div class="text-lg font-extrabold">Form Notları</div>
            <div class="mt-4 space-y-3 text-sm text-slate-600">
                <div>Telefon alanına ülke kodu ile birlikte numara girmeniz tavsiye edilir.</div>
                <div>Grup seçimi opsiyoneldir.</div>
                <div>Toplu veri yükleyecekseniz liste ekranındaki içe aktarma alanını kullanın.</div>
            </div>
        </div>
    </div>
</section>
