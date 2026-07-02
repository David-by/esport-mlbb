@extends('layouts.dashboard')

@section('content')
<div class="mb-6 flex justify-between items-center">
    <h2 class="text-2xl font-bold text-white esport-font">Bracket Turnamen</h2>
</div>

@if(session('success'))
<div class="p-4 mb-4 text-sm text-green-800 rounded-lg bg-green-50 dark:bg-gray-800 dark:text-green-400">
    {{ session('success') }}
</div>
@endif

@if(count($bracket) > 0)
<div class="overflow-x-auto pb-8">
    <div class="flex gap-6 min-w-max p-4">
        @php
            $roundColors = [
                'Final' => 'border-yellow-500',
                'Semifinal' => 'border-purple-500',
                'Quarterfinal' => 'border-blue-500',
            ];
        @endphp

        @foreach($bracket as $roundName => $roundMatches)
        <div class="flex flex-col justify-around min-w-[220px]">
            <div class="text-center mb-6">
                <span class="text-sm font-bold esport-font text-white bg-gray-700 px-4 py-2 rounded-full uppercase tracking-wider">{{ $roundName }}</span>
                <span class="block text-xs text-gray-500 mt-1">{{ $roundMatches->count() }} pertandingan</span>
            </div>
            <div class="flex flex-col justify-around gap-4 flex-1">
                @foreach($roundMatches as $match)
                @php
                    $borderColor = '#374151';
                    foreach ($roundColors as $key => $color) {
                        if (str_contains(strtolower($roundName), strtolower($key))) {
                            $borderColor = $color;
                            break;
                        }
                    }
                @endphp
                <div class="bg-gray-800 rounded-lg border-l-4 p-4 hover:bg-gray-750 transition-colors shadow-md" style="border-left-color: {{ $borderColor === '#374151' ? '#4B5563' : '' }}; @if($borderColor !== '#374151') border-left-color: {{ $borderColor === 'border-yellow-500' ? '#EAB308' : ($borderColor === 'border-purple-500' ? '#A855F7' : '#3B82F6') }}; @endif">
                    <div class="text-center mb-2">
                        <span class="text-xs text-gray-500">{{ \Carbon\Carbon::parse($match->match_date)->format('d M') }} | {{ $match->match_time }}</span>
                    </div>

                    <div class="flex items-center justify-between gap-3 mb-1">
                        <div class="flex-1 text-right">
                            <span class="text-sm font-medium {{ $match->winner_team_id == $match->team_a_id ? 'text-green-400' : ($match->status == 'Selesai' && $match->winner_team_id && $match->winner_team_id != $match->team_a_id ? 'text-gray-500' : 'text-white') }}">
                                {{ $match->teamA->name ?? 'TBD' }}
                            </span>
                        </div>
                        @if($match->status == 'Selesai' && !is_null($match->team_a_score))
                            <span class="text-sm font-bold text-white min-w-[30px] text-center">{{ $match->team_a_score }}</span>
                        @else
                            <span class="text-xs font-bold text-gray-500 min-w-[30px] text-center">VS</span>
                        @endif
                        <div class="flex-1 text-left">
                            <span class="text-sm font-medium {{ $match->winner_team_id == $match->team_b_id ? 'text-green-400' : ($match->status == 'Selesai' && $match->winner_team_id && $match->winner_team_id != $match->team_b_id ? 'text-gray-500' : 'text-white') }}">
                                {{ $match->teamB->name ?? 'TBD' }}
                            </span>
                        </div>
                    </div>

                    <div class="text-center mt-2">
                        @if($match->status == 'Selesai' && $match->winner)
                            <span class="text-xs text-green-500 font-medium">Winner: {{ $match->winner->name }}</span>
                        @elseif($match->status == 'Sedang Berlangsung')
                            <span class="text-xs text-blue-400 animate-pulse">LIVE</span>
                        @else
                            <span class="text-xs text-gray-600">{{ $match->status }}</span>
                        @endif
                    </div>
                </div>
                @endforeach
            </div>

            @if(!$loop->last)
            <div class="flex justify-center mt-4">
                <svg class="w-6 h-6 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6"/>
                </svg>
            </div>
            @endif
        </div>
        @endforeach
    </div>
</div>
@else
<div class="flex flex-col items-center justify-center h-96 bg-gray-800 rounded-lg border border-gray-700 border-dashed text-gray-500">
    <svg class="w-16 h-16 mb-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
    </svg>
    <h3 class="text-xl font-bold text-white mb-2">Belum Ada Pertandingan</h3>
    <p class="mb-4">Buat jadwal pertandingan terlebih dahulu untuk melihat bracket.</p>
    <a href="{{ route('admin.matches.index') }}" class="text-white bg-blue-600 hover:bg-blue-700 font-medium rounded-lg text-sm px-5 py-2.5">Buat Jadwal</a>
</div>
@endif
@endsection
