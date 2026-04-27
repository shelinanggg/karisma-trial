@extends('layouts.app')
@section('title','Tambah Penugasan')
@section('page-title','Tambah Penugasan Akademik')

@section('content')
<div class="max-w-2xl">
  <div class="bg-white rounded-2xl border border-gray-200 p-6">
    <form method="POST" action="{{ route('admin.penugasan.store') }}" enctype="multipart/form-data" class="space-y-4">
      @csrf
      <div class="grid grid-cols-2 gap-4">
        <div><label class="block text-xs font-medium text-gray-700 mb-1.5">Pegawai *</label>
          <select name="pegawai_id" required class="w-full px-3 py-2.5 rounded-xl border border-gray-200 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
            <option value="">-- Pilih Pegawai --</option>
            @foreach($pegawaiList as $p)<option value="{{ $p->id }}" {{ old('pegawai_id')==$p->id?'selected':'' }}>{{ $p->nama }}</option>@endforeach
          </select></div>
        <div><label class="block text-xs font-medium text-gray-700 mb-1.5">Jenis *</label>
          <select name="jenis" required id="jenisSelect" class="w-full px-3 py-2.5 rounded-xl border border-gray-200 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
            @foreach(['library_class'=>'Library Class','narasumber'=>'Narasumber','akreditasi'=>'Pendampingan Akreditasi','konsultasi'=>'Konsultasi','surat_tugas'=>'Surat Tugas'] as $val=>$label)
            <option value="{{ $val }}" {{ old('jenis')===$val?'selected':'' }}>{{ $label }}</option>
            @endforeach
          </select></div>
        <div class="col-span-2"><label class="block text-xs font-medium text-gray-700 mb-1.5">Judul / Nama Kegiatan *</label>
          <input type="text" name="judul" value="{{ old('judul') }}" required class="w-full px-3 py-2.5 rounded-xl border border-gray-200 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500"></div>
        <div><label class="block text-xs font-medium text-gray-700 mb-1.5">Tanggal Pelaksanaan *</label>
          <input type="date" name="tanggal_pelaksanaan" value="{{ old('tanggal_pelaksanaan') }}" required class="w-full px-3 py-2.5 rounded-xl border border-gray-200 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500"></div>
        <div><label class="block text-xs font-medium text-gray-700 mb-1.5">Nama Institusi / Fakultas</label>
          <input type="text" name="nama_institusi" value="{{ old('nama_institusi') }}" class="w-full px-3 py-2.5 rounded-xl border border-gray-200 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500"></div>
        <div id="fieldPengguna"><label class="block text-xs font-medium text-gray-700 mb-1.5">Nama Pengguna</label>
          <input type="text" name="nama_pengguna" value="{{ old('nama_pengguna') }}" class="w-full px-3 py-2.5 rounded-xl border border-gray-200 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500"></div>
        <div id="fieldNimNip"><label class="block text-xs font-medium text-gray-700 mb-1.5">NIM/NIP Pengguna</label>
          <input type="text" name="nim_nip" value="{{ old('nim_nip') }}" class="w-full px-3 py-2.5 rounded-xl border border-gray-200 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500"></div>
        <div id="fieldKategori"><label class="block text-xs font-medium text-gray-700 mb-1.5">Kategori Konsultasi</label>
          <input type="text" name="kategori_konsultasi" value="{{ old('kategori_konsultasi') }}" placeholder="Skripsi, Tesis, Penelitian..." class="w-full px-3 py-2.5 rounded-xl border border-gray-200 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500"></div>
        <div class="col-span-2"><label class="block text-xs font-medium text-gray-700 mb-1.5">Keterangan</label>
          <textarea name="keterangan" rows="2" class="w-full px-3 py-2.5 rounded-xl border border-gray-200 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 resize-none">{{ old('keterangan') }}</textarea></div>
        <div><label class="block text-xs font-medium text-gray-700 mb-1.5">Upload Surat/Dokumen</label>
          <input type="file" name="surat" class="w-full text-sm text-gray-500 file:mr-3 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:text-xs file:bg-blue-50 file:text-blue-700"></div>
      </div>
      <div class="flex gap-3 justify-end pt-2">
        <a href="{{ route('admin.penugasan.index') }}" class="text-sm px-5 py-2.5 rounded-xl border border-gray-200 text-gray-700 hover:bg-gray-50">Batal</a>
        <button type="submit" class="text-sm px-6 py-2.5 bg-blue-700 text-white rounded-xl hover:bg-blue-800 font-medium">Simpan</button>
      </div>
    </form>
  </div>
</div>
@endsection

@push('scripts')
<script>
const konsultasiFields = ['fieldPengguna','fieldNimNip','fieldKategori'];
function toggleFields(val) {
  konsultasiFields.forEach(id => {
    document.getElementById(id).style.display = val === 'konsultasi' ? '' : 'none';
  });
}
const sel = document.getElementById('jenisSelect');
toggleFields(sel.value);
sel.addEventListener('change', e => toggleFields(e.target.value));
</script>
@endpush
