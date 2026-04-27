<?php

namespace App\Http\Controllers;

use App\Models\Jadwal;
use App\Models\Pegawai;
use Illuminate\Http\Request;
use Carbon\Carbon;

class JadwalController extends Controller
{
    public function index(Request $request)
    {
        $bulan  = $request->get('bulan', now()->month);
        $tahun  = $request->get('tahun', now()->year);
        $jenis  = $request->get('jenis');

        $query  = Jadwal::with('pegawai')
            ->whereMonth('tanggal', $bulan)
            ->whereYear('tanggal', $tahun);

        if ($jenis) $query->where('jenis_shift', $jenis);

        $jadwal = $query->orderBy('tanggal')->get();

        $pegawaiList = Pegawai::orderBy('nama')->get();

        // Frekuensi per pegawai
        $frekuensi = Jadwal::selectRaw('pegawai_id, jenis_shift, count(*) as total')
            ->whereMonth('tanggal', $bulan)
            ->whereYear('tanggal', $tahun)
            ->groupBy('pegawai_id', 'jenis_shift')
            ->with('pegawai')
            ->get();

        return view('admin.jadwal.index', compact('jadwal', 'pegawaiList', 'bulan', 'tahun', 'frekuensi'));
    }

    public function create()
    {
        $pegawaiList = Pegawai::orderBy('nama')->get();
        return view('admin.jadwal.create', compact('pegawaiList'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'pegawai_id' => 'required|exists:pegawais,id',
            'tanggal'    => 'required|date',
            'jenis_shift'=> 'required|in:pagi,siang,malam,sabtu,jumat',
            'jam_mulai'  => 'nullable|date_format:H:i',
            'jam_selesai'=> 'nullable|date_format:H:i',
            'keterangan' => 'nullable|string',
        ]);

        $data['created_by'] = auth()->id();
        Jadwal::create($data);

        return redirect()->route('admin.jadwal.index')
            ->with('success', 'Jadwal berhasil ditambahkan.');
    }

    public function show(Jadwal $jadwal)
    {
        return view('admin.jadwal.show', compact('jadwal'));
    }

    public function edit(Jadwal $jadwal)
    {
        $pegawaiList = Pegawai::orderBy('nama')->get();
        return view('admin.jadwal.edit', compact('jadwal', 'pegawaiList'));
    }

    public function update(Request $request, Jadwal $jadwal)
    {
        $data = $request->validate([
            'pegawai_id' => 'required|exists:pegawais,id',
            'tanggal'    => 'required|date',
            'jenis_shift'=> 'required|in:pagi,siang,malam,sabtu,jumat',
            'jam_mulai'  => 'nullable|date_format:H:i',
            'jam_selesai'=> 'nullable|date_format:H:i',
            'keterangan' => 'nullable|string',
        ]);

        $jadwal->update($data);

        return redirect()->route('admin.jadwal.index')
            ->with('success', 'Jadwal berhasil diperbarui.');
    }

    public function destroy(Jadwal $jadwal)
    {
        $jadwal->delete();
        return redirect()->route('admin.jadwal.index')
            ->with('success', 'Jadwal berhasil dihapus.');
    }

    public function kalender()
    {
        $bulan  = request('bulan', now()->month);
        $tahun  = request('tahun', now()->year);

        $jadwal = Jadwal::with('pegawai')
            ->whereMonth('tanggal', $bulan)
            ->whereYear('tanggal', $tahun)
            ->get()
            ->groupBy(fn($j) => $j->tanggal->format('Y-m-d'));

        $daysInMonth = Carbon::createFromDate($tahun, $bulan, 1)->daysInMonth;
        $firstDay    = Carbon::createFromDate($tahun, $bulan, 1)->dayOfWeek;

        return view('admin.jadwal.kalender', compact('jadwal', 'bulan', 'tahun', 'daysInMonth', 'firstDay'));
    }

    public function pegawaiIndex()
    {
        $pegawaiId = auth()->user()->pegawai?->id;
        $bulan     = request('bulan', now()->month);
        $tahun     = request('tahun', now()->year);

        $jadwal = Jadwal::where('pegawai_id', $pegawaiId)
            ->whereMonth('tanggal', $bulan)
            ->whereYear('tanggal', $tahun)
            ->orderBy('tanggal')
            ->get();

        return view('pegawai.jadwal', compact('jadwal', 'bulan', 'tahun'));
    }
}
