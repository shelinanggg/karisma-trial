@extends('layouts.app')
@section('title','Manajemen User')
@section('page-title','Manajemen Pengguna')
@section('page-subtitle','Kelola akun dan hak akses sistem KARISMA PUA')

@section('content')
<div class="space-y-5">
  <div class="flex justify-end">
    <a href="{{ route('admin.users.create') }}" class="flex items-center gap-2 text-sm px-4 py-2.5 bg-blue-700 text-white rounded-xl hover:bg-blue-800 font-medium">
      <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>Tambah User
    </a>
  </div>
  <div class="bg-white rounded-2xl border border-gray-200 overflow-hidden">
    <div class="overflow-x-auto">
      <table class="w-full text-sm">
        <thead class="bg-gray-50 border-b border-gray-100">
          <tr>
            <th class="text-left px-6 py-3 text-xs font-semibold text-gray-600">Nama / Email</th>
            <th class="text-left px-4 py-3 text-xs font-semibold text-gray-600">Role</th>
            <th class="text-left px-4 py-3 text-xs font-semibold text-gray-600">Pegawai Terkait</th>
            <th class="text-left px-4 py-3 text-xs font-semibold text-gray-600">Status</th>
            <th class="px-4 py-3 text-xs font-semibold text-gray-600">Aksi</th>
          </tr>
        </thead>
        <tbody class="divide-y divide-gray-50">
          @php $roleColor=['admin'=>'bg-purple-50 text-purple-700','pimpinan'=>'bg-blue-50 text-blue-700','pegawai'=>'bg-green-50 text-green-700']; @endphp
          @forelse($users as $user)
          <tr class="hover:bg-gray-50/50">
            <td class="px-6 py-4">
              <div class="flex items-center gap-3">
                <div class="w-9 h-9 rounded-xl bg-gray-100 flex items-center justify-center text-gray-600 font-bold text-sm shrink-0">{{ strtoupper(substr($user->name,0,1)) }}</div>
                <div><p class="font-semibold text-gray-900">{{ $user->name }}</p><p class="text-xs text-gray-500">{{ $user->email }}</p></div>
              </div>
            </td>
            <td class="px-4 py-4"><span class="text-xs px-2.5 py-1 rounded-full font-medium {{ $roleColor[$user->role]??'bg-gray-100 text-gray-700' }}">{{ ucfirst($user->role) }}</span></td>
            <td class="px-4 py-4 text-gray-600 text-sm">{{ $user->pegawai?->nama ?? '—' }}</td>
            <td class="px-4 py-4">
              <span class="text-xs px-2.5 py-1 rounded-full font-medium {{ $user->is_active ? 'bg-green-50 text-green-700' : 'bg-red-50 text-red-600' }}">{{ $user->is_active ? 'Aktif' : 'Nonaktif' }}</span>
            </td>
            <td class="px-4 py-4">
              <div class="flex gap-1.5">
                <a href="{{ route('admin.users.edit', $user) }}" class="text-xs px-2.5 py-1.5 rounded-lg bg-blue-50 text-blue-700 hover:bg-blue-100">Edit</a>
                @if($user->id !== auth()->id())
                <form method="POST" action="{{ route('admin.users.destroy', $user) }}" data-confirm="Hapus user {{ $user->name }}?">
                  @csrf @method('DELETE')
                  <button class="text-xs px-2.5 py-1.5 rounded-lg bg-red-50 text-red-600 hover:bg-red-100">Hapus</button>
                </form>
                @endif
              </div>
            </td>
          </tr>
          @empty
          <tr><td colspan="5" class="py-12 text-center text-gray-400 text-sm">Belum ada user</td></tr>
          @endforelse
        </tbody>
      </table>
    </div>
    <div class="px-6 py-4 border-t border-gray-100 flex items-center justify-between">
      <p class="text-xs text-gray-500">{{ $users->total() }} user terdaftar</p>
      {{ $users->links() }}
    </div>
  </div>
</div>
@endsection
