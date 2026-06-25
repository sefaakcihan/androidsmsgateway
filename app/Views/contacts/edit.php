<?php
$moduleTabs = [
    ['label' => 'Kişi Listesi', 'href' => route_url('/contacts'), 'active' => false],
    ['label' => 'Kişi Ekle', 'href' => route_url('/contacts/create'), 'active' => false],
    ['label' => 'Kişi Düzenle', 'href' => route_url('/contacts/' . $contact['id'] . '/edit'), 'active' => true],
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
            <div class="text-lg font-extrabold">Kayıt Bilgisi</div>
            <div class="mt-4 space-y-3 text-sm text-slate-600">
                <div>Oluşturulma: <?= e((string) ($contact['created_at'] ?? '-')) ?></div>
                <div>Son güncelleme: <?= e((string) ($contact['updated_at'] ?? '-')) ?></div>
                <div>Düzenleme sonrası kişi liste ekranına geri dönecektir.</div>
            </div>
        </div>
    </div>
</section>
