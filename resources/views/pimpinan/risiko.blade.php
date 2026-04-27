@extends('layouts.app')
@section('title','Risiko SDM')
@section('page-title','Dashboard Risiko SDM')
@section('page-subtitle','Pegawai yang memerlukan perhatian khusus')

@section('content')
<div class="space-y-6">
  <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">

    {{-- Mendekati Pensiun --}}
    <div class="bg-white rounded-2xl border border-red-100 overflow-hidden">
      <div class="px-6 py-4 border-b border-red-100 bg-red-50 flex items-center justify-between">
        <div class="flex items-center gap-2">
          <span class="w-2.5 h-2.5 rounded-full bg-red-500 animate-pulse"></span>
          <h3 class="text-sm font-bold text-red-800">Mendekati Pensiun ({{ $pegawaiPensiun->count() }})</h3>
        </div>
        <a href="{{ route('pimpinan.ews.pensiun') }}" class="text-xs text-red-600 hover:underline">Lihat Semua →</a>
      </div>
      @if($pegawaiPensiun->isEmpty())
        <div class="py-8 text-center text-sm text-gray-400">Tidak ada pegawai mendekati pensiun</div>
      @else
        <div class="divide-y divide-gray-50">
          @foreach($pegawaiPensiun->take(5) as $p)
          <div class="px-6 py-4 flex items-center justify-between">
            <div>
              <p class="font-semibold text-gray-900 text-sm">{{ $p->nama }}</p>
              <p class="text-xs text-gray-500">{{ $p->unit_kerja }}</p>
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

    {{-- Belum Input SKP --}}
    <div class="bg-white rounded-2xl border border-amber-100 overflow-hidden">
      <div class="px-6 py-4 border-b border-amber-100 bg-amber-50 flex items-center justify-between">
        <div class="flex items-center gap-2">
          <span class="w-2.5 h-2.5 rounded-full bg-amber-500 animate-pulse"></span>
          <h3 class="text-sm font-bold text-amber-800">Belum Input SKP ({{ $pegawaiBelumSkp->count() }})</h3>
        </div>
        <a href="{{ route('pimpinan.monitoring-skp') }}" class="text-xs text-amber-600 hover:underline">Lihat Semua →</a>
      </div>
      @if($pegawaiBelumSkp->isEmpty())
        <div class="py-8 text-center text-sm text-gray-400">Semua pegawai sudah input SKP</div>
      @else
        <div class="divide-y divide-gray-50">
          @foreach($pegawaiBelumSkp->take(5) as $p)
          <div class="px-6 py-4 flex items-center justify-between">
            <div>
              <p class="font-semibold text-gray-900 text-sm">{{ $p->nama }}</p>
              <p class="text-xs text-gray-500">{{ $p->jabatan_pustakawan ?? $p->fungsional }} · {{ $p->unit_kerja }}</p>
            </div>
            <span class="text-xs px-2.5 py-1 rounded-full bg-amber-100 text-amber-700 font-medium">Belum Input</span>
          </div>
          @endforeach
        </div>
      @endif
    </div>
  </div>
</div>
@endsection
