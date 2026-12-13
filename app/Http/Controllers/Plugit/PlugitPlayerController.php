<?php

namespace App\Http\Controllers\Plugit;

use App\Http\Controllers\Controller;
use App\Models\PlayerProgress;
use App\Models\User;
use Illuminate\Http\Request;

class PlugitPlayerController extends Controller
{
    public function index(Request $request)
    {
        $search = trim((string) $request->query('q', ''));

        $progressQuery = PlayerProgress::with(['user:id,name,username,email', 'gameCase:id,case_code,title'])
            ->orderByDesc('played_at');

        $playersQuery = User::where('role', 'player')
            ->withCount('progress')
            ->orderByDesc('created_at');

        if ($search !== '') {
            $progressQuery->where(function ($query) use ($search) {
                $query->where('ending_achieved', 'like', "%{$search}%")
                    ->orWhereHas('user', function ($q) use ($search) {
                        $q->where('name', 'like', "%{$search}%")
                            ->orWhere('username', 'like', "%{$search}%");
                    })
                    ->orWhereHas('gameCase', function ($q) use ($search) {
                        $q->where('title', 'like', "%{$search}%")
                            ->orWhere('case_code', 'like', "%{$search}%");
                    });
            });

            $playersQuery->where(function ($query) use ($search) {
                $query->where('name', 'like', "%{$search}%")
                    ->orWhere('username', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%");
            });
        }

        $progressList = $progressQuery->paginate(10, ['*'], 'progress_page')->withQueryString();
        $players = $playersQuery->paginate(10, ['*'], 'players_page')->withQueryString();

        return view('pages.plugit.players.index', compact('progressList', 'players', 'search'));
    }

    public function destroyPlayer($id)
    {
        $player = User::where('role', 'player')->findOrFail($id);
        $playerName = $player->name;
        $player->delete();

        return redirect('/plugit/players')->with('message', "Data pemain '{$playerName}' beserta progresnya berhasil dihapus.");
    }

    public function destroyProgress($id)
    {
        $progress = PlayerProgress::findOrFail($id);
        $progress->delete();

        return redirect('/plugit/players')->with('message', 'Data progres pemain berhasil dihapus.');
    }
}
