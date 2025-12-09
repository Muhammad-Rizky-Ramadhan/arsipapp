<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PegawaiData extends Model
{    
    protected $fillable = ['pegawai_id', 'tanggal', 'jenis_surat', 'link_drive'];

    public function pegawai()
    {
        return $this->belongsTo(Pegawai::class);
    }
}
