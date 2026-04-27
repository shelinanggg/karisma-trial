@extends('layouts.app')
@section('title','Jadwal Kerja')
@section('page-title','Manajemen Jadwal Kerja')
@section('content')
<div class="space-y-5">
  <div class="flex items-center justify-between flex-wrap gap-3">
    <form method="GET" class="flex items-center gap-2">
      <select name="bulan" class="text-sm px-3 py-2 rounded-xl border border-gray-200 focus:outline-none">
        @foreach(range(1,12) as $m)
        <option value="{{ $m }}" {{ $m==$bulan?'selected':'' }}>{{ \Carbon\Carbon::create()->month($m)->translatedFormat('F') }}</option>
        @endforeach
      </select>
      <select name="tahun" class="text-sm px-3 py-2 rounded-xl border border-gray-200 focus:outline-none">
        @foreach(range(now()->year,now()->year-2) as $y)
        <option value="{{ $y }}" {{ $y==$tahun?'selected':'' }}>{{ $y }}</option>
        @endforeach
      </select>
      <select name="jenis" class="text-sm px-3 py-2 rounded-xl border border-gray-200 focus:outline-none">
        <option value="">Semua Shift</option>
        @foreach(['pagi','siang','malam','sabtu','jumat'] as $j)
        <option value="{{ $j }}" {{ request('jenis')===$j?'selected':'' }}>{{ ucfirst($j) }}</option>
        @endforeach
      </select>
      <button type="submit" class="text-sm px-4 py-2 bg-gray-100 rounded-xl text-gray-700 hover:bg-gray-200">Filter</button>
    </form>
    <div class="flex gap-2">
      <a href="{{ route('admin.jadwal.kalender', request()->query()) }}" class="text-sm px-4 py-2 rounded-xl border border-gray-200 text-gray-700 hover:bg-gray-50">Lihat Kalender</a>
      <a href="{{ route('admin.jadwal.create') }}" class="flex items-center gap-2 text-sm px-4 py-2.5 bg-blue-700 text-white rounded-xl hover:bg-blue-800 font-medium">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg> Tambah Jadwal
      </a>
    </div>
  </div>
  <div class="bg-white rounded-2xl border border-gray-200 overflow-hidden">
    <div class="overflow-x-auto">
      <table class="w-full text-sm">
        <thead class="bg-gray-50 border-b border-gray-100">
          <tr>
            <th class="text-left px-6 py-3 text-xs font-semibold text-gray-600">Pegawai</th>
            <th class="text-left px-4 py-3 text-xs font-semibold text-gray-600">Tanggal</th>
            <th class="text-left px-4 py-3 text-xs font-semibold text-gray-600">Shift</th>
            <th class="text-left px-4 py-3 text-xs font-semibold text-gray-600">Jam</th>
            <th class="px-4 py-3 text-xs font-semibold text-gray-600">Aksi</th>
          </tr>
        </thead>
        <tbody class="divide-y divide-gray-50">
          @php $shiftColors=['pagi'=>'bg-yellow-50 text-yellow-800','siang'=>'bg-blue-50 text-blue-800','malam'=>'bg-indigo-50 text-indigo-800','sabtu'=>'bg-purple-50 text-purple-800','jumat'=>'bg-green-50 text-green-800']; @endphp
          @forelse($jadwal as $j)
          <tr class="hover:bg-gray-50/50">
            <td class="px-6 py-3 font-semibold text-gray-900">{{ $j->pegawai->nama }}</td>
            <td class="px-4 py-3 text-gray-700">{{ $j->tanggal->format('D, d M Y') }}</td>
            <td class="px-4 py-3"><span class="text-xs px-2.5 py-1 rounded-full font-medium {{ $shiftColors[$j->jenis_shift] ?? 'bg-gray-100 text-gray-700' }}">{{ ucfirst($j->jenis_shift) }}</span></td>
            <td class="px-4 py-3 text-gray-600">{{ $j->jam_mulai ? $j->jam_mulai.' – '.$j->jam_selesai : '-' }}</td>
            <td class="px-4 py-3">
              <div class="flex gap-1.5">
                <a href="{{ route('admin.jadwal.edit', $j) }}" class="text-xs px-2.5 py-1.5 rounded-lg bg-blue-50 text-blue-700 hover:bg-blue-100">Edit</a>
                <form method="POST" action="{{ route('admin.jadwal.destroy', $j) }}" data-confirm="Hapus jadwal ini?">@csrf @method('DELETE')
                  <button class="text-xs px-2.5 py-1.5 rounded-lg bg-red-50 text-red-600 hover:bg-red-100">Hapus</button>
                </form>
              </div>
            </td>
          </tr>
          @empty
          <tr><td colspan="5" class="py-10 text-center text-gray-400 text-sm">Tidak ada jadwal</td></tr>
          @endforelse
        </tbody>
      </table>
    </div>
  </div>
</div>
@endsection
