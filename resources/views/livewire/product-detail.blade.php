<div class="bg-white rounded-xl border border-[#e6e6e6] p-5 lg:p-8">
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-10">
        
        <!-- Sol: Görsel Galerisi -->
        <div class="lg:col-span-6 space-y-3.5">
            <!-- Ana Görsel -->
            <div class="relative aspect-square rounded-lg bg-white border border-[#eeeeee] overflow-hidden group">
                <img src="{{ $activeImage }}" 
                     alt="{{ $product->name }}" 
                     onerror="this.onerror=null; this.src='https://images.unsplash.com/photo-1523275335684-37898b6baf30?w=800&auto=format&fit=crop&q=80';"
                     class="w-full h-full object-contain p-4 transition-transform duration-300 group-hover:scale-105">
                
                @if($this->selectedVariant && $this->selectedVariant->discount_price)
                    <div class="absolute top-3 left-3 bg-[#d92626] text-white font-bold text-xs px-2.5 py-1 rounded-sm">
                        -%{{ round((($this->selectedVariant->price - $this->selectedVariant->discount_price) / $this->selectedVariant->price) * 100) }} {{ __('İndirim') }}
                    </div>
                @endif
            </div>

            <!-- Küçük Resim Galerisi (Thumbnails) -->
            @php
                $mediaThumbs = $product->getMedia('images')->map(fn($m) => $m->getUrl())->toArray();
                if (count($mediaThumbs) > 0) {
                    $thumbnails = $mediaThumbs;
                } else {
                    $gallery = is_array($product->gallery) ? $product->gallery : [];
                    $thumbnails = array_values(array_unique(array_merge([$product->featured_image], $gallery)));
                }
            @endphp

            <div class="flex items-center gap-2.5 overflow-x-auto pb-1">
                @foreach($thumbnails as $thumbUrl)
                    <button type="button" 
                            wire:click="setActiveImage('{{ $thumbUrl }}')" 
                            class="w-16 h-16 rounded-md border-2 overflow-hidden shrink-0 transition-all cursor-pointer {{ $activeImage === $thumbUrl ? 'border-[#f27a1a]' : 'border-[#e6e6e6] hover:border-[#cccccc]' }}">
                        <img src="{{ $thumbUrl }}" 
                             onerror="this.onerror=null; this.src='https://images.unsplash.com/photo-1523275335684-37898b6baf30?w=800&auto=format&fit=crop&q=80';"
                             class="w-full h-full object-cover" 
                             alt="Thumbnail">
                    </button>
                @endforeach
            </div>
        </div>

        <!-- Sağ: Ürün Bilgileri ve Canlı Varyant Seçimi -->
        <div class="lg:col-span-6 flex flex-col justify-between space-y-5">
            
            <div class="space-y-4">
                <!-- Kategori & Marka -->
                <div class="flex flex-wrap items-center gap-2">
                    <a href="{{ route('categories.show', $product->category->slug) }}" class="text-xs font-semibold text-[#f27a1a] bg-orange-50 hover:bg-orange-100 px-2.5 py-1 rounded transition-colors">
                        {{ __($product->category->name) }}
                    </a>
                    @if($product->brand)
                        <span class="text-xs font-semibold text-[#555555] bg-[#f5f5f5] px-2.5 py-1 rounded">
                            {{ $product->brand->name }}
                        </span>
                    @endif
                </div>

                <!-- Ürün Başlığı -->
                <h1 class="text-xl sm:text-2xl font-bold text-[#111111] tracking-tight leading-snug">
                    {{ $product->name }}
                </h1>

                <!-- Puan & Satıcı -->
                <div class="flex flex-wrap items-center gap-3 text-xs">
                    <div class="flex items-center gap-1.5 bg-[#fafafa] border border-[#eeeeee] px-2.5 py-1 rounded font-bold">
                        <i class="fa-solid fa-star text-[#ffc000]"></i>
                        <span class="text-[#222222]">{{ $product->average_rating > 0 ? $product->average_rating : '4.8' }}</span>
                        <span class="text-[#767676] font-normal">({{ $product->reviews_count > 0 ? $product->reviews_count : 24 }} {{ __('Değerlendirme') }})</span>
                    </div>

                    <div class="text-[#dddddd]">|</div>

                    <div class="flex items-center gap-1.5 text-[#555555]">
                        <span>{{ __('Satıcı:') }}</span>
                        @if($product->seller && $product->seller->slug)
                            <a href="{{ route('stores.show', $product->seller->slug) }}" class="font-bold text-[#111111] hover:text-[#f27a1a] underline underline-offset-2 transition-colors">
                                {{ $product->seller->store_name }}
                            </a>
                        @else
                            <span class="font-bold text-[#111111]">
                                {{ $product->seller?->store_name }}
                            </span>
                        @endif
                        <span class="inline-flex items-center px-1.5 py-0.5 rounded-sm text-[10px] font-semibold bg-emerald-50 text-emerald-700 border border-emerald-200">
                            {{ __('Onaylı') }}
                        </span>
                    </div>

                    <div class="text-[#dddddd]">|</div>

                    <a href="#soru-cevap" class="flex items-center gap-1 text-[#f27a1a] hover:underline font-semibold">
                        <i class="fa-regular fa-comments"></i>
                        <span>{{ $product->questions()->where('is_approved', true)->count() }} {{ __('Soru & Cevap') }}</span>
                    </a>
                </div>

                <!-- Fiyat Bloğu -->
                <div class="p-4 rounded-lg bg-[#fafafa] border border-[#eeeeee]">
                    <div class="flex items-baseline gap-3">
                        @if($this->selectedVariant && $this->selectedVariant->discount_price)
                            <div class="text-2xl sm:text-3xl font-extrabold text-[#f27a1a] tracking-tight whitespace-nowrap">
                                {{ number_format($this->selectedVariant->discount_price, 2, ',', '.') }} TL
                            </div>
                            <div class="text-base text-[#999999] line-through font-medium whitespace-nowrap">
                                {{ number_format($this->selectedVariant->price, 2, ',', '.') }} TL
                            </div>
                        @elseif($this->selectedVariant)
                            <div class="text-2xl sm:text-3xl font-extrabold text-[#111111] tracking-tight whitespace-nowrap">
                                {{ number_format($this->selectedVariant->price, 2, ',', '.') }} TL
                            </div>
                        @endif
                    </div>

                    <div class="mt-2.5 flex items-center justify-between text-xs" x-data="{ showInstallments: false, activeTab: 0 }">
                        <div class="flex items-center gap-2">
                            <span class="text-emerald-700 font-semibold flex items-center gap-1">
                                <i class="fa-solid fa-truck-fast"></i> {{ __('Ücretsiz Kargo') }}
                            </span>
                            <span class="text-[#cccccc]">&bull;</span>
                            <span class="text-[#666666]">{{ __('14 Gün Koşulsuz İade') }}</span>
                        </div>

                        <!-- Taksit Seçenekleri Butonu -->
                        <button type="button" @click="showInstallments = true" class="text-[#f27a1a] hover:text-[#d96712] font-semibold flex items-center gap-1 hover:underline cursor-pointer">
                            <i class="fa-regular fa-credit-card"></i>
                            <span>{{ __('Taksit Seçenekleri') }}</span>
                        </button>

                        <!-- Taksit Seçenekleri Modalı -->
                        <div x-show="showInstallments" x-cloak 
                             class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/60 backdrop-blur-xs"
                             @keydown.escape.window="showInstallments = false">
                            <div class="bg-white rounded-xl max-w-2xl w-full shadow-2xl border border-[#e6e6e6] overflow-hidden" @click.outside="showInstallments = false">
                                <div class="p-4 bg-slate-900 text-white flex items-center justify-between">
                                    <div class="flex items-center gap-2.5">
                                        <div class="w-8 h-8 rounded-lg bg-white/10 flex items-center justify-center text-[#f27a1a]">
                                            <i class="fa-regular fa-credit-card"></i>
                                        </div>
                                        <div>
                                            <h3 class="font-bold text-sm">{{ __('Taksit Seçenekleri') }} (İyzico)</h3>
                                            <p class="text-[11px] text-slate-300">{{ __('Anlaşmalı kredi kartlarına özel taksit tablosu') }}</p>
                                        </div>
                                    </div>
                                    <button type="button" @click="showInstallments = false" class="text-slate-400 hover:text-white text-lg cursor-pointer">
                                        <i class="fa-solid fa-xmark"></i>
                                    </button>
                                </div>

                                <!-- Banka / Kart Tab Seçimi -->
                                <div class="flex items-center gap-1 p-2 bg-[#fafafa] border-b border-[#e6e6e6] overflow-x-auto text-xs">
                                    @foreach($this->installmentPlans as $index => $plan)
                                        <button type="button" 
                                                @click="activeTab = {{ $index }}" 
                                                :class="activeTab === {{ $index }} ? 'bg-white text-[#f27a1a] border border-[#e6e6e6] font-bold' : 'text-[#555555] hover:text-[#111111]'"
                                                class="px-3 py-1.5 rounded-md transition-all whitespace-nowrap cursor-pointer">
                                            {{ $plan['name'] }} ({{ $plan['bank'] }})
                                        </button>
                                    @endforeach
                                </div>

                                <!-- Taksit Tabloları -->
                                <div class="p-5 max-h-96 overflow-y-auto">
                                    @foreach($this->installmentPlans as $index => $plan)
                                        <div x-show="activeTab === {{ $index }}" class="space-y-3">
                                            <div class="text-xs font-bold text-[#333333] flex items-center justify-between">
                                                <span>{{ $plan['bank'] }} - {{ $plan['name'] }}</span>
                                                <span class="text-[#8c8c8c] font-normal">{{ __('Tüm vadeler') }}</span>
                                            </div>
                                            <table class="w-full text-xs text-left">
                                                <thead>
                                                    <tr class="border-b border-[#eeeeee] text-[#8c8c8c] font-semibold uppercase text-[10px]">
                                                        <th class="py-2">{{ __('Taksit Sayısı') }}</th>
                                                        <th class="py-2 text-right">{{ __('Aylık Ödeme') }}</th>
                                                        <th class="py-2 text-right">{{ __('Toplam Tutar') }}</th>
                                                    </tr>
                                                </thead>
                                                <tbody class="divide-y divide-[#f3f3f3]">
                                                    @foreach($plan['table'] as $row)
                                                        <tr class="hover:bg-[#fafafa]">
                                                            <td class="py-2.5 font-semibold text-[#222222]">
                                                                @if($row['installment'] == 1)
                                                                    {{ __('Tek Çekim') }}
                                                                @else
                                                                    {{ $row['installment'] }} {{ __('Taksit') }}
                                                                @endif
                                                            </td>
                                                            <td class="py-2.5 text-right font-medium text-[#555555]">
                                                                {{ number_format($row['monthly'], 2, ',', '.') }} TL
                                                            </td>
                                                            <td class="py-2.5 text-right font-bold text-[#f27a1a]">
                                                                {{ number_format($row['total'], 2, ',', '.') }} TL
                                                            </td>
                                                        </tr>
                                                    @endforeach
                                                </tbody>
                                            </table>
                                        </div>
                                    @endforeach
                                </div>

                                <div class="p-4 bg-[#fafafa] border-t border-[#eeeeee] text-right">
                                    <button type="button" @click="showInstallments = false" class="px-5 py-2 bg-[#222222] hover:bg-[#111111] text-white rounded-md text-xs font-semibold transition cursor-pointer">
                                        {{ __('Kapat') }}
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Varyant Seçenekleri (Renk & Beden) -->
                <div class="space-y-4 pt-1">
                    <!-- Renk Seçimi -->
                    @if(count($this->availableColors) > 0)
                        <div>
                            <div class="flex items-center justify-between mb-2">
                                <label class="text-xs font-semibold text-[#333333]">
                                    {{ __('Renk Seçimi:') }} <span class="text-[#f27a1a] capitalize font-bold">{{ $selectedColor }}</span>
                                </label>
                            </div>
                            <div class="flex flex-wrap gap-2">
                                @foreach($this->availableColors as $col)
                                    <button type="button" 
                                            wire:click="selectColor('{{ $col }}')" 
                                            class="px-3.5 py-2 rounded-md text-xs font-semibold border transition-all flex items-center gap-1.5 cursor-pointer {{ $selectedColor === $col ? 'border-[#f27a1a] bg-orange-50 text-[#f27a1a]' : 'border-[#d4d4d4] text-[#333333] hover:border-[#222222] bg-white' }}">
                                        @if($selectedColor === $col)
                                            <i class="fa-solid fa-check text-[10px] text-[#f27a1a]"></i>
                                        @endif
                                        <span>{{ $col }}</span>
                                    </button>
                                @endforeach
                            </div>
                        </div>
                    @endif

                    <!-- Beden / Boyut Seçimi -->
                    @if(count($this->availableSizes) > 0)
                        <div>
                            <div class="flex items-center justify-between mb-2">
                                <label class="text-xs font-semibold text-[#333333]">
                                    {{ __('Seçenek / Beden:') }} <span class="text-[#f27a1a] font-bold">{{ $selectedSize }}</span>
                                </label>
                            </div>
                            <div class="flex flex-wrap gap-2">
                                @foreach($this->availableSizes as $sz)
                                    <button type="button" 
                                            wire:click="selectSize('{{ $sz }}')" 
                                            class="min-w-[48px] px-3.5 py-2 rounded-md text-xs font-semibold border text-center transition-all cursor-pointer {{ $selectedSize === $sz ? 'border-[#f27a1a] bg-[#f27a1a] text-white' : 'border-[#d4d4d4] text-[#333333] hover:border-[#222222] bg-white' }}">
                                        {{ $sz }}
                                    </button>
                                @endforeach
                            </div>
                        </div>
                    @endif
                </div>

                <!-- Stok Durumu & SKU -->
                <div class="flex items-center justify-between pt-2 border-t border-[#eeeeee] text-xs">
                    <div class="flex items-center gap-2">
                        <span class="text-[#8c8c8c]">{{ __('Stok Durumu:') }}</span>
                        @if($this->selectedVariant && $this->selectedVariant->stock > 0)
                            <span class="inline-flex items-center gap-1.5 font-semibold text-emerald-700 bg-emerald-50 px-2 py-0.5 rounded-sm">
                                {{ __('Stokta Var') }} ({{ $this->selectedVariant->stock }} {{ __('Adet') }})
                            </span>
                        @else
                            <span class="inline-flex items-center gap-1.5 font-semibold text-[#d92626] bg-red-50 px-2 py-0.5 rounded-sm">
                                {{ __('Tükendi') }}
                            </span>
                        @endif
                    </div>

                    @if($this->selectedVariant)
                        <div class="text-[#8c8c8c] font-mono text-[11px]">
                            SKU: <span class="text-[#555555]">{{ $this->selectedVariant->sku }}</span>
                        </div>
                    @endif
                </div>

            </div>

            <!-- Adet ve Sepete Ekle Butonları -->
            <div class="space-y-3 pt-4 border-t border-[#eeeeee]">
                
                @if(session()->has('cart_success'))
                    <div class="p-3 bg-emerald-50 border border-emerald-200 rounded-md text-emerald-800 text-xs font-semibold flex items-center gap-2">
                        <i class="fa-solid fa-circle-check text-emerald-600"></i>
                        <span>{{ session('cart_success') }}</span>
                    </div>
                @endif

                @if(session()->has('cart_error'))
                    <div class="p-3 bg-red-50 border border-red-200 rounded-md text-red-800 text-xs font-semibold flex items-center gap-2">
                        <i class="fa-solid fa-circle-exclamation text-[#d92626]"></i>
                        <span>{{ session('cart_error') }}</span>
                    </div>
                @endif

                <div class="flex items-center gap-3">
                    <!-- Adet Sayacı -->
                    <div class="flex items-center border border-[#d4d4d4] rounded-lg bg-white p-0.5">
                        <button type="button" 
                                wire:click="decrementQuantity" 
                                class="w-9 h-9 rounded-md hover:bg-[#f5f5f5] text-[#333333] flex items-center justify-center font-bold transition-colors focus:outline-none cursor-pointer">
                            <i class="fa-solid fa-minus text-xs"></i>
                        </button>
                        <span class="w-10 text-center font-bold text-[#111111] text-sm">
                            {{ $quantity }}
                        </span>
                        <button type="button" 
                                wire:click="incrementQuantity" 
                                class="w-9 h-9 rounded-md hover:bg-[#f5f5f5] text-[#333333] flex items-center justify-center font-bold transition-colors focus:outline-none cursor-pointer">
                            <i class="fa-solid fa-plus text-xs"></i>
                        </button>
                    </div>

                    <!-- Sepete Ekle Butonu (Signature E-Commerce Orange CTA) -->
                    @if($this->selectedVariant && $this->selectedVariant->stock > 0)
                        <button type="button" 
                                wire:click="addToCart" 
                                class="flex-1 py-3 px-6 rounded-lg bg-[#f27a1a] hover:bg-[#d96712] text-white font-bold text-sm transition-colors flex items-center justify-center gap-2 cursor-pointer">
                            <i class="fa-solid fa-cart-shopping"></i>
                            <span>{{ __('Sepete Ekle') }}</span>
                        </button>
                    @else
                        <button type="button" 
                                disabled 
                                class="flex-1 py-3 px-6 rounded-lg bg-[#e6e6e6] text-[#8c8c8c] font-bold text-sm cursor-not-allowed flex items-center justify-center gap-2">
                            <i class="fa-solid fa-ban"></i>
                            <span>{{ __('Stokta Yok') }}</span>
                        </button>
                    @endif

                    <!-- Favorilere Ekle Kalp Butonu -->
                    <livewire:favorite-button :product-id="$product->id" size="sm" :key="'fav-detail-'.$product->id" />
                </div>

                <!-- Satıcıya Soru Sor Hızlı Buton -->
                <div class="pt-1">
                    <a href="#soru-cevap" class="w-full py-2.5 px-4 rounded-lg border border-[#e6e6e6] bg-[#fafafa] hover:border-[#f27a1a] hover:text-[#f27a1a] text-[#333333] font-semibold text-xs transition-colors flex items-center justify-center gap-2">
                        <i class="fa-regular fa-circle-question"></i>
                        <span>{{ __('Satıcıya Bu Ürün Hakkında Soru Sor') }}</span>
                    </a>
                </div>

                <!-- Güvenilirlik Rozetleri -->
                <div class="grid grid-cols-3 gap-2 pt-2 text-[11px] text-center text-[#666666] font-medium">
                    <div class="p-2 rounded-md bg-[#fafafa] border border-[#eeeeee] flex flex-col items-center gap-1">
                        <i class="fa-solid fa-shield-halved text-emerald-600 text-sm"></i>
                        <span>{{ __('Orijinal Ürün') }}</span>
                    </div>
                    <div class="p-2 rounded-md bg-[#fafafa] border border-[#eeeeee] flex flex-col items-center gap-1">
                        <i class="fa-solid fa-truck text-[#f27a1a] text-sm"></i>
                        <span>{{ __('Hızlı Gönderi') }}</span>
                    </div>
                    <div class="p-2 rounded-md bg-[#fafafa] border border-[#eeeeee] flex flex-col items-center gap-1">
                        <i class="fa-solid fa-arrows-rotate text-[#333333] text-sm"></i>
                        <span>{{ __('Kolay Değişim') }}</span>
                    </div>
                </div>

            </div>

        </div>

    </div>
</div>
