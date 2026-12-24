<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <!-- Breadcrumb -->
    <nav class="flex items-center text-xs font-medium text-slate-500 mb-6 space-x-2">
        <a href="{{ route('home') }}" class="hover:text-indigo-600 transition-colors">{{ __('Ana Sayfa') }}</a>
        <i class="fa-solid fa-angle-right text-[10px] text-slate-400"></i>
        <a href="{{ route('cart.index') }}" class="hover:text-indigo-600 transition-colors">{{ __('Sepetim') }}</a>
        <i class="fa-solid fa-angle-right text-[10px] text-slate-400"></i>
        <span class="text-slate-900 font-bold">{{ __('Ödeme ve Sipariş Oluştur') }}</span>
    </nav>

    <!-- Başlık -->
    <div class="mb-8">
        <h1 class="text-2xl sm:text-3xl font-black text-slate-900 tracking-tight flex items-center gap-3">
            <span class="w-10 h-10 rounded-2xl bg-indigo-600 text-white flex items-center justify-center text-lg shadow-md shadow-indigo-200">
                <i class="fa-solid fa-credit-card"></i>
            </span>
            {{ __('Güvenli Ödeme ve Sipariş Onayı') }}
        </h1>
        <p class="text-xs sm:text-sm text-slate-500 mt-1">
            {{ __('iyzico 256-Bit SSL korumasıyla güvenli ödemenizi tamamlayın.') }}
        </p>
    </div>

    <!-- Hata Bildirimi -->
    @if($errorMessage)
        <div class="mb-6 bg-rose-50 border-l-4 border-rose-500 p-4 rounded-xl flex items-start gap-3 shadow-xs">
            <i class="fa-solid fa-circle-exclamation text-rose-500 text-lg mt-0.5"></i>
            <div class="flex-1">
                <h4 class="text-sm font-bold text-rose-900">{{ __('Ödeme veya Sipariş Hatası') }}</h4>
                <p class="text-xs text-rose-700 mt-0.5">{{ $errorMessage }}</p>
            </div>
            <button wire:click="$set('errorMessage', null)" class="text-rose-400 hover:text-rose-600">
                <i class="fa-solid fa-xmark"></i>
            </button>
        </div>
    @endif

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
        
        <!-- Sol Sütun: Adres + Ödeme Formu (8 Kolon) -->
        <div class="lg:col-span-8 space-y-6">

            <!-- 1. Adım: Teslimat Adresi Seçimi -->
            <div class="bg-white rounded-3xl p-6 border border-slate-200/80 shadow-xs">
                <div class="flex items-center justify-between pb-4 mb-4 border-b border-slate-100">
                    <div class="flex items-center gap-2.5">
                        <span class="w-7 h-7 rounded-xl bg-indigo-50 text-indigo-600 font-black text-xs flex items-center justify-center">1</span>
                        <h2 class="text-base font-black text-slate-900">{{ __('Teslimat Adresi') }}</h2>
                    </div>
                    <button wire:click="$set('showAddressModal', true)" type="button" class="inline-flex items-center gap-1.5 text-xs font-bold text-indigo-600 hover:text-indigo-700 bg-indigo-50 hover:bg-indigo-100 px-3 py-1.5 rounded-xl transition-colors">
                        <i class="fa-solid fa-plus text-[10px]"></i> {{ __('Yeni Adres Ekle') }}
                    </button>
                </div>

                @if($addresses->isEmpty())
                    <div class="text-center py-6 bg-slate-50 rounded-2xl border border-dashed border-slate-200">
                        <i class="fa-solid fa-location-dot text-2xl text-slate-300 mb-2"></i>
                        <p class="text-xs font-semibold text-slate-600">{{ __('Kayıtlı teslimat adresiniz bulunmuyor.') }}</p>
                        <button wire:click="$set('showAddressModal', true)" type="button" class="mt-3 text-xs font-bold text-white bg-indigo-600 hover:bg-indigo-700 px-4 py-2 rounded-xl shadow-xs transition-colors">
                            {{ __('Adres Oluştur') }}
                        </button>
                    </div>
                @else
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5">
                        @foreach($addresses as $addr)
                            <label class="relative flex flex-col p-4 rounded-2xl border-2 cursor-pointer transition-all {{ $selectedAddressId === $addr->id ? 'border-indigo-600 bg-indigo-50/30 shadow-xs' : 'border-slate-200 hover:border-slate-300' }}">
                                <div class="flex items-center justify-between mb-1.5">
                                    <div class="flex items-center gap-2">
                                        <input type="radio" wire:model.live="selectedAddressId" value="{{ $addr->id }}" class="text-indigo-600 focus:ring-indigo-500">
                                        <span class="text-xs font-black text-slate-900">{{ $addr->title }}</span>
                                    </div>
                                    @if($addr->is_default)
                                        <span class="text-[9px] font-bold bg-indigo-100 text-indigo-700 px-2 py-0.5 rounded-full">{{ __('Varsayılan') }}</span>
                                    @endif
                                </div>
                                <p class="text-xs text-slate-600 line-clamp-2 mt-1">{{ $addr->full_address }}</p>
                                <span class="text-[11px] font-semibold text-slate-400 mt-2 flex items-center gap-1">
                                    <i class="fa-solid fa-city text-[10px]"></i> {{ $addr->district }} / {{ $addr->city }}
                                </span>
                            </label>
                        @endforeach
                    </div>
                @endif
                @error('selectedAddressId') <span class="text-xs text-rose-500 font-semibold mt-2 block">{{ $message }}</span> @enderror
            </div>

            <!-- 2. Adım: Ödeme Bilgileri (İyzico Kart Formu) -->
            <div class="bg-white rounded-3xl p-6 border border-slate-200/80 shadow-xs">
                <div class="flex items-center justify-between pb-4 mb-4 border-b border-slate-100">
                    <div class="flex items-center gap-2.5">
                        <span class="w-7 h-7 rounded-xl bg-indigo-50 text-indigo-600 font-black text-xs flex items-center justify-center">2</span>
                        <h2 class="text-base font-black text-slate-900">{{ __('Ödeme Yöntemi: Kredi / Banka Kartı') }}</h2>
                    </div>
                    <div class="flex items-center gap-2">
                        <i class="fa-brands fa-cc-visa text-xl text-blue-600"></i>
                        <i class="fa-brands fa-cc-mastercard text-xl text-orange-500"></i>
                        <i class="fa-solid fa-shield-halved text-emerald-600 text-sm ml-1" title="256-Bit SSL"></i>
                    </div>
                </div>

                <!-- Hızlı Test Kartları Doldurma Butonları (Hocaya Demo Kolaylığı) -->
                <div class="mb-5 bg-gradient-to-r from-slate-50 to-indigo-50/40 p-3.5 rounded-2xl border border-indigo-100/60">
                    <span class="text-[11px] font-bold text-slate-600 block mb-2 flex items-center gap-1.5">
                        <i class="fa-solid fa-wand-magic-sparkles text-indigo-600"></i> {{ __('Hızlı Test Kartları (Tek Tıkla Doldur):') }}
                    </span>
                    <div class="flex flex-wrap gap-2">
                        <button type="button" wire:click="fillTestCard('success')" class="text-[10px] font-bold px-3 py-1.5 bg-emerald-100 hover:bg-emerald-200 text-emerald-800 rounded-lg transition-colors flex items-center gap-1">
                            <i class="fa-solid fa-circle-check text-emerald-600"></i> {{ __('Başarılı Ödeme Kartı') }}
                        </button>
                        <button type="button" wire:click="fillTestCard('3d')" class="text-[10px] font-bold px-3 py-1.5 bg-indigo-100 hover:bg-indigo-200 text-indigo-800 rounded-lg transition-colors flex items-center gap-1">
                            <i class="fa-solid fa-mobile-screen text-indigo-600"></i> {{ __('3D Secure Kartı') }}
                        </button>
                        <button type="button" wire:click="fillTestCard('fail')" class="text-[10px] font-bold px-3 py-1.5 bg-rose-100 hover:bg-rose-200 text-rose-800 rounded-lg transition-colors flex items-center gap-1">
                            <i class="fa-solid fa-circle-xmark text-rose-600"></i> {{ __('Yetersiz Bakiye Kartı') }}
                        </button>
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <!-- Kart Üzerindeki İsim -->
                    <div class="sm:col-span-2">
                        <label class="block text-xs font-bold text-slate-700 mb-1">{{ __('Kart Üzerindeki İsim') }}</label>
                        <input type="text" wire:model="cardHolderName" placeholder="Örn: AHMET YILMAZ" class="w-full text-xs font-semibold px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl focus:ring-2 focus:ring-indigo-500 focus:bg-white uppercase">
                        @error('cardHolderName') <span class="text-[11px] text-rose-500 font-semibold">{{ $message }}</span> @enderror
                    </div>

                    <!-- Kart Numarası -->
                    <div class="sm:col-span-2">
                        <label class="block text-xs font-bold text-slate-700 mb-1">{{ __('Kart Numarası') }}</label>
                        <div class="relative">
                            <input type="text" wire:model="cardNumber" placeholder="0000 0000 0000 0000" maxlength="19" class="w-full text-xs font-semibold pl-10 pr-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl focus:ring-2 focus:ring-indigo-500 focus:bg-white tracking-widest font-mono">
                            <i class="fa-regular fa-credit-card absolute left-3.5 top-3 text-slate-400 text-xs"></i>
                        </div>
                        @error('cardNumber') <span class="text-[11px] text-rose-500 font-semibold">{{ $message }}</span> @enderror
                    </div>

                    <!-- Son Kullanma Tarihi -->
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">{{ __('Son Kullanma (Ay / Yıl)') }}</label>
                        <div class="grid grid-cols-2 gap-2">
                            <select wire:model="expireMonth" class="text-xs font-semibold px-3 py-2.5 bg-slate-50 border border-slate-200 rounded-xl focus:ring-2 focus:ring-indigo-500">
                                <option value="">{{ __('Ay') }}</option>
                                @for($m=1; $m<=12; $m++)
                                    <option value="{{ sprintf('%02d', $m) }}">{{ sprintf('%02d', $m) }}</option>
                                @endfor
                            </select>
                            <select wire:model="expireYear" class="text-xs font-semibold px-3 py-2.5 bg-slate-50 border border-slate-200 rounded-xl focus:ring-2 focus:ring-indigo-500">
                                <option value="">{{ __('Yıl') }}</option>
                                @for($y= (int)date('y'); $y <= (int)date('y') + 12; $y++)
                                    <option value="{{ $y }}">{{ $y }}</option>
                                @endfor
                            </select>
                        </div>
                        @error('expireMonth') <span class="text-[11px] text-rose-500 font-semibold">{{ $message }}</span> @enderror
                        @error('expireYear') <span class="text-[11px] text-rose-500 font-semibold">{{ $message }}</span> @enderror
                    </div>

                    <!-- CVV -->
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">{{ __('Güvenlik Kodu (CVV)') }}</label>
                        <input type="password" wire:model="cvv" placeholder="•••" maxlength="4" class="w-full text-xs font-semibold px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl focus:ring-2 focus:ring-indigo-500 tracking-widest text-center">
                        @error('cvv') <span class="text-[11px] text-rose-500 font-semibold">{{ $message }}</span> @enderror
                    </div>

                    <!-- Taksit Seçimi -->
                    <div class="sm:col-span-2 mt-2">
                        <label class="block text-xs font-bold text-slate-700 mb-2">{{ __('Ödeme / Taksit Seçeneği') }}</label>
                        <div class="grid grid-cols-2 sm:grid-cols-4 gap-2">
                            <label class="border rounded-xl p-2.5 flex items-center justify-between cursor-pointer transition-colors {{ $selectedInstallment === 1 ? 'border-indigo-600 bg-indigo-50/50' : 'border-slate-200 hover:border-slate-300' }}">
                                <div class="flex items-center gap-2">
                                    <input type="radio" wire:model.live="selectedInstallment" value="1" class="text-indigo-600 focus:ring-indigo-500">
                                    <span class="text-xs font-bold text-slate-800">{{ __('Tek Çekim') }}</span>
                                </div>
                                <span class="text-[11px] font-bold text-slate-600">{{ number_format($cartData['totals']['grand_total'], 2, ',', '.') }} TL</span>
                            </label>

                            @foreach([2, 3, 6] as $ins)
                                <label class="border rounded-xl p-2.5 flex items-center justify-between cursor-pointer transition-colors {{ $selectedInstallment === $ins ? 'border-indigo-600 bg-indigo-50/50' : 'border-slate-200 hover:border-slate-300' }}">
                                    <div class="flex items-center gap-2">
                                        <input type="radio" wire:model.live="selectedInstallment" value="{{ $ins }}" class="text-indigo-600 focus:ring-indigo-500">
                                        <span class="text-xs font-bold text-slate-800">{{ $ins }} {{ __('Taksit') }}</span>
                                    </div>
                                    <span class="text-[10px] text-slate-500">{{ number_format($cartData['totals']['grand_total'] / $ins, 2, ',', '.') }} x {{ $ins }}</span>
                                </label>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>

            <!-- 2.5. Hediye Paketi & Hediye Notu -->
            <div class="bg-white rounded-3xl p-6 border border-slate-200/80 shadow-xs space-y-4">
                <label class="flex items-center justify-between gap-3 cursor-pointer">
                    <span class="flex items-center gap-3">
                        <input type="checkbox" wire:model.live="isGift" class="w-4 h-4 text-pink-600 border-slate-300 rounded-md focus:ring-pink-500">
                        <span class="text-sm font-black text-slate-900 flex items-center gap-2">
                            <i class="fa-solid fa-gift text-pink-500"></i>
                            Bu sipariş bir hediye (Ücretsiz Hediye Paketi)
                        </span>
                    </span>
                    <span class="text-[11px] font-bold text-pink-600 bg-pink-50 px-2.5 py-0.5 rounded-full">Ücretsiz</span>
                </label>

                @if($isGift)
                    <div class="space-y-3 pt-2 border-t border-slate-100">
                        <div>
                            <label class="block text-xs font-bold text-slate-700 mb-1">Hediye Kartı Notunuz (Opsiyonel)</label>
                            <textarea wire:model="giftNote" rows="2" maxlength="300" placeholder="Örn: İyi ki doğdun! Güzel günlerde kullan..."
                                      class="w-full rounded-xl border-slate-200 text-xs focus:border-pink-500 focus:ring-pink-500"></textarea>
                        </div>
                        <label class="flex items-center gap-2.5 cursor-pointer text-xs text-slate-600 font-semibold">
                            <input type="checkbox" wire:model.live="hidePricesOnInvoice" class="w-4 h-4 text-pink-600 border-slate-300 rounded focus:ring-pink-500">
                            <span>PDF faturada ürün fiyatlarını gizle (Fiyatsız Hediye Fişi)</span>
                        </label>
                    </div>
                @endif
            </div>

            <!-- 3. Adım: Mesafeli Satış Sözleşmesi Onayı -->
            <div class="bg-white rounded-3xl p-6 border border-slate-200/80 shadow-xs">
                <label class="flex items-start gap-3 cursor-pointer">
                    <input type="checkbox" wire:model.live="agreementAccepted" class="w-4 h-4 mt-0.5 text-indigo-600 border-slate-300 rounded-md focus:ring-indigo-500">
                    <span class="text-xs text-slate-600 leading-relaxed">
                        <button type="button" wire:click="$set('showContractModal', true)" class="text-indigo-600 font-bold hover:underline">
                            {{ __('Ön Bilgilendirme Koşulları') }}
                        </button>'nı ve 
                        <button type="button" wire:click="$set('showContractModal', true)" class="text-indigo-600 font-bold hover:underline">
                            {{ __('Mesafeli Satış Sözleşmesi') }}
                        </button>'ni okudum, onaylıyorum.
                    </span>
                </label>
                @error('agreementAccepted') <span class="text-xs text-rose-500 font-semibold mt-2 block">{{ $message }}</span> @enderror
            </div>

        </div>

        <!-- Sağ Sütun: Sipariş Özeti (4 Kolon) -->
        <div class="lg:col-span-4 space-y-5 sticky top-24">
            <div class="bg-white rounded-3xl p-6 border border-slate-200/80 shadow-xs space-y-4">
                <h3 class="text-base font-black text-slate-900 border-b border-slate-100 pb-3 flex items-center justify-between">
                    <span>{{ __('Sipariş Özeti') }}</span>
                    <span class="text-xs font-bold text-indigo-600 bg-indigo-50 px-2 py-0.5 rounded-full">{{ $cartData['totals']['seller_count'] }} {{ __('Satıcı') }}</span>
                </h3>

                <!-- Satıcı Grupları Özeti -->
                <div class="space-y-3 max-h-64 overflow-y-auto pr-1">
                    @foreach($cartData['groups'] as $group)
                        <div class="bg-slate-50/70 rounded-2xl p-3 border border-slate-100">
                            <div class="flex items-center justify-between text-xs font-black text-slate-800 mb-2">
                                <span class="flex items-center gap-1.5 truncate">
                                    <i class="fa-solid fa-store text-indigo-500 text-[10px]"></i>
                                    {{ $group['seller']['store_name'] }}
                                </span>
                                <span class="text-[10px] {{ $group['is_free_shipping'] ? 'text-emerald-600 font-bold' : 'text-slate-500' }}">
                                    {{ $group['is_free_shipping'] ? __('Kargo Bedava') : number_format($group['shipping_fee'], 2, ',', '.') . ' TL' }}
                                </span>
                            </div>

                            @foreach($group['items'] as $item)
                                <div class="flex items-center justify-between text-[11px] text-slate-600 py-0.5">
                                    <span class="truncate pr-2">{{ $item->quantity }}x {{ $item->variant->product->name ?? 'Ürün' }}</span>
                                    <span class="font-bold shrink-0">{{ number_format(($item->variant->final_price ?? $item->variant->price) * $item->quantity, 2, ',', '.') }} TL</span>
                                </div>
                            @endforeach
                        </div>
                    @endforeach
                </div>

                <!-- Finansal Döküm -->
                <div class="space-y-2 pt-2 border-t border-slate-100 text-xs">
                    <div class="flex justify-between text-slate-600">
                        <span>{{ __('Ürünler Toplamı') }}</span>
                        <span class="font-semibold">{{ number_format($cartData['totals']['subtotal'], 2, ',', '.') }} TL</span>
                    </div>

                    @if($cartData['totals']['discount'] > 0)
                        <div class="flex justify-between text-emerald-600 font-semibold">
                            <span>{{ __('Kupon İndirimi') }}</span>
                            <span>-{{ number_format($cartData['totals']['discount'], 2, ',', '.') }} TL</span>
                        </div>
                    @endif

                    <div class="flex justify-between text-slate-600">
                        <span>{{ __('Toplam Kargo') }}</span>
                        <span class="font-semibold">
                            {{ $cartData['totals']['total_shipping'] > 0 ? number_format($cartData['totals']['total_shipping'], 2, ',', '.') . ' TL' : __('Ücretsiz') }}
                        </span>
                    </div>

                    @if($availablePoints > 0)
                        <div class="mt-2 p-3 rounded-2xl bg-amber-50/80 border border-amber-200/80 space-y-1.5">
                            <label class="flex items-center justify-between gap-2 cursor-pointer">
                                <span class="flex items-center gap-2 text-xs font-extrabold text-amber-900">
                                    <input type="checkbox" wire:model.live="usePoints" class="rounded border-amber-300 text-amber-600 focus:ring-amber-500">
                                    <span><i class="fa-solid fa-coins text-amber-500 mr-1"></i>AlSepete Puan Kullan</span>
                                </span>
                                <span class="text-[11px] font-black text-amber-700">{{ number_format($availablePoints, 2, ',', '.') }} TL</span>
                            </label>
                            <p class="text-[10px] text-amber-700/90 pl-6">Mevcut cüzdan puanınızı bu siparişte anında kullanabilirsiniz.</p>
                        </div>
                    @endif

                    @if($pointsDiscount > 0)
                        <div class="flex justify-between text-amber-700 font-semibold">
                            <span>AlSepete Puan İndirimi</span>
                            <span>-{{ number_format($pointsDiscount, 2, ',', '.') }} TL</span>
                        </div>
                    @endif

                    <div class="flex justify-between text-slate-900 font-black text-base pt-3 border-t border-slate-100">
                        <span>{{ __('Ödenecek Tutar') }}</span>
                        <span class="text-indigo-600">{{ number_format($payableTotal, 2, ',', '.') }} TL</span>
                    </div>

                    @if($estimatedEarnedPoints > 0)
                        <div class="flex items-center justify-between text-[11px] font-bold text-emerald-700 bg-emerald-50 border border-emerald-200/70 rounded-xl px-3 py-2">
                            <span><i class="fa-solid fa-gift text-emerald-600 mr-1"></i>Bu siparişten kazanılacak puan</span>
                            <span>+{{ number_format($estimatedEarnedPoints, 2, ',', '.') }} TL</span>
                        </div>
                    @endif
                </div>

                <!-- Siparişi Tamamla Butonu -->
                <button 
                    type="button" 
                    wire:click="submitOrder" 
                    wire:loading.attr="disabled"
                    class="w-full mt-4 bg-gradient-to-r from-indigo-600 to-violet-600 hover:from-indigo-700 hover:to-violet-700 text-white font-black py-3.5 px-4 rounded-2xl shadow-lg shadow-indigo-500/25 transition-all flex items-center justify-center gap-2 cursor-pointer disabled:opacity-50">
                    <span wire:loading.remove class="flex items-center gap-2">
                        <i class="fa-solid fa-lock text-xs"></i>
                        {{ __('Siparişi Onayla ve Öde') }}
                    </span>
                    <span wire:loading class="flex items-center gap-2">
                        <i class="fa-solid fa-circle-notch fa-spin text-sm"></i>
                        {{ __('İşlem Yapılıyor...') }}
                    </span>
                </button>

                <p class="text-[10px] text-center text-slate-400 mt-2 flex items-center justify-center gap-1">
                    <i class="fa-solid fa-shield-halved text-emerald-500"></i>
                    {{ __('Ödemeniz 256-Bit SSL ile korunmaktadır.') }}
                </p>
            </div>
        </div>

    </div>

    <!-- 3D SECURE SMS OTP MODALI -->
    @if($show3DModal)
        <div class="fixed inset-0 z-50 bg-slate-900/60 backdrop-blur-xs flex items-center justify-center p-4">
            <div class="bg-white rounded-3xl max-w-md w-full p-6 shadow-2xl border border-slate-100">
                <div class="text-center mb-5">
                    <div class="w-12 h-12 bg-indigo-50 text-indigo-600 rounded-2xl flex items-center justify-center mx-auto mb-3 text-xl shadow-xs">
                        <i class="fa-solid fa-shield-halved"></i>
                    </div>
                    <h3 class="text-base font-black text-slate-900">{{ __('3D Secure Doğrulama') }}</h3>
                    <p class="text-xs text-slate-500 mt-1">
                        {{ __('Telefonunuza gelen 6 haneli doğrulama kodunu giriniz.') }}
                    </p>
                    <div class="mt-2 text-xs font-bold text-indigo-700 bg-indigo-50/80 py-1.5 px-3 rounded-xl inline-block">
                        {{ __('Tutar:') }} {{ number_format($pendingAmount, 2, ',', '.') }} TL
                    </div>
                </div>

                <div class="space-y-4">
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1 text-center">{{ __('SMS Onay Kodu (Test için: 123456)') }}</label>
                        <input type="text" wire:model="otpCode" placeholder="123456" maxlength="6" class="w-full text-center text-lg font-black tracking-widest py-3 bg-slate-50 border border-slate-200 rounded-2xl focus:ring-2 focus:ring-indigo-500">
                    </div>

                    <div class="flex gap-2">
                        <button type="button" wire:click="$set('show3DModal', false)" class="flex-1 text-xs font-bold text-slate-600 bg-slate-100 hover:bg-slate-200 py-3 rounded-xl transition-colors">
                            {{ __('İptal Et') }}
                        </button>
                        <button type="button" wire:click="confirm3DSecure" wire:loading.attr="disabled" class="flex-1 text-xs font-bold text-white bg-indigo-600 hover:bg-indigo-700 py-3 rounded-xl shadow-md transition-colors flex items-center justify-center gap-1.5">
                            <span wire:loading.remove>{{ __('Onayla ve Bitir') }}</span>
                            <span wire:loading><i class="fa-solid fa-circle-notch fa-spin"></i></span>
                        </button>
                    </div>
                </div>
            </div>
        </div>
    @endif

    <!-- YENİ ADRES OLUŞTURMA MODALI -->
    @if($showAddressModal)
        <div class="fixed inset-0 z-50 bg-slate-900/60 backdrop-blur-xs flex items-center justify-center p-4">
            <div class="bg-white rounded-3xl max-w-lg w-full p-6 shadow-2xl border border-slate-100">
                <div class="flex items-center justify-between pb-3 mb-4 border-b border-slate-100">
                    <h3 class="text-base font-black text-slate-900">{{ __('Hızlı Yeni Adres Ekle') }}</h3>
                    <button wire:click="$set('showAddressModal', false)" class="text-slate-400 hover:text-slate-600">
                        <i class="fa-solid fa-xmark"></i>
                    </button>
                </div>

                <form wire:submit.prevent="saveNewAddress" class="space-y-3">
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">{{ __('Adres Başlığı') }}</label>
                        <input type="text" wire:model="newTitle" placeholder="Örn: Evim, Ofisim" class="w-full text-xs px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl focus:ring-2 focus:ring-indigo-500">
                        @error('newTitle') <span class="text-[11px] text-rose-500">{{ $message }}</span> @enderror
                    </div>

                    <div class="grid grid-cols-2 gap-2">
                        <div>
                            <label class="block text-xs font-bold text-slate-700 mb-1">{{ __('İl') }}</label>
                            <select wire:model.live="newCity" class="w-full text-xs px-3 py-2.5 bg-slate-50 border border-slate-200 rounded-xl focus:ring-2 focus:ring-indigo-500">
                                <option value="">{{ __('Seçiniz') }}</option>
                                @foreach($provinces as $province)
                                    <option value="{{ $province }}">{{ $province }}</option>
                                @endforeach
                            </select>
                            @error('newCity') <span class="text-[11px] text-rose-500">{{ $message }}</span> @enderror
                        </div>

                        <div>
                            <label class="block text-xs font-bold text-slate-700 mb-1">{{ __('İlçe') }}</label>
                            <select wire:model="newDistrict" class="w-full text-xs px-3 py-2.5 bg-slate-50 border border-slate-200 rounded-xl focus:ring-2 focus:ring-indigo-500" {{ empty($districts) ? 'disabled' : '' }}>
                                <option value="">{{ __('Seçiniz') }}</option>
                                @foreach($districts as $district)
                                    <option value="{{ $district }}">{{ $district }}</option>
                                @endforeach
                            </select>
                            @error('newDistrict') <span class="text-[11px] text-rose-500">{{ $message }}</span> @enderror
                        </div>
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">{{ __('Açık Adres') }}</label>
                        <textarea wire:model="newFullAddress" rows="3" placeholder="Mahalle, Cadde, Sokak, No..." class="w-full text-xs px-3.5 py-2 bg-slate-50 border border-slate-200 rounded-xl focus:ring-2 focus:ring-indigo-500"></textarea>
                        @error('newFullAddress') <span class="text-[11px] text-rose-500">{{ $message }}</span> @enderror
                    </div>

                    <div class="flex gap-2 pt-2">
                        <button type="button" wire:click="$set('showAddressModal', false)" class="flex-1 text-xs font-bold text-slate-600 bg-slate-100 hover:bg-slate-200 py-2.5 rounded-xl">
                            {{ __('Vazgeç') }}
                        </button>
                        <button type="submit" class="flex-1 text-xs font-bold text-white bg-indigo-600 hover:bg-indigo-700 py-2.5 rounded-xl shadow-md">
                            {{ __('Adresi Kaydet') }}
                        </button>
                    </div>
                </form>
            </div>
        </div>
    @endif

    <!-- MESAFELİ SATIŞ SÖZLEŞMESİ MODALI -->
    @if($showContractModal)
        <div class="fixed inset-0 z-50 bg-slate-900/60 backdrop-blur-xs flex items-center justify-center p-4">
            <div class="bg-white rounded-3xl max-w-2xl w-full p-6 shadow-2xl border border-slate-100 max-h-[85vh] flex flex-col">
                <div class="flex items-center justify-between pb-3 border-b border-slate-100 mb-4">
                    <h3 class="text-base font-black text-slate-900">{{ __('Mesafeli Satış Sözleşmesi ve Ön Bilgilendirme Formu') }}</h3>
                    <button wire:click="$set('showContractModal', false)" class="text-slate-400 hover:text-slate-600">
                        <i class="fa-solid fa-xmark"></i>
                    </button>
                </div>

                <div class="overflow-y-auto text-xs text-slate-600 space-y-3 pr-2 leading-relaxed">
                    <h4 class="font-bold text-slate-900">MADDE 1 – TARAFLAR</h4>
                    <p><strong>SATICI (PAZARYERİ):</strong> AlSepete Çok Satıcılı Elektronik Ticaret A.Ş. Platformda yer alan bağımsız satıcılar adına aracı hizmet sağlayıcı olarak faaliyet göstermektedir.</p>
                    <p><strong>ALICI (MÜŞTERİ):</strong> {{ Auth::user()->name }} ({{ Auth::user()->email }})</p>

                    <h4 class="font-bold text-slate-900">MADDE 2 – KONU</h4>
                    <p>İşbu sözleşmenin konusu, ALICI'nın SATICI'ya ait AlSepete internet sitesinden elektronik ortamda siparişini yaptığı ürün/hizmetin satışı ve teslimi ile ilgili olarak 6502 sayılı Tüketicinin Korunması Hakkında Kanun ve Mesafeli Sözleşmeler Yönetmeliği hükümleri gereğince tarafların hak ve yükümlülüklerinin saptanmasıdır.</p>

                    <h4 class="font-bold text-slate-900">MADDE 3 – SİPARİŞ VE ÖDEME</h4>
                    <p>Sipariş anındaki ürün bedelleri, kargo tutarları ve uygulanan kupon indirimleri sipariş özeti ekranında net olarak gösterilmektedir. Ödeme iyzico ödeme altyapısı üzerinden güvenli şekilde tahsil edilir.</p>

                    <h4 class="font-bold text-slate-900">MADDE 4 – CAYMA HAKKI</h4>
                    <p>ALICI, sözleşme konusu ürünün kendisine veya gösterdiği adresteki kişi/kuruluşa tesliminden itibaren 14 (on dört) gün içinde hiçbir gerekçe göstermeksizin ve cezai şart ödemeksizin cayma hakkına sahiptir.</p>
                </div>

                <div class="pt-4 mt-4 border-t border-slate-100 flex justify-end">
                    <button type="button" wire:click="$set('showContractModal', false)" class="text-xs font-bold text-white bg-indigo-600 hover:bg-indigo-700 px-5 py-2.5 rounded-xl">
                        {{ __('Okudum, Kapat') }}
                    </button>
                </div>
            </div>
        </div>
    @endif
</div>
