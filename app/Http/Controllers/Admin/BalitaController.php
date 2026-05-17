<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Balita;
use App\Models\User;

class BalitaController extends Controller
{
    public function index()
    {
        $balitas = Balita::with('user')->latest()->get();
        return view('admin.balitas.index', compact('balitas'));
    }

    public function create()
    {
        $users = User::where('role', 'user')->get();
        return view('admin.balitas.create', compact('users'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'user_id' => 'required|exists:users,id',
            'nama_balita' => 'required|string|max:255',
            'jenis_kelamin' => 'required|in:L,P',
            'tanggal_lahir' => 'required|date|before_or_equal:today',
        ]);

        Balita::create($request->all());

        return redirect()->route('admin.balitas.index')->with('success', 'Data balita berhasil ditambahkan.');
    }

    public function edit(Balita $balita)
    {
        $users = User::where('role', 'user')->get();
        return view('admin.balitas.edit', compact('balita', 'users'));
    }

    public function update(Request $request, Balita $balita)
    {
        $request->validate([
            'user_id' => 'required|exists:users,id',
            'nama_balita' => 'required|string|max:255',
            'jenis_kelamin' => 'required|in:L,P',
            'tanggal_lahir' => 'required|date|before_or_equal:today',
        ]);

        $balita->update($request->all());

        return redirect()->route('admin.balitas.index')->with('success', 'Data balita berhasil diperbarui.');
    }

    public function destroy(Balita $balita)
    {
        $balita->delete();
        return redirect()->route('admin.balitas.index')->with('success', 'Data balita berhasil dihapus.');
    }
}
