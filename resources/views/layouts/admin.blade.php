<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Clovy') - Sistem Deteksi Stunting Balita</title>
    <link rel="icon" type="image/svg+xml" href="data:image/svg+xml,<svg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 100 100'><rect width='100' height='100' rx='20' fill='%234d8a6c'/><text x='50' y='72' font-family='Arial' font-size='65' font-weight='bold' fill='white' text-anchor='middle'>C</text></svg>">

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    
    <!-- FontAwesome CDN -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <!-- Chart.js CDN -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    
    <!-- SweetAlert2 CDN -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <!-- html2pdf.js CDN -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/html2pdf.js/0.10.1/html2pdf.bundle.min.js"></script>

    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; }
        .glass-nav { background: rgba(255, 255, 255, 0.85); backdrop-filter: blur(12px); -webkit-backdrop-filter: blur(12px); border-bottom: 1px solid rgba(229, 231, 235, 0.5); }
    </style>
</head>

<body class="bg-[#fafbfc] text-gray-800 flex flex-col min-h-screen relative overflow-x-hidden">

    <!-- Admin Navbar -->
    <nav class="w-full glass-nav fixed top-0 z-50 transition-all duration-300">
        <div class="max-w-7xl mx-auto px-6 lg:px-8">
            <div class="flex items-center justify-between h-20">

                <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-3 group">
                    <div class="w-10 h-10 rounded-xl bg-gradient-to-br from-[#4d8a6c] to-[#6FAF90] flex items-center justify-center text-white font-bold text-xl shadow-lg shadow-[#6FAF90]/30 group-hover:scale-105 transition-transform">
                        C
                    </div>
                    <div>
                        <h1 class="text-xl font-bold text-gray-900 leading-tight">Admin</h1>
                        <p class="text-[9px] text-[#6FAF90] uppercase tracking-[0.2em] font-bold">Clovy Panel</p>
                    </div>
                </a>

                <div class="hidden md:flex items-center gap-8 text-[15px] font-semibold">
                    <a href="{{ route('admin.dashboard') }}" class="text-gray-600 hover:text-[#4d8a6c] transition-colors relative group {{ request()->routeIs('admin.dashboard') ? 'text-[#4d8a6c] font-bold' : '' }}">
                        Dashboard
                        <span class="absolute -bottom-1 left-0 w-full h-0.5 bg-[#4d8a6c] transition-all {{ request()->routeIs('admin.dashboard') ? 'opacity-100' : 'w-0 opacity-0 group-hover:w-full group-hover:opacity-100' }}"></span>
                    </a>
                    <a href="{{ route('admin.users.index') }}" class="text-gray-600 hover:text-[#4d8a6c] transition-colors relative group {{ request()->routeIs('admin.users.*') ? 'text-[#4d8a6c] font-bold' : '' }}">
                        Data User
                        <span class="absolute -bottom-1 left-0 w-full h-0.5 bg-[#4d8a6c] transition-all {{ request()->routeIs('admin.users.*') ? 'opacity-100' : 'w-0 opacity-0 group-hover:w-full group-hover:opacity-100' }}"></span>
                    </a>
                    <a href="{{ route('admin.balitas.index') }}" class="text-gray-600 hover:text-[#4d8a6c] transition-colors relative group {{ request()->routeIs('admin.balitas.*') ? 'text-[#4d8a6c] font-bold' : '' }}">
                        Data Balita
                        <span class="absolute -bottom-1 left-0 w-full h-0.5 bg-[#4d8a6c] transition-all {{ request()->routeIs('admin.balitas.*') ? 'opacity-100' : 'w-0 opacity-0 group-hover:w-full group-hover:opacity-100' }}"></span>
                    </a>
                    <a href="{{ route('admin.pemeriksaans.index') }}" class="text-gray-600 hover:text-[#4d8a6c] transition-colors relative group {{ request()->routeIs('admin.pemeriksaans.*') ? 'text-[#4d8a6c] font-bold' : '' }}">
                        Pemeriksaan
                        <span class="absolute -bottom-1 left-0 w-full h-0.5 bg-[#4d8a6c] transition-all {{ request()->routeIs('admin.pemeriksaans.*') ? 'opacity-100' : 'w-0 opacity-0 group-hover:w-full group-hover:opacity-100' }}"></span>
                    </a>
                </div>

                <div class="flex items-center gap-4">
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="px-6 py-2.5 rounded-full bg-red-50 text-red-600 border border-red-100 text-sm font-bold hover:bg-red-100 transition-all flex items-center gap-2">
                            <i class="fa-solid fa-arrow-right-from-bracket"></i> Keluar
                        </button>
                    </form>
                </div>

            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <main class="flex-1 w-full max-w-7xl mx-auto px-6 lg:px-8 mt-28 mb-16">
        <!-- Content Area -->
        @yield('content')
    </main>

    <!-- Footer -->
    <footer class="bg-[#1f2937] text-gray-300 py-16 mt-auto">
        <div class="max-w-7xl mx-auto px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-10 mb-12">
                <div class="md:col-span-2">
                    <div class="flex items-center gap-3 mb-6">
                        <div class="w-10 h-10 rounded-xl bg-gradient-to-br from-[#4d8a6c] to-[#6FAF90] flex items-center justify-center text-white font-black text-xl shadow-lg">
                            C
                        </div>
                        <span class="text-2xl font-bold text-white tracking-wide">Clovy</span>
                    </div>
                    <p class="text-gray-400 max-w-sm mb-6 leading-relaxed">
                        Platform modern untuk memonitor pertumbuhan balita Anda dengan standar ketepatan WHO. Didesain khusus untuk kemudahan dan kesehatan anak.
                    </p>
                    <div class="flex items-center gap-4">
                        <a href="#" class="w-10 h-10 rounded-full bg-gray-800 flex items-center justify-center hover:bg-[#6FAF90] hover:text-white transition shadow-sm"><i class="fa-brands fa-instagram"></i></a>
                        <a href="#" class="w-10 h-10 rounded-full bg-gray-800 flex items-center justify-center hover:bg-[#6FAF90] hover:text-white transition shadow-sm"><i class="fa-brands fa-facebook-f"></i></a>
                        <a href="#" class="w-10 h-10 rounded-full bg-gray-800 flex items-center justify-center hover:bg-[#6FAF90] hover:text-white transition shadow-sm"><i class="fa-brands fa-twitter"></i></a>
                        <a href="#" class="w-10 h-10 rounded-full bg-gray-800 flex items-center justify-center hover:bg-[#6FAF90] hover:text-white transition shadow-sm"><i class="fa-brands fa-whatsapp text-lg"></i></a>
                    </div>
                </div>
                
                <div>
                    <h3 class="text-white font-bold text-lg mb-6">Menu Admin</h3>
                    <ul class="space-y-4">
                        <li><a href="{{ route('admin.dashboard') }}" class="hover:text-[#6FAF90] transition flex items-center gap-2"><i class="fa-solid fa-angle-right text-xs"></i> Dashboard</a></li>
                        <li><a href="{{ route('admin.users.index') }}" class="hover:text-[#6FAF90] transition flex items-center gap-2"><i class="fa-solid fa-angle-right text-xs"></i> Data User</a></li>
                        <li><a href="{{ route('admin.balitas.index') }}" class="hover:text-[#6FAF90] transition flex items-center gap-2"><i class="fa-solid fa-angle-right text-xs"></i> Data Balita</a></li>
                        <li><a href="{{ route('admin.pemeriksaans.index') }}" class="hover:text-[#6FAF90] transition flex items-center gap-2"><i class="fa-solid fa-angle-right text-xs"></i> Pemeriksaan</a></li>
                    </ul>
                </div>
                
                <div>
                    <h3 class="text-white font-bold text-lg mb-6">Hubungi Kami</h3>
                    <ul class="space-y-4">
                        <li class="flex items-start gap-3">
                            <i class="fa-solid fa-location-dot mt-1.5 text-[#6FAF90]"></i>
                            <span>Jl. Kesehatan Anak No. 123<br>Jakarta, Indonesia</span>
                        </li>
                        <li class="flex items-center gap-3">
                            <i class="fa-solid fa-envelope text-[#6FAF90]"></i>
                            <span>support@clovy.id</span>
                        </li>
                        <li class="flex items-center gap-3">
                            <i class="fa-solid fa-phone text-[#6FAF90]"></i>
                            <span>+62 812 3456 7890</span>
                        </li>
                    </ul>
                </div>
            </div>
            
            <div class="border-t border-gray-800 pt-8 flex flex-col md:flex-row items-center justify-between gap-4 text-sm text-gray-400">
                <p>&copy; 2026 Clovy. Hak Cipta Dilindungi.</p>
                <div class="flex gap-6">
                    <a href="#" class="hover:text-white transition">Syarat & Ketentuan</a>
                    <a href="#" class="hover:text-white transition">Kebijakan Privasi</a>
                </div>
            </div>
        </div>
    </footer>

    <!-- Global SweetAlert Setup -->
    <script>
        function confirmDelete(formId, message = 'Data ini akan dihapus secara permanen. Lanjutkan?') {
            Swal.fire({
                title: 'Konfirmasi Hapus',
                text: message,
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#ef4444',
                cancelButtonColor: '#9ca3af',
                confirmButtonText: 'Ya, Hapus!',
                cancelButtonText: 'Batal',
                customClass: {
                    popup: 'rounded-3xl',
                    confirmButton: 'rounded-xl font-bold px-5 py-2.5',
                    cancelButton: 'rounded-xl font-bold px-5 py-2.5'
                }
            }).then((result) => {
                if (result.isConfirmed) {
                    document.getElementById(formId).submit();
                }
            })
        }
    </script>
</body>
</html>