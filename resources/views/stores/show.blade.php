<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-4">
            <div class="flex items-center gap-3.5">
                <div class="w-12 h-12 rounded-lg bg-[#222222] text-white flex items-center justify-center text-lg font-bold shrink-0">
                    <i class="fa-solid fa-store text-[#f27a1a]"></i>
                </div>
                <div>
                    <div class="flex items-center gap-2 mb-0.5">
                        <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-sm text-[11px] font-semibold bg-emerald-50 text-emerald-700 border border-emerald-200">
                            <i class="fa-solid fa-circle-check text-emerald-600 text-[10px]"></i> {{ __('Onaylı Satıcı Mağazası') }}
                        </span>
                        <span class="text-xs text-[#cccccc]">|</span>
                        <span class="text-xs text-[#767676]">{{ __('Kayıt:') }} {{ $seller->created_at->format('M Y') }}</span>
                    </div>
                    <h1 class="text-xl sm:text-2xl font-bold text-[#222222] tracking-tight">
                        {{ $seller->store_name }}
                    </h1>
                </div>
            </div>

            <!-- Sağ Taraf: Sıralama Dropdown'ı -->
            <form action="{{ route('stores.show', $seller->slug) }}" method="GET" class="flex items-center gap-2">
                @if(request('q')) <input type="hidden" name="q" value="{{ request('q') }}"> @endif
                @if(request('category')) <input type="hidden" name="category" value="{{ request('category') }}"> @endif
                @if(request('brand') || request('marka')) <input type="hidden" name="brand" value="{{ request('brand') ?: request('marka') }}"> @endif
                @if(request('min') || request('min_price')) <input type="hidden" name="min" value="{{ request('min') ?: request('min_price') }}"> @endif
                @if(request('max') || request('max_price')) <input type="hidden" name="max" value="{{ request('max') ?: request('max_price') }}"> @endif
                @if(request('renk') || request('color')) <input type="hidden" name="renk" value="{{ request('renk') ?: request('color') }}"> @endif
                @if(request('beden') || request('size')) <input type="hidden" name="beden" value="{{ request('beden') ?: request('size') }}"> @endif
                @if(request('in_stock') || request('stok')) <input type="hidden" name="in_stock" value="1"> @endif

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
            
            <!-- Sol Filtreleme Menüsü -->
            <aside class="w-full lg:w-[230px] shrink-0">
                <div class="bg-white rounded-lg border border-[#e6e6e6] p-4 divide-y divide-[#eeeeee]">
                    <div class="flex items-center justify-between pb-3">
                        <span class="font-bold text-[13px] text-[#222222] flex items-center gap-2">
                            <i class="fa-solid fa-sliders text-[#f27a1a] text-xs"></i> {{ __('Mağaza Filtreleri') }}
                        </span>
                        @if(request()->anyFilled(['category', 'brand', 'marka', 'min', 'max', 'min_price', 'max_price', 'renk', 'color', 'beden', 'size', 'in_stock', 'stok']))
                            <a href="{{ route('stores.show', $seller->slug) }}" class="text-[11px] text-[#d92626] hover:underline font-semibold">
                                {{ __('Temizle') }}
                            </a>
                        @endif
                    </div>

                    <form action="{{ route('stores.show', $seller->slug) }}" method="GET" class="divide-y divide-[#eeeeee]">
                        @if(request('sort')) <input type="hidden" name="sort" value="{{ request('sort') }}"> @endif

                        <!-- Kategoriler -->
                        @if($categories->count() > 0)
                            <div class="py-3.5">
                                <label class="text-xs font-bold text-[#222222] block mb-2">{{ __('Kategoriler') }}</label>
                                <div class="space-y-1.5 max-h-48 overflow-y-auto pr-1 text-xs">
                                    @foreach($categories as $cat)
                                        <label class="flex items-center gap-2 cursor-pointer text-[#555555] hover:text-[#111111]">
                                            <input type="radio" name="category" value="{{ $cat->id }}" onchange="this.form.submit()" 
                                                   {{ request('category') == $cat->id ? 'checked' : '' }}
                                                   class="border-[#cccccc] text-[#f27a1a] focus:ring-[#f27a1a] accent-[#f27a1a]">
                                            <span class="{{ request('category') == $cat->id ? 'font-bold text-[#f27a1a]' : '' }}">{{ $cat->name }}</span>
                                        </label>
                                    @endforeach
                                </div>
                            </div>
                        @endif

                        <!-- Markalar -->
                        @if($brands->count() > 0)
                            <div class="py-3.5">
                                <label class="text-xs font-bold text-[#222222] block mb-2">{{ __('Markalar') }}</label>
                                <div class="space-y-1.5 max-h-48 overflow-y-auto pr-1 text-xs">
                                    @foreach($brands as $brand)
                                        <label class="flex items-center gap-2 cursor-pointer text-[#555555] hover:text-[#111111]">
                                            <input type="radio" name="brand" value="{{ $brand->slug }}" onchange="this.form.submit()" 
                                                   {{ (request('brand') == $brand->slug || request('marka') == $brand->slug) ? 'checked' : '' }}
                                                   class="border-[#cccccc] text-[#f27a1a] focus:ring-[#f27a1a] accent-[#f27a1a]">
                                            <span class="{{ (request('brand') == $brand->slug || request('marka') == $brand->slug) ? 'font-bold text-[#f27a1a]' : '' }}">{{ $brand->name }}</span>
                                        </label>
                                    @endforeach
                                </div>
                            </div>
                        @endif

                        <!-- Fiyat Aralığı -->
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

                        <!-- Stok Durumu -->
                        <div class="pt-3.5">
                            <label class="flex items-center gap-2 cursor-pointer text-xs font-medium text-[#333333]">
                                <input type="checkbox" name="in_stock" value="1" onchange="this.form.submit()" 
                                       {{ (request('in_stock') || request('stok')) ? 'checked' : '' }}
                                       class="rounded border-[#cccccc] text-[#f27a1a] focus:ring-[#f27a1a] accent-[#f27a1a]">
                                <span>{{ __('Sadece Stoktakiler') }}</span>
                            </label>
                        </div>
                    </form>
                </div>
            </aside>

            <!-- Sağ Ürün Kartları Izgarası -->
            <div class="flex-1 space-y-6">
                <div class="flex items-center justify-between text-xs text-[#767676] font-medium">
                    <span>
                        <strong class="text-[#111111]">{{ $products->total() }}</strong> {{ __('ürün listeleniyor') }}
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
                            <i class="fa-solid fa-box-open"></i>
                        </div>
                        <h3 class="text-base font-bold text-[#222222]">{{ __('Bu mağazada filtrelere uygun ürün bulunamadı.') }}</h3>
                        <p class="text-xs text-[#767676] max-w-md mx-auto">{{ __('Farklı bir filtre deneyebilir veya mağaza sayfasına geri dönebilirsiniz.') }}</p>
                        <div>
                            <a href="{{ route('stores.show', $seller->slug) }}" class="inline-flex items-center gap-2 px-4 py-2 bg-[#f27a1a] hover:bg-[#d96712] text-white rounded-md text-xs font-semibold transition-colors">
                                {{ __('Filtreleri Sıfırla') }}
                            </a>
                        </div>
                    </div>
                @endif
            </div>

        </div>
    </div>
</x-app-layout>
