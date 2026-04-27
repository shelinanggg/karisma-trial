@extends('layouts.app')
@section('title', 'Tambah Butir Kegiatan')
@section('page-title', 'Tambah Butir Kegiatan')
@section('page-subtitle', 'Butir kegiatan ini akan muncul sebagai pilihan dropdown pada form SKP pegawai')

@section('content')
<div class="max-w-2xl">
    <div class="bg-white rounded-2xl border border-gray-200 p-6">
        <form method="POST" action="{{ route('admin.butir-kegiatan.store') }}" class="space-y-5">
            @csrf

            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-medium text-gray-700 mb-1.5">Kode Butir <span class="text-gray-400">(opsional)</span></label>
                    <input type="text" name="kode" value="{{ old('kode') }}"
                           placeholder="Contoh: I.A.1"
                           class="w-full px-3 py-2.5 rounded-xl border border-gray-200 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 font-mono">
                    <p class="text-xs text-gray-400 mt-1">Format penomoran butir kegiatan</p>
                </div>
                <div>
                    <label class="block text-xs font-medium text-gray-700 mb-1.5">Berlaku untuk Fungsional <span class="text-red-500">*</span></label>
                    <select name="fungsional" required
                            class="w-full px-3 py-2.5 rounded-xl border border-gray-200 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                        @foreach(['Semua' => 'Semua Fungsional', 'Pustakawan' => 'Pustakawan', 'Arsiparis' => 'Arsiparis', 'Fungsional Umum' => 'Fungsional Umum'] as $val => $label)
                            <option value="{{ $val }}" {{ old('fungsional','Semua')===$val?'selected':'' }}>{{ $label }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div>
                <label class="block text-xs font-medium text-gray-700 mb-1.5">Nama Butir Kegiatan <span class="text-red-500">*</span></label>
                <textarea name="nama" rows="3" required
                          placeholder="Contoh: Memberikan layanan referensi kepada pemustaka"
                          class="w-full px-3 py-2.5 rounded-xl border border-gray-200 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 resize-none">{{ old('nama') }}</textarea>
            </div>

            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-medium text-gray-700 mb-1.5">Satuan Hasil <span class="text-red-500">*</span></label>
                    <input type="text" name="satuan_hasil" value="{{ old('satuan_hasil') }}"
                           placeholder="Contoh: kegiatan, laporan, judul, jam"
                           class="w-full px-3 py-2.5 rounded-xl border border-gray-200 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                    <p class="text-xs text-gray-400 mt-1">Satuan pengukuran hasil kegiatan</p>
                </div>
                <div>
                    <label class="block text-xs font-medium text-gray-700 mb-1.5">Angka Kredit per Satuan <span class="text-gray-400">(opsional)</span></label>
                    <input type="number" name="angka_kredit" value="{{ old('angka_kredit', 0) }}"
                           step="0.01" min="0"
                           class="w-full px-3 py-2.5 rounded-xl border border-gray-200 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                    <p class="text-xs text-gray-400 mt-1">Untuk perhitungan angka kredit Pustakawan</p>
                </div>
            </div>

            <div>
                <label class="block text-xs font-medium text-gray-700 mb-1.5">Keterangan / Panduan untuk Pegawai <span class="text-gray-400">(opsional)</span></label>
                <textarea name="keterangan_admin" rows="3"
                          placeholder="Contoh: Kegiatan ini mencakup layanan tatap muka maupun online. Bukti berupa log layanan harian."
                          class="w-full px-3 py-2.5 rounded-xl border border-gray-200 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 resize-none">{{ old('keterangan_admin') }}</textarea>
                <p class="text-xs text-gray-400 mt-1">Panduan ini akan ditampilkan saat pegawai memilih butir kegiatan ini</p>
            </div>

            <div class="flex items-center gap-2 p-3 bg-gray-50 rounded-xl">
                <input type="checkbox" name="is_active" id="is_active" value="1"
                       {{ old('is_active', 1) ? 'checked' : '' }}
                       class="w-4 h-4 rounded border-gray-300 text-blue-600">
                <label for="is_active" class="text-sm text-gray-700">Aktifkan butir kegiatan ini (langsung dapat dipilih pegawai)</label>
            </div>

            <div class="flex items-center justify-end gap-3 pt-2 border-t border-gray-100">
                <a href="{{ route('admin.butir-kegiatan.index') }}"
                   class="text-sm px-5 py-2.5 rounded-xl border border-gray-200 text-gray-700 hover:bg-gray-50">Batal</a>
                <button type="submit"
                        class="text-sm px-6 py-2.5 bg-blue-700 text-white rounded-xl hover:bg-blue-800 font-medium">
                    Simpan Butir Kegiatan
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
