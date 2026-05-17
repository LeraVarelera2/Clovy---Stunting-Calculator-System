<x-guest-layout>
    <div class="mb-8 text-center flex flex-col items-center">
        <div class="w-16 h-16 mb-4 rounded-2xl bg-gradient-to-br from-[#4d8a6c] to-[#6FAF90] flex items-center justify-center text-white font-extrabold text-3xl shadow-lg shadow-[#6FAF90]/30">
            C
        </div>
        <h2 class="text-2xl font-extrabold text-gray-900">Lupa Kata Sandi?</h2>
        <p class="text-sm text-gray-500 font-medium mt-3">
            Tidak masalah. Cukup beri tahu kami alamat email Anda, dan kami akan mengirimkan tautan untuk mengatur ulang kata sandi Anda.
        </p>
    </div>

    <!-- Session Status -->
    <x-auth-session-status class="mb-4" :status="session('status')" />

    <form method="POST" action="{{ route('password.email') }}" class="space-y-6">
        @csrf

        <!-- Email Address -->
        <div>
            <label for="email" class="block text-sm font-bold text-gray-700 mb-2">Alamat Email</label>
            <input id="email" class="w-full bg-gray-50 border border-gray-200 px-4 py-3 rounded-xl focus:outline-none focus:border-[#6FAF90] focus:ring-2 focus:ring-[#6FAF90]/20 transition text-gray-900" type="email" name="email" value="{{ old('email') }}" required autofocus placeholder="Masukkan email terdaftar" />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <div class="pt-2">
            <button type="submit" class="w-full bg-gray-900 text-white font-bold py-4 rounded-xl hover:bg-gray-800 transition shadow-lg flex items-center justify-center gap-2">
                Kirim Tautan Reset <i class="fa-solid fa-paper-plane"></i>
            </button>
        </div>

        <div class="text-center mt-6">
            <a href="{{ route('login') }}" class="text-sm font-bold text-gray-500 hover:text-gray-900 transition flex items-center justify-center gap-2">
                <i class="fa-solid fa-arrow-left"></i> Kembali ke Login
            </a>
        </div>
    </form>
</x-guest-layout>
