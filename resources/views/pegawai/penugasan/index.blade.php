@extends('layouts.app')
@section('title', 'Penugasan Tambahan')
@section('page-title', 'Penugasan Tambahan')
@section('page-subtitle', 'Surat tugas dan penugasan yang diterbitkan untuk Anda')

@section('content')
<div class="space-y-4">
    @if($list->isEmpty())
        <div class="bg-white rounded-2xl border border-gray-200 py-16 text-center">
            <svg class="w-12 h-12 text-gray-200 mx-auto mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
            <p class="text-sm text-gray-500">Belum ada penugasan</p>
        </div>
    @else
        <div class="bg-white rounded-2xl border border-gray-200 divide-y divide-gray-50">
            @foreach($list as $item)
            @php
                $jenisMap = ['library_class'=>['Library Class','bg-blue-50 text-blue-700'],'narasumber'=>['Narasumber','bg-purple-50 text-purple-700'],'akreditasi'=>['Akreditasi','bg-amber-50 text-amber-700'],'konsultasi'=>['Konsultasi','bg-green-50 text-green-700'],'surat_tugas'=>['Surat Tugas','bg-gray-100 text-gray-700']];
                [$jenisLabel,$jenisColor] = $jenisMap[$item->jenis] ?? [$item->jenis,'bg-gray-100 text-gray-700'];
            @endphp
            <div class="flex items-center gap-4 px-6 py-4 hover:bg-gray-50/50 transition-colors">
                <div class="w-10 h-10 bg-gray-100 rounded-xl flex items-center justify-center shrink-0">
                    <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                </div>
                <div class="flex-1 min-w-0">
                    <p class="text-sm font-semibold text-gray-900 truncate">{{ $item->judul }}</p>
                    <div class="flex items-center gap-2 mt-1">
                        <span class="text-xs px-2 py-0.5 rounded-full {{ $jenisColor }}">{{ $jenisLabel }}</span>
                        <span class="text-xs text-gray-400">{{ $item->tanggal_pelaksanaan->format('d M Y') }}</span>
                    </div>
                </div>
                <a href="{{ route('pegawai.penugasan.show', $item) }}"
                   class="text-xs px-3 py-1.5 rounded-lg bg-gray-100 text-gray-700 hover:bg-gray-200 transition-colors shrink-0">Detail</a>
            </div>
            @endforeach
        </div>
        <div class="px-1">{{ $list->links() }}</div>
    @endif
</div>
@endsection
