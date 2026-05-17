<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Balita;

class AdminController extends Controller
{
    public function usersIndex()
    {
        $users = User::where('role', 'user')->latest()->get();
        return view('admin.users.index', compact('users'));
    }

    public function usersDestroy(User $user)
    {
        if ($user->role === 'admin') {
            return redirect()->route('admin.users.index')->with('error', 'Admin tidak bisa dihapus.');
        }

        $user->delete();
        return redirect()->route('admin.users.index')->with('success', 'User dan data balita terkait berhasil dihapus.');
    }

    public function balitasIndex()
    {
        $balitas = Balita::with('user')->latest()->get();
        return view('admin.balitas.index', compact('balitas'));
    }

    public function balitasDestroy(Balita $balita)
    {
        $balita->delete();
        return redirect()->route('admin.balitas.index')->with('success', 'Data balita berhasil dihapus.');
    }
}
