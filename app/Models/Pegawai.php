<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Casts\Attribute;

class Pegawai extends Model
{
     protected $fillable = [
            'nama',
            'nip',
            'pangkat',
            'tgl_gaji_terakhir',
            'tgl_gaji_berikutnya',
            'folder_id',
    ];

    public function data()
    {
        return $this->hasMany(PegawaiData::class);
    }
    
        protected function nama(): Attribute
    {
        return Attribute::make(
            set: fn ($value) => strtoupper($value),
        );
    }
}
