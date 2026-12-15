<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>AlSepete - {{ __('Güvenli ve Modern Çok Satıcılı Alışveriş') }}</title>
    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, sans-serif;
        }
        [x-cloak] { display: none !important; }
    </style>
    @livewireStyles
</head>
<body class="bg-[#fafafa] text-[#333333] min-h-screen antialiased flex flex-col selection:bg-[#f27a1a] selection:text-white">

    <!-- Ortak Header, Mega Menü & Dil Seçici -->
    @include('layouts.navigation')

    @php
        $categoryVisuals = [
            'elektronik' => 'https://images.unsplash.com/photo-1518770660439-4636190af475?w=400&auto=format&fit=crop&q=80',
            'moda-giyim' => 'https://images.unsplash.com/photo-1445205170230-053b83016050?w=400&auto=format&fit=crop&q=80',
            'ev-yasam' => 'https://images.unsplash.com/photo-1583847268964-b28dc8f51f92?w=400&auto=format&fit=crop&q=80',
            'spor-outdoor' => 'https://images.unsplash.com/photo-1517838277536-f5f99be501cd?w=400&auto=format&fit=crop&q=80',
            'kozmetik-kisisel-bakim' => 'https://images.unsplash.com/photo-1596462502278-27bfdc403348?w=400&auto=format&fit=crop&q=80',
        ];
    @endphp

    <!-- Ana İçerik -->
    <main class="max-w-[1280px] mx-auto px-4 sm:px-6 lg:px-8 py-5 space-y-8 flex-1 w-full">

        <!-- 1. Hızlı Dairesel Kategori Şeridi (Trendyol / Hepsiburada Çizgisi) -->
        <section class="bg-white border border-[#e6e6e6] rounded-lg px-4 py-3.5">
            <div class="flex items-center justify-between sm:justify-start gap-5 sm:gap-7 overflow-x-auto pb-1">
                <a href="#cok-satanlar" class="group flex flex-col items-center gap-1.5 shrink-0 w-[76px] text-center">
                    <div class="w-14 h-14 rounded-full border-2 border-[#f27a1a] bg-orange-50 flex items-center justify-center text-[#f27a1a] text-lg transition-transform group-hover:scale-105">
                        <i class="fa-solid fa-fire"></i>
                    </div>
                    <span class="text-[11px] font-semibold text-[#333333] group-hover:text-[#f27a1a] leading-tight line-clamp-2">{{ __('Çok Satanlar') }}</span>
                </a>

                <a href="#yeni-gelenler" class="group flex flex-col items-center gap-1.5 shrink-0 w-[76px] text-center">
                    <div class="w-14 h-14 rounded-full border-2 border-[#e6e6e6] group-hover:border-[#f27a1a] bg-[#f5f5f5] flex items-center justify-center text-[#222222] group-hover:text-[#f27a1a] text-lg transition-all">
                        <i class="fa-solid fa-bolt"></i>
                    </div>
                    <span class="text-[11px] font-semibold text-[#333333] group-hover:text-[#f27a1a] leading-tight line-clamp-2">{{ __('Yeni Gelenler') }}</span>
                </a>

                @foreach($categories as $cat)
                    @php
                        $thumb = $categoryVisuals[$cat->slug] ?? 'https://images.unsplash.com/photo-1523275335684-37898b6baf30?w=400&auto=format&fit=crop&q=80';
                    @endphp
                    <a href="{{ route('categories.show', $cat->slug) }}" class="group flex flex-col items-center gap-1.5 shrink-0 w-[84px] text-center">
                        <div class="w-14 h-14 rounded-full border-2 border-[#e6e6e6] group-hover:border-[#f27a1a] overflow-hidden bg-[#f8f8f8] transition-colors">
                            <img src="{{ $thumb }}" alt="{{ $cat->name }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-200">
                        </div>
                        <span class="text-[11px] font-semibold text-[#333333] group-hover:text-[#f27a1a] leading-tight line-clamp-2">
                            {{ __($cat->name) }}
                        </span>
                    </a>
                @endforeach
            </div>
        </section>

        <!-- 2. Kampanya & Merchandising Vitrini (8 Sütun Ana Slider + 4 Sütun Yan Kartlar) -->
        <section class="grid grid-cols-1 lg:grid-cols-12 gap-4">
            <!-- Sol 8 Sütun: Ana Kampanya Slider -->
            <div x-data="{
                    activeSlide: 0,
                    slidesCount: 3,
                    timer: null,
                    startTimer() {
                        this.timer = setInterval(() => {
                            this.activeSlide = (this.activeSlide + 1) % this.slidesCount;
                        }, 5500);
                    },
                    stopTimer() {
                        clearInterval(this.timer);
                    }
                 }"
                 x-init="startTimer()"
                 @mouseenter="stopTimer()"
                 @mouseleave="startTimer()"
                 class="lg:col-span-8 relative rounded-xl overflow-hidden border border-[#e6e6e6] bg-[#1a1a1a] min-h-[280px] sm:min-h-[320px]">

                <!-- Slayt 1 -->
                <div x-show="activeSlide === 0"
                     x-transition:enter="transition ease-out duration-300"
                     x-transition:enter-start="opacity-0"
                     x-transition:enter-end="opacity-100"
                     class="relative w-full h-full min-h-[280px] sm:min-h-[320px] flex items-center">
                    <img src="https://images.unsplash.com/photo-1496181133206-80ce9b88a853?w=1200&auto=format&fit=crop&q=80" alt="Elektronik Vitrini" class="absolute inset-0 w-full h-full object-cover">
                    <div class="absolute inset-0 bg-gradient-to-r from-[#111111]/90 via-[#111111]/70 to-transparent"></div>
                    <div class="relative z-10 max-w-lg p-7 sm:p-10 text-white space-y-3">
                        <span class="inline-block bg-[#f27a1a] text-white text-[11px] font-bold uppercase tracking-wider px-2.5 py-0.5 rounded-sm">
                            {{ __('Haftanın Öne Çıkan Fırsatları') }}
                        </span>
                        <h1 class="text-2xl sm:text-3xl font-extrabold tracking-tight leading-snug">
                            {{ __('Teknolojiden Modaya Binlerce Üründe Büyük İndirim') }}
                        </h1>
                        <p class="text-slate-200 text-xs sm:text-sm leading-relaxed">
                            {{ __('Onaylı satıcılardan aynı gün kargo ve 14 gün koşulsuz iade güvencesiyle alışveriş yapın.') }}
                        </p>
                        <div class="pt-1 flex flex-wrap gap-2.5">
                            <a href="#cok-satanlar" class="bg-[#f27a1a] hover:bg-[#d96712] text-white font-semibold px-5 py-2.5 rounded-md text-xs transition-colors inline-flex items-center gap-2">
                                {{ __('Fırsatları İncele') }} <i class="fa-solid fa-arrow-right text-[11px]"></i>
                            </a>
                            <a href="{{ route('categories.show', 'elektronik') }}" class="bg-white/15 hover:bg-white/25 text-white border border-white/25 font-semibold px-4 py-2.5 rounded-md text-xs transition-colors">
                                {{ __('Elektronik') }}
                            </a>
                        </div>
                    </div>
                </div>

                <!-- Slayt 2 -->
                <div x-show="activeSlide === 1"
                     x-cloak
                     x-transition:enter="transition ease-out duration-300"
                     x-transition:enter-start="opacity-0"
                     x-transition:enter-end="opacity-100"
                     class="relative w-full h-full min-h-[280px] sm:min-h-[320px] flex items-center">
                    <img src="https://images.unsplash.com/photo-1483985988355-763728e1935b?w=1200&auto=format&fit=crop&q=80" alt="Moda Vitrini" class="absolute inset-0 w-full h-full object-cover">
                    <div class="absolute inset-0 bg-gradient-to-r from-[#111111]/90 via-[#111111]/65 to-transparent"></div>
                    <div class="relative z-10 max-w-lg p-7 sm:p-10 text-white space-y-3">
                        <span class="inline-block bg-[#d92626] text-white text-[11px] font-bold uppercase tracking-wider px-2.5 py-0.5 rounded-sm">
                            {{ __('Yeni Sezon') }}
                        </span>
                        <h2 class="text-2xl sm:text-3xl font-extrabold tracking-tight leading-snug">
                            {{ __('Yeni Sezon Giyim ve Ayakkabı Koleksiyonları') }}
                        </h2>
                        <p class="text-slate-200 text-xs sm:text-sm leading-relaxed">
                            {{ __('Sevilen markaların yeni sezon ürünlerinde sepet indirimlerini kaçırmayın.') }}
                        </p>
                        <div class="pt-1">
                            <a href="{{ route('categories.show', 'moda-giyim') }}" class="bg-[#f27a1a] hover:bg-[#d96712] text-white font-semibold px-5 py-2.5 rounded-md text-xs transition-colors inline-flex items-center gap-2">
                                {{ __('Moda Ürünlerini İncele') }} <i class="fa-solid fa-arrow-right text-[11px]"></i>
                            </a>
                        </div>
                    </div>
                </div>

                <!-- Slayt 3 -->
                <div x-show="activeSlide === 2"
                     x-cloak
                     x-transition:enter="transition ease-out duration-300"
                     x-transition:enter-start="opacity-0"
                     x-transition:enter-end="opacity-100"
                     class="relative w-full h-full min-h-[280px] sm:min-h-[320px] flex items-center">
                    <img src="https://images.unsplash.com/photo-1556911220-e15b29be8c8f?w=1200&auto=format&fit=crop&q=80" alt="Ev ve Yaşam" class="absolute inset-0 w-full h-full object-cover">
                    <div class="absolute inset-0 bg-gradient-to-r from-[#111111]/90 via-[#111111]/65 to-transparent"></div>
                    <div class="relative z-10 max-w-lg p-7 sm:p-10 text-white space-y-3">
                        <span class="inline-block bg-emerald-600 text-white text-[11px] font-bold uppercase tracking-wider px-2.5 py-0.5 rounded-sm">
                            {{ __('Ev & Mutfak') }}
                        </span>
                        <h2 class="text-2xl sm:text-3xl font-extrabold tracking-tight leading-snug">
                            {{ __('Eviniz ve Mutfağınız İçin İhtiyacınız Olan Her Şey') }}
                        </h2>
                        <p class="text-slate-200 text-xs sm:text-sm leading-relaxed">
                            {{ __('Küçük ev aletleri, mutfak gereçleri ve yaşam alanı ürünlerinde avantajlı fiyatlar.') }}
                        </p>
                        <div class="pt-1">
                            <a href="{{ route('categories.show', 'ev-yasam') }}" class="bg-[#f27a1a] hover:bg-[#d96712] text-white font-semibold px-5 py-2.5 rounded-md text-xs transition-colors inline-flex items-center gap-2">
                                {{ __('Koleksiyonu Keşfet') }} <i class="fa-solid fa-arrow-right text-[11px]"></i>
                            </a>
                        </div>
                    </div>
                </div>

                <!-- Oklar -->
                <button @click="activeSlide = (activeSlide - 1 + slidesCount) % slidesCount"
                        class="absolute left-3 top-1/2 -translate-y-1/2 w-8 h-8 rounded-full bg-black/40 hover:bg-black/65 text-white flex items-center justify-center transition-colors focus:outline-none">
                    <i class="fa-solid fa-chevron-left text-xs"></i>
                </button>
                <button @click="activeSlide = (activeSlide + 1) % slidesCount"
                        class="absolute right-3 top-1/2 -translate-y-1/2 w-8 h-8 rounded-full bg-black/40 hover:bg-black/65 text-white flex items-center justify-center transition-colors focus:outline-none">
                    <i class="fa-solid fa-chevron-right text-xs"></i>
                </button>

                <!-- Noktalar -->
                <div class="absolute bottom-3 left-1/2 -translate-x-1/2 flex items-center gap-1.5 z-20">
                    <template x-for="i in slidesCount" :key="i">
                        <button @click="activeSlide = i - 1"
                                class="h-1.5 rounded-full transition-all focus:outline-none"
                                :class="activeSlide === (i - 1) ? 'w-6 bg-[#f27a1a]' : 'w-1.5 bg-white/50 hover:bg-white/80'">
                        </button>
                    </template>
                </div>
            </div>

            <!-- Sağ 4 Sütun: 2 Adet Yan Kampanya Kartı -->
            <div class="lg:col-span-4 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-1 gap-4">
                <a href="{{ route('categories.show', 'elektronik') }}" class="group relative rounded-xl overflow-hidden border border-[#e6e6e6] min-h-[148px] flex items-end p-5 bg-[#1a1a1a]">
                    <img src="https://images.unsplash.com/photo-1511707171634-5f897ff02aa9?w=700&auto=format&fit=crop&q=80" alt="Flaş İndirimler" class="absolute inset-0 w-full h-full object-cover group-hover:scale-105 transition-transform duration-300">
                    <div class="absolute inset-0 bg-gradient-to-t from-[#111111]/90 via-[#111111]/45 to-transparent"></div>
                    <div class="relative z-10 text-white space-y-1">
                        <span class="inline-block bg-[#f27a1a] text-white text-[10px] font-bold px-2 py-0.5 rounded-sm uppercase">
                            {{ __('Flaş İndirimler') }}
                        </span>
                        <h3 class="text-base font-bold leading-snug">{{ __('Telefon & Bilgisayar Fırsatları') }}</h3>
                        <span class="text-[11px] text-slate-200 inline-flex items-center gap-1 group-hover:text-[#f27a1a] transition-colors">
                            {{ __('Ürünleri Gör') }} <i class="fa-solid fa-chevron-right text-[9px]"></i>
                        </span>
                    </div>
                </a>

                <a href="{{ route('categories.show', 'moda-giyim') }}" class="group relative rounded-xl overflow-hidden border border-[#e6e6e6] min-h-[148px] flex items-end p-5 bg-[#1a1a1a]">
                    <img src="https://images.unsplash.com/photo-1445205170230-053b83016050?w=700&auto=format&fit=crop&q=80" alt="Yeni Sezon Moda" class="absolute inset-0 w-full h-full object-cover group-hover:scale-105 transition-transform duration-300">
                    <div class="absolute inset-0 bg-gradient-to-t from-[#111111]/90 via-[#111111]/45 to-transparent"></div>
                    <div class="relative z-10 text-white space-y-1">
                        <span class="inline-block bg-[#222222] text-white text-[10px] font-bold px-2 py-0.5 rounded-sm uppercase border border-white/20">
                            {{ __('Yeni Sezon Moda') }}
                        </span>
                        <h3 class="text-base font-bold leading-snug">{{ __('Giyim & Aksesuar Trendleri') }}</h3>
                        <span class="text-[11px] text-slate-200 inline-flex items-center gap-1 group-hover:text-[#f27a1a] transition-colors">
                            {{ __('Keşfet') }} <i class="fa-solid fa-chevron-right text-[9px]"></i>
                        </span>
                    </div>
                </a>
            </div>
        </section>

        <!-- 3. "Çok Satanlar" Ürün Vitrini -->
        <section id="cok-satanlar" class="space-y-3.5">
            <div class="flex items-center justify-between border-b border-[#eeeeee] pb-2.5">
                <div class="flex items-baseline gap-2.5">
                    <h2 class="text-lg font-bold text-[#222222] tracking-tight">{{ __('Çok Satanlar') }}</h2>
                    <span class="text-xs text-[#8c8c8c] hidden sm:inline">&bull; {{ __('Trend Ürünler') }}</span>
                </div>
                <a href="{{ route('search') }}" class="text-xs font-semibold text-[#f27a1a] hover:underline flex items-center gap-1">
                    <span>{{ __('Tümünü Gör') }}</span>
                    <i class="fa-solid fa-chevron-right text-[10px]"></i>
                </a>
            </div>

            <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-4 xl:grid-cols-5 gap-3.5">
                @foreach($bestsellers as $product)
                    <x-product-card :product="$product" />
                @endforeach
            </div>
        </section>

        <!-- 4. "Yeni Gelenler" Ürün Vitrini -->
        <section id="yeni-gelenler" class="space-y-3.5">
            <div class="flex items-center justify-between border-b border-[#eeeeee] pb-2.5">
                <h2 class="text-lg font-bold text-[#222222] tracking-tight">{{ __('Yeni Gelenler') }}</h2>
                <a href="{{ route('search') }}" class="text-xs font-semibold text-[#f27a1a] hover:underline flex items-center gap-1">
                    <span>{{ __('Tümünü Gör') }}</span>
                    <i class="fa-solid fa-chevron-right text-[10px]"></i>
                </a>
            </div>

            <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-4 xl:grid-cols-5 gap-3.5">
                @foreach($newArrivals as $product)
                    <x-product-card :product="$product" :badge="__('Yeni')" />
                @endforeach
            </div>
        </section>

        <!-- 5. Kompakt Güvenlik & Hizmet Şeridi -->
        <section class="bg-white border border-[#e6e6e6] rounded-lg grid grid-cols-2 lg:grid-cols-4 divide-y lg:divide-y-0 lg:divide-x divide-[#eeeeee]">
            <div class="p-4 flex items-center gap-3">
                <div class="w-9 h-9 rounded-md bg-orange-50 text-[#f27a1a] flex items-center justify-center text-sm shrink-0">
                    <i class="fa-solid fa-truck-fast"></i>
                </div>
                <div>
                    <h4 class="font-bold text-xs text-[#222222]">{{ __('Hızlı & Güvenli Teslimat') }}</h4>
                    <p class="text-[11px] text-[#767676]">{{ __('Mağaza bazlı kargo takibi') }}</p>
                </div>
            </div>

            <div class="p-4 flex items-center gap-3">
                <div class="w-9 h-9 rounded-md bg-emerald-50 text-emerald-600 flex items-center justify-center text-sm shrink-0">
                    <i class="fa-solid fa-shield-halved"></i>
                </div>
                <div>
                    <h4 class="font-bold text-xs text-[#222222]">{{ __('Onaylı Satıcı Mağazaları') }}</h4>
                    <p class="text-[11px] text-[#767676]">{{ __('Kimlik ve vergi onaylı mağazalar') }}</p>
                </div>
            </div>

            <div class="p-4 flex items-center gap-3">
                <div class="w-9 h-9 rounded-md bg-slate-100 text-[#333333] flex items-center justify-center text-sm shrink-0">
                    <i class="fa-solid fa-arrows-rotate"></i>
                </div>
                <div>
                    <h4 class="font-bold text-xs text-[#222222]">{{ __('14 Gün Kolay İade') }}</h4>
                    <p class="text-[11px] text-[#767676]">{{ __('Yasal cayma hakkı güvencesi') }}</p>
                </div>
            </div>

            <div class="p-4 flex items-center gap-3">
                <div class="w-9 h-9 rounded-md bg-amber-50 text-amber-600 flex items-center justify-center text-sm shrink-0">
                    <i class="fa-solid fa-lock"></i>
                </div>
                <div>
                    <h4 class="font-bold text-xs text-[#222222]">{{ __('256-Bit SSL Ödeme') }}</h4>
                    <p class="text-[11px] text-[#767676]">{{ __('3D Secure korumalı ödeme') }}</p>
                </div>
            </div>
        </section>

    </main>

    <!-- Ortak Footer -->
    @include('layouts.footer')

    @livewireScripts
</body>
</html>
