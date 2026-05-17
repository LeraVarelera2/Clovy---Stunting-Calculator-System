@extends('layouts.app')

@section('title', 'Data Balita')

@section('content')

<div class="bg-white rounded-[32px] border border-gray-100 shadow-sm overflow-hidden">
    
    <div class="p-8 border-b border-gray-100 flex flex-col md:flex-row md:items-center justify-between gap-4">
        <div>
            <h2 class="text-xl font-bold text-gray-900">Daftar Anak (Balita)</h2>
            <p class="text-sm text-gray-500 mt-1">Mengelola data balita Anda.</p>
        </div>
        <div class="flex items-center gap-3">
            <button onclick="downloadPDF()" class="bg-white border-2 border-gray-200 hover:border-gray-300 text-gray-700 px-5 py-3 rounded-xl font-semibold transition shadow-sm flex items-center gap-2">
                <i class="fa-solid fa-file-pdf text-red-500"></i> Laporan PDF
            </button>
            <a href="{{ route('balitas.create') }}" class="bg-[#6FAF90] hover:bg-[#5a9c7d] text-white px-5 py-3 rounded-xl font-semibold transition shadow-sm flex items-center gap-2">
                <i class="fa-solid fa-plus"></i> Tambah Balita
            </a>
        </div>
    </div>

    <!-- Filter & Search Section -->
    <div class="px-8 py-5 border-b border-gray-100 bg-gray-50/50 flex flex-col md:flex-row gap-4 items-center justify-between">
        <!-- Pencarian Kiri -->
        <div class="relative w-full md:w-64">
            <div class="absolute inset-y-0 left-0 flex items-center pl-3 pointer-events-none text-gray-400">
                <i class="fa-solid fa-magnifying-glass"></i>
            </div>
            <input type="text" id="searchName" onkeyup="filterTable()" class="bg-white border border-gray-200 text-gray-900 text-sm rounded-xl focus:ring-[#6FAF90] focus:border-[#6FAF90] block w-full pl-10 pr-4 py-2.5 shadow-sm" placeholder="Cari nama balita...">
        </div>
        
        <!-- Filter Kanan -->
        <div class="flex flex-col sm:flex-row items-center gap-3 w-full md:w-auto">
            <select id="filterGender" class="bg-white border border-gray-200 text-gray-700 text-sm rounded-xl focus:ring-[#6FAF90] focus:border-[#6FAF90] block w-full sm:w-48 pr-12 pl-4 py-2.5 shadow-sm" onchange="filterTable()">
                <option value="">Semua Kelamin</option>
                <option value="Laki-laki">Laki-laki</option>
                <option value="Perempuan">Perempuan</option>
            </select>
            <select id="filterStatus" class="bg-white border border-gray-200 text-gray-700 text-sm rounded-xl focus:ring-[#6FAF90] focus:border-[#6FAF90] block w-full sm:w-56 pr-12 pl-4 py-2.5 shadow-sm" onchange="filterTable()">
                <option value="">Semua Status Gizi</option>
                <option value="Sangat Stunting">Sangat Stunting</option>
                <option value="Stunting">Stunting</option>
                <option value="Risiko Stunting">Risiko Stunting</option>
                <option value="Normal">Normal</option>
                <option value="-">-</option>
            </select>
        </div>
    </div>

    @if(session('success'))
        <div class="m-6 p-4 bg-green-50 border border-green-100 text-green-700 rounded-2xl font-medium flex items-center justify-between shadow-sm" id="flashMessage">
            <div class="flex items-center gap-3">
                <div class="w-8 h-8 rounded-full bg-green-200 flex items-center justify-center text-green-700 shrink-0"><i class="fa-solid fa-check"></i></div>
                {{ session('success') }}
            </div>
            <button type="button" onclick="document.getElementById('flashMessage').style.display='none'" class="text-green-700 hover:text-green-900">
                <i class="fa-solid fa-xmark text-xl"></i>
            </button>
        </div>
    @endif

    <div class="overflow-x-auto" id="tableContainer">
        <table class="w-full text-left" id="balitaTable">
            <thead class="bg-[#f5f7f9] text-gray-500 text-sm">
                <tr>
                    <th class="px-8 py-5 font-semibold rounded-tl-3xl">Nama Balita</th>
                    <th class="px-8 py-5 font-semibold">Jenis Kelamin</th>
                    <th class="px-8 py-5 font-semibold">Tanggal Lahir</th>
                    <th class="px-8 py-5 font-semibold">Status Gizi Terakhir</th>
                    <th class="px-8 py-5 font-semibold text-center rounded-tr-3xl action-col">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100 text-gray-700">
                @forelse($balitas as $balita)
                    @php
                        $latestPemeriksaan = $balita->pemeriksaans->sortByDesc('tanggal_pemeriksaan')->first();
                        $statusTerakhir = $latestPemeriksaan ? $latestPemeriksaan->status_pertumbuhan : '-';
                        
                        $statusBadge = match(true) {
                            $statusTerakhir === 'Sangat Stunting' => 'text-red-800 bg-red-100 border-red-300',
                            $statusTerakhir === 'Stunting' => 'text-orange-800 bg-orange-100 border-orange-300',
                            $statusTerakhir === 'Risiko Stunting' => 'text-yellow-800 bg-yellow-100 border-yellow-300',
                            $statusTerakhir === 'Normal' => 'text-green-800 bg-green-100 border-green-300',
                            default => 'text-gray-700 bg-gray-100 border-gray-300',
                        };
                    @endphp
                    <tr class="hover:bg-gray-50 transition balita-row">
                        <td class="px-8 py-5 font-bold text-gray-900 col-name">
                            {{ $balita->nama_balita }}
                        </td>
                        <td class="px-8 py-5 col-gender">
                            {{ $balita->jenis_kelamin == 'L' ? 'Laki-laki' : 'Perempuan' }}
                        </td>
                        <td class="px-8 py-5">
                            {{ \Carbon\Carbon::parse($balita->tanggal_lahir)->format('d M Y') }}
                        </td>
                        <td class="px-8 py-5 col-status">
                            <span class="inline-flex px-3 py-1 border rounded-lg text-sm font-extrabold {{ $statusBadge }}">
                                {{ $statusTerakhir }}
                            </span>
                        </td>
                        <td class="px-8 py-5 text-center space-x-2 action-col">
                            <a href="{{ route('balitas.show', $balita->id) }}" class="inline-flex items-center gap-1.5 px-4 py-2 bg-blue-50 text-blue-600 rounded-xl hover:bg-blue-100 font-bold transition" title="Pemeriksaan & Detail">
                                <i class="fa-solid fa-notes-medical"></i> <span class="hidden md:inline">Detail Pemeriksaan</span>
                            </a>
                            <a href="{{ route('balitas.edit', $balita->id) }}" class="inline-flex items-center gap-1.5 px-4 py-2 bg-yellow-50 text-yellow-600 rounded-xl hover:bg-yellow-100 font-bold transition" title="Edit">
                                <i class="fa-solid fa-pen"></i> <span class="hidden xl:inline">Edit</span>
                            </a>
                            <form action="{{ route('balitas.destroy', $balita->id) }}" method="POST" class="inline-block" id="form-delete-{{ $balita->id }}">
                                @csrf
                                @method('DELETE')
                                <button type="button" onclick="confirmDelete('form-delete-{{ $balita->id }}')" class="inline-flex items-center gap-1.5 px-4 py-2 bg-red-50 text-red-600 rounded-xl hover:bg-red-100 font-bold transition" title="Hapus">
                                    <i class="fa-solid fa-trash-can"></i> <span class="hidden xl:inline">Hapus</span>
                                </button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="px-8 py-10 text-center text-gray-500">
                            Belum ada data balita. Silakan tambahkan data baru.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

</div>

<style>
    @media print {
        /* Hide UI elements not meant for printing */
        nav, footer, .mb-8, .border-b.flex, .flex.items-center.gap-3, a[href], button {
            display: none !important;
        }
        
        /* Adjust body and main container for printing */
        body, main {
            margin: 0 !important;
            padding: 0 !important;
            background-color: white !important;
        }

        /* Ensure table is visible and formatted nicely */
        .bg-white.rounded-\[32px\] {
            box-shadow: none !important;
            border: none !important;
            border-radius: 0 !important;
        }
        
        #tableContainer {
            overflow: visible !important;
            width: 100% !important;
        }
        
        /* Hide the Actions column */
        .action-col {
            display: none !important;
        }

        /* Set page to landscape */
        @page {
            size: landscape;
            margin: 1cm;
        }
    }
</style>

<script>
    function filterTable() {
        const searchInput = document.getElementById('searchName').value.toLowerCase();
        const genderFilter = document.getElementById('filterGender').value;
        const statusFilter = document.getElementById('filterStatus').value;
        
        const rows = document.querySelectorAll('.balita-row');
        
        rows.forEach(row => {
            const name = row.querySelector('.col-name').textContent.toLowerCase();
            const gender = row.querySelector('.col-gender').textContent.trim();
            const status = row.querySelector('.col-status').textContent.trim();
            
            const matchName = name.includes(searchInput);
            const matchGender = genderFilter === "" || gender === genderFilter;
            const matchStatus = statusFilter === "" || status === statusFilter;
            
            if (matchName && matchGender && matchStatus) {
                row.style.display = '';
            } else {
                row.style.display = 'none';
            }
        });
    }

    function downloadPDF() {
        window.print();
    }
</script>

@endsection