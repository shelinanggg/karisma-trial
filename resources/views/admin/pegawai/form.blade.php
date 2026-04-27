@php $p = $pegawai ?? null; @endphp
<div class="bg-white rounded-2xl border border-gray-200 p-6 space-y-4">
  <h3 class="text-sm font-bold text-gray-900 border-b border-gray-100 pb-3">Data Pribadi</h3>
  <div class="grid grid-cols-2 gap-4">
    <div><label class="block text-xs font-medium text-gray-700 mb-1.5">NIP *</label>
      <input type="text" name="nip" value="{{ old('nip', $p?->nip) }}" required class="w-full px-3 py-2.5 rounded-xl border border-gray-200 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500"></div>
    <div><label class="block text-xs font-medium text-gray-700 mb-1.5">NIK</label>
      <input type="text" name="nik" value="{{ old('nik', $p?->nik) }}" class="w-full px-3 py-2.5 rounded-xl border border-gray-200 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500"></div>
    <div class="col-span-2"><label class="block text-xs font-medium text-gray-700 mb-1.5">Nama Lengkap *</label>
      <input type="text" name="nama" value="{{ old('nama', $p?->nama) }}" required class="w-full px-3 py-2.5 rounded-xl border border-gray-200 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500"></div>
    <div><label class="block text-xs font-medium text-gray-700 mb-1.5">Tempat Lahir</label>
      <input type="text" name="tempat_lahir" value="{{ old('tempat_lahir', $p?->tempat_lahir) }}" class="w-full px-3 py-2.5 rounded-xl border border-gray-200 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500"></div>
    <div><label class="block text-xs font-medium text-gray-700 mb-1.5">Tanggal Lahir</label>
      <input type="date" name="tanggal_lahir" value="{{ old('tanggal_lahir', $p?->tanggal_lahir?->format('Y-m-d')) }}" class="w-full px-3 py-2.5 rounded-xl border border-gray-200 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500"></div>
    <div><label class="block text-xs font-medium text-gray-700 mb-1.5">Jenis Kelamin *</label>
      <select name="jenis_kelamin" required class="w-full px-3 py-2.5 rounded-xl border border-gray-200 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
        <option value="L" {{ old('jenis_kelamin',$p?->jenis_kelamin)=='L'?'selected':'' }}>Laki-laki</option>
        <option value="P" {{ old('jenis_kelamin',$p?->jenis_kelamin)=='P'?'selected':'' }}>Perempuan</option></select></div>
    <div><label class="block text-xs font-medium text-gray-700 mb-1.5">Email</label>
      <input type="email" name="email" value="{{ old('email', $p?->email) }}" class="w-full px-3 py-2.5 rounded-xl border border-gray-200 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500"></div>
    <div><label class="block text-xs font-medium text-gray-700 mb-1.5">No. HP</label>
      <input type="text" name="no_hp" value="{{ old('no_hp', $p?->no_hp) }}" class="w-full px-3 py-2.5 rounded-xl border border-gray-200 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500"></div>
    <div><label class="block text-xs font-medium text-gray-700 mb-1.5">Foto</label>
      <input type="file" name="foto" accept="image/*" class="w-full text-sm text-gray-500 file:mr-3 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:text-xs file:bg-blue-50 file:text-blue-700"></div>
  </div>
</div>
<div class="bg-white rounded-2xl border border-gray-200 p-6 space-y-4">
  <h3 class="text-sm font-bold text-gray-900 border-b border-gray-100 pb-3">Data Kepegawaian</h3>
  <div class="grid grid-cols-2 gap-4">
    <div><label class="block text-xs font-medium text-gray-700 mb-1.5">Fungsional *</label>
      <select name="fungsional" required class="w-full px-3 py-2.5 rounded-xl border border-gray-200 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
        @foreach(['Pustakawan','Arsiparis','Fungsional Umum'] as $f)
        <option value="{{ $f }}" {{ old('fungsional',$p?->fungsional)===$f?'selected':'' }}>{{ $f }}</option>
        @endforeach</select></div>
    <div><label class="block text-xs font-medium text-gray-700 mb-1.5">Status Kepegawaian *</label>
      <select name="status_kepegawaian" required class="w-full px-3 py-2.5 rounded-xl border border-gray-200 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
        @foreach(['PNS','CPNS','PTT','CPT'] as $s)
        <option value="{{ $s }}" {{ old('status_kepegawaian',$p?->status_kepegawaian)===$s?'selected':'' }}>{{ $s }}</option>
        @endforeach</select></div>
    <div><label class="block text-xs font-medium text-gray-700 mb-1.5">Jabatan Pustakawan</label>
      <input type="text" name="jabatan_pustakawan" value="{{ old('jabatan_pustakawan',$p?->jabatan_pustakawan) }}" class="w-full px-3 py-2.5 rounded-xl border border-gray-200 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500"></div>
    <div><label class="block text-xs font-medium text-gray-700 mb-1.5">TMT Jabatan</label>
      <input type="date" name="tmt_jabatan_pustakawan" value="{{ old('tmt_jabatan_pustakawan',$p?->tmt_jabatan_pustakawan?->format('Y-m-d')) }}" class="w-full px-3 py-2.5 rounded-xl border border-gray-200 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500"></div>
    <div><label class="block text-xs font-medium text-gray-700 mb-1.5">Pangkat</label>
      <input type="text" name="pangkat" value="{{ old('pangkat',$p?->pangkat) }}" class="w-full px-3 py-2.5 rounded-xl border border-gray-200 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500"></div>
    <div><label class="block text-xs font-medium text-gray-700 mb-1.5">Golongan</label>
      <input type="text" name="golongan" value="{{ old('golongan',$p?->golongan) }}" placeholder="III/b" class="w-full px-3 py-2.5 rounded-xl border border-gray-200 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500"></div>
    <div><label class="block text-xs font-medium text-gray-700 mb-1.5">TMT Pangkat</label>
      <input type="date" name="tmt_pangkat" value="{{ old('tmt_pangkat',$p?->tmt_pangkat?->format('Y-m-d')) }}" class="w-full px-3 py-2.5 rounded-xl border border-gray-200 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500"></div>
    <div><label class="block text-xs font-medium text-gray-700 mb-1.5">Unit Kerja *</label>
      <input type="text" name="unit_kerja" value="{{ old('unit_kerja',$p?->unit_kerja) }}" required class="w-full px-3 py-2.5 rounded-xl border border-gray-200 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500"></div>
    <div><label class="block text-xs font-medium text-gray-700 mb-1.5">TMT Kerja</label>
      <input type="date" name="tmt_kerja" value="{{ old('tmt_kerja',$p?->tmt_kerja?->format('Y-m-d')) }}" class="w-full px-3 py-2.5 rounded-xl border border-gray-200 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500"></div>
    <div><label class="block text-xs font-medium text-gray-700 mb-1.5">Batas Usia Pensiun</label>
      <input type="date" name="batas_usia_pensiun" value="{{ old('batas_usia_pensiun',$p?->batas_usia_pensiun?->format('Y-m-d')) }}" class="w-full px-3 py-2.5 rounded-xl border border-gray-200 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500"></div>
    <div><label class="block text-xs font-medium text-gray-700 mb-1.5">Pendidikan Terakhir</label>
      <select name="pendidikan_terakhir" class="w-full px-3 py-2.5 rounded-xl border border-gray-200 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
        <option value="">- Pilih -</option>
        @foreach(['SMA','D3','S1','S2','S3'] as $edu)
        <option value="{{ $edu }}" {{ old('pendidikan_terakhir',$p?->pendidikan_terakhir)===$edu?'selected':'' }}>{{ $edu }}</option>
        @endforeach</select></div>
    <div><label class="block text-xs font-medium text-gray-700 mb-1.5">Tanggal KGB</label>
      <input type="date" name="tanggal_kgb" value="{{ old('tanggal_kgb',$p?->tanggal_kgb?->format('Y-m-d')) }}" class="w-full px-3 py-2.5 rounded-xl border border-gray-200 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500"></div>
    <div><label class="block text-xs font-medium text-gray-700 mb-1.5">AK Kumulatif</label>
      <input type="number" step="0.01" name="angka_kredit_kumulatif" value="{{ old('angka_kredit_kumulatif',$p?->angka_kredit_kumulatif) }}" class="w-full px-3 py-2.5 rounded-xl border border-gray-200 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500"></div>
    <div><label class="block text-xs font-medium text-gray-700 mb-1.5">AK Dipersyaratkan</label>
      <input type="number" step="0.01" name="angka_kredit_dipersyaratkan" value="{{ old('angka_kredit_dipersyaratkan',$p?->angka_kredit_dipersyaratkan) }}" class="w-full px-3 py-2.5 rounded-xl border border-gray-200 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500"></div>
    <div><label class="block text-xs font-medium text-gray-700 mb-1.5">Cluster Sertifikasi</label>
      <input type="text" name="cluster_sertifikasi" value="{{ old('cluster_sertifikasi',$p?->cluster_sertifikasi) }}" class="w-full px-3 py-2.5 rounded-xl border border-gray-200 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500"></div>
  </div>
</div>
