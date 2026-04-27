@extends('layouts.app')
@section('title','Detail Pegawai')
@section('page-title','Detail Pegawai')
@section('content')
<div class="space-y-5 max-w-4xl">
  <div class="flex items-center justify-between">
    <a href="{{ route('admin.pegawai.index') }}" class="inline-flex items-center gap-1.5 text-sm text-gray-500 hover:text-gray-700">
      <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg> Kembali
    </a>
    <div class="flex gap-2">
      <a href="{{ route('admin.pegawai.dokumen', $pegawai) }}" class="text-sm px-4 py-2 rounded-xl bg-gray-100 text-gray-700 hover:bg-gray-200">Dokumen</a>
      <a href="{{ route('admin.pegawai.riwayat', $pegawai) }}" class="text-sm px-4 py-2 rounded-xl bg-gray-100 text-gray-700 hover:bg-gray-200">Riwayat</a>
      <a href="{{ route('admin.pegawai.edit', $pegawai) }}" class="text-sm px-4 py-2 rounded-xl bg-blue-700 text-white hover:bg-blue-800">Edit</a>
    </div>
  </div>
  <div class="bg-white rounded-2xl border border-gray-200 p-6">
    <div class="flex items-start gap-5">
      <div class="w-20 h-20 rounded-2xl bg-blue-100 flex items-center justify-center text-blue-700 font-bold text-2xl shrink-0 overflow-hidden">
        @if($pegawai->foto)<img src="{{ asset('storage/'.$pegawai->foto) }}" class="w-full h-full object-cover" alt="">
        @else{{ strtoupper(substr($pegawai->nama,0,1)) }}@endif
      </div>
      <div class="flex-1">
        <h1 class="text-xl font-bold text-gray-900">{{ $pegawai->nama }}</h1>
        <p class="text-sm text-gray-500 mt-0.5">{{ $pegawai->jabatan_pustakawan ?? $pegawai->fungsional }}</p>
        <div class="flex flex-wrap gap-2 mt-3">
          <span class="text-xs px-2.5 py-1 rounded-full bg-blue-50 text-blue-700 font-medium">{{ $pegawai->fungsional }}</span>
          <span class="text-xs px-2.5 py-1 rounded-full bg-gray-100 text-gray-700">{{ $pegawai->golongan ?? '-' }}</span>
          <span class="text-xs px-2.5 py-1 rounded-full {{ $pegawai->status_kepegawaian==='PNS'?'bg-green-50 text-green-700':'bg-amber-50 text-amber-700' }}">{{ $pegawai->status_kepegawaian }}</span>
        </div>
      </div>
    </div>
  </div>
  <div class="grid grid-cols-2 gap-4">
    @foreach([['NIP',$pegawai->nip],['Unit Kerja',$pegawai->unit_kerja],['Pangkat',$pegawai->pangkat??'-'],['Golongan',$pegawai->golongan??'-'],['TMT Pangkat',$pegawai->tmt_pangkat?->format('d M Y')??'-'],['TMT Kerja',$pegawai->tmt_kerja?->format('d M Y')??'-'],['BUP',$pegawai->batas_usia_pensiun?->format('d M Y')??'-'],['Pendidikan',$pegawai->pendidikan_terakhir??'-'],['Email',$pegawai->email??'-'],['No. HP',$pegawai->no_hp??'-'],['AK Kumulatif',number_format($pegawai->angka_kredit_kumulatif,2)],['AK Dipersyaratkan',number_format($pegawai->angka_kredit_dipersyaratkan,2)]] as [$label,$value])
    <div class="bg-white rounded-xl border border-gray-100 p-4">
      <p class="text-xs text-gray-500">{{ $label }}</p>
      <p class="text-sm font-semibold text-gray-900 mt-0.5">{{ $value }}</p>
    </div>
    @endforeach
  </div>
</div>
@endsection
