@extends('layouts.app')

@section('title', 'Edit Pemeriksaan')

@section('content')

<div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
    <!-- Info Panel -->
    <div class="lg:col-span-1">
        <div class="bg-gradient-to-br from-yellow-500 to-yellow-400 rounded-[32px] p-8 text-white shadow-lg sticky top-32">
            <div class="w-16 h-16 bg-white/20 rounded-2xl flex items-center justify-center text-3xl mb-6 backdrop-blur-sm">
                <i class="fa-solid fa-pen-to-square"></i>
            </div>
            <h3 class="text-2xl font-bold mb-4">Profil Anak</h3>
            
            <div class="space-y-4 mb-6 text-yellow-50">
                <div>
                    <p class="text-xs text-yellow-100 uppercase tracking-wider font-bold mb-1">Nama Lengkap</p>
                    <p class="font-bold text-lg">{{ $balita->nama_balita }}</p>
                </div>
                <div>
                    <p class="text-xs text-yellow-100 uppercase tracking-wider font-bold mb-1">Status Saat Ini</p>
                    <p class="font-bold">{{ $pemeriksaan->status_pertumbuhan }}</p>
                </div>
                @if(!empty($pemeriksaan->rekomendasi))
                    <div>
                        <p class="text-xs text-yellow-100 uppercase tracking-wider font-bold mb-1">Rekomendasi Sebelumnya</p>
                        <p class="text-sm font-medium leading-relaxed">{{ $pemeriksaan->rekomendasi }}</p>
                    </div>
                @endif
            </div>

            <div class="pt-6 border-t border-white/20">
                <p class="text-yellow-50 text-sm leading-relaxed">
                    Perbarui data jika terdapat kesalahan saat pengisian awal. Z-Score akan dihitung ulang secara otomatis.
                </p>
            </div>
        </div>
    </div>

    <!-- Form Panel -->
    <div class="lg:col-span-2">
        <div class="bg-white rounded-[32px] border border-gray-100 shadow-sm p-8 lg:p-10">

            <div class="mb-8 border-b border-gray-100 pb-6">
                <h2 class="text-2xl font-bold text-gray-900">
                    Edit Data Pemeriksaan
                </h2>
                <p class="text-gray-500 mt-2 font-medium">
                    Perbarui data pengukuran tinggi dan berat badan anak.
                </p>
            </div>

            <form action="{{ route('pemeriksaans.update', [$balita->id, $pemeriksaan->id]) }}" method="POST" class="space-y-6">
                @csrf
                @method('PUT')

                <div>
                    <label class="block mb-2 font-bold text-gray-700">Tanggal Pemeriksaan</label>
                    <input type="date" name="tanggal_pemeriksaan" value="{{ old('tanggal_pemeriksaan', $pemeriksaan->tanggal_pemeriksaan) }}" class="w-full rounded-2xl border-gray-200 focus:ring-yellow-500 focus:border-yellow-500 p-4 text-gray-700 bg-gray-50 transition" required>
                    @error('tanggal_pemeriksaan')
                        <p class="text-red-500 text-sm mt-2 font-medium">{{ $message }}</p>
                    @enderror
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label class="block mb-2 font-bold text-gray-700">Tinggi Badan <span class="text-sm font-medium text-gray-400">(cm)</span></label>
                        <input type="number" step="0.01" name="tinggi_badan" value="{{ old('tinggi_badan', $pemeriksaan->tinggi_badan) }}" class="w-full rounded-2xl border-gray-200 focus:ring-yellow-500 focus:border-yellow-500 p-4 text-gray-700 bg-gray-50 transition" required>
                        @error('tinggi_badan')
                            <p class="text-red-500 text-sm mt-2 font-medium">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label class="block mb-2 font-bold text-gray-700">Berat Badan <span class="text-sm font-medium text-gray-400">(kg) - Opsional</span></label>
                        <input type="number" step="0.01" name="berat_badan" value="{{ old('berat_badan', $pemeriksaan->berat_badan) }}" class="w-full rounded-2xl border-gray-200 focus:ring-yellow-500 focus:border-yellow-500 p-4 text-gray-700 bg-gray-50 transition">
                        @error('berat_badan')
                            <p class="text-red-500 text-sm mt-2 font-medium">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <div class="pt-8 border-t border-gray-100 flex flex-col sm:flex-row gap-4">
                    <button type="submit" class="w-full sm:w-auto bg-gradient-to-r from-yellow-500 to-yellow-400 hover:shadow-lg hover:shadow-yellow-500/30 text-white px-8 py-4 rounded-2xl font-bold transition flex items-center justify-center gap-2">
                        <i class="fa-solid fa-floppy-disk"></i> Simpan Perubahan
                    </button>
                    <a href="{{ route('balitas.show', $balita->id) }}" class="w-full sm:w-auto bg-gray-100 hover:bg-gray-200 text-gray-700 px-8 py-4 rounded-2xl font-bold transition flex items-center justify-center gap-2">
                        Batal
                    </a>
                </div>
            </form>

        </div>
    </div>
</div>

@endsection

