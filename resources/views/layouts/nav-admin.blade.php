@php
$groups = [
    'SDM' => [
        ['label' => 'Data Pegawai',       'route' => 'admin.pegawai.index',          'icon' => 'users'],
        ['label' => 'Manajemen User',     'route' => 'admin.users.index',            'icon' => 'user-cog'],
    ],
    'Kinerja SKP' => [
        ['label' => 'Master Butir',       'route' => 'admin.butir-kegiatan.index',   'icon' => 'check-square'],
        ['label' => 'Penugasan Butir',    'route' => 'admin.penugasan-skp.index',    'icon' => 'target'],
        ['label' => 'Pimpinan Penilai',   'route' => 'admin.penugasan-skp.pimpinan', 'icon' => 'shield'],
    ],
    'Operasional' => [
        ['label' => 'Jadwal Kerja',       'route' => 'admin.jadwal.index',           'icon' => 'calendar'],
        ['label' => 'Penugasan Akademik', 'route' => 'admin.penugasan.index',        'icon' => 'book-open'],
    ],
    'Administrasi' => [
        ['label' => 'Surat & Dokumen',    'route' => 'admin.administrasi',           'icon' => 'file-text'],
        ['label' => 'Template Surat',     'route' => 'admin.administrasi.template-surat', 'icon' => 'folder-check'],
        ['label' => 'EWS',                'route' => 'admin.ews',                    'icon' => 'alert-triangle'],
        ['label' => 'Audit Log',          'route' => 'admin.audit-log',              'icon' => 'shield'],
    ],
];
@endphp

<div class="space-y-4">
    @foreach($groups as $group => $items)
        <div>
            <p class="text-xs font-semibold text-gray-400 uppercase tracking-wider px-3 mb-1">{{ $group }}</p>
            <ul class="space-y-0.5 list-none p-0 m-0">
                @foreach($items as $item)
                    @php $active = request()->routeIs($item['route'] . '*'); @endphp
                    <li class="list-none">
                        <a href="{{ route($item['route']) }}"
                           class="{{ $active ? 'flex items-center gap-3 px-3 py-2.5 rounded-lg text-blue-600 bg-blue-50 font-medium text-sm' : 'flex items-center gap-3 px-3 py-2.5 rounded-lg text-gray-700 hover:bg-gray-50 text-sm transition-colors' }}">
                            @include('components.icon', ['name' => $item['icon'], 'class' => 'w-4 h-4'])
                            <span class="flex-1">{{ $item['label'] }}</span>
                            @if($active)<svg class="w-3.5 h-3.5 ml-auto" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>@endif
                        </a>
                    </li>
                @endforeach
            </ul>
        </div>
    @endforeach
</div>
