<?php

namespace App\Http\Controllers;

use App\Models\Pegawai;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function showLogin()
    {
        if (Auth::check()) return redirect()->route('dashboard');
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $request->validate([
            'nip'      => 'required|string',
            'password' => 'required|string',
        ], [
            'nip.required'      => 'NIP / Email wajib diisi.',
            'password.required' => 'Password wajib diisi.',
        ]);

        $input    = trim($request->nip);
        $password = $request->password;

        // ── Coba login sebagai Pegawai via NIP ────────────────────────────────
        $pegawai = Pegawai::where('nip', $input)->first();
        if ($pegawai && $pegawai->user) {
            $user = $pegawai->user;
            if (!$user->is_active) {
                return back()->withErrors(['nip' => 'Akun tidak aktif. Hubungi administrator.'])->onlyInput('nip');
            }
            if (Hash::check($password, $user->password)) {
                Auth::login($user, $request->boolean('remember'));
                $request->session()->regenerate();
                return redirect()->route('dashboard');
            }
            // NIP benar tapi password salah
            return back()->withErrors(['nip' => 'Password salah.'])->onlyInput('nip');
        }

        // ── Fallback: Admin / Pimpinan login via Email ────────────────────────
        $user = User::where('email', $input)->first();
        if ($user) {
            if (!$user->is_active) {
                return back()->withErrors(['nip' => 'Akun tidak aktif. Hubungi administrator.'])->onlyInput('nip');
            }
            if (Hash::check($password, $user->password)) {
                Auth::login($user, $request->boolean('remember'));
                $request->session()->regenerate();
                return redirect()->route('dashboard');
            }
            return back()->withErrors(['nip' => 'Password salah.'])->onlyInput('nip');
        }

        return back()->withErrors(['nip' => 'NIP / Email tidak ditemukan.'])->onlyInput('nip');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('login');
    }
}
