@extends('layouts.dashboard')

@section('content')
<div class="mb-6 flex items-center justify-between">
    <h2 class="text-2xl font-bold text-white esport-font">Detail Tim: {{ $team->name }}</h2>
    <a href="{{ route('admin.teams.index') }}" class="text-sm text-gray-400 hover:text-white">&larr; Kembali</a>
</div>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    <div class="lg:col-span-1">
        <div class="bg-gray-800 rounded-lg shadow-md border border-gray-700 p-6 mb-6 text-center">
            @if($team->logo)
                <img class="w-32 h-32 rounded-full mx-auto object-cover mb-4" src="{{ asset('storage/'.$team->logo) }}" alt="Logo">
            @else
                <div class="w-32 h-32 rounded-full bg-gray-700 flex items-center justify-center text-3xl font-bold text-gray-500 mx-auto mb-4">{{ substr($team->name, 0, 2) }}</div>
            @endif
            <h3 class="text-xl font-bold text-white">{{ $team->name }}</h3>
            <p class="text-gray-400">{{ $team->city }}</p>
            
            <div class="mt-6 border-t border-gray-700 pt-6">
                <form action="{{ route('admin.teams.update', $team->id) }}" method="POST" class="flex flex-col space-y-3">
                    @csrf
                    @method('PUT')
                    <label class="text-sm font-medium text-white text-left">Ubah Status Verifikasi:</label>
                    <select name="status" class="bg-gray-900 border border-gray-700 text-white text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5">
                        <option value="Menunggu Verifikasi" {{ $team->status == 'Menunggu Verifikasi' ? 'selected' : '' }}>Menunggu Verifikasi</option>
                        <option value="Diterima" {{ $team->status == 'Diterima' ? 'selected' : '' }}>Diterima</option>
                        <option value="Ditolak" {{ $team->status == 'Ditolak' ? 'selected' : '' }}>Ditolak</option>
                    </select>
                    <button type="submit" class="w-full text-white bg-blue-600 hover:bg-blue-700 focus:ring-4 focus:ring-blue-300 font-medium rounded-lg text-sm px-5 py-2.5 text-center">Update Status</button>
                </form>
            </div>
        </div>
    </div>
    <div class="lg:col-span-2">
        <div class="bg-gray-800 rounded-lg shadow-md border border-gray-700 overflow-hidden mb-6">
            <div class="p-4 border-b border-gray-700"><h4 class="font-bold text-white">Daftar Pemain</h4></div>
            <div class="p-0">
                <table class="w-full text-sm text-left text-gray-500">
                    <thead class="text-xs text-gray-700 uppercase bg-gray-900 text-gray-400">
                        <tr>
                            <th class="px-6 py-3">Pemain</th>
                            <th class="px-6 py-3">In-Game</th>
                            <th class="px-6 py-3">Role</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($team->members as $member)
                        <tr class="bg-gray-800 border-b border-gray-700">
                            <td class="px-6 py-4 text-white">{{ $member->name }}</td>
                            <td class="px-6 py-4">{{ $member->ml_nickname }} ({{ $member->ml_id }})</td>
                            <td class="px-6 py-4">{{ $member->role }}</td>
                        </tr>
                        @empty
                        <tr><td colspan="3" class="px-6 py-4 text-center">Belum ada pemain.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
