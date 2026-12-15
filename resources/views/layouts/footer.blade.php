<footer class="border-t border-[#e6e6e6] bg-white mt-auto text-[#666666] text-xs">
    <div class="max-w-[1280px] mx-auto px-4 sm:px-6 lg:px-8 py-12 grid grid-cols-2 md:grid-cols-4 gap-8">
        <div class="space-y-3 col-span-2 md:col-span-1">
            <a href="{{ route('home') }}" class="text-base font-extrabold text-[#111111] flex items-center gap-2">
                <div class="w-7 h-7 rounded-md bg-[#f27a1a] flex items-center justify-center text-white text-xs">
                    <i class="fa-solid fa-bag-shopping"></i>
                </div>
                <span>Al<span class="text-[#f27a1a]">Sepete</span></span>
            </a>
            <p class="text-[#666666] text-xs leading-relaxed">
                {{ __('Çok satıcılı, modern ve güvenilir e-ticaret pazaryeri ekosistemi.') }}
            </p>
            <div class="flex space-x-3 text-[#8c8c8c] pt-1 text-sm">
                <a href="#" class="hover:text-[#f27a1a] transition-colors"><i class="fa-brands fa-facebook"></i></a>
                <a href="#" class="hover:text-[#f27a1a] transition-colors"><i class="fa-brands fa-instagram"></i></a>
                <a href="#" class="hover:text-[#f27a1a] transition-colors"><i class="fa-brands fa-twitter"></i></a>
                <a href="#" class="hover:text-[#f27a1a] transition-colors"><i class="fa-brands fa-linkedin"></i></a>
            </div>
        </div>

        <div>
            <h4 class="font-bold text-[#111111] mb-3 text-sm">{{ __('Kurumsal') }}</h4>
            <ul class="space-y-2 text-[#666666]">
                <li><a href="#" class="hover:text-[#f27a1a] transition-colors">{{ __('Hakkımızda') }}</a></li>
                <li><a href="#" class="hover:text-[#f27a1a] transition-colors">{{ __('Kariyer & İletişim') }}</a></li>
                <li><a href="#" class="hover:text-[#f27a1a] transition-colors">{{ __('Gizlilik & Güvenlik Politikası') }}</a></li>
                <li><a href="#" class="hover:text-[#f27a1a] transition-colors">{{ __('Mesafeli Satış Sözleşmesi') }}</a></li>
            </ul>
        </div>

        <div>
            <h4 class="font-bold text-[#111111] mb-3 text-sm">{{ __('Müşteri Hizmetleri') }}</h4>
            <ul class="space-y-2 text-[#666666]">
                <li><a href="#" class="hover:text-[#f27a1a] transition-colors">{{ __('Sıkça Sorulan Sorular') }}</a></li>
                <li><a href="#" class="hover:text-[#f27a1a] transition-colors">{{ __('Canlı Destek & İletişim') }}</a></li>
                <li><a href="#" class="hover:text-[#f27a1a] transition-colors">{{ __('Kolay İade & Değişim') }}</a></li>
                <li><a href="{{ route('orders.index') }}" class="hover:text-[#f27a1a] transition-colors">{{ __('Kargo & Teslimat Takibi') }}</a></li>
            </ul>
        </div>

        <div>
            <h4 class="font-bold text-[#111111] mb-3 text-sm">{{ __('Satıcı Ekosistemi') }}</h4>
            <p class="mb-3 text-[#666666] leading-relaxed text-xs">{{ __("AlSepete'de mağazanızı açın, yüz binlerce müşteriye hemen ulaşın.") }}</p>
            <a href="{{ route('seller.apply') }}" class="inline-flex items-center gap-2 bg-[#222222] hover:bg-[#111111] text-white font-semibold px-4 py-2 rounded-md text-xs transition-colors">
                <i class="fa-solid fa-store text-xs text-[#f27a1a]"></i>
                <span>{{ __('Satıcı Başvurusu Yap') }}</span>
            </a>
        </div>
    </div>

    <div class="border-t border-[#eeeeee] py-5 text-center text-[#8c8c8c] text-xs">
        <div class="max-w-[1280px] mx-auto px-4 sm:px-6 lg:px-8 flex flex-col sm:flex-row justify-between items-center gap-2">
            <span>&copy; {{ date('Y') }} {{ __('AlSepete E-Ticaret Platformu. Tüm hakları saklıdır.') }}</span>
            <div class="flex items-center gap-4 text-[#666666]">
                <span><i class="fa-solid fa-shield-halved text-emerald-600 mr-1"></i> {{ __('256-Bit SSL Güvenli Ödeme') }}</span>
                <span><i class="fa-solid fa-truck text-[#f27a1a] mr-1"></i> {{ __('Çoklu Satıcı Kargo') }}</span>
            </div>
        </div>
    </div>
</footer>

<!-- AlSepete Akıllı Alışveriş Asistanı (Livewire Widget) -->
<livewire:ai-shopping-assistant />
