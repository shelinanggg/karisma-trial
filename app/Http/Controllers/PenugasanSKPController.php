<?php

namespace App\Http\Controllers;

use App\Models\Pegawai;
use App\Models\ButirKegiatan;
use App\Models\PegawaiButirKegiatan;
use App\Models\User;
use Illuminate\Http\Request;

/**
 * Admin: assign butir kegiatan ke pegawai dan atur pimpinan penilai
 */
class PenugasanSKPController extends Controller
{
    // ── Assign butir kegiatan ke pegawai ──────────────────────────────────────

    public function index()
    {
        $pegawaiList = Pegawai::orderBy('nama')->get();
        return view('admin.penugasan-skp.index', compact('pegawaiList'));
    }

    public function show(Pegawai $pegawai)
    {
        $tahun       = request('tahun', now()->year);
        $fungsional  = $pegawai->fungsional;

        $assigned    = PegawaiButirKegiatan::where('pegawai_id', $pegawai->id)
            ->where('tahun', $tahun)
            ->with('butirKegiatan')
            ->get();

        $assignedIds = $assigned->pluck('butir_kegiatan_id')->toArray();

        $available   = ButirKegiatan::active()
            ->where(fn($q) => $q->where('fungsional', 'Semua')->orWhere('fungsional', $fungsional))
            ->orderBy('kode')->orderBy('nama')
            ->get();

        return view('admin.penugasan-skp.show', compact('pegawai', 'assigned', 'available', 'assignedIds', 'tahun'));
    }

    public function assign(Request $request, Pegawai $pegawai)
    {
        $request->validate([
            'tahun'              => 'required|integer|min:2020|max:2099',
            'butir_kegiatan_ids' => 'required|array|min:1',
            'butir_kegiatan_ids.*' => 'exists:butir_kegiatans,id',
            'target_defaults'    => 'nullable|array',
            'catatan'            => 'nullable|array',
        ]);

        $tahun = $request->tahun;

        // Hapus yang lama lalu insert yang baru
        PegawaiButirKegiatan::where('pegawai_id', $pegawai->id)
            ->where('tahun', $tahun)
            ->delete();

        foreach ($request->butir_kegiatan_ids as $butirId) {
            PegawaiButirKegiatan::create([
                'pegawai_id'        => $pegawai->id,
                'butir_kegiatan_id' => $butirId,
                'tahun'             => $tahun,
                'target_default'    => $request->target_defaults[$butirId] ?? 0,
                'catatan'           => $request->catatan[$butirId] ?? null,
            ]);
        }

        return redirect()->route('admin.penugasan-skp.show', $pegawai)
            ->with('success', 'Butir kegiatan berhasil ditugaskan ke ' . $pegawai->nama . '.');
    }

    // ── Assign pimpinan penilai ───────────────────────────────────────────────

    public function pimpinanIndex()
    {
        $pegawaiList  = Pegawai::with('pimpinan')->orderBy('nama')->get();
        $pimpinanList = User::where('role', 'pimpinan')->orderBy('name')->get();
        return view('admin.penugasan-skp.pimpinan', compact('pegawaiList', 'pimpinanList'));
    }

    public function assignPimpinan(Request $request)
    {
        $request->validate([
            'pegawai_id'   => 'required|exists:pegawais,id',
            'pimpinan_ids' => 'nullable|array',
            'pimpinan_ids.*' => 'exists:users,id',
        ]);

        $pegawai = Pegawai::findOrFail($request->pegawai_id);
        $pegawai->pimpinan()->sync($request->pimpinan_ids ?? []);

        return back()->with('success', 'Pimpinan penilai untuk ' . $pegawai->nama . ' berhasil diperbarui.');
    }
}
