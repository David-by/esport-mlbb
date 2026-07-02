<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Team;

class TeamController extends Controller
{
    public function index(Request $request)
    {
        $query = Team::query();

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('captain_name', 'like', "%{$search}%")
                  ->orWhere('captain_whatsapp', 'like', "%{$search}%")
                  ->orWhere('city', 'like', "%{$search}%");
            });
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $teams = $query->orderBy('created_at', 'desc')->paginate(10)->withQueryString();
        return view('admin.teams.index', compact('teams'));
    }

    public function show(Team $team)
    {
        return view('admin.teams.show', compact('team'));
    }

    public function update(Request $request, Team $team)
    {
        $request->validate([
            'status' => 'required|in:Menunggu Verifikasi,Diterima,Ditolak'
        ]);
        
        $team->update(['status' => $request->status]);
        
        return back()->with('success', 'Status tim berhasil diperbarui.');
    }

    public function destroy(Team $team)
    {
        $team->delete();
        return back()->with('success', 'Tim berhasil dihapus.');
    }
}
