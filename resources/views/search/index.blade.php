<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-3">
            <div>
                <nav class="flex items-center gap-2 text-xs text-[#767676] mb-1">
                    <a href="{{ route('home') }}" class="hover:text-[#f27a1a] transition">{{ __('Ana Sayfa') }}</a>
                    <i class="fa-solid fa-chevron-right text-[9px] text-[#cccccc]"></i>
                    <span class="text-[#222222] font-semibold">{{ __('Arama Sonuçları') }}</span>
                </nav>
                <h1 class="text-xl font-bold text-[#222222] tracking-tight flex items-center gap-2">
                    @if($q)
                        <span>"{{ $q }}" {{ __('için arama sonuçları') }}</span>
                    @else
                        <span>{{ __('Tüm Ürünler') }}</span>
                    @endif
                    <span class="text-xs font-medium text-[#767676]">({{ $products->total() }} {{ __('ürün') }})</span>
                </h1>
            </div>

            <!-- Sağ Taraf: Sıralama Dropdown'ı -->
            <form action="{{ route('search') }}" method="GET" class="flex items-center gap-2">
                @if($q) <input type="hidden" name="q" value="{{ $q }}"> @endif
                @if(request('category')) <input type="hidden" name="category" value="{{ request('category') }}"> @endif
                @if(request('marka') || request('brand')) <input type="hidden" name="marka" value="{{ request('marka') ?: request('brand') }}"> @endif
                @if(request('min') || request('min_price')) <input type="hidden" name="min" value="{{ request('min') ?: request('min_price') }}"> @endif
                @if(request('max') || request('max_price')) <input type="hidden" name="max" value="{{ request('max') ?: request('max_price') }}"> @endif
                @if(request('renk') || request('color')) <input type="hidden" name="renk" value="{{ request('renk') ?: request('color') }}"> @endif
                @if(request('beden') || request('size')) <input type="hidden" name="beden" value="{{ request('beden') ?: request('size') }}"> @endif
                @if(request('stok') || request('in_stock')) <input type="hidden" name="stok" value="1"> @endif

                <label for="sort" class="text-xs font-semibold text-[#666666] hidden sm:inline">{{ __('Sırala:') }}</label>
                <select name="sort" id="sort" onchange="this.form.submit()" 
                        class="text-xs font-semibold text-[#333333] bg-white border border-[#d4d4d4] rounded-md px-3 py-2 focus:outline-none focus:border-[#f27a1a] cursor-pointer">
                    <option value="newest" {{ $sort === 'newest' ? 'selected' : '' }}>{{ __('En Yeniler') }}</option>
                    <option value="price_asc" {{ $sort === 'price_asc' ? 'selected' : '' }}>{{ __('Fiyat: Düşükten Yükseğe') }}</option>
                    <option value="price_desc" {{ $sort === 'price_desc' ? 'selected' : '' }}>{{ __('Fiyat: Yüksekten Düşüğe') }}</option>
                    <option value="rating" {{ $sort === 'rating' ? 'selected' : '' }}>{{ __('En Çok Değerlendirilenler') }}</option>
                </select>
            </form>
        </div>
    </x-slot>

    <div class="py-5 max-w-[1280px] mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex flex-col lg:flex-row gap-5">
            
            <!-- Sol Filtreleme Menüsü (URL Parametreli) -->
            <aside class="w-full lg:w-[230px] shrink-0">
                <div class="bg-white rounded-lg border border-[#e6e6e6] p-4 divide-y divide-[#eeeeee]">
                    <div class="flex items-center justify-between pb-3">
                        <span class="font-bold text-[13px] text-[#222222] flex items-center gap-2">
                            <i class="fa-solid fa-sliders text-[#f27a1a] text-xs"></i> {{ __('Filtreler') }}
                        </span>
                        @if(request()->anyFilled(['category', 'kategori', 'marka', 'brand', 'min', 'max', 'min_price', 'max_price', 'renk', 'color', 'beden', 'size', 'stok', 'in_stock']))
                            <a href="{{ route('search', ['q' => $q]) }}" class="text-[11px] text-[#d92626] hover:underline font-semibold">
                                {{ __('Temizle') }}
                            </a>
                        @endif
                    </div>

                    <form action="{{ route('search') }}" method="GET" class="divide-y divide-[#eeeeee]">
                        @if($q) <input type="hidden" name="q" value="{{ $q }}"> @endif
                        @if(request('sort')) <input type="hidden" name="sort" value="{{ request('sort') }}"> @endif

                        <!-- Kategoriler -->
                        <div class="py-3.5">
                            <label class="text-xs font-bold text-[#222222] block mb-2">{{ __('Kategoriler') }}</label>
                            <div class="space-y-1.5 max-h-48 overflow-y-auto pr-1 text-xs">
                                @foreach($categories as $category)
                                    <label class="flex items-center gap-2 cursor-pointer text-[#555555] hover:text-[#111111]">
                                        <input type="radio" name="category" value="{{ $category->id }}" onchange="this.form.submit()" 
                                               {{ request('category') == $category->id ? 'checked' : '' }}
                                               class="border-[#cccccc] text-[#f27a1a] focus:ring-[#f27a1a] accent-[#f27a1a]">
                                        <span class="{{ request('category') == $category->id ? 'font-bold text-[#f27a1a]' : '' }}">{{ $category->name }}</span>
                                    </label>
                                @endforeach
                            </div>
                        </div>

                        <!-- Markalar -->
                        <div class="py-3.5">
                            <label class="text-xs font-bold text-[#222222] block mb-2">{{ __('Markalar') }}</label>
                            <div class="space-y-1.5 max-h-48 overflow-y-auto pr-1 text-xs">
                                @foreach($brands as $brand)
                                    <label class="flex items-center gap-2 cursor-pointer text-[#555555] hover:text-[#111111]">
                                        <input type="radio" name="marka" value="{{ $brand->slug }}" onchange="this.form.submit()" 
                                               {{ (request('marka') == $brand->slug || request('brand') == $brand->slug) ? 'checked' : '' }}
                                               class="border-[#cccccc] text-[#f27a1a] focus:ring-[#f27a1a] accent-[#f27a1a]">
                                        <span class="{{ (request('marka') == $brand->slug || request('brand') == $brand->slug) ? 'font-bold text-[#f27a1a]' : '' }}">{{ $brand->name }}</span>
                                    </label>
                                @endforeach
                            </div>
                        </div>

                        <!-- Fiyat Aralığı (min - max) -->
                        <div class="py-3.5">
                            <label class="text-xs font-bold text-[#222222] block mb-2">{{ __('Fiyat Aralığı (TL)') }}</label>
                            <div class="flex items-center gap-1.5">
                                <input type="number" name="min" value="{{ request('min') ?: request('min_price') }}" placeholder="Min" 
                                       class="w-full text-xs bg-white border border-[#d4d4d4] focus:border-[#f27a1a] focus:outline-none rounded px-2.5 py-1.5 text-[#333333]">
                                <span class="text-[#8c8c8c] text-xs">-</span>
                                <input type="number" name="max" value="{{ request('max') ?: request('max_price') }}" placeholder="Max" 
                                       class="w-full text-xs bg-white border border-[#d4d4d4] focus:border-[#f27a1a] focus:outline-none rounded px-2.5 py-1.5 text-[#333333]">
                            </div>
                            <button type="submit" class="w-full mt-2 py-2 bg-[#f27a1a] hover:bg-[#d96712] text-white rounded text-xs font-semibold transition cursor-pointer">
                                {{ __('Filtrele') }}
                            </button>
                        </div>

                        <!-- Renk Seçimi -->
                        <div class="py-3.5">
                            <label class="text-xs font-bold text-[#222222] block mb-2">{{ __('Renk') }}</label>
                            <div class="flex flex-wrap gap-1.5">
                                @foreach(['Siyah', 'Beyaz', 'Mavi', 'Kırmızı', 'Gri', 'Yeşil', 'Gold', 'Pembe'] as $colorName)
                                    <label class="cursor-pointer">
                                        <input type="radio" name="renk" value="{{ $colorName }}" onchange="this.form.submit()" class="sr-only"
                                               {{ (request('renk') == $colorName || request('color') == $colorName) ? 'checked' : '' }}>
                                        <span class="inline-block px-2.5 py-1 rounded text-xs font-medium border transition-colors {{ (request('renk') == $colorName || request('color') == $colorName) ? 'bg-[#f27a1a] text-white border-[#f27a1a] font-semibold' : 'bg-[#fafafa] text-[#333333] border-[#e6e6e6] hover:border-[#f27a1a]' }}">
                                            {{ $colorName }}
                                        </span>
                                    </label>
                                @endforeach
                            </div>
                        </div>

                        <!-- Beden / Boyut Seçimi -->
                        <div class="py-3.5">
                            <label class="text-xs font-bold text-[#222222] block mb-2">{{ __('Beden / Boyut') }}</label>
                            <div class="flex flex-wrap gap-1.5">
                                @foreach(['S', 'M', 'L', 'XL', '128GB', '256GB', '512GB'] as $sizeName)
                                    <label class="cursor-pointer">
                                        <input type="radio" name="beden" value="{{ $sizeName }}" onchange="this.form.submit()" class="sr-only"
                                               {{ (request('beden') == $sizeName || request('size') == $sizeName) ? 'checked' : '' }}>
                                        <span class="inline-block px-2.5 py-1 rounded text-xs font-medium border transition-colors {{ (request('beden') == $sizeName || request('size') == $sizeName) ? 'bg-[#f27a1a] text-white border-[#f27a1a] font-semibold' : 'bg-[#fafafa] text-[#333333] border-[#e6e6e6] hover:border-[#f27a1a]' }}">
                                            {{ $sizeName }}
                                        </span>
                                    </label>
                                @endforeach
                            </div>
                        </div>

                        <!-- Sadece Stoktakiler -->
                        <div class="pt-3.5">
                            <label class="flex items-center gap-2 cursor-pointer text-xs font-medium text-[#333333]">
                                <input type="checkbox" name="stok" value="1" onchange="this.form.submit()" 
                                       {{ (request('stok') || request('in_stock')) ? 'checked' : '' }}
                                       class="rounded border-[#cccccc] text-[#f27a1a] focus:ring-[#f27a1a] accent-[#f27a1a]">
                                <span>{{ __('Sadece Stoktakiler') }}</span>
                            </label>
                        </div>
                    </form>
                </div>
            </aside>

            <!-- Sağ Taraf: Arama Sonuç Kartları Izgarası -->
            <div class="flex-1 space-y-6">
                <div class="flex items-center justify-between text-xs text-[#767676] font-medium">
                    <span>
                        <strong class="text-[#111111]">{{ $products->total() }}</strong> {{ __('ürün bulundu') }}
                    </span>
                </div>

                @if($products->count() > 0)
                    <div class="grid grid-cols-2 md:grid-cols-3 xl:grid-cols-4 gap-3.5">
                        @foreach($products as $product)
                            <x-product-card :product="$product" />
                        @endforeach
                    </div>

                    <!-- Sayfalama -->
                    <div class="pt-4 border-t border-[#eeeeee]">
                        {{ $products->links() }}
                    </div>
                @else
                    <div class="bg-white rounded-lg border border-[#e6e6e6] p-12 text-center space-y-4">
                        <div class="w-14 h-14 rounded-full bg-[#f5f5f5] text-[#8c8c8c] flex items-center justify-center mx-auto text-xl">
                            <i class="fa-solid fa-magnifying-glass"></i>
                        </div>
                        <h3 class="text-base font-bold text-[#222222]">{{ __('Aramanızla eşleşen ürün bulunamadı.') }}</h3>
                        <p class="text-xs text-[#767676] max-w-md mx-auto">{{ __('Farklı bir anahtar kelime deneyebilir veya filtreleri sıfırlayabilirsiniz.') }}</p>
                        <div>
                            <a href="{{ route('search') }}" class="inline-flex items-center gap-2 px-4 py-2 bg-[#f27a1a] hover:bg-[#d96712] text-white rounded-md text-xs font-semibold transition-colors">
                                {{ __('Tüm Ürünleri Gör') }}
                            </a>
                        </div>
                    </div>
                @endif
            </div>

        </div>
    </div>
</x-app-layout>
