<?php
$moduleTabs = [
    ['label' => 'Cihaz Listesi', 'href' => route_url('/devices'), 'active' => false],
    ['label' => 'Cihaz Ekle', 'href' => route_url('/devices/create'), 'active' => true],
];

$subscriptionData = $subscription ?? null;
$pairedCount = (int) ($deviceCount ?? 0);
$allowedCount = (int) ($deviceLimit ?? 0);
$canPairDevice = (bool) ($canPair ?? false);
?>
<section class="card rounded-[2rem] p-6">
    <div class="mb-4">
        <h1 class="text-2xl font-extrabold">Cihaz Ekle</h1>
        <p class="mt-2 text-sm text-slate-500">Android uygulamasinda gorunen eslestirme kodu ile yeni cihaz baglayin.</p>
    </div>
    <?php require base_path('app/Views/partials/module-tabs.php'); ?>

    <?php if ($subscriptionData === null): ?>
        <div class="mt-4 rounded-2xl border border-amber-300 bg-amber-50 px-4 py-3 text-sm text-amber-900">
            Cihaz eklemek icin aktif abonelik gereklidir. Once bir paket secin.
        </div>
    <?php else: ?>
        <div class="mt-4 rounded-2xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm text-slate-700">
            <span class="font-semibold">Aktif Paket:</span> <?= e((string) ($subscriptionData['plan_name'] ?? '-')) ?> |
            <span class="font-semibold">Cihaz Limiti:</span> <?= e((string) $pairedCount) ?> / <?= e((string) $allowedCount) ?> |
            <span class="font-semibold">Paket Dakika Limiti:</span> <?= e((string) ($subscriptionData['sms_per_minute_limit'] ?? '0')) ?> SMS/dk
        </div>
    <?php endif; ?>

    <?php if ($subscriptionData !== null && !$canPairDevice): ?>
        <div class="mt-4 rounded-2xl border border-rose-300 bg-rose-50 px-4 py-3 text-sm text-rose-800">
            Paket cihaz limitiniz doldu. Yeni cihaz baglamak icin paketinizi yukseltebilirsiniz.
        </div>
    <?php endif; ?>

    <div class="mt-5 grid gap-6 xl:grid-cols-3">
        <div class="rounded-3xl border border-slate-100 p-5">
            <form method="post" action="<?= e(route_url('/devices/pair')) ?>" class="space-y-4">
                <input type="hidden" name="_token" value="<?= e((string) $csrf) ?>">
                <div>
                    <label class="mb-2 block text-sm font-semibold text-slate-700">Eslestirme Kodu</label>
                    <input name="pairing_code" maxlength="8" class="w-full rounded-2xl border border-slate-200 px-4 py-3 uppercase tracking-[0.3em] outline-none focus:border-teal-500">
                </div>
                <button <?= $canPairDevice ? '' : 'disabled' ?> class="w-full rounded-2xl bg-slate-950 px-4 py-3 text-sm font-bold text-white disabled:cursor-not-allowed disabled:bg-slate-400">
                    Cihazi Bagla
                </button>
            </form>
        </div>

        <div class="rounded-3xl border border-slate-100 p-5">
            <div class="text-lg font-extrabold">QR ile Bagla</div>
            <p class="mt-2 text-sm text-slate-600">
                Uygulamadaki "QR Tara ve Bagla" butonuna basin, bu ekrandan olusturdugunuz QR kodu okutun.
            </p>
            <button
                id="pairQrButton"
                type="button"
                <?= $canPairDevice ? '' : 'disabled' ?>
                class="mt-4 w-full rounded-2xl bg-slate-950 px-4 py-3 text-sm font-bold text-white disabled:cursor-not-allowed disabled:bg-slate-400"
            >
                QR Kod Uret
            </button>
            <div class="mt-4 flex justify-center rounded-2xl border border-slate-200 bg-slate-50 p-4">
                <canvas id="pairQrCanvas" class="h-[190px] w-[190px]"></canvas>
            </div>
            <input id="pairQrPayload" readonly class="mt-3 w-full rounded-2xl border border-slate-200 px-3 py-2 text-xs font-mono text-slate-600" placeholder="Uretilen token burada gorunur">
            <div id="pairQrStatus" class="mt-3 text-xs text-slate-500">QR kod olusturulmadi.</div>
        </div>

        <div class="rounded-3xl border border-slate-100 p-5">
            <div class="text-lg font-extrabold">Baglama Adimlari</div>
            <div class="mt-4 space-y-3 text-sm text-slate-600">
                <div>1. Android uygulamasini acin.</div>
                <div>2. Hizli baglama icin bu ekrandan QR kod olusturun.</div>
                <div>3. Uygulamada QR taratinca cihaz otomatik hesabiniza baglanir.</div>
                <div>4. Alternatif olarak eslestirme kodunu manuel girerek baglayabilirsiniz.</div>
            </div>
        </div>
    </div>
</section>

<script src="https://cdn.jsdelivr.net/npm/qrcode@1.5.4/build/qrcode.min.js"></script>
<script>
    (function () {
        const button = document.getElementById('pairQrButton');
        const canvas = document.getElementById('pairQrCanvas');
        const payloadInput = document.getElementById('pairQrPayload');
        const status = document.getElementById('pairQrStatus');
        if (!button || !canvas || !status) {
            return;
        }

        const csrf = <?= json_encode((string) $csrf, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) ?>;
        const endpoint = <?= json_encode(route_url('/devices/pair/qr-token'), JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) ?>;
        const statusEndpoint = <?= json_encode(route_url('/devices/pair/qr-status'), JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) ?>;
        const hasLocalQrLib = typeof window.QRCode !== 'undefined' && typeof window.QRCode.toCanvas === 'function';
        canvas.width = 190;
        canvas.height = 190;
        let pollTimer = null;

        const renderEmpty = () => {
            const ctx = canvas.getContext('2d');
            if (!ctx) return;
            ctx.clearRect(0, 0, canvas.width, canvas.height);
        };

        const renderFallbackQr = (text) => new Promise((resolve, reject) => {
            const img = new Image();
            img.onload = function () {
                const ctx = canvas.getContext('2d');
                if (!ctx) {
                    reject(new Error('Canvas baglantisi kurulamadi'));
                    return;
                }
                ctx.clearRect(0, 0, canvas.width, canvas.height);
                ctx.drawImage(img, 0, 0, canvas.width, canvas.height);
                resolve();
            };
            img.onerror = function () {
                reject(new Error('QR gorseli indirilemedi'));
            };
            img.src = 'https://quickchart.io/qr?size=190&text=' + encodeURIComponent(text);
        });

        const stopPolling = () => {
            if (pollTimer) {
                clearInterval(pollTimer);
                pollTimer = null;
            }
        };

        const startPolling = (pairToken) => {
            stopPolling();
            if (!pairToken) {
                return;
            }

            const poll = async () => {
                try {
                    const response = await fetch(statusEndpoint + '?pair_token=' + encodeURIComponent(pairToken), {
                        method: 'GET',
                        headers: { 'Accept': 'application/json' }
                    });
                    const payload = await response.json();

                    if (!response.ok || !payload.success) {
                        return;
                    }

                    const pairStatus = payload.status || 'pending';
                    if (pairStatus === 'paired') {
                        const deviceName = payload.device && payload.device.name ? payload.device.name : 'Cihaz';
                        status.textContent = 'Baglandi: ' + deviceName + '. Liste guncelleniyor...';
                        stopPolling();
                        setTimeout(() => {
                            window.location.href = <?= json_encode(route_url('/devices'), JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) ?>;
                        }, 800);
                        return;
                    }

                    if (pairStatus === 'expired') {
                        status.textContent = 'QR suresi doldu. Yeniden QR olusturun.';
                        stopPolling();
                        return;
                    }

                    if (pairStatus === 'unknown') {
                        status.textContent = 'QR durumu bulunamadi. Yeni QR olusturup tekrar deneyin.';
                        stopPolling();
                        return;
                    }
                } catch (error) {
                    // Geçici ağ hatalarında polling devam eder.
                }
            };

            poll();
            pollTimer = setInterval(poll, 3000);
        };

        renderEmpty();
        if (button.disabled) {
            status.textContent = 'QR uretmek icin aktif abonelik ve bos cihaz hakki gereklidir.';
            return;
        }

        if (!hasLocalQrLib) {
            status.textContent = 'QR kutuphanesi yuklenemedi, yedek QR uretimi kullanilacak.';
        }

        button.addEventListener('click', async () => {
            stopPolling();
            button.disabled = true;
            status.textContent = 'QR kod olusturuluyor...';

            try {
                const response = await fetch(endpoint, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/x-www-form-urlencoded;charset=UTF-8'
                    },
                    body: new URLSearchParams({ _token: csrf }).toString()
                });
                const payload = await response.json();

                if (!response.ok || !payload.success || !payload.qr_payload) {
                    throw new Error(payload.message || 'QR kod olusturulamadi');
                }

                if (payloadInput) {
                    payloadInput.value = payload.qr_payload;
                }

                if (hasLocalQrLib) {
                    await QRCode.toCanvas(canvas, payload.qr_payload, {
                        width: 190,
                        margin: 1,
                        color: {
                            dark: '#0F172A',
                            light: '#FFFFFF'
                        }
                    });
                } else {
                    await renderFallbackQr(payload.qr_payload);
                }

                status.textContent = 'Hazir. QR gecerlilik: ' + (payload.expires_at || '-');
                startPolling(payload.pair_token || '');
            } catch (error) {
                renderEmpty();
                if (payloadInput) {
                    payloadInput.value = '';
                }
                status.textContent = error && error.message ? error.message : 'QR kod olusturulamadi';
            } finally {
                button.disabled = false;
            }
        });
    })();
</script>
