<x-guest-layout>
    <!-- Session Status -->
    <x-auth-session-status class="mb-4" :status="session('status')" />

    <div class="mb-8 text-center flex flex-col items-center">
        <div class="w-16 h-16 mb-4 rounded-2xl bg-gradient-to-br from-[#4d8a6c] to-[#6FAF90] flex items-center justify-center text-white font-extrabold text-3xl shadow-lg shadow-[#6FAF90]/30">
            C
        </div>
        <h2 class="text-2xl font-extrabold text-gray-900">Masuk ke Clovy</h2>
    </div>

    <form method="POST" action="{{ route('login') }}" class="space-y-6">
        @csrf

        <!-- Email Address -->
        <div>
            <label for="email" class="block text-sm font-bold text-gray-700 mb-2">Alamat Email</label>
            <input id="email" class="w-full bg-gray-50 border border-gray-200 px-4 py-3 rounded-xl focus:outline-none focus:border-[#6FAF90] focus:ring-2 focus:ring-[#6FAF90]/20 transition text-gray-900" type="email" name="email" value="{{ old('email') }}" required autofocus autocomplete="username" placeholder="Masukkan email Anda" />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <!-- Password -->
        <div>
            <label for="password" class="block text-sm font-bold text-gray-700 mb-2">Kata Sandi</label>
            <div class="relative">
                <input id="password" class="w-full bg-gray-50 border border-gray-200 px-4 py-3 rounded-xl focus:outline-none focus:border-[#6FAF90] focus:ring-2 focus:ring-[#6FAF90]/20 transition text-gray-900 pr-12"
                                type="password"
                                name="password"
                                required autocomplete="current-password" placeholder="Masukkan kata sandi Anda" />
                <button type="button" onclick="togglePassword('password', 'eye-icon-login')" class="absolute inset-y-0 right-0 pr-4 flex items-center text-gray-400 hover:text-[#6FAF90] transition focus:outline-none">
                    <i id="eye-icon-login" class="fa-regular fa-eye"></i>
                </button>
            </div>
            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <!-- Remember Me -->
        <div class="flex items-center justify-between">
            <label for="remember_me" class="inline-flex items-center cursor-pointer group">
                <input id="remember_me" type="checkbox" class="rounded border-gray-300 text-[#6FAF90] shadow-sm focus:ring-[#6FAF90]" name="remember">
                <span class="ms-2 text-sm text-gray-600 group-hover:text-gray-900 font-medium transition">Ingat saya</span>
            </label>

            @if (Route::has('password.request'))
                <a class="text-sm font-bold text-[#6FAF90] hover:text-[#4d8a6c] transition" href="{{ route('password.request') }}">
                    Lupa sandi?
                </a>
            @endif
        </div>

        <div class="pt-2">
            <button type="submit" class="w-full bg-gradient-to-r from-[#4d8a6c] to-[#6FAF90] text-white font-bold py-4 rounded-xl hover:shadow-lg hover:shadow-[#6FAF90]/30 transition shadow-md flex items-center justify-center gap-2">
                Masuk Sekarang <i class="fa-solid fa-arrow-right"></i>
            </button>
        </div>
        
        <p class="text-center text-sm text-gray-500 font-medium mt-6">
            Belum punya akun? 
            <a href="{{ route('register') }}" class="font-bold text-[#6FAF90] hover:text-[#4d8a6c] transition">Daftar di sini</a>
        </p>
    </form>

    <script>
        function togglePassword(inputId, iconId) {
            const input = document.getElementById(inputId);
            const icon = document.getElementById(iconId);
            if (input.type === 'password') {
                input.type = 'text';
                icon.classList.remove('fa-eye');
                icon.classList.add('fa-eye-slash');
            } else {
                input.type = 'password';
                icon.classList.remove('fa-eye-slash');
                icon.classList.add('fa-eye');
            }
        }
    </script>
</x-guest-layout>
