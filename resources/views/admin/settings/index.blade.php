@extends('layouts.dashboard')

@section('content')
<div class="mb-6 flex justify-between items-center">
    <h2 class="text-2xl font-bold text-white esport-font">Pengaturan Turnamen</h2>
</div>

@if(session('success'))
<div class="p-4 mb-4 text-sm text-green-800 rounded-lg bg-green-50 dark:bg-gray-800 dark:text-green-400">
    {{ session('success') }}
</div>
@endif

<div class="bg-gray-800 rounded-lg shadow-md border border-gray-700 p-6 max-w-2xl">
    <form action="{{ route('admin.settings.update', $setting->id) }}" method="POST" class="space-y-6">
        @csrf
        @method('PUT')
        
        <div>
            <label class="block mb-2 text-sm font-medium text-white">Nama Turnamen</label>
            <input type="text" name="tournament_name" value="{{ $setting->tournament_name }}" class="bg-gray-900 border border-gray-700 text-white text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5" required>
        </div>
        
        <div>
            <label class="block mb-2 text-sm font-medium text-white">Biaya Pendaftaran (Rp)</label>
            <input type="number" name="registration_fee" value="{{ $setting->registration_fee }}" class="bg-gray-900 border border-gray-700 text-white text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5" required>
        </div>
        
        <div class="grid grid-cols-2 gap-4">
            <div>
                <label class="block mb-2 text-sm font-medium text-white">Pendaftaran Dibuka</label>
                <input type="datetime-local" name="registration_start" value="{{ \Carbon\Carbon::parse($setting->registration_start)->format('Y-m-d\TH:i') }}" class="bg-gray-900 border border-gray-700 text-white text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5" required>
            </div>
            <div>
                <label class="block mb-2 text-sm font-medium text-white">Pendaftaran Ditutup</label>
                <input type="datetime-local" name="registration_end" value="{{ \Carbon\Carbon::parse($setting->registration_end)->format('Y-m-d\TH:i') }}" class="bg-gray-900 border border-gray-700 text-white text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5" required>
            </div>
        </div>
        
        <div>
            <label class="block mb-2 text-sm font-medium text-white">Contact Person (WhatsApp)</label>
            <input type="text" name="contact_person" value="{{ $setting->contact_person }}" class="bg-gray-900 border border-gray-700 text-white text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5" required>
        </div>
        
        <button type="submit" class="text-white bg-blue-600 hover:bg-blue-700 focus:ring-4 focus:ring-blue-300 font-medium rounded-lg text-sm px-5 py-2.5">Simpan Pengaturan</button>
    </form>
</div>
@endsection
