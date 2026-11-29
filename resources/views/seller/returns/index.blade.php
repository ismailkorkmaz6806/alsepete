<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <div>
                <div class="flex items-center gap-2 mb-1">
                    <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full text-xs font-bold bg-purple-100 text-purple-800">
                        <i class="fa-solid fa-rotate-left"></i> {{ __('Müşteri İade Yönetimi') }}
                    </span>
                    <span class="text-xs text-slate-400">|</span>
                    <span class="text-xs text-slate-500 font-medium">{{ Auth::user()->seller->store_name }}</span>
                </div>
                <h2 class="font-black text-2xl text-slate-900 leading-tight">
                    {{ __('İade Talepleri') }}
                </h2>
            </div>
            <a href="{{ route('seller.dashboard') }}" class="inline-flex items-center gap-1.5 px-3 py-2 bg-white border border-slate-200 text-slate-700 hover:text-indigo-600 text-xs font-bold rounded-xl shadow-xs transition-colors">
                <i class="fa-solid fa-arrow-left"></i> {{ __('Satıcı Paneli') }}
            </a>
        </div>
    </x-slot>

    <div class="py-8 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">

        @if(session('success'))
            <div class="p-4 bg-emerald-50 border border-emerald-200 rounded-2xl flex items-center gap-3 text-emerald-800 text-xs font-bold shadow-xs">
                <i class="fa-solid fa-circle-check text-emerald-600 text-base"></i>
                <span>{{ session('success') }}</span>
            </div>
        @endif

        @if($returns->isEmpty())
            <div class="bg-white rounded-3xl p-12 text-center border border-slate-200/80 shadow-xs max-w-md mx-auto">
                <div class="w-16 h-16 bg-slate-50 text-slate-400 rounded-3xl flex items-center justify-center mx-auto mb-4 text-2xl shadow-xs">
                    <i class="fa-solid fa-box-archive"></i>
                </div>
                <h3 class="text-base font-black text-slate-900 mb-1">{{ __('İade Talebi Yok') }}</h3>
                <p class="text-xs text-slate-500">
                    {{ __('Mağazanıza ait herhangi bir aktif veya sonuçlanmış iade talebi bulunmamaktadır.') }}
                </p>
            </div>
        @else
            <div class="space-y-4">
                @foreach($returns as $return)
                    @php
                        $statusBadge = match($return->status) {
                            'beklemede' => 'bg-amber-100 text-amber-800 border-amber-200',
                            'onaylandi' => 'bg-emerald-100 text-emerald-800 border-emerald-200',
                            'reddedildi' => 'bg-rose-100 text-rose-800 border-rose-200',
                            default => 'bg-slate-100 text-slate-700 border-slate-200',
                        };
                        $statusLabel = match($return->status) {
                            'beklemede' => 'İnceleme Bekliyor',
                            'onaylandi' => 'Onaylandı',
                            'reddedildi' => 'Reddedildi',
                            default => $return->status,
                        };
                    @endphp
                    <div class="bg-white rounded-3xl border border-slate-200/80 shadow-xs p-6 space-y-4">
                        <div class="flex flex-wrap items-center justify-between gap-4 pb-3 border-b border-slate-100">
                            <div>
                                <span class="text-[10px] uppercase font-bold text-slate-400 block">{{ __('Talep No / Tarih') }}</span>
                                <span class="font-black text-slate-900 font-mono text-xs">#RET-{{ $return->id }} &bull; {{ $return->created_at->translatedFormat('d F Y - H:i') }}</span>
                            </div>
                            <div>
                                <span class="text-[10px] uppercase font-bold text-slate-400 block">{{ __('Müşteri') }}</span>
                                <span class="font-bold text-slate-800 text-xs">{{ $return->orderItem->subOrder->order->user->name ?? 'Müşteri' }}</span>
                            </div>
                            <div>
                                <span class="text-[10px] uppercase font-bold text-slate-400 block">{{ __('İade Tutarı') }}</span>
                                <span class="font-black text-indigo-600 text-sm">{{ number_format($return->refund_amount, 2, ',', '.') }} TL</span>
                            </div>
                            <span class="text-[10px] font-bold px-3 py-1 rounded-full border {{ $statusBadge }}">
                                {{ $statusLabel }}
                            </span>
                        </div>

                        <!-- Ürün ve Sebep -->
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 text-xs">
                            <div class="bg-slate-50 p-4 rounded-2xl space-y-1">
                                <span class="text-[10px] uppercase font-bold text-slate-400 block">{{ __('İade Edilen Ürün') }}</span>
                                <h4 class="font-bold text-slate-900">{{ $return->orderItem->product_name }}</h4>
                                <span class="text-slate-500 text-[11px]">Adet: {{ $return->orderItem->quantity }}x &bull; Birim: {{ number_format($return->orderItem->price, 2, ',', '.') }} TL</span>
                            </div>

                            <div class="bg-slate-50 p-4 rounded-2xl space-y-1">
                                <span class="text-[10px] uppercase font-bold text-slate-400 block">{{ __('Müşteri İade Nedeni') }}</span>
                                <p class="text-slate-700 italic">"{{ $return->reason }}"</p>
                            </div>
                        </div>

                        <!-- Aksiyon Butonları -->
                        @if($return->status === 'beklemede')
                            <div class="flex items-center justify-end gap-2 pt-2 border-t border-slate-100">
                                <form action="{{ route('seller.returns.update', $return->id) }}" method="POST" class="inline">
                                    @csrf
                                    @method('PATCH')
                                    <input type="hidden" name="status" value="reddedildi">
                                    <button type="submit" class="px-4 py-2 bg-rose-50 hover:bg-rose-100 text-rose-700 text-xs font-bold rounded-xl transition-colors">
                                        <i class="fa-solid fa-xmark mr-1"></i> {{ __('Talebi Reddet') }}
                                    </button>
                                </form>

                                <form action="{{ route('seller.returns.update', $return->id) }}" method="POST" class="inline">
                                    @csrf
                                    @method('PATCH')
                                    <input type="hidden" name="status" value="onaylandi">
                                    <button type="submit" class="px-4 py-2 bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-black rounded-xl shadow-xs transition-colors">
                                        <i class="fa-solid fa-check mr-1"></i> {{ __('İadeyi Onayla & Kabul Et') }}
                                    </button>
                                </form>
                            </div>
                        @endif
                    </div>
                @endforeach

                <div class="pt-2">
                    {{ $returns->links() }}
                </div>
            </div>
        @endif

    </div>
</x-app-layout>
