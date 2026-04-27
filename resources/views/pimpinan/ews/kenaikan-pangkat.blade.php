@extends('layouts.app')
@section('title', 'EWS – Kenaikan Pangkat')
@section('page-title', 'Monitoring Kenaikan Pangkat/Golongan')

@section('content')
<div class="space-y-4">
    <a href="{{ route('pimpinan.ews') }}" class="inline-flex items-center gap-1.5 text-sm text-gray-500 hover:text-gray-700">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg> Kembali
    </a>
    <div class="bg-white rounded-2xl border border-gray-200 overflow-hidden">
        <div class="px-6 py-4 border-b border-gray-100">
            <h2 class="text-sm font-bold text-gray-900">Pegawai Memenuhi Syarat Kenaikan Pangkat</h2>
            <p class="text-xs text-gray-500 mt-0.5">Telah ≥ 4 tahun di pangkat/golongan saat ini</p>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead class="bg-gray-50 border-b border-gray-100">
                    <tr>
                        <th class="text-left px-6 py-3 text-xs font-semibold text-gray-600">Nama</th>
                        <th class="text-left px-4 py-3 text-xs font-semibold text-gray-600">Pangkat/Gol</th>
                        <th class="text-left px-4 py-3 text-xs font-semibold text-gray-600">TMT Pangkat</th>
                        <th class="text-left px-4 py-3 text-xs font-semibold text-gray-600">Lama di Pangkat</th>
                        <th class="text-left px-4 py-3 text-xs font-semibold text-gray-600">Unit Kerja</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-50">
                    @forelse($pegawai as $p)
                    <tr class="hover:bg-gray-50/50">
                        <td class="px-6 py-4"><p class="font-semibold text-gray-900">{{ $p->nama }}</p><p class="text-xs text-gray-500">{{ $p->nip }}</p></td>
                        <td class="px-4 py-4"><span class="text-xs px-2.5 py-1 rounded-full bg-purple-50 text-purple-700 font-medium">{{ $p->pangkat }} ({{ $p->golongan }})</span></td>
                        <td class="px-4 py-4 text-gray-700">{{ $p->tmt_pangkat?->format('d M Y') }}</td>
                        <td class="px-4 py-4 font-semibold text-purple-700">{{ $p->tmt_pangkat ? \Carbon\Carbon::parse($p->tmt_pangkat)->diffForHumans(['parts'=>2]) : '-' }}</td>
                        <td class="px-4 py-4 text-gray-600">{{ $p->unit_kerja }}</td>
                    </tr>
                    @empty
                    <tr><td colspan="5" class="py-12 text-center text-gray-400 text-sm">Tidak ada data</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
