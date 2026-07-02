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
                'description' => 'Turnamen Mobile Legends Bang Bang terbesar tahun ini.',
                'total_prize' => 'Rp 50.000.000',
                'registration_fee' => 150000,
                'registration_start_date' => now()->format('Y-m-d'),
                'registration_end_date' => now()->addDays(30)->format('Y-m-d'),
                'contact_person' => '081234567890',
                'payment_info' => json_encode([
                    ['bank' => 'BCA', 'account' => '8210 3456 789', 'holder' => 'Panitia Esport MLBB'],
                    ['bank' => 'GoPay / DANA', 'account' => '0812 3456 7890', 'holder' => 'Panitia Esport MLBB']
                ])
            ]
        );
        return view('admin.settings.index', compact('setting'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'tournament_name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'total_prize' => 'nullable|string|max:255',
            'registration_fee' => 'required|numeric',
            'registration_start_date' => 'required|date',
            'registration_end_date' => 'required|date',
            'contact_person' => 'required|string',
            'payment_info' => 'nullable|string'
        ]);

        $setting = TournamentSetting::findOrFail($id);
        $setting->update($request->all());

        return back()->with('success', 'Pengaturan turnamen berhasil disimpan.');
    }
}
