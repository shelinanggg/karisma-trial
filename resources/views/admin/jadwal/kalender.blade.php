@extends('layouts.app')
@section('title','Kalender Jadwal')
@section('page-title','Kalender Jadwal Pegawai')
@section('content')
<div class="space-y-4">
  <div class="flex items-center justify-between">
    <form method="GET" class="flex gap-2">
      <select name="bulan" class="text-sm px-3 py-2 rounded-xl border border-gray-200">
        @foreach(range(1,12) as $m)<option value="{{ $m }}" {{ $m==$bulan?'selected':'' }}>{{ \Carbon\Carbon::create()->month($m)->translatedFormat('F') }}</option>@endforeach
      </select>
      <select name="tahun" class="text-sm px-3 py-2 rounded-xl border border-gray-200">
        @foreach(range(now()->year,now()->year-2) as $y)<option value="{{ $y }}" {{ $y==$tahun?'selected':'' }}>{{ $y }}</option>@endforeach
      </select>
      <button type="submit" class="text-sm px-4 py-2 bg-gray-100 rounded-xl">Tampilkan</button>
    </form>
    <a href="{{ route('admin.jadwal.index') }}" class="text-sm px-4 py-2 rounded-xl border border-gray-200 text-gray-700 hover:bg-gray-50">Lihat Tabel</a>
  </div>
  <div class="bg-white rounded-2xl border border-gray-200 p-6">
    <h3 class="text-sm font-bold text-gray-900 mb-4">{{ \Carbon\Carbon::create($tahun,$bulan,1)->translatedFormat('F Y') }}</h3>
    <div class="grid grid-cols-7 gap-px bg-gray-100 rounded-xl overflow-hidden">
      @foreach(['Min','Sen','Sel','Rab','Kam','Jum','Sab'] as $day)
      <div class="bg-gray-50 text-center text-xs font-semibold text-gray-500 py-2">{{ $day }}</div>
      @endforeach
      @for($i=0; $i<$firstDay; $i++)
      <div class="bg-white p-2 min-h-[80px]"></div>
      @endfor
      @for($d=1; $d<=$daysInMonth; $d++)
        @php $dateKey = sprintf('%04d-%02d-%02d',$tahun,$bulan,$d); $dayJadwal = $jadwal[$dateKey] ?? collect(); @endphp
        <div class="bg-white p-2 min-h-[80px] {{ $d==now()->day && $bulan==now()->month && $tahun==now()->year ? 'ring-2 ring-blue-400 ring-inset' : '' }}">
          <p class="text-xs font-semibold text-gray-700 mb-1">{{ $d }}</p>
          @foreach($dayJadwal->take(3) as $j)
          @php $c=['pagi'=>'bg-yellow-100 text-yellow-800','siang'=>'bg-blue-100 text-blue-800','malam'=>'bg-indigo-100 text-indigo-800','sabtu'=>'bg-purple-100 text-purple-800','jumat'=>'bg-green-100 text-green-800']; @endphp
          <div class="text-xs px-1.5 py-0.5 rounded {{ $c[$j->jenis_shift]??'bg-gray-100 text-gray-700' }} truncate mb-0.5" title="{{ $j->pegawai->nama }}">{{ $j->pegawai->nama }}</div>
          @endforeach
          @if($dayJadwal->count()>3)<p class="text-xs text-gray-400">+{{ $dayJadwal->count()-3 }} lagi</p>@endif
        </div>
      @endfor
    </div>
  </div>
</div>
@endsection
