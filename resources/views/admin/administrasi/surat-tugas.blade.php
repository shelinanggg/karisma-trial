@extends('layouts.app')
@section('title','Surat Tugas')
@section('page-title','Surat Tugas')
@section('content')
<div class="space-y-5">
  <div class="bg-white rounded-2xl border border-gray-200 p-6">
    <h3 class="text-sm font-bold text-gray-900 mb-4">Buat Surat Tugas Baru</h3>
    <form method="POST" action="{{ route('admin.administrasi.surat-tugas.store') }}" enctype="multipart/form-data" class="grid grid-cols-2 gap-4">
      @csrf
      <div><label class="block text-xs text-gray-700 mb-1.5">Pegawai *</label>
        <select name="pegawai_id" required class="w-full px-3 py-2.5 rounded-xl border border-gray-200 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
          <option value="">-- Pilih --</option>
          @foreach($pegawaiList as $p)<option value="{{ $p->id }}">{{ $p->nama }}</option>@endforeach
        </select></div>
      <div><label class="block text-xs text-gray-700 mb-1.5">Tanggal *</label>
        <input type="date" name="tanggal_pelaksanaan" required class="w-full px-3 py-2.5 rounded-xl border border-gray-200 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500"></div>
      <div class="col-span-2"><label class="block text-xs text-gray-700 mb-1.5">Judul Surat Tugas *</label>
        <input type="text" name="judul" required placeholder="Surat Tugas Rapat Koordinasi..." class="w-full px-3 py-2.5 rounded-xl border border-gray-200 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500"></div>
      <div class="col-span-2"><label class="block text-xs text-gray-700 mb-1.5">Keterangan</label>
        <textarea name="keterangan" rows="2" class="w-full px-3 py-2.5 rounded-xl border border-gray-200 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 resize-none"></textarea></div>
      <div><label class="block text-xs text-gray-700 mb-1.5">Upload File Surat (opsional)</label>
        <input type="file" name="surat" class="w-full text-sm text-gray-500 file:mr-3 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:text-xs file:bg-blue-50 file:text-blue-700"></div>
      <div class="flex items-end"><button type="submit" class="text-sm px-5 py-2.5 bg-blue-700 text-white rounded-xl hover:bg-blue-800 font-medium">Simpan</button></div>
    </form>
  </div>
  <div class="bg-white rounded-2xl border border-gray-200 overflow-hidden">
    <div class="px-6 py-4 border-b border-gray-100"><h3 class="text-sm font-bold text-gray-900">Daftar Surat Tugas</h3></div>
    <div class="divide-y divide-gray-50">
      @forelse($list as $item)
      <div class="px-6 py-4 flex items-center gap-4">
        <div class="w-10 h-10 rounded-xl bg-gray-100 flex items-center justify-center shrink-0">
          <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
        </div>
        <div class="flex-1 min-w-0">
          <p class="text-sm font-semibold text-gray-900 truncate">{{ $item->judul }}</p>
          <p class="text-xs text-gray-500">{{ $item->pegawai->nama }} · {{ $item->tanggal_pelaksanaan->format('d M Y') }}</p>
        </div>
        @if($item->path_surat)
        <a href="{{ route('admin.administrasi.surat-tugas.download', $item->id) }}" class="text-xs px-3 py-1.5 rounded-lg bg-blue-50 text-blue-700 hover:bg-blue-100 shrink-0">Download</a>
        @endif
      </div>
      @empty
      <div class="py-10 text-center text-sm text-gray-400">Belum ada surat tugas</div>
      @endforelse
    </div>
    <div class="px-6 py-4 border-t border-gray-100">{{ $list->links() }}</div>
  </div>
</div>
@endsection
