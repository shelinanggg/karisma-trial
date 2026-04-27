@extends('layouts.app')
@section('title','Arsip Dokumen')
@section('page-title','Arsip Dokumen Digital')
@section('content')
<div class="bg-white rounded-2xl border border-gray-200 overflow-hidden">
  <div class="px-6 py-4 border-b border-gray-100 flex items-center justify-between">
    <h3 class="text-sm font-bold text-gray-900">Semua Dokumen</h3>
    <span class="text-xs text-gray-500">{{ $dokumen->total() }} dokumen</span>
  </div>
  <div class="divide-y divide-gray-50">
    @forelse($dokumen as $d)
    <div class="px-6 py-4 flex items-center gap-4">
      <svg class="w-8 h-8 text-blue-400 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
      <div class="flex-1 min-w-0">
        <p class="text-sm font-semibold text-gray-900">{{ $d->jenis_dokumen }}</p>
        <p class="text-xs text-gray-500">{{ $d->pegawai->nama }} · {{ $d->nama_file }} · {{ $d->created_at->format('d M Y') }}</p>
      </div>
      <a href="{{ asset('storage/'.$d->path_file) }}" target="_blank" class="text-xs px-3 py-1.5 rounded-lg bg-blue-50 text-blue-700 hover:bg-blue-100 shrink-0">Lihat</a>
    </div>
    @empty
    <div class="py-12 text-center text-sm text-gray-400">Arsip kosong</div>
    @endforelse
  </div>
  <div class="px-6 py-4 border-t border-gray-100">{{ $dokumen->links() }}</div>
</div>
@endsection
