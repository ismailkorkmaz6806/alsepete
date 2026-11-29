<x-app-layout>
    <x-slot name="header">
        <h2 class="font-black text-xl text-slate-800 leading-tight flex items-center gap-2">
            <i class="fa-solid fa-box-open text-indigo-600"></i>
            {{ __('Siparişlerim') }}
        </h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">

            <!-- Başlık Açıklama & Hızlı Arama -->
            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
                <div>
                    <h1 class="text-2xl font-black text-slate-900 tracking-tight">{{ __('Geçmiş Siparişlerim') }}</h1>
                    <p class="text-xs text-slate-500 mt-1">{{ __('Tüm siparişlerinizi ve satıcı bazlı kargo durumlarını buradan takip edebilir veya sipariş no ile sorgulayabilirsiniz.') }}</p>
                </div>
                <a href="{{ route('home') }}" class="inline-flex items-center gap-2 text-xs font-bold text-indigo-600 hover:text-indigo-700 bg-indigo-50 px-3.5 py-2 rounded-xl transition-colors shrink-0">
                    <i class="fa-solid fa-bag-shopping"></i> {{ __('Alışverişe Devam Et') }}
                </a>
            </div>

            <!-- Sipariş Arama & Sorgulama Barı -->
            <div class="bg-white p-4 rounded-2xl border border-slate-200/80 shadow-xs">
                <form action="{{ route('orders.index') }}" method="GET" class="flex flex-col sm:flex-row items-center gap-3">
                    <div class="relative flex-1 w-full">
                        <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400">
                            <i class="fa-solid fa-magnifying-glass text-xs"></i>
                        </span>
                        <input type="text" 
                               name="search" 
                               value="{{ request('search') }}" 
                               placeholder="{{ __('Sipariş No ile Sorgula (Örn: ORD-...)') }}" 
                               class="w-full pl-10 pr-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-xs font-medium text-slate-800 placeholder-slate-400 focus:bg-white focus:border-indigo-500 focus:ring-1 focus:ring-indigo-500 transition-all font-mono">
                    </div>
                    <div class="flex items-center gap-2 w-full sm:w-auto">
                        <button type="submit" class="w-full sm:w-auto inline-flex items-center justify-center gap-2 px-5 py-2.5 bg-indigo-600 hover:bg-indigo-700 text-white text-xs font-bold rounded-xl transition-all shadow-xs cursor-pointer">
                            <i class="fa-solid fa-search"></i> {{ __('Sipariş Sorgula') }}
                        </button>
                        @if(request('search'))
                            <a href="{{ route('orders.index') }}" class="inline-flex items-center gap-1.5 px-3 py-2.5 bg-slate-100 hover:bg-slate-200 text-slate-600 text-xs font-bold rounded-xl transition-all">
                                <i class="fa-solid fa-xmark"></i> {{ __('Temizle') }}
                            </a>
                        @endif
                    </div>
                </form>
            </div>

            @if($orders->isEmpty())
                @if(request('search'))
                    <div class="bg-white rounded-3xl p-10 text-center border border-slate-200/80 shadow-xs max-w-lg mx-auto">
                        <div class="w-16 h-16 bg-rose-50 text-rose-500 rounded-3xl flex items-center justify-center mx-auto mb-4 text-2xl shadow-xs">
                            <i class="fa-solid fa-circle-exclamation"></i>
                        </div>
                        <h3 class="text-base font-black text-slate-900 mb-1">{{ __('Sipariş Bulunamadı') }}</h3>
                        <p class="text-xs text-slate-500 mb-6 leading-relaxed">
                            <span class="font-mono font-bold text-slate-700">"{{ request('search') }}"</span> {{ __('numaralı sipariş hesabınızda bulunamadı. Lütfen numarayı kontrol ediniz.') }}
                        </p>
                        <a href="{{ route('orders.index') }}" class="inline-flex items-center gap-2 text-xs font-bold text-indigo-600 bg-indigo-50 hover:bg-indigo-100 px-5 py-2.5 rounded-xl transition-all">
                            <i class="fa-solid fa-arrow-left"></i> {{ __('Tüm Siparişlerimi Göster') }}
                        </a>
                    </div>
                @else
                    <div class="bg-white rounded-3xl p-12 text-center border border-slate-200/80 shadow-xs max-w-lg mx-auto">
                        <div class="w-16 h-16 bg-indigo-50 text-indigo-600 rounded-3xl flex items-center justify-center mx-auto mb-4 text-2xl shadow-xs">
                            <i class="fa-solid fa-box-open"></i>
                        </div>
                        <h3 class="text-base font-black text-slate-900 mb-1">{{ __('Henüz Bir Siparişiniz Yok') }}</h3>
                        <p class="text-xs text-slate-500 mb-6 leading-relaxed">
                            {{ __('AlSepete\'de binlerce ürünü keşfetmeye başlayabilir, sepetinizi oluşturup ilk siparişinizi hemen verebilirsiniz.') }}
                        </p>
                        <a href="{{ route('home') }}" class="inline-flex items-center gap-2 text-xs font-black text-white bg-indigo-600 hover:bg-indigo-700 px-6 py-3 rounded-2xl shadow-md transition-all">
                            <i class="fa-solid fa-basket-shopping"></i> {{ __('Alışverişe Başla') }}
                        </a>
                    </div>
                @endif
            @else
                <div class="space-y-4">
                    @foreach($orders as $order)
                        <div class="bg-white rounded-3xl border border-slate-200/80 shadow-xs overflow-hidden transition-all hover:shadow-md">
                            <!-- Sipariş Üst Barı -->
                            <div class="bg-slate-50/70 px-6 py-4 border-b border-slate-100 flex flex-wrap items-center justify-between gap-4">
                                <div class="flex flex-wrap items-center gap-4 sm:gap-8 text-xs">
                                    <div>
                                        <span class="block text-[10px] uppercase font-bold text-slate-400">{{ __('Sipariş Numarası') }}</span>
                                        <span class="font-black text-slate-900 font-mono">{{ $order->order_number }}</span>
                                    </div>
                                    <div>
                                        <span class="block text-[10px] uppercase font-bold text-slate-400">{{ __('Sipariş Tarihi') }}</span>
                                        <span class="font-bold text-slate-700">{{ $order->created_at->translatedFormat('d F Y - H:i') }}</span>
                                    </div>
                                    <div>
                                        <span class="block text-[10px] uppercase font-bold text-slate-400">{{ __('Toplam Tutar') }}</span>
                                        <span class="font-black text-indigo-600 text-sm">{{ number_format($order->total, 2, ',', '.') }} TL</span>
                                    </div>
                                </div>

                                <a href="{{ route('orders.show', $order->order_number) }}" class="inline-flex items-center gap-1.5 text-xs font-black text-indigo-600 hover:text-white bg-indigo-50 hover:bg-indigo-600 px-4 py-2 rounded-xl transition-all shadow-xs">
                                    {{ __('Sipariş Detayı') }} <i class="fa-solid fa-arrow-right text-[10px]"></i>
                                </a>
                            </div>

                            <!-- Satıcı Alt Siparişleri Listesi -->
                            <div class="p-6 space-y-4">
                                @foreach($order->subOrders as $subOrder)
                                    <div class="border border-slate-100 rounded-2xl p-4 bg-slate-50/30">
                                        <div class="flex flex-wrap items-center justify-between gap-2 pb-2 mb-3 border-b border-slate-100/80">
                                            <div class="flex items-center gap-2">
                                                <i class="fa-solid fa-store text-indigo-600 text-xs"></i>
                                                <span class="text-xs font-black text-slate-900">{{ $subOrder->seller->store_name }}</span>
                                            </div>

                                            @php
                                                $statusColors = [
                                                    'onay_bekliyor' => 'bg-amber-100 text-amber-800 border-amber-200',
                                                    'hazirlaniyor' => 'bg-blue-100 text-blue-800 border-blue-200',
                                                    'kargoya_verildi' => 'bg-indigo-100 text-indigo-800 border-indigo-200',
                                                    'teslim_edildi' => 'bg-emerald-100 text-emerald-800 border-emerald-200',
                                                    'iptal' => 'bg-rose-100 text-rose-800 border-rose-200',
                                                    'iade' => 'bg-purple-100 text-purple-800 border-purple-200',
                                                ];
                                                $statusLabels = [
                                                    'onay_bekliyor' => 'Onay Bekliyor',
                                                    'hazirlaniyor' => 'Hazırlanıyor',
                                                    'kargoya_verildi' => 'Kargoya Verildi',
                                                    'teslim_edildi' => 'Teslim Edildi',
                                                    'iptal' => 'İptal Edildi',
                                                    'iade' => 'İade',
                                                ];
                                            @endphp
                                            <span class="text-[10px] font-bold px-2.5 py-1 rounded-full border {{ $statusColors[$subOrder->status] ?? 'bg-slate-100 text-slate-700' }}">
                                                {{ $statusLabels[$subOrder->status] ?? $subOrder->status }}
                                            </span>
                                        </div>

                                        <!-- Ürün Kalemleri -->
                                        <div class="space-y-2">
                                            @foreach($subOrder->items as $item)
                                                <div class="flex items-center justify-between text-xs">
                                                    <span class="font-medium text-slate-800">
                                                        <span class="font-bold text-slate-900">{{ $item->quantity }}x</span> {{ $item->product_name }}
                                                    </span>
                                                    <span class="font-black text-slate-700">
                                                        {{ number_format($item->price * $item->quantity, 2, ',', '.') }} TL
                                                    </span>
                                                </div>
                                            @endforeach
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    @endforeach

                    <!-- Sayfalama -->
                    <div class="pt-4">
                        {{ $orders->links() }}
                    </div>
                </div>
            @endif

        </div>
    </div>
</x-app-layout>
