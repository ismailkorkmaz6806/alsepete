<div>
    <!-- SOL ALT KÖŞE: BİR ELİNDE ŞANS ÇARKI, DİĞER ELİNDE OYUN KOLU TUTAN 3D ROBOT -->
    @if(! $isOpen)
        <div class="fixed bottom-4 left-4 sm:bottom-6 sm:left-6 z-40 flex flex-col items-start pointer-events-none">
            <!-- Konuşma Balonu -->
            <div class="pointer-events-auto mb-1 ml-2 bg-white/95 backdrop-blur-md px-3.5 py-1.5 rounded-2xl shadow-xl border border-indigo-100 text-slate-800 text-xs font-bold flex items-center gap-2 animate-bounce duration-1000 select-none">
                <button type="button" wire:click="openModal" class="text-indigo-600 hover:text-indigo-800 font-extrabold flex items-center gap-1 cursor-pointer">
                    <span>🎡 Çark</span>
                </button>
                <span class="text-slate-300">|</span>
                <a href="{{ route('games.index') }}" class="text-violet-600 hover:text-violet-800 font-extrabold flex items-center gap-1">
                    <span>🎮 Oyunlar</span>
                </a>
                <span class="w-2 h-2 rounded-full bg-amber-400 animate-pulse"></span>
            </div>

            <!-- İki Elinde Gerçekçi Oyun Kolu ve 3D Çark Tutan Maskot -->
            <div class="pointer-events-auto group relative flex flex-col items-center justify-center p-1 transition-all duration-300 hover:scale-110 active:scale-95 select-none">
                <!-- Arka Parıltı -->
                <div class="absolute inset-0 bg-violet-500/20 blur-2xl rounded-full scale-110 group-hover:bg-indigo-600/35 transition-all pointer-events-none"></div>

                <!-- Gerçek 3D Maskot Görseli (Sepetsiz, Elinde PS5 Kol + 3D Çark) -->
                <div class="relative">
                    <img
                        src="{{ asset('images/robot-wheel-gamepad.png') }}"
                        alt="AlSepete Oyun & Çark Robotu"
                        class="relative h-28 sm:h-32 w-auto object-contain drop-shadow-2xl transition-transform duration-300 group-hover:-translate-y-1.5 select-none"
                    />
                    <!-- Sol Yarı (Oyun Kolu): Oyun Merkezine Gider -->
                    <a
                        href="{{ route('games.index') }}"
                        title="Oyun Merkezine Git"
                        aria-label="Oyun Merkezine Git"
                        class="absolute inset-y-0 left-0 w-1/2 z-20 cursor-pointer"
                    ></a>
                    <!-- Sağ Yarı (Şans Çarkı): 3D Şans Çarkını Açar -->
                    <button
                        type="button"
                        wire:click="openModal"
                        title="Şans Çarkını Çevir"
                        aria-label="Şans Çarkını Çevir"
                        class="absolute inset-y-0 right-0 w-1/2 z-20 cursor-pointer focus:outline-none"
                    ></button>
                </div>

                <!-- Alt Rozet Etiketi -->
                <button
                    type="button"
                    wire:click="openModal"
                    class="absolute -bottom-1.5 left-1/2 -translate-x-1/2 z-30 bg-gradient-to-r from-indigo-700 via-violet-600 to-amber-500 text-white text-[10px] font-black px-3 py-0.5 rounded-full shadow-lg border border-white/40 tracking-wider uppercase whitespace-nowrap flex items-center gap-1 cursor-pointer"
                >
                    <i class="fa-solid fa-gamepad text-[9px] text-amber-200"></i>
                    <span>Çark & Oyunlar</span>
                </button>
            </div>
        </div>
    @endif

    @if($isOpen)
        <div
            class="fixed inset-0 z-50 bg-slate-950/75 backdrop-blur-sm flex items-center justify-center p-4 overflow-y-auto"
            x-data="{
                copied: false,
                spinning: false,
                revealed: {{ $alreadySpunToday && $wheelRotation === 0 ? 'true' : 'false' }},
                spinTimer: null,
                onSpinStarted() {
                    this.spinning = true;
                    this.revealed = false;
                    clearTimeout(this.spinTimer);
                    this.spinTimer = setTimeout(() => {
                        this.spinning = false;
                        this.revealed = true;
                    }, 3900);
                }
            }"
            @wheel-spin-started.window="onSpinStarted()"
        >
            <div class="bg-gradient-to-b from-white via-white to-indigo-50/60 rounded-[2rem] max-w-xl w-full p-6 sm:p-8 shadow-[0_30px_80px_-15px_rgba(49,46,129,0.55)] border border-indigo-100 relative overflow-hidden my-auto">
                <!-- Arka Plan Parıltı Efektleri -->
                <div class="absolute -top-24 -right-24 w-64 h-64 rounded-full bg-indigo-500/10 blur-3xl pointer-events-none"></div>
                <div class="absolute -bottom-24 -left-24 w-64 h-64 rounded-full bg-violet-500/15 blur-3xl pointer-events-none"></div>

                <button type="button" wire:click="closeModal" class="absolute top-4 right-4 z-20 w-9 h-9 rounded-full bg-slate-100 hover:bg-indigo-100 text-slate-500 hover:text-indigo-700 flex items-center justify-center transition-colors cursor-pointer">
                    <i class="fa-solid fa-xmark text-sm"></i>
                </button>

                <div class="text-center space-y-1.5 mb-4 relative z-10">
                    <span class="inline-flex items-center gap-1.5 bg-gradient-to-r from-indigo-600 to-violet-600 text-white text-[10px] font-black uppercase tracking-widest px-3.5 py-1 rounded-full shadow-sm">
                        <i class="fa-solid fa-sparkles text-amber-300"></i> AlSepete Günlük Şans Çarkı
                    </span>
                    <h3 class="text-2xl sm:text-3xl font-black text-slate-900 tracking-tight">Çevir, Anında Kazan!</h3>
                    <p class="text-xs sm:text-sm text-slate-500">Her gün 1 kez çevir; gerçek indirim kuponu veya AlSepete Puan anında hesabına yüklensin.</p>
                </div>

                <!-- 3D Büyük SVG Şans Çarkı -->
                <div class="relative w-[320px] h-[320px] sm:w-[390px] sm:h-[390px] mx-auto my-3 flex items-center justify-center select-none">
                    <!-- Zemin 3D Gölge -->
                    <div class="absolute -bottom-3 w-56 h-7 bg-indigo-950/25 rounded-full blur-xl"></div>

                    <!-- 3D Üst İşaretçi (Pointer) -->
                    <div class="absolute -top-3 left-1/2 -translate-x-1/2 z-30 drop-shadow-[0_6px_8px_rgba(15,23,42,0.45)]">
                        <svg width="44" height="50" viewBox="0 0 44 50" fill="none">
                            <defs>
                                <linearGradient id="ptrGrad" x1="22" y1="0" x2="22" y2="48" gradientUnits="userSpaceOnUse">
                                    <stop offset="0%" stop-color="#fde68a"/>
                                    <stop offset="50%" stop-color="#f59e0b"/>
                                    <stop offset="100%" stop-color="#b45309"/>
                                </linearGradient>
                            </defs>
                            <path d="M22 48L5 15C3 10 6.5 3 12.5 3H31.5C37.5 3 41 10 39 15L22 48Z" fill="url(#ptrGrad)" stroke="#ffffff" stroke-width="3"/>
                            <circle cx="22" cy="14" r="5" fill="#ffffff" opacity="0.9"/>
                        </svg>
                    </div>

                    <!-- Dış 3D Metalik Çerçeve & Işıklı LED Çiviler -->
                    <div class="w-full h-full rounded-full p-3.5 sm:p-4 bg-gradient-to-b from-indigo-900 via-violet-950 to-slate-950 shadow-[0_22px_45px_-10px_rgba(49,46,129,0.6),inset_0_4px_10px_rgba(255,255,255,0.28),inset_0_-8px_16px_rgba(0,0,0,0.65)] relative flex items-center justify-center">
                        <!-- 12 LED Işık Noktası -->
                        @for($b = 0; $b < 12; $b++)
                            @php
                                $rad = deg2rad($b * 30 - 90);
                                $bx = 50 + (47.5 * cos($rad));
                                $by = 50 + (47.5 * sin($rad));
                            @endphp
                            <span
                                class="absolute w-2.5 h-2.5 rounded-full -translate-x-1/2 -translate-y-1/2 {{ $b % 2 === 0 ? 'bg-amber-300 shadow-[0_0_8px_#fcd34d]' : 'bg-indigo-200 shadow-[0_0_6px_#c7d2fe]' }}"
                                style="left: {{ number_format($bx, 2, '.', '') }}%; top: {{ number_format($by, 2, '.', '') }}%;"
                            ></span>
                        @endfor

                        <!-- Dönen 3D Çark Gövdesi -->
                        <div
                            class="w-full h-full rounded-full relative overflow-hidden shadow-[inset_0_0_24px_rgba(0,0,0,0.45)]"
                            style="transform: rotate({{ $wheelRotation }}deg); transition: transform 3.8s cubic-bezier(0.12, 0.85, 0.18, 1);"
                        >
                            <svg viewBox="0 0 400 400" class="w-full h-full block">
                                <defs>
                                    @foreach($prizes as $idx => $p)
                                        <linearGradient id="sliceGrad{{ $idx }}" x1="0%" y1="0%" x2="100%" y2="100%">
                                            <stop offset="0%" stop-color="{{ $p['from'] }}"/>
                                            <stop offset="100%" stop-color="{{ $p['to'] }}"/>
                                        </linearGradient>
                                    @endforeach
                                    <radialGradient id="wheelGloss" cx="35%" cy="28%" r="70%">
                                        <stop offset="0%" stop-color="#ffffff" stop-opacity="0.30"/>
                                        <stop offset="45%" stop-color="#ffffff" stop-opacity="0.06"/>
                                        <stop offset="100%" stop-color="#0f172a" stop-opacity="0.26"/>
                                    </radialGradient>
                                </defs>

                                @foreach($prizes as $idx => $p)
                                    @php
                                        $startAngle = deg2rad($idx * 60 - 90);
                                        $endAngle = deg2rad(($idx + 1) * 60 - 90);
                                        $r = 198;
                                        $x1 = 200 + $r * cos($startAngle);
                                        $y1 = 200 + $r * sin($startAngle);
                                        $x2 = 200 + $r * cos($endAngle);
                                        $y2 = 200 + $r * sin($endAngle);
                                        $midDeg = $idx * 60 + 30;
                                    @endphp
                                    <path
                                        d="M 200 200 L {{ number_format($x1, 2, '.', '') }} {{ number_format($y1, 2, '.', '') }} A {{ $r }} {{ $r }} 0 0 1 {{ number_format($x2, 2, '.', '') }} {{ number_format($y2, 2, '.', '') }} Z"
                                        fill="url(#sliceGrad{{ $idx }})"
                                        stroke="rgba(255,255,255,0.45)"
                                        stroke-width="2.5"
                                    />
                                    <g transform="rotate({{ $midDeg }} 200 200)">
                                        <text
                                            x="200"
                                            y="74"
                                            text-anchor="middle"
                                            fill="#ffffff"
                                            font-size="26"
                                            font-weight="900"
                                            font-family="Plus Jakarta Sans, sans-serif"
                                            style="filter: drop-shadow(0 2px 3px rgba(15,23,42,0.45));"
                                        >{{ $p['title'] }}</text>
                                        <text
                                            x="200"
                                            y="98"
                                            text-anchor="middle"
                                            fill="#fef3c7"
                                            font-size="11.5"
                                            font-weight="800"
                                            letter-spacing="1.2"
                                            font-family="Plus Jakarta Sans, sans-serif"
                                        >{{ $p['sub'] }}</text>
                                    </g>
                                @endforeach

                                <!-- 3D Parlaklık & Derinlik Katmanı -->
                                <circle cx="200" cy="200" r="198" fill="url(#wheelGloss)" pointer-events="none"/>
                                <circle cx="200" cy="200" r="196" fill="none" stroke="rgba(255,255,255,0.35)" stroke-width="4" pointer-events="none"/>
                            </svg>
                        </div>

                        <!-- 3D Merkez Buton / Göbek -->
                        <button
                            type="button"
                            @if(auth()->check() && ! $alreadySpunToday) wire:click="spin" @endif
                            class="absolute z-20 w-20 h-20 sm:w-24 sm:h-24 rounded-full bg-gradient-to-b from-white via-indigo-50 to-indigo-200 border-4 border-indigo-900 shadow-[0_10px_22px_rgba(15,23,42,0.5),inset_0_3px_5px_rgba(255,255,255,0.9)] flex flex-col items-center justify-center transition-transform hover:scale-105 active:scale-95 {{ auth()->check() && ! $alreadySpunToday ? 'cursor-pointer' : 'cursor-default' }}"
                        >
                            <i class="fa-solid fa-basket-shopping text-indigo-600 text-lg sm:text-xl mb-0.5"></i>
                            <span class="text-[10px] sm:text-[11px] font-black tracking-wider text-indigo-950 uppercase" x-text="spinning ? 'DÖNÜYOR' : (revealed ? 'KAZANDIN' : 'ÇEVİR')">
                                {{ $alreadySpunToday ? 'KAZANDIN' : 'ÇEVİR' }}
                            </span>
                        </button>
                    </div>
                </div>

                <!-- Alt Aksiyon / Kazanılan Ödül -->
                <div class="mt-5 relative z-10">
                    @guest
                        <a href="{{ route('login') }}" class="w-full inline-flex items-center justify-center gap-2 bg-gradient-to-r from-indigo-600 to-violet-600 hover:from-indigo-700 hover:to-violet-700 text-white font-black text-sm py-3.5 px-5 rounded-2xl shadow-lg shadow-indigo-500/30 transition-all">
                            <i class="fa-solid fa-right-to-bracket"></i> Çevirmek İçin Giriş Yap
                        </a>
                    @else
                        @if($wonPrize)
                            <div x-show="spinning" x-cloak class="p-4 rounded-2xl bg-indigo-50 border border-indigo-200 text-indigo-700 text-center font-extrabold text-sm flex items-center justify-center gap-2.5">
                                <i class="fa-solid fa-circle-notch fa-spin"></i>
                                <span>Çark dönüyor, bol şans...</span>
                            </div>

                            <div x-show="revealed" x-transition x-cloak class="p-4 sm:p-5 rounded-2xl bg-gradient-to-r from-indigo-600 to-violet-600 text-white text-center space-y-2.5 shadow-lg shadow-indigo-500/25">
                                <div class="text-[11px] font-extrabold text-amber-300 uppercase tracking-widest">
                                    <i class="fa-solid fa-trophy mr-1"></i> Tebrikler! Bugünkü Ödülün
                                </div>
                                <div class="text-xl font-black">{{ $wonPrize['label'] }}</div>

                                @if(!empty($wonPrize['coupon_code']))
                                    <div class="flex items-center justify-center gap-2 pt-1">
                                        <span class="font-mono font-black text-sm bg-white text-indigo-700 px-4 py-1.5 rounded-xl shadow-xs">
                                            {{ $wonPrize['coupon_code'] }}
                                        </span>
                                        <button
                                            type="button"
                                            @click="navigator.clipboard?.writeText('{{ $wonPrize['coupon_code'] }}'); copied = true; setTimeout(() => copied = false, 2000)"
                                            class="text-xs font-extrabold bg-amber-400 hover:bg-amber-300 text-slate-900 px-3.5 py-1.5 rounded-xl cursor-pointer transition-colors"
                                        >
                                            <span x-text="copied ? 'Kopyalandı!' : 'Kopyala'"></span>
                                        </button>
                                    </div>
                                    <p class="text-[11px] text-indigo-100">Sepet ekranında 7 gün boyunca 100 TL üzeri alışverişlerde kullanabilirsin.</p>
                                @else
                                    <p class="text-xs text-indigo-100">Puanın AlSepete Puan Cüzdanına anında eklendi!</p>
                                    <a href="{{ route('points.index') }}" class="inline-flex items-center gap-1.5 text-xs font-extrabold bg-white text-indigo-700 px-4 py-1.5 rounded-xl hover:bg-indigo-50 transition-colors">
                                        Cüzdanımı Gör <i class="fa-solid fa-arrow-right text-[10px]"></i>
                                    </a>
                                @endif
                            </div>
                        @else
                            <button
                                type="button"
                                wire:click="spin"
                                wire:loading.attr="disabled"
                                class="w-full bg-gradient-to-r from-indigo-600 via-violet-600 to-purple-600 hover:from-indigo-700 hover:to-purple-700 text-white font-black text-sm py-4 px-5 rounded-2xl shadow-xl shadow-indigo-500/30 transition-all flex items-center justify-center gap-2.5 cursor-pointer disabled:opacity-50"
                            >
                                <i class="fa-solid fa-sparkles text-amber-300"></i>
                                <span wire:loading.remove>Şans Çarkını Çevir!</span>
                                <span wire:loading>Çark Dönüyor...</span>
                            </button>
                        @endif
                    @endguest
                </div>
            </div>
        </div>
    @endif
</div>
