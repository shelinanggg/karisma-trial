<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Carbon\Carbon;

class Pegawai extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'nip','nik','nama','tempat_lahir','tanggal_lahir','jenis_kelamin',
        'fungsional','jabatan_pustakawan','tmt_jabatan_pustakawan',
        'pangkat','golongan','tmt_pangkat','pendidikan_terakhir',
        'kualifikasi_pendidikan','tanggal_kgb','unit_kerja',
        'status_kepegawaian','tmt_kerja','batas_usia_pensiun',
        'cluster_sertifikasi','angka_kredit_kumulatif',
        'angka_kredit_dipersyaratkan','foto','email','no_hp',
    ];

    protected $casts = [
        'tanggal_lahir'          => 'date',
        'tmt_jabatan_pustakawan' => 'date',
        'tmt_pangkat'            => 'date',
        'tanggal_kgb'            => 'date',
        'tmt_kerja'              => 'date',
        'batas_usia_pensiun'     => 'date',
    ];

    // ── Relationships ─────────────────────────────────────────────────────────

    public function user()                  { return $this->hasOne(User::class); }
    public function riwayatJabatan()        { return $this->hasMany(RiwayatJabatan::class)->orderByDesc('tmt_jabatan'); }
    public function riwayatKepangkatan()    { return $this->hasMany(RiwayatKepangkatan::class)->orderByDesc('tmt_kepangkatan'); }
    public function riwayatKgb()            { return $this->hasMany(RiwayatKgb::class)->orderByDesc('tmt_kgb'); }
    public function riwayatPendidikan()     { return $this->hasMany(RiwayatPendidikan::class); }
    public function dokumen()               { return $this->hasMany(DokumenPegawai::class); }
    public function skp()                   { return $this->hasMany(Skp::class); }
    public function jadwal()                { return $this->hasMany(Jadwal::class); }
    public function penugasanAkademik()     { return $this->hasMany(PenugasanAkademik::class); }

    /** Pimpinan yang menilai pegawai ini */
    public function pimpinan()
    {
        return $this->belongsToMany(User::class, 'pimpinan_pegawai', 'pegawai_id', 'pimpinan_id');
    }

    /** Butir kegiatan yang ditugaskan admin ke pegawai ini */
    public function butirKegiatanDitugaskan()
    {
        return $this->hasMany(PegawaiButirKegiatan::class);
    }

    // ── Accessors ─────────────────────────────────────────────────────────────

    public function getUmurAttribute(): int
    {
        return Carbon::parse($this->tanggal_lahir)->age;
    }

    public function getSisaMasaPensiunAttribute(): int
    {
        return max(0, (int) Carbon::now()->diffInDays($this->batas_usia_pensiun, false));
    }

    public function getMendekatiPensiunAttribute(): bool
    {
        return $this->sisa_masa_pensiun <= 90 && $this->sisa_masa_pensiun >= 0;
    }

    public function getProyeksiKgbAttribute(): ?Carbon
    {
        if (!$this->tanggal_kgb) return null;
        $next = Carbon::parse($this->tanggal_kgb)->addYears(2);
        while ($next->isPast()) {
            $next->addYears(2);
        }
        return $next;
    }
}
