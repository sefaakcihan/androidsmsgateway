# SMS Portal API Dokümantasyonu

Base URL:

```text
https://your-domain.example/sms/api/v1
```

Tüm JSON istekleri için:

```text
Authorization: Bearer YOUR_API_TOKEN
Content-Type: application/json
Accept: application/json
```

## 1. API Anahtarı Oluşturma

1. Web paneline giriş yapın.
2. `API` menüsüne gidin.
3. Yeni API anahtarı oluşturun.
4. Üretilen token değerini kendi sisteminize kaydedin.

Not: Token tam hali sadece oluşturulduğu anda gösterilir.

## 2. Standart Cevap Yapısı

Başarılı cevap:

```json
{
  "success": true,
  "data": {}
}
```

Hatalı cevap:

```json
{
  "success": false,
  "message": "Hata açıklaması"
}
```

## 3. Kullanıcı Endpointleri

### POST `/auth/login`

```json
{
  "email": "kullanici@example.com",
  "password": "Parola123!"
}
```

### GET `/me`

Kullanıcı, abonelik ve kota bilgisini döner.

### GET `/user/devices`

Hesaba bağlı cihazları listeler.

### GET `/user/groups`

Rehber gruplarını döner.

### POST `/user/groups`

```json
{
  "name": "Müşteriler"
}
```

### GET `/user/contacts`

Opsiyonel query:

```text
?limit=100
```

### POST `/user/contacts`

```json
{
  "first_name": "Ali",
  "last_name": "Yılmaz",
  "phone_number": "905551112233",
  "group_id": 3
}
```

### POST `/user/sms/send`

Tekli gönderim:

```json
{
  "title": "Randevu",
  "audience_type": "single",
  "phone_number": "905551112233",
  "first_name": "Ali",
  "last_name": "Yılmaz",
  "message": "Merhaba {ad}, randevunuz yarın 14:00."
}
```

Gruba gönderim:

```json
{
  "title": "Kampanya",
  "audience_type": "group",
  "group_id": 3,
  "message": "Merhaba {ad}, yeni kampanyamız başladı.",
  "speed_per_minute": 60
}
```

Tüm rehbere gönderim:

```json
{
  "title": "Duyuru",
  "audience_type": "all",
  "message": "Merhaba {ad}, bakım çalışması gece başlayacaktır."
}
```

Zamanlanmış ve cihaz seçili gönderim:

```json
{
  "title": "Hatırlatma",
  "audience_type": "group",
  "group_id": 8,
  "message": "Merhaba {ad}, toplantınız yarın saat 10:00'da.",
  "scheduled_at": "2026-04-09 18:30:00",
  "speed_per_minute": 30,
  "preferred_device_id": 2
}
```

### GET `/user/sms/history`

Opsiyonel query:

```text
?limit=50
```

## 4. Android Cihaz Endpointleri

### POST `/devices/register`

Android uygulama ilk açılışta cihaz kaydı yapar ve eşleştirme kodu alır.

### POST `/devices/heartbeat`

Cihaz çevrimiçi durumu, pil seviyesi ve sinyal bilgisi gönderilir.

### GET `/devices/tasks`

Opsiyonel query:

```text
?limit=20
```

Cihaz için bekleyen SMS görevlerini döner.

### POST `/devices/tasks/{id}/result`

Gönderim sonucunu `sent`, `failed` veya benzeri durumlarla raporlar.

## 5. cURL Örnekleri

SMS gönderimi:

```bash
curl -X POST "https://your-domain.example/sms/api/v1/user/sms/send" \
  -H "Authorization: Bearer YOUR_API_TOKEN" \
  -H "Content-Type: application/json" \
  -d '{
    "title": "Test",
    "audience_type": "single",
    "phone_number": "905551112233",
    "message": "Test mesajı"
  }'
```

Rapor çekme:

```bash
curl -X GET "https://your-domain.example/sms/api/v1/user/sms/history?limit=20" \
  -H "Authorization: Bearer YOUR_API_TOKEN"
```

## 6. PHP Örneği

```php
<?php
$token = 'YOUR_API_TOKEN';
$payload = [
    'title' => 'Test',
    'audience_type' => 'single',
    'phone_number' => '905551112233',
    'message' => 'Test mesajı',
];

$ch = curl_init('https://your-domain.example/sms/api/v1/user/sms/send');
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

$response = curl_exec($ch);
curl_close($ch);

echo $response;
```

## 7. JavaScript Fetch Örneği

```javascript
const response = await fetch("https://your-domain.example/sms/api/v1/user/contacts", {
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
console.log(result);
```

## 8. Notlar

- API istekleri kullanıcı bazlı kota ve hız limitlerine tabidir.
- `preferred_device_id` alanı verilirse sistem uygun cihazı öncelikli kullanır.
- Duraklatılmış cihazlara yeni görev dağıtılmaz.
- SMS raporları paneldeki gönderim raporlarıyla aynı kuyruk verisini kullanır.
