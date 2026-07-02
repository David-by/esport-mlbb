<?php

namespace App\Http\Controllers\Participant;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Announcement;
use App\Models\TournamentMatch;

class DashboardController extends Controller
{
    public function index()
    {
        $team = auth()->user()->team;
        $announcements = Announcement::orderBy('publish_date', 'desc')->take(5)->get();
        $nextMatch = null;
        $allMatches = [];
        $matchHistory = [];

        if ($team) {
            $nextMatch = TournamentMatch::where(function($q) use ($team) {
                $q->where('team_a_id', $team->id)->orWhere('team_b_id', $team->id);
            })->where('status', 'Belum Dimulai')->orderBy('match_date')->orderBy('match_time')->first();

            $allMatches = TournamentMatch::where(function($q) use ($team) {
                $q->where('team_a_id', $team->id)->orWhere('team_b_id', $team->id);
            })->orderBy('match_date')->orderBy('match_time')->get();

            $matchHistory = TournamentMatch::where(function($q) use ($team) {
                $q->where('team_a_id', $team->id)->orWhere('team_b_id', $team->id);
            })->where('status', 'Selesai')->orderBy('match_date', 'desc')->get();
        }

        return view('participant.dashboard', compact(
            'team', 'announcements', 'nextMatch', 'allMatches', 'matchHistory'
        ));
    }
}
