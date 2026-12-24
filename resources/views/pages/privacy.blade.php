<x-app-layout>
    <div class="pb-16">
        <section class="bg-gradient-to-br from-indigo-600 via-violet-600 to-purple-700 text-white py-12">
            <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
                <span class="inline-flex items-center gap-2 bg-white/15 border border-white/20 text-xs font-semibold px-3.5 py-1.5 rounded-full mb-3">
                    <i class="fa-solid fa-shield-halved"></i> KVKK & Güvenlik
                </span>
                <h1 class="text-3xl font-extrabold tracking-tight mb-2">Gizlilik & Güvenlik Politikası</h1>
                <p class="text-indigo-100 text-xs sm:text-sm">Son güncelleme: {{ date('d.m.Y') }}</p>
            </div>
        </section>

        <section class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 mt-10">
            <div class="bg-white rounded-3xl border border-slate-200 p-6 sm:p-9 shadow-sm space-y-6 text-sm text-slate-600 leading-relaxed">
                <div>
                    <h2 class="text-base font-extrabold text-slate-900 mb-2">1. Kişisel Verilerin Korunması (KVKK)</h2>
                    <p>
                        AlSepete olarak 6698 sayılı Kişisel Verilerin Korunması Kanunu (KVKK) kapsamında ad, soyad, e-posta, telefon ve teslimat adresi bilgilerinizi yalnızca siparişlerin oluşturulması, kargo süreçlerinin yürütülmesi ve yasal yükümlülüklerin yerine getirilmesi amacıyla işleriz.
                    </p>
                </div>

                <div>
                    <h2 class="text-base font-extrabold text-slate-900 mb-2">2. Ödeme ve Kart Güvenliği</h2>
                    <p>
                        Tüm ödeme işlemleri 256-Bit SSL şifreleme ve iyzico güvenli ödeme altyapısı üzerinden 3D Secure doğrulaması ile gerçekleştirilir. Kredi/banka kartı bilgileriniz AlSepete sunucularında kesinlikle saklanmaz.
                    </p>
                </div>

                <div>
                    <h2 class="text-base font-extrabold text-slate-900 mb-2">3. Hesap Güvenliği ve Erişim Kontrolü</h2>
                    <p>
                        Kullanıcı şifreleri tek yönlü modern kriptografik özetleme (Bcrypt/Argon2) ile saklanır. Çok satıcılı yapımızda her müşteri yalnızca kendi sipariş ve adreslerine, her satıcı yalnızca kendi mağaza ürün ve alt siparişlerine erişebilir.
                    </p>
                </div>

                <div>
                    <h2 class="text-base font-extrabold text-slate-900 mb-2">4. Çerez (Cookie) Kullanımı</h2>
                    <p>
                        Oturum güvenliği, misafir sepetinin korunması, dil tercihi (TR/EN) ve site performansının iyileştirilmesi amacıyla zorunlu ve işlevsel çerezler kullanılır.
                    </p>
                </div>

                <div>
                    <h2 class="text-base font-extrabold text-slate-900 mb-2">5. Kullanıcı Hakları & Başvuru</h2>
                    <p>
                        KVKK'nın 11. maddesi uyarınca verilerinizin silinmesi, düzeltilmesi veya bilgi talebi için <strong class="text-indigo-600">destek@alsepete.com</strong> adresinden bizimle iletişime geçebilirsiniz.
                    </p>
                </div>
            </div>
        </section>
    </div>
</x-app-layout>
