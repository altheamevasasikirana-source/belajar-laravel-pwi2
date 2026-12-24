<?php

namespace App\Http\Controllers\Api\Plugit;

use App\Http\Controllers\Controller;
use App\Models\GameCase;
use App\Models\PlayerScan;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Validator;

class ScanApiController extends Controller
{
    /**
     * POST /api/plugit/scan
     * Dipanggil game saat marker halaman buku terdeteksi.
     * scanned_at opsional, dipakai saat scan dikirim ulang setelah offline.
     */
    public function store(Request $request): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'marker_name' => 'required|string|max:100',
            'scanned_at' => 'nullable|date',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => $validator->errors()->first(),
                'errors' => $validator->errors(),
                'data' => null,
            ], 422);
        }

        $markerLower = strtolower((string) $request->input('marker_name'));
        $gameCase = GameCase::where('is_active', true)
            ->whereRaw('LOWER(marker_name) = ?', [$markerLower])
            ->first();

        if (!$gameCase) {
            return response()->json([
                'success' => false,
                'message' => 'Halaman dengan marker ini tidak ditemukan.',
                'data' => null,
            ], 404);
        }

        $waktu = $request->filled('scanned_at')
            ? Carbon::parse($request->input('scanned_at'))
            : now();

        $scan = PlayerScan::firstOrNew([
            'user_id' => $request->user()->id,
            'game_case_id' => $gameCase->id,
        ]);

        $first = $scan->first_scanned_at;
        $last = $scan->last_scanned_at;

        $scan->first_scanned_at = ($first === null || $waktu->lt($first)) ? $waktu : $first;
        $scan->last_scanned_at = ($last === null || $waktu->gt($last)) ? $waktu : $last;
        $scan->scan_count = ($scan->scan_count ?? 0) + 1;
        $scan->save();

        return response()->json([
            'success' => true,
            'message' => 'Scan halaman berhasil dicatat',
            'data' => [
                'page_number' => $gameCase->page_number,
                'marker_name' => $gameCase->marker_name,
                'scan_count' => $scan->scan_count,
            ],
        ], 200);
    }

    /**
     * DELETE /api/plugit/scan/{markerName}
     * Pemain menghapus riwayat scan miliknya sendiri untuk satu halaman.
     */
    public function destroy(Request $request, string $markerName): JsonResponse
    {
        $scan = PlayerScan::where('user_id', $request->user()->id)
            ->whereHas('gameCase', function ($query) use ($markerName) {
                $query->whereRaw('LOWER(marker_name) = ?', [strtolower($markerName)]);
            })
            ->first();

        if (!$scan) {
            return response()->json([
                'success' => false,
                'message' => 'Riwayat scan tidak ditemukan.',
                'data' => null,
            ], 404);
        }

        $scan->delete();

        return response()->json([
            'success' => true,
            'message' => 'Riwayat scan berhasil dihapus',
            'data' => null,
        ], 200);
    }
}
