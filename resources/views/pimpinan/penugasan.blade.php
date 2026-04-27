@extends('layouts.app')
@section('title','Dashboard Penugasan')
@section('page-title','Dashboard Penugasan')
@section('page-subtitle','Distribusi shift dan penugasan akademik pegawai')

@section('content')
<div class="grid grid-cols-1 lg:grid-cols-2 gap-6">

  {{-- Distribusi Shift --}}
  <div class="bg-white rounded-2xl border border-gray-200 p-6">
    <h3 class="text-sm font-bold text-gray-900 mb-4 flex items-center gap-2">
      <svg class="w-4 h-4 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
      Distribusi Shift Bulan Ini
    </h3>
    @php
    $shiftColors=['pagi'=>'bg-yellow-500','siang'=>'bg-blue-500','malam'=>'bg-indigo-500','sabtu'=>'bg-purple-500','jumat'=>'bg-green-500'];
    $shiftTotal=$distribusiShift->sum('total');
    @endphp
    <div class="space-y-3">
      @forelse($distribusiShift as $row)
      @php $pct=$shiftTotal>0?round(($row->total/$shiftTotal)*100):0; @endphp
      <div>
        <div class="flex justify-between text-xs mb-1.5">
          <span class="font-medium text-gray-700">Shift {{ ucfirst($row->jenis_shift) }}</span>
          <span class="font-semibold text-gray-900">{{ $row->total }} sesi ({{ $pct }}%)</span>
        </div>
        <div class="h-2.5 bg-gray-100 rounded-full overflow-hidden">
          <div class="h-full {{ $shiftColors[$row->jenis_shift]??'bg-gray-400' }} rounded-full" style="width:{{ $pct }}%"></div>
        </div>
      </div>
      @empty
      <p class="text-sm text-gray-400 py-4 text-center">Belum ada data jadwal bulan ini</p>
      @endforelse
    </div>
  </div>

  {{-- Distribusi Penugasan Akademik --}}
  <div class="bg-white rounded-2xl border border-gray-200 p-6">
    <h3 class="text-sm font-bold text-gray-900 mb-4 flex items-center gap-2">
      <svg class="w-4 h-4 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/></svg>
      Penugasan Akademik Tahun Ini
    </h3>
    @php
    $jenisLabel=['library_class'=>'Library Class','narasumber'=>'Narasumber','akreditasi'=>'Akreditasi','konsultasi'=>'Konsultasi','surat_tugas'=>'Surat Tugas'];
    $jenisColors=['library_class'=>'bg-blue-500','narasumber'=>'bg-purple-500','akreditasi'=>'bg-amber-500','konsultasi'=>'bg-green-500','surat_tugas'=>'bg-gray-400'];
    $penugasanTotal=$distribusiPenugasan->sum('total');
    @endphp
    <div class="space-y-3">
      @forelse($distribusiPenugasan as $row)
      @php $pct=$penugasanTotal>0?round(($row->total/$penugasanTotal)*100):0; @endphp
      <div>
        <div class="flex justify-between text-xs mb-1.5">
          <span class="font-medium text-gray-700">{{ $jenisLabel[$row->jenis]??$row->jenis }}</span>
          <span class="font-semibold text-gray-900">{{ $row->total }} kegiatan</span>
        </div>
        <div class="h-2.5 bg-gray-100 rounded-full overflow-hidden">
          <div class="h-full {{ $jenisColors[$row->jenis]??'bg-gray-400' }} rounded-full" style="width:{{ $pct }}%"></div>
        </div>
      </div>
      @empty
      <p class="text-sm text-gray-400 py-4 text-center">Belum ada data penugasan akademik tahun ini</p>
      @endforelse
    </div>
    <div class="mt-4 pt-4 border-t border-gray-100 flex justify-between text-xs text-gray-500">
      <span>Total kegiatan</span>
      <span class="font-bold text-gray-900">{{ $penugasanTotal }}</span>
    </div>
  </div>
</div>
@endsection
