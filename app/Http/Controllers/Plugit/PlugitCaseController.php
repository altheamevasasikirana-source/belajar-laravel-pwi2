<?php

namespace App\Http\Controllers\Plugit;

use App\Http\Controllers\Controller;
use App\Models\GameCase;
use Illuminate\Http\Request;

class PlugitCaseController extends Controller
{
    public function index()
    {
        $cases = GameCase::withCount('progress')
            ->orderBy('case_code')
            ->paginate(10);

        return view('pages.plugit.cases.index', compact('cases'));
    }

    public function create()
    {
        return view('pages.plugit.cases.form', [
            'gameCase' => new GameCase(['is_active' => true]),
            'isEdit' => false,
        ]);
    }

    public function store(Request $request)
    {
        $validated = $this->validateCase($request);

        GameCase::create([
            'case_code' => strtoupper($validated['case_code']),
            'marker_name' => $validated['marker_name'] ?? null,
            'title' => $validated['title'],
            'object_3d_name' => $validated['object_3d_name'] ?? null,
            'description' => $validated['description'] ?? null,
            'info_text' => $validated['info_text'] ?? null,
            'available_endings' => $this->parseEndings($request->input('available_endings_text')),
            'is_active' => $request->boolean('is_active'),
        ]);

        return redirect('/plugit/cases')->with('message', 'Kasus buku AR berhasil ditambahkan.');
    }

    public function edit($id)
    {
        $gameCase = GameCase::findOrFail($id);

        return view('pages.plugit.cases.form', [
            'gameCase' => $gameCase,
            'isEdit' => true,
        ]);
    }

    public function update(Request $request, $id)
    {
        $gameCase = GameCase::findOrFail($id);
        $validated = $this->validateCase($request, $gameCase->id);

        $gameCase->update([
            'case_code' => strtoupper($validated['case_code']),
            'marker_name' => $validated['marker_name'] ?? null,
            'title' => $validated['title'],
            'object_3d_name' => $validated['object_3d_name'] ?? null,
            'description' => $validated['description'] ?? null,
            'info_text' => $validated['info_text'] ?? null,
            'available_endings' => $this->parseEndings($request->input('available_endings_text')),
            'is_active' => $request->boolean('is_active'),
        ]);

        return redirect('/plugit/cases')->with('message', 'Kasus buku AR berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $gameCase = GameCase::findOrFail($id);
        $gameCase->delete();

        return redirect('/plugit/cases')->with('message', 'Kasus berhasil dihapus.');
    }

    private function validateCase(Request $request, ?int $ignoreId = null): array
    {
        $uniqueRule = 'unique:game_cases,case_code' . ($ignoreId ? ',' . $ignoreId : '');

        return $request->validate([
            'case_code' => ['required', 'string', 'max:50', 'alpha_dash', $uniqueRule],
            'marker_name' => 'nullable|string|max:100',
            'title' => 'required|string|max:150',
            'object_3d_name' => 'nullable|string|max:150',
            'description' => 'nullable|string',
            'info_text' => 'nullable|string',
            'available_endings_text' => 'nullable|string|max:500',
        ], [
            'case_code.required' => 'Kode kasus wajib diisi (misal: KASUS-01).',
            'case_code.unique' => 'Kode kasus sudah digunakan.',
            'title.required' => 'Judul kasus wajib diisi.',
        ]);
    }

    private function parseEndings(?string $text): ?array
    {
        if (empty($text)) {
            return null;
        }

        $items = array_values(array_filter(array_map('trim', explode(',', $text))));

        return count($items) > 0 ? $items : null;
    }
}
