@extends('layouts.app')
@section('title', 'Target & Realisasi SKP')
@section('page-title', 'Monitoring SKP')
@section('page-subtitle', 'Target dan realisasi kinerja periode ' . $tahun)

@section('content')
<div class="space-y-6">

  {{-- KPI Cards --}}
  <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
    <div class="bg-white rounded-2xl border border-blue-100 p-5">
      <p class="text-xs text-gray-500">Total Target</p>
      <p class="text-3xl font-bold text-gray-900 mt-1">{{ number_format($totalTarget) }}</p>
    </div>
    <div class="bg-white rounded-2xl border border-green-100 p-5">
      <p class="text-xs text-gray-500">Total Realisasi</p>
      <p class="text-3xl font-bold text-gray-900 mt-1">{{ number_format($totalRealisasi) }}</p>
    </div>
    <div class="bg-white rounded-2xl border border-{{ $persentase >= 80 ? 'green' : ($persentase >= 60 ? 'amber' : 'red') }}-100 p-5">
      <p class="text-xs text-gray-500">Persentase Capaian</p>
      <p class="text-3xl font-bold text-{{ $persentase >= 80 ? 'green' : ($persentase >= 60 ? 'amber' : 'red') }}-600 mt-1">{{ $persentase }}%</p>
    </div>
  </div>

  {{-- Filter tahun + tombol tambah --}}
  <div class="flex items-center justify-between flex-wrap gap-3">
    <form method="GET" class="flex items-center gap-2">
      <label class="text-xs text-gray-500">Tahun:</label>
      <select name="tahun" onchange="this.form.submit()"
              class="text-sm px-3 py-2 rounded-lg border border-gray-200 focus:outline-none focus:ring-2 focus:ring-blue-500">
        @foreach(range(now()->year, now()->year - 4) as $y)
          <option value="{{ $y }}" {{ $y == $tahun ? 'selected' : '' }}>{{ $y }}</option>
        @endforeach
      </select>
    </form>

    @php
      $sudahAda = $skp->pluck('butir_kegiatan_id')->toArray();
      $bisaTambah = $butirDitugaskan->filter(fn($b) => !in_array($b->butir_kegiatan_id, $sudahAda))->count();
    @endphp

    @if($bisaTambah > 0)
      <a href="{{ route('pegawai.skp.create', ['tahun' => $tahun]) }}"
         class="flex items-center gap-2 text-sm px-4 py-2.5 bg-blue-700 text-white rounded-xl hover:bg-blue-800 transition-colors font-medium">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
        Tambah SKP
      </a>
    @endif
  </div>

  {{-- Info butir yang belum diisi --}}
  @if($butirDitugaskan->count() > 0)
  @php
    $belumDiisi = $butirDitugaskan->filter(fn($b) => !in_array($b->butir_kegiatan_id, $skp->pluck('butir_kegiatan_id')->toArray()));
  @endphp
  @if($belumDiisi->count() > 0)
  <div class="bg-amber-50 border border-amber-200 rounded-2xl p-4">
    <p class="text-xs font-semibold text-amber-800 mb-2">
      ⚠ {{ $belumDiisi->count() }} butir kegiatan yang ditugaskan belum diisi target SKP:
    </p>
    <div class="flex flex-wrap gap-2">
      @foreach($belumDiisi as $b)
      <a href="{{ route('pegawai.skp.create', ['tahun' => $tahun, 'butir_id' => $b->butir_kegiatan_id]) }}"
         class="text-xs px-3 py-1.5 rounded-full bg-amber-100 text-amber-800 hover:bg-amber-200 border border-amber-200 transition-colors">
        {{ $b->butirKegiatan?->kode ? '[' . $b->butirKegiatan->kode . '] ' : '' }}{{ $b->butirKegiatan?->nama }}
      </a>
      @endforeach
    </div>
  </div>
  @endif
  @endif

  {{-- Tabel SKP --}}
  <div class="bg-white rounded-2xl border border-gray-200 overflow-hidden">
    <div class="px-6 py-4 border-b border-gray-100 flex items-center justify-between">
      <h2 class="text-sm font-bold text-gray-900">Butir Kegiatan SKP {{ $tahun }}</h2>
      <span class="text-xs text-gray-400">{{ $skp->count() }} / {{ $butirDitugaskan->count() }} butir diisi</span>
    </div>

    @if($skp->isEmpty())
      <div class="py-16 text-center">
        <svg class="w-12 h-12 text-gray-300 mx-auto mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/></svg>
        <p class="text-sm text-gray-500">Belum ada target SKP untuk tahun {{ $tahun }}</p>
        @if($butirDitugaskan->count() > 0)
          <a href="{{ route('pegawai.skp.create', ['tahun' => $tahun]) }}" class="mt-3 inline-flex items-center gap-1 text-sm text-blue-600 hover:underline">Tambah sekarang →</a>
        @else
          <p class="text-xs text-gray-400 mt-2">Hubungi admin untuk penugasan butir kegiatan</p>
        @endif
      </div>
    @else
    <div class="overflow-x-auto">
      <table class="w-full text-sm">
        <thead class="bg-gray-50 border-b border-gray-100">
          <tr>
            <th class="text-left px-6 py-3 text-xs font-semibold text-gray-600">Butir Kegiatan</th>
            <th class="text-left px-4 py-3 text-xs font-semibold text-gray-600">Uraian Kegiatan</th>
            <th class="text-left px-4 py-3 text-xs font-semibold text-gray-600">Satuan</th>
            <th class="text-right px-4 py-3 text-xs font-semibold text-gray-600">Target</th>
            <th class="text-right px-4 py-3 text-xs font-semibold text-gray-600">Realisasi</th>
            <th class="px-4 py-3 text-xs font-semibold text-gray-600 min-w-[110px]">Progress</th>
            <th class="px-4 py-3 text-xs font-semibold text-gray-600">Status</th>
            <th class="px-4 py-3 text-xs font-semibold text-gray-600">Aksi</th>
          </tr>
        </thead>
        <tbody class="divide-y divide-gray-50">
          @foreach($skp as $item)
          @php
            $pct = $item->persentase;
            $pctColor = $pct >= 80 ? 'bg-green-500' : ($pct >= 60 ? 'bg-blue-500' : 'bg-amber-500');
            $statusMap = [
              'draft'     => ['bg-gray-100 text-gray-600', 'Draft'],
              'menunggu'  => ['bg-amber-100 text-amber-700', 'Menunggu'],
              'disetujui' => ['bg-green-100 text-green-700', 'Disetujui'],
              'ditolak'   => ['bg-red-100 text-red-700', 'Ditolak'],
            ];
            [$statusClass, $statusLabel] = $statusMap[$item->status] ?? ['bg-gray-100 text-gray-600', $item->status];
          @endphp
          <tr class="hover:bg-gray-50/50 transition-colors">
            <td class="px-6 py-4">
              <p class="font-medium text-gray-900 leading-snug">{{ $item->nama_butir }}</p>
              @if($item->butirKegiatan?->kode)
                <span class="font-mono text-xs text-gray-400">{{ $item->butirKegiatan->kode }}</span>
              @endif
            </td>
            <td class="px-4 py-4">
              <p class="text-xs text-gray-600 leading-relaxed line-clamp-2">{{ $item->uraian_kegiatan ?? '—' }}</p>
              @if($item->keterangan)
                <p class="text-xs text-gray-400 mt-0.5 italic line-clamp-1">{{ $item->keterangan }}</p>
              @endif
            </td>
            <td class="px-4 py-4 text-gray-600 text-xs">{{ $item->satuan }}</td>
            <td class="px-4 py-4 text-right font-semibold text-gray-900">{{ number_format($item->target) }}</td>
            <td class="px-4 py-4 text-right font-semibold text-gray-900">{{ number_format($item->realisasi) }}</td>
            <td class="px-4 py-4">
              <div class="space-y-1">
                <p class="text-xs font-semibold {{ $pct>=80?'text-green-600':($pct>=60?'text-blue-600':'text-amber-600') }}">{{ $pct }}%</p>
                <div class="h-1.5 bg-gray-100 rounded-full overflow-hidden">
                  <div class="h-full {{ $pctColor }} rounded-full" style="width:{{ min(100,$pct) }}%"></div>
                </div>
              </div>
            </td>
            <td class="px-4 py-4">
              <span class="text-xs px-2.5 py-1 rounded-full font-medium {{ $statusClass }}">{{ $statusLabel }}</span>
              @if($item->status === 'ditolak' && $item->catatan_pimpinan)
                <p class="text-xs text-red-500 mt-1 leading-snug">{{ $item->catatan_pimpinan }}</p>
              @endif
            </td>
            <td class="px-4 py-4">
              <div class="flex items-center gap-1.5 flex-wrap">
                <a href="{{ route('pegawai.skp.show', $item) }}"
                   class="text-xs px-2.5 py-1.5 rounded-lg bg-gray-100 text-gray-700 hover:bg-gray-200 transition-colors">Detail</a>
                @if($item->status !== 'disetujui')
                <a href="{{ route('pegawai.skp.edit', $item) }}"
                   class="text-xs px-2.5 py-1.5 rounded-lg bg-blue-50 text-blue-700 hover:bg-blue-100 transition-colors">Edit</a>
                @endif
              </div>
            </td>
          </tr>
          @endforeach
        </tbody>
      </table>
    </div>
    @endif
  </div>

</div>
@endsection
