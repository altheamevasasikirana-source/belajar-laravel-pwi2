<?php

namespace App\Http\Controllers\Plugit;

use App\Http\Controllers\Controller;
use App\Models\GameCase;

class PlugitDashboardController extends Controller
{
    public function index()
    {
        $pages = GameCase::orderByRaw('page_number IS NULL, page_number ASC')
            ->orderBy('case_code')
            ->get();

        $stats = [
            'total' => $pages->count(),
            'aktif' => $pages->where('is_active', true)->count(),
            'ada_teks' => $pages->filter(fn ($p) => filled($p->info_text))->count(),
            'belum_teks' => $pages->filter(fn ($p) => blank($p->info_text))->count(),
        ];

        return view('pages.plugit.dashboard', compact('stats', 'pages'));
    }
}
