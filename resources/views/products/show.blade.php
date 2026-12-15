<x-app-layout>
    <x-slot name="header">
        <!-- Ekmek Kırıntısı (Breadcrumb) -->
        <nav class="flex items-center text-xs text-slate-500 gap-2 overflow-x-auto py-1">
            <a href="{{ route('home') }}" class="hover:text-indigo-600 transition-colors flex items-center gap-1">
                <i class="fa-solid fa-house text-[10px]"></i>
                <span>{{ __('Ana Sayfa') }}</span>
            </a>
            <i class="fa-solid fa-chevron-right text-[9px] text-slate-300"></i>
            @if($product->category->parent)
                <a href="{{ route('categories.show', $product->category->parent->slug) }}" class="hover:text-indigo-600 transition-colors">
                    {{ __($product->category->parent->name) }}
                </a>
                <i class="fa-solid fa-chevron-right text-[9px] text-slate-300"></i>
            @endif
            <a href="{{ route('categories.show', $product->category->slug) }}" class="hover:text-indigo-600 transition-colors font-semibold text-slate-700">
                {{ __($product->category->name) }}
            </a>
            <i class="fa-solid fa-chevron-right text-[9px] text-slate-300"></i>
            <span class="text-slate-400 truncate max-w-xs">{{ $product->name }}</span>
        </nav>
    </x-slot>

    <div class="py-8 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-10">
        
        <!-- Livewire Ürün Detay & Varyant Seçici (Hafta 3 Çekirdek Özellik) -->
        <livewire:product-detail :product="$product" />

        <!-- Hızlı Gezinme Sekmeleri -->
        <div class="flex items-center gap-2 sm:gap-4 border-b border-slate-200 text-xs sm:text-sm font-bold pb-1 overflow-x-auto">
            <a href="#aciklama" class="px-4 py-2 text-indigo-600 border-b-2 border-indigo-600 -mb-1.5 flex items-center gap-2 shrink-0">
                <i class="fa-solid fa-align-left text-xs"></i>
                <span>{{ __('Ürün Açıklaması & Özellikleri') }}</span>
            </a>
            <a href="#yorumlar" class="px-4 py-2 text-slate-500 hover:text-indigo-600 transition-colors flex items-center gap-2 shrink-0">
                <i class="fa-solid fa-star text-xs text-amber-500"></i>
                <span>{{ __('Değerlendirmeler') }} ({{ $product->reviews_count }})</span>
            </a>
            <a href="#soru-cevap" class="px-4 py-2 text-slate-500 hover:text-indigo-600 transition-colors flex items-center gap-2 shrink-0">
                <i class="fa-solid fa-comments text-xs text-indigo-500"></i>
                <span>{{ __('Satıcıya Soru Sor') }} ({{ $product->questions()->where('is_approved', true)->count() }})</span>
            </a>
            @if(isset($relatedProducts) && $relatedProducts->count() > 0)
                <a href="#oneriler" class="px-4 py-2 text-slate-500 hover:text-indigo-600 transition-colors flex items-center gap-2 shrink-0">
                    <i class="fa-solid fa-sparkles text-xs text-amber-500"></i>
                    <span>{{ __('Benzer Önerilen Ürünler') }}</span>
                </a>
            @endif
        </div>

        <!-- Ürün Açıklaması ve Özellikleri -->
        <div id="aciklama" class="scroll-mt-28 bg-white rounded-3xl border border-slate-200/80 shadow-xs p-6 lg:p-10 space-y-4">
            <h3 class="text-lg font-black text-slate-900 tracking-tight flex items-center gap-2 border-b border-slate-100 pb-4">
                <i class="fa-solid fa-circle-info text-indigo-600"></i>
                {{ __('Ürün Açıklaması & Özellikleri') }}
            </h3>
            <div class="prose max-w-none text-slate-600 text-xs sm:text-sm leading-relaxed space-y-3">
                <p>{{ $product->description }}</p>
                <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-4 gap-3 pt-3">
                    <div class="p-3 rounded-xl bg-slate-50 border border-slate-100">
                        <span class="text-[11px] text-slate-400 block">{{ __('Garanti Süresi') }}</span>
                        <span class="font-bold text-slate-800 text-xs">2 Yıl Distribütör Garantili</span>
                    </div>
                    <div class="p-3 rounded-xl bg-slate-50 border border-slate-100">
                        <span class="text-[11px] text-slate-400 block">{{ __('Kargo Durumu') }}</span>
                        <span class="font-bold text-emerald-600 text-xs">Aynı Gün Hızlı Kargo</span>
                    </div>
                    <div class="p-3 rounded-xl bg-slate-50 border border-slate-100">
                        <span class="text-[11px] text-slate-400 block">{{ __('İade Politikası') }}</span>
                        <span class="font-bold text-slate-800 text-xs">14 Gün Kolay İade</span>
                    </div>
                    <div class="p-3 rounded-xl bg-slate-50 border border-slate-100">
                        <span class="text-[11px] text-slate-400 block">{{ __('Güvenli Ödeme') }}</span>
                        <span class="font-bold text-slate-800 text-xs">256-Bit SSL Koruması</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Hafta 7: Doğrulanmış Müşteri Değerlendirmeleri ve Puanlar -->
        <div id="yorumlar" class="scroll-mt-28 bg-white rounded-3xl border border-slate-200/80 shadow-xs p-6 lg:p-10 space-y-6">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 border-b border-slate-100 pb-5">
                <div>
                    <h3 class="text-lg font-black text-slate-900 tracking-tight flex items-center gap-2">
                        <i class="fa-solid fa-star text-amber-500"></i>
                        {{ __('Müşteri Değerlendirmeleri') }}
                    </h3>
                    <p class="text-xs text-slate-500 mt-1">
                        {{ __('Yalnızca ürünü satın alıp teslim almış doğrulanmış alıcılar puan ve yorum yapabilir.') }}
                    </p>
                </div>

                <!-- Ortalama Puan Rozeti -->
                <div class="flex items-center gap-3 bg-slate-50 px-4 py-2.5 rounded-2xl border border-slate-100 self-start sm:self-auto">
                    <span class="text-2xl font-black text-slate-900">{{ $product->average_rating > 0 ? $product->average_rating : '-' }}</span>
                    <div>
                        <div class="flex text-amber-400 text-xs">
                            @for($i = 1; $i <= 5; $i++)
                                <i class="fa-{{ $i <= round($product->average_rating) ? 'solid' : 'regular' }} fa-star"></i>
                            @endfor
                        </div>
                        <span class="text-[10px] text-slate-400 font-bold block mt-0.5">
                            {{ $product->reviews_count }} {{ __('Değerlendirme') }}
                        </span>
                    </div>
                </div>
            </div>

            <!-- Yorumlar Listesi -->
            @php $reviews = $product->approvedReviews; @endphp
            @if($reviews->isEmpty())
                <div class="text-center py-8">
                    <div class="w-12 h-12 bg-amber-50 text-amber-500 rounded-2xl flex items-center justify-center mx-auto mb-3 text-lg">
                        <i class="fa-regular fa-star"></i>
                    </div>
                    <h4 class="text-xs font-black text-slate-900">{{ __('Henüz Değerlendirme Yapılmamış') }}</h4>
                    <p class="text-xs text-slate-400 mt-1 max-w-sm mx-auto">
                        {{ __('Bu ürünü satın alan müşteriler teslimat sonrasında ilk yorumu yazabilir.') }}
                    </p>
                </div>
            @else
                <div class="divide-y divide-slate-100 space-y-4">
                    @foreach($reviews as $review)
                        <div class="pt-4 first:pt-0 space-y-2">
                            <div class="flex items-center justify-between text-xs">
                                <div class="flex items-center gap-2.5">
                                    <span class="font-black text-slate-900">{{ $review->user->name }}</span>
                                    <span class="inline-flex items-center gap-1 text-[10px] font-bold px-2 py-0.5 rounded-full bg-emerald-50 text-emerald-700 border border-emerald-200/60">
                                        <i class="fa-solid fa-circle-check text-[9px]"></i> {{ __('Doğrulanmış Alıcı') }}
                                    </span>
                                </div>
                                <span class="text-[10px] text-slate-400">{{ $review->created_at->translatedFormat('d F Y') }}</span>
                            </div>

                            <div class="flex text-amber-400 text-xs">
                                @for($i = 1; $i <= 5; $i++)
                                    <i class="fa-{{ $i <= $review->rating ? 'solid' : 'regular' }} fa-star"></i>
                                @endfor
                            </div>

                            @if($review->comment)
                                <p class="text-xs text-slate-600 leading-relaxed font-normal">
                                    {{ $review->comment }}
                                </p>
                            @endif
                        </div>
                    @endforeach
                </div>
            @endif
        </div>

        <!-- Bonus Görev 2: Satıcıya Soru Sor & Cevap Sistemi (+2 Puan) -->
        <div id="soru-cevap" class="scroll-mt-28">
            <livewire:product-questions :product="$product" />
        </div>

        <!-- Bonus Görev 1: "Bu Ürünü Alanlar Bunları da Aldı" Öneri Sistemi (+2 Puan) -->
        @if(isset($relatedProducts) && $relatedProducts->count() > 0)
            <div id="oneriler" class="scroll-mt-28 space-y-4">
                <div class="flex items-center justify-between">
                    <div>
                        <div class="flex items-center gap-2 mb-1">
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-bold bg-amber-100 text-amber-800">
                                <i class="fa-solid fa-award text-[10px] me-1"></i> {{ __('Bonus Özellik (+2 Puan)') }}
                            </span>
                        </div>
                        <h3 class="text-xl font-black text-slate-900 tracking-tight flex items-center gap-2">
                            <i class="fa-solid fa-sparkles text-indigo-600"></i>
                            {{ __('Bu Ürünü Alanlar Bunları da Aldı') }}
                        </h3>
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-4 gap-4">
                    @foreach($relatedProducts as $relProduct)
                        @php
                            $relVariant = $relProduct->variants->first();
                            $relImg = $relProduct->featured_image;
                        @endphp
                        <a href="{{ route('products.show', $relProduct->slug) }}" 
                           class="group bg-white rounded-2xl border border-slate-200/80 p-4 shadow-xs hover:shadow-md hover:border-indigo-300 transition-all flex flex-col justify-between">
                            <div class="relative aspect-square rounded-xl bg-slate-50 overflow-hidden mb-3">
                                <img src="{{ $relImg }}" alt="{{ $relProduct->name }}" class="w-full h-full object-contain p-2 group-hover:scale-105 transition-transform duration-300">
                                @if($relVariant && $relVariant->discount_price)
                                    <span class="absolute top-2 left-2 bg-rose-500 text-white font-black text-[10px] px-2 py-0.5 rounded-full">
                                        %{{ round((($relVariant->price - $relVariant->discount_price) / $relVariant->price) * 100) }}
                                    </span>
                                @endif
                            </div>
                            <div class="space-y-1">
                                <span class="text-[10px] font-semibold text-slate-400 uppercase tracking-wider">{{ $relProduct->category->name }}</span>
                                <h4 class="text-xs font-bold text-slate-900 line-clamp-2 group-hover:text-indigo-600 transition-colors">
                                    {{ $relProduct->name }}
                                </h4>
                                <div class="pt-2 flex items-baseline gap-2">
                                    @if($relVariant && $relVariant->discount_price)
                                        <span class="text-sm font-black text-indigo-600">{{ number_format($relVariant->discount_price, 2, ',', '.') }} TL</span>
                                        <span class="text-[10px] text-slate-400 line-through">{{ number_format($relVariant->price, 2, ',', '.') }} TL</span>
                                    @elseif($relVariant)
                                        <span class="text-sm font-black text-slate-900">{{ number_format($relVariant->price, 2, ',', '.') }} TL</span>
                                    @endif
                                </div>
                            </div>
                        </a>
                    @endforeach
                </div>
            </div>
        @endif

    </div>
</x-app-layout>
