<?php

namespace App\Http\Controllers\Api\Plugit;

use App\Http\Controllers\Controller;
use App\Models\GameCase;
use Illuminate\Http\JsonResponse;

class CaseApiController extends Controller
{
    public function index(): JsonResponse
    {
        $cases = GameCase::where('is_active', true)
            ->orderByRaw('page_number IS NULL, page_number ASC')
            ->orderBy('case_code')
            ->get();

        return response()->json([
            'success' => true,
            'message' => 'Daftar halaman buku AR berhasil diambil',
            'total_data' => $cases->count(),
            'data' => $cases,
        ], 200);
    }

    /**
     * GET /api/plugit/cases/{codeOrId}
     * Mengambil detail 1 halaman buku beserta info_text berdasarkan ID, case_code, atau marker_name.
     */
    public function show(string $codeOrId): JsonResponse
    {
        $gameCase = GameCase::where('is_active', true)
            ->where(function ($query) use ($codeOrId) {
                if (ctype_digit($codeOrId)) {
                    $query->where('id', (int) $codeOrId)
                        ->orWhere('case_code', $codeOrId)
                        ->orWhere('marker_name', $codeOrId);
                } else {
                    $query->where('marker_name', $codeOrId)
                        ->orWhere('case_code', strtoupper($codeOrId));
                }
            })
            ->first();

        if (!$gameCase) {
            return response()->json([
                'success' => false,
                'message' => 'Halaman buku AR tidak ditemukan',
                'data' => null,
            ], 404);
        }

        return response()->json([
            'success' => true,
            'message' => 'Detail halaman buku AR berhasil diambil',
            'data' => $gameCase,
        ], 200);
    }
}
