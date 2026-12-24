<div class="inline-flex items-center">
    @if($compact)
        <button
            type="button"
            wire:click.stop.prevent="toggle"
            title="{{ $inCompare ? 'Karşılaştırma listesinden çıkar' : 'Karşılaştır' }}"
            class="inline-flex items-center gap-1 text-[10px] font-bold px-2 py-1 rounded-lg border transition-all cursor-pointer {{ $inCompare ? 'bg-indigo-600 text-white border-indigo-600 shadow-xs' : 'bg-white/95 text-slate-600 border-slate-200 hover:border-indigo-300 hover:text-indigo-600' }}"
        >
            <i class="fa-solid {{ $inCompare ? 'fa-check' : 'fa-code-compare' }} text-[9px]"></i>
            <span>{{ $inCompare ? 'Listede' : 'Kıyasla' }}</span>
        </button>
    @else
        <button
            type="button"
            wire:click="toggle"
            class="inline-flex items-center gap-2 text-xs font-bold px-4 py-2.5 rounded-xl border transition-all cursor-pointer {{ $inCompare ? 'bg-indigo-600 text-white border-indigo-600 shadow-xs' : 'bg-white text-slate-700 border-slate-200 hover:border-indigo-300 hover:text-indigo-600' }}"
        >
            <i class="fa-solid {{ $inCompare ? 'fa-check' : 'fa-code-compare' }}"></i>
            <span>{{ $inCompare ? 'Karşılaştırma Listesinde' : 'Karşılaştır' }}</span>
        </button>
    @endif

    @if($limitNotice)
        <span class="ml-2 text-[10px] font-bold text-rose-600">{{ $limitNotice }}</span>
    @endif
</div>
