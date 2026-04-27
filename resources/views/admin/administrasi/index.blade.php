@extends('layouts.app')
@section('title','Administrasi & Surat')
@section('page-title','Administrasi & Surat')
@section('page-subtitle','Kelola surat tugas, template surat, dan arsip dokumen')

@section('content')
<div class="grid grid-cols-2 sm:grid-cols-2 lg:grid-cols-4 gap-4">
  @foreach([
    ['Surat Tugas','admin.administrasi.surat-tugas',$totalSurat,'Buat & arsip surat tugas','blue'],
    ['Template Surat','admin.administrasi.template-surat',$totalTemplate,'Upload template resmi','green'],
    ['Kenaikan Pangkat','admin.administrasi.kenaikan-pangkat',null,'Usulan kenaikan pangkat','purple'],
    ['Arsip Dokumen','admin.administrasi.arsip',$totalDokumen,'Semua dokumen tersimpan','amber'],
  ] as [$label,$route,$count,$desc,$color])
  <a href="{{ route($route) }}"
     class="bg-white rounded-2xl border border-{{ $color }}-100 p-5 hover:shadow-md transition-all group">
    <p class="text-xs text-gray-500">{{ $label }}</p>
    @if($count !== null)
      <p class="text-3xl font-bold text-{{ $color }}-600 mt-1 group-hover:scale-110 transition-transform origin-left">{{ $count }}</p>
    @else
      <p class="text-3xl font-bold text-{{ $color }}-600 mt-1">—</p>
    @endif
    <p class="text-xs text-gray-400 mt-2">{{ $desc }}</p>
  </a>
  @endforeach
</div>

<div class="mt-6 grid grid-cols-1 sm:grid-cols-2 gap-4">
  <a href="{{ route('admin.administrasi.template-surat') }}"
     class="bg-white rounded-2xl border border-gray-200 p-5 hover:bg-gray-50 transition-colors flex items-start gap-4">
    <div class="w-10 h-10 bg-green-50 rounded-xl flex items-center justify-center shrink-0">
      <svg class="w-5 h-5 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 13h6m-3-3v6m5 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
    </div>
    <div>
      <p class="text-sm font-bold text-gray-900">Template Surat Resmi</p>
      <p class="text-xs text-gray-500 mt-0.5">Upload template KGB, Kenaikan Pangkat, Surat Tugas, dan SK Jabatan untuk diunduh kapan saja</p>
    </div>
  </a>
  <a href="{{ route('admin.administrasi.kgb') }}"
     class="bg-white rounded-2xl border border-gray-200 p-5 hover:bg-gray-50 transition-colors flex items-start gap-4">
    <div class="w-10 h-10 bg-blue-50 rounded-xl flex items-center justify-center shrink-0">
      <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
    </div>
    <div>
      <p class="text-sm font-bold text-gray-900">Monitoring KGB</p>
      <p class="text-xs text-gray-500 mt-0.5">Daftar pegawai yang mendekati jadwal Kenaikan Gaji Berkala beserta template surat</p>
    </div>
  </a>
</div>
@endsection
