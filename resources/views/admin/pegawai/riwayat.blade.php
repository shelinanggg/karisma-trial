@extends('layouts.app')
@section('title','Riwayat Pegawai')
@section('page-title','Riwayat Karier')
@section('content')
<div class="space-y-5 max-w-3xl">
  <a href="{{ route('admin.pegawai.show', $pegawai) }}" class="inline-flex items-center gap-1.5 text-sm text-gray-500 hover:text-gray-700">
    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg> Kembali ke {{ $pegawai->nama }}
  </a>
  @foreach([['Riwayat Jabatan',$pegawai->riwayatJabatan,['Jabatan','Unit Kerja','TMT']],['Riwayat Kepangkatan',$pegawai->riwayatKepangkatan,['Pangkat','Golongan','TMT']],['Riwayat KGB',$pegawai->riwayatKgb,['TMT KGB','Gaji Pokok']]] as [$title,$items,$headers])
  <div class="bg-white rounded-2xl border border-gray-200 overflow-hidden">
    <div class="px-6 py-4 border-b border-gray-100"><h3 class="text-sm font-bold text-gray-900">{{ $title }}</h3></div>
    @if($items->isEmpty())
      <div class="py-8 text-center text-sm text-gray-400">Belum ada data</div>
    @else
    <table class="w-full text-sm">
      <thead class="bg-gray-50 border-b border-gray-100">
        <tr>@foreach($headers as $h)<th class="text-left px-6 py-3 text-xs font-semibold text-gray-600">{{ $h }}</th>@endforeach</tr>
      </thead>
      <tbody class="divide-y divide-gray-50">
        @foreach($items as $item)
        <tr class="hover:bg-gray-50/50">
          @if($title === 'Riwayat Jabatan')
            <td class="px-6 py-3 font-medium text-gray-900">{{ $item->jabatan }}</td>
            <td class="px-6 py-3 text-gray-600">{{ $item->unit_kerja }}</td>
            <td class="px-6 py-3 text-gray-600">{{ $item->tmt_jabatan?->format('d M Y') }}</td>
          @elseif($title === 'Riwayat Kepangkatan')
            <td class="px-6 py-3 font-medium text-gray-900">{{ $item->pangkat }}</td>
            <td class="px-6 py-3 text-gray-600">{{ $item->golongan }}</td>
            <td class="px-6 py-3 text-gray-600">{{ $item->tmt_kepangkatan?->format('d M Y') }}</td>
          @else
            <td class="px-6 py-3 font-medium text-gray-900">{{ $item->tmt_kgb?->format('d M Y') }}</td>
            <td class="px-6 py-3 text-gray-600">{{ $item->gaji_pokok ? 'Rp '.number_format($item->gaji_pokok,0,',','.') : '-' }}</td>
          @endif
        </tr>
        @endforeach
      </tbody>
    </table>
    @endif
  </div>
  @endforeach
</div>
@endsection
