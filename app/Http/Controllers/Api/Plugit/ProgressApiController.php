<?php

namespace App\Http\Controllers\Api\Plugit;

use App\Http\Controllers\Controller;
use App\Models\GameCase;
use App\Models\PlayerProgress;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class ProgressApiController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $progress = PlayerProgress::with('gameCase:id,case_code,title,description')
            ->where('user_id', $request->user()->id)
            ->orderByDesc('played_at')
            ->get();

        return response()->json([
            'success' => true,
            'message' => 'Daftar progres pemain berhasil diambil',
            'total_data' => $progress->count(),
            'data' => $progress,
        ], 200);
    }

    public function store(Request $request): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'case_code' => 'required_without:game_case_id|nullable|string|max:50',
            'game_case_id' => 'required_without:case_code|nullable|integer',
            'ending_achieved' => 'required|string|max:150',
            'notes' => 'nullable|string|max:1000',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => $validator->errors()->first(),
                'errors' => $validator->errors(),
                'data' => null,
            ], 422);
        }

        $gameCase = $request->filled('game_case_id')
            ? GameCase::find($request->input('game_case_id'))
            : GameCase::where('case_code', $request->input('case_code'))->first();

        if (!$gameCase) {
            return response()->json([
                'success' => false,
                'message' => 'Kasus tidak ditemukan di database.',
                'data' => null,
            ], 404);
        }

        $progress = PlayerProgress::updateOrCreate(
            [
                'user_id' => $request->user()->id,
                'game_case_id' => $gameCase->id,
            ],
            [
                'ending_achieved' => $request->input('ending_achieved'),
                'notes' => $request->input('notes'),
                'played_at' => now(),
            ]
        );

        $progress->load('gameCase:id,case_code,title');

        return response()->json([
            'success' => true,
            'message' => 'Progres pemain berhasil disimpan',
            'data' => $progress,
        ], 200);
    }
}
