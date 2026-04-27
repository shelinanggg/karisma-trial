@extends('layouts.app')
@section('title', 'Jadwal Kerja')
@section('page-title', 'Jadwal Kerja Saya')

@section('content')
<div class="space-y-5">
    {{-- Filter --}}
    <div class="bg-white rounded-2xl border border-gray-200 p-4">
        <form method="GET" class="flex items-center gap-3">
            <select name="bulan" class="text-sm px-3 py-2 rounded-lg border border-gray-200 focus:outline-none focus:ring-2 focus:ring-blue-500">
                @foreach(range(1,12) as $m)
                    <option value="{{ $m }}" {{ $m==$bulan?'selected':'' }}>{{ \Carbon\Carbon::create()->month($m)->translatedFormat('F') }}</option>
                @endforeach
            </select>
            <select name="tahun" class="text-sm px-3 py-2 rounded-lg border border-gray-200 focus:outline-none focus:ring-2 focus:ring-blue-500">
                @foreach(range(now()->year, now()->year-2) as $y)
                    <option value="{{ $y }}" {{ $y==$tahun?'selected':'' }}>{{ $y }}</option>
                @endforeach
            </select>
            <button type="submit" class="text-sm px-4 py-2 bg-blue-700 text-white rounded-lg hover:bg-blue-800 transition-colors">Tampilkan</button>
        </form>
    </div>

    @php
        $shiftColors = [
            'pagi'   => 'bg-yellow-50 border-yellow-200 text-yellow-800',
            'siang'  => 'bg-blue-50 border-blue-200 text-blue-800',
            'malam'  => 'bg-indigo-50 border-indigo-200 text-indigo-800',
            'sabtu'  => 'bg-purple-50 border-purple-200 text-purple-800',
            'jumat'  => 'bg-green-50 border-green-200 text-green-800',
        ];
    @endphp

    @if($jadwal->isEmpty())
        <div class="bg-white rounded-2xl border border-gray-200 py-16 text-center">
            <svg class="w-12 h-12 text-gray-200 mx-auto mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
            <p class="text-sm text-gray-500">Tidak ada jadwal untuk periode ini</p>
        </div>
    @else
        <div class="bg-white rounded-2xl border border-gray-200 overflow-hidden">
            <div class="px-6 py-4 border-b border-gray-100 flex items-center justify-between">
                <h2 class="text-sm font-bold text-gray-900">Jadwal {{ \Carbon\Carbon::create()->month($bulan)->translatedFormat('F') }} {{ $tahun }}</h2>
                <span class="text-xs text-gray-500">{{ $jadwal->count() }} sesi</span>
            </div>
            <div class="divide-y divide-gray-50">
                @foreach($jadwal as $j)
                <div class="flex items-center gap-4 px-6 py-4 hover:bg-gray-50/50 transition-colors">
                    <div class="w-12 h-12 bg-gray-50 rounded-xl flex flex-col items-center justify-center shrink-0 border border-gray-100">
                        <span class="text-xs text-gray-500">{{ $j->tanggal->format('D') }}</span>
                        <span class="text-lg font-bold text-gray-900 leading-none">{{ $j->tanggal->format('d') }}</span>
                    </div>
                    <div class="flex-1">
                        <span class="inline-flex items-center text-xs px-2.5 py-1 rounded-full border font-medium {{ $shiftColors[$j->jenis_shift] ?? 'bg-gray-50 border-gray-200 text-gray-700' }}">
                            Shift {{ ucfirst($j->jenis_shift) }}
                        </span>
                        @if($j->jam_mulai)
                        <p class="text-xs text-gray-500 mt-1">{{ $j->jam_mulai }} – {{ $j->jam_selesai }}</p>
                        @endif
                    </div>
                    @if($j->keterangan)
                    <p class="text-xs text-gray-500 max-w-xs truncate">{{ $j->keterangan }}</p>
                    @endif
                </div>
                @endforeach
            </div>
        </div>
    @endif
</div>
@endsection
