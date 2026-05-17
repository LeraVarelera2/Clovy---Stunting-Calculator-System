<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Pemeriksaan;
use App\Models\Balita;
use App\Services\StuntingDetectionService;

class PemeriksaanController extends Controller
{
    public function index()
    {
        $pemeriksaans = Pemeriksaan::with('balita')->latest('tanggal_pemeriksaan')->get();
        return view('admin.pemeriksaans.index', compact('pemeriksaans'));
    }

    public function create()
    {
        $balitas = Balita::all();
        return view('admin.pemeriksaans.create', compact('balitas'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'balita_id' => 'required|exists:balitas,id',
            'tanggal_pemeriksaan' => 'required|date|before_or_equal:today',
            'tinggi_badan' => 'required|numeric|min:20|max:150',
            'berat_badan' => 'nullable|numeric|min:1|max:50',
        ]);

        $balita = Balita::findOrFail($request->balita_id);
        $service = new StuntingDetectionService();

        $umurBulan = $service->hitungUmurBulan($balita->tanggal_lahir, $request->tanggal_pemeriksaan);
        
        $fileName = $service->tentukanFileWHO($balita->jenis_kelamin, $umurBulan);
        $dataCSV = $service->bacaCSVWHO($fileName);
        $dataWHO = $service->cariDataWHO($dataCSV, $umurBulan);
        $hasilStatus = $service->tentukanStatus($request->tinggi_badan, $dataWHO);

        Pemeriksaan::create([
            'balita_id' => $balita->id,
            'tanggal_pemeriksaan' => $request->tanggal_pemeriksaan,
            'umur_bulan' => $umurBulan,
            'tinggi_badan' => $request->tinggi_badan,
            'berat_badan' => $request->berat_badan,
            'status_pertumbuhan' => $hasilStatus['status'],
            'rekomendasi' => $hasilStatus['rekomendasi'],
        ]);

        return redirect()->route('admin.pemeriksaans.index')->with('success', 'Data pemeriksaan berhasil ditambahkan.');
    }

    public function edit(Pemeriksaan $pemeriksaan)
    {
        $balitas = Balita::all();
        return view('admin.pemeriksaans.edit', compact('pemeriksaan', 'balitas'));
    }

    public function update(Request $request, Pemeriksaan $pemeriksaan)
    {
        $request->validate([
            'balita_id' => 'required|exists:balitas,id',
            'tanggal_pemeriksaan' => 'required|date|before_or_equal:today',
            'tinggi_badan' => 'required|numeric|min:20|max:150',
            'berat_badan' => 'nullable|numeric|min:1|max:50',
        ]);

        $balita = Balita::findOrFail($request->balita_id);
        $service = new StuntingDetectionService();

        $umurBulan = $service->hitungUmurBulan($balita->tanggal_lahir, $request->tanggal_pemeriksaan);
        
        $fileName = $service->tentukanFileWHO($balita->jenis_kelamin, $umurBulan);
        $dataCSV = $service->bacaCSVWHO($fileName);
        $dataWHO = $service->cariDataWHO($dataCSV, $umurBulan);
        $hasilStatus = $service->tentukanStatus($request->tinggi_badan, $dataWHO);

        $pemeriksaan->update([
            'balita_id' => $balita->id,
            'tanggal_pemeriksaan' => $request->tanggal_pemeriksaan,
            'umur_bulan' => $umurBulan,
            'tinggi_badan' => $request->tinggi_badan,
            'berat_badan' => $request->berat_badan,
            'status_pertumbuhan' => $hasilStatus['status'],
            'rekomendasi' => $hasilStatus['rekomendasi'],
        ]);

        return redirect()->route('admin.pemeriksaans.index')->with('success', 'Data pemeriksaan berhasil diperbarui.');
    }

    public function destroy(Pemeriksaan $pemeriksaan)
    {
        $pemeriksaan->delete();
        return redirect()->route('admin.pemeriksaans.index')->with('success', 'Data pemeriksaan berhasil dihapus.');
    }
}
