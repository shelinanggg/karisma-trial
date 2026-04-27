@extends('layouts.app')
@section('title', 'Edit Target SKP')
@section('page-title', 'Edit Target SKP')

@section('content')
<div class="max-w-2xl">
  <div class="bg-white rounded-2xl border border-gray-200 p-6">
    <form method="POST" action="{{ route('pegawai.skp.update', $skp) }}" class="space-y-5">
      @csrf @method('PUT')

      {{-- Dropdown Butir --}}
      <div>
        <label class="block text-xs font-medium text-gray-700 mb-1.5">Butir Kegiatan <span class="text-red-500">*</span></label>
        <select name="butir_kegiatan_id" id="butirSelect" required
                class="w-full px-3 py-2.5 rounded-xl border border-gray-200 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 bg-white">
          <option value="">— Pilih —</option>
          @foreach($butirDitugaskan as $penugasan)
            @php $butir = $penugasan->butirKegiatan; @endphp
            @if($butir)
            <option value="{{ $butir->id }}"
                    data-satuan="{{ $butir->satuan_hasil }}"
                    data-keterangan="{{ $butir->keterangan_admin }}"
                    data-ak="{{ $butir->angka_kredit }}"
                    {{ old('butir_kegiatan_id', $skp->butir_kegiatan_id) == $butir->id ? 'selected' : '' }}>
              {{ $butir->kode ? '[' . $butir->kode . '] ' : '' }}{{ $butir->nama }}
            </option>
            @endif
          @endforeach
        </select>
      </div>

      {{-- Info box --}}
      <div id="butirInfo" class="{{ $skp->butirKegiatan ? '' : 'hidden' }} p-4 bg-blue-50 rounded-xl border border-blue-100">
        <p class="text-xs font-semibold text-blue-800 mb-1">Info Butir</p>
        <p id="infoSatuan" class="text-xs text-blue-700">{{ $skp->butirKegiatan ? 'Satuan hasil: ' . $skp->butirKegiatan->satuan_hasil : '' }}</p>
        <p id="infoKeterangan" class="text-xs text-gray-500 mt-1">{{ $skp->butirKegiatan?->keterangan_admin }}</p>
      </div>

      {{-- Uraian --}}
      <div>
        <label class="block text-xs font-medium text-gray-700 mb-1.5">Uraian Kegiatan <span class="text-red-500">*</span></label>
        <textarea name="uraian_kegiatan" rows="3" required
                  class="w-full px-3 py-2.5 rounded-xl border border-gray-200 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 resize-none">{{ old('uraian_kegiatan', $skp->uraian_kegiatan) }}</textarea>
      </div>

      {{-- Target --}}
      <div>
        <label class="block text-xs font-medium text-gray-700 mb-1.5">
          Target <span class="text-red-500">*</span>
          <span id="targetSatuanLabel" class="font-normal text-gray-400 ml-1">{{ $skp->butirKegiatan ? '(' . $skp->butirKegiatan->satuan_hasil . ')' : '' }}</span>
        </label>
        <input type="number" name="target" value="{{ old('target', $skp->target) }}" min="1" required
               class="w-full px-3 py-2.5 rounded-xl border border-gray-200 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
      </div>

      {{-- Keterangan --}}
      <div>
        <label class="block text-xs font-medium text-gray-700 mb-1.5">Keterangan <span class="text-gray-400">(opsional)</span></label>
        <textarea name="keterangan" rows="2"
                  class="w-full px-3 py-2.5 rounded-xl border border-gray-200 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 resize-none">{{ old('keterangan', $skp->keterangan) }}</textarea>
      </div>

      <div class="flex gap-3 justify-end pt-2 border-t border-gray-100">
        <a href="{{ route('pegawai.skp.show', $skp) }}" class="text-sm px-5 py-2.5 rounded-xl border border-gray-200 text-gray-700 hover:bg-gray-50">Batal</a>
        <button type="submit" class="text-sm px-6 py-2.5 bg-blue-700 text-white rounded-xl hover:bg-blue-800 font-medium">Perbarui</button>
      </div>
    </form>
  </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
  const sel = document.getElementById('butirSelect');
  if (!sel) return;
  const info   = document.getElementById('butirInfo');
  const satEl  = document.getElementById('infoSatuan');
  const ketEl  = document.getElementById('infoKeterangan');
  const tLabel = document.getElementById('targetSatuanLabel');
  function update() {
    const opt = sel.options[sel.selectedIndex];
    if (!opt || !opt.value) { info.classList.add('hidden'); tLabel.textContent=''; return; }
    satEl.textContent  = 'Satuan hasil: ' + (opt.dataset.satuan || '');
    tLabel.textContent = opt.dataset.satuan ? '(' + opt.dataset.satuan + ')' : '';
    ketEl.textContent  = opt.dataset.keterangan || '';
    info.classList.remove('hidden');
  }
  sel.addEventListener('change', update);
});
</script>
@endpush
