<section class="card rounded-[2rem] p-8">
    <div class="mb-8">
        <div class="text-sm font-bold uppercase tracking-[0.25em] text-teal-700"><?= e((string) $termsVersion) ?></div>
        <h1 class="mt-2 text-3xl font-extrabold text-slate-900"><?= e((string) $termsTitle) ?></h1>
        <p class="mt-3 text-sm leading-6 text-slate-500">Yürürlük tarihi: <?= e((string) $termsEffectiveDate) ?></p>
    </div>

    <div class="space-y-8 text-sm leading-7 text-slate-700">
        <section>
            <h2 class="text-xl font-extrabold text-slate-900">1. Taraflar ve Konu</h2>
            <p class="mt-3">
                Bu sözleşme, SMS Portal hizmetini kullanan gerçek veya tüzel kişi kullanıcı ile platform işletmecisi arasında akdedilir.
                Sözleşmenin konusu; web paneli, harici API ve Android uygulaması üzerinden sunulan SMS gateway hizmetinin kullanım şartlarının belirlenmesidir.
            </p>
        </section>

        <section>
            <h2 class="text-xl font-extrabold text-slate-900">2. Hizmetin Kapsamı</h2>
            <p class="mt-3">
                Platform, kullanıcının kendi Android cihazını SMS gönderim noktası olarak kullanmasına, cihazlarını yönetmesine,
                rehber ve grup oluşturmasına, SMS görevlerini planlamasına ve sonuç raporlarını görüntülemesine imkân tanır.
                GSM operatörü, cihaz üreticisi, Android sürümü, ağ erişimi veya mevzuat kaynaklı sınırlamalar platformun kontrolü dışındadır.
            </p>
        </section>

        <section>
            <h2 class="text-xl font-extrabold text-slate-900">3. Kullanıcının Yükümlülükleri</h2>
            <p class="mt-3">
                Kullanıcı, sisteme yüklediği verilerin hukuka uygun olduğunu, gerekli ileti izinlerinin alındığını ve spam, dolandırıcılık,
                tehdit, taciz, yanıltıcı ticari ileti veya mevzuata aykırı içerik göndermeyeceğini kabul eder.
                Hesap güvenliği, API anahtarlarının gizliliği ve Android cihazdaki uygulamanın güvenli kullanımı kullanıcının sorumluluğundadır.
            </p>
        </section>

        <section>
            <h2 class="text-xl font-extrabold text-slate-900">4. Abonelik ve Kota</h2>
            <p class="mt-3">
                Hizmet, atanan paket ve günlük SMS limitleri çerçevesinde kullanılır.
                İşletmeci; teknik bakım, güvenlik, kötüye kullanım önleme veya hizmet sürekliliği nedenleriyle kota, hız limiti ve erişim parametrelerinde değişiklik yapabilir.
            </p>
        </section>

        <section>
            <h2 class="text-xl font-extrabold text-slate-900">5. Hizmet Sürekliliği ve Teknik Sınırlar</h2>
            <p class="mt-3">
                Platformun kesintisiz ve hatasız çalışacağı garanti edilmez.
                Android işletim sistemi kısıtları, pil optimizasyonu, üretici arka plan politikaları, SIM kart durumu, operatör sınırlamaları veya internet kesintileri nedeniyle oluşan aksaklıklardan işletmeci sorumlu değildir.
            </p>
        </section>

        <section>
            <h2 class="text-xl font-extrabold text-slate-900">6. Askıya Alma ve Fesih</h2>
            <p class="mt-3">
                Mevzuata aykırı kullanım, kötüye kullanım, ödeme ihlali, spam faaliyeti, sistem güvenliğini riske atma veya bu sözleşmenin ihlali halinde kullanıcı hesabı askıya alınabilir veya kalıcı olarak kapatılabilir.
                Bu hallerde gerekli görülen log ve işlem kayıtları mevzuata uygun sürelerde saklanabilir.
            </p>
        </section>

        <section>
            <h2 class="text-xl font-extrabold text-slate-900">7. Kayıt ve Loglama</h2>
            <p class="mt-3">
                Kullanıcı, kayıt sırasında yaptığı sözleşme kabulünün tarih, saat, IP adresi, tarayıcı bilgisi ve sözleşme sürümü ile birlikte kayıt altına alınacağını kabul eder.
                Bu kayıtlar; hizmet güvenliği, uyuşmazlık çözümü, ispat yükümlülüğü ve mevzuata uyum amaçlarıyla saklanabilir.
            </p>
        </section>

        <section>
            <h2 class="text-xl font-extrabold text-slate-900">8. Gizlilik ve Veri İşleme</h2>
            <p class="mt-3">
                Platform, hizmetin sunulabilmesi için gerekli teknik ve operasyonel verileri işler.
                Kullanıcı, üçüncü kişilere ait iletişim bilgilerinin sisteme eklenmesi ve mesaj gönderimi bakımından yürürlükteki mevzuata uygun davranmakla yükümlüdür.
            </p>
        </section>

        <section>
            <h2 class="text-xl font-extrabold text-slate-900">9. Yürürlük</h2>
            <p class="mt-3">
                Kullanıcı, kayıt formunda bu sözleşmeyi açıkça onayladığı anda sözleşme yürürlüğe girer.
                Platformu kullanmaya devam eden kullanıcı, yayımlanan güncel sürümü kabul etmiş sayılır.
            </p>
        </section>
    </div>
</section>
