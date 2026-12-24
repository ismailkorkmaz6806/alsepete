<div>
    @if($bundleProducts->count() >= 2)
        <div class="bg-white rounded-3xl border border-slate-200/80 shadow-xs p-6 lg:p-8 space-y-5">
            <div class="flex flex-wrap items-center justify-between gap-3 border-b border-slate-100 pb-4">
                <div>
                    <span class="inline-flex items-center gap-1.5 text-[10px] font-black uppercase tracking-wider text-indigo-700 bg-indigo-50 px-2.5 py-1 rounded-full mb-1">
                        <i class="fa-solid fa-layer-group"></i> Birlikte Al
                    </span>
                    <h3 class="text-lg font-black text-slate-900">Sıklıkla Birlikte Alınanlar</h3>
                </div>
                <span class="text-xs text-slate-500">İstediğin ürünleri seç, tek tıkla sepete ekle.</span>
            </div>

            <div class="flex flex-col lg:flex-row items-stretch lg:items-center gap-5">
                <!-- Ürünler -->
                <div class="flex-1 flex flex-wrap items-center gap-3">
                    @foreach($bundleProducts as $idx => $bp)
                        @php
                            $v = $bp->variants->first();
                            $isSelected = in_array($bp->id, $selectedIds, true);
                        @endphp
                        @if($idx > 0)
                            <div class="w-7 h-7 rounded-full bg-slate-100 text-slate-500 flex items-center justify-center font-black text-sm shrink-0">+</div>
                        @endif
                        <div class="flex-1 min-w-[165px] max-w-[220px] p-3 rounded-2xl border transition-all {{ $isSelected ? 'border-indigo-300 bg-indigo-50/30' : 'border-slate-200 opacity-60' }}">
                            <label class="flex items-center justify-between gap-2 mb-2 cursor-pointer">
                                <input type="checkbox" wire:click="toggleProduct({{ $bp->id }})" @checked($isSelected) class="rounded text-indigo-600 focus:ring-indigo-500">
                                <span class="text-[10px] font-bold {{ $bp->id === $mainProduct->id ? 'text-indigo-600' : 'text-slate-400' }}">
                                    {{ $bp->id === $mainProduct->id ? 'Bu Ürün' : 'Tamamlayıcı' }}
                                </span>
                            </label>
                            <a href="{{ route('products.show', $bp->slug) }}" class="block">
                                <div class="aspect-square max-h-24 mx-auto rounded-xl bg-white p-1.5 mb-2 flex items-center justify-center">
                                    <img src="{{ $bp->featured_image }}" alt="{{ $bp->name }}" class="w-full h-full object-contain">
                                </div>
                                <div class="text-xs font-bold text-slate-800 line-clamp-2 min-h-[2rem]">{{ $bp->name }}</div>
                            </a>
                            @if($v)
                                <div class="text-sm font-black text-indigo-600 mt-1.5">
                                    {{ number_format((float) ($v->discount_price ?? $v->price), 2, ',', '.') }} TL
                                </div>
                            @endif
                        </div>
                    @endforeach
                </div>

                <!-- Toplam & Sepete Ekle -->
                <div class="lg:w-64 shrink-0 bg-slate-50 border border-slate-200/80 rounded-2xl p-5 flex flex-col justify-between space-y-4">
                    <div>
                        <div class="text-xs text-slate-500 font-semibold">Seçili {{ count($selectedIds) }} Ürün Toplamı</div>
                        <div class="text-2xl font-black text-slate-900 mt-1">
                            {{ number_format($selectedTotal, 2, ',', '.') }} TL
                        </div>
                    </div>

                    <button
                        type="button"
                        wire:click="addBundleToCart"
                        wire:loading.attr="disabled"
                        class="w-full bg-indigo-600 hover:bg-indigo-700 text-white font-black text-xs py-3 px-4 rounded-xl shadow-md shadow-indigo-500/20 transition-all flex items-center justify-center gap-2 cursor-pointer disabled:opacity-50"
                    >
                        <i class="fa-solid fa-cart-plus"></i>
                        <span>Seçili {{ count($selectedIds) }} Ürünü Sepete Ekle</span>
                    </button>

                    @if($feedbackMessage)
                        <div class="text-[11px] font-bold text-center {{ $addedBundle ? 'text-emerald-600' : 'text-rose-600' }}">
                            {{ $feedbackMessage }}
                        </div>
                    @endif
                </div>
            </div>
        </div>
    @endif
</div>
