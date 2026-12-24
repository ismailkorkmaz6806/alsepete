<x-app-layout>
    <div class="pb-16">
        <!-- Hero -->
        <section class="bg-gradient-to-br from-indigo-600 via-violet-600 to-purple-700 text-white py-12">
            <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
                <span class="inline-flex items-center gap-2 bg-white/15 border border-white/20 text-xs font-semibold px-3.5 py-1.5 rounded-full mb-3">
                    <i class="fa-solid fa-truck-fast"></i> Anlık Kargo & Sipariş Sorgulama
                </span>
                <h1 class="text-3xl font-extrabold tracking-tight mb-2">Siparişini Takip Et</h1>
                <p class="text-indigo-100 text-xs sm:text-sm max-w-xl mx-auto">
                    Giriş yapmadan sipariş numaranız ve e-posta adresinizle tüm mağaza kargolarınızın anlık aşamasını görüntüleyin.
                </p>
            </div>
        </section>

        <!-- Sorgulama Formu -->
        <section class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 -mt-7">
            <form method="GET" action="{{ route('orders.track') }}" class="bg-white rounded-3xl border border-slate-200 shadow-md p-5 sm:p-6">
                <div class="grid grid-cols-1 sm:grid-cols-12 gap-3 items-end">
                    <div class="sm:col-span-5">
                        <label class="block text-xs font-bold text-slate-700 mb-1.5">Sipariş Numarası</label>
                        <input type="text" name="order_number" value="{{ $orderNumber }}" required placeholder="Örn: ORD-20261224-XXXXXX"
                               class="w-full rounded-xl border-slate-200 text-sm font-mono focus:border-indigo-500 focus:ring-indigo-500">
                    </div>
                    <div class="sm:col-span-5">
                        <label class="block text-xs font-bold text-slate-700 mb-1.5">Siparişteki E-Posta</label>
                        <input type="email" name="email" value="{{ $email }}" required placeholder="musteri1@alsepete.com"
                               class="w-full rounded-xl border-slate-200 text-sm focus:border-indigo-500 focus:ring-indigo-500">
                    </div>
                    <div class="sm:col-span-2">
                        <button type="submit" class="w-full bg-indigo-600 hover:bg-indigo-700 text-white font-black text-xs py-3 px-4 rounded-xl shadow-sm transition-colors cursor-pointer">
                            <i class="fa-solid fa-magnifying-glass mr-1"></i> Sorgula
                        </button>
                    </div>
                </div>
            </form>
        </section>

        <section class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 mt-8 space-y-6">
            @if($notFound)
                <div class="bg-rose-50 border border-rose-200 rounded-2xl p-5 flex items-center gap-3 text-rose-800 text-sm">
                    <i class="fa-solid fa-circle-exclamation text-rose-500 text-lg"></i>
                    <div>
                        <div class="font-bold">Sipariş bulunamadı</div>
                        <div class="text-xs text-rose-700 mt-0.5">Lütfen sipariş numarasını (ORD-...) ve siparişi veren e-posta adresini kontrol ediniz.</div>
                    </div>
                </div>
            @endif

            @if($order)
                <!-- Sipariş Özeti -->
                <div class="bg-white rounded-3xl border border-slate-200 p-6 shadow-xs flex flex-wrap items-center justify-between gap-4">
                    <div class="flex flex-wrap gap-6 text-xs">
                        <div>
                            <span class="block text-[10px] font-bold uppercase text-slate-400">Sipariş No</span>
                            <span class="font-mono font-black text-sm text-indigo-600">{{ $order->order_number }}</span>
                        </div>
                        <div>
                            <span class="block text-[10px] font-bold uppercase text-slate-400">Tarih</span>
                            <span class="font-bold text-slate-800">{{ $order->created_at?->format('d.m.Y H:i') }}</span>
                        </div>
                        <div>
                            <span class="block text-[10px] font-bold uppercase text-slate-400">Teslimat Şehri</span>
                            <span class="font-bold text-slate-800">{{ $order->address['district'] ?? '' }} / {{ $order->address['city'] ?? '' }}</span>
                        </div>
                    </div>
                    <div class="text-right">
                        <span class="block text-[10px] font-bold uppercase text-slate-400">Toplam</span>
                        <span class="text-lg font-black text-slate-900">{{ number_format((float) $order->total, 2, ',', '.') }} TL</span>
                    </div>
                </div>

                <!-- Her Alt Sipariş İçin 4 Adımlı Görsel Zaman Çizelgesi -->
                @php
                    $steps = [
                        'onay_bekliyor' => ['index' => 1, 'label' => 'Sipariş Alındı', 'icon' => 'fa-receipt'],
                        'hazirlaniyor' => ['index' => 2, 'label' => 'Hazırlanıyor', 'icon' => 'fa-box-open'],
                        'kargoya_verildi' => ['index' => 3, 'label' => 'Kargoya Verildi', 'icon' => 'fa-truck-fast'],
                        'teslim_edildi' => ['index' => 4, 'label' => 'Teslim Edildi', 'icon' => 'fa-house-circle-check'],
                    ];
                @endphp

                @foreach($order->subOrders as $subOrder)
                    @php
                        $currentStep = $steps[$subOrder->status]['index'] ?? 0;
                        $isCancelled = in_array($subOrder->status, ['iptal', 'iade'], true);
                    @endphp
                    <div class="bg-white rounded-3xl border border-slate-200 p-6 shadow-xs space-y-6">
                        <div class="flex flex-wrap items-center justify-between gap-3 border-b border-slate-100 pb-4">
                            <div class="flex items-center gap-2.5">
                                <div class="w-9 h-9 rounded-xl bg-indigo-50 text-indigo-600 flex items-center justify-center">
                                    <i class="fa-solid fa-store"></i>
                                </div>
                                <div>
                                    <div class="text-sm font-black text-slate-900">{{ $subOrder->seller?->store_name ?? 'Mağaza' }}</div>
                                    <div class="text-[11px] text-slate-500">Alt Sipariş #{{ $subOrder->id }} • {{ $subOrder->items->count() }} ürün</div>
                                </div>
                            </div>

                            @if($subOrder->cargo_company || $subOrder->tracking_number)
                                <div class="inline-flex items-center gap-2 bg-indigo-50 text-indigo-700 border border-indigo-100 px-3.5 py-1.5 rounded-xl text-xs font-bold">
                                    <i class="fa-solid fa-barcode"></i>
                                    <span>{{ $subOrder->cargo_company ?? 'Kargo' }}: <strong class="font-mono">{{ $subOrder->tracking_number ?? '-' }}</strong></span>
                                </div>
                            @endif
                        </div>

                        @if($isCancelled)
                            <div class="p-4 rounded-2xl bg-rose-50 border border-rose-200 text-rose-700 text-xs font-bold flex items-center gap-2">
                                <i class="fa-solid fa-ban"></i>
                                Bu alt siparişin durumu: {{ strtoupper($subOrder->status) }}
                            </div>
                        @else
                            <!-- 4 Aşamalı Zaman Çizelgesi -->
                            <div class="grid grid-cols-2 sm:grid-cols-4 gap-3">
                                @foreach($steps as $key => $meta)
                                    @php
                                        $done = $currentStep >= $meta['index'];
                                        $active = $currentStep === $meta['index'];
                                    @endphp
                                    <div class="p-3.5 rounded-2xl border text-center transition-all {{ $done ? 'bg-emerald-50/70 border-emerald-200' : 'bg-slate-50 border-slate-100 opacity-60' }}">
                                        <div class="w-9 h-9 mx-auto rounded-xl flex items-center justify-center text-sm mb-2 {{ $done ? 'bg-emerald-600 text-white shadow-xs' : 'bg-slate-200 text-slate-500' }} {{ $active ? 'ring-4 ring-emerald-200' : '' }}">
                                            <i class="fa-solid {{ $done && ! $active ? 'fa-check' : $meta['icon'] }}"></i>
                                        </div>
                                        <div class="text-xs font-extrabold {{ $done ? 'text-emerald-900' : 'text-slate-500' }}">{{ $meta['label'] }}</div>
                                    </div>
                                @endforeach
                            </div>
                        @endif

                        <!-- Paket İçindeki Ürünler -->
                        <div class="divide-y divide-slate-100 border-t border-slate-100 pt-2">
                            @foreach($subOrder->items as $item)
                                <div class="py-2.5 flex items-center justify-between text-xs">
                                    <span class="font-semibold text-slate-700">{{ $item->quantity }}x {{ $item->product_name }}</span>
                                    <span class="font-bold text-slate-900">{{ number_format((float) ($item->price * $item->quantity), 2, ',', '.') }} TL</span>
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endforeach
            @endif
        </section>
    </div>
</x-app-layout>
