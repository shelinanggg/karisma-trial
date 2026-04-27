<?php

namespace App\Http\Controllers;

use App\Models\Pegawai;
use Carbon\Carbon;

class EWSController extends Controller
{
    public function index()
    {
        $stats = [
            'kenaikan_jabatan' => $this->getKenaikanJabatan()->count(),
            'kenaikan_pangkat' => $this->getKenaikanPangkat()->count(),
            'kgb'              => $this->getKgb()->count(),
            'pensiun'          => $this->getPensiun()->count(),
        ];
        return view('pimpinan.ews.index', compact('stats'));
    }

    public function kenaikanJabatan()
    {
        $pegawai = $this->getKenaikanJabatan();
        return view('pimpinan.ews.kenaikan-jabatan', compact('pegawai'));
    }

    public function kenaikanPangkat()
    {
        $pegawai = $this->getKenaikanPangkat();
        return view('pimpinan.ews.kenaikan-pangkat', compact('pegawai'));
    }

    public function kgb()
    {
        $pegawai = $this->getKgb();
        return view('pimpinan.ews.kgb', compact('pegawai'));
    }

    public function pensiun()
    {
        $semua = Pegawai::whereNotNull('batas_usia_pensiun')->get();
        // Pensiun dalam 3 bulan
        $tahun1 = $semua->filter(fn($p) =>
            $p->batas_usia_pensiun &&
            Carbon::parse($p->batas_usia_pensiun)->isFuture() &&
            Carbon::parse($p->batas_usia_pensiun)->diffInDays(now(), false) <= 0 &&
            Carbon::parse($p->batas_usia_pensiun)->diffInDays(now(), false) >= -90
        );
        // Proyeksi 1-5 tahun
        $proyeksi = [];
        for ($i = 1; $i <= 5; $i++) {
            $proyeksi[$i] = $semua->filter(fn($p) =>
                $p->batas_usia_pensiun &&
                Carbon::parse($p->batas_usia_pensiun)->year === now()->year + $i
            );
        }
        return view('pimpinan.ews.pensiun', compact('tahun1', 'proyeksi'));
    }

    public function disiplin()
    {
        $pegawai = Pegawai::all();
        return view('pimpinan.ews.disiplin', compact('pegawai'));
    }

    // ── Helpers — semua pakai 3 bulan ─────────────────────────────────────────

    private function getKenaikanJabatan()
    {
        // AK >= 90% dari yang dipersyaratkan
        return Pegawai::where('fungsional', 'Pustakawan')
            ->whereNotNull('angka_kredit_kumulatif')
            ->whereNotNull('angka_kredit_dipersyaratkan')
            ->whereRaw('angka_kredit_kumulatif >= angka_kredit_dipersyaratkan * 0.9')
            ->get();
    }

    private function getKenaikanPangkat()
    {
        // Sudah hampir 4 tahun (≥ 3 tahun 9 bulan = tinggal 3 bulan lagi)
        $threshold = Carbon::now()->subYears(3)->subMonths(9);
        return Pegawai::whereNotNull('tmt_pangkat')
            ->where('tmt_pangkat', '<=', $threshold)
            ->get();
    }

    private function getKgb()
    {
        $threeMonthsFromNow = Carbon::now()->addMonths(3);
        return Pegawai::whereNotNull('tanggal_kgb')
            ->get()
            ->filter(function ($p) use ($threeMonthsFromNow) {
                $proyeksi = $p->proyeksi_kgb;
                return $proyeksi && $proyeksi->lte($threeMonthsFromNow);
            });
    }

    private function getPensiun()
    {
        // Pensiun dalam 3 bulan ke depan
        return Pegawai::whereNotNull('batas_usia_pensiun')
            ->whereRaw('DATEDIFF(batas_usia_pensiun, NOW()) BETWEEN 0 AND 90')
            ->get();
    }
}
