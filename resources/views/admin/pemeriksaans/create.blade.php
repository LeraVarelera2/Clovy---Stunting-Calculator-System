@extends('layouts.admin')

@section('title', 'Tambah Pemeriksaan')

@section('content')

<div class="grid grid-cols-1 lg:grid-cols-3 gap-8 mb-8">
    <!-- Info Panel -->
    <div class="lg:col-span-1">
        <div class="bg-gradient-to-br from-[#4d8a6c] to-[#6FAF90] rounded-[32px] p-8 text-white shadow-lg sticky top-32">
            <div class="w-16 h-16 bg-white/20 rounded-2xl flex items-center justify-center text-3xl mb-6 backdrop-blur-sm">
                <i class="fa-solid fa-stethoscope"></i>
            </div>
            <h3 class="text-2xl font-bold mb-4">Catat Pemeriksaan Baru</h3>
            <p class="text-white/80 leading-relaxed mb-6">
                Masukkan hasil pengukuran tinggi dan berat badan anak. Sistem akan otomatis menghitung umur dan menentukan status gizi berdasarkan standar WHO.
            </p>
            <ul class="space-y-4 text-white/90 text-sm font-medium">
                <li class="flex items-start gap-3">
                    <i class="fa-solid fa-circle-check mt-1"></i>
                    <span>Umur anak dihitung otomatis dari tanggal lahir ke tanggal periksa.</span>
                </li>
                <li class="flex items-start gap-3">
                    <i class="fa-solid fa-circle-check mt-1"></i>
                    <span>Status gizi (Normal/Stunting) ditentukan otomatis oleh sistem.</span>
                </li>
            </ul>
        </div>
    </div>

    <!-- Form Panel -->
    <div class="lg:col-span-2">
        <div class="bg-white rounded-[32px] border border-gray-100 shadow-sm p-8 lg:p-10">

            <div class="mb-8 border-b border-gray-100 pb-6">
                <h2 class="text-2xl font-bold text-gray-900">Form Pemeriksaan Baru</h2>
                <p class="text-gray-500 mt-2 font-medium">Silakan isi formulir di bawah ini dengan lengkap.</p>
            </div>

            <form action="{{ route('admin.pemeriksaans.store') }}" method="POST" class="space-y-6">
                @csrf

                <div>
                    <label class="block mb-2 font-bold text-gray-700">Pilih Anak (Balita)</label>
                    <select name="balita_id" class="w-full rounded-2xl border-gray-200 focus:ring-[#6FAF90] focus:border-[#6FAF90] p-4 text-gray-700 bg-gray-50 transition" required>
                        <option value="">-- Pilih Anak --</option>
                        @foreach($balitas as $balita)
                            <option value="{{ $balita->id }}" {{ old('balita_id') == $balita->id ? 'selected' : '' }}>
                                {{ $balita->nama_balita }} ({{ $balita->jenis_kelamin == 'L' ? 'Laki-laki' : 'Perempuan' }} · {{ $balita->user->name ?? '-' }})
                            </option>
                        @endforeach
                    </select>
                    @error('balita_id')
                        <p class="text-red-500 text-sm mt-2 font-medium">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label class="block mb-2 font-bold text-gray-700">Tanggal Pemeriksaan</label>
                    <input type="date" name="tanggal_pemeriksaan" class="w-full rounded-2xl border-gray-200 focus:ring-[#6FAF90] focus:border-[#6FAF90] p-4 text-gray-700 bg-gray-50 transition" value="{{ old('tanggal_pemeriksaan', date('Y-m-d')) }}" max="{{ date('Y-m-d') }}">
                    @error('tanggal_pemeriksaan')
                        <p class="text-red-500 text-sm mt-2 font-medium">{{ $message }}</p>
                    @enderror
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label class="block mb-2 font-bold text-gray-700">Tinggi Badan (cm)</label>
                        <input type="number" name="tinggi_badan" step="0.1" class="w-full rounded-2xl border-gray-200 focus:ring-[#6FAF90] focus:border-[#6FAF90] p-4 text-gray-700 bg-gray-50 transition" placeholder="Contoh: 75.5" value="{{ old('tinggi_badan') }}">
                        @error('tinggi_badan')
                            <p class="text-red-500 text-sm mt-2 font-medium">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label class="block mb-2 font-bold text-gray-700">Berat Badan (kg) <span class="text-gray-400 font-normal text-xs">- Opsional</span></label>
                        <input type="number" name="berat_badan" step="0.1" class="w-full rounded-2xl border-gray-200 focus:ring-[#6FAF90] focus:border-[#6FAF90] p-4 text-gray-700 bg-gray-50 transition" placeholder="Contoh: 9.2" value="{{ old('berat_badan') }}">
                        @error('berat_badan')
                            <p class="text-red-500 text-sm mt-2 font-medium">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <div class="pt-8 border-t border-gray-100 flex flex-col sm:flex-row gap-4">
                    <button type="submit" class="w-full sm:w-auto bg-gradient-to-r from-[#4d8a6c] to-[#6FAF90] hover:shadow-lg hover:shadow-[#6FAF90]/30 text-white px-8 py-4 rounded-2xl font-bold transition flex items-center justify-center gap-2">
                        <i class="fa-solid fa-floppy-disk"></i> Simpan Hasil Pemeriksaan
                    </button>
                    <a href="{{ route('admin.pemeriksaans.index') }}" class="w-full sm:w-auto bg-gray-100 hover:bg-gray-200 text-gray-700 px-8 py-4 rounded-2xl font-bold transition flex items-center justify-center gap-2">
                        Batal
                    </a>
                </div>
            </form>

        </div>
    </div>
</div>

@endsection
