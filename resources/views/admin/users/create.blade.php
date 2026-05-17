@extends('layouts.admin')

@section('title', 'Tambah Data User')

@section('content')

<div class="grid grid-cols-1 lg:grid-cols-3 gap-8 mb-8">
    <!-- Info Panel -->
    <div class="lg:col-span-1">
        <div class="bg-gradient-to-br from-[#4d8a6c] to-[#6FAF90] rounded-[32px] p-8 text-white shadow-lg sticky top-32">
            <div class="w-16 h-16 bg-white/20 rounded-2xl flex items-center justify-center text-3xl mb-6 backdrop-blur-sm">
                <i class="fa-solid fa-user-plus"></i>
            </div>
            <h3 class="text-2xl font-bold mb-4">Pengguna Baru</h3>
            <p class="text-white/80 leading-relaxed mb-6">
                Tambahkan akun orang tua atau wali untuk mengelola data balita mereka.
            </p>
            <ul class="space-y-4 text-white/90 text-sm font-medium">
                <li class="flex items-start gap-3">
                    <i class="fa-solid fa-circle-check mt-1"></i> 
                    <span>Gunakan alamat email yang aktif dan valid.</span>
                </li>
                <li class="flex items-start gap-3">
                    <i class="fa-solid fa-circle-check mt-1"></i> 
                    <span>Password minimal 8 karakter.</span>
                </li>
            </ul>
        </div>
    </div>

    <!-- Form Panel -->
    <div class="lg:col-span-2">
        <div class="bg-white rounded-[32px] border border-gray-100 shadow-sm p-8 lg:p-10">

            <div class="mb-8 border-b border-gray-100 pb-6">
                <h2 class="text-2xl font-bold text-gray-900">
                    Form Data Pengguna
                </h2>
                <p class="text-gray-500 mt-2 font-medium">
                    Silakan isi formulir di bawah ini dengan lengkap.
                </p>
            </div>

            <form action="{{ route('admin.users.store') }}" method="POST" class="space-y-6">
                @csrf

                <div>
                    <label class="block mb-2 font-bold text-gray-700">Nama Lengkap</label>
                    <input type="text" name="name" class="w-full rounded-2xl border-gray-200 focus:ring-[#6FAF90] focus:border-[#6FAF90] p-4 text-gray-700 bg-gray-50 transition" placeholder="Contoh: Ibu Siti" value="{{ old('name') }}">
                    @error('name')
                        <p class="text-red-500 text-sm mt-2 font-medium">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label class="block mb-2 font-bold text-gray-700">Alamat Email</label>
                    <input type="email" name="email" class="w-full rounded-2xl border-gray-200 focus:ring-[#6FAF90] focus:border-[#6FAF90] p-4 text-gray-700 bg-gray-50 transition" placeholder="Contoh: siti@example.com" value="{{ old('email') }}">
                    @error('email')
                        <p class="text-red-500 text-sm mt-2 font-medium">{{ $message }}</p>
                    @enderror
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label class="block mb-2 font-bold text-gray-700">Password</label>
                        <input type="password" name="password" class="w-full rounded-2xl border-gray-200 focus:ring-[#6FAF90] focus:border-[#6FAF90] p-4 text-gray-700 bg-gray-50 transition" placeholder="Minimal 8 karakter">
                        @error('password')
                            <p class="text-red-500 text-sm mt-2 font-medium">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label class="block mb-2 font-bold text-gray-700">Konfirmasi Password</label>
                        <input type="password" name="password_confirmation" class="w-full rounded-2xl border-gray-200 focus:ring-[#6FAF90] focus:border-[#6FAF90] p-4 text-gray-700 bg-gray-50 transition" placeholder="Ulangi password">
                    </div>
                </div>

                <div class="pt-8 border-t border-gray-100 flex flex-col sm:flex-row gap-4">
                    <button type="submit" class="w-full sm:w-auto bg-gradient-to-r from-[#4d8a6c] to-[#6FAF90] hover:shadow-lg hover:shadow-[#6FAF90]/30 text-white px-8 py-4 rounded-2xl font-bold transition flex items-center justify-center gap-2">
                        <i class="fa-solid fa-floppy-disk"></i> Simpan Data
                    </button>
                    <a href="{{ route('admin.users.index') }}" class="w-full sm:w-auto bg-gray-100 hover:bg-gray-200 text-gray-700 px-8 py-4 rounded-2xl font-bold transition flex items-center justify-center gap-2">
                        Batal
                    </a>
                </div>
            </form>

        </div>
    </div>
</div>

@endsection
