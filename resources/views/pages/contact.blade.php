<x-app-layout>
    <div class="pb-16" x-data="{ sent: false, name: '', email: '', subject: 'Genel Bilgi', message: '' }">
        <!-- Hero -->
        <section class="bg-gradient-to-br from-indigo-600 via-violet-600 to-purple-700 text-white py-14">
            <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
                <span class="inline-flex items-center gap-2 bg-white/15 border border-white/20 text-xs font-semibold px-3.5 py-1.5 rounded-full mb-4">
                    <i class="fa-solid fa-briefcase"></i> Kariyer & İletişim
                </span>
                <h1 class="text-3xl sm:text-4xl font-extrabold tracking-tight mb-3">Ekibimize Katılın veya Bize Ulaşın</h1>
                <p class="text-indigo-100 text-sm sm:text-base max-w-2xl mx-auto">
                    Sorularınız, iş birlikleri ve açık kariyer fırsatları için AlSepete ekibiyle doğrudan iletişime geçebilirsiniz.
                </p>
            </div>
        </section>

        <section class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 mt-10 grid grid-cols-1 lg:grid-cols-3 gap-6">
            <!-- İletişim Bilgileri & Kariyer -->
            <div class="space-y-5">
                <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-sm space-y-4">
                    <h2 class="text-base font-extrabold text-slate-900">İletişim Bilgileri</h2>
                    <div class="space-y-3 text-xs text-slate-600">
                        <div class="flex items-start gap-3">
                            <i class="fa-solid fa-location-dot text-indigo-600 mt-0.5"></i>
                            <span>Maslak Mah. Büyükdere Cad. No: 120, Sarıyer / İstanbul</span>
                        </div>
                        <div class="flex items-center gap-3">
                            <i class="fa-solid fa-envelope text-indigo-600"></i>
                            <span>destek@alsepete.com</span>
                        </div>
                        <div class="flex items-center gap-3">
                            <i class="fa-solid fa-phone text-indigo-600"></i>
                            <span>0850 000 00 00 (Hafta içi 09:00 – 18:00)</span>
                        </div>
                    </div>
                </div>

                <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-sm space-y-3">
                    <h2 class="text-base font-extrabold text-slate-900">Açık Pozisyonlar</h2>
                    <div class="space-y-2.5 text-xs">
                        <div class="p-3 rounded-xl bg-slate-50 border border-slate-100">
                            <div class="font-bold text-slate-800">Backend Developer (Laravel)</div>
                            <div class="text-slate-500 mt-0.5">Hibrit • İstanbul / Uzaktan</div>
                        </div>
                        <div class="p-3 rounded-xl bg-slate-50 border border-slate-100">
                            <div class="font-bold text-slate-800">Kategori & Satıcı Operasyon Uzmanı</div>
                            <div class="text-slate-500 mt-0.5">Tam Zamanlı • İstanbul</div>
                        </div>
                        <div class="p-3 rounded-xl bg-slate-50 border border-slate-100">
                            <div class="font-bold text-slate-800">Müşteri Deneyimi Temsilcisi</div>
                            <div class="text-slate-500 mt-0.5">Uzaktan • Türkiye Geneli</div>
                        </div>
                    </div>
                    <p class="text-[11px] text-slate-500">Başvurular için: <strong class="text-indigo-600">kariyer@alsepete.com</strong></p>
                </div>
            </div>

            <!-- İletişim Formu -->
            <div class="lg:col-span-2 bg-white rounded-2xl border border-slate-200 p-6 sm:p-8 shadow-sm">
                <h2 class="text-lg font-extrabold text-slate-900 mb-1">Bize Mesaj Gönderin</h2>
                <p class="text-xs text-slate-500 mb-6">Mesajınız en geç 1 iş günü içinde destek ekibimiz tarafından yanıtlanır.</p>

                <div x-show="sent" x-cloak class="mb-6 p-4 rounded-2xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-sm flex items-center gap-3">
                    <i class="fa-solid fa-circle-check text-emerald-600 text-lg"></i>
                    <div>
                        <div class="font-bold">Mesajınız başarıyla alındı!</div>
                        <div class="text-xs text-emerald-700 mt-0.5">Ekibimiz en kısa sürede e-posta adresinize dönüş yapacaktır.</div>
                    </div>
                </div>

                <form @submit.prevent="if (name && email && message) { sent = true; name = ''; email = ''; message = ''; }" class="space-y-4">
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-bold text-slate-700 mb-1.5">Adınız Soyadınız</label>
                            <input type="text" x-model="name" required placeholder="Örn: Ahmet Yılmaz"
                                   class="w-full rounded-xl border-slate-200 text-sm focus:border-indigo-500 focus:ring-indigo-500">
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-slate-700 mb-1.5">E-Posta Adresiniz</label>
                            <input type="email" x-model="email" required placeholder="ornek@eposta.com"
                                   class="w-full rounded-xl border-slate-200 text-sm focus:border-indigo-500 focus:ring-indigo-500">
                        </div>
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1.5">Konu</label>
                        <select x-model="subject" class="w-full rounded-xl border-slate-200 text-sm focus:border-indigo-500 focus:ring-indigo-500">
                            <option>Genel Bilgi</option>
                            <option>Sipariş & Kargo Desteği</option>
                            <option>Satıcı İş Birliği</option>
                            <option>Kariyer / İş Başvurusu</option>
                        </select>
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1.5">Mesajınız</label>
                        <textarea rows="4" x-model="message" required placeholder="Size nasıl yardımcı olabiliriz?"
                                  class="w-full rounded-xl border-slate-200 text-sm focus:border-indigo-500 focus:ring-indigo-500"></textarea>
                    </div>

                    <button type="submit" class="inline-flex items-center gap-2 bg-indigo-600 hover:bg-indigo-700 text-white text-xs font-bold px-6 py-3 rounded-xl transition-colors shadow-sm">
                        <i class="fa-solid fa-paper-plane"></i> Mesajı Gönder
                    </button>
                </form>
            </div>
        </section>
    </div>
</x-app-layout>
