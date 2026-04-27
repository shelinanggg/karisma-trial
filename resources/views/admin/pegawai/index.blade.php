@extends('layouts.app')
@section('title', 'Data Pegawai')
@section('page-title', 'Data Pegawai')
@section('page-subtitle', 'Kelola seluruh data SDM Perpustakaan Universitas Airlangga')

@section('content')
<div class="space-y-5">
  {{-- Toolbar --}}
  <div class="flex flex-col sm:flex-row gap-3 items-start sm:items-center justify-between">
    <form method="GET" class="flex gap-2 flex-1 max-w-xl">
      <div class="flex-1 flex items-center gap-2 bg-white border border-gray-200 rounded-xl px-3">
        <svg class="w-4 h-4 text-gray-400 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
        <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari nama, NIP, unit kerja..."
               class="flex-1 py-2.5 text-sm bg-transparent focus:outline-none placeholder-gray-400">
      </div>
      <select name="status" class="text-sm px-3 py-2 rounded-xl border border-gray-200 bg-white focus:outline-none">
        <option value="">Semua Status</option>
        @foreach(['PNS','CPNS','PTT','CPT'] as $s)
          <option value="{{ $s }}" {{ request('status')===$s?'selected':'' }}>{{ $s }}</option>
        @endforeach
      </select>
      <select name="fungsional" class="text-sm px-3 py-2 rounded-xl border border-gray-200 bg-white focus:outline-none">
        <option value="">Semua Fungsional</option>
        @foreach(['Pustakawan','Arsiparis','Fungsional Umum'] as $f)
          <option value="{{ $f }}" {{ request('fungsional')===$f?'selected':'' }}>{{ $f }}</option>
        @endforeach
      </select>
      <button type="submit" class="text-sm px-4 py-2 bg-gray-100 rounded-xl text-gray-700 hover:bg-gray-200 transition-colors">Filter</button>
    </form>
    <a href="{{ route('admin.pegawai.create') }}"
       class="flex items-center gap-2 text-sm px-4 py-2.5 bg-blue-700 text-white rounded-xl hover:bg-blue-800 transition-colors font-medium shrink-0">
      <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
      Tambah Pegawai
    </a>
  </div>

  {{-- Table --}}
  <div class="bg-white rounded-2xl border border-gray-200 overflow-hidden">
    <div class="overflow-x-auto">
      <table class="w-full text-sm">
        <thead class="bg-gray-50 border-b border-gray-100">
          <tr>
            <th class="text-left px-6 py-3 text-xs font-semibold text-gray-600">Nama / NIP</th>
            <th class="text-left px-4 py-3 text-xs font-semibold text-gray-600">Fungsional</th>
            <th class="text-left px-4 py-3 text-xs font-semibold text-gray-600">Pangkat / Gol.</th>
            <th class="text-left px-4 py-3 text-xs font-semibold text-gray-600">Unit Kerja</th>
            <th class="text-left px-4 py-3 text-xs font-semibold text-gray-600">Status</th>
            <th class="px-4 py-3 text-xs font-semibold text-gray-600">Aksi</th>
          </tr>
        </thead>
        <tbody class="divide-y divide-gray-50">
          @forelse($pegawai as $p)
          <tr class="hover:bg-gray-50/50 transition-colors">
            <td class="px-6 py-4">
              <div class="flex items-center gap-3">
                <div class="w-9 h-9 rounded-xl bg-blue-100 flex items-center justify-center text-blue-700 font-bold text-sm shrink-0 overflow-hidden">
                  @if($p->foto)
                    <img src="{{ asset('storage/'.$p->foto) }}" class="w-full h-full object-cover" alt="">
                  @else
                    {{ strtoupper(substr($p->nama,0,1)) }}
                  @endif
                </div>
                <div>
                  <p class="font-semibold text-gray-900">{{ $p->nama }}</p>
                  <p class="text-xs text-gray-500">{{ $p->nip }}</p>
                </div>
              </div>
            </td>
            <td class="px-4 py-4 text-gray-700">{{ $p->jabatan_pustakawan ?? $p->fungsional }}</td>
            <td class="px-4 py-4">
              @if($p->golongan)
                <span class="text-xs px-2.5 py-1 rounded-full bg-purple-50 text-purple-700 font-medium">{{ $p->pangkat }} ({{ $p->golongan }})</span>
              @else <span class="text-gray-400">—</span> @endif
            </td>
            <td class="px-4 py-4 text-gray-600">{{ $p->unit_kerja }}</td>
            <td class="px-4 py-4">
              <span class="text-xs px-2.5 py-1 rounded-full font-medium {{ $p->status_kepegawaian==='PNS'?'bg-green-50 text-green-700':'bg-amber-50 text-amber-700' }}">{{ $p->status_kepegawaian }}</span>
            </td>
            <td class="px-4 py-4">
              <div class="flex items-center gap-1.5">
                <a href="{{ route('admin.pegawai.show', $p) }}" class="text-xs px-2.5 py-1.5 rounded-lg bg-gray-100 text-gray-700 hover:bg-gray-200">Detail</a>
                <a href="{{ route('admin.pegawai.edit', $p) }}" class="text-xs px-2.5 py-1.5 rounded-lg bg-blue-50 text-blue-700 hover:bg-blue-100">Edit</a>
                <form method="POST" action="{{ route('admin.pegawai.destroy', $p) }}" data-confirm="Hapus data {{ $p->nama }}?">
                  @csrf @method('DELETE')
                  <button class="text-xs px-2.5 py-1.5 rounded-lg bg-red-50 text-red-600 hover:bg-red-100">Hapus</button>
                </form>
              </div>
            </td>
          </tr>
          @empty
          <tr><td colspan="6" class="py-12 text-center text-gray-400 text-sm">Belum ada data pegawai</td></tr>
          @endforelse
        </tbody>
      </table>
    </div>
    <div class="px-6 py-4 border-t border-gray-100 flex items-center justify-between">
      <p class="text-xs text-gray-500">Menampilkan {{ $pegawai->firstItem() }}–{{ $pegawai->lastItem() }} dari {{ $pegawai->total() }} pegawai</p>
      {{ $pegawai->links() }}
    </div>
  </div>
</div>
@endsection
