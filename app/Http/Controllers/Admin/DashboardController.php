<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Team;
use App\Models\Payment;
use App\Models\TournamentMatch;
use App\Models\Announcement;

class DashboardController extends Controller
{
    public function index()
    {
        $totalTeams = Team::count();
        $verifiedTeams = Team::where('status', 'Diterima')->count();
        $pendingPayments = Payment::where('status', 'Menunggu Verifikasi')->count();
        $totalMatches = TournamentMatch::count();
        $totalAnnouncements = Announcement::count();

        // Data for charts
        $chartData = [
            'labels' => ['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu', 'Minggu'],
            'data' => [12, 19, 3, 5, 2, 3, 10]
        ];

        return view('admin.dashboard', compact(
            'totalTeams', 'verifiedTeams', 'pendingPayments', 'totalMatches', 'totalAnnouncements', 'chartData'
        ));
    }
}
