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
        $validated = $request->validate([
            'case_code' => 'required|string|max:50|alpha_dash|unique:game_cases,case_code',
            'title' => 'required|string|max:150',
            'description' => 'nullable|string',
            'available_endings_text' => 'nullable|string|max:500',
        ], [
            'case_code.required' => 'Kode kasus wajib diisi (misal: KASUS-01).',
            'case_code.unique' => 'Kode kasus sudah digunakan.',
            'title.required' => 'Judul kasus wajib diisi.',
        ]);

        GameCase::create([
            'case_code' => strtoupper($validated['case_code']),
            'title' => $validated['title'],
            'description' => $validated['description'] ?? null,
            'available_endings' => $this->parseEndings($request->input('available_endings_text')),
            'is_active' => $request->boolean('is_active'),
        ]);

        return redirect('/plugit/cases')->with('message', 'Kasus berhasil ditambahkan.');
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

        $validated = $request->validate([
            'case_code' => 'required|string|max:50|alpha_dash|unique:game_cases,case_code,' . $gameCase->id,
            'title' => 'required|string|max:150',
            'description' => 'nullable|string',
            'available_endings_text' => 'nullable|string|max:500',
        ], [
            'case_code.required' => 'Kode kasus wajib diisi.',
            'case_code.unique' => 'Kode kasus sudah digunakan.',
            'title.required' => 'Judul kasus wajib diisi.',
        ]);

        $gameCase->update([
            'case_code' => strtoupper($validated['case_code']),
            'title' => $validated['title'],
            'description' => $validated['description'] ?? null,
            'available_endings' => $this->parseEndings($request->input('available_endings_text')),
            'is_active' => $request->boolean('is_active'),
        ]);

        return redirect('/plugit/cases')->with('message', 'Kasus berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $gameCase = GameCase::findOrFail($id);
        $gameCase->delete();

        return redirect('/plugit/cases')->with('message', 'Kasus berhasil dihapus.');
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
