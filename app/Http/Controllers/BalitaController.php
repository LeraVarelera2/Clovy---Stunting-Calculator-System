<?php

namespace App\Http\Controllers;

use App\Repositories\BalitaRepositoryInterface;
use Illuminate\Http\Request;

class BalitaController extends Controller
{
    protected $balitaRepository;

    public function __construct(BalitaRepositoryInterface $balitaRepository)
    {
        $this->balitaRepository = $balitaRepository;
    }

    public function index()
    {
        $balitas = $this->balitaRepository
            ->getAllByUser(auth()->id());

        return view('balitas.index', compact('balitas'));
    }

    public function create()
    {
        return view('balitas.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_balita' => 'required|max:255',
            'jenis_kelamin' => 'required|in:L,P',
            'tanggal_lahir' => 'required|date',
        ]);

        $validated['user_id'] = auth()->id();

        $this->balitaRepository->create($validated);

        return redirect()
            ->route('balitas.index')
            ->with('success', 'Data balita berhasil ditambahkan.');
    }

    public function show(string $id)
    {
        $balita = $this->balitaRepository->findById($id);

        return view('balitas.show', compact('balita'));
    }

    public function edit(string $id)
    {
        $balita = $this->balitaRepository->findById($id);

        return view('balitas.edit', compact('balita'));
    }

    public function update(Request $request, string $id)
    {
        $validated = $request->validate([
            'nama_balita' => 'required|max:255',
            'jenis_kelamin' => 'required|in:L,P',
            'tanggal_lahir' => 'required|date',
        ]);

        $this->balitaRepository->update($id, $validated);

        return redirect()
            ->route('balitas.index')
            ->with('success', 'Data balita berhasil diupdate.');
    }

    public function destroy(string $id)
    {
        $this->balitaRepository->delete($id);

        return redirect()
            ->route('balitas.index')
            ->with('success', 'Data balita berhasil dihapus.');
    }
}