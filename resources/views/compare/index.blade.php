<x-app-layout>
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10 space-y-6">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div>
                <span class="inline-flex items-center gap-1.5 text-[11px] font-bold text-indigo-600 bg-indigo-50 px-3 py-1 rounded-full mb-2">
                    <i class="fa-solid fa-code-compare"></i> Yan Yana Ürün Karşılaştırma
                </span>
                <h1 class="text-2xl sm:text-3xl font-black text-slate-900 tracking-tight">Ürünleri Kıyasla</h1>
                <p class="text-xs text-slate-500 mt-1">Seçtiğiniz ürünleri fiyat, indirim, mağaza puanı, stok ve varyantlara göre yan yana karşılaştırın.</p>
            </div>

            @if($products->isNotEmpty())
                <div class="flex items-center gap-2">
                    <form method="POST" action="{{ route('compare.clear') }}">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="inline-flex items-center gap-1.5 bg-white border border-slate-200 hover:border-rose-300 hover:text-rose-600 text-slate-600 text-xs font-bold px-4 py-2.5 rounded-xl transition-colors cursor-pointer">
                            <i class="fa-solid fa-trash-can"></i> Listeyi Temizle
                        </button>
                    </form>
                    <a href="{{ route('home') }}" class="inline-flex items-center gap-1.5 bg-indigo-600 hover:bg-indigo-700 text-white text-xs font-bold px-4 py-2.5 rounded-xl transition-colors">
                        <i class="fa-solid fa-plus"></i> Ürün Ekle
                    </a>
                </div>
            @endif
        </div>

        @if($products->isEmpty())
            <div class="bg-white rounded-3xl border border-slate-200 p-12 text-center shadow-xs space-y-3">
                <div class="w-14 h-14 rounded-2xl bg-indigo-50 text-indigo-600 flex items-center justify-center mx-auto text-2xl">
                    <i class="fa-solid fa-scale-balanced"></i>
                </div>
                <h2 class="text-lg font-extrabold text-slate-900">Karşılaştırma listeniz henüz boş</h2>
                <p class="text-xs text-slate-500 max-w-md mx-auto">
                    Ana sayfa, kategori veya ürün detay sayfalarındaki <strong>"Kıyasla"</strong> butonuna tıklayarak en fazla 4 ürünü yan yana karşılaştırabilirsiniz.
                </p>
                <div class="pt-2">
                    <a href="{{ route('home') }}" class="inline-flex items-center gap-2 bg-indigo-600 hover:bg-indigo-700 text-white text-xs font-bold px-5 py-2.5 rounded-xl transition-colors">
                        <i class="fa-solid fa-bag-shopping"></i> Ürünleri Keşfet
                    </a>
                </div>
            </div>
        @else
            <div class="bg-white rounded-3xl border border-slate-200 shadow-xs overflow-x-auto">
                <table class="w-full text-left border-collapse min-w-[680px]">
                    <thead>
                        <tr class="border-b border-slate-100">
                            <th class="w-44 p-5 bg-slate-50/70 text-xs font-extrabold text-slate-500 uppercase tracking-wider align-top">Özellikler</th>
                            @foreach($products as $product)
                                @php
                                    $primary = $product->variants->first();
                                    $effectivePrice = (float) $product->min_price;
                                    $isCheapest = $lowestPrice && $effectivePrice == $lowestPrice && $products->count() > 1;
                                @endphp
                                <th class="p-5 align-top border-l border-slate-100">
                                    <div class="flex justify-between items-start gap-2 mb-3">
                                        @if($isCheapest)
                                            <span class="inline-flex items-center gap-1 text-[10px] font-black bg-emerald-100 text-emerald-700 px-2.5 py-0.5 rounded-full">
                                                <i class="fa-solid fa-tag"></i> En Uygun Fiyat
                                            </span>
                                        @else
                                            <span></span>
                                        @endif
                                        <form method="POST" action="{{ route('compare.remove', $product->id) }}">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" title="Listeden çıkar" class="text-slate-400 hover:text-rose-500 p-1 cursor-pointer">
                                                <i class="fa-solid fa-xmark"></i>
                                            </button>
                                        </form>
                                    </div>
                                    <a href="{{ route('products.show', $product->slug) }}" class="block group">
                                        <div class="aspect-square max-h-40 mx-auto rounded-2xl bg-slate-50 overflow-hidden mb-3 flex items-center justify-center p-2">
                                            <img src="{{ $product->featured_image }}" alt="{{ $product->name }}" class="w-full h-full object-contain group-hover:scale-105 transition-transform">
                                        </div>
                                        <div class="text-sm font-extrabold text-slate-900 group-hover:text-indigo-600 transition-colors line-clamp-2">
                                            {{ $product->name }}
                                        </div>
                                    </a>
                                </th>
                            @endforeach
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 text-xs">
                        <tr>
                            <td class="p-4 bg-slate-50/70 font-bold text-slate-600">Fiyat</td>
                            @foreach($products as $product)
                                @php $primary = $product->variants->first(); @endphp
                                <td class="p-4 border-l border-slate-100">
                                    @if($primary && $primary->discount_price)
                                        <div class="text-base font-black text-indigo-600">{{ number_format($primary->discount_price, 2, ',', '.') }} TL</div>
                                        <div class="text-[11px] text-slate-400 line-through">{{ number_format($primary->price, 2, ',', '.') }} TL</div>
                                    @else
                                        <div class="text-base font-black text-slate-900">{{ number_format((float) $product->min_price, 2, ',', '.') }} TL</div>
                                    @endif
                                </td>
                            @endforeach
                        </tr>
                        <tr>
                            <td class="p-4 bg-slate-50/70 font-bold text-slate-600">Müşteri Puanı</td>
                            @foreach($products as $product)
                                @php
                                    $rating = round((float) ($product->avg_rating ?? 0), 1);
                                    $isTopRated = $highestRating && $rating == $highestRating && $products->count() > 1;
                                @endphp
                                <td class="p-4 border-l border-slate-100">
                                    <div class="flex items-center gap-2">
                                        <span class="inline-flex items-center gap-1 font-extrabold text-amber-600">
                                            <i class="fa-solid fa-star"></i> {{ $rating > 0 ? $rating : 'Yeni' }}
                                        </span>
                                        <span class="text-slate-400">({{ $product->approved_reviews_count ?? 0 }} yorum)</span>
                                        @if($isTopRated)
                                            <span class="text-[10px] font-black bg-amber-100 text-amber-800 px-2 py-0.5 rounded-full">En Yüksek</span>
                                        @endif
                                    </div>
                                </td>
                            @endforeach
                        </tr>
                        <tr>
                            <td class="p-4 bg-slate-50/70 font-bold text-slate-600">Marka</td>
                            @foreach($products as $product)
                                <td class="p-4 border-l border-slate-100 font-semibold text-slate-800">{{ $product->brand->name ?? '-' }}</td>
                            @endforeach
                        </tr>
                        <tr>
                            <td class="p-4 bg-slate-50/70 font-bold text-slate-600">Kategori</td>
                            @foreach($products as $product)
                                <td class="p-4 border-l border-slate-100 text-slate-700">{{ $product->category->name ?? '-' }}</td>
                            @endforeach
                        </tr>
                        <tr>
                            <td class="p-4 bg-slate-50/70 font-bold text-slate-600">Satıcı Mağaza</td>
                            @foreach($products as $product)
                                <td class="p-4 border-l border-slate-100">
                                    @if($product->seller)
                                        <a href="{{ route('stores.show', $product->seller->slug) }}" class="font-bold text-indigo-600 hover:underline">
                                            {{ $product->seller->store_name }}
                                        </a>
                                    @else
                                        -
                                    @endif
                                </td>
                            @endforeach
                        </tr>
                        <tr>
                            <td class="p-4 bg-slate-50/70 font-bold text-slate-600">Stok Durumu</td>
                            @foreach($products as $product)
                                <td class="p-4 border-l border-slate-100">
                                    @if($product->total_stock > 0)
                                        <span class="inline-flex items-center gap-1 text-emerald-700 bg-emerald-50 font-bold px-2.5 py-1 rounded-lg">
                                            <i class="fa-solid fa-check-circle"></i> Stokta ({{ $product->total_stock }} adet)
                                        </span>
                                    @else
                                        <span class="inline-flex items-center gap-1 text-rose-700 bg-rose-50 font-bold px-2.5 py-1 rounded-lg">Tükendi</span>
                                    @endif
                                </td>
                            @endforeach
                        </tr>
                        <tr>
                            <td class="p-4 bg-slate-50/70 font-bold text-slate-600">Renk / Beden Seçenekleri</td>
                            @foreach($products as $product)
                                @php
                                    $colors = $product->variants->pluck('color')->filter()->unique()->implode(', ');
                                    $sizes = $product->variants->pluck('size')->filter()->unique()->implode(', ');
                                @endphp
                                <td class="p-4 border-l border-slate-100 text-slate-600 space-y-1">
                                    <div><strong>Renk:</strong> {{ $colors ?: 'Standart' }}</div>
                                    <div><strong>Beden:</strong> {{ $sizes ?: 'Standart' }}</div>
                                </td>
                            @endforeach
                        </tr>
                        <tr>
                            <td class="p-4 bg-slate-50/70 font-bold text-slate-600">İşlem</td>
                            @foreach($products as $product)
                                <td class="p-4 border-l border-slate-100">
                                    <a href="{{ route('products.show', $product->slug) }}" class="inline-flex items-center justify-center gap-2 w-full bg-indigo-600 hover:bg-indigo-700 text-white font-bold px-4 py-2.5 rounded-xl transition-colors">
                                        <i class="fa-solid fa-arrow-up-right-from-square"></i> Ürüne Git
                                    </a>
                                </td>
                            @endforeach
                        </tr>
                    </tbody>
                </table>
            </div>
        @endif
    </div>
</x-app-layout>
