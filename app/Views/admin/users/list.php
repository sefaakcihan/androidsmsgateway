<?php $adminActive = 'users'; ?>
<section class="card rounded-[2rem] p-6">
    <div class="mb-4">
        <h1 class="text-2xl font-extrabold">Kullanicilar</h1>
        <p class="mt-2 text-sm text-slate-500">Kullanici hesaplarini, paketlerini ve durumlarini bu sayfadan yonetin.</p>
    </div>
    <?php require base_path('app/Views/admin/partials/tabs.php'); ?>

    <div class="overflow-x-auto">
        <table class="min-w-full text-left text-sm">
            <thead class="text-slate-500">
                <tr>
                    <th class="pb-3 pr-4">Kullanici</th>
                    <th class="pb-3 pr-4">Rol</th>
                    <th class="pb-3 pr-4">Paket</th>
                    <th class="pb-3 pr-4">Abonelik Bitis</th>
                    <th class="pb-3 pr-4">Durum</th>
                    <th class="pb-3">Islem</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                <?php foreach ($users as $account): ?>
                    <tr>
                        <td class="py-3 pr-4">
                            <div class="font-semibold"><?= e((string) $account['name']) ?></div>
                            <div class="text-xs text-slate-500"><?= e((string) $account['email']) ?></div>
                        </td>
                        <td class="py-3 pr-4"><?= e((string) ($account['role'] ?? 'user')) ?></td>
                        <td class="py-3 pr-4"><?= e((string) ($account['plan_name'] ?? '-')) ?></td>
                        <td class="py-3 pr-4"><?= e((string) ($account['subscription_ends_at'] ?? '-')) ?></td>
                        <td class="py-3 pr-4">
                            <span class="badge <?= ($account['status'] ?? '') === 'active' ? 'badge-success' : 'badge-danger' ?>">
                                <?= e((string) ($account['status'] ?? 'active')) ?>
                            </span>
                        </td>
                        <td class="py-3">
                            <form method="post" action="<?= e(route_url('/admin/users/' . $account['id'] . '/status')) ?>">
                                <input type="hidden" name="_token" value="<?= e((string) $csrf) ?>">
                                <input type="hidden" name="status" value="<?= ($account['status'] ?? '') === 'active' ? 'suspended' : 'active' ?>">
                                <button class="rounded-2xl border border-slate-200 px-3 py-2 text-xs font-bold text-slate-700">
                                    <?= ($account['status'] ?? '') === 'active' ? 'Askıya Al' : 'Aktif Et' ?>
                                </button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</section>
