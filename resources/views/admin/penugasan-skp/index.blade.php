@extends('layouts.app')
@section('title','Penugasan Butir SKP')
@section('page-title','Penugasan Butir Kegiatan SKP')
@section('page-subtitle','Tugaskan butir kegiatan ke setiap pegawai dan atur pimpinan penilai')

@section('content')
<div class="space-y-5">
  {{-- Tab --}}
  <div class="bg-white rounded-2xl border border-gray-200 p-1 flex gap-1">
    <a href="{{ route('admin.penugasan-skp.index') }}"
       class="{{ request()->routeIs('admin.penugasan-skp.index') ? 'bg-blue-700 text-white' : 'text-gray-600 hover:bg-gray-50' }} text-xs px-4 py-2 rounded-xl font-medium transition-colors">
      Butir per Pegawai
    </a>
    <a href="{{ route('admin.penugasan-skp.pimpinan') }}"
       class="{{ request()->routeIs('admin.penugasan-skp.pimpinan') ? 'bg-blue-700 text-white' : 'text-gray-600 hover:bg-gray-50' }} text-xs px-4 py-2 rounded-xl font-medium transition-colors">
      Pimpinan Penilai
    </a>
  </div>

  <div class="bg-white rounded-2xl border border-gray-200 overflow-hidden">
    <div class="px-6 py-4 border-b border-gray-100">
      <h3 class="text-sm font-bold text-gray-900">Daftar Pegawai — Penugasan Butir SKP</h3>
      <p class="text-xs text-gray-500 mt-0.5">Klik nama pegawai untuk mengatur butir kegiatan yang ditugaskan</p>
    </div>
    <div class="overflow-x-auto">
      <table class="w-full text-sm">
        <thead class="bg-gray-50 border-b border-gray-100">
          <tr>
            <th class="text-left px-6 py-3 text-xs font-semibold text-gray-600">Pegawai</th>
            <th class="text-left px-4 py-3 text-xs font-semibold text-gray-600">Fungsional</th>
            <th class="text-left px-4 py-3 text-xs font-semibold text-gray-600">Unit Kerja</th>
            <th class="text-center px-4 py-3 text-xs font-semibold text-gray-600">Butir Ditugaskan ({{ now()->year }})</th>
            <th class="px-4 py-3 text-xs font-semibold text-gray-600">Aksi</th>
          </tr>
        </thead>
        <tbody class="divide-y divide-gray-50">
          @foreach($pegawaiList as $p)
          @php
            $jumlahButir = \App\Models\PegawaiButirKegiatan::where('pegawai_id',$p->id)->where('tahun',now()->year)->count();
          @endphp
          <tr class="hover:bg-gray-50/50 transition-colors">
            <td class="px-6 py-4">
              <div class="flex items-center gap-3">
                <div class="w-9 h-9 rounded-xl bg-blue-100 flex items-center justify-center text-blue-700 font-bold text-sm shrink-0">
                  {{ strtoupper(substr($p->nama,0,1)) }}
                </div>
                <div>
                  <p class="font-semibold text-gray-900">{{ $p->nama }}</p>
                  <p class="text-xs text-gray-500">{{ $p->nip }}</p>
                </div>
              </div>
            </td>
            <td class="px-4 py-4 text-gray-700 text-sm">{{ $p->jabatan_pustakawan ?? $p->fungsional }}</td>
            <td class="px-4 py-4 text-gray-600 text-sm">{{ $p->unit_kerja }}</td>
            <td class="px-4 py-4 text-center">
              @if($jumlahButir > 0)
                <span class="text-xs px-3 py-1 rounded-full bg-green-50 text-green-700 font-semibold">{{ $jumlahButir }} butir</span>
              @else
                <span class="text-xs px-3 py-1 rounded-full bg-amber-50 text-amber-700">Belum ditugaskan</span>
              @endif
            </td>
            <td class="px-4 py-4">
              <a href="{{ route('admin.penugasan-skp.show', $p) }}"
                 class="text-xs px-3 py-1.5 rounded-lg bg-blue-50 text-blue-700 hover:bg-blue-100 font-medium">
                Atur Butir →
              </a>
            </td>
          </tr>
          @endforeach
        </tbody>
      </table>
    </div>
  </div>
</div>
@endsection
