@extends('layouts.app')
@section('title', 'Master Butir Kegiatan')
@section('page-title', 'Master Butir Kegiatan')
@section('page-subtitle', 'Daftar butir kegiatan SKP yang dapat dipilih oleh pegawai')

@section('content')
<div class="space-y-5">

    {{-- Toolbar --}}
    <div class="flex flex-col sm:flex-row gap-3 items-start sm:items-center justify-between">
        <form method="GET" class="flex items-center gap-2 flex-wrap">
            <div class="flex items-center gap-2 bg-white border border-gray-200 rounded-xl px-3">
                <svg class="w-4 h-4 text-gray-400 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari nama atau kode..."
                       class="py-2.5 text-sm bg-transparent focus:outline-none placeholder-gray-400 w-52">
            </div>
            <select name="fungsional" class="text-sm px-3 py-2.5 rounded-xl border border-gray-200 bg-white focus:outline-none">
                <option value="">Semua Fungsional</option>
                @foreach(['Pustakawan','Arsiparis','Fungsional Umum','Semua'] as $f)
                    <option value="{{ $f }}" {{ request('fungsional')===$f?'selected':'' }}>{{ $f }}</option>
                @endforeach
            </select>
            <select name="status" class="text-sm px-3 py-2.5 rounded-xl border border-gray-200 bg-white focus:outline-none">
                <option value="">Semua Status</option>
                <option value="aktif" {{ request('status')==='aktif'?'selected':'' }}>Aktif</option>
                <option value="nonaktif" {{ request('status')==='nonaktif'?'selected':'' }}>Nonaktif</option>
            </select>
            <button type="submit" class="text-sm px-4 py-2.5 bg-gray-100 rounded-xl text-gray-700 hover:bg-gray-200">Filter</button>
        </form>
        <a href="{{ route('admin.butir-kegiatan.create') }}"
           class="flex items-center gap-2 text-sm px-4 py-2.5 bg-blue-700 text-white rounded-xl hover:bg-blue-800 font-medium shrink-0">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
            Tambah Butir Kegiatan
        </a>
    </div>

    {{-- Stats --}}
    <div class="grid grid-cols-2 sm:grid-cols-4 gap-3">
        @php
        $total  = \App\Models\ButirKegiatan::count();
        $aktif  = \App\Models\ButirKegiatan::where('is_active',true)->count();
        $pusta  = \App\Models\ButirKegiatan::whereIn('fungsional',['Pustakawan','Semua'])->count();
        $semua  = \App\Models\ButirKegiatan::where('fungsional','Semua')->count();
        @endphp
        @foreach([['Total Butir',$total,'blue'],['Aktif',$aktif,'green'],['Untuk Pustakawan',$pusta,'purple'],['Untuk Semua',$semua,'amber']] as [$label,$val,$color])
        <div class="bg-white rounded-xl border border-{{ $color }}-100 px-4 py-3 flex items-center justify-between">
            <p class="text-xs text-gray-500">{{ $label }}</p>
            <p class="text-2xl font-bold text-{{ $color }}-600">{{ $val }}</p>
        </div>
        @endforeach
    </div>

    {{-- Table --}}
    <div class="bg-white rounded-2xl border border-gray-200 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead class="bg-gray-50 border-b border-gray-100">
                    <tr>
                        <th class="text-left px-4 py-3 text-xs font-semibold text-gray-600 w-16">Kode</th>
                        <th class="text-left px-4 py-3 text-xs font-semibold text-gray-600">Nama Butir Kegiatan</th>
                        <th class="text-left px-4 py-3 text-xs font-semibold text-gray-600">Satuan</th>
                        <th class="text-left px-4 py-3 text-xs font-semibold text-gray-600">Fungsional</th>
                        <th class="text-right px-4 py-3 text-xs font-semibold text-gray-600">AK</th>
                        <th class="text-center px-4 py-3 text-xs font-semibold text-gray-600">Status</th>
                        <th class="px-4 py-3 text-xs font-semibold text-gray-600">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-50">
                    @forelse($list as $item)
                    @php
                    $fColor=['Pustakawan'=>'bg-blue-50 text-blue-700','Arsiparis'=>'bg-purple-50 text-purple-700','Fungsional Umum'=>'bg-amber-50 text-amber-700','Semua'=>'bg-gray-100 text-gray-700'];
                    @endphp
                    <tr class="hover:bg-gray-50/50 transition-colors">
                        <td class="px-4 py-4">
                            <span class="font-mono text-xs text-gray-500">{{ $item->kode ?? '—' }}</span>
                        </td>
                        <td class="px-4 py-4">
                            <p class="font-medium text-gray-900 leading-snug">{{ $item->nama }}</p>
                            @if($item->keterangan_admin)
                                <p class="text-xs text-gray-400 mt-0.5 truncate max-w-xs">{{ $item->keterangan_admin }}</p>
                            @endif
                        </td>
                        <td class="px-4 py-4 text-gray-600">{{ $item->satuan_hasil }}</td>
                        <td class="px-4 py-4">
                            <span class="text-xs px-2.5 py-1 rounded-full font-medium {{ $fColor[$item->fungsional]??'bg-gray-100 text-gray-700' }}">
                                {{ $item->fungsional }}
                            </span>
                        </td>
                        <td class="px-4 py-4 text-right">
                            @if($item->angka_kredit > 0)
                                <span class="text-xs font-semibold text-purple-700">{{ number_format($item->angka_kredit, 2) }}</span>
                            @else
                                <span class="text-xs text-gray-400">—</span>
                            @endif
                        </td>
                        <td class="px-4 py-4 text-center">
                            <form method="POST" action="{{ route('admin.butir-kegiatan.update', $item) }}" class="inline">
                                @csrf @method('PUT')
                                <input type="hidden" name="nama" value="{{ $item->nama }}">
                                <input type="hidden" name="satuan_hasil" value="{{ $item->satuan_hasil }}">
                                <input type="hidden" name="fungsional" value="{{ $item->fungsional }}">
                                <input type="hidden" name="is_active" value="{{ $item->is_active ? '0' : '1' }}">
                                <button type="submit"
                                        class="text-xs px-2.5 py-1 rounded-full font-medium cursor-pointer {{ $item->is_active ? 'bg-green-50 text-green-700 hover:bg-green-100' : 'bg-red-50 text-red-600 hover:bg-red-100' }}">
                                    {{ $item->is_active ? 'Aktif' : 'Nonaktif' }}
                                </button>
                            </form>
                        </td>
                        <td class="px-4 py-4">
                            <div class="flex items-center gap-1.5">
                                <a href="{{ route('admin.butir-kegiatan.edit', $item) }}"
                                   class="text-xs px-2.5 py-1.5 rounded-lg bg-blue-50 text-blue-700 hover:bg-blue-100">Edit</a>
                                <form method="POST" action="{{ route('admin.butir-kegiatan.destroy', $item) }}" data-confirm="Hapus butir kegiatan ini?">
                                    @csrf @method('DELETE')
                                    <button class="text-xs px-2.5 py-1.5 rounded-lg bg-red-50 text-red-600 hover:bg-red-100">Hapus</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="py-16 text-center">
                            <svg class="w-12 h-12 text-gray-200 mx-auto mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/></svg>
                            <p class="text-sm text-gray-500">Belum ada butir kegiatan</p>
                            <a href="{{ route('admin.butir-kegiatan.create') }}" class="mt-2 inline-flex text-sm text-blue-600 hover:underline">Tambah sekarang →</a>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="px-6 py-4 border-t border-gray-100 flex items-center justify-between">
            <p class="text-xs text-gray-500">{{ $list->total() }} butir kegiatan</p>
            {{ $list->links() }}
        </div>
    </div>

</div>
@endsection
