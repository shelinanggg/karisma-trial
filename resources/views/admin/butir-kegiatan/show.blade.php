@extends('layouts.app')
@section('title','Detail Butir Kegiatan')
@section('page-title','Detail Butir Kegiatan')

@section('content')
<div class="max-w-2xl space-y-5">
  <div class="flex items-center justify-between">
    <a href="{{ route('admin.butir-kegiatan.index') }}" class="inline-flex items-center gap-1.5 text-sm text-gray-500 hover:text-gray-700">
      <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg> Kembali
    </a>
    <a href="{{ route('admin.butir-kegiatan.edit', $butirKegiatan) }}"
       class="text-sm px-4 py-2 bg-blue-700 text-white rounded-xl hover:bg-blue-800 font-medium">Edit</a>
  </div>

  <div class="bg-white rounded-2xl border border-gray-200 p-6 space-y-4">
    <div class="flex items-start gap-3">
      @if($butirKegiatan->kode)
        <span class="font-mono text-sm px-2.5 py-1 rounded-lg bg-gray-100 text-gray-600 shrink-0">{{ $butirKegiatan->kode }}</span>
      @endif
      <div class="flex-1">
        <h2 class="text-base font-bold text-gray-900 leading-snug">{{ $butirKegiatan->nama }}</h2>
        <div class="flex flex-wrap gap-2 mt-2">
          @php $fc=['Pustakawan'=>'bg-blue-50 text-blue-700','Arsiparis'=>'bg-purple-50 text-purple-700','Fungsional Umum'=>'bg-amber-50 text-amber-700','Semua'=>'bg-gray-100 text-gray-700']; @endphp
          <span class="text-xs px-2.5 py-1 rounded-full font-medium {{ $fc[$butirKegiatan->fungsional]??'bg-gray-100 text-gray-700' }}">{{ $butirKegiatan->fungsional }}</span>
          <span class="text-xs px-2.5 py-1 rounded-full {{ $butirKegiatan->is_active ? 'bg-green-50 text-green-700' : 'bg-red-50 text-red-600' }}">{{ $butirKegiatan->is_active ? 'Aktif' : 'Nonaktif' }}</span>
        </div>
      </div>
    </div>

    <div class="grid grid-cols-2 gap-4 pt-2 border-t border-gray-100">
      <div><p class="text-xs text-gray-500">Satuan Hasil</p><p class="text-sm font-semibold text-gray-900 mt-0.5">{{ $butirKegiatan->satuan_hasil }}</p></div>
      <div><p class="text-xs text-gray-500">Angka Kredit</p><p class="text-sm font-semibold {{ $butirKegiatan->angka_kredit>0?'text-purple-700':'text-gray-400' }} mt-0.5">{{ $butirKegiatan->angka_kredit > 0 ? number_format($butirKegiatan->angka_kredit,3) : '—' }}</p></div>
    </div>

    @if($butirKegiatan->keterangan_admin)
    <div class="p-4 bg-blue-50 rounded-xl border border-blue-100">
      <p class="text-xs font-semibold text-blue-700 mb-1">Panduan untuk Pegawai</p>
      <p class="text-sm text-blue-600 leading-relaxed">{{ $butirKegiatan->keterangan_admin }}</p>
    </div>
    @endif
  </div>

  {{-- Dipakai di berapa SKP --}}
  <div class="bg-white rounded-2xl border border-gray-200 overflow-hidden">
    <div class="px-6 py-4 border-b border-gray-100">
      <h3 class="text-sm font-bold text-gray-900">Digunakan pada {{ $butirKegiatan->skp->count() }} SKP</h3>
    </div>
    @if($butirKegiatan->skp->isEmpty())
      <p class="px-6 py-8 text-center text-sm text-gray-400">Belum ada SKP yang menggunakan butir ini</p>
    @else
    <div class="divide-y divide-gray-50">
      @foreach($butirKegiatan->skp->take(10) as $skp)
      <div class="px-6 py-3 flex items-center justify-between">
        <div>
          <p class="text-sm font-semibold text-gray-900">{{ $skp->pegawai->nama }}</p>
          <p class="text-xs text-gray-500">{{ $skp->tahun }} · Target: {{ number_format($skp->target) }} · Realisasi: {{ number_format($skp->realisasi) }}</p>
        </div>
        @php $sm=['draft'=>'bg-gray-100 text-gray-600','menunggu'=>'bg-amber-100 text-amber-700','disetujui'=>'bg-green-100 text-green-700','ditolak'=>'bg-red-100 text-red-700']; @endphp
        <span class="text-xs px-2.5 py-1 rounded-full {{ $sm[$skp->status]??'bg-gray-100' }}">{{ ucfirst($skp->status) }}</span>
      </div>
      @endforeach
    </div>
    @endif
  </div>
</div>
@endsection
