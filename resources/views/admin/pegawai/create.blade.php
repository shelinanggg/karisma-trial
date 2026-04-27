@extends('layouts.app')
@section('title', 'Tambah Pegawai')
@section('page-title', 'Tambah Data Pegawai')

@section('content')
<div class="max-w-3xl">
  <form method="POST" action="{{ route('admin.pegawai.store') }}" enctype="multipart/form-data" class="space-y-6">
    @csrf
    @include('admin.pegawai.form')
    <div class="flex gap-3 justify-end">
      <a href="{{ route('admin.pegawai.index') }}" class="text-sm px-5 py-2.5 rounded-xl border border-gray-200 text-gray-700 hover:bg-gray-50">Batal</a>
      <button type="submit" class="text-sm px-6 py-2.5 bg-blue-700 text-white rounded-xl hover:bg-blue-800 font-medium">Simpan Pegawai</button>
    </div>
  </form>
</div>
@endsection
