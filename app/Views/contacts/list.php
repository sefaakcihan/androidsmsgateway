<?php
$moduleTabs = [
    ['label' => 'Kişi Listesi', 'href' => route_url('/contacts'), 'active' => true],
    ['label' => 'Kişi Ekle', 'href' => route_url('/contacts/create'), 'active' => false],
];
?>
<section class="card rounded-[2rem] p-6">
    <div class="mb-4">
        <h1 class="text-2xl font-extrabold">Rehber Listesi</h1>
        <p class="mt-2 text-sm text-slate-500">Kişiler ve hızlı yönetim işlemleri ayrı liste ekranında.</p>
    </div>
    <?php require base_path('app/Views/partials/module-tabs.php'); ?>
    <div class="grid gap-6 xl:grid-cols-[1.15fr_0.85fr]">
        <div class="overflow-x-auto">
            <table class="min-w-full text-left text-sm">
                <thead class="text-slate-500">
                    <tr>
                        <th class="pb-3 pr-4">Ad Soyad</th>
                        <th class="pb-3 pr-4">Telefon</th>
                        <th class="pb-3 pr-4">Eklenme</th>
                        <th class="pb-3">İşlem</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    <?php foreach ($contacts as $contact): ?>
                        <tr>
                            <td class="py-3 pr-4"><?= e(trim(($contact['first_name'] ?? '') . ' ' . ($contact['last_name'] ?? ''))) ?></td>
                            <td class="py-3 pr-4"><?= e((string) $contact['phone_number']) ?></td>
                            <td class="py-3 pr-4"><?= e((string) $contact['created_at']) ?></td>
                            <td class="py-3">
                                <div class="flex flex-wrap gap-2">
                                    <a href="<?= e(route_url('/contacts/' . $contact['id'] . '/edit')) ?>" class="rounded-2xl border border-slate-200 px-3 py-2 text-xs font-bold text-slate-700">Düzenle</a>
                                    <form method="post" action="<?= e(route_url('/contacts/' . $contact['id'] . '/delete')) ?>">
                                        <input type="hidden" name="_token" value="<?= e((string) $csrf) ?>">
                                        <button data-confirm="Bu kişiyi silmek istiyor musunuz?" class="rounded-2xl border border-rose-200 px-3 py-2 text-xs font-bold text-rose-600">Sil</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>

        <div class="space-y-6">
            <div class="rounded-3xl border border-slate-100 p-5">
                <div class="text-lg font-extrabold">Gruplar</div>
                <div class="mt-4 space-y-3">
                    <?php foreach ($groups as $group): ?>
                        <div class="rounded-2xl bg-slate-50 px-4 py-3">
                            <div class="font-semibold"><?= e((string) $group['name']) ?></div>
                            <div class="text-sm text-slate-500"><?= e((string) $group['contact_count']) ?> kişi</div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>

            <div class="rounded-3xl border border-slate-100 p-5">
                <div class="text-lg font-extrabold">Grup Oluştur</div>
                <form method="post" action="<?= e(route_url('/contacts/groups')) ?>" class="mt-4 flex gap-3">
                    <input type="hidden" name="_token" value="<?= e((string) $csrf) ?>">
                    <input name="name" placeholder="Grup adı" class="flex-1 rounded-2xl border border-slate-200 px-4 py-3 outline-none focus:border-teal-500">
                    <button class="rounded-2xl bg-slate-950 px-5 py-3 text-sm font-bold text-white">Ekle</button>
                </form>
            </div>

            <div class="rounded-3xl border border-slate-100 p-5">
                <div class="flex items-center justify-between gap-3">
                    <div class="text-lg font-extrabold">Excel (XLSX) İçe Aktar</div>
                    <a href="<?= e(route_url('/contacts/template')) ?>" class="rounded-2xl border border-slate-200 px-4 py-2 text-xs font-bold text-slate-700">Boş Excel Şablonu İndir</a>
                </div>
                <p class="mt-3 text-sm text-slate-500">Şablonda desteklenen alanlar: <span class="font-mono">first_name,last_name,phone_number,group</span></p>
                <form method="post" action="<?= e(route_url('/contacts/import')) ?>" enctype="multipart/form-data" class="mt-4 space-y-4">
                    <input type="hidden" name="_token" value="<?= e((string) $csrf) ?>">
                    <input type="file" name="contacts_file" accept=".xlsx,application/vnd.openxmlformats-officedocument.spreadsheetml.sheet" class="w-full rounded-2xl border border-slate-200 px-4 py-3">
                    <select name="group_id" class="w-full rounded-2xl border border-slate-200 px-4 py-3 outline-none focus:border-teal-500">
                        <option value="0">İçe aktarılanları gruba bağla</option>
                        <?php foreach ($groups as $group): ?>
                            <option value="<?= e((string) $group['id']) ?>"><?= e((string) $group['name']) ?></option>
                        <?php endforeach; ?>
                    </select>
                    <button class="w-full rounded-2xl bg-slate-950 px-4 py-3 text-sm font-bold text-white">İçe Aktar</button>
                </form>
            </div>
        </div>
    </div>
</section>
