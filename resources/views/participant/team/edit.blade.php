@extends('layouts.dashboard')

@section('content')
<div class="max-w-2xl mx-auto">
    <div class="mb-6 flex items-center justify-between">
        <div>
            <h2 class="text-2xl font-bold text-white esport-font">Edit Profil Tim</h2>
        </div>
        <a href="{{ route('team.index') }}" class="text-sm text-gray-400 hover:text-white">&larr; Kembali</a>
    </div>

    <div class="bg-gray-800 rounded-lg shadow-md border border-gray-700 p-6">
        <form action="{{ route('team.update', $team->id) }}" method="POST" enctype="multipart/form-data" class="space-y-6">
            @csrf
            @method('PUT')
            
            <div class="flex items-center space-x-6 mb-6">
                @if($team->logo)
                    <img class="w-20 h-20 rounded-full object-cover" src="{{ asset('storage/'.$team->logo) }}" alt="Logo">
                @else
                    <div class="w-20 h-20 rounded-full bg-gray-700 flex items-center justify-center text-xl font-bold text-gray-500">
                        {{ substr($team->name, 0, 2) }}
                    </div>
                @endif
                <div>
                    <label class="block mb-2 text-sm font-medium text-white" for="logo">Update Logo Tim</label>
                    <input class="block w-full text-sm text-gray-400 border border-gray-700 rounded-lg cursor-pointer bg-gray-900 focus:outline-none" aria-describedby="logo_help" id="logo" name="logo" type="file" accept="image/jpeg, image/png, image/jpg">
                    <p class="mt-1 text-xs text-gray-400" id="logo_help">PNG, JPG atau JPEG (MAX. 2MB). Biarkan kosong jika tidak ingin mengubah.</p>
                    @error('logo') <span class="text-sm text-red-500">{{ $message }}</span> @enderror
                </div>
            </div>

            <div>
                <label for="name" class="block mb-2 text-sm font-medium text-white">Nama Tim <span class="text-red-500">*</span></label>
                <input type="text" id="name" name="name" value="{{ old('name', $team->name) }}" class="bg-gray-900 border border-gray-700 text-white text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5" required>
                @error('name') <span class="text-sm text-red-500">{{ $message }}</span> @enderror
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label for="captain_name" class="block mb-2 text-sm font-medium text-white">Nama Kapten <span class="text-red-500">*</span></label>
                    <input type="text" id="captain_name" name="captain_name" value="{{ old('captain_name', $team->captain_name) }}" class="bg-gray-900 border border-gray-700 text-white text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5" required>
                    @error('captain_name') <span class="text-sm text-red-500">{{ $message }}</span> @enderror
                </div>
                <div>
                    <label for="captain_whatsapp" class="block mb-2 text-sm font-medium text-white">No. WhatsApp Kapten <span class="text-red-500">*</span></label>
                    <input type="text" id="captain_whatsapp" name="captain_whatsapp" value="{{ old('captain_whatsapp', $team->captain_whatsapp) }}" class="bg-gray-900 border border-gray-700 text-white text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5" required>
                    @error('captain_whatsapp') <span class="text-sm text-red-500">{{ $message }}</span> @enderror
                </div>
            </div>

            <div>
                <label for="city" class="block mb-2 text-sm font-medium text-white">Asal Kota <span class="text-red-500">*</span></label>
                <input type="text" id="city" name="city" value="{{ old('city', $team->city) }}" class="bg-gray-900 border border-gray-700 text-white text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5" required>
                @error('city') <span class="text-sm text-red-500">{{ $message }}</span> @enderror
            </div>

            <div>
                <label for="description" class="block mb-2 text-sm font-medium text-white">Deskripsi Tim</label>
                <textarea id="description" name="description" rows="3" class="bg-gray-900 border border-gray-700 text-white text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5">{{ old('description', $team->description) }}</textarea>
                @error('description') <span class="text-sm text-red-500">{{ $message }}</span> @enderror
            </div>

            <div class="flex justify-end pt-4">
                <button type="submit" class="text-white bg-blue-600 hover:bg-blue-700 focus:ring-4 focus:outline-none focus:ring-blue-800 font-medium rounded-lg text-sm px-5 py-2.5 text-center">Simpan Perubahan</button>
            </div>
        </form>
    </div>
</div>
@endsection
