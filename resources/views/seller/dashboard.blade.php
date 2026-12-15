<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
            <div>
                <div class="flex items-center gap-2 mb-1">
                    <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full text-xs font-bold bg-emerald-100 text-emerald-800">
                        <span class="w-1.5 h-1.5 rounded-full bg-emerald-500 animate-pulse"></span>
                        {{ __('Onaylı Satıcı Mağazası') }}
                    </span>
                    <span class="text-xs text-slate-400">|</span>
                    <span class="text-xs text-slate-500 font-medium">{{ Auth::user()->seller->company_title ?? 'AlSepete Satıcı Ortağı' }}</span>
                </div>
                <h2 class="font-black text-2xl text-slate-900 leading-tight flex items-center gap-2">
                    <i class="fa-solid fa-store text-indigo-600"></i>
                    {{ Auth::user()->seller->store_name ?? 'Satıcı Mağaza Paneli' }}
                </h2>
            </div>

            <div class="flex items-center gap-3">
                <a href="{{ route('seller.orders.index') }}" class="inline-flex items-center gap-2 px-3.5 py-2 bg-indigo-600 hover:bg-indigo-700 text-white font-bold text-xs rounded-xl shadow-sm transition-all">
                    <i class="fa-solid fa-boxes-packing"></i>
                    <span>{{ __('Sipariş & Kargo') }}</span>
                    @if(Auth::user()->seller && Auth::user()->seller->subOrders()->where('status', 'onay_bekliyor')->count() > 0)
                        <span class="bg-amber-400 text-amber-950 text-[10px] px-1.5 py-0.2 rounded-full font-black">
                            {{ Auth::user()->seller->subOrders()->where('status', 'onay_bekliyor')->count() }}
                        </span>
                    @endif
                </a>

                <a href="{{ route('seller.returns.index') }}" class="inline-flex items-center gap-2 px-3.5 py-2 bg-purple-600 hover:bg-purple-700 text-white font-bold text-xs rounded-xl shadow-sm transition-all">
                    <i class="fa-solid fa-rotate-left"></i>
                    <span>{{ __('İade Talepleri') }}</span>
                </a>

                <a href="{{ route('seller.reports.index') }}" class="inline-flex items-center gap-2 px-3.5 py-2 bg-emerald-600 hover:bg-emerald-700 text-white font-bold text-xs rounded-xl shadow-sm transition-all">
                    <i class="fa-solid fa-chart-line"></i>
                    <span>{{ __('Hakediş & Raporlar') }}</span>
                </a>

                <a href="{{ route('seller.products.index') }}" class="inline-flex items-center gap-2 px-3.5 py-2 bg-white border border-slate-200 text-slate-700 hover:text-indigo-600 font-bold text-xs rounded-xl shadow-xs transition-all">
                    <i class="fa-solid fa-boxes-stacked"></i>
                    <span>{{ __('Ürün Yönetimi') }}</span>
                </a>

                <a href="{{ route('seller.questions.index') }}" class="inline-flex items-center gap-2 px-3.5 py-2 bg-gradient-to-r from-indigo-600 to-violet-600 text-white font-bold text-xs rounded-xl shadow-sm hover:from-indigo-700 hover:to-violet-700 transition-all">
                    <i class="fa-solid fa-comments"></i>
                    <span>{{ __('Müşteri Soruları') }}</span>
                    @if(Auth::user()->seller && Auth::user()->seller->questions()->whereNull('answer')->count() > 0)
                        <span class="bg-rose-500 text-white text-[10px] px-1.5 py-0.2 rounded-full font-black">
                            {{ Auth::user()->seller->questions()->whereNull('answer')->count() }}
                        </span>
                    @endif
                </a>

                <div class="text-xs text-slate-500 bg-white border border-slate-200 px-3.5 py-2 rounded-xl shadow-xs">
                    <span class="text-slate-400">{{ __('Yetkilendirme:') }}</span>
                    <span class="font-bold text-slate-800">role:seller</span> &bull; 
                    <span class="text-slate-400">{{ __('Durum:') }}</span> 
                    <span class="font-bold text-emerald-600 uppercase">{{ Auth::user()->seller->status ?? 'onayli' }}</span>
                </div>
            </div>
        </div>
    </x-slot>

    <div class="py-8 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-8">
        <!-- 4 Özet İstatistik Kartı -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
            <!-- Toplam Ürün -->
            <div class="bg-white border border-slate-200 rounded-2xl p-5 shadow-xs">
                <div class="flex items-center justify-between text-slate-500 text-xs font-semibold mb-2">
                    <span>{{ __('Katalogdaki Ürünler') }}</span>
                    <div class="w-8 h-8 rounded-lg bg-indigo-50 text-indigo-600 flex items-center justify-center">
                        <i class="fa-solid fa-boxes-stacked text-xs"></i>
                    </div>
                </div>
                <div class="text-2xl font-black text-slate-900">
                    {{ Auth::user()->seller ? Auth::user()->seller->products()->count() : 0 }}
                </div>
                <a href="{{ route('seller.products.index') }}" class="text-[11px] text-indigo-600 font-bold hover:underline mt-1 block">
                    {{ __('Ürünleri Yönet') }} &rarr;
                </a>
            </div>

            <!-- Mağaza Komisyonu -->
            <div class="bg-white border border-slate-200 rounded-2xl p-5 shadow-xs">
                <div class="flex items-center justify-between text-slate-500 text-xs font-semibold mb-2">
                    <span>{{ __('Platform Komisyon Oranı') }}</span>
                    <div class="w-8 h-8 rounded-lg bg-emerald-50 text-emerald-600 flex items-center justify-center">
                        <i class="fa-solid fa-percent text-xs"></i>
                    </div>
                </div>
                <div class="text-2xl font-black text-slate-900">
                    %{{ Auth::user()->seller->commission_rate ?? '10.0' }}
                </div>
                <span class="text-[11px] text-emerald-600 font-semibold mt-1 block">{{ __('Standart Satıcı Tarifesi') }}</span>
            </div>

            <!-- Müşteri Soruları (Bonus +2 Puan) -->
            <div class="bg-white border border-slate-200 rounded-2xl p-5 shadow-xs">
                <div class="flex items-center justify-between text-slate-500 text-xs font-semibold mb-2">
                    <span>{{ __('Müşteri Soruları') }}</span>
                    <div class="w-8 h-8 rounded-lg bg-indigo-50 text-indigo-600 flex items-center justify-center">
                        <i class="fa-solid fa-comments text-xs"></i>
                    </div>
                </div>
                <div class="text-2xl font-black text-slate-900">
                    {{ Auth::user()->seller ? Auth::user()->seller->questions()->count() : 0 }}
                </div>
                <a href="{{ route('seller.questions.index') }}" class="text-[11px] text-indigo-600 font-bold hover:underline mt-1 block">
                    {{ __('Yanıtla & Görüntüle') }} &rarr;
                </a>
            </div>

            <!-- Mağaza Durumu -->
            <div class="bg-white border border-slate-200 rounded-2xl p-5 shadow-xs">
                <div class="flex items-center justify-between text-slate-500 text-xs font-semibold mb-2">
                    <span>{{ __('Hesap Doğrulama') }}</span>
                    <div class="w-8 h-8 rounded-lg bg-sky-50 text-sky-600 flex items-center justify-center">
                        <i class="fa-solid fa-circle-check text-xs"></i>
                    </div>
                </div>
                <div class="text-2xl font-black text-emerald-600">{{ __('Onaylı') }}</div>
                <span class="text-[11px] text-slate-400 mt-1 block">{{ __('Satış Yapmaya Uygun') }}</span>
            </div>
        </div>

        <!-- Gelecek Haftaların Yol Haritası & Mağaza Bilgileri -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <!-- Mağaza Bilgileri Kartı -->
            <div class="bg-white border border-slate-200 rounded-2xl p-6 shadow-xs space-y-4">
                <h3 class="font-extrabold text-sm text-slate-900 border-b border-slate-100 pb-3 flex items-center gap-2">
                    <i class="fa-solid fa-id-card text-indigo-600"></i> {{ __('Mağaza Bilgileri') }}
                </h3>
                <div class="space-y-2 text-xs">
                    <div class="flex justify-between py-1 border-b border-slate-50">
                        <span class="text-slate-400">{{ __('Mağaza Adı:') }}</span>
                        <span class="font-bold text-slate-800">{{ Auth::user()->seller->store_name ?? 'TeknoMarket' }}</span>
                    </div>
                    <div class="flex justify-between py-1 border-b border-slate-50">
                        <span class="text-slate-400">{{ __('Vergi No:') }}</span>
                        <span class="font-mono text-slate-700">{{ Auth::user()->seller->tax_number ?? '1234567890' }}</span>
                    </div>
                    <div class="flex justify-between py-1 border-b border-slate-50">
                        <span class="text-slate-400">{{ __('IBAN:') }}</span>
                        <span class="font-mono text-slate-700 text-[10px]">{{ Auth::user()->seller->iban ?? 'TR12 3456 7890 ...' }}</span>
                    </div>
                    <div class="flex justify-between py-1">
                        <span class="text-slate-400">{{ __('İletişim E-Posta:') }}</span>
                        <span class="font-medium text-slate-700">{{ Auth::user()->email }}</span>
                    </div>
                </div>
            </div>

            <!-- Hızlı Mağaza İşlemleri -->
            <div class="md:col-span-2 bg-white border border-slate-200 rounded-2xl p-6 shadow-xs space-y-4">
                <h3 class="font-bold text-sm text-slate-900 border-b border-slate-100 pb-3">
                    {{ __('Hızlı Mağaza İşlemleri') }}
                </h3>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 text-xs">
                    <a href="{{ route('seller.products.create') }}" class="p-4 rounded-xl border border-slate-200 hover:border-orange-300 bg-slate-50/50 space-y-1 transition-colors block">
                        <div class="font-bold text-slate-900">{{ __('Yeni Ürün Ekle') }}</div>
                        <p class="text-slate-500 text-[11px] leading-relaxed">
                            {{ __('Mağazanıza yeni ürün, varyant, fiyat ve stok bilgisi tanımlayın.') }}
                        </p>
                    </a>

                    <a href="{{ route('seller.orders.index') }}" class="p-4 rounded-xl border border-slate-200 hover:border-orange-300 bg-slate-50/50 space-y-1 transition-colors block">
                        <div class="font-bold text-slate-900">{{ __('Sipariş & Kargo Yönetimi') }}</div>
                        <p class="text-slate-500 text-[11px] leading-relaxed">
                            {{ __('Gelen siparişleri onaylayın, kargo takip numarası girin ve teslimatı takip edin.') }}
                        </p>
                    </a>

                    <a href="{{ route('seller.reports.index') }}" class="p-4 rounded-xl border border-slate-200 hover:border-orange-300 bg-slate-50/50 space-y-1 transition-colors block">
                        <div class="font-bold text-slate-900">{{ __('Hakediş & Komisyon Raporları') }}</div>
                        <p class="text-slate-500 text-[11px] leading-relaxed">
                            {{ __('Brüt satış cironuzu, kategori komisyon kesintilerini ve net hakedişinizi inceleyin.') }}
                        </p>
                    </a>

                    <a href="{{ route('seller.returns.index') }}" class="p-4 rounded-xl border border-slate-200 hover:border-orange-300 bg-slate-50/50 space-y-1 transition-colors block">
                        <div class="font-bold text-slate-900">{{ __('İade Talepleri') }}</div>
                        <p class="text-slate-500 text-[11px] leading-relaxed">
                            {{ __('Müşterilerden gelen 14 günlük iade taleplerini inceleyip sonuçlandırın.') }}
                        </p>
                    </a>
                </div>
            </div>
        </div>

    </div>
</x-app-layout>
