<header class="h-16 bg-white border-b border-gray-200 flex items-center justify-between px-6 shrink-0">
    <div>
        <h2 class="text-sm font-semibold text-gray-900">@yield('page-title', 'Dashboard')</h2>
        <p class="text-xs text-gray-500">@yield('page-subtitle', '')</p>
    </div>
    <div class="flex items-center gap-3">
        {{-- Role badge --}}
        @php
            $roleLabel = ['admin' => 'Administrator', 'pimpinan' => 'Pimpinan', 'pegawai' => 'Pegawai'][auth()->user()->role] ?? 'User';
            $roleColor = ['admin' => 'bg-purple-100 text-purple-700', 'pimpinan' => 'bg-blue-100 text-blue-700', 'pegawai' => 'bg-green-100 text-green-700'][auth()->user()->role] ?? 'bg-gray-100 text-gray-700';
        @endphp
        <span class="text-xs px-2.5 py-1 rounded-full font-medium {{ $roleColor }}">{{ $roleLabel }}</span>

        {{-- User dropdown --}}
        <div class="relative" x-data="{ open: false }">
            <button @click="open = !open" class="flex items-center gap-2 rounded-lg px-3 py-2 hover:bg-gray-50 transition-colors">
                <div class="w-7 h-7 rounded-full bg-blue-700 flex items-center justify-center text-white text-xs font-bold">
                    {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                </div>
                <span class="text-sm font-medium text-gray-700 max-w-[120px] truncate">{{ auth()->user()->name }}</span>
                <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
            </button>
            <div x-show="open" @click.away="open = false" x-transition
                 class="absolute right-0 mt-1 w-48 bg-white border border-gray-200 rounded-xl shadow-lg z-50 py-1 overflow-hidden">
                <div class="px-4 py-2 border-b border-gray-100">
                    <p class="text-xs font-semibold text-gray-900 truncate">{{ auth()->user()->name }}</p>
                    <p class="text-xs text-gray-500 truncate">{{ auth()->user()->email }}</p>
                </div>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="w-full text-left px-4 py-2 text-sm text-red-600 hover:bg-red-50 transition-colors flex items-center gap-2">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/></svg>
                        Keluar
                    </button>
                </form>
            </div>
        </div>
    </div>
</header>
