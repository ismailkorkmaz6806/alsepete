<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
            <div>
                <div class="flex items-center gap-2 mb-1">
                    <a href="{{ route('seller.orders.index') }}" class="text-xs font-bold text-indigo-600 hover:underline">
                        <i class="fa-solid fa-arrow-left mr-1"></i> {{ __('Sipariş Listesine Dön') }}
                    </a>
                </div>
                <h2 class="font-black text-2xl text-slate-900 leading-tight flex items-center gap-2">
                    <span>{{ __('Alt Sipariş Detayı') }}:</span>
                    <span class="font-mono text-indigo-600">#{{ $subOrder->id }}</span>
                </h2>
            </div>

            <div class="flex items-center gap-3">
                <a href="{{ route('seller.orders.invoice', $subOrder->id) }}" class="inline-flex items-center gap-1.5 text-xs font-bold text-white bg-indigo-600 hover:bg-indigo-700 px-3.5 py-2 rounded-xl shadow-xs transition-colors">
                    <i class="fa-solid fa-file-pdf"></i> {{ __('PDF Fatura İndir') }}
                </a>
                <span class="text-xs text-slate-500 bg-white border border-slate-200 px-3.5 py-2 rounded-xl shadow-xs">
                    {{ __('Ana Sipariş No:') }} <strong class="font-mono text-slate-900">{{ $subOrder->order->order_number }}</strong>
                </span>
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

        @if($subOrder->order?->is_gift)
            <div class="p-4 bg-pink-50 border border-pink-200 rounded-2xl flex items-start gap-3 text-pink-900 text-xs shadow-xs">
                <i class="fa-solid fa-gift text-pink-600 text-base mt-0.5"></i>
                <div>
                    <div class="font-black">Hediye Paketi Siparişi {{ $subOrder->order->hide_prices_on_invoice ? '(Fiyatsız Hediye Fişi)' : '' }}</div>
                    @if($subOrder->order->gift_note)
                        <p class="mt-1 text-pink-800">Hediye Notu: <em>"{{ $subOrder->order->gift_note }}"</em></p>
                    @endif
                </div>
            </div>
        @endif

        @if($errors->any())
            <div class="p-4 bg-rose-50 border border-rose-200 rounded-2xl space-y-1 text-rose-800 text-xs font-bold shadow-xs">
                @foreach($errors->all() as $error)
                    <div class="flex items-center gap-2">
                        <i class="fa-solid fa-circle-exclamation text-rose-600"></i>
                        <span>{{ $error }}</span>
                    </div>
                @endforeach
            </div>
        @endif

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

            <!-- Sol Sütun: Sipariş Durumu Güncelleme ve Kargo Girişi -->
            <div class="lg:col-span-1 space-y-6">
                
                <!-- Durum Güncelleme Kartı -->
                <div class="bg-white p-6 rounded-3xl border border-slate-200/80 shadow-xs space-y-5" x-data="{ currentStatus: '{{ old('status', $subOrder->status) }}' }">
                    <div class="flex items-center justify-between pb-3 border-b border-slate-100">
                        <h3 class="font-black text-sm text-slate-900 flex items-center gap-2">
                            <i class="fa-solid fa-arrows-rotate text-indigo-600"></i>
                            {{ __('Sipariş Durumu & Kargo') }}
                        </h3>
                        @php
                            $statusColors = [
                                'onay_bekliyor' => 'bg-amber-100 text-amber-800',
                                'hazirlaniyor' => 'bg-blue-100 text-blue-800',
                                'kargoya_verildi' => 'bg-indigo-100 text-indigo-800',
                                'teslim_edildi' => 'bg-emerald-100 text-emerald-800',
                                'iptal' => 'bg-rose-100 text-rose-800',
                                'iade' => 'bg-purple-100 text-purple-800',
                            ];
                        @endphp
                        <span class="text-[10px] font-black px-2.5 py-0.5 rounded-full {{ $statusColors[$subOrder->status] ?? 'bg-slate-100 text-slate-700' }}">
                            {{ strtoupper(str_replace('_', ' ', $subOrder->status)) }}
                        </span>
                    </div>

                    <form action="{{ route('seller.orders.status', $subOrder->id) }}" method="POST" class="space-y-4">
                        @csrf
                        @method('PATCH')

                        <div>
                            <label class="block text-xs font-bold text-slate-700 mb-1.5">{{ __('Durumu Değiştir') }}</label>
                            <select name="status" x-model="currentStatus" class="w-full text-xs font-medium rounded-xl border-slate-200 focus:border-indigo-500 focus:ring-1 focus:ring-indigo-500 bg-slate-50">
                                <option value="onay_bekliyor" {{ $subOrder->status === 'onay_bekliyor' ? 'selected' : '' }}>1. Onay Bekliyor</option>
                                <option value="hazirlaniyor" {{ $subOrder->status === 'hazirlaniyor' ? 'selected' : '' }}>2. Hazırlanıyor</option>
                                <option value="kargoya_verildi" {{ $subOrder->status === 'kargoya_verildi' ? 'selected' : '' }}>3. Kargoya Verildi</option>
                                <option value="teslim_edildi" {{ $subOrder->status === 'teslim_edildi' ? 'selected' : '' }}>4. Teslim Edildi</option>
                                <option value="iptal" {{ $subOrder->status === 'iptal' ? 'selected' : '' }}>İptal Et</option>
                            </select>
                        </div>

                        <!-- Kargo Alanları (Kargoya Verildi seçildiğinde veya zaten kargodaysa görünür) -->
                        <div x-show="currentStatus === 'kargoya_verildi' || currentStatus === 'teslim_edildi'" class="space-y-3 pt-3 border-t border-slate-100">
                            <div>
                                <label class="block text-xs font-bold text-slate-700 mb-1.5">
                                    {{ __('Kargo Firması') }} <span class="text-rose-500">*</span>
                                </label>
                                <input type="text" 
                                       name="cargo_company" 
                                       list="cargo-companies"
                                       value="{{ old('cargo_company', $subOrder->cargo_company) }}" 
                                       placeholder="Örn: Yurtiçi Kargo" 
                                       class="w-full text-xs rounded-xl border-slate-200 focus:border-indigo-500 focus:ring-1 focus:ring-indigo-500 bg-slate-50">
                                <datalist id="cargo-companies">
                                    <option value="Yurtiçi Kargo">
                                    <option value="Aras Kargo">
                                    <option value="MNG Kargo">
                                    <option value="Sürat Kargo">
                                    <option value="PTT Kargo">
                                    <option value="Trendyol Express">
                                    <option value="Hepsijet">
                                    <option value="Kolay Gelsin">
                                </datalist>
                            </div>

                            <div>
                                <label class="block text-xs font-bold text-slate-700 mb-1.5">
                                    {{ __('Kargo Takip Numarası') }} <span class="text-rose-500">*</span>
                                </label>
                                <input type="text" 
                                       name="tracking_number" 
                                       value="{{ old('tracking_number', $subOrder->tracking_number) }}" 
                                       placeholder="Örn: TR123456789" 
                                       class="w-full text-xs font-mono rounded-xl border-slate-200 focus:border-indigo-500 focus:ring-1 focus:ring-indigo-500 bg-slate-50">
                            </div>
                        </div>

                        <button type="submit" class="w-full py-2.5 bg-indigo-600 hover:bg-indigo-700 text-white text-xs font-black rounded-xl shadow-xs transition-colors flex items-center justify-center gap-2">
                            <i class="fa-solid fa-floppy-disk"></i> {{ __('Durumu Kaydet & Bildir') }}
                        </button>
                    </form>
                    <p class="text-[11px] text-slate-400 text-center">
                        {{ __('Durum güncellendiğinde müşterinin hesabına anında bildirim gönderilir.') }}
                    </p>
                </div>

                <!-- Teslimat Adresi Kartı -->
                <div class="bg-white p-6 rounded-3xl border border-slate-200/80 shadow-xs space-y-3">
                    <h3 class="font-black text-sm text-slate-900 flex items-center gap-2 pb-2 border-b border-slate-100">
                        <i class="fa-solid fa-location-dot text-indigo-600"></i>
                        {{ __('Müşteri & Teslimat Bilgisi') }}
                    </h3>
                    <div class="text-xs space-y-1.5 text-slate-600">
                        <p><strong class="text-slate-800">{{ __('Alıcı:') }}</strong> {{ $subOrder->order->user->name ?? 'Müşteri' }}</p>
                        <p><strong class="text-slate-800">{{ __('E-posta:') }}</strong> {{ $subOrder->order->user->email ?? '-' }}</p>
                        @if(is_array($subOrder->order->address))
                            <div class="mt-2 pt-2 border-t border-slate-100 text-xs">
                                <span class="block font-bold text-slate-800 mb-0.5">{{ $subOrder->order->address['title'] ?? 'Teslimat Adresi' }}</span>
                                <p class="text-slate-600 leading-relaxed">{{ $subOrder->order->address['full_address'] ?? '' }}</p>
                                <p class="text-slate-500 font-medium">{{ $subOrder->order->address['district'] ?? '' }} / {{ $subOrder->order->address['city'] ?? '' }}</p>
                            </div>
                        @endif
                    </div>
                </div>

            </div>

            <!-- Sağ Sütun: Sipariş Kalemleri ve Finansal Özet -->
            <div class="lg:col-span-2 space-y-6">

                <!-- Sipariş Kalemleri -->
                <div class="bg-white p-6 rounded-3xl border border-slate-200/80 shadow-xs space-y-4">
                    <h3 class="font-black text-sm text-slate-900 flex items-center gap-2 pb-3 border-b border-slate-100">
                        <i class="fa-solid fa-box-open text-indigo-600"></i>
                        {{ __('Mağazanıza Ait Ürünler') }} ({{ $subOrder->items->count() }})
                    </h3>

                    <div class="divide-y divide-slate-100">
                        @php $subTotal = 0; @endphp
                        @foreach($subOrder->items as $item)
                            @php 
                                $itemTotal = $item->price * $item->quantity;
                                $subTotal += $itemTotal;
                            @endphp
                            <div class="py-4 flex items-center justify-between gap-4">
                                <div class="flex items-center gap-3">
                                    <div class="w-10 h-10 rounded-xl bg-slate-100 flex items-center justify-center font-black text-xs text-slate-600 shrink-0">
                                        {{ $item->quantity }}x
                                    </div>
                                    <div>
                                        <h4 class="font-bold text-slate-900 text-xs">{{ $item->product_name }}</h4>
                                        @if($item->variant)
                                            <span class="text-[11px] text-slate-500">
                                                {{ $item->variant->sku ? 'SKU: '.$item->variant->sku : '' }}
                                                {{ $item->variant->color ? ' &bull; Renk: '.$item->variant->color : '' }}
                                                {{ $item->variant->size ? ' &bull; Beden: '.$item->variant->size : '' }}
                                            </span>
                                        @endif
                                    </div>
                                </div>
                                <div class="text-right shrink-0">
                                    <span class="block font-black text-slate-900 text-xs">{{ number_format($itemTotal, 2, ',', '.') }} TL</span>
                                    <span class="text-[10px] text-slate-400">Birim: {{ number_format($item->price, 2, ',', '.') }} TL</span>
                                </div>
                            </div>
                        @endforeach
                    </div>

                    <!-- Finansal Hakediş Özeti -->
                    <div class="mt-4 pt-4 border-t border-slate-100 bg-slate-50/70 p-4 rounded-2xl text-xs space-y-2">
                        <div class="flex justify-between text-slate-600">
                            <span>{{ __('Ürün Kalemleri Toplamı:') }}</span>
                            <span class="font-bold text-slate-800">{{ number_format($subTotal, 2, ',', '.') }} TL</span>
                        </div>
                        <div class="flex justify-between text-slate-600">
                            <span>{{ __('Platform Komisyon Kesintisi:') }}</span>
                            <span class="font-bold text-rose-600">-{{ number_format($subOrder->commission_amount, 2, ',', '.') }} TL</span>
                        </div>
                        <div class="flex justify-between pt-2 border-t border-slate-200 text-sm font-black text-slate-900">
                            <span>{{ __('Mağaza Net Hakediş:') }}</span>
                            <span class="text-emerald-600">{{ number_format(max(0, $subTotal - $subOrder->commission_amount), 2, ',', '.') }} TL</span>
                        </div>
                    </div>
                </div>

            </div>

        </div>

    </div>
</x-app-layout>
