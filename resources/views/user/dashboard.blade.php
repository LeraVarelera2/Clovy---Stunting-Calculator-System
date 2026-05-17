@extends('layouts.app')

@section('title', 'Dashboard Orang Tua')

@section('content')

<div class="grid lg:grid-cols-3 gap-6">

    <!-- Card -->
    <div class="bg-white p-7 rounded-[32px] border border-gray-100 shadow-sm relative overflow-hidden group hover:shadow-md transition-shadow">
        <div class="absolute -right-6 -top-6 w-24 h-24 bg-[#6FAF90]/10 rounded-full z-0 transition-transform group-hover:scale-110"></div>
        <div class="relative z-10">
            <div class="flex justify-between items-start mb-2">
                <p class="text-gray-500 text-sm font-semibold">Total Anak Saya</p>
                <div class="w-10 h-10 rounded-full bg-[#6FAF90]/10 flex items-center justify-center text-[#6FAF90]"><i class="fa-solid fa-child"></i></div>
            </div>
            <h2 class="mt-2 text-5xl font-extrabold text-gray-900">{{ $totalBalita }}</h2>
        </div>
    </div>

    <!-- Card -->
    <div class="bg-white p-7 rounded-[32px] border border-gray-100 shadow-sm relative overflow-hidden group hover:shadow-md transition-shadow">
        <div class="absolute -right-6 -top-6 w-24 h-24 bg-blue-50 rounded-full z-0 transition-transform group-hover:scale-110"></div>
        <div class="relative z-10">
            <div class="flex justify-between items-start mb-2">
                <p class="text-gray-500 text-sm font-semibold">Pemeriksaan Bulan Ini</p>
                <div class="w-10 h-10 rounded-full bg-blue-100 flex items-center justify-center text-blue-500"><i class="fa-solid fa-calendar-check"></i></div>
            </div>
            <h2 class="mt-2 text-5xl font-extrabold text-gray-900">{{ $totalPemeriksaanBulanIni }}</h2>
        </div>
    </div>

    <!-- Card -->
    <div class="bg-white p-7 rounded-[32px] border border-gray-100 shadow-sm relative overflow-hidden group hover:shadow-md transition-shadow">
        <div class="absolute -right-6 -top-6 w-24 h-24 bg-orange-50 rounded-full z-0 transition-transform group-hover:scale-110"></div>
        <div class="relative z-10">
            <div class="flex justify-between items-start mb-2">
                <p class="text-gray-500 text-sm font-semibold">Tingkat Pertumbuhan Baik</p>
                <div class="w-10 h-10 rounded-full bg-orange-100 flex items-center justify-center text-orange-500"><i class="fa-solid fa-arrow-trend-up"></i></div>
            </div>
            <h2 class="mt-2 text-5xl font-extrabold text-[#6FAF90]">{{ $persentaseNormal }}%</h2>
        </div>
    </div>

</div>

<div class="grid lg:grid-cols-3 gap-6 mt-6">

    <!-- Grafik -->
    <div class="lg:col-span-2 bg-white rounded-[32px] border border-gray-100 p-8 shadow-sm">

        <div class="flex items-center justify-between mb-8 border-b border-gray-100 pb-6">
            <div>
                <h2 class="text-2xl font-bold text-gray-900">Sebaran Status Gizi Anak Anda</h2>
                <p class="text-gray-500 mt-1 text-sm">Akumulasi seluruh riwayat pemeriksaan</p>
            </div>
            @php
                $labelGrafik = $stuntingSummary['dominant_status']['label'] ?? 'Stabil';
                $labelBg = $stuntingSummary['dominant_status']['bg'] ?? 'bg-green-100';
                $labelText = $stuntingSummary['dominant_status']['text'] ?? 'text-[#6FAF90]';
            @endphp
            <div class="px-5 py-2.5 rounded-full {{ $labelBg }} {{ $labelText }} text-sm font-bold shadow-sm">
                {{ $labelGrafik }}
            </div>
        </div>

        <div class="h-80 w-full relative flex items-center justify-center">
            @if(array_sum($chartData) > 0)
                <canvas id="statusChart"></canvas>
            @else
                <div class="text-center">
                    <div class="w-20 h-20 mx-auto mb-4 bg-gray-50 rounded-full flex items-center justify-center text-gray-300">
                        <i class="fa-solid fa-chart-pie text-3xl"></i>
                    </div>
                    <p class="text-gray-500 font-semibold mb-2">Anda belum mencatat pemeriksaan apapun.</p>
                    <a href="{{ route('balitas.index') }}" class="text-sm font-bold text-[#6FAF90] hover:underline">Mulai catat pertumbuhan anak &rarr;</a>
                </div>
            @endif
        </div>

    </div>

    <!-- Aktivitas -->
    <div class="bg-white rounded-[32px] border border-gray-100 p-8 shadow-sm">
        <h2 class="text-xl font-bold text-gray-900 mb-8">Riwayat Terakhir</h2>

        <div class="space-y-4">
            @forelse($recentActivities as $aktivitas)
                <div class="p-4 rounded-2xl bg-[#fafbfc] border border-gray-50 flex items-start gap-4">
                    <div class="w-10 h-10 rounded-full bg-[#6FAF90]/10 flex items-center justify-center shrink-0">
                        <i class="fa-solid fa-clipboard-check text-[#6FAF90]"></i>
                    </div>
                    <div>
                        <p class="font-bold text-gray-800 text-sm">Pemeriksaan {{ $aktivitas->balita->nama_balita }}</p>
                        <p class="text-sm mt-1">Status: <span class="font-bold text-gray-700">{{ $aktivitas->status_pertumbuhan }}</span></p>
                        <p class="text-xs text-gray-400 mt-2 font-medium">
                            <i class="fa-regular fa-clock mr-1"></i> {{ \Carbon\Carbon::parse($aktivitas->tanggal_pemeriksaan)->diffForHumans() }}
                        </p>
                    </div>
                </div>
            @empty
                <div class="p-8 rounded-2xl border-2 border-dashed border-gray-100 text-center">
                    <p class="text-gray-400 text-sm font-medium">Belum ada riwayat.</p>
                </div>
            @endforelse
        </div>
    </div>

</div>

@if(array_sum($chartData) > 0)
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const ctx = document.getElementById('statusChart').getContext('2d');
        
        const data = {
            labels: ['Normal', 'Risiko Stunting', 'Stunting', 'Sangat Stunting'],
            datasets: [{
                data: [
                    {{ $chartData['Normal'] }}, 
                    {{ $chartData['Risiko Stunting'] }}, 
                    {{ $chartData['Stunting'] }}, 
                    {{ $chartData['Sangat Stunting'] }}
                ],
                backgroundColor: ['#4ade80', '#facc15', '#fb923c', '#f87171'],
                borderWidth: 0,
                hoverOffset: 10
            }]
        };

        const config = {
            type: 'doughnut',
            data: data,
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        position: 'right',
                        labels: {
                            font: { family: "'Plus Jakarta Sans', sans-serif", size: 13, weight: '600' },
                            usePointStyle: true,
                            padding: 25,
                            color: '#4b5563'
                        }
                    }
                },
                cutout: '75%',
                layout: { padding: 10 }
            }
        };

        new Chart(ctx, config);
    });
</script>
@endif

@endsection
