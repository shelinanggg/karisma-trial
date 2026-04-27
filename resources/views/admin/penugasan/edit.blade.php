@extends('layouts.app')
@section('title','Edit Penugasan')
@section('page-title','Edit Penugasan Akademik')

@section('content')
<div class="max-w-2xl">
  <div class="bg-white rounded-2xl border border-gray-200 p-6">
    <form method="POST" action="{{ route('admin.penugasan.update', $penugasan) }}" class="space-y-4">
      @csrf @method('PUT')
      <div class="grid grid-cols-2 gap-4">
        <div><label class="block text-xs font-medium text-gray-700 mb-1.5">Pegawai *</label>
          <select name="pegawai_id" required class="w-full px-3 py-2.5 rounded-xl border border-gray-200 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
            @foreach($pegawaiList as $p)<option value="{{ $p->id }}" {{ $penugasan->pegawai_id==$p->id?'selected':'' }}>{{ $p->nama }}</option>@endforeach
          </select></div>
        <div><label class="block text-xs font-medium text-gray-700 mb-1.5">Jenis *</label>
          <select name="jenis" required class="w-full px-3 py-2.5 rounded-xl border border-gray-200 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
            @foreach(['library_class'=>'Library Class','narasumber'=>'Narasumber','akreditasi'=>'Pendampingan Akreditasi','konsultasi'=>'Konsultasi','surat_tugas'=>'Surat Tugas'] as $val=>$label)
            <option value="{{ $val }}" {{ $penugasan->jenis===$val?'selected':'' }}>{{ $label }}</option>
            @endforeach
          </select></div>
        <div class="col-span-2"><label class="block text-xs font-medium text-gray-700 mb-1.5">Judul *</label>
          <input type="text" name="judul" value="{{ old('judul',$penugasan->judul) }}" required class="w-full px-3 py-2.5 rounded-xl border border-gray-200 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500"></div>
        <div><label class="block text-xs font-medium text-gray-700 mb-1.5">Tanggal *</label>
          <input type="date" name="tanggal_pelaksanaan" value="{{ old('tanggal_pelaksanaan',$penugasan->tanggal_pelaksanaan->format('Y-m-d')) }}" required class="w-full px-3 py-2.5 rounded-xl border border-gray-200 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500"></div>
        <div><label class="block text-xs font-medium text-gray-700 mb-1.5">Nama Institusi</label>
          <input type="text" name="nama_institusi" value="{{ old('nama_institusi',$penugasan->nama_institusi) }}" class="w-full px-3 py-2.5 rounded-xl border border-gray-200 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500"></div>
        <div class="col-span-2"><label class="block text-xs font-medium text-gray-700 mb-1.5">Keterangan</label>
          <textarea name="keterangan" rows="2" class="w-full px-3 py-2.5 rounded-xl border border-gray-200 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 resize-none">{{ old('keterangan',$penugasan->keterangan) }}</textarea></div>
      </div>
      <div class="flex gap-3 justify-end pt-2">
        <a href="{{ route('admin.penugasan.show', $penugasan) }}" class="text-sm px-5 py-2.5 rounded-xl border border-gray-200 text-gray-700 hover:bg-gray-50">Batal</a>
        <button type="submit" class="text-sm px-6 py-2.5 bg-blue-700 text-white rounded-xl hover:bg-blue-800 font-medium">Perbarui</button>
      </div>
    </form>
  </div>
</div>
@endsection
