<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Balita;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class BalitaController extends Controller
{
    public function index()
    {
        $balitas = Balita::where('user_id', auth('api')->id())->get();
        
        return response()->json([
            'success' => true,
            'message' => 'Daftar balita berhasil diambil',
            'data' => $balitas
        ], 200);
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'nama_balita' => 'required|max:255',
            'jenis_kelamin' => 'required|in:L,P',
            'tanggal_lahir' => 'required|date',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validasi gagal',
                'errors' => $validator->errors()
            ], 400);
        }

        $balita = Balita::create([
            'user_id' => auth('api')->id(),
            'nama_balita' => $request->nama_balita,
            'jenis_kelamin' => $request->jenis_kelamin,
            'tanggal_lahir' => $request->tanggal_lahir,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Data balita berhasil ditambahkan',
            'data' => $balita
        ], 201);
    }

    public function show($id)
    {
        $balita = Balita::where('user_id', auth('api')->id())->find($id);

        if (!$balita) {
            return response()->json([
                'success' => false,
                'message' => 'Data balita tidak ditemukan'
            ], 404);
        }

        $balita->load('pemeriksaans');

        return response()->json([
            'success' => true,
            'message' => 'Data detail balita berhasil diambil',
            'data' => $balita
        ], 200);
    }

    public function update(Request $request, $id)
    {
        $balita = Balita::where('user_id', auth('api')->id())->find($id);

        if (!$balita) {
            return response()->json([
                'success' => false,
                'message' => 'Data balita tidak ditemukan'
            ], 404);
        }

        $validator = Validator::make($request->all(), [
            'nama_balita' => 'required|max:255',
            'jenis_kelamin' => 'required|in:L,P',
            'tanggal_lahir' => 'required|date',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validasi gagal',
                'errors' => $validator->errors()
            ], 400);
        }

        $balita->update($request->only(['nama_balita', 'jenis_kelamin', 'tanggal_lahir']));

        return response()->json([
            'success' => true,
            'message' => 'Data balita berhasil diupdate',
            'data' => $balita
        ], 200);
    }

    public function destroy($id)
    {
        $balita = Balita::where('user_id', auth('api')->id())->find($id);

        if (!$balita) {
            return response()->json([
                'success' => false,
                'message' => 'Data balita tidak ditemukan'
            ], 404);
        }

        $balita->delete();

        return response()->json([
            'success' => true,
            'message' => 'Data balita berhasil dihapus'
        ], 200);
    }
}
