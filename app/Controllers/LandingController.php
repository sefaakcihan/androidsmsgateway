<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Controller;
use App\Models\PlanModel;
use App\Models\SettingModel;

final class LandingController extends Controller
{
    public function index(): void
    {
        $settings = (new SettingModel())->allKeyed();
        $siteName = trim((string) ($settings['site_name'] ?? config('app.name', 'SMS Portal')));
        $contactEmail = trim((string) ($settings['contact_email'] ?? 'support@example.com'));
        $contactPhone = trim((string) ($settings['contact_phone'] ?? '+90 555 555 5555'));
        $contactAddress = trim((string) ($settings['contact_address'] ?? 'Istanbul, Turkiye'));
        $plans = (new PlanModel())->all();
        $featuredPlans = $this->mapPlans($plans);
        $faqItems = $this->faqItems();

        $prices = array_map(static fn (array $plan): float => (float) ($plan['price'] ?? 0), $plans);
        $lowPrice = $prices !== [] ? min($prices) : 0;
        $highPrice = $prices !== [] ? max($prices) : 0;
        $canonicalUrl = route_url('/');
        $ogImage = route_url('/assets/images/landing-seo-cover.svg');
        $metaTitle = $siteName . ' | Android SMS Gateway Platformu';
        $metaDescription = 'Android telefonunuzu profesyonel bir SMS gonderim altyapisina donusturun. Coklu cihaz, API, raporlama, planli gonderim ve PayTR ile online abonelik yonetimi tek platformda.';

        $schemas = [
            [
                '@context' => 'https://schema.org',
                '@type' => 'Organization',
                'name' => $siteName,
                'url' => $canonicalUrl,
                'email' => $contactEmail,
                'telephone' => $contactPhone,
            ],
            [
                '@context' => 'https://schema.org',
                '@type' => 'WebSite',
                'name' => $siteName,
                'url' => $canonicalUrl,
                'inLanguage' => 'tr-TR',
            ],
            [
                '@context' => 'https://schema.org',
                '@type' => 'SoftwareApplication',
                'name' => $siteName . ' SMS Gateway',
                'applicationCategory' => 'BusinessApplication',
                'operatingSystem' => 'Web, Android',
                'description' => $metaDescription,
                'offers' => [
                    '@type' => 'AggregateOffer',
                    'priceCurrency' => 'TRY',
                    'lowPrice' => number_format($lowPrice, 2, '.', ''),
                    'highPrice' => number_format($highPrice, 2, '.', ''),
                    'offerCount' => count($plans),
                ],
                'featureList' => [
                    'Android cihaz eslestirme kodu ile hizli kurulum',
                    'Toplu SMS, degiskenli sablon ve zamanlama',
                    'API entegrasyonu ve ayrintili gonderim raporlari',
                    'PayTR ile online paket satin alma/uzatma/yukseltme',
                ],
            ],
            [
                '@context' => 'https://schema.org',
                '@type' => 'FAQPage',
                'mainEntity' => array_map(static fn (array $faq): array => [
                    '@type' => 'Question',
                    'name' => $faq['question'],
                    'acceptedAnswer' => [
                        '@type' => 'Answer',
                        'text' => $faq['answer'],
                    ],
                ], $faqItems),
            ],
        ];

        $this->render('landing.index', [
            'siteName' => $siteName,
            'plans' => $featuredPlans,
            'faqItems' => $faqItems,
            'metaTitle' => $metaTitle,
            'metaDescription' => $metaDescription,
            'metaKeywords' => 'android sms gateway, toplu sms, sms api, sms paneli, paytr abonelik',
            'metaRobots' => 'index,follow,max-image-preview:large',
            'canonicalUrl' => $canonicalUrl,
            'ogImage' => $ogImage,
            'seoSchemas' => $schemas,
            'contactEmail' => $contactEmail,
            'contactPhone' => $contactPhone,
            'contactAddress' => $contactAddress,
        ], 'layouts/landing');
    }

    private function mapPlans(array $plans): array
    {
        $total = count($plans);
        $mapped = [];

        foreach ($plans as $index => $plan) {
            $isPopular = $total >= 3 && $index === 1;
            $mapped[] = [
                'id' => (int) $plan['id'],
                'name' => (string) $plan['name'],
                'price' => (float) $plan['price'],
                'duration_days' => (int) $plan['duration_days'],
                'daily_sms_limit' => (int) $plan['daily_sms_limit'],
                'sms_per_minute_limit' => (int) ($plan['sms_per_minute_limit'] ?? 0),
                'device_limit' => (int) ($plan['device_limit'] ?? 0),
                'is_popular' => $isPopular,
                'highlights' => [
                    'Gunluk ' . number_format((int) $plan['daily_sms_limit'], 0, ',', '.') . ' SMS limiti',
                    'Dakikada ' . number_format((int) ($plan['sms_per_minute_limit'] ?? 0), 0, ',', '.') . ' SMS gonderim hizi',
                    number_format((int) ($plan['device_limit'] ?? 0), 0, ',', '.') . ' cihaz baglama limiti',
                    (int) $plan['duration_days'] . ' gun paket suresi',
                    'API ve detayli rapor ekranlari',
                ],
            ];
        }

        return $mapped;
    }

    private function faqItems(): array
    {
        return [
            [
                'question' => 'Sistem nasil calisir?',
                'answer' => 'Android uygulamasi telefona kurulur, panelde eslestirme kodu ile hesaba baglanir. Panelden olusturulan SMS gorevleri telefona iner ve gercek SIM kart uzerinden gonderilir.',
            ],
            [
                'question' => 'Toplu gonderim ve kisisellestirme var mi?',
                'answer' => 'Evet. Grup bazli gonderim, tum rehbere gonderim, mesaj sablonlari ve {ad}/{soyad} gibi degisken alanlar desteklenir.',
            ],
            [
                'question' => 'Abonelik paketlerini online satin alabilir miyim?',
                'answer' => 'Evet. Kullanicilar PayTR ile paket satin alabilir, mevcut paket suresini uzatabilir veya daha yuksek pakete gecis yapabilir.',
            ],
            [
                'question' => 'API ile kendi sitemden SMS tetikleyebilir miyim?',
                'answer' => 'Evet. Bearer Token tabanli API ile kisi ekleme, grup yonetimi, SMS gonderimi ve rapor cekme islemleri dis sistemlerden otomatik yapilabilir.',
            ],
        ];
    }
}
