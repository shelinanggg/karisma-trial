@extends('layouts.app')
@section('title','Penugasan Butir SKP — ' . $pegawai->nama)
@section('page-title','Penugasan Butir SKP')
@section('page-subtitle', $pegawai->nama . ' · ' . ($pegawai->jabatan_pustakawan ?? $pegawai->fungsional))

@section('content')
<div class="space-y-5">
  <a href="{{ route('admin.penugasan-skp.index') }}" class="inline-flex items-center gap-1.5 text-sm text-gray-500 hover:text-gray-700">
    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg> Kembali
  </a>

  {{-- Sudah ditugaskan --}}
  @if($assigned->count() > 0)
  <div class="bg-green-50 border border-green-200 rounded-2xl p-4">
    <p class="text-xs font-semibold text-green-800 mb-2">✓ {{ $assigned->count() }} butir kegiatan sudah ditugaskan untuk tahun {{ $tahun }}</p>
    <div class="flex flex-wrap gap-2">
      @foreach($assigned as $a)
      <span class="text-xs px-2.5 py-1 rounded-full bg-white border border-green-200 text-green-700 font-medium">
        {{ $a->butirKegiatan?->kode ? '[' . $a->butirKegiatan->kode . '] ' : '' }}{{ $a->butirKegiatan?->nama }}
      </span>
      @endforeach
    </div>
  </div>
  @endif

  <form method="POST" action="{{ route('admin.penugasan-skp.assign', $pegawai) }}" id="assignForm">
    @csrf
    <div class="bg-white rounded-2xl border border-gray-200 overflow-hidden">
      <div class="px-6 py-4 border-b border-gray-100 flex items-center justify-between">
        <div>
          <h3 class="text-sm font-bold text-gray-900">Pilih Butir Kegiatan yang Ditugaskan</h3>
          <p class="text-xs text-gray-500 mt-0.5">Centang butir kegiatan yang wajib dilakukan oleh pegawai ini</p>
        </div>
        <div class="flex items-center gap-3">
          <select name="tahun" class="text-sm px-3 py-2 rounded-xl border border-gray-200 focus:outline-none" onchange="document.getElementById('assignForm').submit()">
            @foreach(range(now()->year, now()->year - 2) as $y)
              <option value="{{ $y }}" {{ $y == $tahun ? 'selected' : '' }}>{{ $y }}</option>
            @endforeach
          </select>
          <button type="submit" class="text-sm px-5 py-2 bg-blue-700 text-white rounded-xl hover:bg-blue-800 font-medium">
            Simpan Penugasan
          </button>
        </div>
      </div>

      @php
        $grouped = $available->groupBy('fungsional');
        $groupOrder = ['Pustakawan', 'Arsiparis', 'Fungsional Umum', 'Semua'];
      @endphp

      <div class="p-6 space-y-6">
        @foreach($groupOrder as $grp)
          @if($grouped->has($grp))
          <div>
            <h4 class="text-xs font-bold text-gray-500 uppercase tracking-wider mb-3">
              {{ $grp === 'Semua' ? 'Umum (Semua Fungsional)' : $grp }}
            </h4>
            <div class="space-y-2">
              @foreach($grouped[$grp] as $butir)
              @php $isChecked = in_array($butir->id, $assignedIds); @endphp
              <label class="flex items-start gap-3 p-3 rounded-xl border {{ $isChecked ? 'border-blue-200 bg-blue-50' : 'border-gray-100 bg-gray-50 hover:bg-gray-100' }} cursor-pointer transition-colors group">
                <input type="checkbox" name="butir_kegiatan_ids[]" value="{{ $butir->id }}"
                       {{ $isChecked ? 'checked' : '' }}
                       class="w-4 h-4 rounded border-gray-300 text-blue-600 mt-0.5 shrink-0"
                       onchange="this.closest('label').classList.toggle('border-blue-200',this.checked); this.closest('label').classList.toggle('bg-blue-50',this.checked); this.closest('label').classList.toggle('border-gray-100',!this.checked); this.closest('label').classList.toggle('bg-gray-50',!this.checked)">
                <div class="flex-1 min-w-0">
                  <div class="flex items-center gap-2 flex-wrap">
                    @if($butir->kode)
                      <span class="font-mono text-xs px-1.5 py-0.5 rounded bg-gray-200 text-gray-600">{{ $butir->kode }}</span>
                    @endif
                    <p class="text-sm font-medium text-gray-900">{{ $butir->nama }}</p>
                  </div>
                  <div class="flex items-center gap-3 mt-1">
                    <span class="text-xs text-gray-500">Satuan: <strong>{{ $butir->satuan_hasil }}</strong></span>
                    @if($butir->angka_kredit > 0)
                      <span class="text-xs text-purple-600 font-medium">AK: {{ number_format($butir->angka_kredit, 3) }}</span>
                    @endif
                  </div>
                  @if($butir->keterangan_admin)
                    <p class="text-xs text-gray-400 mt-0.5 line-clamp-1">{{ $butir->keterangan_admin }}</p>
                  @endif
                </div>
                {{-- Target saran --}}
                <div class="shrink-0 text-right" style="min-width:100px">
                  <label class="text-xs text-gray-400 block mb-1">Target saran</label>
                  <input type="number" name="target_defaults[{{ $butir->id }}]"
                         value="{{ $assigned->where('butir_kegiatan_id',$butir->id)->first()?->target_default ?? 0 }}"
                         min="0" placeholder="0"
                         class="w-24 px-2 py-1 text-xs rounded-lg border border-gray-200 focus:outline-none focus:ring-1 focus:ring-blue-400 text-right"
                         onclick="event.stopPropagation()">
                </div>
              </label>
              @endforeach
            </div>
          </div>
          @endif
        @endforeach
      </div>

      <div class="px-6 py-4 border-t border-gray-100 flex justify-end">
        <button type="submit" class="text-sm px-6 py-2.5 bg-blue-700 text-white rounded-xl hover:bg-blue-800 font-medium">
          Simpan Penugasan
        </button>
      </div>
    </div>
  </form>
</div>
@endsection
