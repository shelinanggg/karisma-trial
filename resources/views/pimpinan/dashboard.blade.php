@extends('layouts.app')
@section('title', 'Dashboard Pimpinan')
@section('page-title', 'Dashboard Strategis')
@section('page-subtitle', 'Gambaran umum kondisi SDM Perpustakaan Universitas Airlangga')

@section('content')
<div class="space-y-6">

    {{-- KPI Strip --}}
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
        @php
        $kpis = [
            ['label'=>'Total Pegawai','value'=>$totalPegawai,'icon'=>'users','color'=>'blue'],
            ['label'=>'Mendekati Pensiun','value'=>$pegawaiPensiun,'icon'=>'alert','color'=>'amber'],
            ['label'=>'Belum Input SKP','value'=>$pegawaiBelumSkp,'icon'=>'x-circle','color'=>'red'],
        ];
        @endphp
        @foreach($kpis as $kpi)
        <div class="bg-white rounded-2xl border border-{{ $kpi['color'] }}-100 p-5 flex items-center gap-4">
            <div class="w-12 h-12 rounded-xl bg-{{ $kpi['color'] }}-50 flex items-center justify-center shrink-0">
                @if($kpi['icon']==='users')
                    <svg class="w-6 h-6 text-{{ $kpi['color'] }}-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                @elseif($kpi['icon']==='alert')
                    <svg class="w-6 h-6 text-{{ $kpi['color'] }}-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
                @else
                    <svg class="w-6 h-6 text-{{ $kpi['color'] }}-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                @endif
            </div>
            <div>
                <p class="text-xs text-gray-500">{{ $kpi['label'] }}</p>
                <p class="text-3xl font-bold text-gray-900">{{ $kpi['value'] }}</p>
            </div>
        </div>
        @endforeach
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">

        {{-- Distribusi Jabatan --}}
        <div class="bg-white rounded-2xl border border-gray-200 p-6">
            <h3 class="text-sm font-bold text-gray-900 mb-4 flex items-center gap-2">
                <svg class="w-4 h-4 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/></svg>
                Distribusi Jabatan
            </h3>
            <div class="space-y-3">
                @forelse($distribusiJabatan as $row)
                @php $pct = $totalPegawai > 0 ? round(($row->total/$totalPegawai)*100) : 0; @endphp
                <div>
                    <div class="flex justify-between text-xs mb-1">
                        <span class="text-gray-700">{{ $row->jabatan_pustakawan }}</span>
                        <span class="font-semibold text-gray-900">{{ $row->total }}</span>
                    </div>
                    <div class="h-2 bg-gray-100 rounded-full overflow-hidden">
                        <div class="h-full bg-blue-500 rounded-full" style="width:{{ $pct }}%"></div>
                    </div>
                </div>
                @empty
                    <p class="text-sm text-gray-400 py-4 text-center">Belum ada data</p>
                @endforelse
            </div>
        </div>

        {{-- Distribusi Pendidikan --}}
        <div class="bg-white rounded-2xl border border-gray-200 p-6">
            <h3 class="text-sm font-bold text-gray-900 mb-4 flex items-center gap-2">
                <svg class="w-4 h-4 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 14l9-5-9-5-9 5 9 5z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 14l6.16-3.422a12.083 12.083 0 01.665 6.479A11.952 11.952 0 0012 20.055a11.952 11.952 0 00-6.824-2.998 12.078 12.078 0 01.665-6.479L12 14z"/></svg>
                Distribusi Pendidikan
            </h3>
            @php
                $eduColors = ['S3'=>'bg-purple-500','S2'=>'bg-blue-500','S1'=>'bg-green-500','D3'=>'bg-amber-500','SMA'=>'bg-gray-400'];
            @endphp
            <div class="space-y-3">
                @forelse($distribusiPendidikan as $row)
                @php $pct = $totalPegawai > 0 ? round(($row->total/$totalPegawai)*100) : 0; @endphp
                <div>
                    <div class="flex justify-between text-xs mb-1">
                        <span class="text-gray-700">{{ $row->pendidikan_terakhir }}</span>
                        <span class="font-semibold text-gray-900">{{ $row->total }}</span>
                    </div>
                    <div class="h-2 bg-gray-100 rounded-full overflow-hidden">
                        <div class="h-full {{ $eduColors[$row->pendidikan_terakhir] ?? 'bg-gray-400' }} rounded-full" style="width:{{ $pct }}%"></div>
                    </div>
                </div>
                @empty
                    <p class="text-sm text-gray-400 py-4 text-center">Belum ada data</p>
                @endforelse
            </div>
        </div>

        {{-- Distribusi Jenis Kelamin & Usia --}}
        <div class="bg-white rounded-2xl border border-gray-200 p-6">
            <h3 class="text-sm font-bold text-gray-900 mb-4">Komposisi Pegawai</h3>
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <p class="text-xs text-gray-500 mb-3">Jenis Kelamin</p>
                    <div class="space-y-2">
                        @foreach($distribusiJk as $row)
                        @php $pct = $totalPegawai > 0 ? round(($row->total/$totalPegawai)*100) : 0; @endphp
                        <div class="flex items-center gap-2">
                            <div class="w-3 h-3 rounded-sm {{ $row->jenis_kelamin==='L' ? 'bg-blue-500' : 'bg-pink-500' }}"></div>
                            <span class="text-xs text-gray-700 flex-1">{{ $row->jenis_kelamin==='L' ? 'Laki-laki' : 'Perempuan' }}</span>
                            <span class="text-xs font-semibold text-gray-900">{{ $row->total }} ({{ $pct }}%)</span>
                        </div>
                        @endforeach
                    </div>
                </div>
                <div>
                    <p class="text-xs text-gray-500 mb-3">Kelompok Usia</p>
                    <div class="space-y-2">
                        @foreach($distribusiUsia as $range => $count)
                        <div class="flex items-center gap-2">
                            <span class="text-xs text-gray-700 flex-1">{{ $range }} tahun</span>
                            <span class="text-xs font-semibold text-gray-900">{{ $count }}</span>
                        </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>

        {{-- Distribusi Golongan --}}
        <div class="bg-white rounded-2xl border border-gray-200 p-6">
            <h3 class="text-sm font-bold text-gray-900 mb-4">Distribusi Golongan</h3>
            <div class="grid grid-cols-2 gap-3">
                @forelse($distribusiGolongan as $row)
                <div class="p-3 bg-gray-50 rounded-xl border border-gray-100 flex items-center justify-between">
                    <span class="text-sm font-medium text-gray-700">Gol. {{ $row->golongan }}</span>
                    <span class="text-lg font-bold text-gray-900">{{ $row->total }}</span>
                </div>
                @empty
                    <p class="text-sm text-gray-400 col-span-2 py-4 text-center">Belum ada data</p>
                @endforelse
            </div>
        </div>

    </div>

    {{-- Quick Links --}}
    <div class="grid grid-cols-2 sm:grid-cols-4 gap-3">
        @foreach([
            ['Monitoring SKP', 'pimpinan.monitoring-skp', 'blue'],
            ['Early Warning', 'pimpinan.ews', 'amber'],
            ['Risiko SDM', 'pimpinan.dashboard.risiko', 'red'],
            ['Kinerja Detail', 'pimpinan.dashboard.kinerja', 'green'],
        ] as [$label, $route, $color])
        <a href="{{ route($route) }}"
           class="bg-white rounded-xl border border-{{ $color }}-100 p-4 text-center hover:bg-{{ $color }}-50 transition-colors group">
            <p class="text-sm font-semibold text-{{ $color }}-700 group-hover:text-{{ $color }}-800">{{ $label }}</p>
            <p class="text-xs text-gray-400 mt-0.5">Lihat detail →</p>
        </a>
        @endforeach
    </div>

</div>
@endsection
