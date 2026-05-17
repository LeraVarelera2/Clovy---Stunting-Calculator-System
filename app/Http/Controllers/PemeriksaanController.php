<?php

namespace App\Http\Controllers;

use App\Models\Balita;
use Illuminate\Http\Request;
use App\Services\StuntingDetectionService;
use App\Repositories\PemeriksaanRepositoryInterface;

class PemeriksaanController extends Controller
{
    protected $pemeriksaanRepository;
    protected $stuntingService;

    public function __construct(
        PemeriksaanRepositoryInterface $pemeriksaanRepository,
        StuntingDetectionService $stuntingService
    ) {
        $this->pemeriksaanRepository = $pemeriksaanRepository;
        $this->stuntingService = $stuntingService;
    }

    public function create(Balita $balita)
    {
        return view('pemeriksaans.create', compact('balita'));
    }

    public function store(Request $request, Balita $balita)
    {
        $validated = $request->validate([
            'tanggal_pemeriksaan' => 'required|date',
            'tinggi_badan' => 'required|numeric',
            'berat_badan' => 'nullable|numeric',
        ]);

        $umur = $this->stuntingService->hitungUmurBulan(
            $balita->tanggal_lahir,
            $validated['tanggal_pemeriksaan']
        );

        $fileWHO = $this->stuntingService->tentukanFileWHO(
            $balita->jenis_kelamin,
            $umur
        );

        $csvData = $this->stuntingService->bacaCSVWHO($fileWHO);

        $dataWHO = $this->stuntingService->cariDataWHO(
            $csvData,
            $umur
        );

        $hasil = $this->stuntingService->tentukanStatus(
            $validated['tinggi_badan'],
            $dataWHO
        );

        $this->pemeriksaanRepository->create([
            'balita_id' => $balita->id,
            'tanggal_pemeriksaan' => $validated['tanggal_pemeriksaan'],
            'umur_bulan' => $umur,
            'tinggi_badan' => $validated['tinggi_badan'],
            'berat_badan' => $validated['berat_badan'],
            'status_pertumbuhan' => $hasil['status'],
            'sd_result' => $hasil['sd'],
            'rekomendasi' => $hasil['rekomendasi'],
        ]);

        return redirect()
            ->route('balitas.show', $balita->id)
            ->with('success', 'Pemeriksaan berhasil ditambahkan.');
    }

    public function edit(Balita $balita, \App\Models\Pemeriksaan $pemeriksaan)
    {
        abort_unless($pemeriksaan->balita_id === $balita->id, 403);

        return view('pemeriksaans.edit', compact('balita', 'pemeriksaan'));
    }

    public function update(Request $request, Balita $balita, \App\Models\Pemeriksaan $pemeriksaan)
    {
        abort_unless($pemeriksaan->balita_id === $balita->id, 403);

        $validated = $request->validate([
            'tanggal_pemeriksaan' => 'required|date',
            'tinggi_badan' => 'required|numeric',
            'berat_badan' => 'nullable|numeric',
        ]);

        $umur = $this->stuntingService->hitungUmurBulan(
            $balita->tanggal_lahir,
            $validated['tanggal_pemeriksaan']
        );

        $fileWHO = $this->stuntingService->tentukanFileWHO(
            $balita->jenis_kelamin,
            $umur
        );

        $csvData = $this->stuntingService->bacaCSVWHO($fileWHO);

        $dataWHO = $this->stuntingService->cariDataWHO(
            $csvData,
            $umur
        );

        $hasil = $this->stuntingService->tentukanStatus(
            $validated['tinggi_badan'],
            $dataWHO
        );

        $pemeriksaan->update([
            'tanggal_pemeriksaan' => $validated['tanggal_pemeriksaan'],
            'umur_bulan' => $umur,
            'tinggi_badan' => $validated['tinggi_badan'],
            'berat_badan' => $validated['berat_badan'],
            'status_pertumbuhan' => $hasil['status'],
            'sd_result' => $hasil['sd'],
            'rekomendasi' => $hasil['rekomendasi'],
        ]);

        return redirect()
            ->route('balitas.show', $balita->id)
            ->with('success', 'Pemeriksaan berhasil diupdate.');
    }

    public function destroy(Balita $balita, \App\Models\Pemeriksaan $pemeriksaan)
    {
        abort_unless($pemeriksaan->balita_id === $balita->id, 403);

        $this->pemeriksaanRepository->delete($pemeriksaan->id);

        return redirect()
            ->route('balitas.show', $balita->id)
            ->with('success', 'Pemeriksaan berhasil dihapus.');
    }
}
