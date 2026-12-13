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
            ->orderBy('case_code')
            ->get();

        return response()->json([
            'success' => true,
            'message' => 'Daftar kasus berhasil diambil',
            'total_data' => $cases->count(),
            'data' => $cases,
        ], 200);
    }
}
