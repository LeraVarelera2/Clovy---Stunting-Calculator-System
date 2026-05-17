@extends('layouts.admin')

@section('title', 'Dashboard Admin')

@section('content')

<div class="mb-8">
    <h1 class="text-3xl lg:text-4xl font-extrabold text-gray-900">
        Dashboard Overview
    </h1>
    <p class="text-gray-500 mt-2 font-medium">
        Ringkasan data pengguna, anak, dan pemeriksaan dalam sistem Clovy.
    </p>
</div>

<!-- Statistik Cards -->
<div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
    <!-- Card User -->
    <div class="bg-white rounded-[32px] border border-gray-100 shadow-sm p-8 flex items-center gap-6 hover:shadow-md transition">
        <div class="w-16 h-16 rounded-2xl bg-blue-50 text-blue-500 flex items-center justify-center text-3xl shrink-0">
            <i class="fa-solid fa-users"></i>
        </div>
        <div>
            <p class="text-sm text-gray-500 font-bold uppercase tracking-wider mb-1">Total Pengguna</p>
            <h3 class="text-4xl font-black text-gray-900">{{ $totalUsers }}</h3>
        </div>
    </div>

    <!-- Card Balita -->
    <div class="bg-white rounded-[32px] border border-gray-100 shadow-sm p-8 flex items-center gap-6 hover:shadow-md transition">
        <div class="w-16 h-16 rounded-2xl bg-green-50 text-green-500 flex items-center justify-center text-3xl shrink-0">
            <i class="fa-solid fa-child-reaching"></i>
        </div>
        <div>
            <p class="text-sm text-gray-500 font-bold uppercase tracking-wider mb-1">Total Anak Terdaftar</p>
            <h3 class="text-4xl font-black text-gray-900">{{ $totalBalitas }}</h3>
        </div>
    </div>

    <!-- Card Pemeriksaan -->
    <div class="bg-white rounded-[32px] border border-gray-100 shadow-sm p-8 flex items-center gap-6 hover:shadow-md transition">
        <div class="w-16 h-16 rounded-2xl bg-yellow-50 text-yellow-500 flex items-center justify-center text-3xl shrink-0">
            <i class="fa-solid fa-stethoscope"></i>
        </div>
        <div>
            <p class="text-sm text-gray-500 font-bold uppercase tracking-wider mb-1">Total Pemeriksaan</p>
            <h3 class="text-4xl font-black text-gray-900">{{ $totalPemeriksaans }}</h3>
        </div>
    </div>
</div>

<!-- Grafik Section -->
<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    <div class="lg:col-span-2 bg-white rounded-[32px] border border-gray-100 shadow-sm p-8">
        <div class="mb-6">
            <h2 class="text-xl font-bold text-gray-900">Sebaran Status Gizi Terakhir</h2>
            <p class="text-sm text-gray-500 mt-1">Grafik ini menunjukkan jumlah anak berdasarkan status pertumbuhan terakhir mereka.</p>
        </div>
        <div class="relative h-80 w-full flex justify-center items-center">
            @if(array_sum($data) > 0)
                <canvas id="statusChart"></canvas>
            @else
                <p class="text-gray-400 font-medium italic">Belum ada data pemeriksaan untuk ditampilkan pada grafik.</p>
            @endif
        </div>
    </div>
    
    <div class="lg:col-span-1 bg-gradient-to-br from-[#4d8a6c] to-[#6FAF90] rounded-[32px] p-8 text-white shadow-lg">
        <div class="w-16 h-16 bg-white/20 rounded-2xl flex items-center justify-center text-3xl mb-6 backdrop-blur-sm">
            <i class="fa-solid fa-chart-pie"></i>
        </div>
        <h3 class="text-2xl font-bold mb-4">Informasi Grafik</h3>
        <p class="text-white/80 leading-relaxed text-sm mb-6">
            Sistem secara otomatis mengelompokkan data pengukuran terakhir dari seluruh anak yang terdaftar untuk memberikan Anda gambaran umum mengenai persentase status gizi (Normal, Stunting, dsb) di wilayah Anda.
        </p>
        <a href="{{ route('admin.pemeriksaans.index') }}" class="inline-block bg-white text-[#4d8a6c] px-6 py-3 rounded-full font-bold text-sm hover:shadow-lg transition">
            Lihat Data Detail <i class="fa-solid fa-arrow-right ml-2"></i>
        </a>
    </div>
</div>

@if(array_sum($data) > 0)
<script>
    document.addEventListener("DOMContentLoaded", function() {
        const ctx = document.getElementById('statusChart').getContext('2d');
        const labels = {!! json_encode($labels) !!};
        const data = {!! json_encode($data) !!};
        
        // Custom colors based on Clovy badges
        const backgroundColors = labels.map(label => {
            switch(label) {
                case 'Sangat Stunting': return '#991b1b'; // red-800
                case 'Stunting': return '#9a3412'; // orange-800
                case 'Risiko Stunting': return '#854d0e'; // yellow-800
                case 'Normal': return '#166534'; // green-800
                default: return '#374151'; // gray-700
            }
        });

        new Chart(ctx, {
            type: 'doughnut',
            data: {
                labels: labels,
                datasets: [{
                    data: data,
                    backgroundColor: backgroundColors,
                    borderWidth: 0,
                    hoverOffset: 4
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        position: 'bottom',
                        labels: {
                            padding: 20,
                            font: {
                                family: "'Plus Jakarta Sans', sans-serif",
                                size: 13,
                                weight: '600'
                            }
                        }
                    }
                },
                cutout: '65%'
            }
        });
    });
</script>
@endif

@endsection
