<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\TournamentMatch;
use App\Models\Team;

class BracketController extends Controller
{
    public function index()
    {
        $matches = TournamentMatch::with(['teamA', 'teamB', 'winner'])
            ->orderByRaw("FIELD(round, 'Final', 'Semifinal', 'Quarterfinal', 'Perempat Final', 'Penyisihan') DESC")
            ->orderBy('match_date')
            ->get()
            ->groupBy('round');

        $roundOrder = collect(['Final', 'Semifinal', 'Semifinal 1', 'Semifinal 2', 'Quarterfinal', 'Perempat Final', 'Penyisihan', 'Group Stage']);

        $bracket = $matches->sortBy(function ($group, $round) use ($roundOrder) {
            $index = $roundOrder->search(function ($item) use ($round) {
                return str_contains(strtolower($round), strtolower($item)) || str_contains(strtolower($item), strtolower($round));
            });
            return $index !== false ? $index : 99;
        });

        $allTeams = Team::where('status', 'Diterima')->orderBy('name')->get();

        return view('admin.bracket.index', compact('bracket', 'allTeams'));
    }
}
