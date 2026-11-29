<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center gap-2">
            <a href="{{ route('orders.show', $orderItem->subOrder->order->order_number) }}" class="text-xs font-bold text-indigo-600 hover:underline">
                <i class="fa-solid fa-arrow-left mr-1"></i> {{ __('Siparişe Dön') }}
            </a>
            <span class="text-slate-300">|</span>
            <h2 class="font-black text-xl text-slate-800 leading-tight">
                {{ __('14 Günlük Yasal İade Talebi') }}
            </h2>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-2xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">

            <!-- Ürün Bilgi Kartı -->
            <div class="bg-white p-6 rounded-3xl border border-slate-200/80 shadow-xs flex items-center justify-between gap-4">
                <div class="flex items-center gap-4">
                    <div class="w-12 h-12 rounded-2xl bg-indigo-50 text-indigo-600 flex items-center justify-center font-black text-sm shrink-0">
                        {{ $orderItem->quantity }}x
                    </div>
                    <div>
                        <span class="text-[10px] uppercase font-bold text-slate-400 block">{{ $orderItem->subOrder->seller->store_name }}</span>
                        <h3 class="font-black text-slate-900 text-sm">{{ $orderItem->product_name }}</h3>
                        @if($orderItem->variant)
                            <span class="text-xs text-slate-500">
                                {{ $orderItem->variant->color ? 'Renk: '.$orderItem->variant->color : '' }}
                                {{ $orderItem->variant->size ? ' | Beden: '.$orderItem->variant->size : '' }}
                            </span>
                        @endif
                    </div>
                </div>
                <div class="text-right shrink-0">
                    <span class="block text-[10px] uppercase font-bold text-slate-400">{{ __('İade Tutarı') }}</span>
                    <span class="font-black text-indigo-600 text-base">{{ number_format($orderItem->price * $orderItem->quantity, 2, ',', '.') }} TL</span>
                </div>
            </div>

            <!-- Yasal Bilgilendirme -->
            <div class="bg-amber-50/70 border border-amber-200/80 rounded-2xl p-4 flex items-start gap-3 text-xs text-amber-900">
                <i class="fa-solid fa-scale-balanced text-amber-600 text-base mt-0.5 shrink-0"></i>
                <div class="space-y-1">
                    <strong class="font-bold block">{{ __('6502 Sayılı Tüketicinin Korunması Hakkında Kanun') }}</strong>
                    <p class="text-amber-800 leading-relaxed">
                        {{ __('Ürünün teslim tarihinden itibaren 14 gün içerisinde herhangi bir cezai şart ödemeksizin ve gerekçe göstermeksizin cayma hakkınızı kullanabilirsiniz. Ürünün orijinal kutusunda, eksiksiz ve yeniden satılabilir durumda olması gerekmektedir.') }}
                    </p>
                </div>
            </div>

            <!-- İade Talep Formu -->
            <div class="bg-white p-6 rounded-3xl border border-slate-200/80 shadow-xs">
                <form action="{{ route('returns.store', $orderItem->id) }}" method="POST" class="space-y-5">
                    @csrf

                    <div>
                        <label class="block text-xs font-bold text-slate-800 mb-1.5">
                            {{ __('İade Sebebiniz ve Açıklama') }} <span class="text-rose-500">*</span>
                        </label>
                        <textarea name="reason" 
                                  rows="4" 
                                  placeholder="{{ __('Örn: Ürünün bedeni beklediğimden küçük geldi, vazgeçtiğim için orijinal ambalajında iade etmek istiyorum...') }}" 
                                  class="w-full text-xs rounded-2xl border-slate-200 focus:border-indigo-500 focus:ring-1 focus:ring-indigo-500 bg-slate-50 p-3.5">{{ old('reason') }}</textarea>
                        @error('reason')
                            <p class="mt-1 text-xs font-bold text-rose-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="pt-2 flex items-center justify-end gap-3">
                        <a href="{{ route('orders.show', $orderItem->subOrder->order->order_number) }}" class="px-4 py-2.5 text-xs font-bold text-slate-600 hover:bg-slate-100 rounded-xl transition-colors">
                            {{ __('Vazgeç') }}
                        </a>
                        <button type="submit" class="inline-flex items-center gap-2 px-6 py-2.5 bg-indigo-600 hover:bg-indigo-700 text-white text-xs font-black rounded-xl shadow-md transition-all">
                            <i class="fa-solid fa-paper-plane"></i> {{ __('İade Talebini Gönder') }}
                        </button>
                    </div>
                </form>
            </div>

        </div>
    </div>
</x-app-layout>
