@extends('layouts.app')
@section('title', 'Edit Butir Kegiatan')
@section('page-title', 'Edit Butir Kegiatan')

@section('content')
<div class="max-w-2xl">
    <div class="bg-white rounded-2xl border border-gray-200 p-6">
        <form method="POST" action="{{ route('admin.butir-kegiatan.update', $butirKegiatan) }}" class="space-y-5">
            @csrf @method('PUT')

            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-medium text-gray-700 mb-1.5">Kode Butir</label>
                    <input type="text" name="kode" value="{{ old('kode', $butirKegiatan->kode) }}"
                           placeholder="Contoh: I.A.1"
                           class="w-full px-3 py-2.5 rounded-xl border border-gray-200 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 font-mono">
                </div>
                <div>
                    <label class="block text-xs font-medium text-gray-700 mb-1.5">Berlaku untuk Fungsional <span class="text-red-500">*</span></label>
                    <select name="fungsional" required
                            class="w-full px-3 py-2.5 rounded-xl border border-gray-200 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                        @foreach(['Semua' => 'Semua Fungsional', 'Pustakawan' => 'Pustakawan', 'Arsiparis' => 'Arsiparis', 'Fungsional Umum' => 'Fungsional Umum'] as $val => $label)
                            <option value="{{ $val }}" {{ old('fungsional',$butirKegiatan->fungsional)===$val?'selected':'' }}>{{ $label }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div>
                <label class="block text-xs font-medium text-gray-700 mb-1.5">Nama Butir Kegiatan <span class="text-red-500">*</span></label>
                <textarea name="nama" rows="3" required
                          class="w-full px-3 py-2.5 rounded-xl border border-gray-200 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 resize-none">{{ old('nama', $butirKegiatan->nama) }}</textarea>
            </div>

            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-medium text-gray-700 mb-1.5">Satuan Hasil <span class="text-red-500">*</span></label>
                    <input type="text" name="satuan_hasil" value="{{ old('satuan_hasil', $butirKegiatan->satuan_hasil) }}"
                           class="w-full px-3 py-2.5 rounded-xl border border-gray-200 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                </div>
                <div>
                    <label class="block text-xs font-medium text-gray-700 mb-1.5">Angka Kredit per Satuan</label>
                    <input type="number" name="angka_kredit" value="{{ old('angka_kredit', $butirKegiatan->angka_kredit) }}"
                           step="0.01" min="0"
                           class="w-full px-3 py-2.5 rounded-xl border border-gray-200 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                </div>
            </div>

            <div>
                <label class="block text-xs font-medium text-gray-700 mb-1.5">Keterangan / Panduan untuk Pegawai</label>
                <textarea name="keterangan_admin" rows="3"
                          class="w-full px-3 py-2.5 rounded-xl border border-gray-200 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 resize-none">{{ old('keterangan_admin', $butirKegiatan->keterangan_admin) }}</textarea>
            </div>

            <div class="flex items-center gap-2 p-3 bg-gray-50 rounded-xl">
                <input type="checkbox" name="is_active" id="is_active" value="1"
                       {{ old('is_active', $butirKegiatan->is_active) ? 'checked' : '' }}
                       class="w-4 h-4 rounded border-gray-300 text-blue-600">
                <label for="is_active" class="text-sm text-gray-700">Aktif (dapat dipilih pegawai)</label>
            </div>

            {{-- Digunakan oleh berapa SKP --}}
            @php $jumlahDipakai = $butirKegiatan->skp()->count(); @endphp
            @if($jumlahDipakai > 0)
            <div class="p-3 bg-amber-50 rounded-xl border border-amber-100">
                <p class="text-xs text-amber-700">
                    <span class="font-semibold">Perhatian:</span> Butir kegiatan ini sudah digunakan pada
                    <span class="font-semibold">{{ $jumlahDipakai }} SKP pegawai</span>.
                    Perubahan nama akan diperbarui di data SKP yang sudah ada.
                </p>
            </div>
            @endif

            <div class="flex items-center justify-end gap-3 pt-2 border-t border-gray-100">
                <a href="{{ route('admin.butir-kegiatan.index') }}"
                   class="text-sm px-5 py-2.5 rounded-xl border border-gray-200 text-gray-700 hover:bg-gray-50">Batal</a>
                <button type="submit"
                        class="text-sm px-6 py-2.5 bg-blue-700 text-white rounded-xl hover:bg-blue-800 font-medium">
                    Perbarui
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
