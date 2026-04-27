@extends('layouts.app')
@section('title','Detail User')
@section('page-title','Detail User')

@section('content')
<div class="max-w-lg space-y-4">
  <div class="flex items-center justify-between">
    <a href="{{ route('admin.users.index') }}" class="inline-flex items-center gap-1.5 text-sm text-gray-500 hover:text-gray-700">
      <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg> Kembali
    </a>
    <a href="{{ route('admin.users.edit', $user) }}" class="text-sm px-4 py-2 bg-blue-700 text-white rounded-xl hover:bg-blue-800 font-medium">Edit</a>
  </div>
  <div class="bg-white rounded-2xl border border-gray-200 p-6 space-y-4">
    <div class="flex items-center gap-4">
      <div class="w-14 h-14 rounded-2xl bg-gray-100 flex items-center justify-center text-gray-600 font-bold text-xl">
        {{ strtoupper(substr($user->name,0,1)) }}
      </div>
      <div>
        <h2 class="text-base font-bold text-gray-900">{{ $user->name }}</h2>
        <p class="text-sm text-gray-500">{{ $user->email }}</p>
      </div>
    </div>
    @php $rc=['admin'=>'bg-purple-50 text-purple-700','pimpinan'=>'bg-blue-50 text-blue-700','pegawai'=>'bg-green-50 text-green-700']; @endphp
    <div class="grid grid-cols-2 gap-4 pt-4 border-t border-gray-100">
      <div><p class="text-xs text-gray-500">Role</p>
        <span class="inline-block text-xs px-2.5 py-1 rounded-full mt-0.5 font-medium {{ $rc[$user->role]??'bg-gray-100' }}">{{ ucfirst($user->role) }}</span>
      </div>
      <div><p class="text-xs text-gray-500">Status</p>
        <span class="inline-block text-xs px-2.5 py-1 rounded-full mt-0.5 font-medium {{ $user->is_active?'bg-green-50 text-green-700':'bg-red-50 text-red-600' }}">{{ $user->is_active?'Aktif':'Nonaktif' }}</span>
      </div>
      <div><p class="text-xs text-gray-500">Data Pegawai</p><p class="text-sm font-semibold text-gray-900 mt-0.5">{{ $user->pegawai?->nama ?? '—' }}</p></div>
      <div><p class="text-xs text-gray-500">Dibuat</p><p class="text-sm text-gray-600 mt-0.5">{{ $user->created_at->format('d M Y') }}</p></div>
    </div>
  </div>
</div>
@endsection
