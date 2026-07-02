@extends('layouts.dashboard')

@section('content')
<div class="mb-6 flex justify-between items-center">
    <h2 class="text-2xl font-bold text-white esport-font">Jadwal Pertandingan</h2>
    <button type="button" data-modal-target="add-modal" data-modal-toggle="add-modal" class="text-white bg-blue-600 hover:bg-blue-700 font-medium rounded-lg text-sm px-4 py-2">Tambah Jadwal</button>
</div>

@if(session('success'))
<div class="p-4 mb-4 text-sm text-green-800 rounded-lg bg-green-50 dark:bg-gray-800 dark:text-green-400">
    {{ session('success') }}
</div>
@endif

<div class="bg-gray-800 rounded-lg shadow-md border border-gray-700 overflow-hidden">
    <div class="relative overflow-x-auto">
        <table class="w-full text-sm text-left text-gray-500 dark:text-gray-400">
            <thead class="text-xs text-gray-700 uppercase bg-gray-50 dark:bg-gray-700 dark:text-gray-400">
                <tr>
                    <th scope="col" class="px-6 py-3">Waktu</th>
                    <th scope="col" class="px-6 py-3">Babak</th>
                    <th scope="col" class="px-6 py-3 text-center">Pertandingan</th>
                    <th scope="col" class="px-6 py-3 text-center">Skor</th>
                    <th scope="col" class="px-6 py-3">Status</th>
                    <th scope="col" class="px-6 py-3">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($matches as $m)
                <tr class="bg-white border-b dark:bg-gray-800 dark:border-gray-700 hover:bg-gray-50 dark:hover:bg-gray-600">
                    <td class="px-6 py-4">
                        <span class="block text-white font-medium">{{ \Carbon\Carbon::parse($m->match_date)->format('d M Y') }}</span>
                        <span class="text-xs">{{ $m->match_time }} WIB</span>
                    </td>
                    <td class="px-6 py-4">{{ $m->round }}</td>
                    <td class="px-6 py-4 text-center">
                        <span class="font-bold text-blue-500">{{ $m->teamA->name ?? 'TBD' }}</span>
                        <span class="mx-2 text-gray-400 text-xs">VS</span>
                        <span class="font-bold text-red-500">{{ $m->teamB->name ?? 'TBD' }}</span>
                    </td>
                    <td class="px-6 py-4 text-center">
                        @if($m->status === 'Selesai')
                            <span class="font-bold text-white">{{ $m->team_a_score ?? '-' }}</span>
                            <span class="text-gray-500">:</span>
                            <span class="font-bold text-white">{{ $m->team_b_score ?? '-' }}</span>
                            @if($m->winner)
                                <br><span class="text-xs text-green-500">Winner: {{ $m->winner->name }}</span>
                            @endif
                        @else
                            <span class="text-gray-500">- : -</span>
                        @endif
                    </td>
                    <td class="px-6 py-4">
                        @if($m->status === 'Belum Dimulai')
                            <span class="bg-yellow-100 text-yellow-800 text-xs font-medium px-2.5 py-0.5 rounded block w-max mb-1">{{ $m->status }}</span>
                        @elseif($m->status === 'Sedang Berlangsung')
                            <span class="bg-blue-100 text-blue-800 text-xs font-medium px-2.5 py-0.5 rounded block w-max mb-1">{{ $m->status }}</span>
                        @else
                            <span class="bg-green-100 text-green-800 text-xs font-medium px-2.5 py-0.5 rounded block w-max mb-1">{{ $m->status }}</span>
                        @endif

                        @if($m->report_status === 'Menunggu Verifikasi')
                            <span class="bg-purple-100 text-purple-800 text-xs font-medium px-2.5 py-0.5 rounded block w-max mt-1">Laporan Baru</span>
                        @elseif($m->report_status === 'Ditolak')
                            <span class="bg-red-100 text-red-800 text-xs font-medium px-2.5 py-0.5 rounded block w-max mt-1">Laporan Ditolak</span>
                        @elseif($m->report_status === 'Disetujui')
                            <span class="bg-green-100 text-green-800 text-xs font-medium px-2.5 py-0.5 rounded block w-max mt-1">Laporan Disetujui</span>
                        @endif
                    </td>
                    <td class="px-6 py-4">
                        <div class="flex space-x-2 flex-wrap gap-y-1">
                            @if($m->report_status === 'Menunggu Verifikasi')
                                <button type="button" data-modal-target="verify-modal-{{ $m->id }}" data-modal-toggle="verify-modal-{{ $m->id }}" class="font-medium text-purple-600 hover:underline mr-2">Verifikasi</button>
                            @elseif($m->report_status && $m->report_status !== 'Belum Dilaporkan')
                                <button type="button" data-modal-target="verify-modal-{{ $m->id }}" data-modal-toggle="verify-modal-{{ $m->id }}" class="font-medium text-blue-500 hover:underline mr-2">Lihat Bukti</button>
                            @endif
                            <button type="button" data-modal-target="edit-modal-{{ $m->id }}" data-modal-toggle="edit-modal-{{ $m->id }}" class="font-medium text-blue-600 hover:underline">Edit</button>
                            <form action="{{ route('admin.matches.destroy', $m->id) }}" method="POST" class="delete-form">
                                @csrf
                                @method('DELETE')
                                <button type="button" onclick="confirmDelete(this)" class="font-medium text-red-600 hover:underline">Hapus</button>
                            </form>
                        </div>
                    </td>
                </tr>

                @if($m->report_status && $m->report_status !== 'Belum Dilaporkan')
                <!-- Verify Modal -->
                <div id="verify-modal-{{ $m->id }}" tabindex="-1" aria-hidden="true" class="hidden overflow-y-auto overflow-x-hidden fixed top-0 right-0 left-0 z-50 justify-center items-center w-full md:inset-0 h-[calc(100%-1rem)] max-h-full">
                    <div class="relative p-4 w-full max-w-lg max-h-full">
                        <div class="relative bg-white rounded-lg shadow dark:bg-gray-700">
                            <div class="flex items-center justify-between p-4 md:p-5 border-b rounded-t dark:border-gray-600">
                                <h3 class="text-xl font-semibold text-gray-900 dark:text-white">Verifikasi Laporan Pertandingan</h3>
                                <button type="button" class="end-2.5 text-gray-400 bg-transparent hover:bg-gray-200 hover:text-gray-900 rounded-lg text-sm w-8 h-8 ms-auto inline-flex justify-center items-center dark:hover:bg-gray-600 dark:hover:text-white" data-modal-hide="verify-modal-{{ $m->id }}">
                                    <svg class="w-3 h-3" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 14 14"><path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m1 1 6 6m0 0 6 6M7 7l6-6M7 7l-6 6"/></svg>
                                    <span class="sr-only">Tutup</span>
                                </button>
                            </div>
                            <div class="p-4 md:p-5">
                                <div class="space-y-4 text-left">
                                    <div class="bg-gray-800 p-4 rounded-lg border border-gray-600 text-white">
                                        <h4 class="font-bold text-blue-400 mb-2">Hasil yang Dilaporkan Peserta:</h4>
                                        <div class="grid grid-cols-2 gap-4 text-center my-2">
                                            <div>
                                                <span class="block text-xs text-gray-400">Skor {{ $m->teamA->name }}</span>
                                                <span class="text-xl font-bold">{{ $m->temp_team_a_score }}</span>
                                            </div>
                                            <div>
                                                <span class="block text-xs text-gray-400">Skor {{ $m->teamB->name }}</span>
                                                <span class="text-xl font-bold">{{ $m->temp_team_b_score }}</span>
                                            </div>
                                        </div>
                                        <div class="mt-2 text-sm">
                                            <strong>Klaim Pemenang:</strong> 
                                            <span class="text-green-400 font-bold">
                                                @if($m->temp_winner_team_id == $m->team_a_id)
                                                    {{ $m->teamA->name }}
                                                @elseif($m->temp_winner_team_id == $m->team_b_id)
                                                    {{ $m->teamB->name }}
                                                @else
                                                    -
                                                @endif
                                            </span>
                                        </div>
                                    </div>

                                    <div>
                                         <label class="block mb-2 text-sm font-medium text-white">Bukti Screenshot:</label>
                                         @if($m->bukti_match)
                                             <div class="block border border-gray-600 rounded-lg overflow-hidden bg-gray-800 p-2">
                                                 <img src="{{ asset('storage/' . $m->bukti_match) }}" alt="Bukti Hasil Match" class="max-h-96 mx-auto object-contain rounded">
                                             </div>
                                        @else
                                            <p class="text-xs text-red-500">Tidak ada gambar bukti yang diunggah.</p>
                                        @endif
                                    </div>

                                     @if($m->report_status === 'Menunggu Verifikasi')
                                         <div class="flex gap-4 pt-2">
                                             <form action="{{ route('admin.matches.verify', $m->id) }}" method="POST" class="w-1/2">
                                                 @csrf
                                                 <input type="hidden" name="status" value="Disetujui">
                                                 <button type="submit" class="w-full text-white bg-green-600 hover:bg-green-700 font-medium rounded-lg text-sm px-5 py-2.5 text-center" style="background-color: #16a34a;">Setujui Hasil</button>
                                             </form>
                                             <form action="{{ route('admin.matches.verify', $m->id) }}" method="POST" class="w-1/2">
                                                 @csrf
                                                 <input type="hidden" name="status" value="Ditolak">
                                                 <button type="submit" class="w-full text-white bg-red-600 hover:bg-red-700 font-medium rounded-lg text-sm px-5 py-2.5 text-center" style="background-color: #dc2626;">Tolak Laporan</button>
                                             </form>
                                         </div>
                                     @else
                                         <div class="text-center pt-2">
                                             @if($m->report_status === 'Disetujui')
                                                 <span class="inline-block bg-green-900/50 text-green-400 border border-green-800 px-4 py-2 rounded-lg font-bold text-sm w-full">Laporan Telah Disetujui</span>
                                             @elseif($m->report_status === 'Ditolak')
                                                 <span class="inline-block bg-red-900/50 text-red-400 border border-red-800 px-4 py-2 rounded-lg font-bold text-sm w-full">Laporan Telah Ditolak</span>
                                             @endif
                                         </div>
                                     @endif
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                @endif

                <!-- Edit Modal -->
                <div id="edit-modal-{{ $m->id }}" tabindex="-1" aria-hidden="true" class="hidden overflow-y-auto overflow-x-hidden fixed top-0 right-0 left-0 z-50 justify-center items-center w-full md:inset-0 h-[calc(100%-1rem)] max-h-full">
                    <div class="relative p-4 w-full max-w-lg max-h-full">
                        <div class="relative bg-white rounded-lg shadow dark:bg-gray-700">
                            <div class="flex items-center justify-between p-4 md:p-5 border-b rounded-t dark:border-gray-600">
                                <h3 class="text-xl font-semibold text-gray-900 dark:text-white">Edit Jadwal Pertandingan</h3>
                                <button type="button" class="end-2.5 text-gray-400 bg-transparent hover:bg-gray-200 hover:text-gray-900 rounded-lg text-sm w-8 h-8 ms-auto inline-flex justify-center items-center dark:hover:bg-gray-600 dark:hover:text-white" data-modal-hide="edit-modal-{{ $m->id }}">
                                    <svg class="w-3 h-3" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 14 14"><path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m1 1 6 6m0 0 6 6M7 7l6-6M7 7l-6 6"/></svg>
                                    <span class="sr-only">Tutup</span>
                                </button>
                            </div>
                            <div class="p-4 md:p-5">
                                <form action="{{ route('admin.matches.update', $m->id) }}" method="POST" class="space-y-4">
                                    @csrf
                                    @method('PUT')
                                    <div>
                                        <label class="block mb-2 text-sm font-medium text-white">Babak (Round)</label>
                                        <input type="text" name="round" value="{{ $m->round }}" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-600 dark:border-gray-500 dark:text-white" required>
                                    </div>
                                    <div class="grid grid-cols-2 gap-4">
                                        <div>
                                            <label class="block mb-2 text-sm font-medium text-white">Tim A</label>
                                            <select name="team_a_id" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-600 dark:border-gray-500 dark:text-white" required>
                                                <option value="">Pilih Tim A</option>
                                                @foreach($teams as $team)
                                                    <option value="{{ $team->id }}" {{ $m->team_a_id == $team->id ? 'selected' : '' }}>{{ $team->name }}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                        <div>
                                            <label class="block mb-2 text-sm font-medium text-white">Tim B</label>
                                            <select name="team_b_id" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-600 dark:border-gray-500 dark:text-white" required>
                                                <option value="">Pilih Tim B</option>
                                                @foreach($teams as $team)
                                                    <option value="{{ $team->id }}" {{ $m->team_b_id == $team->id ? 'selected' : '' }}>{{ $team->name }}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                    </div>
                                    <div class="grid grid-cols-2 gap-4">
                                        <div>
                                            <label class="block mb-2 text-sm font-medium text-white">Tanggal</label>
                                            <input type="date" name="match_date" value="{{ $m->match_date }}" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-600 dark:border-gray-500 dark:text-white" required>
                                        </div>
                                        <div>
                                            <label class="block mb-2 text-sm font-medium text-white">Waktu (WIB)</label>
                                            <input type="time" name="match_time" value="{{ $m->match_time }}" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-600 dark:border-gray-500 dark:text-white" required>
                                        </div>
                                    </div>
                                    <div>
                                        <label class="block mb-2 text-sm font-medium text-white">Status</label>
                                        <select name="status" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-600 dark:border-gray-500 dark:text-white">
                                            <option value="Belum Dimulai" {{ $m->status == 'Belum Dimulai' ? 'selected' : '' }}>Belum Dimulai</option>
                                            <option value="Sedang Berlangsung" {{ $m->status == 'Sedang Berlangsung' ? 'selected' : '' }}>Sedang Berlangsung</option>
                                            <option value="Selesai" {{ $m->status == 'Selesai' ? 'selected' : '' }}>Selesai</option>
                                        </select>
                                    </div>
                                    <div class="grid grid-cols-2 gap-4">
                                        <div>
                                            <label class="block mb-2 text-sm font-medium text-white">Skor Tim A</label>
                                            <input type="number" name="team_a_score" value="{{ $m->team_a_score }}" min="0" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-600 dark:border-gray-500 dark:text-white">
                                        </div>
                                        <div>
                                            <label class="block mb-2 text-sm font-medium text-white">Skor Tim B</label>
                                            <input type="number" name="team_b_score" value="{{ $m->team_b_score }}" min="0" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-600 dark:border-gray-500 dark:text-white">
                                        </div>
                                    </div>
                                    <div>
                                        <label class="block mb-2 text-sm font-medium text-white">Pemenang</label>
                                        <select name="winner_team_id" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-600 dark:border-gray-500 dark:text-white">
                                            <option value="">Pilih Pemenang (opsional)</option>
                                            @foreach($teams as $team)
                                                <option value="{{ $team->id }}" {{ $m->winner_team_id == $team->id ? 'selected' : '' }}>{{ $team->name }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <button type="submit" class="w-full text-white bg-blue-700 hover:bg-blue-800 font-medium rounded-lg text-sm px-5 py-2.5 text-center">Simpan Perubahan</button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
                @empty
                <tr>
                    <td colspan="6" class="px-6 py-4 text-center text-gray-500">Belum ada jadwal pertandingan.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="p-4">
        {{ $matches->links() }}
    </div>
</div>

<!-- Modal Tambah -->
<div id="add-modal" tabindex="-1" aria-hidden="true" class="hidden overflow-y-auto overflow-x-hidden fixed top-0 right-0 left-0 z-50 justify-center items-center w-full md:inset-0 h-[calc(100%-1rem)] max-h-full">
    <div class="relative p-4 w-full max-w-lg max-h-full">
        <div class="relative bg-white rounded-lg shadow dark:bg-gray-700">
            <div class="flex items-center justify-between p-4 md:p-5 border-b rounded-t dark:border-gray-600">
                <h3 class="text-xl font-semibold text-gray-900 dark:text-white">Tambah Jadwal Pertandingan</h3>
                <button type="button" class="end-2.5 text-gray-400 bg-transparent hover:bg-gray-200 hover:text-gray-900 rounded-lg text-sm w-8 h-8 ms-auto inline-flex justify-center items-center dark:hover:bg-gray-600 dark:hover:text-white" data-modal-hide="add-modal">
                    <svg class="w-3 h-3" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 14 14"><path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m1 1 6 6m0 0 6 6M7 7l6-6M7 7l-6 6"/></svg>
                    <span class="sr-only">Tutup</span>
                </button>
            </div>
            <div class="p-4 md:p-5">
                <form action="{{ route('admin.matches.store') }}" method="POST" class="space-y-4">
                    @csrf
                    <div>
                        <label class="block mb-2 text-sm font-medium text-white">Babak (Round)</label>
                        <input type="text" name="round" placeholder="Contoh: Group Stage - Match 1" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-600 dark:border-gray-500 dark:text-white" required>
                    </div>
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="block mb-2 text-sm font-medium text-white">Tim A</label>
                            <select name="team_a_id" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-600 dark:border-gray-500 dark:text-white" required>
                                <option value="">Pilih Tim A</option>
                                @foreach($teams as $team)
                                    <option value="{{ $team->id }}">{{ $team->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label class="block mb-2 text-sm font-medium text-white">Tim B</label>
                            <select name="team_b_id" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-600 dark:border-gray-500 dark:text-white" required>
                                <option value="">Pilih Tim B</option>
                                @foreach($teams as $team)
                                    <option value="{{ $team->id }}">{{ $team->name }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="block mb-2 text-sm font-medium text-white">Tanggal</label>
                            <input type="date" name="match_date" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-600 dark:border-gray-500 dark:text-white" required>
                        </div>
                        <div>
                            <label class="block mb-2 text-sm font-medium text-white">Waktu (WIB)</label>
                            <input type="time" name="match_time" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-600 dark:border-gray-500 dark:text-white" required>
                        </div>
                    </div>
                    <button type="submit" class="w-full text-white bg-blue-700 hover:bg-blue-800 font-medium rounded-lg text-sm px-5 py-2.5 text-center">Simpan Jadwal</button>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
function confirmDelete(btn) {
    Swal.fire({
        title: 'Hapus Jadwal?',
        text: 'Data jadwal akan dihapus permanen!',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#d33',
        cancelButtonColor: '#3085d6',
        confirmButtonText: 'Ya, Hapus!',
        cancelButtonText: 'Batal'
    }).then((result) => {
        if (result.isConfirmed) {
            btn.closest('form').submit();
        }
    });
}
</script>
@endsection
