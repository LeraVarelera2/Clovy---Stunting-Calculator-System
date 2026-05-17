@extends('layouts.admin')

@section('title', 'Edit Pemeriksaan')

@section('content')

<div class="grid grid-cols-1 lg:grid-cols-3 gap-8 mb-8">
    <!-- Info Panel -->
    <div class="lg:col-span-1">
        <div class="bg-gradient-to-br from-yellow-500 to-yellow-400 rounded-[32px] p-8 text-white shadow-lg sticky top-32">
            <div class="w-16 h-16 bg-white/20 rounded-2xl flex items-center justify-center text-3xl mb-6 backdrop-blur-sm">
                <i class="fa-solid fa-pen-to-square"></i>
            </div>
            <h3 class="text-2xl font-bold mb-4">Edit Hasil Pemeriksaan</h3>
            <p class="text-yellow-50 leading-relaxed mb-4">
                Perbarui data hasil pemeriksaan. Status gizi akan dihitung ulang secara otomatis oleh sistem setelah Anda menyimpan.
            </p>
            <div class="bg-white/20 rounded-2xl p-4 backdrop-blur-sm">
                <p class="text-xs font-bold text-yellow-100 uppercase tracking-wider mb-2">Data Saat Ini</p>
                <p class="font-bold text-lg">{{ $pemeriksaan->balita->nama_balita ?? '-' }}</p>
                <p class="text-yellow-100 text-sm">{{ \Carbon\Carbon::parse($pemeriksaan->tanggal_pemeriksaan)->format('d M Y') }} · {{ $pemeriksaan->umur_bulan }} bulan</p>
                <p class="text-yellow-100 text-sm mt-1">Status: <span class="font-bold text-white">{{ $pemeriksaan->status_pertumbuhan }}</span></p>
            </div>
        </div>
    </div>

    <!-- Form Panel -->
    <div class="lg:col-span-2">
        <div class="bg-white rounded-[32px] border border-gray-100 shadow-sm p-8 lg:p-10">

            <div class="mb-8 border-b border-gray-100 pb-6">
                <h2 class="text-2xl font-bold text-gray-900">Form Edit Pemeriksaan</h2>
                <p class="text-gray-500 mt-2 font-medium">Ubah data yang diperlukan, lalu simpan.</p>
            </div>

            <form action="{{ route('admin.pemeriksaans.update', $pemeriksaan->id) }}" method="POST" class="space-y-6">
                @csrf
                @method('PUT')

                <div>
                    <label class="block mb-2 font-bold text-gray-700">Pilih Anak (Balita)</label>
                    <select name="balita_id" class="w-full rounded-2xl border-gray-200 focus:ring-yellow-500 focus:border-yellow-500 p-4 text-gray-700 bg-gray-50 transition" required>
                        @foreach($balitas as $balita)
                            <option value="{{ $balita->id }}" {{ old('balita_id', $pemeriksaan->balita_id) == $balita->id ? 'selected' : '' }}>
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
                    <input type="date" name="tanggal_pemeriksaan" class="w-full rounded-2xl border-gray-200 focus:ring-yellow-500 focus:border-yellow-500 p-4 text-gray-700 bg-gray-50 transition" value="{{ old('tanggal_pemeriksaan', $pemeriksaan->tanggal_pemeriksaan) }}" max="{{ date('Y-m-d') }}">
                    @error('tanggal_pemeriksaan')
                        <p class="text-red-500 text-sm mt-2 font-medium">{{ $message }}</p>
                    @enderror
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label class="block mb-2 font-bold text-gray-700">Tinggi Badan (cm)</label>
                        <input type="number" name="tinggi_badan" step="0.1" class="w-full rounded-2xl border-gray-200 focus:ring-yellow-500 focus:border-yellow-500 p-4 text-gray-700 bg-gray-50 transition" value="{{ old('tinggi_badan', $pemeriksaan->tinggi_badan) }}">
                        @error('tinggi_badan')
                            <p class="text-red-500 text-sm mt-2 font-medium">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label class="block mb-2 font-bold text-gray-700">Berat Badan (kg) <span class="text-gray-400 font-normal text-xs">- Opsional</span></label>
                        <input type="number" name="berat_badan" step="0.1" class="w-full rounded-2xl border-gray-200 focus:ring-yellow-500 focus:border-yellow-500 p-4 text-gray-700 bg-gray-50 transition" value="{{ old('berat_badan', $pemeriksaan->berat_badan) }}">
                        @error('berat_badan')
                            <p class="text-red-500 text-sm mt-2 font-medium">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <div class="pt-8 border-t border-gray-100 flex flex-col sm:flex-row gap-4">
                    <button type="submit" class="w-full sm:w-auto bg-gradient-to-r from-yellow-500 to-yellow-400 hover:shadow-lg hover:shadow-yellow-500/30 text-white px-8 py-4 rounded-2xl font-bold transition flex items-center justify-center gap-2">
                        <i class="fa-solid fa-floppy-disk"></i> Simpan Perubahan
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
