@extends('layouts.app')
@section('title','Penugasan Akademik')
@section('page-title','Penugasan Akademik')
@section('page-subtitle','Library class, narasumber, akreditasi, konsultasi, dan surat tugas')

@section('content')
<div class="space-y-5">
  {{-- Tab nav --}}
  <div class="bg-white rounded-2xl border border-gray-200 p-1 flex gap-1 flex-wrap">
    @php
    $tabs=[['Semua','admin.penugasan.index'],['Library Class','admin.penugasan.library-class'],['Narasumber','admin.penugasan.narasumber'],['Akreditasi','admin.penugasan.akreditasi'],['Konsultasi','admin.penugasan.konsultasi']];
    @endphp
    @foreach($tabs as [$label,$route])
    <a href="{{ route($route) }}" class="{{ request()->routeIs($route) ? 'bg-blue-700 text-white' : 'text-gray-600 hover:bg-gray-50' }} text-xs px-4 py-2 rounded-xl font-medium transition-colors">{{ $label }}</a>
    @endforeach
  </div>

  <div class="flex justify-end">
    <a href="{{ route('admin.penugasan.create') }}" class="flex items-center gap-2 text-sm px-4 py-2.5 bg-blue-700 text-white rounded-xl hover:bg-blue-800 font-medium">
      <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>Tambah Penugasan
    </a>
  </div>

  <div class="bg-white rounded-2xl border border-gray-200 overflow-hidden">
    <div class="overflow-x-auto">
      <table class="w-full text-sm">
        <thead class="bg-gray-50 border-b border-gray-100">
          <tr>
            <th class="text-left px-6 py-3 text-xs font-semibold text-gray-600 w-[35%]">Judul</th>
            <th class="text-left px-4 py-3 text-xs font-semibold text-gray-600">Pegawai</th>
            <th class="text-left px-4 py-3 text-xs font-semibold text-gray-600">Jenis</th>
            <th class="text-left px-4 py-3 text-xs font-semibold text-gray-600">Tanggal</th>
            <th class="px-4 py-3 text-xs font-semibold text-gray-600">Aksi</th>
          </tr>
        </thead>
        <tbody class="divide-y divide-gray-50">
          @php
          $jenisMap=['library_class'=>['Library Class','bg-blue-50 text-blue-700'],'narasumber'=>['Narasumber','bg-purple-50 text-purple-700'],'akreditasi'=>['Akreditasi','bg-amber-50 text-amber-700'],'konsultasi'=>['Konsultasi','bg-green-50 text-green-700'],'surat_tugas'=>['Surat Tugas','bg-gray-100 text-gray-700']];
          @endphp
          @forelse($list as $item)
          @php [$jl,$jc]=$jenisMap[$item->jenis]??[$item->jenis,'bg-gray-100 text-gray-700']; @endphp
          <tr class="hover:bg-gray-50/50">
            <td class="px-6 py-4 font-medium text-gray-900 leading-snug">{{ $item->judul }}</td>
            <td class="px-4 py-4 text-gray-700">{{ $item->pegawai->nama }}</td>
            <td class="px-4 py-4"><span class="text-xs px-2.5 py-1 rounded-full font-medium {{ $jc }}">{{ $jl }}</span></td>
            <td class="px-4 py-4 text-gray-600">{{ $item->tanggal_pelaksanaan->format('d M Y') }}</td>
            <td class="px-4 py-4">
              <div class="flex gap-1.5">
                <a href="{{ route('admin.penugasan.show', $item) }}" class="text-xs px-2.5 py-1.5 rounded-lg bg-gray-100 text-gray-700 hover:bg-gray-200">Detail</a>
                <a href="{{ route('admin.penugasan.edit', $item) }}" class="text-xs px-2.5 py-1.5 rounded-lg bg-blue-50 text-blue-700 hover:bg-blue-100">Edit</a>
                <form method="POST" action="{{ route('admin.penugasan.destroy', $item) }}" data-confirm="Hapus penugasan ini?">
                  @csrf @method('DELETE')
                  <button class="text-xs px-2.5 py-1.5 rounded-lg bg-red-50 text-red-600 hover:bg-red-100">Hapus</button>
                </form>
              </div>
            </td>
          </tr>
          @empty
          <tr><td colspan="5" class="py-12 text-center text-gray-400 text-sm">Belum ada data penugasan</td></tr>
          @endforelse
        </tbody>
      </table>
    </div>
    <div class="px-6 py-4 border-t border-gray-100">{{ $list->links() }}</div>
  </div>
</div>
@endsection
