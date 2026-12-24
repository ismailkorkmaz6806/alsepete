<button
    type="button"
    wire:click="toggle"
    class="inline-flex items-center gap-2 text-xs font-extrabold px-4 py-2 rounded-xl border transition-all cursor-pointer {{ $isFollowing ? 'bg-indigo-600 text-white border-indigo-600 shadow-xs' : 'bg-white text-indigo-600 border-indigo-200 hover:bg-indigo-50' }}"
>
    <i class="fa-solid {{ $isFollowing ? 'fa-user-check' : 'fa-user-plus' }}"></i>
    <span>{{ $isFollowing ? 'Takip Ediliyor' : 'Mağazayı Takip Et' }}</span>
    <span class="px-1.5 py-0.5 rounded-md text-[10px] {{ $isFollowing ? 'bg-white/20 text-white' : 'bg-indigo-50 text-indigo-700' }}">
        {{ $followersCount }}
    </span>
</button>
