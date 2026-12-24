<!-- AlSepete Giriş Animasyonu: 3D Market Raflarında Koşan Robot & AlSepete Kasası -->
<style>
    .bg-alsepete-grid {
        background-image:
            linear-gradient(to right, rgba(79, 70, 229, 0.05) 1px, transparent 1px),
            linear-gradient(to bottom, rgba(79, 70, 229, 0.05) 1px, transparent 1px);
        background-size: 40px 40px;
    }

    @keyframes robotRunBob {
        0%, 100% { transform: translateY(0px) rotate(6deg); }
        50% { transform: translateY(-10px) rotate(11deg); }
    }

    @keyframes robotHappyStop {
        0% { transform: scale(0.95) rotate(6deg); }
        60% { transform: scale(1.08) rotate(-2deg); }
        100% { transform: scale(1) rotate(0deg); }
    }

    @keyframes flyingBadge {
        0% { opacity: 0; transform: translate(0, 0) scale(0.6); }
        25% { opacity: 1; transform: translate(12px, -10px) scale(1.1); }
        100% { opacity: 0; transform: translate(42px, 52px) scale(0.3); }
    }

    @keyframes scannerPulse {
        0%, 100% { opacity: 0.15; transform: scale(0.8); }
        50% { opacity: 1; transform: scale(1.25); }
    }

    @keyframes introChromeSheen {
        0% { opacity: 0; transform: translateX(-160%) skewX(-24deg); }
        30% { opacity: 0.9; }
        100% { opacity: 0; transform: translateX(280%) skewX(-24deg); }
    }

    .robot-running {
        animation: 0.24s ease-in-out infinite robotRunBob;
    }

    .robot-arrived {
        animation: 0.36s cubic-bezier(0.16, 1, 0.3, 1) forwards robotHappyStop;
    }

    .grab-fly {
        animation: 0.5s ease-in forwards flyingBadge;
    }

    .scanner-flash {
        animation: 0.32s ease-in-out 2 scannerPulse;
    }

    .brand-chrome-flash::after {
        content: "";
        position: absolute;
        inset: -10%;
        width: 36%;
        background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.85), transparent);
        animation: 0.45s cubic-bezier(0.22, 1, 0.36, 1) forwards introChromeSheen;
        pointer-events: none;
    }
</style>

<div
    id="alsepete-intro-splash"
    onclick="window.__dismissAlSepeteIntro && window.__dismissAlSepeteIntro()"
    class="fixed inset-0 z-[80] bg-slate-950 flex flex-col items-center justify-center overflow-hidden cursor-pointer select-none transition-transform duration-300 ease-[cubic-bezier(0.76,0,0.24,1)] translate-y-0"
>
    <!-- Tam Ekran Gerçek 3D Market Sahnesi -->
    <div class="relative z-10 w-full h-full overflow-hidden bg-slate-900">
        <!-- 3D Market Rafları & Kasa Arka Planı (Tam Ekran) -->
        <img
            src="{{ asset('images/intro-store-3d.jpg') }}"
            alt="AlSepete 3D Mağaza"
            class="w-full h-full object-cover block"
        />

        <!-- Alt Okunabilirlik Gradienti -->
        <div class="absolute inset-x-0 bottom-0 h-40 bg-gradient-to-t from-slate-950/75 via-slate-950/25 to-transparent pointer-events-none"></div>

        <!-- Üst Sol Canlı Etiket -->
        <div class="absolute top-5 left-5 sm:top-7 sm:left-8 bg-slate-950/70 backdrop-blur-md border border-white/20 text-white px-4 py-2 rounded-full text-xs sm:text-sm font-extrabold flex items-center gap-2.5 shadow-xl">
            <span class="w-2.5 h-2.5 rounded-full bg-emerald-400 animate-pulse"></span>
            <span id="intro-caption">Robot raflardan fırsatları topluyor...</span>
        </div>

        <!-- Sağ Üst Geçme İpucu -->
        <div class="absolute top-5 right-5 sm:top-7 sm:right-8 bg-white/90 backdrop-blur-md text-indigo-700 px-4 py-2 rounded-full text-xs font-black shadow-lg">
            Geçmek için tıkla
        </div>

        <!-- Raflardan Sepete Sıçrayan 3 Ürün Rozeti -->
        <div id="fly-item-1" class="opacity-0 absolute left-[18%] top-[40%] z-20 px-3.5 py-1.5 rounded-2xl bg-indigo-600 text-white text-sm font-black shadow-xl border-2 border-white/70">
            <i class="fa-solid fa-mobile-screen-button mr-1 text-amber-300"></i> +1
        </div>
        <div id="fly-item-2" class="opacity-0 absolute left-[38%] top-[42%] z-20 px-3.5 py-1.5 rounded-2xl bg-violet-600 text-white text-sm font-black shadow-xl border-2 border-white/70">
            <i class="fa-solid fa-headphones mr-1 text-amber-300"></i> +1
        </div>
        <div id="fly-item-3" class="opacity-0 absolute left-[55%] top-[44%] z-20 px-3.5 py-1.5 rounded-2xl bg-amber-500 text-slate-950 text-sm font-black shadow-xl border-2 border-white/80">
            <i class="fa-solid fa-gift mr-1"></i> +1
        </div>

        <!-- Kasa Üzerindeki Hologram "AlSepete" Ekran Tabelası -->
        <div id="checkout-hologram" class="absolute right-[9%] top-[34%] sm:top-[35%] z-20 bg-slate-950/85 backdrop-blur-md border-2 border-indigo-400/80 rounded-2xl px-5 py-3 text-center shadow-[0_0_32px_rgba(99,102,241,0.65)] transition-all duration-300">
            <div class="text-lg sm:text-2xl font-black text-white tracking-tight leading-none">
                Al<span class="text-indigo-400">Sepete</span>
            </div>
            <div id="checkout-status-pill" class="mt-1.5 inline-flex items-center gap-1.5 text-[10px] sm:text-xs font-black px-3 py-0.5 rounded-full bg-indigo-500/30 text-indigo-200">
                <i class="fa-solid fa-barcode"></i>
                <span id="checkout-status-text">KASA HAZIR</span>
            </div>
        </div>

        <!-- Kasa Üstü Yeşil Lazer Parlaması -->
        <div id="checkout-laser" class="opacity-0 absolute right-[13%] top-[59%] w-24 h-12 rounded-full bg-emerald-400/75 blur-lg z-20 pointer-events-none"></div>

        <!-- 3D Koridorda Koşan Büyük Robotumuz -->
        <div
            id="intro-running-robot"
            class="absolute bottom-[11%] z-30 flex items-end"
            style="left: 4%;"
        >
            <!-- Hız Çizgileri -->
            <div id="robot-speed-lines" class="flex flex-col gap-2 mr-2 mb-16 opacity-90 transition-opacity">
                <span class="w-10 h-1 rounded-full bg-indigo-400 shadow-[0_0_8px_#818cf8]"></span>
                <span class="w-14 h-1 rounded-full bg-white shadow-[0_0_8px_#ffffff]"></span>
                <span class="w-8 h-1 rounded-full bg-amber-300 shadow-[0_0_8px_#fcd34d]"></span>
            </div>
            <div class="relative flex flex-col items-center">
                <img
                    id="intro-robot-img"
                    src="{{ asset('images/ai-robot-mascot.png') }}"
                    alt="AlSepete Robot"
                    class="h-36 sm:h-52 w-auto object-contain drop-shadow-[0_18px_28px_rgba(15,23,42,0.65)] -scale-x-100 robot-running"
                />
                <!-- Zemin Yansıma Gölgesi -->
                <div class="w-24 sm:w-36 h-4 bg-slate-950/45 rounded-full blur-md -mt-3"></div>
            </div>
        </div>

        <!-- Alt Orta Marka & İlerleme Çubuğu (Sahne Üstünde) -->
        <div id="intro-brand-footer" class="absolute bottom-6 left-1/2 -translate-x-1/2 z-30 text-center overflow-hidden px-6 py-2 rounded-2xl">
            <div class="text-3xl sm:text-4xl font-black tracking-tight text-white drop-shadow-lg">
                Al<span class="text-indigo-300">Sepete</span>
            </div>
            <div class="mt-2.5 w-64 sm:w-96 h-1 bg-white/25 rounded-full overflow-hidden mx-auto">
                <div id="alsepete-intro-progress"
                     class="h-full w-full origin-left bg-gradient-to-r from-indigo-400 via-violet-400 to-amber-400"
                     style="transform: scaleX(0);"></div>
            </div>
        </div>
    </div>

    <!-- Alt Vurgu Şeridi -->
    <div class="absolute bottom-0 inset-x-0 h-[4px] z-40 bg-gradient-to-r from-slate-900 via-indigo-500 to-slate-900"></div>
</div>

<script>
(function () {
    const overlay = document.getElementById('alsepete-intro-splash');
    if (!overlay) return;

    if (window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
        overlay.remove();
        return;
    }

    const robotWrap = document.getElementById('intro-running-robot');
    const robotImg = document.getElementById('intro-robot-img');
    const speedLines = document.getElementById('robot-speed-lines');
    const progress = document.getElementById('alsepete-intro-progress');
    const caption = document.getElementById('intro-caption');
    const fly1 = document.getElementById('fly-item-1');
    const fly2 = document.getElementById('fly-item-2');
    const fly3 = document.getElementById('fly-item-3');
    const laser = document.getElementById('checkout-laser');
    const statusPill = document.getElementById('checkout-status-pill');
    const statusText = document.getElementById('checkout-status-text');
    const hologram = document.getElementById('checkout-hologram');
    const brandFooter = document.getElementById('intro-brand-footer');

    let dismissed = false;
    let rafId = null;
    let g1 = false, g2 = false, g3 = false, arrived = false;

    function liftCurtain() {
        if (dismissed) return;
        dismissed = true;
        overlay.classList.remove('translate-y-0');
        overlay.classList.add('-translate-y-full', 'pointer-events-none');
        setTimeout(() => {
            if (rafId) cancelAnimationFrame(rafId);
            overlay.remove();
        }, 340);
    }

    window.__dismissAlSepeteIntro = liftCurtain;

    const startTime = performance.now();
    const runDuration = 1400;
    const totalDuration = 2350;

    function easeOutCubic(x) {
        return 1 - Math.pow(1 - x, 3);
    }

    function frame(now) {
        const t = now - startTime;
        progress.style.transform = `scaleX(${Math.min(1, t / 2150)})`;

        if (t <= runDuration) {
            const pct = easeOutCubic(t / runDuration);
            const leftPos = 4 + pct * 56; // %4 -> %60 (3D kasanın önü)
            robotWrap.style.left = leftPos.toFixed(2) + '%';

            if (!g1 && pct >= 0.22) {
                g1 = true;
                fly1.classList.add('grab-fly');
            }
            if (!g2 && pct >= 0.52) {
                g2 = true;
                fly2.classList.add('grab-fly');
            }
            if (!g3 && pct >= 0.78) {
                g3 = true;
                fly3.classList.add('grab-fly');
            }
        } else if (!arrived) {
            arrived = true;
            robotWrap.style.left = '60%';
            speedLines.style.opacity = '0';
            robotImg.classList.remove('robot-running');
            robotImg.classList.add('robot-arrived');
            laser.classList.add('scanner-flash');
            hologram.classList.add('scale-110', 'border-emerald-400');
            statusPill.className = 'mt-1 inline-flex items-center gap-1 text-[8px] sm:text-[9px] font-black px-2.5 py-0.5 rounded-full bg-emerald-500 text-white shadow';
            statusText.textContent = 'OKUTULDU ✓';
            caption.textContent = 'Ürünler AlSepete kasasında okutuldu — Hoş geldin!';
            brandFooter.classList.add('brand-chrome-flash');
        }

        if (t >= totalDuration) {
            liftCurtain();
            return;
        }

        if (!dismissed) {
            rafId = requestAnimationFrame(frame);
        }
    }

    rafId = requestAnimationFrame(frame);
})();
</script>
