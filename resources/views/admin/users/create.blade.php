@extends('layouts.app')
@section('title','Tambah User')
@section('page-title','Tambah User Baru')

@section('content')
<div class="max-w-xl">
  <div class="bg-white rounded-2xl border border-gray-200 p-6">
    <form method="POST" action="{{ route('admin.users.store') }}" class="space-y-4">
      @csrf
      <div><label class="block text-xs font-medium text-gray-700 mb-1.5">Nama Lengkap *</label>
        <input type="text" name="name" value="{{ old('name') }}" required class="w-full px-3 py-2.5 rounded-xl border border-gray-200 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500"></div>
      <div><label class="block text-xs font-medium text-gray-700 mb-1.5">Email *</label>
        <input type="email" name="email" value="{{ old('email') }}" required class="w-full px-3 py-2.5 rounded-xl border border-gray-200 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500"></div>
      <div class="grid grid-cols-2 gap-4">
        <div><label class="block text-xs font-medium text-gray-700 mb-1.5">Password *</label>
          <input type="password" name="password" required class="w-full px-3 py-2.5 rounded-xl border border-gray-200 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500"></div>
        <div><label class="block text-xs font-medium text-gray-700 mb-1.5">Konfirmasi Password *</label>
          <input type="password" name="password_confirmation" required class="w-full px-3 py-2.5 rounded-xl border border-gray-200 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500"></div>
      </div>
      <div class="grid grid-cols-2 gap-4">
        <div><label class="block text-xs font-medium text-gray-700 mb-1.5">Role *</label>
          <select name="role" required class="w-full px-3 py-2.5 rounded-xl border border-gray-200 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
            @foreach(['pegawai'=>'Pegawai','pimpinan'=>'Pimpinan','admin'=>'Administrator'] as $val=>$label)
            <option value="{{ $val }}" {{ old('role')===$val?'selected':'' }}>{{ $label }}</option>
            @endforeach
          </select></div>
        <div><label class="block text-xs font-medium text-gray-700 mb-1.5">Data Pegawai</label>
          <select name="pegawai_id" class="w-full px-3 py-2.5 rounded-xl border border-gray-200 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
            <option value="">— Tidak terhubung —</option>
            @foreach($pegawaiList as $p)<option value="{{ $p->id }}" {{ old('pegawai_id')==$p->id?'selected':'' }}>{{ $p->nama }}</option>@endforeach
          </select></div>
      </div>
      <div class="flex items-center gap-2 pt-1">
        <input type="checkbox" name="is_active" id="is_active" value="1" {{ old('is_active',1)?'checked':'' }} class="w-4 h-4 rounded border-gray-300 text-blue-600">
        <label for="is_active" class="text-sm text-gray-700">Akun aktif</label>
      </div>
      <div class="flex gap-3 justify-end pt-2">
        <a href="{{ route('admin.users.index') }}" class="text-sm px-5 py-2.5 rounded-xl border border-gray-200 text-gray-700 hover:bg-gray-50">Batal</a>
        <button type="submit" class="text-sm px-6 py-2.5 bg-blue-700 text-white rounded-xl hover:bg-blue-800 font-medium">Buat User</button>
      </div>
    </form>
  </div>
</div>
@endsection
