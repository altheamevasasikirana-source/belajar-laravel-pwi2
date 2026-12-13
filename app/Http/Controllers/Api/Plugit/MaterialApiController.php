<?php

namespace App\Http\Controllers\Api\Plugit;

use App\Http\Controllers\Controller;
use App\Models\Material;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class MaterialApiController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $query = Material::where('is_active', true);

        if ($request->filled('category')) {
            $category = strtolower((string) $request->query('category'));

            if (!array_key_exists($category, Material::CATEGORIES)) {
                return response()->json([
                    'success' => false,
                    'message' => 'Kategori materi tidak valid. Gunakan: belajar, kartu, atau tutorial.',
                    'data' => null,
                ], 422);
            }

            $query->where('category', $category);
        }

        $materials = $query->orderBy('sort_order')->orderBy('id')->get();

        return response()->json([
            'success' => true,
            'message' => 'Daftar materi berhasil diambil',
            'total_data' => $materials->count(),
            'data' => $materials,
        ], 200);
    }

    public function show($id): JsonResponse
    {
        $material = Material::where('is_active', true)->find($id);

        if (!$material) {
            return response()->json([
                'success' => false,
                'message' => 'Materi dengan ID ' . $id . ' tidak ditemukan',
                'data' => null,
            ], 404);
        }

        return response()->json([
            'success' => true,
            'message' => 'Detail materi berhasil diambil',
            'data' => $material,
        ], 200);
    }
}
