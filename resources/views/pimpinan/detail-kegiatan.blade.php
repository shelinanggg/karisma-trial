@extends('layouts.app')
@section('title', 'Detail Kegiatan SKP')
@section('page-title', 'Detail Kegiatan SKP')
@section('page-subtitle', $skp->pegawai->nama . ' · ' . $skp->tahun)

@section('content')
<div class="max-w-3xl space-y-5">

  <a href="{{ route('pimpinan.kegiatan') }}" class="inline-flex items-center gap-1.5 text-sm text-gray-500 hover:text-gray-700">
    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
    Kembali ke Kegiatan
  </a>

  {{-- Header --}}
  <div class="bg-white rounded-2xl border border-gray-200 p-6">
    <div class="flex items-start justify-between gap-4">
      <div class="flex-1 min-w-0">
        {{-- Badge kode + fungsional --}}
        <div class="flex items-center gap-2 mb-2 flex-wrap">
          @if($skp->butirKegiatan?->kode)
            <span class="font-mono text-xs px-2 py-0.5 rounded-md bg-gray-100 text-gray-600">{{ $skp->butirKegiatan->kode }}</span>
          @endif
          <span class="text-xs px-2.5 py-0.5 rounded-full bg-blue-50 text-blue-700 font-medium">{{ $skp->butirKegiatan?->fungsional ?? 'Umum' }}</span>
        </div>
        <h2 class="text-base font-bold text-gray-900 leading-snug">{{ $skp->nama_butir }}</h2>
        <p class="text-sm text-gray-500 mt-1">
          Satuan: <strong>{{ $skp->satuan }}</strong> &nbsp;·&nbsp;
          Tahun: <strong>{{ $skp->tahun }}</strong> &nbsp;·&nbsp;
          Pegawai: <strong>{{ $skp->pegawai->nama }}</strong>
        </p>
      </div>
      @php
        $statusMap = [
          'draft'     => ['bg-gray-100 text-gray-700','Draft'],
          'menunggu'  => ['bg-amber-100 text-amber-700','Menunggu Persetujuan'],
          'disetujui' => ['bg-green-100 text-green-700','Disetujui'],
          'ditolak'   => ['bg-red-100 text-red-700','Ditolak'],
        ];
        [$sc,$sl] = $statusMap[$skp->status] ?? ['bg-gray-100 text-gray-700', $skp->status];
      @endphp
      <span class="text-xs px-3 py-1.5 rounded-full font-semibold {{ $sc }} shrink-0">{{ $sl }}</span>
    </div>

    {{-- Progress --}}
    @php $pct = $skp->persentase; @endphp
    <div class="mt-5 space-y-2">
      <div class="flex justify-between text-sm">
        <span class="text-gray-600">
          Realisasi: <strong>{{ number_format($skp->realisasi) }}</strong>
          / {{ number_format($skp->target) }} {{ $skp->satuan }}
        </span>
        <span class="font-bold {{ $pct>=80?'text-green-600':($pct>=60?'text-blue-600':'text-amber-600') }}">{{ $pct }}%</span>
      </div>
      <div class="h-2.5 bg-gray-100 rounded-full overflow-hidden">
        <div class="h-full {{ $pct>=80?'bg-green-500':($pct>=60?'bg-blue-500':'bg-amber-500') }} rounded-full transition-all"
             style="width:{{ min(100,$pct) }}%"></div>
      </div>
    </div>
  </div>

  {{-- Uraian & Keterangan --}}
  <div class="bg-white rounded-2xl border border-gray-200 p-6 space-y-4">
    <h3 class="text-sm font-bold text-gray-900">Detail Kegiatan</h3>

    @if($skp->uraian_kegiatan)
    <div class="p-4 bg-gray-50 rounded-xl border border-gray-100">
      <p class="text-xs font-semibold text-gray-500 mb-1.5">Uraian Kegiatan</p>
      <p class="text-sm text-gray-800 leading-relaxed">{{ $skp->uraian_kegiatan }}</p>
    </div>
    @endif

    @if($skp->keterangan)
    <div class="p-4 bg-gray-50 rounded-xl border border-gray-100">
      <p class="text-xs font-semibold text-gray-500 mb-1.5">Keterangan Pegawai</p>
      <p class="text-sm text-gray-700">{{ $skp->keterangan }}</p>
    </div>
    @endif

    @if($skp->butirKegiatan?->keterangan_admin)
    <div class="p-4 bg-blue-50 rounded-xl border border-blue-100">
      <p class="text-xs font-semibold text-blue-700 mb-1.5">Panduan Admin</p>
      <p class="text-xs text-blue-600 leading-relaxed">{{ $skp->butirKegiatan->keterangan_admin }}</p>
    </div>
    @endif

    {{-- Catatan pimpinan sebelumnya --}}
    @if($skp->catatan_pimpinan)
    <div class="p-4 bg-{{ $skp->status==='ditolak'?'red':'amber' }}-50 rounded-xl border border-{{ $skp->status==='ditolak'?'red':'amber' }}-100">
      <p class="text-xs font-semibold text-{{ $skp->status==='ditolak'?'red':'amber' }}-700 mb-1">
        Catatan Pimpinan {{ $skp->approvedBy ? '— ' . $skp->approvedBy->name : '' }}
      </p>
      <p class="text-sm text-{{ $skp->status==='ditolak'?'red':'amber' }}-800">{{ $skp->catatan_pimpinan }}</p>
    </div>
    @endif
  </div>

  {{-- Bukti Dokumen --}}
  <div class="bg-white rounded-2xl border border-gray-200 p-6">
    <h3 class="text-sm font-bold text-gray-900 mb-4">
      Bukti Dokumen
      <span class="font-normal text-gray-400 ml-1">({{ $skp->bukti->count() }} file)</span>
    </h3>

    @if($skp->bukti->isEmpty())
      <div class="py-8 text-center">
        <svg class="w-10 h-10 text-gray-200 mx-auto mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
        </svg>
        <p class="text-sm text-gray-400">Belum ada bukti dokumen yang diunggah</p>
      </div>
    @else
      <div class="space-y-2">
        @foreach($skp->bukti as $bukti)
        @php
          $ext    = strtolower(pathinfo($bukti->nama_file, PATHINFO_EXTENSION));
          $icon   = match($ext) {
            'pdf'             => ['bg-red-50 text-red-600', 'PDF'],
            'doc','docx'      => ['bg-blue-50 text-blue-600', 'DOC'],
            'xls','xlsx'      => ['bg-green-50 text-green-600', 'XLS'],
            'jpg','jpeg','png'=> ['bg-purple-50 text-purple-600', 'IMG'],
            'zip'             => ['bg-amber-50 text-amber-600', 'ZIP'],
            default           => ['bg-gray-100 text-gray-600', strtoupper($ext)],
          };
          $size   = $bukti->ukuran ? number_format($bukti->ukuran / 1024, 1) . ' KB' : '';
        @endphp
        <div class="flex items-center gap-4 p-3 bg-gray-50 rounded-xl border border-gray-100 hover:bg-gray-100 transition-colors">
          {{-- File type badge --}}
          <div class="w-10 h-10 rounded-lg {{ $icon[0] }} flex items-center justify-center shrink-0 font-bold text-xs">
            {{ $icon[1] }}
          </div>
          {{-- Info --}}
          <div class="flex-1 min-w-0">
            <p class="text-sm font-semibold text-gray-900 truncate">{{ $bukti->nama_file }}</p>
            <div class="flex items-center gap-2 mt-0.5">
              @if($bukti->keterangan)
                <p class="text-xs text-gray-500">{{ $bukti->keterangan }}</p>
              @endif
              @if($size)
                <span class="text-xs text-gray-400">{{ $size }}</span>
              @endif
              <span class="text-xs text-gray-400">{{ $bukti->created_at->format('d M Y') }}</span>
            </div>
          </div>
          {{-- Download --}}
          <a href="{{ asset('storage/' . $bukti->path_file) }}" target="_blank"
             class="flex items-center gap-1.5 text-xs px-3 py-1.5 rounded-lg bg-blue-50 text-blue-700 hover:bg-blue-100 transition-colors shrink-0 font-medium">
            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3M3 17V7a2 2 0 012-2h6l2 2h6a2 2 0 012 2v8a2 2 0 01-2 2H5a2 2 0 01-2-2z"/>
            </svg>
            Unduh
          </a>
        </div>
        @endforeach
      </div>
    @endif
  </div>

  {{-- Aksi Setujui / Tolak --}}
  @if($skp->status === 'menunggu')
  <div class="bg-white rounded-2xl border border-gray-200 p-6">
    <h3 class="text-sm font-bold text-gray-900 mb-4">Tindakan Pimpinan</h3>
    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">

      {{-- Setujui --}}
      <form method="POST" action="{{ route('pimpinan.skp.approve', $skp) }}" class="space-y-3">
        @csrf
        <div>
          <label class="block text-xs text-gray-600 mb-1.5">Catatan persetujuan (opsional)</label>
          <textarea name="catatan" rows="2" placeholder="Misal: Capaian sangat baik..."
                    class="w-full px-3 py-2 text-sm rounded-xl border border-gray-200 focus:outline-none focus:ring-2 focus:ring-green-400 resize-none"></textarea>
        </div>
        <button type="submit"
                class="w-full py-2.5 bg-green-600 text-white text-sm rounded-xl hover:bg-green-700 font-semibold transition-colors flex items-center justify-center gap-2">
          <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
          Setujui SKP Ini
        </button>
      </form>

      {{-- Tolak --}}
      <form method="POST" action="{{ route('pimpinan.skp.reject', $skp) }}" class="space-y-3">
        @csrf
        <div>
          <label class="block text-xs text-gray-600 mb-1.5">Alasan penolakan <span class="text-red-500">*</span></label>
          <textarea name="catatan" rows="2" required placeholder="Jelaskan alasan penolakan..."
                    class="w-full px-3 py-2 text-sm rounded-xl border border-gray-200 focus:outline-none focus:ring-2 focus:ring-red-400 resize-none"></textarea>
        </div>
        <button type="submit"
                class="w-full py-2.5 bg-red-600 text-white text-sm rounded-xl hover:bg-red-700 font-semibold transition-colors flex items-center justify-center gap-2">
          <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
          Tolak SKP Ini
        </button>
      </form>

    </div>
  </div>
  @elseif($skp->status === 'disetujui')
  <div class="bg-green-50 border border-green-200 rounded-2xl p-4 flex items-center gap-3">
    <svg class="w-5 h-5 text-green-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
    <div>
      <p class="text-sm font-semibold text-green-800">SKP ini telah disetujui</p>
      @if($skp->approved_at)
        <p class="text-xs text-green-600 mt-0.5">pada {{ $skp->approved_at->format('d M Y H:i') }}{{ $skp->approvedBy ? ' oleh ' . $skp->approvedBy->name : '' }}</p>
      @endif
    </div>
  </div>
  @elseif($skp->status === 'ditolak')
  <div class="bg-red-50 border border-red-200 rounded-2xl p-4 flex items-center gap-3">
    <svg class="w-5 h-5 text-red-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
    <div>
      <p class="text-sm font-semibold text-red-800">SKP ini telah ditolak</p>
      <p class="text-xs text-red-600 mt-0.5">Pegawai perlu memperbaiki dan mengajukan ulang</p>
    </div>
  </div>
  @endif

</div>
@endsection
