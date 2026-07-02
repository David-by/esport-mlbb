@extends('layouts.dashboard')

@section('content')
<div class="mb-6">
    <h2 class="text-2xl font-bold text-white esport-font">Kelola Tim Peserta</h2>
</div>

@if(session('success'))
<div class="p-4 mb-4 text-sm text-green-800 rounded-lg bg-green-50 dark:bg-gray-800 dark:text-green-400">
    {{ session('success') }}
</div>
@endif

<!-- Search & Filter -->
<div class="bg-gray-800 rounded-lg shadow-md border border-gray-700 p-4 mb-6">
    <form method="GET" class="flex flex-wrap gap-4 items-end">
        <div class="flex-1 min-w-[200px]">
            <label class="block mb-1 text-sm font-medium text-gray-400">Cari Tim</label>
            <input type="text" name="search" value="{{ request('search') }}" placeholder="Nama tim, kapten, kota..." class="bg-gray-900 border border-gray-700 text-white text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5">
        </div>
        <div class="w-48">
            <label class="block mb-1 text-sm font-medium text-gray-400">Filter Status</label>
            <select name="status" class="bg-gray-900 border border-gray-700 text-white text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5">
                <option value="">Semua Status</option>
                <option value="Menunggu Verifikasi" {{ request('status') == 'Menunggu Verifikasi' ? 'selected' : '' }}>Menunggu Verifikasi</option>
                <option value="Diterima" {{ request('status') == 'Diterima' ? 'selected' : '' }}>Diterima</option>
                <option value="Ditolak" {{ request('status') == 'Ditolak' ? 'selected' : '' }}>Ditolak</option>
            </select>
        </div>
        <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white font-medium rounded-lg text-sm px-4 py-2.5">Cari</button>
        @if(request('search') || request('status'))
        <a href="{{ route('admin.teams.index') }}" class="text-gray-400 hover:text-white text-sm px-4 py-2.5">Reset</a>
        @endif
    </form>
</div>

<div class="bg-gray-800 rounded-lg shadow-md border border-gray-700 overflow-hidden">
    <div class="relative overflow-x-auto">
        <table class="w-full text-sm text-left text-gray-500 dark:text-gray-400">
            <thead class="text-xs text-gray-700 uppercase bg-gray-50 dark:bg-gray-700 dark:text-gray-400">
                <tr>
                    <th scope="col" class="px-6 py-3">Tim</th>
                    <th scope="col" class="px-6 py-3">Kapten & WA</th>
                    <th scope="col" class="px-6 py-3">Anggota</th>
                    <th scope="col" class="px-6 py-3">Status</th>
                    <th scope="col" class="px-6 py-3">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($teams as $t)
                <tr class="bg-white border-b dark:bg-gray-800 dark:border-gray-700 hover:bg-gray-50 dark:hover:bg-gray-600">
                    <td class="px-6 py-4 font-medium text-gray-900 whitespace-nowrap dark:text-white">
                        <div class="flex items-center space-x-3">
                            @if($t->logo)
                                <img class="w-8 h-8 rounded-full object-cover" src="{{ asset('storage/'.$t->logo) }}" alt="Logo">
                            @else
                                <div class="w-8 h-8 rounded-full bg-gray-700 flex items-center justify-center text-xs font-bold text-gray-500">{{ substr($t->name, 0, 2) }}</div>
                            @endif
                            <div>
                                <span class="block">{{ $t->name }}</span>
                                <span class="text-xs text-gray-400">{{ $t->city }}</span>
                            </div>
                        </div>
                    </td>
                    <td class="px-6 py-4">
                        <span class="block text-white">{{ $t->captain_name }}</span>
                        <span class="text-xs">{{ $t->captain_whatsapp }}</span>
                    </td>
                    <td class="px-6 py-4">
                        {{ $t->members()->count() }}/7
                    </td>
                    <td class="px-6 py-4">
                        @if($t->status === 'Menunggu Verifikasi')
                            <span class="bg-yellow-100 text-yellow-800 text-xs font-medium px-2.5 py-0.5 rounded dark:bg-yellow-900 dark:text-yellow-300">{{ $t->status }}</span>
                        @elseif($t->status === 'Diterima')
                            <span class="bg-green-100 text-green-800 text-xs font-medium px-2.5 py-0.5 rounded dark:bg-green-900 dark:text-green-300">{{ $t->status }}</span>
                        @else
                            <span class="bg-red-100 text-red-800 text-xs font-medium px-2.5 py-0.5 rounded dark:bg-red-900 dark:text-red-300">{{ $t->status }}</span>
                        @endif
                    </td>
                    <td class="px-6 py-4">
                        <a href="{{ route('admin.teams.show', $t->id) }}" class="font-medium text-blue-600 dark:text-blue-500 hover:underline">Detail & Verifikasi</a>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="px-6 py-4 text-center text-gray-500">Belum ada tim terdaftar.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="p-4">
        {{ $teams->links() }}
    </div>
</div>
@endsection
