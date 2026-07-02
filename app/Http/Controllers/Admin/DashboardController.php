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
        $rejectedTeams = Team::where('status', 'Ditolak')->count();
        $pendingTeams = Team::where('status', 'Menunggu Verifikasi')->count();
        $pendingMatchReports = TournamentMatch::where('report_status', 'Menunggu Verifikasi')->count();

        // Real chart data - last 7 days registrations
        $chartLabels = [];
        $chartData = [];
        for ($i = 6; $i >= 0; $i--) {
            $date = now()->subDays($i)->format('Y-m-d');
            $chartLabels[] = now()->subDays($i)->format('D, d M');
            $chartData[] = Team::whereDate('created_at', $date)->count();
        }

        $chartData = [
            'labels' => $chartLabels,
            'data' => $chartData
        ];

        return view('admin.dashboard', compact(
            'totalTeams', 'verifiedTeams', 'pendingPayments', 'totalMatches',
            'totalAnnouncements', 'rejectedTeams', 'pendingTeams', 'chartData',
            'pendingMatchReports'
        ));
    }
}
