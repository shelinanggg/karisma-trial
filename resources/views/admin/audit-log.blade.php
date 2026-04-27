@extends('layouts.app')
@section('title','Audit Log')
@section('page-title','Audit Log Sistem')
@section('page-subtitle','Rekam jejak aktivitas pengguna dalam sistem')

@section('content')
<div class="bg-white rounded-2xl border border-gray-200 overflow-hidden">
  <div class="px-6 py-4 border-b border-gray-100 flex items-center justify-between">
    <h3 class="text-sm font-bold text-gray-900">Log Aktivitas</h3>
    <span class="text-xs text-gray-500">{{ $logs->total() }} entri</span>
  </div>
  <div class="overflow-x-auto">
    <table class="w-full text-sm">
      <thead class="bg-gray-50 border-b border-gray-100">
        <tr>
          <th class="text-left px-6 py-3 text-xs font-semibold text-gray-600">Waktu</th>
          <th class="text-left px-4 py-3 text-xs font-semibold text-gray-600">User</th>
          <th class="text-left px-4 py-3 text-xs font-semibold text-gray-600">Aksi</th>
          <th class="text-left px-4 py-3 text-xs font-semibold text-gray-600">Model</th>
          <th class="text-left px-4 py-3 text-xs font-semibold text-gray-600">IP Address</th>
        </tr>
      </thead>
      <tbody class="divide-y divide-gray-50">
        @forelse($logs as $log)
        @php
        $actionColor=['create'=>'bg-green-50 text-green-700','update'=>'bg-blue-50 text-blue-700','delete'=>'bg-red-50 text-red-600','login'=>'bg-purple-50 text-purple-700'];
        $ac=$actionColor[$log->action]??'bg-gray-100 text-gray-700';
        @endphp
        <tr class="hover:bg-gray-50/50">
          <td class="px-6 py-3 text-gray-600 text-xs">{{ $log->created_at->format('d M Y H:i') }}</td>
          <td class="px-4 py-3"><p class="font-medium text-gray-900">{{ $log->user?->name ?? 'System' }}</p><p class="text-xs text-gray-500">{{ $log->user?->email }}</p></td>
          <td class="px-4 py-3"><span class="text-xs px-2.5 py-1 rounded-full font-medium {{ $ac }}">{{ ucfirst($log->action) }}</span></td>
          <td class="px-4 py-3 text-gray-600 text-xs">{{ $log->model_type ? class_basename($log->model_type).' #'.$log->model_id : '—' }}</td>
          <td class="px-4 py-3 text-gray-500 text-xs font-mono">{{ $log->ip_address ?? '—' }}</td>
        </tr>
        @empty
        <tr><td colspan="5" class="py-12 text-center text-gray-400 text-sm">Belum ada log aktivitas</td></tr>
        @endforelse
      </tbody>
    </table>
  </div>
  <div class="px-6 py-4 border-t border-gray-100">{{ $logs->links() }}</div>
</div>
@endsection
