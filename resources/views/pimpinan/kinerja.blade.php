@extends('layouts.app')
@section('title', 'Dashboard Kinerja')
@section('page-title', 'Dashboard Kinerja')
@section('page-subtitle', 'Capaian SKP per pegawai beserta detail semua butir kegiatan')

@section('content')
<div class="space-y-5">

  {{-- Filter --}}
  <form method="GET" class="flex items-center gap-2">
    <label class="text-xs text-gray-500">Tahun:</label>
    <select name="tahun" onchange="this.form.submit()"
            class="text-sm px-3 py-2 rounded-xl border border-gray-200 focus:outline-none focus:ring-2 focus:ring-blue-500">
      @foreach(range(now()->year, now()->year-3) as $y)
        <option value="{{ $y }}" {{ $y==$tahun?'selected':'' }}>{{ $y }}</option>
      @endforeach
    </select>
  </form>

  {{-- Summary Stats --}}
  @php
    $above80 = $capaianList->where('pct','>=',80)->count();
    $below60  = $capaianList->where('pct','<',60)->count();
    $avgPct   = $capaianList->count() ? round($capaianList->avg('pct'),1) : 0;
  @endphp
  <div class="grid grid-cols-3 gap-4">
    <div class="bg-white rounded-2xl border border-green-100 p-5 text-center">
      <p class="text-xs text-gray-500">Capaian ≥ 80%</p>
      <p class="text-3xl font-bold text-green-600 mt-1">{{ $above80 }}</p>
      <p class="text-xs text-gray-400 mt-1">pegawai</p>
    </div>
    <div class="bg-white rounded-2xl border border-blue-100 p-5 text-center">
      <p class="text-xs text-gray-500">Rata-rata Capaian</p>
      <p class="text-3xl font-bold text-blue-600 mt-1">{{ $avgPct }}%</p>
      <p class="text-xs text-gray-400 mt-1">dari {{ $capaianList->count() }} pegawai</p>
    </div>
    <div class="bg-white rounded-2xl border border-red-100 p-5 text-center">
      <p class="text-xs text-gray-500">Capaian &lt; 60%</p>
      <p class="text-3xl font-bold text-red-600 mt-1">{{ $below60 }}</p>
      <p class="text-xs text-gray-400 mt-1">pegawai</p>
    </div>
  </div>

  {{-- Per Pegawai Accordion --}}
  <div class="space-y-3">
    @forelse($capaianList->sortByDesc('pct') as $item)
    @php
      $pct   = $item['pct'];
      $bar   = $pct>=80?'bg-green-500':($pct>=60?'bg-blue-500':'bg-amber-500');
      $txt   = $pct>=80?'text-green-600':($pct>=60?'text-blue-600':'text-amber-600');
      $pegId = $item['pegawai']->id;
    @endphp
    <div class="bg-white rounded-2xl border border-gray-200 overflow-hidden">
      {{-- Header pegawai --}}
      <button type="button"
              onclick="toggleAccordion('acc-{{ $pegId }}')"
              class="w-full px-6 py-4 flex items-center gap-4 hover:bg-gray-50 transition-colors text-left">
        <div class="w-10 h-10 rounded-xl bg-blue-100 flex items-center justify-center text-blue-700 font-bold text-base shrink-0">
          {{ strtoupper(substr($item['pegawai']->nama, 0, 1)) }}
        </div>
        <div class="flex-1 min-w-0">
          <p class="text-sm font-bold text-gray-900">{{ $item['pegawai']->nama }}</p>
          <p class="text-xs text-gray-500">{{ $item['pegawai']->jabatan_pustakawan ?? $item['pegawai']->fungsional }} · {{ $item['pegawai']->unit_kerja }}</p>
        </div>
        {{-- Progress bar mini --}}
        <div class="w-32 hidden sm:block">
          <div class="flex justify-between text-xs mb-1">
            <span class="text-gray-400">{{ number_format($item['realisasi']) }} / {{ number_format($item['target']) }}</span>
            <span class="{{ $txt }} font-bold">{{ $pct }}%</span>
          </div>
          <div class="h-2 bg-gray-100 rounded-full overflow-hidden">
            <div class="h-full {{ $bar }} rounded-full" style="width:{{ min(100,$pct) }}%"></div>
          </div>
        </div>
        {{-- Chevron --}}
        <svg id="chevron-{{ $pegId }}" class="w-4 h-4 text-gray-400 transition-transform shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
        </svg>
      </button>

      {{-- Accordion body: semua butir kegiatan --}}
      <div id="acc-{{ $pegId }}" class="hidden border-t border-gray-100">
        @php $skpItems = $item['skp_collection']; @endphp
        @if($skpItems->isEmpty())
          <p class="px-6 py-4 text-sm text-gray-400">Pegawai ini belum mengisi target SKP untuk tahun {{ $tahun }}</p>
        @else
        <div class="overflow-x-auto">
          <table class="w-full text-sm">
            <thead class="bg-gray-50">
              <tr>
                <th class="text-left px-6 py-2.5 text-xs font-semibold text-gray-500">Butir Kegiatan</th>
                <th class="text-left px-4 py-2.5 text-xs font-semibold text-gray-500">Uraian</th>
                <th class="text-right px-4 py-2.5 text-xs font-semibold text-gray-500">Target</th>
                <th class="text-right px-4 py-2.5 text-xs font-semibold text-gray-500">Realisasi</th>
                <th class="px-4 py-2.5 text-xs font-semibold text-gray-500 min-w-[120px]">Progress</th>
                <th class="px-4 py-2.5 text-xs font-semibold text-gray-500">Status</th>
                <th class="px-4 py-2.5 text-xs font-semibold text-gray-500">Aksi</th>
              </tr>
            </thead>
            <tbody class="divide-y divide-gray-50">
              @foreach($skpItems as $s)
              @php
                $sp  = $s->persentase;
                $sb  = $sp>=80?'bg-green-500':($sp>=60?'bg-blue-500':'bg-amber-500');
                $st  = $sp>=80?'text-green-600':($sp>=60?'text-blue-600':'text-amber-600');
                $stm = ['draft'=>['bg-gray-100 text-gray-600','Draft'],'menunggu'=>['bg-amber-100 text-amber-700','Menunggu'],'disetujui'=>['bg-green-100 text-green-700','Disetujui'],'ditolak'=>['bg-red-100 text-red-700','Ditolak']];
                [$sc,$sl] = $stm[$s->status]??['bg-gray-100 text-gray-600',$s->status];
              @endphp
              <tr class="hover:bg-gray-50/50">
                <td class="px-6 py-3">
                  <p class="font-medium text-gray-900 text-xs leading-snug">{{ $s->nama_butir }}</p>
                  @if($s->butirKegiatan?->kode)
                    <span class="font-mono text-xs text-gray-400">{{ $s->butirKegiatan->kode }}</span>
                  @endif
                </td>
                <td class="px-4 py-3">
                  <p class="text-xs text-gray-600 line-clamp-2">{{ $s->uraian_kegiatan ?? '—' }}</p>
                </td>
                <td class="px-4 py-3 text-right text-xs font-semibold text-gray-900">{{ number_format($s->target) }}</td>
                <td class="px-4 py-3 text-right text-xs font-semibold text-gray-900">{{ number_format($s->realisasi) }}</td>
                <td class="px-4 py-3">
                  <div class="space-y-1">
                    <p class="text-xs font-semibold {{ $st }}">{{ $sp }}%</p>
                    <div class="h-1.5 bg-gray-100 rounded-full overflow-hidden">
                      <div class="h-full {{ $sb }} rounded-full" style="width:{{ min(100,$sp) }}%"></div>
                    </div>
                  </div>
                </td>
                <td class="px-4 py-3">
                  <span class="text-xs px-2 py-0.5 rounded-full font-medium {{ $sc }}">{{ $sl }}</span>
                </td>
                <td class="px-4 py-3">
                  <a href="{{ route('pimpinan.kegiatan.detail', $s) }}"
                     class="text-xs px-2.5 py-1.5 rounded-lg bg-blue-50 text-blue-700 hover:bg-blue-100">Detail</a>
                </td>
              </tr>
              @endforeach
            </tbody>
          </table>
        </div>
        {{-- Footer ringkasan --}}
        <div class="px-6 py-3 bg-gray-50 border-t border-gray-100 flex items-center justify-between">
          <p class="text-xs text-gray-500">{{ $skpItems->count() }} butir kegiatan · Realisasi total: {{ number_format($item['realisasi']) }} / {{ number_format($item['target']) }}</p>
          <span class="text-sm font-bold {{ $txt }}">{{ $pct }}% tercapai</span>
        </div>
        @endif
      </div>
    </div>
    @empty
    <div class="bg-white rounded-2xl border border-gray-200 py-12 text-center text-gray-400 text-sm">
      Belum ada data kinerja untuk periode {{ $tahun }}
    </div>
    @endforelse
  </div>

</div>
@endsection

@push('scripts')
<script>
function toggleAccordion(id) {
  const el  = document.getElementById(id);
  const chv = document.getElementById('chevron-' + id.replace('acc-', ''));
  el.classList.toggle('hidden');
  chv.style.transform = el.classList.contains('hidden') ? '' : 'rotate(180deg)';
}
</script>
@endpush
