<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
            <div>
                <div class="flex items-center gap-2 mb-1">
                    <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full text-xs font-bold bg-indigo-100 text-indigo-800">
                        <i class="fa-solid fa-boxes-packing"></i> {{ __('Sipariş & Kargo Yönetimi') }}
                    </span>
                    <span class="text-xs text-slate-400">|</span>
                    <span class="text-xs text-slate-500 font-medium">{{ Auth::user()->seller->store_name }}</span>
                </div>
                <h2 class="font-black text-2xl text-slate-900 leading-tight">
                    {{ __('Gelen Siparişler') }}
                </h2>
            </div>

            <div class="flex items-center gap-2">
                <a href="{{ route('seller.orders.export', ['status' => request('status')]) }}" class="inline-flex items-center gap-1.5 px-3 py-2 bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-bold rounded-xl shadow-xs transition-colors">
                    <i class="fa-solid fa-file-csv"></i> {{ __('Excel / CSV İndir') }}
                </a>
                <a href="{{ route('seller.dashboard') }}" class="inline-flex items-center gap-1.5 px-3 py-2 bg-white border border-slate-200 text-slate-700 hover:text-indigo-600 text-xs font-bold rounded-xl shadow-xs transition-colors">
                    <i class="fa-solid fa-arrow-left"></i> {{ __('Satıcı Paneli') }}
                </a>
                <a href="{{ route('seller.products.index') }}" class="inline-flex items-center gap-1.5 px-3 py-2 bg-indigo-50 text-indigo-600 hover:bg-indigo-100 text-xs font-bold rounded-xl transition-colors">
                    <i class="fa-solid fa-boxes-stacked"></i> {{ __('Ürünlerim') }}
                </a>
            </div>
        </div>
    </x-slot>

    <div class="py-8 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">

        @if(session('success'))
            <div class="p-4 bg-emerald-50 border border-emerald-200 rounded-2xl flex items-center gap-3 text-emerald-800 text-xs font-bold shadow-xs">
                <i class="fa-solid fa-circle-check text-emerald-600 text-base"></i>
                <span>{{ session('success') }}</span>
            </div>
        @endif

        <!-- Durum Sekmeleri & Arama -->
        <div class="bg-white p-4 rounded-3xl border border-slate-200/80 shadow-xs space-y-4">
            <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-4">
                <!-- Sekmeler -->
                <div class="flex flex-wrap items-center gap-1.5 text-xs font-bold">
                    <a href="{{ route('seller.orders.index') }}" class="px-3.5 py-2 rounded-xl transition-all {{ !request('status') ? 'bg-indigo-600 text-white shadow-xs' : 'bg-slate-100 text-slate-600 hover:bg-slate-200' }}">
                        {{ __('Tümü') }} ({{ $counts['all'] }})
                    </a>
                    <a href="{{ route('seller.orders.index', ['status' => 'onay_bekliyor']) }}" class="px-3.5 py-2 rounded-xl transition-all {{ request('status') === 'onay_bekliyor' ? 'bg-amber-500 text-white shadow-xs' : 'bg-amber-50 text-amber-800 hover:bg-amber-100' }}">
                        {{ __('Onay Bekliyor') }} ({{ $counts['onay_bekliyor'] }})
                    </a>
                    <a href="{{ route('seller.orders.index', ['status' => 'hazirlaniyor']) }}" class="px-3.5 py-2 rounded-xl transition-all {{ request('status') === 'hazirlaniyor' ? 'bg-blue-600 text-white shadow-xs' : 'bg-blue-50 text-blue-800 hover:bg-blue-100' }}">
                        {{ __('Hazırlanıyor') }} ({{ $counts['hazirlaniyor'] }})
                    </a>
                    <a href="{{ route('seller.orders.index', ['status' => 'kargoya_verildi']) }}" class="px-3.5 py-2 rounded-xl transition-all {{ request('status') === 'kargoya_verildi' ? 'bg-indigo-600 text-white shadow-xs' : 'bg-indigo-50 text-indigo-800 hover:bg-indigo-100' }}">
                        {{ __('Kargoda') }} ({{ $counts['kargoya_verildi'] }})
                    </a>
                    <a href="{{ route('seller.orders.index', ['status' => 'teslim_edildi']) }}" class="px-3.5 py-2 rounded-xl transition-all {{ request('status') === 'teslim_edildi' ? 'bg-emerald-600 text-white shadow-xs' : 'bg-emerald-50 text-emerald-800 hover:bg-emerald-100' }}">
                        {{ __('Teslim Edildi') }} ({{ $counts['teslim_edildi'] }})
                    </a>
                    <a href="{{ route('seller.orders.index', ['status' => 'iptal']) }}" class="px-3.5 py-2 rounded-xl transition-all {{ request('status') === 'iptal' ? 'bg-rose-600 text-white shadow-xs' : 'bg-rose-50 text-rose-800 hover:bg-rose-100' }}">
                        {{ __('İptal / İade') }} ({{ $counts['iptal'] }})
                    </a>
                </div>

                <!-- Arama Kutusu -->
                <form action="{{ route('seller.orders.index') }}" method="GET" class="flex items-center gap-2">
                    @if(request('status'))
                        <input type="hidden" name="status" value="{{ request('status') }}">
                    @endif
                    <div class="relative">
                        <span class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-slate-400">
                            <i class="fa-solid fa-magnifying-glass text-xs"></i>
                        </span>
                        <input type="text" name="search" value="{{ request('search') }}" placeholder="{{ __('Sipariş No (ORD-...)') }}" class="pl-8 pr-3 py-2 bg-slate-50 border border-slate-200 rounded-xl text-xs font-mono text-slate-800 placeholder-slate-400 focus:bg-white focus:border-indigo-500 focus:ring-1 focus:ring-indigo-500">
                    </div>
                    <button type="submit" class="px-3.5 py-2 bg-slate-900 hover:bg-slate-800 text-white text-xs font-bold rounded-xl transition-colors">
                        {{ __('Ara') }}
                    </button>
                    @if(request('search'))
                        <a href="{{ route('seller.orders.index', ['status' => request('status')]) }}" class="px-2.5 py-2 bg-slate-100 text-slate-600 hover:bg-slate-200 text-xs font-bold rounded-xl">
                            <i class="fa-solid fa-xmark"></i>
                        </a>
                    @endif
                </form>
            </div>
        </div>

        <!-- Sipariş Listesi -->
        @if($orders->isEmpty())
            <div class="bg-white rounded-3xl p-12 text-center border border-slate-200/80 shadow-xs max-w-lg mx-auto">
                <div class="w-16 h-16 bg-slate-50 text-slate-400 rounded-3xl flex items-center justify-center mx-auto mb-4 text-2xl shadow-xs">
                    <i class="fa-solid fa-box-open"></i>
                </div>
                <h3 class="text-base font-black text-slate-900 mb-1">{{ __('Sipariş Bulunamadı') }}</h3>
                <p class="text-xs text-slate-500 mb-4">
                    {{ __('Seçili filtreye veya arama kriterine uygun alt sipariş bulunmuyor.') }}
                </p>
                @if(request('status') || request('search'))
                    <a href="{{ route('seller.orders.index') }}" class="inline-flex items-center gap-1.5 px-4 py-2 bg-indigo-50 text-indigo-600 hover:bg-indigo-100 text-xs font-bold rounded-xl transition-colors">
                        <i class="fa-solid fa-arrow-left"></i> {{ __('Filtreleri Temizle') }}
                    </a>
                @endif
            </div>
        @else
            <div class="space-y-4">
                @foreach($orders as $subOrder)
                    @php
                        $subTotal = $subOrder->items->sum(fn($i) => $i->price * $i->quantity);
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
                            'iade' => 'İade Talebi',
                        ];
                    @endphp
                    <div class="bg-white rounded-3xl border border-slate-200/80 shadow-xs overflow-hidden transition-all hover:shadow-md">
                        <!-- Üst Şerit -->
                        <div class="bg-slate-50/70 px-6 py-4 border-b border-slate-100 flex flex-wrap items-center justify-between gap-4">
                            <div class="flex flex-wrap items-center gap-4 sm:gap-8 text-xs">
                                <div>
                                    <span class="block text-[10px] uppercase font-bold text-slate-400">{{ __('Ana Sipariş No') }}</span>
                                    <span class="font-black text-slate-900 font-mono">{{ $subOrder->order->order_number ?? '-' }}</span>
                                </div>
                                <div>
                                    <span class="block text-[10px] uppercase font-bold text-slate-400">{{ __('Müşteri') }}</span>
                                    <span class="font-bold text-slate-800">{{ $subOrder->order->user->name ?? 'Müşteri' }}</span>
                                </div>
                                <div>
                                    <span class="block text-[10px] uppercase font-bold text-slate-400">{{ __('Sipariş Tarihi') }}</span>
                                    <span class="font-semibold text-slate-600">{{ $subOrder->created_at->translatedFormat('d F Y - H:i') }}</span>
                                </div>
                                <div>
                                    <span class="block text-[10px] uppercase font-bold text-slate-400">{{ __('Mağaza Tutarı') }}</span>
                                    <span class="font-black text-indigo-600 text-sm">{{ number_format($subTotal, 2, ',', '.') }} TL</span>
                                </div>
                            </div>

                            <div class="flex items-center gap-3">
                                <span class="text-[10px] font-bold px-3 py-1 rounded-full border {{ $statusColors[$subOrder->status] ?? 'bg-slate-100 text-slate-700' }}">
                                    {{ $statusLabels[$subOrder->status] ?? $subOrder->status }}
                                </span>
                                <a href="{{ route('seller.orders.show', $subOrder->id) }}" class="inline-flex items-center gap-1 px-3.5 py-1.5 bg-indigo-600 hover:bg-indigo-700 text-white text-xs font-bold rounded-xl shadow-xs transition-colors">
                                    {{ __('Yönet / Detay') }} <i class="fa-solid fa-arrow-right text-[10px]"></i>
                                </a>
                            </div>
                        </div>

                        <!-- Ürünler -->
                        <div class="p-6">
                            <div class="space-y-3">
                                @foreach($subOrder->items as $item)
                                    <div class="flex items-center justify-between text-xs py-2 border-b border-slate-50 last:border-b-0">
                                        <div class="flex items-center gap-3">
                                            <div class="w-8 h-8 rounded-lg bg-slate-100 flex items-center justify-center text-slate-500 font-black text-xs">
                                                {{ $item->quantity }}x
                                            </div>
                                            <div>
                                                <h4 class="font-bold text-slate-900">{{ $item->product_name }}</h4>
                                                @if($item->variant)
                                                    <span class="text-[11px] text-slate-500">
                                                        {{ $item->variant->color ? 'Renk: '.$item->variant->color : '' }}
                                                        {{ $item->variant->size ? ' | Beden: '.$item->variant->size : '' }}
                                                    </span>
                                                @endif
                                            </div>
                                        </div>
                                        <div class="text-right">
                                            <span class="font-black text-slate-800">{{ number_format($item->price * $item->quantity, 2, ',', '.') }} TL</span>
                                            <span class="block text-[10px] text-slate-400 font-medium">Birim: {{ number_format($item->price, 2, ',', '.') }} TL</span>
                                        </div>
                                    </div>
                                @endforeach
                            </div>

                            @if($subOrder->cargo_company && $subOrder->tracking_number)
                                <div class="mt-4 pt-3 border-t border-slate-100 flex items-center gap-2 text-xs text-slate-600 bg-slate-50 p-2.5 rounded-xl">
                                    <i class="fa-solid fa-truck text-indigo-600"></i>
                                    <span class="font-bold text-slate-800">{{ $subOrder->cargo_company }}</span>
                                    <span class="text-slate-400">&bull;</span>
                                    <span>Takip No: <strong class="font-mono text-indigo-600">{{ $subOrder->tracking_number }}</strong></span>
                                </div>
                            @endif
                        </div>
                    </div>
                @endforeach

                <div class="pt-4">
                    {{ $orders->links() }}
                </div>
            </div>
        @endif

    </div>
</x-app-layout>
