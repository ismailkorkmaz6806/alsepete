<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
            <div>
                <div class="flex items-center gap-2 mb-1">
                    <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full text-xs font-bold bg-emerald-100 text-emerald-800">
                        <i class="fa-solid fa-chart-line"></i> {{ __('Finans & Hakediş Raporları') }}
                    </span>
                    <span class="text-xs text-slate-400">|</span>
                    <span class="text-xs text-slate-500 font-medium">{{ $seller->store_name }}</span>
                </div>
                <h2 class="font-black text-2xl text-slate-900 leading-tight">
                    {{ __('Hakediş ve Komisyon Raporları') }}
                </h2>
            </div>

            <div class="flex items-center gap-2">
                <a href="{{ route('seller.orders.export', ['from' => request('from'), 'to' => request('to')]) }}" class="inline-flex items-center gap-2 px-4 py-2 bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-black rounded-xl shadow-sm transition-colors">
                    <i class="fa-solid fa-file-csv"></i> {{ __('Siparişleri Excel/CSV İndir') }}
                </a>
                <a href="{{ route('seller.dashboard') }}" class="inline-flex items-center gap-1.5 px-3 py-2 bg-white border border-slate-200 text-slate-700 hover:text-indigo-600 text-xs font-bold rounded-xl shadow-xs transition-colors">
                    <i class="fa-solid fa-arrow-left"></i> {{ __('Satıcı Paneli') }}
                </a>
            </div>
        </div>
    </x-slot>

    <div class="py-8 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">

        <!-- Tarih Aralığı Filtresi -->
        <div class="bg-white p-4 rounded-3xl border border-slate-200/80 shadow-xs">
            <form action="{{ route('seller.reports.index') }}" method="GET" class="flex flex-wrap items-end gap-3 text-xs">
                <div>
                    <label class="block text-[11px] font-bold text-slate-500 mb-1">{{ __('Başlangıç Tarihi') }}</label>
                    <input type="date" name="from" value="{{ request('from') }}" class="rounded-xl border-slate-200 bg-slate-50 text-xs focus:border-indigo-500 focus:ring-1 focus:ring-indigo-500">
                </div>
                <div>
                    <label class="block text-[11px] font-bold text-slate-500 mb-1">{{ __('Bitiş Tarihi') }}</label>
                    <input type="date" name="to" value="{{ request('to') }}" class="rounded-xl border-slate-200 bg-slate-50 text-xs focus:border-indigo-500 focus:ring-1 focus:ring-indigo-500">
                </div>
                <button type="submit" class="px-4 py-2.5 bg-indigo-600 hover:bg-indigo-700 text-white font-bold rounded-xl transition-colors">
                    <i class="fa-solid fa-filter mr-1"></i> {{ __('Raporu Filtrele') }}
                </button>
                @if(request('from') || request('to'))
                    <a href="{{ route('seller.reports.index') }}" class="px-3.5 py-2.5 bg-slate-100 hover:bg-slate-200 text-slate-600 font-bold rounded-xl transition-colors">
                        {{ __('Temizle') }}
                    </a>
                @endif
            </form>
        </div>

        <!-- 4 Finansal KPI Kartı -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
            <div class="bg-white border border-slate-200 rounded-2xl p-5 shadow-xs">
                <div class="flex items-center justify-between text-slate-500 text-xs font-semibold mb-2">
                    <span>{{ __('Brüt Satış Cirosu') }}</span>
                    <div class="w-8 h-8 rounded-lg bg-indigo-50 text-indigo-600 flex items-center justify-center">
                        <i class="fa-solid fa-turkish-lira-sign text-xs"></i>
                    </div>
                </div>
                <div class="text-2xl font-black text-slate-900">{{ number_format($report['gross_sales'], 2, ',', '.') }} TL</div>
                <span class="text-[11px] text-slate-400 mt-1 block">{{ $report['active_order_count'] }} aktif alt sipariş</span>
            </div>

            <div class="bg-white border border-slate-200 rounded-2xl p-5 shadow-xs">
                <div class="flex items-center justify-between text-slate-500 text-xs font-semibold mb-2">
                    <span>{{ __('Platform Komisyon Kesintisi') }}</span>
                    <div class="w-8 h-8 rounded-lg bg-rose-50 text-rose-600 flex items-center justify-center">
                        <i class="fa-solid fa-percent text-xs"></i>
                    </div>
                </div>
                <div class="text-2xl font-black text-rose-600">-{{ number_format($report['total_commission'], 2, ',', '.') }} TL</div>
                <span class="text-[11px] text-slate-400 mt-1 block">{{ __('Kategori bazlı hesaplanan kesinti') }}</span>
            </div>

            <div class="bg-white border border-slate-200 rounded-2xl p-5 shadow-xs">
                <div class="flex items-center justify-between text-slate-500 text-xs font-semibold mb-2">
                    <span>{{ __('Toplam Net Hakediş') }}</span>
                    <div class="w-8 h-8 rounded-lg bg-emerald-50 text-emerald-600 flex items-center justify-center">
                        <i class="fa-solid fa-wallet text-xs"></i>
                    </div>
                </div>
                <div class="text-2xl font-black text-emerald-600">{{ number_format($report['net_earnings'], 2, ',', '.') }} TL</div>
                <span class="text-[11px] text-emerald-600 font-semibold mt-1 block">Teslim Edilen: {{ number_format($report['delivered_net'], 2, ',', '.') }} TL</span>
            </div>

            <div class="bg-white border border-slate-200 rounded-2xl p-5 shadow-xs">
                <div class="flex items-center justify-between text-slate-500 text-xs font-semibold mb-2">
                    <span>{{ __('Bekleyen Hakediş') }}</span>
                    <div class="w-8 h-8 rounded-lg bg-amber-50 text-amber-600 flex items-center justify-center">
                        <i class="fa-solid fa-clock text-xs"></i>
                    </div>
                </div>
                <div class="text-2xl font-black text-amber-600">{{ number_format($report['pending_net'], 2, ',', '.') }} TL</div>
                <span class="text-[11px] text-slate-400 mt-1 block">İptal / İade: {{ $report['cancelled_or_returned_count'] }} sipariş</span>
            </div>
        </div>

        <!-- Kategori Bazlı Komisyon Dağılımı -->
        <div class="bg-white rounded-3xl border border-slate-200/80 shadow-xs overflow-hidden">
            <div class="px-6 py-4 border-b border-slate-100 flex items-center justify-between">
                <h3 class="font-black text-sm text-slate-900 flex items-center gap-2">
                    <i class="fa-solid fa-layer-group text-indigo-600"></i>
                    {{ __('Kategori Bazlı Komisyon Dökümü') }}
                </h3>
            </div>
            @if(empty($report['category_breakdown']))
                <div class="p-8 text-center text-xs text-slate-400">
                    {{ __('Seçili dönem için kategori bazlı satış verisi bulunmamaktadır.') }}
                </div>
            @else
                <div class="overflow-x-auto">
                    <table class="w-full text-left text-xs">
                        <thead class="bg-slate-50 text-slate-500 uppercase text-[10px] font-bold">
                            <tr>
                                <th class="px-6 py-3">{{ __('Kategori') }}</th>
                                <th class="px-6 py-3">{{ __('Komisyon Oranı') }}</th>
                                <th class="px-6 py-3">{{ __('Satılan Adet') }}</th>
                                <th class="px-6 py-3 text-right">{{ __('Brüt Satış') }}</th>
                                <th class="px-6 py-3 text-right">{{ __('Komisyon') }}</th>
                                <th class="px-6 py-3 text-right">{{ __('Net Hakediş') }}</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @foreach($report['category_breakdown'] as $row)
                                <tr class="hover:bg-slate-50/50">
                                    <td class="px-6 py-3.5 font-bold text-slate-900">{{ $row['category'] }}</td>
                                    <td class="px-6 py-3.5">
                                        <span class="px-2 py-0.5 rounded-full bg-indigo-50 text-indigo-700 font-bold text-[11px]">%{{ number_format($row['rate'], 2, ',', '.') }}</span>
                                    </td>
                                    <td class="px-6 py-3.5 font-semibold text-slate-700">{{ $row['qty'] }} adet</td>
                                    <td class="px-6 py-3.5 text-right font-bold text-slate-800">{{ number_format($row['gross'], 2, ',', '.') }} TL</td>
                                    <td class="px-6 py-3.5 text-right font-bold text-rose-600">-{{ number_format($row['commission'], 2, ',', '.') }} TL</td>
                                    <td class="px-6 py-3.5 text-right font-black text-emerald-600">{{ number_format($row['net'], 2, ',', '.') }} TL</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </div>

        <!-- Alt Sipariş Bazlı Hakediş Listesi -->
        <div class="bg-white rounded-3xl border border-slate-200/80 shadow-xs overflow-hidden">
            <div class="px-6 py-4 border-b border-slate-100 flex items-center justify-between">
                <h3 class="font-black text-sm text-slate-900 flex items-center gap-2">
                    <i class="fa-solid fa-receipt text-indigo-600"></i>
                    {{ __('Sipariş Bazlı Hakediş Dökümü') }}
                </h3>
                <span class="text-[11px] font-bold text-slate-400">IBAN: <span class="font-mono text-slate-700">{{ $seller->iban ?? '-' }}</span></span>
            </div>

            @if($report['sub_orders']->isEmpty())
                <div class="p-8 text-center text-xs text-slate-400">
                    {{ __('Henüz sipariş kaydı bulunmamaktadır.') }}
                </div>
            @else
                <div class="overflow-x-auto">
                    <table class="w-full text-left text-xs">
                        <thead class="bg-slate-50 text-slate-500 uppercase text-[10px] font-bold">
                            <tr>
                                <th class="px-6 py-3">{{ __('Sipariş No') }}</th>
                                <th class="px-6 py-3">{{ __('Tarih') }}</th>
                                <th class="px-6 py-3">{{ __('Durum') }}</th>
                                <th class="px-6 py-3 text-right">{{ __('Brüt') }}</th>
                                <th class="px-6 py-3 text-right">{{ __('Komisyon') }}</th>
                                <th class="px-6 py-3 text-right">{{ __('Net Hakediş') }}</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @foreach($report['sub_orders'] as $sub)
                                @php
                                    $gross = $sub->items->sum(fn($i) => $i->price * $i->quantity);
                                    $net = max(0, $gross - $sub->commission_amount);
                                @endphp
                                <tr class="hover:bg-slate-50/50">
                                    <td class="px-6 py-3.5 font-mono font-bold text-indigo-600">
                                        <a href="{{ route('seller.orders.show', $sub->id) }}" class="hover:underline">
                                            {{ $sub->order?->order_number ?? '#'.$sub->id }}
                                        </a>
                                    </td>
                                    <td class="px-6 py-3.5 text-slate-600">{{ $sub->created_at->format('d.m.Y H:i') }}</td>
                                    <td class="px-6 py-3.5">
                                        <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-slate-100 text-slate-700 uppercase">
                                            {{ str_replace('_', ' ', $sub->status) }}
                                        </span>
                                    </td>
                                    <td class="px-6 py-3.5 text-right font-bold text-slate-800">{{ number_format($gross, 2, ',', '.') }} TL</td>
                                    <td class="px-6 py-3.5 text-right font-bold text-rose-600">-{{ number_format($sub->commission_amount, 2, ',', '.') }} TL</td>
                                    <td class="px-6 py-3.5 text-right font-black text-emerald-600">{{ number_format($net, 2, ',', '.') }} TL</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </div>

        @if($payouts->isNotEmpty())
            <div class="bg-white rounded-3xl border border-slate-200/80 shadow-xs overflow-hidden">
                <div class="px-6 py-4 border-b border-slate-100">
                    <h3 class="font-black text-sm text-slate-900 flex items-center gap-2">
                        <i class="fa-solid fa-money-bill-transfer text-emerald-600"></i>
                        {{ __('Geçmiş Hakediş Ödemeleri') }}
                    </h3>
                </div>
                <div class="overflow-x-auto">
                    <table class="w-full text-left text-xs">
                        <thead class="bg-slate-50 text-slate-500 uppercase text-[10px] font-bold">
                            <tr>
                                <th class="px-6 py-3">{{ __('Dönem') }}</th>
                                <th class="px-6 py-3 text-right">{{ __('Brüt') }}</th>
                                <th class="px-6 py-3 text-right">{{ __('Komisyon') }}</th>
                                <th class="px-6 py-3 text-right">{{ __('Ödenen Net') }}</th>
                                <th class="px-6 py-3">{{ __('Ödeme Tarihi') }}</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @foreach($payouts as $payout)
                                <tr>
                                    <td class="px-6 py-3.5 font-bold text-slate-800">{{ $payout->period }}</td>
                                    <td class="px-6 py-3.5 text-right">{{ number_format($payout->gross, 2, ',', '.') }} TL</td>
                                    <td class="px-6 py-3.5 text-right text-rose-600">-{{ number_format($payout->commission, 2, ',', '.') }} TL</td>
                                    <td class="px-6 py-3.5 text-right font-black text-emerald-600">{{ number_format($payout->net, 2, ',', '.') }} TL</td>
                                    <td class="px-6 py-3.5 text-slate-500">{{ $payout->paid_at ? $payout->paid_at->format('d.m.Y H:i') : 'Beklemede' }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        @endif

    </div>
</x-app-layout>
