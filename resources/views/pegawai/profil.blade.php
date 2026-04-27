@extends('layouts.app')
@section('title', 'Profil Saya')
@section('page-title', 'Profil Saya')
@section('page-subtitle', 'Data kepegawaian dan riwayat karier Anda')

@section('content')
<div class="space-y-6">

    {{-- Header card --}}
    <div class="bg-white rounded-2xl border border-gray-200 p-6">
        <div class="flex items-start gap-5">
            <div class="w-20 h-20 rounded-2xl bg-blue-100 flex items-center justify-center text-blue-700 font-bold text-2xl shrink-0 overflow-hidden">
                @if($pegawai->foto)
                    <img src="{{ asset('storage/' . $pegawai->foto) }}" alt="" class="w-full h-full object-cover">
                @else
                    {{ strtoupper(substr($pegawai->nama, 0, 1)) }}
                @endif
            </div>
            <div class="flex-1 min-w-0">
                <h1 class="text-xl font-bold text-gray-900">{{ $pegawai->nama }}</h1>
                <p class="text-sm text-gray-500 mt-0.5">{{ $pegawai->jabatan_pustakawan ?? $pegawai->fungsional }}</p>
                <div class="flex flex-wrap gap-2 mt-3">
                    <span class="inline-flex items-center gap-1 text-xs px-2.5 py-1 rounded-full bg-blue-50 text-blue-700 font-medium">{{ $pegawai->fungsional }}</span>
                    <span class="inline-flex items-center gap-1 text-xs px-2.5 py-1 rounded-full bg-gray-100 text-gray-700">{{ $pegawai->golongan ?? '-' }}</span>
                    <span class="inline-flex items-center gap-1 text-xs px-2.5 py-1 rounded-full
                        {{ $pegawai->status_kepegawaian === 'PNS' ? 'bg-green-50 text-green-700' : 'bg-amber-50 text-amber-700' }}">
                        {{ $pegawai->status_kepegawaian }}
                    </span>
                </div>
            </div>
            <form method="POST" action="{{ route('pegawai.profil.update') }}" class="shrink-0">
                @csrf @method('PUT')
                <button type="submit" class="text-xs px-4 py-2 bg-blue-700 text-white rounded-lg hover:bg-blue-800 transition-colors">Simpan</button>
            </form>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

        {{-- Data Utama --}}
        <div class="lg:col-span-2 space-y-5">

            <div class="bg-white rounded-2xl border border-gray-200 p-6">
                <h2 class="text-sm font-bold text-gray-900 mb-4 flex items-center gap-2">
                    <svg class="w-4 h-4 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                    Data Pribadi
                </h2>
                <div class="grid grid-cols-2 gap-4">
                    @foreach([
                        ['NIP', $pegawai->nip],
                        ['NIK', $pegawai->nik ?? '-'],
                        ['Tempat Lahir', $pegawai->tempat_lahir ?? '-'],
                        ['Tanggal Lahir', $pegawai->tanggal_lahir?->format('d M Y') ?? '-'],
                        ['Jenis Kelamin', $pegawai->jenis_kelamin === 'L' ? 'Laki-laki' : 'Perempuan'],
                        ['Unit Kerja', $pegawai->unit_kerja],
                        ['TMT Kerja', $pegawai->tmt_kerja?->format('d M Y') ?? '-'],
                        ['BUP', $pegawai->batas_usia_pensiun?->format('d M Y') ?? '-'],
                    ] as [$label, $value])
                    <div>
                        <p class="text-xs text-gray-500">{{ $label }}</p>
                        <p class="text-sm font-medium text-gray-900 mt-0.5">{{ $value }}</p>
                    </div>
                    @endforeach
                </div>
            </div>

            <div class="bg-white rounded-2xl border border-gray-200 p-6">
                <h2 class="text-sm font-bold text-gray-900 mb-4 flex items-center gap-2">
                    <svg class="w-4 h-4 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                    Kepangkatan & Jabatan
                </h2>
                <div class="grid grid-cols-2 gap-4">
                    @foreach([
                        ['Pangkat', $pegawai->pangkat ?? '-'],
                        ['Golongan', $pegawai->golongan ?? '-'],
                        ['TMT Pangkat', $pegawai->tmt_pangkat?->format('d M Y') ?? '-'],
                        ['Jabatan Fungsional', $pegawai->jabatan_pustakawan ?? '-'],
                        ['TMT Jabatan', $pegawai->tmt_jabatan_pustakawan?->format('d M Y') ?? '-'],
                        ['Cluster Sertifikasi', $pegawai->cluster_sertifikasi ?? '-'],
                        ['Angka Kredit', number_format($pegawai->angka_kredit_kumulatif, 2) . ' / ' . number_format($pegawai->angka_kredit_dipersyaratkan, 2)],
                        ['KGB Berikutnya', $pegawai->proyeksi_kgb?->format('d M Y') ?? '-'],
                    ] as [$label, $value])
                    <div>
                        <p class="text-xs text-gray-500">{{ $label }}</p>
                        <p class="text-sm font-medium text-gray-900 mt-0.5">{{ $value }}</p>
                    </div>
                    @endforeach
                </div>
            </div>

            {{-- Riwayat Jabatan --}}
            @if($pegawai->riwayatJabatan->count())
            <div class="bg-white rounded-2xl border border-gray-200 p-6">
                <h2 class="text-sm font-bold text-gray-900 mb-4">Riwayat Jabatan</h2>
                <div class="space-y-2">
                    @foreach($pegawai->riwayatJabatan as $r)
                    <div class="flex items-center justify-between py-2 border-b border-gray-50 last:border-0">
                        <div>
                            <p class="text-sm font-medium text-gray-900">{{ $r->jabatan }}</p>
                            <p class="text-xs text-gray-500">{{ $r->unit_kerja }}</p>
                        </div>
                        <span class="text-xs text-gray-400">{{ $r->tmt_jabatan?->format('M Y') }}</span>
                    </div>
                    @endforeach
                </div>
            </div>
            @endif
        </div>

        {{-- Sidebar info --}}
        <div class="space-y-5">

            {{-- Angka Kredit --}}
            @if($pegawai->fungsional === 'Pustakawan')
            <div class="bg-white rounded-2xl border border-gray-200 p-5">
                <h3 class="text-sm font-bold text-gray-900 mb-3">Angka Kredit</h3>
                @php
                    $akPct = $pegawai->angka_kredit_dipersyaratkan > 0
                        ? min(100, round(($pegawai->angka_kredit_kumulatif / $pegawai->angka_kredit_dipersyaratkan) * 100))
                        : 0;
                    $akColor = $akPct >= 90 ? 'bg-green-500' : ($akPct >= 60 ? 'bg-blue-500' : 'bg-amber-500');
                @endphp
                <div class="flex justify-between text-xs mb-2">
                    <span class="text-gray-500">Kumulatif</span>
                    <span class="font-semibold text-gray-800">{{ number_format($pegawai->angka_kredit_kumulatif, 0) }} / {{ number_format($pegawai->angka_kredit_dipersyaratkan, 0) }}</span>
                </div>
                <div class="w-full h-3 bg-gray-100 rounded-full overflow-hidden">
                    <div class="h-full {{ $akColor }} rounded-full transition-all" style="width: {{ $akPct }}%"></div>
                </div>
                <p class="text-xs text-right mt-1 text-gray-500">{{ $akPct }}% tercapai</p>
            </div>
            @endif

            {{-- Kontak --}}
            <div class="bg-white rounded-2xl border border-gray-200 p-5">
                <h3 class="text-sm font-bold text-gray-900 mb-3">Kontak</h3>
                <form method="POST" action="{{ route('pegawai.profil.update') }}" class="space-y-3">
                    @csrf @method('PUT')
                    <div>
                        <label class="text-xs text-gray-500 mb-1 block">Email</label>
                        <input type="email" name="email" value="{{ $pegawai->email }}"
                               class="w-full px-3 py-2 text-sm rounded-lg border border-gray-200 focus:outline-none focus:ring-2 focus:ring-blue-500">
                    </div>
                    <div>
                        <label class="text-xs text-gray-500 mb-1 block">No. HP</label>
                        <input type="text" name="no_hp" value="{{ $pegawai->no_hp }}"
                               class="w-full px-3 py-2 text-sm rounded-lg border border-gray-200 focus:outline-none focus:ring-2 focus:ring-blue-500">
                    </div>
                    <button type="submit" class="w-full text-xs py-2 bg-blue-700 text-white rounded-lg hover:bg-blue-800 transition-colors">Simpan Kontak</button>
                </form>
            </div>

            {{-- Dokumen --}}
            @if($pegawai->dokumen->count())
            <div class="bg-white rounded-2xl border border-gray-200 p-5">
                <h3 class="text-sm font-bold text-gray-900 mb-3">Dokumen ({{ $pegawai->dokumen->count() }})</h3>
                <div class="space-y-2">
                    @foreach($pegawai->dokumen->take(5) as $doc)
                    <div class="flex items-center gap-2 text-sm">
                        <svg class="w-4 h-4 text-gray-400 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                        <span class="truncate text-gray-700">{{ $doc->jenis_dokumen }}</span>
                    </div>
                    @endforeach
                </div>
            </div>
            @endif

        </div>
    </div>
</div>
@endsection
