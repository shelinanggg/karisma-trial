@extends('layouts.app')
@section('title','Detail SKP')
@section('page-title','Detail SKP')

@section('content')
<div class="max-w-3xl space-y-5">

  {{-- Header --}}
  <div class="bg-white rounded-2xl border border-gray-200 p-6">
    <div class="flex items-start justify-between gap-4">
      <div class="flex-1 min-w-0">
        <div class="flex items-center gap-2 mb-2 flex-wrap">
          @if($skp->butirKegiatan?->kode)
            <span class="font-mono text-xs px-2 py-0.5 rounded-md bg-gray-100 text-gray-600">{{ $skp->butirKegiatan->kode }}</span>
          @endif
          <span class="text-xs px-2.5 py-0.5 rounded-full bg-blue-50 text-blue-700">{{ $skp->butirKegiatan?->fungsional ?? 'Umum' }}</span>
        </div>
        <h2 class="text-base font-bold text-gray-900 leading-snug">{{ $skp->nama_butir }}</h2>
        <p class="text-sm text-gray-500 mt-1">Satuan: <strong>{{ $skp->satuan }}</strong> · Tahun <strong>{{ $skp->tahun }}</strong></p>
      </div>
      @php
        $sm=['draft'=>['bg-gray-100 text-gray-700','Draft'],'menunggu'=>['bg-amber-100 text-amber-700','Menunggu'],'disetujui'=>['bg-green-100 text-green-700','Disetujui'],'ditolak'=>['bg-red-100 text-red-700','Ditolak']];
        [$sc,$sl]=$sm[$skp->status]??['bg-gray-100 text-gray-700',$skp->status];
      @endphp
      <span class="text-xs px-3 py-1.5 rounded-full font-semibold {{ $sc }} shrink-0">{{ $sl }}</span>
    </div>

    @if($skp->uraian_kegiatan)
    <div class="mt-4 p-3 bg-gray-50 rounded-xl border border-gray-100">
      <p class="text-xs font-semibold text-gray-500 mb-1">Uraian Kegiatan</p>
      <p class="text-sm text-gray-800 leading-relaxed">{{ $skp->uraian_kegiatan }}</p>
    </div>
    @endif

    @if($skp->keterangan)
    <div class="mt-3 p-3 bg-gray-50 rounded-xl border border-gray-100">
      <p class="text-xs font-semibold text-gray-500 mb-1">Keterangan</p>
      <p class="text-sm text-gray-600">{{ $skp->keterangan }}</p>
    </div>
    @endif

    @if($skp->butirKegiatan?->keterangan_admin)
    <div class="mt-3 p-3 bg-blue-50 rounded-xl border border-blue-100">
      <p class="text-xs font-semibold text-blue-700 mb-1">Panduan Admin</p>
      <p class="text-xs text-blue-600 leading-relaxed">{{ $skp->butirKegiatan->keterangan_admin }}</p>
    </div>
    @endif

    {{-- Progress --}}
    @php $pct=$skp->persentase; @endphp
    <div class="mt-5 space-y-2">
      <div class="flex justify-between text-sm">
        <span class="text-gray-600">Realisasi: <strong>{{ number_format($skp->realisasi) }}</strong> / {{ number_format($skp->target) }} {{ $skp->satuan }}</span>
        <span class="font-bold {{ $pct>=80?'text-green-600':($pct>=60?'text-blue-600':'text-amber-600') }}">{{ $pct }}%</span>
      </div>
      <div class="h-2.5 bg-gray-100 rounded-full overflow-hidden">
        <div class="h-full {{ $pct>=80?'bg-green-500':($pct>=60?'bg-blue-500':'bg-amber-500') }} rounded-full" style="width:{{ min(100,$pct) }}%"></div>
      </div>
    </div>

    @if($skp->catatan_pimpinan)
    <div class="mt-4 p-3 bg-{{ $skp->status==='ditolak'?'red':'amber' }}-50 rounded-xl border border-{{ $skp->status==='ditolak'?'red':'amber' }}-100">
      <p class="text-xs font-semibold text-{{ $skp->status==='ditolak'?'red':'amber' }}-700">Catatan Pimpinan:</p>
      <p class="text-sm text-{{ $skp->status==='ditolak'?'red':'amber' }}-800 mt-0.5">{{ $skp->catatan_pimpinan }}</p>
    </div>
    @endif
  </div>

  {{-- Input Realisasi --}}
  @if($skp->status !== 'disetujui')
  <div class="bg-white rounded-2xl border border-gray-200 p-6">
    <h3 class="text-sm font-bold text-gray-900 mb-4">Input Realisasi Kinerja</h3>
    <form method="POST" action="{{ route('pegawai.skp.realisasi', $skp) }}" class="space-y-4">
      @csrf
      <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
        <div>
          <label class="block text-xs text-gray-500 mb-1.5">Jumlah Realisasi ({{ $skp->satuan }}) <span class="text-red-500">*</span></label>
          <input type="number" name="realisasi" value="{{ $skp->realisasi }}" min="0" step="0.01"
                 class="w-full px-4 py-2.5 rounded-xl border border-gray-200 focus:outline-none focus:ring-2 focus:ring-blue-500 text-sm">
        </div>
        <div>
          <label class="block text-xs text-gray-500 mb-1.5">Keterangan</label>
          <input type="text" name="keterangan" value="{{ $skp->keterangan }}" placeholder="Catatan pencapaian..."
                 class="w-full px-4 py-2.5 rounded-xl border border-gray-200 focus:outline-none focus:ring-2 focus:ring-blue-500 text-sm">
        </div>
      </div>
      <div class="flex justify-end">
        <button type="submit" class="px-5 py-2.5 bg-blue-700 text-white text-sm rounded-xl hover:bg-blue-800 font-medium">
          Simpan Realisasi & Ajukan ke Pimpinan
        </button>
      </div>
    </form>
  </div>
  @endif

  {{-- Upload Bukti --}}
  <div class="bg-white rounded-2xl border border-gray-200 p-6">
    <div class="flex items-center justify-between mb-4">
      <h3 class="text-sm font-bold text-gray-900">Bukti Kegiatan <span class="font-normal text-gray-400">({{ $skp->bukti->count() }} file)</span></h3>
    </div>

    @if($skp->status !== 'disetujui')
    <form method="POST" action="{{ route('pegawai.skp.bukti', $skp) }}" enctype="multipart/form-data"
          class="mb-5 p-4 bg-gray-50 rounded-xl border-2 border-dashed border-gray-200">
      @csrf
      <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
        <div>
          <label class="block text-xs text-gray-600 mb-1.5">File Bukti <span class="text-red-500">*</span></label>
          <input type="file" name="file" required
                 accept=".pdf,.doc,.docx,.xls,.xlsx,.jpg,.jpeg,.png,.zip"
                 class="w-full text-sm text-gray-600 file:mr-3 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:text-xs file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100">
          <p class="text-xs text-gray-400 mt-1">PDF, Word, Excel, Gambar, ZIP · Maks 10MB</p>
        </div>
        <div>
          <label class="block text-xs text-gray-600 mb-1.5">Keterangan</label>
          <input type="text" name="keterangan" placeholder="Contoh: Laporan bulanan Maret 2025"
                 class="w-full px-3 py-2 text-sm rounded-lg border border-gray-200 focus:outline-none focus:ring-2 focus:ring-blue-500">
        </div>
      </div>
      <button type="submit" class="mt-3 text-xs px-4 py-2 bg-blue-700 text-white rounded-lg hover:bg-blue-800 font-medium">
        Upload Bukti
      </button>
    </form>
    @endif

    @if($skp->bukti->isEmpty())
      <p class="text-sm text-gray-400 py-4 text-center">Belum ada bukti yang diunggah</p>
    @else
    <div class="space-y-2">
      @foreach($skp->bukti as $bukti)
      @php
        $ext=$bukti->nama_file ? strtolower(pathinfo($bukti->nama_file,PATHINFO_EXTENSION)) : '';
        $ec=match($ext){'pdf'=>'bg-red-50 text-red-600','doc','docx'=>'bg-blue-50 text-blue-600','xls','xlsx'=>'bg-green-50 text-green-600','jpg','jpeg','png'=>'bg-purple-50 text-purple-600','zip'=>'bg-amber-50 text-amber-600',default=>'bg-gray-100 text-gray-600'};
        $el=strtoupper($ext)?:'-';
      @endphp
      <div class="flex items-center gap-3 p-3 bg-gray-50 rounded-xl border border-gray-100">
        <div class="w-9 h-9 rounded-lg {{ $ec }} flex items-center justify-center font-bold text-xs shrink-0">{{ $el }}</div>
        <div class="flex-1 min-w-0">
          <p class="text-sm font-semibold text-gray-900 truncate">{{ $bukti->nama_file }}</p>
          <div class="flex items-center gap-2 mt-0.5">
            @if($bukti->keterangan)<span class="text-xs text-gray-500">{{ $bukti->keterangan }}</span>@endif
            @if($bukti->ukuran)<span class="text-xs text-gray-400">{{ number_format($bukti->ukuran/1024,1) }} KB</span>@endif
          </div>
        </div>
        <div class="flex items-center gap-2 shrink-0">
          <a href="{{ asset('storage/'.$bukti->path_file) }}" target="_blank"
             class="text-xs px-2.5 py-1.5 rounded-lg bg-blue-50 text-blue-700 hover:bg-blue-100">Lihat</a>
          @if($skp->status !== 'disetujui')
          <form method="POST" action="{{ route('pegawai.skp.bukti.delete', [$skp, $bukti]) }}" data-confirm="Hapus bukti ini?">
            @csrf @method('DELETE')
            <button class="text-xs px-2.5 py-1.5 rounded-lg bg-red-50 text-red-600 hover:bg-red-100">Hapus</button>
          </form>
          @endif
        </div>
      </div>
      @endforeach
    </div>
    @endif
  </div>

  <div class="flex gap-3">
    <a href="{{ route('pegawai.skp.index') }}" class="text-sm px-4 py-2.5 rounded-xl border border-gray-200 text-gray-700 hover:bg-gray-50">← Kembali</a>
    @if($skp->status !== 'disetujui')
    <a href="{{ route('pegawai.skp.edit', $skp) }}" class="text-sm px-4 py-2.5 rounded-xl bg-blue-700 text-white hover:bg-blue-800">Edit Target</a>
    @endif
  </div>

</div>
@endsection
