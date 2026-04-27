<?php

namespace App\Http\Controllers;

use App\Models\ButirKegiatan;
use Illuminate\Http\Request;

class ButirKegiatanController extends Controller
{
    public function index(Request $request)
    {
        $query = ButirKegiatan::query();

        if ($request->filled('fungsional')) {
            $query->where('fungsional', $request->fungsional);
        }
        if ($request->filled('search')) {
            $q = $request->search;
            $query->where(fn($q2) => $q2->where('nama', 'like', "%$q%")
                ->orWhere('kode', 'like', "%$q%"));
        }
        if ($request->filled('status')) {
            $query->where('is_active', $request->status === 'aktif');
        }

        $list = $query->orderBy('kode')->orderBy('nama')->paginate(20)->withQueryString();

        return view('admin.butir-kegiatan.index', compact('list'));
    }

    public function create()
    {
        return view('admin.butir-kegiatan.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'kode'              => 'nullable|string|max:20|unique:butir_kegiatans,kode',
            'nama'              => 'required|string',
            'satuan_hasil'      => 'required|string|max:100',
            'fungsional'        => 'required|in:Pustakawan,Arsiparis,Fungsional Umum,Semua',
            'angka_kredit'      => 'nullable|numeric|min:0',
            'keterangan_admin'  => 'nullable|string',
            'is_active'         => 'boolean',
        ]);

        $data['is_active'] = $request->boolean('is_active', true);

        ButirKegiatan::create($data);

        return redirect()->route('admin.butir-kegiatan.index')
            ->with('success', 'Butir kegiatan berhasil ditambahkan.');
    }

    public function show(ButirKegiatan $butirKegiatan)
    {
        $butirKegiatan->load('skp.pegawai');
        return view('admin.butir-kegiatan.show', compact('butirKegiatan'));
    }

    public function edit(ButirKegiatan $butirKegiatan)
    {
        return view('admin.butir-kegiatan.edit', compact('butirKegiatan'));
    }

    public function update(Request $request, ButirKegiatan $butirKegiatan)
    {
        $data = $request->validate([
            'kode'              => "nullable|string|max:20|unique:butir_kegiatans,kode,{$butirKegiatan->id}",
            'nama'              => 'required|string',
            'satuan_hasil'      => 'required|string|max:100',
            'fungsional'        => 'required|in:Pustakawan,Arsiparis,Fungsional Umum,Semua',
            'angka_kredit'      => 'nullable|numeric|min:0',
            'keterangan_admin'  => 'nullable|string',
            'is_active'         => 'boolean',
        ]);

        $data['is_active'] = $request->boolean('is_active');

        $butirKegiatan->update($data);

        return redirect()->route('admin.butir-kegiatan.index')
            ->with('success', 'Butir kegiatan berhasil diperbarui.');
    }

    public function destroy(ButirKegiatan $butirKegiatan)
    {
        $butirKegiatan->delete();
        return redirect()->route('admin.butir-kegiatan.index')
            ->with('success', 'Butir kegiatan berhasil dihapus.');
    }
}
