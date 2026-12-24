<div>
    @if($products->isNotEmpty())
        <div class="fixed bottom-4 left-1/2 -translate-x-1/2 z-40 w-[94%] max-w-4xl bg-slate-900/95 backdrop-blur-md text-white rounded-2xl shadow-2xl border border-slate-700/80 px-4 py-3">
            <div class="flex flex-wrap items-center justify-between gap-3">
                <div class="flex items-center gap-2.5 flex-wrap">
                    <span class="inline-flex items-center gap-1.5 text-xs font-extrabold text-indigo-300">
                        <i class="fa-solid fa-code-compare"></i>
                        Karşılaştır ({{ $products->count() }}/4)
                    </span>

                    <div class="flex items-center gap-2 flex-wrap">
                        @foreach($products as $item)
                            <div class="flex items-center gap-1.5 bg-slate-800 border border-slate-700 rounded-xl pl-1.5 pr-2 py-1">
                                <img src="{{ $item->featured_image }}" alt="{{ $item->name }}" class="w-7 h-7 rounded-lg object-cover bg-white">
                                <span class="text-[11px] font-semibold max-w-[110px] truncate">{{ $item->name }}</span>
                                <button type="button" wire:click="remove({{ $item->id }})" class="text-slate-400 hover:text-rose-400 ml-0.5 cursor-pointer">
                                    <i class="fa-solid fa-xmark text-[10px]"></i>
                                </button>
                            </div>
                        @endforeach
                    </div>
                </div>

                <div class="flex items-center gap-2">
                    <button type="button" wire:click="clear" class="text-[11px] font-semibold text-slate-400 hover:text-white px-2.5 py-1.5 rounded-lg cursor-pointer">
                        Temizle
                    </button>
                    <a href="{{ route('compare.index') }}" class="inline-flex items-center gap-1.5 bg-indigo-600 hover:bg-indigo-500 text-white text-xs font-extrabold px-4 py-2 rounded-xl transition-colors shadow-sm">
                        <i class="fa-solid fa-scale-balanced text-[11px]"></i>
                        Yan Yana Kıyasla
                    </a>
                </div>
            </div>
        </div>
    @endif
</div>
