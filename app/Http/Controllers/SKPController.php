<?php

namespace App\Http\Controllers;

use App\Models\Skp;
use App\Models\BuktiSkp;
use App\Models\Pegawai;
use App\Models\ButirKegiatan;
use App\Models\PegawaiButirKegiatan;
use Illuminate\Http\Request;

class SKPController extends Controller
{
    // ── Pegawai ───────────────────────────────────────────────────────────────

    public function index()
    {
        $pegawai        = auth()->user()->pegawai;
        $tahun          = request('tahun', now()->year);

        // Butir yang ditugaskan admin ke pegawai ini
        $butirDitugaskan = PegawaiButirKegiatan::where('pegawai_id', $pegawai->id)
            ->where('tahun', $tahun)
            ->with('butirKegiatan')
            ->get();

        $skp = Skp::where('pegawai_id', $pegawai->id)
            ->where('tahun', $tahun)
            ->with(['butirKegiatan', 'bukti'])
            ->get();

        $totalTarget    = $skp->sum('target');
        $totalRealisasi = $skp->sum('realisasi');
        $persentase     = $totalTarget > 0 ? round(($totalRealisasi / $totalTarget) * 100, 1) : 0;

        return view('pegawai.skp.index', compact('skp', 'tahun', 'totalTarget', 'totalRealisasi', 'persentase', 'butirDitugaskan'));
    }

    public function create()
    {
        $pegawai = auth()->user()->pegawai;
        $tahun   = request('tahun', now()->year);

        // Ambil butir yang sudah ditugaskan admin, belum ada SKP-nya
        $butirDitugaskan = PegawaiButirKegiatan::where('pegawai_id', $pegawai->id)
            ->where('tahun', $tahun)
            ->with('butirKegiatan')
            ->get();

        $skpSudahAda = Skp::where('pegawai_id', $pegawai->id)
            ->where('tahun', $tahun)
            ->pluck('butir_kegiatan_id')
            ->toArray();

        $butirTersedia = $butirDitugaskan->filter(fn($b) => !in_array($b->butir_kegiatan_id, $skpSudahAda));

        return view('pegawai.skp.create', compact('butirTersedia', 'tahun'));
    }

    public function store(Request $request)
    {
        $pegawai = auth()->user()->pegawai;

        $data = $request->validate([
            'tahun'             => 'required|integer|min:2020|max:2099',
            'butir_kegiatan_id' => 'required|exists:butir_kegiatans,id',
            'uraian_kegiatan'   => 'required|string|max:1000',
            'keterangan'        => 'nullable|string|max:500',
            'target'            => 'required|numeric|min:1',
        ]);

        // Verify butir is assigned to this pegawai
        $assigned = PegawaiButirKegiatan::where('pegawai_id', $pegawai->id)
            ->where('butir_kegiatan_id', $data['butir_kegiatan_id'])
            ->where('tahun', $data['tahun'])
            ->exists();
        abort_unless($assigned, 403, 'Butir kegiatan ini tidak ditugaskan ke Anda.');

        $butir = ButirKegiatan::findOrFail($data['butir_kegiatan_id']);

        Skp::create(array_merge($data, [
            'pegawai_id'    => $pegawai->id,
            'butir_kegiatan'=> $butir->nama,
            'satuan_hasil'  => $butir->satuan_hasil,
            'status'        => 'draft',
            'realisasi'     => 0,
        ]));

        return redirect()->route('pegawai.skp.index')
            ->with('success', 'Target SKP berhasil ditambahkan.');
    }

    public function show(Skp $skp)
    {
        $this->authorizeSKP($skp);
        $skp->load(['butirKegiatan', 'bukti']);
        return view('pegawai.skp.show', compact('skp'));
    }

    public function edit(Skp $skp)
    {
        $this->authorizeSKP($skp);
        abort_if($skp->status === 'disetujui', 403, 'SKP yang sudah disetujui tidak dapat diedit.');
        $pegawai = auth()->user()->pegawai;
        $butirDitugaskan = PegawaiButirKegiatan::where('pegawai_id', $pegawai->id)
            ->where('tahun', $skp->tahun)
            ->with('butirKegiatan')
            ->get();
        return view('pegawai.skp.edit', compact('skp', 'butirDitugaskan'));
    }

    public function update(Request $request, Skp $skp)
    {
        $this->authorizeSKP($skp);
        abort_if($skp->status === 'disetujui', 403);

        $data = $request->validate([
            'butir_kegiatan_id' => 'required|exists:butir_kegiatans,id',
            'uraian_kegiatan'   => 'required|string|max:1000',
            'keterangan'        => 'nullable|string|max:500',
            'target'            => 'required|numeric|min:1',
        ]);

        $butir = ButirKegiatan::findOrFail($data['butir_kegiatan_id']);
        $skp->update(array_merge($data, [
            'butir_kegiatan' => $butir->nama,
            'satuan_hasil'   => $butir->satuan_hasil,
        ]));

        return redirect()->route('pegawai.skp.index')
            ->with('success', 'Target SKP berhasil diperbarui.');
    }

    public function destroy(Skp $skp)
    {
        $this->authorizeSKP($skp);
        abort_if($skp->status === 'disetujui', 403);
        $skp->delete();
        return redirect()->route('pegawai.skp.index')
            ->with('success', 'Target SKP berhasil dihapus.');
    }

    public function inputRealisasi(Request $request, Skp $skp)
    {
        $this->authorizeSKP($skp);
        $request->validate([
            'realisasi'  => 'required|numeric|min:0',
            'keterangan' => 'nullable|string|max:500',
        ]);
        $skp->update([
            'realisasi'  => $request->realisasi,
            'keterangan' => $request->keterangan ?? $skp->keterangan,
            'status'     => 'menunggu',
        ]);
        return back()->with('success', 'Realisasi kinerja berhasil disimpan.');
    }

    public function uploadBukti(Request $request, Skp $skp)
    {
        $this->authorizeSKP($skp);
        $request->validate([
            'file' => 'required|file|max:10240|mimes:pdf,doc,docx,xls,xlsx,jpg,jpeg,png,zip',
        ]);
        $path = $request->file('file')->store("bukti-skp/{$skp->id}", 'public');
        BuktiSkp::create([
            'skp_id'     => $skp->id,
            'nama_file'  => $request->file('file')->getClientOriginalName(),
            'path_file'  => $path,
            'ukuran'     => $request->file('file')->getSize(),
            'keterangan' => $request->keterangan,
        ]);
        return back()->with('success', 'Bukti kegiatan berhasil diunggah.');
    }

    public function deleteBukti(Skp $skp, BuktiSkp $bukti)
    {
        $this->authorizeSKP($skp);
        \Illuminate\Support\Facades\Storage::disk('public')->delete($bukti->path_file);
        $bukti->delete();
        return back()->with('success', 'Bukti dihapus.');
    }

    // ── Pimpinan — hanya melihat pegawai bawahannya ───────────────────────────

    public function pimpinanIndex(Request $request)
    {
        $tahun    = $request->get('tahun', now()->year);
        $user     = auth()->user();
        $bawahanIds = $user->pegawaiBawahan()->pluck('pegawais.id')->toArray();

        if (empty($bawahanIds)) {
            // Jika belum ada assignment, tampilkan semua (fallback admin-like)
            $query = Pegawai::query();
        } else {
            $query = Pegawai::whereIn('id', $bawahanIds);
        }

        $pegawaiList = $query->with(['skp' => fn($q) => $q->where('tahun', $tahun)->with('butirKegiatan')])
            ->get()
            ->map(function ($p) {
                $total     = $p->skp->sum('target');
                $realisasi = $p->skp->sum('realisasi');
                $pct       = $total > 0 ? round(($realisasi / $total) * 100, 1) : 0;
                return array_merge($p->toArray(), [
                    'total_target'    => $total,
                    'total_realisasi' => $realisasi,
                    'persentase'      => $pct,
                    'skp_collection'  => $p->skp,
                ]);
            });

        return view('pimpinan.monitoring-skp', compact('pegawaiList', 'tahun'));
    }

    public function kegiatanPimpinan(Request $request)
    {
        $tahun  = $request->get('tahun', now()->year);
        $search = $request->get('search');
        $status = $request->get('status');
        $user   = auth()->user();

        $bawahanIds = $user->pegawaiBawahan()->pluck('pegawais.id')->toArray();

        $query = Skp::with(['pegawai', 'butirKegiatan', 'bukti'])
            ->where('tahun', $tahun);

        if (!empty($bawahanIds)) {
            $query->whereIn('pegawai_id', $bawahanIds);
        }
        if ($search) {
            $query->where(fn($q) =>
                $q->where('uraian_kegiatan', 'like', "%$search%")
                  ->orWhereHas('butirKegiatan', fn($bq) => $bq->where('nama', 'like', "%$search%"))
            );
        }
        if ($status) {
            $query->where('status', $status);
        }

        $skpList = $query->paginate(10)->withQueryString();
        return view('pimpinan.kegiatan', compact('skpList', 'tahun'));
    }

    public function detailKegiatan(Skp $skp)
    {
        $user = auth()->user();
        // Hanya pimpinan yang membawahi pegawai ini
        $bawahanIds = $user->pegawaiBawahan()->pluck('pegawais.id')->toArray();
        if (!empty($bawahanIds)) {
            abort_unless(in_array($skp->pegawai_id, $bawahanIds), 403);
        }
        $skp->load(['pegawai', 'butirKegiatan', 'bukti', 'approvedBy']);
        return view('pimpinan.detail-kegiatan', compact('skp'));
    }

    public function approve(Request $request, Skp $skp)
    {
        $this->authorizePimpinan($skp);
        $skp->update([
            'status'           => 'disetujui',
            'catatan_pimpinan' => $request->catatan,
            'approved_by'      => auth()->id(),
            'approved_at'      => now(),
        ]);
        return back()->with('success', 'SKP berhasil disetujui.');
    }

    public function reject(Request $request, Skp $skp)
    {
        $this->authorizePimpinan($skp);
        $request->validate(['catatan' => 'required|string']);
        $skp->update([
            'status'           => 'ditolak',
            'catatan_pimpinan' => $request->catatan,
        ]);
        return back()->with('success', 'SKP ditolak. Catatan dikirim ke pegawai.');
    }

    // ── Helpers ───────────────────────────────────────────────────────────────

    private function authorizeSKP(Skp $skp): void
    {
        $user = auth()->user();
        if ($user->role === 'pegawai') {
            abort_if($skp->pegawai_id !== $user->pegawai?->id, 403);
        }
    }

    private function authorizePimpinan(Skp $skp): void
    {
        $user       = auth()->user();
        $bawahanIds = $user->pegawaiBawahan()->pluck('pegawais.id')->toArray();
        if (!empty($bawahanIds)) {
            abort_unless(in_array($skp->pegawai_id, $bawahanIds), 403, 'Anda tidak berwenang menilai SKP pegawai ini.');
        }
    }
}
