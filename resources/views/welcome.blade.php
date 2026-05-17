<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Clovy - Sistem Deteksi Stunting Balita</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; }
        .glass-nav { background: rgba(255, 255, 255, 0.85); backdrop-filter: blur(12px); -webkit-backdrop-filter: blur(12px); border-bottom: 1px solid rgba(229, 231, 235, 0.5); }
        .hero-blob { position: absolute; filter: blur(90px); z-index: -1; opacity: 0.6; }
        .hero-blob-1 { top: -10%; left: -10%; width: 500px; height: 500px; background: #a7f3d0; border-radius: 50%; }
        .hero-blob-2 { top: 60%; right: -5%; width: 600px; height: 600px; background: #e0f2fe; border-radius: 50%; }
        .nav-link.active { color: #4d8a6c !important; font-weight: 800; }
        .nav-link.active span { width: 100% !important; }
    </style>
</head>
<body class="bg-[#fafbfc] text-gray-800 flex flex-col min-h-screen relative overflow-x-hidden">

    <div class="hero-blob hero-blob-1"></div>
    <div class="hero-blob hero-blob-2"></div>

    <!-- Navbar -->
    <nav class="w-full glass-nav fixed top-0 z-50 transition-all duration-300">
        <div class="max-w-7xl mx-auto px-6 lg:px-8">
            <div class="flex items-center justify-between h-20">

                <a href="#hero" class="flex items-center gap-3 group">
                    <div class="w-10 h-10 rounded-xl bg-gradient-to-br from-[#4d8a6c] to-[#6FAF90] flex items-center justify-center text-white font-bold text-xl shadow-lg shadow-[#6FAF90]/30 group-hover:scale-105 transition-transform">
                        C
                    </div>
                    <div>
                        <h1 class="text-xl font-bold text-gray-900 leading-tight">Clovy</h1>
                        <p class="text-[9px] text-[#6FAF90] uppercase tracking-[0.2em] font-bold">Monitoring Balita</p>
                    </div>
                </a>

                <div class="hidden md:flex items-center gap-8 text-[15px] font-semibold">
                    <a href="#hero" class="nav-link nav-item active text-gray-600 hover:text-[#4d8a6c] transition-colors relative group" data-target="hero">
                        Home
                        <span class="absolute -bottom-1 left-0 w-0 h-0.5 bg-[#4d8a6c] transition-all group-hover:w-full"></span>
                    </a>
                    <a href="#tentang" class="nav-link nav-item text-gray-600 hover:text-[#4d8a6c] transition-colors relative group" data-target="tentang">
                        Tentang
                        <span class="absolute -bottom-1 left-0 w-0 h-0.5 bg-[#4d8a6c] transition-all group-hover:w-full"></span>
                    </a>
                    <!-- Fitur links directly to balitas index, forcing login if not authenticated -->
                    <a href="{{ route('balitas.index') }}" class="text-gray-600 hover:text-[#4d8a6c] transition-colors relative group">
                        Fitur
                        <span class="absolute -bottom-1 left-0 w-0 h-0.5 bg-[#4d8a6c] transition-all group-hover:w-full"></span>
                    </a>
                    <a href="#kontak" class="nav-link nav-item text-gray-600 hover:text-[#4d8a6c] transition-colors relative group" data-target="kontak">
                        Kontak
                        <span class="absolute -bottom-1 left-0 w-0 h-0.5 bg-[#4d8a6c] transition-all group-hover:w-full"></span>
                    </a>
                </div>

                <div class="flex items-center gap-4">
                    @auth
                        <a href="{{ route('profile.edit') }}" class="w-10 h-10 rounded-full bg-gradient-to-br from-[#4d8a6c] to-[#6FAF90] flex items-center justify-center text-white shadow-lg hover:scale-105 transition-transform" title="Profil Saya">
                            <i class="fa-solid fa-user"></i>
                        </a>
                    @else
                        <a href="{{ route('login') }}" class="text-sm font-bold text-gray-700 hover:text-[#4d8a6c] transition hidden sm:block">
                            Masuk
                        </a>
                        <a href="{{ route('register') }}" class="px-6 py-2.5 rounded-full bg-gradient-to-r from-[#4d8a6c] to-[#6FAF90] text-white text-sm font-bold hover:shadow-lg hover:shadow-[#6FAF90]/40 transition-all transform hover:-translate-y-0.5">
                            Daftar
                        </a>
                    @endauth
                </div>

            </div>
        </div>
    </nav>

    <!-- Main Content wrapper to push footer down -->
    <main class="flex-1 flex flex-col justify-center">
        <!-- Hero Section -->
    <section id="hero" class="pt-40 pb-24 min-h-[90vh] flex flex-col justify-center relative">
        <div class="max-w-7xl mx-auto px-6 lg:px-8 relative z-10 w-full text-center">
            
            <div class="inline-flex items-center gap-2 px-4 py-2 rounded-full bg-green-50 border border-green-100 text-[#4d8a6c] text-xs font-bold mb-8 tracking-wide uppercase shadow-sm mx-auto">
                <span class="w-2 h-2 rounded-full bg-green-500 animate-pulse"></span>
                Sistem Monitoring Pertumbuhan Balita
            </div>

            <h1 class="text-5xl lg:text-[5rem] font-extrabold leading-[1.1] text-gray-900 tracking-tight max-w-4xl mx-auto">
                Deteksi Risiko Stunting <br/>
                <span class="text-transparent bg-clip-text bg-gradient-to-r from-[#4d8a6c] to-[#6FAF90]">Lebih Cepat</span>
            </h1>

            <p class="mt-8 text-xl leading-relaxed text-gray-600 max-w-2xl font-medium mx-auto">
                Clovy membantu orang tua dan tenaga kesehatan memantau pertumbuhan balita usia 0–5 tahun menggunakan standar WHO secara otomatis dan mudah dipahami.
            </p>

            <div class="mt-12 flex flex-col sm:flex-row items-center justify-center gap-4">
                <a href="{{ route('balitas.index') }}" class="px-10 py-5 rounded-full bg-gradient-to-r from-[#4d8a6c] to-[#6FAF90] text-white text-lg font-bold transition-all shadow-xl shadow-[#6FAF90]/30 hover:shadow-2xl hover:shadow-[#6FAF90]/40 hover:-translate-y-1 w-full sm:w-auto">
                    Mulai Sekarang
                </a>
                <a href="{{ route('balitas.index') }}" class="px-10 py-5 rounded-full bg-white border-2 border-gray-100 text-gray-700 text-lg font-bold hover:border-gray-200 hover:bg-gray-50 transition-all w-full sm:w-auto">
                    Riwayat atau Laporan
                </a>
            </div>

            <div class="mt-20 pt-10 border-t border-gray-200/50 flex flex-wrap justify-center gap-12 opacity-60">
                <div class="flex items-center gap-2 font-bold text-gray-500"><i class="fa-solid fa-check-double text-[#6FAF90]"></i> Standar WHO</div>
                <div class="flex items-center gap-2 font-bold text-gray-500"><i class="fa-solid fa-check-double text-[#6FAF90]"></i> Real-time Chart</div>
                <div class="flex items-center gap-2 font-bold text-gray-500"><i class="fa-solid fa-check-double text-[#6FAF90]"></i> Akurat & Presisi</div>
            </div>
            
        </div>
    </section>

    <!-- Tentang Section -->
    <section id="tentang" class="py-24 bg-white border-y border-gray-100">
        <div class="max-w-7xl mx-auto px-6 lg:px-8">
            <div class="text-center mb-16">
                <h2 class="text-sm font-bold text-[#6FAF90] tracking-widest uppercase mb-3">Tentang Sistem</h2>
                <h3 class="text-4xl font-extrabold text-gray-900">Cara Kerja Clovy</h3>
                <p class="mt-4 text-lg text-gray-600 max-w-2xl mx-auto">Kami merancang alur penggunaan yang sangat sederhana agar setiap orang tua dapat memantau tumbuh kembang anak secara mandiri.</p>
            </div>

            <div class="grid md:grid-cols-3 gap-8 relative">
                <!-- Line connector -->
                <div class="hidden md:block absolute top-1/2 left-0 w-full h-1 bg-gray-100 -translate-y-1/2 z-0"></div>

                <div class="bg-[#f8fafc] p-10 rounded-[2rem] relative z-10 border border-gray-100 text-center hover:-translate-y-2 transition-transform shadow-sm">
                    <div class="w-16 h-16 mx-auto bg-blue-100 text-blue-600 rounded-full flex items-center justify-center text-2xl font-black mb-6 shadow-md border-4 border-white">
                        1
                    </div>
                    <h4 class="text-xl font-bold text-gray-900 mb-3">Daftar & Tambah Anak</h4>
                    <p class="text-gray-500 text-sm leading-relaxed">Buat akun Anda secara gratis, kemudian masukkan profil dasar balita Anda seperti nama, tanggal lahir, dan jenis kelamin.</p>
                </div>

                <div class="bg-[#fdfbf7] p-10 rounded-[2rem] relative z-10 border border-gray-100 text-center hover:-translate-y-2 transition-transform shadow-sm">
                    <div class="w-16 h-16 mx-auto bg-yellow-100 text-yellow-600 rounded-full flex items-center justify-center text-2xl font-black mb-6 shadow-md border-4 border-white">
                        2
                    </div>
                    <h4 class="text-xl font-bold text-gray-900 mb-3">Input Pengukuran Bulanan</h4>
                    <p class="text-gray-500 text-sm leading-relaxed">Rutin mencatat tinggi/panjang dan berat badan anak setiap bulan setelah melakukan pengukuran di Posyandu atau mandiri.</p>
                </div>

                <div class="bg-[#f0fdf4] p-10 rounded-[2rem] relative z-10 border border-gray-100 text-center hover:-translate-y-2 transition-transform shadow-sm">
                    <div class="w-16 h-16 mx-auto bg-green-100 text-green-600 rounded-full flex items-center justify-center text-2xl font-black mb-6 shadow-md border-4 border-white">
                        3
                    </div>
                    <h4 class="text-xl font-bold text-gray-900 mb-3">Lihat Hasil Analisis</h4>
                    <p class="text-gray-500 text-sm leading-relaxed">Sistem akan secara otomatis menghitung Z-Score berdasarkan standar WHO dan menyajikannya dalam grafik pertumbuhan visual.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Kontak Section -->
    <section id="kontak" class="py-20 bg-[#fafbfc]">
        <div class="max-w-6xl mx-auto px-6 lg:px-8">
            <div class="bg-white rounded-[3rem] shadow-xl border border-gray-100 overflow-hidden">
                <div class="flex flex-col lg:flex-row">
                    <!-- Kiri: Form Kontak -->
                    <div class="p-10 lg:p-16 lg:w-3/5 border-b lg:border-b-0 lg:border-r border-gray-100">
                        <div class="mb-10">
                            <h2 class="text-sm font-bold text-[#6FAF90] tracking-widest uppercase mb-3">Kirim Pesan</h2>
                            <h3 class="text-3xl font-extrabold text-gray-900">Punya Pertanyaan?</h3>
                        </div>
                        
                        <form action="#" class="space-y-6" onsubmit="event.preventDefault(); alert('Pesan Anda terkirim!');">
                            <div class="grid md:grid-cols-2 gap-6">
                                <div>
                                    <label class="block text-sm font-bold text-gray-700 mb-2">Nama Lengkap</label>
                                    <input type="text" class="w-full bg-gray-50 border border-gray-200 px-4 py-3 rounded-xl focus:outline-none focus:border-[#6FAF90] focus:ring-2 focus:ring-[#6FAF90]/20 transition" placeholder="Cth: Budi Santoso" required>
                                </div>
                                <div>
                                    <label class="block text-sm font-bold text-gray-700 mb-2">Email</label>
                                    <input type="email" class="w-full bg-gray-50 border border-gray-200 px-4 py-3 rounded-xl focus:outline-none focus:border-[#6FAF90] focus:ring-2 focus:ring-[#6FAF90]/20 transition" placeholder="budi@email.com" required>
                                </div>
                            </div>
                            <div>
                                <label class="block text-sm font-bold text-gray-700 mb-2">Pesan Anda</label>
                                <textarea rows="4" class="w-full bg-gray-50 border border-gray-200 px-4 py-3 rounded-xl focus:outline-none focus:border-[#6FAF90] focus:ring-2 focus:ring-[#6FAF90]/20 transition" placeholder="Tuliskan pertanyaan atau masukan Anda..." required></textarea>
                            </div>
                            <button type="submit" class="w-full bg-gray-900 text-white font-bold py-4 rounded-xl hover:bg-gray-800 transition shadow-lg">Kirim Pesan Sekarang</button>
                        </form>
                    </div>

                    <!-- Kanan: Info Kontak & Sosial Media -->
                    <div class="p-10 lg:p-16 lg:w-2/5 bg-gray-50 flex flex-col justify-center">
                        <h3 class="text-2xl font-extrabold text-gray-900 mb-6">Hubungi Kami</h3>
                        <p class="text-gray-600 mb-8 font-medium">Jika Anda memiliki kendala teknis atau pertanyaan lebih lanjut, jangan ragu untuk menghubungi tim dukungan Clovy melalui platform berikut:</p>
                        
                        <div class="space-y-6">
                            <a href="https://wa.me/6281234567890" target="_blank" class="flex items-center gap-4 text-gray-700 hover:text-[#6FAF90] transition group">
                                <div class="w-12 h-12 rounded-full bg-white border border-gray-200 flex items-center justify-center group-hover:border-[#6FAF90] group-hover:shadow-md transition">
                                    <i class="fa-brands fa-whatsapp text-xl"></i>
                                </div>
                                <div>
                                    <p class="text-xs font-bold text-gray-400 uppercase">WhatsApp</p>
                                    <p class="font-bold">+62 812 3456 7890</p>
                                </div>
                            </a>

                            <a href="#" target="_blank" class="flex items-center gap-4 text-gray-700 hover:text-[#6FAF90] transition group">
                                <div class="w-12 h-12 rounded-full bg-white border border-gray-200 flex items-center justify-center group-hover:border-[#6FAF90] group-hover:shadow-md transition">
                                    <i class="fa-brands fa-instagram text-xl"></i>
                                </div>
                                <div>
                                    <p class="text-xs font-bold text-gray-400 uppercase">Instagram</p>
                                    <p class="font-bold">@clovy_</p>
                                </div>
                            </a>

                            <a href="#" target="_blank" class="flex items-center gap-4 text-gray-700 hover:text-[#6FAF90] transition group">
                                <div class="w-12 h-12 rounded-full bg-white border border-gray-200 flex items-center justify-center group-hover:border-[#6FAF90] group-hover:shadow-md transition">
                                    <i class="fa-regular fa-envelope text-xl"></i>
                                </div>
                                <div>
                                    <p class="text-xs font-bold text-gray-400 uppercase">Email</p>
                                    <p class="font-bold">support@clovy.id</p>
                                </div>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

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
                    <h3 class="text-white font-bold text-lg mb-6">Tautan Cepat</h3>
                    <ul class="space-y-4">
                        <li><a href="#hero" class="hover:text-[#6FAF90] transition flex items-center gap-2"><i class="fa-solid fa-angle-right text-xs"></i> Beranda</a></li>
                        <li><a href="#tentang" class="hover:text-[#6FAF90] transition flex items-center gap-2"><i class="fa-solid fa-angle-right text-xs"></i> Tentang Kami</a></li>
                        <li><a href="{{ route('balitas.index') }}" class="hover:text-[#6FAF90] transition flex items-center gap-2"><i class="fa-solid fa-angle-right text-xs"></i> Fitur Monitoring</a></li>
                        <li><a href="#kontak" class="hover:text-[#6FAF90] transition flex items-center gap-2"><i class="fa-solid fa-angle-right text-xs"></i> Hubungi Kami</a></li>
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

    <!-- Script for Scroll Spy -->
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const sections = document.querySelectorAll('section');
            const navItems = document.querySelectorAll('.nav-item');

            window.addEventListener('scroll', () => {
                let current = '';
                sections.forEach(section => {
                    const sectionTop = section.offsetTop;
                    // Check if scroll is within the section
                    if (scrollY >= (sectionTop - 200)) {
                        current = section.getAttribute('id');
                    }
                });

                navItems.forEach(item => {
                    item.classList.remove('active');
                    if (item.getAttribute('data-target') === current) {
                        item.classList.add('active');
                    }
                });
            });
        });
    </script>
</body>
</html>