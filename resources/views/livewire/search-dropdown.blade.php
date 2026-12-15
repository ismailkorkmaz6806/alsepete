<div class="relative w-full" x-data="{ isOpen: true }" @click.outside="isOpen = false">
    <form action="{{ route('search') }}" method="GET" class="w-full relative group">
        <input type="text" 
               name="q" 
               wire:model.live.debounce.250ms="query"
               @focus="isOpen = true"
               @keydown.escape.window="isOpen = false"
               autocomplete="off"
               placeholder="{{ __('Aradığınız ürün, kategori veya markayı yazınız') }}" 
               class="w-full bg-[#f3f3f3] border border-[#e6e6e6] focus:border-[#f27a1a] focus:bg-white focus:outline-none rounded-md py-2.5 pl-4 pr-12 text-[13px] text-[#333333] placeholder-[#8c8c8c] transition-colors">
        
        <div wire:loading class="absolute right-11 top-2.5 text-[#f27a1a] text-xs">
            <i class="fa-solid fa-circle-notch animate-spin"></i>
        </div>

        <button type="submit" title="{{ __('Ara') }}" class="absolute right-1.5 top-1/2 -translate-y-1/2 w-8 h-8 flex items-center justify-center text-[#f27a1a] hover:text-[#d96712] transition-colors cursor-pointer">
            <i class="fa-solid fa-magnifying-glass text-sm"></i>
        </button>
    </form>

    <!-- Autocomplete Canlı Öneri Açılır Menüsü -->
    @if(mb_strlen(trim($query)) >= 2)
        <div x-show="isOpen" 
             x-transition:enter="transition ease-out duration-150"
             x-transition:enter-start="opacity-0 translate-y-1"
             x-transition:enter-end="opacity-100 translate-y-0"
             x-transition:leave="transition ease-in duration-100"
             x-transition:leave-start="opacity-100 translate-y-0"
             x-transition:leave-end="opacity-0 translate-y-1"
             class="absolute left-0 right-0 top-full mt-1.5 bg-white rounded-lg border border-[#e6e6e6] shadow-xl overflow-hidden z-50 text-left">
            
            <div class="px-3.5 py-2.5 bg-[#fafafa] border-b border-[#eeeeee] flex items-center justify-between text-[11px] font-semibold text-[#666666]">
                <span>{{ __('Arama Önerileri') }}</span>
                <span class="text-[#f27a1a] font-bold">"{{ $query }}"</span>
            </div>

            <!-- Eşleşen Kategoriler & Markalar -->
            @if($categories->count() > 0 || $brands->count() > 0)
                <div class="p-3 bg-white border-b border-[#eeeeee] flex flex-wrap gap-1.5 text-xs">
                    @foreach($categories as $category)
                        <a href="{{ route('categories.show', $category->slug) }}" class="inline-flex items-center gap-1 px-2.5 py-1 rounded-md bg-orange-50 text-[#f27a1a] font-semibold hover:bg-orange-100 transition">
                            <i class="fa-solid fa-layer-group text-[10px]"></i>
                            <span>{{ $category->name }}</span>
                        </a>
                    @endforeach

                    @foreach($brands as $brand)
                        <a href="{{ route('search', ['marka' => $brand->slug]) }}" class="inline-flex items-center gap-1 px-2.5 py-1 rounded-md bg-[#f5f5f5] text-[#333333] font-semibold hover:bg-[#eeeeee] transition">
                            <i class="fa-solid fa-tag text-[10px] text-[#767676]"></i>
                            <span>{{ $brand->name }}</span>
                        </a>
                    @endforeach
                </div>
            @endif

            <!-- Eşleşen Ürünler -->
            <div class="divide-y divide-[#f2f2f2] max-h-80 overflow-y-auto">
                @forelse($products as $product)
                    @php $minPrice = $product->min_price; @endphp
                    <a href="{{ route('products.show', $product->slug) }}" class="flex items-center gap-3 p-3 hover:bg-[#fafafa] transition group">
                        <img src="{{ $product->featured_image }}" alt="{{ $product->name }}" class="w-10 h-10 object-cover rounded border border-[#e6e6e6] shrink-0 bg-[#f8f8f8]">
                        <div class="flex-1 min-w-0">
                            <div class="text-[11px] font-bold text-[#111111]">{{ $product->brand->name ?? 'AlSepete' }}</div>
                            <div class="text-xs text-[#333333] truncate group-hover:text-[#f27a1a] transition">
                                {{ $product->name }}
                            </div>
                        </div>
                        <div class="text-xs font-bold text-[#f27a1a] shrink-0 whitespace-nowrap">
                            {{ number_format($minPrice, 2, ',', '.') }} TL
                        </div>
                    </a>
                @empty
                    @if($categories->isEmpty() && $brands->isEmpty())
                        <div class="p-6 text-center text-xs text-[#8c8c8c]">
                            <i class="fa-solid fa-magnifying-glass mb-1 block text-base"></i>
                            {{ __('Sonuç bulunamadı.') }}
                        </div>
                    @endif
                @endforelse
            </div>

            <!-- Tüm Sonuçları Gör Butonu -->
            <a href="{{ route('search', ['q' => $query]) }}" class="block p-3 text-center text-xs font-semibold bg-[#fafafa] hover:bg-orange-50 text-[#f27a1a] transition border-t border-[#eeeeee]">
                <span>{{ __('Tüm Sonuçları Gör') }}</span> &rarr;
            </a>
        </div>
    @endif
</div>
