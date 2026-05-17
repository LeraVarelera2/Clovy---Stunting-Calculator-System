@extends('layouts.admin')

@section('title', 'Data User')

@section('content')

<div class="bg-white rounded-[32px] border border-gray-100 shadow-sm overflow-hidden mb-8">
    
    <div class="p-8 border-b border-gray-100 flex flex-col md:flex-row md:items-center justify-between gap-4">
        <div>
            <h2 class="text-xl font-bold text-gray-900">Manajemen Pengguna</h2>
            <p class="text-sm text-gray-500 mt-1">Mengelola akun orang tua/wali balita.</p>
        </div>
        <div class="flex items-center gap-3">
            <a href="{{ route('admin.users.create') }}" class="bg-[#6FAF90] hover:bg-[#5a9c7d] text-white px-5 py-3 rounded-xl font-semibold transition shadow-sm flex items-center gap-2">
                <i class="fa-solid fa-plus"></i> Tambah User Baru
            </a>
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

    <div class="overflow-x-auto">
        <table class="w-full text-left">
            <thead class="bg-[#f5f7f9] text-gray-500 text-sm">
                <tr>
                    <th class="px-8 py-5 font-semibold rounded-tl-3xl">Nama Lengkap</th>
                    <th class="px-8 py-5 font-semibold">Email</th>
                    <th class="px-8 py-5 font-semibold">Tanggal Daftar</th>
                    <th class="px-8 py-5 font-semibold text-center rounded-tr-3xl">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100 text-gray-700">
                @forelse($users as $user)
                    <tr class="hover:bg-gray-50 transition">
                        <td class="px-8 py-5 font-bold text-gray-900">
                            {{ $user->name }}
                        </td>
                        <td class="px-8 py-5">
                            {{ $user->email }}
                        </td>
                        <td class="px-8 py-5">
                            {{ $user->created_at->format('d M Y H:i') }}
                        </td>
                        <td class="px-8 py-5 text-center space-x-2">
                            <a href="{{ route('admin.users.edit', $user->id) }}" class="inline-flex items-center gap-1.5 px-4 py-2 bg-yellow-50 text-yellow-600 rounded-xl hover:bg-yellow-100 font-bold transition">
                                <i class="fa-solid fa-pen"></i> Edit
                            </a>
                            <form action="{{ route('admin.users.destroy', $user->id) }}" method="POST" class="inline-block" id="form-delete-{{ $user->id }}">
                                @csrf
                                @method('DELETE')
                                <button type="button" onclick="confirmDelete('form-delete-{{ $user->id }}')" class="inline-flex items-center gap-1.5 px-4 py-2 bg-red-50 text-red-600 rounded-xl hover:bg-red-100 font-bold transition">
                                    <i class="fa-solid fa-trash-can"></i> Hapus
                                </button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="px-8 py-10 text-center text-gray-500">
                            Belum ada data user.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

</div>

@endsection
