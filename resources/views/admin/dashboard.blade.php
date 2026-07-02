@extends('layouts.dashboard')

@section('content')
<div class="mb-4">
    <h2 class="text-2xl font-bold text-white esport-font">Admin Dashboard</h2>
</div>

<!-- Stats -->
<div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-5 gap-4 mb-6">
    <div class="bg-gray-800 rounded-lg p-6 shadow-md border border-gray-700">
        <div class="flex items-center justify-between mb-2">
            <h3 class="text-gray-400 text-sm font-medium uppercase">Total Tim</h3>
            <span class="text-blue-500 bg-blue-500/10 p-2 rounded-full">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
            </span>
        </div>
        <div class="text-3xl font-bold text-white">{{ $totalTeams }}</div>
        <div class="flex gap-2 mt-2 text-xs">
            <span class="text-green-500">{{ $verifiedTeams }} Terverifikasi</span>
            <span class="text-yellow-500">{{ $pendingTeams }} Pending</span>
            <span class="text-red-500">{{ $rejectedTeams }} Ditolak</span>
        </div>
    </div>
    
    <div class="bg-gray-800 rounded-lg p-6 shadow-md border border-gray-700">
        <div class="flex items-center justify-between mb-2">
            <h3 class="text-gray-400 text-sm font-medium uppercase">Pending Pembayaran</h3>
            <span class="text-yellow-500 bg-yellow-500/10 p-2 rounded-full">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
            </span>
        </div>
        <div class="text-3xl font-bold text-white">{{ $pendingPayments }}</div>
        <div class="text-sm text-yellow-500 mt-2">Menunggu verifikasi admin</div>
    </div>

    <div class="bg-gray-800 rounded-lg p-6 shadow-md border border-gray-700">
        <div class="flex items-center justify-between mb-2">
            <h3 class="text-gray-400 text-sm font-medium uppercase">Total Pertandingan</h3>
            <span class="text-purple-500 bg-purple-500/10 p-2 rounded-full">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14.752 11.168l-3.197-2.132A1 1 0 0010 9.87v4.263a1 1 0 001.555.832l3.197-2.132a1 1 0 000-1.664z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
            </span>
        </div>
        <div class="text-3xl font-bold text-white">{{ $totalMatches }}</div>
        <div class="text-sm text-gray-400 mt-2">Semua babak</div>
    </div>
    
    <div class="bg-gray-800 rounded-lg p-6 shadow-md border border-gray-700">
        <div class="flex items-center justify-between mb-2">
            <h3 class="text-gray-400 text-sm font-medium uppercase">Pengumuman</h3>
            <span class="text-gray-300 bg-gray-700 p-2 rounded-full">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5.882V19.24a1.76 1.76 0 01-3.417.592l-2.147-6.15M18 13a3 3 0 100-6M5.436 13.683A4.001 4.001 0 017 6h1.832c4.1 0 7.625-1.234 9.168-3v14c-1.543-1.766-5.067-3-9.168-3H7a3.988 3.988 0 01-1.564-.317z"></path></svg>
            </span>
        </div>
        <div class="text-3xl font-bold text-white">{{ $totalAnnouncements }}</div>
        <div class="text-sm text-gray-400 mt-2">Dipublikasi</div>
    </div>

    <div class="bg-gray-800 rounded-lg p-6 shadow-md border border-gray-700">
        <div class="flex items-center justify-between mb-2">
            <h3 class="text-gray-400 text-sm font-medium uppercase">Laporan Hasil</h3>
            <span class="text-purple-500 bg-purple-500/10 p-2 rounded-full">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
            </span>
        </div>
        <div class="text-3xl font-bold text-white">{{ $pendingMatchReports }}</div>
        <div class="text-sm text-purple-500 mt-2">
            <a href="{{ route('admin.matches.index') }}" class="hover:underline text-purple-400 font-medium">
                @if($pendingMatchReports > 0)
                    Verifikasi Laporan
                @else
                    Lihat Semua Jadwal
                @endif
            </a>
        </div>
    </div>
</div>

<div class="bg-gray-800 rounded-lg shadow-md border border-gray-700 p-6">
    <h3 class="text-lg font-bold text-white mb-4">Statistik Pendaftaran Tim (7 Hari Terakhir)</h3>
    <div class="h-80">
        <canvas id="registrationChart"></canvas>
    </div>
</div>

<script>
    const ctx = document.getElementById('registrationChart');
    new Chart(ctx, {
        type: 'line',
        data: {
            labels: {!! json_encode($chartData['labels']) !!},
            datasets: [{
                label: 'Tim Terdaftar',
                data: {!! json_encode($chartData['data']) !!},
                borderColor: '#3B82F6',
                backgroundColor: 'rgba(59, 130, 246, 0.1)',
                borderWidth: 2,
                fill: true,
                tension: 0.4
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    display: false
                }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    grid: { color: 'rgba(255, 255, 255, 0.1)' },
                    ticks: { color: '#9CA3AF', stepSize: 1 }
                },
                x: {
                    grid: { color: 'rgba(255, 255, 255, 0.1)' },
                    ticks: { color: '#9CA3AF' }
                }
            }
        }
    });
</script>
@endsection
