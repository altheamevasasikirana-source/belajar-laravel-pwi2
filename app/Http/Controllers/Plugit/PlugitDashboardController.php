<?php

namespace App\Http\Controllers\Plugit;

use App\Http\Controllers\Controller;
use App\Models\GameCase;
use App\Models\Material;
use App\Models\PlayerProgress;
use App\Models\User;

class PlugitDashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'players' => User::where('role', 'player')->count(),
            'materials' => Material::count(),
            'cases' => GameCase::count(),
            'progress' => PlayerProgress::count(),
        ];

        $recentProgress = PlayerProgress::with(['user:id,name,username', 'gameCase:id,case_code,title'])
            ->orderByDesc('played_at')
            ->limit(10)
            ->get();

        return view('pages.plugit.dashboard', compact('stats', 'recentProgress'));
    }
}
