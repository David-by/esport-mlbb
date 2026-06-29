<?php

namespace App\Http\Controllers\Participant;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\TeamMember;
use App\Models\Team;

class TeamMemberController extends Controller
{
    public function store(Request $request)
    {
        $team = Team::findOrFail($request->team_id);
        
        if ($team->user_id !== auth()->id()) abort(403);
        
        if ($team->members()->count() >= 7) {
            return back()->with('error', 'Tim sudah mencapai batas maksimal 7 pemain.');
        }

        $request->validate([
            'team_id' => 'required|exists:teams,id',
            'name' => 'required|string|max:255',
            'ml_nickname' => 'required|string|max:255',
            'ml_id' => 'required|string|max:255',
            'role' => 'required|string'
        ]);

        TeamMember::create($request->all());

        return back()->with('success', 'Pemain berhasil ditambahkan!');
    }

    public function destroy(TeamMember $teamMember)
    {
        if ($teamMember->team->user_id !== auth()->id()) abort(403);
        
        $teamMember->delete();
        
        return back()->with('success', 'Pemain berhasil dihapus.');
    }
}
