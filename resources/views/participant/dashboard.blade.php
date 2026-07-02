@extends('layouts.dashboard')

@section('content')
<div class="mb-4 flex justify-between items-center">
    <h2 class="text-2xl font-bold text-white esport-font">Halo, {{ Auth::user()->name }}!</h2>
</div>

@if(session('success'))
<div class="p-4 mb-4 text-sm text-green-800 rounded-lg bg-green-50 dark:bg-gray-800 dark:text-green-400" role="alert">
    {{ session('success') }}
</div>
@endif

@if(session('error'))
<div class="p-4 mb-4 text-sm text-red-800 rounded-lg bg-red-50 dark:bg-gray-800 dark:text-red-400" role="alert">
    {{ session('error') }}
</div>
@endif

@if($errors->any())
<div class="p-4 mb-4 text-sm text-red-800 rounded-lg bg-red-50 dark:bg-gray-800 dark:text-red-400" role="alert">
    <span class="font-medium">Gagal mengunggah laporan hasil:</span>
    <ul class="mt-1 list-disc list-inside text-xs">
        @foreach($errors->all() as $error)
            <li>{{ $error }}</li>
        @endforeach
    </ul>
</div>
@endif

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
                @if($team->status === 'Menunggu Verifikasi')
                    <span class="text-yellow-400">{{ $team->status }}</span>
                @elseif($team->status === 'Diterima')
                    <span class="text-green-400">{{ $team->status }}</span>
                @else
                    <span class="text-red-400">{{ $team->status }}</span>
                @endif
            @else
                Belum Terdaftar
            @endif
        </div>
        @if($team && $team->status === 'Menunggu Verifikasi')
            <p class="text-sm text-yellow-500">Tim Anda sedang dalam proses verifikasi panitia.</p>
        @elseif($team && $team->status === 'Diterima')
            <p class="text-sm text-green-500">Tim Anda berhasil diverifikasi! Bersiaplah.</p>
        @elseif($team && $team->status === 'Ditolak')
            <p class="text-sm text-red-500">Tim ditolak. Hubungi admin untuk informasi lebih lanjut.</p>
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
                @if($latestPayment->status === 'Menunggu Verifikasi')
                    <span class="text-yellow-400">{{ $latestPayment->status }}</span>
                @elseif($latestPayment->status === 'Diterima')
                    <span class="text-green-400">{{ $latestPayment->status }}</span>
                @else
                    <span class="text-red-400">{{ $latestPayment->status }}</span>
                @endif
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

<div class="grid grid-cols-1 lg:grid-cols-2 gap-4 mb-6">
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
                        <span class="text-white font-bold text-sm">{{ $nextMatch->teamA->name }}</span>
                    </div>
                    <div class="text-2xl font-bold text-gray-500 esport-font">VS</div>
                    <div class="text-center w-1/3">
                        <div class="w-16 h-16 mx-auto bg-gray-700 rounded-full mb-2 flex items-center justify-center text-xl font-bold">
                            {{ substr($nextMatch->teamB->name, 0, 2) }}
                        </div>
                        <span class="text-white font-bold text-sm">{{ $nextMatch->teamB->name }}</span>
                    </div>
                </div>
                <div class="text-center text-sm text-gray-400">
                    <p>📅 {{ \Carbon\Carbon::parse($nextMatch->match_date)->format('d M Y') }}</p>
                    <p>⏰ {{ $nextMatch->match_time }} WIB</p>
                </div>
                @if($team && ($nextMatch->team_a_id == $team->id || $nextMatch->team_b_id == $team->id))
                    <div class="mt-4">
                        @if($nextMatch->report_status === 'Menunggu Verifikasi')
                            <span class="text-xs bg-yellow-900/50 text-yellow-400 border border-yellow-800 px-3 py-1.5 rounded">Laporan Menunggu Verifikasi</span>
                        @elseif($nextMatch->report_status === 'Ditolak')
                            <button type="button" data-modal-target="report-modal-{{ $nextMatch->id }}" data-modal-toggle="report-modal-{{ $nextMatch->id }}" class="text-xs bg-red-600 hover:bg-red-700 text-white font-medium rounded px-3 py-1.5">
                                Gagal/Re-upload Hasil
                            </button>
                        @else
                            <button type="button" data-modal-target="report-modal-{{ $nextMatch->id }}" data-modal-toggle="report-modal-{{ $nextMatch->id }}" class="text-xs bg-blue-600 hover:bg-blue-700 text-white font-medium rounded px-3 py-1.5">
                                Laporkan Hasil
                            </button>
                        @endif
                    </div>

                    @if($nextMatch->report_status !== 'Menunggu Verifikasi')
                    <!-- Report Modal for Next Match -->
                    <div id="report-modal-{{ $nextMatch->id }}" tabindex="-1" aria-hidden="true" class="hidden overflow-y-auto overflow-x-hidden fixed top-0 right-0 left-0 z-50 justify-center items-center w-full md:inset-0 h-[calc(100%-1rem)] max-h-full">
                        <div class="relative p-4 w-full max-w-lg max-h-full">
                            <div class="relative bg-white rounded-lg shadow dark:bg-gray-700">
                                <div class="flex items-center justify-between p-4 md:p-5 border-b rounded-t dark:border-gray-600">
                                    <h3 class="text-xl font-semibold text-gray-900 dark:text-white">Laporkan Hasil Pertandingan</h3>
                                    <button type="button" class="end-2.5 text-gray-400 bg-transparent hover:bg-gray-200 hover:text-gray-900 rounded-lg text-sm w-8 h-8 ms-auto inline-flex justify-center items-center dark:hover:bg-gray-600 dark:hover:text-white" data-modal-hide="report-modal-{{ $nextMatch->id }}">
                                        <svg class="w-3 h-3" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 14 14"><path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m1 1 6 6m0 0 6 6M7 7l6-6M7 7l-6 6"/></svg>
                                        <span class="sr-only">Tutup</span>
                                    </button>
                                </div>
                                <div class="p-4 md:p-5 text-left">
                                    <form action="{{ route('matches.report', $nextMatch->id) }}" method="POST" enctype="multipart/form-data" class="space-y-4">
                                        @csrf
                                        @if($nextMatch->report_status === 'Ditolak')
                                            <div class="p-3 text-xs text-red-800 rounded bg-red-50 dark:bg-red-900/30 dark:text-red-400 border border-red-800">
                                                <strong>Laporan Sebelumnya Ditolak.</strong> Silakan isi data dengan benar dan upload ulang bukti yang valid.
                                            </div>
                                        @endif
                                        <div class="grid grid-cols-2 gap-4">
                                            <div>
                                                <label class="block mb-2 text-sm font-medium text-white">Skor {{ $nextMatch->teamA->name }}</label>
                                                <input type="number" name="temp_team_a_score" min="0" required class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-600 dark:border-gray-500 dark:text-white">
                                            </div>
                                            <div>
                                                <label class="block mb-2 text-sm font-medium text-white">Skor {{ $nextMatch->teamB->name }}</label>
                                                <input type="number" name="temp_team_b_score" min="0" required class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-600 dark:border-gray-500 dark:text-white">
                                            </div>
                                        </div>
                                        <div>
                                            <label class="block mb-2 text-sm font-medium text-white">Pemenang</label>
                                            <select name="temp_winner_team_id" required class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-600 dark:border-gray-500 dark:text-white">
                                                <option value="">Pilih Pemenang</option>
                                                <option value="{{ $nextMatch->team_a_id }}">{{ $nextMatch->teamA->name }}</option>
                                                <option value="{{ $nextMatch->team_b_id }}">{{ $nextMatch->teamB->name }}</option>
                                            </select>
                                        </div>
                                        <div>
                                            <label class="block mb-2 text-sm font-medium text-white">Bukti Screenshot Match (Max: 2MB)</label>
                                            <input type="file" name="bukti_match" accept="image/*" required class="block w-full text-sm text-gray-300 border border-gray-300 rounded-lg cursor-pointer bg-gray-50 dark:text-gray-400 focus:outline-none dark:bg-gray-600 dark:border-gray-500">
                                        </div>
                                        <button type="submit" class="w-full text-white bg-blue-700 hover:bg-blue-800 font-medium rounded-lg text-sm px-5 py-2.5 text-center">Kirim Laporan</button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                    @endif
                @endif
            </div>
        @else
            <div class="flex flex-col items-center justify-center p-8 h-48 bg-gray-900 rounded-lg border border-gray-700 border-dashed text-gray-500">
                <svg class="w-10 h-10 mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                <p>Belum ada jadwal pertandingan.</p>
            </div>
        @endif
    </div>
</div>

<div class="grid grid-cols-1 lg:grid-cols-2 gap-4">
    <!-- Semua Jadwal -->
    <div class="bg-gray-800 rounded-lg shadow-md border border-gray-700 p-6">
        <h3 class="text-lg font-bold text-white mb-4">Jadwal Lengkap</h3>
        @if(count($allMatches) > 0)
            <div class="space-y-3">
                @foreach($allMatches as $match)
                <div class="flex items-center justify-between p-3 rounded-lg bg-gray-900 border border-gray-700">
                    <div class="flex-1">
                        <span class="text-xs text-gray-500">{{ \Carbon\Carbon::parse($match->match_date)->format('d M Y') }} - {{ $match->match_time }} WIB</span>
                        <div class="flex items-center gap-2 mt-1">
                            <span class="text-sm font-medium {{ $match->winner_team_id == $match->team_a_id ? 'text-green-400' : 'text-white' }}">{{ $match->teamA->name ?? 'TBD' }}</span>
                            @if($match->status === 'Selesai')
                                <span class="text-xs font-bold text-gray-400">{{ $match->team_a_score ?? '-' }} : {{ $match->team_b_score ?? '-' }}</span>
                            @else
                                <span class="text-xs text-gray-500">VS</span>
                            @endif
                            <span class="text-sm font-medium {{ $match->winner_team_id == $match->team_b_id ? 'text-green-400' : 'text-white' }}">{{ $match->teamB->name ?? 'TBD' }}</span>
                        </div>
                    </div>
                    <div class="flex items-center gap-2">
                        @if($match->status != 'Selesai' && $team && ($match->team_a_id == $team->id || $match->team_b_id == $team->id))
                            @if($match->report_status === 'Menunggu Verifikasi')
                                <span class="text-xs bg-yellow-900/50 text-yellow-400 border border-yellow-800 px-2 py-1 rounded">Menunggu Verifikasi</span>
                            @elseif($match->report_status === 'Ditolak')
                                <button type="button" data-modal-target="report-modal-{{ $match->id }}" data-modal-toggle="report-modal-{{ $match->id }}" class="text-xs bg-red-600 hover:bg-red-700 text-white font-medium rounded px-2.5 py-1">
                                    Gagal/Re-upload
                                </button>
                            @else
                                <button type="button" data-modal-target="report-modal-{{ $match->id }}" data-modal-toggle="report-modal-{{ $match->id }}" class="text-xs bg-blue-600 hover:bg-blue-700 text-white font-medium rounded px-2.5 py-1">
                                    Laporkan
                                </button>
                            @endif
                        @else
                            <span class="text-xs px-2 py-1 rounded {{ $match->status == 'Selesai' ? 'bg-green-900 text-green-300' : ($match->status == 'Sedang Berlangsung' ? 'bg-blue-900 text-blue-300' : 'bg-yellow-900 text-yellow-300') }}">
                                {{ $match->status }}
                            </span>
                        @endif
                    </div>
                </div>

                @if($match->status != 'Selesai' && $team && ($match->team_a_id == $team->id || $match->team_b_id == $team->id) && $match->report_status !== 'Menunggu Verifikasi')
                <!-- Report Modal -->
                <div id="report-modal-{{ $match->id }}" tabindex="-1" aria-hidden="true" class="hidden overflow-y-auto overflow-x-hidden fixed top-0 right-0 left-0 z-50 justify-center items-center w-full md:inset-0 h-[calc(100%-1rem)] max-h-full">
                    <div class="relative p-4 w-full max-w-lg max-h-full">
                        <div class="relative bg-white rounded-lg shadow dark:bg-gray-700">
                            <div class="flex items-center justify-between p-4 md:p-5 border-b rounded-t dark:border-gray-600">
                                <h3 class="text-xl font-semibold text-gray-900 dark:text-white">Laporkan Hasil Pertandingan</h3>
                                <button type="button" class="end-2.5 text-gray-400 bg-transparent hover:bg-gray-200 hover:text-gray-900 rounded-lg text-sm w-8 h-8 ms-auto inline-flex justify-center items-center dark:hover:bg-gray-600 dark:hover:text-white" data-modal-hide="report-modal-{{ $match->id }}">
                                    <svg class="w-3 h-3" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 14 14"><path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m1 1 6 6m0 0 6 6M7 7l6-6M7 7l-6 6"/></svg>
                                    <span class="sr-only">Tutup</span>
                                </button>
                            </div>
                            <div class="p-4 md:p-5 text-left">
                                <form action="{{ route('matches.report', $match->id) }}" method="POST" enctype="multipart/form-data" class="space-y-4">
                                    @csrf
                                    @if($match->report_status === 'Ditolak')
                                        <div class="p-3 text-xs text-red-800 rounded bg-red-50 dark:bg-red-900/30 dark:text-red-400 border border-red-800">
                                            <strong>Laporan Sebelumnya Ditolak.</strong> Silakan isi data dengan benar dan upload ulang bukti yang valid.
                                        </div>
                                    @endif
                                    <div class="grid grid-cols-2 gap-4">
                                        <div>
                                            <label class="block mb-2 text-sm font-medium text-white">Skor {{ $match->teamA->name }}</label>
                                            <input type="number" name="temp_team_a_score" min="0" required class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-600 dark:border-gray-500 dark:text-white">
                                        </div>
                                        <div>
                                            <label class="block mb-2 text-sm font-medium text-white">Skor {{ $match->teamB->name }}</label>
                                            <input type="number" name="temp_team_b_score" min="0" required class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-600 dark:border-gray-500 dark:text-white">
                                        </div>
                                    </div>
                                    <div>
                                        <label class="block mb-2 text-sm font-medium text-white">Pemenang</label>
                                        <select name="temp_winner_team_id" required class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-600 dark:border-gray-500 dark:text-white">
                                            <option value="">Pilih Pemenang</option>
                                            <option value="{{ $match->team_a_id }}">{{ $match->teamA->name }}</option>
                                            <option value="{{ $match->team_b_id }}">{{ $match->teamB->name }}</option>
                                        </select>
                                    </div>
                                    <div>
                                        <label class="block mb-2 text-sm font-medium text-white">Bukti Screenshot Match (Max: 2MB)</label>
                                        <input type="file" name="bukti_match" accept="image/*" required class="block w-full text-sm text-gray-300 border border-gray-300 rounded-lg cursor-pointer bg-gray-50 dark:text-gray-400 focus:outline-none dark:bg-gray-600 dark:border-gray-500">
                                    </div>
                                    <button type="submit" class="w-full text-white bg-blue-700 hover:bg-blue-800 font-medium rounded-lg text-sm px-5 py-2.5 text-center">Kirim Laporan</button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
                @endif
                @endforeach
            </div>
        @else
            <p class="text-gray-400 text-sm text-center py-4">Belum ada jadwal.</p>
        @endif
    </div>

    <!-- Riwayat Pertandingan -->
    <div class="bg-gray-800 rounded-lg shadow-md border border-gray-700 p-6">
        <h3 class="text-lg font-bold text-white mb-4">Riwayat Pertandingan</h3>
        @if(count($matchHistory) > 0)
            <div class="space-y-3">
                @foreach($matchHistory as $match)
                <div class="flex items-center justify-between p-3 rounded-lg bg-gray-900 border border-gray-700">
                    <div class="flex-1">
                        <span class="text-xs text-gray-500">{{ $match->round }} - {{ \Carbon\Carbon::parse($match->match_date)->format('d M Y') }}</span>
                        <div class="flex items-center gap-2 mt-1">
                            <span class="text-sm font-medium {{ $match->winner_team_id == $match->team_a_id ? 'text-green-400 font-bold' : 'text-gray-400' }}">{{ $match->teamA->name ?? 'TBD' }}</span>
                            <span class="text-sm font-bold text-white">{{ $match->team_a_score ?? '-' }} : {{ $match->team_b_score ?? '-' }}</span>
                            <span class="text-sm font-medium {{ $match->winner_team_id == $match->team_b_id ? 'text-green-400 font-bold' : 'text-gray-400' }}">{{ $match->teamB->name ?? 'TBD' }}</span>
                        </div>
                    </div>
                    @if($match->winner)
                        <span class="text-xs text-green-500">Winner: {{ $match->winner->name }}</span>
                    @endif
                </div>
                @endforeach
            </div>
        @else
            <p class="text-gray-400 text-sm text-center py-4">Belum ada riwayat pertandingan.</p>
        @endif
    </div>
</div>
@endsection
