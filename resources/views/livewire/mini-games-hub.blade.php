<div class="pb-16" x-data="{ copiedCode: null }">
    <!-- Hero -->
    <section class="bg-gradient-to-br from-indigo-700 via-violet-700 to-purple-800 text-white py-12 relative overflow-hidden">
        <div class="absolute inset-0 opacity-15 pointer-events-none">
            <div class="absolute -top-16 -right-16 w-80 h-80 rounded-full bg-amber-300 blur-3xl"></div>
            <div class="absolute -bottom-20 -left-12 w-72 h-72 rounded-full bg-indigo-300 blur-3xl"></div>
        </div>
        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10 flex flex-col md:flex-row items-center justify-between gap-6">
            <div class="space-y-2.5 text-center md:text-left">
                <span class="inline-flex items-center gap-2 bg-white/15 border border-white/20 text-xs font-extrabold px-3.5 py-1.5 rounded-full">
                    <i class="fa-solid fa-gamepad text-amber-300"></i> AlSepete Oyun & Ödül Merkezi
                </span>
                <h1 class="text-3xl sm:text-4xl font-black tracking-tight">Günde 1 Oyun Seç, Ödülünü Kap!</h1>
                <p class="text-indigo-100 text-xs sm:text-sm max-w-xl">
                    Her gün 3 mini oyundan <strong>dilediğin 1 tanesini</strong> seçip oynayabilir; sepette geçerli gerçek indirim kuponu veya AlSepete Puan kazanabilirsin.
                </p>
            </div>
            <button type="button" @click="$dispatch('open-lucky-wheel')" class="inline-flex items-center gap-2.5 bg-gradient-to-r from-amber-400 to-orange-500 hover:from-amber-300 hover:to-orange-400 text-slate-950 font-black text-xs sm:text-sm px-6 py-3.5 rounded-2xl shadow-xl transition-transform hover:scale-105 cursor-pointer shrink-0">
                <i class="fa-solid fa-gift text-base"></i>
                <span>3D Şans Çarkını Aç</span>
            </button>
        </div>
    </section>

    <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 -mt-6 relative z-20 space-y-6">
        <!-- Oyun Seçim Kartları -->
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
            <button type="button" wire:click="$set('activeTab', 'scratch')"
                    class="text-left p-5 rounded-2xl border transition-all cursor-pointer {{ $activeTab === 'scratch' ? 'bg-white border-indigo-400 ring-2 ring-indigo-500/25 shadow-lg' : 'bg-white/95 border-slate-200 shadow-sm hover:border-indigo-200' }}">
                <div class="flex items-center justify-between mb-2">
                    <div class="w-11 h-11 rounded-xl bg-gradient-to-br from-amber-400 to-orange-500 text-white flex items-center justify-center text-lg shadow-sm">
                        <i class="fa-solid fa-ticket"></i>
                    </div>
                    @if($todayPlay && $todayPlay['game_key'] === 'scratch')
                        <span class="text-[10px] font-black bg-emerald-100 text-emerald-700 px-2.5 py-0.5 rounded-full">Bugün Seçildi ✓</span>
                    @elseif($todayPlay)
                        <span class="text-[10px] font-bold bg-slate-100 text-slate-500 px-2.5 py-0.5 rounded-full">Yarın Açık</span>
                    @else
                        <span class="text-[10px] font-black bg-amber-100 text-amber-800 px-2.5 py-0.5 rounded-full">%15'e Varan</span>
                    @endif
                </div>
                <div class="font-black text-slate-900 text-sm">1. Kazı Kazan</div>
                <p class="text-xs text-slate-500 mt-0.5">Altın folyo biletlerden 3'ünü kazı, eşleşen ödülü kap!</p>
            </button>

            <button type="button" wire:click="$set('activeTab', 'catch')"
                    class="text-left p-5 rounded-2xl border transition-all cursor-pointer {{ $activeTab === 'catch' ? 'bg-white border-violet-400 ring-2 ring-violet-500/25 shadow-lg' : 'bg-white/95 border-slate-200 shadow-sm hover:border-violet-200' }}">
                <div class="flex items-center justify-between mb-2">
                    <div class="w-11 h-11 rounded-xl bg-gradient-to-br from-indigo-600 to-violet-600 text-white flex items-center justify-center text-lg shadow-sm">
                        <i class="fa-solid fa-robot"></i>
                    </div>
                    @if($todayPlay && $todayPlay['game_key'] === 'catch')
                        <span class="text-[10px] font-black bg-emerald-100 text-emerald-700 px-2.5 py-0.5 rounded-full">Bugün Seçildi ✓</span>
                    @elseif($todayPlay)
                        <span class="text-[10px] font-bold bg-slate-100 text-slate-500 px-2.5 py-0.5 rounded-full">Yarın Açık</span>
                    @else
                        <span class="text-[10px] font-black bg-rose-100 text-rose-700 px-2.5 py-0.5 rounded-full">15 sn Arcade</span>
                    @endif
                </div>
                <div class="font-black text-slate-900 text-sm">2. Robotla Ödül Yakala</div>
                <p class="text-xs text-slate-500 mt-0.5">AlSepete robotunu yönlendir, düşen indirimleri yakala!</p>
            </button>

            <button type="button" wire:click="$set('activeTab', 'memory')"
                    class="text-left p-5 rounded-2xl border transition-all cursor-pointer {{ $activeTab === 'memory' ? 'bg-white border-amber-400 ring-2 ring-amber-500/25 shadow-lg' : 'bg-white/95 border-slate-200 shadow-sm hover:border-amber-200' }}">
                <div class="flex items-center justify-between mb-2">
                    <div class="w-11 h-11 rounded-xl bg-gradient-to-br from-emerald-500 to-teal-600 text-white flex items-center justify-center text-lg shadow-sm">
                        <i class="fa-solid fa-clone"></i>
                    </div>
                    @if($todayPlay && $todayPlay['game_key'] === 'memory')
                        <span class="text-[10px] font-black bg-emerald-100 text-emerald-700 px-2.5 py-0.5 rounded-full">Bugün Seçildi ✓</span>
                    @elseif($todayPlay)
                        <span class="text-[10px] font-bold bg-slate-100 text-slate-500 px-2.5 py-0.5 rounded-full">Yarın Açık</span>
                    @else
                        <span class="text-[10px] font-black bg-indigo-100 text-indigo-700 px-2.5 py-0.5 rounded-full">+35 TL Puan</span>
                    @endif
                </div>
                <div class="font-black text-slate-900 text-sm">3. Ürün Hafıza Kartları</div>
                <p class="text-xs text-slate-500 mt-0.5">Gerçek AlSepete ürün kartlarını en az hamlede eşleştir!</p>
            </button>
        </div>

        @guest
            <div class="bg-amber-50 border border-amber-200 rounded-2xl p-4 flex flex-wrap items-center justify-between gap-3 text-xs text-amber-900">
                <span class="font-bold"><i class="fa-solid fa-circle-info mr-1.5 text-amber-600"></i>Oyun hakkını kullanıp ödülünü hesabına tanımlamak için önce giriş yapmalısın.</span>
                <a href="{{ route('login') }}" class="bg-indigo-600 hover:bg-indigo-700 text-white font-bold px-4 py-2 rounded-xl transition-colors">Giriş Yap</a>
            </div>
        @endguest

        <!-- Bugünkü Tek Oyun Hakkı Kullanıldıysa Ödül & Kilit Özeti -->
        @if($todayPlay)
            <div class="bg-gradient-to-r from-indigo-600 via-violet-600 to-purple-600 text-white rounded-3xl p-6 shadow-xl flex flex-col sm:flex-row items-center justify-between gap-4">
                <div class="space-y-1 text-center sm:text-left">
                    <div class="text-[11px] font-extrabold text-amber-300 uppercase tracking-wider">
                        <i class="fa-solid fa-trophy mr-1"></i> Günlük 1 Oyun Hakkını "{{ $todayPlay['game_label'] }}" Oyununda Kullandın!
                    </div>
                    <div class="text-xl font-black">Kazandığın Ödül: {{ $todayPlay['prize_label'] }}</div>
                    <p class="text-xs text-indigo-100">Yarın tekrar gelip dilediğin başka bir oyunu seçerek yeni ödül kazanabilirsin.</p>
                </div>

                <div class="flex items-center gap-2 shrink-0">
                    @if(!empty($todayPlay['coupon_code']))
                        <span class="font-mono font-black text-sm bg-white text-indigo-700 px-4 py-2 rounded-xl shadow-xs">{{ $todayPlay['coupon_code'] }}</span>
                        <button type="button"
                                @click="navigator.clipboard?.writeText('{{ $todayPlay['coupon_code'] }}'); copiedCode = '{{ $todayPlay['coupon_code'] }}'; setTimeout(() => copiedCode = null, 2000)"
                                class="text-xs font-extrabold bg-amber-400 hover:bg-amber-300 text-slate-950 px-4 py-2 rounded-xl cursor-pointer">
                            <span x-text="copiedCode === '{{ $todayPlay['coupon_code'] }}' ? 'Kopyalandı!' : 'Kopyala'"></span>
                        </button>
                    @else
                        <a href="{{ route('points.index') }}" class="inline-flex items-center gap-1.5 bg-white text-indigo-700 font-extrabold text-xs px-4 py-2.5 rounded-xl hover:bg-indigo-50">
                            Cüzdanımı Gör <i class="fa-solid fa-arrow-right text-[10px]"></i>
                        </a>
                    @endif
                </div>
            </div>
        @endif

        <!-- ============================================================== -->
        <!-- OYUN 1: GERÇEKÇİ ALTIN FOLYO KAZI KAZAN -->
        <!-- ============================================================== -->
        @if($activeTab === 'scratch')
            <div class="bg-white rounded-3xl border border-slate-200 shadow-sm p-6 sm:p-8"
                 x-data="{
                    pool: [
                        { key: 'coupon', title: '%15', sub: 'KUPON', icon: 'fa-ticket', bg: 'from-indigo-600 to-violet-700' },
                        { key: 'points', title: '+25 TL', sub: 'PUAN', icon: 'fa-coins', bg: 'from-amber-500 to-orange-600' },
                        { key: 'gift', title: 'SÜRPRİZ', sub: 'HEDİYE', icon: 'fa-gift', bg: 'from-rose-500 to-pink-600' },
                        { key: 'coupon', title: '%15', sub: 'KUPON', icon: 'fa-ticket', bg: 'from-indigo-600 to-violet-700' },
                        { key: 'points', title: '+25 TL', sub: 'PUAN', icon: 'fa-coins', bg: 'from-amber-500 to-orange-600' },
                        { key: 'vip', title: 'VIP', sub: 'FIRSAT', icon: 'fa-gem', bg: 'from-emerald-500 to-teal-600' },
                        { key: 'coupon', title: '%15', sub: 'KUPON', icon: 'fa-ticket', bg: 'from-indigo-600 to-violet-700' },
                        { key: 'gift', title: 'SÜRPRİZ', sub: 'HEDİYE', icon: 'fa-gift', bg: 'from-rose-500 to-pink-600' },
                        { key: 'points', title: '+25 TL', sub: 'PUAN', icon: 'fa-coins', bg: 'from-amber-500 to-orange-600' }
                    ],
                    cards: [],
                    revealedCount: 0,
                    done: false,
                    init() {
                        const shuffled = [...this.pool].sort(() => Math.random() - 0.5);
                        this.cards = shuffled.map((item, i) => ({ id: i, ...item, open: false }));
                    },
                    scratch(idx) {
                        if (this.done || this.cards[idx].open || this.revealedCount >= 3) return;
                        this.cards[idx].open = true;
                        this.revealedCount++;
                        if (this.revealedCount === 3) {
                            this.done = true;
                            const opened = this.cards.filter(c => c.open).map(c => c.key);
                            const counts = {};
                            opened.forEach(k => counts[k] = (counts[k] || 0) + 1);
                            const matches = Math.max(...Object.values(counts));
                            setTimeout(() => $wire.claimScratchReward(matches), 550);
                        }
                    }
                 }">
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 border-b border-slate-100 pb-4 mb-6">
                    <div>
                        <h2 class="text-xl font-black text-slate-900">Altın Folyo Kazı Kazan — 3 Bilet Seç!</h2>
                        <p class="text-xs text-slate-500">3 eşleşme: <strong>%15 Kupon</strong> • 2 eşleşme: <strong>+25 TL Puan</strong> • Diğer: <strong>%5 Kupon</strong></p>
                    </div>
                    <span class="text-xs font-extrabold bg-amber-50 text-amber-800 border border-amber-200 px-3.5 py-1.5 rounded-xl">
                        Kalan Kazıma: <span x-text="3 - revealedCount">3</span> / 3
                    </span>
                </div>

                @if($todayPlay)
                    <div class="p-10 rounded-2xl bg-slate-50 border border-slate-200 text-center space-y-2">
                        <i class="fa-solid fa-lock text-2xl text-indigo-400"></i>
                        <div class="text-sm font-black text-slate-800">Bugünkü 1 oyun hakkını kullandın!</div>
                        <p class="text-xs text-slate-500">Kazandığın ödülü yukarıdaki karttan hemen kullanabilirsin.</p>
                    </div>
                @else
                    <div class="grid grid-cols-3 gap-3.5 sm:gap-5 max-w-lg mx-auto">
                        <template x-for="(card, idx) in cards" :key="card.id">
                            <button type="button" @click="scratch(idx)"
                                    :class="card.open ? 'bg-white border-indigo-300 shadow-inner scale-95' : 'border-amber-300/80 hover:scale-105 shadow-[0_12px_25px_-8px_rgba(79,70,229,0.45)]'"
                                    class="aspect-square rounded-2xl border-2 relative overflow-hidden flex flex-col items-center justify-center transition-all duration-300 cursor-pointer select-none">
                                <!-- Kapalı Altın-Mor Metalik Folyo Yüzey -->
                                <template x-if="!card.open">
                                    <div class="absolute inset-0 bg-gradient-to-br from-indigo-700 via-violet-600 to-amber-500 flex flex-col items-center justify-center p-3">
                                        <div class="absolute inset-0 opacity-25" style="background-image: repeating-linear-gradient(45deg, rgba(255,255,255,0.25) 0px, rgba(255,255,255,0.25) 6px, transparent 6px, transparent 14px);"></div>
                                        <div class="relative z-10 w-11 h-11 rounded-full bg-white/20 backdrop-blur-xs border border-white/40 flex items-center justify-center text-amber-200 text-lg mb-1.5 shadow">
                                            <i class="fa-solid fa-wand-magic-sparkles"></i>
                                        </div>
                                        <span class="relative z-10 text-[11px] font-black tracking-widest text-white uppercase drop-shadow">KAZI</span>
                                    </div>
                                </template>
                                <!-- Açık Gerçekçi Ödül Kartı -->
                                <template x-if="card.open">
                                    <div class="w-full h-full p-2.5 flex flex-col items-center justify-center text-white bg-gradient-to-br" :class="card.bg">
                                        <div class="w-10 h-10 rounded-xl bg-white/20 flex items-center justify-center text-lg mb-1.5">
                                            <i class="fa-solid" :class="card.icon"></i>
                                        </div>
                                        <div class="text-base sm:text-lg font-black leading-none" x-text="card.title"></div>
                                        <div class="text-[10px] font-bold tracking-wider opacity-90 mt-1" x-text="card.sub"></div>
                                    </div>
                                </template>
                            </button>
                        </template>
                    </div>
                @endif
            </div>
        @endif

        <!-- ============================================================== -->
        <!-- OYUN 2: ROBOTLA ÖDÜL YAKALA (15 SN ARCADE) -->
        <!-- ============================================================== -->
        @if($activeTab === 'catch')
            <div class="bg-white rounded-3xl border border-slate-200 shadow-sm p-6 sm:p-8"
                 x-data="{
                    running: false,
                    finished: false,
                    score: 0,
                    timeLeft: 15,
                    robotX: 50,
                    items: [],
                    nextId: 1,
                    loopId: null,
                    spawnId: null,
                    timerId: null,
                    startGame() {
                        this.running = true;
                        this.finished = false;
                        this.score = 0;
                        this.timeLeft = 15;
                        this.items = [];
                        this.spawnId = setInterval(() => {
                            const r = Math.random();
                            const type = r < 0.20 ? 'bomb' : (r < 0.44 ? 'coupon' : 'coin');
                            this.items.push({
                                id: this.nextId++,
                                x: 10 + Math.random() * 80,
                                y: 0,
                                speed: 1.7 + Math.random() * 1.5,
                                type,
                                label: type === 'bomb' ? '-2' : (type === 'coupon' ? '%15' : '+TL')
                            });
                        }, 460);
                        this.loopId = setInterval(() => {
                            this.items = this.items.filter(it => {
                                it.y += it.speed;
                                if (it.y >= 72 && it.y <= 92 && Math.abs(it.x - this.robotX) <= 13) {
                                    if (it.type === 'bomb') this.score = Math.max(0, this.score - 2);
                                    else if (it.type === 'coupon') this.score += 3;
                                    else this.score += 1;
                                    return false;
                                }
                                return it.y < 100;
                            });
                        }, 40);
                        this.timerId = setInterval(() => {
                            this.timeLeft--;
                            if (this.timeLeft <= 0) this.stopGame();
                        }, 1000);
                    },
                    stopGame() {
                        this.running = false;
                        this.finished = true;
                        clearInterval(this.loopId);
                        clearInterval(this.spawnId);
                        clearInterval(this.timerId);
                        $wire.claimCatchReward(this.score);
                    },
                    moveMouse(e) {
                        if (!this.running) return;
                        const rect = e.currentTarget.getBoundingClientRect();
                        const pct = ((e.clientX - rect.left) / rect.width) * 100;
                        this.robotX = Math.max(8, Math.min(92, pct));
                    }
                 }"
                 @keydown.window.arrow-left="if(running) robotX = Math.max(8, robotX - 7)"
                 @keydown.window.arrow-right="if(running) robotX = Math.min(92, robotX + 7)">
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 border-b border-slate-100 pb-4 mb-5">
                    <div>
                        <h2 class="text-xl font-black text-slate-900">AlSepete Robotuyla Ödül Yakala! (15 Saniye)</h2>
                        <p class="text-xs text-slate-500">Altın Puan: +1 • Mor Kupon: +3 • Kırmızı Bomba: -2 | 15+ skor: <strong>%15 Kupon</strong>, 8–14: <strong>%10 Kupon</strong></p>
                    </div>
                    <div class="flex items-center gap-2">
                        <span class="text-xs font-black bg-indigo-50 text-indigo-700 px-3 py-1.5 rounded-xl">Skor: <span x-text="score">0</span></span>
                        <span class="text-xs font-black bg-rose-50 text-rose-600 px-3 py-1.5 rounded-xl"><i class="fa-solid fa-stopwatch mr-1"></i><span x-text="timeLeft">15</span>s</span>
                    </div>
                </div>

                @if($todayPlay)
                    <div class="p-10 rounded-2xl bg-slate-50 border border-slate-200 text-center space-y-2">
                        <i class="fa-solid fa-lock text-2xl text-indigo-400"></i>
                        <div class="text-sm font-black text-slate-800">Bugünkü 1 oyun hakkını kullandın!</div>
                        <p class="text-xs text-slate-500">Kazandığın ödülü yukarıdaki karttan hemen kullanabilirsin.</p>
                    </div>
                @else
                    <div @mousemove="moveMouse($event)"
                         class="relative w-full h-96 rounded-3xl bg-gradient-to-b from-slate-900 via-indigo-950 to-purple-950 overflow-hidden select-none border-2 border-indigo-400/40 shadow-2xl">
                        <!-- Arka Plan Işık Izgarası -->
                        <div class="absolute inset-0 opacity-15 pointer-events-none" style="background-image: radial-gradient(circle at 2px 2px, rgba(255,255,255,0.45) 1px, transparent 0); background-size: 28px 28px;"></div>

                        <!-- Başlat Ekranı -->
                        <div x-show="!running && !finished" class="absolute inset-0 z-20 flex flex-col items-center justify-center bg-slate-950/60 backdrop-blur-xs text-white p-6 text-center space-y-4">
                            <img src="{{ asset('images/ai-robot-mascot.png') }}" alt="AlSepete Robot" class="h-24 w-auto object-contain drop-shadow-2xl animate-bounce">
                            <div class="text-lg font-black">Farenle veya Ok Tuşlarıyla Robotumuzu Yönlendir!</div>
                            <button type="button" @click="startGame()" class="bg-gradient-to-r from-amber-400 to-orange-500 hover:opacity-95 text-slate-950 font-black text-sm px-7 py-3 rounded-2xl shadow-xl cursor-pointer">
                                <i class="fa-solid fa-play mr-1.5"></i> Oyunu Başlat
                            </button>
                        </div>

                        <!-- Düşen Gerçekçi 3D Ödül Rozetleri -->
                        <template x-for="it in items" :key="it.id">
                            <div class="absolute -translate-x-1/2 pointer-events-none"
                                 :style="`left: ${it.x}%; top: ${it.y}%;`">
                                <template x-if="it.type === 'coupon'">
                                    <div class="px-2.5 py-1.5 rounded-xl bg-gradient-to-br from-violet-500 to-indigo-600 border-2 border-white/80 text-white font-black text-xs shadow-[0_0_16px_rgba(139,92,246,0.9)] flex items-center gap-1">
                                        <i class="fa-solid fa-ticket text-amber-300"></i> %15
                                    </div>
                                </template>
                                <template x-if="it.type === 'coin'">
                                    <div class="w-10 h-10 rounded-full bg-gradient-to-br from-amber-300 via-amber-400 to-orange-500 border-2 border-white text-slate-950 font-black text-[11px] shadow-[0_0_14px_rgba(251,191,36,0.9)] flex items-center justify-center">
                                        <i class="fa-solid fa-coins"></i>
                                    </div>
                                </template>
                                <template x-if="it.type === 'bomb'">
                                    <div class="w-10 h-10 rounded-full bg-gradient-to-br from-rose-500 to-red-700 border-2 border-rose-200 text-white font-black text-sm shadow-[0_0_16px_rgba(244,63,94,0.9)] flex items-center justify-center">
                                        <i class="fa-solid fa-bomb"></i>
                                    </div>
                                </template>
                            </div>
                        </template>

                        <!-- AlSepete 3D Robot Yakalayıcı -->
                        <div class="absolute bottom-2 -translate-x-1/2 pointer-events-none flex flex-col items-center transition-all duration-75"
                             :style="`left: ${robotX}%;`">
                            <div class="w-20 h-3 rounded-full bg-indigo-400/40 blur-md -mb-2"></div>
                            <img src="{{ asset('images/ai-robot-mascot.png') }}" alt="AlSepete Robot" class="h-20 sm:h-24 w-auto object-contain drop-shadow-[0_10px_20px_rgba(99,102,241,0.75)]">
                        </div>
                    </div>
                @endif
            </div>
        @endif

        <!-- ============================================================== -->
        <!-- OYUN 3: GERÇEK ÜRÜN FOTOĞRAFLI HAFIZA KARTLARI -->
        <!-- ============================================================== -->
        @if($activeTab === 'memory')
            <div class="bg-white rounded-3xl border border-slate-200 shadow-sm p-6 sm:p-8"
                 x-data="{
                    source: @js($memoryItems),
                    cards: [],
                    flipped: [],
                    moves: 0,
                    matchedPairs: 0,
                    locked: false,
                    init() {
                        const doubled = [];
                        this.source.forEach((item, idx) => {
                            doubled.push({ pairId: idx, name: item.name, image: item.image });
                            doubled.push({ pairId: idx, name: item.name, image: item.image });
                        });
                        this.cards = doubled.sort(() => Math.random() - 0.5).map((c, i) => ({ id: i, ...c, open: false, matched: false }));
                    },
                    flip(idx) {
                        const card = this.cards[idx];
                        if (this.locked || card.open || card.matched) return;
                        card.open = true;
                        this.flipped.push(idx);
                        if (this.flipped.length === 2) {
                            this.moves++;
                            this.locked = true;
                            const [a, b] = this.flipped;
                            if (this.cards[a].pairId === this.cards[b].pairId) {
                                this.cards[a].matched = true;
                                this.cards[b].matched = true;
                                this.matchedPairs++;
                                this.flipped = [];
                                this.locked = false;
                                if (this.matchedPairs === this.source.length) {
                                    setTimeout(() => $wire.claimMemoryReward(this.moves), 450);
                                }
                            } else {
                                setTimeout(() => {
                                    this.cards[a].open = false;
                                    this.cards[b].open = false;
                                    this.flipped = [];
                                    this.locked = false;
                                }, 700);
                            }
                        }
                    }
                 }">
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 border-b border-slate-100 pb-4 mb-6">
                    <div>
                        <h2 class="text-xl font-black text-slate-900">Gerçek Ürün Hafıza Kartları — 6 Çifti Bul!</h2>
                        <p class="text-xs text-slate-500">≤10 hamle: <strong>+35 TL Puan</strong> • 11–14 hamle: <strong>%10 Kupon</strong> • 15+: <strong>%5 Kupon</strong></p>
                    </div>
                    <div class="flex items-center gap-2">
                        <span class="text-xs font-black bg-amber-50 text-amber-800 px-3 py-1.5 rounded-xl">Hamle: <span x-text="moves">0</span></span>
                        <span class="text-xs font-black bg-emerald-50 text-emerald-700 px-3 py-1.5 rounded-xl">Eşleşen: <span x-text="matchedPairs">0</span>/6</span>
                    </div>
                </div>

                @if($todayPlay)
                    <div class="p-10 rounded-2xl bg-slate-50 border border-slate-200 text-center space-y-2">
                        <i class="fa-solid fa-lock text-2xl text-indigo-400"></i>
                        <div class="text-sm font-black text-slate-800">Bugünkü 1 oyun hakkını kullandın!</div>
                        <p class="text-xs text-slate-500">Kazandığın ödülü yukarıdaki karttan hemen kullanabilirsin.</p>
                    </div>
                @else
                    <div class="grid grid-cols-3 sm:grid-cols-4 gap-3.5 max-w-2xl mx-auto">
                        <template x-for="(card, idx) in cards" :key="card.id">
                            <button type="button" @click="flip(idx)"
                                    :class="card.matched ? 'border-emerald-400 ring-2 ring-emerald-400/40 bg-emerald-50/40 scale-95' : (card.open ? 'border-indigo-400 bg-white shadow-lg' : 'border-indigo-800 bg-gradient-to-br from-indigo-700 via-violet-700 to-purple-800 hover:scale-105 shadow-md')"
                                    class="aspect-square rounded-2xl border-2 overflow-hidden relative flex flex-col items-center justify-center transition-all duration-300 cursor-pointer p-2">
                                <!-- Kapalı Kart Arkası -->
                                <template x-if="!card.open && !card.matched">
                                    <div class="flex flex-col items-center justify-center text-white">
                                        <div class="w-10 h-10 rounded-xl bg-white/15 border border-white/25 flex items-center justify-center text-amber-300 text-lg mb-1">
                                            <i class="fa-solid fa-basket-shopping"></i>
                                        </div>
                                        <span class="text-[10px] font-black tracking-widest uppercase opacity-90">AlSepete</span>
                                    </div>
                                </template>
                                <!-- Açık Gerçek Ürün Kartı -->
                                <template x-if="card.open || card.matched">
                                    <div class="w-full h-full flex flex-col items-center justify-between">
                                        <div class="flex-1 w-full rounded-xl bg-slate-50 overflow-hidden flex items-center justify-center p-1">
                                            <img :src="card.image" :alt="card.name" class="w-full h-full object-contain">
                                        </div>
                                        <span class="text-[10px] font-extrabold text-slate-800 line-clamp-1 mt-1" x-text="card.name"></span>
                                    </div>
                                </template>
                            </button>
                        </template>
                    </div>
                @endif
            </div>
        @endif
    </div>
</div>
