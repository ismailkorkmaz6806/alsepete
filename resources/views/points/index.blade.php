<x-app-layout>
    <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 py-10 space-y-8">
        <!-- Cüzdan Özet Kartı -->
        <div class="bg-gradient-to-br from-amber-500 via-orange-500 to-rose-500 rounded-3xl p-6 sm:p-8 text-white shadow-xl shadow-amber-500/20 relative overflow-hidden">
            <div class="absolute -right-12 -top-12 w-48 h-48 rounded-full bg-white/10 blur-2xl"></div>
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-6 relative z-10">
                <div class="space-y-2">
                    <span class="inline-flex items-center gap-1.5 bg-white/20 backdrop-blur-xs text-xs font-bold px-3 py-1 rounded-full">
                        <i class="fa-solid fa-coins"></i> AlSepete Puan Cüzdanı
                    </span>
                    <div class="text-4xl sm:text-5xl font-black tracking-tight">
                        {{ number_format((float) $user->loyalty_points, 2, ',', '.') }} <span class="text-2xl font-bold">TL</span>
                    </div>
                    <p class="text-xs sm:text-sm text-amber-50 max-w-md">
                        Her alışverişinizin <strong>%2'si</strong> anında AlSepete Puan olarak cüzdanınıza eklenir. Ödeme ekranında tek tıkla nakit indirim olarak harcayabilirsiniz.
                    </p>
                </div>

                <div class="grid grid-cols-2 gap-3 sm:min-w-[260px]">
                    <div class="bg-white/15 backdrop-blur-xs rounded-2xl p-4 border border-white/20">
                        <div class="text-[11px] text-amber-100 font-semibold">Toplam Kazanılan</div>
                        <div class="text-lg font-black mt-1">+{{ number_format($totalEarned, 2, ',', '.') }} TL</div>
                    </div>
                    <div class="bg-white/15 backdrop-blur-xs rounded-2xl p-4 border border-white/20">
                        <div class="text-[11px] text-amber-100 font-semibold">Toplam Harcanan</div>
                        <div class="text-lg font-black mt-1">-{{ number_format($totalSpent, 2, ',', '.') }} TL</div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Puan Hareketleri -->
        <div class="bg-white rounded-3xl border border-slate-200 shadow-xs overflow-hidden">
            <div class="px-6 py-4 border-b border-slate-100 flex items-center justify-between">
                <div>
                    <h2 class="text-base font-black text-slate-900">Puan Hareketlerim</h2>
                    <p class="text-xs text-slate-500">Kazandığınız ve siparişlerde kullandığınız tüm AlSepete Puan geçmişi</p>
                </div>
                <a href="{{ route('home') }}" class="text-xs font-bold text-indigo-600 hover:text-indigo-700">
                    Alışverişe Başla <i class="fa-solid fa-arrow-right text-[10px] ml-1"></i>
                </a>
            </div>

            @if($transactions->isEmpty())
                <div class="p-12 text-center">
                    <div class="w-12 h-12 rounded-2xl bg-amber-50 text-amber-500 flex items-center justify-center mx-auto mb-3 text-xl">
                        <i class="fa-solid fa-coins"></i>
                    </div>
                    <h3 class="text-sm font-bold text-slate-800">Henüz puan hareketiniz bulunmuyor</h3>
                    <p class="text-xs text-slate-500 mt-1">İlk siparişinizi tamamladığınızda tutarın %2'si otomatik olarak cüzdanınıza aktarılır.</p>
                </div>
            @else
                <div class="divide-y divide-slate-100">
                    @foreach($transactions as $tx)
                        <div class="px-6 py-4 flex items-center justify-between gap-4 hover:bg-slate-50/70 transition-colors">
                            <div class="flex items-center gap-3.5">
                                <div class="w-10 h-10 rounded-xl flex items-center justify-center shrink-0 {{ $tx->type === 'earned' ? 'bg-emerald-50 text-emerald-600' : 'bg-rose-50 text-rose-600' }}">
                                    <i class="fa-solid {{ $tx->type === 'earned' ? 'fa-arrow-trend-up' : 'fa-bag-shopping' }}"></i>
                                </div>
                                <div>
                                    <div class="text-xs font-bold text-slate-800">{{ $tx->description }}</div>
                                    <div class="text-[11px] text-slate-400 mt-0.5">
                                        {{ $tx->created_at->format('d.m.Y H:i') }}
                                        @if($tx->order)
                                            • <a href="{{ route('orders.show', $tx->order->order_number) }}" class="text-indigo-600 hover:underline">{{ $tx->order->order_number }}</a>
                                        @endif
                                    </div>
                                </div>
                            </div>
                            <span class="text-sm font-black shrink-0 {{ $tx->type === 'earned' ? 'text-emerald-600' : 'text-rose-600' }}">
                                {{ $tx->type === 'earned' ? '+' : '-' }}{{ number_format((float) $tx->amount, 2, ',', '.') }} TL
                            </span>
                        </div>
                    @endforeach
                </div>

                <div class="px-6 py-4 border-t border-slate-100">
                    {{ $transactions->links() }}
                </div>
            @endif
        </div>
    </div>
</x-app-layout>
