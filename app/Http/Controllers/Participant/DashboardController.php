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

    public function reportMatch(Request $request, TournamentMatch $match)
    {
        $team = auth()->user()->team;

        if (!$team) {
            return back()->with('error', 'Anda harus memiliki tim terlebih dahulu.');
        }

        // Pastikan tim ini bermain di match ini
        if ($match->team_a_id != $team->id && $match->team_b_id != $team->id) {
            return back()->with('error', 'Anda tidak berhak melaporkan hasil pertandingan ini.');
        }

        $request->validate([
            'temp_team_a_score' => 'required|integer|min:0',
            'temp_team_b_score' => 'required|integer|min:0',
            'temp_winner_team_id' => 'required|exists:teams,id',
            'bukti_match' => 'required|image|mimes:jpeg,png,jpg,webp|max:5120'
        ]);

        // Pastikan winner_team_id adalah salah satu dari team_a_id atau team_b_id
        if ($request->temp_winner_team_id != $match->team_a_id && $request->temp_winner_team_id != $match->temp_b_id) {
            return back()->with('error', 'Pemenang harus salah satu dari tim yang bertanding.');
        }

        $proofPath = $request->file('bukti_match')->store('match_proofs', 'public');

        // Menyinkronkan file ke folder fisik public/storage agar langsung dapat dibuka di Windows/Laragon
        try {
            $fileName = basename($proofPath);
            $publicProofDir = public_path('storage/match_proofs');
            if (!file_exists($publicProofDir)) {
                mkdir($publicProofDir, 0755, true);
            }
            copy(storage_path('app/public/' . $proofPath), $publicProofDir . '/' . $fileName);
        } catch (\Exception $e) {
            // Abaikan kegagalan copy fisik
        }

        $match->update([
            'bukti_match' => $proofPath,
            'temp_team_a_score' => $request->temp_team_a_score,
            'temp_team_b_score' => $request->temp_team_b_score,
            'temp_winner_team_id' => $request->temp_winner_team_id,
            'report_status' => 'Menunggu Verifikasi'
        ]);

        return back()->with('success', 'Bukti hasil pertandingan berhasil diunggah. Silakan tunggu verifikasi admin.');
    }
}
