@extends('layouts.app')
@section('title','Pimpinan Penilai SKP')
@section('page-title','Atur Pimpinan Penilai SKP')
@section('page-subtitle','Tentukan pimpinan yang berwenang menilai dan menyetujui SKP setiap pegawai')

@section('content')
<div class="space-y-5">

  {{-- Tab --}}
  <div class="bg-white rounded-2xl border border-gray-200 p-1 flex gap-1">
    <a href="{{ route('admin.penugasan-skp.index') }}"
       class="text-gray-600 hover:bg-gray-50 text-xs px-4 py-2 rounded-xl font-medium transition-colors">
      Butir per Pegawai
    </a>
    <a href="{{ route('admin.penugasan-skp.pimpinan') }}"
       class="bg-blue-700 text-white text-xs px-4 py-2 rounded-xl font-medium transition-colors">
      Pimpinan Penilai
    </a>
  </div>

  {{-- Info --}}
  <div class="bg-blue-50 border border-blue-100 rounded-2xl p-4 flex items-start gap-3">
    <svg class="w-4 h-4 text-blue-600 mt-0.5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
    </svg>
    <p class="text-xs text-blue-700 leading-relaxed">
      Setiap pegawai dapat memiliki lebih dari satu pimpinan penilai. Pimpinan yang ditugaskan hanya dapat melihat dan menilai SKP dari pegawai yang berada di bawah pengawasannya.
    </p>
  </div>

  {{-- Per Pegawai --}}
  <div class="space-y-3">
    @foreach($pegawaiList as $pegawai)
    @php
      $currentPimpinanIds = $pegawai->pimpinan->pluck('id')->toArray();
    @endphp
    <div class="bg-white rounded-2xl border border-gray-200 p-5">
      <div class="flex items-start gap-4">
        {{-- Avatar --}}
        <div class="w-10 h-10 rounded-xl bg-blue-100 flex items-center justify-center text-blue-700 font-bold text-sm shrink-0">
          {{ strtoupper(substr($pegawai->nama, 0, 1)) }}
        </div>
        {{-- Info pegawai --}}
        <div class="flex-1 min-w-0">
          <p class="text-sm font-bold text-gray-900">{{ $pegawai->nama }}</p>
          <p class="text-xs text-gray-500">{{ $pegawai->jabatan_pustakawan ?? $pegawai->fungsional }} · {{ $pegawai->unit_kerja }}</p>

          {{-- Form assign pimpinan --}}
          <form method="POST" action="{{ route('admin.penugasan-skp.pimpinan.assign') }}" class="mt-3">
            @csrf
            <input type="hidden" name="pegawai_id" value="{{ $pegawai->id }}">

            <p class="text-xs font-medium text-gray-700 mb-2">Pimpinan Penilai:</p>
            <div class="flex flex-wrap gap-3 mb-3">
              @foreach($pimpinanList as $pim)
              <label class="flex items-center gap-2 cursor-pointer">
                <input type="checkbox"
                       name="pimpinan_ids[]"
                       value="{{ $pim->id }}"
                       {{ in_array($pim->id, $currentPimpinanIds) ? 'checked' : '' }}
                       class="w-4 h-4 rounded border-gray-300 text-blue-600">
                <span class="text-sm text-gray-700">{{ $pim->name }}</span>
              </label>
              @endforeach
            </div>

            {{-- Tampilkan pimpinan aktif --}}
            @if($pegawai->pimpinan->isNotEmpty())
            <div class="flex flex-wrap gap-1.5 mb-3">
              @foreach($pegawai->pimpinan as $pim)
              <span class="text-xs px-2.5 py-1 rounded-full bg-blue-50 text-blue-700 border border-blue-100">
                ✓ {{ $pim->name }}
              </span>
              @endforeach
            </div>
            @else
            <p class="text-xs text-amber-600 mb-3">⚠ Belum ada pimpinan penilai yang ditugaskan</p>
            @endif

            <button type="submit"
                    class="text-xs px-4 py-1.5 bg-blue-700 text-white rounded-lg hover:bg-blue-800 transition-colors font-medium">
              Simpan
            </button>
          </form>
        </div>
      </div>
    </div>
    @endforeach
  </div>

</div>
@endsection
