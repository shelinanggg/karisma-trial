<?php

namespace App\Http\Controllers;

use App\Models\PenugasanAkademik;
use App\Models\Pegawai;
use App\Models\DokumenPegawai;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class AdministrasiController extends Controller
{
    public function index()
    {
        $totalSurat   = PenugasanAkademik::where('jenis', 'surat_tugas')->count();
        $totalDokumen = DokumenPegawai::count();
        $totalTemplate= \App\Models\TemplateSurat::count();
        return view('admin.administrasi.index', compact('totalSurat', 'totalDokumen', 'totalTemplate'));
    }

    public function suratTugas()
    {
        $list        = PenugasanAkademik::where('jenis', 'surat_tugas')->with('pegawai')->latest()->paginate(15);
        $pegawaiList = Pegawai::orderBy('nama')->get();
        return view('admin.administrasi.surat-tugas', compact('list', 'pegawaiList'));
    }

    public function storeSuratTugas(Request $request)
    {
        $data = $request->validate([
            'pegawai_id'          => 'required|exists:pegawais,id',
            'judul'               => 'required|string',
            'keterangan'          => 'nullable|string',
            'tanggal_pelaksanaan' => 'required|date',
        ]);
        $data['jenis']      = 'surat_tugas';
        $data['created_by'] = auth()->id();
        if ($request->hasFile('surat')) {
            $data['path_surat'] = $request->file('surat')->store('surat-tugas', 'public');
        }
        PenugasanAkademik::create($data);
        return redirect()->route('admin.administrasi.surat-tugas')->with('success', 'Surat tugas berhasil disimpan.');
    }

    public function downloadSuratTugas($id)
    {
        $item = PenugasanAkademik::findOrFail($id);
        abort_unless($item->path_surat, 404, 'File tidak tersedia.');
        return response()->download(storage_path("app/public/{$item->path_surat}"));
    }

    // ── Template Surat ────────────────────────────────────────────────────────

    public function templateSurat()
    {
        $templates = \App\Models\TemplateSurat::latest()->get();
        return view('admin.administrasi.template-surat', compact('templates'));
    }

    public function storeTemplateSurat(Request $request)
    {
        $request->validate([
            'nama'  => 'required|string|max:255',
            'jenis' => 'required|in:kgb,kenaikan_pangkat,surat_tugas,sk_jabatan,lainnya',
            'file'  => 'required|file|max:10240|mimes:pdf,doc,docx',
            'keterangan' => 'nullable|string',
        ]);
        $path = $request->file('file')->store('template-surat', 'public');
        \App\Models\TemplateSurat::create([
            'nama'        => $request->nama,
            'jenis'       => $request->jenis,
            'nama_file'   => $request->file('file')->getClientOriginalName(),
            'path_file'   => $path,
            'ukuran'      => $request->file('file')->getSize(),
            'keterangan'  => $request->keterangan,
            'uploaded_by' => auth()->id(),
        ]);
        return back()->with('success', 'Template surat berhasil diunggah.');
    }

    public function downloadTemplate($id)
    {
        $t = \App\Models\TemplateSurat::findOrFail($id);
        return response()->download(storage_path("app/public/{$t->path_file}"), $t->nama_file);
    }

    public function destroyTemplate($id)
    {
        $t = \App\Models\TemplateSurat::findOrFail($id);
        Storage::disk('public')->delete($t->path_file);
        $t->delete();
        return back()->with('success', 'Template dihapus.');
    }

    public function templateKGB()
    {
        $pegawaiList = Pegawai::whereNotNull('tanggal_kgb')->orderBy('nama')->get();
        $templates   = \App\Models\TemplateSurat::where('jenis', 'kgb')->get();
        return view('admin.administrasi.kgb', compact('pegawaiList', 'templates'));
    }

    public function usulanKenaikanPangkat()
    {
        $pegawaiList = Pegawai::where('tmt_pangkat', '<=', now()->subYears(4))->orderBy('nama')->get();
        $templates   = \App\Models\TemplateSurat::where('jenis', 'kenaikan_pangkat')->get();
        return view('admin.administrasi.kenaikan-pangkat', compact('pegawaiList', 'templates'));
    }

    public function arsip()
    {
        $dokumen = DokumenPegawai::with('pegawai')->latest()->paginate(20);
        return view('admin.administrasi.arsip', compact('dokumen'));
    }
}
