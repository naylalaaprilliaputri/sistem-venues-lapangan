<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Lapangan;
use Illuminate\Http\JsonResponse;

class LapanganApiController extends Controller
{
    public function index(): JsonResponse
    {
        $lapangan = Lapangan::all();

        return response()->json([
            'status'  => 'success',
            'message' => 'Data lapangan berhasil diambil',
            'data'    => $lapangan,
        ], 200);
    }

    public function show($id): JsonResponse
    {
        $lapangan = Lapangan::find($id);

        if (! $lapangan) {
            return response()->json([
                'status'  => 'error',
                'message' => 'Data lapangan tidak ditemukan',
            ], 404);
        }

        return response()->json([
            'status' => 'success',
            'data'   => $lapangan,
        ], 200);
    }
}