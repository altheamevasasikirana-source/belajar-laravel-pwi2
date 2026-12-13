<?php

namespace App\Http\Controllers\Plugit;

use App\Http\Controllers\Controller;
use App\Models\Material;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;

class PlugitMaterialController extends Controller
{
    public function index(Request $request)
    {
        $category = $request->query('category');
        $query = Material::orderBy('category')->orderBy('sort_order')->orderBy('id');

        if ($category && array_key_exists($category, Material::CATEGORIES)) {
            $query->where('category', $category);
        } else {
            $category = null;
        }

        $materials = $query->paginate(10)->withQueryString();
        $categories = Material::CATEGORIES;

        return view('pages.plugit.materials.index', compact('materials', 'categories', 'category'));
    }

    public function create()
    {
        $categories = Material::CATEGORIES;
        return view('pages.plugit.materials.form', [
            'material' => new Material(['is_active' => true, 'sort_order' => 0]),
            'categories' => $categories,
            'isEdit' => false,
        ]);
    }

    public function store(Request $request)
    {
        $validated = $this->validateMaterial($request);
        $imagePath = $this->resolveImagePath($request);

        Material::create([
            'category' => $validated['category'],
            'title' => $validated['title'],
            'content' => $validated['content'],
            'image_path' => $imagePath,
            'sort_order' => $validated['sort_order'] ?? 0,
            'is_active' => $request->boolean('is_active'),
        ]);

        return redirect('/plugit/materials')->with('message', 'Materi berhasil ditambahkan.');
    }

    public function edit($id)
    {
        $material = Material::findOrFail($id);
        $categories = Material::CATEGORIES;

        return view('pages.plugit.materials.form', [
            'material' => $material,
            'categories' => $categories,
            'isEdit' => true,
        ]);
    }

    public function update(Request $request, $id)
    {
        $material = Material::findOrFail($id);
        $validated = $this->validateMaterial($request);

        $imagePath = $material->image_path;

        if ($request->boolean('remove_image')) {
            $this->deleteLocalImage($material->image_path);
            $imagePath = null;
        }

        $newImagePath = $this->resolveImagePath($request);
        if ($newImagePath !== null) {
            $this->deleteLocalImage($material->image_path);
            $imagePath = $newImagePath;
        }

        $material->update([
            'category' => $validated['category'],
            'title' => $validated['title'],
            'content' => $validated['content'],
            'image_path' => $imagePath,
            'sort_order' => $validated['sort_order'] ?? 0,
            'is_active' => $request->boolean('is_active'),
        ]);

        return redirect('/plugit/materials')->with('message', 'Materi berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $material = Material::findOrFail($id);
        $this->deleteLocalImage($material->image_path);
        $material->delete();

        return redirect('/plugit/materials')->with('message', 'Materi berhasil dihapus.');
    }

    private function validateMaterial(Request $request): array
    {
        return $request->validate([
            'category' => 'required|in:belajar,kartu,tutorial',
            'title' => 'required|string|max:150',
            'content' => 'required|string',
            'image_file' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'image_url_input' => 'nullable|url|max:255',
            'sort_order' => 'nullable|integer|min:0',
        ], [
            'category.required' => 'Tab kategori materi wajib dipilih.',
            'title.required' => 'Judul materi wajib diisi.',
            'content.required' => 'Isi teks materi wajib diisi.',
            'image_file.image' => 'File harus berupa gambar (JPG, PNG, atau WEBP).',
            'image_file.max' => 'Ukuran gambar maksimal 2 MB.',
            'image_url_input.url' => 'Format URL gambar tidak valid.',
        ]);
    }

    private function resolveImagePath(Request $request): ?string
    {
        if ($request->hasFile('image_file')) {
            $file = $request->file('image_file');
            $dir = public_path('uploads/materials');
            if (!File::exists($dir)) {
                File::makeDirectory($dir, 0755, true);
            }
            $filename = time() . '_' . Str::random(8) . '.' . $file->getClientOriginalExtension();
            $file->move($dir, $filename);

            return 'uploads/materials/' . $filename;
        }

        if ($request->filled('image_url_input')) {
            return trim((string) $request->input('image_url_input'));
        }

        return null;
    }

    private function deleteLocalImage(?string $imagePath): void
    {
        if (!$imagePath || str_starts_with($imagePath, 'http://') || str_starts_with($imagePath, 'https://')) {
            return;
        }

        $fullPath = public_path($imagePath);
        if (File::exists($fullPath)) {
            File::delete($fullPath);
        }
    }
}
