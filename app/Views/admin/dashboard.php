<?php $adminActive = 'dashboard'; ?>
<section class="card rounded-[2rem] p-6">
    <div class="mb-4">
        <h1 class="text-2xl font-extrabold">Yonetim Ozeti</h1>
        <p class="mt-2 text-sm text-slate-500">Yonetim modulleri artik ayri sayfalarda calisir.</p>
    </div>
    <?php require base_path('app/Views/admin/partials/tabs.php'); ?>

    <div class="grid gap-4 md:grid-cols-2 xl:grid-cols-4">
        <div class="rounded-3xl border border-slate-100 p-5">
            <div class="text-sm font-semibold text-slate-500">Toplam Kullanici</div>
            <div class="mt-2 text-3xl font-extrabold"><?= e((string) $stats['total_users']) ?></div>
        </div>
        <div class="rounded-3xl border border-slate-100 p-5">
            <div class="text-sm font-semibold text-slate-500">Aktif Cihaz</div>
            <div class="mt-2 text-3xl font-extrabold"><?= e((string) $stats['active_devices']) ?></div>
        </div>
        <div class="rounded-3xl border border-slate-100 p-5">
            <div class="text-sm font-semibold text-slate-500">Bugun Gonderilen</div>
            <div class="mt-2 text-3xl font-extrabold"><?= e((string) $stats['today_sent']) ?></div>
        </div>
        <div class="rounded-3xl border border-slate-100 p-5">
            <div class="text-sm font-semibold text-slate-500">Tahmini Gelir</div>
            <div class="mt-2 text-3xl font-extrabold"><?= e(number_format((float) $stats['estimated_revenue'], 2)) ?> TL</div>
        </div>
    </div>

    <div class="mt-6 grid gap-4 md:grid-cols-2 xl:grid-cols-3">
        <a href="<?= e(route_url('/admin/users')) ?>" class="rounded-3xl border border-slate-100 p-5 transition hover:bg-slate-50">
            <div class="text-sm font-bold uppercase tracking-[0.2em] text-slate-500">Kullanicilar</div>
            <div class="mt-2 text-lg font-extrabold">Kullanici yonetimi</div>
            <p class="mt-2 text-sm text-slate-500">Hesap durumlari, paket bilgileri, aktivasyon islemleri.</p>
        </a>
        <a href="<?= e(route_url('/admin/subscriptions')) ?>" class="rounded-3xl border border-slate-100 p-5 transition hover:bg-slate-50">
            <div class="text-sm font-bold uppercase tracking-[0.2em] text-slate-500">Abonelikler</div>
            <div class="mt-2 text-lg font-extrabold">Abonelik listesi</div>
            <p class="mt-2 text-sm text-slate-500">Tum abonelik hareketlerini tek listeden takip edin.</p>
        </a>
        <a href="<?= e(route_url('/admin/subscriptions/create')) ?>" class="rounded-3xl border border-slate-100 p-5 transition hover:bg-slate-50">
            <div class="text-sm font-bold uppercase tracking-[0.2em] text-slate-500">Yeni Abonelik</div>
            <div class="mt-2 text-lg font-extrabold">Abonelik atama</div>
            <p class="mt-2 text-sm text-slate-500">Kullaniciya paket secip tek adimda yeni abonelik tanimlayin.</p>
        </a>
        <a href="<?= e(route_url('/admin/settings')) ?>" class="rounded-3xl border border-slate-100 p-5 transition hover:bg-slate-50">
            <div class="text-sm font-bold uppercase tracking-[0.2em] text-slate-500">Ayarlar</div>
            <div class="mt-2 text-lg font-extrabold">Platform + SMTP</div>
            <p class="mt-2 text-sm text-slate-500">Site ayarlari, rate limit ve SMTP yonetimini ayri ekranda yapin.</p>
        </a>
        <a href="<?= e(route_url('/admin/payments/settings')) ?>" class="rounded-3xl border border-slate-100 p-5 transition hover:bg-slate-50">
            <div class="text-sm font-bold uppercase tracking-[0.2em] text-slate-500">PayTR</div>
            <div class="mt-2 text-lg font-extrabold">Ödeme ayarları</div>
            <p class="mt-2 text-sm text-slate-500">Merchant bilgileri, test modu ve callback URL ayarlarını yönetin.</p>
        </a>
        <a href="<?= e(route_url('/admin/payments')) ?>" class="rounded-3xl border border-slate-100 p-5 transition hover:bg-slate-50">
            <div class="text-sm font-bold uppercase tracking-[0.2em] text-slate-500">Ödeme Kayıtları</div>
            <div class="mt-2 text-lg font-extrabold">PayTR işlemleri</div>
            <p class="mt-2 text-sm text-slate-500">Başarılı, bekleyen ve hatalı ödeme kayıtlarını izleyin.</p>
        </a>
        <a href="<?= e(route_url('/admin/apk')) ?>" class="rounded-3xl border border-slate-100 p-5 transition hover:bg-slate-50">
            <div class="text-sm font-bold uppercase tracking-[0.2em] text-slate-500">APK</div>
            <div class="mt-2 text-lg font-extrabold">APK yayini</div>
            <p class="mt-2 text-sm text-slate-500">Guncel APK yukleme ve yayin bilgilerini ayri sayfadan yonetin.</p>
        </a>
        <a href="<?= e(route_url('/admin/queue')) ?>" class="rounded-3xl border border-slate-100 p-5 transition hover:bg-slate-50">
            <div class="text-sm font-bold uppercase tracking-[0.2em] text-slate-500">SMS Kuyrugu</div>
            <div class="mt-2 text-lg font-extrabold">Kuyruk yonetimi</div>
            <p class="mt-2 text-sm text-slate-500">Bekleyen/hatali kayitlari ayri ekranda inceleyip tekrar deneyin.</p>
        </a>
    </div>
</section>
