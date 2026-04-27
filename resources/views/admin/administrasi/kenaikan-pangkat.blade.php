@extends('layouts.app')
@section('title','Usulan Kenaikan Pangkat')
@section('page-title','Draft Usulan Kenaikan Pangkat')
@section('content')
<div class="bg-white rounded-2xl border border-gray-200 overflow-hidden">
  <div class="px-6 py-4 border-b border-gray-100"><h3 class="text-sm font-bold text-gray-900">Pegawai Memenuhi Syarat (≥4 tahun di pangkat)</h3></div>
  <table class="w-full text-sm">
    <thead class="bg-gray-50 border-b border-gray-100">
      <tr><th class="text-left px-6 py-3 text-xs font-semibold text-gray-600">Nama</th><th class="text-left px-4 py-3 text-xs font-semibold text-gray-600">Pangkat/Gol</th><th class="text-left px-4 py-3 text-xs font-semibold text-gray-600">TMT Pangkat</th><th class="text-left px-4 py-3 text-xs font-semibold text-gray-600">Unit Kerja</th><th class="px-4 py-3">Aksi</th></tr>
    </thead>
    <tbody class="divide-y divide-gray-50">
      @forelse($pegawaiList as $p)
      <tr class="hover:bg-gray-50/50">
        <td class="px-6 py-3 font-semibold text-gray-900">{{ $p->nama }}</td>
        <td class="px-4 py-3"><span class="text-xs px-2.5 py-1 rounded-full bg-purple-50 text-purple-700 font-medium">{{ $p->pangkat }} ({{ $p->golongan }})</span></td>
        <td class="px-4 py-3 text-gray-700">{{ $p->tmt_pangkat?->format('d M Y') }}</td>
        <td class="px-4 py-3 text-gray-600">{{ $p->unit_kerja }}</td>
        <td class="px-4 py-3"><button class="text-xs px-3 py-1.5 rounded-lg bg-purple-50 text-purple-700 hover:bg-purple-100">Generate Draft</button></td>
      </tr>
      @empty<tr><td colspan="5" class="py-10 text-center text-gray-400 text-sm">Tidak ada data</td></tr>
      @endforelse
    </tbody>
  </table>
</div>
@endsection
