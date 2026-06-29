<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\TournamentSetting;

class SettingController extends Controller
{
    public function index()
    {
        $setting = TournamentSetting::firstOrCreate(
            ['id' => 1],
            [
                'tournament_name' => 'MLBB Cup 2026',
                'registration_fee' => 150000,
                'registration_start' => now(),
                'registration_end' => now()->addDays(30),
                'contact_person' => '081234567890'
            ]
        );
        return view('admin.settings.index', compact('setting'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'tournament_name' => 'required|string|max:255',
            'registration_fee' => 'required|numeric',
            'registration_start' => 'required|date',
            'registration_end' => 'required|date',
            'contact_person' => 'required|string'
        ]);

        $setting = TournamentSetting::findOrFail($id);
        $setting->update($request->all());

        return back()->with('success', 'Pengaturan turnamen berhasil disimpan.');
    }
}
