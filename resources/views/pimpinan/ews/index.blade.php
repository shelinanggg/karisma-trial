@extends('layouts.app')
@section('title','Early Warning System')
@section('page-title','Early Warning System')
@section('page-subtitle','Peringatan otomatis administrasi kepegawaian — 3 bulan sebelum jatuh tempo')

@section('content')
<div class="space-y-5">

  {{-- Stats --}}
  <div class="grid grid-cols-2 sm:grid-cols-4 gap-4">
    @php
    $cards = [
      ['label'=>'Kenaikan Jabatan','count'=>$stats['kenaikan_jabatan'],'route'=>'pimpinan.ews.kenaikan-jabatan','color'=>'blue','desc'=>'AK ≥ 90% dari syarat'],
      ['label'=>'Kenaikan Pangkat','count'=>$stats['kenaikan_pangkat'],'route'=>'pimpinan.ews.kenaikan-pangkat','color'=>'purple','desc'=>'≥ 3 th 9 bln di pangkat'],
      ['label'=>'KGB Mendekati','count'=>$stats['kgb'],'route'=>'pimpinan.ews.kgb','color'=>'amber','desc'=>'Dalam 3 bulan ke depan'],
      ['label'=>'Mendekati Pensiun','count'=>$stats['pensiun'],'route'=>'pimpinan.ews.pensiun','color'=>'red','desc'=>'Dalam 3 bulan ke depan'],
    ];
    @endphp
    @foreach($cards as $card)
    <a href="{{ route($card['route']) }}"
       class="bg-white rounded-2xl border border-{{ $card['color'] }}-100 p-5 hover:shadow-md transition-all group">
      <div class="flex items-start justify-between">
        <div>
          <p class="text-xs text-gray-500">{{ $card['label'] }}</p>
          <p class="text-4xl font-bold text-{{ $card['color'] }}-600 mt-1">{{ $card['count'] }}</p>
          <p class="text-xs text-gray-400 mt-1">{{ $card['desc'] }}</p>
        </div>
        @if($card['count'] > 0)
          <span class="w-2.5 h-2.5 rounded-full bg-{{ $card['color'] }}-500 mt-1 animate-pulse"></span>
        @endif
      </div>
    </a>
    @endforeach
  </div>

  {{-- Info 3 bulan --}}
  <div class="bg-amber-50 border border-amber-200 rounded-2xl p-4 flex items-start gap-3">
    <svg class="w-4 h-4 text-amber-600 mt-0.5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
    <p class="text-xs text-amber-700 leading-relaxed">
      Sistem ini memberikan <strong>peringatan 3 bulan sebelum</strong> tanggal jatuh tempo untuk memberikan waktu persiapan administrasi yang cukup.
    </p>
  </div>

  {{-- Quick nav --}}
  <div class="bg-white rounded-2xl border border-gray-200 p-6">
    <h3 class="text-sm font-bold text-gray-900 mb-4">Menu EWS</h3>
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-3">
      @foreach([
        ['Monitoring Kenaikan Jabatan','pimpinan.ews.kenaikan-jabatan','Angka kredit mendekati syarat kenaikan','blue'],
        ['Monitoring Kenaikan Pangkat','pimpinan.ews.kenaikan-pangkat','Hampir 4 tahun di pangkat saat ini','purple'],
        ['Monitoring KGB','pimpinan.ews.kgb','KGB jatuh tempo dalam 3 bulan ke depan','amber'],
        ['Monitoring Pensiun','pimpinan.ews.pensiun','Pensiun dalam 3 bulan s.d. 5 tahun','red'],
        ['Monitoring Disiplin','pimpinan.ews.disiplin','Keterlambatan dan ketidakhadiran','gray'],
      ] as [$label,$route,$desc,$color])
      <a href="{{ route($route) }}"
         class="flex items-start gap-3 p-4 rounded-xl border border-gray-100 hover:bg-{{ $color }}-50 hover:border-{{ $color }}-200 transition-all group">
        <div class="w-8 h-8 rounded-lg bg-{{ $color }}-50 flex items-center justify-center shrink-0 group-hover:bg-{{ $color }}-100">
          <svg class="w-4 h-4 text-{{ $color }}-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
        </div>
        <div>
          <p class="text-sm font-semibold text-gray-900">{{ $label }}</p>
          <p class="text-xs text-gray-500 mt-0.5">{{ $desc }}</p>
        </div>
      </a>
      @endforeach
    </div>
  </div>

</div>
@endsection
