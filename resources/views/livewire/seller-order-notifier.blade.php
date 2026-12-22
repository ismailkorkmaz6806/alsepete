<div wire:poll.15s class="relative">
    <button type="button" wire:click="toggle"
            class="relative inline-flex items-center gap-2 px-3 py-2 bg-white border border-slate-200 hover:border-indigo-400 text-slate-700 text-xs font-bold rounded-xl shadow-xs transition-colors cursor-pointer">
        <i class="fa-solid fa-bell text-indigo-600"></i>
        <span>{{ __('Yeni Siparişler') }}</span>
        @if($pendingCount > 0)
            <span class="px-1.5 py-0.5 rounded-full bg-rose-500 text-white text-[10px] font-black animate-pulse">
                {{ $pendingCount }}
            </span>
        @endif
    </button>

    @if($open)
        <div class="absolute right-0 mt-2 w-80 bg-white border border-slate-200 rounded-2xl shadow-xl z-50 overflow-hidden">
            <div class="px-4 py-2.5 bg-slate-50 border-b border-slate-100 flex items-center justify-between text-xs font-bold text-slate-700">
                <span>{{ __('Onay Bekleyen Siparişler') }}</span>
                <span class="text-indigo-600">{{ $pendingCount }}</span>
            </div>
            <div class="divide-y divide-slate-100 max-h-64 overflow-y-auto">
                @forelse($pendingOrders as $sub)
                    <a href="{{ route('seller.orders.show', $sub->id) }}" class="block px-4 py-3 hover:bg-indigo-50/50 transition-colors text-xs">
                        <div class="flex items-center justify-between">
                            <span class="font-mono font-bold text-slate-900">{{ $sub->order?->order_number ?? '#'.$sub->id }}</span>
                            <span class="text-[10px] text-slate-400">{{ $sub->created_at?->diffForHumans() }}</span>
                        </div>
                        <div class="text-[11px] text-slate-500 mt-0.5">
                            {{ $sub->order?->user?->name ?? 'Müşteri' }} &bull; {{ $sub->items->sum('quantity') }} ürün
                        </div>
                    </a>
                @empty
                    <div class="px-4 py-6 text-center text-xs text-slate-400">
                        {{ __('Bekleyen yeni sipariş yok.') }}
                    </div>
                @endforelse
            </div>
            <a href="{{ route('seller.orders.index', ['status' => 'onay_bekliyor']) }}" class="block text-center py-2.5 text-xs font-bold text-indigo-600 bg-slate-50 hover:bg-indigo-50 border-t border-slate-100">
                {{ __('Tümünü Gör') }} &rarr;
            </a>
        </div>
    @endif
</div>
