<x-guest-layout>
    <div class="mb-6">
        <h2 class="text-2xl font-black text-slate-900 tracking-tight">Giriş Yap</h2>
        <p class="text-xs text-slate-500 mt-1">Hesabınıza giriş yaparak alışverişe veya yönetime devam edin.</p>
    </div>

    <!-- Session Status -->
    <x-auth-session-status class="mb-4" :status="session('status')" />

    <form id="login-form" method="POST" action="{{ route('login') }}" class="space-y-4">
        @csrf

        <!-- Email Address -->
        <div>
            <x-input-label for="email" value="E-Posta Adresi" />
            <x-text-input id="email" type="email" name="email" :value="old('email')" required autofocus autocomplete="username" placeholder="ornek@alsepete.com" />
            <x-input-error :messages="$errors->get('email')" class="mt-1" />
        </div>

        <!-- Password -->
        <div>
            <div class="flex items-center justify-between mb-1">
                <x-input-label for="password" value="Şifre" />
                @if (Route::has('password.request'))
                    <a class="text-xs font-semibold text-indigo-600 hover:text-indigo-700 hover:underline" href="{{ route('password.request') }}">
                        Şifremi Unuttum
                    </a>
                @endif
            </div>
            <x-text-input id="password" type="password" name="password" required autocomplete="current-password" placeholder="••••••••" />
            <x-input-error :messages="$errors->get('password')" class="mt-1" />
        </div>

        <!-- Remember Me -->
        <div class="flex items-center">
            <input id="remember_me" type="checkbox" class="w-4 h-4 rounded text-indigo-600 border-slate-300 focus:ring-indigo-500/20" name="remember">
            <label for="remember_me" class="ms-2 text-xs text-slate-600 select-none">
                Beni hatırla
            </label>
        </div>

        <div class="pt-2">
            <x-primary-button class="w-full">
                Giriş Yap
            </x-primary-button>
        </div>

        <div class="pt-4 border-t border-slate-100 text-center text-xs text-slate-500">
            Hesabınız yok mu? 
            <a href="{{ route('register') }}" class="font-bold text-indigo-600 hover:text-indigo-700 hover:underline ms-1">
                Kayıt Olun
            </a>
        </div>
    </form>

    <!-- Hızlı Test Girişleri (Tek Tıkla Otomatik Doldur) -->
    <div class="mt-6 p-3.5 bg-slate-50 border border-slate-200/80 rounded-2xl text-[11px] text-slate-600 space-y-2.5">
        <div class="flex items-center justify-between gap-2">
            <div class="font-bold text-slate-700 flex items-center gap-1.5">
                <i class="fa-solid fa-wand-magic-sparkles text-indigo-500"></i>
                <span>Hızlı Test Girişleri</span>
            </div>
            <label class="inline-flex items-center gap-1.5 text-[10px] font-semibold text-slate-500 cursor-pointer select-none">
                <input id="auto_submit_demo" type="checkbox" checked class="w-3.5 h-3.5 rounded text-indigo-600 border-slate-300 focus:ring-indigo-500/20">
                <span>Direkt giriş yap</span>
            </label>
        </div>

        @php
            $demoAccounts = [
                ['label' => 'Yönetici', 'email' => 'admin@alsepete.com', 'icon' => '👑', 'badge' => 'bg-amber-50 border-amber-200 text-amber-800 hover:bg-amber-100'],
                ['label' => 'Satıcı 1', 'email' => 'satici1@alsepete.com', 'icon' => '🏪', 'badge' => 'bg-emerald-50 border-emerald-200 text-emerald-800 hover:bg-emerald-100'],
                ['label' => 'Satıcı 2', 'email' => 'satici2@alsepete.com', 'icon' => '🏪', 'badge' => 'bg-teal-50 border-teal-200 text-teal-800 hover:bg-teal-100'],
                ['label' => 'Müşteri 1', 'email' => 'musteri1@alsepete.com', 'icon' => '🛒', 'badge' => 'bg-indigo-50 border-indigo-200 text-indigo-800 hover:bg-indigo-100'],
                ['label' => 'Müşteri 2', 'email' => 'musteri2@alsepete.com', 'icon' => '🛒', 'badge' => 'bg-violet-50 border-violet-200 text-violet-800 hover:bg-violet-100'],
            ];
        @endphp

        <div class="grid grid-cols-1 gap-1.5">
            @foreach ($demoAccounts as $acc)
                <button
                    type="button"
                    onclick="fillDemoLogin('{{ $acc['email'] }}', 'password')"
                    class="w-full flex items-center justify-between px-3 py-2 rounded-xl border text-left transition-all cursor-pointer {{ $acc['badge'] }}"
                >
                    <span class="flex items-center gap-2 font-bold">
                        <span>{{ $acc['icon'] }}</span>
                        <span>{{ $acc['label'] }}</span>
                    </span>
                    <span class="font-mono text-[10px] opacity-80">{{ $acc['email'] }}</span>
                </button>
            @endforeach
        </div>

        <p class="text-[10px] text-slate-400 text-center">
            Tüm hesaplar için şifre: <span class="font-mono font-bold text-indigo-600">password</span>
        </p>
    </div>

    <script>
        function fillDemoLogin(email, password) {
            const emailInput = document.getElementById('email');
            const passwordInput = document.getElementById('password');
            const autoSubmit = document.getElementById('auto_submit_demo');
            const form = document.getElementById('login-form');

            emailInput.value = email;
            passwordInput.value = password;

            emailInput.dispatchEvent(new Event('input', { bubbles: true }));
            passwordInput.dispatchEvent(new Event('input', { bubbles: true }));

            if (autoSubmit && autoSubmit.checked && form) {
                form.submit();
            } else {
                emailInput.focus();
            }
        }
    </script>
</x-guest-layout>
