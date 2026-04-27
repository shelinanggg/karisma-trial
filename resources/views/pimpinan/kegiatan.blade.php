@extends('layouts.app')
@section('title','Kegiatan')
@section('page-title','Kegiatan')
@section('page-subtitle','Monitoring butir kegiatan SKP pegawai yang Anda nilai')

@section('content')
<div class="space-y-5">

  {{-- Search & Filter --}}
  <div class="bg-white rounded-2xl border border-gray-200 p-4">
    <form method="GET" class="flex flex-col sm:flex-row gap-3">
      <div class="flex-1 flex items-center gap-2 bg-gray-100 rounded-xl px-3">
        <svg class="w-4 h-4 text-gray-400 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
        <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari butir atau uraian..."
               class="flex-1 bg-transparent py-2.5 text-sm focus:outline-none placeholder-gray-400">
      </div>
      <select name="status" class="text-sm px-3 py-2.5 rounded-xl border border-gray-200 focus:outline-none focus:ring-2 focus:ring-blue-500">
        <option value="">Semua Status</option>
        <option value="menunggu" {{ request('status')==='menunggu'?'selected':'' }}>Menunggu</option>
        <option value="disetujui" {{ request('status')==='disetujui'?'selected':'' }}>Disetujui</option>
        <option value="ditolak" {{ request('status')==='ditolak'?'selected':'' }}>Ditolak</option>
        <option value="draft" {{ request('status')==='draft'?'selected':'' }}>Draft</option>
      </select>
      <select name="tahun" class="text-sm px-3 py-2.5 rounded-xl border border-gray-200 focus:outline-none focus:ring-2 focus:ring-blue-500">
        @foreach(range(now()->year,now()->year-3) as $y)
          <option value="{{ $y }}" {{ $y==$tahun?'selected':'' }}>{{ $y }}</option>
        @endforeach
      </select>
      <button type="submit" class="text-sm px-4 py-2.5 bg-blue-700 text-white rounded-xl hover:bg-blue-800">Cari</button>
    </form>
  </div>

  {{-- Table --}}
  <div class="bg-white rounded-2xl border border-gray-200 overflow-hidden">
    <div class="overflow-x-auto">
      <table class="w-full text-sm">
        <thead class="bg-gray-50 border-b border-gray-100">
          <tr>
            <th class="text-left px-6 py-3 text-xs font-semibold text-gray-600 w-[22%]">Butir Kegiatan</th>
            <th class="text-left px-4 py-3 text-xs font-semibold text-gray-600 w-[22%]">Uraian</th>
            <th class="text-left px-4 py-3 text-xs font-semibold text-gray-600">Pegawai</th>
            <th class="text-left px-4 py-3 text-xs font-semibold text-gray-600">Status</th>
            <th class="px-4 py-3 text-xs font-semibold text-gray-600 min-w-[120px]">Progress</th>
            <th class="px-4 py-3 text-xs font-semibold text-gray-600 text-center">Bukti</th>
            <th class="px-4 py-3 text-xs font-semibold text-gray-600">Aksi</th>
          </tr>
        </thead>
        <tbody class="divide-y divide-gray-50">
          @forelse($skpList as $item)
          @php
            $pct = $item->persentase;
            $statusMap = ['draft'=>['bg-gray-100 text-gray-600','Draft'],'menunggu'=>['bg-amber-100 text-amber-700','Menunggu'],'disetujui'=>['bg-green-100 text-green-700','Disetujui'],'ditolak'=>['bg-red-100 text-red-700','Ditolak']];
            [$sc,$sl] = $statusMap[$item->status] ?? ['bg-gray-100 text-gray-700',$item->status];
          @endphp
          <tr class="hover:bg-gray-50/50 transition-colors">
            <td class="px-6 py-4">
              <p class="font-medium text-gray-900 text-sm leading-snug">{{ $item->nama_butir }}</p>
              @if($item->butirKegiatan?->kode)
                <span class="font-mono text-xs text-gray-400">{{ $item->butirKegiatan->kode }}</span>
              @endif
            </td>
            <td class="px-4 py-4">
              <p class="text-xs text-gray-600 leading-relaxed line-clamp-2">{{ $item->uraian_kegiatan ?? '—' }}</p>
            </td>
            <td class="px-4 py-4">
              <p class="font-medium text-gray-800 text-sm">{{ $item->pegawai->nama }}</p>
              <p class="text-xs text-gray-400">{{ $item->pegawai->unit_kerja }}</p>
            </td>
            <td class="px-4 py-4">
              <span class="text-xs px-2.5 py-1 rounded-full font-medium {{ $sc }}">{{ $sl }}</span>
            </td>
            <td class="px-4 py-4 min-w-[120px]">
              <div class="space-y-1">
                <div class="flex justify-between text-xs">
                  <span class="text-gray-500">{{ $item->realisasi }}/{{ $item->target }}</span>
                  <span class="font-semibold {{ $pct>=80?'text-green-600':($pct>=60?'text-blue-600':'text-amber-600') }}">{{ $pct }}%</span>
                </div>
                <div class="h-1.5 bg-gray-100 rounded-full overflow-hidden">
                  <div class="h-full {{ $pct>=80?'bg-green-500':($pct>=60?'bg-blue-500':'bg-amber-500') }} rounded-full" style="width:{{ min(100,$pct) }}%"></div>
                </div>
              </div>
            </td>
            <td class="px-4 py-4 text-center">
              @if($item->bukti->count() > 0)
                <span class="text-xs px-2.5 py-1 rounded-full bg-blue-50 text-blue-700 font-medium">{{ $item->bukti->count() }} file</span>
              @else
                <span class="text-xs text-gray-400">—</span>
              @endif
            </td>
            <td class="px-4 py-4">
              <div class="flex items-center gap-1.5 flex-wrap">
                {{-- Detail selalu ada --}}
                <a href="{{ route('pimpinan.kegiatan.detail', $item) }}"
                   class="text-xs px-2.5 py-1.5 rounded-lg bg-gray-100 text-gray-700 hover:bg-gray-200 transition-colors font-medium">
                  Detail
                </a>
                {{-- Setujui/Tolak hanya saat menunggu --}}
                @if($item->status === 'menunggu')
                <form method="POST" action="{{ route('pimpinan.skp.approve', $item) }}" class="inline">
                  @csrf
                  <button class="text-xs px-2.5 py-1.5 rounded-lg bg-green-50 text-green-700 hover:bg-green-100 transition-colors">Setujui</button>
                </form>
                <button onclick="document.getElementById('rej-{{ $item->id }}').classList.toggle('hidden')"
                        class="text-xs px-2.5 py-1.5 rounded-lg bg-red-50 text-red-700 hover:bg-red-100 transition-colors">Tolak</button>
                @endif
              </div>
            </td>
          </tr>
          {{-- Inline reject form --}}
          <tr id="rej-{{ $item->id }}" class="hidden bg-red-50/40">
            <td colspan="7" class="px-6 py-3">
              <form method="POST" action="{{ route('pimpinan.skp.reject', $item) }}" class="flex items-center gap-3">
                @csrf
                <input type="text" name="catatan" placeholder="Alasan penolakan (wajib)" required
                       class="flex-1 px-3 py-2 text-sm rounded-lg border border-red-200 focus:outline-none focus:ring-2 focus:ring-red-400">
                <button type="submit" class="text-xs px-4 py-2 bg-red-600 text-white rounded-lg hover:bg-red-700 font-medium">Kirim</button>
                <button type="button" onclick="document.getElementById('rej-{{ $item->id }}').classList.add('hidden')"
                        class="text-xs px-3 py-2 rounded-lg bg-gray-200 text-gray-700">Batal</button>
              </form>
            </td>
          </tr>
          @empty
          <tr><td colspan="7" class="py-12 text-center text-gray-400 text-sm">Tidak ada data kegiatan</td></tr>
          @endforelse
        </tbody>
      </table>
    </div>
    <div class="px-6 py-4 border-t border-gray-100 flex items-center justify-between">
      <p class="text-xs text-gray-500">{{ $skpList->total() }} kegiatan ditemukan</p>
      {{ $skpList->links() }}
    </div>
  </div>

</div>
@endsection
