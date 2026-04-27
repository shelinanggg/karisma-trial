@extends('layouts.app')
@section('title','Library Class')
@section('page-title','Library Class')
@section('content')
<div class="space-y-4">
  <div class="bg-white rounded-2xl border border-gray-200 p-1 flex gap-1 flex-wrap">
    @php $tabs=[['Semua','admin.penugasan.index'],['Library Class','admin.penugasan.library-class'],['Narasumber','admin.penugasan.narasumber'],['Akreditasi','admin.penugasan.akreditasi'],['Konsultasi','admin.penugasan.konsultasi']]; @endphp
    @foreach($tabs as [$label,$route])
    <a href="{{ route($route) }}" class="{{ request()->routeIs($route) ? 'bg-blue-700 text-white' : 'text-gray-600 hover:bg-gray-50' }} text-xs px-4 py-2 rounded-xl font-medium transition-colors">{{$label}}</a>
    @endforeach
  </div>
  <div class="bg-white rounded-2xl border border-gray-200 overflow-hidden">
    <div class="overflow-x-auto">
      <table class="w-full text-sm">
        <thead class="bg-gray-50 border-b border-gray-100">
          <tr><th class="text-left px-6 py-3 text-xs font-semibold text-gray-600">Judul</th><th class="text-left px-4 py-3 text-xs font-semibold text-gray-600">Pegawai</th><th class="text-left px-4 py-3 text-xs font-semibold text-gray-600">Tanggal</th><th class="text-left px-4 py-3 text-xs font-semibold text-gray-600">Institusi</th></tr>
        </thead>
        <tbody class="divide-y divide-gray-50">
          @forelse($list as $item)
          <tr class="hover:bg-gray-50/50"><td class="px-6 py-3 font-medium text-gray-900">{{$item->judul}}</td><td class="px-4 py-3 text-gray-700">{{$item->pegawai->nama}}</td><td class="px-4 py-3 text-gray-600">{{$item->tanggal_pelaksanaan->format('d M Y')}}</td><td class="px-4 py-3 text-gray-500">{{$item->nama_institusi??'-'}}</td></tr>
          @empty<tr><td colspan="4" class="py-10 text-center text-gray-400 text-sm">Belum ada data</td></tr>@endforelse
        </tbody>
      </table>
    </div>
    <div class="px-6 py-4 border-t border-gray-100">{{ $list->links() }}</div>
  </div>
</div>
@endsection
