@extends('layouts.app')
@section('title','Detail Penugasan')
@section('page-title','Detail Penugasan')

@section('content')
<div class="max-w-2xl space-y-4">
  <a href="{{ route('admin.penugasan.index') }}" class="inline-flex items-center gap-1.5 text-sm text-gray-500 hover:text-gray-700">
    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg> Kembali
  </a>
  @php
  $jenisMap=['library_class'=>['Library Class','bg-blue-50 text-blue-700'],'narasumber'=>['Narasumber','bg-purple-50 text-purple-700'],'akreditasi'=>['Akreditasi','bg-amber-50 text-amber-700'],'konsultasi'=>['Konsultasi','bg-green-50 text-green-700'],'surat_tugas'=>['Surat Tugas','bg-gray-100 text-gray-700']];
  [$jl,$jc]=$jenisMap[$item->jenis]??[$item->jenis,'bg-gray-100 text-gray-700'];
  @endphp
  <div class="bg-white rounded-2xl border border-gray-200 p-6">
    <div class="flex items-start justify-between gap-4">
      <div>
        <span class="text-xs px-2.5 py-1 rounded-full font-medium {{ $jc }}">{{ $jl }}</span>
        <h2 class="text-lg font-bold text-gray-900 mt-2">{{ $item->judul }}</h2>
      </div>
      <a href="{{ route('admin.penugasan.edit', $item) }}" class="text-sm px-4 py-2 bg-blue-700 text-white rounded-xl hover:bg-blue-800 shrink-0">Edit</a>
    </div>
    <div class="grid grid-cols-2 gap-4 mt-5">
      @foreach([['Pegawai',$item->pegawai->nama],['Tanggal',$item->tanggal_pelaksanaan->format('d M Y')],['Institusi',$item->nama_institusi??'-'],['Nama Pengguna',$item->nama_pengguna??'-'],['NIM/NIP',$item->nim_nip??'-'],['Kategori',$item->kategori_konsultasi??'-']] as [$l,$v])
      @if($v!=='-' || in_array($l,['Pegawai','Tanggal']))
      <div><p class="text-xs text-gray-500">{{ $l }}</p><p class="text-sm font-semibold text-gray-900 mt-0.5">{{ $v }}</p></div>
      @endif
      @endforeach
    </div>
    @if($item->keterangan)
    <div class="mt-4 p-3 bg-gray-50 rounded-xl"><p class="text-xs text-gray-500 mb-1">Keterangan</p><p class="text-sm text-gray-700">{{ $item->keterangan }}</p></div>
    @endif
    @if($item->path_surat)
    <div class="mt-4">
      <a href="{{ asset('storage/'.$item->path_surat) }}" target="_blank" class="inline-flex items-center gap-2 text-sm text-blue-600 hover:underline">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
        Download Dokumen
      </a>
    </div>
    @endif
  </div>
</div>
@endsection
