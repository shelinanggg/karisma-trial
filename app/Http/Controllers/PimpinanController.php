<?php

namespace App\Http\Controllers;

use App\Models\Pegawai;
use App\Models\Skp;
use App\Models\Jadwal;
use App\Models\PenugasanAkademik;
use Carbon\Carbon;

class PimpinanController extends Controller
{
    public function dashboard()
    {
        $tahun = request('tahun', now()->year);

        $totalPegawai    = Pegawai::count();
        $pegawaiBelumSkp = Pegawai::doesntHave('skp')->count();
        $pegawaiPensiun  = Pegawai::whereRaw('DATEDIFF(batas_usia_pensiun, NOW()) BETWEEN 0 AND 90')->count();

        $distribusiJabatan    = Pegawai::selectRaw('jabatan_pustakawan, count(*) as total')->whereNotNull('jabatan_pustakawan')->groupBy('jabatan_pustakawan')->get();
        $distribusiPendidikan = Pegawai::selectRaw('pendidikan_terakhir, count(*) as total')->whereNotNull('pendidikan_terakhir')->groupBy('pendidikan_terakhir')->get();
        $distribusiJk         = Pegawai::selectRaw('jenis_kelamin, count(*) as total')->groupBy('jenis_kelamin')->get();
        $distribusiGolongan   = Pegawai::selectRaw('golongan, count(*) as total')->whereNotNull('golongan')->groupBy('golongan')->get();
        $distribusiUsia       = [
            '<30'   => Pegawai::whereRaw('TIMESTAMPDIFF(YEAR, tanggal_lahir, NOW()) < 30')->count(),
            '30-40' => Pegawai::whereRaw('TIMESTAMPDIFF(YEAR, tanggal_lahir, NOW()) BETWEEN 30 AND 40')->count(),
            '41-50' => Pegawai::whereRaw('TIMESTAMPDIFF(YEAR, tanggal_lahir, NOW()) BETWEEN 41 AND 50')->count(),
            '>50'   => Pegawai::whereRaw('TIMESTAMPDIFF(YEAR, tanggal_lahir, NOW()) > 50')->count(),
        ];

        return view('pimpinan.dashboard', compact(
            'totalPegawai','pegawaiBelumSkp','pegawaiPensiun',
            'distribusiJabatan','distribusiPendidikan','distribusiJk',
            'distribusiGolongan','distribusiUsia','tahun'
        ));
    }

    public function sdm()   { return $this->dashboard(); }

    public function risiko()
    {
        $pegawaiPensiun  = Pegawai::whereRaw('DATEDIFF(batas_usia_pensiun, NOW()) BETWEEN 0 AND 90')->get();
        $pegawaiBelumSkp = Pegawai::doesntHave('skp')->get();
        return view('pimpinan.risiko', compact('pegawaiPensiun','pegawaiBelumSkp'));
    }

    public function kinerja()
    {
        $tahun = request('tahun', now()->year);
        $user  = auth()->user();

        $bawahanIds = $user->pegawaiBawahan()->pluck('pegawais.id')->toArray();
        $query = empty($bawahanIds) ? Pegawai::query() : Pegawai::whereIn('id', $bawahanIds);

        $pegawai = $query->with([
            'skp' => fn($q) => $q->where('tahun', $tahun)->with('butirKegiatan'),
        ])->get();

        $capaianList = $pegawai->map(function ($p) {
            $total     = $p->skp->sum('target');
            $realisasi = $p->skp->sum('realisasi');
            $pct       = $total > 0 ? round(($realisasi / $total) * 100, 1) : 0;
            return [
                'pegawai'        => $p,
                'target'         => $total,
                'realisasi'      => $realisasi,
                'pct'            => $pct,
                'skp_collection' => $p->skp,
            ];
        });

        return view('pimpinan.kinerja', compact('capaianList','tahun'));
    }

    public function penugasan()
    {
        $distribusiShift = Jadwal::selectRaw('jenis_shift, count(*) as total')
            ->where('tanggal','>=', Carbon::now()->startOfMonth())
            ->groupBy('jenis_shift')->get();

        $distribusiPenugasan = PenugasanAkademik::selectRaw('jenis, count(*) as total')
            ->where('tanggal_pelaksanaan','>=', Carbon::now()->startOfYear())
            ->groupBy('jenis')->get();

        return view('pimpinan.penugasan', compact('distribusiShift','distribusiPenugasan'));
    }
}
