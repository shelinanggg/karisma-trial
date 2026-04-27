@extends('layouts.app')
@section('title','Dokumen Pegawai')
@section('page-title','Dokumen Pegawai')
@section('content')
<div class="space-y-5 max-w-3xl">
  <a href="{{ route('admin.pegawai.show', $pegawai) }}" class="inline-flex items-center gap-1.5 text-sm text-gray-500 hover:text-gray-700">
    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg> Kembali ke {{ $pegawai->nama }}
  </a>
  <div class="bg-white rounded-2xl border border-gray-200 p-6">
    <h3 class="text-sm font-bold text-gray-900 mb-4">Upload Dokumen Baru</h3>
    <form method="POST" action="{{ route('admin.pegawai.dokumen.upload', $pegawai) }}" enctype="multipart/form-data" class="grid grid-cols-2 gap-3">
      @csrf
      <div><label class="block text-xs text-gray-600 mb-1">Jenis Dokumen *</label>
        <select name="jenis_dokumen" required class="w-full px-3 py-2.5 rounded-xl border border-gray-200 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
          @foreach(['Ijazah Pendidikan Formal','SK Pengangkatan CPNS/CPT/PTT','SK PNS/PT','SK Kenaikan Pangkat','SK Kenaikan Jabatan','DP3','Sertifikat Seminar/Pelatihan/Diklat','Karpeg','Karis/Karsu','SK Penugasan','KTP','KK','Dokumen Lainnya'] as $jenis)
          <option value="{{ $jenis }}">{{ $jenis }}</option>
          @endforeach
        </select>
      </div>
      <div><label class="block text-xs text-gray-600 mb-1">File *</label>
        <input type="file" name="file" required class="w-full text-sm text-gray-500 file:mr-3 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:text-xs file:bg-blue-50 file:text-blue-700"></div>
      <div class="col-span-2 flex justify-end">
        <button type="submit" class="text-sm px-5 py-2.5 bg-blue-700 text-white rounded-xl hover:bg-blue-800">Upload</button>
      </div>
    </form>
  </div>
  <div class="bg-white rounded-2xl border border-gray-200 overflow-hidden">
    <div class="px-6 py-4 border-b border-gray-100"><h3 class="text-sm font-bold text-gray-900">Daftar Dokumen ({{ $dokumen->count() }})</h3></div>
    @if($dokumen->isEmpty())
      <div class="py-10 text-center text-sm text-gray-400">Belum ada dokumen</div>
    @else
    <div class="divide-y divide-gray-50">
      @foreach($dokumen as $d)
      <div class="px-6 py-4 flex items-center gap-4">
        <svg class="w-8 h-8 text-blue-400 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
        <div class="flex-1 min-w-0">
          <p class="text-sm font-semibold text-gray-900">{{ $d->jenis_dokumen }}</p>
          <p class="text-xs text-gray-500">{{ $d->nama_file }} · {{ number_format($d->ukuran/1024,1) }} KB · {{ $d->created_at->format('d M Y') }}</p>
        </div>
        <a href="{{ asset('storage/'.$d->path_file) }}" target="_blank" class="text-xs px-3 py-1.5 rounded-lg bg-blue-50 text-blue-700 hover:bg-blue-100 shrink-0">Lihat</a>
      </div>
      @endforeach
    </div>
    @endif
  </div>
</div>
@endsection
