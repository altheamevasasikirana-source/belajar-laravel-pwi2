<?php

namespace App\Http\Controllers\Plugit;

use App\Http\Controllers\Controller;
use App\Models\GameCase;
use Illuminate\Http\Request;

class PlugitCaseController extends Controller
{
    public function index()
    {
        $cases = GameCase::orderByRaw('page_number IS NULL, page_number ASC')
            ->orderBy('case_code')
            ->paginate(12);

        return view('pages.plugit.cases.index', compact('cases'));
    }

    public function create()
    {
        return view('pages.plugit.cases.form', [
            'gameCase' => new GameCase(['is_active' => true]),
            'isEdit' => false,
        ]);
    }

    // Hanya field yang tampil di form yang disimpan.
    // Field lain (objek 3D, deskripsi, ending) dibiarkan apa adanya.
    public function store(Request $request)
    {
        $validated = $this->validateCase($request);

        GameCase::create([
            'case_code' => strtoupper($validated['case_code']),
            'page_number' => $validated['page_number'] ?? null,
            'marker_name' => $validated['marker_name'],
            'title' => $validated['title'],
            'info_text' => $validated['info_text'] ?? null,
            'is_active' => $request->boolean('is_active'),
        ]);

        return redirect('/plugit/cases')->with('message', 'Halaman buku berhasil ditambahkan.');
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
            'page_number' => $validated['page_number'] ?? null,
            'marker_name' => $validated['marker_name'],
            'title' => $validated['title'],
            'info_text' => $validated['info_text'] ?? null,
            'is_active' => $request->boolean('is_active'),
        ]);

        return redirect('/plugit/cases')->with('message', 'Halaman buku berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $gameCase = GameCase::findOrFail($id);
        $gameCase->delete();

        return redirect('/plugit/cases')->with('message', 'Halaman buku berhasil dihapus.');
    }

    private function validateCase(Request $request, ?int $ignoreId = null): array
    {
        $uniqueRule = 'unique:game_cases,case_code' . ($ignoreId ? ',' . $ignoreId : '');

        return $request->validate([
            'case_code' => ['required', 'string', 'max:50', 'alpha_dash', $uniqueRule],
            'page_number' => 'nullable|integer|min:1|max:999',
            'marker_name' => 'required|string|max:100',
            'title' => 'required|string|max:150',
            'info_text' => 'nullable|string',
        ], [
            'case_code.required' => 'Kode halaman wajib diisi (misal: KASUS-01).',
            'case_code.unique' => 'Kode halaman sudah digunakan.',
            'page_number.integer' => 'Nomor halaman harus berupa angka.',
            'page_number.min' => 'Nomor halaman minimal 1.',
            'marker_name.required' => 'Nama marker wajib diisi. Harus sama dengan Target Name di Vuforia.',
            'title.required' => 'Judul halaman wajib diisi.',
        ]);
    }
}
