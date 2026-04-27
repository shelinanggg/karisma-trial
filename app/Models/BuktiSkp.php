<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BuktiSkp extends Model
{
    protected $fillable = ['skp_id', 'nama_file', 'path_file', 'ukuran', 'keterangan'];
    public function skp() { return $this->belongsTo(Skp::class); }
}
