<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Login — KARISMA PUA</title>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body class="bg-gradient-to-br from-blue-50 via-white to-indigo-50 min-h-screen flex items-center justify-center p-4 font-sans">

<div class="w-full max-w-md">
  <div class="bg-white rounded-2xl shadow-xl border border-gray-100 overflow-hidden">

    {{-- Header --}}
    <div class="bg-gradient-to-r from-blue-700 to-blue-800 px-8 py-8 text-white text-center">
      <div class="w-16 h-16 bg-white/20 rounded-2xl flex items-center justify-center mx-auto mb-4 overflow-hidden">
        <img src="https://arsip.unair.ac.id/wp-content/uploads/2019/01/cropped-logo-unair-1.png"
             alt="UNAIR" class="w-12 h-12 object-contain" onerror="this.style.display='none'">
      </div>
      <h1 class="text-2xl font-bold">KARISMA PUA</h1>
      <p class="text-blue-200 text-sm mt-1">Karier, Administrasi & Monitoring Kinerja</p>
      <p class="text-blue-300 text-xs mt-0.5">Perpustakaan Universitas Airlangga</p>
    </div>

    {{-- Form --}}
    <div class="px-8 py-8">
      <h2 class="text-base font-semibold text-gray-900 mb-6">Masuk ke Sistem</h2>

      <form method="POST" action="{{ route('login.post') }}" class="space-y-5">
        @csrf

        <div>
          <label class="block text-sm font-medium text-gray-700 mb-1.5">NIP / Email</label>
          <input type="text" name="nip" value="{{ old('nip') }}" required autofocus
                 placeholder="NIP (pegawai) atau Email (admin/pimpinan)"
                 class="w-full px-4 py-2.5 rounded-xl border {{ $errors->has('nip') ? 'border-red-400 bg-red-50' : 'border-gray-200 bg-gray-50' }} focus:outline-none focus:ring-2 focus:ring-blue-500 text-sm transition-colors">
          @error('nip')
            <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
          @enderror
        </div>

        <div>
          <label class="block text-sm font-medium text-gray-700 mb-1.5">Password</label>
          <div class="relative">
            <input type="password" name="password" id="passwordInput" required placeholder="••••••••"
                   class="w-full px-4 py-2.5 pr-10 rounded-xl border border-gray-200 bg-gray-50 focus:outline-none focus:ring-2 focus:ring-blue-500 text-sm transition-colors">
            <button type="button" onclick="togglePassword()"
                    class="absolute right-3 top-1/2 -translate-y-1/2 text-gray-400 hover:text-gray-600">
              <svg id="eyeIcon" class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
              </svg>
            </button>
          </div>
        </div>

        <div class="flex items-center gap-2">
          <input type="checkbox" name="remember" id="remember" class="w-4 h-4 rounded border-gray-300 text-blue-600">
          <label for="remember" class="text-sm text-gray-600">Ingat saya</label>
        </div>

        <button type="submit"
                class="w-full bg-blue-700 hover:bg-blue-800 text-white font-semibold py-2.5 px-4 rounded-xl transition-colors text-sm">
          Masuk
        </button>
      </form>

      {{-- Demo credentials --}}
      <div class="mt-6 p-4 bg-gray-50 rounded-xl border border-gray-100">
        <p class="text-xs font-semibold text-gray-600 mb-2.5">Akun Demo:</p>
        <div class="space-y-2">
          <div class="flex items-center justify-between">
            <div>
              <p class="text-xs font-medium text-gray-700">Admin</p>
              <p class="text-xs text-gray-500">admin@lib.unair.ac.id</p>
            </div>
            <button onclick="fillLogin('admin@lib.unair.ac.id')"
                    class="text-xs px-2.5 py-1 rounded-lg bg-gray-200 text-gray-600 hover:bg-gray-300 transition-colors">Isi</button>
          </div>
          <div class="flex items-center justify-between">
            <div>
              <p class="text-xs font-medium text-gray-700">Pimpinan</p>
              <p class="text-xs text-gray-500">pimpinan@lib.unair.ac.id</p>
            </div>
            <button onclick="fillLogin('pimpinan@lib.unair.ac.id')"
                    class="text-xs px-2.5 py-1 rounded-lg bg-gray-200 text-gray-600 hover:bg-gray-300 transition-colors">Isi</button>
          </div>
          <div class="flex items-center justify-between">
            <div>
              <p class="text-xs font-medium text-gray-700">Pegawai (NIP)</p>
              <p class="text-xs text-gray-500 font-mono">198501012010011001</p>
            </div>
            <button onclick="fillLogin('198501012010011001')"
                    class="text-xs px-2.5 py-1 rounded-lg bg-gray-200 text-gray-600 hover:bg-gray-300 transition-colors">Isi</button>
          </div>
          <p class="text-xs text-gray-400 pt-1 border-t border-gray-200">Password semua: <code class="text-gray-600 bg-gray-100 px-1 rounded">password</code></p>
        </div>
      </div>
    </div>
  </div>
  <p class="text-center text-xs text-gray-400 mt-6">© {{ date('Y') }} Perpustakaan Universitas Airlangga</p>
</div>

<script>
function togglePassword() {
  const inp = document.getElementById('passwordInput');
  inp.type = inp.type === 'password' ? 'text' : 'password';
}
function fillLogin(nip) {
  document.querySelector('[name="nip"]').value = nip;
  document.getElementById('passwordInput').value = 'password';
}
</script>
</body>
</html>
