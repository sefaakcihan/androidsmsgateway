<?php
$apiBase = (string) $apiBaseUrl;
?>
<section class="grid gap-6 2xl:grid-cols-[360px_minmax(0,1fr)]">
    <div class="space-y-6">
        <div class="card rounded-[2rem] p-6">
            <h1 class="text-2xl font-extrabold">API Anahtarları</h1>
            <p class="mt-2 text-sm leading-6 text-slate-500">
                Kendi siteniz, CRM yazılımınız veya özel entegrasyonunuz için Bearer token üretin.
            </p>

            <?php if (!empty($newApiToken)): ?>
                <div class="mt-5 rounded-2xl border border-emerald-200 bg-emerald-50 p-4">
                    <div class="text-sm font-bold text-emerald-700">Yeni API anahtarı</div>
                    <div class="mt-2 break-all rounded-xl bg-white px-3 py-3 font-mono text-sm text-slate-800">
                        <?= e((string) $newApiToken) ?>
                    </div>
                    <p class="mt-2 text-xs text-emerald-700">Bu değeri şimdi kopyalayın. Tam hali daha sonra tekrar gösterilmez.</p>
                </div>
            <?php endif; ?>

            <form method="post" action="<?= e(route_url('/api-docs/tokens')) ?>" class="mt-6 space-y-4">
                <input type="hidden" name="_token" value="<?= e((string) $csrf) ?>">
                <div>
                    <label class="mb-2 block text-sm font-semibold text-slate-700">Anahtar adı</label>
                    <input name="name" value="Web Entegrasyonu" class="w-full rounded-2xl border border-slate-200 px-4 py-3 outline-none focus:border-teal-500">
                </div>
                <div>
                    <label class="mb-2 block text-sm font-semibold text-slate-700">Geçerlilik</label>
                    <select name="expires_in_days" class="w-full rounded-2xl border border-slate-200 px-4 py-3 outline-none focus:border-teal-500">
                        <option value="30">30 gün</option>
                        <option value="90">90 gün</option>
                        <option value="365" selected>365 gün</option>
                        <option value="0">Süresiz</option>
                    </select>
                </div>
                <button class="w-full rounded-2xl bg-slate-950 px-4 py-3 text-sm font-bold text-white">Yeni API Anahtarı Oluştur</button>
            </form>
        </div>

        <div class="card rounded-[2rem] p-6">
            <div class="flex items-center justify-between gap-3">
                <h2 class="text-xl font-extrabold">Mevcut Anahtarlar</h2>
                <span class="badge badge-info"><?= e((string) count($apiTokens)) ?> anahtar</span>
            </div>
            <div class="mt-5 space-y-3">
                <?php foreach ($apiTokens as $token): ?>
                    <div class="rounded-2xl border border-slate-100 p-4">
                        <div class="flex items-start justify-between gap-3">
                            <div>
                                <div class="font-semibold"><?= e((string) $token['name']) ?></div>
                                <div class="mt-1 text-xs text-slate-500">
                                    Oluşturma: <?= e((string) $token['created_at']) ?><br>
                                    Son kullanım: <?= e((string) ($token['last_used_at'] ?: '-')) ?><br>
                                    Bitiş: <?= e((string) ($token['expires_at'] ?: 'Süresiz')) ?>
                                </div>
                            </div>
                            <form method="post" action="<?= e(route_url('/api-docs/tokens/' . $token['id'] . '/revoke')) ?>">
                                <input type="hidden" name="_token" value="<?= e((string) $csrf) ?>">
                                <button data-confirm="Bu API anahtarını iptal etmek istiyor musunuz?" class="rounded-2xl border border-rose-200 px-4 py-2 text-sm font-bold text-rose-600">
                                    İptal Et
                                </button>
                            </form>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>

        <div class="card rounded-[2rem] p-6">
            <h2 class="text-xl font-extrabold">Hesap Özeti</h2>
            <div class="mt-4 space-y-3 text-sm">
                <div class="flex items-center justify-between"><span class="text-slate-500">API Base URL</span><span class="font-mono font-bold"><?= e($apiBase) ?></span></div>
                <div class="flex items-center justify-between"><span class="text-slate-500">Kalan Kota</span><span class="font-bold"><?= e((string) $stats['quota_remaining']) ?></span></div>
                <div class="flex items-center justify-between"><span class="text-slate-500">Bugün Gönderilen</span><span class="font-bold"><?= e((string) $stats['sent_today']) ?></span></div>
                <div class="flex items-center justify-between"><span class="text-slate-500">Aktif Paket</span><span class="font-bold"><?= e((string) ($stats['subscription']['plan_name'] ?? '-')) ?></span></div>
            </div>
        </div>

        <div class="card rounded-[2rem] p-6">
            <h2 class="text-xl font-extrabold">Hızlı Başlangıç</h2>
            <ol class="mt-4 space-y-3 text-sm text-slate-600">
                <li>1. Panelden yeni bir API anahtarı üretin.</li>
                <li>2. İsteklerde `Authorization: Bearer TOKEN` başlığını gönderin.</li>
                <li>3. Önce grup ve rehber verilerinizi oluşturun.</li>
                <li>4. Ardından SMS görevlerini kuyruğa alın.</li>
                <li>5. Sonuçları `/user/sms/history` ile çekin.</li>
            </ol>
        </div>
    </div>

    <div class="space-y-6">
        <div class="card rounded-[2rem] p-6">
            <h2 class="text-2xl font-extrabold">Entegrasyon Dokümantasyonu</h2>
            <p class="mt-2 max-w-4xl text-sm leading-6 text-slate-500">
                Tüm istekler JSON olarak çalışır. Kullanıcı entegrasyonlarında Bearer token kullanılır. Android uygulama ise cihaz tokenı ile cihaz endpointlerine bağlanır.
                Aşağıda kullanıcı tarafı ve Android tarafı için örnek istekler, cevap yapıları ve senaryolar yer alır.
            </p>

            <div class="mt-6 grid gap-6 xl:grid-cols-2">
                <div class="rounded-3xl border border-slate-100 p-5">
                    <div class="text-lg font-extrabold">Genel Kurallar</div>
                    <div class="mt-4 space-y-3 text-sm text-slate-600">
                        <div>Yetkilendirme: <span class="font-mono text-slate-900">Authorization: Bearer YOUR_TOKEN</span></div>
                        <div>İçerik tipi: <span class="font-mono text-slate-900">Content-Type: application/json</span></div>
                        <div>Kabul başlığı: <span class="font-mono text-slate-900">Accept: application/json</span></div>
                        <div>Tarih alanları: <span class="font-mono text-slate-900">Y-m-d H:i:s</span> formatındadır.</div>
                        <div>Rate limit: panel ayarindaki dakika basi limit uygulanir.</div>
                        <div>SMS hizi: kullanici tarafindan degistirilemez, aktif paketin SMS/dk limitinden otomatik uygulanir.</div>
                    </div>
                </div>

                <div class="rounded-3xl border border-slate-100 p-5">
                    <div class="text-lg font-extrabold">Standart Cevap Yapısı</div>
                    <pre class="mt-4 overflow-x-auto rounded-2xl bg-slate-950 p-4 text-xs text-slate-100"><code>{
  "success": true,
  "data": {}
}</code></pre>
                    <pre class="mt-4 overflow-x-auto rounded-2xl bg-slate-950 p-4 text-xs text-slate-100"><code>{
  "success": false,
  "message": "Hata açıklaması"
}</code></pre>
                </div>
            </div>
        </div>

        <div class="card rounded-[2rem] p-6">
            <h3 class="text-xl font-extrabold">Endpoint Özeti</h3>
            <div class="mt-4 overflow-x-auto">
                <table class="min-w-full text-left text-sm">
                    <thead class="text-slate-500">
                        <tr>
                            <th class="pb-3 pr-4">Metod</th>
                            <th class="pb-3 pr-4">Endpoint</th>
                            <th class="pb-3">Açıklama</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        <tr><td class="py-3 pr-4 font-bold">POST</td><td class="py-3 pr-4 font-mono"><?= e($apiBase) ?>/auth/login</td><td class="py-3">Kullanıcı token alma</td></tr>
                        <tr><td class="py-3 pr-4 font-bold">GET</td><td class="py-3 pr-4 font-mono"><?= e($apiBase) ?>/me</td><td class="py-3">Kullanıcı ve kota bilgisi</td></tr>
                        <tr><td class="py-3 pr-4 font-bold">GET</td><td class="py-3 pr-4 font-mono"><?= e($apiBase) ?>/user/devices</td><td class="py-3">Bağlı cihaz listesi</td></tr>
                        <tr><td class="py-3 pr-4 font-bold">GET</td><td class="py-3 pr-4 font-mono"><?= e($apiBase) ?>/user/groups</td><td class="py-3">Grup listesi</td></tr>
                        <tr><td class="py-3 pr-4 font-bold">POST</td><td class="py-3 pr-4 font-mono"><?= e($apiBase) ?>/user/groups</td><td class="py-3">Yeni grup oluşturma</td></tr>
                        <tr><td class="py-3 pr-4 font-bold">GET</td><td class="py-3 pr-4 font-mono"><?= e($apiBase) ?>/user/contacts</td><td class="py-3">Rehber listesi</td></tr>
                        <tr><td class="py-3 pr-4 font-bold">POST</td><td class="py-3 pr-4 font-mono"><?= e($apiBase) ?>/user/contacts</td><td class="py-3">Kişi ekleme</td></tr>
                        <tr><td class="py-3 pr-4 font-bold">POST</td><td class="py-3 pr-4 font-mono"><?= e($apiBase) ?>/user/sms/send</td><td class="py-3">SMS kuyruğa alma</td></tr>
                        <tr><td class="py-3 pr-4 font-bold">GET</td><td class="py-3 pr-4 font-mono"><?= e($apiBase) ?>/user/sms/history</td><td class="py-3">Gönderim raporları</td></tr>
                        <tr><td class="py-3 pr-4 font-bold">POST</td><td class="py-3 pr-4 font-mono"><?= e($apiBase) ?>/devices/register</td><td class="py-3">Android cihaz kaydı</td></tr>
                        <tr><td class="py-3 pr-4 font-bold">POST</td><td class="py-3 pr-4 font-mono"><?= e($apiBase) ?>/devices/heartbeat</td><td class="py-3">Cihaz durum bildirimi</td></tr>
                        <tr><td class="py-3 pr-4 font-bold">GET</td><td class="py-3 pr-4 font-mono"><?= e($apiBase) ?>/devices/tasks</td><td class="py-3">Cihaza görev çekme</td></tr>
                        <tr><td class="py-3 pr-4 font-bold">POST</td><td class="py-3 pr-4 font-mono"><?= e($apiBase) ?>/devices/tasks/{id}/result</td><td class="py-3">Gönderim sonucunu bildirme</td></tr>
                    </tbody>
                </table>
            </div>
        </div>

        <div class="card rounded-[2rem] p-6">
            <h3 class="text-xl font-extrabold">1. Token Alma</h3>
            <pre class="mt-4 overflow-x-auto rounded-2xl bg-slate-950 p-4 text-xs text-slate-100"><code>curl -X POST "<?= e($apiBase) ?>/auth/login" \
  -H "Content-Type: application/json" \
  -H "Accept: application/json" \
  -d '{
    "email": "kullanici@example.com",
    "password": "Parola123!"
  }'</code></pre>
            <pre class="mt-4 overflow-x-auto rounded-2xl bg-slate-950 p-4 text-xs text-slate-100"><code>{
  "success": true,
  "token": "YOUR_API_TOKEN",
  "user": {
    "id": 5,
    "name": "Ali Veli",
    "email": "kullanici@example.com",
    "role": "user"
  }
}</code></pre>
        </div>

        <div class="grid gap-6 xl:grid-cols-2">
            <section class="card rounded-[2rem] p-6">
                <h3 class="text-xl font-extrabold">2. Profil ve Kota Bilgisi</h3>
                <pre class="mt-4 overflow-x-auto rounded-2xl bg-slate-950 p-4 text-xs text-slate-100"><code>curl -X GET "<?= e($apiBase) ?>/me" \
  -H "Authorization: Bearer YOUR_API_TOKEN" \
  -H "Accept: application/json"</code></pre>
            </section>

            <section class="card rounded-[2rem] p-6">
                <h3 class="text-xl font-extrabold">3. Cihazları Listeleme</h3>
                <pre class="mt-4 overflow-x-auto rounded-2xl bg-slate-950 p-4 text-xs text-slate-100"><code>curl -X GET "<?= e($apiBase) ?>/user/devices" \
  -H "Authorization: Bearer YOUR_API_TOKEN" \
  -H "Accept: application/json"</code></pre>
            </section>
        </div>

        <div class="grid gap-6 xl:grid-cols-2">
            <section class="card rounded-[2rem] p-6">
                <h3 class="text-xl font-extrabold">4. Grup Oluşturma</h3>
                <pre class="mt-4 overflow-x-auto rounded-2xl bg-slate-950 p-4 text-xs text-slate-100"><code>curl -X POST "<?= e($apiBase) ?>/user/groups" \
  -H "Authorization: Bearer YOUR_API_TOKEN" \
  -H "Content-Type: application/json" \
  -d '{
    "name": "Müşteriler"
  }'</code></pre>
            </section>

            <section class="card rounded-[2rem] p-6">
                <h3 class="text-xl font-extrabold">5. Kişi Ekleme</h3>
                <pre class="mt-4 overflow-x-auto rounded-2xl bg-slate-950 p-4 text-xs text-slate-100"><code>curl -X POST "<?= e($apiBase) ?>/user/contacts" \
  -H "Authorization: Bearer YOUR_API_TOKEN" \
  -H "Content-Type: application/json" \
  -d '{
    "first_name": "Ayşe",
    "last_name": "Yılmaz",
    "phone_number": "905551112233",
    "group_id": 3
  }'</code></pre>
            </section>
        </div>

        <div class="card rounded-[2rem] p-6">
            <h3 class="text-xl font-extrabold">6. SMS Gönderim Senaryoları</h3>
            <div class="mt-4 grid gap-6 xl:grid-cols-3">
                <div>
                    <div class="font-bold">Tekli SMS</div>
                    <pre class="mt-3 overflow-x-auto rounded-2xl bg-slate-950 p-4 text-xs text-slate-100"><code>{
  "title": "Randevu",
  "audience_type": "single",
  "phone_number": "905551112233",
  "first_name": "Ayşe",
  "last_name": "Yılmaz",
  "message": "Merhaba {ad}, randevunuz yarın 14:00."
}</code></pre>
                </div>
                <div>
                    <div class="font-bold">Gruba SMS</div>
                    <pre class="mt-3 overflow-x-auto rounded-2xl bg-slate-950 p-4 text-xs text-slate-100"><code>{
  "title": "Kampanya",
  "audience_type": "group",
  "group_id": 3,
  "message": "Merhaba {ad}, yeni kampanyamız başladı.",
}</code></pre>
                </div>
                <div>
                    <div class="font-bold">Tüm Rehbere SMS</div>
                    <pre class="mt-3 overflow-x-auto rounded-2xl bg-slate-950 p-4 text-xs text-slate-100"><code>{
  "title": "Genel Duyuru",
  "audience_type": "all",
  "message": "Merhaba {ad}, bakım bilgilendirmesi."
}</code></pre>
                </div>
            </div>

            <div class="mt-6 grid gap-6 xl:grid-cols-2">
                <div>
                    <div class="mb-2 font-bold">Zamanlanmış Gönderim</div>
                    <pre class="overflow-x-auto rounded-2xl bg-slate-950 p-4 text-xs text-slate-100"><code>{
  "title": "Hatırlatma",
  "audience_type": "group",
  "group_id": 3,
  "message": "Merhaba {ad}, randevunuz yarın 10:00'da.",
  "scheduled_at": "2026-04-09 14:30:00",
}</code></pre>
                </div>
                <div>
                    <div class="mb-2 font-bold">Belirli Cihaz ile Gönderim</div>
                    <pre class="overflow-x-auto rounded-2xl bg-slate-950 p-4 text-xs text-slate-100"><code>{
  "title": "Özel Hat",
  "audience_type": "single",
  "phone_number": "905551112233",
  "message": "Test mesajı",
  "preferred_device_id": 2
}</code></pre>
                </div>
            </div>

            <pre class="mt-5 overflow-x-auto rounded-2xl bg-slate-950 p-4 text-xs text-slate-100"><code>curl -X POST "<?= e($apiBase) ?>/user/sms/send" \
  -H "Authorization: Bearer YOUR_API_TOKEN" \
  -H "Content-Type: application/json" \
  -d '{
    "title": "Kampanya",
    "audience_type": "group",
    "group_id": 3,
    "message": "Merhaba {ad}, yeni kampanyamız başladı.",
    "scheduled_at": "2026-04-09 14:30:00",
    "preferred_device_id": 2
  }'</code></pre>

            <pre class="mt-4 overflow-x-auto rounded-2xl bg-slate-950 p-4 text-xs text-slate-100"><code>{
  "success": true,
  "batch_id": 17,
  "recipient_count": 240,
}</code></pre>
        </div>

        <div class="card rounded-[2rem] p-6">
            <h3 class="text-xl font-extrabold">7. Gönderim Geçmişi</h3>
            <pre class="mt-4 overflow-x-auto rounded-2xl bg-slate-950 p-4 text-xs text-slate-100"><code>curl -X GET "<?= e($apiBase) ?>/user/sms/history?limit=20" \
  -H "Authorization: Bearer YOUR_API_TOKEN" \
  -H "Accept: application/json"</code></pre>
        </div>

        <div class="card rounded-[2rem] p-6">
            <h3 class="text-xl font-extrabold">8. PHP ve JavaScript Örnekleri</h3>
            <div class="mt-4 grid gap-6 xl:grid-cols-2">
                <div>
                    <div class="mb-2 font-bold">PHP cURL</div>
                    <pre class="overflow-x-auto rounded-2xl bg-slate-950 p-4 text-xs text-slate-100"><code>&lt;?php
$token = 'YOUR_API_TOKEN';
$payload = [
    'title' => 'Test',
    'audience_type' => 'single',
    'phone_number' => '905551112233',
    'message' => 'Test mesajı',
];

$ch = curl_init('<?= e($apiBase) ?>/user/sms/send');
curl_setopt_array($ch, [
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_POST => true,
    CURLOPT_HTTPHEADER => [
        'Authorization: Bearer ' . $token,
        'Content-Type: application/json',
        'Accept: application/json',
    ],
    CURLOPT_POSTFIELDS => json_encode($payload, JSON_UNESCAPED_UNICODE),
]);

echo curl_exec($ch);
curl_close($ch);</code></pre>
                </div>

                <div>
                    <div class="mb-2 font-bold">JavaScript Fetch</div>
                    <pre class="overflow-x-auto rounded-2xl bg-slate-950 p-4 text-xs text-slate-100"><code>const response = await fetch("<?= e($apiBase) ?>/user/contacts", {
  method: "POST",
  headers: {
    Authorization: "Bearer YOUR_API_TOKEN",
    "Content-Type": "application/json",
    Accept: "application/json",
  },
  body: JSON.stringify({
    first_name: "Ayşe",
    last_name: "Demir",
    phone_number: "905551112233",
    group_id: 3,
  }),
});

const result = await response.json();
console.log(result);</code></pre>
                </div>
            </div>
        </div>

        <div class="card rounded-[2rem] p-6">
            <h3 class="text-xl font-extrabold">9. Android Cihaz API'si</h3>
            <div class="mt-4 grid gap-6 xl:grid-cols-2">
                <div>
                    <div class="mb-2 font-bold">Cihaz Kaydı</div>
                    <pre class="overflow-x-auto rounded-2xl bg-slate-950 p-4 text-xs text-slate-100"><code>POST <?= e($apiBase) ?>/devices/register
Authorization: Bearer DEVICE_TOKEN

{
  "device_name": "Xiaomi 22101320G",
  "device_uuid": "android-uuid",
  "app_version": "1.0.0"
}</code></pre>
                </div>
                <div>
                    <div class="mb-2 font-bold">Heartbeat</div>
                    <pre class="overflow-x-auto rounded-2xl bg-slate-950 p-4 text-xs text-slate-100"><code>POST <?= e($apiBase) ?>/devices/heartbeat
Authorization: Bearer DEVICE_TOKEN

{
  "battery_level": 78,
  "signal_strength": 4,
  "is_online": true
}</code></pre>
                </div>
                <div>
                    <div class="mb-2 font-bold">Görev Çekme</div>
                    <pre class="overflow-x-auto rounded-2xl bg-slate-950 p-4 text-xs text-slate-100"><code>GET <?= e($apiBase) ?>/devices/tasks?limit=20
Authorization: Bearer DEVICE_TOKEN</code></pre>
                </div>
                <div>
                    <div class="mb-2 font-bold">Görev Sonucu Bildirme</div>
                    <pre class="overflow-x-auto rounded-2xl bg-slate-950 p-4 text-xs text-slate-100"><code>POST <?= e($apiBase) ?>/devices/tasks/{id}/result
Authorization: Bearer DEVICE_TOKEN

{
  "status": "sent",
  "provider_message": "OK"
}</code></pre>
                </div>
            </div>
        </div>
    </div>
</section>
