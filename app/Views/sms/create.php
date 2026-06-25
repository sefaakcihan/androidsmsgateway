<?php
$moduleTabs = [
    ['label' => 'Gonderim Listesi', 'href' => route_url('/sms'), 'active' => false],
    ['label' => 'Yeni SMS', 'href' => route_url('/sms/create'), 'active' => true],
];
$totalContactsValue = (int) ($totalContacts ?? 0);
$onlineDevicesValue = (int) ($onlineDeviceCount ?? 0);
$planSpeedLimit = max(1, (int) (($subscription['sms_per_minute_limit'] ?? 30)));
?>
<section class="card rounded-[2rem] p-6">
    <div class="mb-4">
        <h1 class="text-2xl font-extrabold">Yeni SMS Gonder</h1>
        <p class="mt-2 text-sm text-slate-500">Gonderim hizi paketinize gore otomatik uygulanir.</p>
    </div>
    <?php require base_path('app/Views/partials/module-tabs.php'); ?>

    <div id="sms-total-contacts" data-total-contacts="<?= e((string) $totalContactsValue) ?>" data-plan-speed="<?= e((string) $planSpeedLimit) ?>" class="mt-6 grid gap-4 xl:grid-cols-3">
        <div class="rounded-2xl border border-slate-200 bg-slate-50 px-4 py-3">
            <div class="text-xs font-semibold uppercase tracking-wide text-slate-500">Toplam Rehber</div>
            <div class="mt-1 text-xl font-extrabold text-slate-900"><?= e((string) $totalContactsValue) ?> kisi</div>
        </div>
        <div class="rounded-2xl border border-slate-200 bg-slate-50 px-4 py-3">
            <div class="text-xs font-semibold uppercase tracking-wide text-slate-500">Aktif Cihaz</div>
            <div class="mt-1 text-xl font-extrabold text-slate-900"><?= e((string) $onlineDevicesValue) ?> cihaz</div>
        </div>
        <div class="rounded-2xl border border-slate-200 bg-slate-50 px-4 py-3">
            <div class="text-xs font-semibold uppercase tracking-wide text-slate-500">Paket Hiz Limiti</div>
            <div class="mt-1 text-xl font-extrabold text-slate-900"><?= e((string) $planSpeedLimit) ?> SMS/dk</div>
        </div>
    </div>

    <div class="mt-4 rounded-2xl border border-blue-200 bg-blue-50 p-4">
        <div class="text-sm font-bold text-blue-900">Musteri Bilgilendirmesi</div>
        <p class="mt-2 text-sm leading-6 text-blue-900">
            Gonderim hizi kullanici tarafindan degistirilemez. Sistem, aktif paketinizdeki
            <strong>dakikadaki SMS limitini</strong> otomatik uygular.
        </p>
        <p class="mt-2 text-sm leading-6 text-blue-900">
            Gercek teslim suresi operator yogunlugu, sinyal kalitesi, cihaz performansi ve hat limitlerine gore degisebilir.
        </p>
        <?php if ($onlineDevicesValue === 0): ?>
            <p class="mt-3 rounded-xl border border-amber-300 bg-amber-50 px-3 py-2 text-sm font-semibold text-amber-800">
                Uyari: Aktif cihaz gorunmuyor. Gonderimler kuyrukta bekleyebilir.
            </p>
        <?php endif; ?>
    </div>

    <div class="mt-4 rounded-2xl border border-slate-200 bg-white p-4">
        <div class="text-sm font-bold text-slate-900">Anlik Sure Tahmini</div>
        <div class="mt-3 grid gap-3 md:grid-cols-2 xl:grid-cols-5">
            <div class="rounded-xl border border-slate-200 bg-slate-50 px-3 py-2">
                <div class="text-xs font-semibold uppercase tracking-wide text-slate-500">Hedef</div>
                <div id="sms-estimate-recipients" class="mt-1 text-sm font-bold text-slate-900">-</div>
            </div>
            <div class="rounded-xl border border-slate-200 bg-slate-50 px-3 py-2">
                <div class="text-xs font-semibold uppercase tracking-wide text-slate-500">Paket Hizi</div>
                <div id="sms-estimate-speed" class="mt-1 text-sm font-bold text-slate-900">-</div>
            </div>
            <div class="rounded-xl border border-slate-200 bg-slate-50 px-3 py-2">
                <div class="text-xs font-semibold uppercase tracking-wide text-slate-500">Mesaj Araligi</div>
                <div id="sms-estimate-spacing" class="mt-1 text-sm font-bold text-slate-900">-</div>
            </div>
            <div class="rounded-xl border border-slate-200 bg-slate-50 px-3 py-2">
                <div class="text-xs font-semibold uppercase tracking-wide text-slate-500">Tahmini Tamamlanma</div>
                <div id="sms-estimate-duration" class="mt-1 text-sm font-bold text-slate-900">-</div>
            </div>
            <div class="rounded-xl border border-slate-200 bg-slate-50 px-3 py-2">
                <div class="text-xs font-semibold uppercase tracking-wide text-slate-500">Saatlik Kapasite</div>
                <div id="sms-estimate-hourly" class="mt-1 text-sm font-bold text-slate-900">-</div>
            </div>
        </div>
    </div>

    <form method="post" action="<?= e(route_url('/sms')) ?>" class="mt-6 grid gap-4 xl:grid-cols-2">
        <input type="hidden" name="_token" value="<?= e((string) $csrf) ?>">
        <div class="xl:col-span-2">
            <input name="title" placeholder="Kampanya adi" class="w-full rounded-2xl border border-slate-200 px-4 py-3 outline-none focus:border-teal-500">
        </div>
        <select id="audience_type" name="audience_type" class="rounded-2xl border border-slate-200 px-4 py-3 outline-none focus:border-teal-500">
            <option value="single">Tekli SMS</option>
            <option value="group">Gruba SMS</option>
            <option value="all">Tum rehbere SMS</option>
        </select>
        <select id="group_id" name="group_id" class="rounded-2xl border border-slate-200 px-4 py-3 outline-none focus:border-teal-500">
            <option value="0" data-contact-count="0">Grup secin</option>
            <?php foreach ($groups as $group): ?>
                <?php $groupContactCount = (int) ($group['contact_count'] ?? 0); ?>
                <option value="<?= e((string) $group['id']) ?>" data-contact-count="<?= e((string) $groupContactCount) ?>">
                    <?= e((string) $group['name']) ?> (<?= e((string) $groupContactCount) ?>)
                </option>
            <?php endforeach; ?>
        </select>
        <input name="first_name" placeholder="Tekli icin ad" class="rounded-2xl border border-slate-200 px-4 py-3 outline-none focus:border-teal-500">
        <input name="last_name" placeholder="Tekli icin soyad" class="rounded-2xl border border-slate-200 px-4 py-3 outline-none focus:border-teal-500">
        <div class="xl:col-span-2">
            <input id="phone_number" name="phone_number" placeholder="Tekli icin telefon" class="w-full rounded-2xl border border-slate-200 px-4 py-3 outline-none focus:border-teal-500">
        </div>
        <select name="preferred_device_id" class="rounded-2xl border border-slate-200 px-4 py-3 outline-none focus:border-teal-500">
            <option value="0">Otomatik cihaz secimi</option>
            <?php foreach ($devices as $device): ?>
                <option value="<?= e((string) $device['id']) ?>"><?= e((string) $device['device_name']) ?></option>
            <?php endforeach; ?>
        </select>
        <input type="datetime-local" name="scheduled_at" class="rounded-2xl border border-slate-200 px-4 py-3 outline-none focus:border-teal-500">
        <div class="xl:col-span-2 rounded-2xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm text-slate-700">
            Bu kampanya paketinizde tanimli <strong><?= e((string) $planSpeedLimit) ?> SMS/dk</strong> hizinda planlanacaktir.
        </div>
        <div class="xl:col-span-2">
            <textarea name="message" rows="7" placeholder="Mesaj icerigi. Degiskenler: {ad}, {soyad}" class="w-full rounded-2xl border border-slate-200 px-4 py-3 outline-none focus:border-teal-500"></textarea>
        </div>
        <div class="xl:col-span-2">
            <button class="w-full rounded-2xl bg-slate-950 px-4 py-3 text-sm font-bold text-white">Kuyruga Al</button>
        </div>
    </form>
</section>

<script>
(() => {
    const totalContactsWrap = document.getElementById('sms-total-contacts');
    const audienceField = document.getElementById('audience_type');
    const groupField = document.getElementById('group_id');
    const phoneField = document.getElementById('phone_number');
    const recipientsOutput = document.getElementById('sms-estimate-recipients');
    const speedOutput = document.getElementById('sms-estimate-speed');
    const spacingOutput = document.getElementById('sms-estimate-spacing');
    const durationOutput = document.getElementById('sms-estimate-duration');
    const hourlyOutput = document.getElementById('sms-estimate-hourly');

    if (!audienceField || !groupField || !recipientsOutput || !speedOutput || !spacingOutput || !durationOutput || !hourlyOutput) {
        return;
    }

    const totalContacts = Number(totalContactsWrap?.dataset.totalContacts || '0');
    const planSpeed = Math.min(600, Math.max(1, Number(totalContactsWrap?.dataset.planSpeed || '30')));

    const toInt = (value, fallback) => {
        const parsed = Number.parseInt(value, 10);
        return Number.isFinite(parsed) ? parsed : fallback;
    };

    const formatDuration = (totalSeconds) => {
        if (totalSeconds <= 0) {
            return 'Hemen';
        }

        const hours = Math.floor(totalSeconds / 3600);
        const minutes = Math.floor((totalSeconds % 3600) / 60);
        const seconds = totalSeconds % 60;
        const parts = [];

        if (hours > 0) {
            parts.push(`${hours} saat`);
        }
        if (minutes > 0) {
            parts.push(`${minutes} dk`);
        }
        if (seconds > 0 && hours === 0) {
            parts.push(`${seconds} sn`);
        }

        return parts.length > 0 ? parts.join(' ') : '1 dk';
    };

    const resolveRecipients = () => {
        if (audienceField.value === 'single') {
            return phoneField && phoneField.value.trim() !== '' ? 1 : 1;
        }

        if (audienceField.value === 'group') {
            const selectedOption = groupField.options[groupField.selectedIndex];
            return toInt(selectedOption?.dataset.contactCount || '0', 0);
        }

        return totalContacts;
    };

    const updateEstimate = () => {
        const speed = planSpeed;
        const recipients = resolveRecipients();
        const spacingSeconds = Math.max(1, Math.ceil(60 / speed));
        const durationSeconds = recipients > 0 ? Math.ceil((recipients / speed) * 60) : 0;
        const hourlyCapacity = speed * 60;

        recipientsOutput.textContent = recipients > 0 ? `${recipients} kisi` : 'Hedef secimi bekleniyor';
        speedOutput.textContent = `${speed} SMS/dk`;
        spacingOutput.textContent = `${spacingSeconds} sn`;
        durationOutput.textContent = recipients > 0 ? formatDuration(durationSeconds) : '-';
        hourlyOutput.textContent = `${hourlyCapacity} SMS/saat`;
    };

    [audienceField, groupField, phoneField].forEach((field) => {
        if (!field) {
            return;
        }
        field.addEventListener('input', updateEstimate);
        field.addEventListener('change', updateEstimate);
    });

    updateEstimate();
})();
</script>
