<?php

namespace App\Http\Controllers;

use App\Models\PenugasanAkademik;
use App\Models\Pegawai;
use Illuminate\Http\Request;

class PenugasanAkademikController extends Controller
{
    public function index()
    {
        $list = PenugasanAkademik::with('pegawai')->latest()->paginate(15);
        return view('admin.penugasan.index', compact('list'));
    }

    public function create()
    {
        $pegawaiList = Pegawai::orderBy('nama')->get();
        return view('admin.penugasan.create', compact('pegawaiList'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'pegawai_id'          => 'required|exists:pegawais,id',
            'jenis'               => 'required|in:library_class,narasumber,akreditasi,konsultasi,surat_tugas',
            'judul'               => 'required|string',
            'keterangan'          => 'nullable|string',
            'tanggal_pelaksanaan' => 'required|date',
            'nama_institusi'      => 'nullable|string',
            'nama_pengguna'       => 'nullable|string',
            'nim_nip'             => 'nullable|string',
            'kategori_konsultasi' => 'nullable|string',
        ]);

        if ($request->hasFile('surat')) {
            $data['path_surat'] = $request->file('surat')->store('surat-tugas', 'public');
        }

        $data['created_by'] = auth()->id();
        PenugasanAkademik::create($data);

        return redirect()->route('admin.penugasan.index')->with('success', 'Penugasan berhasil disimpan.');
    }

    public function show($id)
    {
        $item = PenugasanAkademik::with('pegawai')->findOrFail($id);
        return view('admin.penugasan.show', compact('item'));
    }

    public function edit(PenugasanAkademik $penugasan)
    {
        $pegawaiList = Pegawai::orderBy('nama')->get();
        return view('admin.penugasan.edit', compact('penugasan', 'pegawaiList'));
    }

    public function update(Request $request, PenugasanAkademik $penugasan)
    {
        $data = $request->validate([
            'pegawai_id'          => 'required|exists:pegawais,id',
            'jenis'               => 'required|in:library_class,narasumber,akreditasi,konsultasi,surat_tugas',
            'judul'               => 'required|string',
            'keterangan'          => 'nullable|string',
            'tanggal_pelaksanaan' => 'required|date',
        ]);

        $penugasan->update($data);
        return redirect()->route('admin.penugasan.index')->with('success', 'Penugasan diperbarui.');
    }

    public function destroy(PenugasanAkademik $penugasan)
    {
        $penugasan->delete();
        return redirect()->route('admin.penugasan.index')->with('success', 'Penugasan dihapus.');
    }

    public function libraryClass()
    {
        $list = PenugasanAkademik::where('jenis', 'library_class')->with('pegawai')->latest()->paginate(15);
        return view('admin.penugasan.library-class', compact('list'));
    }

    public function narasumber()
    {
        $list = PenugasanAkademik::where('jenis', 'narasumber')->with('pegawai')->latest()->paginate(15);
        return view('admin.penugasan.narasumber', compact('list'));
    }

    public function akreditasi()
    {
        $list = PenugasanAkademik::where('jenis', 'akreditasi')->with('pegawai')->latest()->paginate(15);
        return view('admin.penugasan.akreditasi', compact('list'));
    }

    public function konsultasi()
    {
        $list = PenugasanAkademik::where('jenis', 'konsultasi')->with('pegawai')->latest()->paginate(15);
        return view('admin.penugasan.konsultasi', compact('list'));
    }

    public function pegawaiIndex()
    {
        $pegawaiId = auth()->user()->pegawai?->id;
        $list = PenugasanAkademik::where('pegawai_id', $pegawaiId)
            ->orWhere(fn($q) => $q->where('jenis', 'surat_tugas'))
            ->with('pegawai')->latest()->paginate(15);
        return view('pegawai.penugasan.index', compact('list'));
    }
}
