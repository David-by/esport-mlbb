@extends('layouts.dashboard')

@section('content')
<div class="mb-4 flex justify-between items-center">
    <h2 class="text-2xl font-bold text-white esport-font">Halo, {{ Auth::user()->name }}!</h2>
</div>

@if(!$team)
<div class="p-4 mb-6 text-sm text-yellow-800 rounded-lg bg-yellow-50 dark:bg-gray-800 dark:text-yellow-300" role="alert">
  <span class="font-medium">Perhatian!</span> Anda belum melengkapi profil tim. Silakan lengkapi profil tim Anda di menu Profil & Anggota Tim.
</div>
@endif

<div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-4 mb-6">
    <!-- Status Pendaftaran -->
    <div class="bg-gray-800 rounded-lg p-6 shadow-md border border-gray-700">
        <h3 class="text-gray-400 text-sm font-medium uppercase mb-2">Status Tim</h3>
        <div class="text-2xl font-bold text-white mb-2">
            @if($team)
                {{ $team->status }}
            @else
                Belum Terdaftar
            @endif
        </div>
        @if($team && $team->status === 'Menunggu Verifikasi')
            <p class="text-sm text-yellow-500">Tim Anda sedang dalam proses verifikasi panitia.</p>
        @elseif($team && $team->status === 'Diterima')
            <p class="text-sm text-green-500">Tim Anda berhasil diverifikasi! Bersiaplah.</p>
        @else
            <p class="text-sm text-gray-400">Daftarkan tim sekarang untuk mendapatkan slot.</p>
        @endif
    </div>

    <!-- Status Pembayaran -->
    <div class="bg-gray-800 rounded-lg p-6 shadow-md border border-gray-700">
        <h3 class="text-gray-400 text-sm font-medium uppercase mb-2">Status Pembayaran</h3>
        <div class="text-2xl font-bold text-white mb-2">
            @php $latestPayment = $team ? $team->payments()->latest()->first() : null; @endphp
            @if($latestPayment)
                {{ $latestPayment->status }}
            @else
                Belum Membayar
            @endif
        </div>
        @if($latestPayment && $latestPayment->status === 'Menunggu Verifikasi')
            <p class="text-sm text-yellow-500">Pembayaran sedang divalidasi admin.</p>
        @elseif($latestPayment && $latestPayment->status === 'Ditolak')
            <p class="text-sm text-red-500">Pembayaran ditolak. Alasan: {{ $latestPayment->admin_note }}</p>
        @elseif($latestPayment && $latestPayment->status === 'Diterima')
            <p class="text-sm text-green-500">Pembayaran lunas.</p>
        @else
            <a href="{{ route('payments.index') }}" class="text-sm text-blue-500 hover:underline">Upload bukti pembayaran</a>
        @endif
    </div>

    <!-- Anggota Terdaftar -->
    <div class="bg-gray-800 rounded-lg p-6 shadow-md border border-gray-700">
        <h3 class="text-gray-400 text-sm font-medium uppercase mb-2">Anggota Terdaftar</h3>
        <div class="text-2xl font-bold text-white mb-2">
            {{ $team ? $team->members()->count() : 0 }} / 7
        </div>
        <p class="text-sm text-gray-400">Min. 5 pemain utama, Maks. 2 cadangan.</p>
    </div>
</div>

<div class="grid grid-cols-1 lg:grid-cols-2 gap-4">
    <!-- Pengumuman Terbaru -->
    <div class="bg-gray-800 rounded-lg shadow-md border border-gray-700 p-6">
        <h3 class="text-lg font-bold text-white mb-4">Pengumuman Terbaru</h3>
        @if($announcements->count() > 0)
            <div class="space-y-4">
                @foreach($announcements as $announcement)
                <div class="p-4 rounded-lg bg-gray-900 border border-gray-700">
                    <div class="flex justify-between items-start mb-2">
                        <h4 class="font-bold text-white">{{ $announcement->title }}</h4>
                        <span class="text-xs text-gray-400">{{ \Carbon\Carbon::parse($announcement->publish_date)->format('d M Y') }}</span>
                    </div>
                    <p class="text-sm text-gray-400">{{ Str::limit($announcement->content, 100) }}</p>
                </div>
                @endforeach
            </div>
        @else
            <p class="text-gray-400 text-sm text-center py-4">Belum ada pengumuman.</p>
        @endif
    </div>

    <!-- Jadwal Selanjutnya -->
    <div class="bg-gray-800 rounded-lg shadow-md border border-gray-700 p-6">
        <h3 class="text-lg font-bold text-white mb-4">Pertandingan Selanjutnya</h3>
        @if($nextMatch)
            <div class="flex flex-col items-center justify-center p-6 bg-gray-900 rounded-lg border border-gray-700">
                <span class="text-sm font-medium text-blue-500 mb-2">{{ $nextMatch->round }}</span>
                <div class="flex items-center gap-6 mb-4 w-full justify-center">
                    <div class="text-center w-1/3">
                        <div class="w-16 h-16 mx-auto bg-gray-700 rounded-full mb-2 flex items-center justify-center text-xl font-bold">
                            {{ substr($nextMatch->teamA->name, 0, 2) }}
                        </div>
                        <span class="text-white font-bold">{{ $nextMatch->teamA->name }}</span>
                    </div>
                    <div class="text-2xl font-bold text-gray-500 esport-font">VS</div>
                    <div class="text-center w-1/3">
                        <div class="w-16 h-16 mx-auto bg-gray-700 rounded-full mb-2 flex items-center justify-center text-xl font-bold">
                            {{ substr($nextMatch->teamB->name, 0, 2) }}
                        </div>
                        <span class="text-white font-bold">{{ $nextMatch->teamB->name }}</span>
                    </div>
                </div>
                <div class="text-center text-sm text-gray-400">
                    <p>📅 {{ \Carbon\Carbon::parse($nextMatch->match_date)->format('d M Y') }}</p>
                    <p>⏰ {{ $nextMatch->match_time }} WIB</p>
                </div>
            </div>
        @else
            <div class="flex flex-col items-center justify-center p-8 h-48 bg-gray-900 rounded-lg border border-gray-700 border-dashed text-gray-500">
                <svg class="w-10 h-10 mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                <p>Belum ada jadwal pertandingan.</p>
            </div>
        @endif
    </div>
</div>
@endsection
