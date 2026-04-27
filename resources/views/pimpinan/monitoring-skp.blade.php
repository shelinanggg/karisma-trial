@extends('layouts.app')
@section('title', 'Monitoring SKP')
@section('page-title', 'Monitoring SKP Pegawai')
@section('page-subtitle', 'Capaian kinerja seluruh pegawai periode ' . $tahun)

@section('content')
<div class="space-y-5">

    {{-- Filter --}}
    <form method="GET" class="flex items-center gap-3">
        <select name="tahun" onchange="this.form.submit()" class="text-sm px-3 py-2 rounded-lg border border-gray-200 focus:outline-none focus:ring-2 focus:ring-blue-500">
            @foreach(range(now()->year, now()->year-3) as $y)
                <option value="{{ $y }}" {{ $y==$tahun?'selected':'' }}>{{ $y }}</option>
            @endforeach
        </select>
    </form>

    {{-- Table --}}
    <div class="bg-white rounded-2xl border border-gray-200 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead class="bg-gray-50 border-b border-gray-100">
                    <tr>
                        <th class="text-left px-6 py-3 text-xs font-semibold text-gray-600">Pegawai</th>
                        <th class="text-left px-4 py-3 text-xs font-semibold text-gray-600">Unit Kerja</th>
                        <th class="text-right px-4 py-3 text-xs font-semibold text-gray-600">Target</th>
                        <th class="text-right px-4 py-3 text-xs font-semibold text-gray-600">Realisasi</th>
                        <th class="px-4 py-3 text-xs font-semibold text-gray-600 min-w-[150px]">Capaian</th>
                        <th class="px-4 py-3 text-xs font-semibold text-gray-600">SKP Menunggu</th>
                        <th class="px-4 py-3 text-xs font-semibold text-gray-600">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-50">
                    @forelse($pegawaiList as $p)
                    @php
                        $pct = $p['persentase'];
                        $waiting = collect($p['skp_collection'])->where('status','menunggu')->count();
                    @endphp
                    <tr class="hover:bg-gray-50/50 transition-colors">
                        <td class="px-6 py-4">
                            <p class="font-semibold text-gray-900">{{ $p['nama'] }}</p>
                            <p class="text-xs text-gray-500">{{ $p['nip'] }}</p>
                        </td>
                        <td class="px-4 py-4 text-gray-600 text-sm">{{ $p['unit_kerja'] }}</td>
                        <td class="px-4 py-4 text-right font-semibold text-gray-900">{{ number_format($p['total_target']) }}</td>
                        <td class="px-4 py-4 text-right font-semibold text-gray-900">{{ number_format($p['total_realisasi']) }}</td>
                        <td class="px-4 py-4">
                            <div class="space-y-1">
                                <div class="flex justify-between text-xs">
                                    <span class="{{ $pct>=80?'text-green-600':($pct>=60?'text-blue-600':'text-amber-600') }} font-semibold">{{ $pct }}%</span>
                                </div>
                                <div class="h-1.5 bg-gray-100 rounded-full overflow-hidden">
                                    <div class="h-full {{ $pct>=80?'bg-green-500':($pct>=60?'bg-blue-500':'bg-amber-500') }} rounded-full" style="width:{{ min(100,$pct) }}%"></div>
                                </div>
                            </div>
                        </td>
                        <td class="px-4 py-4">
                            @if($waiting > 0)
                                <span class="text-xs px-2.5 py-1 rounded-full bg-amber-100 text-amber-700 font-medium">{{ $waiting }} menunggu</span>
                            @else
                                <span class="text-xs text-gray-400">—</span>
                            @endif
                        </td>
                        <td class="px-4 py-4">
                            <a href="{{ route('pimpinan.kegiatan', ['pegawai_id' => $p['id']]) }}"
                               class="text-xs px-3 py-1.5 rounded-lg bg-blue-50 text-blue-700 hover:bg-blue-100 transition-colors">Detail</a>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="py-12 text-center text-gray-400 text-sm">Belum ada data pegawai</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

</div>
@endsection
