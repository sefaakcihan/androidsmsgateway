<header class="mx-auto max-w-[1260px] px-5 py-4 sm:px-8">
    <nav class="glass sticky top-4 z-30 flex items-center justify-between rounded-2xl px-4 py-3 sm:px-6">
        <a href="<?= e(route_url('/')) ?>" class="flex items-center gap-3">
            <span class="inline-flex h-10 w-10 items-center justify-center rounded-xl bg-slate-950 text-sm font-extrabold text-white">SMS</span>
            <span class="text-sm font-extrabold tracking-wide text-slate-900"><?= e((string) $siteName) ?></span>
        </a>
        <div class="hidden items-center gap-5 text-sm font-semibold text-slate-600 lg:flex">
            <a href="#ozellikler" class="hover:text-slate-900">Özellikler</a>
            <a href="#akis" class="hover:text-slate-900">Nasıl Çalışır</a>
            <a href="#abonelikler" class="hover:text-slate-900">Abonelikler</a>
            <a href="#sss" class="hover:text-slate-900">SSS</a>
        </div>
        <div class="flex items-center gap-2">
            <a href="<?= e(route_url('/login')) ?>" class="rounded-xl border border-slate-300 px-4 py-2 text-sm font-bold text-slate-700">Giriş</a>
            <a href="<?= e(route_url('/register')) ?>" class="rounded-xl bg-slate-950 px-4 py-2 text-sm font-bold text-white">Hemen Başla</a>
        </div>
    </nav>
</header>

<main class="mx-auto max-w-[1260px] px-5 pb-12 sm:px-8">
    <section class="spotlight grid gap-6 rounded-[2.2rem] border border-slate-200/80 bg-white/90 p-7 soft-grid sm:p-10 xl:grid-cols-[1.2fr_0.8fr]">
        <article>
            <p class="inline-flex items-center rounded-full bg-teal-100/80 px-4 py-2 text-xs font-extrabold uppercase tracking-[0.22em] text-teal-700">
                Android Tabanlı SMS Gateway
            </p>
            <h1 class="hero-font mt-6 max-w-3xl text-4xl font-bold leading-tight text-slate-900 sm:text-5xl">
                Kendi telefon hattınızı kurumsal SMS gönderim altyapısına dönüştürün.
            </h1>
            <p class="mt-6 max-w-2xl text-base leading-8 text-slate-600 sm:text-lg">
                SMS Portal ile Android cihazlarınızı hesaba bağlayın, tekli veya toplu SMS kampanyalarını planlayın,
                API ile otomatik gönderim başlatın ve tüm gönderimleri cihaz bazında raporlayın.
            </p>
            <div class="mt-8 flex flex-wrap items-center gap-3">
                <a href="<?= e(route_url('/register')) ?>" class="rounded-2xl bg-slate-950 px-6 py-3 text-sm font-extrabold text-white">Ücretsiz Hesap Oluştur</a>
                <a href="#abonelikler" class="rounded-2xl border border-slate-300 px-6 py-3 text-sm font-extrabold text-slate-700">Paketleri İncele</a>
            </div>
            <div class="mt-8 grid max-w-2xl gap-4 sm:grid-cols-3">
                <div class="feature-ring rounded-2xl p-4">
                    <div class="text-sm font-bold text-slate-900">Gerçek SIM Gönderimi</div>
                    <p class="mt-2 text-sm leading-6 text-slate-600">SmsManager ile doğrudan cihaz hattından gönderim.</p>
                </div>
                <div class="feature-ring rounded-2xl p-4">
                    <div class="text-sm font-bold text-slate-900">Çoklu Cihaz</div>
                    <p class="mt-2 text-sm leading-6 text-slate-600">Bir hesaba birden fazla Android cihaz ekleyin.</p>
                </div>
                <div class="feature-ring rounded-2xl p-4">
                    <div class="text-sm font-bold text-slate-900">API + Otomasyon</div>
                    <p class="mt-2 text-sm leading-6 text-slate-600">Kendi sitenizden SMS tetiklemek için hazır API.</p>
                </div>
            </div>
        </article>

        <aside class="glass rounded-3xl p-5 sm:p-6">
            <h2 class="text-xl font-extrabold text-slate-900">Tek Ekranda Kontrol</h2>
            <p class="mt-2 text-sm leading-6 text-slate-600">
                Cihaz durumu, kuyruk, günlük kota, raporlar ve abonelik işlemleri tek panelde.
            </p>
            <div class="mt-5 space-y-3">
                <div class="rounded-2xl border border-slate-200 bg-white p-4">
                    <div class="text-xs font-semibold uppercase tracking-wide text-slate-500">Cihaz Durumu</div>
                    <div class="mt-2 flex items-center justify-between">
                        <span class="font-bold text-slate-900">Xiaomi 22101320G</span>
                        <span class="inline-flex rounded-full bg-emerald-100 px-2.5 py-1 text-xs font-bold text-emerald-700">Online</span>
                    </div>
                </div>
                <div class="rounded-2xl border border-slate-200 bg-white p-4">
                    <div class="text-xs font-semibold uppercase tracking-wide text-slate-500">Kuyruk Yönetimi</div>
                    <div class="mt-2 text-sm text-slate-700">Dakikada hız sınırı, planlama saati ve cihaz seçimi.</div>
                </div>
                <div class="rounded-2xl border border-slate-200 bg-white p-4">
                    <div class="text-xs font-semibold uppercase tracking-wide text-slate-500">Online Ödeme</div>
                    <div class="mt-2 text-sm text-slate-700">PayTR ile paket satın alma, uzatma ve yükseltme.</div>
                </div>
            </div>
        </aside>
    </section>

    <section id="ozellikler" class="mt-14">
        <div class="mb-6">
            <p class="text-xs font-extrabold uppercase tracking-[0.2em] text-teal-700">Özellik Seti</p>
            <h2 class="hero-font mt-2 text-3xl font-bold text-slate-900 sm:text-4xl">Operasyonel Detaylarıyla SMS Platformu</h2>
        </div>
        <div class="grid gap-4 md:grid-cols-2 xl:grid-cols-3">
            <article class="glass rounded-2xl p-5">
                <h3 class="text-lg font-extrabold text-slate-900">Eşleştirme Kodlu Cihaz Kurulumu</h3>
                <p class="mt-2 text-sm leading-6 text-slate-600">Android uygulaması açılır açılmaz kayıt olur, benzersiz kod üretir ve panelden hesaba bağlanır.</p>
            </article>
            <article class="glass rounded-2xl p-5">
                <h3 class="text-lg font-extrabold text-slate-900">Akıllı Kuyruk ve Hız Planlama</h3>
                <p class="mt-2 text-sm leading-6 text-slate-600">Tekli, grup ve tüm rehber gönderimlerinde dakika bazlı hız, tarih/saat planı ve cihaz seçimi yapılır.</p>
            </article>
            <article class="glass rounded-2xl p-5">
                <h3 class="text-lg font-extrabold text-slate-900">Rehber ve Excel İçe Aktarım</h3>
                <p class="mt-2 text-sm leading-6 text-slate-600">Kişileri manuel veya toplu Excel ile ekleyin, gruplandırın ve şablon mesajlarla kişiselleştirin.</p>
            </article>
            <article class="glass rounded-2xl p-5">
                <h3 class="text-lg font-extrabold text-slate-900">Durum Raporu ve Takip</h3>
                <p class="mt-2 text-sm leading-6 text-slate-600">Her SMS için gönderildi/hata/bekliyor durumu, zaman damgası ve kullanılan cihaz bilgisi tutulur.</p>
            </article>
            <article class="glass rounded-2xl p-5">
                <h3 class="text-lg font-extrabold text-slate-900">API Entegrasyonu</h3>
                <p class="mt-2 text-sm leading-6 text-slate-600">Bearer Token ile dış sistemlerden kişi yönetimi, SMS gönderimi ve rapor çekimi yapılabilir.</p>
            </article>
            <article class="glass rounded-2xl p-5">
                <h3 class="text-lg font-extrabold text-slate-900">Güvenlik Katmanı</h3>
                <p class="mt-2 text-sm leading-6 text-slate-600">CSRF, XSS, SQL injection önlemleri ve API rate-limit kontrolleriyle güvenli altyapı.</p>
            </article>
        </div>
    </section>

    <section id="akis" class="mt-14">
        <div class="mb-6">
            <p class="text-xs font-extrabold uppercase tracking-[0.2em] text-amber-600">3 Adımda Kurulum</p>
            <h2 class="hero-font mt-2 text-3xl font-bold text-slate-900 sm:text-4xl">Dakikalar İçinde Yayına Alın</h2>
        </div>
        <div class="grid gap-4 md:grid-cols-3">
            <article class="glass rounded-2xl p-5">
                <span class="inline-flex h-8 w-8 items-center justify-center rounded-lg bg-slate-950 text-sm font-extrabold text-white">1</span>
                <h3 class="mt-4 text-lg font-extrabold text-slate-900">Hesabı Açın</h3>
                <p class="mt-2 text-sm leading-6 text-slate-600">Kayıt olup panelinize giriş yapın, abonelik paketinizi seçin.</p>
            </article>
            <article class="glass rounded-2xl p-5">
                <span class="inline-flex h-8 w-8 items-center justify-center rounded-lg bg-slate-950 text-sm font-extrabold text-white">2</span>
                <h3 class="mt-4 text-lg font-extrabold text-slate-900">Android Cihazı Bağlayın</h3>
                <p class="mt-2 text-sm leading-6 text-slate-600">Mobil uygulamadaki eşleştirme kodunu panele girerek cihazı hesabınıza ekleyin.</p>
            </article>
            <article class="glass rounded-2xl p-5">
                <span class="inline-flex h-8 w-8 items-center justify-center rounded-lg bg-slate-950 text-sm font-extrabold text-white">3</span>
                <h3 class="mt-4 text-lg font-extrabold text-slate-900">Gönderimleri Başlatın</h3>
                <p class="mt-2 text-sm leading-6 text-slate-600">Rehber hedefini ve hızınızı seçin, kuyruklayın, canlı raporlardan sonucu takip edin.</p>
            </article>
        </div>
    </section>

    <section id="abonelikler" class="mt-14">
        <div class="mb-6 flex flex-wrap items-end justify-between gap-4">
            <div>
                <p class="text-xs font-extrabold uppercase tracking-[0.2em] text-teal-700">Abonelik Paketleri</p>
                <h2 class="hero-font mt-2 text-3xl font-bold text-slate-900 sm:text-4xl">İhtiyacınıza Uygun Planı Seçin</h2>
                <p class="mt-2 text-sm text-slate-600">Tüm planlar TL para birimiyle sunulur ve panel + API erişimini içerir.</p>
            </div>
            <a href="<?= e(route_url('/register')) ?>" class="rounded-2xl bg-slate-950 px-5 py-3 text-sm font-extrabold text-white">Paketle Başla</a>
        </div>
        <div class="grid gap-4 md:grid-cols-2 xl:grid-cols-3">
            <?php foreach ($plans as $plan): ?>
                <article class="<?= $plan['is_popular'] ? 'glass rounded-3xl border-2 border-teal-400 p-6' : 'glass rounded-3xl p-6' ?>">
                    <?php if ($plan['is_popular']): ?>
                        <span class="inline-flex rounded-full bg-teal-100 px-3 py-1 text-xs font-extrabold uppercase tracking-wide text-teal-700">En Popüler</span>
                    <?php endif; ?>
                    <h3 class="mt-3 text-2xl font-extrabold text-slate-900"><?= e((string) $plan['name']) ?></h3>
                    <div class="mt-3 flex items-end gap-2">
                        <div class="text-4xl font-extrabold text-slate-900"><?= e(number_format((float) $plan['price'], 2, ',', '.')) ?></div>
                        <div class="pb-1 text-sm font-semibold text-slate-500">TL</div>
                    </div>
                    <div class="mt-4 text-sm text-slate-600">
                        <?= e((string) $plan['duration_days']) ?> gün paket süresi
                    </div>
                    <ul class="mt-5 space-y-2">
                        <?php foreach ((array) $plan['highlights'] as $highlight): ?>
                            <li class="flex items-start gap-2 text-sm text-slate-700">
                                <span class="mt-1 inline-flex h-2.5 w-2.5 rounded-full bg-teal-500"></span>
                                <span><?= e((string) $highlight) ?></span>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                    <a href="<?= e(route_url('/register')) ?>" class="mt-6 inline-flex w-full items-center justify-center rounded-2xl bg-slate-950 px-4 py-3 text-sm font-extrabold text-white">
                        Bu Paketi Seç
                    </a>
                </article>
            <?php endforeach; ?>
        </div>
    </section>

    <section id="sss" class="mt-14">
        <div class="mb-6">
            <p class="text-xs font-extrabold uppercase tracking-[0.2em] text-amber-600">Sık Sorulanlar</p>
            <h2 class="hero-font mt-2 text-3xl font-bold text-slate-900 sm:text-4xl">Karar Vermeden Önce Bilmeniz Gerekenler</h2>
        </div>
        <div class="space-y-3">
            <?php foreach ($faqItems as $faq): ?>
                <details class="glass rounded-2xl p-4">
                    <summary class="cursor-pointer list-none text-base font-extrabold text-slate-900"><?= e((string) $faq['question']) ?></summary>
                    <p class="mt-3 text-sm leading-7 text-slate-600"><?= e((string) $faq['answer']) ?></p>
                </details>
            <?php endforeach; ?>
        </div>
    </section>

    <section class="mt-14 rounded-[2rem] bg-slate-950 px-6 py-9 text-white sm:px-10">
        <h2 class="hero-font text-3xl font-bold">Sisteminizi 10 dakikada canlıya alın.</h2>
        <p class="mt-3 max-w-2xl text-sm leading-7 text-slate-300">
            Android uygulamayı kurun, cihaz eşleştirmesini tamamlayın, ilk SMS kampanyanızı planlayın.
            Ölçek büyüdüğünde API ve çoklu cihaz desteğiyle gönderim kapasitenizi artırın.
        </p>
        <div class="mt-6 flex flex-wrap gap-3">
            <a href="<?= e(route_url('/register')) ?>" class="rounded-2xl bg-white px-5 py-3 text-sm font-extrabold text-slate-900">Ücretsiz Başla</a>
            <a href="<?= e(route_url('/login')) ?>" class="rounded-2xl border border-slate-600 px-5 py-3 text-sm font-extrabold text-white">Panele Giriş</a>
        </div>
    </section>
</main>

<footer class="mx-auto mt-8 max-w-[1260px] px-5 pb-10 text-sm text-slate-600 sm:px-8">
    <div class="flex flex-wrap items-center justify-between gap-3 border-t border-slate-200 pt-5">
        <p><?= e((string) $siteName) ?> · Android SMS Gateway Platformu</p>
        <div class="flex flex-wrap items-center gap-4">
            <a href="mailto:<?= e((string) $contactEmail) ?>" class="font-semibold text-slate-700 hover:text-slate-900"><?= e((string) $contactEmail) ?></a>
            <?php if (!empty($contactPhone ?? '')): ?>
                <span class="font-semibold text-slate-700"><?= e((string) $contactPhone) ?></span>
            <?php endif; ?>
            <?php if (!empty($contactAddress ?? '')): ?>
                <span class="text-slate-600"><?= e((string) $contactAddress) ?></span>
            <?php endif; ?>
            <a href="<?= e(route_url('/kullanici-sozlesmesi')) ?>" class="font-semibold text-slate-700 hover:text-slate-900">Kullanıcı Sözleşmesi</a>
        </div>
    </div>
</footer>
