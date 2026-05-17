<x-guest-layout>
    <div class="mb-8 text-center flex flex-col items-center">
        <div class="w-16 h-16 mb-4 rounded-2xl bg-gradient-to-br from-[#4d8a6c] to-[#6FAF90] flex items-center justify-center text-white font-extrabold text-3xl shadow-lg shadow-[#6FAF90]/30">
            C
        </div>
        <h2 class="text-2xl font-extrabold text-gray-900">Buat Akun Clovy</h2>
    </div>

    <form method="POST" action="{{ route('register') }}" class="space-y-6">
        @csrf

        <!-- Name -->
        <div>
            <label for="name" class="block text-sm font-bold text-gray-700 mb-2">Nama Lengkap</label>
            <input id="name" class="w-full bg-gray-50 border border-gray-200 px-4 py-3 rounded-xl focus:outline-none focus:border-[#6FAF90] focus:ring-2 focus:ring-[#6FAF90]/20 transition text-gray-900" type="text" name="name" value="{{ old('name') }}" required autofocus autocomplete="name" placeholder="Masukkan nama lengkap" />
            <x-input-error :messages="$errors->get('name')" class="mt-2" />
        </div>

        <!-- Email Address -->
        <div>
            <label for="email" class="block text-sm font-bold text-gray-700 mb-2">Alamat Email</label>
            <input id="email" class="w-full bg-gray-50 border border-gray-200 px-4 py-3 rounded-xl focus:outline-none focus:border-[#6FAF90] focus:ring-2 focus:ring-[#6FAF90]/20 transition text-gray-900" type="email" name="email" value="{{ old('email') }}" required autocomplete="username" placeholder="Masukkan email valid" />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <!-- Password -->
        <div>
            <label for="password" class="block text-sm font-bold text-gray-700 mb-2">Kata Sandi</label>
            <div class="relative">
                <input id="password" class="w-full bg-gray-50 border border-gray-200 px-4 py-3 rounded-xl focus:outline-none focus:border-[#6FAF90] focus:ring-2 focus:ring-[#6FAF90]/20 transition text-gray-900 pr-12"
                                type="password"
                                name="password"
                                required autocomplete="new-password" placeholder="Minimal 8 karakter" />
                <button type="button" onclick="togglePassword('password', 'eye-icon-reg1')" class="absolute inset-y-0 right-0 pr-4 flex items-center text-gray-400 hover:text-[#6FAF90] transition focus:outline-none">
                    <i id="eye-icon-reg1" class="fa-regular fa-eye"></i>
                </button>
            </div>
            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <!-- Confirm Password -->
        <div>
            <label for="password_confirmation" class="block text-sm font-bold text-gray-700 mb-2">Konfirmasi Kata Sandi</label>
            <div class="relative">
                <input id="password_confirmation" class="w-full bg-gray-50 border border-gray-200 px-4 py-3 rounded-xl focus:outline-none focus:border-[#6FAF90] focus:ring-2 focus:ring-[#6FAF90]/20 transition text-gray-900 pr-12"
                                type="password"
                                name="password_confirmation" required autocomplete="new-password" placeholder="Ulangi kata sandi" />
                <button type="button" onclick="togglePassword('password_confirmation', 'eye-icon-reg2')" class="absolute inset-y-0 right-0 pr-4 flex items-center text-gray-400 hover:text-[#6FAF90] transition focus:outline-none">
                    <i id="eye-icon-reg2" class="fa-regular fa-eye"></i>
                </button>
            </div>
            <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2" />
        </div>

        <div class="pt-2">
            <button type="submit" class="w-full bg-gradient-to-r from-[#4d8a6c] to-[#6FAF90] text-white font-bold py-4 rounded-xl hover:shadow-lg hover:shadow-[#6FAF90]/30 transition shadow-md flex items-center justify-center gap-2">
                Daftar Sekarang <i class="fa-solid fa-user-plus"></i>
            </button>
        </div>
        
        <p class="text-center text-sm text-gray-500 font-medium mt-6">
            Sudah punya akun? 
            <a href="{{ route('login') }}" class="font-bold text-[#6FAF90] hover:text-[#4d8a6c] transition">Masuk di sini</a>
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
