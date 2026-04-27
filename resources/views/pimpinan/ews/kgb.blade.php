@extends('layouts.app')
@section('title','EWS – KGB')
@section('page-title','Monitoring KGB')

@section('content')
<div class="space-y-4">
  <a href="{{ route('pimpinan.ews') }}" class="inline-flex items-center gap-1.5 text-sm text-gray-500 hover:text-gray-700">
    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg> Kembali ke EWS
  </a>
  <div class="bg-white rounded-2xl border border-amber-100 overflow-hidden">
    <div class="px-6 py-4 border-b border-amber-100 bg-amber-50">
      <h2 class="text-sm font-bold text-amber-800">Pegawai Mendekati KGB (dalam 2 bulan)</h2>
      <p class="text-xs text-amber-600 mt-0.5">Kenaikan Gaji Berkala yang akan jatuh tempo</p>
    </div>
    @if($pegawai->isEmpty())
      <div class="py-12 text-center text-sm text-gray-400">Tidak ada KGB yang mendekati jatuh tempo</div>
    @else
    <div class="overflow-x-auto">
      <table class="w-full text-sm">
        <thead class="bg-gray-50 border-b border-gray-100">
          <tr>
            <th class="text-left px-6 py-3 text-xs font-semibold text-gray-600">Nama</th>
            <th class="text-left px-4 py-3 text-xs font-semibold text-gray-600">Golongan</th>
            <th class="text-left px-4 py-3 text-xs font-semibold text-gray-600">Tanggal KGB Terakhir</th>
            <th class="text-left px-4 py-3 text-xs font-semibold text-gray-600">Proyeksi KGB</th>
            <th class="text-left px-4 py-3 text-xs font-semibold text-gray-600">Unit Kerja</th>
          </tr>
        </thead>
        <tbody class="divide-y divide-gray-50">
          @foreach($pegawai as $p)
          <tr class="hover:bg-gray-50/50">
            <td class="px-6 py-4"><p class="font-semibold text-gray-900">{{ $p->nama }}</p><p class="text-xs text-gray-500">{{ $p->nip }}</p></td>
            <td class="px-4 py-4"><span class="text-xs px-2.5 py-1 rounded-full bg-amber-50 text-amber-700 font-medium">{{ $p->golongan }}</span></td>
            <td class="px-4 py-4 text-gray-700">{{ $p->tanggal_kgb?->format('d M Y') }}</td>
            <td class="px-4 py-4 font-semibold text-amber-700">{{ $p->proyeksi_kgb?->format('d M Y') }}</td>
            <td class="px-4 py-4 text-gray-600">{{ $p->unit_kerja }}</td>
          </tr>
          @endforeach
        </tbody>
      </table>
    </div>
    @endif
  </div>
</div>
@endsection
