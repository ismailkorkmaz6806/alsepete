<x-app-layout>
    <div x-data="{
        search: '',
        activeCategory: 'all',
        openFaq: 1,
        activeCard: (window.location.hash === '#kargo' ? 'kargo' : (window.location.hash === '#iade' ? 'iade' : null)),
        toggleCard(card) {
            this.activeCard = (this.activeCard === card ? null : card);
        },
        faqs: [
            {
                id: 1,
                category: 'kargo',
                categoryLabel: 'Sipariş & Kargo',
                question: 'Çok satıcılı sipariş nasıl çalışır? Birden fazla mağazadan ürün alabilir miyim?',
                answer: 'Evet! Tek bir sepette farklı mağazalardan dilediğiniz kadar ürün ekleyebilirsiniz. Ödeme tamamlandığında sistem 1 ana sipariş ve her satıcı için ayrı bir alt sipariş oluşturur. Her satıcı kendi ürününü bağımsız olarak hazırlar ve kargolar; tüm kargo takip numaralarını Siparişlerim ekranından tek yerden izleyebilirsiniz.'
            },
            {
                id: 2,
                category: 'kargo',
                categoryLabel: 'Sipariş & Kargo',
                question: 'Kargo ücreti ne kadar? Hangi tutarda kargo ücretsiz olur?',
                answer: 'Kargo ücreti her satıcı mağaza için bağımsız hesaplanır ve standart kargo ücreti 49,90 TL\'dir. Aynı satıcıdan 300 TL ve üzeri alışveriş yaptığınızda o satıcının kargosu otomatik olarak ücretsiz olur. Sepet sayfasında ücretsiz kargoya kalan tutarı canlı olarak görebilirsiniz.'
            },
            {
                id: 3,
                category: 'kargo',
                categoryLabel: 'Sipariş & Kargo',
                question: 'Siparişimin kargo durumunu nasıl takip edebilirim?',
                answer: 'Hesabım > Siparişlerim sayfasından ilgili siparişin detayına girerek her satıcıya ait kargo firması ve takip numarasını görebilirsiniz. Sipariş durumunuz (Onay Bekliyor, Hazırlanıyor, Kargoya Verildi, Teslim Edildi) her değiştiğinde üst menüdeki bildirim ziline anlık bildirim düşer.'
            },
            {
                id: 4,
                category: 'odeme',
                categoryLabel: 'Ödeme & Taksit',
                question: 'Hangi ödeme yöntemleri ve taksit seçenekleri sunuluyor?',
                answer: 'Tüm ödemeler 256-Bit SSL şifreleme ve iyzico altyapısı ile 3D Secure destekli olarak alınır. Bonus, Maximum, World, Axess, CardFinans ve Paraf kart ailelerinde 2, 3, 6, 9 ve 12 taksit seçeneklerini ürün detay sayfasındaki Taksit Seçenekleri tablosundan inceleyebilirsiniz.'
            },
            {
                id: 5,
                category: 'odeme',
                categoryLabel: 'Ödeme & Taksit',
                question: 'İndirim kuponunu nasıl kullanabilirim?',
                answer: 'Sepet sayfasındaki Kupon Kodu alanına geçerli kampanya kodunu girip Uygula butonuna tıklamanız yeterlidir. Kupon tarih, kullanım limiti ve minimum sepet tutarı kontrollerinden geçtikten sonra indiriminiz toplam tutardan anında düşülür.'
            },
            {
                id: 6,
                category: 'odeme',
                categoryLabel: 'Ödeme & Taksit',
                question: 'Siparişimin PDF faturasını nasıl indirebilirim?',
                answer: 'Hesabım > Siparişlerim sayfasından sipariş detayına girdikten sonra sağ üstte yer alan PDF Fatura İndir butonuna tıklayarak Türkçe karakter destekli resmi özet faturanızı anında PDF olarak indirebilirsiniz.'
            },
            {
                id: 7,
                category: 'iade',
                categoryLabel: 'İade & İptal',
                question: 'İade süresi kaç gündür ve iade talebi nasıl oluşturulur?',
                answer: 'Teslim edilen tüm ürünlerde yasal 14 gün cayma hakkınız bulunmaktadır. Siparişlerim > Sipariş Detayı ekranında teslim edilmiş ürünlerin yanında yer alan İade Talebi Oluştur butonuna tıklayıp gerekçenizi seçerek talebinizi satıcıya iletebilirsiniz.'
            },
            {
                id: 8,
                category: 'iade',
                categoryLabel: 'İade & İptal',
                question: 'İade talebim onaylandıktan sonra süreç nasıl ilerler?',
                answer: 'Satıcı iade talebinizi inceleyip onayladığında sipariş kalemi durumu İade olarak güncellenir ve bildirim alırsınız. İade tutarı ödeme yaptığınız karta bankanıza bağlı olarak 3-7 iş günü içerisinde yansıtılır.'
            },
            {
                id: 9,
                category: 'hesap',
                categoryLabel: 'Hesap & Güvenlik',
                question: 'Ürünlere kimler yorum ve puan yazabilir?',
                answer: 'AlSepete\'de yalnızca gerçek alıcı deneyimini korumak için Doğrulanmış Alıcı kuralı uygulanır. Bir ürüne yalnızca o ürünü satın almış ve siparişi Teslim Edildi durumuna geçmiş müşteriler 1-5 yıldız puan ve yorum yazabilir.'
            },
            {
                id: 10,
                category: 'hesap',
                categoryLabel: 'Hesap & Güvenlik',
                question: 'Favorilediğim bir ürünün fiyatı düşerse bildirim alır mıyım?',
                answer: 'Evet! Kalp ikonuna tıklayarak favorilerinize eklediğiniz bir ürünün fiyatı veya indirimli fiyatı düştüğünde sistem size otomatik olarak e-posta ile fiyat düşüşü bildirimi gönderir.'
            },
            {
                id: 11,
                category: 'satici',
                categoryLabel: 'Satıcılar İçin',
                question: 'AlSepete\'de nasıl satıcı olup mağaza açabilirim?',
                answer: 'Üye girişi yaptıktan sonra üst menüdeki AlSepete\'de Satıcı Ol bağlantısından Mağaza Adı, Vergi Kimlik Numarası ve IBAN bilgilerinizi girerek başvurabilirsiniz. Başvurunuz yönetici tarafından onaylandığında e-posta ile bilgilendirilir ve Satıcı Paneliniz otomatik olarak açılır.'
            },
            {
                id: 12,
                category: 'satici',
                categoryLabel: 'Satıcılar İçin',
                question: 'Satıcı komisyonları ve hakediş raporları nasıl takip edilir?',
                answer: 'Komisyon oranları kategori ve mağaza bazında otomatik hesaplanır. Satıcı Paneli > Raporlar ekranından tarih aralığına göre brüt ciro, komisyon kesintileri, net hakediş tutarlarınızı görüntüleyebilir ve siparişlerinizi Excel/CSV olarak dışa aktarabilirsiniz.'
            }
        ],
        get filteredFaqs() {
            return this.faqs.filter(item => {
                const matchesCat = this.activeCategory === 'all' || item.category === this.activeCategory;
                const q = this.search.trim().toLowerCase();
                const matchesQuery = !q || item.question.toLowerCase().includes(q) || item.answer.toLowerCase().includes(q);
                return matchesCat && matchesQuery;
            });
        }
    }" class="pb-16">
        <!-- Hero Bölümü -->
        <section class="bg-gradient-to-br from-indigo-600 via-violet-600 to-purple-700 text-white py-14 relative overflow-hidden">
            <div class="absolute inset-0 opacity-10 pointer-events-none">
                <div class="absolute -top-16 -right-16 w-72 h-72 rounded-full bg-white blur-3xl"></div>
                <div class="absolute -bottom-20 -left-10 w-64 h-64 rounded-full bg-indigo-200 blur-3xl"></div>
            </div>

            <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 text-center relative z-10">
                <span class="inline-flex items-center gap-2 bg-white/15 backdrop-blur-sm border border-white/20 text-xs font-semibold px-3.5 py-1.5 rounded-full mb-4">
                    <i class="fa-solid fa-life-ring"></i>
                    AlSepete Yardım Merkezi
                </span>
                <h1 class="text-3xl sm:text-4xl font-extrabold tracking-tight mb-3">
                    Size nasıl yardımcı olabiliriz?
                </h1>
                <p class="text-indigo-100 text-sm sm:text-base max-w-2xl mx-auto mb-7">
                    Sipariş, kargo takibi, 14 günlük kolay iade, ödeme, PDF fatura ve satıcı işlemleri hakkında merak ettiğiniz tüm yanıtlar burada.
                </p>

                <!-- Canlı SSS Arama Kutusu -->
                <div class="max-w-xl mx-auto relative">
                    <i class="fa-solid fa-magnifying-glass absolute left-4 top-1/2 -translate-y-1/2 text-slate-400"></i>
                    <input
                        type="text"
                        x-model="search"
                        placeholder="Örn: kargo ücretsiz, iade, taksit, fatura, satıcı..."
                        class="w-full rounded-2xl bg-white text-slate-800 placeholder-slate-400 pl-11 pr-10 py-3.5 text-sm shadow-lg border-0 focus:ring-4 focus:ring-indigo-300/50 outline-none"
                    >
                    <button
                        x-show="search.length > 0"
                        @click="search = ''"
                        type="button"
                        class="absolute right-3.5 top-1/2 -translate-y-1/2 text-slate-400 hover:text-slate-600"
                    >
                        <i class="fa-solid fa-xmark"></i>
                    </button>
                </div>
            </div>
        </section>

        <!-- Hızlı İşlem Kartları -->
        <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 -mt-7 relative z-20">
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
                <button type="button" id="kargo" @click="toggleCard('kargo'); activeCategory = 'kargo'"
                        :class="activeCard === 'kargo' ? 'ring-2 ring-indigo-500 border-indigo-300 shadow-md' : 'border-slate-200/80 shadow-sm hover:shadow-md hover:border-indigo-200'"
                        class="text-left bg-white rounded-2xl p-5 border transition-all group cursor-pointer">
                    <div class="flex items-center justify-between mb-3">
                        <div class="w-10 h-10 rounded-xl bg-indigo-50 text-indigo-600 flex items-center justify-center group-hover:bg-indigo-600 group-hover:text-white transition-colors"
                             :class="activeCard === 'kargo' ? '!bg-indigo-600 !text-white' : ''">
                            <i class="fa-solid fa-truck-fast"></i>
                        </div>
                        <span class="text-[11px] font-semibold text-indigo-600 flex items-center gap-1">
                            <span x-text="activeCard === 'kargo' ? 'Gizle' : 'Detay'"></span>
                            <i class="fa-solid fa-chevron-down text-[10px] transition-transform" :class="{ 'rotate-180': activeCard === 'kargo' }"></i>
                        </span>
                    </div>
                    <h3 class="font-bold text-slate-900 text-sm mb-1">Sipariş & Kargo Takibi</h3>
                    <p class="text-xs text-slate-500">Sipariş durumunu, kargo takip numaranı ve PDF faturanı görüntüle.</p>
                </button>

                <button type="button" id="iade" @click="toggleCard('iade'); activeCategory = 'iade'"
                        :class="activeCard === 'iade' ? 'ring-2 ring-emerald-500 border-emerald-300 shadow-md' : 'border-slate-200/80 shadow-sm hover:shadow-md hover:border-emerald-200'"
                        class="text-left bg-white rounded-2xl p-5 border transition-all group cursor-pointer">
                    <div class="flex items-center justify-between mb-3">
                        <div class="w-10 h-10 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center group-hover:bg-emerald-600 group-hover:text-white transition-colors"
                             :class="activeCard === 'iade' ? '!bg-emerald-600 !text-white' : ''">
                            <i class="fa-solid fa-rotate-left"></i>
                        </div>
                        <span class="text-[11px] font-semibold text-emerald-600 flex items-center gap-1">
                            <span x-text="activeCard === 'iade' ? 'Gizle' : 'Detay'"></span>
                            <i class="fa-solid fa-chevron-down text-[10px] transition-transform" :class="{ 'rotate-180': activeCard === 'iade' }"></i>
                        </span>
                    </div>
                    <h3 class="font-bold text-slate-900 text-sm mb-1">14 Günlük Kolay İade</h3>
                    <p class="text-xs text-slate-500">Teslim edilen ürünlerde 14 gün içinde tek tıkla iade talebi aç.</p>
                </button>

                <button type="button" id="odeme" @click="toggleCard('odeme'); activeCategory = 'odeme'"
                        :class="activeCard === 'odeme' ? 'ring-2 ring-amber-500 border-amber-300 shadow-md' : 'border-slate-200/80 shadow-sm hover:shadow-md hover:border-amber-200'"
                        class="text-left bg-white rounded-2xl p-5 border transition-all group cursor-pointer">
                    <div class="flex items-center justify-between mb-3">
                        <div class="w-10 h-10 rounded-xl bg-amber-50 text-amber-600 flex items-center justify-center group-hover:bg-amber-500 group-hover:text-white transition-colors"
                             :class="activeCard === 'odeme' ? '!bg-amber-500 !text-white' : ''">
                            <i class="fa-solid fa-credit-card"></i>
                        </div>
                        <span class="text-[11px] font-semibold text-amber-600 flex items-center gap-1">
                            <span x-text="activeCard === 'odeme' ? 'Gizle' : 'Detay'"></span>
                            <i class="fa-solid fa-chevron-down text-[10px] transition-transform" :class="{ 'rotate-180': activeCard === 'odeme' }"></i>
                        </span>
                    </div>
                    <h3 class="font-bold text-slate-900 text-sm mb-1">Güvenli Ödeme & Taksit</h3>
                    <p class="text-xs text-slate-500">iyzico 3D Secure koruması ve 6 kart ailesinde 12 aya varan taksit.</p>
                </button>

                <button type="button" id="satici" @click="toggleCard('satici'); activeCategory = 'satici'"
                        :class="activeCard === 'satici' ? 'ring-2 ring-violet-500 border-violet-300 shadow-md' : 'border-slate-200/80 shadow-sm hover:shadow-md hover:border-violet-200'"
                        class="text-left bg-white rounded-2xl p-5 border transition-all group cursor-pointer">
                    <div class="flex items-center justify-between mb-3">
                        <div class="w-10 h-10 rounded-xl bg-violet-50 text-violet-600 flex items-center justify-center group-hover:bg-violet-600 group-hover:text-white transition-colors"
                             :class="activeCard === 'satici' ? '!bg-violet-600 !text-white' : ''">
                            <i class="fa-solid fa-store"></i>
                        </div>
                        <span class="text-[11px] font-semibold text-violet-600 flex items-center gap-1">
                            <span x-text="activeCard === 'satici' ? 'Gizle' : 'Detay'"></span>
                            <i class="fa-solid fa-chevron-down text-[10px] transition-transform" :class="{ 'rotate-180': activeCard === 'satici' }"></i>
                        </span>
                    </div>
                    <h3 class="font-bold text-slate-900 text-sm mb-1">AlSepete'de Satıcı Ol</h3>
                    <p class="text-xs text-slate-500">Mağazanı aç, ürünlerini listele ve hakedişlerini canlı takip et.</p>
                </button>
            </div>

            <!-- Tıklanınca Açılan Bilgilendirici Detay Kartları -->
            <div x-show="activeCard !== null" x-transition x-cloak class="mt-5">
                <!-- 1. Sipariş & Kargo Takibi Kartı -->
                <div x-show="activeCard === 'kargo'" class="bg-white rounded-3xl border border-indigo-200 shadow-md p-6 sm:p-7">
                    <div class="flex items-start justify-between gap-4 mb-5">
                        <div class="flex items-center gap-3">
                            <div class="w-11 h-11 rounded-2xl bg-indigo-600 text-white flex items-center justify-center text-lg">
                                <i class="fa-solid fa-truck-fast"></i>
                            </div>
                            <div>
                                <h3 class="text-lg font-extrabold text-slate-900">Sipariş & Kargo Takibi Rehberi</h3>
                                <p class="text-xs text-slate-500">Çok satıcılı kargo süreci ve anlık takip adımları</p>
                            </div>
                        </div>
                        <button type="button" @click="activeCard = null" class="text-slate-400 hover:text-slate-600 p-1.5 rounded-lg hover:bg-slate-100">
                            <i class="fa-solid fa-xmark"></i>
                        </button>
                    </div>
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-5">
                        <div class="p-4 rounded-2xl bg-indigo-50/60 border border-indigo-100">
                            <div class="text-xs font-extrabold text-indigo-700 mb-1">1. Satıcı Bazlı Alt Siparişler</div>
                            <p class="text-xs text-slate-600 leading-relaxed">Tek sepette birden fazla mağazadan ürün aldığınızda her satıcı için ayrı alt sipariş ve kargo takip numarası oluşturulur.</p>
                        </div>
                        <div class="p-4 rounded-2xl bg-indigo-50/60 border border-indigo-100">
                            <div class="text-xs font-extrabold text-indigo-700 mb-1">2. 300 TL Üzeri Ücretsiz Kargo</div>
                            <p class="text-xs text-slate-600 leading-relaxed">Aynı mağazadan 300 TL ve üzeri alışverişte kargo ücretsizdir. Altındaki siparişlerde kargo ücreti 49,90 TL'dir.</p>
                        </div>
                        <div class="p-4 rounded-2xl bg-indigo-50/60 border border-indigo-100">
                            <div class="text-xs font-extrabold text-indigo-700 mb-1">3. Canlı Bildirim & PDF Fatura</div>
                            <p class="text-xs text-slate-600 leading-relaxed">Kargo durumu değiştikçe bildirim ziline uyarı düşer; sipariş detayından resmi PDF faturanızı tek tıkla indirebilirsiniz.</p>
                        </div>
                    </div>
                    <div class="flex flex-wrap items-center gap-3">
                        <a href="{{ auth()->check() ? route('orders.index') : route('login') }}" class="inline-flex items-center gap-2 bg-indigo-600 hover:bg-indigo-700 text-white text-xs font-bold px-5 py-2.5 rounded-xl transition-colors">
                            <i class="fa-solid fa-box-open"></i> Siparişlerime Git
                        </a>
                        <a href="{{ route('cart.index') }}" class="inline-flex items-center gap-2 bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-bold px-4 py-2.5 rounded-xl transition-colors">
                            <i class="fa-solid fa-cart-shopping"></i> Sepetimi Gör
                        </a>
                    </div>
                </div>

                <!-- 2. 14 Günlük Kolay İade Kartı -->
                <div x-show="activeCard === 'iade'" class="bg-white rounded-3xl border border-emerald-200 shadow-md p-6 sm:p-7">
                    <div class="flex items-start justify-between gap-4 mb-5">
                        <div class="flex items-center gap-3">
                            <div class="w-11 h-11 rounded-2xl bg-emerald-600 text-white flex items-center justify-center text-lg">
                                <i class="fa-solid fa-rotate-left"></i>
                            </div>
                            <div>
                                <h3 class="text-lg font-extrabold text-slate-900">14 Günlük Kolay İade Süreci</h3>
                                <p class="text-xs text-slate-500">6502 sayılı kanun kapsamında hızlı ve şeffaf iade adımları</p>
                            </div>
                        </div>
                        <button type="button" @click="activeCard = null" class="text-slate-400 hover:text-slate-600 p-1.5 rounded-lg hover:bg-slate-100">
                            <i class="fa-solid fa-xmark"></i>
                        </button>
                    </div>
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-5">
                        <div class="p-4 rounded-2xl bg-emerald-50/60 border border-emerald-100">
                            <div class="text-xs font-extrabold text-emerald-700 mb-1">1. Teslimattan İtibaren 14 Gün</div>
                            <p class="text-xs text-slate-600 leading-relaxed">Durumu "Teslim Edildi" olan tüm sipariş kalemlerinde teslim tarihinden itibaren 14 gün içinde iade talebi açabilirsiniz.</p>
                        </div>
                        <div class="p-4 rounded-2xl bg-emerald-50/60 border border-emerald-100">
                            <div class="text-xs font-extrabold text-emerald-700 mb-1">2. Tek Tıkla Talep Oluştur</div>
                            <p class="text-xs text-slate-600 leading-relaxed">Sipariş Detayı ekranından "İade Talebi Oluştur" butonuna tıklayıp gerekçenizi seçerek doğrudan mağazaya iletin.</p>
                        </div>
                        <div class="p-4 rounded-2xl bg-emerald-50/60 border border-emerald-100">
                            <div class="text-xs font-extrabold text-emerald-700 mb-1">3. Onay ve Kart İadesi</div>
                            <p class="text-xs text-slate-600 leading-relaxed">Satıcı onayladığında bildirim alırsınız; tutar bankanıza bağlı olarak 3–7 iş günü içinde ödeme kartınıza iade edilir.</p>
                        </div>
                    </div>
                    <div class="flex flex-wrap items-center gap-3">
                        <a href="{{ auth()->check() ? route('orders.index') : route('login') }}" class="inline-flex items-center gap-2 bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-bold px-5 py-2.5 rounded-xl transition-colors">
                            <i class="fa-solid fa-rotate-left"></i> İade İçin Siparişlerime Git
                        </a>
                        <a href="{{ route('distance-sales') }}" class="inline-flex items-center gap-2 bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-bold px-4 py-2.5 rounded-xl transition-colors">
                            <i class="fa-solid fa-file-contract"></i> Mesafeli Satış Sözleşmesi
                        </a>
                    </div>
                </div>

                <!-- 3. Güvenli Ödeme & Taksit Kartı -->
                <div x-show="activeCard === 'odeme'" class="bg-white rounded-3xl border border-amber-200 shadow-md p-6 sm:p-7">
                    <div class="flex items-start justify-between gap-4 mb-5">
                        <div class="flex items-center gap-3">
                            <div class="w-11 h-11 rounded-2xl bg-amber-500 text-white flex items-center justify-center text-lg">
                                <i class="fa-solid fa-credit-card"></i>
                            </div>
                            <div>
                                <h3 class="text-lg font-extrabold text-slate-900">Güvenli Ödeme & Taksit Seçenekleri</h3>
                                <p class="text-xs text-slate-500">iyzico 256-Bit SSL, 3D Secure ve anlaşmalı banka kartları</p>
                            </div>
                        </div>
                        <button type="button" @click="activeCard = null" class="text-slate-400 hover:text-slate-600 p-1.5 rounded-lg hover:bg-slate-100">
                            <i class="fa-solid fa-xmark"></i>
                        </button>
                    </div>
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-5">
                        <div class="p-4 rounded-2xl bg-amber-50/70 border border-amber-100">
                            <div class="text-xs font-extrabold text-amber-800 mb-1">1. 3D Secure & SSL Koruması</div>
                            <p class="text-xs text-slate-600 leading-relaxed">Tüm kart ödemeleri SMS doğrulamalı 3D Secure ve 256-Bit SSL korumasıyla işlenir; kart bilgileriniz saklanmaz.</p>
                        </div>
                        <div class="p-4 rounded-2xl bg-amber-50/70 border border-amber-100">
                            <div class="text-xs font-extrabold text-amber-800 mb-1">2. 6 Kart Ailesinde 12 Taksit</div>
                            <p class="text-xs text-slate-600 leading-relaxed">Bonus, Maximum, World, Axess, CardFinans ve Paraf kartlarında 2, 3, 6, 9 ve 12 taksit seçeneklerini ürün sayfasından inceleyin.</p>
                        </div>
                        <div class="p-4 rounded-2xl bg-amber-50/70 border border-amber-100">
                            <div class="text-xs font-extrabold text-amber-800 mb-1">3. Kupon & Mükerrer İşlem Koruması</div>
                            <p class="text-xs text-slate-600 leading-relaxed">Sepette indirim kuponu uygulayabilir, idempotency koruması sayesinde çift çekim riski olmadan güvenle ödeme yapabilirsiniz.</p>
                        </div>
                    </div>
                    <div class="flex flex-wrap items-center gap-3">
                        <a href="{{ route('privacy') }}" class="inline-flex items-center gap-2 bg-amber-500 hover:bg-amber-600 text-white text-xs font-bold px-5 py-2.5 rounded-xl transition-colors">
                            <i class="fa-solid fa-shield-halved"></i> Gizlilik & Güvenlik Politikası
                        </a>
                        <a href="{{ route('home') }}" class="inline-flex items-center gap-2 bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-bold px-4 py-2.5 rounded-xl transition-colors">
                            <i class="fa-solid fa-bag-shopping"></i> Ürünleri Keşfet
                        </a>
                    </div>
                </div>

                <!-- 4. AlSepete'de Satıcı Ol Kartı -->
                <div x-show="activeCard === 'satici'" class="bg-white rounded-3xl border border-violet-200 shadow-md p-6 sm:p-7">
                    <div class="flex items-start justify-between gap-4 mb-5">
                        <div class="flex items-center gap-3">
                            <div class="w-11 h-11 rounded-2xl bg-violet-600 text-white flex items-center justify-center text-lg">
                                <i class="fa-solid fa-store"></i>
                            </div>
                            <div>
                                <h3 class="text-lg font-extrabold text-slate-900">AlSepete'de Mağaza Açma Rehberi</h3>
                                <p class="text-xs text-slate-500">Başvurudan ilk satışa kadar 3 kolay adım</p>
                            </div>
                        </div>
                        <button type="button" @click="activeCard = null" class="text-slate-400 hover:text-slate-600 p-1.5 rounded-lg hover:bg-slate-100">
                            <i class="fa-solid fa-xmark"></i>
                        </button>
                    </div>
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-5">
                        <div class="p-4 rounded-2xl bg-violet-50/60 border border-violet-100">
                            <div class="text-xs font-extrabold text-violet-700 mb-1">1. Hızlı Online Başvuru</div>
                            <p class="text-xs text-slate-600 leading-relaxed">Mağaza Adı, Vergi Kimlik Numarası ve IBAN bilgilerinizi girerek 1 dakikada satıcı başvurunuzu tamamlayın.</p>
                        </div>
                        <div class="p-4 rounded-2xl bg-violet-50/60 border border-violet-100">
                            <div class="text-xs font-extrabold text-violet-700 mb-1">2. Onay & Mağaza Vitrini</div>
                            <p class="text-xs text-slate-600 leading-relaxed">Yönetici onayı sonrası size özel mağaza vitrininiz (/magaza/...) ve Satıcı Paneliniz anında aktif olur.</p>
                        </div>
                        <div class="p-4 rounded-2xl bg-violet-50/60 border border-violet-100">
                            <div class="text-xs font-extrabold text-violet-700 mb-1">3. Canlı Sipariş & Hakediş Takibi</div>
                            <p class="text-xs text-slate-600 leading-relaxed">Gelen siparişler canlı bildirimle düşer; komisyon, net hakediş raporları, PDF fatura ve Excel/CSV çıktılar tek paneldedir.</p>
                        </div>
                    </div>
                    <div class="flex flex-wrap items-center gap-3">
                        <a href="{{ route('seller.apply') }}" class="inline-flex items-center gap-2 bg-violet-600 hover:bg-violet-700 text-white text-xs font-bold px-5 py-2.5 rounded-xl transition-colors">
                            <i class="fa-solid fa-store"></i> Satıcı Başvurusuna Git
                        </a>
                        <a href="{{ route('about') }}" class="inline-flex items-center gap-2 bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-bold px-4 py-2.5 rounded-xl transition-colors">
                            <i class="fa-solid fa-circle-info"></i> AlSepete Hakkında
                        </a>
                    </div>
                </div>
            </div>
        </section>

        <!-- Sıkça Sorulan Sorular -->
        <section id="sss" class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 mt-12">
            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-6">
                <div>
                    <h2 class="text-2xl font-extrabold text-slate-900">Sıkça Sorulan Sorular</h2>
                    <p class="text-xs text-slate-500 mt-1">Konuya göre filtreleyin veya yukarıdaki arama kutusunu kullanın.</p>
                </div>

                <!-- Kategori Sekmeleri -->
                <div class="flex flex-wrap gap-2">
                    <button type="button" @click="activeCategory = 'all'"
                            :class="activeCategory === 'all' ? 'bg-indigo-600 text-white shadow-sm' : 'bg-white text-slate-600 border border-slate-200 hover:bg-slate-50'"
                            class="px-3.5 py-1.5 rounded-xl text-xs font-semibold transition-all">Tümü</button>
                    <button type="button" @click="activeCategory = 'kargo'"
                            :class="activeCategory === 'kargo' ? 'bg-indigo-600 text-white shadow-sm' : 'bg-white text-slate-600 border border-slate-200 hover:bg-slate-50'"
                            class="px-3.5 py-1.5 rounded-xl text-xs font-semibold transition-all">Sipariş & Kargo</button>
                    <button type="button" @click="activeCategory = 'odeme'"
                            :class="activeCategory === 'odeme' ? 'bg-indigo-600 text-white shadow-sm' : 'bg-white text-slate-600 border border-slate-200 hover:bg-slate-50'"
                            class="px-3.5 py-1.5 rounded-xl text-xs font-semibold transition-all">Ödeme & Taksit</button>
                    <button type="button" @click="activeCategory = 'iade'"
                            :class="activeCategory === 'iade' ? 'bg-indigo-600 text-white shadow-sm' : 'bg-white text-slate-600 border border-slate-200 hover:bg-slate-50'"
                            class="px-3.5 py-1.5 rounded-xl text-xs font-semibold transition-all">İade & İptal</button>
                    <button type="button" @click="activeCategory = 'satici'"
                            :class="activeCategory === 'satici' ? 'bg-indigo-600 text-white shadow-sm' : 'bg-white text-slate-600 border border-slate-200 hover:bg-slate-50'"
                            class="px-3.5 py-1.5 rounded-xl text-xs font-semibold transition-all">Satıcılar</button>
                    <button type="button" @click="activeCategory = 'hesap'"
                            :class="activeCategory === 'hesap' ? 'bg-indigo-600 text-white shadow-sm' : 'bg-white text-slate-600 border border-slate-200 hover:bg-slate-50'"
                            class="px-3.5 py-1.5 rounded-xl text-xs font-semibold transition-all">Hesap</button>
                </div>
            </div>

            <!-- Accordion Liste -->
            <div class="space-y-3">
                <template x-for="faq in filteredFaqs" :key="faq.id">
                    <div class="bg-white rounded-2xl border border-slate-200/80 overflow-hidden shadow-sm transition-all"
                         :class="{ 'ring-2 ring-indigo-500/20 border-indigo-200': openFaq === faq.id }">
                        <button type="button"
                                @click="openFaq = (openFaq === faq.id ? null : faq.id)"
                                class="w-full px-5 py-4 text-left flex items-center justify-between gap-4 hover:bg-slate-50/70 transition-colors">
                            <div class="flex items-center gap-3">
                                <span class="hidden sm:inline-block text-[10px] font-bold uppercase tracking-wider px-2.5 py-1 rounded-lg bg-indigo-50 text-indigo-600 shrink-0"
                                      x-text="faq.categoryLabel"></span>
                                <span class="font-bold text-slate-800 text-sm" x-text="faq.question"></span>
                            </div>
                            <i class="fa-solid fa-chevron-down text-xs text-slate-400 transition-transform duration-200 shrink-0"
                               :class="{ 'rotate-180 text-indigo-600': openFaq === faq.id }"></i>
                        </button>
                        <div x-show="openFaq === faq.id" x-transition x-cloak
                             class="px-5 pb-5 pt-1 text-sm text-slate-600 leading-relaxed border-t border-slate-100">
                            <p x-text="faq.answer"></p>
                        </div>
                    </div>
                </template>

                <div x-show="filteredFaqs.length === 0" x-cloak
                     class="bg-white rounded-2xl border border-slate-200 p-10 text-center">
                    <i class="fa-solid fa-magnifying-glass text-2xl text-slate-300 mb-3"></i>
                    <p class="font-bold text-slate-700 text-sm">Aramanızla eşleşen bir soru bulunamadı.</p>
                    <p class="text-xs text-slate-500 mt-1">Farklı bir anahtar kelime deneyebilir veya sağ alttaki AI Asistan'a sorabilirsiniz.</p>
                </div>
            </div>
        </section>

        <!-- İletişim & Destek Kanalları -->
        <section id="iletisim" class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 mt-14">
            <div class="bg-white rounded-3xl border border-slate-200 p-6 sm:p-8 shadow-sm">
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6 items-center">
                    <div class="md:col-span-2 space-y-2">
                        <span class="inline-flex items-center gap-1.5 text-xs font-bold text-indigo-600 bg-indigo-50 px-3 py-1 rounded-full">
                            <i class="fa-solid fa-headset"></i> 7/24 Destek & İletişim
                        </span>
                        <h3 class="text-xl font-extrabold text-slate-900">Aradığınız yanıtı bulamadınız mı?</h3>
                        <p class="text-sm text-slate-500 leading-relaxed">
                            Müşteri destek ekibimize e-posta veya telefon üzerinden ulaşabilir, ya da sağ alt köşedeki <strong>AlSepete AI Asistanı</strong> ile anında canlı yardım alabilirsiniz.
                        </p>
                        <div class="flex flex-wrap gap-4 pt-2 text-xs font-semibold text-slate-700">
                            <span class="inline-flex items-center gap-2 bg-slate-50 border border-slate-200 px-3.5 py-2 rounded-xl">
                                <i class="fa-solid fa-envelope text-indigo-600"></i> destek@alsepete.com
                            </span>
                            <span class="inline-flex items-center gap-2 bg-slate-50 border border-slate-200 px-3.5 py-2 rounded-xl">
                                <i class="fa-solid fa-phone text-indigo-600"></i> 0850 000 00 00
                            </span>
                            <span class="inline-flex items-center gap-2 bg-slate-50 border border-slate-200 px-3.5 py-2 rounded-xl">
                                <i class="fa-solid fa-clock text-indigo-600"></i> Hafta içi 09:00 – 18:00
                            </span>
                        </div>
                    </div>

                    <div class="bg-gradient-to-br from-indigo-50 to-violet-50 border border-indigo-100 rounded-2xl p-5 text-center space-y-3">
                        <div class="w-12 h-12 mx-auto rounded-2xl bg-indigo-600 text-white flex items-center justify-center text-lg shadow-sm">
                            <i class="fa-solid fa-robot"></i>
                        </div>
                        <div class="text-sm font-bold text-slate-900">Anlık AI Yardım</div>
                        <p class="text-xs text-slate-600">Ürün önerisi, kargo ve iade sorularınız için sağ alttaki AI Asistan hep açık.</p>
                        <a href="{{ route('home') }}" class="inline-flex items-center justify-center gap-2 w-full bg-indigo-600 hover:bg-indigo-700 text-white text-xs font-bold px-4 py-2.5 rounded-xl transition-colors">
                            <i class="fa-solid fa-bag-shopping"></i> Alışverişe Dön
                        </a>
                    </div>
                </div>
            </div>
        </section>
    </div>
</x-app-layout>
