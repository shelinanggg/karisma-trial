@extends('layouts.app')
@section('title','Tambah Jadwal')
@section('page-title','Tambah Jadwal Kerja')
@section('content')
<div class="max-w-xl">
  <div class="bg-white rounded-2xl border border-gray-200 p-6">
    <form method="POST" action="{{ route('admin.jadwal.store') }}" class="space-y-4">
      @csrf
      <div><label class="block text-xs font-medium text-gray-700 mb-1.5">Pegawai *</label>
        <select name="pegawai_id" required class="w-full px-3 py-2.5 rounded-xl border border-gray-200 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
          <option value="">-- Pilih Pegawai --</option>
          @foreach($pegawaiList as $p)
          <option value="{{ $p->id }}" {{ old('pegawai_id')==$p->id?'selected':'' }}>{{ $p->nama }}</option>
          @endforeach
        </select>
      </div>
      <div class="grid grid-cols-2 gap-3">
        <div><label class="block text-xs font-medium text-gray-700 mb-1.5">Tanggal *</label>
          <input type="date" name="tanggal" value="{{ old('tanggal') }}" required class="w-full px-3 py-2.5 rounded-xl border border-gray-200 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500"></div>
        <div><label class="block text-xs font-medium text-gray-700 mb-1.5">Jenis Shift *</label>
          <select name="jenis_shift" required class="w-full px-3 py-2.5 rounded-xl border border-gray-200 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
            @foreach(['pagi','siang','malam','sabtu','jumat'] as $shift)
            <option value="{{ $shift }}" {{ old('jenis_shift')===$shift?'selected':'' }}>{{ ucfirst($shift) }}</option>
            @endforeach
          </select>
        </div>
        <div><label class="block text-xs font-medium text-gray-700 mb-1.5">Jam Mulai</label>
          <input type="time" name="jam_mulai" value="{{ old('jam_mulai','08:00') }}" class="w-full px-3 py-2.5 rounded-xl border border-gray-200 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500"></div>
        <div><label class="block text-xs font-medium text-gray-700 mb-1.5">Jam Selesai</label>
          <input type="time" name="jam_selesai" value="{{ old('jam_selesai','16:00') }}" class="w-full px-3 py-2.5 rounded-xl border border-gray-200 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500"></div>
      </div>
      <div><label class="block text-xs font-medium text-gray-700 mb-1.5">Keterangan</label>
        <input type="text" name="keterangan" value="{{ old('keterangan') }}" class="w-full px-3 py-2.5 rounded-xl border border-gray-200 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500"></div>
      <div class="flex gap-3 justify-end pt-2">
        <a href="{{ route('admin.jadwal.index') }}" class="text-sm px-5 py-2.5 rounded-xl border border-gray-200 text-gray-700 hover:bg-gray-50">Batal</a>
        <button type="submit" class="text-sm px-6 py-2.5 bg-blue-700 text-white rounded-xl hover:bg-blue-800 font-medium">Simpan</button>
      </div>
    </form>
  </div>
</div>
@endsection
