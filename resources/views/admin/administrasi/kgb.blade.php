@extends('layouts.app')
@section('title','Template KGB')
@section('page-title','Template Surat KGB')
@section('content')
<div class="space-y-4">
  <div class="bg-white rounded-2xl border border-gray-200 overflow-hidden">
    <div class="px-6 py-4 border-b border-gray-100"><h3 class="text-sm font-bold text-gray-900">Pegawai dengan KGB Mendekati</h3></div>
    <div class="overflow-x-auto">
      <table class="w-full text-sm">
        <thead class="bg-gray-50 border-b border-gray-100">
          <tr><th class="text-left px-6 py-3 text-xs font-semibold text-gray-600">Nama</th><th class="text-left px-4 py-3 text-xs font-semibold text-gray-600">Golongan</th><th class="text-left px-4 py-3 text-xs font-semibold text-gray-600">Tanggal KGB</th><th class="text-left px-4 py-3 text-xs font-semibold text-gray-600">Proyeksi KGB Berikutnya</th><th class="px-4 py-3 text-xs font-semibold text-gray-600">Aksi</th></tr>
        </thead>
        <tbody class="divide-y divide-gray-50">
          @forelse($pegawaiList as $p)
          <tr class="hover:bg-gray-50/50">
            <td class="px-6 py-3 font-semibold text-gray-900">{{ $p->nama }}</td>
            <td class="px-4 py-3 text-gray-700">{{ $p->golongan }}</td>
            <td class="px-4 py-3 text-gray-700">{{ $p->tanggal_kgb?->format('d M Y') }}</td>
            <td class="px-4 py-3 font-semibold text-blue-700">{{ $p->proyeksi_kgb?->format('d M Y') ?? '-' }}</td>
            <td class="px-4 py-3"><button class="text-xs px-3 py-1.5 rounded-lg bg-green-50 text-green-700 hover:bg-green-100">Generate Draft</button></td>
          </tr>
          @empty<tr><td colspan="5" class="py-10 text-center text-gray-400 text-sm">Tidak ada data</td></tr>
          @endforelse
        </tbody>
      </table>
    </div>
  </div>
</div>
@endsection
