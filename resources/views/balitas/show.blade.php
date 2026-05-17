@extends('layouts.app')

@section('title', 'Detail Pertumbuhan Anak')

@section('content')

<div class="bg-white rounded-[2.5rem] border border-gray-100 shadow-sm p-8 lg:p-12 mb-8 relative overflow-hidden">
    <!-- Decorative -->
    <div class="absolute -right-20 -top-20 w-64 h-64 bg-gradient-to-br from-[#6FAF90]/20 to-transparent rounded-full mix-blend-multiply blur-3xl z-0"></div>

    <div class="relative z-10 flex flex-col md:flex-row justify-between items-start md:items-center mb-10 border-b border-gray-100 pb-8">
        <div class="flex items-center gap-6">
            <div class="w-20 h-20 rounded-[1.5rem] bg-gradient-to-br from-blue-50 to-blue-100 flex items-center justify-center text-blue-500 shadow-inner border border-blue-200/50">
                <i class="fa-solid fa-child-reaching text-4xl"></i>
            </div>
            <div>
                <h2 class="text-3xl font-extrabold text-gray-900 tracking-tight">
                    {{ $balita->nama_balita }}
                </h2>
                <div class="flex items-center gap-3 mt-2 text-sm font-semibold text-gray-500">
                    <span class="flex items-center gap-1.5"><i class="fa-solid fa-venus-mars"></i> {{ $balita->jenis_kelamin == 'L' ? 'Laki-laki' : 'Perempuan' }}</span>
                    <span>&bull;</span>
                    <span class="flex items-center gap-1.5"><i class="fa-solid fa-cake-candles"></i> {{ \Carbon\Carbon::parse($balita->tanggal_lahir)->format('d M Y') }}</span>
                </div>
            </div>
        </div>

        <div class="mt-6 md:mt-0">
            <a href="{{ route('balitas.edit', $balita->id) }}" class="inline-flex items-center gap-2 bg-white border-2 border-gray-200 hover:border-[#6FAF90] hover:text-[#6FAF90] text-gray-700 px-6 py-3 rounded-2xl font-bold transition-all shadow-sm hover:shadow-md">
                <i class="fa-solid fa-pen-to-square"></i> Edit Profil Anak
            </a>
        </div>
    </div>

    @if(session('success'))
        <div class="mb-8 p-5 bg-green-50 border border-green-100 text-green-700 rounded-2xl font-bold flex items-center justify-between shadow-sm" id="flashMessage">
            <div class="flex items-center gap-3">
                <div class="w-8 h-8 rounded-full bg-green-200 flex items-center justify-center text-green-700 shrink-0"><i class="fa-solid fa-check"></i></div>
                {{ session('success') }}
            </div>
            <button type="button" onclick="document.getElementById('flashMessage').style.display='none'" class="text-green-700 hover:text-green-900">
                <i class="fa-solid fa-xmark text-xl"></i>
            </button>
        </div>
    @endif

    <div class="grid md:grid-cols-2 lg:grid-cols-4 gap-6 mb-12 relative z-10">
        @php
            $latestPemeriksaan = $balita->pemeriksaans->sortByDesc('tanggal_pemeriksaan')->first();
            $umurSekarang = $latestPemeriksaan ? $latestPemeriksaan->umur_formatted : $balita->usia;
            $statusTerakhir = $latestPemeriksaan ? $latestPemeriksaan->status_pertumbuhan : 'Belum Diperiksa';
            
            $statusBadge = match(true) {
                $statusTerakhir === 'Sangat Stunting' => 'bg-red-100 text-red-800 border border-red-300',
                $statusTerakhir === 'Stunting' => 'bg-orange-100 text-orange-800 border border-orange-300',
                $statusTerakhir === 'Risiko Stunting' => 'bg-yellow-100 text-yellow-800 border border-yellow-300',
                $statusTerakhir === 'Normal' => 'bg-green-100 text-green-800 border border-green-300',
                default => 'bg-gray-100 text-gray-700 border border-gray-300',
            };
        @endphp

        <div class="bg-gray-50 rounded-3xl p-6 border border-gray-100 relative overflow-hidden group">
            <div class="absolute -right-4 -top-4 w-16 h-16 bg-blue-100 rounded-full z-0 transition-transform group-hover:scale-150 duration-500 opacity-50"></div>
            <div class="relative z-10">
                <p class="text-sm font-bold text-gray-400 uppercase tracking-wider mb-2">Usia Saat Ini</p>
                <h3 class="text-3xl font-extrabold text-gray-900">{{ $umurSekarang }}</h3>
            </div>
        </div>

        <div class="bg-gray-50 rounded-3xl p-6 border border-gray-100 relative overflow-hidden group">
            <div class="absolute -right-4 -top-4 w-16 h-16 bg-purple-100 rounded-full z-0 transition-transform group-hover:scale-150 duration-500 opacity-50"></div>
            <div class="relative z-10">
                <p class="text-sm font-bold text-gray-400 uppercase tracking-wider mb-2">Tinggi Terakhir</p>
                <h3 class="text-3xl font-extrabold text-gray-900">{{ $latestPemeriksaan ? number_format((float)$latestPemeriksaan->tinggi_badan, 1, ',', '.') . ' cm' : '-' }}</h3>
            </div>
        </div>

        <div class="bg-gray-50 rounded-3xl p-6 border border-gray-100 relative overflow-hidden group">
            <div class="absolute -right-4 -top-4 w-16 h-16 bg-green-100 rounded-full z-0 transition-transform group-hover:scale-150 duration-500 opacity-50"></div>
            <div class="relative z-10">
                <p class="text-sm font-bold text-gray-400 uppercase tracking-wider mb-2">Status Gizi</p>
                <div class="inline-flex px-3 py-1 mt-1 rounded-lg text-sm font-extrabold {{ $statusBadge }}">
                    {{ $statusTerakhir }}
                </div>
            </div>
        </div>

        <div class="bg-gray-50 rounded-3xl p-6 border border-gray-100 relative overflow-hidden group">
            <div class="absolute -right-4 -top-4 w-16 h-16 bg-orange-100 rounded-full z-0 transition-transform group-hover:scale-150 duration-500 opacity-50"></div>
            <div class="relative z-10">
                <p class="text-sm font-bold text-gray-400 uppercase tracking-wider mb-2">Total Riwayat</p>
                <h3 class="text-3xl font-extrabold text-gray-900">{{ $balita->pemeriksaans->count() }} <span class="text-lg text-gray-500 font-medium">Kali</span></h3>
            </div>
        </div>
    </div>

    <!-- Grafik Pertumbuhan -->
    <div class="bg-gray-900 rounded-[2rem] p-8 lg:p-10 border border-gray-800 shadow-xl relative overflow-hidden z-10">
        <!-- Grid Pattern Overlay -->
        <div class="absolute inset-0 opacity-[0.03]" style="background-image: radial-gradient(white 2px, transparent 2px); background-size: 30px 30px;"></div>
        
        <div class="relative z-10 flex flex-col md:flex-row justify-between items-start md:items-center mb-8">
            <div>
                <h3 class="text-2xl font-extrabold text-white">Kurva Tinggi Badan (vs Usia)</h3>
                <p class="text-gray-400 font-medium mt-1">Pemantauan tren pertumbuhan anak berdasarkan hasil pengukuran.</p>
            </div>
            @if($balita->pemeriksaans->count() > 0)
            <div class="mt-4 md:mt-0 flex items-center gap-3 bg-gray-800 px-4 py-2 rounded-xl border border-gray-700">
                <span class="w-3 h-3 rounded-full bg-[#4ade80] shadow-[0_0_10px_#4ade80]"></span>
                <span class="text-sm font-bold text-gray-300">Garis Pertumbuhan Anak</span>
            </div>
            @endif
        </div>
        
        <div class="h-96 w-full relative z-10 bg-gray-900/50 rounded-2xl border border-gray-800/50 p-4 backdrop-blur-sm">
            @if($balita->pemeriksaans->count() > 0)
                <canvas id="growthChart"></canvas>
            @else
                <div class="flex flex-col h-full items-center justify-center text-center">
                    <div class="w-20 h-20 rounded-full bg-gray-800 flex items-center justify-center text-gray-600 mb-4">
                        <i class="fa-solid fa-chart-line text-3xl"></i>
                    </div>
                    <p class="text-gray-400 font-bold text-lg">Data Belum Tersedia</p>
                    <p class="text-gray-500 text-sm mt-1 max-w-sm">Tambahkan riwayat pemeriksaan pertama anak Anda untuk melihat grafik pertumbuhannya di sini.</p>
                </div>
            @endif
        </div>
    </div>
</div>

<!-- Riwayat Table Section -->
<div class="bg-white rounded-[2.5rem] border border-gray-100 shadow-sm p-8 lg:p-12">
    <div class="flex flex-col md:flex-row justify-between items-start md:items-center mb-8 gap-4">
        <div>
            <h2 class="text-2xl font-extrabold text-gray-900">Buku Riwayat Pengukuran</h2>
            <p class="text-gray-500 font-medium mt-1">Daftar lengkap hasil pemeriksaan dari waktu ke waktu.</p>
        </div>
        <div class="flex flex-col sm:flex-row items-center gap-4 w-full md:w-auto">
            <div class="relative w-full sm:w-64">
                <div class="absolute inset-y-0 left-0 flex items-center pl-3 pointer-events-none text-gray-400">
                    <i class="fa-solid fa-magnifying-glass"></i>
                </div>
                <input type="text" id="searchRiwayat" onkeyup="filterRiwayat()" class="bg-gray-50 border border-gray-200 text-gray-900 text-sm rounded-xl focus:ring-[#6FAF90] focus:border-[#6FAF90] block w-full pl-10 p-2.5 transition" placeholder="Cari tanggal atau usia...">
            </div>
            <a href="{{ route('pemeriksaans.create', $balita->id) }}" class="bg-gradient-to-r from-[#4d8a6c] to-[#6FAF90] hover:shadow-lg hover:shadow-[#6FAF90]/30 hover:-translate-y-0.5 text-white px-6 py-2.5 rounded-xl font-bold transition-all flex items-center gap-2 whitespace-nowrap w-full sm:w-auto justify-center">
                <i class="fa-solid fa-plus"></i> Catat Hasil Baru
            </a>
        </div>
    </div>

    <div class="bg-[#fafbfc] rounded-[2rem] border border-gray-100 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead class="bg-gray-100/50 text-gray-500 text-[13px] uppercase tracking-widest">
                    <tr>
                        <th class="px-8 py-5 font-bold border-b border-gray-200">Tanggal</th>
                        <th class="px-8 py-5 font-bold border-b border-gray-200">Usia (Bulan)</th>
                        <th class="px-8 py-5 font-bold border-b border-gray-200">Tinggi / Panjang</th>
                        <th class="px-8 py-5 font-bold border-b border-gray-200">Status WHO</th>
                        <th class="px-8 py-5 font-bold border-b border-gray-200 text-right">Manajemen</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100 text-gray-700">
                    @php
                        $riwayat = $balita->pemeriksaans->sortByDesc('tanggal_pemeriksaan');
                    @endphp
                    @forelse($riwayat as $p)
                        <tr class="hover:bg-white transition-colors group riwayat-row">
                            <td class="px-8 py-5 font-bold text-gray-900 col-tanggal">
                                <div class="flex items-center gap-3">
                                    <div class="w-10 h-10 rounded-xl bg-blue-50 flex items-center justify-center text-blue-500 group-hover:bg-blue-500 group-hover:text-white transition-colors">
                                        <i class="fa-regular fa-calendar"></i>
                                    </div>
                                    {{ \Carbon\Carbon::parse($p->tanggal_pemeriksaan)->format('d M Y') }}
                                </div>
                            </td>
                            <td class="px-8 py-5 font-semibold text-gray-600 col-usia">{{ $p->umur_formatted }}</td>
                            <td class="px-8 py-5">
                                <span class="text-xl font-extrabold text-gray-900">{{ number_format((float)$p->tinggi_badan, 1, ',', '.') }}</span> <span class="text-gray-400 font-bold text-sm">cm</span>
                            </td>
                            <td class="px-8 py-5">
                                @php
                                    $status = $p->status_pertumbuhan;
                                    $badge = match(true) {
                                        $status === 'Sangat Stunting' => ['bg-red-100','text-red-800', 'border border-red-300'],
                                        $status === 'Stunting' => ['bg-orange-100','text-orange-800', 'border border-orange-300'],
                                        $status === 'Risiko Stunting' => ['bg-yellow-100','text-yellow-800', 'border border-yellow-300'],
                                        default => ['bg-green-100','text-green-800', 'border border-green-300'],
                                    };
                                @endphp
                                <span class="inline-flex items-center gap-1.5 px-4 py-1.5 rounded-xl text-sm font-extrabold {{ $badge[0] }} {{ $badge[1] }} {{ $badge[2] }}">
                                    {{ $status }}
                                </span>
                            </td>
                            <td class="px-8 py-5 text-right">
                                <div class="flex items-center justify-end gap-2 opacity-0 group-hover:opacity-100 transition-opacity">
                                    <a href="{{ route('pemeriksaans.edit', [$balita->id, $p->id]) }}" class="w-10 h-10 rounded-xl bg-white border border-gray-200 text-gray-600 hover:text-blue-600 hover:border-blue-200 hover:bg-blue-50 flex items-center justify-center transition" title="Edit">
                                        <i class="fa-solid fa-pen"></i>
                                    </a>
                                    <form action="{{ route('pemeriksaans.destroy', [$balita->id, $p->id]) }}" method="POST" class="inline-block" id="form-delete-pemeriksaan-{{ $p->id }}">
                                        @csrf
                                        @method('DELETE')
                                        <button type="button" onclick="confirmDelete('form-delete-pemeriksaan-{{ $p->id }}', 'Data pemeriksaan ini akan dihapus secara permanen. Lanjutkan?')" class="w-10 h-10 rounded-xl bg-white border border-gray-200 text-gray-600 hover:text-red-600 hover:border-red-200 hover:bg-red-50 flex items-center justify-center transition" title="Hapus">
                                            <i class="fa-solid fa-trash-can"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-8 py-16 text-center">
                                <div class="w-16 h-16 rounded-full bg-gray-100 flex items-center justify-center text-gray-400 mx-auto mb-4">
                                    <i class="fa-solid fa-folder-open text-2xl"></i>
                                </div>
                                <h4 class="text-lg font-bold text-gray-900 mb-1">Buku Riwayat Kosong</h4>
                                <p class="text-gray-500">Anda belum mencatat data tinggi badan apapun untuk anak ini.</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="mt-10">
        <a href="{{ auth()->user()->role === 'admin' ? route('admin.balitas.index') : route('balitas.index') }}" class="inline-flex items-center gap-2 px-6 py-3.5 bg-gray-100 text-gray-700 font-bold rounded-2xl hover:bg-gray-200 transition">
            <i class="fa-solid fa-arrow-left"></i> Kembali ke Daftar
        </a>
    </div>
</div>

<script>
    function filterRiwayat() {
        const searchInput = document.getElementById('searchRiwayat').value.toLowerCase();
        const rows = document.querySelectorAll('.riwayat-row');
        
        rows.forEach(row => {
            const tanggal = row.querySelector('.col-tanggal').textContent.toLowerCase();
            const usia = row.querySelector('.col-usia').textContent.toLowerCase();
            
            if (tanggal.includes(searchInput) || usia.includes(searchInput)) {
                row.style.display = '';
            } else {
                row.style.display = 'none';
            }
        });
    }
</script>

@if($balita->pemeriksaans->count() > 0)
    @php
        $chartDataAsc = $balita->pemeriksaans->sortBy('umur_bulan')->values();
        $labels = $chartDataAsc->pluck('umur_bulan')->map(fn($val) => $val . ' Bln')->toJson();
        $dataTinggi = $chartDataAsc->pluck('tinggi_badan')->toJson();
        $dataStatus = $chartDataAsc->pluck('status_pertumbuhan')->toJson();
    @endphp

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const ctx = document.getElementById('growthChart').getContext('2d');
        
        const rawStatus = {!! $dataStatus !!};
        const pointColors = rawStatus.map(status => {
            if(status === 'Sangat Stunting') return '#f87171'; // Red
            if(status === 'Stunting') return '#fb923c'; // Orange
            if(status === 'Risiko Stunting') return '#facc15'; // Yellow
            return '#4ade80'; // Green Normal
        });

        // Gradient for line
        const gradient = ctx.createLinearGradient(0, 0, 0, 400);
        gradient.addColorStop(0, 'rgba(74, 222, 128, 0.4)');
        gradient.addColorStop(1, 'rgba(74, 222, 128, 0.0)');

        const data = {
            labels: {!! $labels !!},
            datasets: [{
                label: 'Tinggi Badan (cm)',
                data: {!! $dataTinggi !!},
                borderColor: '#4ade80',
                backgroundColor: gradient,
                borderWidth: 4,
                pointBackgroundColor: pointColors,
                pointBorderColor: '#1f2937', // match bg-gray-900
                pointBorderWidth: 3,
                pointRadius: 6,
                pointHoverRadius: 10,
                fill: true,
                tension: 0.4 // Smooth curves
            }]
        };

        const config = {
            type: 'line',
            data: data,
            options: {
                responsive: true,
                maintainAspectRatio: false,
                color: '#9ca3af',
                plugins: {
                    legend: {
                        display: false
                    },
                    tooltip: {
                        backgroundColor: 'rgba(17, 24, 39, 0.9)', // gray-900
                        titleColor: '#fff',
                        bodyColor: '#e5e7eb',
                        borderColor: '#374151',
                        borderWidth: 1,
                        padding: 12,
                        boxPadding: 6,
                        usePointStyle: true,
                        callbacks: {
                            afterLabel: function(context) {
                                return 'Status: ' + rawStatus[context.dataIndex];
                            }
                        }
                    }
                },
                scales: {
                    y: {
                        title: { display: true, text: 'Tinggi Badan (cm)', font: { family: "'Plus Jakarta Sans', sans-serif", weight: 'bold' }, color: '#9ca3af' },
                        grid: { color: 'rgba(255, 255, 255, 0.05)', drawBorder: false },
                        ticks: { color: '#9ca3af', font: { weight: 'bold' } }
                    },
                    x: {
                        title: { display: true, text: 'Usia (Bulan)', font: { family: "'Plus Jakarta Sans', sans-serif", weight: 'bold' }, color: '#9ca3af' },
                        grid: { display: false, drawBorder: false },
                        ticks: { color: '#9ca3af', font: { weight: 'bold' } }
                    }
                },
                interaction: {
                    intersect: false,
                    mode: 'index',
                },
            }
        };

        new Chart(ctx, config);
    });
</script>
@endif

@endsection