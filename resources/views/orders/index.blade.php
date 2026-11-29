<x-app-layout>
    <x-slot name="header">
        <h2 class="font-black text-xl text-slate-800 leading-tight flex items-center gap-2">
            <i class="fa-solid fa-box-open text-indigo-600"></i>
            {{ __('Siparişlerim') }}
        </h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">

            <!-- Başlık Açıklama -->
            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
                <div>
                    <h1 class="text-2xl font-black text-slate-900 tracking-tight">{{ __('Geçmiş Siparişlerim') }}</h1>
                    <p class="text-xs text-slate-500 mt-1">{{ __('Tüm siparişlerinizi ve satıcı bazlı kargo durumlarını buradan takip edebilirsiniz.') }}</p>
                </div>
                <a href="{{ route('home') }}" class="inline-flex items-center gap-2 text-xs font-bold text-indigo-600 hover:text-indigo-700 bg-indigo-50 px-3.5 py-2 rounded-xl transition-colors shrink-0">
                    <i class="fa-solid fa-bag-shopping"></i> {{ __('Alışverişe Devam Et') }}
                </a>
            </div>

            @if($orders->isEmpty())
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
