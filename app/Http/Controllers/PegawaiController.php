<?php

namespace App\Http\Controllers;

use App\Models\Pegawai;
use App\Models\DokumenPegawai;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class PegawaiController extends Controller
{
    public function index(Request $request)
    {
        $query = Pegawai::query();

        if ($request->filled('search')) {
            $q = $request->search;
            $query->where(fn($q2) => $q2->where('nama', 'like', "%$q%")
                ->orWhere('nip', 'like', "%$q%")
                ->orWhere('unit_kerja', 'like', "%$q%"));
        }

        if ($request->filled('status')) {
            $query->where('status_kepegawaian', $request->status);
        }

        if ($request->filled('fungsional')) {
            $query->where('fungsional', $request->fungsional);
        }

        $pegawai = $query->orderBy('nama')->paginate(15)->withQueryString();

        return view('admin.pegawai.index', compact('pegawai'));
    }

    public function create()
    {
        return view('admin.pegawai.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'nip'                    => 'required|string|unique:pegawais',
            'nik'                    => 'nullable|string',
            'nama'                   => 'required|string|max:255',
            'tempat_lahir'           => 'nullable|string',
            'tanggal_lahir'          => 'nullable|date',
            'jenis_kelamin'          => 'required|in:L,P',
            'fungsional'             => 'required|in:Pustakawan,Arsiparis,Fungsional Umum',
            'jabatan_pustakawan'     => 'nullable|string',
            'tmt_jabatan_pustakawan' => 'nullable|date',
            'pangkat'                => 'nullable|string',
            'golongan'               => 'nullable|string',
            'tmt_pangkat'            => 'nullable|date',
            'pendidikan_terakhir'    => 'nullable|string',
            'kualifikasi_pendidikan' => 'nullable|string',
            'tanggal_kgb'            => 'nullable|date',
            'unit_kerja'             => 'required|string',
            'status_kepegawaian'     => 'required|in:PNS,CPNS,PTT,CPT',
            'tmt_kerja'              => 'nullable|date',
            'batas_usia_pensiun'     => 'nullable|date',
            'cluster_sertifikasi'    => 'nullable|string',
            'email'                  => 'nullable|email',
            'no_hp'                  => 'nullable|string',
            'angka_kredit_kumulatif'      => 'nullable|numeric',
            'angka_kredit_dipersyaratkan' => 'nullable|numeric',
        ]);

        if ($request->hasFile('foto')) {
            $data['foto'] = $request->file('foto')->store('foto-pegawai', 'public');
        }

        $pegawai = Pegawai::create($data);

        return redirect()->route('admin.pegawai.show', $pegawai)
            ->with('success', 'Data pegawai berhasil disimpan.');
    }

    public function show(Pegawai $pegawai)
    {
        $pegawai->load(['riwayatJabatan', 'riwayatKepangkatan', 'riwayatKgb', 'riwayatPendidikan', 'dokumen']);
        return view('admin.pegawai.show', compact('pegawai'));
    }

    public function edit(Pegawai $pegawai)
    {
        return view('admin.pegawai.edit', compact('pegawai'));
    }

    public function update(Request $request, Pegawai $pegawai)
    {
        $data = $request->validate([
            'nip'                    => "required|string|unique:pegawais,nip,{$pegawai->id}",
            'nik'                    => 'nullable|string',
            'nama'                   => 'required|string|max:255',
            'tempat_lahir'           => 'nullable|string',
            'tanggal_lahir'          => 'nullable|date',
            'jenis_kelamin'          => 'required|in:L,P',
            'fungsional'             => 'required|in:Pustakawan,Arsiparis,Fungsional Umum',
            'jabatan_pustakawan'     => 'nullable|string',
            'tmt_jabatan_pustakawan' => 'nullable|date',
            'pangkat'                => 'nullable|string',
            'golongan'               => 'nullable|string',
            'tmt_pangkat'            => 'nullable|date',
            'pendidikan_terakhir'    => 'nullable|string',
            'kualifikasi_pendidikan' => 'nullable|string',
            'tanggal_kgb'            => 'nullable|date',
            'unit_kerja'             => 'required|string',
            'status_kepegawaian'     => 'required|in:PNS,CPNS,PTT,CPT',
            'tmt_kerja'              => 'nullable|date',
            'batas_usia_pensiun'     => 'nullable|date',
            'cluster_sertifikasi'    => 'nullable|string',
            'email'                  => 'nullable|email',
            'no_hp'                  => 'nullable|string',
            'angka_kredit_kumulatif'      => 'nullable|numeric',
            'angka_kredit_dipersyaratkan' => 'nullable|numeric',
        ]);

        if ($request->hasFile('foto')) {
            if ($pegawai->foto) Storage::disk('public')->delete($pegawai->foto);
            $data['foto'] = $request->file('foto')->store('foto-pegawai', 'public');
        }

        $pegawai->update($data);

        return redirect()->route('admin.pegawai.show', $pegawai)
            ->with('success', 'Data pegawai berhasil diperbarui.');
    }

    public function destroy(Pegawai $pegawai)
    {
        $pegawai->delete();
        return redirect()->route('admin.pegawai.index')
            ->with('success', 'Data pegawai berhasil dihapus.');
    }

    public function riwayat(Pegawai $pegawai)
    {
        $pegawai->load(['riwayatJabatan', 'riwayatKepangkatan', 'riwayatKgb']);
        return view('admin.pegawai.riwayat', compact('pegawai'));
    }

    public function dokumen(Pegawai $pegawai)
    {
        $dokumen = $pegawai->dokumen()->latest()->get();
        return view('admin.pegawai.dokumen', compact('pegawai', 'dokumen'));
    }

    public function uploadDokumen(Request $request, Pegawai $pegawai)
    {
        $request->validate([
            'jenis_dokumen' => 'required|string',
            'file'          => 'required|file|max:10240',
        ]);

        $path = $request->file('file')->store("dokumen-pegawai/{$pegawai->id}", 'public');

        DokumenPegawai::create([
            'pegawai_id'    => $pegawai->id,
            'jenis_dokumen' => $request->jenis_dokumen,
            'nama_file'     => $request->file('file')->getClientOriginalName(),
            'path_file'     => $path,
            'ukuran'        => $request->file('file')->getSize(),
            'uploaded_by'   => auth()->id(),
        ]);

        return back()->with('success', 'Dokumen berhasil diunggah.');
    }
}
