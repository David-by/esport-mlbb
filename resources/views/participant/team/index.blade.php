@extends('layouts.dashboard')

@section('content')
<div class="mb-6 flex justify-between items-center">
    <h2 class="text-2xl font-bold text-white esport-font">Profil & Anggota Tim</h2>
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

@if($team)
<div class="grid grid-cols-1 xl:grid-cols-3 gap-6">
    <!-- Profil Tim -->
    <div class="col-span-1 xl:col-span-1">
        <div class="bg-gray-800 rounded-lg shadow-md border border-gray-700 overflow-hidden">
            <div class="p-6 text-center border-b border-gray-700">
                @if($team->logo)
                    <img class="w-24 h-24 mb-3 rounded-full shadow-lg mx-auto object-cover" src="{{ asset('storage/'.$team->logo) }}" alt="{{ $team->name }} image"/>
                @else
                    <div class="w-24 h-24 mb-3 rounded-full shadow-lg mx-auto bg-gray-700 flex items-center justify-center text-3xl font-bold text-gray-500">
                        {{ substr($team->name, 0, 2) }}
                    </div>
                @endif
                <h5 class="mb-1 text-xl font-medium text-white">{{ $team->name }}</h5>
                <span class="text-sm text-gray-400">{{ $team->city }}</span>
                <div class="mt-4 flex justify-center space-x-3">
                    <a href="{{ route('team.edit', $team->id) }}" class="inline-flex items-center px-4 py-2 text-sm font-medium text-center text-white bg-blue-600 rounded-lg hover:bg-blue-700 focus:ring-4 focus:outline-none focus:ring-blue-800">Edit Profil</a>
                    <button type="button" onclick="confirmDelete({{ $team->id }})" class="inline-flex items-center px-4 py-2 text-sm font-medium text-center text-white bg-red-600 rounded-lg hover:bg-red-700 focus:ring-4 focus:outline-none focus:ring-red-800">Hapus Tim</button>
                    <form id="delete-form-{{ $team->id }}" action="{{ route('team.destroy', $team->id) }}" method="POST" class="hidden">
                        @csrf
                        @method('DELETE')
                    </form>
                </div>
                <script>
                function confirmDelete(id) {
                    Swal.fire({
                        title: 'Hapus Tim?',
                        text: 'Semua data anggota tim dan pembayaran akan ikut terhapus!',
                        icon: 'warning',
                        showCancelButton: true,
                        confirmButtonColor: '#d33',
                        cancelButtonColor: '#3085d6',
                        confirmButtonText: 'Ya, Hapus!',
                        cancelButtonText: 'Batal'
                    }).then((result) => {
                        if (result.isConfirmed) {
                            document.getElementById('delete-form-' + id).submit();
                        }
                    });
                }
                function confirmDeleteMember(btn) {
                    Swal.fire({
                        title: 'Hapus Pemain?',
                        text: 'Pemain akan dikeluarkan dari tim!',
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
            </div>
            <div class="p-6">
                <dl class="max-w-md text-gray-900 divide-y divide-gray-200 dark:text-white dark:divide-gray-700">
                    <div class="flex flex-col pb-3">
                        <dt class="mb-1 text-gray-500 md:text-sm dark:text-gray-400">Kapten Tim</dt>
                        <dd class="text-lg font-semibold">{{ $team->captain_name }}</dd>
                    </div>
                    <div class="flex flex-col py-3">
                        <dt class="mb-1 text-gray-500 md:text-sm dark:text-gray-400">WhatsApp Kapten</dt>
                        <dd class="text-lg font-semibold">{{ $team->captain_whatsapp }}</dd>
                    </div>
                    <div class="flex flex-col py-3">
                        <dt class="mb-1 text-gray-500 md:text-sm dark:text-gray-400">Deskripsi</dt>
                        <dd class="text-md">{{ $team->description ?: '-' }}</dd>
                    </div>
                </dl>
            </div>
        </div>
    </div>
    
    <!-- Anggota Tim -->
    <div class="col-span-1 xl:col-span-2">
        <div class="bg-gray-800 rounded-lg shadow-md border border-gray-700 overflow-hidden">
            <div class="p-6 border-b border-gray-700 flex justify-between items-center">
                <h3 class="text-lg font-bold text-white">Daftar Pemain ({{ $team->members()->count() }}/7)</h3>
                @if($team->members()->count() < 7)
                <button type="button" data-modal-target="add-member-modal" data-modal-toggle="add-member-modal" class="text-white bg-esport-purple hover:bg-purple-700 focus:ring-4 focus:ring-purple-300 font-medium rounded-lg text-sm px-4 py-2 focus:outline-none">Tambah Pemain</button>
                @endif
            </div>
            <div class="relative overflow-x-auto">
                <table class="w-full text-sm text-left text-gray-500 dark:text-gray-400">
                    <thead class="text-xs text-gray-700 uppercase bg-gray-50 dark:bg-gray-700 dark:text-gray-400">
                        <tr>
                            <th scope="col" class="px-6 py-3">Nama Lengkap</th>
                            <th scope="col" class="px-6 py-3">Nickname ML</th>
                            <th scope="col" class="px-6 py-3">ID ML</th>
                            <th scope="col" class="px-6 py-3">Role</th>
                            <th scope="col" class="px-6 py-3">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($team->members as $member)
                        <tr class="bg-white border-b dark:bg-gray-800 dark:border-gray-700">
                            <th scope="row" class="px-6 py-4 font-medium text-gray-900 whitespace-nowrap dark:text-white">
                                {{ $member->name }}
                            </th>
                            <td class="px-6 py-4">{{ $member->ml_nickname }}</td>
                            <td class="px-6 py-4">{{ $member->ml_id }}</td>
                            <td class="px-6 py-4">
                                <span class="bg-blue-100 text-blue-800 text-xs font-medium px-2.5 py-0.5 rounded dark:bg-blue-900 dark:text-blue-300">{{ $member->role }}</span>
                            </td>
                            <td class="px-6 py-4">
                                <form action="{{ route('team-members.destroy', $member->id) }}" method="POST" class="delete-form">
                                    @csrf
                                    @method('DELETE')
                                    <button type="button" onclick="confirmDeleteMember(this)" class="font-medium text-red-600 dark:text-red-500 hover:underline">Hapus</button>
                                </form>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="5" class="px-6 py-4 text-center text-gray-500">Belum ada pemain yang didaftarkan.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- Modal Tambah Anggota -->
<div id="add-member-modal" tabindex="-1" aria-hidden="true" class="hidden overflow-y-auto overflow-x-hidden fixed top-0 right-0 left-0 z-50 justify-center items-center w-full md:inset-0 h-[calc(100%-1rem)] max-h-full">
    <div class="relative p-4 w-full max-w-md max-h-full">
        <div class="relative bg-white rounded-lg shadow dark:bg-gray-700">
            <div class="flex items-center justify-between p-4 md:p-5 border-b rounded-t dark:border-gray-600">
                <h3 class="text-xl font-semibold text-gray-900 dark:text-white">
                    Tambah Pemain Baru
                </h3>
                <button type="button" class="end-2.5 text-gray-400 bg-transparent hover:bg-gray-200 hover:text-gray-900 rounded-lg text-sm w-8 h-8 ms-auto inline-flex justify-center items-center dark:hover:bg-gray-600 dark:hover:text-white" data-modal-hide="add-member-modal">
                    <svg class="w-3 h-3" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 14 14">
                        <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m1 1 6 6m0 0 6 6M7 7l6-6M7 7l-6 6"/>
                    </svg>
                    <span class="sr-only">Tutup modal</span>
                </button>
            </div>
            <div class="p-4 md:p-5">
                <form class="space-y-4" action="{{ route('team-members.store') }}" method="POST">
                    @csrf
                    <input type="hidden" name="team_id" value="{{ $team->id }}">
                    <div>
                        <label for="name" class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Nama Lengkap</label>
                        <input type="text" name="name" id="name" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-600 dark:border-gray-500 dark:placeholder-gray-400 dark:text-white" required />
                    </div>
                    <div>
                        <label for="ml_nickname" class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Nickname ML</label>
                        <input type="text" name="ml_nickname" id="ml_nickname" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-600 dark:border-gray-500 dark:placeholder-gray-400 dark:text-white" required />
                    </div>
                    <div>
                        <label for="ml_id" class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">ID ML</label>
                        <input type="text" name="ml_id" id="ml_id" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-600 dark:border-gray-500 dark:placeholder-gray-400 dark:text-white" required />
                    </div>
                    <div>
                        <label for="role" class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Role Pemain</label>
                        <select name="role" id="role" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-600 dark:border-gray-500 dark:placeholder-gray-400 dark:text-white" required>
                            <option value="EXP Lane">EXP Lane</option>
                            <option value="Gold Lane">Gold Lane</option>
                            <option value="Mid Lane">Mid Lane</option>
                            <option value="Roamer">Roamer</option>
                            <option value="Jungler">Jungler</option>
                            <option value="Cadangan">Cadangan</option>
                        </select>
                    </div>
                    <button type="submit" class="w-full text-white bg-blue-700 hover:bg-blue-800 focus:ring-4 focus:outline-none focus:ring-blue-300 font-medium rounded-lg text-sm px-5 py-2.5 text-center dark:bg-blue-600 dark:hover:bg-blue-700 dark:focus:ring-blue-800">Simpan Pemain</button>
                </form>
            </div>
        </div>
    </div>
</div>
@else
<div class="flex flex-col items-center justify-center h-96 bg-gray-800 rounded-lg border border-gray-700 border-dashed text-gray-500">
    <svg class="w-16 h-16 mb-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
    <h3 class="text-xl font-bold text-white mb-2">Profil Tim Belum Dibuat</h3>
    <p class="mb-4">Buat profil timmu terlebih dahulu sebelum mendaftarkan pemain.</p>
    <a href="{{ route('team.create') }}" class="text-white bg-esport-blue hover:bg-blue-700 focus:ring-4 focus:ring-blue-300 font-medium rounded-lg text-sm px-5 py-2.5 mb-2 focus:outline-none">Buat Profil Tim</a>
</div>
@endif
@endsection
