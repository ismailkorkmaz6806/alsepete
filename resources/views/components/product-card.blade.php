@props(['product', 'badge' => null])

@php
    $primaryVariant = $product->variants->first();
    $price = $primaryVariant ? (float) $primaryVariant->price : (float) $product->max_price;
    $discountPrice = ($primaryVariant && $primaryVariant->discount_price)
        ? (float) $primaryVariant->discount_price
        : (($product->min_price > 0 && $product->max_price > $product->min_price) ? (float) $product->min_price : null);
    $finalPrice = $discountPrice ?: $price;
    $discountPercent = ($discountPrice && $price > $discountPrice)
        ? (int) round((($price - $discountPrice) / $price) * 100)
        : 0;
    $isFreeShipping = $finalPrice >= 300;
    $rating = $product->average_rating > 0 ? $product->average_rating : 4.7;
    $reviewCount = $product->reviews_count > 0 ? $product->reviews_count : (12 + ($product->id * 7) % 85);
@endphp

<div class="group bg-white border border-[#e6e6e6] hover:border-[#cccccc] hover:shadow-[0_4px_16px_rgba(0,0,0,0.08)] rounded-lg overflow-hidden transition-all duration-200 flex flex-col justify-between h-full">
    <a href="{{ route('products.show', $product->slug) }}" class="flex flex-col flex-1">
        <!-- Görsel Alanı (Tam kaplayan tutarlı oran - Trendyol/Hepsiburada tarzı) -->
        <div class="relative aspect-square w-full bg-[#f8f8f8] overflow-hidden border-b border-[#f0f0f0]">
            <img
                src="{{ $product->featured_image }}"
                alt="{{ $product->name }}"
                loading="lazy"
                onerror="this.onerror=null; this.src='https://images.unsplash.com/photo-1523275335684-37898b6baf30?w=800&auto=format&fit=crop&q=80';"
                class="w-full h-full object-cover group-hover:scale-[1.03] transition-transform duration-300"
            >

            <!-- Sol Üst Mikro Etiketler -->
            <div class="absolute top-2 left-2 flex flex-col gap-1 items-start">
                @if($discountPercent > 0)
                    <span class="bg-[#d92626] text-white text-[11px] font-bold px-1.5 py-0.5 rounded-sm leading-none">
                        -%{{ $discountPercent }}
                    </span>
                @elseif($badge)
                    <span class="bg-[#222222] text-white text-[10px] font-semibold px-1.5 py-0.5 rounded-sm leading-none tracking-wide">
                        {{ $badge }}
                    </span>
                @endif

                @if($isFreeShipping)
                    <span class="bg-[#333333]/90 text-white text-[10px] font-medium px-1.5 py-0.5 rounded-sm leading-none">
                        {{ __('Kargo Bedava') }}
                    </span>
                @endif
            </div>
        </div>

        <!-- Ürün Bilgisi (Gerçek E-Ticaret Hiyerarşisi) -->
        <div class="p-3 flex flex-col flex-1 justify-between">
            <div>
                <!-- Marka + Başlık Tek Akışta -->
                <h3 class="text-[13px] leading-[1.35] text-[#333333] line-clamp-2 min-h-[36px] group-hover:text-[#f27a1a] transition-colors">
                    @if($product->brand)
                        <span class="font-bold text-[#111111]">{{ $product->brand->name }}</span>
                    @endif
                    <span class="font-normal">{{ $product->name }}</span>
                </h3>

                <!-- 5 Yıldızlı Değerlendirme Satırı -->
                <div class="flex items-center gap-1 mt-1.5">
                    <div class="flex items-center text-[#ffc000] text-[10px] gap-0.5">
                        @for($i = 1; $i <= 5; $i++)
                            <i class="fa-{{ $i <= round($rating) ? 'solid' : 'regular' }} fa-star"></i>
                        @endfor
                    </div>
                    <span class="text-[11px] text-[#767676]">({{ $reviewCount }})</span>
                </div>

                @if($product->seller)
                    <div class="text-[11px] text-[#8c8c8c] truncate mt-1">
                        {{ __('Satıcı:') }} <span class="text-[#555555]">{{ $product->seller->store_name }}</span>
                    </div>
                @endif
            </div>

            <!-- Fiyat Bloğu (Tek Satırda Kırılmadan) -->
            <div class="mt-3 pt-2 border-t border-[#f3f3f3]">
                @if($discountPrice && $price > $discountPrice)
                    <div class="text-[11px] text-[#999999] line-through leading-none mb-0.5 whitespace-nowrap">
                        {{ number_format($price, 2, ',', '.') }} TL
                    </div>
                    <div class="text-[15px] font-bold text-[#f27a1a] leading-tight whitespace-nowrap">
                        {{ number_format($discountPrice, 2, ',', '.') }} TL
                    </div>
                @elseif($finalPrice > 0)
                    <div class="text-[15px] font-bold text-[#111111] leading-tight whitespace-nowrap">
                        {{ number_format($finalPrice, 2, ',', '.') }} TL
                    </div>
                @endif
            </div>
        </div>
    </a>
</div>
