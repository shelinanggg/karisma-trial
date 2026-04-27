@extends('layouts.app')
@section('title', 'EWS – Pensiun')
@section('page-title', 'Monitoring Pensiun')

@section('content')
<div class="space-y-5">
    <a href="{{ route('pimpinan.ews') }}" class="inline-flex items-center gap-1.5 text-sm text-gray-500 hover:text-gray-700">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg> Kembali ke EWS
    </a>

    {{-- Pensiun dalam 1 tahun --}}
    <div class="bg-white rounded-2xl border border-red-100 overflow-hidden">
        <div class="px-6 py-4 border-b border-red-100 bg-red-50">
            <h2 class="text-sm font-bold text-red-800">Pensiun dalam 1 Tahun ({{ $tahun1->count() }} pegawai)</h2>
        </div>
        @if($tahun1->isEmpty())
            <div class="py-8 text-center text-sm text-gray-400">Tidak ada pegawai yang pensiun dalam 1 tahun ke depan</div>
        @else
        <div class="divide-y divide-gray-50">
            @foreach($tahun1 as $p)
            <div class="px-6 py-4 flex items-center justify-between">
                <div>
                    <p class="font-semibold text-gray-900">{{ $p->nama }}</p>
                    <p class="text-xs text-gray-500">{{ $p->jabatan_pustakawan ?? $p->fungsional }} · {{ $p->unit_kerja }}</p>
                </div>
                <div class="text-right">
                    <p class="text-sm font-semibold text-red-600">{{ $p->batas_usia_pensiun->format('d M Y') }}</p>
                    <p class="text-xs text-gray-400">{{ $p->batas_usia_pensiun->diffForHumans() }}</p>
                </div>
            </div>
            @endforeach
        </div>
        @endif
    </div>

    {{-- Proyeksi 1–5 tahun --}}
    <div class="bg-white rounded-2xl border border-gray-200 overflow-hidden">
        <div class="px-6 py-4 border-b border-gray-100">
            <h2 class="text-sm font-bold text-gray-900">Proyeksi Pensiun 1–5 Tahun ke Depan</h2>
        </div>
        <div class="p-6 grid grid-cols-5 gap-4">
            @foreach($proyeksi as $tahunKe => $list)
            <div class="text-center p-4 bg-gray-50 rounded-xl border border-gray-100">
                <p class="text-xs text-gray-500">{{ now()->year + $tahunKe }}</p>
                <p class="text-3xl font-bold text-gray-900 mt-1">{{ $list->count() }}</p>
                <p class="text-xs text-gray-400 mt-1">pegawai</p>
            </div>
            @endforeach
        </div>
    </div>
</div>
@endsection
