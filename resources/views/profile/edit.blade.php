@extends('layouts.app')

@section('title', 'Profil Akun')

@section('content')
    <div class="py-10">
        <div class="max-w-3xl mx-auto space-y-6 px-4 sm:px-6 lg:px-8">
            
            <div class="mb-6">
                <h2 class="text-3xl font-extrabold text-gray-900">Profil Akun</h2>
                <p class="text-gray-500 font-medium mt-2">Informasi akun Anda yang terdaftar pada sistem Clovy.</p>
            </div>

            <!-- Profil Info Card -->
            <div class="p-8 bg-white border border-gray-100 shadow-sm rounded-[2rem]">
                <div class="flex items-center gap-6 mb-8 border-b border-gray-100 pb-8">
                    <div class="w-24 h-24 rounded-full bg-gradient-to-br from-[#4d8a6c] to-[#6FAF90] flex items-center justify-center text-white text-4xl font-bold shadow-lg shadow-[#6FAF90]/30">
                        {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                    </div>
                    <div>
                        <h3 class="text-2xl font-bold text-gray-900">{{ auth()->user()->name }}</h3>
                        <p class="text-gray-500 font-medium flex items-center gap-2 mt-1">
                            <i class="fa-regular fa-envelope"></i> {{ auth()->user()->email }}
                        </p>
                    </div>
                </div>

                <div class="flex flex-col sm:flex-row gap-4 justify-end mt-8">
                    <form method="POST" action="{{ route('logout') }}" class="w-full sm:w-auto">
                        @csrf
                        <button type="submit" class="w-full sm:w-auto px-6 py-3 bg-red-500 text-white font-bold rounded-xl hover:bg-red-600 transition shadow-sm flex items-center justify-center gap-2">
                            <i class="fa-solid fa-arrow-right-from-bracket"></i> Keluar Aplikasi
                        </button>
                    </form>

                    <button
                        x-data=""
                        x-on:click.prevent="$dispatch('open-modal', 'confirm-user-deletion')"
                        class="w-full sm:w-auto px-6 py-3 bg-white border border-red-200 text-red-500 font-bold rounded-xl hover:bg-red-50 transition shadow-sm flex items-center justify-center gap-2"
                    >
                        <i class="fa-solid fa-trash-can"></i> Hapus Akun
                    </button>
                </div>
            </div>

            <!-- Data Balita Card -->
            <div class="mt-8">
                <div class="flex items-center justify-between mb-6">
                    <h3 class="text-xl font-bold text-gray-900">Anak Terdaftar</h3>
                    <a href="{{ route('balitas.create') }}" class="text-sm font-bold text-[#6FAF90] hover:text-[#4d8a6c] transition flex items-center gap-1.5">
                        <i class="fa-solid fa-plus"></i> Tambah Data
                    </a>
                </div>
                
                @php
                    $balitas = auth()->user()->balitas ?? collect();
                @endphp
                
                @if($balitas->count() > 0)
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        @foreach($balitas as $balita)
                            @php
                                $latestPemeriksaan = $balita->pemeriksaans->sortByDesc('tanggal_pemeriksaan')->first();
                                $statusTerakhir = $latestPemeriksaan ? $latestPemeriksaan->status_pertumbuhan : 'Belum Diperiksa';
                                $statusBadge = match(true) {
                                    $statusTerakhir === 'Sangat Stunting' => 'text-red-800 bg-red-100 border-red-300',
                                    $statusTerakhir === 'Stunting' => 'text-orange-800 bg-orange-100 border-orange-300',
                                    $statusTerakhir === 'Risiko Stunting' => 'text-yellow-800 bg-yellow-100 border-yellow-300',
                                    $statusTerakhir === 'Normal' => 'text-green-800 bg-green-100 border-green-300',
                                    default => 'text-gray-700 bg-gray-100 border-gray-300',
                                };
                            @endphp
                            <a href="{{ route('balitas.show', $balita->id) }}" class="block p-5 bg-white border border-gray-100 shadow-sm rounded-2xl hover:shadow-md hover:border-[#6FAF90]/50 transition group">
                                <div class="flex items-center justify-between mb-3">
                                    <h4 class="font-bold text-gray-900 group-hover:text-[#6FAF90] transition">{{ $balita->nama_balita }}</h4>
                                    <i class="fa-solid fa-angle-right text-gray-400 group-hover:text-[#6FAF90] transition"></i>
                                </div>
                                <div class="flex items-center gap-2 mb-3 text-sm text-gray-500 font-medium">
                                    <span><i class="fa-solid {{ $balita->jenis_kelamin == 'L' ? 'fa-mars text-blue-500' : 'fa-venus text-pink-500' }}"></i> {{ $balita->jenis_kelamin == 'L' ? 'Laki-laki' : 'Perempuan' }}</span>
                                </div>
                                <span class="inline-flex px-3 py-1 text-xs border rounded-lg font-bold {{ $statusBadge }}">
                                    {{ $statusTerakhir }}
                                </span>
                            </a>
                        @endforeach
                    </div>
                @else
                    <div class="p-8 text-center bg-white border border-gray-100 shadow-sm rounded-[2rem]">
                        <div class="w-16 h-16 rounded-full bg-gray-50 flex items-center justify-center text-gray-400 mx-auto mb-4">
                            <i class="fa-solid fa-children text-2xl"></i>
                        </div>
                        <p class="text-gray-500 font-medium mb-4">Belum ada data anak yang didaftarkan.</p>
                        <a href="{{ route('balitas.create') }}" class="inline-flex items-center gap-2 px-6 py-3 bg-[#6FAF90] text-white font-bold rounded-xl hover:bg-[#4d8a6c] transition shadow-sm">
                            <i class="fa-solid fa-plus"></i> Tambah Data Anak
                        </a>
                    </div>
                @endif
            </div>

            <!-- Delete Account Modal (Hidden) -->
            <x-modal name="confirm-user-deletion" :show="$errors->userDeletion->isNotEmpty()" focusable>
                <form method="post" action="{{ route('profile.destroy') }}" class="p-8">
                    @csrf
                    @method('delete')

                    <h2 class="text-xl font-extrabold text-gray-900 mb-2">
                        Apakah Anda yakin ingin menghapus akun Anda?
                    </h2>

                    <p class="mt-1 text-sm text-gray-500 font-medium">
                        Setelah akun Anda dihapus, semua data balita dan riwayat pengukuran akan hilang secara permanen. Silakan masukkan kata sandi Anda untuk mengonfirmasi penghapusan.
                    </p>

                    <div class="mt-6">
                        <label for="password" class="sr-only">Kata Sandi</label>
                        <input
                            id="password"
                            name="password"
                            type="password"
                            class="w-full bg-gray-50 border border-gray-200 px-4 py-3 rounded-xl focus:outline-none focus:border-red-500 focus:ring-2 focus:ring-red-500/20 transition text-gray-900"
                            placeholder="Masukkan Kata Sandi"
                        />

                        <x-input-error :messages="$errors->userDeletion->get('password')" class="mt-2" />
                    </div>

                    <div class="mt-8 flex justify-end gap-3">
                        <button type="button" x-on:click="$dispatch('close')" class="px-6 py-3 bg-white border border-gray-200 text-gray-700 font-bold rounded-xl hover:bg-gray-50 transition">
                            Batal
                        </button>

                        <button type="submit" class="px-6 py-3 bg-red-600 text-white font-bold rounded-xl hover:bg-red-700 transition shadow-md">
                            Hapus Akun
                        </button>
                    </div>
                </form>
            </x-modal>

        </div>
    </div>
@endsection
