@extends('layouts.dashboard')

@section('content')
<div class="mb-6">
    <h2 class="text-2xl font-bold text-white esport-font">Kelola Pembayaran</h2>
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
            <label class="block mb-1 text-sm font-medium text-gray-400">Cari Pembayaran</label>
            <input type="text" name="search" value="{{ request('search') }}" placeholder="Nama tim, pengirim, metode..." class="bg-gray-900 border border-gray-700 text-white text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5">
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
        <a href="{{ route('admin.payments.index') }}" class="text-gray-400 hover:text-white text-sm px-4 py-2.5">Reset</a>
        @endif
    </form>
</div>

<div class="bg-gray-800 rounded-lg shadow-md border border-gray-700 overflow-hidden">
    <div class="relative overflow-x-auto">
        <table class="w-full text-sm text-left text-gray-500 dark:text-gray-400">
            <thead class="text-xs text-gray-700 uppercase bg-gray-50 dark:bg-gray-700 dark:text-gray-400">
                <tr>
                    <th scope="col" class="px-6 py-3">Tim</th>
                    <th scope="col" class="px-6 py-3">Metode & Pengirim</th>
                    <th scope="col" class="px-6 py-3">Bukti</th>
                    <th scope="col" class="px-6 py-3">Status</th>
                    <th scope="col" class="px-6 py-3">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($payments as $p)
                <tr class="bg-white border-b dark:bg-gray-800 dark:border-gray-700 hover:bg-gray-50 dark:hover:bg-gray-600">
                    <td class="px-6 py-4 font-medium text-gray-900 dark:text-white">
                        {{ $p->team->name ?? 'Tim Dihapus' }}
                    </td>
                    <td class="px-6 py-4">
                        <span class="block text-white">{{ $p->payment_method }}</span>
                        <span class="text-xs">a.n. {{ $p->sender_name }} (Rp {{ number_format($p->amount, 0, ',', '.') }})</span>
                    </td>
                    <td class="px-6 py-4">
                        <button type="button" data-modal-target="proof-modal-{{ $p->id }}" data-modal-toggle="proof-modal-{{ $p->id }}" class="text-blue-500 hover:underline">Lihat Foto</button>
                    </td>
                    <td class="px-6 py-4">
                        @if($p->status === 'Menunggu Verifikasi')
                            <span class="bg-yellow-100 text-yellow-800 text-xs font-medium px-2.5 py-0.5 rounded">{{ $p->status }}</span>
                        @elseif($p->status === 'Diterima')
                            <span class="bg-green-100 text-green-800 text-xs font-medium px-2.5 py-0.5 rounded">{{ $p->status }}</span>
                        @else
                            <span class="bg-red-100 text-red-800 text-xs font-medium px-2.5 py-0.5 rounded">{{ $p->status }}</span>
                        @endif
                    </td>
                    <td class="px-6 py-4">
                        <button type="button" data-modal-target="verify-modal-{{ $p->id }}" data-modal-toggle="verify-modal-{{ $p->id }}" class="font-medium text-blue-600 hover:underline">Verifikasi</button>
                    </td>
                </tr>

                <!-- Proof Image Modal -->
                <div id="proof-modal-{{ $p->id }}" tabindex="-1" aria-hidden="true" class="hidden overflow-y-auto overflow-x-hidden fixed top-0 right-0 left-0 z-50 justify-center items-center w-full md:inset-0 h-[calc(100%-1rem)] max-h-full">
                    <div class="relative p-4 w-full max-w-2xl max-h-full">
                        <div class="relative bg-white rounded-lg shadow dark:bg-gray-700">
                            <div class="flex items-center justify-between p-4 md:p-5 border-b rounded-t dark:border-gray-600">
                                <h3 class="text-xl font-semibold text-gray-900 dark:text-white">Bukti Pembayaran - {{ $p->team->name ?? 'N/A' }}</h3>
                                <button type="button" class="text-gray-400 bg-transparent hover:bg-gray-200 hover:text-gray-900 rounded-lg text-sm w-8 h-8 ms-auto inline-flex justify-center items-center dark:hover:bg-gray-600 dark:hover:text-white" data-modal-hide="proof-modal-{{ $p->id }}">
                                    <svg class="w-3 h-3" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 14 14"><path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m1 1 6 6m0 0 6 6M7 7l6-6M7 7l-6 6"/></svg>
                                </button>
                            </div>
                            <div class="p-4 md:p-5 text-center">
                                <img src="{{ asset('storage/'.$p->proof_image) }}" alt="Bukti Pembayaran" class="max-w-full h-auto mx-auto rounded-lg">
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Verify Modal -->
                <div id="verify-modal-{{ $p->id }}" tabindex="-1" aria-hidden="true" class="hidden overflow-y-auto overflow-x-hidden fixed top-0 right-0 left-0 z-50 justify-center items-center w-full md:inset-0 h-[calc(100%-1rem)] max-h-full">
                    <div class="relative p-4 w-full max-w-md max-h-full">
                        <div class="relative bg-white rounded-lg shadow dark:bg-gray-700">
                            <div class="flex items-center justify-between p-4 md:p-5 border-b rounded-t dark:border-gray-600">
                                <h3 class="text-xl font-semibold text-gray-900 dark:text-white">Verifikasi Pembayaran</h3>
                                <button type="button" class="end-2.5 text-gray-400 bg-transparent hover:bg-gray-200 hover:text-gray-900 rounded-lg text-sm w-8 h-8 ms-auto inline-flex justify-center items-center dark:hover:bg-gray-600 dark:hover:text-white" data-modal-hide="verify-modal-{{ $p->id }}">
                                    <svg class="w-3 h-3" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 14 14"><path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m1 1 6 6m0 0 6 6M7 7l6-6M7 7l-6 6"/></svg>
                                </button>
                            </div>
                            <div class="p-4 md:p-5">
                                <form action="{{ route('admin.payments.update', $p->id) }}" method="POST" class="space-y-4">
                                    @csrf
                                    @method('PUT')
                                    <div>
                                        <label class="block mb-2 text-sm font-medium text-white">Status</label>
                                        <select name="status" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-600 dark:border-gray-500 dark:text-white">
                                            <option value="Menunggu Verifikasi" {{ $p->status == 'Menunggu Verifikasi' ? 'selected' : '' }}>Menunggu Verifikasi</option>
                                            <option value="Diterima" {{ $p->status == 'Diterima' ? 'selected' : '' }}>Diterima</option>
                                            <option value="Ditolak" {{ $p->status == 'Ditolak' ? 'selected' : '' }}>Ditolak</option>
                                        </select>
                                    </div>
                                    <div>
                                        <label class="block mb-2 text-sm font-medium text-white">Catatan (Opsional)</label>
                                        <textarea name="admin_note" rows="2" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-600 dark:border-gray-500 dark:text-white">{{ $p->admin_note }}</textarea>
                                    </div>
                                    <button type="submit" class="w-full text-white bg-blue-700 hover:bg-blue-800 font-medium rounded-lg text-sm px-5 py-2.5 text-center">Simpan</button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
                @empty
                <tr>
                    <td colspan="5" class="px-6 py-4 text-center text-gray-500">Belum ada data pembayaran.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="p-4">
        {{ $payments->links() }}
    </div>
</div>
@endsection
