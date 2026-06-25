<?php
$adminActive = 'settings';
$smtpEnabled = ((string) ($settings['smtp_enabled'] ?? (config('app.smtp_enabled', false) ? '1' : '0'))) === '1';
$smtpHost = (string) ($settings['smtp_host'] ?? config('app.smtp_host', ''));
$smtpPort = (string) ($settings['smtp_port'] ?? (string) config('app.smtp_port', 587));
$smtpUsername = (string) ($settings['smtp_username'] ?? config('app.smtp_username', ''));
$smtpEncryption = (string) ($settings['smtp_encryption'] ?? config('app.smtp_encryption', 'tls'));
$smtpFromEmail = (string) ($settings['smtp_from_email'] ?? config('app.smtp_from_email', config('app.mail_from')));
$smtpFromName = (string) ($settings['smtp_from_name'] ?? config('app.smtp_from_name', config('app.mail_from_name')));
$contactAddress = (string) ($settings['contact_address'] ?? '');
$whatsappNumber = (string) ($settings['whatsapp_number'] ?? ($settings['contact_phone'] ?? ''));
?>
<section class="card rounded-[2rem] p-6">
    <div class="mb-4">
        <h1 class="text-2xl font-extrabold">Platform ve SMTP Ayarlari</h1>
        <p class="mt-2 text-sm text-slate-500">Genel sistem ayarlari ve e-posta gonderim konfigrasyonu bu sayfadadir.</p>
    </div>
    <?php require base_path('app/Views/admin/partials/tabs.php'); ?>

    <form method="post" action="<?= e(route_url('/admin/settings')) ?>" class="mt-5 grid gap-6">
        <input type="hidden" name="_token" value="<?= e((string) $csrf) ?>">

        <div class="grid gap-4">
            <div class="text-sm font-bold uppercase tracking-[0.2em] text-slate-500">Genel Ayarlar</div>
            <input name="site_name" value="<?= e((string) ($settings['site_name'] ?? config('app.name'))) ?>" placeholder="Site adi" class="rounded-2xl border border-slate-200 px-4 py-3 outline-none focus:border-teal-500">
            <input name="contact_email" value="<?= e((string) ($settings['contact_email'] ?? '')) ?>" placeholder="Iletisim e-posta" class="rounded-2xl border border-slate-200 px-4 py-3 outline-none focus:border-teal-500">
            <input name="contact_phone" value="<?= e((string) ($settings['contact_phone'] ?? '')) ?>" placeholder="Iletisim telefon" class="rounded-2xl border border-slate-200 px-4 py-3 outline-none focus:border-teal-500">
            <textarea name="contact_address" rows="2" placeholder="Iletisim adresi" class="rounded-2xl border border-slate-200 px-4 py-3 outline-none focus:border-teal-500"><?= e($contactAddress) ?></textarea>
            <input name="whatsapp_number" value="<?= e($whatsappNumber) ?>" placeholder="Havale/EFT WhatsApp (or: +90 555 123 45 67)" class="rounded-2xl border border-slate-200 px-4 py-3 outline-none focus:border-teal-500">
            <input name="api_rate_limit" value="<?= e((string) ($settings['api_rate_limit'] ?? config('app.rate_limit_per_minute'))) ?>" placeholder="API rate limit" class="rounded-2xl border border-slate-200 px-4 py-3 outline-none focus:border-teal-500">
            <input name="notification_channel" value="<?= e((string) ($settings['notification_channel'] ?? 'polling')) ?>" placeholder="Bildirim kanali" class="rounded-2xl border border-slate-200 px-4 py-3 outline-none focus:border-teal-500">
        </div>

        <div class="rounded-3xl border border-slate-100 bg-slate-50 p-4">
            <div class="mb-4 text-sm font-bold uppercase tracking-[0.2em] text-slate-500">SMTP Ayarlari</div>
            <label class="mb-4 flex items-center gap-3 text-sm font-semibold text-slate-700">
                <input type="checkbox" name="smtp_enabled" value="1" <?= $smtpEnabled ? 'checked' : '' ?> class="h-4 w-4 rounded border-slate-300 text-teal-700 focus:ring-teal-500">
                SMTP ile gonderimi aktif et
            </label>

            <div class="grid gap-4 md:grid-cols-2">
                <input name="smtp_host" value="<?= e($smtpHost) ?>" placeholder="SMTP host (or: mail.domain.com)" class="rounded-2xl border border-slate-200 bg-white px-4 py-3 outline-none focus:border-teal-500">
                <input name="smtp_port" type="number" min="1" max="65535" value="<?= e($smtpPort) ?>" placeholder="SMTP port" class="rounded-2xl border border-slate-200 bg-white px-4 py-3 outline-none focus:border-teal-500">
                <input name="smtp_username" value="<?= e($smtpUsername) ?>" placeholder="SMTP kullanici adi" class="rounded-2xl border border-slate-200 bg-white px-4 py-3 outline-none focus:border-teal-500">
                <input name="smtp_password" type="password" value="" placeholder="SMTP sifre (degistirmek icin doldurun)" class="rounded-2xl border border-slate-200 bg-white px-4 py-3 outline-none focus:border-teal-500">
                <select name="smtp_encryption" class="rounded-2xl border border-slate-200 bg-white px-4 py-3 outline-none focus:border-teal-500">
                    <option value="none" <?= $smtpEncryption === 'none' ? 'selected' : '' ?>>Sifreleme yok</option>
                    <option value="tls" <?= $smtpEncryption === 'tls' ? 'selected' : '' ?>>TLS / STARTTLS</option>
                    <option value="ssl" <?= $smtpEncryption === 'ssl' ? 'selected' : '' ?>>SSL</option>
                </select>
                <input name="smtp_from_email" value="<?= e($smtpFromEmail) ?>" placeholder="Gonderen e-posta" class="rounded-2xl border border-slate-200 bg-white px-4 py-3 outline-none focus:border-teal-500">
                <input name="smtp_from_name" value="<?= e($smtpFromName) ?>" placeholder="Gonderen adi" class="rounded-2xl border border-slate-200 bg-white px-4 py-3 outline-none focus:border-teal-500 md:col-span-2">
            </div>
        </div>

        <button class="rounded-2xl bg-slate-950 px-4 py-3 text-sm font-bold text-white">Ayarlari Kaydet</button>
    </form>
</section>
