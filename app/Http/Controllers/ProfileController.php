<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ProfileController extends Controller
{
    public function show()
    {
        $pegawai = auth()->user()->pegawai;
        abort_unless($pegawai, 404, 'Data pegawai tidak ditemukan.');
        $pegawai->load(['riwayatJabatan', 'riwayatKepangkatan', 'riwayatKgb', 'riwayatPendidikan', 'dokumen']);
        return view('pegawai.profil', compact('pegawai'));
    }

    public function update(Request $request)
    {
        $pegawai = auth()->user()->pegawai;
        $data = $request->validate([
            'email' => 'nullable|email',
            'no_hp' => 'nullable|string',
        ]);
        $pegawai->update($data);
        return back()->with('success', 'Profil berhasil diperbarui.');
    }
}
