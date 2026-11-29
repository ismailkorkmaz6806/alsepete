<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center gap-2">
            <a href="{{ route('orders.show', $orderItem->subOrder->order->order_number) }}" class="text-xs font-bold text-indigo-600 hover:underline">
                <i class="fa-solid fa-arrow-left mr-1"></i> {{ __('Siparişe Dön') }}
            </a>
            <span class="text-slate-300">|</span>
            <h2 class="font-black text-xl text-slate-800 leading-tight">
                {{ __('Ürünü Değerlendir & Yorum Yaz') }}
            </h2>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-2xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">

            <!-- Ürün Başlığı & Doğrulanmış Alıcı Rozeti -->
            <div class="bg-white p-6 rounded-3xl border border-slate-200/80 shadow-xs flex items-center gap-4">
                <div class="w-14 h-14 rounded-2xl bg-indigo-50 text-indigo-600 flex items-center justify-center text-xl shrink-0 shadow-xs">
                    <i class="fa-solid fa-box"></i>
                </div>
                <div class="space-y-1">
                    <div class="flex items-center gap-2">
                        <span class="inline-flex items-center gap-1 text-[10px] font-bold px-2 py-0.5 rounded-full bg-emerald-100 text-emerald-800">
                            <i class="fa-solid fa-circle-check text-emerald-600"></i> {{ __('Doğrulanmış Alıcı') }}
                        </span>
                        <span class="text-xs text-slate-400">&bull;</span>
                        <span class="text-xs text-slate-500 font-medium">{{ $orderItem->subOrder->seller->store_name }}</span>
                    </div>
                    <h3 class="font-black text-slate-900 text-sm leading-snug">{{ $orderItem->product_name }}</h3>
                </div>
            </div>

            <!-- Değerlendirme Formu -->
            <div class="bg-white p-6 rounded-3xl border border-slate-200/80 shadow-xs" x-data="{ rating: {{ old('rating', 5) }} }">
                <form action="{{ route('reviews.store', $orderItem->id) }}" method="POST" class="space-y-6">
                    @csrf

                    <!-- Yıldız Seçici -->
                    <div>
                        <label class="block text-xs font-bold text-slate-800 mb-2">
                            {{ __('Ürüne Puanınız:') }} <span class="text-rose-500">*</span>
                        </label>
                        <div class="flex items-center gap-2">
                            <template x-for="star in [1, 2, 3, 4, 5]" :key="star">
                                <button type="button" 
                                        @click="rating = star" 
                                        class="text-3xl transition-transform hover:scale-125 focus:outline-none cursor-pointer"
                                        :class="star <= rating ? 'text-amber-400' : 'text-slate-200'">
                                    <i class="fa-solid fa-star"></i>
                                </button>
                            </template>
                            <span class="ml-3 text-xs font-black text-slate-700" x-text="rating + ' / 5 Yıldız'"></span>
                        </div>
                        <input type="hidden" name="rating" :value="rating">
                        @error('rating')
                            <p class="mt-1 text-xs font-bold text-rose-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Yorum Metni -->
                    <div>
                        <label class="block text-xs font-bold text-slate-800 mb-1.5">
                            {{ __('Ürün Hakkındaki Deneyiminiz (İsteğe Bağlı)') }}
                        </label>
                        <textarea name="comment" 
                                  rows="4" 
                                  placeholder="{{ __('Ürünün kalitesi, kargolama hızı ve kullanım deneyiminiz hakkında diğer alıcılara fikir verin...') }}" 
                                  class="w-full text-xs rounded-2xl border-slate-200 focus:border-indigo-500 focus:ring-1 focus:ring-indigo-500 bg-slate-50 p-3.5">{{ old('comment') }}</textarea>
                        @error('comment')
                            <p class="mt-1 text-xs font-bold text-rose-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="flex items-center justify-end gap-3 pt-2">
                        <a href="{{ route('orders.show', $orderItem->subOrder->order->order_number) }}" class="px-4 py-2.5 text-xs font-bold text-slate-600 hover:bg-slate-100 rounded-xl transition-colors">
                            {{ __('Vazgeç') }}
                        </a>
                        <button type="submit" class="inline-flex items-center gap-2 px-6 py-2.5 bg-indigo-600 hover:bg-indigo-700 text-white text-xs font-black rounded-xl shadow-md transition-all">
                            <i class="fa-solid fa-star"></i> {{ __('Değerlendirmeyi Yayınla') }}
                        </button>
                    </div>
                </form>
            </div>

        </div>
    </div>
</x-app-layout>
