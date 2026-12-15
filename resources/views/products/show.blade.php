<x-app-layout>
    <x-slot name="header">
        <!-- Ekmek Kırıntısı (Breadcrumb) -->
        <nav class="flex items-center text-xs text-[#767676] gap-2 overflow-x-auto py-0.5">
            <a href="{{ route('home') }}" class="hover:text-[#f27a1a] transition-colors flex items-center gap-1">
                <i class="fa-solid fa-house text-[10px]"></i>
                <span>{{ __('Ana Sayfa') }}</span>
            </a>
            <i class="fa-solid fa-chevron-right text-[9px] text-[#cccccc]"></i>
            @if($product->category->parent)
                <a href="{{ route('categories.show', $product->category->parent->slug) }}" class="hover:text-[#f27a1a] transition-colors">
                    {{ __($product->category->parent->name) }}
                </a>
                <i class="fa-solid fa-chevron-right text-[9px] text-[#cccccc]"></i>
            @endif
            <a href="{{ route('categories.show', $product->category->slug) }}" class="hover:text-[#f27a1a] transition-colors font-semibold text-[#333333]">
                {{ __($product->category->name) }}
            </a>
            <i class="fa-solid fa-chevron-right text-[9px] text-[#cccccc]"></i>
            <span class="text-[#8c8c8c] truncate max-w-xs">{{ $product->name }}</span>
        </nav>
    </x-slot>

    <div class="py-6 max-w-[1280px] mx-auto px-4 sm:px-6 lg:px-8 space-y-8">
        
        <!-- Ürün Detay & Varyant Seçici -->
        <livewire:product-detail :product="$product" />

        <!-- Hızlı Gezinme Sekmeleri -->
        <div class="flex items-center gap-2 sm:gap-4 border-b border-[#e6e6e6] text-xs sm:text-sm font-semibold pb-1 overflow-x-auto">
            <a href="#aciklama" class="px-4 py-2 text-[#f27a1a] border-b-2 border-[#f27a1a] -mb-1.5 flex items-center gap-2 shrink-0">
                <span>{{ __('Ürün Açıklaması & Özellikleri') }}</span>
            </a>
            <a href="#yorumlar" class="px-4 py-2 text-[#666666] hover:text-[#f27a1a] transition-colors flex items-center gap-2 shrink-0">
                <i class="fa-solid fa-star text-xs text-[#ffc000]"></i>
                <span>{{ __('Değerlendirmeler') }} ({{ $product->reviews_count }})</span>
            </a>
            <a href="#soru-cevap" class="px-4 py-2 text-[#666666] hover:text-[#f27a1a] transition-colors flex items-center gap-2 shrink-0">
                <span>{{ __('Satıcıya Soru Sor') }} ({{ $product->questions()->where('is_approved', true)->count() }})</span>
            </a>
            @if(isset($relatedProducts) && $relatedProducts->count() > 0)
                <a href="#oneriler" class="px-4 py-2 text-[#666666] hover:text-[#f27a1a] transition-colors flex items-center gap-2 shrink-0">
                    <span>{{ __('Benzer Önerilen Ürünler') }}</span>
                </a>
            @endif
        </div>

        <!-- Ürün Açıklaması ve Özellikleri -->
        <div id="aciklama" class="scroll-mt-28 bg-white rounded-xl border border-[#e6e6e6] p-6 lg:p-8 space-y-4">
            <h3 class="text-base font-bold text-[#111111] tracking-tight border-b border-[#eeeeee] pb-3">
                {{ __('Ürün Açıklaması & Özellikleri') }}
            </h3>
            <div class="prose max-w-none text-[#555555] text-xs sm:text-sm leading-relaxed space-y-3">
                <p>{{ $product->description }}</p>
                <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-4 gap-3 pt-3">
                    <div class="p-3 rounded-lg bg-[#fafafa] border border-[#eeeeee]">
                        <span class="text-[11px] text-[#8c8c8c] block">{{ __('Garanti Süresi') }}</span>
                        <span class="font-bold text-[#222222] text-xs">2 Yıl Distribütör Garantili</span>
                    </div>
                    <div class="p-3 rounded-lg bg-[#fafafa] border border-[#eeeeee]">
                        <span class="text-[11px] text-[#8c8c8c] block">{{ __('Kargo Durumu') }}</span>
                        <span class="font-bold text-emerald-600 text-xs">Aynı Gün Hızlı Kargo</span>
                    </div>
                    <div class="p-3 rounded-lg bg-[#fafafa] border border-[#eeeeee]">
                        <span class="text-[11px] text-[#8c8c8c] block">{{ __('İade Politikası') }}</span>
                        <span class="font-bold text-[#222222] text-xs">14 Gün Kolay İade</span>
                    </div>
                    <div class="p-3 rounded-lg bg-[#fafafa] border border-[#eeeeee]">
                        <span class="text-[11px] text-[#8c8c8c] block">{{ __('Güvenli Ödeme') }}</span>
                        <span class="font-bold text-[#222222] text-xs">256-Bit SSL Koruması</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Doğrulanmış Müşteri Değerlendirmeleri ve Puanlar -->
        <div id="yorumlar" class="scroll-mt-28 bg-white rounded-xl border border-[#e6e6e6] p-6 lg:p-8 space-y-6">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 border-b border-[#eeeeee] pb-4">
                <div>
                    <h3 class="text-base font-bold text-[#111111] tracking-tight flex items-center gap-2">
                        <i class="fa-solid fa-star text-[#ffc000]"></i>
                        {{ __('Müşteri Değerlendirmeleri') }}
                    </h3>
                    <p class="text-xs text-[#767676] mt-1">
                        {{ __('Yalnızca ürünü satın alıp teslim almış doğrulanmış alıcılar puan ve yorum yapabilir.') }}
                    </p>
                </div>

                <!-- Ortalama Puan Rozeti -->
                <div class="flex items-center gap-3 bg-[#fafafa] px-4 py-2.5 rounded-lg border border-[#eeeeee] self-start sm:self-auto">
                    <span class="text-2xl font-bold text-[#111111]">{{ $product->average_rating > 0 ? $product->average_rating : '-' }}</span>
                    <div>
                        <div class="flex text-[#ffc000] text-xs">
                            @for($i = 1; $i <= 5; $i++)
                                <i class="fa-{{ $i <= round($product->average_rating) ? 'solid' : 'regular' }} fa-star"></i>
                            @endfor
                        </div>
                        <span class="text-[10px] text-[#767676] font-semibold block mt-0.5">
                            {{ $product->reviews_count }} {{ __('Değerlendirme') }}
                        </span>
                    </div>
                </div>
            </div>

            <!-- Yorumlar Listesi -->
            @php $reviews = $product->approvedReviews; @endphp
            @if($reviews->isEmpty())
                <div class="text-center py-6">
                    <h4 class="text-xs font-bold text-[#222222]">{{ __('Henüz Değerlendirme Yapılmamış') }}</h4>
                    <p class="text-xs text-[#8c8c8c] mt-1 max-w-sm mx-auto">
                        {{ __('Bu ürünü satın alan müşteriler teslimat sonrasında ilk yorumu yazabilir.') }}
                    </p>
                </div>
            @else
                <div class="divide-y divide-[#eeeeee] space-y-4">
                    @foreach($reviews as $review)
                        <div class="pt-4 first:pt-0 space-y-2">
                            <div class="flex items-center justify-between text-xs">
                                <div class="flex items-center gap-2.5">
                                    <span class="font-bold text-[#111111]">{{ $review->user->name }}</span>
                                    <span class="inline-flex items-center gap-1 text-[10px] font-semibold px-2 py-0.5 rounded-sm bg-emerald-50 text-emerald-700 border border-emerald-200">
                                        <i class="fa-solid fa-circle-check text-[9px]"></i> {{ __('Doğrulanmış Alıcı') }}
                                    </span>
                                </div>
                                <span class="text-[11px] text-[#8c8c8c]">{{ $review->created_at->translatedFormat('d F Y') }}</span>
                            </div>

                            <div class="flex text-[#ffc000] text-xs">
                                @for($i = 1; $i <= 5; $i++)
                                    <i class="fa-{{ $i <= $review->rating ? 'solid' : 'regular' }} fa-star"></i>
                                @endfor
                            </div>

                            @if($review->comment)
                                <p class="text-xs text-[#555555] leading-relaxed font-normal">
                                    {{ $review->comment }}
                                </p>
                            @endif
                        </div>
                    @endforeach
                </div>
            @endif
        </div>

        <!-- Satıcıya Soru Sor & Cevaplar -->
        <div id="soru-cevap" class="scroll-mt-28">
            <livewire:product-questions :product="$product" />
        </div>

        <!-- Benzer Önerilen Ürünler -->
        @if(isset($relatedProducts) && $relatedProducts->count() > 0)
            <div id="oneriler" class="scroll-mt-28 space-y-3.5">
                <div class="flex items-center justify-between border-b border-[#eeeeee] pb-2.5">
                    <h3 class="text-lg font-bold text-[#222222] tracking-tight">
                        {{ __('Bu Ürünü Alanlar Bunları da Aldı') }}
                    </h3>
                </div>

                <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-4 gap-3.5">
                    @foreach($relatedProducts as $relProduct)
                        <x-product-card :product="$relProduct" />
                    @endforeach
                </div>
            </div>
        @endif

    </div>
</x-app-layout>
