<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Balita;
use App\Models\Pemeriksaan;
use App\Services\StuntingDetectionService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class PemeriksaanController extends Controller
{
    protected $stuntingService;

    public function __construct(StuntingDetectionService $stuntingService)
    {
        $this->stuntingService = $stuntingService;
    }

    public function index()
    {
        $userId = auth('api')->id();
        
        $pemeriksaans = Pemeriksaan::whereHas('balita', function($query) use ($userId) {
            $query->where('user_id', $userId);
        })->with('balita:id,nama_balita')->get();

        return response()->json([
            'success' => true,
            'message' => 'Daftar riwayat pemeriksaan berhasil diambil',
            'data' => $pemeriksaans
        ], 200);
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'balita_id' => 'required|exists:balitas,id',
            'tanggal_pemeriksaan' => 'required|date',
            'tinggi_badan' => 'required|numeric',
            'berat_badan' => 'nullable|numeric',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validasi gagal',
                'errors' => $validator->errors()
            ], 400);
        }

        $balita = Balita::where('user_id', auth('api')->id())->find($request->balita_id);

        if (!$balita) {
            return response()->json([
                'success' => false,
                'message' => 'Balita tidak ditemukan atau Anda tidak memiliki akses'
            ], 403);
        }

        $umur = $this->stuntingService->hitungUmurBulan(
            $balita->tanggal_lahir,
            $request->tanggal_pemeriksaan
        );

        $fileWHO = $this->stuntingService->tentukanFileWHO(
            $balita->jenis_kelamin,
            $umur
        );

        $csvData = $this->stuntingService->bacaCSVWHO($fileWHO);
        $dataWHO = $this->stuntingService->cariDataWHO($csvData, $umur);
        
        if(!$dataWHO) {
             return response()->json([
                'success' => false,
                'message' => 'Data WHO untuk umur ini tidak ditemukan (Umur > 60 bulan)'
            ], 400);
        }
        
        $hasil = $this->stuntingService->tentukanStatus($request->tinggi_badan, $dataWHO);

        $pemeriksaan = Pemeriksaan::create([
            'balita_id' => $balita->id,
            'tanggal_pemeriksaan' => $request->tanggal_pemeriksaan,
            'umur_bulan' => $umur,
            'tinggi_badan' => $request->tinggi_badan,
            'berat_badan' => $request->berat_badan,
            'status_pertumbuhan' => $hasil['status'],
            'sd_result' => $hasil['sd'],
            'rekomendasi' => $hasil['rekomendasi'],
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Pemeriksaan berhasil ditambahkan',
            'data' => $pemeriksaan
        ], 201);
    }

    public function show($id)
    {
        $userId = auth('api')->id();
        
        $pemeriksaan = Pemeriksaan::whereHas('balita', function($query) use ($userId) {
            $query->where('user_id', $userId);
        })->with('balita:id,nama_balita')->find($id);

        if (!$pemeriksaan) {
            return response()->json([
                'success' => false,
                'message' => 'Data pemeriksaan tidak ditemukan'
            ], 404);
        }

        return response()->json([
            'success' => true,
            'message' => 'Detail pemeriksaan berhasil diambil',
            'data' => $pemeriksaan
        ], 200);
    }

    public function update(Request $request, $id)
    {
        $validator = Validator::make($request->all(), [
            'tanggal_pemeriksaan' => 'required|date',
            'tinggi_badan' => 'required|numeric',
            'berat_badan' => 'nullable|numeric',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validasi gagal',
                'errors' => $validator->errors()
            ], 400);
        }

        $userId = auth('api')->id();
        
        $pemeriksaan = Pemeriksaan::whereHas('balita', function($query) use ($userId) {
            $query->where('user_id', $userId);
        })->find($id);

        if (!$pemeriksaan) {
            return response()->json([
                'success' => false,
                'message' => 'Data pemeriksaan tidak ditemukan'
            ], 404);
        }

        $balita = $pemeriksaan->balita;

        $umur = $this->stuntingService->hitungUmurBulan(
            $balita->tanggal_lahir,
            $request->tanggal_pemeriksaan
        );

        $fileWHO = $this->stuntingService->tentukanFileWHO(
            $balita->jenis_kelamin,
            $umur
        );

        $csvData = $this->stuntingService->bacaCSVWHO($fileWHO);
        $dataWHO = $this->stuntingService->cariDataWHO($csvData, $umur);
        
        if(!$dataWHO) {
             return response()->json([
                'success' => false,
                'message' => 'Data WHO untuk umur ini tidak ditemukan (Umur > 60 bulan)'
            ], 400);
        }

        $hasil = $this->stuntingService->tentukanStatus($request->tinggi_badan, $dataWHO);

        $pemeriksaan->update([
            'tanggal_pemeriksaan' => $request->tanggal_pemeriksaan,
            'umur_bulan' => $umur,
            'tinggi_badan' => $request->tinggi_badan,
            'berat_badan' => $request->berat_badan,
            'status_pertumbuhan' => $hasil['status'],
            'sd_result' => $hasil['sd'],
            'rekomendasi' => $hasil['rekomendasi'],
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Pemeriksaan berhasil diupdate',
            'data' => $pemeriksaan
        ], 200);
    }

    public function destroy($id)
    {
        $userId = auth('api')->id();
        
        $pemeriksaan = Pemeriksaan::whereHas('balita', function($query) use ($userId) {
            $query->where('user_id', $userId);
        })->find($id);

        if (!$pemeriksaan) {
            return response()->json([
                'success' => false,
                'message' => 'Data pemeriksaan tidak ditemukan'
            ], 404);
        }

        $pemeriksaan->delete();

        return response()->json([
            'success' => true,
            'message' => 'Data pemeriksaan berhasil dihapus'
        ], 200);
    }
}
