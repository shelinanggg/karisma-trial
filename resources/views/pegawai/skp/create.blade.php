@extends('layouts.app')
@section('title', 'Tambah Target SKP')
@section('page-title', 'Tambah Target SKP')
@section('page-subtitle', 'Pilih butir kegiatan yang ditugaskan, lalu isi uraian dan target')

@section('content')
<div class="max-w-2xl">
  <div class="bg-white rounded-2xl border border-gray-200 p-6">

    @if($butirTersedia->isEmpty())
      <div class="py-10 text-center">
        <svg class="w-12 h-12 text-gray-200 mx-auto mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
        </svg>
        <p class="text-sm font-semibold text-gray-600">Semua butir kegiatan sudah diisi</p>
        <p class="text-xs text-gray-400 mt-1">Semua butir yang ditugaskan untuk tahun {{ $tahun }} sudah memiliki target SKP</p>
        <a href="{{ route('pegawai.skp.index') }}" class="mt-3 inline-flex text-sm text-blue-600 hover:underline">← Kembali ke daftar SKP</a>
      </div>
    @else
    <form method="POST" action="{{ route('pegawai.skp.store') }}" class="space-y-5">
      @csrf

      {{-- Tahun --}}
      <div>
        <label class="block text-xs font-medium text-gray-700 mb-1.5">Tahun <span class="text-red-500">*</span></label>
        <select name="tahun" id="tahunSelect" class="w-full px-3 py-2.5 rounded-xl border border-gray-200 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
          @foreach(range(now()->year, now()->year - 3) as $y)
            <option value="{{ $y }}" {{ old('tahun', $tahun) == $y ? 'selected' : '' }}>{{ $y }}</option>
          @endforeach
        </select>
      </div>

      {{-- Dropdown Butir yang Ditugaskan --}}
      <div>
        <label class="block text-xs font-medium text-gray-700 mb-1.5">
          Butir Kegiatan <span class="text-red-500">*</span>
          <span class="font-normal text-gray-400 ml-1">({{ $butirTersedia->count() }} tersedia)</span>
        </label>
        <select name="butir_kegiatan_id" id="butirSelect" required
                class="w-full px-3 py-2.5 rounded-xl border border-gray-200 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 bg-white">
          <option value="">— Pilih Butir Kegiatan —</option>
          @foreach($butirTersedia as $penugasan)
            @php $butir = $penugasan->butirKegiatan; @endphp
            @if($butir)
            <option value="{{ $butir->id }}"
                    data-satuan="{{ $butir->satuan_hasil }}"
                    data-keterangan="{{ $butir->keterangan_admin }}"
                    data-ak="{{ $butir->angka_kredit }}"
                    data-target="{{ $penugasan->target_default }}"
                    data-catatan="{{ $penugasan->catatan }}"
                    {{ old('butir_kegiatan_id', request('butir_id')) == $butir->id ? 'selected' : '' }}>
              {{ $butir->kode ? '[' . $butir->kode . '] ' : '' }}{{ $butir->nama }}
            </option>
            @endif
          @endforeach
        </select>
      </div>

      {{-- Info box (muncul saat pilih butir) --}}
      <div id="butirInfo" class="hidden p-4 bg-blue-50 rounded-xl border border-blue-100 space-y-1.5">
        <p class="text-xs font-semibold text-blue-800">Informasi Butir Kegiatan</p>
        <p id="infoSatuan" class="text-xs text-blue-700"></p>
        <p id="infoAk" class="text-xs text-blue-700 hidden"></p>
        <p id="infoCatatan" class="text-xs text-blue-600 leading-relaxed hidden"></p>
        <p id="infoKeterangan" class="text-xs text-gray-500 italic hidden"></p>
      </div>

      {{-- Uraian Kegiatan --}}
      <div>
        <label class="block text-xs font-medium text-gray-700 mb-1.5">
          Uraian Kegiatan <span class="text-red-500">*</span>
        </label>
        <textarea name="uraian_kegiatan" id="uraianInput" rows="3" required
                  placeholder="Jelaskan secara spesifik kegiatan yang akan Anda lakukan. Contoh: Memberikan layanan referensi kepada mahasiswa FK terkait pencarian jurnal ilmiah internasional..."
                  class="w-full px-3 py-2.5 rounded-xl border border-gray-200 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 resize-none">{{ old('uraian_kegiatan') }}</textarea>
        <p class="text-xs text-gray-400 mt-1">Uraikan kegiatan Anda secara spesifik sesuai butir yang dipilih</p>
      </div>

      {{-- Target --}}
      <div>
        <label class="block text-xs font-medium text-gray-700 mb-1.5">
          Target <span class="text-red-500">*</span>
          <span id="targetSatuanLabel" class="font-normal text-gray-400 ml-1"></span>
        </label>
        <input type="number" name="target" id="targetInput" value="{{ old('target') }}"
               min="1" required placeholder="Masukkan jumlah target"
               class="w-full px-3 py-2.5 rounded-xl border border-gray-200 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
      </div>

      {{-- Keterangan --}}
      <div>
        <label class="block text-xs font-medium text-gray-700 mb-1.5">
          Keterangan <span class="text-gray-400">(opsional)</span>
        </label>
        <textarea name="keterangan" rows="2"
                  placeholder="Catatan tambahan, periode pelaksanaan, atau informasi lainnya..."
                  class="w-full px-3 py-2.5 rounded-xl border border-gray-200 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 resize-none">{{ old('keterangan') }}</textarea>
      </div>

      <div class="flex items-center justify-end gap-3 pt-2 border-t border-gray-100">
        <a href="{{ route('pegawai.skp.index') }}"
           class="text-sm px-5 py-2.5 rounded-xl border border-gray-200 text-gray-700 hover:bg-gray-50 transition-colors">Batal</a>
        <button type="submit"
                class="text-sm px-6 py-2.5 bg-blue-700 text-white rounded-xl hover:bg-blue-800 transition-colors font-medium">
          Simpan Target SKP
        </button>
      </div>
    </form>
    @endif
  </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
  const sel        = document.getElementById('butirSelect');
  if (!sel) return;
  const info       = document.getElementById('butirInfo');
  const satuanEl   = document.getElementById('infoSatuan');
  const akEl       = document.getElementById('infoAk');
  const ketEl      = document.getElementById('infoKeterangan');
  const catEl      = document.getElementById('infoCatatan');
  const tLabel     = document.getElementById('targetSatuanLabel');
  const targetInp  = document.getElementById('targetInput');

  function update() {
    const opt = sel.options[sel.selectedIndex];
    if (!opt || !opt.value) { info.classList.add('hidden'); tLabel.textContent = ''; return; }

    const satuan  = opt.dataset.satuan   || '';
    const ak      = parseFloat(opt.dataset.ak || 0);
    const ket     = opt.dataset.keterangan || '';
    const cat     = opt.dataset.catatan  || '';
    const tDef    = opt.dataset.target   || '';

    satuanEl.textContent = 'Satuan hasil: ' + satuan;
    tLabel.textContent   = satuan ? '(' + satuan + ')' : '';

    if (ak > 0) { akEl.textContent = 'Angka kredit: ' + ak.toFixed(3) + ' per ' + satuan; akEl.classList.remove('hidden'); }
    else { akEl.classList.add('hidden'); }

    if (ket) { ketEl.textContent = ket; ketEl.classList.remove('hidden'); }
    else { ketEl.classList.add('hidden'); }

    if (cat) { catEl.textContent = '📌 ' + cat; catEl.classList.remove('hidden'); }
    else { catEl.classList.add('hidden'); }

    if (tDef && tDef > 0 && !targetInp.value) targetInp.value = tDef;

    info.classList.remove('hidden');
  }

  sel.addEventListener('change', update);
  if (sel.value) update();
});
</script>
@endpush
