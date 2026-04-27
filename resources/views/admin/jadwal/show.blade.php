@extends('layouts.app')
@section('title','Detail Jadwal')
@section('page-title','Detail Jadwal')

@section('content')
<div class="max-w-md space-y-4">
  <a href="{{ route('admin.jadwal.index') }}" class="inline-flex items-center gap-1.5 text-sm text-gray-500 hover:text-gray-700">
    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg> Kembali
  </a>
  <div class="bg-white rounded-2xl border border-gray-200 p-6 space-y-4">
    @php $sc=['pagi'=>'bg-yellow-50 text-yellow-800 border-yellow-200','siang'=>'bg-blue-50 text-blue-800 border-blue-200','malam'=>'bg-indigo-50 text-indigo-800 border-indigo-200','sabtu'=>'bg-purple-50 text-purple-800 border-purple-200','jumat'=>'bg-green-50 text-green-800 border-green-200']; @endphp
    <div class="flex items-center justify-between">
      <h2 class="text-base font-bold text-gray-900">{{ $jadwal->pegawai->nama }}</h2>
      <span class="text-sm px-3 py-1.5 rounded-full border font-medium {{ $sc[$jadwal->jenis_shift]??'bg-gray-100 text-gray-700 border-gray-200' }}">Shift {{ ucfirst($jadwal->jenis_shift) }}</span>
    </div>
    <div class="grid grid-cols-2 gap-4 pt-2 border-t border-gray-100">
      <div><p class="text-xs text-gray-500">Tanggal</p><p class="text-sm font-semibold text-gray-900 mt-0.5">{{ $jadwal->tanggal->translatedFormat('l, d M Y') }}</p></div>
      <div><p class="text-xs text-gray-500">Jam</p><p class="text-sm font-semibold text-gray-900 mt-0.5">{{ $jadwal->jam_mulai ?? '-' }} — {{ $jadwal->jam_selesai ?? '-' }}</p></div>
      <div><p class="text-xs text-gray-500">Unit Kerja</p><p class="text-sm font-semibold text-gray-900 mt-0.5">{{ $jadwal->pegawai->unit_kerja }}</p></div>
      <div><p class="text-xs text-gray-500">Keterangan</p><p class="text-sm text-gray-600 mt-0.5">{{ $jadwal->keterangan ?? '—' }}</p></div>
    </div>
    <div class="flex gap-3 pt-2">
      <a href="{{ route('admin.jadwal.edit', $jadwal) }}" class="text-sm px-4 py-2 bg-blue-700 text-white rounded-xl hover:bg-blue-800">Edit</a>
      <form method="POST" action="{{ route('admin.jadwal.destroy', $jadwal) }}" data-confirm="Hapus jadwal ini?">
        @csrf @method('DELETE')
        <button class="text-sm px-4 py-2 bg-red-50 text-red-600 rounded-xl hover:bg-red-100">Hapus</button>
      </form>
    </div>
  </div>
</div>
@endsection
