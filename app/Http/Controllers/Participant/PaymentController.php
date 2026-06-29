<?php

namespace App\Http\Controllers\Participant;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Payment;

class PaymentController extends Controller
{
    public function index()
    {
        $team = auth()->user()->team;
        $payments = $team ? $team->payments()->orderBy('created_at', 'desc')->get() : [];
        return view('participant.payments.index', compact('team', 'payments'));
    }

    public function store(Request $request)
    {
        $team = auth()->user()->team;
        
        if (!$team) {
            return redirect()->route('team.create')->with('error', 'Silakan buat profil tim terlebih dahulu sebelum melakukan pembayaran.');
        }

        $request->validate([
            'amount' => 'required|numeric|min:10000',
            'payment_method' => 'required|string|max:255',
            'sender_name' => 'required|string|max:255',
            'proof_image' => 'required|image|mimes:jpeg,png,jpg|max:2048'
        ]);

        $proofPath = $request->file('proof_image')->store('payments', 'public');

        Payment::create([
            'team_id' => $team->id,
            'amount' => $request->amount,
            'payment_method' => $request->payment_method,
            'sender_name' => $request->sender_name,
            'proof_image' => $proofPath,
            'status' => 'Menunggu Verifikasi',
        ]);

        return redirect()->route('payments.index')->with('success', 'Bukti pembayaran berhasil diunggah. Silakan tunggu verifikasi admin.');
    }
}
