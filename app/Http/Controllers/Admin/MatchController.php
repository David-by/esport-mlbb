<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\TournamentMatch;
use App\Models\Team;

class MatchController extends Controller
{
    public function index()
    {
        $matches = TournamentMatch::with(['teamA', 'teamB'])->orderBy('match_date')->orderBy('match_time')->paginate(10);
        $teams = Team::where('status', 'Diterima')->get();
        return view('admin.matches.index', compact('matches', 'teams'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'round' => 'required|string|max:255',
            'team_a_id' => 'required|exists:teams,id',
            'team_b_id' => 'required|exists:teams,id|different:team_a_id',
            'match_date' => 'required|date',
            'match_time' => 'required'
        ]);

        TournamentMatch::create($request->all());
        return back()->with('success', 'Jadwal pertandingan berhasil ditambahkan.');
    }

    public function destroy(TournamentMatch $match)
    {
        $match->delete();
        return back()->with('success', 'Jadwal pertandingan berhasil dihapus.');
    }
}
