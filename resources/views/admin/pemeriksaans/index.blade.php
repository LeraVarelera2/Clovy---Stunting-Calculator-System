@extends('layouts.admin')

@section('title', 'Data Pemeriksaan')

@section('content')

<div class="bg-white rounded-[32px] border border-gray-100 shadow-sm overflow-hidden mb-8">

    <div class="p-8 border-b border-gray-100 flex flex-col md:flex-row md:items-center justify-between gap-4">
        <div>
            <h2 class="text-xl font-bold text-gray-900">Seluruh Riwayat Pemeriksaan</h2>
            <p class="text-sm text-gray-500 mt-1">Mengelola seluruh data hasil pemeriksaan dari semua anak yang terdaftar.</p>
        </div>
        <div class="flex items-center gap-3">
            <a href="{{ route('admin.pemeriksaans.create') }}" class="bg-[#6FAF90] hover:bg-[#5a9c7d] text-white px-5 py-3 rounded-xl font-semibold transition shadow-sm flex items-center gap-2">
                <i class="fa-solid fa-plus"></i> Tambah Pemeriksaan
            </a>
        </div>
    </div>

    @if(session('success'))
        <div class="m-6 p-4 bg-green-50 border border-green-100 text-green-700 rounded-2xl font-medium flex items-center justify-between shadow-sm" id="flashMessage">
            <div class="flex items-center gap-3">
                <div class="w-8 h-8 rounded-full bg-green-200 flex items-center justify-center text-green-700 shrink-0">
                    <i class="fa-solid fa-check"></i>
                </div>
                {{ session('success') }}
            </div>
            <button type="button" onclick="document.getElementById('flashMessage').style.display='none'" class="text-green-700 hover:text-green-900">
                <i class="fa-solid fa-xmark text-xl"></i>
            </button>
        </div>
    @endif

    <div class="overflow-x-auto">
        <table class="w-full text-left">
            <thead class="bg-[#f5f7f9] text-gray-500 text-sm">
                <tr>
                    <th class="px-6 py-5 font-semibold">Nama Anak</th>
                    <th class="px-6 py-5 font-semibold">Tanggal Periksa</th>
                    <th class="px-6 py-5 font-semibold text-center">Umur</th>
                    <th class="px-6 py-5 font-semibold text-center">Tinggi (cm)</th>
                    <th class="px-6 py-5 font-semibold text-center">Berat (kg)</th>
                    <th class="px-6 py-5 font-semibold text-center">Status</th>
                    <th class="px-6 py-5 font-semibold text-center">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100 text-gray-700">
                @forelse($pemeriksaans as $periksa)
                    @php
                        $statusClass = match(true) {
                            str_contains($periksa->status_pertumbuhan, 'Sangat Stunting') => 'bg-red-100 text-red-700',
                            str_contains($periksa->status_pertumbuhan, 'Stunting') && !str_contains($periksa->status_pertumbuhan, 'Risiko') => 'bg-orange-100 text-orange-700',
                            str_contains($periksa->status_pertumbuhan, 'Risiko') => 'bg-yellow-100 text-yellow-700',
                            str_contains($periksa->status_pertumbuhan, 'Normal') => 'bg-green-100 text-green-700',
                            default => 'bg-gray-100 text-gray-600',
                        };
                    @endphp
                    <tr class="hover:bg-gray-50 transition">
                        <td class="px-6 py-5 font-bold text-gray-900">
                            {{ $periksa->balita->nama_balita ?? '-' }}
                        </td>
                        <td class="px-6 py-5">
                            {{ \Carbon\Carbon::parse($periksa->tanggal_pemeriksaan)->format('d M Y') }}
                        </td>
                        <td class="px-6 py-5 text-center">
                            {{ $periksa->umur_formatted }}
                        </td>
                        <td class="px-6 py-5 text-center font-semibold">
                            {{ $periksa->tinggi_badan }}
                        </td>
                        <td class="px-6 py-5 text-center font-semibold">
                            {{ $periksa->berat_badan ?? '-' }}
                        </td>
                        <td class="px-6 py-5 text-center">
                            <span class="inline-block px-3 py-1.5 rounded-full text-xs font-bold {{ $statusClass }}">
                                {{ $periksa->status_pertumbuhan }}
                            </span>
                        </td>
                        <td class="px-6 py-5 text-center space-x-2 whitespace-nowrap">
                            <a href="{{ route('admin.pemeriksaans.edit', $periksa->id) }}" class="inline-flex items-center gap-1.5 px-4 py-2 bg-yellow-50 text-yellow-600 rounded-xl hover:bg-yellow-100 font-bold transition">
                                <i class="fa-solid fa-pen"></i> Edit
                            </a>
                            <form action="{{ route('admin.pemeriksaans.destroy', $periksa->id) }}" method="POST" class="inline-block" id="form-delete-{{ $periksa->id }}">
                                @csrf
                                @method('DELETE')
                                <button type="button" onclick="confirmDelete('form-delete-{{ $periksa->id }}')" class="inline-flex items-center gap-1.5 px-4 py-2 bg-red-50 text-red-600 rounded-xl hover:bg-red-100 font-bold transition">
                                    <i class="fa-solid fa-trash-can"></i> Hapus
                                </button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="px-8 py-16 text-center">
                            <div class="flex flex-col items-center gap-3 text-gray-400">
                                <i class="fa-solid fa-stethoscope text-4xl"></i>
                                <p class="font-medium">Belum ada data pemeriksaan.</p>
                            </div>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

</div>

@endsection
