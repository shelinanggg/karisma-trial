@extends('layouts.app')
@section('title', 'EWS – Kenaikan Jabatan')
@section('page-title', 'Monitoring Kenaikan Jabatan Pustakawan')

@section('content')
<div class="space-y-4">
    <a href="{{ route('pimpinan.ews') }}" class="inline-flex items-center gap-1.5 text-sm text-gray-500 hover:text-gray-700">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
        Kembali ke EWS
    </a>
    <div class="bg-white rounded-2xl border border-gray-200 overflow-hidden">
        <div class="px-6 py-4 border-b border-gray-100">
            <h2 class="text-sm font-bold text-gray-900">Pegawai yang Memenuhi Syarat Kenaikan Jabatan</h2>
            <p class="text-xs text-gray-500 mt-0.5">Angka kredit kumulatif ≥ 90% dari yang dipersyaratkan</p>
        </div>
        @if($pegawai->isEmpty())
            <div class="py-12 text-center text-gray-400 text-sm">Tidak ada pegawai yang memenuhi kriteria saat ini</div>
        @else
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead class="bg-gray-50 border-b border-gray-100">
                    <tr>
                        <th class="text-left px-6 py-3 text-xs font-semibold text-gray-600">Nama</th>
                        <th class="text-left px-4 py-3 text-xs font-semibold text-gray-600">Jabatan Saat Ini</th>
                        <th class="text-right px-4 py-3 text-xs font-semibold text-gray-600">AK Kumulatif</th>
                        <th class="text-right px-4 py-3 text-xs font-semibold text-gray-600">AK Dipersyaratkan</th>
                        <th class="px-4 py-3 text-xs font-semibold text-gray-600">Progress AK</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-50">
                    @foreach($pegawai as $p)
                    @php
                        $pct = $p->angka_kredit_dipersyaratkan > 0 ? round(($p->angka_kredit_kumulatif/$p->angka_kredit_dipersyaratkan)*100) : 0;
                    @endphp
                    <tr class="hover:bg-gray-50/50">
                        <td class="px-6 py-4">
                            <p class="font-semibold text-gray-900">{{ $p->nama }}</p>
                            <p class="text-xs text-gray-500">{{ $p->nip }}</p>
                        </td>
                        <td class="px-4 py-4 text-gray-700">{{ $p->jabatan_pustakawan ?? '-' }}</td>
                        <td class="px-4 py-4 text-right font-semibold text-gray-900">{{ number_format($p->angka_kredit_kumulatif, 2) }}</td>
                        <td class="px-4 py-4 text-right text-gray-600">{{ number_format($p->angka_kredit_dipersyaratkan, 2) }}</td>
                        <td class="px-4 py-4 min-w-[130px]">
                            <div class="flex justify-between text-xs mb-1">
                                <span class="{{ $pct>=100?'text-green-600':'text-blue-600' }} font-semibold">{{ $pct }}%</span>
                            </div>
                            <div class="h-1.5 bg-gray-100 rounded-full overflow-hidden">
                                <div class="h-full {{ $pct>=100?'bg-green-500':'bg-blue-500' }} rounded-full" style="width:{{ min(100,$pct) }}%"></div>
                            </div>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        @endif
    </div>
</div>
@endsection
