@extends('layouts.app')
@section('title','EWS – Disiplin')
@section('page-title','Monitoring Disiplin Kerja')

@section('content')
<div class="space-y-4">
  <a href="{{ route('pimpinan.ews') }}" class="inline-flex items-center gap-1.5 text-sm text-gray-500 hover:text-gray-700">
    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg> Kembali ke EWS
  </a>
  <div class="bg-white rounded-2xl border border-gray-200 p-6">
    <div class="flex items-center gap-3 mb-4">
      <div class="w-10 h-10 rounded-xl bg-amber-50 flex items-center justify-center">
        <svg class="w-5 h-5 text-amber-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
      </div>
      <div>
        <h3 class="text-sm font-bold text-gray-900">Integrasi Presensi</h3>
        <p class="text-xs text-gray-500">Monitoring disiplin memerlukan integrasi dengan sistem presensi UNAIR</p>
      </div>
    </div>
    <div class="p-4 bg-blue-50 rounded-xl border border-blue-100">
      <p class="text-xs font-semibold text-blue-800 mb-1">Sistem yang dapat diintegrasikan:</p>
      <ul class="space-y-1 text-xs text-blue-700">
        <li>• AILIS — <a href="https://ailis.lib.unair.ac.id/" target="_blank" class="underline">ailis.lib.unair.ac.id</a></li>
        <li>• Sistem Presensi UNAIR (fingerprint / face recognition)</li>
        <li>• Integrasi via Modul Integrasi Sistem (API)</li>
      </ul>
    </div>
    <div class="mt-5 overflow-x-auto">
      <table class="w-full text-sm">
        <thead class="bg-gray-50 border-b border-gray-100">
          <tr><th class="text-left px-4 py-3 text-xs font-semibold text-gray-600">Pegawai</th><th class="text-left px-4 py-3 text-xs font-semibold text-gray-600">Unit Kerja</th><th class="text-center px-4 py-3 text-xs font-semibold text-gray-600">Keterlambatan</th><th class="text-center px-4 py-3 text-xs font-semibold text-gray-600">Tidak Hadir</th><th class="text-center px-4 py-3 text-xs font-semibold text-gray-600">Ijin/Cuti</th></tr>
        </thead>
        <tbody class="divide-y divide-gray-50">
          @foreach($pegawai as $p)
          <tr class="hover:bg-gray-50/50">
            <td class="px-4 py-3 font-semibold text-gray-900">{{ $p->nama }}</td>
            <td class="px-4 py-3 text-gray-600 text-xs">{{ $p->unit_kerja }}</td>
            <td class="px-4 py-3 text-center"><span class="text-xs px-2 py-1 rounded-full bg-gray-100 text-gray-500">—</span></td>
            <td class="px-4 py-3 text-center"><span class="text-xs px-2 py-1 rounded-full bg-gray-100 text-gray-500">—</span></td>
            <td class="px-4 py-3 text-center"><span class="text-xs px-2 py-1 rounded-full bg-gray-100 text-gray-500">—</span></td>
          </tr>
          @endforeach
        </tbody>
      </table>
    </div>
  </div>
</div>
@endsection
