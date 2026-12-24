<x-app-layout>
    <div class="pb-16">
        <!-- Hero -->
        <section class="bg-gradient-to-br from-indigo-600 via-violet-600 to-purple-700 text-white py-14">
            <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
                <span class="inline-flex items-center gap-2 bg-white/15 border border-white/20 text-xs font-semibold px-3.5 py-1.5 rounded-full mb-4">
                    <i class="fa-solid fa-basket-shopping"></i> Kurumsal
                </span>
                <h1 class="text-3xl sm:text-4xl font-extrabold tracking-tight mb-3">AlSepete Hakkında</h1>
                <p class="text-indigo-100 text-sm sm:text-base max-w-2xl mx-auto">
                    Onaylı mağazaları, şeffaf fiyatlandırmayı ve yüksek hızlı çok satıcılı alışveriş deneyimini tek çatı altında buluşturan modern pazaryeri.
                </p>
            </div>
        </section>

        <!-- Öne Çıkan Değerler -->
        <section class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 -mt-7">
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                <div class="bg-white rounded-2xl p-6 border border-slate-200 shadow-sm text-center">
                    <div class="w-11 h-11 mx-auto rounded-xl bg-indigo-50 text-indigo-600 flex items-center justify-center mb-3 text-lg">
                        <i class="fa-solid fa-store"></i>
                    </div>
                    <div class="text-xl font-extrabold text-slate-900">Onaylı Mağazalar</div>
                    <p class="text-xs text-slate-500 mt-1">Vergi ve kimlik doğrulamasından geçmiş güvenilir satıcı ağı.</p>
                </div>
                <div class="bg-white rounded-2xl p-6 border border-slate-200 shadow-sm text-center">
                    <div class="w-11 h-11 mx-auto rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center mb-3 text-lg">
                        <i class="fa-solid fa-shield-halved"></i>
                    </div>
                    <div class="text-xl font-extrabold text-slate-900">256-Bit SSL & 3D Secure</div>
                    <p class="text-xs text-slate-500 mt-1">iyzico güvenli ödeme altyapısı ile korunan tüm işlemler.</p>
                </div>
                <div class="bg-white rounded-2xl p-6 border border-slate-200 shadow-sm text-center">
                    <div class="w-11 h-11 mx-auto rounded-xl bg-violet-50 text-violet-600 flex items-center justify-center mb-3 text-lg">
                        <i class="fa-solid fa-truck-fast"></i>
                    </div>
                    <div class="text-xl font-extrabold text-slate-900">Çoklu Satıcı Kargo</div>
                    <p class="text-xs text-slate-500 mt-1">Tek sepette birden fazla mağaza, satıcı başına anlık kargo takibi.</p>
                </div>
            </div>
        </section>

        <!-- Hikayemiz & Misyon -->
        <section class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 mt-10 space-y-6">
            <div class="bg-white rounded-3xl border border-slate-200 p-6 sm:p-8 shadow-sm space-y-4">
                <h2 class="text-xl font-extrabold text-slate-900">Vizyonumuz & İş Modelimiz</h2>
                <p class="text-sm text-slate-600 leading-relaxed">
                    <strong>AlSepete</strong>, müşterilerin Elektronik, Moda & Giyim, Ev & Yaşam, Spor & Outdoor ve Kozmetik gibi pek çok kategoride binlerce ürüne tek sepette ulaşabilmesi; satıcıların ise kendi mağaza vitrinlerini kolayca yönetebilmesi için geliştirilmiş çok satıcılı bir e-ticaret ekosistemidir.
                </p>
                <p class="text-sm text-slate-600 leading-relaxed">
                    Platformumuzda verilen her sipariş atomik işlem güvencesiyle satıcı bazında alt siparişlere ayrılır. Bu sayede her mağaza kendi kargo sürecini bağımsız yönetirken müşterilerimiz tek ekrandan tüm kargo takiplerini, PDF faturalarını ve 14 günlük yasal iade haklarını şeffaf biçimde yönetebilir.
                </p>
                <div class="pt-2 flex flex-wrap gap-3">
                    <a href="{{ route('seller.apply') }}" class="inline-flex items-center gap-2 bg-indigo-600 hover:bg-indigo-700 text-white text-xs font-bold px-5 py-2.5 rounded-xl transition-colors">
                        <i class="fa-solid fa-store"></i> AlSepete'de Satıcı Ol
                    </a>
                    <a href="{{ route('contact') }}" class="inline-flex items-center gap-2 bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-bold px-5 py-2.5 rounded-xl transition-colors">
                        <i class="fa-solid fa-envelope"></i> Bizimle İletişime Geç
                    </a>
                </div>
            </div>
        </section>
    </div>
</x-app-layout>
