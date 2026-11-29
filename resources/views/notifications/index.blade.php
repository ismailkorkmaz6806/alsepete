<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-black text-xl text-slate-800 leading-tight flex items-center gap-2">
                <i class="fa-solid fa-bell text-indigo-600"></i>
                {{ __('Bildirimlerim') }}
            </h2>
            @if(Auth::user()->unreadNotifications->count() > 0)
                <form action="{{ route('notifications.readAll') }}" method="POST">
                    @csrf
                    <button type="submit" class="text-xs font-bold text-indigo-600 hover:text-indigo-700 bg-indigo-50 px-3.5 py-1.5 rounded-xl transition-colors">
                        <i class="fa-solid fa-check-double mr-1"></i> {{ __('Tümünü Okundu Say') }}
                    </button>
                </form>
            @endif
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 space-y-4">

            @if(session('success'))
                <div class="p-4 bg-emerald-50 border border-emerald-200 rounded-2xl flex items-center gap-3 text-emerald-800 text-xs font-bold shadow-xs">
                    <i class="fa-solid fa-circle-check text-emerald-600 text-base"></i>
                    <span>{{ session('success') }}</span>
                </div>
            @endif

            @if($notifications->isEmpty())
                <div class="bg-white rounded-3xl p-12 text-center border border-slate-200/80 shadow-xs max-w-md mx-auto">
                    <div class="w-16 h-16 bg-slate-50 text-slate-400 rounded-3xl flex items-center justify-center mx-auto mb-4 text-2xl shadow-xs">
                        <i class="fa-regular fa-bell-slash"></i>
                    </div>
                    <h3 class="text-base font-black text-slate-900 mb-1">{{ __('Henüz Bildiriminiz Yok') }}</h3>
                    <p class="text-xs text-slate-500 mb-6 leading-relaxed">
                        {{ __('Sipariş durumlarınız, kargo güncellemeleriniz ve iade süreçleriniz anında burada listelenir.') }}
                    </p>
                    <a href="{{ route('orders.index') }}" class="inline-flex items-center gap-2 text-xs font-black text-white bg-indigo-600 hover:bg-indigo-700 px-5 py-2.5 rounded-2xl shadow-md transition-all">
                        <i class="fa-solid fa-box-open"></i> {{ __('Siparişlerime Git') }}
                    </a>
                </div>
            @else
                <div class="bg-white rounded-3xl border border-slate-200/80 shadow-xs divide-y divide-slate-100 overflow-hidden">
                    @foreach($notifications as $notification)
                        @php
                            $data = $notification->data;
                            $isUnread = $notification->unread();
                            $status = $data['status'] ?? null;
                            $iconColor = match($status) {
                                'kargoya_verildi' => 'bg-indigo-50 text-indigo-600',
                                'teslim_edildi' => 'bg-emerald-50 text-emerald-600',
                                'hazirlaniyor' => 'bg-blue-50 text-blue-600',
                                'iptal' => 'bg-rose-50 text-rose-600',
                                default => 'bg-slate-50 text-slate-600',
                            };
                            $icon = match($status) {
                                'kargoya_verildi' => 'fa-truck-fast',
                                'teslim_edildi' => 'fa-circle-check',
                                'hazirlaniyor' => 'fa-boxes-packing',
                                'iptal' => 'fa-circle-xmark',
                                default => 'fa-bell',
                            };
                        @endphp
                        <div class="p-5 flex items-start justify-between gap-4 transition-colors hover:bg-slate-50/70 {{ $isUnread ? 'bg-indigo-50/20' : '' }}">
                            <div class="flex items-start gap-4">
                                <div class="w-10 h-10 rounded-2xl {{ $iconColor }} flex items-center justify-center text-base shrink-0 shadow-xs">
                                    <i class="fa-solid {{ $icon }}"></i>
                                </div>
                                <div class="space-y-1">
                                    <div class="flex items-center gap-2">
                                        <span class="text-xs font-black text-slate-900">{{ $data['seller_name'] ?? 'AlSepete' }}</span>
                                        @if($isUnread)
                                            <span class="w-2 h-2 rounded-full bg-indigo-600"></span>
                                        @endif
                                    </div>
                                    <p class="text-xs text-slate-700 leading-relaxed font-medium">
                                        {{ $data['message'] ?? 'Siparişinizle ilgili yeni bir güncelleme var.' }}
                                    </p>
                                    @if(!empty($data['tracking_number']))
                                        <div class="text-[11px] text-indigo-600 font-mono font-bold flex items-center gap-1.5 pt-0.5">
                                            <i class="fa-solid fa-barcode text-xs"></i>
                                            <span>{{ $data['cargo_company'] ?? 'Kargo' }}: {{ $data['tracking_number'] }}</span>
                                        </div>
                                    @endif
                                    <span class="block text-[10px] text-slate-400 font-semibold pt-1">
                                        {{ $notification->created_at->diffForHumans() }}
                                    </span>
                                </div>
                            </div>

                            @if(!empty($data['order_number']))
                                <a href="{{ route('notifications.show', $notification->id) }}" class="inline-flex items-center gap-1.5 px-3 py-1.5 bg-indigo-50 hover:bg-indigo-600 text-indigo-600 hover:text-white text-xs font-bold rounded-xl transition-all shrink-0">
                                    <span>{{ __('Siparişi Gör') }}</span>
                                    <i class="fa-solid fa-arrow-right text-[10px]"></i>
                                </a>
                            @endif
                        </div>
                    @endforeach
                </div>

                <div class="pt-2">
                    {{ $notifications->links() }}
                </div>
            @endif

        </div>
    </div>
</x-app-layout>
