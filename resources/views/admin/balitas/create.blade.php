@extends('layouts.admin')

@section('title', 'Tambah Data Anak')

@section('content')

<div class="grid grid-cols-1 lg:grid-cols-3 gap-8 mb-8">
    <!-- Info Panel -->
    <div class="lg:col-span-1">
        <div class="bg-gradient-to-br from-[#4d8a6c] to-[#6FAF90] rounded-[32px] p-8 text-white shadow-lg sticky top-32">
            <div class="w-16 h-16 bg-white/20 rounded-2xl flex items-center justify-center text-3xl mb-6 backdrop-blur-sm">
                <i class="fa-solid fa-child-reaching"></i>
            </div>
            <h3 class="text-2xl font-bold mb-4">Pendaftaran Anak (Admin)</h3>
            <p class="text-white/80 leading-relaxed mb-6">
                Tambahkan data anak dan pastikan Anda menghubungkannya dengan akun orang tua/wali yang tepat.
            </p>
            <ul class="space-y-4 text-white/90 text-sm font-medium">
                <li class="flex items-start gap-3">
                    <i class="fa-solid fa-circle-check mt-1"></i> 
                    <span>Pilih pengguna (orang tua) yang telah terdaftar.</span>
                </li>
            </ul>
        </div>
    </div>

    <!-- Form Panel -->
    <div class="lg:col-span-2">
        <div class="bg-white rounded-[32px] border border-gray-100 shadow-sm p-8 lg:p-10">

            <div class="mb-8 border-b border-gray-100 pb-6">
                <h2 class="text-2xl font-bold text-gray-900">
                    Form Data Anak Baru
                </h2>
                <p class="text-gray-500 mt-2 font-medium">
                    Silakan isi formulir di bawah ini dengan lengkap.
                </p>
            </div>

            <form action="{{ route('admin.balitas.store') }}" method="POST" class="space-y-6">
                @csrf

                <div>
                    <label class="block mb-2 font-bold text-gray-700">Pilih Orang Tua / Wali</label>
                    <select name="user_id" class="w-full rounded-2xl border-gray-200 focus:ring-[#6FAF90] focus:border-[#6FAF90] p-4 text-gray-700 bg-gray-50 transition" required>
                        <option value="">-- Pilih Pengguna --</option>
                        @foreach($users as $user)
                            <option value="{{ $user->id }}" {{ old('user_id') == $user->id ? 'selected' : '' }}>
                                {{ $user->name }} ({{ $user->email }})
                            </option>
                        @endforeach
                    </select>
                    @error('user_id')
                        <p class="text-red-500 text-sm mt-2 font-medium">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label class="block mb-2 font-bold text-gray-700">Nama Lengkap Anak</label>
                    <input type="text" name="nama_balita" class="w-full rounded-2xl border-gray-200 focus:ring-[#6FAF90] focus:border-[#6FAF90] p-4 text-gray-700 bg-gray-50 transition" placeholder="Contoh: Budi Santoso" value="{{ old('nama_balita') }}">
                    @error('nama_balita')
                        <p class="text-red-500 text-sm mt-2 font-medium">{{ $message }}</p>
                    @enderror
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label class="block mb-2 font-bold text-gray-700">Jenis Kelamin</label>
                        <select name="jenis_kelamin" class="w-full rounded-2xl border-gray-200 focus:ring-[#6FAF90] focus:border-[#6FAF90] p-4 text-gray-700 bg-gray-50 transition">
                            <option value="">Pilih Jenis Kelamin</option>
                            <option value="L" {{ old('jenis_kelamin') == 'L' ? 'selected' : '' }}>Laki-laki</option>
                            <option value="P" {{ old('jenis_kelamin') == 'P' ? 'selected' : '' }}>Perempuan</option>
                        </select>
                        @error('jenis_kelamin')
                            <p class="text-red-500 text-sm mt-2 font-medium">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label class="block mb-2 font-bold text-gray-700">Tanggal Lahir</label>
                        <input type="date" name="tanggal_lahir" class="w-full rounded-2xl border-gray-200 focus:ring-[#6FAF90] focus:border-[#6FAF90] p-4 text-gray-700 bg-gray-50 transition" value="{{ old('tanggal_lahir') }}">
                        @error('tanggal_lahir')
                            <p class="text-red-500 text-sm mt-2 font-medium">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <div class="pt-8 border-t border-gray-100 flex flex-col sm:flex-row gap-4">
                    <button type="submit" class="w-full sm:w-auto bg-gradient-to-r from-[#4d8a6c] to-[#6FAF90] hover:shadow-lg hover:shadow-[#6FAF90]/30 text-white px-8 py-4 rounded-2xl font-bold transition flex items-center justify-center gap-2">
                        <i class="fa-solid fa-floppy-disk"></i> Simpan Data Anak
                    </button>
                    <a href="{{ route('admin.balitas.index') }}" class="w-full sm:w-auto bg-gray-100 hover:bg-gray-200 text-gray-700 px-8 py-4 rounded-2xl font-bold transition flex items-center justify-center gap-2">
                        Batal
                    </a>
                </div>
            </form>

        </div>
    </div>
</div>

@endsection
