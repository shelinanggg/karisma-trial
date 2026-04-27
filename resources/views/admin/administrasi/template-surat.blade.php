@extends('layouts.app')
@section('title','Template Surat')
@section('page-title','Template Surat')
@section('page-subtitle','Upload dan kelola template surat resmi perpustakaan')

@section('content')
<div class="space-y-5">

  {{-- Upload Form --}}
  <div class="bg-white rounded-2xl border border-gray-200 p-6">
    <h3 class="text-sm font-bold text-gray-900 mb-4">Upload Template Baru</h3>
    <form method="POST" action="{{ route('admin.administrasi.template-surat.store') }}"
          enctype="multipart/form-data" class="space-y-4">
      @csrf
      <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
        <div>
          <label class="block text-xs font-medium text-gray-700 mb-1.5">Nama Template <span class="text-red-500">*</span></label>
          <input type="text" name="nama" value="{{ old('nama') }}" required
                 placeholder="Contoh: Template KGB 2025"
                 class="w-full px-3 py-2.5 rounded-xl border border-gray-200 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
        </div>
        <div>
          <label class="block text-xs font-medium text-gray-700 mb-1.5">Jenis Surat <span class="text-red-500">*</span></label>
          <select name="jenis" required
                  class="w-full px-3 py-2.5 rounded-xl border border-gray-200 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
            <option value="">— Pilih Jenis —</option>
            <option value="kgb" {{ old('jenis')==='kgb'?'selected':'' }}>Kenaikan Gaji Berkala (KGB)</option>
            <option value="kenaikan_pangkat" {{ old('jenis')==='kenaikan_pangkat'?'selected':'' }}>Kenaikan Pangkat/Golongan</option>
            <option value="surat_tugas" {{ old('jenis')==='surat_tugas'?'selected':'' }}>Surat Tugas</option>
            <option value="sk_jabatan" {{ old('jenis')==='sk_jabatan'?'selected':'' }}>SK Jabatan Fungsional</option>
            <option value="lainnya" {{ old('jenis')==='lainnya'?'selected':'' }}>Lainnya</option>
          </select>
        </div>
        <div>
          <label class="block text-xs font-medium text-gray-700 mb-1.5">File Template <span class="text-red-500">*</span></label>
          <input type="file" name="file" required accept=".pdf,.doc,.docx"
                 class="w-full text-sm text-gray-500 file:mr-3 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:text-xs file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100">
          <p class="text-xs text-gray-400 mt-1">Format: PDF, DOC, DOCX · Maks: 10 MB</p>
        </div>
        <div>
          <label class="block text-xs font-medium text-gray-700 mb-1.5">Keterangan</label>
          <input type="text" name="keterangan" value="{{ old('keterangan') }}"
                 placeholder="Deskripsi singkat template ini..."
                 class="w-full px-3 py-2.5 rounded-xl border border-gray-200 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
        </div>
      </div>
      <div class="flex justify-end pt-2">
        <button type="submit"
                class="text-sm px-6 py-2.5 bg-blue-700 text-white rounded-xl hover:bg-blue-800 font-medium transition-colors">
          Upload Template
        </button>
      </div>
    </form>
  </div>

  {{-- Template List --}}
  <div class="bg-white rounded-2xl border border-gray-200 overflow-hidden">
    <div class="px-6 py-4 border-b border-gray-100 flex items-center justify-between">
      <h3 class="text-sm font-bold text-gray-900">Daftar Template ({{ $templates->count() }})</h3>
    </div>

    @if($templates->isEmpty())
      <div class="py-12 text-center">
        <svg class="w-10 h-10 text-gray-200 mx-auto mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
        </svg>
        <p class="text-sm text-gray-400">Belum ada template yang diunggah</p>
      </div>
    @else
    @php
      $jenisLabel = [
        'kgb'             => ['bg-green-50 text-green-700','KGB'],
        'kenaikan_pangkat'=> ['bg-purple-50 text-purple-700','Kenaikan Pangkat'],
        'surat_tugas'     => ['bg-blue-50 text-blue-700','Surat Tugas'],
        'sk_jabatan'      => ['bg-amber-50 text-amber-700','SK Jabatan'],
        'lainnya'         => ['bg-gray-100 text-gray-700','Lainnya'],
      ];
    @endphp
    <div class="divide-y divide-gray-50">
      @foreach($templates as $t)
      @php
        $ext = strtolower(pathinfo($t->nama_file, PATHINFO_EXTENSION));
        $extColor = match($ext) {
          'pdf'  => 'bg-red-50 text-red-600',
          'doc','docx' => 'bg-blue-50 text-blue-600',
          default => 'bg-gray-100 text-gray-600',
        };
        [$jc,$jl] = $jenisLabel[$t->jenis] ?? ['bg-gray-100 text-gray-700','—'];
      @endphp
      <div class="px-6 py-4 flex items-center gap-4">
        {{-- Ext badge --}}
        <div class="w-10 h-10 rounded-xl {{ $extColor }} flex items-center justify-center font-bold text-xs shrink-0">
          {{ strtoupper($ext) }}
        </div>
        {{-- Info --}}
        <div class="flex-1 min-w-0">
          <div class="flex items-center gap-2 flex-wrap">
            <p class="text-sm font-semibold text-gray-900">{{ $t->nama }}</p>
            <span class="text-xs px-2 py-0.5 rounded-full {{ $jc }}">{{ $jl }}</span>
          </div>
          <div class="flex items-center gap-3 mt-0.5 flex-wrap">
            <p class="text-xs text-gray-500 truncate">{{ $t->nama_file }}</p>
            @if($t->ukuran)
              <span class="text-xs text-gray-400">{{ number_format($t->ukuran / 1024, 1) }} KB</span>
            @endif
            <span class="text-xs text-gray-400">{{ $t->created_at->format('d M Y') }}</span>
          </div>
          @if($t->keterangan)
            <p class="text-xs text-gray-400 mt-0.5">{{ $t->keterangan }}</p>
          @endif
        </div>
        {{-- Actions --}}
        <div class="flex items-center gap-2 shrink-0">
          <a href="{{ route('admin.administrasi.template-surat.download', $t->id) }}"
             class="flex items-center gap-1.5 text-xs px-3 py-1.5 rounded-lg bg-blue-50 text-blue-700 hover:bg-blue-100 font-medium transition-colors">
            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3M3 17V7a2 2 0 012-2h6l2 2h6a2 2 0 012 2v8a2 2 0 01-2 2H5a2 2 0 01-2-2z"/>
            </svg>
            Download
          </a>
          <form method="POST" action="{{ route('admin.administrasi.template-surat.destroy', $t->id) }}"
                data-confirm="Hapus template {{ $t->nama }}?">
            @csrf @method('DELETE')
            <button type="submit"
                    class="text-xs px-3 py-1.5 rounded-lg bg-red-50 text-red-600 hover:bg-red-100 transition-colors">
              Hapus
            </button>
          </form>
        </div>
      </div>
      @endforeach
    </div>
    @endif
  </div>

</div>
@endsection
