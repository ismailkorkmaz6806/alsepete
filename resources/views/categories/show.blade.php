<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-3">
            <div>
                <!-- Ekmek Kırıntısı (Breadcrumbs) -->
                <nav class="flex items-center text-xs text-[#767676] gap-2 mb-1">
                    <a href="{{ route('home') }}" class="hover:text-[#f27a1a] transition-colors">
                        {{ __('Ana Sayfa') }}
                    </a>
                    <i class="fa-solid fa-chevron-right text-[9px] text-[#cccccc]"></i>
                    @if($category->parent)
                        <a href="{{ route('categories.show', $category->parent->slug) }}" class="hover:text-[#f27a1a] transition-colors">
                            {{ __($category->parent->name) }}
                        </a>
                        <i class="fa-solid fa-chevron-right text-[9px] text-[#cccccc]"></i>
                    @endif
                    <span class="font-semibold text-[#222222]">{{ __($category->name) }}</span>
                </nav>
                <h1 class="text-xl font-bold text-[#222222] tracking-tight flex items-center gap-2.5">
                    <span>{{ __($category->name) }}</span>
                    <span class="text-xs font-medium text-[#767676]">
                        ({{ $products->total() }} {{ __('Ürün') }})
                    </span>
                </h1>
            </div>

            <!-- Sıralama Açılır Menüsü -->
            <form method="GET" action="{{ route('categories.show', $category->slug) }}" class="flex items-center gap-2">
                @if(request('brand'))
                    <input type="hidden" name="brand" value="{{ request('brand') }}">
                @endif
                @if(request('min_price'))
                    <input type="hidden" name="min_price" value="{{ request('min_price') }}">
                @endif
                @if(request('max_price'))
                    <input type="hidden" name="max_price" value="{{ request('max_price') }}">
                @endif
                @if(request('in_stock'))
                    <input type="hidden" name="in_stock" value="{{ request('in_stock') }}">
                @endif

                <label for="sort" class="text-xs font-semibold text-[#666666] hidden sm:inline">{{ __('Sırala:') }}</label>
                <select name="sort" 
                        id="sort" 
                        onchange="this.form.submit()" 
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
        
        <!-- Alt Kategoriler Şeridi -->
        @if($category->children->count() > 0)
            <div class="mb-5 flex items-center gap-2 overflow-x-auto pb-1">
                <span class="text-xs font-semibold text-[#767676] shrink-0">{{ __('Alt Kategoriler:') }}</span>
                @foreach($category->children as $child)
                    <a href="{{ route('categories.show', $child->slug) }}" 
                       class="px-3 py-1.5 rounded-md bg-white border border-[#e6e6e6] text-xs font-medium text-[#333333] hover:border-[#f27a1a] hover:text-[#f27a1a] transition-colors shrink-0">
                        {{ __($child->name) }}
                    </a>
                @endforeach
            </div>
        @endif

        <div class="flex flex-col lg:flex-row gap-5">
            
            <!-- Sol Sütun: Yapısal Düz Filtre Menüsü -->
            <aside class="w-full lg:w-[230px] shrink-0">
                <div class="bg-white rounded-lg border border-[#e6e6e6] p-4 divide-y divide-[#eeeeee]">
                    <div class="flex items-center justify-between pb-3">
                        <h3 class="font-bold text-[13px] text-[#222222] flex items-center gap-2">
                            <i class="fa-solid fa-sliders text-[#f27a1a] text-xs"></i> {{ __('Filtreler') }}
                        </h3>
                        @if(request()->anyFilled(['brand', 'min_price', 'max_price', 'in_stock']))
                            <a href="{{ route('categories.show', $category->slug) }}" class="text-[11px] font-semibold text-[#d92626] hover:underline">
                                {{ __('Temizle') }}
                            </a>
                        @endif
                    </div>

                    <form method="GET" action="{{ route('categories.show', $category->slug) }}" class="divide-y divide-[#eeeeee]">
                        @if(request('sort'))
                            <input type="hidden" name="sort" value="{{ request('sort') }}">
                        @endif

                        <!-- Stok Filtresi -->
                        <div class="py-3.5">
                            <label class="flex items-center gap-2 text-xs font-medium text-[#333333] cursor-pointer">
                                <input type="checkbox" 
                                       name="in_stock" 
                                       value="1" 
                                       {{ request('in_stock') ? 'checked' : '' }}
                                       onchange="this.form.submit()"
                                       class="rounded border-[#cccccc] text-[#f27a1a] focus:ring-[#f27a1a] accent-[#f27a1a]">
                                <span>{{ __('Sadece Stoktakiler') }}</span>
                            </label>
                        </div>

                        <!-- Marka Filtresi -->
                        @if($brands->count() > 0)
                            <div class="py-3.5 space-y-2.5">
                                <label class="text-xs font-bold text-[#222222] block">
                                    {{ __('Markalar') }}
                                </label>
                                <div class="space-y-1.5 max-h-48 overflow-y-auto pr-1">
                                    @foreach($brands as $b)
                                        <label class="flex items-center gap-2 text-xs text-[#555555] hover:text-[#111111] cursor-pointer">
                                            <input type="radio" 
                                                   name="brand" 
                                                   value="{{ $b->id }}" 
                                                   {{ request('brand') == $b->id ? 'checked' : '' }}
                                                   onchange="this.form.submit()"
                                                   class="border-[#cccccc] text-[#f27a1a] focus:ring-[#f27a1a] accent-[#f27a1a]">
                                            <span class="{{ request('brand') == $b->id ? 'font-bold text-[#f27a1a]' : '' }}">{{ $b->name }}</span>
                                        </label>
                                    @endforeach
                                </div>
                            </div>
                        @endif

                        <!-- Fiyat Aralığı -->
                        <div class="pt-3.5 space-y-2.5">
                            <label class="text-xs font-bold text-[#222222] block">
                                {{ __('Fiyat Aralığı (TL)') }}
                            </label>
                            <div class="flex items-center gap-1.5">
                                <input type="number" 
                                       name="min_price" 
                                       value="{{ request('min_price') }}" 
                                       placeholder="En az" 
                                       class="w-full text-xs bg-white border border-[#d4d4d4] focus:border-[#f27a1a] focus:outline-none rounded px-2.5 py-1.5 text-[#333333]">
                                <span class="text-[#8c8c8c] text-xs">-</span>
                                <input type="number" 
                                       name="max_price" 
                                       value="{{ request('max_price') }}" 
                                       placeholder="En çok" 
                                       class="w-full text-xs bg-white border border-[#d4d4d4] focus:border-[#f27a1a] focus:outline-none rounded px-2.5 py-1.5 text-[#333333]">
                            </div>
                            <button type="submit" class="w-full py-2 bg-[#f27a1a] hover:bg-[#d96712] text-white rounded text-xs font-semibold transition-colors cursor-pointer">
                                {{ __('Uygula') }}
                            </button>
                        </div>
                    </form>
                </div>
            </aside>

            <!-- Sağ Sütun: 24 Ürünlük Grid ve Sayfalama -->
            <div class="flex-1 space-y-6">
                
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
                        <h3 class="text-base font-bold text-[#222222]">{{ __('Bu kategoride seçilen filtrelere uygun ürün bulunamadı.') }}</h3>
                        <p class="text-xs text-[#767676] max-w-md mx-auto">{{ __('Farklı bir filtre deneyebilir veya kategori sayfasına geri dönebilirsiniz.') }}</p>
                        <div>
                            <a href="{{ route('categories.show', $category->slug) }}" class="inline-flex items-center gap-2 px-4 py-2 bg-[#f27a1a] hover:bg-[#d96712] text-white rounded-md text-xs font-semibold transition-colors">
                                {{ __('Filtreleri Sıfırla') }}
                            </a>
                        </div>
                    </div>
                @endif

            </div>

        </div>

    </div>
</x-app-layout>
