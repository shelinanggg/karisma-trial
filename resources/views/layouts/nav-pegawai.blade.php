@php
function navLink(string $label, string $route, string $icon, ?string $currentRoute = null): void {
    $active = request()->routeIs($route . '*');
    $classes = $active
        ? 'flex items-center gap-3 px-3 py-2.5 rounded-lg text-blue-600 bg-blue-50 font-medium text-sm'
        : 'flex items-center gap-3 px-3 py-2.5 rounded-lg text-gray-700 hover:bg-gray-50 text-sm transition-colors';
    echo '<a href="' . route($route) . '" class="' . $classes . '">' . $icon . $label . '</a>';
}
@endphp

{{-- Pegawai nav items --}}
@php
$items = [
    ['label' => 'Profil Saya',         'route' => 'pegawai.profil',    'icon' => 'user'],
    ['label' => 'Target SKP',          'route' => 'pegawai.skp.index', 'icon' => 'target'],
    ['label' => 'Realisasi Kinerja',   'route' => 'pegawai.skp.index', 'icon' => 'check-square'],
    ['label' => 'Jadwal Kerja',        'route' => 'pegawai.jadwal',    'icon' => 'calendar'],
    ['label' => 'Penugasan Tambahan',  'route' => 'pegawai.penugasan', 'icon' => 'file-text'],
];
@endphp

<ul class="space-y-0.5 list-none p-0 m-0">
    @foreach($items as $item)
        @php $active = request()->routeIs($item['route'] . '*'); @endphp
        <li>
            <a href="{{ route($item['route']) }}"
               class="{{ $active ? 'flex items-center gap-3 px-3 py-2.5 rounded-lg text-blue-600 bg-blue-50 font-medium text-sm' : 'flex items-center gap-3 px-3 py-2.5 rounded-lg text-gray-700 hover:bg-gray-50 text-sm transition-colors' }}">
                @include('components.icon', ['name' => $item['icon'], 'class' => 'w-4 h-4'])
                <span class="flex-1">{{ $item['label'] }}</span>
                @if($active)<svg class="w-3.5 h-3.5 ml-auto" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>@endif
            </a>
        </li>
    @endforeach
</ul>
