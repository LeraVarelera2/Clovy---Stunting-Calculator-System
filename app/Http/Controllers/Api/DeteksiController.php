<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Services\StuntingDetectionService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class DeteksiController extends Controller
{
    protected $stuntingService;

    public function __construct(StuntingDetectionService $stuntingService)
    {
        $this->stuntingService = $stuntingService;
    }

    public function deteksi(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'jenis_kelamin' => 'required|in:L,P',
            'umur_bulan' => 'required|integer|min:0|max:60',
            'tinggi_badan' => 'required|numeric|min:20|max:150',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Data input tidak valid',
                'errors' => $validator->errors()
            ], 400);
        }

        $umur = $request->umur_bulan;
        
        $fileWHO = $this->stuntingService->tentukanFileWHO(
            $request->jenis_kelamin,
            $umur
        );

        $csvData = $this->stuntingService->bacaCSVWHO($fileWHO);
        $dataWHO = $this->stuntingService->cariDataWHO($csvData, $umur);

        if (!$dataWHO) {
            return response()->json([
                'success' => false,
                'message' => 'Data WHO untuk umur ini tidak ditemukan (maksimal 60 bulan)'
            ], 404);
        }

        $hasil = $this->stuntingService->tentukanStatus($request->tinggi_badan, $dataWHO);

        return response()->json([
            'success' => true,
            'message' => 'Analisis stunting berhasil',
            'data' => [
                'umur_bulan' => $umur,
                'tinggi_badan' => $request->tinggi_badan,
                'jenis_kelamin' => $request->jenis_kelamin,
                'status' => $hasil['status'],
                'sd_result' => $hasil['sd'],
                'rekomendasi' => $hasil['rekomendasi']
            ]
        ], 200);
    }
}
