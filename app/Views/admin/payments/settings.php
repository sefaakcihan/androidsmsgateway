<?php
$adminActive = 'payment-settings';
$settingOrDefault = static function (array $all, string $key, string $default = ''): string {
    if (array_key_exists($key, $all)) {
        $value = (string) $all[$key];
        if (trim($value) !== '') {
            return $value;
        }
    }

    return $default;
};

$paytrEnabled = $settingOrDefault($settings, 'paytr_enabled', config('app.paytr_enabled', false) ? '1' : '0') === '1';
$paytrMerchantId = $settingOrDefault($settings, 'paytr_merchant_id', (string) config('app.paytr_merchant_id', ''));
$paytrMerchantKeyRaw = $settingOrDefault($settings, 'paytr_merchant_key', (string) config('app.paytr_merchant_key', ''));
$paytrMerchantSaltRaw = $settingOrDefault($settings, 'paytr_merchant_salt', (string) config('app.paytr_merchant_salt', ''));
$paytrTestMode = $settingOrDefault($settings, 'paytr_test_mode', config('app.paytr_test_mode', false) ? '1' : '0') === '1';
$paytrDebugOn = $settingOrDefault($settings, 'paytr_debug_on', config('app.paytr_debug_on', false) ? '1' : '0') === '1';
$paytrNoInstallment = $settingOrDefault($settings, 'paytr_no_installment', '0') === '1';
$paytrMaxInstallment = $settingOrDefault($settings, 'paytr_max_installment', '0');
$paytrTimeoutLimit = $settingOrDefault($settings, 'paytr_timeout_limit', '30');
$callbackUrl = route_url('/payment/paytr/callback');
$successUrl = route_url('/billing/success');
$failUrl = route_url('/billing/fail');
$hasMerchantId = trim($paytrMerchantId) !== '';
$hasMerchantKey = trim($paytrMerchantKeyRaw) !== '';
$hasMerchantSalt = trim($paytrMerchantSaltRaw) !== '';
$maskSecret = static function (string $value): string {
    $trimmed = trim($value);
    if ($trimmed === '') {
        return 'Kayıtlı değil';
    }

    $length = mb_strlen($trimmed);
    if ($length <= 4) {
        return str_repeat('•', $length);
    }

    return str_repeat('•', $length - 4) . mb_substr($trimmed, -4);
};
?>
<section class="card rounded-[2rem] p-6">
    <div class="mb-4">
        <h1 class="text-2xl font-extrabold">PayTR Ayarları</h1>
        <p class="mt-2 text-sm text-slate-500">Online ödeme altyapısını aktif etmek ve callback URL'lerini yönetmek için bu sayfayı kullanın.</p>
    </div>
    <?php require base_path('app/Views/admin/partials/tabs.php'); ?>

    <div class="mt-5 rounded-3xl border border-slate-100 bg-slate-50 p-4 text-sm text-slate-700">
        <div class="font-bold text-slate-900">PayTR Paneline Gireceğiniz URL'ler</div>
        <div class="mt-3 space-y-2">
            <div><span class="font-semibold">Bildirim (Callback) URL:</span> <span class="font-mono"><?= e($callbackUrl) ?></span></div>
            <div><span class="font-semibold">Başarılı Dönüş URL:</span> <span class="font-mono"><?= e($successUrl) ?></span></div>
            <div><span class="font-semibold">Başarısız Dönüş URL:</span> <span class="font-mono"><?= e($failUrl) ?></span></div>
        </div>
    </div>

    <div class="mt-4 rounded-3xl border border-blue-200 bg-blue-50 p-4 text-sm text-blue-900">
        <div class="font-bold">PayTR zorunlu iletişim bilgisi</div>
        <div class="mt-2">
            Site genelinde görünen telefon ve adres bilgisi için
            <a href="<?= e(route_url('/admin/settings')) ?>" class="font-semibold underline">Yönetim → Ayarlar</a>
            ekranındaki <span class="font-semibold">İletişim telefon</span> ve <span class="font-semibold">İletişim adresi</span> alanlarını doldurun.
        </div>
    </div>

    <div class="mt-5 grid gap-3 md:grid-cols-3">
        <div class="rounded-2xl border border-slate-200 bg-white p-4">
            <div class="text-xs font-semibold uppercase tracking-wide text-slate-500">Merchant ID</div>
            <div class="mt-2 text-sm font-bold text-slate-900"><?= $hasMerchantId ? e($paytrMerchantId) : 'Kayıtlı değil' ?></div>
        </div>
        <div class="rounded-2xl border border-slate-200 bg-white p-4">
            <div class="text-xs font-semibold uppercase tracking-wide text-slate-500">Merchant Key</div>
            <div class="mt-2 text-sm font-bold text-slate-900"><?= e($maskSecret($paytrMerchantKeyRaw)) ?></div>
        </div>
        <div class="rounded-2xl border border-slate-200 bg-white p-4">
            <div class="text-xs font-semibold uppercase tracking-wide text-slate-500">Merchant Salt</div>
            <div class="mt-2 text-sm font-bold text-slate-900"><?= e($maskSecret($paytrMerchantSaltRaw)) ?></div>
        </div>
    </div>

    <form method="post" action="<?= e(route_url('/admin/payments/settings')) ?>" class="mt-5 grid gap-6">
        <input type="hidden" name="_token" value="<?= e((string) $csrf) ?>">

        <div class="rounded-3xl border border-slate-100 bg-white p-4">
            <label class="mb-4 flex items-center gap-3 text-sm font-semibold text-slate-700">
                <input type="checkbox" name="paytr_enabled" value="1" <?= $paytrEnabled ? 'checked' : '' ?> class="h-4 w-4 rounded border-slate-300 text-teal-700 focus:ring-teal-500">
                PayTR online ödeme sistemini aktif et
            </label>

            <div class="grid gap-4 md:grid-cols-2">
                <input name="paytr_merchant_id" value="<?= e($paytrMerchantId) ?>" placeholder="Merchant ID" class="rounded-2xl border border-slate-200 bg-white px-4 py-3 outline-none focus:border-teal-500">
                <input
                    name="paytr_merchant_key"
                    type="password"
                    value=""
                    placeholder="<?= $hasMerchantKey ? 'Kayıtlı (değiştirmek için yeni değer girin)' : 'Merchant Key' ?>"
                    class="rounded-2xl border border-slate-200 bg-white px-4 py-3 outline-none focus:border-teal-500"
                >
                <input
                    name="paytr_merchant_salt"
                    type="password"
                    value=""
                    placeholder="<?= $hasMerchantSalt ? 'Kayıtlı (değiştirmek için yeni değer girin)' : 'Merchant Salt' ?>"
                    class="rounded-2xl border border-slate-200 bg-white px-4 py-3 outline-none focus:border-teal-500"
                >
                <input name="paytr_max_installment" type="number" min="0" max="12" value="<?= e($paytrMaxInstallment) ?>" placeholder="Maksimum taksit (0 = tek çekim)" class="rounded-2xl border border-slate-200 bg-white px-4 py-3 outline-none focus:border-teal-500">
                <input name="paytr_timeout_limit" type="number" min="5" max="60" value="<?= e($paytrTimeoutLimit) ?>" placeholder="Ödeme zaman aşımı (dk)" class="rounded-2xl border border-slate-200 bg-white px-4 py-3 outline-none focus:border-teal-500">

                <div class="rounded-2xl border border-slate-200 bg-slate-50 p-4">
                    <div class="space-y-3 text-sm">
                        <label class="flex items-center gap-2">
                            <input type="checkbox" name="paytr_test_mode" value="1" <?= $paytrTestMode ? 'checked' : '' ?> class="h-4 w-4 rounded border-slate-300 text-teal-700 focus:ring-teal-500">
                            Test modu
                        </label>
                        <label class="flex items-center gap-2">
                            <input type="checkbox" name="paytr_debug_on" value="1" <?= $paytrDebugOn ? 'checked' : '' ?> class="h-4 w-4 rounded border-slate-300 text-teal-700 focus:ring-teal-500">
                            Debug modu
                        </label>
                        <label class="flex items-center gap-2">
                            <input type="checkbox" name="paytr_no_installment" value="1" <?= $paytrNoInstallment ? 'checked' : '' ?> class="h-4 w-4 rounded border-slate-300 text-teal-700 focus:ring-teal-500">
                            Taksit kapalı
                        </label>
                    </div>
                </div>
            </div>
        </div>

        <div class="rounded-3xl border border-amber-200 bg-amber-50 p-4 text-sm text-amber-900">
            <div class="font-bold">Bilgilendirme</div>
            <ul class="mt-2 space-y-1">
                <li>Kurulum aşamasında test modu açık olmalıdır.</li>
                <li>Canlıya alırken test modunu kapatın.</li>
                <li>Merchant Key ve Salt güvenlik nedeniyle düz metin olarak tekrar gösterilmez.</li>
                <li>Boş bırakırsanız mevcut kayıt korunur.</li>
            </ul>
        </div>

        <button class="rounded-2xl bg-slate-950 px-4 py-3 text-sm font-bold text-white">PayTR Ayarlarını Kaydet</button>
    </form>
</section>
