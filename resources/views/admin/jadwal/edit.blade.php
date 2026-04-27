@extends('layouts.app')
@section('title','Edit Jadwal')
@section('page-title','Edit Jadwal Kerja')
@section('content')
<div class="max-w-xl">
  <div class="bg-white rounded-2xl border border-gray-200 p-6">
    <form method="POST" action="{{ route('admin.jadwal.update', $jadwal) }}" class="space-y-4">
      @csrf @method('PUT')
      <div><label class="block text-xs font-medium text-gray-700 mb-1.5">Pegawai</label>
        <select name="pegawai_id" required class="w-full px-3 py-2.5 rounded-xl border border-gray-200 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
          @foreach($pegawaiList as $p)<option value="{{ $p->id }}" {{ $jadwal->pegawai_id==$p->id?'selected':'' }}>{{ $p->nama }}</option>@endforeach
        </select></div>
      <div class="grid grid-cols-2 gap-3">
        <div><label class="block text-xs font-medium text-gray-700 mb-1.5">Tanggal</label>
          <input type="date" name="tanggal" value="{{ $jadwal->tanggal->format('Y-m-d') }}" required class="w-full px-3 py-2.5 rounded-xl border border-gray-200 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500"></div>
        <div><label class="block text-xs font-medium text-gray-700 mb-1.5">Jenis Shift</label>
          <select name="jenis_shift" class="w-full px-3 py-2.5 rounded-xl border border-gray-200 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
            @foreach(['pagi','siang','malam','sabtu','jumat'] as $s)<option value="{{ $s }}" {{ $jadwal->jenis_shift===$s?'selected':'' }}>{{ ucfirst($s) }}</option>@endforeach
          </select></div>
        <div><label class="block text-xs font-medium text-gray-700 mb-1.5">Jam Mulai</label>
          <input type="time" name="jam_mulai" value="{{ $jadwal->jam_mulai }}" class="w-full px-3 py-2.5 rounded-xl border border-gray-200 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500"></div>
        <div><label class="block text-xs font-medium text-gray-700 mb-1.5">Jam Selesai</label>
          <input type="time" name="jam_selesai" value="{{ $jadwal->jam_selesai }}" class="w-full px-3 py-2.5 rounded-xl border border-gray-200 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500"></div>
      </div>
      <div class="flex gap-3 justify-end pt-2">
        <a href="{{ route('admin.jadwal.index') }}" class="text-sm px-5 py-2.5 rounded-xl border border-gray-200 text-gray-700">Batal</a>
        <button type="submit" class="text-sm px-6 py-2.5 bg-blue-700 text-white rounded-xl hover:bg-blue-800 font-medium">Perbarui</button>
      </div>
    </form>
  </div>
</div>
@endsection
