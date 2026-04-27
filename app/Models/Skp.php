<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Skp extends Model
{
    use HasFactory;

    protected $table = 'skp';

    protected $fillable = [
        'pegawai_id', 'tahun',
        'butir_kegiatan_id',
        'butir_kegiatan',
        'satuan_hasil',
        'uraian_kegiatan',
        'keterangan',
        'target', 'realisasi',
        'status',
        'catatan_pimpinan', 'approved_by', 'approved_at',
    ];

    protected $casts = [
        'approved_at' => 'datetime',
    ];

    // ── Relationships ─────────────────────────────────────────────────────────

    public function pegawai()
    {
        return $this->belongsTo(Pegawai::class);
    }

    public function butirKegiatan()
    {
        return $this->belongsTo(ButirKegiatan::class, 'butir_kegiatan_id');
    }

    public function approvedBy()
    {
        return $this->belongsTo(User::class, 'approved_by');
    }

    public function bukti()
    {
        return $this->hasMany(BuktiSkp::class);
    }

    // ── Accessors ─────────────────────────────────────────────────────────────

    public function getNamaButirAttribute(): string
    {
        return $this->butirKegiatan?->nama ?? $this->butir_kegiatan ?? '—';
    }

    public function getSatuanAttribute(): string
    {
        return $this->butirKegiatan?->satuan_hasil ?? $this->satuan_hasil ?? '—';
    }

    public function getPersentaseAttribute(): float
    {
        if (!$this->target || $this->target == 0) return 0;
        return round(($this->realisasi / $this->target) * 100, 1);
    }
}
