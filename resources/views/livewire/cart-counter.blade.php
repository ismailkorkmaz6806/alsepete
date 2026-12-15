<a href="{{ route('cart.index') }}" class="flex items-center gap-2 px-2.5 py-2 text-[#333333] hover:text-[#f27a1a] text-[13px] font-semibold transition-colors">
    <div class="relative flex items-center">
        <i class="fa-solid fa-cart-shopping text-[15px]"></i>
        <span class="ml-1 inline-flex items-center justify-center bg-[#f27a1a] text-white text-[10px] font-bold rounded-full min-w-[18px] h-[18px] px-1">
            {{ $count }}
        </span>
    </div>
    <span class="hidden sm:inline">{{ __('Sepetim') }}</span>
</a>
