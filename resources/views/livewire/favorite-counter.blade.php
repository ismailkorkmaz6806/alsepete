<a href="{{ route('favorites.index') }}" class="flex items-center gap-1.5 px-2.5 py-2 text-[#333333] hover:text-[#f27a1a] text-[13px] font-semibold transition-colors" title="{{ __('Favorilerim') }}">
    <div class="relative flex items-center">
        <i class="fa-regular fa-heart text-[15px]"></i>
        @if($count > 0)
            <span class="ml-1 inline-flex items-center justify-center bg-rose-500 text-white text-[10px] font-bold rounded-full min-w-[18px] h-[18px] px-1">
                {{ $count }}
            </span>
        @endif
    </div>
    <span class="hidden lg:inline">{{ __('Favorilerim') }}</span>
</a>
