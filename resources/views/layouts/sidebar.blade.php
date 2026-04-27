<aside class="w-64 bg-white border-r border-gray-200 flex flex-col h-screen shrink-0">
    {{-- Logo --}}
    <div class="p-5 border-b border-gray-200">
        <div class="flex items-center gap-3">
            <div class="w-9 h-9 bg-blue-700 rounded-lg flex items-center justify-center overflow-hidden shrink-0">
                <img src="https://arsip.unair.ac.id/wp-content/uploads/2019/01/cropped-logo-unair-1.png"
                     alt="UNAIR" class="w-8 h-8 object-contain"
                     onerror="this.style.display='none'">
            </div>
            <div>
                <p class="text-sm font-semibold text-gray-900 leading-tight">KARISMA PUA</p>
                <p class="text-xs text-gray-500">Perpustakaan UNAIR</p>
            </div>
        </div>
    </div>

    {{-- Nav --}}
    <nav class="flex-1 p-4 overflow-y-auto">
        @php $role = auth()->user()->role; @endphp

        @if($role === 'pegawai')
            @include('layouts.nav-pegawai')
        @elseif($role === 'pimpinan')
            @include('layouts.nav-pimpinan')
        @else
            @include('layouts.nav-admin')
        @endif
    </nav>

    {{-- Footer --}}
    <div class="p-4 border-t border-gray-200">
        <div class="px-3 py-3 bg-gray-50 rounded-lg">
            <p class="text-xs text-gray-500">Butuh bantuan?</p>
            <a href="mailto:help@lib.unair.ac.id" class="text-xs text-blue-600 hover:underline">Hubungi Dukungan</a>
        </div>
    </div>
</aside>
