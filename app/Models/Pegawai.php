<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pegawai extends Model
{
     protected $fillable = ['nama', 'folder_id'];

    public function data()
    {
        return $this->hasMany(PegawaiData::class);
    }
    
    // use HasFactory;
}
