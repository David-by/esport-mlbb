<?php

namespace App\Http\Controllers\Participant;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Team;

class TeamController extends Controller
{
    public function index()
    {
        $team = auth()->user()->team;
        return view('participant.team.index', compact('team'));
    }

    public function create()
    {
        if (auth()->user()->team) {
            return redirect()->route('team.index');
        }
        return view('participant.team.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'captain_name' => 'required|string|max:255',
            'captain_whatsapp' => 'required|string|max:255',
            'city' => 'required|string|max:255',
            'description' => 'nullable|string',
            'logo' => 'nullable|image|mimes:jpeg,png,jpg|max:2048'
        ]);

        $data = $request->all();
        $data['user_id'] = auth()->id();
        $data['status'] = 'Menunggu Verifikasi';

        if ($request->hasFile('logo')) {
            $data['logo'] = $request->file('logo')->store('logos', 'public');
        }

        Team::create($data);

        return redirect()->route('team.index')->with('success', 'Profil tim berhasil dibuat!');
    }

    public function edit(Team $team)
    {
        if ($team->user_id !== auth()->id()) abort(403);
        return view('participant.team.edit', compact('team'));
    }

    public function update(Request $request, Team $team)
    {
        if ($team->user_id !== auth()->id()) abort(403);
        
        $request->validate([
            'name' => 'required|string|max:255',
            'captain_name' => 'required|string|max:255',
            'captain_whatsapp' => 'required|string|max:255',
            'city' => 'required|string|max:255',
            'description' => 'nullable|string',
            'logo' => 'nullable|image|mimes:jpeg,png,jpg|max:2048'
        ]);

        $data = $request->except('logo');

        if ($request->hasFile('logo')) {
            $data['logo'] = $request->file('logo')->store('logos', 'public');
        }

        $team->update($data);

        return redirect()->route('team.index')->with('success', 'Profil tim berhasil diperbarui!');
    }

    public function destroy(Team $team)
    {
        if ($team->user_id !== auth()->id()) abort(403);
        $team->delete();
        return redirect()->route('team.index')->with('success', 'Tim berhasil dihapus.');
    }
}
