@extends('layouts.app')
@section('title','Detail Penugasan')
@section('page-title','Detail Penugasan')

@section('content')
<div class="max-w-2xl space-y-4">
  <a href="{{ route('pegawai.penugasan') }}" class="inline-flex items-center gap-1.5 text-sm text-gray-500 hover:text-gray-700">
    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg> Kembali
  </a>
  @php
  $jenisMap=['library_class'=>['Library Class','bg-blue-50 text-blue-700'],'narasumber'=>['Narasumber','bg-purple-50 text-purple-700'],'akreditasi'=>['Akreditasi','bg-amber-50 text-amber-700'],'konsultasi'=>['Konsultasi','bg-green-50 text-green-700'],'surat_tugas'=>['Surat Tugas','bg-gray-100 text-gray-700']];
  [$jl,$jc]=$jenisMap[$item->jenis]??[$item->jenis,'bg-gray-100 text-gray-700'];
  @endphp
  <div class="bg-white rounded-2xl border border-gray-200 p-6">
    <span class="text-xs px-2.5 py-1 rounded-full font-medium {{ $jc }}">{{ $jl }}</span>
    <h2 class="text-lg font-bold text-gray-900 mt-3">{{ $item->judul }}</h2>
    <p class="text-sm text-gray-500 mt-1">{{ $item->tanggal_pelaksanaan->format('d M Y') }}</p>
    @if($item->keterangan)
    <div class="mt-4 p-4 bg-gray-50 rounded-xl">
      <p class="text-xs text-gray-500 mb-1">Keterangan</p>
      <p class="text-sm text-gray-700">{{ $item->keterangan }}</p>
    </div>
    @endif
    @if($item->nama_institusi)
    <div class="mt-3 p-4 bg-gray-50 rounded-xl">
      <p class="text-xs text-gray-500 mb-1">Institusi / Fakultas</p>
      <p class="text-sm font-medium text-gray-800">{{ $item->nama_institusi }}</p>
    </div>
    @endif
    @if($item->path_surat)
    <div class="mt-4">
      <a href="{{ asset('storage/'.$item->path_surat) }}" target="_blank"
         class="inline-flex items-center gap-2 text-sm px-4 py-2.5 rounded-xl bg-blue-50 text-blue-700 hover:bg-blue-100 font-medium">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3M3 17V7a2 2 0 012-2h6l2 2h6a2 2 0 012 2v8a2 2 0 01-2 2H5a2 2 0 01-2-2z"/></svg>
        Download Surat/Dokumen
      </a>
    </div>
    @endif
  </div>
</div>
@endsection
