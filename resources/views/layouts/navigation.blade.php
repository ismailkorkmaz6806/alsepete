<div x-data="{ mobileMenuOpen: false, megaMenuOpen: false, activeCatId: null, userMenuOpen: false, langMenuOpen: false }" class="bg-white border-b border-[#e6e6e6] sticky top-0 z-50">
    <!-- 1. Üst Bilgi Çubuğu (Top Bar) -->
    <div class="border-b border-[#eeeeee] bg-[#fafafa] text-[11px] py-1.5 px-4 text-[#666666]">
        <div class="max-w-[1280px] mx-auto flex justify-between items-center">
            <div class="flex items-center space-x-5">
                <span class="flex items-center gap-1.5 font-medium text-[#555555]">
                    <i class="fa-solid fa-shield-halved text-[#8c8c8c] text-[11px]"></i>
                    {{ __('Onaylı Mağazalar & Orijinal Ürünler') }}
                </span>
                <a href="{{ route('orders.index') }}" class="hidden sm:inline-flex items-center text-[#555555] hover:text-[#f27a1a] transition-colors">
                    <i class="fa-solid fa-truck text-[#8c8c8c] mr-1.5"></i> {{ __('Sipariş & Kargo Takibi') }}
                </a>
            </div>

            <div class="flex items-center space-x-4">
                <a href="{{ route('seller.apply') }}" class="hover:text-[#f27a1a] transition-colors flex items-center gap-1.5 font-semibold text-[#333333]">
                    <i class="fa-solid fa-store text-[11px] text-[#f27a1a]"></i> {{ __("AlSepete'de Satıcı Ol") }}
                </a>
                <span class="text-[#dddddd]">|</span>
                
                <!-- Dil Seçici (Language Switcher TR / EN) -->
                <div class="relative">
                    <button @click="langMenuOpen = !langMenuOpen" @click.away="langMenuOpen = false" class="flex items-center gap-1.5 font-semibold text-[#333333] hover:text-[#f27a1a] focus:outline-none bg-white px-2 py-0.5 rounded border border-[#e6e6e6] text-xs">
                        <i class="fa-solid fa-globe text-[#8c8c8c] text-[11px]"></i>
                        <span>{{ strtoupper(app()->getLocale()) }}</span>
                        <i class="fa-solid fa-chevron-down text-[8px] text-[#8c8c8c]"></i>
                    </button>
                    <div x-show="langMenuOpen" x-cloak class="absolute right-0 mt-1.5 w-28 bg-white border border-[#e6e6e6] rounded-lg shadow-lg py-1 z-50 text-xs">
                        <a href="{{ route('locale.switch', 'tr') }}" class="flex items-center justify-between px-3 py-1.5 hover:bg-[#fafafa] hover:text-[#f27a1a] transition-colors {{ app()->getLocale() === 'tr' ? 'font-bold text-[#f27a1a] bg-orange-50/50' : 'text-[#333333]' }}">
                            <span>Türkçe</span>
                            @if(app()->getLocale() === 'tr') <i class="fa-solid fa-check text-[10px] text-[#f27a1a]"></i> @endif
                        </a>
                        <a href="{{ route('locale.switch', 'en') }}" class="flex items-center justify-between px-3 py-1.5 hover:bg-[#fafafa] hover:text-[#f27a1a] transition-colors {{ app()->getLocale() === 'en' ? 'font-bold text-[#f27a1a] bg-orange-50/50' : 'text-[#333333]' }}">
                            <span>English</span>
                            @if(app()->getLocale() === 'en') <i class="fa-solid fa-check text-[10px] text-[#f27a1a]"></i> @endif
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- 2. Ana Header (Logo, Arama, Sepet, Hesap) -->
    <header class="max-w-[1280px] mx-auto px-4 sm:px-6 lg:px-8 py-3.5 flex items-center justify-between gap-4 md:gap-8">
        <!-- Logo -->
        <a href="{{ route('home') }}" class="flex items-center gap-2.5 shrink-0 group">
            <div class="w-9 h-9 rounded-md bg-[#f27a1a] flex items-center justify-center text-white text-base font-bold">
                <i class="fa-solid fa-bag-shopping"></i>
            </div>
            <div class="flex flex-col">
                <span class="text-xl sm:text-2xl font-extrabold tracking-tight text-[#111111] flex items-center leading-none">
                    Al<span class="text-[#f27a1a]">Sepete</span>
                </span>
                <span class="text-[10px] text-[#8c8c8c] font-medium mt-0.5">{{ __('Online Alışveriş') }}</span>
            </div>
        </a>

        <!-- Arama Kutusu (Livewire Canlı Autocomplete Dropdown) -->
        <div class="hidden md:flex flex-1 max-w-2xl relative">
            <livewire:search-dropdown />
        </div>

        <!-- Sağ Aksiyonlar (Favoriler, Sepet, Bildirimler, Hesap Menüsü) -->
        <div class="flex items-center space-x-1 sm:space-x-2 shrink-0">
            <!-- Favoriler (Livewire Counter ile Reaktif) -->
            <livewire:favorite-counter />

            <!-- Sepet İkonu (Livewire Counter ile Reaktif) -->
            <livewire:cart-counter />

            @auth
                <!-- Bildirimler Butonu -->
                <a href="{{ route('notifications.index') }}" class="relative p-2 rounded-lg text-[#333333] hover:text-[#f27a1a] hover:bg-[#fafafa] transition-colors" title="{{ __('Bildirimlerim') }}">
                    <i class="fa-regular fa-bell text-base"></i>
                    @php $unreadCount = Auth::user()->unreadNotifications->count(); @endphp
                    @if($unreadCount > 0)
                        <span class="absolute top-0.5 right-0.5 w-4 h-4 bg-[#d92626] text-white text-[9px] font-bold rounded-full flex items-center justify-center">
                            {{ $unreadCount > 9 ? '9+' : $unreadCount }}
                        </span>
                    @endif
                </a>
            @endauth

            <!-- Hesap Menüsü (Account Dropdown) -->
            @guest
                <div class="flex items-center space-x-2 pl-1">
                    <a href="{{ route('login') }}" class="text-[13px] font-semibold text-[#333333] hover:text-[#f27a1a] px-3 py-2 rounded-md hover:bg-[#fafafa] transition-colors">
                        {{ __('Giriş Yap') }}
                    </a>
                    <a href="{{ route('register') }}" class="text-[13px] font-semibold bg-[#f27a1a] hover:bg-[#d96712] text-white px-4 py-2 rounded-md transition-colors">
                        {{ __('Kayıt Ol') }}
                    </a>
                </div>
            @else
                <div class="relative">
                    <button @click="userMenuOpen = !userMenuOpen" @click.away="userMenuOpen = false" class="flex items-center gap-2 px-2.5 py-1.5 rounded-md hover:bg-[#fafafa] text-[#333333] hover:text-[#f27a1a] transition-colors focus:outline-none">
                        <div class="w-8 h-8 rounded-full bg-[#222222] text-white flex items-center justify-center font-bold text-xs">
                            {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                        </div>
                        <div class="hidden md:flex flex-col text-left">
                            <span class="text-[10px] text-[#8c8c8c] font-medium">{{ __('Hesabım') }}</span>
                            <span class="text-xs font-bold text-[#111111] leading-tight max-w-[100px] truncate">{{ Auth::user()->name }}</span>
                        </div>
                        <i class="fa-solid fa-chevron-down text-[10px] text-[#8c8c8c] hidden sm:inline"></i>
                    </button>

                    <!-- Açılır Menü -->
                    <div x-show="userMenuOpen" x-cloak class="absolute right-0 mt-1.5 w-56 bg-white border border-[#e6e6e6] rounded-lg shadow-xl py-2 z-50 text-xs">
                        <div class="px-4 py-2 border-b border-[#eeeeee]">
                            <p class="font-bold text-[#111111]">{{ Auth::user()->name }}</p>
                            <p class="text-[11px] text-[#8c8c8c] truncate">{{ Auth::user()->email }}</p>
                        </div>

                        <div class="py-1">
                            <a href="{{ route('dashboard') }}" class="flex items-center gap-2 px-4 py-2 text-[#333333] hover:bg-[#fafafa] hover:text-[#f27a1a] transition-colors">
                                <i class="fa-solid fa-chart-pie w-4 text-[#8c8c8c]"></i> {{ __('Kontrol Paneli') }}
                            </a>
                            <a href="{{ route('orders.index') }}" class="flex items-center gap-2 px-4 py-2 text-[#333333] hover:bg-[#fafafa] hover:text-[#f27a1a] transition-colors font-semibold">
                                <i class="fa-solid fa-box-open w-4 text-[#f27a1a]"></i> {{ __('Siparişlerim') }}
                            </a>
                            <a href="{{ route('notifications.index') }}" class="flex items-center justify-between px-4 py-2 text-[#333333] hover:bg-[#fafafa] hover:text-[#f27a1a] transition-colors">
                                <span class="flex items-center gap-2">
                                    <i class="fa-solid fa-bell w-4 text-[#8c8c8c]"></i> {{ __('Bildirimlerim') }}
                                </span>
                                @if(Auth::user()->unreadNotifications->count() > 0)
                                    <span class="px-1.5 py-0.5 text-[9px] font-bold rounded-full bg-[#d92626] text-white">
                                        {{ Auth::user()->unreadNotifications->count() }}
                                    </span>
                                @endif
                            </a>
                            <a href="{{ route('favorites.index') }}" class="flex items-center gap-2 px-4 py-2 text-[#333333] hover:bg-[#fafafa] hover:text-[#f27a1a] transition-colors">
                                <i class="fa-solid fa-heart w-4 text-[#8c8c8c]"></i> {{ __('Favori Ürünlerim') }}
                            </a>
                            <a href="{{ route('addresses.index') }}" class="flex items-center gap-2 px-4 py-2 text-[#333333] hover:bg-[#fafafa] hover:text-[#f27a1a] transition-colors">
                                <i class="fa-solid fa-map-location-dot w-4 text-[#8c8c8c]"></i> {{ __('Adres Defterim') }}
                            </a>
                            <a href="{{ route('dashboard') }}#sorular" class="flex items-center gap-2 px-4 py-2 text-[#333333] hover:bg-[#fafafa] hover:text-[#f27a1a] transition-colors">
                                <i class="fa-solid fa-comments w-4 text-[#8c8c8c]"></i> {{ __('Sorduğum Sorular') }}
                            </a>
                            <a href="{{ route('profile.edit') }}" class="flex items-center gap-2 px-4 py-2 text-[#333333] hover:bg-[#fafafa] hover:text-[#f27a1a] transition-colors">
                                <i class="fa-solid fa-user-gear w-4 text-[#8c8c8c]"></i> {{ __('Profil Ayarları') }}
                            </a>
                        </div>

                        @if(Auth::user()->hasRole('admin'))
                            <div class="py-1 border-t border-[#eeeeee] bg-[#fafafa]">
                                <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-2 px-4 py-2 font-bold text-[#111111] hover:bg-orange-50 hover:text-[#f27a1a] transition-colors">
                                    <i class="fa-solid fa-shield-halved w-4 text-[#f27a1a]"></i> {{ __('Admin Yönetim Paneli') }}
                                </a>
                                <a href="{{ url('/yonetim') }}" class="flex items-center gap-2 px-4 py-2 font-semibold text-[#333333] hover:bg-orange-50 hover:text-[#f27a1a] transition-colors pl-8">
                                    <i class="fa-solid fa-sliders w-4 text-[#8c8c8c]"></i> {{ __('Filament Admin Paneli') }}
                                </a>
                                <a href="{{ route('admin.categories.index') }}" class="flex items-center gap-2 px-4 py-2 text-[#555555] hover:bg-orange-50 hover:text-[#f27a1a] transition-colors pl-8">
                                    <i class="fa-solid fa-layer-group w-4 text-[#8c8c8c]"></i> {{ __('Kategori Yönetimi') }}
                                </a>
                            </div>
                        @endif

                        @if(Auth::user()->hasRole('seller'))
                            <div class="py-1 border-t border-[#eeeeee] bg-[#fafafa]">
                                <a href="{{ route('seller.dashboard') }}" class="flex items-center gap-2 px-4 py-2 font-bold text-[#111111] hover:bg-emerald-50 hover:text-emerald-700 transition-colors">
                                    <i class="fa-solid fa-store w-4 text-emerald-600"></i> {{ __('Satıcı Mağaza Paneli') }}
                                </a>
                                <a href="{{ route('seller.orders.index') }}" class="flex items-center gap-2 px-4 py-2 text-[#555555] hover:bg-emerald-50 hover:text-emerald-700 transition-colors pl-8">
                                    <i class="fa-solid fa-boxes-packing w-4 text-emerald-600"></i> {{ __('Gelen Siparişler') }}
                                </a>
                                <a href="{{ route('seller.returns.index') }}" class="flex items-center gap-2 px-4 py-2 text-[#555555] hover:bg-emerald-50 hover:text-emerald-700 transition-colors pl-8">
                                    <i class="fa-solid fa-rotate-left w-4 text-emerald-600"></i> {{ __('İade Talepleri') }}
                                </a>
                                <a href="{{ route('seller.reports.index') }}" class="flex items-center gap-2 px-4 py-2 text-[#555555] hover:bg-emerald-50 hover:text-emerald-700 transition-colors pl-8">
                                    <i class="fa-solid fa-chart-line w-4 text-emerald-600"></i> {{ __('Hakediş & Raporlar') }}
                                </a>
                            </div>
                        @endif

                        <div class="py-1 border-t border-[#eeeeee]">
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit" class="w-full flex items-center gap-2 px-4 py-2 text-[#d92626] hover:bg-red-50 transition-colors font-semibold">
                                    <i class="fa-solid fa-arrow-right-from-bracket w-4"></i> {{ __('Çıkış Yap') }}
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            @endguest

            <!-- Mobil Menü Butonu -->
            <button @click="mobileMenuOpen = !mobileMenuOpen" class="p-2 md:hidden rounded-md text-[#333333] hover:bg-[#fafafa]">
                <i class="fa-solid fa-bars text-lg"></i>
            </button>
        </div>
    </header>

    <!-- 3. Dinamik Mega Menü Çubuğu (Trendyol-tarzı düz kategori şeridi) -->
    <nav class="border-t border-[#eeeeee] bg-white relative z-40">
        <div class="max-w-[1280px] mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between">
                
                <!-- "Tüm Kategoriler" Mega Menü Butonu -->
                <div class="relative" @mouseleave="megaMenuOpen = false">
                    <button @click="megaMenuOpen = !megaMenuOpen" 
                            @mouseenter="megaMenuOpen = true"
                            class="inline-flex items-center gap-2 py-2.5 pr-4 border-r border-[#eeeeee] text-[13px] font-bold text-[#222222] hover:text-[#f27a1a] transition-colors cursor-pointer">
                        <i class="fa-solid fa-bars text-xs text-[#f27a1a]"></i>
                        <span>{{ __('Tüm Kategoriler') }}</span>
                        <i class="fa-solid fa-chevron-down text-[9px] text-[#8c8c8c] transition-transform duration-200" :class="{ 'rotate-180': megaMenuOpen }"></i>
                    </button>

                    <!-- Büyük Mega Menü Paneli (All Categories Flyout) -->
                    <div x-show="megaMenuOpen" 
                         x-cloak
                         x-transition:enter="transition ease-out duration-150"
                         x-transition:enter-start="opacity-0 translate-y-1"
                         x-transition:enter-end="opacity-100 translate-y-0"
                         x-transition:leave="transition ease-in duration-100"
                         x-transition:leave-start="opacity-100 translate-y-0"
                         x-transition:leave-end="opacity-0 translate-y-1"
                         class="absolute left-0 top-full mt-0 w-[700px] max-w-[90vw] bg-white border border-[#e6e6e6] rounded-b-lg shadow-xl p-6 z-50">
                        
                        <div class="flex items-center justify-between border-b border-[#eeeeee] pb-3 mb-4">
                            <span class="font-bold text-[#111111] text-sm flex items-center gap-2">
                                <i class="fa-solid fa-layer-group text-[#f27a1a]"></i> {{ __('Kategorileri Keşfet') }}
                            </span>
                            <span class="text-xs text-[#666666] font-medium">
                                {{ __('Tüm Mağaza Kategorileri') }}
                            </span>
                        </div>

                        <div class="grid grid-cols-2 sm:grid-cols-3 gap-6">
                            @if(isset($globalCategories))
                                @foreach($globalCategories as $category)
                                    <div class="space-y-2">
                                        <a href="{{ url('/kategori/' . $category->slug) }}" 
                                           class="font-bold text-[#111111] hover:text-[#f27a1a] text-xs transition-colors border-b border-[#eeeeee] pb-1 flex items-center justify-between group">
                                            <span>{{ __($category->name) }}</span>
                                            <i class="fa-solid fa-arrow-right text-[9px] text-[#cccccc] group-hover:text-[#f27a1a] transition-colors"></i>
                                        </a>

                                        @if($category->children->count() > 0)
                                            <ul class="space-y-1.5 pl-1">
                                                @foreach($category->children as $child)
                                                    <li>
                                                        <a href="{{ url('/kategori/' . $child->slug) }}" 
                                                           class="text-xs text-[#666666] hover:text-[#f27a1a] transition-colors flex items-center gap-1.5">
                                                            <span class="w-1 h-1 rounded-full bg-[#cccccc]"></span>
                                                            <span>{{ __($child->name) }}</span>
                                                        </a>
                                                    </li>
                                                @endforeach
                                            </ul>
                                        @endif
                                    </div>
                                @endforeach
                            @endif
                        </div>
                    </div>
                </div>

                <!-- Yatay Hızlı Kategori Bağlantıları -->
                <div class="hidden lg:flex items-center space-x-1 text-[13px] font-semibold text-[#333333] pl-2">
                    @if(isset($globalCategories))
                        @foreach($globalCategories as $category)
                            <div class="relative" 
                                 @mouseenter="activeCatId = {{ $category->id }}" 
                                 @mouseleave="activeCatId = null">
                                
                                <a href="{{ url('/kategori/' . $category->slug) }}" 
                                   class="inline-flex items-center gap-1.5 py-2.5 px-3 border-b-2 border-transparent hover:border-[#f27a1a] hover:text-[#f27a1a] transition-colors whitespace-nowrap">
                                    <span>{{ __($category->name) }}</span>
                                    @if($category->children->count() > 0)
                                        <i class="fa-solid fa-chevron-down text-[8px] text-[#8c8c8c] transition-transform duration-200" :class="{ 'rotate-180': activeCatId === {{ $category->id }} }"></i>
                                    @endif
                                </a>

                                <!-- Bireysel Kategori Dropdown Açılır Paneli -->
                                @if($category->children->count() > 0)
                                    <div x-show="activeCatId === {{ $category->id }}"
                                         x-cloak
                                         x-transition:enter="transition ease-out duration-150"
                                         x-transition:enter-start="opacity-0 translate-y-1"
                                         x-transition:enter-end="opacity-100 translate-y-0"
                                         x-transition:leave="transition ease-in duration-100"
                                         x-transition:leave-start="opacity-100 translate-y-0"
                                         x-transition:leave-end="opacity-0 translate-y-1"
                                         class="absolute left-0 top-full mt-0 w-60 bg-white border border-[#e6e6e6] rounded-b-lg shadow-xl p-3 z-50">
                                        
                                        <div class="px-2 pb-2 mb-2 border-b border-[#eeeeee] flex items-center justify-between">
                                            <span class="font-bold text-[#111111] text-xs">{{ __($category->name) }}</span>
                                            <a href="{{ url('/kategori/' . $category->slug) }}" class="text-[10px] text-[#f27a1a] hover:underline font-bold">{{ __('Tümünü Gör') }}</a>
                                        </div>

                                        <div class="space-y-1">
                                            @foreach($category->children as $child)
                                                <a href="{{ url('/kategori/' . $child->slug) }}" 
                                                   class="flex items-center justify-between px-2.5 py-1.5 rounded-md hover:bg-orange-50 text-[#555555] hover:text-[#f27a1a] text-xs transition-colors">
                                                    <span>{{ __($child->name) }}</span>
                                                    <i class="fa-solid fa-angle-right text-[9px] text-[#cccccc]"></i>
                                                </a>
                                            @endforeach
                                        </div>
                                    </div>
                                @endif
                            </div>
                        @endforeach
                    @endif
                </div>

                <!-- Sağ Taraf: Yardım & İletişim -->
                <div class="hidden sm:flex items-center text-xs text-[#666666] font-medium">
                    <a href="{{ route('orders.index') }}" class="hover:text-[#f27a1a] transition-colors flex items-center gap-1.5">
                        <i class="fa-solid fa-circle-question text-[#8c8c8c]"></i>
                        <span>{{ __('Yardım') }}</span>
                    </a>
                </div>
            </div>
        </div>
    </nav>

    <!-- 4. Mobil Menü Drawer -->
    <div x-show="mobileMenuOpen" x-cloak class="md:hidden border-t border-[#e6e6e6] bg-white px-4 py-4 space-y-4 shadow-xl">
        <!-- Mobil Arama -->
        <form action="{{ route('search') }}" method="GET" class="relative">
            <input type="text" name="q" placeholder="{{ __('Aradığınız ürün, kategori veya markayı yazınız') }}" 
                   class="w-full bg-[#f3f3f3] border border-[#e6e6e6] rounded-md py-2 pl-3 pr-10 text-xs">
            <button type="submit" class="absolute right-2.5 top-2 text-[#f27a1a]"><i class="fa-solid fa-magnifying-glass text-xs"></i></button>
        </form>

        <!-- Mobil Kategoriler -->
        <div class="space-y-1">
            <div class="text-[11px] font-bold uppercase tracking-wider text-[#8c8c8c] px-2 mb-1">{{ __('Kategoriler') }}</div>
            @if(isset($globalCategories))
                @foreach($globalCategories as $category)
                    <div x-data="{ subOpen: false }">
                        <div class="flex items-center justify-between px-2 py-1.5 rounded hover:bg-[#fafafa] text-xs font-semibold text-[#333333]">
                            <a href="{{ url('/kategori/' . $category->slug) }}">{{ __($category->name) }}</a>
                            @if($category->children->count() > 0)
                                <button @click="subOpen = !subOpen" class="p-1 text-[#8c8c8c]">
                                    <i class="fa-solid fa-chevron-down text-[10px]" :class="{ 'rotate-180': subOpen }"></i>
                                </button>
                            @endif
                        </div>
                        @if($category->children->count() > 0)
                            <div x-show="subOpen" class="pl-4 space-y-1 py-1">
                                @foreach($category->children as $child)
                                    <a href="{{ url('/kategori/' . $child->slug) }}" class="block px-2 py-1 text-xs text-[#666666] hover:text-[#f27a1a]">
                                        {{ __($child->name) }}
                                    </a>
                                @endforeach
                            </div>
                        @endif
                    </div>
                @endforeach
            @endif
        </div>
    </div>
</div>
