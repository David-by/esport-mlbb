@extends('layouts.dashboard')

@section('content')
<div class="mb-6 flex justify-between items-center">
    <h2 class="text-2xl font-bold text-white esport-font">Upload Bukti Pembayaran</h2>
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

@php
    $settings = \App\Models\TournamentSetting::find(1);
    $fee = $settings ? $settings->registration_fee : 150000;
    $paymentInfo = $settings && $settings->payment_info ? json_decode($settings->payment_info, true) : [
        ['bank' => 'BCA', 'account' => '8210 3456 789', 'holder' => 'Panitia Esport MLBB'],
        ['bank' => 'GoPay / DANA', 'account' => '0812 3456 7890', 'holder' => 'Panitia Esport MLBB']
    ];
@endphp

<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    <div class="lg:col-span-1">
        <div class="bg-gray-800 rounded-lg shadow-md border border-gray-700 p-6 mb-6">
            <h3 class="text-lg font-bold text-white mb-4">Informasi Rekening</h3>
            <p class="text-sm text-gray-400 mb-4">Silakan transfer biaya pendaftaran (Rp. {{ number_format($fee, 0, ',', '.') }}) ke salah satu rekening berikut:</p>
            <div class="space-y-4">
                @foreach($paymentInfo as $account)
                <div class="p-4 bg-gray-900 rounded-lg border border-gray-700">
                    <span class="block text-xs text-gray-500 uppercase">{{ $account['bank'] }}</span>
                    <strong class="block text-lg text-white">{{ $account['account'] }}</strong>
                    <span class="block text-sm text-gray-400">a.n. {{ $account['holder'] }}</span>
                </div>
                @endforeach
            </div>
        </div>

        @if($team)
        <div class="bg-gray-800 rounded-lg shadow-md border border-gray-700 p-6">
            <h3 class="text-lg font-bold text-white mb-4">Upload Bukti Baru</h3>
            <form action="{{ route('payments.store') }}" method="POST" enctype="multipart/form-data" class="space-y-4">
                @csrf
                <div>
                    <label for="payment_method" class="block mb-2 text-sm font-medium text-white">Metode Pembayaran</label>
                    <select id="payment_method" name="payment_method" class="bg-gray-900 border border-gray-700 text-white text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5" required>
                        @foreach($paymentInfo as $account)
                        <option value="{{ $account['bank'] }}">{{ $account['bank'] }}</option>
                        @endforeach
                        <option value="OVO">OVO</option>
                        <option value="Lainnya">Lainnya</option>
                    </select>
                </div>
                <div>
                    <label for="sender_name" class="block mb-2 text-sm font-medium text-white">Nama Pengirim</label>
                    <input type="text" id="sender_name" name="sender_name" class="bg-gray-900 border border-gray-700 text-white text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5" required>
                </div>
                <div>
                    <label for="amount" class="block mb-2 text-sm font-medium text-white">Jumlah (Rp)</label>
                    <input type="number" id="amount" name="amount" value="{{ $fee }}" class="bg-gray-900 border border-gray-700 text-white text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5" required>
                </div>
                <div>
                    <label class="block mb-2 text-sm font-medium text-white" for="proof_image">Foto Bukti Transfer</label>
                    <input class="block w-full text-sm text-gray-400 border border-gray-700 rounded-lg cursor-pointer bg-gray-900 focus:outline-none" aria-describedby="proof_help" id="proof_image" name="proof_image" type="file" accept="image/jpeg, image/png, image/jpg" required onchange="previewImage(event)">
                    <div id="image-preview" class="mt-2 hidden">
                        <img class="max-h-40 rounded-lg object-cover" alt="Preview">
                    </div>
                </div>
                <button type="submit" class="w-full text-white bg-blue-600 hover:bg-blue-700 focus:ring-4 focus:outline-none focus:ring-blue-800 font-medium rounded-lg text-sm px-5 py-2.5 text-center">Upload Bukti</button>
            </form>
        </div>
        @else
        <div class="p-4 text-sm text-yellow-800 rounded-lg bg-yellow-50 dark:bg-gray-800 dark:text-yellow-300" role="alert">
          <span class="font-medium">Perhatian!</span> Anda belum melengkapi profil tim. Silakan lengkapi profil tim Anda terlebih dahulu.
        </div>
        @endif
    </div>

    <div class="lg:col-span-2">
        <div class="bg-gray-800 rounded-lg shadow-md border border-gray-700 overflow-hidden">
            <div class="p-6 border-b border-gray-700">
                <h3 class="text-lg font-bold text-white">Riwayat Pembayaran</h3>
            </div>
            <div class="relative overflow-x-auto">
                <table class="w-full text-sm text-left text-gray-500 dark:text-gray-400">
                    <thead class="text-xs text-gray-700 uppercase bg-gray-50 dark:bg-gray-700 dark:text-gray-400">
                        <tr>
                            <th scope="col" class="px-6 py-3">Tanggal</th>
                            <th scope="col" class="px-6 py-3">Metode & Pengirim</th>
                            <th scope="col" class="px-6 py-3">Jumlah</th>
                            <th scope="col" class="px-6 py-3">Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($payments as $payment)
                        <tr class="bg-white border-b dark:bg-gray-800 dark:border-gray-700">
                            <td class="px-6 py-4">{{ $payment->created_at->format('d M Y, H:i') }}</td>
                            <td class="px-6 py-4">
                                <span class="block font-medium text-white">{{ $payment->payment_method }}</span>
                                <span class="text-xs">{{ $payment->sender_name }}</span>
                            </td>
                            <td class="px-6 py-4">Rp {{ number_format($payment->amount, 0, ',', '.') }}</td>
                            <td class="px-6 py-4">
                                @if($payment->status === 'Menunggu Verifikasi')
                                    <span class="bg-yellow-100 text-yellow-800 text-xs font-medium px-2.5 py-0.5 rounded dark:bg-yellow-900 dark:text-yellow-300">{{ $payment->status }}</span>
                                @elseif($payment->status === 'Diterima')
                                    <span class="bg-green-100 text-green-800 text-xs font-medium px-2.5 py-0.5 rounded dark:bg-green-900 dark:text-green-300">{{ $payment->status }}</span>
                                @else
                                    <span class="bg-red-100 text-red-800 text-xs font-medium px-2.5 py-0.5 rounded dark:bg-red-900 dark:text-red-300">{{ $payment->status }}</span>
                                    @if($payment->admin_note)
                                        <p class="text-xs text-red-500 mt-1">Catatan: {{ $payment->admin_note }}</p>
                                    @endif
                                @endif
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="4" class="px-6 py-4 text-center text-gray-500">Belum ada riwayat pembayaran.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<script>
function previewImage(event) {
    const preview = document.getElementById('image-preview');
    const img = preview.querySelector('img');
    const file = event.target.files[0];
    if (file) {
        img.src = URL.createObjectURL(file);
        preview.classList.remove('hidden');
    }
}
</script>
@endsection
