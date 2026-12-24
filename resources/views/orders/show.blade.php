<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-black text-xl text-slate-800 leading-tight flex items-center gap-2">
                <i class="fa-solid fa-receipt text-indigo-600"></i>
                {{ __('Sipariş Detayı') }} - <span class="font-mono text-indigo-600">{{ $order->order_number }}</span>
            </h2>
            <div class="flex items-center gap-2">
                <a href="{{ route('orders.invoice', $order->order_number) }}" class="inline-flex items-center gap-1.5 text-xs font-bold text-white bg-indigo-600 hover:bg-indigo-700 px-3.5 py-1.5 rounded-xl transition-colors">
                    <i class="fa-solid fa-file-pdf"></i> {{ __('PDF Fatura İndir') }}
                </a>
                <a href="{{ route('orders.index') }}" class="inline-flex items-center gap-1.5 text-xs font-bold text-slate-600 hover:text-indigo-600 bg-white px-3.5 py-1.5 rounded-xl border border-slate-200 transition-colors">
                    <i class="fa-solid fa-arrow-left text-[10px]"></i> {{ __('Siparişlerime Dön') }}
                </a>
            </div>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">

            <!-- Başarılı Sipariş Bildirimi (Flash Message) -->
            @if(session('success'))
                <div class="bg-gradient-to-r from-emerald-500 to-teal-600 rounded-3xl p-6 text-white shadow-lg shadow-emerald-500/20 flex items-start gap-4">
                    <div class="w-12 h-12 bg-white/20 rounded-2xl flex items-center justify-center shrink-0 text-2xl">
                        <i class="fa-solid fa-circle-check"></i>
                    </div>
                    <div>
                        <h3 class="text-base font-black">{{ session('success') }}</h3>
                        <p class="text-xs text-white/90 mt-1 leading-relaxed">
                            {{ __('Siparişiniz satıcılarımıza iletildi. Kargoya verildiğinde kargo takip numaranız bu sayfadan görüntülenebilecektir.') }}
                        </p>
                    </div>
                </div>
            @endif

            @if($order->is_gift)
                <div class="bg-pink-50 border border-pink-200 rounded-3xl p-5 flex items-start gap-3.5 text-pink-900 text-xs shadow-xs">
                    <div class="w-10 h-10 rounded-2xl bg-pink-100 text-pink-600 flex items-center justify-center shrink-0 text-base">
                        <i class="fa-solid fa-gift"></i>
                    </div>
                    <div>
                        <div class="font-black text-sm">Hediye Paketi Siparişi {{ $order->hide_prices_on_invoice ? '• Fiyatsız Hediye Fişi' : '' }}</div>
                        @if($order->gift_note)
                            <p class="mt-1 text-pink-800">Hediye Notu: <em>"{{ $order->gift_note }}"</em></p>
                        @endif
                    </div>
                </div>
            @endif

            <!-- Genel Sipariş Bilgi Kartı -->
            <div class="bg-white rounded-3xl p-6 border border-slate-200/80 shadow-xs flex flex-wrap items-center justify-between gap-4">
                <div class="flex flex-wrap items-center gap-6 sm:gap-10 text-xs">
                    <div>
                        <span class="block text-[10px] uppercase font-bold text-slate-400">{{ __('Sipariş No') }}</span>
                        <span class="font-black text-slate-900 font-mono text-sm">{{ $order->order_number }}</span>
                    </div>
                    <div>
                        <span class="block text-[10px] uppercase font-bold text-slate-400">{{ __('Tarih') }}</span>
                        <span class="font-bold text-slate-700">{{ $order->created_at->translatedFormat('d F Y - H:i') }}</span>
                    </div>
                    <div>
                        <span class="block text-[10px] uppercase font-bold text-slate-400">{{ __('Ödeme Durumu') }}</span>
                        <span class="inline-flex items-center gap-1 font-bold text-emerald-700 bg-emerald-50 px-2.5 py-0.5 rounded-full border border-emerald-200">
                            <i class="fa-solid fa-check text-[10px]"></i> {{ __('Ödendi (İyzico)') }}
                        </span>
                    </div>
                </div>

                <div class="text-right">
                    <span class="block text-[10px] uppercase font-bold text-slate-400">{{ __('Toplam Tutar') }}</span>
                    <span class="font-black text-indigo-600 text-xl">{{ number_format($order->total, 2, ',', '.') }} TL</span>
                </div>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
                
                <!-- Sol Kolon: Alt Siparişler ve Ürünler (8 Kolon) -->
                <div class="lg:col-span-8 space-y-5">
                    <h3 class="text-sm font-black text-slate-900 flex items-center gap-2">
                        <i class="fa-solid fa-boxes-packing text-indigo-600"></i>
                        {{ __('Satıcı Bazlı Alt Siparişler (:count Satıcı)', ['count' => $order->subOrders->count()]) }}
                    </h3>

                    @foreach($order->subOrders as $subOrder)
                        <div class="bg-white rounded-3xl border border-slate-200/80 shadow-xs overflow-hidden">
                            <!-- Satıcı Başlığı & Statü -->
                            <div class="bg-slate-50/70 p-4 border-b border-slate-100 flex flex-wrap items-center justify-between gap-3">
                                <div class="flex items-center gap-2.5">
                                    <div class="w-8 h-8 rounded-xl bg-indigo-50 text-indigo-600 flex items-center justify-center text-xs font-bold">
                                        <i class="fa-solid fa-store"></i>
                                    </div>
                                    <div>
                                        <a href="{{ route('stores.show', $subOrder->seller->slug) }}" class="text-xs font-black text-slate-900 hover:text-indigo-600 transition-colors">
                                            {{ $subOrder->seller->store_name }}
                                        </a>
                                        <span class="text-[10px] text-slate-400 block">{{ __('Onaylı Satıcı Mağazası') }}</span>
                                    </div>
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
                                <span class="text-[11px] font-bold px-3 py-1 rounded-full border {{ $statusColors[$subOrder->status] ?? 'bg-slate-100 text-slate-700' }}">
                                    {{ $statusLabels[$subOrder->status] ?? $subOrder->status }}
                                </span>
                            </div>

                            <!-- Ürün Kalemleri -->
                            <div class="p-5 divide-y divide-slate-100">
                                @foreach($subOrder->items as $item)
                                    <div class="py-4 first:pt-0 last:pb-0 space-y-2">
                                        <div class="flex items-center justify-between text-xs">
                                            <div class="space-y-0.5">
                                                <h4 class="font-bold text-slate-900">{{ $item->product_name }}</h4>
                                                <p class="text-[11px] text-slate-400">
                                                    {{ __('Birim Fiyat:') }} {{ number_format($item->price, 2, ',', '.') }} TL × {{ $item->quantity }} {{ __('adet') }}
                                                </p>
                                            </div>
                                            <span class="font-black text-slate-800 text-sm shrink-0">
                                                {{ number_format($item->price * $item->quantity, 2, ',', '.') }} TL
                                            </span>
                                        </div>

                                        <!-- Teslim Edildi İse Yorum ve İade Butonları -->
                                        @if($subOrder->status === 'teslim_edildi')
                                            @php
                                                $deliveredAt = $subOrder->delivered_at ?? $subOrder->updated_at;
                                                $canReturn = $deliveredAt && !$deliveredAt->copy()->addDays(14)->isPast();
                                            @endphp
                                            <div class="pt-2 flex flex-wrap items-center justify-between gap-2 border-t border-slate-50 text-xs">
                                                <!-- Yorum Durumu / Butonu -->
                                                <div>
                                                    @if($item->review)
                                                        <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-xl bg-amber-50 text-amber-800 text-xs font-bold border border-amber-200/60">
                                                            <i class="fa-solid fa-star text-amber-500"></i>
                                                            <span>{{ __('Puanınız:') }} {{ $item->review->rating }}/5</span>
                                                        </span>
                                                    @else
                                                        <a href="{{ route('reviews.create', $item->id) }}" class="inline-flex items-center gap-1.5 px-3 py-1.5 bg-amber-500 hover:bg-amber-600 text-white text-xs font-black rounded-xl shadow-xs transition-all">
                                                            <i class="fa-solid fa-star"></i> {{ __('Ürünü Değerlendir') }}
                                                        </a>
                                                    @endif
                                                </div>

                                                <!-- İade Durumu / Butonu -->
                                                <div>
                                                    @if($item->returnRequest)
                                                        @php
                                                            $returnBadge = match($item->returnRequest->status) {
                                                                'beklemede' => 'bg-purple-100 text-purple-800 border-purple-200',
                                                                'onaylandi' => 'bg-emerald-100 text-emerald-800 border-emerald-200',
                                                                'reddedildi' => 'bg-rose-100 text-rose-800 border-rose-200',
                                                                default => 'bg-slate-100 text-slate-700',
                                                            };
                                                            $returnText = match($item->returnRequest->status) {
                                                                'beklemede' => 'İade İncelemede',
                                                                'onaylandi' => 'İade Onaylandı',
                                                                'reddedildi' => 'İade Reddedildi',
                                                                default => $item->returnRequest->status,
                                                            };
                                                        @endphp
                                                        <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-xl text-xs font-bold border {{ $returnBadge }}">
                                                            <i class="fa-solid fa-rotate-left"></i> {{ $returnText }}
                                                        </span>
                                                    @elseif($canReturn)
                                                        <a href="{{ route('returns.create', $item->id) }}" class="inline-flex items-center gap-1.5 px-3 py-1.5 bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-bold rounded-xl transition-colors">
                                                            <i class="fa-solid fa-rotate-left"></i> {{ __('14 Günlük İade Talebi') }}
                                                        </a>
                                                    @else
                                                        <span class="text-[11px] text-slate-400 font-medium italic">
                                                            {{ __('14 günlük iade süresi dolmuştur') }}
                                                        </span>
                                                    @endif
                                                </div>
                                            </div>
                                        @endif
                                    </div>
                                @endforeach
                            </div>

                            <!-- Kargo Takip Bilgisi (Varsa) -->
                            @if($subOrder->tracking_number)
                                <div class="bg-indigo-50/50 p-4 border-t border-indigo-100/60 flex items-center justify-between text-xs">
                                    <div class="flex items-center gap-2 text-indigo-700 font-semibold">
                                        <i class="fa-solid fa-truck-fast"></i>
                                        <span>{{ $subOrder->cargo_company }}: <strong class="font-mono">{{ $subOrder->tracking_number }}</strong></span>
                                    </div>
                                    <span class="text-[10px] font-bold text-indigo-600 bg-indigo-100 px-2.5 py-1 rounded-lg">Kargoda</span>
                                </div>
                            @endif
                        </div>
                    @endforeach
                </div>

                <!-- Sağ Kolon: Teslimat Adresi Snapshot + Ödeme Özeti (4 Kolon) -->
                <div class="lg:col-span-4 space-y-5">
                    
                    <!-- Teslimat Adresi Snapshot Kartı (Kural 2: JSON Snapshot) -->
                    <div class="bg-white rounded-3xl p-5 border border-slate-200/80 shadow-xs space-y-2">
                        <h4 class="text-xs font-black uppercase tracking-wider text-slate-400 flex items-center gap-1.5 pb-2 border-b border-slate-100">
                            <i class="fa-solid fa-location-dot text-indigo-600"></i> {{ __('Teslimat Adresi (Snapshot)') }}
                        </h4>
                        <div class="text-xs space-y-1 pt-1">
                            <div class="font-bold text-slate-900">{{ $order->address['title'] ?? 'Adres' }} - {{ $order->address['recipient_name'] ?? $order->user->name }}</div>
                            <p class="text-slate-600 leading-relaxed">{{ $order->address['full_address'] ?? '' }}</p>
                            <div class="font-semibold text-slate-400 text-[11px] pt-1">
                                {{ $order->address['district'] ?? '' }} / {{ $order->address['city'] ?? '' }}
                            </div>
                        </div>
                    </div>

                    <!-- Finansal Özet Kartı (Kural 1: decimal(10,2)) -->
                    <div class="bg-white rounded-3xl p-5 border border-slate-200/80 shadow-xs space-y-3">
                        <h4 class="text-xs font-black uppercase tracking-wider text-slate-400 pb-2 border-b border-slate-100">
                            {{ __('Ödeme ve Fatura Özeti') }}
                        </h4>

                        <div class="space-y-2 text-xs text-slate-600">
                            <div class="flex justify-between">
                                <span>{{ __('Ara Toplam') }}</span>
                                <span class="font-semibold">{{ number_format($order->subtotal, 2, ',', '.') }} TL</span>
                            </div>

                            @if($order->discount > 0)
                                <div class="flex justify-between text-emerald-600 font-semibold">
                                    <span>{{ __('Kupon İndirimi') }}</span>
                                    <span>-{{ number_format($order->discount, 2, ',', '.') }} TL</span>
                                </div>
                            @endif

                            <div class="flex justify-between">
                                <span>{{ __('Kargo Ücreti') }}</span>
                                <span class="font-semibold">
                                    {{ $order->shipping > 0 ? number_format($order->shipping, 2, ',', '.') . ' TL' : __('Ücretsiz') }}
                                </span>
                            </div>

                            <div class="flex justify-between text-slate-900 font-black text-sm pt-2 border-t border-slate-100">
                                <span>{{ __('Genel Toplam') }}</span>
                                <span class="text-indigo-600">{{ number_format($order->total, 2, ',', '.') }} TL</span>
                            </div>
                        </div>

                        <!-- Ödeme Sağlayıcı Bilgisi -->
                        <div class="pt-3 border-t border-slate-100 text-[11px] text-slate-500 space-y-1">
                            <div class="flex items-center justify-between">
                                <span>{{ __('Ödeme Yöntemi:') }}</span>
                                <strong class="text-slate-700">iyzico Sandbox</strong>
                            </div>
                            @if($order->payments->isNotEmpty())
                                <div class="flex items-center justify-between">
                                    <span>{{ __('İşlem No:') }}</span>
                                    <span class="font-mono text-[10px] text-slate-400">{{ $order->payments->first()->transaction_id }}</span>
                                </div>
                            @endif
                        </div>
                    </div>

                </div>

            </div>

        </div>
    </div>
</x-app-layout>
